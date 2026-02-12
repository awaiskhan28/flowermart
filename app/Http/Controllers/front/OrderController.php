<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\OrderModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{

    public function orders(){
         $page_heading="My order";
         $orders=Auth::user()->orders;
        return view('front_end.userdashboard.order',compact('page_heading','orders'));
    }

 public function fetchOrders(Request $request)
{
    $query = OrderModel::where('user_id', auth()->id());

    if ($request->status) {
        $query->where('status', $request->status);
    }

    if ($request->keyword) {
        $query->where('status', $request->status);
    }

    $orders = $query->latest()->paginate(5); // adjust per page as needed

    $html = view('front_end.userdashboard.order_row', compact('orders'))->render();
    $pagination = $orders->appends(['status' => $request->status])->links()->render();

    return response()->json([
        'html' => $html,
        'pagination' => $pagination,
    ]);
}

public function orderDetail($order_number){
    $page_heading='Order Detail';
 $order=OrderModel::where('order_number',$order_number)->where('user_id',Auth::user()->id)->firstOrFail();
 return view('front_end.userdashboard.order-detail',compact('order','page_heading'));
}

}