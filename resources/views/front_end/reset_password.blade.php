<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" xmlns:v="urn:schemas-microsoft-com:vml" xmlns:o="urn:schemas-microsoft-com:office:office">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <meta http-equiv="X-UA-Compatible" content="ie=edge" />
        <title>RESET PASSWORD</title>
    </head>

    <body style="margin: 0; padding: 20px; color: #000; background-color:#fff; background: url('{{ asset('front_end/assets/img/shape/02.png') }}'); background-size: cover; background-position: center">
        <div marginwidth="0" marginheight="0">
            <div marginwidth="0" marginheight="0" id="" dir="ltr" style="margin: 0; padding: 20px 0 20px 0; width: 100%; margin: 0;">
                <table border="0" cellpadding="0" cellspacing="0" height="100%" width="100% ">
                    <tbody>
                        <tr>
                            <td align="center" valign="top">
                                <table border="0" cellpadding="0" cellspacing="0" width="600" style="background: #eee; border-radius: 10px !important; overflow: hidden;">
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div style="padding: 15px 20px; background: #eee; padding-bottom: 15px;">
                                                    <table style="background: #eee; font-family: Roboto, RobotoDraft, Helvetica, Arial, sans-serif; font-size: 14px; width: 100%;">
                                                        <tbody>
                                                            <tr>
                                                                <td style="width: 75%;" align="center">
                                                                    <img src="{{ asset('') }}front_end/assets/images/logo.png" alt="" style="max-width: 120px; margin-bottom: 0px;" />

                                                                    <h1 style="color: #000; font-size: 25px; line-height: 26px; margin: 30px 0 0 0;">Reset Password</h1>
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
                                                            <td valign="top" style="background-color: #ffffff; padding: 0;">
                                                                <table border="0" cellpadding="20" cellspacing="0" width="100%" style="font-family: Roboto, RobotoDraft, Helvetica, Arial, sans-serif;">
                                                                    <tbody>
                                                                        <tr>
                                                                            <td valign="top" style="padding-bottom: 0px;">
                                                                                <div align="center">
                                                                                    <strong><h2 style="color: #000; font-size: 20px; line-height: 100%;">Reset Your {{ env('APP_NAME') }} Password</h2></strong>
                                                                                </div>
                                                                                <div
                                                                                    style="color: #000; font-family: Roboto, RobotoDraft, Helvetica, Arial, sans-serif; font-size: 14px; line-height: 150%; text-align: left; margin-top: 30px;"
                                                                                >
                                                                                    <h4 style="font-weight: 600; font-size: 18px; color: #000;">Hello,</h4>
                                                                                    <p style="margin: 0 0 20px; font-size: 14px; line-height: 26px; color: #000; text-align: left;">
                                                                                        We've received a request to reset the password for your {{ env('APP_NAME') }} account. You can reset your password by clicking the link below.
                                                                                    </p>

                                                                                    <p style="margin: 10px 0 20px; font-size: 14px; line-height: 26px; color: #f7d047; text-align: left;">
                                                                                        <strong>
                                                                                            <a
                                                                                                style="text-decoration: none; color: #fff; padding: 10px 16px; background: #f82ba9; border-radius: 5px;"
                                                                                                href="{{$link}}"
                                                                                                target="_blank"
                                                                                                rel="noopener noreferrer"
                                                                                            >
                                                                                                Reset your password
                                                                                            </a>
                                                                                        </strong>
                                                                                    </p>

                                                                                    <p style="color: #000;">If you have any questions, feel free to contact our support team.</p>
                                                                                    <p style="color: #000;">Thank you!</p>
                                                                                    <p style="color: #000; font-size: 16px; margin: 0px 0px 10px; text-align: left;">Website:- <a href="https://flowersmart.ae/">flowersmart.ae</a></p>
                                                                                    <p style="color: #000; font-size: 16px; margin: 0px 0px 10px; text-align: left;">
                                                                                        Support Email:- <a href="mailto:info@flowersmart.ae">info@flowersmart.ae</a>
                                                                                    </p>
                                                                                </div>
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
                                                <div style="padding: 20px; background: #eee;">
                                                    <table style="background: #eee; font-family: Roboto, RobotoDraft, Helvetica, Arial, sans-serif; font-size: 14px; width: 100%;">
                                                        <tbody>
                                                            <tr>
                                                                <td style="width: 100%;" colspan="2">
                                                                    <table style="font-size: 14px; width: 100%;">
                                                                        <tbody>
                                                                            <tr>
                                                                                <td
                                                                                    colspan="2"
                                                                                    valign="middle"
                                                                                    style="padding: 0; border: 0; color: #0000; font-family: Arial; font-size: 12px; line-height: 125%; text-align: center; background: #eee;"
                                                                                >
                                                                                    <p style="color: #000; padding-top: 20px; font-style: 14px; margin-top: 0px;">
                                                                                        © {{date('Y')}} {{ env('APP_NAME') }}. All Rights Reserved
                                                                                    </p>
                                                                                </td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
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
