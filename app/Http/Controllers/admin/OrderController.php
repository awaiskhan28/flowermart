<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator;
use DB;
use Kreait\Firebase\Database;
use App\Models\OrderModel;
use App\Models\OrderProductsModel;
use App\Models\ProductModel;
use App\Models\OrderStatusHistory;
use App\Exports\ExportReports;
use App\Exports\OrderExport;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;
use App\Models\Stores;
use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Mpdf\Mpdf;

class OrderController extends Controller
{
public function index(Request $request)
{
    $page_heading = "Orders";

    $order_id  = $request->get('order_id', '');
    $name      = $request->get('name', '');
    $status    = $request->get('status');
    $from      = $request->filled('from') ? date('Y-m-d', strtotime($request->get('from'))) : '';
    $to        = $request->filled('to') ? date('Y-m-d', strtotime($request->get('to'))) : '';

    $list = OrderModel::with('customer');

    // Filter: Customer name using whereHas
   if ($name) {
    $list->whereHas('customer', function ($query) use ($name) {
        $query->where(function ($q) use ($name) {
            $q->whereRaw('LOWER(name) LIKE ?', ['%' . strtolower($name) . '%'])
              ->orWhere('phone', 'like', "%{$name}%");
        });
    });
}

    // Filter: Order ID
    if ($order_id) {
        $list->where('order_number', $order_id);
    }

    // Filter: Date range
    if ($from) {
        $list->whereDate('created_at', '>=', $from);
    }

    if ($to) {
        $list->whereDate('created_at', '<=', $to);
    }

    // Filter: Status
    if ($status !== null && $status !== '') {
        $list->where('status', $status);
    }

    // Export
    if ($request->has('export') && $request->export == 1) {
        $exportList = $list->get();
        return Excel::download(new OrderExport($exportList), 'orders.xlsx');
    }

    $list = $list->orderBy('order_id', 'DESC')->paginate(10);

    return view('admin.orders.list', compact(
        'page_heading', 'list', 'name', 'from', 'to', 'status'
    ));
}


    
   public function details(Request $request,$id)
    {
        $page_heading = "Orders Details"; 
           $order = OrderModel::with(['products', 'address'])->findOrFail($id);

            if($request->test){
                return make_pdf($order,'','test');
            }
            if($request->d){
                return make_pdf($order,'','d');
            }
        return view('admin.orders.details',compact('page_heading','order'));
    }
    
    

    function change_status(Request $request)
    {

        $order=OrderModel::where('order_id',$request->order_id)->first();
        $order->status=$request->order_status;
        $order->save();
        $order_id=$order->order_id;
        $status=order_status($order->status,0);
        $subject="Your order status is updated to $status";
        // Artisan::call('order:mail', [
        //     'order_id' => $order_id,
        //     'subject' => $subject,
        //     'status' => $request->order_status,
        // ]);
        exec('php ' . base_path() . '/artisan order:mail ' 
                                . escapeshellarg($order_id) . ' ' 
                                . escapeshellarg($subject) . ' ' 
                                . escapeshellarg($request->order_status) 
                                . ' > /dev/null 2>&1 &');
    // exec("php " . base_path() . "/artisan order:mail {$order_id} {$status} {$subject} > /dev/null 2>&1 &");
        return redirect()->back();
    }
    


public function getDelayedOrders()
{
    $page_heading = "Delayed Products Orders"; 
    $delayedOrders = OrderProductsModel::with(['store', 'order','product']) // Eager load related store and order
        ->where('order_status', '<', 4)
        ->where(function ($query) {
            $query->whereHas('store', function ($storeQuery) {
                $storeQuery->whereNotNull('standard_delivery_text');
            })
            ->orWhere(function ($q) {
                $q->whereNull('customer_notes')
                  ->whereNull('customer_file');
            });
        })
        ->get()
        ->filter(function ($orderProduct) {
            $store = $orderProduct->store;
            $order = $orderProduct->order;

            if (!$store || !$order) {
                return false;
            }

            $createdAt = Carbon::parse($order->created_at); // Use created_at from OrderModel
            $today = Carbon::now();

            // Case 1: based on standard_delivery_text
            if (!empty($store->standard_delivery_text)) {
                [$min, $max] = explode('-', $store->standard_delivery_text);
                $deliveryDate = $createdAt->copy()->addDays((int) $max);
                return $deliveryDate->lt($today);
            }

            // Case 2: based on delivery_max_days
            if (empty($orderProduct->customer_notes) && empty($orderProduct->customer_file)) {
                $maxDays = $store->delivery_max_days ?? 0;
                $deliveryDate = $createdAt->copy()->addDays((int) $maxDays);
                return $deliveryDate->lt($today);
            }

            return false;
        });

    // Group by order_id and vendor_id
    $grouped = $delayedOrders->groupBy(function ($item) {
        return $item->order_id . '_' . $item->vendor_id;
    })->map(function ($items) {
        $first = $items->first();
        return [
            'order_id' => $first->order_id,
            'vendor_id' => $first->vendor_id,
            'store_name' => $first->store->store_name ?? null,
            'order_created_at' => $first->order->created_at ?? null,
            'status' =>  order_status($first->order_status),
            'products' => $items->map(function ($item) {
                return [
                    'product' => $item->product->product_name,
                    
                ];
            })->values()
        ];
    })->values();
    $list=$grouped;
    //dd($grouped);
    return view('admin.orders.grouped_list',compact('page_heading','list'));
    // return response()->json([
    //     'status' => 1,
    //     'message' => 'Grouped delayed orders fetched successfully',
    //     'data' => $grouped
    // ]);
}

    


}