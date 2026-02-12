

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
        .invoice-box {
            max-width: 800px;
            margin: auto;
            background: #ffffff;
            border: 1px solid #eee;
            padding: 30px;
            border-radius: 8px;
        }
        .heading {
            font-size: 22px;
            margin-bottom: 20px;
            font-weight: bold;
        }
        .info-table, .product-table, .summary-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }
        .info-table td, .product-table th, .product-table td, .summary-table td {
            border: 1px solid #ddd;
            padding: 10px;
        }
        .product-table th {
            background-color: #f2f2f2;
            text-align: left;
        }
        .summary-table td {
            text-align: right;
        }
        .summary-table td:first-child {
            text-align: left;
        }
        .footer {
            text-align: center;
            font-size: 14px;
            margin-top: 40px;
        }
        .logo {
            max-width: 150px;
        }
    </style>
</head>
<body style="margin: 0; padding: 20px; color: #ffffff; background-color:#eee; background: url('{{ asset('front_end/assets/img/shape/02.png') }}'); background-size: cover; background-position: center">
 <table width="100%" cellpadding="0" cellspacing="0">
            <tbody><tr>
                <td align="center">
                    <table width="600" cellpadding="0" cellspacing="0" style="background-color:#fff;border-radius:10px;overflow:hidden">
                        <tbody><tr>
                            <td>
                                <div style="padding:15px 20px;background:#eee;padding-bottom:15px">
                                    <table style="background:#eee;font-family:Roboto,RobotoDraft,Helvetica,Arial,sans-serif;font-size:14px;width:100%">
                                        <tbody>
                                            <tr>
                                                <td style="width:75%" align="center">
                                                    <img src="{{ asset('') }}front_end/assets/images/logo.png" alt="" style="max-width:120px;margin-bottom:0px" class="CToWUd" data-bit="iit">

                                                    <h1 style="color:#000;font-size:25px;line-height:26px;margin:30px 0 0 0">Order Confirmation</h1>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td style="padding:20px 20px 0">
                                <p style="font-size:16px;color:#000">Hi Habeebuddin,</p>
                                <p style="font-size:14px;color:#000">Thank you for your order. Below are your order details.</p>

                                <h3 style="margin-top:30px;color:#000">Order ID: FM19700101</h3>
                                
                                
                                
                                
                                
                            </td>
                        </tr>
                        
                        <tr>
                            <td style="padding:0px 20px;padding-top:0px;text-align:end;color:#000">
                                <p style="color:#000">Order status:- <span style="color:#fff;background:#f82ba9;padding:5px 8px;margin-left:5px">Pending</span></p>
                            </td>
                        </tr>
                        
                        <tr>
                            <td style="padding:20px;padding-top:0px">
                                <table width="100%" cellpadding="8" cellspacing="0" style="border-collapse:collapse;font-size:14px;color:#000">
                                    
                                    <tbody>
                                        <tr>
                                            <td style="color:#fff;background:#f82ba9; text-align: center" colspan="2">Delivery Address</td>
                                        </tr>
                                        <tr>
                                            <th align="left" style="background:#f2f2f2;padding:8px;border:1px solid #ddd;width:30%">Full Name</th>
                                            <td style="padding:8px;border:1px solid #ddd;width:70%">Anil</td>
                                        </tr>
                                        <tr>
                                            <th align="left" style="background:#f2f2f2;padding:8px;border:1px solid #ddd;width:30%">Email</th>
                                            <td style="padding:8px;border:1px solid #ddd;width:70%"><a href="mailto:anil@gmail.com" target="_blank">anil@gmail.com</a></td>
                                        </tr> 
                                        <tr>
                                            <th align="left" style="background:#f2f2f2;padding:8px;border:1px solid #ddd;width:30%">Phone Number</th>
                                            <td style="padding:8px;border:1px solid #ddd;width:70%">+971 55 5555555</td>
                                        </tr> 
                                        <tr>
                                            <th align="left" style="background:#f2f2f2;padding:8px;border:1px solid #ddd;width:30%">Address Type</th>
                                            <td style="padding:8px;border:1px solid #ddd;width:70%">Home</td>
                                        </tr> 
                                        <tr>
                                            <th align="left" style="background:#f2f2f2;padding:8px;border:1px solid #ddd;width:30%">Address</th>
                                            <td style="padding:8px;border:1px solid #ddd;width:70%">Dubai, UAE</td>
                                        </tr> 
                                        <tr>
                                            <th align="left" style="background:#f2f2f2;padding:8px;border:1px solid #ddd;width:30%">Location</th>
                                            <td style="padding:8px;border:1px solid #ddd;width:70%"><a href="#m_-1346003800668477843_!">Dubai, UAE</a></td>
                                        </tr> 
                                    </tbody>
                                </table>
                            </td>
                        </tr>
                        
                        

                        <tr>
                            <td style="padding:20px;padding-top:0px">
                                <table width="100%" cellpadding="8" cellspacing="0" style="border-collapse:collapse;font-size:14px;color:#000">
                                    <thead>
                                        <tr>
                                            <th style="background-color:#f2f2f2;padding:8px;border:1px solid #ddd" align="left">Product</th>
                                            <th style="background-color:#f2f2f2;padding:8px;border:1px solid #ddd" align="center">Qty</th>
                                            <th style="background-color:#f2f2f2;padding:8px;border:1px solid #ddd" align="right">Price</th>
                                            <th style="background-color:#f2f2f2;padding:8px;border:1px solid #ddd" align="right">Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                                                                <tr>
                                            <td style="padding:8px;border:1px solid #ddd">Get Well Petite Pastel Hatbox</td>
                                            <td align="center" style="padding:8px;border:1px solid #ddd">1</td>
                                            <td align="right" style="padding:8px;border:1px solid #ddd">AED 1,000.00</td>
                                            <td align="right" style="padding:8px;border:1px solid #ddd">AED 1,000.00</td>
                                        </tr>
                                                                            </tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="3" align="right"><strong>Subtotal:</strong></td>
                                            <td align="right">AED 1,000.00</td>
                                        </tr>
                                        <tr>
                                            <td colspan="3" align="right"><strong>Tax:</strong></td>
                                            <td align="right">AED 50.00</td>
                                        </tr>
                                        <tr>
                                            <td colspan="3" align="right"><strong>Shipping:</strong></td>
                                            <td align="right">AED 35.00</td>
                                        </tr>
                                        <tr>
                                            <td colspan="3" align="right"><strong>Grand Total:</strong></td>
                                            <td align="right"><strong>AED 1,085.00</strong></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </td>
                        </tr>

                        <tr>
                            <td style="padding:20px">
                                <p style="color:#000">If you have any questions, feel free to contact our support team.</p>
                                <p style="color:#000">Thank you for shopping with FlowersMart!</p>
                                <p style="color:#000;font-size:16px;margin:0px 0px 10px;text-align:left">Website:- <a href="https://flowersmart.ae/" target="_blank" data-saferedirecturl="https://www.google.com/url?q=https://flowersmart.ae/&amp;source=gmail&amp;ust=1750481549907000&amp;usg=AOvVaw0uhVJBi4j5c1A6lSHYgceY">flowersmart.ae</a></p>
                                <p style="color:#000;font-size:16px;margin:0px 0px 10px;text-align:left">Support Email:- <a href="mailto:info@flowersmart.ae" target="_blank">info@flowersmart.ae</a></p>
                            </td>
                        </tr>

                        <tr>
                            <td align="center" style="padding:20px;background-color:#eee">
                                <p style="margin:0;color:#000">© 2025 FlowersMart. All rights reserved.</p>
                            </td>
                        </tr>
                    </tbody></table>
                </td>
            </tr>
        </tbody></table>
</body>
</html>

