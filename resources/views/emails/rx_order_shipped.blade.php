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
                Your order has been shipped.
            </td>
        </tr>
        <tr>
            <td style="">
                <p style="font-family: Helvetica; font-size: 18px; line-height: 1.33; color: #002f40; font-weight: normal; margin-bottom: 16px;">You can track your order by using the tracking number:</p>
                <p style="font-family: Helvetica; font-size: 18px; line-height: 1.33; color: #127f81; font-weight: bold; margin-bottom: 16px;"><a style="color: #127f81;" href="{{ $order->getTrackingLink() }}" target="_blank">{{ $tracking_number }}</a></p>
                <p style="font-family: Helvetica; font-size: 18px; line-height: 1.33; color: #002f40; font-weight: normal; margin-bottom: 16px;">You can also access your tracking details anytime you are logged into your account.</p>
                <p style="font-family: Helvetica; font-size: 18px; line-height: 1.33; color: #002f40; font-weight: normal; margin-bottom: 16px;">Click the button or link below to view your order.</p>
                <p style="font-family: Helvetica; font-size: 18px; line-height: 1.33; color: #002f40; font-weight: normal; margin-bottom: 16px;">Sincerely,</p>
                <p style="font-family: Helvetica; font-size: 18px; line-height: 1.33; color: #002f40; font-weight: normal; margin-bottom: 16px;">The {{ config('app.name') }} Customer Care Team</p>
            </td>
        </tr>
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