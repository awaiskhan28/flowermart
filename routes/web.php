<?php

use App\Http\Controllers\front\CityPagesFrontController;
use Illuminate\Support\Facades\Route;

Route::get('/clear', 'App\Http\Controllers\admin\LoginController@clear')->name('clear');

Route::get('/forgot-password', 'App\Http\Controllers\front\PasswordResetController@showForgotForm')->name('password.request');
Route::post('/forgot-password', 'App\Http\Controllers\front\PasswordResetController@sendResetLink')->name('password.email');

Route::get('/reset-password/{token}', 'App\Http\Controllers\front\PasswordResetController@showResetForm')->name('password.reset');
Route::post('/reset-password', 'App\Http\Controllers\front\PasswordResetController@reset')->name('password.update');


Route::get('/login', 'App\Http\Controllers\front\UserController@showLoginForm')->name('login')->middleware('guest');
Route::post('/login', 'App\Http\Controllers\front\UserController@login')->name('login.store');
Route::get('/register', 'App\Http\Controllers\front\UserController@showRegisterForm')->name('register')->middleware('guest');
Route::post('/register', 'App\Http\Controllers\front\UserController@register')->name('register.store');
Route::post('/send-otp', 'App\Http\Controllers\front\UserController@sendOtp')->name('phone.sendOtp');
Route::post('/verify-otp', 'App\Http\Controllers\front\UserController@verifyOtp')->name('phone.verifyOtp');
Route::get('/auth/google', 'App\Http\Controllers\front\UserController@redirectToGoogle'); 
Route::get('/auth/google/callback', 'App\Http\Controllers\front\UserController@handleGoogleCallback'); 
Route::get('/userdashboard', 'App\Http\Controllers\front\UserController@dashboard')->name('userdashboard')->middleware('auth');

Route::middleware('auth')->group(function(){
Route::get('/profile', 'App\Http\Controllers\front\UserController@profile')->name('profile');
Route::post('/update-profile', 'App\Http\Controllers\front\UserController@updateProfile')->name('update.profile');
Route::post('/user/profile/upload', 'App\Http\Controllers\front\UserController@uploadProfileImage')->name('user.profile.upload');
Route::post('/update-password', 'App\Http\Controllers\front\UserController@updatePassword')->name('update.password');
Route::get('/logout', 'App\Http\Controllers\front\UserController@logout')->name('logout');
Route::get('/address', 'App\Http\Controllers\front\UserController@address')->name('address');
Route::get('/add-address', 'App\Http\Controllers\front\UserController@addAddress')->name('address.create');
Route::get('/address/{id}/edit', 'App\Http\Controllers\front\UserController@editAddress')->name('address.edit');
Route::post('/address/{id}/update', 'App\Http\Controllers\front\UserController@updateAddress')->name('address.update');
Route::get('/address/{id}/delete', 'App\Http\Controllers\front\UserController@deleteAddress')->name('address.delete');
Route::post('/save/address', 'App\Http\Controllers\front\UserController@saveAddress')->name('address.save');
Route::get('/get-states/{country_id}', 'App\Http\Controllers\front\UserController@getStates');
Route::get('/get-areas/{state_id}', 'App\Http\Controllers\front\UserController@getAreas');
Route::post('/apply-coupon', 'App\Http\Controllers\front\CartController@applyCoupon')->name('apply.coupon');
Route::post('/remove-coupon', 'App\Http\Controllers\front\CartController@removeCoupon')->name('remove.coupon');

Route::get('/checkout', 'App\Http\Controllers\front\CheckoutController@index')->name('checkout');
Route::post('/placeorder', 'App\Http\Controllers\front\CheckoutController@placeOrder')->name('placeorder');
Route::get('/thankyou', 'App\Http\Controllers\front\CheckoutController@success')->name('thankyou');

Route::get('/telr_webhook_authrozized', 'App\Http\Controllers\front\CheckoutController@telr_webhook_authrozized')->name('telr_webhook_authrozized');
Route::any('/telr_webhook_declined', 'App\Http\Controllers\front\CheckoutController@telr_webhook_declined')->name('telr_webhook_declined');
Route::get('/telr_webhook_cancelled', 'App\Http\Controllers\front\CheckoutController@telr_webhook_cancelled')->name('telr_webhook_cancelled');

Route::get("/orders", 'App\Http\Controllers\front\OrderController@orders')->name('orders');
Route::get("/orders/ajax", 'App\Http\Controllers\front\OrderController@fetchOrders')->name('orders.ajax');
Route::get("/order/{order_number}/detail", 'App\Http\Controllers\front\OrderController@orderDetail')->name('order.detail');
});

