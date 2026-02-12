<!DOCTYPE html>
<html>
<head>
    <title>Welcome to FlowersMart</title>
</head>
<body style="margin: 0; color: #ffffff; background-color:#eee; background: url('{{ asset('front_end/assets/img/shape/02.png') }}'); background-size: cover; background-position: center">
    <div marginwidth="0" marginheight="0">
        <div marginwidth="0" marginheight="0" id="" dir="ltr" style="margin:0;padding:20px 0;width:100%;">
            <table border="0" cellpadding="0" cellspacing="0" height="100%" width="100%">
                <tbody>
                    <tr>
                        <td align="center" valign="top">
                            <table border="0" cellpadding="0" cellspacing="0" width="600" style="background-color:#fff;border-radius:10px!important; overflow: hidden;">
                                <tbody>
                                    <tr>
                                        <td>
                                            <div style="padding: 15px 20px; background:#fff;">
                                                <table style="background:#fff; font-family: Roboto,Helvetica,Arial,sans-serif; font-size:14px; width: 100%;">
                                                    <tbody>
                                                        <tr>
                                                            <td align="center">
                                                                <img src="{{ asset('front_end/assets/images/logo.png') }}" alt="FlowersMart" style="max-width: 120px; margin-bottom: 0;">
                                                                <h1 style="color: #000; font-size: 25px; line-height: 26px; margin:30px 0 0;">Welcome to FlowersMart – Let’s Bloom Together</h1>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td align="center" valign="top">
                                            <table border="0" cellpadding="0" cellspacing="0" width="600">
                                                <tbody>
                                                    <tr>
                                                        <td valign="top" style="background-color:#eee; padding:0px;">
                                                            <table border="0" cellpadding="20" cellspacing="0" width="100%" style="font-family: Roboto,Helvetica,Arial,sans-serif;">
                                                                <tbody>
                                                                    <tr>
                                                                        <td valign="top" style="padding-bottom: 0px;">
                                                                            <div style="color:#000; font-size:14px; line-height:150%; text-align:left; margin-top: 30px">
                                                                                <h4 style="font-size: 16px;">Hi {{ $name }},</h4>

                                                                                <p style="margin-bottom:10px; color:#000; font-weight:400; font-size:16px; line-height:1.6">
                                                                                    Thank you for registering with <strong>FlowersMart</strong> – your go-to destination for fresh flowers, thoughtful gifts, and beautiful moments!
                                                                                </p>

                                                                                <p style="margin:0 0 10px; font-size:14px; line-height:26px; color:#111941;">
                                                                                    We’re thrilled to have you join our floral family.
                                                                                </p>

                                                                                <p style="margin:0 0 10px; font-size:14px; line-height:26px; color:#111941;">
                                                                                    Whether it’s a birthday, anniversary, or just because, we’re here to help you make every occasion special.
                                                                                </p>

                                                                                <h4 style="margin-top: 20px; font-size: 16px; color: #000;">Your Account is Ready!</h4>
                                                                                <ul style="color:#111941; font-size:14px; line-height:26px; padding-left: 20px;">
                                                                                    <li>Browse and order from our curated flower collections</li>
                                                                                    <li>Track your orders in real-time</li>
                                                                                    <li>Save your favorite products</li>
                                                                                    <li>Enjoy exclusive member-only offers</li>
                                                                                </ul>

                                                                                <p style="margin: 20px 0 10px; font-size:14px; line-height:26px; color:#111941;">
                                                                                    Need help or have questions? Our support team is always happy to assist!
                                                                                </p>

                                                                                <p style="font-size:14px; line-height:24px; color:#111941;">
                                                                                    📧 info@flowersmart.ae<br>
                                                                                    📞 +971 52 514 8099
                                                                                </p>

                                                                                <p style="font-size:14px; line-height:24px; color:#111941;">
                                                                                    Let’s make every day bloom with joy.
                                                                                </p>
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>
                                                                            <h4 style="color: #000; font-size: 14px; margin: 0 0 8px; text-align: left;">Warm wishes,</h4>
                                                                            <p style="color: #000; font-size: 16px; margin: 0 0 10px; text-align: left;">The FlowersMart Team</p>
                                                                            <p style="color: #000; font-size: 16px; margin: 0 0 10px; text-align: left;">🌐 Website: <a href="https://flowersmart.ae/">flowersmart.ae</a></p>
                                                                        </td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div style="padding: 20px; background:#fff;">
                                                <table style="font-family: Roboto,Helvetica,Arial,sans-serif; font-size:14px; width: 100%;">
                                                    <tbody>
                                                        <tr>
                                                            <td style="text-align: center;">
                                                                <p style="color: #000;">&copy; {{ date('Y') }} {{ config('app.name') }}. All Rights Reserved.</p>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
