<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reply to your inquiry</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f8fafc; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">
    <div style="max-width: 600px; margin: 0 auto; padding: 40px 20px;">
        <!-- Header -->
        <div style="background: linear-gradient(135deg, #1e3a5f 0%, #2d4a6f 100%); border-radius: 12px 12px 0 0; padding: 30px; text-align: center;">
            <h1 style="margin: 0; color: #ffffff; font-size: 24px; font-weight: 600;">
                {{ config('app.name', 'IESL WA') }}
            </h1>
            <p style="margin: 10px 0 0; color: rgba(255,255,255,0.8); font-size: 14px;">
                Institution of Engineers Sri Lanka - Western Australia Chapter
            </p>
        </div>

        <!-- Content -->
        <div style="background: #ffffff; border-radius: 0 0 12px 12px; padding: 40px 30px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
            <p style="margin: 0 0 20px; color: #1e293b; font-size: 16px;">
                Dear {{ $submission->name }},
            </p>

            <p style="margin: 0 0 20px; color: #475569; font-size: 15px; line-height: 1.6;">
                Thank you for contacting us. We have reviewed your inquiry regarding:
            </p>

            <!-- Original Message -->
            <div style="background: #f1f5f9; border-left: 4px solid #1e3a5f; padding: 20px; margin: 20px 0; border-radius: 0 8px 8px 0;">
                <p style="margin: 0 0 10px; color: #64748b; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;">
                    Your Original Message
                </p>
                <p style="margin: 0; color: #334155; font-size: 14px; font-style: italic;">
                    "{{ $submission->message }}"
                </p>
            </div>

            <!-- Reply -->
            <div style="margin: 30px 0;">
                <p style="margin: 0 0 15px; color: #64748b; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;">
                    Our Response
                </p>
                <div style="color: #334155; font-size: 15px; line-height: 1.7;">
                    {!! nl2br(e($replyMessage)) !!}
                </div>
            </div>

            <!-- Divider -->
            <div style="border-top: 1px solid #e2e8f0; margin: 30px 0;"></div>

            <p style="margin: 0 0 10px; color: #475569; font-size: 15px;">
                If you have any further questions, please don't hesitate to reach out.
            </p>

            <p style="margin: 20px 0 0; color: #1e293b; font-size: 15px;">
                Best regards,<br>
                <strong>{{ config('app.name', 'IESL WA') }} Team</strong>
            </p>
        </div>

        <!-- Footer -->
        <div style="text-align: center; padding: 30px 20px;">
            <p style="margin: 0 0 10px; color: #64748b; font-size: 13px;">
                This email was sent in response to your inquiry submitted on {{ $submission->created_at->format('F j, Y') }}.
            </p>
            <p style="margin: 0; color: #94a3b8; font-size: 12px;">
                &copy; {{ date('Y') }} {{ config('app.name', 'IESL WA') }}. All rights reserved.
            </p>
        </div>
    </div>
</body>
</html>