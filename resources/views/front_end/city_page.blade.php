@extends('front_end.template.layout')
@section('meta')
    <title>{{ $meta_title ?? config('app.name') }}</title>
    <meta name="description" content="{{ $meta_description ?? '' }}">
    <meta name="keywords" content="{{ $meta_keyword ?? '' }}">
@endsection


@section('content')
    <main class="main">
        <!-- breadcrumb -->
        <div class="site-breadcrumb">
            <div class="site-breadcrumb-bg"
                style="background: url({{ asset('front_end/assets/img/breadcrumb/breadcrumb.webp') }})"></div>
            <div class="container">
                <div class="site-breadcrumb-wrap">
                    @if (Request::is('category/*'))
                        <h4 class="breadcrumb-title">{{ $category->name }}</h4>
                    @else
                        <h4 class="breadcrumb-title">{{ $cityPage->title }}</h4>
                    @endif

                    <ul class="breadcrumb-menu">
                        <li><a href="{{ url('/') }}"><i class="far fa-home"></i> Home</a></li>
                        @if ((Request::is('category') || Request::is('category/*')) && $category)
                            <li class="active">{{ $category?->name }}</li>
                        @else
                            <li class="active"> {{ $cityPage->title }}</li>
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
                    @if (request()->path() != 'products')
                        <div class="col-lg-3">
                            <div class="shop-sidebar">
                                <div class="shop-widget">
                                    <div class="shop-search-form">
                                        <h4 class="shop-widget-title">Search</h4>
                                        <form id="searchForm" onsubmit="event.preventDefault(); loadFilteredProducts();">
                                            <div class="form-group">
                                                <input type="text" value="{{ request()->query('search') }}"
                                                    id="searchInput" class="form-control" placeholder="Search">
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
                                                    <input class="form-check-input filter-category" type="checkbox"
                                                        id="cat{{ $category->id }}"
                                                        {{ $catId == $category->id ? 'checked' : '' }}
                                                        value="{{ $category->id }}">
                                                    <label class="form-check-label" for="cat{{ $category->id }}">
                                                        {{ $category->name }}
                                                        <span>({{ $category->products()->where('product_status', 1)->where('deleted', 0)->where(function ($q) use ($cityId) {
                                                                $q->where('delivery_type', 'all')->orWhere(function ($subQ) use ($cityId) {
                                                                    $subQ->where('delivery_type', 'selected')->whereHas('cities', function ($cQ) use ($cityId) {
                                                                        $cQ->where('city_id', $cityId);
                                                                    });
                                                                });
                                                            })->count() ?? 0 }})</span>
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
                                                    <input class="form-check-input filter-rating" type="checkbox"
                                                        id="rate{{ $rate }}" value="{{ $rate }}">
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
                        <input type="hidden" value="{{ request()->query('search') }}" id="searchInput"
                            class="form-control" placeholder="Search">
                    @endif

                    <!-- Products & Sorting -->
                    <div class=" {{ request()->path() == 'products' ? 'col-lg-12' : 'col-lg-9' }}">
                        <div class="col-md-12 mb-3 d-flex justify-content-between align-items-center">
                            <div></div>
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

                        <div id="product-list"></div>
                        <div class="pagination-area mt-50" id="pagination-links"></div>
                        <div class="page_description col-lg-12 mt-4">

                            {!! $cityPage->page_description !!}
                        </div>
                    </div>


                </div>
            </div>
        </div>
    </main>
    <input type="hidden" id="city-id" value="{{ $cityId }}">
    <input type="hidden" id="cat-id" value="{{ $catId }}">
@endsection

