 @php
     $regular_price=$product->regular_price;
     $sale_price=$product->sale_price;
     $discount=$regular_price-$sale_price;
     $discount_percent=($discount/$regular_price)*100;
     $star='';
      for ($i = 0; $i < (int) $product->reviews()->avg('rating'); $i++) {
         $star .= '<i class="fas fa-star"></i>';
     }

     for ($i = 0; $i < 5 - (int) $product->reviews()->avg('rating'); $i++) {
         $star .= '<i class="far fa-star"></i>';
     }
 @endphp 
  <div class="product-list-item">
                                            <div class="product-list-img">
                                                <a href="{{route('productdetails',['slug'=>$product->slug])}}"><img src="{{get_uploaded_image_url($product->thumbnail,'product_image_upload_dir')}}" alt="{{$product->img_alt??$product->name}}" loading='lazy'></a>
                                            </div>
                                            <div class="product-list-content">
                                                <h4><a href="{{route('productdetails',['slug'=>$product->slug])}}">{{$product->product_name}}</a></h4>
                                                <div class="product-list-rate">
                                                 {!! $star !!}
                                                </div>
                                                <div class="product-list-price">
                                                    <del>AED {{$regular_price}}</del><span>AED {{$sale_price}}</span>
                                                </div>
                                            </div>
                                            <a href="#" class="product-list-btn add-to-cart" data-id="{{ $product->id }}" data-bs-placement="left" data-tooltip="tooltip"
                                                title="Add To Cart"><i class="far fa-shopping-bag"></i></a>
                                        </div>