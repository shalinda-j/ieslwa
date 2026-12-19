{{-- Anti-spam fields: honeypot + signed form-load timestamp.
    The reCAPTCHA widget is rendered separately via <x-recaptcha />,
    placed next to the form's submit button. --}}
<div aria-hidden="true" style="position: absolute; left: -9999px; top: -9999px; opacity: 0; pointer-events: none; height: 0; overflow: hidden;">
    <label for="{{ \App\Http\Middleware\Honeypot::FIELD }}">Leave this field empty</label>
    <input type="text"
           id="{{ \App\Http\Middleware\Honeypot::FIELD }}"
           name="{{ \App\Http\Middleware\Honeypot::FIELD }}"
           tabindex="-1"
           autocomplete="off"
           value="">
</div>
<input type="hidden"
       name="{{ \App\Http\Middleware\Honeypot::TIMESTAMP_FIELD }}"
       value="{{ \Illuminate\Support\Facades\Crypt::encryptString((string) time()) }}">
