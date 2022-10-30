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
                Sorry, we were not able to obtain a prescription for the medication you requested.
                Any payment funds being held will be returned to your method of payment.
                If you have any questions, please reach out to your doctor or consult with a pharmacist to get more information.
                If you think we made a mistake please <a href="{{ env('ECOMMERCE_PORTAL_BASE_URL').'/contact-us' }}" style="color: #127f81;" target="_blank">click here</a> where you will be able to chat directly with us or you can call us at 844-633-5400.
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
