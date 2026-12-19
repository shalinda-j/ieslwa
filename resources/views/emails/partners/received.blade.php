@extends('emails.layouts.branded')

@section('title', 'We have received your partnership enquiry')

@section('content')
    <h1 style="margin:0 0 16px 0; font-size:22px; color:#203a72; font-weight:bold;">Thank you for your interest in partnering with us</h1>

    <p style="margin:0 0 14px 0;">Dear {{ $application->contact_name }},</p>

    <p style="margin:0 0 14px 0;">Thank you for reaching out to
        <strong>{{ \App\Models\Setting::get('site_name', 'IESL WA') }}</strong> — the Institution of Engineers,
        Sri Lanka, Western Australia Chapter. We have received your partnership enquiry on behalf of
        <strong>{{ $application->organization_name }}</strong> and a member of our committee will be in touch
        shortly to discuss how we can work together.</p>

    {{-- Reference badge --}}
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin:20px 0;">
        <tr>
            <td style="background-color:#f8fafc; border:1px solid #e2e8f0; border-left:4px solid #d97706; border-radius:6px; padding:14px 18px;">
                <span style="font-size:12px; color:#6b7280; text-transform:uppercase; letter-spacing:0.5px;">Enquiry Reference</span><br>
                <span style="font-size:18px; font-weight:bold; color:#203a72;">{{ $reference }}</span>
            </td>
        </tr>
    </table>

    <h2 style="margin:24px 0 10px 0; font-size:15px; color:#203a72; border-bottom:2px solid #e2e8f0; padding-bottom:6px;">Your Submission</h2>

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
            <td style="padding:5px 0;">{{ $application->email }}</td>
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
            <td style="padding:5px 0;">{{ $application->website_url }}</td>
        </tr>
        @endif
        <tr>
            <td style="padding:5px 0; color:#6b7280;">Partnership Tier of Interest</td>
            <td style="padding:5px 0;">{{ $application->tier_of_interest ? ucfirst($application->tier_of_interest) : 'To be discussed' }}</td>
        </tr>
    </table>

    @if($application->message)
    <p style="margin:18px 0 4px 0; font-weight:bold; color:#203a72;">Your Message</p>
    <div style="background-color:#f8fafc; border:1px solid #e2e8f0; border-radius:6px; padding:12px 14px; font-size:14px; white-space:pre-wrap; word-wrap:break-word;">{{ $application->message }}</div>
    @endif

    <p style="margin:22px 0 14px 0;">We look forward to exploring a valuable partnership with your organisation.</p>

    <p style="margin:0;">Kind regards,<br>
        <strong style="color:#203a72;">{{ \App\Models\Setting::get('site_name', 'IESL WA') }} Partnerships Team</strong></p>
@endsection
