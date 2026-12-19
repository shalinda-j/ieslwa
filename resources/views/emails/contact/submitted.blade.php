@component('mail::message')
# New Contact Form Submission

You have received a new message from the contact form on your website.

**Name:** {{ strip_tags($data['name'] ?? '') }}
**Email:** {{ filter_var($data['email'] ?? '', FILTER_VALIDATE_EMAIL) ?: '[invalid]' }}
**Phone:** {{ strip_tags($data['phone'] ?? 'N/A') }}
**Inquiry Type:** {{ strip_tags($data['inquiry_type'] ?? 'N/A') }}

**Subject:** {{ strip_tags($data['subject'] ?? '') }}

**Message:**
<pre style="font-family: inherit; white-space: pre-wrap; word-wrap: break-word; margin: 0;">{{ strip_tags($data['message'] ?? '') }}</pre>

@component('mail::button', ['url' => route('admin.dashboard')])
View in Admin Panel
@endcomponent

Thanks,<br>
{{ config('app.name') }}
@endcomponent
