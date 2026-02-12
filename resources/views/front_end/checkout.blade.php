@extends('front_end.template.layout')
@section('content')
    <main class="main">

        <!-- breadcrumb -->
        <div class="site-breadcrumb">
            <div class="site-breadcrumb-bg" style="background: url({{asset('front_end/assets/img/breadcrumb/breadcrumb.webp')}})">
            </div>
            <div class="container">
                <div class="site-breadcrumb-wrap">
                    <h4 class="breadcrumb-title">Checkout</h4>
                    <ul class="breadcrumb-menu">
                        <li><a href="{{ url('/') }}"><i class="far fa-home"></i> Home</a></li>
                        <li class="active">Checkout</li>
                    </ul>
                </div>
            </div>
        </div>
        <!-- breadcrumb end -->


        <!-- shop checkout -->
        <div class="shop-checkout pt-30 pb-30">
            <div class="container">
                <div class="shop-checkout-wrap">
                    <div class="row">
                        <div class="col-lg-8">
                            <div class="shop-checkout-step">

                                <div class="accordion" id="shopCheckout">

                                    <div class="accordion-item">
                                        <h2 class="accordion-header">
                                            <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                                data-bs-target="#checkoutStep2" aria-expanded="true"
                                                aria-controls="checkoutStep2">
                                                Your Shipping Address
                                            </button>
                                        </h2>
                                        <div id="checkoutStep2" class="accordion-collapse collapse show"
                                            data-bs-parent="#shopCheckout">
                                            <div class="accordion-body">
                                                <div class="shop-checkout-form">
                                                    <form action="#">
                                                        <div class="row">

                                                            <div class="col-lg-12">
                                                                <div class="shop-shipping-method mt-0 pt-0">
                                                                    <div
                                                                        class="d-flex gap-3 justify-content-between align-items-center flex-wrap">
                                                                        <h6 class="mt-2 mb-0">Choose Shipping Address</h6>

                                                                        <button type="button" id="addNewAddress"
                                                                            class="theme-btn theme-btn-outline m-0">
                                                                            <span class="fas fa-plus"></span>Add New Address
                                                                        </button>
                                                                    </div>
                                                                    <div class="row mt-4">
                                                                        @php
                                                                            $address_id = count($addresses)
                                                                                ? $addresses[0]->id
                                                                                : null;
                                                                        @endphp
                                                                        @foreach ($addresses as $address)
                                                                            <div class="col-md-6 col-lg-4 col-xxl-3">
                                                                                <div class="form-check">
                                                                                    <input
                                                                                        class="form-check-input address-select-btn"
                                                                                        data-id="{{ $address->id }}"
                                                                                        type="radio"
                                                                                        {{ $loop->iteration == 1 ? 'checked' : '' }}
                                                                                        name="method" id="{{ $address->id }}">
                                                                                    <label class="form-check-label"
                                                                                        for="{{ $address->id }}">
                                                                                        {{ $address->full_name }}
                                                                                        <span>{{ $address->address }}-{{ $address->city->name }},
                                                                                            {{ $address->state->name }},
                                                                                            {{ $address->country->name }},

                                                                                        </span>
                                                                                        <!-- <span>6-7 Days</span> -->
                                                                                    </label>
                                                                                </div>
                                                                            </div>
                                                                        @endforeach


                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </form>
                                                    @if ($errors->any())
                                                        <div class="alert alert-danger">
                                                            <ul>
                                                                @foreach ($errors->all() as $err)
                                                                    <li>{{ $err }}</li>
                                                                @endforeach
                                                            </ul>
                                                        </div>
                                                    @endif

                                                    <form action="{{ route('address.save') }}" method="post"
                                                        id="addressForm">
                                                        <div class="add-new-address-wrap"
                                                            style="{{ $errors->any() ? 'display: block;' : 'display: none;' }}">
                                                            @csrf
                                                            <div class="row">
                                                                <div class="col-lg-12 mb-20">
                                                                    <h6>Add New Address</h6>
                                                                </div>

                                                                <div class="col-lg-6">
                                                                    <div class="form-group">
                                                                        <label>First Name</label>
                                                                        <input type="text"
                                                                            class="form-control @error('first_name') is-invalid @enderror"
                                                                            placeholder="First Name" name="first_name"
                                                                            value="{{ old('first_name') }}" required>
                                                                        @error('first_name')
                                                                            <div class="invalid-feedback">{{ $message }}
                                                                            </div>
                                                                        @enderror
                                                                    </div>
                                                                </div>

                                                                <div class="col-lg-6">
                                                                    <div class="form-group">
                                                                        <label>Last Name</label>
                                                                        <input type="text"
                                                                            class="form-control @error('last_name') is-invalid @enderror"
                                                                            placeholder="Last Name" name="last_name"
                                                                            value="{{ old('last_name') }}">
                                                                        @error('last_name')
                                                                            <div class="invalid-feedback">{{ $message }}
                                                                            </div>
                                                                        @enderror
                                                                    </div>
                                                                </div>

                                                                <div class="col-lg-6">
                                                                    <div class="form-group">
                                                                        <label>Email</label>
                                                                        <input type="email"
                                                                            class="form-control @error('email') is-invalid @enderror"
                                                                            placeholder="Email Address" name="email"
                                                                            value="{{ old('email') }}" required>
                                                                        @error('email')
                                                                            <div class="invalid-feedback">{{ $message }}
                                                                            </div>
                                                                        @enderror
                                                                    </div>
                                                                </div>

                                                                <div class="col-lg-6">
                                                                    <div class="form-group">
                                                                        <label>Phone</label>
                                                                        <div class="input-group">
                                                                            <span class="input-group-text">+971</span>
                                                                            <input type="text" inputmode="numeric"
                                                                                maxlength="9" pattern="[1-9][0-9]{8}"
                                                                                oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/^0+/, '')"
                                                                                class="form-control @error('phone') is-invalid @enderror"
                                                                                placeholder="Phone Number" name="phone"
                                                                                value="{{ old('phone') }}" required>
                                                                        </div>


                                                                        @error('phone')
                                                                            <div class="invalid-feedback">{{ $message }}
                                                                            </div>
                                                                        @enderror
                                                                    </div>
                                                                </div>

                                                                <div class="col-lg-6">
                                                                    <div class="form-group">
                                                                        <label>Building Name</label>
                                                                        <input type="text"
                                                                            class="form-control @error('address_1') is-invalid @enderror"
                                                                            placeholder="Building Name" name="address_1"
                                                                            value="{{ old('address_1') }}" required>
                                                                        @error('address_1')
                                                                            <div class="invalid-feedback">{{ $message }}
                                                                            </div>
                                                                        @enderror
                                                                    </div>
                                                                </div>

                                                                <div class="col-lg-6">
                                                                    <div class="form-group">
                                                                        <label>Landmark</label>
                                                                        <input type="text"
                                                                            class="form-control @error('address_2') is-invalid @enderror"
                                                                            placeholder="Landmark" name="address_2"
                                                                            value="{{ old('address_2') }}" required>
                                                                        @error('address_2')
                                                                            <div class="invalid-feedback">{{ $message }}
                                                                            </div>
                                                                        @enderror
                                                                    </div>
                                                                </div>

                                                                <div class="col-lg-6">
                                                                    <div class="form-group">
                                                                        <label>Country</label>
                                                                        <select
                                                                            class="select @error('country_id') is-invalid @enderror"
                                                                            name="country_id" id="country_id" required>
                                                                            <option value="">select country</option>
                                                                            @foreach ($countries as $country)
                                                                                <option value="{{ $country->id }}"
                                                                                    {{ old('country_id') == $country->id ? 'selected' : '' }}>
                                                                                    {{ $country->name }}
                                                                                </option>
                                                                            @endforeach
                                                                        </select>
                                                                        @error('country_id')
                                                                            <div class="invalid-feedback">{{ $message }}
                                                                            </div>
                                                                        @enderror
                                                                    </div>
                                                                </div>

                                                                <div class="col-lg-6">
                                                                    <div class="form-group">
                                                                        <label>Emirate/States</label>
                                                                        <select
                                                                            class="form-select form-control @error('state_id') is-invalid @enderror"
                                                                            name="state_id" id="state_id" required>
                                                                            <option value="">Select State</option>
                                                                            {{-- load options dynamically or prefill on error --}}
                                                                            @if (old('state_id'))
                                                                                <option value="{{ old('state_id') }}"
                                                                                    selected>
                                                                                    {{ old('state_name', 'Selected State') }}
                                                                                </option>
                                                                            @endif
                                                                        </select>
                                                                        @error('state_id')
                                                                            <div class="invalid-feedback">{{ $message }}
                                                                            </div>
                                                                        @enderror
                                                                    </div>
                                                                </div>

                                                                <div class="col-lg-6">
                                                                    <div class="form-group">
                                                                        <label>Area</label>
                                                                        <select
                                                                            class="form-select form-control @error('area_id') is-invalid @enderror"
                                                                            name="area_id" id="area_id" required>
                                                                            <option value="">Select Area</option>
                                                                            @if (old('area_id'))
                                                                                <option value="{{ old('area_id') }}"
                                                                                    selected>
                                                                                    {{ old('area_name', 'Selected Area') }}
                                                                                </option>
                                                                            @endif
                                                                        </select>
                                                                        @error('area_id')
                                                                            <div class="invalid-feedback">{{ $message }}
                                                                            </div>
                                                                        @enderror
                                                                    </div>
                                                                </div>

                                                                <div class="col-lg-6">
                                                                    <div class="d-flex">
                                                                        <div class="form-check mb-20 me-4">
                                                                            <input
                                                                                class="form-check-input @error('address_type') is-invalid @enderror"
                                                                                name="address_type" type="radio"
                                                                                value="Home" id="flexCheckDefault"
                                                                                {{ old('address_type') == 'Home' ? 'checked' : '' }}
                                                                                required>
                                                                            <label class="form-check-label"
                                                                                for="flexCheckDefault">Home</label>
                                                                        </div>
                                                                        <div class="form-check mb-20 me-4">
                                                                            <input
                                                                                class="form-check-input @error('address_type') is-invalid @enderror"
                                                                                name="address_type" type="radio"
                                                                                value="Office" id="flexCheckDefault2"
                                                                                {{ old('address_type') == 'Office' ? 'checked' : '' }}
                                                                                required>
                                                                            <label class="form-check-label"
                                                                                for="flexCheckDefault2">Office</label>
                                                                        </div>
                                                                        <div class="form-check mb-20">
                                                                            <input
                                                                                class="form-check-input @error('address_type') is-invalid @enderror"
                                                                                name="address_type" type="radio"
                                                                                value="Other" id="flexCheckDefault3"
                                                                                {{ old('address_type') == 'Other' ? 'checked' : '' }}
                                                                                required>
                                                                            <label class="form-check-label"
                                                                                for="flexCheckDefault3">Other</label>
                                                                        </div>
                                                                    </div>
                                                                    @error('address_type')
                                                                        <div class="text-danger"
                                                                            style="font-size: 0.875em; margin-top: -10px;">
                                                                            {{ $message }}
                                                                        </div>
                                                                    @enderror
                                                                </div>
                                                            </div>

                                                         <div class="col-lg-12">
                                                                    <div class="form-group">
                                                                        <input type="hidden" name="latitude" id="latitude">
                                                                        <input type="hidden" name="longitude" id="longitude">
                                                                        <label>Select Location</label>
                                                                        <input type="text"
                                                                            class="form-control @error('location') is-invalid @enderror"
                                                                            placeholder="Select Location" name="location"
                                                                            value="{{ old('location') }}" required id="location-input">
                                                                        @error('location')
                                                                            <div class="invalid-feedback">{{ $message }}
                                                                            </div>
                                                                        @enderror
                                                                    </div>
                                                                    <div id="map" style="height: 400px; width: 100%; margin-top: 20px;"></div>

                                                         </div>
                                                        </div>

                                                        <div class="row">
                                                            <div class="col-lg-12 d-flex justify-content-between">
                                                                <button type="submit" id="submitNewAddress"
                                                                    class="theme-btn" style="display: none">
                                                                    Save<i class="fas fa-arrow-right"></i>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </form>

                                                    <div class="cart-table mt-3">
                                                        <div class="table-responsive">
                                                            <table class="table mb-0">
                                                                <thead>
                                                                    <tr>
                                                                        <th>Image</th>
                                                                        <th>Product Name</th>
                                                                        <th>Price</th>
                                                                        <th>Quantity</th>
                                                                        <th>Sub Total</th>
                                                                        <th></th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody id="cart-table-body">

                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="shop-cart-summary mt-0">
                                <h5>Cart Summary</h5>
                                <ul>
                                    <li><strong>Sub Total:</strong> <span>AED {{ $sub_total }}</span></li>
                                    @if ($discount)
                                        <li><strong>Discount:</strong> <span>AED {{ number_format($discount,1) }}</span></li>
                                    @endif
                                    <li><strong>Shipping:</strong> <span>AED {{ $shipping }}</span></li>
                                    <li><strong>Taxes:</strong> <span>AED {{ number_format($tax_price,1) }}</span></li>
                                    <li class="shop-cart-total"><strong>Total:</strong> <span>AED
                                            {{ $total }}</span></li>
                                </ul>
                                <div id="couponArea">
                                    @include('front_end.inc.coupon-partial')
                                </div>
                                <div class="text-end mt-40">

                                    <form id="place-order-form" action="{{ route('placeorder') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="address_id" id="address_id"
                                            value="{{ $address_id }}">

                                        <button id="place-order-btn" type="submit" class="theme-btn w-100"
                                            @if (!$address_id) onclick="toastr.error('Please add a shipping address'); return false;" @endif>
                                            Place Order <i class="fas fa-arrow-right"></i>
                                        </button>
                                    </form>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- shop checkout end -->

    </main>
@endsection
@include('front_end.inc.address-js')
@push('script')
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Get the button and form elements
            const addAddressBtn = document.querySelector('#addNewAddress');
            const addressFormWrap = document.querySelector('.add-new-address-wrap');
            const buttonIcon = addAddressBtn.querySelector('.fa-plus');
            
            // Add click event listener to the button
            addAddressBtn.addEventListener('click', function() {
                // Toggle the form visibility
                if (addressFormWrap.style.display === 'none') {
                    addressFormWrap.style.display = 'block';
                    addAddressBtn.innerHTML = '<span class="fas fa-times"></span> Close Address';
                } else {
                    addressFormWrap.style.display = 'none';
                    addAddressBtn.innerHTML = '<span class="fas fa-plus"></span> Add New Address';
                }
            });
        });
    </script>
@endpush