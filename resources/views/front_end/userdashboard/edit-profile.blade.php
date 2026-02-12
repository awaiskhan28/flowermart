@extends('front_end.template.layout')
@section('content')
    <main class="main">

        <!-- breadcrumb -->
        <div class="site-breadcrumb">
            <div class="site-breadcrumb-bg"
                style="background: url({{ asset('front_end/assets/img/breadcrumb/breadcrumb.webp') }})">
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
                                <!-- Success Message -->


                                <!-- Profile Info -->
                                <div class="col-lg-12">
                                    <div class="user-card">
                                        <h4 class="user-card-title">Profile Info</h4>
                                        <div class="user-form">
                                            <form method="POST" action="{{ route('update.profile') }}">
                                                @csrf
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label>Full Name</label>
                                                            <input type="text" name="full_name"
                                                                class="form-control @error('full_name') is-invalid @enderror"
                                                                value="{{ old('full_name', auth()->user()->name) }}">
                                                            @error('full_name')
                                                                <span class="text-danger">{{ $message }}</span>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                    {{-- <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>Last Name</label>
                                                        <input type="text" name="last_name" class="form-control @error('last_name') is-invalid @enderror"
                                                               value="{{ old('last_name', auth()->user()->last_name) }}">
                                                        @error('last_name')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div> --}}
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label>Email</label>
                                                            <input type="email" name="email"
                                                                class="form-control @error('email') is-invalid @enderror"
                                                                value="{{ old('email', auth()->user()->email) }}">
                                                            @error('email')
                                                                <span class="text-danger">{{ $message }}</span>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label>Phone Number <span
                                                                    class="d-none isVerified"></span></label>
                                                            <div class="input-group border rounded px-2 align-items-center">
                                                                <select class="form-select border-0"
                                                                    style="max-width: 90px;" id="country_code" disabled>
                                                                    <option selected value="+971">+971</option>
                                                                </select>
                                                                <input type="text" id="phone_number" name="phone"
                                                                    class="form-control border-0"
                                                                    placeholder="Your Phone Number" max-length="9"
                                                                    min-length="9" readonly
                                                                    value="{{ Auth::user()->phone }}"
                                                                    pattern="[1-9][0-9]{8}"
                                                                    oninput="this.value = this.value.replace(/^0+/, '').replace(/\D/g, '').slice(0,9)"
                                                                    required>


                                                                <span class="verify-btn pt-2 d-none"
                                                                    id="verifyPhoneBtn">Verify</span>
                                                                <span class="verify-btn pt-2 " id="editPhoneBtn">Edit</span>
                                                            </div>
                                                            <span class="text-danger" id="phone_error"></span>
                                                        </div>
                                                        <input type="hidden" id="phone_verified" name="phone_verified"
                                                            value="0">


                                                    </div>
                                                    {{-- <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label>Address</label>
                                                        <input type="text" name="address" class="form-control @error('address') is-invalid @enderror"
                                                               value="{{ old('address', auth()->user()->address) }}">
                                                        @error('address')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div> --}}
                                                </div>
                                                <button type="submit" class="theme-btn" id="registerBtn"><span
                                                        class="far fa-user"></span>
                                                    Save Changes</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                <!-- Change Password -->
                                <div class="col-lg-12 mt-4">
                                    <div class="user-card">
                                        <h4 class="user-card-title">Change Password</h4>
                                        <div class="user-form">
                                            <form method="POST" action="{{ route('update.password') }}">
                                                @csrf
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label>Old Password</label>
                                                            <input type="password" name="current_password"
                                                                class="form-control @error('current_password') is-invalid @enderror">
                                                            @error('current_password')
                                                                <span class="text-danger">{{ $message }}</span>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label>New Password</label>
                                                            <input type="password" name="new_password"
                                                                class="form-control @error('new_password') is-invalid @enderror">
                                                            @error('new_password')
                                                                <span class="text-danger">{{ $message }}</span>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label>Re-Type Password</label>
                                                            <input type="password" name="new_password_confirmation"
                                                                class="form-control">
                                                        </div>
                                                    </div>
                                                </div>
                                                <button type="submit" class="theme-btn"><span class="far fa-key"></span>
                                                    Change Password</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div> <!-- row -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>


    <!-- OTP Modal -->
    <div class="modal fade" id="otpModal" tabindex="-1" aria-labelledby="otpModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content text-center p-4">
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="modal" aria-label="Close"></button>
                <h5 class="fw-bold mb-2">OTP Verification</h5>
                <p class="mb-3">Enter the 4-digit code sent to your mobile number <span
                        id="maskedPhone">+971XXXXXXX</span></p>

                <form id="otpForm" class="d-flex flex-column align-items-center gap-3">
                    <div class="d-flex justify-content-center gap-2">
                        <input type="text" inputmode="numeric" pattern="\d*" maxlength="1"
                            class="form-control otp-input text-center" />
                        <input type="text" inputmode="numeric" pattern="\d*" maxlength="1"
                            class="form-control otp-input text-center" />
                        <input type="text" inputmode="numeric" pattern="\d*" maxlength="1"
                            class="form-control otp-input text-center" />
                        <input type="text" inputmode="numeric" pattern="\d*" maxlength="1"
                            class="form-control otp-input text-center" />

                    </div>
                    <span class="text-danger" id="otp_error"></span>
                    <button type="submit" class="theme-btn w-100 mt-2">Verify</button>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('style')
    <style>
        .verify-btn {
            color: #ff69b4;
            font-weight: 500;
            cursor: pointer;
            border: none;
            background: none;
        }

        .otp-input {
            width: 50px;
            height: 50px;
            font-size: 20px;
            border-radius: 10px;
            border: 1px solid #ddd;
        }

        .otp-input:focus {
            outline: none;
            border-color: #ff69b4;
            box-shadow: 0 0 5px #ff69b4;
        }

        .form-control:focus {
            box-shadow: none;
        }

        .theme-btn[disabled] {
            opacity: 0.5;
            pointer-events: none;
        }

        .btn-loader {
            margin-left: 10px;
        }
    </style>
