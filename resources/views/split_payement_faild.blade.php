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
                            {{-- Make sure you make note of  --}}
                                {{-- your order number, which is <b>38HF654DWR</b> --}}
                            <div class="checkout-complete-icon bg-danger"><i class="far fa-times"></i></div>
                            <h3>Payment Failed/Declined</h3>
                            <p>Your order has been placed and will be processed as soon as possible.You will be receiving an email shortly with confirmation 
                                of your order.</p>
                            <a href="{{url('/')}}" class="theme-btn">Go Back Shopping<i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- shop checkout complete end -->

    </main>
@endsection 