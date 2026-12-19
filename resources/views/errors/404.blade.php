{{--
    Branded 404 "Page Not Found". Standalone (no layout) + inline styles so it
    renders no matter what. Laravel auto-uses this view for NotFoundHttpException.
--}}
@php
    $siteName = $siteSettings['site_name'] ?? 'IESL WA';
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Page Not Found | {{ $siteName }}</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <style>
        :root{--brand:#9b1c1c;--brand-dark:#6b1313;--gold:#c9a227;--ink:#1f2937;--muted:#6b7280;}
        *{box-sizing:border-box;margin:0;padding:0;}
        html,body{height:100%;}
        body{
            font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Helvetica,Arial,sans-serif;
            color:var(--ink);display:flex;align-items:center;justify-content:center;
            min-height:100vh;padding:24px;
            background:radial-gradient(circle at 20% 20%, rgba(155,28,28,.08), transparent 40%),
                       radial-gradient(circle at 80% 0%, rgba(201,162,39,.10), transparent 35%),#f8fafc;
        }
        .card{
            width:100%;max-width:560px;text-align:center;background:#fff;border-radius:24px;
            padding:56px 40px 48px;position:relative;overflow:hidden;
            box-shadow:0 30px 60px -25px rgba(155,28,28,.30),0 8px 24px -12px rgba(0,0,0,.12);
            border:1px solid #f1d8d8;
        }
        .card::before{content:"";position:absolute;top:0;left:0;right:0;height:6px;background:linear-gradient(90deg,var(--brand),var(--gold));}
        .monogram{
            width:84px;height:84px;border-radius:20px;margin:0 auto 24px;
            background:linear-gradient(135deg,var(--brand),var(--brand-dark));
            display:flex;align-items:center;justify-content:center;color:#fff;font-weight:800;font-size:1.9rem;
            box-shadow:0 14px 30px -10px rgba(155,28,28,.55);
        }
        .code{font-size:5.5rem;font-weight:800;line-height:1;color:var(--brand);letter-spacing:-.03em;}
        h1{font-size:1.7rem;margin:8px 0 12px;color:var(--brand-dark);letter-spacing:-.02em;}
        p.lead{font-size:1.05rem;line-height:1.6;color:var(--muted);margin:0 auto 28px;max-width:420px;}
        .btn{
            display:inline-block;background:var(--brand);color:#fff;text-decoration:none;
            font-weight:600;padding:13px 28px;border-radius:12px;font-size:.95rem;
            box-shadow:0 12px 24px -10px rgba(155,28,28,.6);transition:transform .15s ease, background .15s ease;
        }
        .btn:hover{background:var(--brand-dark);transform:translateY(-1px);}
        .site{display:block;margin-top:26px;font-size:.85rem;color:var(--muted);}
        .site b{color:var(--brand-dark);}
        @media(max-width:480px){.card{padding:44px 24px 36px;border-radius:20px;}.code{font-size:4rem;}h1{font-size:1.4rem;}}
    </style>
</head>
<body>
    <main class="card" role="main">
        <div class="monogram">{{ mb_substr(trim($siteName), 0, 1) ?: 'I' }}</div>

        <div class="code">404</div>
        <h1>Page Not Found</h1>
        <p class="lead">Sorry, we couldn't find the page you were looking for. It may have been moved, renamed, or is no longer available.</p>
        <a href="{{ url('/') }}" class="btn">&#8592; Back to Home</a>

        <span class="site"><b>{{ $siteName }}</b></span>
    </main>
</body>
</html>
