@component('mail::message')
# Thank you for contacting us!

Hi {{ strip_tags($data['name'] ?? 'there') }},

We have received your message regarding "**{{ strip_tags($data['subject'] ?? '') }}**".

Our team will review your message and get back to you as soon as possible.

**Your Message:**
<pre style="font-family: inherit; white-space: pre-wrap; word-wrap: break-word; margin: 0;">{{ strip_tags($data['message'] ?? '') }}</pre>

Thanks,<br>
{{ config('app.name') }}
@endcomponent
