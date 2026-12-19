<?php

namespace App\Http\Requests\Frontend;

use App\Services\RecaptchaService;
use App\Services\SpamSignals;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => trim((string) $this->input('name')),
            'email' => strtolower(trim((string) $this->input('email'))),
            'phone' => $this->input('phone') ? trim((string) $this->input('phone')) : null,
            'subject' => trim((string) $this->input('subject')),
            'message' => trim((string) $this->input('message')),
        ]);
    }

    public function rules(): array
    {
        $rules = [
            'name' => ['required', 'string', 'min:2', 'max:100', 'regex:/^[\pL\s\.\'\-]+$/u', 'not_regex:/(https?:\/\/|\bwww\.)/i'],
            'email' => ['required', 'email:rfc,strict', 'max:255', 'not_regex:/[\r\n]/'],
            'phone' => ['nullable', 'string', 'min:7', 'max:20', 'regex:/^\+?[\d\s\-\(\)]{6,}$/'],
            'inquiry_type' => ['required', Rule::in(['general_message', 'sponsorship', 'membership'])],
            'subject' => ['required', 'string', 'min:3', 'max:200', 'not_regex:/[\r\n]/'],
            'message' => ['required', 'string', 'min:10', 'max:5000', 'not_regex:/(\[url=|<a\s|\[link=)/i'],
        ];

        if (RecaptchaService::isEnabled('contact')) {
            $rules['g-recaptcha-response'] = ['required', 'string'];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'name.regex' => 'Name may only contain letters, spaces, hyphens, periods, and apostrophes.',
            'name.not_regex' => 'Name may not contain URLs.',
            'email.email' => 'Please provide a valid email address.',
            'email.not_regex' => 'Email address is invalid.',
            'phone.regex' => 'Phone may only contain digits, spaces, plus, minus, and parentheses.',
            'phone.min' => 'Please enter a valid phone number with at least 7 characters.',
            'message.not_regex' => 'Message may not contain BBCode or HTML links.',
            'subject.not_regex' => 'Subject may not contain newlines.',
            'g-recaptcha-response.required' => 'Please complete the reCAPTCHA challenge.',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            if (SpamSignals::isDisposableEmail($this->input('email'))) {
                $validator->errors()->add('email', 'Please use a permanent email address.');
                SpamSignals::recordStrikeAndMaybeBlock($this->ip(), 'public_form', 3, 120);
            }

            if (SpamSignals::nameLooksSpammy($this->input('name'))) {
                $validator->errors()->add('name', 'Name contains disallowed content.');
                SpamSignals::recordStrikeAndMaybeBlock($this->ip(), 'public_form', 3, 120);
            }

            if (SpamSignals::subjectLooksSpammy($this->input('subject'))) {
                $validator->errors()->add('subject', 'Subject contains content that looks like spam.');
                SpamSignals::recordStrikeAndMaybeBlock($this->ip(), 'public_form', 3, 120);
            }

            if (SpamSignals::messageLooksSpammy($this->input('message'))) {
                $validator->errors()->add('message', 'Your message contains content that looks like spam.');
                SpamSignals::recordStrikeAndMaybeBlock($this->ip(), 'public_form', 3, 120);
            }

            if (RecaptchaService::isEnabled('contact')
                && ! RecaptchaService::verify($this->input('g-recaptcha-response'), $this->ip())) {
                $validator->errors()->add('g-recaptcha-response', 'reCAPTCHA verification failed. Please try again.');
                SpamSignals::recordStrikeAndMaybeBlock($this->ip(), 'public_form', 5, 60);
            }
        });
    }
}
