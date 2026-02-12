@extends('front_end.template.layout')
@section('content')
    <main class="main">

        <!-- breadcrumb -->
        <div class="site-breadcrumb">
            <div class="site-breadcrumb-bg"
                style="background: url({{ asset('front_end/assets/img/breadcrumb/breadcrumb.webp') }})"></div>
            <div class="container">
                <div class="site-breadcrumb-wrap">
                    <h4 class="breadcrumb-title">Order Details (#{{ $order->order_number }})</h4>
                    <ul class="breadcrumb-menu">
                        <li><a href="{{ url('/') }}"><i class="far fa-home"></i> Home</a></li>
                        <li class="active">Order Details</li>
                    </ul>
                </div>
            </div>
        </div>
        <!-- breadcrumb end -->


        <!-- user dashboard -->
        <div class="user-area pt-30 pb-30">
            <div class="container">
                <div class="row">
                    <div class="col-lg-3">
                        @include('front_end.userdashboard.sidebar')
                    </div>
                    <div class="col-lg-9">
                        <div class="user-wrapper">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="user-card user-order-detail">
                                        <div class="user-card-header">
                                            <h4 class="user-card-title">Order Details (#{{ $order->order_number }})</h4>
                                            <div class="user-card-header-right">
                                                <a href="{{ route('orders') }}" class="theme-btn"><span
                                                        class="fas fa-arrow-left"></span>Order List</a>
                                            </div>
                                        </div>
                                        <div class="table-responsive">
                                            <table class="table table-borderless text-nowrap">
                                                <thead>
                                                    <tr>
                                                        <th>Product</th>
                                                        <th>Quantity</th>
                                                        <th>Total</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($order->products as $product)
                                                        <tr>
                                                            <td>
                                                                <div class="table-list-info">
                                                                    <a href="#">
                                                                        <div class="table-list-img">
                                                                            <img src="{{ get_uploaded_image_url($product?->product->thumbnail, 'product_image_upload_dir') }}"
                                                                                alt="{{ $product->img_alt }}">
                                                                        </div>
                                                                        <div class="table-list-content">
                                                                            <h6>{{ $product->product?->product_name }}</h6>
                                                                        </div>
                                                                    </a>
                                                                </div>
                                                            </td>
                                                            <td>{{ $product->quantity }}</td>
                                                            <td>{{ $product->quantity }} X AED {{ $product->price }} =
                                                                {{ $product->total }}</td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                 <div class="order-detail-content">
                                                    <h5>Order Status</h5>
                                                    {!! order_status($order->status) !!}
                                                    <p>{{ Carbon\Carbon::parse($order->created_at)->format('d M ,Y g:i:s A') }}
                                                    </p>
                                                </div>
                                            </div>
                                             <div class="col-lg-6">
                                               
                                                <div class="order-detail-content">
                                                    <h5>Order Summary</h5>
                                                    <ul>
                                                        <li>Subtotal<span>AED {{ $order->total }}</span></li>
                                                        <li>Shipping Charge<span>{{ $order->shipping_charge == 0 ? 'FREE' : 'AED ' . $order->shipping_charge }}</span>
                                                        </li>
                                                        @if ($order->discount)
                                                            <li>Discount<span>{{ $order->discount }}</span></li>
                                                        @endif
                                                        <li>Vat <span>{{ $order->vat }}</span></li>
                                                        <li>Total<span>{{ $order->grand_total }}</span></li>
                                                    </ul>
                                                    {{-- <p class="mt-4">Paid by Credit/Debit Card</p> --}}
                                                </div>
                                            </div>
                                            <div class="col-lg-12">

                                                @if ($order->address)
                                                    <div class="order-detail-content">
                                                        <h5>Shipping Address</h5>
                                                        <table class="info-table">
                                                            <tr>
                                                                <td><strong>Name:</strong></td>
                                                                <td>{{ $order->address->first_name . ' ' . $order->address->last_name ?? 'N/A' }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td><strong>Email:</strong></td>
                                                                <td>{{ $order->address->email ?? 'N/A' }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td><strong>Phone:</strong></td>
                                                                <td>{{ $order->address->dail_code??'+971' }} {{ $order->address->phone ?? 'N/A' }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td><strong>Address:</strong></td>
                                                                <td>
                                                                    {{ $order->address->address ?? '' }},
                                                                    {{ $order->address->address_2 ?? '' }},
                                                                    {{ $order->address->city?->name }},
                                                                    {{ $order->address->state?->name }},
                                                                    {{ $order->address->country?->name }}
                                                                </td>
                                                            </tr>

                                                            <tr>
                                                                <td><strong>Location:</strong></td>
                                                                <td>

                                                                    {{ $order->address->location ?? '' }}
                                                                    <a href="https://www.google.com/maps?q={{ $order->address->latitude }},{{ $order->address->longitude }}"
                                                                        target="_blank" class="text-success mx-3"> <br> View
                                                                        on Google Map
                                                                    </a>
                                                                </td>
                                                            </tr>
                                                        </table>
                                                    </div>
                                                @endif

                                            </div>
                                           
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- user dashboard end -->

    </main>
@endsection
