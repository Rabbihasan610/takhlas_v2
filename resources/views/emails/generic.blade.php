<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>@lang('Confirmation email')</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f4f4f4; font-family: Arial, sans-serif; color: #333;">
    <table role="presentation" cellpadding="0" cellspacing="0" width="100%">
        <tr>
            <td align="center" style="padding: 40px 10px;">
                <table role="presentation" cellpadding="0" cellspacing="0" width="600" style="background-color: #ffffff; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); overflow: hidden;">
                    <tr>
                        <td align="center" style="background: linear-gradient(90deg, #fadeda, #fbc2eb); padding: 30px;">
                            <h1 style="margin: 0; color: #333; font-size: 28px;">@lang('Confirmation email')</h1>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 30px;">
                            <p style="font-size: 16px; line-height: 1.6;">@lang('Thank you for your appointment!')</p>
                            <p style="font-size: 16px; line-height: 1.6;">@lang('We will get back to you shortly.')</p>
                            <p style="font-size: 16px; line-height: 1.6;">@lang('Best regards,')</p>
                            <p style="font-size: 16px; font-weight: bold; color: #555;">@lang('Your Company Name')</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="background-color: #fafafa; padding: 20px; text-align: center; font-size: 14px; color: #999;">
                            <p style="margin: 0;">&copy; {{ date('Y') }} @lang('Your Company Name'). @lang('All rights reserved.')</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
