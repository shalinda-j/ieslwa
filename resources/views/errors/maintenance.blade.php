{{--
    Standalone "Under Construction / Maintenance" page (HTTP 503).
    Rendered directly by CheckMaintenanceMode middleware — does NOT extend the
    frontend layout, so it still displays correctly even if the app is partly
    broken. Inline styles only (no external CSS/JS dependency to fail on).
--}}
@php
    $siteName    = $siteSettings['site_name'] ?? 'IESL WA';
    $contactMail = $siteSettings['contact_email'] ?? ($siteSettings['site_email'] ?? 'info@ieslwa.org');
    $title       = $maintenanceTitle ?? "We'll Be Right Back";
    $message     = $maintenanceMessage ?: 'IESL WA is undergoing scheduled maintenance to bring you a better experience. We apologise for the inconvenience — please check back shortly.';
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Under Maintenance | {{ $siteName }}</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <style>
        :root{
            --brand:#9b1c1c;        /* IESL WA deep red */
            --brand-dark:#6b1313;
            --gold:#c9a227;
            --ink:#1f2937;
            --muted:#6b7280;
        }
        *{box-sizing:border-box;margin:0;padding:0;}
        html,body{height:100%;}
        body{
            font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Helvetica,Arial,sans-serif;
            color:var(--ink);
            display:flex;align-items:center;justify-content:center;
            min-height:100vh;padding:24px;
            background:
                radial-gradient(circle at 20% 20%, rgba(155,28,28,.08), transparent 40%),
                radial-gradient(circle at 80% 0%, rgba(201,162,39,.10), transparent 35%),
                #f8fafc;
        }
        .card{
            width:100%;max-width:560px;text-align:center;
            background:#fff;border-radius:24px;
            padding:56px 40px 48px;
            box-shadow:0 30px 60px -25px rgba(155,28,28,.30), 0 8px 24px -12px rgba(0,0,0,.12);
            border:1px solid #f1d8d8;
            position:relative;overflow:hidden;
        }
        .card::before{
            content:"";position:absolute;top:0;left:0;right:0;height:6px;
            background:linear-gradient(90deg,var(--brand),var(--gold));
        }
        .monogram{
            width:84px;height:84px;border-radius:20px;margin:0 auto 24px;
            background:linear-gradient(135deg,var(--brand),var(--brand-dark));
            display:flex;align-items:center;justify-content:center;
            color:#fff;font-weight:800;font-size:1.9rem;letter-spacing:.5px;
            box-shadow:0 14px 30px -10px rgba(155,28,28,.55);
        }
        .badge{
            display:inline-flex;align-items:center;gap:8px;
            background:#fef3c7;color:#92400e;font-weight:600;font-size:.78rem;
            padding:7px 14px;border-radius:999px;margin-bottom:20px;
            border:1px solid #fcd34d;
        }
        .badge .dot{width:8px;height:8px;border-radius:50%;background:#f59e0b;animation:pulse 1.6s infinite;}
        @keyframes pulse{0%,100%{opacity:1;}50%{opacity:.35;}}
        h1{font-size:2rem;line-height:1.15;margin-bottom:14px;letter-spacing:-.02em;color:var(--brand-dark);}
        p.lead{font-size:1.06rem;line-height:1.6;color:var(--muted);margin:0 auto 28px;max-width:440px;}
        .gear{font-size:3rem;color:var(--brand);margin-bottom:8px;display:inline-block;animation:spin 6s linear infinite;}
        @keyframes spin{to{transform:rotate(360deg);}}
        .site{font-weight:700;color:var(--brand-dark);}
        .contact{
            margin-top:30px;padding-top:24px;border-top:1px solid #f1f5f9;
            font-size:.9rem;color:var(--muted);
        }
        .contact a{color:var(--brand);text-decoration:none;font-weight:600;}
        .contact a:hover{text-decoration:underline;}
        @media(max-width:480px){
            .card{padding:44px 24px 36px;border-radius:20px;}
            h1{font-size:1.6rem;}
            .gear{font-size:2.4rem;}
        }
    </style>
</head>
<body>
    <main class="card" role="main">
        <div class="monogram">{{ mb_substr(trim($siteName), 0, 1) ?: 'I' }}</div>

        <span class="badge"><span class="dot"></span> Scheduled Maintenance</span>

        <div class="gear" aria-hidden="true">&#9881;&#65039;</div>
        <h1>{{ $title }}</h1>
        <p class="lead">{{ $message }}</p>

        <div class="contact">
            Need to reach us? Email
            <a href="mailto:{{ $contactMail }}">{{ $contactMail }}</a>
            <br><span class="site">{{ $siteName }}</span>
        </div>
    </main>
</body>
</html>
