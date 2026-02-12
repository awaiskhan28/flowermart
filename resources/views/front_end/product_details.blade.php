@extends('front_end.template.layout')
@section('content')
    @php
        $regular_price = $product->regular_price;
        $sale_price = $product->sale_price;
        $discount = $regular_price - $sale_price;
        $discount_percent = ($discount / $regular_price) * 100;
        $out_of_stock = $product->stock_quantity;
        $array = App\Models\ProductModel::getProductCategories($product->id);
        $categories = implode(',', $array->pluck('name')->toArray());

        $categoryIds = $product->categories->pluck('id');

        $relatedProducts = App\Models\ProductModel::whereHas('categories', function ($query) use ($categoryIds) {
            $query->whereIn('id', $categoryIds);
        })
            ->where('id', '!=', $product->id)
            ->where('deleted', 0)
            ->distinct()
            ->latest()
            ->take(4)
            ->get();

        $seo = $product;

    @endphp
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@6.0/dist/fancybox/fancybox.css" />
    <main class="main">

        <!-- breadcrumb -->
        <div class="site-breadcrumb">
            <div class="site-breadcrumb-bg" style="background: url({{asset('front_end/assets/img/breadcrumb/breadcrumb.webp')}})">
            </div>
            <div class="container">
                <div class="site-breadcrumb-wrap">
                    <h1 class="breadcrumb-title">{{ $product->product_name }}</h1>
                    <ul class="breadcrumb-menu">
                        <li><a href="/"><i class="far fa-home"></i> Home</a></li>
                        <li class="active">{{ $product->product_name }}</li>
                    </ul>
                </div>
            </div>
        </div>
        <!-- breadcrumb end -->


        <!-- shop single -->
        <div class="shop-single py-90">
            <div class="container">
                <div class="row">
                    <div class="col-md-12 col-lg-6 col-xxl-5">
                        <div class="shop-single-gallery">
                            @if ($product->video)
                                <a class="shop-single-video popup-youtube"
                                    href="{{ get_uploaded_image_url($product->video, 'product_image_upload_dir') }}"
                                    data-tooltip="tooltip" title="Watch Video">
                                    <i class="far fa-play"></i>
                                </a>
                            @endif
                            
                            
                            

                            
                               @php
                                    $images=json_decode($product->product_image ?? '') ?? [];
                                @endphp
                                @if (count($images)>1)
                                   <div class="flexslider-thumbnails">
                                <ul class="slides d-flex">
                                    @foreach ( $images as $img)
                                        <li data-thumb="{{ get_uploaded_image_url($img, 'product_image_upload_dir') }}">
                                            <a href="{{ get_uploaded_image_url($img, 'product_image_upload_dir') }}"
                                                data-fancybox="gallery">
                                                <img src="{{ get_uploaded_image_url($img, 'product_image_upload_dir') }}" alt="{{$product->img_alt??$product->product_name}}">
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                                </div>
                                @else
                                    <a href="{{ get_uploaded_image_url($images[0]??'', 'product_image_upload_dir') }}" class="single-product-details"
                                                data-fancybox="gallery">
                                                <img src="{{ get_uploaded_image_url($images[0]??'', 'product_image_upload_dir') }}" class="img-fluid rounded" alt="{{$product->img_alt??$product->product_name}}">
                                            </a>
                                @endif

                            
                        </div>
                    </div>
                    <div class="col-md-12 col-lg-6 col-xxl-6">
                        <div class="shop-single-info">
                            <h2 class="shop-single-title">{{ $product->product_name }}</h2>
                            <div class="shop-single-rating">

                                @for ($i = 0; $i < (int) $product->reviews()->avg('rating'); $i++)
                                    <i class="fas fa-star"></i>
                                @endfor

                                @for ($i = 0; $i < 5 - (int) $product->reviews()->avg('rating'); $i++)
                                    <i class="far fa-star"></i>
                                @endfor
                                <span class="rating-count"> ({{ count($product->reviews) }} Customer Reviews)</span>
                            </div>

                            @if ($discount > 0)
                                <div class="shop-single-price">
                                    <del>AED {{ $regular_price }}</del>
                                    <span class="amount">AED {{ $sale_price }}</span>
                                    <span class="discount-percentage">{{ (int) $discount_percent }}% Off</span>
                                </div>
                            @else
                                <div class="shop-single-price">
                                    <span class="amount">AED {{ $regular_price }}</span>
                                </div>
                            @endif

                            <p class="mb-3">
                                {!! $product->product_desc_short !!}
                            </p>
                            <div class="shop-single-cs">
                                <div class="row">
                                    <div class="col-md-3 col-lg-4 col-xl-3">
                                        <div class="shop-single-size">
                                            <h6>Quantity</h6>
                                            <div class="shop-cart-qty">
                                                <button class="minus-btn"><i class="fal fa-minus"></i></button>
                                                <input class="quantity" id="quantity" type="text" value="1"
                                                    disabled="">
                                                <button class="plus-btn"><i class="fal fa-plus"></i></button>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <div class="shop-single-sortinfo">
                                <ul>
                                    <li>Stock:
                                        @if ($out_of_stock > 0)
                                            <span>Available</span>
                                        @else
                                            <span class="text-danger">Out of stock</span>
                                        @endif

                                    </li>
                                    <li>Category: <span>{{ $categories }}</span></li>
                                    {{-- <li>Tags: <a href="#">Gifts</a>,<a href="#">Watch</a>,<a href="#">Modern</a>,<a href="#">Shop</a></li> --}}
                                </ul>
                            </div>
                            <div class="shop-single-action">
                                <div class="row align-items-center">
                                    <div class="col-md-6 col-lg-12 col-xl-6">
                                        <div class="shop-single-btn">
                                            <a href="#" class="theme-btn add-to-cart" data-id="{{ $product->id }}">
                                                <span class="far fa-shopping-bag"></span> Add To Cart
                                            </a>

                                            <a href="#" class="theme-btn theme-btn2 add-to-wishlist"
                                                data-product="{{ $product->id }}" data-tooltip="tooltip"
                                                title="Add To Wishlist">
                                                <span class="far fa-heart"></span>
                                            </a>
                                            <!-- <a href="#" class="theme-btn theme-btn2" data-tooltip="tooltip" title="Add To Compare"><span class="far fa-arrows-repeat"></span></a> -->
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-12 col-xl-6">
                                        @php
                                            $productUrl = urlencode(request()->fullUrl());
                                            $productTitle = urlencode($product->product_name ?? 'Check this out!');
                                        @endphp

                                        <div class="shop-single-share">
                                            <span>Share:</span>
                                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ $productUrl }}"
                                                target="_blank" title="Share on Facebook">
                                                <i class="fab fa-facebook-f"></i>
                                            </a>
                                            <a href="https://twitter.com/intent/tweet?url={{ $productUrl }}&text={{ $productTitle }}"
                                                target="_blank" title="Share on Twitter">
                                                <i class="fab fa-x-twitter"></i>
                                            </a>
                                            <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ $productUrl }}&title={{ $productTitle }}"
                                                target="_blank" title="Share on LinkedIn">
                                                <i class="fab fa-linkedin-in"></i>
                                            </a>
                                            <a href="https://pinterest.com/pin/create/button/?url={{ $productUrl }}&description={{ $productTitle }}"
                                                target="_blank" title="Share on Pinterest">
                                                <i class="fab fa-pinterest-p"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- shop single details -->
                <div class="shop-single-details">
                    <nav>
                        <div class="nav nav-tabs" id="nav-tab" role="tablist">
                            <button class="nav-link active" id="nav-tab1" data-bs-toggle="tab" data-bs-target="#tab1"
                                type="button" role="tab" aria-controls="tab1"
                                aria-selected="true">Description</button>
                            <button class="nav-link" id="nav-tab2" data-bs-toggle="tab" data-bs-target="#tab2"
                                type="button" role="tab" aria-controls="tab2" aria-selected="false">Additional
                                Info</button>
                            <button class="nav-link" id="nav-tab3" data-bs-toggle="tab" data-bs-target="#tab3"
                                type="button" role="tab" aria-controls="tab3" aria-selected="false">Reviews
                                ({{ count($product->reviews) }})</button>
                        </div>
                    </nav>
                    <div class="tab-content" id="nav-tabContent">
                        <div class="tab-pane fade show active" id="tab1" role="tabpanel"
                            aria-labelledby="nav-tab1">
                            <div class="shop-single-desc">
                                {!! $product->product_desc_full !!}
                            </div>
                        </div>
                        <div class="tab-pane fade" id="tab2" role="tabpanel" aria-labelledby="nav-tab2">
                            <div class="shop-single-additional">
                                {!! $product->shipment_and_policies !!}
                            </div>
                        </div>
                        {{-- {{dd($product->reviews()->get())}} --}}
                        <div class="tab-pane fade" id="tab3" role="tabpanel" aria-labelledby="nav-tab3">
                            <div class="shop-single-review">
                                <div class="blog-comments">
                                    <h5>Reviews ({{ count($product->reviews) }})</h5>
                                    <div class="blog-comments-wrap">
                                        @foreach ($product->reviews()->latest()->limit(5)->with('users')->get() as $review)
                                            <div class="blog-comments-item mb-2">
                                                <img loading="lazy" src="{{ get_uploaded_image_url($review->user->user_image,'user_image_upload_dir') ?? asset('assets/img/account/default.jpg') }}"
                                                    alt="{{$review->users->name }}" width="60">
                                                <div class="blog-comments-content">
                                                    <h5>{{ $review->users->name ?? 'Anonymous' }}</h5>
                                                    <span><i class="far fa-clock"></i>
                                                        {{ $review->created_at->format('F d, Y') }}</span>
                                                    <p>{{ $review->comment }}</p>

                                                    <div class="review-rating">
                                                        @for ($i = 1; $i <= $review->rating; $i++)
                                                            <i
                                                                class="fas fa-star{{ $i <= $review->rating ? '' : '-o' }}"></i>
                                                        @endfor
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach


                                    </div>

                                    @if ($product->is_purchased($product->id))
                                        <div class="blog-comments-form">
                                            <h4 class="mb-4">Leave A Review</h4>
                                            <form id="reviewForm">
                                                @csrf
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <input type="text" name="name" class="form-control"
                                                                placeholder="Your Name*" value="{{Auth::user()?->name}}" required>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <input type="email" name="email" value="{{Auth::user()?->email}}" class="form-control"
                                                                placeholder="Your Email*" required>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <input type="text" name="review" class="form-control"
                                                                placeholder="Your Subject*" required>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <select name="rating" class="form-control form-select"
                                                                required>
                                                                <option value="">Your Rating</option>
                                                                <option value="5">5 Stars</option>
                                                                <option value="4">4 Stars</option>
                                                                <option value="3">3 Stars</option>
                                                                <option value="2">2 Stars</option>
                                                                <option value="1">1 Star</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <textarea name="message" class="form-control" rows="5" placeholder="Your Review*" required></textarea>
                                                        </div>
                                                        <input type="hidden" name="product_id"
                                                            value="{{ $product->id }}"> <!-- if you're storing type -->
                                                        <button type="submit" id="submitReview" class="theme-btn">
                                                            <span class="far fa-paper-plane"></span> Submit Review
                                                        </button>
                                                    </div>
                                                </div>
                                            </form>

                                        </div>
                                    @endif

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- shop single details end -->


                <!-- related item -->
                <div class="product-area related-item pt-40">
                    <div class="container px-0">
                        <div class="row">
                            <div class="col-12">
                                <div class="site-heading-inline">
                                    <h2 class="site-title">Related Items</h2>
                                    {{-- <a href="#">View More <i class="fas fa-arrow-right"></i></a> --}}
                                </div>
                            </div>
                        </div>
                        <div class="row g-4 item-2">
                            @foreach ($relatedProducts as $product)
                                <div class="col-md-3">
                                    @include('front_end.inc.product_card', $product)
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <!-- related item end -->
            </div>
        </div>
        <!-- shop single end -->

    </main>
@endsection
@push('script')
    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@6.0/dist/fancybox/fancybox.umd.js"></script>
    <script>
        Fancybox.bind("[data-fancybox]", {
            // Your custom options
        });
    </script>
    <script>
        $('#reviewForm').on('submit', function(e) {
            e.preventDefault();

            let form = $(this);
            let button = $('#submitReview');
            let originalHtml = button.html();

            button.prop('disabled', true).html(`
            <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Submitting...
        `);

            $.ajax({
                url: '{{ route('add-reviews') }}',
                type: 'POST',
                data: form.serialize(),
                success: function(response) {
                    toastr.success(response.message || 'Review submitted successfully!');
                    location.reload(true);
                    form[0].reset();
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        $.each(errors, function(key, val) {
                            toastr.error(val[0]);
                        });
                    } else {
                        toastr.error('Something went wrong. Please try again.');
                    }
                },
                complete: function() {
                    button.prop('disabled', false).html(originalHtml);
                }
            });
        });
    </script>
@endpush
