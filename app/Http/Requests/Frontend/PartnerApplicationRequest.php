<?php

namespace App\Http\Requests\Frontend;

use App\Services\RecaptchaService;
use App\Services\SpamSignals;
use Illuminate\Foundation\Http\FormRequest;

class PartnerApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'organization_name' => trim((string) $this->input('organization_name')),
            'contact_name' => trim((string) $this->input('contact_name')),
            'email' => strtolower(trim((string) $this->input('email'))),
            'phone' => trim((string) $this->input('phone')),
            'website_url' => trim((string) $this->input('website_url')),
            'tier_of_interest' => trim((string) $this->input('tier_of_interest')),
        ]);
    }

    public function rules(): array
    {
        $rules = [
            'organization_name' => ['required', 'string', 'min:2', 'max:150', 'not_regex:/(https?:\/\/|\bwww\.)/i'],
            'contact_name' => ['required', 'string', 'min:2', 'max:100', 'regex:/^[\pL\s\.\'\-]+$/u', 'not_regex:/(https?:\/\/|\bwww\.)/i'],
            'email' => ['required', 'email:rfc,strict', 'max:255', 'not_regex:/[\r\n]/'],
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^[\d\s\+\-\(\)]+$/'],
            'website_url' => ['nullable', 'string', 'max:255', 'url:http,https'],
            'tier_of_interest' => ['nullable', 'string', 'in:platinum,gold,silver,bronze,partner'],
            'message' => ['nullable', 'string', 'max:2000', 'not_regex:/(\[url=|<a\s|\[link=)/i'],
        ];

        if (RecaptchaService::isEnabled()) {
            $rules['g-recaptcha-response'] = ['required', 'string'];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'contact_name.regex' => 'Contact name may only contain letters, spaces, hyphens, periods, and apostrophes.',
            'phone.regex' => 'Phone may only contain digits, spaces, plus, minus, and parentheses.',
            'website_url.url' => 'Please enter a full website address starting with http:// or https://.',
            'tier_of_interest.in' => 'Please choose a valid partnership tier.',
            'g-recaptcha-response.required' => 'Please complete the reCAPTCHA challenge.',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            if (SpamSignals::isDisposableEmail($this->input('email'))) {
                $validator->errors()->add('email', 'Please use a permanent professional email address.');
                SpamSignals::recordStrikeAndMaybeBlock($this->ip(), 'public_form', 3, 120);
            }

            if (SpamSignals::nameLooksSpammy($this->input('contact_name'))) {
                $validator->errors()->add('contact_name', 'Contact name contains disallowed content.');
                SpamSignals::recordStrikeAndMaybeBlock($this->ip(), 'public_form', 3, 120);
            }

            if (SpamSignals::messageLooksSpammy($this->input('organization_name'))) {
                $validator->errors()->add('organization_name', 'Organisation name contains content that looks like spam.');
                SpamSignals::recordStrikeAndMaybeBlock($this->ip(), 'public_form', 3, 120);
            }

            if (SpamSignals::messageLooksSpammy($this->input('message'))) {
                $validator->errors()->add('message', 'Your message contains content that looks like spam.');
                SpamSignals::recordStrikeAndMaybeBlock($this->ip(), 'public_form', 3, 120);
            }

            if (RecaptchaService::isEnabled()
                && ! RecaptchaService::verify($this->input('g-recaptcha-response'), $this->ip())) {
                $validator->errors()->add('g-recaptcha-response', 'reCAPTCHA verification failed. Please try again.');
                SpamSignals::recordStrikeAndMaybeBlock($this->ip(), 'public_form', 5, 60);
            }
        });
    }
}
