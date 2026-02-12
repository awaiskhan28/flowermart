
<!DOCTYPE html>
<html lang="en">
<head>
    <!-- meta tags -->
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="user-scalable=no, initial-scale=1, maximum-scale=1, minimum-scale=1, width=device-width, height=device-height, target-densitydpi=device-dpi" />
    @include('front_end.inc.seo')
    <!-- favicon -->
    <!-- <link rel="icon" type="image/x-icon" href="assets/img/logo/favicon.png"> -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="canonical" href="{{ url()->current() }}">
    <!-- css -->
    <link rel="stylesheet" href="{{ asset('') }}front_end/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('') }}front_end/assets/css/all-fontawesome.min.css">
    <link rel="stylesheet" href="{{ asset('') }}front_end/assets/css/animate.min.css">
    <link rel="stylesheet" href="{{ asset('') }}front_end/assets/css/magnific-popup.min.css">
    <link rel="stylesheet" href="{{ asset('') }}front_end/assets/css/owl.carousel.min.css">
    <link rel="stylesheet" href="{{ asset('') }}front_end/assets/css/jquery-ui.min.css">
    <link rel="stylesheet" href="{{ asset('') }}front_end/assets/css/flex-slider.min.css">
    <link rel="stylesheet" href="{{ asset('') }}front_end/assets/css/nice-select.min.css">
    <link rel="stylesheet" href="{{ asset('') }}front_end/assets/css/style.css">
    <link rel="stylesheet" href="{{ asset('') }}front_end/assets/css/custom.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    
    <link rel="apple-touch-icon" sizes="57x57" href="{{ asset('') }}front_end/assets/images/favicon/apple-icon-57x57.png">
    <link rel="apple-touch-icon" sizes="60x60" href="{{ asset('') }}front_end/assets/images/favicon/apple-icon-60x60.png">
    <link rel="apple-touch-icon" sizes="72x72" href="{{ asset('') }}front_end/assets/images/favicon/apple-icon-72x72.png">
    <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('') }}front_end/assets/images/favicon/apple-icon-76x76.png">
    <link rel="apple-touch-icon" sizes="114x114" href="{{ asset('') }}front_end/assets/images/favicon/apple-icon-114x114.png">
    <link rel="apple-touch-icon" sizes="120x120" href="{{ asset('') }}front_end/assets/images/favicon/apple-icon-120x120.png">
    <link rel="apple-touch-icon" sizes="144x144" href="{{ asset('') }}front_end/assets/images/favicon/apple-icon-144x144.png">
    <link rel="apple-touch-icon" sizes="152x152" href="{{ asset('') }}front_end/assets/images/favicon/apple-icon-152x152.png">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('') }}front_end/assets/images/favicon/apple-icon-180x180.png">
    <link rel="icon" type="image/png" sizes="192x192"  href="{{ asset('') }}front_end/assets/images/favicon/android-icon-192x192.png">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('') }}front_end/assets/images/favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="96x96" href="{{ asset('') }}front_end/assets/images/favicon/favicon-96x96.png">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('') }}front_end/assets/images/favicon/favicon-16x16.png">
    <link rel="manifest" href="/manifest.json">
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="msapplication-TileImage" content="{{ asset('') }}front_end/assets/images/favicon/ms-icon-144x144.png">
    <meta name="theme-color" content="#ffffff">
    
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-FK5ZDE5118"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
    
      gtag('config', 'G-FK5ZDE5118');
    </script>

    <style>
        .product-info{
            max-width: 75%;
        }
    </style>
     @yield('header')
     @stack('style')

     @yield('meta')

</head>

