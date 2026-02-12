@if(session('applied_coupon'))
        <div class="shop-cart-coupon">
        <div class="form-group d-flex">
            <input type="text" value="{{session('applied_coupon')}}" disabled class="form-control" placeholder="Your Coupon Code" id="coupon-code">
            <button class="theme-btn" type="button"  id="removeCouponBtn">Clear Coupon</button>
        </div>
      </div>
    @else
      <div class="shop-cart-coupon">
        <div class="form-group d-flex">
            <input type="text" class="form-control" placeholder="Your Coupon Code" id="coupon-code">
            <button class="theme-btn" type="button" id="apply-coupon">Apply Coupon</button>
        </div>
      </div>
    @endif