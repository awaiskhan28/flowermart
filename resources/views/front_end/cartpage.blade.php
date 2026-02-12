@extends('front_end.template.layout')
@section('content')
     <main class="main">

        <!-- breadcrumb -->
        <div class="site-breadcrumb">
            <div class="site-breadcrumb-bg" style="background: url({{asset('front_end/assets/img/breadcrumb/breadcrumb.webp')}})"></div>
            <div class="container">
                <div class="site-breadcrumb-wrap">
                    <h4 class="breadcrumb-title">Shop Cart</h4>
                    <ul class="breadcrumb-menu">
                        <li><a href="{{url('/')}}"><i class="far fa-home"></i> Home</a></li>
                        <li class="active">Shop Cart</li>
                    </ul>
                </div>
            </div>
        </div>
        <!-- breadcrumb end -->


        <div class="htmlc">
        <!-- shop cart -->
        <div class="shop-cart py-90">
            <div class="container">
                <div class="shop-cart-wrap">
                    <div class="row">
                        <div class="col-lg-8">
                            <div class="cart-table">
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>Image</th>
                                                <th>Product Name</th>
                                                <th>Price</th>
                                                <th>Quantity</th>
                                                <th>Sub Total</th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody id="cart-table-body">
                                          
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="shop-cart-footer">
                                <div class="row">
                                    <div class="col-md-7 col-lg-6">
                                   

                                    </div>
                                    <div class="col-md-5 col-lg-6">
                                        <div class="shop-cart-btn text-md-end">
                                            <a href="{{url('/')}}" class="theme-btn"><span class="fas fa-arrow-left"></span> Continue Shopping</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="shop-cart-summary shop-cart-summary1">
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- shop cart end -->
</div>
    </main>
    @endsection

    @push('script')

    @endpush