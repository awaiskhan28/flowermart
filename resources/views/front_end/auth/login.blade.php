@extends('front_end.template.layout')
@php
    $previous = url()->previous();
    $path = parse_url($previous, PHP_URL_PATH);
    $normalizedPath = trim($path, '/');

    if (Str::startsWith($normalizedPath, 'reset-password') || $normalizedPath === 'register') {
        $previous = url('userdashboard');
    }
@endphp
@section('content')
<main class="main">
    <!-- login area -->
    <div class="login-area py-90">
        <div class="container">
            <div class="row">
                <!-- Login Form -->
                <div class="col-md-7 col-lg-6 mx-auto">
                    <div class="login-form">
                        <div class="login-header">
                            <p>Login with your FlowersMart account</p>
                        </div>
                        <form id="loginForm">
                            @csrf
                            <div class="form-group">
                                <label>Email Address</label>
                                <input type="email" name="email" class="form-control" placeholder="Your Email" required>
                                <span class="text-danger" id="email_error"></span>
                            </div>
                            <div class="form-group">
                                <label>Password</label>
                                <input type="password" name="password" class="form-control" placeholder="Your Password" required>
                                <span class="text-danger" id="password_error"></span>
                            </div>
                            <div class="d-flex justify-content-end mb-4">
                                {{-- <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                    <label class="form-check-label" for="remember">
                                        Remember Me
                                    </label>
                                </div> --}}
                                <a href="{{url('forgot-password')}}" class="forgot-pass">Forgot Password?</a>
                            </div>
                            <div class="d-flex align-items-center">
                                <button type="submit" class="theme-btn" id="loginBtn">
                                    <span class="btn-text"><i class="far fa-sign-in"></i> Login</span>
                                    <span class="btn-loader spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Social Login -->
                <div class="col-md-7 col-lg-6 mx-auto">
                    <div class="login-form">
                        <div class="login-header">
                            <img src="{{ asset('front_end/assets/images/logo.webp') }}" alt="">
                            <p>Other Login Methods</p>
                        </div>
                        <div class="login-footer">
                            <p>Don't have an account? <a href="{{ route('register') }}">Register.</a></p>
                            <div class="social-login">
                                <span class="social-divider">or</span>
                                <p>Continue with social media</p>
                                <div class="social-login-list">
                                    <a href="{{url('/auth/google')}}" class="gl-auth"><i class="fab fa-google"></i> Google</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!-- login area end -->
</main>
@endsection

@push('style')
<style>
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
    $('#loginForm').on('submit', function(e) {
        e.preventDefault();
        $('.text-danger').text('');

        $('#loginBtn .btn-text').addClass('d-none');
        $('#loginBtn .btn-loader').removeClass('d-none');
        $('#loginBtn').prop('disabled', true);

        $.ajax({
            url: "{{ route('login') }}",
            method: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                toastr.success(response.message || 'Login successful!');
                location.href = "{{$previous }}";
            },
            error: function(xhr) {
                $('#loginBtn .btn-text').removeClass('d-none');
                $('#loginBtn .btn-loader').addClass('d-none');
                $('#loginBtn').prop('disabled', false);

                if (xhr.status === 422) {
                    $.each(xhr.responseJSON.errors, function(key, val) {
                        $('#' + key + '_error').text(val[0]);
                    });
                } else if (xhr.status === 401) {
                    toastr.error(xhr.responseJSON.message || 'Invalid credentials');
                } else {
                    toastr.error('Something went wrong.');
                }
            }
        });
    });
</script>
@endpush