Route::get("/order_invoice/{id}", 'App\Http\Controllers\front\UserController@invoice');



Route::get('/','App\Http\Controllers\front\HomeController@index')->name('banners');
Route::post('/addtocart', 'App\Http\Controllers\front\CartController@addToCart')->name('addtocart');
Route::get('/getcart', 'App\Http\Controllers\front\CartController@getCartData')->name('getcart');
Route::delete('/cart/remove/{id}', 'App\Http\Controllers\front\CartController@removeItem')->name('cart.remove');
Route::get('/carts', 'App\Http\Controllers\front\CartController@cart')->name('cart');
Route::post('/cart/update/{id}', 'App\Http\Controllers\front\CartController@updateCartQuantity');
Route::get('category/{slug?}', 'App\Http\Controllers\front\ProductCategoryController@index')->name('category.product');
Route::get('product-filter', 'App\Http\Controllers\front\ProductCategoryController@getProduct')->name('product.filter');
Route::get('product-filter2', 'App\Http\Controllers\front\ProductCategoryController@getProduct2')->name('product.filter2');
Route::get('products/', 'App\Http\Controllers\front\ProductCategoryController@index')->name('search.product');


Route::middleware('auth')->group(function () {
    Route::get('/wishlist', 'App\Http\Controllers\front\WishlistController@index')->name('wishlist');
    Route::post('/wishlist', 'App\Http\Controllers\front\WishlistController@store');
    Route::get('/wishlist/{id}', 'App\Http\Controllers\front\WishlistController@destroy')->name('wishlist.remove');
    // Route::get('/wishlist-clear', 'App\Http\Controllers\front\WishlistController@clear');
});
// Add this route to handle product details
Route::post('/add-reviews','App\Http\Controllers\front\ProductCategoryController@submitReview')->name('add-reviews');
Route::get('/product/{slug}', 'App\Http\Controllers\front\ProductCategoryController@getProductDetails')->name('productdetails');
Route::get('/share/product/{id}/{variant_id}', 'App\Http\Controllers\front\ProductCategoryController@getProductDetails')->name('share.productdetails');

Route::get('/success', 'App\Http\Controllers\front\HomeController@success');
Route::get('/blogs', 'App\Http\Controllers\front\HomeController@blogs')->name('blogs');


Route::get('/contact-us', 'App\Http\Controllers\front\HomeController@contact')->name('contact');
Route::post('/contact-us', 'App\Http\Controllers\front\HomeController@contactusstore');

Route::get('/about-us', 'App\Http\Controllers\front\HomeController@about')->name('about');
Route::get('/term-condition', 'App\Http\Controllers\front\HomeController@termcondition')->name('term');
Route::get('/privacy-policy', 'App\Http\Controllers\front\HomeController@privacypolicy')->name('privacy');
Route::get('/return-policy', 'App\Http\Controllers\front\HomeController@returnpolicy')->name('return.policy');
Route::get('/delivery-policy', 'App\Http\Controllers\front\HomeController@delivery')->name('delivery');
Route::get('/faq', 'App\Http\Controllers\front\HomeController@faq')->name('faq');
Route::get('/payment-policy', 'App\Http\Controllers\front\HomeController@paymentpolicy')->name('payment.policy');


Route::get('/blog-detail/{slug?}', 'App\Http\Controllers\front\HomeController@blog_detail')->name('blog-detail');

Route::post('/subscribe', 'App\Http\Controllers\front\HomeController@subscribe');


// `------- City Pages Routes -------` //
Route::get('/{slug?}', [CityPagesFrontController::class, 'show'])->name('city.page.show');
Route::get('city_pages/list', [CityPagesFrontController::class, 'listCityPages'])->name('city_pages.list');
// `------- City Pages Routes -------` //