@endpush

@push('script')
    <script>
        let verifiedPhone = false;

        document.querySelectorAll('.otp-input').forEach((input, index, inputs) => {
            input.addEventListener('input', () => {
                input.value = input.value.replace(/[^0-9]/g, '').slice(0, 1); // only 1 digit
                if (input.value && index < inputs.length - 1) {
                    inputs[index + 1].focus(); // move to next
                }
            });

            input.addEventListener('keydown', (e) => {
                if (e.key === 'Backspace' && !input.value && index > 0) {
                    inputs[index - 1].focus(); // go back
                }
            });
        });

        $('#verifyPhoneBtn').on('click', function() {
            const phone = $('#phone_number').val();
            const code = $('#country_code').val();

            if (!phone.match(/^[1-9][0-9]{8}$/)) {
                $('#phone_error').text('Enter a valid 9-digit number');
                return;
            }

            $('#phone_error').text('');

            const masked = code + phone.slice(0, 2) + '****' + phone.slice(-2);
            $('#maskedPhone').text(masked);

            $.ajax({
                url: '{{ route('phone.sendOtp') }}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    phone: phone,
                    country_code: code
                },
                success: function() {
                    $('#otpModal').modal('show');
                    toastr.info('OTP sent to your phone.');
                },
                error: function() {
                    toastr.error('Failed to send OTP.');
                }
            });
        });

        $('#otpForm').on('submit', function(e) {
            e.preventDefault();

            const otp = Array.from(document.querySelectorAll('.otp-input')).map(i => i.value).join('');
            const phone = $('#phone_number').val();
            const code = $('#country_code').val();

            if (otp.length !== 4) {
                $('#otp_error').text('Please enter all 4 digits');
                return;
            }

            $.ajax({
                url: '{{ route('phone.verifyOtp') }}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    otp: otp,
                    phone: phone,
                    country_code: code
                },
                success: function() {
                    verifiedPhone = true;
                    $('.isVerified').toggleClass('d-none')
                    $('#phone_verified').val(1);
                    $('#registerBtn').prop('disabled', false);
                    $('#otpModal').modal('hide');

                    $('#verifyPhoneBtn').addClass('d-none');
                    $('#editPhoneBtn').removeClass('d-none');
                    $('#phone_number').prop('readonly', true);

                    // Clear OTP fields
                    document.querySelectorAll('.otp-input').forEach(i => i.value = '');

                    toastr.success('Phone verified successfully!');
                },
                error: function() {
                    $('#otp_error').text('Invalid OTP');
                }
            });
        });

        $('#editPhoneBtn').on('click', function() {
            $('#phone_number').prop('readonly', false);
            $('#phone_number').val('');
            $('#verifyPhoneBtn').removeClass('d-none');
            $('#editPhoneBtn').addClass('d-none');
            $('#phone_verified').val(0);
            verifiedPhone = false;
            $('.isVerified').toggleClass('d-none')
            $('#registerBtn').prop('disabled', true);
        });



        // Toggle password visibility
        $('#togglePassword').on('click', function() {
            const pass = $('#password');
            const type = pass.attr('type') === 'password' ? 'text' : 'password';
            pass.attr('type', type);
            $(this).text(type === 'password' ? 'Show' : 'Hide');
        });
    </script>
@endpush
