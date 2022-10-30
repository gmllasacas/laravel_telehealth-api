@extends('emails.layout')

@section('content')
    <table style="width: 100%; border-collapse: collapse;">
        <tbody>
        <tr>
            <td style="padding-bottom: 24px; font-family: Helvetica; font-size: 32px; line-height: 1.25; color: #002f40; font-weight: bold;">
                Dear {{ $user->first_name }},
            </td>
        </tr>
        <tr>
            <td style="padding-bottom: 16px; font-family: Helvetica; font-size: 18px; line-height: 1.33; color: #002f40; font-weight: bold;">
                We need you to update your password.
            </td>
        </tr>
        <tr>
            <td style="font-family: Helvetica; font-size: 18px; line-height: 1.33; color: #002f40; font-weight: normal;">
                <p style="font-family: Helvetica; font-size: 18px; line-height: 1.33; color: #002f40; font-weight: normal; margin-bottom: 48px;">
                    We have worked on significantly improving how we fill your prescriptions and over-the-counter medications.
                    <br><br>
                    To help with this, we have made some technology changes and need your help to update your password.
                    @if ($user->role == App\Models\User::ROLE_CONSUMER)
                    <br><br>
                    Thank you for your help and for choosing {{ config('app.name') }} for your health needs.
                    @endif
                </p>
            </td>
        </tr>
        <tr>
            <td style="padding: 32px 0 48px 0;">
                <a href="{{ $url.'/update-password?hash='.$reset_password }}" style="width: 256px; display: block; margin: 0 auto 16px auto;" target="_blank">
                    <img src="{{ rtrim(config('app.email_assets_url', ''), '/') }}/button-reset-password.png" style="height: 56px; width: 256px;">
                </a>
                <a href="{{ $url.'/update-password?hash='.$reset_password }}" style="font-family: Helvetica; font-size: 18px; line-height: 1.33; color: #127f81; text-align: center; display: block;" target="_blank">
                    {{ $url.'/update-password?hash='.$reset_password }}
                </a>
            </td>
        </tr>
        </tbody>
    </table>
@endsection