@extends('front_end.template.layout')
@section('content')

    <main class="main">

        <!-- breadcrumb -->
        <div class="site-breadcrumb">
            <div class="site-breadcrumb-bg" style="background: url({{asset('front_end/assets/img/breadcrumb/breadcrumb.webp')}})"></div>
            <div class="container">
                <div class="site-breadcrumb-wrap">
                    <h4 class="breadcrumb-title">Dashboard</h4>
                    <ul class="breadcrumb-menu">
                        <li><a href="{{url('/')}}"><i class="far fa-home"></i> Home</a></li>
                        <li class="active">Dashboard</li>
                    </ul>
                </div>
            </div>
        </div>
        <!-- breadcrumb end -->


        <!-- user dashboard -->
        <div class="user-area pt-30 pb-30">
            <div class="container">
                <div class="row">
                    <div class="col-lg-3">
                       @include('front_end.userdashboard.sidebar')
                    </div>
                    <div class="col-lg-9">
                        <div class="user-wrapper">
                            <div class="user-card">
                                <h4 class="user-card-title">Summary</h4>
                                <div class="row">
                                    <div class="col-md-6 col-lg-4">
                                        <div class="dashboard-widget color-1">
                                            <div class="dashboard-widget-info">
                                                <h1>{{Auth::user()->product_orders()->where('status',0)->count()}}</h1>
                                                <span>Pending Orders</span>
                                            </div>
                                            <div class="dashboard-widget-icon">
                                                <i class="fal fa-list"></i>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-4">
                                        <div class="dashboard-widget color-2">
                                            <div class="dashboard-widget-info">
                                                <h1>{{Auth::user()->product_orders()->where('status',4)->count()}}</h1>
                                                <span>Completed Orders</span>
                                            </div>
                                            <div class="dashboard-widget-icon">
                                                <i class="fal fa-layer-group"></i>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-4">
                                        <div class="dashboard-widget color-3">
                                            <div class="dashboard-widget-info">
                                                <h1>{{count(Auth::user()->wishlists)}}</h1>
                                                <span>Wishlist</span>
                                            </div>
                                            <div class="dashboard-widget-icon">
                                                <i class="fal fa-heart"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="user-card">
                                        <div class="user-card-header">
                                            <h4 class="user-card-title">Recent Orders</h4>
                                            <div class="user-card-header-right">
                                                <a href="{{route('orders')}}" class="theme-btn">View All Orders</a>
                                            </div>
                                        </div>
                                        <div class="table-responsive">
                                            <table class="table table-borderless text-nowrap">
                                                <thead>
                                                    <tr>
                                                        <th>#Order No</th>
                                                        <th>Purchased Date</th>
                                                        <th>Total</th>
                                                        <th>Status</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach (Auth::user()->product_orders()->orderBy('order_id','desc')->limit(5)->get() as $order)
                                                      <tr>
                                                        <td><span class="table-list-code">#{{$order->order_number}}</span></td>
                                                        <td>{{Carbon\Carbon::parse($order->created_at)->format('d M ,Y')}}</td>
                                                        <td>AED {{$order->grand_total}}</td>
                                                        <td>
                                                            {!!order_status($order->status)!!}
                                                        </td>
                                                        <td>
                                                            <a href="{{ route('order.detail', ['order_number'=>$order->order_number]) }}" class="btn btn-outline-secondary btn-sm rounded-2" data-tooltip="tooltip" title="Details"><i class="far fa-eye"></i></a>
                                                        </td>
                                                    </tr>   
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- user dashboard end -->

    </main>
            @endsection 

