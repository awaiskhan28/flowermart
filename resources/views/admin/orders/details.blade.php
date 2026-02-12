@extends('admin.template.layout')

@section('content')
    <div class="order-detail-page row">
        <div class="container-fluid">
            <div class="order-totel-details">
                <div class="card mb-4">
                    <div class="card-body">
                        <h5>Order NO: {{ $order->order_number }}
                            {!! order_status($order->status) !!}
                        </h5>
                        <div class="mb-3 text-end">
                            @if ($order->status!=4)
                            <button class="btn btn-success" data-toggle="modal" data-target="#updateStatusModal">
                                Update Order Status
                            </button>
                            @endif
                           
                        </div>

                        <div class="table-responsive">
                            <table class="table">
                                <tbody>
                                    <tr>
                                        <td>Order No:<br><strong>{{ $order->order_number }}</strong></td>
                                        <td style="width: 300px!important">
                                            Customer <br>
                                            <strong>Full name: {{ $order->customer->name }}</strong><br>
                                            <strong>Phone: {{ $order->customer->dial_code ?? '+971' }}
                                                {{ $order->customer->phone }}</strong>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Delivery Address:<br>
                                            @if ($order->address)
                                                <strong>
                                                    <table class="info-table">
                                                        <tr>
                                                            <td><strong>Full Name:</strong></td>
                                                            <td>{{ $order->address->first_name . ' ' . $order->address->last_name ?? 'N/A' }}
                                                            </td>

                                                        </tr>
                                                        <tr>
                                                            <td><strong>Email:</strong></td>
                                                            <td>{{ $order->address->email ?? 'N/A' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>Phone:</strong></td>
                                                            <td>{{ $order->address->dial_code ?? '+971' }}
                                                                {{ $order->address->phone ?? 'N/A' }}</td>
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
                                                                    target="_blank" class="text-success mx-3">
                                                                    <br> View on Google Map
                                                                </a>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </strong>
                                            @endif
                                        </td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td>Created
                                            on:<br><strong>{{ get_date_in_timezone($order->created_at, 'd-M-Y h:i A') }}</strong>
                                        </td>
                                        <td>Sub Total :<br><strong>{{ number_format($order->total, 2) }}</strong></td>
                                    </tr>
                                    <tr>
                                        <td>VAT:<br><strong>{{ number_format($order->vat, 2) }}</strong></td>
                                        <td>Discount:<br><strong>{{ number_format($order->discount, 2) }}</strong></td>
                                    </tr>
                                    <tr>
                                        <td>Sub Total:<br>
                                            <strong>{{ number_format($order->total, 2) }}</strong>
                                        </td>
                                        <td>Grand Total:<br><strong>{{ number_format($order->grand_total, 2) }}</strong>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Delivery
                                            Charge:<br><strong>{{ number_format($order->shipping_charge, 2) }}</strong>
                                        </td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td>Payment Mode:<br><strong>{{ payment_mode($order->payment_mode) }}</strong></td>
                                        <td>
                                            Invoice:<br>
                                            <a href="{{ url('order_invoice/' . $order->order_id) }}" target="_blank">
                                                <button type="button" class="btn btn-primary mt-2">View Invoice</button>
                                            </a>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- <div class="page-header mb-3">
                    <h3>Sub Orders</h3>
                </div> --}}

                @php $count = 1; @endphp
                <div class="card mb-4">
                    <div class="card-body">
                        <h5>Order NO: {{ $order->order_number }}</h5>

                        <div class="table-responsive">
                            <table class="table table-borderless text-nowrap">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Quantity</th>
                                        <th>Unit Price</th>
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
                                                                width="50" alt="{{ $product->img_alt }}">
                                                        </div>
                                                        <div class="table-list-content">
                                                            <h6>{{ $product->product?->product_name }}</h6>
                                                        </div>
                                                    </a>
                                                </div>
                                            </td>
                                            <td>{{ $product->quantity }}</td>
                                            <td>{{ $product->price }} </td>
                                            <td>{{ $product->total }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="modal fade" id="updateStatusModal" tabindex="-1" aria-labelledby="updateStatusModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{ url('admin/order/change_status') }}" method="POST">
                @csrf
                <input type="hidden" name="order_id" value="{{ $order->order_id }}">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Update Order Status</h5>
                        <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close">&times;</button>
                    </div>

                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="status" class="form-label">Select Status</label>


                            <select class="form-select form-control" name="order_status" required>
                                <option value="">-- Select Status --</option>
                                @foreach (App\Models\OrderModel::StatusList() as $key => $status)
                                    @if ($key > $order->status)
                                        <option value="{{ $key }}"
                                            {{ $order->order_status == $key ? 'selected' : '' }}>
                                            {{ $status }}
                                        </option>
                                    @endif
                                @endforeach
                            </select>
                        </div>

                        {{-- <div class="mb-3">
                        <label for="admin_note" class="form-label">Admin Note (optional)</label>
                        <textarea name="admin_note" id="admin_note" class="form-control" rows="3" placeholder="Add note if any">{{ $order->admin_note }}</textarea>
                    </div> --}}
                    </div>

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Update Status</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
