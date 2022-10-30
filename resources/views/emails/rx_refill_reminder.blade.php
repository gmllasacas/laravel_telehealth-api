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
            <td style="">
                <p style="font-family: Helvetica; font-size: 18px; line-height: 1.33; color: #002f40; font-weight: normal; margin-bottom: 16px;">This is a reminder that your current prescription for {{ $drug_name }} is ready for a refill. You have {{ $quantity }} refills remaining on this prescription.</p>
                <p style="font-family: Helvetica; font-size: 18px; line-height: 1.33; color: #002f40; font-weight: normal; margin-bottom: 16px;">Click the button or link below to renew and reorder your prescription.</p>
                <p style="font-family: Helvetica; font-size: 18px; line-height: 1.33; color: #002f40; font-weight: normal; margin-bottom: 16px;">Sincerely,</p>
                <p style="font-family: Helvetica; font-size: 18px; line-height: 1.33; color: #002f40; font-weight: normal; margin-bottom: 16px;">The {{ config('app.name') }} Customer Care Team</p>
            </td>
        </tr>
        <tr>
            <td style="padding: 32px 0 48px 0;">
                <a href="{{ env('ECOMMERCE_PORTAL_BASE_URL').'/prescription/'.$id }}" style="width: 256px; display: block; margin: 0 auto 16px auto;" target="_blank">
                    <img src="{{ rtrim(config('app.email_assets_url', ''), '/') }}/button-refill-rx.png" style="height: 56px; width: 256px;">
                </a>
                <a href="{{ env('ECOMMERCE_PORTAL_BASE_URL').'/prescription/'.$id }}" style="font-family: Helvetica; font-size: 18px; line-height: 1.33; color: #127f81; text-align: center; display: block;" target="_blank">
                    {{ env('ECOMMERCE_PORTAL_BASE_URL').'/prescription/'.$id }}
                </a>
            </td>
        </tr>
        </tbody>
    </table>
@endsection