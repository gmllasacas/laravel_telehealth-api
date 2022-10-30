@extends('emails.layout')

@section('content')
    <table style="width: 100%; border-collapse: collapse;">
        <tbody>
        <tr>
            <td style="padding-bottom: 16px; font-family: Helvetica; font-size: 18px; line-height: 1.33; color: #002f40; font-weight: bold;">
                Reset your password!
            </td>
        </tr>
        <tr>
            <td style="padding-bottom: 16px; font-family: Helvetica; font-size: 18px; line-height: 1.33; color: #002f40; font-weight: bold;">
                We received a request to reset your password. If you didn't make this request, please ignore this email. Otherwise, you can use the link below to set your new password.
            </td>
        </tr>
        <tr>
            <td style="padding: 32px 0 48px 0;">
                @php($admin_link = $user->isAdmin() ? '&admin=1' : '')
                <a href="{{ $url.'/resetpassword?hash='.$reset_password.$admin_link }}" style="width: 256px; display: block; margin: 0 auto 16px auto;" target="_blank">
                    <img src="{{ rtrim(config('app.email_assets_url', ''), '/') }}/button-reset-password.png" style="height: 56px; width: 256px;">
                </a>
                <a href="{{ $url.'/resetpassword?hash='.$reset_password.$admin_link }}" style="font-family: Helvetica; font-size: 18px; line-height: 1.33; color: #127f81; text-align: center; display: block;" target="_blank">
                    {{ $url.'/resetpassword?hash='.$reset_password.$admin_link }}
                </a>
            </td>
        </tr>
        </tbody>
    </table>
@endsection
