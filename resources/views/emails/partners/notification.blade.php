@extends('emails.layouts.branded')

@section('title', 'New partnership enquiry submitted')

@section('content')
    <h1 style="margin:0 0 16px 0; font-size:22px; color:#203a72; font-weight:bold;">New partnership enquiry</h1>

    <p style="margin:0 0 14px 0;">A new "Become a Partner" enquiry has just been submitted through the website.
        Please review it in the admin panel at your earliest convenience.</p>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin:8px 0 20px 0;">
        <tr>
            <td style="background-color:#f8fafc; border:1px solid #e2e8f0; border-left:4px solid #d97706; border-radius:6px; padding:14px 18px;">
                <span style="font-size:12px; color:#6b7280; text-transform:uppercase; letter-spacing:0.5px;">Enquiry Reference</span><br>
                <span style="font-size:18px; font-weight:bold; color:#203a72;">{{ $reference }}</span>
            </td>
        </tr>
    </table>

    <h2 style="margin:0 0 10px 0; font-size:15px; color:#203a72; border-bottom:2px solid #e2e8f0; padding-bottom:6px;">Enquiry Details</h2>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="font-size:14px; color:#374151;">
        <tr>
            <td style="padding:5px 0; width:170px; color:#6b7280;">Organisation</td>
            <td style="padding:5px 0; font-weight:bold;">{{ $application->organization_name }}</td>
        </tr>
        <tr>
            <td style="padding:5px 0; color:#6b7280;">Contact Person</td>
            <td style="padding:5px 0;">{{ $application->contact_name }}</td>
        </tr>
        <tr>
            <td style="padding:5px 0; color:#6b7280;">Email</td>
            <td style="padding:5px 0;"><a href="mailto:{{ $application->email }}" style="color:#1d4ed8;">{{ $application->email }}</a></td>
        </tr>
        @if($application->phone)
        <tr>
            <td style="padding:5px 0; color:#6b7280;">Phone</td>
            <td style="padding:5px 0;">{{ $application->phone }}</td>
        </tr>
        @endif
        @if($application->website_url)
        <tr>
            <td style="padding:5px 0; color:#6b7280;">Website</td>
            <td style="padding:5px 0;"><a href="{{ $application->website_url }}" style="color:#1d4ed8;">{{ $application->website_url }}</a></td>
        </tr>
        @endif
        <tr>
            <td style="padding:5px 0; color:#6b7280;">Tier of Interest</td>
            <td style="padding:5px 0;">{{ $application->tier_of_interest ? ucfirst($application->tier_of_interest) : 'Not specified' }}</td>
        </tr>
        <tr>
            <td style="padding:5px 0; color:#6b7280;">Submitted IP</td>
            <td style="padding:5px 0;">{{ $ipAddress }}</td>
        </tr>
    </table>

    @if($application->message)
    <p style="margin:18px 0 4px 0; font-weight:bold; color:#203a72;">Message</p>
    <div style="background-color:#f8fafc; border:1px solid #e2e8f0; border-radius:6px; padding:12px 14px; font-size:14px; white-space:pre-wrap; word-wrap:break-word;">{{ $application->message }}</div>
    @endif

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin:24px 0;">
        <tr>
            <td>
                <a href="{{ $adminUrl }}" style="display:inline-block; background-color:#c1272d; color:#ffffff; text-decoration:none; font-weight:bold; padding:12px 22px; border-radius:6px;">Review in Admin Panel</a>
            </td>
        </tr>
    </table>

    <p style="margin:0; font-size:13px; color:#6b7280;">You can reply directly to this email to contact the enquirer.</p>
@endsection
