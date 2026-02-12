@extends('front_end.template.layout')
@section('content')
<main class="main">

        <!-- breadcrumb -->
        <div class="site-breadcrumb">
            <div class="site-breadcrumb-bg" style="background: url({{asset('front_end/assets/img/breadcrumb/breadcrumb.webp')}})"></div>
            <div class="container">
                <div class="site-breadcrumb-wrap">
                    <h4 class="breadcrumb-title">Address List</h4>
                    <ul class="breadcrumb-menu">
                        <li><a href="{{url('/')}}"><i class="far fa-home"></i> Home</a></li>
                        <li class="active">Address List</li>
                    </ul>
                </div>
            </div>
        </div>
        <!-- breadcrumb end -->


        <!-- user dashboard -->
        <div class="user-area address-list-wrap-table pt-30 pb-30">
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
                                        <div class="user-card-header">
                                            <h4 class="user-card-title">Address List</h4>
                                            <div class="user-card-header-right">
                                                <a href="{{route('address.create')}}" class="theme-btn"><span class="far fa-plus-circle"></span>Add Address</a>
                                            </div>
                                        </div>
                                        @if (count(Auth::user()->addresses))
                                            
                                        <div class="table-responsive">
                                            <table class="table table-borderless text-nowrap">
                                                <thead>
                                                    <tr>
                                                        <th>Name</th>
                                                        <th>Address</th>
                                                        <th>Email</th>
                                                        <th>Phone</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                 @foreach (Auth::user()->addresses()->where('deleted','=',0)->latest()->get() as $address)
                                                        <tr>
                                                        <td><span class="table-list-code">{{$address->name??$address->full_name}}</span></td>
                                                        <td>{{$address->address}}</td>
                                                        <td>{{$address->email}}</td>
                                                        <td>{{$address->dial_code}}{{$address->phone}}</td>
                                                        <td>
                                                            <a href="{{route('address.edit',['id'=>$address->id])}}" class="btn btn-outline-secondary btn-sm rounded-2" data-tooltip="tooltip" title="Edit"><i class="far fa-pen"></i></a>
                                                            <a href="{{route('address.delete',['id'=>$address->id])}}" class="btn btn-outline-danger btn-sm rounded-2" data-tooltip="tooltip" title="Delete"><i class="far fa-trash-can"></i></a>
                                                            {{-- <div class="form-check">
                                                                <input class="form-check-input" type="radio" checked name="method" id="ssm-1">
                                                                <label class="form-check-label" for="ssm-1">
                                                                    Default
                                                                </label>
                                                              </div> --}}
                                                        </td>
                                                    </tr>
                                                   
                                                 @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                        @else 
       <div class="container">
                <div class="empty-area">
                    <img class="img-empt mb-4" src="{{asset('front_end/assets/images/placeholder/no-address.webp')}}" alt="No Address Found">
                    <h2 class="title-empt mb-3">No Active Address</h2>
                    <p class="txt-empt">Oops! Looks like you haven’t added any address</p>
                    <a href="{{url('/add-address')}}" class="theme-btn mt-30">Add New Address <i class="fas fa-arrow-right"></i></a>
                </div>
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
        <!-- user dashboard end -->
         <style>
            .address-list-wrap-table .form-check {
                font-size: 12px;
                margin-top: 5px;
            }
         </style>

    </main>
@endsection