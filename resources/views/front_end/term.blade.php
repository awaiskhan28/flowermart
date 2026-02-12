@extends('front_end.template.layout')
@section('content')

   <main class="main">

        <!-- breadcrumb -->
        <div class="site-breadcrumb">
            <div class="site-breadcrumb-bg" style="background: url({{asset('front_end/assets/img/breadcrumb/breadcrumb.webp')}})"></div>
            <div class="container">
                <div class="site-breadcrumb-wrap">
                    <h4 class="breadcrumb-title">Terms and Conditions</h4>
                    <ul class="breadcrumb-menu">
                        <li><a href="{{url('/')}}"><i class="far fa-home"></i> Home</a></li>
                        <li class="active">Terms and Conditions</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="container my-5">
        {!!$record->desc_en!!}
    </div>
   </main>

@endsection