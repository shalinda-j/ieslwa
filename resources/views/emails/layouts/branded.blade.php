@php
    /**
     * Shared branded HTML email layout for IESL WA system emails.
     * Pulls the live logo / site name / contact details from Settings so the
     * email always matches the public site. Table + inline-CSS markup for
     * maximum email-client compatibility (Gmail, Outlook, Apple Mail).
     */
    $logoPath     = \App\Models\Setting::get('site_logo');
    $logoUrl      = $logoPath ? asset('storage/'.$logoPath) : null;
    $siteName     = \App\Models\Setting::get('site_name', 'IESL WA');
    $tagline      = \App\Models\Setting::get('site_tagline', 'Institution of Engineers, Sri Lanka — Western Australia Chapter');
    $contactEmail = \App\Models\Setting::get('contact_email', 'info@ieslwa.org');
    $website      = rtrim(config('app.url', 'https://ieslwa.org'), '/');
    $websiteLabel = preg_replace('#^https?://#', '', $website);
@endphp
<!DOCTYPE html>
<html lang="en" xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>@yield('title', $siteName)</title>
</head>
<body style="margin:0; padding:0; background-color:#eef2f7; font-family:Arial,Helvetica,sans-serif; color:#1f2937; -webkit-text-size-adjust:100%;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#eef2f7; padding:24px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="width:600px; max-width:600px; background-color:#ffffff; border-radius:10px; overflow:hidden; box-shadow:0 1px 4px rgba(0,0,0,0.08);">

                    {{-- Gold top bar --}}
                    <tr><td style="height:5px; background-color:#d97706; font-size:0; line-height:0;">&nbsp;</td></tr>

                    {{-- Header: logo + name --}}
                    <tr>
                        <td align="center" style="padding:28px 24px 18px 24px; background-color:#ffffff;">
                            @if($logoUrl)
                                <img src="{{ $logoUrl }}" alt="{{ $siteName }}" height="56" style="display:block; height:56px; width:auto; border:0; margin:0 auto 10px auto;">
                            @endif
                            <div style="font-size:20px; font-weight:bold; color:#203a72; letter-spacing:0.3px;">{{ $siteName }}</div>
                            <div style="font-size:12px; color:#6b7280; margin-top:4px;">{{ $tagline }}</div>
                        </td>
                    </tr>

                    {{-- Blue divider --}}
                    <tr><td style="height:3px; background-color:#203a72; font-size:0; line-height:0;">&nbsp;</td></tr>

                    {{-- Content --}}
                    <tr>
                        <td style="padding:32px 36px; font-size:15px; line-height:1.65; color:#374151;">
                            @yield('content')
                        </td>
                    </tr>

                    {{-- Footer --}}
                    <tr>
                        <td style="padding:22px 36px; background-color:#203a72; color:#cbd5e1; font-size:12px; line-height:1.6;">
                            <div style="color:#ffffff; font-weight:bold; font-size:13px; margin-bottom:4px;">{{ $siteName }}</div>
                            <div>{{ $tagline }}</div>
                            <div style="margin-top:8px;">
                                Web: <a href="{{ $website }}" style="color:#fbbf24; text-decoration:none;">{{ $websiteLabel }}</a>
                                &nbsp;&middot;&nbsp;
                                Email: <a href="mailto:{{ $contactEmail }}" style="color:#fbbf24; text-decoration:none;">{{ $contactEmail }}</a>
                            </div>
                            <div style="margin-top:10px; color:#94a3b8;">&copy; {{ date('Y') }} {{ $siteName }}. This is an automated message — please do not reply directly to this email.</div>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>
