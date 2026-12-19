@extends('emails.layouts.branded')

@section('title', 'New Membership Application')

@section('content')
    <h1 style="margin:0 0 16px 0; font-size:22px; color:#203a72; font-weight:bold;">New membership application</h1>

    <p style="margin:0 0 14px 0;">Dear President,</p>

    <p style="margin:0 0 14px 0;">A new membership application has been submitted through the
        {{ \App\Models\Setting::get('site_name', 'IESL WA') }} website.</p>

    {{-- Reference badge --}}
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin:20px 0;">
        <tr>
            <td style="background-color:#f8fafc; border:1px solid #e2e8f0; border-left:4px solid #d97706; border-radius:6px; padding:14px 18px;">
                <span style="font-size:12px; color:#6b7280; text-transform:uppercase; letter-spacing:0.5px;">Application Reference</span><br>
                <span style="font-size:18px; font-weight:bold; color:#203a72;">{{ $reference }}</span>
            </td>
        </tr>
    </table>

    <h2 style="margin:24px 0 10px 0; font-size:15px; color:#203a72; border-bottom:2px solid #e2e8f0; padding-bottom:6px;">Applicant Details</h2>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="font-size:14px; color:#374151;">
        <tr><td style="padding:5px 0; width:170px; color:#6b7280;">Full Name</td><td style="padding:5px 0; font-weight:bold;">{{ $application->applicant_name }}</td></tr>
        <tr><td style="padding:5px 0; color:#6b7280;">Email Address</td><td style="padding:5px 0;">{{ $application->applicant_email }}</td></tr>
        <tr><td style="padding:5px 0; color:#6b7280;">Phone Number</td><td style="padding:5px 0;">{{ $application->applicant_phone }}</td></tr>
        <tr><td style="padding:5px 0; color:#6b7280;">Membership Type</td><td style="padding:5px 0;">{{ $application->membership_type }}</td></tr>
    </table>

    <p style="margin:18px 0 4px 0; font-weight:bold; color:#203a72;">Engineering Qualifications</p>
    <div style="background-color:#f8fafc; border:1px solid #e2e8f0; border-radius:6px; padding:12px 14px; font-size:14px; white-space:pre-wrap; word-wrap:break-word;">{{ $application->qualifications }}</div>

    <p style="margin:18px 0 4px 0; font-weight:bold; color:#203a72;">Work Experience</p>
    <div style="background-color:#f8fafc; border:1px solid #e2e8f0; border-radius:6px; padding:12px 14px; font-size:14px; white-space:pre-wrap; word-wrap:break-word;">{{ $application->experience }}</div>

    <h2 style="margin:24px 0 10px 0; font-size:15px; color:#203a72; border-bottom:2px solid #e2e8f0; padding-bottom:6px;">Submission Details</h2>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="font-size:14px; color:#374151;">
        <tr><td style="padding:5px 0; width:170px; color:#6b7280;">CV / Resume</td><td style="padding:5px 0;">{{ $cvFilename }}</td></tr>
        <tr><td style="padding:5px 0; color:#6b7280;">Applicant IP</td><td style="padding:5px 0;">{{ $ipAddress }}</td></tr>
        @if($application->created_at)
        <tr><td style="padding:5px 0; color:#6b7280;">Date Submitted</td><td style="padding:5px 0;">{{ $application->created_at->format('d M Y') }}</td></tr>
        <tr><td style="padding:5px 0; color:#6b7280;">Time Submitted</td><td style="padding:5px 0;">{{ $application->created_at->format('g:i A') }}</td></tr>
        @endif
    </table>

    <p style="margin:18px 0 14px 0; font-size:13px; color:#6b7280;">The applicant has confirmed agreement to the Code of Ethics and Terms &amp; Conditions of {{ \App\Models\Setting::get('site_name', 'IESL WA') }} membership.</p>

    {{-- CTA button --}}
    <table role="presentation" cellpadding="0" cellspacing="0" style="margin:22px 0;">
        <tr>
            <td style="border-radius:6px; background-color:#203a72;">
                <a href="{{ $adminUrl }}" style="display:inline-block; padding:12px 26px; font-size:14px; font-weight:bold; color:#ffffff; text-decoration:none; border-radius:6px;">Review Application in Admin Panel</a>
            </td>
        </tr>
    </table>

    <p style="margin:0 0 14px 0;">Please review the application and follow up with the applicant within <strong>3–5 business days</strong>.</p>

    <p style="margin:0;">Kind regards,<br>
        <strong style="color:#203a72;">{{ \App\Models\Setting::get('site_name', 'IESL WA') }} Website Notification System</strong></p>
@endsection
