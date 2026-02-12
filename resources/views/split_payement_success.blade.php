<!--<h1>{{$order_status}}</h1>-->
<!--<p>{{$message}}</p>-->
<!--<p>Tracking ID {{$tracking_id}}</p>-->


@extends('front_end.template.layout')
@section('content')

            <main class="main">

        <!-- breadcrumb -->
        <!-- <div class="site-breadcrumb">
            <div class="site-breadcrumb-bg" style="background: url(assets/img/breadcrumb/01.jpg)"></div>
            <div class="container">
                <div class="site-breadcrumb-wrap">
                    <h4 class="breadcrumb-title">Checkout Complete</h4>
                    <ul class="breadcrumb-menu">
                        <li><a href="{{url('/')}}"><i class="far fa-home"></i> Home</a></li>
                        <li class="active">Checkout Complete</li>
                    </ul>
                </div>
            </div>
        </div> -->
        <!-- breadcrumb end -->


        <!-- shop checkout complete -->
        <div class="shop-checkout-complete py-100">
            <div class="container">
                <div class="row">
                    <div class="col-md-7 mx-auto">
                        <div class="checkout-complete-content">
                            <div class="checkout-complete-icon"><i class="far fa-check"></i></div>
                            
                            <h3>Thank you for your order!.</h3>
                            <p class="mb-2 mt-2">Tracking ID {{$tracking_id}}</p>
                            <p class="mb-2 mt-2">Order Status:- {{$order_status}}</p>
                            <p class="mb-2 mt-2">Your order has been placed and will be processed as soon as possible.You will be receiving an email shortly with confirmation 
                                of your order.</p>
                            <p class="mb-2 mt-2">{{$message}}</p>
                            <a href="{{url('/')}}" class="theme-btn">Go Back Shopping<i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- shop checkout complete end -->

    </main>
@endsection 