<body>

    <!-- preloader -->
    <!-- <div class="preloader">
        <div class="loader-ripple">
            <div></div>
            <div></div>
        </div>
    </div> -->
    <!-- preloader end -->


    <!-- header area -->
    <header class="header">

        <!-- header top -->
        <div class="header-top">
            <div class="container">
                <div class="header-top-wrapper">
                    <div class="row">
                        <div class="col-12 col-md-6 col-lg-6 col-xl-5">
                            <div class="header-top-left">
                                <ul class="header-top-list">
                                    <li><a href="#"><i class="far fa-envelopes"></i>
                                            <span class="__cf_email__" data-cfemail="{{$contactus->email}}">{{$contactus->email}}</span></a></li>
                                    <li><a href="tel:{{$contactus->mobile}}"><i class="far fa-headset"></i> {{$contactus->mobile}}</a>
                                    </li>
                                    <li class="help"><a href="{{route('contact')}}"><i class="far fa-comment-question"></i> Need Help?</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 col-lg-6 col-xl-7">
                            <div class="header-top-right">
                                <ul class="header-top-list">
                                    <li>
                                        @auth
                                        @if (Auth::user()->role==1)
    <a href="{{url('admin/dashboard')}}"><i class="far fa-sign-in"></i>Hi, {{Auth::user()->name}}</a>  
                                            @else 
    <a href="{{route('userdashboard')}}"><i class="far fa-sign-in"></i>Hi, {{Auth::user()->name}}</a>  
                                        @endif
                                      
                                        @endauth
                                        @guest
                                        <a href="{{route('login')}}"><i class="far fa-sign-in"></i> Login</a>    
                                        @endguest
                                        
                                    </li>
                                    {{-- <li>
                                        <div class="dropdown">
                                            <a href="#" class="dropdown-toggle" data-bs-toggle="dropdown"
                                                aria-expanded="false">
                                                <i class="far fa-usd"></i> AED 
                                            </a>
                                            <div class="dropdown-menu">
                                                <a class="dropdown-item" href="#">USD</a>
                                                <a class="dropdown-item" href="#">EUR</a>
                                                <a class="dropdown-item" href="#">AUD</a>
                                                <a class="dropdown-item" href="#">CUD</a>
                                            </div>
                                        </div>
                                    </li> --}}
                                    {{-- <li>
                                        <div class="dropdown">
                                            <a href="#" class="dropdown-toggle" data-bs-toggle="dropdown"
                                                aria-expanded="false">
                                                <i class="far fa-globe-americas"></i> EN
                                            </a>
                                            <div class="dropdown-menu">
                                                <a class="dropdown-item" href="#">EN</a>
                                                <a class="dropdown-item" href="#">FR</a>
                                                <a class="dropdown-item" href="#">DE</a>
                                                <a class="dropdown-item" href="#">RU</a>
                                            </div>
                                        </div>
                                    </li> --}}
                                    <li class="social">
                                        <div class="header-top-social">
                                            <span >Follow Us: </span>
                                            <a href="{{$contactus->facebook}}"><i class="fab fa-facebook"></i></a>
                                            <a href="{{$contactus->twitter}}"><i class="fab fa-x-twitter"></i></a>
                                            <a href="{{$contactus->instagram}}"><i class="fab fa-instagram"></i></a>
                                            <a href="{{$contactus->linkedin}}"><i class="fab fa-linkedin"></i></a>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- header top end -->

        <!-- navbar -->
        <div class="main-navigation">
            <nav class="navbar navbar-expand-lg">
                <div class="container position-relative">
                    <a class="navbar-brand" href="{{url('/')}}">
                        <img class="destop" src="{{ asset('') }}front_end/assets/images/logo.webp" alt="logo">
                        <img class="mobonly" src="{{ asset('') }}front_end/assets/images/logo.webp" alt="logo">
                    </a>
                    <div class="mobile-menu-right">
                        <div class="mobile-menu-btn">
                            <!--<a href="{{route('login')}}" class="nav-right-link"><i class="far fa-user"></i></a>-->
                            
                                    @auth
                                      
                                            <a href="{{route('userdashboard')}}" class="nav-right-link"><i class="far fa-user"></i></a>
                                        
                                      
                                        @endauth
                                        @guest 
                                        <a href="{{route('login')}}" class="nav-right-link"><i class="far fa-user"></i></a>
                                    @endguest
                            <!-- <a href="#" class="nav-right-link"><i
                                    class="far fa-heart"></i><span>2</span></a>
                            <a href="#" class="nav-right-link"><i
                                    class="far fa-shopping-bag"></i><span>5</span></a> -->
                        </div>
                        <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas"
                            data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar"
                            aria-label="Toggle navigation">
                            <span></span>
                            <span></span>
                            <span></span>
                        </button>
                    </div>
                    <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasNavbar"
                        aria-labelledby="offcanvasNavbarLabel">
                        <div class="offcanvas-header">
                            <a href="{{url('/')}}" class="offcanvas-brand" id="offcanvasNavbarLabel">
                                <img src="{{ asset('') }}front_end/assets/img/logo/logo.webp" alt="">
                            </a>
                            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"
                                aria-label="Close"></button>
                        </div>
                        <div class="offcanvas-body">
                            <div class="d-flex d-md-block flex-column flex-grow-1 justify-content-between h-100">
                                <ul class="navbar-nav justify-content-end flex-md-grow-1 pe-lg-5">
                                    <li class="nav-item dropdown">
                                        <a class="nav-link active" href="{{url('/')}}"><i class="far fa-house me-2"></i> Home</a>
                                        <!-- <ul class="dropdown-menu fade-down">
                                            <li><a class="dropdown-item" href="{{url('/')}}">Home Demo 01</a></li>
                                            <li><a class="dropdown-item" href="index-2.html">Home Demo 02</a></li>
                                            <li><a class="dropdown-item" href="index-3.html">Home Demo 03</a></li>
                                        </ul> -->
                                    </li>
                                    @foreach ($mainCategories as $maincategory)
                                          <li class="nav-item dropdown {{$maincategory->type==1?'mega-menu ':''}}">
                                        <a class="nav-link {{count($maincategory->categories)?'dropdown-toggle':''}}"data-bs-toggle="dropdown" >
                                           <img src="{{asset($maincategory->image)}}" alt="" width="20" height="20">  {{$maincategory->name}}</a> 
                                        @if (count($maincategory->categories()->where('active',1)->where('deleted',0)->get()))
                                        @if ($maincategory->type==2)
                                              <ul class="dropdown-menu fade-down">
                                                @foreach ($maincategory->categories()->where('active',1)->where('deleted',0)->get() as $category)
                                            <li><a class="dropdown-item" href="{{route('category.product',['slug'=>$category->slug])}}">{{$category->name}}</a></li>
                                            @endforeach
                                        </ul>
                                          @else                                            
                                        <div class="dropdown-menu fade-down">
                                            <div class="mega-content">
                                                <div class="container-fluid px-lg-0">
                                                    <div class="row">
                                                        @foreach ($maincategory->categories()->where('active',1)->get() as $category)
                                                             <div class="col-12 col-lg-2">
                                                            <a href="{{route('category.product',['slug'=>$category->slug])}}"><h5 class="mega-menu-title">{{$category->name}}</h5></a>
                                                            @if (count($category->children()->where('deleted',0)->where('active',1)->get()))
                                                                  <ul class="mega-menu-item">
                                                                    @foreach ($category->children()->where('deleted',0)->where('active',1)->get() as $children)
                                                                         <li><a class="dropdown-item" href="{{route('category.product',['slug'=>$children->slug])}}">{{$children->name}}</a></li>
                                                                    @endforeach
                                                               
                                                               
                                                            </ul>
                                                            @endif
                                                          
                                                        </div>
                                                        @endforeach
                                                       
                                                       
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @endif
                                        @endif

                                    </li>
                                    @endforeach
                                  
                                  
                                
                                    <li class="nav-item"><a class="nav-link" href="{{route('blogs')}}"><i class="far fa-table-list me-2"></i> Blog</a></li>
                                    <li class="nav-item"><a class="nav-link" href="{{route('contact')}}"><i class="far fa-headset me-2"></i> Contact</a></li>
                                </ul>
                                
                                <div class="mobonly">
                                    <span>Follow Us:</span>
                                    <div class="footer-social">
                                        <a href="{{$contactus->facebook}}"><i class="fab fa-facebook-f"></i></a>
                                        <a href="{{$contactus->twitter}}"><i class="fab fa-x-twitter"></i></a>
                                        <a href="{{$contactus->linkedin}}"><i class="fab fa-linkedin-in"></i></a>
                                         <a href="{{$contactus->linkedin}}"><i class="fab fa-linkedin"></i></a>
                                    </div>
                                </div>
                            </div>
                            <!-- nav-right -->
                            <div class="nav-right">
                                <ul class="nav-right-list">
                                    <li>
                                        <a href="#" class="list-link search-box-outer">
                                            <i class="far fa-search"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{route('wishlist')}}" class="list-link">
                                            <i class="far fa-heart"></i><span class="wishlist_count">{{getWishlistCount()}}</span>
                                        </a>
                                    </li>
                                    <li class="dropdown-cart">
                                        <a href="{{url('carts')}}" class="list-link shop-cart">
                                            <i class="far fa-shopping-bag" ></i><span class="cart_count">{{getCartCount()}}</span>
                                        </a>
                                        
                                        <div class="dropdown-cart-menu {{getCartCount()<1?'d-none':''}}" >
                                            <div class="dropdown-cart-header">
                                                <span><span class="cart_count">getCartCount()</span> Items</span>
                                                <a href="{{url('carts')}}">View Cart</a>
                                            </div>
                                            <ul class="dropdown-cart-list" id="dropdown-cart-list">
                                               
                                              
                                            </ul>
                                            <div class="dropdown-cart-bottom">
                                                <div class="dropdown-cart-total">
                                                    <span>Total</span>
                                                    <span class="total-amount" id="total-amount"></span>
                                                </div>
                                                <a href="{{url('checkout')}}" class="theme-btn">Checkout</a>
                                            </div>
                                        </div>
                                    </li>
                                </ul>
                            </div>


                            
                        </div>
                    </div>
                </div>
            </nav>
        </div>
        <!-- navbar end -->

    </header>
    <!-- header area end -->

     @yield('content')


      <!-- footer area -->
    <footer class="footer-area ft-bg">
        <div class="footer-widget">
            <div class="container">
                <div class="row footer-widget-wrapper pt-60 pb-40">
                    <div class="col-md-6 col-lg-3">
                        <div class="footer-widget-box about-us">
                            <a href="{{url('/')}}" class="footer-logo">
                                <img src="{{ asset('') }}front_end/assets/images/logo-white.webp" alt="Flowers Mart">
                            </a>
                            <!--<p class="mb-3">-->
                            <!--    We are many variations of the passages available but the majoro have suffered alteration-->
                            <!--    injected.-->
                            <!--</p>-->
                            <ul class="footer-contact">
                                <li><a href="tel:{{$contactus->mobile}}"><i class="far fa-phone"></i>{{$contactus->mobile}}</a></li>
                                <li><i class="far fa-map-marker-alt"></i>{{$contactus->location}}</li>
                                <li><a href="#"><i class="far fa-envelope"></i>
                                    {{$contactus->email}}</a>
                                </li>
                                <!--<li><i class="far fa-clock"></i>Mon-Fri (9.00AM - 8.00PM)</li>-->
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-2">
                        <div class="footer-widget-box list">
                            <h4 class="footer-widget-title">Quick Links</h4>
                            <ul class="footer-list">
                                <li><a href="{{route('about')}}">About Us</a></li>
                                {{-- <li><a href="{{route('delivery')}}">Delivery Info</a></li> --}}
                                <li><a href="{{route('contact')}}">Contact Us</a></li>
                                <li><a href="{{route('term')}}">Terms Of Service</a></li>
                                <li><a href="{{route('privacy')}}">Privacy policy</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-2">
                        <div class="footer-widget-box list">
                            <h4 class="footer-widget-title">Browse Category</h4>
                            <ul class="footer-list">
                                @foreach ($browseCategory as $category)
                                <li><a href="{{route('category.product',['slug'=>$category->slug])}}">{{$category->name}}</a></li>
                                @endforeach
                               
                            </ul>
                        </div>
                        {{-- @dd($listCityPages) --}}
                        <div class="footer-widget-box list">
                            <h4 class="footer-widget-title">City Pages</h4>
                            <ul class="footer-list">
                                @foreach ($listCityPages as $cityPage)
                                    <li><a href="{{$cityPage['url']}}">{{$cityPage['title']}}</a></li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-2">
                        <div class="footer-widget-box list">
                            <h4 class="footer-widget-title">Support Center</h4>
                            <ul class="footer-list">
                                <li><a href="{{route('faq')}}">FAQ's</a></li>
                                <li><a href="{{route('payment.policy')}}">Payment Policy</a></li>
                                <li><a href="{{route('contact')}}">Support Center</a></li>
                                <li><a href="{{route('return.policy')}}">Returns Policy</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="footer-widget-box list">
                            <h4 class="footer-widget-title">We Accept:</h4>
                            {{-- <p>Flowersmart App is now available on App Store & Google Play.</p>
                            <div class="footer-download">
                                <h5>Download Our Mobile App</h5>
                                <div class="footer-download-btn">
                                    <a href="#">
                                        <i class="fab fa-google-play"></i>
                                        <div class="download-btn-info">
                                            <span>Get It On</span>
                                            <h6>Google Play</h6>
                                        </div>
                                    </a>
                                    <a href="#">
                                        <i class="fab fa-app-store"></i>
                                        <div class="download-btn-info">
                                            <span>Get It On</span>
                                            <h6>App Store</h6>
                                        </div>
                                    </a>
                                </div>
                            </div> --}}
                            <div class="footer-payment">
                                {{-- <span></span> --}}
                                <img src="{{ asset('') }}front_end/assets/img/payment/visa.svg" alt="">
                                <img src="{{ asset('') }}front_end/assets/img/payment/mastercard.svg" alt="">
                                {{-- <img src="{{ asset('') }}front_end/assets/img/payment/amex.svg" alt="">
                                <img src="{{ asset('') }}front_end/assets/img/payment/discover.svg" alt="">
                                <img src="{{ asset('') }}front_end/assets/img/payment/paypal.svg" alt=""> --}}
                            </div>
                            <div class="footer-social d-block">
                                <span class="text-white d-block">Follow Us:</span>
                                    <div>
                                        <a href="{{$contactus->facebook}}"><i class="fab fa-facebook-f"></i></a>
                                        <a href="{{$contactus->twitter}}"><i class="fab fa-x-twitter"></i></a>
                                        <a href="{{$contactus->linkedin}}"><i class="fab fa-linkedin-in"></i></a>
                                        <a href="{{$contactus->linkedin}}"><i class="fab fa-linkedin"></i></a>
                                    </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="copyright">
            <div class="container">
                <div class="copyright-wrap">
                    <div class="row justify-content-center align-self-center">
                        <div class="col-12 col-lg-6 ">
                            <p class="copyright-text text-center">
                                &copy; Copyright <span id="date">{{date('Y')}}</span> <a href="{{url('/')}}"> FlowersMart </a> All Rights Reserved.
                            </p>
                        </div>
                        <!--<div class="col-12 col-lg-6 align-self-center">-->
                        <!--    <div class="footer-social">-->
                        <!--        <span class="text-white">Follow Us:</span>-->
                        <!--       <a href="{{$contactus->facebook}}"><i class="fab fa-facebook-f"></i></a>-->
                        <!--                <a href="{{$contactus->twitter}}"><i class="fab fa-x-twitter"></i></a>-->
                        <!--                <a href="{{$contactus->linkedin}}"><i class="fab fa-linkedin-in"></i></a>-->
                        <!--                 <a href="{{$contactus->linkedin}}"><i class="fab fa-linkedin"></i></a>-->
                        <!--    </div>-->
                        <!--</div>-->
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <!-- footer area end -->

    

