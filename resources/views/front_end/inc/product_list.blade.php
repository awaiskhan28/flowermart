<div class="row">
    @if (count($products))
        
@foreach ($products as $product)
    <div class="col-md-4 my-1">
        @include('front_end.inc.product_card')
    </div>
@endforeach
</div>
@else 
    <div class="empty-area">
        <img class="img-empt mb-4" src="{{asset('front_end/assets/images/placeholder/no-product.webp')}}" alt="No Wishlist">
        <h2 class="title-empt mb-3">💐 No Products Founds!</h2>
        <p class="txt-empt">Oops! No products found. Try adjusting your filters or search again.</p>
        <a href="{{url('/')}}" class="theme-btn mt-30">Shop Fresh Flowers <i class="fas fa-arrow-right"></i></a>
    </div>
    @endif


