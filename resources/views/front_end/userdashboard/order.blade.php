@extends('front_end.template.layout')
@section('content')
<main class="main">

    <!-- breadcrumb -->
    <div class="site-breadcrumb">
        <div class="site-breadcrumb-bg" style="background: url({{asset('front_end/assets/img/breadcrumb/breadcrumb.webp')}})"></div>
        <div class="container">
            <div class="site-breadcrumb-wrap">
                <h4 class="breadcrumb-title">My Orders</h4>
                <ul class="breadcrumb-menu">
                    <li><a href="{{ route('home') }}"><i class="far fa-home"></i> Home</a></li>
                    <li class="active">My Orders</li>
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
                                <div class="user-card">
                                    <div class="user-card-header d-flex justify-content-between align-items-center">
                                        <h4 class="user-card-title">My Orders</h4>
                                        <div class="user-card-header-right d-flex gap-2">
                                            <select id="status" class="form-control select-nosearch">
                                                <option value="">All</option>
                                                <option value="0">Pending</option>
                                                <option value="1">Accepted</option>
                                                <option value="2">Ready for Delivery</option>
                                                <option value="3">Dispatched</option>
                                                <option value="4">Delivered</option>
                                                <option value="5">Canceled</option>
                                                <option value="6">Rejected</option>
                                            </select>
                                            <div class="form-group m-0 position-relative">
                                                <input type="text" class="form-control" id="search-keyword" placeholder="Search...">
                                                <i class="far fa-search position-absolute" style="right: 10px; top: 50%; transform: translateY(-50%);"></i>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="table-responsive">
                                        <table class="table table-borderless text-nowrap">
                                            <thead>
                                                <tr>
                                                    <th>#Order No</th>
                                                    <th>Purchased Date</th>
                                                    <th>Total</th>
                                                    <th>Status</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody id="order-table-body">
                                                {{-- AJAX content goes here --}}
                                            </tbody>
                                        </table>
                                    </div>

                                    <!-- pagination -->
                                    <div class="pagination-area mt-4 mb-3" id="pagination-links">
                                        {{-- AJAX pagination links here --}}
                                    </div>
                                    <!-- pagination end -->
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
$(document).ready(function () {
    let status = '';
    let currentPage = 1;

    function fetchOrders(page = 1) {
        $.ajax({
            url: "{{ route('orders.ajax') }}",
            type: "GET",
            data: {
                status: status,
                page: page
            },
            success: function (res) {
                if (res.html.length<=0) {
                     $('.user-card').html(emptyCard)
                }else{
                $('#order-table-body').html(res.html);
                $('#pagination-links').html(res.pagination);
            }
            },
            error: function () {
                alert('Failed to load orders.');
            }
        });
    }

    $('#status').on('change', function () {
        status = $(this).val();
        fetchOrders(1);
    });

    $(document).on('click', '.pagination a', function (e) {
        e.preventDefault();
        const page = $(this).attr('href').split('page=')[1];
        fetchOrders(page);
    });

    $('#search-keyword').on('keyup', function () {
        const keyword = $(this).val().toLowerCase();
        $('#order-table-body tr').filter(function () {
            $(this).toggle($(this).text().toLowerCase().indexOf(keyword) > -1);
        });
    });

    fetchOrders();
});

let emptyCard=  `<div class="container">

  

                <div class="empty-area">
                    <img class="img-empt mb-4" src="{{asset('front_end/assets/images/placeholder/no-orders.webp')}}" alt="cart page">
                    <h2 class="title-empt mb-3">💐 Your Order List Needs a Little More Petal Power!</h2>
                    <p class="txt-empt">Oops! Looks like you haven’t added any blooms or gifts yet.</p>
                    <a href="{{url('/')}}" class="theme-btn mt-30">Shop Fresh Flowers <i class="fas fa-arrow-right"></i></a>
                </div>
        </div>`;
</script>
@endpush