<!-- Footer Bottom Bar -->

<div class="bottom-bar-wrap fixed-bottom">
    <div class="mobile-menu-btn">
        <a href="{{url('/')}}" class="nav-right-link  {{request()->path()=='/'?'active':''}}"><i class="far fa-house"></i></a>
        <a  href="javascript:void(0);" class="nav-right-link search-box-outer {{request()->path()=='products'?'active':''}}"><i class="far fa-search"></i></a>
        <a href="{{route('cart')}}" class="nav-right-link {{request()->path()=='carts'?'active':''}}"><i
                class="far fa-shopping-bag"></i><span class="cart_count">{{getCartCount()}}</span></a>
        <a href="{{route('wishlist')}}" class="nav-right-link {{request()->path()=='wishlist'?'active':''}}"><i
                class="far fa-heart"></i><span class="wishlist_count">{{getWishlistCount()}}</span></a>
                @auth()
 <a href="{{url('userdashboard')}}" class="nav-right-link  {{request()->path()=='userdashboard'?'active':''}}"><i class="far fa-user-circle"></i></a>
                @else
                     <a href="{{route('login')}}" class="nav-right-link  {{request()->path()=='login'?'active':''}}"><i class="far fa-user-circle"></i></a>
                @endauth
       
    </div>

</div>


