@extends('front_end.template.layout')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8 mx-auto">
            
        <div class="login-form">
            <h5 class="mb-2">Reset Password</h5>

            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
        
                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" required class="form-control" value="{{ old('email') }}">
                    @error('email') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
        
                <div class="mb-3">
                    <label>New Password</label>
                    <input type="password" name="password" required class="form-control">
                    @error('password') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
        
                <div class="mb-3">
                    <label>Confirm Password</label>
                    <input type="password" name="password_confirmation" required class="form-control">
                </div>
        
                <button type="submit" class="btn theme-btn">Reset Password</button>
            </form>
            </div>
        </div>
    
    </div>
</div>
@endsection