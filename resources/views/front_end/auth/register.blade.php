@extends('front_end.template.layout')

@section('content')
    <main class="main">
        <!-- breadcrumb -->
        <div class="site-breadcrumb">
            <div class="site-breadcrumb-bg" style="background: url({{ asset('front_end/assets/img/breadcrumb/01.jpg') }})">
            </div>
            <div class="container">
                <div class="site-breadcrumb-wrap">
                    <h4 class="breadcrumb-title">Register</h4>
                    <ul class="breadcrumb-menu">
                        <li><a href="{{ url('/') }}"><i class="far fa-home"></i> Home</a></li>
                        <li class="active">Register</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- register area -->
        <div class="login-area py-100">
            <div class="container">
                <div class="row">
                    <div class="col-md-6 mx-auto">
                        <div class="login-form">
                            <div class="login-header">
                                <p>Create your free gifoy account</p>
                            </div>
                            <form id="registerForm">
                                @csrf
                                <div class="form-group">
                                    <label>Full Name</label>
                                    <input type="text" name="name" class="form-control" placeholder="Your Name"
                                        required>
                                    <span class="text-danger" id="name_error"></span>
                                </div>

                                <div class="form-group">
                                    <label>Email Address</label>
                                    <input type="text" name="email" class="form-control" placeholder="Your Email"
                                        required>
                                    <span class="text-danger" id="email_error"></span>
                                </div>

                                <div class="form-group">
                                    <label>Phone Number <span class="d-none isVerified"><i
                                                class="fas fa-check-circle text-success"></i></span></label>
                                    <div class="input-group border rounded px-2 align-items-center">
                                        <select class="form-select border-0" style="max-width: 90px;" id="country_code"
                                            disabled>
                                            <option selected value="+971">+971</option>
                                        </select>
                                        <input type="number" id="phone_number" name="phone" class="form-control border-0"
                                            placeholder="Your Phone Number" max-length="9" min-length="9"
                                            pattern="[1-9][0-9]{8}"
                                            oninput="this.value = this.value.replace(/^0+/, '').replace(/\D/g, '').slice(0,9)"
                                            required>


                                        <span class="verify-btn pt-2" id="verifyPhoneBtn">Verify</span>
                                        <span class="verify-btn pt-2 d-none" id="editPhoneBtn">Edit</span>
                                    </div>
                                    <span class="text-danger" id="phone_error"></span>
                                </div>
                                <input type="hidden" id="phone_verified" name="phone_verified" value="0">

                                <div class="form-group position-relative">
                                    <label>Password</label>
                                    <input type="password" name="password" id="password" class="form-control"
                                        placeholder="Password" required>
                                    <span class="verify-btn position-absolute pt-2" style="top: 35px; right: 15px;"
                                        id="togglePassword">Show</span>
                                    <span class="text-danger" id="password_error"></span>
                                </div>

                                <div class="form-check form-group">
                                    <input class="form-check-input" name="terms" type="checkbox" value="1"
                                        id="agree">
                                    <label class="form-check-label" for="agree">
                                        I agree with the <a href="{{ route('term') }}">Terms Of Service.</a>
                                    </label>
                                    <br>
                                    <span class="text-danger" id="terms_error"></span>
                                </div>

                                <div class="d-flex align-items-center">
                                    <button type="submit" id="registerBtn" class="theme-btn" disabled>
                                        <span class="btn-text"><i class="far fa-paper-plane"></i> Register</span>
                                        <span class="btn-loader spinner-border spinner-border-sm d-none" role="status"
                                            aria-hidden="true"></span>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="col-md-6 mx-auto">
                        <div class="login-form">
                            <div class="login-header">
                                <img src="{{ asset('front_end/assets/images/logo.webp') }}" alt="">
                                <p>Other Authentication Methods</p>
                            </div>
                            <div class="login-footer">
                                <p>Already have an account? <a href="{{ route('login') }}">Login.</a></p>
                                <div class="social-login">
                                    <span class="social-divider">or</span>
                                    <p>Continue with social media</p>
                                    <div class="social-login-list">
                                        <a href="{{ url('/auth/google') }}" class="gl-auth"><i class="fab fa-google"></i>
                                            Google</a>
                                    </div>
                                </div>
                            </div>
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

        // Auto focus OTP inputs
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

        $('#registerForm').on('submit', function(e) {
            e.preventDefault();

            if (!verifiedPhone) {
                $('#phone_error').text('Please verify your phone number first.');
                return;
            }

            $('.text-danger').text('');
            $('#registerBtn .btn-text').addClass('d-none');
            $('#registerBtn .btn-loader').removeClass('d-none');

            $.ajax({
                url: "{{ route('register.store') }}",
                type: "POST",
                data: $(this).serialize(),
                success: function(response) {
                    toastr.success(response.message);
                    setTimeout(() => {
                        location.href = "{{ url('/login') }}";
                    }, 1000);
                },
                error: function(xhr) {
                    $('#registerBtn .btn-text').removeClass('d-none');
                    $('#registerBtn .btn-loader').addClass('d-none');

                    if (xhr.status === 422) {
                        $.each(xhr.responseJSON.errors, function(key, val) {
                            $('#' + key + '_error').text(val[0]);
                        });
                    } else {
                        toastr.error('Something went wrong.');
                    }
                }
            });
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