<!-- Footer Bottom Bar -->


    <!-- scroll-top -->
    <button id="scroll-top"><i class="far fa-arrow-up-from-arc"></i></button>
    <!-- scroll-top end -->


    <!-- modal quick shop-->
    <div class="modal quickview fade" id="quickview" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="quickview" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"><i
                        class="far fa-xmark"></i></button>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">
                            <img src="" alt="#" id="product_thumbnail">
                        </div>
                        <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">
                            <div class="quickview-content">
                                <h4 class="quickview-title" id="product_title"></h4>
                                <div class="quickview-rating">
                                    <span  id="quick_rating"></span>
                                             
                                    <span class="rating-count"> (<span id="review_count"></span> Customer Reviews)</span>
                                </div>
                                <div class="quickview-price">
                                    <h5><span id="product_sale_price"></span>
                                        <span id="product_regular_price"></span></h5>
                                </div>
                                <ul class="quickview-list">
                                    {{-- <li>Brand:<span>Ricordi</span></li> --}}
                                    <li>Category:<span id="product_category"></span></li>
                                    <li>Stock:<span class="stock" id="product_stock"></span></li>
                                    {{-- <li>Code:<span>789FGSA</span></li> --}}
                                </ul>
                                <div class="quickview-cart">
                                    <a  data-id="" class="theme-btn add-to-cart" id="model_add_to_cart">Add to cart</a>
                                </div>
                                {{-- <div class="quickview-social">
                                    <span>Share:</span>
                                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                                    <a href="#"><i class="fab fa-x-twitter"></i></a>
                                    <a href="#"><i class="fab fa-pinterest-p"></i></a>
                                    <a href="#"><i class="fab fa-instagram"></i></a>
                                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                                </div> --}}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- modal quick shop end -->

    
   <!-- popup search -->
    <div class="search-popup">
        <button class="close-search"><span class="far fa-times"></span></button>
        <form action="{{route('search.product')}}">
            <div class="form-group">
                <input type="search" name="search" class="form-control" placeholder="Search Here..." required>
                <button type="submit"><i class="far fa-search"></i></button>
            </div>
        </form>
    </div>
    <!-- popup search end -->


    <a class="c-btn-phone" href="tel:{{$contactus->mobile}}" aria-label="Phone Number">
        <span class="fa-solid fa-phone-volume" style="color: #fff; font-size: 24px;"></span>
    </a>
    <a class="c-btn-whatsapp" href="https://api.whatsapp.com/send?phone={{$contactus->whatsapp}}&text=Hi%2C%20I%20want%20to%20enquire%20about%20FlowersMart" aria-label="Whatsapp">
    <!--<a class="c-btn-whatsapp" href="https://api.whatsapp.com/send?phone={{$contactus->whatsapp}}" aria-label="Whatsapp">-->
        <span class="fa-brands fa-whatsapp" style="color: #fff; font-size: 24px;"></span>
    </a>
    <a class="c-btn-mail" href="mailto:{{$contactus->email}}" aria-label="Email">
        <span class="fa-solid fa-envelope" style="color: #fff; font-size: 24px;"></span>
    </a>

    <!-- js -->
    <!-- <script data-cfasync="false" src="../cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script> -->
    <script src="{{ asset('') }}front_end/assets/js/jquery-3.7.1.min.js"></script>
    <script src="{{ asset('') }}front_end/assets/js/modernizr.min.js"></script>
    <script src="{{ asset('') }}front_end/assets/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('') }}front_end/assets/js/imagesloaded.pkgd.min.js"></script>
    <script src="{{ asset('') }}front_end/assets/js/jquery.magnific-popup.min.js"></script>
    <script src="{{ asset('') }}front_end/assets/js/isotope.pkgd.min.js"></script>
    <script src="{{ asset('') }}front_end/assets/js/jquery.appear.min.js"></script>
    <script src="{{ asset('') }}front_end/assets/js/jquery.easing.min.js"></script>
    <script src="{{ asset('') }}front_end/assets/js/owl.carousel.min.js"></script>
    <script src="{{ asset('') }}front_end/assets/js/counter-up.js"></script>
    <script src="{{ asset('') }}front_end/assets/js/jquery-ui.min.js"></script>
    <script src="{{ asset('') }}front_end/assets/js/jquery.nice-select.min.js"></script>
    <script src="{{ asset('') }}front_end/assets/js/countdown.min.js"></script>
