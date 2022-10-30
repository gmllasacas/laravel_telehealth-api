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
            <td style="padding-bottom: 16px; font-family: Helvetica; font-size: 18px; line-height: 1.33; color: #002f40; font-weight: normal;">
                Your online doctor's visit is done. We are now working on getting your prescription and will be sending you a message once we have received it.
            </td>
        </tr>
        <tr>
            <td style="padding-bottom: 48px;">
                <p style="font-family: Helvetica; font-size: 18px; line-height: 1.33; color: #002f40; font-weight: normal; margin-bottom: 16px;">Sincerely,</p>
                <p style="font-family: Helvetica; font-size: 18px; line-height: 1.33; color: #002f40; font-weight: normal; margin-bottom: 16px;">The {{ config('app.name') }} Customer Care Team</p>
            </td>
        </tr>
        </tbody>
    </table>
@endsection
