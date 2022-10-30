@extends('emails.layout')

@section('content')
    <table style="width: 100%; border-collapse: collapse;">
        <tbody>
        <tr>
            <td style="padding-bottom: 24px; font-family: Helvetica; font-size: 32px; line-height: 1.25; color: #002f40; font-weight: normal;">
                Hello{{ isset($input['requested_by']) && $input['requested_by'] ? ' '.$input['requested_by'] : '' }},
            </td>
        </tr>
        <tr>
            <td style="padding-bottom: 16px; font-family: Helvetica; font-size: 18px; line-height: 1.33; color: #002f40; font-weight: bold;">
                Your PRC PDF is ready to download for {{ isset($input['site_name']) && $input['site_name'] ? $input['site_name'] : $input['site_id'] }}
            </td>
        </tr>
        <tr>
            <td style="font-family: Helvetica; font-size: 18px; line-height: 1.33; color: #002f40; font-weight: normal;">
                Download your PDF by clicking the button or link below.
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
            <td style="padding: 48px 0;">
                <a href="{{ env('MANUFACTURER_PORTAL_BASE_URL').'/manage-sites/build/'.$input['site_id'].'?redirect=true&prc='.$input['prc_media_uri'] }}" style="width: 288px; display: block; margin: 0 auto 16px auto;" target="_blank">
                    <img src="{{ rtrim(config('app.email_assets_url', ''), '/') }}/button-view-order.png" style="height: 56px; width: 288px;">
                </a>
                <a href="{{ env('MANUFACTURER_PORTAL_BASE_URL').'/manage-sites/build/'.$input['site_id'].'?redirect=true&prc='.$input['prc_media_uri'] }}" style="font-family: Helvetica; font-size: 18px; line-height: 1.33; color: #127f81; text-align: center;" target="_blank">
                    {{ env('MANUFACTURER_PORTAL_BASE_URL').'/manage-sites/build/'.$input['site_id'].'?redirect=true&prc='.$input['prc_media_uri'] }}
                </a>
            </td>
        </tr>
        </tbody>
    </table>
@endsection