<script src="{{asset('front_end\assets\js\flex-slider.js')}}"></script>

    <script src="{{ asset('') }}front_end/assets/js/wow.min.js"></script>
    <script src="{{ asset('') }}front_end/assets/js/main.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    @stack('script')
    <script>
  $(document).ready(function(){
  $(document).on('click', '.quickview-btn', function(e){
    e.preventDefault();

    var $productImgDiv = $(this).closest('.product-img');

    var thumbnail = $productImgDiv.data('thumbnail');
    var name = $productImgDiv.data('name');
    var regularPrice = $productImgDiv.data('regular_price');
    var salePrice = $productImgDiv.data('sale_price');
    var stock = $productImgDiv.data('stock');
    var category = $productImgDiv.data('category');
    var review_count = $productImgDiv.data('review_count');
    var quick_rating = $productImgDiv.data('quick_rating');
    var id = $productImgDiv.data('id');

    // Update modal content
    $('#product_thumbnail').attr('src', thumbnail).attr('alt', name);
    $('#product_title').text(name);
    $('#review_count').text(review_count);
    $('#quick_rating').html(quick_rating);
    $('#model_add_to_cart').attr('data-id', id);

    if(salePrice && parseFloat(salePrice) < parseFloat(regularPrice)){
      $('#product_sale_price').text(`AED ${salePrice}`).show();
    $('#product_regular_price')
        .text(`AED ${regularPrice}`)
        .css('text-decoration', 'line-through'); 
    } else {
      $('#product_sale_price').hide();
      $('#product_regular_price').text(`AED ${regularPrice}`).css('text-decoration', 'none');
    }

    $('#product_stock').text(stock).removeClass('text-danger');
    if(stock.toLowerCase() === 'out of stock'){
      $('#product_stock').addClass('text-danger');
    }

    $('#product_category').text(category);

  });
});

    </script>

    <script>
        
    // $(document).on('touchstart click', '.add-to-cart', function(e) {
    //     if (e.type === 'touchstart') {
    //         e.preventDefault(); // Prevents the delayed click on iOS
    //     }
    //     alert("010040"); // Runs only once
    // });
    
