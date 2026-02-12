@extends('front_end.template.layout')
@section('content')


    <main class="main">

        <!-- category area -->
        {{-- <div class="category-area ocation-category pt-30">
            <div class="container">
                <div class="category-slider owl-carousel owl-theme">
                    @foreach($home_page_categories as $key => $category)
                    <div class="category-item">
                        <a href="{{route('category.product',['slug'=>$category->slug])}}">
                            <div class="category-info">
                                <div class="icon">
                                    <img src="{{asset($category->image)}}" alt="{{$category->name}}">
                                </div>
                                <div class="content">
                                    <h4>{{$category->name}}</h4>
                                    <p>{{count($category->products)}} Items</p>
                                </div>
                            </div>
                        </a>
                    </div>
                    @endforeach

                    
                </div>
            </div>
        </div> --}}
        <!-- category area end-->


        <!-- hero slider -->
        <div class="hero-section hs-1 mt-30">
            <div class="container">
                <div class="row g-md-4">
                    <div class="col-lg-3">
                        @if ($banner=getBanner('home_place_one'))
                        <div class="hero-banner h-100 position-relative">
                            <img src="{{ $banner->banner_image }}" alt="{{$banner->name}}" style="height:100%">
                            <div class="banner-content">
                                <p>{{$banner->name}}</p>
                                <h3>{{$banner->short_description}}</h3>
                                <a href="{{$banner->button_link}}" class="theme-btn">{{$banner->button_text}}<i class="fas fa-arrow-right"></i></a>
                            </div>
                            <a href="{{$banner->button_link}}" class="overlay-link"></a>
                        </div>
                        @endif

                    </div>
                    <div class="col-lg-9">
                        <div class="hero-slider owl-carousel owl-theme">
                            @foreach (getBanner('home_place_two',true) as $banner)
                                <div class="hero-single position: relative" style='background-image: url({{"$banner->banner_image"}});height:500px'>
                                    <div class="container">
                                        <div class="row align-items-center">
                                            <div class="col-lg-6">
                                                <div class="hero-content">
                                                    <h6 class="hero-sub-title" data-animation="fadeInUp" data-delay=".25s">
                                                        {{$banner->name}}
                                                    </h6>
                                                    <h1 class="hero-title" data-animation="fadeInRight" data-delay=".50s">
                                                        {{$banner->short_description}}
                                                    </h1>
                                                    <p data-animation="fadeInLeft" data-delay=".75s">
                                                        {!!$banner->description!!}
                                                    </p>
                                                    <div class="hero-btn" data-animation="fadeInUp" data-delay="1s">
                                                        <a href="{{$banner->button_link}}" class="theme-btn"> {{$banner->button_text}}<i
                                                                class="fas fa-arrow-right"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <a href="{{$banner->button_link}}" class="overlay-link"></a>
                                </div> 
                            @endforeach
                           
                          
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- hero slider end -->

        

        <!-- trending item -->
        <div class="product-area pt-50">
            <div class="container">
                <div class="row">
                    <div class="col-12 wow fadeInDown" data-wow-delay=".25s">
                        <div class="site-heading-inline">
                            <h2 class="site-title">Trending Items</h2>
                            <a href="{{route('category.product',['type'=>'trending'])}}">View More <i class="fas fa-angle-double-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="product-wrap wow fadeInUp" data-wow-delay=".25s">
                    <div class="product-slider owl-carousel owl-theme">
                        @foreach ($trendings as $product)
                            @include('front_end.inc.product_card',$product)
                        @endforeach
                      
                    </div>
                </div>
            </div>
        </div>
        <!-- trending item end -->

        


        <!-- small banner -->
        <div class="small-banner pb-50 pt-50">
            <div class="container wow fadeInUp" data-wow-delay=".25s">
                <div class="row g-4">
                     @if ($banner=getBanner('home_place_three'))
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="banner-item position-relative overflow-hidden">
                            <img src="{{$banner->banner_image}}" alt="">
                            <div class="banner-content">
                                <p>{{$banner->name}}</p>
                                <h3>{{$banner->short_description}}</h3>
                                <a href="{{$banner->button_link}}">{{$banner->button_text}}</a>
                            </div>
                            <a href="{{$banner->button_link}}" class="overlay-link"></a>
                        </div>
                    </div>
                    @endif

                      @if ($banner=getBanner('home_place_four'))
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="banner-item position-relative overflow-hidden">
                            <img src="{{$banner->banner_image}}" alt="">
                            <div class="banner-content">
                                <p>{{$banner->name}}</p>
                                <h3>{{$banner->short_description}}</h3>
                                <a href="{{$banner->button_link}}">{{$banner->button_text}}</a>
                            </div>
                            <a href="{{$banner->button_link}}" class="overlay-link"></a>
                        </div>
                    </div>
                    @endif

                      @if ($banner=getBanner('home_place_five'))
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="banner-item position-relative overflow-hidden">
                            <img src="{{$banner->banner_image}}" alt="">
                            <div class="banner-content">
                                <p>{{$banner->name}}</p>
                                <h3>{{$banner->short_description}}</h3>
                                <a href="{{$banner->button_link}}">{{$banner->button_text}}</a>
                            </div>
                            <a href="{{$banner->button_link}}" class="overlay-link"></a>
                        </div>
                    </div>
                    @endif
                   
                </div>
            </div>
        </div>
        <!-- small banner end -->


        <!-- product-area -->
        <div class="product-area pb-50">
            <div class="container">
                <div class="row g-4 align-items-center">
                    @if ($banner=getBanner('home_place_six'))
                    <div class="col-lg-4">
                        <div class="col-12 wow fadeInDown" data-wow-delay=".25s">
                            <div class="site-heading mb-0 pe-2">
                                <span class="site-title-tagline">{{$banner->name}}</span>
                                <h2 class="site-title">{{$banner->short_description}}</h2>
                                <p>{!!$banner->description!!}
                                </p>
                                <a href="{{$banner->button_link}}" class="theme-btn mt-0">{{$banner->button_text}} <i class="fas fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    @endif
                    <div class="col-lg-8">
                        <div class="product-wrap wow fadeInUp" data-wow-delay=".25s">
                            <div class="product-slider2 owl-carousel owl-theme">
                                 @foreach ($premimums as $product)
                            @include('front_end.inc.product_card',$product)
                        @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- product-area end -->
        
        


        <!-- trending item -->
        <div class="product-area">
            <div class="container">
                <div class="row">
                    <div class="col-12 wow fadeInDown" data-wow-delay=".25s">
                        <div class="site-heading-inline">
                            <h2 class="site-title">New Arrivals</h2>
                            <a href="{{route('category.product',['type'=>'new-arrival'])}}">View More <i class="fas fa-angle-double-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="product-wrap wow fadeInUp" data-wow-delay=".25s">
                    <div class="product-slider owl-carousel owl-theme">
                       @foreach ($news as $product)
                            @include('front_end.inc.product_card',$product)
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        <!-- trending item end -->

        

        <!-- feature area -->
        <div class="feature-area pt-50 pb-50">
            <div class="container wow fadeInUp" data-wow-delay=".25s">
                <div class="feature-wrap">
                    <div class="row g-0">
                        <div class="col-12 col-md-6 col-lg-3">
                            <div class="feature-item">
                                <div class="feature-icon">
                                    <i class="fal fa-truck"></i>
                                </div>
                                <div class="feature-content">
                                    <h4>Free Delivery</h4>
                                    <p>Free delivery on all orders over AED 199</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 col-lg-3">
                            <div class="feature-item">
                                <div class="feature-icon">
                                    <i class="fal fa-sync"></i>
                                </div>
                                <div class="feature-content">
                                    <h4>Refunds</h4>
                                    <p>Refunds are only issued if the products are not delivered.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 col-lg-3">
                            <div class="feature-item">
                                <div class="feature-icon">
                                    <i class="fal fa-wallet"></i>
                                </div>
                                <div class="feature-content">
                                    <h4>Safe Payment</h4>
                                    <p>Your transactions are 100% secure with us</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 col-lg-3">
                            <div class="feature-item">
                                <div class="feature-icon">
                                    <i class="fal fa-headset"></i>
                                </div>
                                <div class="feature-content">
                                    <h4>24/7 Support</h4>
                                    <p>Got a question? We always have a support team to help us</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- feature area end -->


        <!-- video area -->
        {{-- <div class="video-area py-100">
            <div class="container">
                  @if ($banner=getBanner('home_place_seven'))
                <div class="row g-4 align-items-center">
                    <div class="col-lg-4">
                        <div class="site-heading mb-0 wow fadeInLeft" data-wow-delay=".25s">
                            <span class="site-title-tagline">{{$banner->name}}</span>
                            <h2 class="site-title">{{$banner->short_description}}</h2>
                            <p>
                               {!!$banner->description!!}
                            </p>
                            <a href="{{$banner->button_link}}" class="theme-btn mt-20">{{$banner->button_text}} <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                    <div class="col-lg-8">
                        <div class="video-content wow fadeInRight" data-wow-delay=".25s" style='background-image: url("{{$banner->banner_image}}")'>
                            <div class="row align-items-center">
                                <div class="col-lg-12">
                                    <div class="video-wrapper">
                                        <a class="play-btn popup-youtube" href="{{$banner->youtube_link}}">
                                            <i class="fas fa-play"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div> --}}
        <!-- video area end -->


        <!-- popular item -->
        <div class="product-area pb-50">
            <div class="container">
                <div class="row g-4">
                    @if ($banner=getBanner('home_place_eight'))
                    <div class="col-lg-3">
                        <div class="small-banner mt-2 wow fadeInLeft" data-wow-delay=".25s">
                            <div class="banner-item">
                                <img src="{{ $banner->banner_image }}" alt="{{$banner->name}}" style="height: 330px;object-fit:cover">
                            </div>
                        </div>
                    </div>
                    @endif
                    <div class="col-lg-9">
                        <div class="row">
                            <div class="col-12 wow fadeInDown" data-wow-delay=".25s">
                                <div class="site-heading-inline item-tab">
                                    <h2 class="site-title">Popular Items</h2>
                                  
                                    <ul class="nav nav-pills" id="item-tab" role="tablist">
                                        @foreach ($cats as $category)
                                            <li class="nav-item" role="presentation">
                                            <button class="nav-link {{$loop->iteration==1?'active':''}}" id="item-{{$category->id}}" data-bs-toggle="pill"
                                                data-bs-target="#pill-item-{{$category->id}}" type="button" role="tab"
                                                aria-controls="pill-item-{{$category->id}}" aria-selected="true">{{$category->name}}</button>
                                        </li> 
                                        @endforeach
                                       
                                        
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="tab-content wow fadeInUp" data-wow-delay=".25s" id="item-tabContent">
                             @foreach ($cats as $category)
                            <div class="tab-pane show {{$loop->iteration==1?'active':''}}" id="pill-item-{{$category->id}}" role="tabpanel" aria-labelledby="item-{{$category->id}}"
                                tabindex="0">
                                <div class="row g-4">
                                     @foreach ($category->products()->where('product_status',1)->where('popular',1)->where('deleted',0)->where('regular_price','!=',0)->limit(4)->get() as $product)
                         
                                    <div class="col-md-6 col-lg-3">
                                           @include('front_end.inc.product_card',$product)
                                    </div>
                        @endforeach  
                                </div>
                            </div>
                            @endforeach
                          
                           
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- popular item end -->


        <!-- big banner -->
        <div class="big-banner">
            <div class="container wow fadeInUp" data-wow-delay=".25s">
                          @if ($banner=getBanner('home_place_nine'))
                <div class="banner-wrap" style="background-image: url({{$banner->banner_image}});">
                    <div class="row">
                        <div class="col-lg-8 mx-auto">
                            <div class="banner-content">
                                <div class="banner-info">
                                    <h6>{{$banner->name}}</h6>
                                    <h2>{{$banner->short_description}}</h2>
                                    <p>{!!strip_tags($banner->description)!!}</p>
                                </div>
                                <a href="{{$banner->button_link}}" class="theme-btn">{{$banner->button_text}}<i class="fas fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                        @endif

            </div>
        </div>
        <!-- big banner end -->

        


        <!-- trending item -->
        <div class="product-area pt-50">
            <div class="container">
                <div class="row">
                    <div class="col-12 wow fadeInDown" data-wow-delay=".25s">
                        <div class="site-heading-inline">
                            <h2 class="site-title">Best Deal Item</h2>
                            <a href="{{route('category.product',['type'=>'best-seller'])}}">View More <i class="fas fa-angle-double-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="product-wrap wow fadeInUp" data-wow-delay=".25s">
                    <div class="product-slider owl-carousel owl-theme">
                        @foreach ($bestseller as $product)
                         
                                           @include('front_end.inc.product_card',$product)
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        <!-- trending item end -->

        <!-- funfact -->
        <div class="funfact pt-50">
            <div class="container">
                <div class="row g-5">
                    <div class="col-lg-5">
                        <div class="funfact-product wow fadeInLeft" data-wow-delay=".25s">
                            <ul class="nav nav-underline nav-justified mb-3" id="pills-tab-plist" role="tablist">
                                <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="pills-plist-tab1" data-bs-toggle="pill" data-bs-target="#pills-plist1" type="button" role="tab" aria-controls="pills-plist1" aria-selected="true">
                                    On Sale
                                </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                <button class="nav-link" id="pills-plist-tab2" data-bs-toggle="pill" data-bs-target="#pills-plist2" type="button" role="tab" aria-controls="pills-plist2" aria-selected="false">
                                    Best Seller
                                </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                <button class="nav-link" id="pills-plist-tab3" data-bs-toggle="pill" data-bs-target="#pills-plist3" type="button" role="tab" aria-controls="pills-plist3" aria-selected="false">
                                    Top Rated
                                </button>
                                </li>
                            </ul>
                            <div class="tab-content" id="pills-tabContent-plist">
                                <div class="tab-pane fade show active" id="pills-plist1" role="tabpanel" aria-labelledby="pills-plist-tab1" tabindex="0">
                                    <div class="product-list-box">
                                        @foreach ($onsale as $product)
                                  @include('front_end.inc.product_card2')
                                      @endforeach
                                        
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="pills-plist2" role="tabpanel" aria-labelledby="pills-plist-tab2" tabindex="0">
                                    <div class="product-list-box">
                                           @foreach ($best as $product)
                                  @include('front_end.inc.product_card2')
                                      @endforeach
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="pills-plist3" role="tabpanel" aria-labelledby="pills-plist-tab3" tabindex="0">
                                    <div class="product-list-box">
                                          @foreach ($toprated as $product)
                                  @include('front_end.inc.product_card2')
                                      @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="funfact-content wow fadeInRight" data-wow-delay=".25s">
                            <div class="site-heading">
                                <span class="site-title-tagline">Our Funfact</span>
                                <h2 class="site-title">Order the <span>Best Flowers Online in UAE</span> for Your Loved Ones.</h2>
                                <p>
                                    At Flowers Mart, you will find flower arrangements that would touch right to the heart. Our flowers are not only presents but they are tales, feelings, and recollections wrapped into charm. When looking for flowers near me, you'll discover Flowers Mart consistently rated as a leading result due to our reputation, delivery speed, and dedication to customer satisfaction.
                                </p>
                            </div>  
                            <!--<div class="site-heading">-->
                            <!--    <span class="site-title-tagline">Our Funfact</span>-->
                            <!--    <h2 class="site-title">We Are <span>Flowersmart, Amaze</span> With Perfect Gift.</h2>-->
                            <!--    <p>-->
                            <!--        There are many variations of passages available but the majority have suffered alteration in some -->
                            <!--        form by injected humour randomised words which don't look even If you are going to use a passage-->
                            <!--        you need to be sure there isn't anything embarrassing hidden in the middle of text-->
                            <!--        slightly making this the first true generator on the you are going to use a passage believable.-->
                            <!--    </p>-->
                            <!--</div>-->
                            <div class="row g-4">
                                <div class="col-lg-4 col-sm-6">
                                    <div class="counter-box">
                                        <div class="icon">
                                            <img src="{{ asset('') }}front_end/assets/img/icon/sale.svg" alt="">
                                        </div>
                                        <div class="counter-info">
                                            <div class="counter-amount">
                                                <span class="counter" data-count="+" data-to="50" data-speed="3000">50</span>
                                                <span class="counter-sign">k</span>
                                            </div>
                                            <h6 class="title">Total Sales </h6>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-sm-6">
                                    <div class="counter-box">
                                        <div class="icon">
                                            <img src="{{ asset('') }}front_end/assets/img/icon/rate.svg" alt="">
                                        </div>
                                        <div class="counter-info">
                                            <div class="counter-amount">
                                                <span class="counter" data-count="+" data-to="90" data-speed="3000">90</span>
                                                <span class="counter-sign">k</span>
                                            </div>
                                            <h6 class="title">Happy Clients</h6>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-sm-6">
                                    <div class="counter-box">
                                        <div class="icon">
                                            <img src="{{ asset('') }}front_end/assets/img/icon/employee.svg" alt="">
                                        </div>
                                        <div class="counter-info">
                                            <div class="counter-amount">
                                                <span class="counter" data-count="+" data-to="150" data-speed="3000">150</span>
                                                <span class="counter-sign">+</span>
                                            </div>
                                            <h6 class="title">Team Workers</h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- funfact end -->


        <!-- deal area -->
        <div class="deal-area deal-bg deal-negative py-100 pb-50">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 mx-auto wow fadeInDown" data-wow-delay=".25s">
                        <div class="site-heading text-center mb-2">
                            <h2 class="site-title text-white">Looking for the perfect blooms at the best price? 🌸</h2>
                            <p class="text-white">Check out our limited-time flower deals – fresh, fragrant, and up to 50% Of</p>
                        </div>
                    </div>
                </div>
                <div class="product-wrap wow fadeInUp" data-wow-delay=".25s">
                    <div class="col-lg-5 mx-auto">
                        <div class="deal-countdown">
                            <div class="countdown" data-countdown="{{today()->endofWeek()->format('Y/m/d')}}"></div>
                        </div>
                    </div>
                    <div class="product-slider owl-carousel owl-theme">
                       @foreach (App\Models\ProductModel::whereHas('product_category.category', function ($q) {
                            $q->where('active', 1)->where('deleted', 0);
                        })->where('deleted',0)->where('product_status',1)->where('is_bestdeal',1)->where('regular_price','!=',0)->get() as $product)
                                  @include('front_end.inc.product_card',$product)
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        <!-- deal area end -->

    



        <!-- testimonial area -->
        <div class="testimonial-area bg ts-bg pt-50 pb-50">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 mx-auto wow fadeInDown" data-wow-delay=".25s">
                        <div class="site-heading text-center">
                            <span class="site-title-tagline">Testimonials</span>
                            <h2 class="site-title">What Our Client <span>Say's</span> About Us</h2>
                        </div>
                    </div>
                </div>
                <div class="testimonial-slider owl-carousel owl-theme wow fadeInUp" data-wow-delay=".25s">
                    @foreach (App\Models\Testimonial::where(['deleted'=>0])->orderby('id','desc')->limit(6)->get() as $testimonial)
                  @include('front_end.inc.testimonial-card',$testimonial)
                        
                    @endforeach
                    
                </div>
            </div>
        </div>
        <!-- testimonial area end -->


        <!-- blog area -->
        <div class="blog-area pt-50 pb-50">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 mx-auto">
                        <div class="site-heading text-center">
                            <span class="site-title-tagline">Our Blog</span>
                            <h2 class="site-title">Our Latest News & <span>Blog</span></h2>
                        </div>
                    </div>
                </div>
                <div class="row g-4">
                    @foreach (App\Models\Blog::where(['active'=>1])->where(['deleted'=>0])->orderby('id','desc')->limit(3)->get() as $blog)
                        <div class="col-md-6 col-lg-4">
                  @include('front_end.inc.blog-item',$blog)
                    </div>
                    @endforeach
                    
               
                
                </div>
            </div>
        </div>
        <!-- blog area end -->


     @include('front_end.inc.newsletter')


        <!-- brand area -->
        <div class="brand-area bg pt-50 pb-30">
            <div class="container wow fadeInUp" data-wow-delay=".25s">
                <div class="row">
                    <div class="col-12">
                        <div class="text-center">
                            <h2 class="site-title">Trusted by over <span>4.5k+</span> companies</h2>
                        </div>
                    </div>
                </div>
                <div class="brand-slider owl-carousel owl-theme">
                    @foreach (App\Models\HomeLogo::where(['deleted'=>0])->orderby('id','desc')->get() as $logo)
                         <div class="brand-item">
                        <img src="{{$logo->image }}" alt="">
                    </div>
                    @endforeach
                   
                    {{-- <div class="brand-item">
                        <img src="{{ asset('') }}front_end/assets/img/brand/02.png" alt="">
                    </div>
                    <div class="brand-item">
                        <img src="{{ asset('') }}front_end/assets/img/brand/03.png" alt="">
                    </div>
                    <div class="brand-item">
                        <img src="{{ asset('') }}front_end/assets/img/brand/04.png" alt="">
                    </div>
                    <div class="brand-item">
                        <img src="{{ asset('') }}front_end/assets/img/brand/05.png" alt="">
                    </div>
                    <div class="brand-item">
                        <img src="{{ asset('') }}front_end/assets/img/brand/06.png" alt="">
                    </div> --}}
                </div>
                
            </div>
        </div>
        <!-- brand area end -->
        
         <!-- faq area -->
        <div class="faq-area pt-50 pb-30">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 mx-auto">
                        <div class="site-heading text-center">
                            <span class="site-title-tagline">FAQ's</span>
                            <h2 class="site-title">Frequently Asked <span>Question</span></h2>
                        </div>
                    </div>
                </div>
                <div class="row">
                    
                    <div class="col-12 col-sm-12 col-md-10 col-lg-10 mx-auto">
                        <div class="accordion" id="accordionExample">
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingOne">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                        <span><i class="far fa-question"></i></span> Do you provide same-day flower delivery in Dubai?
                                    </button>
                                </h2>
                                <div id="collapseOne" class="accordion-collapse collapse show"
                                    aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        Yes, we offer same-day and 50-minute flower delivery services.
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingTwo">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                        <span><i class="far fa-question"></i></span> Do you provide wedding bouquets for ordering?
                                    </button>
                                </h2>
                                <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo"
                                    data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        Yes, we provide customized wedding bouquets for your special day.
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingThree">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseThree" aria-expanded="false"
                                        aria-controls="collapseThree">
                                        <span><i class="far fa-question"></i></span> Which flowers do I have options for for urgent orders?
                                    </button>
                                </h2>
                                <div id="collapseThree" class="accordion-collapse collapse"
                                    aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        You can opt for roses, lilies, and others for urgent flower delivery.
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingFour">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseFour" aria-expanded="false"
                                        aria-controls="collapseFour">
                                        <span><i class="far fa-question"></i></span> Is Flower Mart available in all UAE cities?
                                    </button>
                                </h2>
                                <div id="collapseFour" class="accordion-collapse collapse"
                                    aria-labelledby="headingFour" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        Yes, Flowers Mart is available for delivery across UAE.
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingFive">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseFive" aria-expanded="false"
                                        aria-controls="collapseFive">
                                        <span><i class="far fa-question"></i></span> Can I send birthday flowers with a message?
                                    </button>
                                </h2>
                                <div id="collapseFive" class="accordion-collapse collapse"
                                    aria-labelledby="headingFive" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        Sure! Include your note in any birthday flowers order.
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingSix">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseSix" aria-expanded="false"
                                        aria-controls="collapseSix">
                                        <span><i class="far fa-question"></i></span> Are there flowers for corporate or personal events?
                                    </button>
                                </h2>
                                <div id="collapseSix" class="accordion-collapse collapse"
                                    aria-labelledby="headingSix" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        Yes, we have elegant flowers for event decoration and gifting.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- faq area end -->

    </main>
@endsection   