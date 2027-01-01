@extends('emails.platform.layout')

@section('content')
<h1 style="margin:0 0 12px;font-size:22px;font-weight:700;color:#0f172a;">Reset your password</h1>
<p style="margin:0 0 16px;font-size:15px;line-height:1.6;color:#334155;">
    Hi {{ $name }}, we received a request to reset the password for your {{ $platformName }} control panel account.
</p>
<p style="margin:0 0 24px;">
    <a href="{{ $resetUrl }}" style="display:inline-block;background:#0f172a;color:#ffffff;text-decoration:none;font-weight:600;font-size:14px;padding:12px 20px;border-radius:8px;">Choose a new password</a>
</p>
<p style="margin:0 0 16px;font-size:14px;line-height:1.6;color:#64748b;">
    This link works once and expires in {{ $minutes }} minutes. If the button doesn’t work, copy this address into your browser:<br>
    <a href="{{ $resetUrl }}" style="color:#2563eb;word-break:break-all;">{{ $resetUrl }}</a>
</p>
<p style="margin:0;font-size:14px;line-height:1.6;color:#64748b;">
    If you didn’t ask for this, you can ignore this email — your password stays the same.
</p>
@endsection