$(document).ready(function () {
    updateCartDropdown();

    // Add to Cart
    // $(document).on('click','.add-to-cart', function (e) {
    //     e.preventDefault();
    //     var productId = $(this).data('id');
    //     var quantity = $('#quantity').val()??1;


    //     $.ajax({
    //         url: "{{route('addtocart')}}", // Your route here
    //         type: 'POST',
    //         data: {
    //             _token: '{{ csrf_token() }}',
    //             product_id: productId,
    //              quantity:quantity,
    //         },
    //         success: function (response) {
    //             if (response.status) {
    //             toastr.success(response.message);
               
                    
    //             }else{
    //             toastr.error(response.message);

    //             }
    //             updateCartDropdown()
    //             // optionally update cart count or UI here
    //         },
    //         error: function (xhr) {
    //             toastr.error('Failed to add to cart.');
    //         }
    //     });
    // });
    
    $(document).on('touchstart click', '.add-to-cart', function(e) {
        e.preventDefault();
        // Only process if it's not a duplicate event
        if (e.type === 'click' && $(this).data('touchstart')) {
            $(this).removeData('touchstart');
            return;
        }
        
        if (e.type === 'touchstart') {
            $(this).data('touchstart', true);
        }
        
        var productId = $(this).data('id');
        var quantity = $('#quantity').val() || 1;
    
        $.ajax({
            url: "{{route('addtocart')}}",
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                product_id: productId,
                quantity: quantity,
            },
            success: function(response) {
                if (response.status) {
                    toastr.success(response.message);
                } else {
                    toastr.error(response.message);
                }
                updateCartDropdown();
            },
            error: function(xhr) {
                toastr.error('Failed to add to cart.');
            }
        });
    });

    function updateCartDropdown() {
    $.ajax({
        url: "{{url('getcart')}}",
        method: 'GET',
        success: function(response) {
            $('.cart_count').text(response.count);
            if (response.count>=1) {
             $('.dropdown-cart-menu').removeClass('d-none')
                
            }else{
             $('.dropdown-cart-menu').addClass('d-none')

            }

            let cartList = '';
            response.items.forEach(function(item) {
                cartList += `
                    <li>
                        <div class="dropdown-cart-item">
                            <div class="cart-img">
                                <a href="${item.link}"><img src="${item.image}" alt="${item.name}"></a>
                            </div>
                            <div class="cart-info">
                                <h4><a href="${item.link}">${item.name}</a></h4>
                                <p class="cart-qty">${item.quantity}x ${item.price} = <span class="cart-amount">AED ${(item.price * item.quantity).toFixed(2)}</span></p>
                            </div>
                            <a href="#" class="cart-remove" data-id="${item.id}"><i class="far fa-times-circle"></i></a>
                        </div>
                    </li>`;
            });

            $('.dropdown-cart-list').html(cartList);
            $('.total-amount').text(`AED ${response.total.toFixed(2)}`);
            
            // 👉 If we're on the cart page, update the full cart table too
            if ($('#cart-table-body').length) {
               
                renderFullCartTable(response);
            }
        }
    });
}

$(document).on('click', '.cart-remove', function(e) {
    e.preventDefault();

    let itemId = $(this).data('id');
    if (!itemId) return;

    $.ajax({
        url: "{{url('/cart/remove')}}/"+itemId,
        method: 'DELETE',
        data: {
            _token: $('meta[name="csrf-token"]').attr('content'),
        },
        success: function(response) {
            if (response.status) {
                updateCartDropdown(); // Refresh the cart
                toastr.success(response.message)
            } else {
                toastr.error(response.message || 'Could not remove item');
            }
        },
        error: function() {
            toastr.error('Error removing item from cart.');
        }
    });
});



  
    // Update quantity (increment/decrement)
    $(document).on('click', '#cart-table-body .plus-btn, #cart-table-body .minus-btn', function () {
        const button = $(this);
        const id = button.data('id');
        const isIncrement = button.hasClass('plus-btn');

        const input = button.siblings('.quantity');
        let quantity = parseInt(input.val());
        if (quantity<=1&&!isIncrement) {
            return false;
        }

        quantity = isIncrement ? quantity + 1 : Math.max(1, quantity - 1);

        $.ajax({
            url: `{{url('/cart/update')}}/${id}`,
            method: 'POST',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                quantity: quantity
            },
            success: function (res) {
                if (res.status==1) {
                    toastr.success(res.message)
                } else {
                    toastr.error(res.message || 'Could not update quantity.');
                }
                 updateCartDropdown(); // refresh both mini and full cart

            },
            error: function () {
                toastr.error('Something went wrong.');
            }
        });
    });

            function renderFullCartTable(response) {
                items=response.items
    let rows = '';
    let path="{{request()->path()}}"
    
    if (items.length == 0) {
      rows= emptyContent('Cart')
        $('.htmlc').html(rows)
    } else {
        items.forEach(function(item) {
            const subtotal = item.quantity * item.price;
            let qtyy;
            let removeCart;
            if (path=='checkout') {
              qtyy=` <div class="shop-cart-qty">
                            <input class="quantity" type="text" value="${item.quantity}" disabled>
                        </div>`;
                         removeCart=``;
            }else{
              removeCart=`
                        <a href="#" class="shop-cart-remove cart-remove" data-id="${item.id}"><i class="far fa-times"></i></a>`;
 qtyy=` <div class="shop-cart-qty">
                            <button ${item.quantity<=1?'disabled':''} class="minus-btn" data-id="${item.id}"><i class="fal fa-minus" ></i></button>
                            <input class="quantity" type="text" value="${item.quantity}" disabled>
                            <button class="plus-btn" data-id="${item.id}"><i class="fal fa-plus"></i></button>
                        </div>`;
            }
            rows += `
                <tr>
                    <td>
                        <div class="shop-cart-img">
                            <a href="${item.link}"><img src="${item.image}" alt="${item.name}"></a>
                        </div>
                    </td>
                    <td>
                        <div class="shop-cart-content">
                            <h5 class="shop-cart-name"><a href="${item.link}">${item.name}</a></h5>
                        </div>
                    </td>
                    <td>
                        <div class="shop-cart-price">
                            <span>AED ${item.price.toLocaleString()}</span>
                        </div>
                    </td>
                    <td>
                       ${qtyy}
                    </td>
                    <td>
                        <div class="shop-cart-subtotal">
                            <span>AED ${subtotal.toLocaleString()}</span>
                        </div>
                    </td>
                    <td>
                        ${removeCart}
                    </td>
                </tr>`;
        });
    }

    $('#cart-table-body').html(rows);

    let total = 0;
items.forEach(function(item) {
    total += item.price * item.quantity;
});

// Set totals in summary (you can fetch discount, tax from API if needed)
const discount = response.discount;
const shipping = response.shipping;
const taxes = response.tax; // Example: 5% tax
const grandTotal = parseInt(total) - parseInt(discount) + parseInt(shipping) + parseInt(taxes);
let discountHtml='';
if (discount != 0) {
    discountHtml = `<li><strong>Discount:</strong> <span>AED ${discount.toLocaleString()}</span></li>`;
}

$('.shop-cart-summary1').html(`
    <h5>Cart Summary</h5>
    <ul>
        <li><strong>Sub Total:</strong> <span>AED ${total.toLocaleString()}</span></li>
        ${discountHtml}
        <li><strong>Shipping:</strong> <span> ${shipping === 0 ? 'Free' : 'AED ' + shipping.toLocaleString()}</span></li>
        <li><strong>Taxes:</strong> <span>AED ${taxes.toLocaleString()}</span></li>
        <li class="shop-cart-total"><strong>Total:</strong> <span>AED ${grandTotal.toLocaleString()}</span></li>
    </ul>
    <div class="text-end mt-40">
        <a href="{{url('/checkout')}}" class="theme-btn w-100">Checkout Now<i class="fas fa-arrow-right"></i></a>
    </div>
`);
}


        
    $(document).on('click','#apply-coupon', function () {
        let coupon = $('#coupon-code').val();

        if (!coupon) {
            toastr.error("Please enter a coupon code");
            return;
        }

        $.ajax({
            url: "{{ route('apply.coupon') }}", // route in web.php
            type: "POST",
            data: {
                _token: '{{ csrf_token() }}',
                coupon: coupon
            },
            success: function (response) {
                if (response.success) {
                // $('#couponArea').html(response.html); // update coupon box
                //  updateCartDropdown();
location.reload(true)
                } else {
                    toastr.error(response.message);
                }
            },
            error: function () {
                toastr.error("Something went wrong.");
            }
        });
    });

    // Remove coupon
