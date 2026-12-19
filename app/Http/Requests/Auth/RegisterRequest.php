<?php

namespace App\Http\Requests\Auth;

use App\Models\User;
use App\Services\RecaptchaService;
use App\Services\SpamSignals;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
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
        ]);
    }

    public function rules(): array
    {
        $rules = [
            'name' => ['required', 'string', 'min:2', 'max:100', 'regex:/^[\pL\s\.\'\-]+$/u', 'not_regex:/(https?:\/\/|\bwww\.)/i'],
            'email' => ['required', 'string', 'lowercase', 'email:rfc,strict', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Password::defaults()],
        ];

        if (RecaptchaService::isEnabled()) {
            $rules['g-recaptcha-response'] = ['required', 'string'];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'name.regex' => 'Name may only contain letters, spaces, hyphens, periods, and apostrophes.',
            'name.not_regex' => 'Name may not contain URLs.',
            'g-recaptcha-response.required' => 'Please complete the reCAPTCHA challenge.',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            if (SpamSignals::isDisposableEmail($this->input('email'))) {
                $validator->errors()->add('email', 'Please use a permanent email address (disposable addresses are not accepted).');
                SpamSignals::recordStrikeAndMaybeBlock($this->ip(), 'public_form', 3, 120);
            }

            if (SpamSignals::nameLooksSpammy($this->input('name'))) {
                $validator->errors()->add('name', 'Name contains disallowed content.');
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
