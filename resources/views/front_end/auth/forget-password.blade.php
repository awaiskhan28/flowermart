@extends('front_end.template.layout')

@section('content')

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8 mx-auto">
            
        <div class="login-form">
    <h4 class="mb-3">Forgot Password</h4>

    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf
      
             <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" required class="form-control">
            @error('email') <span class="text-danger">{{ $message }}</span> @enderror
        </div>
        <button type="submit" class="btn theme-btn">Send Reset Link</button>
       </div>
        </div>
    </form>
       </div>
       </div>
       </div>


</div>
@endsection