@push('script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui-touch-punch/0.2.3/jquery.ui.touch-punch.min.js"></script>
    <script>
        // Initialize price range variables
        let currentMinPrice = parseFloat("{{ $minPrice }}");
        let currentMaxPrice = parseFloat("{{ ceil($maxPrice) }}");
        let sliderMinPrice = currentMinPrice;
        let sliderMaxPrice = currentMaxPrice;
        let isSliderModified = false; // Flag to track if user has changed the slider

        // // Store original values for reset
        let originalMinPrice = currentMinPrice;
        let originalMaxPrice = currentMaxPrice;

        function initializeSlider() {
            $(".price-range").slider({
                range: true,
                min: currentMinPrice,
                max: currentMaxPrice,
                values: [currentMinPrice, currentMaxPrice],
                slide: function(event, ui) {
                    $("#price-amount").val("AED " + ui.values[0] + " - AED " + ui.values[1]);
                },
                stop: function(event, ui) {
                    sliderMinPrice = ui.values[0];
                    sliderMaxPrice = ui.values[1];
                    isSliderModified = true; // Mark slider as modified
                    loadFilteredProducts();
                },
                
            });

            $("#price-amount").val("AED " + currentMinPrice + " - AED " + currentMaxPrice);
        }

        function updateSliderRange(newMin, newMax) {
            // Avoid invalid updates
            if (isNaN(newMin) || isNaN(newMax) || newMin >= newMax) return;

            const $slider = $(".price-range");

            // Update slider's min and max
            $slider.slider("option", "min", newMin);
            $slider.slider("option", "max", newMax);

            // Get current selected values
            let currentValues = $slider.slider("values");

            // Adjust if current values are out of bounds
            let adjustedMin = Math.max(currentValues[0], newMin);
            let adjustedMax = Math.min(currentValues[1], newMax);

            // Ensure low ≤ high
            if (adjustedMin > adjustedMax) {
                adjustedMin = newMin;
                adjustedMax = newMax;
            }

            $slider.slider("values", [adjustedMin, adjustedMax]);
            $("#price-amount").val("AED " + adjustedMin + " - AED " + adjustedMax);

            // Update global variables
            currentMinPrice = newMin;
            currentMaxPrice = newMax;
            sliderMinPrice = adjustedMin;
            sliderMaxPrice = adjustedMax;
        }
        
        function resetSliderToOriginal() {
            const $slider = $(".price-range");
            
            // Reset to original values
            $slider.slider("option", "min", originalMinPrice);
            $slider.slider("option", "max", originalMaxPrice);
            $slider.slider("values", [originalMinPrice, originalMaxPrice]);
            
            // Update display
            $("#price-amount").val("AED " + originalMinPrice + " - AED " + originalMaxPrice);
            
            // Update global variables
            currentMinPrice = originalMinPrice;
            currentMaxPrice = originalMaxPrice;
            sliderMinPrice = originalMinPrice;
            sliderMaxPrice = originalMaxPrice;
            isSliderModified = false; // Reset the flag
        }

        function areAllFiltersCleared() {
            // Check if any category filters are selected
            if ($('.filter-category:checked').length > 0) return false;
            
            // Check if any rating filters are selected
            if ($('.filter-rating:checked').length > 0) return false;
            
            // Check if search has value
            if ($('#searchInput').val().trim() !== '') return false;
            
            // Check if sort is not default
            if ($('#sortBy').val() !== '') return false;
            
            return true;
        }
    
        function loadFilteredProducts(page = 1) {
            // Show loading state
            $('#product-list').html('<div class="text-center py-5"><i class="fas fa-spinner fa-spin fa-2x"></i></div>');

            // Collect filter values
            let categories = [];
            $('.filter-category:checked').each(function() {
                categories.push($(this).val());
            });

            let ratings = [];
            $('.filter-rating:checked').each(function() {
                ratings.push($(this).val());
            });

            if (areAllFiltersCleared() && !isSliderModified) {
                resetSliderToOriginal();
                //alert("inside",sliderMinPrice, sliderMaxPrice);
            };

            let sortBy = $('#sortBy').val();
            let search = $('#searchInput').val();
            let cityId = $('#city-id').val();

            // AJAX request
            $.ajax({
                url: "{{ route('product.filter') }}",
                method: "GET",
                data: {
                    categories: categories,
                    ratings: ratings,
                    sort_by: sortBy,
                    search: search,
                    page: page,
                    min: sliderMinPrice,
                    max: sliderMaxPrice,
                    city_id: cityId,
                    type: "{{ request()->query('type') }}"
                },
                success: function(response) {
                    $('#product-list').html(response.html);
                    $('#pagination-links').html(response.pagination);

                    // Update product count if element exists
                    if ($('#product-count').length) {
                        $('#product-count').text(response.total);
                    }

                    // Update price range if it has changed
                    let newMin = parseFloat(response.min_price) || 0;
                    let newMax = parseFloat(response.max_price) || 8000;

                    // if (newMin !== currentMinPrice || newMax !== currentMaxPrice) {
                    //     updateSliderRange(newMin, newMax);
                    // }
                    // Check if all filters are cleared
                    if (areAllFiltersCleared() && !isSliderModified) {
                        //alert(0, sliderMinPrice, sliderMaxPrice);
                        // Reset to original range when no filters are applied
                        resetSliderToOriginal();
                    } else {
                        // Update slider range based on filtered results
                        if (newMin !== currentMinPrice || newMax !== currentMaxPrice) {
                            resetSliderToOriginal();
                            updateSliderRange(newMin, newMax);
                        }
                    }
                    
                    
                },
                error: function(xhr, status, error) {
                    console.error('Filter request failed:', error);
                    $('#product-list').html(
                        '<div class="text-center py-5"><p class="text-danger">Error loading products. Please try again.</p></div>'
                        );
                }
            });
        }

        // Document ready
        $(document).ready(function() {
            // Initialize slider
            initializeSlider();

            // Filter event handlers
            $('.filter-category').on('change', function() {
                loadFilteredProducts();
            });

            $('.filter-rating').on('change', function() {
                loadFilteredProducts();
            });

            $('#sortBy').on('change', function() {
                loadFilteredProducts();
            });

            // Search with debounce
            let searchTimeout;
            $('#searchInput').on('keyup', function() {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(function() {
                    loadFilteredProducts();
                }, 500);
            });

            // Pagination handler
            $(document).on('click', '.pagination a', function(e) {
                e.preventDefault();
                let url = $(this).attr('href');
                if (url) {
                    let page = url.split('page=')[1];
                    if (page) {
                        loadFilteredProducts(page);
                    }
                }
            });

            // Initial load
            loadFilteredProducts();
        });
    </script>
@endpush
