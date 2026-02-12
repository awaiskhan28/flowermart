@extends('front_end.template.layout')
@section('content')

   <main class="main">

        <!-- breadcrumb -->
        <div class="site-breadcrumb">
            <div class="site-breadcrumb-bg" style="background: url({{asset('front_end/assets/img/breadcrumb/breadcrumb.webp')}})"></div>
            <div class="container">
                <div class="site-breadcrumb-wrap">
                    <h4 class="breadcrumb-title">About Us</h4>
                    <ul class="breadcrumb-menu">
                        <li><a href="{{url('/')}}"><i class="far fa-home"></i> Home</a></li>
                        <li class="active">About Us</li>
                    </ul>
                </div>
            </div>
        </div>
        <!-- breadcrumb end -->


     <!-- about area -->
<div class="about-area py-120">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="about-left wow fadeInLeft" data-wow-delay=".25s">
                    <div class="about-img">
                        <div class="img-1">
                            <img src="{{ asset($about['img1']) }}" alt="">
                        </div>
                        <img class="img-2" src="{{ asset($about['img2']) }}" alt="">
                        <img class="img-3" src="{{ asset($about['img3']) }}" alt="">
                    </div>
                    <div class="about-experience">
                        <div class="about-experience-icon">
                            <img src="{{asset('front_end/assets/img/icon/experience.svg')}}" alt="">
                        </div>
                        <b>{{ $about['experience_years'] }} Years Of <br> Experience</b>
                    </div>
                    <div class="about-shape">
                        <img src="assets/img/shape/01.png" alt="">
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="about-right wow fadeInRight" data-wow-delay=".25s">
                    <div class="site-heading mb-3">
                        <span class="site-title-tagline justify-content-start">
                            <i class="flaticon-drive"></i> {!! $about['title_tagline'] !!}
                        </span>
                        <h2 class="site-title">
                            {!! $about['title'] !!}
                        </h2>
                    </div>
                    <p>
                        {!! $about['description'] !!}
                    </p>
                    <div class="about-list">
                        <ul>
                            @foreach($about['features'] as $feature)
                                <li><i class="fas fa-check-double"></i> {{ $feature }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <!--<a href="{{$about['button_link']}}" class="theme-btn mt-4">{{$about['button_text']}}<i-->
                    <!--        class="fas fa-arrow-right"></i></a>-->
                </div>
            </div>
        </div>
    </div>
</div>
<!-- about area end -->

<!-- counter area -->
<div class="counter-area pt-50 pb-50">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-sm-6">
                <div class="counter-box">
                    <div class="icon">
                        <img src="{{asset('front_end/assets/img/icon/sale.svg')}}" alt="">
                    </div>
                    <div class="counter-info">
                        <div class="counter-amount">
                            <span class="counter" data-count="+" data-to="{{ $counters['total_sales'] }}" data-speed="3000">{{ $counters['total_sales'] }}</span>
                            <span class="counter-sign">k</span>
                        </div>
                        <h6 class="title">Total Sales </h6>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6">
                <div class="counter-box">
                    <div class="icon">
                        <img src="{{asset('front_end/assets/img/icon/rate.svg')}}" alt="">
                    </div>
                    <div class="counter-info">
                        <div class="counter-amount">
                            <span class="counter" data-count="+" data-to="{{ $counters['happy_clients'] }}" data-speed="3000">{{ $counters['happy_clients'] }}</span>
                            <span class="counter-sign">k</span>
                        </div>
                        <h6 class="title">Happy Clients</h6>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6">
                <div class="counter-box">
                    <div class="icon">
                        <img src="{{asset('front_end/assets/img/icon/employee.svg')}}" alt="">
                    </div>
                    <div class="counter-info">
                        <div class="counter-amount">
                            <span class="counter" data-count="+" data-to="{{ $counters['team_workers'] }}" data-speed="3000">{{ $counters['team_workers'] }}</span>
                            <span class="counter-sign">+</span>
                        </div>
                        <h6 class="title">Team Workers</h6>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6">
                <div class="counter-box">
                    <div class="icon">
                        <img src="{{asset('front_end/assets/img/icon/award.svg')}}" alt="">
                    </div>
                    <div class="counter-info">
                        <div class="counter-amount">
                            <span class="counter" data-count="+" data-to="{{ $counters['win_awards'] }}" data-speed="3000">{{ $counters['win_awards'] }}</span>
                            <span class="counter-sign">+</span>
                        </div>
                        <h6 class="title">Win Awards</h6>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- counter area end -->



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


        <!-- testimonial area -->
      <div class="testimonial-area bg ts-bg py-90">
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
              </div>
            </div>
        </div>
        <!-- brand area end -->

    </main>

@endsection