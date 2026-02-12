@extends('front_end.template.layout')

@section('content')
<main class="main">
    <!-- breadcrumb -->
    <div class="site-breadcrumb">
        <div class="site-breadcrumb-bg" style="background: url({{asset('front_end/assets/img/breadcrumb/breadcrumb.webp')}})"></div>
        <div class="container">
            <div class="site-breadcrumb-wrap">
                <h4 class="breadcrumb-title">{{ isset($address) ? 'Edit Address' : 'Add New Address' }}</h4>
                <ul class="breadcrumb-menu">
                    <li><a href="/"><i class="far fa-home"></i> Home</a></li>
                    <li class="active">My Profile</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- user dashboard -->
    <div class="user-area pt-30 pb-30">
        <div class="container">
            <div class="row">
                <!-- Sidebar -->
                <div class="col-lg-3">
                    @include('front_end.userdashboard.sidebar')
                </div>

                <!-- Main Area -->
                <div class="col-lg-9">
                    <div class="user-wrapper">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="user-card">
                                    <div class="user-card-header">
                                        <h4 class="user-card-title">{{ isset($address) ? 'Edit Address' : 'Add New Address' }}</h4>
                                        <div class="user-card-header-right">
                                            <a href="{{ route('address') }}" class="theme-btn"><span class="fas fa-arrow-left"></span> Address List</a>
                                        </div>
                                    </div>
                                    <div class="user-form">
                                        <form action="{{ isset($address) ? route('address.update', $address->id) : route('address.save') }}" method="POST" id="addressForm">
                                            @csrf
                                            {{-- @if(isset($address)) @method('PUT') @endif --}}
                                            <div class="row">

                                                {{-- First Name --}}
                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                        <label>First Name</label>
                                                        <input type="text" name="first_name" class="form-control @error('first_name') is-invalid @enderror"
                                                            value="{{ old('first_name', $address->first_name ?? '') }}" placeholder="First Name" required>
                                                        @error('first_name')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>

                                                {{-- Last Name --}}
                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                        <label>Last Name</label>
                                                        <input type="text" name="last_name" class="form-control @error('last_name') is-invalid @enderror"
                                                            value="{{ old('last_name', $address->last_name ?? '') }}" placeholder="Last Name">
                                                        @error('last_name')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>

                                                {{-- Email --}}
                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                        <label>Email</label>
                                                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                                            value="{{ old('email', $address->email ?? '') }}" placeholder="Email Address" required>
                                                        @error('email')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>

                                                {{-- Phone --}}
                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                        <label>Phone</label>
                                                        <div class="input-group">
                                                            <span class="input-group-text">+971</span>
                                                            <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
                                                                value="{{ old('phone', $address->phone ?? '') }}" placeholder="Phone Number"
                                                                maxlength="9" pattern="[1-9][0-9]{8}" inputmode="numeric"
                                                                oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/^0+/, '')"
                                                                required>
                                                        </div>
                                                        @error('phone')
                                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>

                                                {{-- Address Line 1 --}}
                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                        <label>Building Name</label>
                                                        <input type="text" name="address_1" class="form-control @error('address_1') is-invalid @enderror"
                                                            value="{{ old('address_1', $address->address ?? '') }}" placeholder="Building Name" required>
                                                        @error('address_1')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>

                                                {{-- Address Line 2 --}}
                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                        <label>Landmark</label>
                                                        <input type="text" name="address_2" class="form-control @error('address_2') is-invalid @enderror"
                                                            value="{{ old('address_2', $address->address_2 ?? '') }}" placeholder="Landmark" required>
                                                        @error('address_2')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>

                                                {{-- Country --}}
                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                        <label>Country</label>
                                                        <select name="country_id" class="select @error('country_id') is-invalid @enderror" id="country_id" required>
                                                            <option value="">Select Country</option>
                                                            @foreach ($countries as $country)
                                                                <option value="{{ $country->id }}" {{ old('country_id', $address->country_id ?? '') == $country->id ? 'selected' : '' }}>
                                                                    {{ $country->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        @error('country_id')
                                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>

                                                {{-- State --}}
                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                        <label>Emirate/States</label>
                                                        <select name="state_id" id="state_id"
                                                            class="form-select form-control @error('state_id') is-invalid @enderror" required>
                                                            <option value="">Select Emirate/States</option>
                                                            @if(old('state_id') || isset($address))
                                                                <option value="{{ old('state_id', $address->state_id ?? '') }}" selected>
                                                                    {{ old('state_name', $address->state->name ?? 'Selected State') }}
                                                                </option>
                                                            @endif
                                                        </select>
                                                        @error('state_id')
                                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>

                                                {{-- Area --}}
                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                        <label>Area</label>
                                                        <select name="area_id" id="area_id"
                                                            class="form-select form-control @error('area_id') is-invalid @enderror" required>
                                                            <option value="">Select Area</option>
                                                            @if(old('area_id') || isset($address))
                                                                <option value="{{ old('area_id', $address->city_id ?? '') }}" selected>
                                                                    {{ $address->city->name ?? 'Selected Area' }}
                                                                </option>
                                                            @endif
                                                        </select>
                                                        @error('area_id')
                                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>

                                                {{-- Address Type --}}
                                                <div class="col-lg-6">
                                                    <div class="d-flex pt-4">
                                                        @foreach(['Home', 'Office', 'Other'] as  $label)
                                                            <div class="form-check mb-20 me-4">
                                                                <input class="form-check-input @error('address_type') is-invalid @enderror"
                                                                    name="address_type" type="radio" value="{{ $label }}"
                                                                    id="address_type_{{ $label }}"
                                                                    {{ old('address_type', $address->address_type ?? '') == $label ? 'checked' : '' }} required>
                                                                <label class="form-check-label" for="address_type_{{ $label }}">{{ $label }}</label>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                    @error('address_type')
                                                        <div class="text-danger" style="font-size: 0.875em;">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                 <div class="col-lg-12">
                                                                    <div class="form-group">
                                                                        <input type="hidden" name="latitude" id="latitude" value="{{ old('latitude',$address->latitude) }}">
                                                                        <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude',$address->longitude) }}">
                                                                        <label>Select Location</label>
                                                                        <input type="text"
                                                                            class="form-control @error('location') is-invalid @enderror"
                                                                            placeholder="Select Location" name="location"
                                                                            value="{{ old('location',$address->location) }}" required id="location-input">
                                                                            {{-- {{$address->location}} --}}
                                                                        @error('location')
                                                                            <div class="invalid-feedback">{{ $message }}
                                                                            </div>
                                                                        @enderror
                                                                    <div id="map" style="height: 400px; width: 100%; margin-top: 20px;"></div>

                                                                    </div>
                                                         </div>

                                                {{-- Submit Button --}}
                                                <div class="col-lg-12 mt-3">
                                                    <button type="submit" class="theme-btn">
                                                        <span class="far fa-save"></span> {{ isset($address) ? 'Update Address' : 'Save Address' }}
                                                    </button>
                                                </div>

                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> <!-- user-wrapper -->
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
@include('front_end.inc.address-js')