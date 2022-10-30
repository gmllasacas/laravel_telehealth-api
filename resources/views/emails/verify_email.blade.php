@extends('emails.layout')

@section('content')
    <table style="width: 100%; border-collapse: collapse;">
        <tbody>
        <tr>
            <td style="padding-bottom: 24px; font-family: Helvetica; font-size: 32px; line-height: 1.25; color: #002f40; font-weight: bold;">
                Hello {{ $user->first_name }},
            </td>
        </tr>
        <tr>
            <td style="padding-bottom: 16px; font-family: Helvetica; font-size: 18px; line-height: 1.33; color: #002f40; font-weight: bold;">
                Please confirm your email address to complete your account creation.
            </td>
        </tr>
        <tr>
            <td style="font-family: Helvetica; font-size: 18px; line-height: 1.33; color: #002f40; font-weight: normal;">
                <p style="font-family: Helvetica; font-size: 18px; line-height: 1.33; color: #002f40; font-weight: normal; margin-bottom: 16px;">Click the button or link below to verify your email.</p>
                <p style="font-family: Helvetica; font-size: 18px; line-height: 1.33; color: #002f40; font-weight: normal; margin-bottom: 16px;">Sincerely,</p>
                <p style="font-family: Helvetica; font-size: 18px; line-height: 1.33; color: #002f40; font-weight: normal; margin-bottom: 16px;">The {{ config('app.name') }} Customer Care Team</p>
            </td>
        </tr>
        <tr>
            <td style="padding: 32px 0 48px 0;">
                <a href="{{ $url.'/verify?verification_code='.$user->verification_code }}" style="width: 256px; display: block; margin: 0 auto 16px auto;" target="_blank">
                    <img src="{{ rtrim(config('app.email_assets_url', ''), '/') }}/button-verify-my-email.png" style="height: 56px; width: 256px;">
                </a>
                <a href="{{ $url.'/verify?verification_code='.$user->verification_code }}" style="font-family: Helvetica; font-size: 18px; line-height: 1.33; color: #127f81; text-align: center; display: block;" target="_blank">
                    {{ $url.'/verify?verification_code='.$user->verification_code }}
                </a>
            </td>
        </tr>
        </tbody>
    </table>
@endsection