@extends('emails.layouts.branded')

@section('title', 'We have received your application')

@section('content')
    <h1 style="margin:0 0 16px 0; font-size:22px; color:#203a72; font-weight:bold;">We've received your application</h1>

    <p style="margin:0 0 14px 0;">Dear {{ $application->applicant_name }},</p>

    <p style="margin:0 0 14px 0;">Thank you for submitting your membership application to
        <strong>{{ \App\Models\Setting::get('site_name', 'IESL WA') }}</strong> — the Institution of Engineers,
        Sri Lanka, Western Australia Chapter.</p>

    <p style="margin:0 0 14px 0;">We have received your application and it will be reviewed by our team.
        You can expect to hear back from us within <strong>7–10 business days</strong>.</p>

    {{-- Reference badge --}}
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin:20px 0;">
        <tr>
            <td style="background-color:#f8fafc; border:1px solid #e2e8f0; border-left:4px solid #d97706; border-radius:6px; padding:14px 18px;">
                <span style="font-size:12px; color:#6b7280; text-transform:uppercase; letter-spacing:0.5px;">Application Reference</span><br>
                <span style="font-size:18px; font-weight:bold; color:#203a72;">{{ $reference }}</span>
            </td>
        </tr>
    </table>

    <h2 style="margin:24px 0 10px 0; font-size:15px; color:#203a72; border-bottom:2px solid #e2e8f0; padding-bottom:6px;">Application Summary</h2>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="font-size:14px; color:#374151;">
        <tr>
            <td style="padding:5px 0; width:170px; color:#6b7280;">Full Name</td>
            <td style="padding:5px 0; font-weight:bold;">{{ $application->applicant_name }}</td>
        </tr>
        <tr>
            <td style="padding:5px 0; color:#6b7280;">Email Address</td>
            <td style="padding:5px 0;">{{ $application->applicant_email }}</td>
        </tr>
        <tr>
            <td style="padding:5px 0; color:#6b7280;">Phone Number</td>
            <td style="padding:5px 0;">{{ $application->applicant_phone }}</td>
        </tr>
        <tr>
            <td style="padding:5px 0; color:#6b7280;">Membership Type</td>
            <td style="padding:5px 0;">{{ $application->membership_type }}</td>
        </tr>
    </table>

    <p style="margin:18px 0 4px 0; font-weight:bold; color:#203a72;">Engineering Qualifications</p>
    <div style="background-color:#f8fafc; border:1px solid #e2e8f0; border-radius:6px; padding:12px 14px; font-size:14px; white-space:pre-wrap; word-wrap:break-word;">{{ $application->qualifications }}</div>

    <p style="margin:18px 0 4px 0; font-weight:bold; color:#203a72;">Work Experience</p>
    <div style="background-color:#f8fafc; border:1px solid #e2e8f0; border-radius:6px; padding:12px 14px; font-size:14px; white-space:pre-wrap; word-wrap:break-word;">{{ $application->experience }}</div>

    <p style="margin:22px 0 14px 0; font-size:13px; color:#6b7280;">By submitting your application, you confirmed your agreement to the IESL WA Code of Ethics and Terms &amp; Conditions. Please keep this email for your records.</p>

    <p style="margin:0;">Kind regards,<br>
        <strong style="color:#203a72;">{{ \App\Models\Setting::get('site_name', 'IESL WA') }} Membership Team</strong></p>
@endsection
