@extends('front_end.template.layout')
@section('content')
    <main class="main">

        <!-- breadcrumb -->
        <div class="site-breadcrumb">
            <div class="site-breadcrumb-bg" style="background: url({{asset('front_end/assets/img/breadcrumb/breadcrumb.webp')}})">
            </div>
            <div class="container">
                <div class="site-breadcrumb-wrap">
                    <h4 class="breadcrumb-title">My Profile</h4>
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
                    <h4 class="user-card-title">Add New Address</h4>
                    <div class="user-card-header-right">
                        <a href="{{ route('address') }}" class="theme-btn">
                            <span class="fas fa-arrow-left"></span> Address List
                        </a>
                    </div>
                </div>
                <div class="user-form">
                    <form action="{{ route('address.save') }}" method="POST" id="addressForm">
                        @csrf
                        <div class="row">

                            {{-- First Name --}}
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label>First Name</label>
                                    <input type="text" name="first_name"
                                        class="form-control @error('first_name') is-invalid @enderror"
                                        value="{{ old('first_name') }}" placeholder="First Name" required>
                                    @error('first_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Last Name --}}
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label>Last Name</label>
                                    <input type="text" name="last_name"
                                        class="form-control @error('last_name') is-invalid @enderror"
                                        value="{{ old('last_name') }}" placeholder="Last Name">
                                    @error('last_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Email --}}
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="email" name="email"
                                        class="form-control @error('email') is-invalid @enderror"
                                        value="{{ old('email') }}" placeholder="Email Address" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Phone with Country Code --}}
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label>Phone</label>
                                    <div class="input-group">
                                        <span class="input-group-text">+971</span>
                                        <input type="text" name="phone"
                                            class="form-control @error('phone') is-invalid @enderror"
                                            value="{{ old('phone') }}" placeholder="Phone Number"
                                            maxlength="9"
                                            pattern="[1-9][0-9]{8}"
                                            inputmode="numeric"
                                            oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/^0+/, '')"
                                            required>
                                    </div>
                                    @error('phone')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Address 1 --}}
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label>Building Name</label>
                                    <input type="text" name="address_1"
                                        class="form-control @error('address_1') is-invalid @enderror"
                                        value="{{ old('address_1') }}" placeholder="Building Name" required>
                                    @error('address_1')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Address 2 --}}
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label>Landmark</label>
                                    <input type="text" name="address_2"
                                        class="form-control @error('address_2') is-invalid @enderror"
                                        value="{{ old('address_2') }}" placeholder="Landmark" required>
                                    @error('address_2')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Country --}}
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label>Country</label>
                                    <select name="country_id"
                                        class="select @error('country_id') is-invalid @enderror" id="country_id" required>
                                        <option value="">Select Country</option>
                                        @foreach ($countries as $country)
                                            <option value="{{ $country->id }}" {{ old('country_id') == $country->id ? 'selected' : '' }}>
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
                                        class="form-select form-control @error('state_id') is-invalid @enderror"
                                        required>
                                        <option value="">Select Emirate/States</option>
                                        @if(old('state_id'))
                                            <option value="{{ old('state_id') }}" selected>{{ old('state_name', 'Selected State') }}</option>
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
                                        class="form-select form-control @error('area_id') is-invalid @enderror"
                                        required>
                                        <option value="">Select Area</option>
                                        @if(old('area_id'))
                                            <option value="{{ old('area_id') }}" selected>{{ old('area_name', 'Selected Area') }}</option>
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
                                    <div class="form-check mb-20 me-4">
                                        <input class="form-check-input @error('address_type') is-invalid @enderror"
                                            name="address_type" type="radio" value="Home" id="home"
                                            {{ old('address_type') == '1' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="home">Home</label>
                                    </div>
                                    <div class="form-check mb-20 me-4">
                                        <input class="form-check-input @error('address_type') is-invalid @enderror"
                                            name="address_type" type="radio" value="Office" id="office"
                                            {{ old('address_type') == '2' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="office">Office</label>
                                    </div>
                                    <div class="form-check mb-20">
                                        <input class="form-check-input @error('address_type') is-invalid @enderror"
                                            name="address_type" type="radio" value="Other" id="other"
                                            {{ old('address_type') == '3' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="other">Other</label>
                                    </div>
                                </div>
                                @error('address_type')
                                    <div class="text-danger" style="font-size: 0.875em;">
                                        {{ $message }}
                                    </div>
                                @enderror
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

                            {{-- Submit Button --}}
                            <div class="col-lg-12 mt-3">
                                <button type="submit" class="theme-btn">
                                    <span class="far fa-save"></span> Save Address
                                </button>
                            </div>

                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

                    </div>
                </div>
            </div>
        </div>
        
    </main>
@endsection
@push('script')
    <script>
        $('#country_id').change(function() {
    let countryId = $(this).val();
    console.log(countryId);
    if (countryId) {
        $.ajax({
            url: "{{ url('get-states') }}/" + countryId,
            type: 'GET',
            success: function(response) {
                let stateSelect = $('#state_id');
                stateSelect.empty().append('<option value="">Select State</option>');

                $.each(response.states, function(i, state) {
                    stateSelect.append('<option value="'+state.id+'">'+state.name+'</option>');
                });

                $('#area_id').empty().append('<option value="">Select Area</option>');
            }
        });
    } else {
        $('#state_id').empty().append('<option value="">Select State</option>');
        $('#area_id').empty().append('<option value="">Select Area</option>');
    }
});
          $('#state_id').change(function() {
        let stateId = $(this).val();
        if (stateId) {
            $.ajax({
                url: "{{url('get-areas')}}/" + stateId,
                type: 'GET',
                success: function(areas) {
                    let areaSelect = $('#area_id');
                    areaSelect.empty().append('<option value="">Select Area</option>');
                    $.each(areas, function(i, area) {
                        areaSelect.append('<option value="'+area.id+'">'+area.name+'</option>');
                    });
                }
            });
        } else {
            $('#area').empty().append('<option value="">Select Area</option>');
        }
    });
    </script>
@endpush
@include('front_end.inc.address-js')