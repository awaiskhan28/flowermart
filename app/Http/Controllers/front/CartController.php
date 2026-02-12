<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;
use App\Models\ProductModel;
use App\Models\SettingsModel;
use App\Models\Wishlist;
use App\Models\Cart;
use App\Models\Coupon;
use App\Models\Coupons;
use App\Traits\StoreImageTrait;
use App\Models\Personalization;

class CartController extends Controller
{
    use StoreImageTrait;
    public function addToCart(Request $request)
    {
        $status = 0;
        $message = "";

        session()->forget('applied_coupon');
        session()->forget('discount');  

        $validated = $request->validate([
            'product_id' => 'required|numeric|min:1',
            'quantity' => 'nullable|numeric|min:1',
        ]);

        $product_id = $validated['product_id'];
        $product = ProductModel::find($product_id);
     

        if (!$product) {
             $message = "Product not found.";
        return response()->json(['status' => $status, 'message' => $message, 'data' => []]);

        }

            $in_stock = $product->stock_quantity;
            $user_id = Auth::id()??0; 
            $device_cart_id =session('device_cart_id');
    // dd(session('device_cart_id'));

            if(!$device_cart_id){
                session()->put('device_cart_id', bin2hex(random_bytes(16)), 60 * 24 * 30);
            }
           $device_cart_id = session('device_cart_id');
           //echo $device_cart_id;
            $existingCart = Cart::where('product_id', $product_id);
            if($user_id > 0){
                $existingCart=$existingCart->where(function ($query) use ($user_id, $device_cart_id) {
                    $query->where('user_id', $user_id)
                    ->orWhere(function($w) use($device_cart_id){
                        $w->where(['device_cart_id'=> $device_cart_id,'user_id'=>0]);
                    });
                });
            }else{
                $existingCart=$existingCart->where(['device_cart_id'=> $device_cart_id,'user_id'=>0]);
            }
                
                //echo $existingCart->toSql();
            $existingCart = $existingCart->first();

            if ($existingCart) {
                // Update existing cart item
                $newQuantity = $existingCart->quantity + $request->quantity;

                if ($newQuantity <= $in_stock) {
                    $existingCart->quantity = $newQuantity;
                    $existingCart->save();
                    $message = "Product quantity updated in your cart.";
                    $status = 1;
                } else {
                    $message = "Unable to add more quantity due to limited stock.";
                    $status = 0;
                }
            } else {
                // Add a new cart item
                if ($request->quantity <= $in_stock) {
                    Cart::create([
                        'product_id' => $product_id,
                        'quantity' => $request->quantity,
                        'user_id' => $user_id,
                        'device_cart_id' => $device_cart_id,
                        'product_attribute_id'=>0,
                        'store_id'=>0,

                    ]);
                    $message = "Product added to your cart.";
                    $status = 1;
                } else {
                    $message = "Unable to add product to cart due to limited stock.";
                    $status = 0;
                }
            }

        return response()->json(['status' => $status, 'message' => $message, 'data' => [
            'count'=>getCartCount()
        ]]);
    }


// CartController.php
public function getCartData(Request $request)
{
    $userId = auth()->id(); // or use session/device_cart_id if guest
    $deviceCartId =session('device_cart_id');

    $cartItems = Cart::with('product') // eager load product
        ->where(function ($query) use ($userId, $deviceCartId) {
            $query->where('user_id', $userId)
                  ->orWhere('device_cart_id', $deviceCartId);
        })
        ->get();

    $total = $cartItems->sum(function ($item) {
        return $item->quantity * ($item->product->sale_price!=0?$item->product->sale_price:$item->product->regular_price);
    });

    return response()->json([
        'count' => $cartItems->count(),
        'total' => $total,
     'tax' => (($settings = SettingsModel::first()) && $settings->tax_percentage !== null
            ? $settings->tax_percentage
            : 0) * $total / 100,

        'discount' => session()->get('discount')??0,
        'shipping' => SettingsModel::first()->shipping_charge,
        'items' => $cartItems->map(function ($item) {
            return [
                'id' => $item->id,
                'name' => $item->product->product_name,
                'image' => get_uploaded_image_url($item->product->thumbnail,'product_image_upload_dir'),
                'quantity' => $item->quantity,
                'price' => $item->product->sale_price!=0?$item->product->sale_price:$item->product->regular_price,
                'link' => route('productdetails',['slug'=>$item->product->slug]),
            ];
        }),
    ]);
}

public function removeItem(Request $request,$id)
{
     
    $userId = auth()->id();
    $deviceCartId =session('device_cart_id');

    $cartItem = Cart::where('id', $id)
        ->where(function ($query) use ($userId, $deviceCartId) {
            $query->where('user_id', $userId)
                  ->orWhere('device_cart_id', $deviceCartId);
        })
        ->first();

    if ($cartItem) {
        $cartItem->delete();
        return response()->json(['status' => 1,'message'=>'Item removed from cart']);
    }

    return response()->json(['status' => 0, 'message' => 'Item not found'], 404);
}

public function cart(){
    $page_heading='Cart';
    return view('front_end.cartpage',compact('page_heading'));
}

public function updateCartQuantity(Request $request, $id)
{
    session()->forget('applied_coupon');
        session()->forget('discount');
    $cartItem = Cart::where('id', $id)->first();

    if (!$cartItem) {
        return response()->json(['success' => false, 'message' => 'Cart item not found.']);
    }

    $product = $cartItem->product; // assuming Cart model has a `product()` relationship

    if (!$product) {
        return response()->json(['status' => 0, 'message' => 'Product not found.']);
    }

    if ($request->quantity > $product->stock_quantity) {
        return response()->json([
            'status' => 0,
            'message' => "Only {$product->stock_quantity} items available in stock."
        ]);
    }

    $cartItem->quantity = $request->quantity;
    $cartItem->save();

    return response()->json(['status' => 1, 'message' => 'Quantity updated.']);
}

public function applyCoupon(Request $request)
{
    $request->validate([
        'coupon' => 'required|string'
    ]);

    $coupon = Coupons::where('coupon_code', $request->coupon)->first();

    if (!$coupon) {
        return response()->json(['success' => false, 'message' => 'Invalid coupon code.']);
    }

    if ($coupon->coupon_status != 1) {
        return response()->json(['success' => false, 'message' => 'Coupon is not active.']);
    }

    $now = now();

    if ($coupon->start_date && $now->lt($coupon->start_date)) {
        return response()->json(['success' => false, 'message' => 'Coupon is not yet valid.']);
    }

    if ($coupon->coupon_end_date && $now->gt($coupon->coupon_end_date)) {
        return response()->json(['success' => false, 'message' => 'Coupon has expired.']);
    }

    // Total cart amount
    $cartItems = Cart::where('user_id', auth()->id())->get();
     $cartTotal = $cartItems->sum(function ($item) {
        return $item->quantity * ($item->product->sale_price!=0?$item->product->sale_price:$item->product->regular_price);
    });

    if ($coupon->minimum_amount && $cartTotal < $coupon->minimum_amount) {
        return response()->json([
            'success' => false,
            'message' => "Minimum cart total must be AED {$coupon->minimum_amount} to use this coupon."
        ]);
    }

    // Calculate discount
    $discount = $coupon->amount_type ==2
        ? ($cartTotal * $coupon->coupon_amount) / 100
        : min($coupon->coupon_amount, $cartTotal);

    $newTotal = $cartTotal - $discount;

    // Optionally store in session
    session([
        'applied_coupon' => $coupon->coupon_code,
        'discount' => $discount,
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Coupon applied successfully.',
        'discount' => round($discount, 2),
            'html' => view('front_end.inc.coupon-partial')->render(),
        'total' => round($newTotal, 2)
    ]);
}

public function removeCoupon(Request $request)
{
    session()->forget(['applied_coupon', 'discount']);

    

    return response()->json([
        'success' => true,
        'message' => 'Coupon removed successfully.',
       'html' => view('front_end.inc.coupon-partial')->render(),
    ]);
}



    
}
