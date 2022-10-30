@extends('emails.layout')

@section('content')
    <table style="width: 100%; border-collapse: collapse;">
        <tbody>
        <tr>
            <td style="padding-bottom: 24px; font-family: Helvetica; font-size: 32px; line-height: 1.25; color: #002f40; font-weight: bold;">
                Hello,
            </td>
        </tr>
        <tr>
            <td style="padding-bottom: 16px; font-family: Helvetica; font-size: 18px; line-height: 1.33; color: #002f40; font-weight: bold;">
                The users lists files for the tenant <b>{{ $tenant->name }}</b> are attached:
                <ul>
                    <li>Total Users</li>
                    <li>Outreach Users ({{ $dates }})</li>
                <ul>
            </td>
        </tr>
        </tbody>
    </table>
@endsection
