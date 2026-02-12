<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Order No</th>
            <th>Subtotal</th>
            <th>Vat</th>
            <th>Shipping</th>
            <th>Discount</th>
            <th>Grand Total</th>
            <th>Payment Mode</th>
            <th>Status</th>
            <th>Order Date</th>
            <th>Full Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Location</th>
            <th colspan="10">Address</th>

            <th></th>
            <th>Product</th>
            <th></th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        @php $counter = 1; @endphp
        @foreach ($orders as $order)
            @php
                $products = $order->products;
                $firstProduct = $products->shift(); // get first product and remove from collection
            @endphp

            {{-- First row: order info + first product --}}
            <tr>
                <td>{{ $counter++ }}</td>
                <td>{{ $order->order_number }}</td>
                <td>{{ $order->total }}</td>
                <td>{{ $order->vat }}</td>
                <td>{{ $order->shipping_charge }}</td>
                <td>{{ $order->discount }}</td>
                <td>{{ $order->grand_total }}</td>
                <td>{{ payment_mode($order->payment_mode) }}</td>
                <td>{{ strip_tags(order_status($order->status)) }}</td>
                <td>{{ get_date_in_timezone($order->created_at, 'd-M-y h:i A') }}</td>
                <td>{{ trim(($order->address->first_name ?? '') . ' ' . ($order->address->last_name ?? '')) }}</td>
                <td>{{ $order->address->email ?? '-' }}</td>
                <td>{{ ($order->address->dial_code ?? '+971') . ' ' . ($order->address->phone ?? '-') }}</td>
                <td>
                    {{ $order->address->location ?? 'N/A' }}
                    @if ($order->address->latitude && $order->address->longitude)
                        ({{ $order->address->latitude }}, {{ $order->address->longitude }})
                    @endif
                </td>
                <td colspan="10">
                    {{ $order->address->address ?? '' }},
                    {{ $order->address->address_2 ?? '' }},
                    {{ $order->address->city?->name }},
                    {{ $order->address->state?->name }},
                    {{ $order->address->country?->name }}
                </td>

                <td>{{ $firstProduct->product?->product_name ?? 'N/A' }}</td>
                <td>{{ $firstProduct->quantity ?? '-' }}</td>
                <td>{{ number_format($firstProduct->price ?? 0, 2) }}</td>
                <td>{{ number_format($firstProduct->total ?? 0, 2) }}</td>
            </tr>

            {{-- Additional products rows (only product info columns) --}}
            @foreach ($products as $product)
                <tr>
                    {{-- Empty cells for order info columns --}}
                    <td colspan="15"></td>

                    <td>{{ $product->product?->product_name ?? 'N/A' }}</td>
                    <td>{{ $product->quantity }}</td>
                    <td>{{ number_format($product->price, 2) }}</td>
                    <td>{{ number_format($product->total, 2) }}</td>
                </tr>
            @endforeach
        @endforeach
    </tbody>
</table>
