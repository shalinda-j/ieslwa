{{-- Google reCAPTCHA v2 checkbox widget.
    Usage: place right before the form's submit button.
    <x-recaptcha />               -> renders whenever keys are configured
    <x-recaptcha form="contact" /> -> renders only if enabled for that form
--}}
@php
    $siteKey = \App\Services\RecaptchaService::getSiteKey();
    $formName = preg_replace('/[^a-z0-9_-]/i', '', $form ?? 'default') ?: 'default';
    $widgetId = 'recaptcha-' . $formName;
    $callbackName = 'ieslRecaptchaCompleted' . \Illuminate\Support\Str::studly($formName);
    $expiredCallbackName = 'ieslRecaptchaExpired' . \Illuminate\Support\Str::studly($formName);
@endphp
@if(\App\Services\RecaptchaService::isEnabled($form ?? null) && $siteKey)
<div class="mb-4">
    <div id="{{ $widgetId }}"
         class="g-recaptcha"
         data-sitekey="{{ $siteKey }}"
         data-callback="{{ $callbackName }}"
         data-expired-callback="{{ $expiredCallbackName }}"
         data-error-callback="{{ $expiredCallbackName }}"></div>
    @error('g-recaptcha-response')
        <p class="text-red-500 text-sm mt-1" role="alert">{{ $message }}</p>
    @enderror
</div>
@push('scripts')
    <script>
        window.{{ $callbackName }} = function () {
            const widget = document.getElementById(@js($widgetId));
            const submit = widget?.closest('form')?.querySelector('[data-recaptcha-submit]');

            if (submit) {
                submit.disabled = false;
                submit.setAttribute('aria-disabled', 'false');
            }
        };

        window.{{ $expiredCallbackName }} = function () {
            const widget = document.getElementById(@js($widgetId));
            const submit = widget?.closest('form')?.querySelector('[data-recaptcha-submit]');

            if (submit) {
                submit.disabled = true;
                submit.setAttribute('aria-disabled', 'true');
            }
        };
    </script>
@endpush
@once
    @push('scripts')
        <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    @endpush
@endonce
@endif
