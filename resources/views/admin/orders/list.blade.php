@extends("admin.template.layout")

@section('header')
    <link rel="stylesheet" type="text/css" href="{{ asset('') }}admin_assets/plugins/table/datatable/datatables.css">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('') }}admin_assets/plugins/table/datatable/custom_dt_customer.css">
@stop


@section('content')
    <div class="card">
        <div class="card-body">
            <div class="dataTables_wrapper container-fluid dt-bootstrap4">
                <form action="" method="get">
                    <div class="row">
                        <div class="col-md-3 mb-3 ">
                            <label for="container_in" class="form-label">Order Status</label>
                          <select type="text" class="form-control select-nosearch" id="status" name="status">
    <option value="">All</option>
    @foreach(App\Models\OrderModel::StatusList() as $key => $label)
        <option value="{{ $key }}" {{ (string)$status === (string)$key ? 'selected' : '' }}>
            {{ $label }}
        </option>
    @endforeach
</select>
                        </div>

                        <div class="col-md-3 form-group">
                            <label>Date From</label>
                            <input type="text" name="from" class="form-control flatpickr-input" autocomplete="off" value="{{ $from?date('Y-m-d',strtotime($from)):'' }}">
                        </div>
                        <div class="col-md-3 form-group">
                            <label>Date To</label>
                            <input type="text" name="to" class="form-control flatpickr-input" autocomplete="off" value="{{ $to?date('Y-m-d',strtotime($to)):'' }}">
                        </div>
                        <div class="col-md-3 form-group">
                            <label>Search Order No</label>
                            <input type="text" name="order_id" class="form-control" maxlength="18" autocomplete="off" value="{{$_GET['order_id']??''}}">
                        </div>
                        @if(isset($_GET['customer']))
                        <input type="hidden" name="customer" id="customer" value="{{$_GET['customer']??''}}">
                        @else
                        <div class="col-md-3 form-group">
                            <label>Customer Name</label>
                            <input type="text" name="name" class="form-control" autocomplete="off" value="{{$name}}">
                        </div>
                        @endif
                        <div class="col-md-6 form-group mt-4">
                            <button type="submit" class="btn btn-primary mb-4 ml-2 btn-rounded">Search</button>
                            @if(isset($_GET['customer']))
                            <a href="{{url('admin/orders')}}?customer={{$_GET['customer']}}" class="btn btn-warning mb-4 ml-2 btn-rounded">Clear</a>
                            @else
                            <a href="{{url('admin/orders')}}" class="btn btn-warning mb-4 ml-2 btn-rounded">Clear</a>
                            @endif

                            @if (request()->query('report'))
                            <input type="hidden" value="1" name="report">
                        <button  class="btn btn-primary mb-4 ml-2 btn-rounded" name="export" value="1">Export</button>
                                
                            @endif


                        </div>

                    </div>
                </form>
                
                    <div class="row mt-3 d-none">
                        <div class="col-sm-12 col-md-6">
                            <div class="dataTables_length" id="column-filter_length">
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive">
                    <table class="table table-condensed table-striped" id="orders_listing">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Order No</th>
                                <th>Customer </th>
                                <th>Total</th>
                                <th>Payment Mode</th> 
                                <th>Order Status</th> 
                                <th>Order Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                          
                         <tbody>
                        @if ($list->total() > 0)
                       

                            <?php $i = $list->perPage() * ($list->currentPage() - 1); ?>
                            @foreach ($list as $item)
                                <?php   $i++; ?>
                                <tr>
                                    <td>{{ $i }}</td>
                                    <td> {{$item->order_number}}</td>
                                    <td>{{ $item->customer->name }}
                                        <br>
                                        {{ $item->customer->phone }}
                                    </td>
                                  
                                    <td>{{ $item->grand_total }}</td>
                                    <td>{{payment_mode($item->payment_mode)}}</td>
                                    <td>{!! order_status($item->status) !!}</td>
                                    <td>{{ get_date_in_timezone($item->created_at, 'd-M-y h:i A') }}</td>
                                    <td class="text-center">
                                        <a href="{{ url('admin/order_details/' . $item->order_id) }}" class="btn btn-info btn-sm"></i> Details</a>
                                    </td>
                                </tr>
                            @endforeach
                             @else
                             <tr><td colspan="12" align="center" class="pt-2 p-0">
                        
                        <div class="alert alert-warning">
                            <p>No Orders found</p>
                        </div>
                    </td>
                </tr>
                    @endif
                        </tbody>
                       
                    </table>
                </div>


                    <div class="col-sm-12 col-md-12 pull-right">
                        <div class="dataTables_paginate paging_simple_numbers" id="example2_paginate">
                            {!! $list->links('admin.template.pagination') !!}
                        </div>
                    </div>

                
            </div>
        </div>
    </div>

   
@stop

@section('script')
    <script src="{{asset('')}}admin-assets/plugins/table/datatable/datatables.js"></script>
<link rel="stylesheet" type="text/css" href="{{asset('')}}admin-assets/plugins/table/datatable/datatables.css">
<script>
$('#orders_listing').DataTable({
        "paging": false, 
        "lengthChange": false, 
        "searching": false, 
        "ordering": true, 
        "info": false, 
        "autoWidth": false 
    });    
</script>
@stop