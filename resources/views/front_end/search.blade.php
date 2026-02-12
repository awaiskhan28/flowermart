@extends('front_end.template.layout')

@section('content')
<main class="main">
    <!-- breadcrumb -->
    <div class="site-breadcrumb">
        <div class="site-breadcrumb-bg" style="background: url({{asset('front_end/assets/img/breadcrumb/breadcrumb.webp')}})"></div>
        <div class="container">
            <div class="site-breadcrumb-wrap">
               @if (Request::is('category/*'))
    <h4 class="breadcrumb-title">{{ $category->name }}</h4>  
@else 
    <h4 class="breadcrumb-title">Product List</h4>
@endif

<ul class="breadcrumb-menu">
    <li><a href="{{ url('/') }}"><i class="far fa-home"></i> Home</a></li>
    @if ( (Request::is('category') || Request::is('category/*') ) && $category )
        <li class="active">{{ $category?->name }}</li>
    @else 
        <li class="active">Product List</li>
    @endif
</ul>

            </div>
        </div>
    </div>

    <!-- shop-area -->
    <div class="shop-area pt-50 pb-30">
        <div class="container">
            <div class="row">
                <!-- Sidebar Filters -->
                @if (request()->path()!='products')
                    
                <div class="col-lg-3">
                    <div class="shop-sidebar">
                       <div class="shop-widget">
                            <div class="shop-search-form">
                                <h4 class="shop-widget-title">Search</h4>
                                <form id="searchForm" onsubmit="event.preventDefault(); loadFilteredProducts();">
                                    <div class="form-group">
                                        <input type="text" value="{{request()->query('search')}}" id="searchInput" class="form-control" placeholder="Search">
                                        <button type="submit"><i class="far fa-search"></i></button>
                                    </div>
                                </form>
                            </div>
                        </div> 

                        <div class="shop-widget">
                            <h4 class="shop-widget-title">Category</h4>
                            <ul class="shop-category-list">
                                @foreach ($categories as $category)
                                <li>
                                    <div class="form-check">
                                        <input class="form-check-input filter-category" type="checkbox" id="cat{{ $category->id }}" {{$catId==$category->id?'checked':''}} value="{{ $category->id }}">
                                        <label class="form-check-label" for="cat{{ $category->id }}">
                                            {{ $category->name }} <span>({{ $category->products()->where('product_status', 1)->where('deleted',0)->count() ?? 0 }})</span>
                                        </label>
                                    </div>
                                </li>
                                @endforeach
                            </ul>
                        </div>

                         <div class="shop-widget">
                                <h4 class="shop-widget-title">Price Range</h4>
                                <div class="price-range-box">
                                    <div class="price-range-input">
                                        <input type="text" id="price-amount" readonly>
                                    </div>
                                    <div class="price-range"></div>
                                </div>
                            </div>

                        <div class="shop-widget">
                            <h4 class="shop-widget-title">Ratings</h4>
                            <ul class="shop-checkbox-list rating">
                                @for ($rate = 5; $rate >= 1; $rate--)
                                <li>
                                    <div class="form-check">
                                        <input class="form-check-input filter-rating" type="checkbox" id="rate{{ $rate }}" value="{{ $rate }}">
                                        <label class="form-check-label" for="rate{{ $rate }}">
                                            @for ($i = 1; $i <= 5; $i++)
                                                @if ($i <= $rate)
                                                    <i class="fas fa-star"></i>
                                                @else
                                                    <i class="fal fa-star"></i>
                                                @endif
                                            @endfor
                                        </label>
                                    </div>
                                </li>
                                @endfor
                            </ul>
                        </div>
                    </div>
                </div>
                @else
                <input type="hidden" value="{{request()->query('search')}}" id="searchInput" class="form-control" placeholder="Search">
                @endif


                <!-- Products & Sorting -->
                <div class=" {{request()->path()=='products'?'col-lg-12':'col-lg-9'}}">
                    <div class="col-md-12 mb-3 d-flex justify-content-between align-items-center">
                        <div ></div>
                        <div>
                            <select class="form-select filter-sort" id="sortBy" style="width: 200px;">
                                <option value="">Default Sorting</option>
                                <option value="latest">Latest Items</option>
                                <option value="best_seller">Best Seller Items</option>
                                <option value="price_asc">Price - Low To High</option>
                                <option value="price_desc">Price - High To Low</option>
                            </select>
                        </div>
                    </div>

                    <div id="product-list">
                       
                    </div>

                    <div class="pagination-area mt-50" id="pagination-links">
                        <!-- Pagination links via AJAX -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
