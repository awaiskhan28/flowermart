@extends('front_end.template.layout')
@section('content')
    <main class="main">

        <!-- breadcrumb -->
        <div class="site-breadcrumb">
            <div class="site-breadcrumb-bg" style="background: url({{asset('front_end/assets/img/breadcrumb/breadcrumb.webp')}})">
            </div>
            <div class="container">
                <div class="site-breadcrumb-wrap">
                    <h4 class="breadcrumb-title">My Profile</h4>
                    <ul class="breadcrumb-menu">
                        <li><a href="/"><i class="far fa-home"></i> Home</a></li>
                        <li class="active">My Profile</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- user dashboard -->
        <div class="user-area pt-30 pb-30">
            <div class="container">
                <div class="row">
                    <!-- Sidebar -->
                    <div class="col-lg-3">
                        @include('front_end.userdashboard.sidebar')

                    </div>

                    <!-- Main Area -->
                    <div class="col-lg-9">
                         <div class="user-wrapper">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="user-card">
                                        <h4 class="user-card-title">My Wishlist</h4>
                                        <div class="row g-4 mt-20 item-2">
                                            @forelse ($wishlists as $wishlist)
                                                 <div class="col-md-6 col-lg-4">
                                                @include('front_end.inc.product_card',['product'=>$wishlist->product,'is_wishlist'=>1])
                                            </div>
                                            @empty 
                                             <div class="col-12">

                                               
                                
                                
                                                <div class="empty-area">
                                                    <img class="img-empt mb-4" src="{{asset('front_end/assets/images/placeholder/no-product.webp')}}" alt="No Wishlist">
                                                    <h2 class="title-empt mb-3">💐 Your Wishlist Needs a Little More Petal Power!</h2>
                                                    <p class="txt-empt">Oops! Looks like you haven’t added any blooms or gifts yet.</p>
                                                    <a href="{{url('/')}}" class="theme-btn mt-30">Shop Fresh Flowers <i class="fas fa-arrow-right"></i></a>
                                                </div>
                                            </div>
                                            @endforelse
                                           
                                            
                                        </div>
                                        <!-- pagination -->
                                        <div class="pagination-area mt-4 mb-3">
                                            {{$wishlists->links()}}
                                        </div>
                                        <!-- pagination end -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
