<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Area;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;
use App\Models\ProductModel;
use App\Models\SettingsModel;
use App\Models\Cart;
use App\Models\Cities;
use App\Models\CountryModel;
use App\Models\TempOrderModel;
use App\Models\TempOrderProductsModel;
use App\Models\OrderModel;
use App\Models\OrderProductsModel;
use App\Models\States;
use App\Models\UserAddress;
use App\Models\User;
use Stripe\Stripe;
use Stripe\PaymentIntent;
use App\Models\Stores;
use Illuminate\Support\Facades\Http;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Support\Facades\Artisan;
use Stripe\Checkout\Session as StripeSession; // Alias here



class CheckoutController extends Controller
{
   
   public function index(Request $request)
{
    if (!Auth::check()) {
        return redirect()->route('login'); 
    }

    $page_heading = "Flowermart || Checkout";

    $userId = auth()->id(); 
    $deviceCartId = session('device_cart_id');

    // Get user addresses
    $addresses = UserAddress::where('user_id', $userId)->where('deleted','=',0)->get();

    // Get active countries
    $countries = CountryModel::where('active', 1)->get();

    // Get cart items for logged-in user or device cart id
    $cartItems = Cart::with('product')
        ->where(function ($query) use ($userId, $deviceCartId) {
            $query->where('user_id', $userId)
                  ->orWhere('device_cart_id', $deviceCartId);
        })
        ->get();
        if(count($cartItems)<=0){
             $notification=array(
                    'alert-type'=>'error',
                    'messege'=>'No Item in cart',

                 );
            return redirect()->back()->with($notification);
        }

    // Calculate subtotal
    $sub_total = $cartItems->sum(function ($item) {
        $price = $item->product->sale_price != 0 ? $item->product->sale_price : $item->product->regular_price;
        return $item->quantity * $price;
    });
$setting = SettingsModel::first();
    // Tax percent and flat values
    $taxPercent = $setting->tax_percentage;
    $shipping = $setting->shipping_charge;
    $discount = session()->get('discount')??0;

    // Calculate tax amount
    $tax_price = ($sub_total * $taxPercent) / 100;

    // Calculate total after adding tax and shipping, subtract discount
    $total = $sub_total + $tax_price + $shipping - $discount;

    return view('front_end.checkout', [
        'page_heading' => $page_heading,
        'addresses' => $addresses,
        'countries' => $countries,
        'sub_total' => $sub_total,
        'tax_price' => $tax_price,
        'shipping' => $shipping,
        'discount' => $discount,
        'total' => $total,
        'cartItems' => $cartItems,
    ]);
}
    public function placeOrder(Request $request)
    {
        $request->validate([
            'address_id'=>'required'
        ]);
        Stripe::setApiKey(env('STRIPE_SECRET'));
        $user_id = Auth::id();
        $user_email = Auth::user() ? Auth::user()->email : null;
         
         $device_cart_id = session('device_cart_id') ?? null;

         $cartItems = Cart::with('product')
        ->where(function ($query) use ($user_id, $device_cart_id) {
            $query->where('user_id', $user_id)
                  ->orWhere('device_cart_id', $device_cart_id);
        })
        ->get();

        $existingOrder = TempOrderModel::where('user_id', $user_id)->first();

        if ($existingOrder) {
            TempOrderModel::where('user_id', $user_id)->delete();
            TempOrderProductsModel::where('order_id', $existingOrder->id)->delete();
        }
            
        $settings = SettingsModel::first();
       
        $tax_percentage = 0;
        if (isset($settings->tax_percentage)) {
            $tax_percentage = $settings->tax_percentage;
        }
        
        $shipping_charge = 0;
        if (isset($settings->shipping_charge)) {
            $shipping_charge = $settings->shipping_charge;
        }

        $sub_total = $cartItems->sum(function ($item) {
        $price = $item->product->sale_price != 0 ? $item->product->sale_price : $item->product->regular_price;
        return $item->quantity * $price;
    });
        $tax_price = ($sub_total * $tax_percentage) / 100;
        $grand_total = $sub_total  + $tax_price + $shipping_charge-session()->get('discount')??0;
        $tempOrder = new TempOrderModel();
        $tempOrder->user_id = $user_id;
        $tempOrder->address_id = $request->address_id ?? 1;
        $tempOrder->order_type = $request->order_type == 1 ? 1 : 1;
        $tempOrder->pick_up_date = $request->pick_up_date ? date('Y-m-d', strtotime($request->pick_up_date)) : '';
        $tempOrder->pick_up_time = $request->pick_up_time ? date('h:i A', strtotime($request->pick_up_time)) : '';
        $tempOrder->total = $sub_total;
        $tempOrder->vat = $tax_price; 
        $tempOrder->service_charge = 0; 
        $tempOrder->discount = session()->get('discount')??0; 
        $tempOrder->grand_total = $grand_total;
        $tempOrder->shipping_charge = $shipping_charge;
        $tempOrder->payment_mode = $request->payment_type ? $request->payment_mode : 2;
        $tempOrder->temp_id = uniqid();
        $tempOrder->save();
    
       
        foreach ($cartItems as $item) {
            $tempOrderProduct = new TempOrderProductsModel();
            $tempOrderProduct->order_id = $tempOrder->id;
            $tempOrderProduct->product_id = $item->product_id;
            $tempOrderProduct->product_attribute_id = 0;
            $tempOrderProduct->quantity = $item->quantity;
            $tempOrderProduct->price = $item->product->sale_price;
            $tempOrderProduct->total = $item->product->sale_price * $item->quantity;
            $tempOrderProduct->customer_notes = $item['customer_notes'] ?? '';
            $tempOrderProduct->customer_file = $item['customer_file'] ?? '';
            $tempOrderProduct->save();
        }

        
        try {
            $address= UserAddress::find($request->address_id);
            $phone_number = $address->dial_code.$address->phone;
                $client = new Client();
                
                $response = $client->post('https://secure.telr.com/gateway/order.json', [
                    'json' => [
                        'method' => 'create',
                        'store' => env('TELR_STORE_ID'),
                        'authkey' => env('TELR_AUTH_KEY'),
                        'framed' => 0,
                        'order' => [
                            'cartid' => $tempOrder->id,
                            'test' => '0',
                            'amount' => ceil($grand_total),
                            'currency' => 'AED',
                            'description' => 'Product Purchase'
                        ],
                        'return' => [
                            'authorised' => route('telr_webhook_authrozized'),
                            'declined' => route('telr_webhook_declined'),
                            'cancelled' => route('telr_webhook_cancelled')
                        ],
                        "customer"=> [
                            "name"=> [
                              "forenames"=> $address->full_name,
                              "surname"=> ''
                            ],
                            "address"=>[
                                'country'=>'AE'
                                ],
                            "phone"=> preg_replace('/^(0|\+?971)/', '', $phone_number),
                            "email"=>$user_email
                          ]
                    ],
                    'headers' => [
                        'Content-Type' => 'application/json',
                        'Accept' => 'application/json',
                    ],
                ]);
        
                $resp=json_decode($response->getBody(),true);
                if(isset($resp['order']) && isset($resp['order']['url'])){
                    $tempOrder->temp_id = $resp['order']['ref'];
                    $tempOrder->save();
                    return redirect($resp['order']['url']);
                }else{
                    //printr($resp);
                }
            } catch (RequestException $e) {
                // Log error for debugging
                \Log::error('Telr API Error: ' . $e->getMessage());
                return response()->json(['error' => 'Failed to create order.'], 500);
            }
    }
    public function telr_webhook(REQUEST $request){
        $logData = json_encode($request->all()) . PHP_EOL;  // Add new line at the end
        file_put_contents(storage_path('telr.txt'), $logData, FILE_APPEND);
    }
    public function telr_webhook_authrozized_pay(REQUEST $request){
        $logData = json_encode($request->all()) . PHP_EOL;  // Add new line at the end
        file_put_contents(storage_path('telrapp.txt'), $logData, FILE_APPEND);
    
    
    }
    public function checkTelrOrderStatus($ref)
    {
        try {
            $client = new Client();

            $response = $client->post('https://secure.telr.com/gateway/order.json', [
                'json' => [
                    'method' => 'check',
                    'store' => env('TELR_STORE_ID'),      // Store ID from .env
                    'authkey' => env('TELR_AUTH_KEY'),    // Auth Key from .env
                    'order' => [
                        'ref' => $ref             // Order reference ID
                    ]
                ],
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                ],
            ]);

            $responseData = json_decode($response->getBody(), true);

            return $responseData;
        } catch (RequestException $e) {
            return "0";
        }
    }
    public function telr_webhook_authrozized(REQUEST $request){
        $page_heading = "Flowermart || Thankyou";
        $logData = json_encode($request->all()) . PHP_EOL;  // Add new line at the end
        file_put_contents(storage_path('telr_webhook_authrozized.txt'), $logData, FILE_APPEND);
        
         $ref= $request->OrderRef; 
        
        $data = TempOrderModel::where('temp_id', $ref)->get()->first();
    	if($data){
    	    $check_status = $this->checkTelrOrderStatus($data->temp_id);
    	    if($check_status){
    	        if(isset($check_status['order']['transaction'])){
        	        if($check_status['order']['transaction']['status'] =='A' || $check_status['order']['transaction']['status'] == 'H'){
        	            
        	            $existingOrder = $data;
                       
        
                        if ($existingOrder) {
                            
                            if (empty($existingOrder->address_id) || $existingOrder->address_id == 0) {
                                
                                return redirect()->route('cart')->with('error', 'Invalid address.');
                            }
        
                            
                            $order = new OrderModel();
                            $order->user_id = $existingOrder->user_id;
                            $order->address_id = $existingOrder->address_id;
                            $order->order_type = $existingOrder->order_type;
                            $order->pick_up_date = $existingOrder->pick_up_date ?: now(); 
                            $order->pick_up_time = $existingOrder->pick_up_time ?: now()->format('H:i'); 
                            $order->total = $existingOrder->total;
                            $order->vat = $existingOrder->vat;
                            $order->service_charge = $existingOrder->service_charge;
                            $order->discount = $existingOrder->discount;
                            $order->grand_total = $existingOrder->grand_total;
                            $order->shipping_charge = $existingOrder->shipping_charge;
                            $order->payment_mode = $existingOrder->payment_mode;
                            $order->order_number = config('global.sale_order_prefix') . date('Ymd') . rand(10, 99) . $existingOrder->order_id; 
                              $order->status = 0; 
        
                            
                            \Log::info('Order before saving:', [$order]);
        
                            
                            $orderSaved = $order->save();
                          
                            if ($orderSaved && $order->order_id) {
                                \Log::info('Order successfully created with ID:', ['order_id' => $order->id]);
        
                                $tempOrderProducts = TempOrderProductsModel::where('order_id', $existingOrder->id)->get();
                                foreach ($tempOrderProducts as $item) {
                                    $existprodct=   ProductModel::find($item->product_id);
                                    $existprodct->stock_quantity=$existprodct->stock_quantity-$item->quantity;
                                    $existprodct->save();
                                    
        
                                    $store = Stores::where('vendor_id', $existprodct->product_vender_id)->first();
                                    
                                    // Set fallback values if store not found
                                    $adminSharePercent = $store->admin_share?? 5;
                                    $vendorSharePercent = $store->vendor_share ?? 95;
                                    $settings = SettingsModel::first();
                                    $tax_percentage = isset($settings->tax_percentage) ? $settings->tax_percentage : 5; // Default to 5% if not set
                                
                                    // Apply 5% VAT to product price
                                    $vatPerUnit = $item->price * ($tax_percentage / 100);
                                    $priceWithVat = $item->price + ($item->price * ($tax_percentage / 100));
                                    $totalWithVat = $priceWithVat * $item->quantity;
                                
                                    // Calculate admin & vendor share from totalWithVat
                                    $adminShareAmount = ($totalWithVat * $adminSharePercent) / 100;
                                
                                    $vendorShareAmount = ($totalWithVat * $vendorSharePercent) / 100;
                                    
                                    $orderProduct = new OrderProductsModel();
                                    $orderProduct->order_id = $order->order_id;
                                     $orderProduct->vendor_id = $existprodct->product_vender_id;
                                    $orderProduct->product_id = $item->product_id;
                                    $orderProduct->product_attribute_id = $item->product_attribute_id;
                                    $orderProduct->quantity = $item->quantity;
                                    $orderProduct->price = $item->price;
                                    $orderProduct->total = $item->total;
                                    $orderProduct->customer_notes = $item->customer_notes;  // Save customer notes
                                     $orderProduct->customer_file = $item->customer_file; 
                                     $orderProduct->vat_amount = round($vatPerUnit, 2);
                                     $orderProduct->admin_share = round($adminShareAmount, 2);
                                     $orderProduct->vendor_share = round($vendorShareAmount, 2);
                                      $orderProduct->admin_commission = round($adminShareAmount, 2);
                                     $orderProduct->vendor_commission = round($vendorShareAmount, 2);
                                    $orderProduct->save();
                                }
        
                                TempOrderModel::where('user_id', $existingOrder->user_id)->delete();
                                TempOrderProductsModel::where('order_id', $existingOrder->id)->delete();
                                $user_id = $existingOrder->user_id;;
                                $device_cart_id = session('device_cart_id') ?? null;
                                Cart::where(function ($query) use ($user_id, $device_cart_id) {
                                    $query->where('user_id', $user_id)
                                          ->orWhere('device_cart_id', $device_cart_id);
                                })->delete();
                                $user = User::find($user_id);
                                $orderProducts = OrderProductsModel::where('order_id', $order->order_id)->get();
        
                                // TODO update the to exc
                                 $order_id=$order->order_id;
                                $status=order_status($order->status);
                                $subject="Order Confirmation mail";
                                // Artisan::call('order:mail', [
                                // 'order_id' => $order_id,
                                // 'subject' => $subject,
                                // 'status' => $request->order_status,
                                //  ]);
                                exec('php ' . base_path() . '/artisan order:mail ' 
                                . escapeshellarg($order_id) . ' ' 
                                . escapeshellarg($subject) . ' ' 
                                . escapeshellarg($request->order_status) 
                                . ' > /dev/null 2>&1 &');
                                return view('front_end.thankyou', [
                                    'session' => [],
                                    'page_heading' => $page_heading,
                                    'order' => $order,
                                ]);
                                exit;
                            } else {
                                \Log::error('Failed to save order:', ['order' => $order]);
                                return redirect()->route('cart')->with('error', 'Failed to create order.');
                            }
                        } else {
                            \Log::error('No temporary order found for user:', ['user_id' => $user_id]);
                            return redirect()->route('cart')->with('error', 'No temporary order found for this user.');
                        }
                		
                		
                		
        	        }
    	        }
    	    }
    	}
    	$message = "Payment Failed. If payment is deducted from your account please contact site admin";
    	$tracking_id = $ref;
    	$order_status = "Failure";
    	return view('split_payement_success',compact('message','tracking_id','order_status'));
        
    }
    public function telr_webhook_declined(REQUEST $request){
        $logData = json_encode($request->all()) . PHP_EOL;  // Add new line at the end
        file_put_contents(storage_path('telr_webhook_declined.txt'), $logData, FILE_APPEND);
        return view('split_payement_faild');
    }
    public function telr_webhook_cancelled(REQUEST $request){
        $logData = json_encode($request->all()) . PHP_EOL;  // Add new line at the end
        file_put_contents(storage_path('telr_webhook_cancelled.txt'), $logData, FILE_APPEND);
        return view('split_payement_faild');
    }

    public function placeOrderStripe(Request $request)
    {
        $request->validate([
            'address_id'=>'required'
        ]);
        Stripe::setApiKey(env('STRIPE_SECRET'));
        $user_id = Auth::id();
        $user_email = Auth::user() ? Auth::user()->email : null;
         
         $device_cart_id = session('device_cart_id') ?? null;

         $cartItems = Cart::with('product')
        ->where(function ($query) use ($user_id, $device_cart_id) {
            $query->where('user_id', $user_id)
                  ->orWhere('device_cart_id', $device_cart_id);
        })
        ->get();

        $existingOrder = TempOrderModel::where('user_id', $user_id)->first();

        if ($existingOrder) {
            TempOrderModel::where('user_id', $user_id)->delete();
            TempOrderProductsModel::where('order_id', $existingOrder->id)->delete();
        }
            
        $settings = SettingsModel::first();
       
        $tax_percentage = 0;
        if (isset($settings->tax_percentage)) {
            $tax_percentage = $settings->tax_percentage;
        }
        
        $shipping_charge = 0;
        if (isset($settings->shipping_charge)) {
            $shipping_charge = $settings->shipping_charge;
        }

        $sub_total = $cartItems->sum(function ($item) {
        $price = $item->product->sale_price != 0 ? $item->product->sale_price : $item->product->regular_price;
        return $item->quantity * $price;
    });
        $tax_price = ($sub_total * $tax_percentage) / 100;


        

        $grand_total = $sub_total  + $tax_price + $shipping_charge-session()->get('discount')??0;
    

        $tempOrder = new TempOrderModel();
        $tempOrder->user_id = $user_id;
        $tempOrder->address_id = $request->address_id ?? 1;
        $tempOrder->order_type = $request->order_type == 1 ? 1 : 1;
        $tempOrder->pick_up_date = $request->pick_up_date ? date('Y-m-d', strtotime($request->pick_up_date)) : '';
        $tempOrder->pick_up_time = $request->pick_up_time ? date('h:i A', strtotime($request->pick_up_time)) : '';
        $tempOrder->total = $sub_total;
        $tempOrder->vat = $tax_price; 
        $tempOrder->service_charge = 0; 
        $tempOrder->discount = session()->get('discount')??0; 
        $tempOrder->grand_total = $grand_total;
        $tempOrder->shipping_charge = $shipping_charge;
        $tempOrder->payment_mode = $request->payment_type ? $request->payment_mode : 2;
        $tempOrder->temp_id = uniqid();
        $tempOrder->save();
    
       
        foreach ($cartItems as $item) {
            $tempOrderProduct = new TempOrderProductsModel();
            $tempOrderProduct->order_id = $tempOrder->id;
            $tempOrderProduct->product_id = $item->product_id;
            $tempOrderProduct->product_attribute_id = 0;
            $tempOrderProduct->quantity = $item->quantity;
            $tempOrderProduct->price = $item->product->sale_price;
            $tempOrderProduct->total = $item->product->sale_price * $item->quantity;
            $tempOrderProduct->customer_notes = $item['customer_notes'] ?? '';
            $tempOrderProduct->customer_file = $item['customer_file'] ?? '';
            $tempOrderProduct->save();
        }

        
        try {
            $session = StripeSession::create([ 
                'payment_method_types' => ['card'],
                'line_items' => $this->getLineItems(), 
                'mode' => 'payment',
                'success_url' => route('thankyou') . '?checkoutid={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('checkout'),
                'customer_email' => $user_email,
            ]);


            
            return redirect()->away($session->url);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()]);
        }
    }
   

    public function success(Request $request)
    {
        $page_heading = "Flowermart || Thankyou";
        Stripe::setApiKey(env('STRIPE_SECRET'));

        
        $sessionId = $request->query('checkoutid');
        $device_cart_id = session('device_cart_id') ?? null;
        $user_id = Auth::id(); 

        
        $session = StripeSession::retrieve($sessionId);
        \Log::info('Stripe Session:', [$session]);

        if (!$session) {
            return redirect()->route('cart')->with('error', 'Session not found.');
        }

        
        if (isset($session->payment_intent)) {
            $paymentIntent = PaymentIntent::retrieve($session->payment_intent);
            \Log::info('Payment Intent Status:', [$paymentIntent->status]);

            if ($paymentIntent->status == 'succeeded') {
                
                $existingOrder = TempOrderModel::where('user_id', $user_id)->first();
                \Log::info('Existing Order:', [$existingOrder]);

                if ($existingOrder) {
                    
                    if (empty($existingOrder->address_id) || $existingOrder->address_id == 0) {
                        \Log::error('Invalid address_id:', ['address_id' => $existingOrder->address_id]);
                        return redirect()->route('cart')->with('error', 'Invalid address.');
                    }

                    
                    $order = new OrderModel();
                    $order->user_id = $user_id;
                    $order->address_id = $existingOrder->address_id;
                    $order->order_type = $existingOrder->order_type;
                    $order->pick_up_date = $existingOrder->pick_up_date ?: now(); 
                    $order->pick_up_time = $existingOrder->pick_up_time ?: now()->format('H:i'); 
                    $order->total = $existingOrder->total;
                    $order->vat = $existingOrder->vat;
                    $order->service_charge = $existingOrder->service_charge;
                    $order->discount = $existingOrder->discount;
                    $order->grand_total = $existingOrder->grand_total;
                    $order->shipping_charge = $existingOrder->shipping_charge;
                    $order->payment_mode = $existingOrder->payment_mode;
                    $order->order_number = config('global.sale_order_prefix') . date('Ymd') . rand(10, 99) . $existingOrder->order_id; 
                    $order->status = 0; 

                    
                    \Log::info('Order before saving:', [$order]);

                    
                    $orderSaved = $order->save();
                  
                    if ($orderSaved && $order->order_id) {
                        \Log::info('Order successfully created with ID:', ['order_id' => $order->id]);

                        $tempOrderProducts = TempOrderProductsModel::where('order_id', $existingOrder->id)->get();
                        foreach ($tempOrderProducts as $item) {
                            $existprodct=   ProductModel::find($item->product_id);
                            $existprodct->stock_quantity=$existprodct->stock_quantity-$item->quantity;
                            $existprodct->save();
                            

                            $store = Stores::where('vendor_id', $existprodct->product_vender_id)->first();
                            
                            // Set fallback values if store not found
                            $adminSharePercent = $store->admin_share?? 5;
                            $vendorSharePercent = $store->vendor_share ?? 95;
                            $settings = SettingsModel::first();
                            $tax_percentage = isset($settings->tax_percentage) ? $settings->tax_percentage : 5; // Default to 5% if not set
                        
                            // Apply 5% VAT to product price
                            $vatPerUnit = $item->price * ($tax_percentage / 100);
                            $priceWithVat = $item->price + ($item->price * ($tax_percentage / 100));
                            $totalWithVat = $priceWithVat * $item->quantity;
                        
                            // Calculate admin & vendor share from totalWithVat
                            $adminShareAmount = ($totalWithVat * $adminSharePercent) / 100;
                        
                            $vendorShareAmount = ($totalWithVat * $vendorSharePercent) / 100;
                            
                            $orderProduct = new OrderProductsModel();
                            $orderProduct->order_id = $order->order_id;
                             $orderProduct->vendor_id = $existprodct->product_vender_id;
                            $orderProduct->product_id = $item->product_id;
                            $orderProduct->product_attribute_id = $item->product_attribute_id;
                            $orderProduct->quantity = $item->quantity;
                            $orderProduct->price = $item->price;
                            $orderProduct->total = $item->total;
                            $orderProduct->customer_notes = $item->customer_notes;  // Save customer notes
                             $orderProduct->customer_file = $item->customer_file; 
                             $orderProduct->vat_amount = round($vatPerUnit, 2);
                             $orderProduct->admin_share = round($adminShareAmount, 2);
                             $orderProduct->vendor_share = round($vendorShareAmount, 2);
                              $orderProduct->admin_commission = round($adminShareAmount, 2);
                             $orderProduct->vendor_commission = round($vendorShareAmount, 2);
                            $orderProduct->save();
                        }

                        TempOrderModel::where('user_id', $user_id)->delete();
                        TempOrderProductsModel::where('order_id', $existingOrder->id)->delete();
                        Cart::where(function ($query) use ($user_id, $device_cart_id) {
                            $query->where('user_id', $user_id)
                                  ->orWhere('device_cart_id', $device_cart_id);
                        })->delete();
                        $user = Auth::user();
                        $orderProducts = OrderProductsModel::where('order_id', $order->order_id)->get();

                        $mailbody = view('mail.order_invoice', compact('user', 'order', 'orderProducts'))->render();
                        send_email($user->email, 'Your Order Invoice - ' . config('app.name'), $mailbody);
                        return view('front_end.thankyou', [
                            'session' => $session,
                            'page_heading' => $page_heading,
                            'order' => $order,
                        ]);
                    } else {
                        \Log::error('Failed to save order:', ['order' => $order]);
                        return redirect()->route('cart')->with('error', 'Failed to create order.');
                    }
                } else {
                    \Log::error('No temporary order found for user:', ['user_id' => $user_id]);
                    return redirect()->route('cart')->with('error', 'No temporary order found for this user.');
                }
            } else {
                \Log::error('Payment not successful, status:', ['status' => $paymentIntent->status]);
                return redirect()->route('checkout')->with('error', 'Payment not successful.');
            }
        } else {
            \Log::error('Unable to verify payment, no payment intent found.');
            return redirect()->route('checkout')->with('error', 'Unable to verify payment.');
        }

        \Log::error('Error during success:', ['error' => $e->getMessage()]);
        return redirect()->route('cart')->with('error', 'Unable to retrieve session or process the order: ' . $e->getMessage());
    }


 private function getLineItems()
    {
        $userId = auth()->id(); 
    $deviceCartId = session('device_cart_id');

       // Get cart items for logged-in user or device cart id
    $cartItems = Cart::with('product')
        ->where(function ($query) use ($userId, $deviceCartId) {
            $query->where('user_id', $userId)
                  ->orWhere('device_cart_id', $deviceCartId);
        })
        ->get();

    // Calculate subtotal
    $subtotal = $cartItems->sum(function ($item) {
        $price = $item->product->sale_price != 0 ? $item->product->sale_price : $item->product->regular_price;
        return $item->quantity * $price;
    });
  

    
        // Fetch settings from the database (for tax and shipping charge)
        $settings = SettingsModel::first();
        $tax_percentage = $settings->tax_percentage ?? 0;
        $shipping_charge = $settings->shipping_charge ?? 0;
    $totalTax = ($subtotal * $tax_percentage) / 100;

        // Initialize an array to store line items for Stripe
        $line_items = [];


        foreach ($cartItems as $item) {
            $itemPrice = $item->product->price * $item->quantity;
           

            // Add the item to the line items array
            $line_items[] = [
                'price_data' => [
                    'currency' => 'AED',
                    'product_data' => [
                        'name' => $item->product->product_name,
                    ],
                    'unit_amount' =>  $item->product->sale_price  * 100, // Price + tax (converted to cents)
                ],
                'quantity' => $item->quantity,
            ];
        }

        // Add shipping charge as a separate line item if applicable
        if ($shipping_charge > 0) {
            $line_items[] = [
                'price_data' => [
                    'currency' => 'AED',
                    'product_data' => [
                        'name' => 'Shipping Charge',
                    ],
                    'unit_amount' => $shipping_charge * 100, // Shipping charge in cents
                ],
                'quantity' => 1,
            ];
        }

        // Add total tax as a separate line item if applicable
        if ($totalTax > 0) {
            $line_items[] = [
                'price_data' => [
                    'currency' => 'AED',
                    'product_data' => [
                        'name' => 'Tax',
                    ],
                    'unit_amount' => $totalTax * 100, // Tax amount in cents
                ],
                'quantity' => 1,
            ];
        }

        return $line_items;
    }
    
}
