<!DOCTYPE html>
<html>
<head>
    <title>Order Invoice - #{{ $order->order_number }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #000;
            padding: 20px;
            background-color: #f9f9f9;
        }
        .logo {
            max-width: 120px;
        }
    </style>
</head>
<body style="margin: 0; padding: 20px; color: #ffffff; background-color:#eee; background: url('{{ asset('front_end/assets/img/shape/02.png') }}'); background-size: cover; background-position: center">
    <table width="100%" cellpadding="0" cellspacing="0">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="background-color:#fff;border-radius:10px;overflow:hidden">
                    <tr>
                        <td>
                            <div style="padding:15px 20px;background:#eee;">
                                <table style="background:#eee;width:100%">
                                    <tr>
                                        <td align="center">
                                            <img src="{{ asset('front_end/assets/images/logo.png') }}" alt="Logo" class="logo">
                                            <h1 style="color:#000;font-size:25px;margin:30px 0 0;">Order Confirmation</h1>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:20px 20px 0">
                            <p style="font-size:16px;color:#000">Hi {{ $order->address->first_name ?? 'Customer' }},</p>
                            <p style="font-size:14px;color:#000">Thank you for your order. Below are your order details.</p>
                            <h3 style="margin-top:30px;color:#000">Order ID: {{ $order->order_number }}</h3>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:0px 20px;text-align:end;color:#000">
                            <p style="color:#000">
                                Order status:
                                <span style="color:#fff;background:#f82ba9;padding:5px 8px;margin-left:5px">
                                    {{ order_status($order->status,0) }}
                                </span>
                            </p>
                        </td>
                    </tr>

                    {{-- Shipping Info --}}
                    <tr>
                        <td style="padding:20px">
                            <table width="100%" cellpadding="8" cellspacing="0" style="border-collapse:collapse;font-size:14px;color:#000">
                                <tr>
                                    <td colspan="2" style="color:#fff;background:#f82ba9; text-align: center">Delivery Address</td>
                                </tr>
                                <tr>
                                    <th align="left" style="background:#f2f2f2;border:1px solid #ddd;">Full Name</th>
                                    <td style="border:1px solid #ddd;text-align:left" align="left">{{ trim(($order->address->first_name ?? '') . ' ' . ($order->address->last_name ?? '')) }}</td>
                                </tr>
                                <tr>
                                    <th align="left" style="background:#f2f2f2;border:1px solid #ddd;">Email</th>
                                    <td style="border:1px solid #ddd;text-align:left" align="left"><a href="mailto:{{ $order->address->email }}">{{ $order->address->email }}</a></td>
                                </tr>
                                <tr>
                                    <th align="left" style="background:#f2f2f2;border:1px solid #ddd;">Phone Number</th>
                                    <td style="border:1px solid #ddd;text-align:left" align="left">{{ $order->address->dial_code ?? '+971' }} {{ $order->address->phone }}</td>
                                </tr>
                                <tr>
                                    <th align="left" style="background:#f2f2f2;border:1px solid #ddd;">Address Type</th>
                                    <td style="border:1px solid #ddd;text-align:left" align="left">{{ ucfirst($order->address->address_type ?? 'N/A') }}</td>
                                </tr>
                                <tr>
                                    <th align="left" style="background:#f2f2f2;border:1px solid #ddd;">Address</th>
                                    <td style="border:1px solid #ddd;text-align:left" align="left">
                                        {{ $order->address->address }},
                                        {{ $order->address->address_2 }},
                                        {{ $order->address->city?->name }},
                                        {{ $order->address->state?->name }},
                                        {{ $order->address->country?->name }}
                                    </td>
                                </tr>
                                <tr>
                                    <th align="left" style="background:#f2f2f2;border:1px solid #ddd;">Location</th>
                                    <td style="border:1px solid #ddd;text-align:left">
                                        {{ $order->address->location ?? 'N/A' }}
                                        @if ($order->address->latitude && $order->address->longitude)
                                            <br>
                                            <a href="https://www.google.com/maps?q={{ $order->address->latitude }},{{ $order->address->longitude }}" target="_blank">View on Google Map</a>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- Order Items --}}
                    <tr>
                        <td style="padding:20px">
                            <table width="100%" cellpadding="8" cellspacing="0" style="border-collapse:collapse;font-size:14px;color:#000">
                                <thead>
                                    <tr>
                                        <th style="background:#f2f2f2;border:1px solid #ddd;" align="left">Product</th>
                                        <th style="background:#f2f2f2;border:1px solid #ddd;" align="center">Qty</th>
                                        <th style="background:#f2f2f2;border:1px solid #ddd;" align="right">Price</th>
                                        <th style="background:#f2f2f2;border:1px solid #ddd;" align="right">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($order->products as $item)
                                        <tr>
                                            <td style="border:1px solid #ddd;">{{ $item->product?->product_name ?? 'N/A' }}</td>
                                            <td align="center" style="border:1px solid #ddd;">{{ $item->quantity }}</td>
                                            <td align="right" style="border:1px solid #ddd;">AED {{ number_format($item->price, 2) }}</td>
                                            <td align="right" style="border:1px solid #ddd;">AED {{ number_format($item->total, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="3" align="right"><strong>Subtotal:</strong></td>
                                        <td align="right">AED {{ number_format($order->total, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <td colspan="3" align="right"><strong>Vat:</strong></td>
                                        <td align="right">AED {{ number_format($order->vat, 2) }}</td>
                                    </tr>
                                    @if ($order->discount)         
                                      <tr>
                                        <td colspan="3" align="right"><strong>Discount:</strong></td>
                                        <td align="right">AED {{ number_format($order->discount, 2) }}</td>
                                    </tr>
                                    @endif
                                    <tr>
                                        <td colspan="3" align="right"><strong>Shipping Charge:</strong></td>
                                        <td align="right">
                                            {{ $order->shipping_charge == 0 ? 'FREE' : 'AED ' . number_format($order->shipping_charge, 2) }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="3" align="right"><strong>Grand Total:</strong></td>
                                        <td align="right"><strong>AED {{ number_format($order->grand_total, 2) }}</strong></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </td>
                    </tr>

                    {{-- Footer --}}
                    <tr>
                        <td style="padding:20px">
                            <p style="color:#000">If you have any questions, feel free to contact our support team.</p>
                            <p style="color:#000">Thank you for shopping with {{ config('app.name') }}!</p>
                            <p style="font-size:14px;color:#000;">Website: <a href="https://flowersmart.ae/">flowersmart.ae</a></p>
                            <p style="font-size:14px;color:#000;">Support Email: <a href="mailto:info@flowersmart.ae">info@flowersmart.ae</a></p>
                        </td>
                    </tr>

                    <tr>
                        <td align="center" style="padding:20px;background-color:#eee">
                            <p style="margin:0;color:#000">&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
