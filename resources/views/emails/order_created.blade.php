@extends('emails.layout')

@section('content')
    <table style="width: 100%; border-collapse: collapse;">
        <tbody>
        <tr>
            <td style="padding-bottom: 24px; font-family: Helvetica; font-size: 32px; line-height: 1.25; color: #002f40; font-weight: bold;">
                Hello {{ $name }},
            </td>
        </tr>
        <tr>
            <td style="padding-bottom: 16px; font-family: Helvetica; font-size: 18px; line-height: 1.33; color: #002f40; font-weight: bold;">
                Thank you for placing your order!
            </td>
        </tr>
        <tr>
            <td style="font-family: Helvetica; font-size: 18px; line-height: 1.33; color: #002f40; font-weight: normal;">
                <p style="font-family: Helvetica; font-size: 18px; line-height: 1.33; color: #002f40; font-weight: normal; margin-bottom: 16px;">Here are the next steps:</p>
                <ol style="padding: 0; margin: 0 0 0 40px;">
                    <li style="font-family: Helvetica; font-size: 18px; line-height: 1.2; color: #002f40; font-weight: normal; padding: 0; margin: 0 0 16px 0;">Your order will typically be processed in 1-2 days.</li>
                    <li style="font-family: Helvetica; font-size: 18px; line-height: 1.2; color: #002f40; font-weight: normal; padding: 0; margin: 0 0 16px 0;">You can expect to receive your order at your home within days from receipt of your order.</li>
                    <li style="font-family: Helvetica; font-size: 18px; line-height: 1.2; color: #002f40; font-weight: normal; padding: 0; margin: 0 0 16px 0;">Click the button or link below to view your order.</li>
                </ol>
            </td>
        </tr>
        <tr>
            <td style="">
                <p style="font-family: Helvetica; font-size: 18px; line-height: 1.33; color: #002f40; font-weight: normal; margin-bottom: 16px;">Sincerely,</p>
                <p style="font-family: Helvetica; font-size: 18px; line-height: 1.33; color: #002f40; font-weight: normal; margin-bottom: 16px;">The {{ config('app.name') }} Customer Care Team</p>
            </td>
        </tr>
        {{--<tr>--}}
            {{--<td style="border-top: 1px solid #e1e3e7; border-bottom: 1px solid #e1e3e7;">--}}
                {{--<table style="width: 100%; border-collapse: collapse;">--}}
                    {{--<tbody>--}}
                    {{--<tr>--}}
                        {{--<td style="padding: 23px 0 19px 0; font-family: Helvetica; font-size: 12px; line-height: 1.67; color: #2d323c;">--}}
                            {{--{{ basename($input['prc_media_uri']) }}--}}
                        {{--</td>--}}
                        {{--<td style="padding: 23px 0 19px 0; font-family: Helvetica; font-size: 12px; line-height: 1.67; color: #2d323c; width: 72px;">--}}
                            {{--{{ date('m/d/Y') }}--}}
                        {{--</td>--}}
                        {{--<td style="width: 48px; padding-left: 8px;">--}}
                            {{--<a href="{{ env('SCREENSHOT_API_URL').'/download?filename='.$input['prc_media_uri'] }}" style="border-radius: 50%; width: 40px; height: 32px; background-color: #f1f1f1; display: block; padding-top: 8px;">--}}
                                {{--<img src="{{ URL::asset('/img/download.png') }}" style="height: 32px; width: 34px; margin: 0px auto; display: block">--}}
                            {{--</a>--}}
                        {{--</td>--}}
                    {{--</tr>--}}
                    {{--</tbody>--}}
                {{--</table>--}}
            {{--</td>--}}
        {{--</tr>--}}
        <tr>
            <td style="padding: 32px 0 48px 0;">
                <a href="{{ env('ECOMMERCE_PORTAL_BASE_URL').'/orders/'.$order_number }}" style="width: 256px; display: block; margin: 0 auto 16px auto;" target="_blank">
                    <img src="{{ rtrim(config('app.email_assets_url', ''), '/') }}/button-view-order.png" style="height: 56px; width: 256px;">
                </a>
                <a href="{{ env('ECOMMERCE_PORTAL_BASE_URL').'/orders/'.$order_number }}" style="font-family: Helvetica; font-size: 18px; line-height: 1.33; color: #127f81; text-align: center; display: block;" target="_blank">
                    {{ env('ECOMMERCE_PORTAL_BASE_URL').'/orders/'.$order_number }}
                </a>
            </td>
        </tr>
        </tbody>
    </table>
@endsection