$(document).on('click', '#removeCouponBtn', function () {
    $.ajax({
        type: 'POST',
        url: '{{ route("remove.coupon") }}',
        data: { _token: '{{ csrf_token() }}' },
        success: function (res) {
            if (res.success) {
                 location.reload(true)

                toastr.success(res.message);
                $('#couponArea').html(res.html); // reset to input form
                $('.shop-cart-summary').html(res.cart_summary); // optional
            } else {
                toastr.error(res.message);
            }
        }
    });
});
})


$(document).on('click','.add-to-wishlist', function (e) {
    @if (!Auth::check()) 
        location.href="{{url('/login')}}"
        return false;
    @endif
    e.preventDefault();
    let product_id = $(this).data('product');
    console.log(product_id);
    $.ajax({
        url: "{{url('/wishlist')}}",
        method: 'POST',
        data: {
            product_id:product_id,
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        success: function (response) {
            toastr.success(response.message);
            $('.wishlist_count').html(response.count)
        },
        error: function (xhr) {
            toastr.error(xhr.responseJSON.message);
        }
    });
});



</script>



<script>
        @if (Session::has('messege')) //toatser
            var type = "{{ Session::get('alert-type', 'info') }}"
            switch (type) {
                case 'info':
                    toastr.info("{{ Session::get('messege') }}");
                    break;
                case 'success':
                    toastr.success("{{ Session::get('messege') }}");
                    break;
                case 'warning':
                    toastr.warning("{{ Session::get('messege') }}");
                    break;
                case 'error':
                    toastr.error("{{ Session::get('messege') }}");
                    break;
            }
        @endif
       
        function emptyContent(text){
            
        let   rows = `
            <div class="col-12">

               


                <div class="empty-area">
                    <img class="img-empt mb-4" src="{{asset('front_end/assets/images/placeholder/empty-cart.webp')}}" alt="Empty Cart">
                    <h2 class="title-empt mb-3">💐 Your ${text} Needs a Little More Petal Power!</h2>
                    <p class="txt-empt">Oops! Looks like you haven’t added any blooms or gifts yet.</p>
                    <a href="{{url('/')}}" class="theme-btn mt-30">Shop Fresh Flowers <i class="fas fa-arrow-right"></i></a>
                </div>
        </div>`;
        return rows;
        }
    </script>

    
<script>
$(document).ready(function() {
  $('#newsletterForm').on('submit', function(e) {
    e.preventDefault();

    const email = $('#newsletterEmail').val();

    if (!email) {
      toastr.error('Please enter your email.');
      return;
    }

    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
      toastr.error('Please enter a valid email.');
      return;
    }

    $.ajax({
      url: "{{url('subscribe')}}",
      method: 'POST',
      data: { email: email },
      headers: {
        'X-CSRF-TOKEN': '{{ csrf_token() }}'
      },
      success: function(response) {
        toastr.success('Subscribed successfully!');
        $('#newsletterEmail').val('');
      },
      error: function(xhr) {
        if (xhr.status === 422) {
          const errors = xhr.responseJSON.errors;
          if (errors && errors.email && errors.email.length > 0) {
            toastr.error(errors.email[0]);
          } else {
            toastr.error('Validation error occurred.');
          }
        } else {
          let msg = 'Something went wrong.';
          if (xhr.responseJSON && xhr.responseJSON.message) {
            msg = xhr.responseJSON.message;
          }
          toastr.error(msg);
        }
      }
    });
  });
});

</script>

</body>

</html>