@push('script')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui-touch-punch/0.2.3/jquery.ui.touch-punch.min.js"></script>
<script>
    let minPrice = parseFloat("{{$minPrice}}");
    let maxPrice = parseFloat("{{ceil($maxPrice)}}");
    function reInitateSlider(){
        // $(".price-range").slider({
        //     range: true,
        //     min: minPrice,
        //     max: maxPrice,
        //     values: [minPrice, maxPrice],
        //     slide: function (event, ui) {
        //         $("#price-amount").val("AED " + ui.values[0] + " - AED " + ui.values[1]);
        //     },
        //     change: function (event, ui) {
        //         minPrice = ui.values[0];
        //         maxPrice = ui.values[1];
        //         loadFilteredProducts();
        //     }
        // });
        // Initialize slider
        $(".price-range").slider({
            range: true,
            min: minPrice,
            max: maxPrice,
            values: [minPrice, maxPrice],
            slide: function(event, ui) {
                $("#price-amount").val("AED " + ui.values[0] + " - AED " + ui.values[1]);
            },
            change: function(event, ui) {
                minPrice = ui.values[0];
                maxPrice = ui.values[1];
                loadFilteredProducts();
            }
        });
        
        // Mobile touch support
        if ('ontouchstart' in window) {
            $('.ui-slider-handle').on('touchstart', function(e) {
                e.preventDefault();
                $(this).trigger('mousedown');
            });
            
            $(document).on('touchmove', function(e) {
                e.preventDefault();
            });
        }
    }
    function updateSliderMinMax(minPrice, maxPrice) {
        if (isNaN(minPrice) || isNaN(maxPrice) || minPrice >= maxPrice) return;
        const $slider = $(".price-range");

        // Unbind change event temporarily
        $slider.off("slidechange");
    
        // Update min, max, and values
        $slider.slider("option", "min", minPrice);
        $slider.slider("option", "max", maxPrice);
        $slider.slider("values", [minPrice, maxPrice]);
        // Update display
        $("#price-amount").val("AED " + minPrice + " - AED " + maxPrice);
    
        // Rebind the change event after update
        $slider.on("slidechange", function (event, ui) {
            minPrice = ui.values[0];
            maxPrice = ui.values[1];
            loadFilteredProducts();
        });
    }

    function updateSliderMinMaxOld(newMin, newMax) {

            // Avoid invalid updates
            if (isNaN(newMin) || isNaN(newMax) || newMin >= newMax) return;
        
            // Update slider's min and max
            $(".price-range").slider("option", "min", newMin);
            $(".price-range").slider("option", "max", newMax);
        
            // Get current selected values
            let currentValues = $(".price-range").slider("values");
        
            // Adjust if current values are out of bounds
            let newLow = Math.max(currentValues[0], newMin);
            let newHigh = Math.min(currentValues[1], newMax);
        
            // Ensure low ≤ high
            if (newLow > newHigh) {
                newLow = newMin;
                newHigh = newMax;
            }
        
            $(".price-range").slider("values", [newLow, newHigh]);
            $("#price-amount").val("AED " + newLow + " - AED " + newHigh);
            
            console.log("AED " + newLow + " - AED " + newHigh);
        
            minPrice = newLow;
            maxPrice = newHigh;
            
           
        }
    function loadFilteredProducts(page = 1) {
            let categories = [];
            $('.filter-category:checked').each(function () {
                categories.push($(this).val());
            });

            let ratings = [];
            $('.filter-rating:checked').each(function () {
                ratings.push($(this).val());
            });

            let sortBy = $('#sortBy').val();
            //let search = '{{ isset($_GET["search"]) ? $_GET["search"] : "" }}';
            let search = $('#searchInput').val();

            $.ajax({
                url: "{{ route('product.filter') }}",
                method: "GET",
                data: {
                    categories: categories,
                    ratings: ratings,
                    sort_by: sortBy,
                    search: search,
                    page: page,
                    min: minPrice,
                    max: maxPrice,
                    type: "{{ request()->query('type') }}"
                },
                success: function (response) {
                    $('#product-list').html(response.html);
                    $('#pagination-links').html(response.pagination);
                    $('#product-count').text(response.total);

                    let newMin = parseFloat(response.min_price);
                    let newMax = parseFloat(Math.ceil(response.max_price));

                    // Only update slider if min/max bounds changed
                    if (newMin !== $(".price-range").slider("option", "min") ||
                        newMax !== $(".price-range").slider("option", "max")) {
                        updateSliderMinMax(newMin, newMax);
                    }
                },
                error: function (xhr) {
                    console.error(xhr.responseText);
                }
            });
        }
    $(document).ready(function () {
        // Filter event bindings
        $('.filter-rating').on('change', function () {
            loadFilteredProducts();
        });

         $('.filter-category').on('change', function () {
            maxPrice=null;
            minPrice=null;
            loadFilteredProducts();
        });

        $('#sortBy').on('change', function () {
            loadFilteredProducts();
        });

        $('#searchInput').on('keyup', function () {
            loadFilteredProducts();
        });

        $(document).on('click', '.pagination a', function (e) {
            e.preventDefault();
            let page = $(this).attr('href').split('page=')[1];
            loadFilteredProducts(page);
        });

        // Main AJAX filter function
        

        // Slider initialization
        reInitateSlider();

        // Set initial amount display
        $("#price-amount").val("AED " + minPrice + " - AED " + maxPrice);

       

        // Initial product load
        loadFilteredProducts();
    });
</script>
@endpush
