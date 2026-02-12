 @php
     $regular_price = $product->regular_price;
     $sale_price = $product->sale_price;
     $discount = $regular_price - $sale_price;
     $discount_percent = ($discount / $regular_price) * 100;
     $out_of_stock = $product->stock_quantity;
     $is_new = $product->new_arrival;
     $is_hot = $product->is_hot;
     $is_best_seller = $product->is_best_seller;
     $is_top_rated = $product->is_top_rated;
     $array = App\Models\ProductModel::getProductCategories($product->id)->pluck('name')->toArray();
     $categories = implode(',', $array);
     $star = '';
     for ($i = 0; $i < (int) $product->reviews()->avg('rating'); $i++) {
         $star .= '<i class="fas fa-star"></i>';
     }

     for ($i = 0; $i < 5 - (int) $product->reviews()->avg('rating'); $i++) {
         $star .= '<i class="far fa-star"></i>';
     }
 @endphp

 <div class="product-item">
     <div class="product-img" data-regular_price="{{ $regular_price }}" data-sale_price="{{ $sale_price }}"
         data-category="{{ $categories }}"
         data-thumbnail="{{ get_uploaded_image_url($product->thumbnail, 'product_image_upload_dir') }}"
         data-review_count="{{count($product->reviews)}}"
         data-quick_rating='{!! $star !!}'
         data-id='{{$product->id}}'

         data-stock="{{ $out_of_stock == 0 ? 'Out of stock' : 'Available' }}" data-name="{{ $product->product_name }}">
         @if ($out_of_stock == 0)
             <span class="type oos">Out Of Stock</span>
         @elseif($discount > 0)
             <span class="type discount">{{ (int) $discount_percent }}% Off</span>
         @elseif($is_hot)
             <span class="type hot">Hot</span>
         @elseif($is_new)
             <span class="type new">New</span>
         @endif

         <a href="{{ route('productdetails', ['slug' => $product->slug]) }}"><img
                 src="{{ get_uploaded_image_url($product->thumbnail, 'product_image_upload_dir') }}"
                 alt="{{$product->img_alt??$product->name}}" loading='lazy'></a>
         <div class="product-action-wrap">
             <div class="product-action">
                 <a href="#" class="quickview-btn" data-bs-toggle="modal" data-bs-target="#quickview"
                     data-tooltip="tooltip" title="Quick View"><i class="far fa-eye"></i></a>
                     @if (isset($is_wishlist))
             <a href="{{route('wishlist.remove',['id'=>$product->id])}}" data-bs-placement="top" data-tooltip="tooltip" title="Remove From Wishlist"><i class="far fa-xmark"></i></a>
                     @else
                     <a style="cursor:pointer"  data-tooltip="tooltip" title="Add To Wishlist" data-product="{{$product->id}}" class="add-to-wishlist"><i class="far fa-heart"></i></a>

                     @endif
                 <!--<a href="#" data-tooltip="tooltip" title="Add To Compare"><i
                                                class="far fa-arrows-repeat"></i></a>-->
             </div>
         </div>
     </div>
     <div class="product-content">
         <div class="product-info">
             <h3 class="product-title"><a
                     href="{{ route('productdetails', ['slug' => $product->slug]) }}">{{ $product->product_name }}</a>
             </h3>
             <div class="product-rate">
                 {!! $star !!}
             </div>

             @if ($discount > 0)
                 <div class="product-price">
                     <del>AED {{ $regular_price }}</del>
                     <span>AED {{ $sale_price }}</span>
                 </div>
             @else
                 <div class="product-price">
                     <span>AED {{ $regular_price }}</span>
                 </div>
             @endif

         </div>
         <button type="button" class="product-cart-btn add-to-cart" role="button" data-id="{{ $product->id }}"
             >
             <i class="far fa-shopping-bag"></i>
         </button>
     </div>
 </div>
