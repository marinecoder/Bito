@extends('emails.layouts.master')

@section('preheader')Your 2FA verification code@endsection

@section('greeting')Hello,@endsection

@section('content')
<h2 style="margin: 0 0 16px; font-size: 20px; font-weight: 700; color: #ffffff;">Two-Factor Authentication Code</h2>

<p style="margin: 0 0 20px; font-size: 15px; line-height: 1.6; color: #aaaaaa;">
    A temporary 2FA code request has been made using your account. Please authenticate using the code below:
</p>

<table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin: 24px auto; text-align: center;">
    <tr>
        <td style="background-color: #1a1a1a; border: 1px solid #1e1e1e; border-radius: 12px; padding: 16px 32px;">
            <span style="font-size: 28px; font-weight: 700; letter-spacing: 4px; color: #00d47c; font-family: 'Courier New', monospace;">
                {!! $demo->message !!}
            </span>
        </td>
    </tr>
</table>

<p style="margin: 0; font-size: 13px; line-height: 1.5; color: #555555;">
    If you did not request this code, please ignore this email or contact support immediately.
</p>
@endsection

@section('signoff')Thanks@endsection
