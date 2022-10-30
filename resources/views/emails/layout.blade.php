<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ isset($subject) ? $subject : config('app.name') }}</title>
</head>
<body style="margin: 0; padding: 24px; background-color: #f7fbfc;">
    <table style="width: 100%; max-width: 597px; margin: 0 auto; border-collapse: collapse; border: solid 1px #e1edf0; background-color: #ffffff;">
        <tbody>
            <tr>
                <td style="padding: 48px 48px 32px 48px;">
                    <table style="border-collapse: collapse; width: 100%;">
                        <tbody>
                            <tr>
                                <td style="height: 25px; position: relative; overflow: hidden;">
                                    <img src="{{ rtrim(config('app.email_assets_url', ''), '/') }}/logo.png" style="height: 40px; width: 115px; margin: 0 auto; display: block">
                                </td>
                            </tr>
                            <tr>
                                <td style="padding-top: 24px;">
                                    @yield('content')
                                </td>
                            </tr>
                            <tr>
                                <td style="border-top: 1px solid #e1edf0; padding-top: 20px; font-family: Helvetica; font-size: 12px; line-height: 1.2; text-align: center; color: #717a80;">
                                    This email was sent from a notification-only address that cannot accept<br>
                                    incoming email. Please do not reply to this message.<br/><br/>
                                    Copyright © {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </td>
            </tr>
        </tbody>
    </table>
</body>