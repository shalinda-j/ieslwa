<?php

namespace App\Http\Requests\Frontend;

use App\Services\RecaptchaService;
use App\Services\SpamSignals;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MembershipApplicationRequest extends FormRequest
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
            'phone' => trim((string) $this->input('phone')),
        ]);
    }

    public function rules(): array
    {
        $rules = [
            'name' => ['required', 'string', 'min:2', 'max:100', 'regex:/^[\pL\s\.\'\-]+$/u', 'not_regex:/(https?:\/\/|\bwww\.)/i'],
            'email' => ['required', 'email:rfc,strict', 'max:255', 'not_regex:/[\r\n]/', 'unique:members,email', 'unique:member_applications,applicant_email'],
            'phone' => ['required', 'string', 'min:7', 'max:20', 'regex:/^\+?[\d\s\-\(\)]{6,}$/'],
            'membership_type' => [
                'required',
                'string',
                'max:100',
                Rule::exists('membership_types', 'name')->where('is_active', true),
            ],
            'qualifications' => ['required', 'string', 'min:5', 'max:2000', 'not_regex:/(\[url=|<a\s|\[link=)/i'],
            'experience' => ['required', 'string', 'min:5', 'max:5000', 'not_regex:/(\[url=|<a\s|\[link=)/i'],
            'cv' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
        ];

        if (RecaptchaService::isEnabled('membership_application')) {
            $rules['g-recaptcha-response'] = ['required', 'string'];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'email.unique' => 'An application with this email already exists. Please contact us if you need help.',
            'name.regex' => 'Name may only contain letters, spaces, hyphens, periods, and apostrophes.',
            'phone.regex' => 'Phone may only contain digits, spaces, plus, minus, and parentheses.',
            'phone.min' => 'Please enter a valid phone number with at least 7 characters.',
            'cv.mimes' => 'CV must be a PDF or Word document.',
            'cv.max' => 'CV file size cannot exceed 5MB.',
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

            if (SpamSignals::nameLooksSpammy($this->input('name'))) {
                $validator->errors()->add('name', 'Name contains disallowed content.');
                SpamSignals::recordStrikeAndMaybeBlock($this->ip(), 'public_form', 3, 120);
            }

            if (SpamSignals::messageLooksSpammy($this->input('qualifications'))) {
                $validator->errors()->add('qualifications', 'This field contains content that looks like spam.');
                SpamSignals::recordStrikeAndMaybeBlock($this->ip(), 'public_form', 3, 120);
            }

            if (SpamSignals::messageLooksSpammy($this->input('experience'))) {
                $validator->errors()->add('experience', 'This field contains content that looks like spam.');
                SpamSignals::recordStrikeAndMaybeBlock($this->ip(), 'public_form', 3, 120);
            }

            if (RecaptchaService::isEnabled('membership_application')
                && ! RecaptchaService::verify($this->input('g-recaptcha-response'), $this->ip())) {
                $validator->errors()->add('g-recaptcha-response', 'reCAPTCHA verification failed. Please try again.');
                SpamSignals::recordStrikeAndMaybeBlock($this->ip(), 'public_form', 5, 60);
            }

            // Defense-in-depth on the CV upload. The mimes/max rules above already
            // restrict by extension, guessed MIME and size; this additional check
            // sniffs the real file content to reject documents that are actually
            // disguised executables or carry embedded server-side code. The host
            // has no antivirus daemon, so this signature scan is our last line of
            // defence before the file is stored.
            if ($this->hasFile('cv') && $this->file('cv')->isValid()
                && ! $validator->errors()->has('cv')) {
                $handle = @fopen($this->file('cv')->getRealPath(), 'rb');

                if ($handle !== false) {
                    $head = (string) fread($handle, 1024);
                    fclose($handle);

                    $isUnsafe = str_starts_with($head, 'MZ')          // Windows PE: .exe/.dll/.scr/.com
                        || str_starts_with($head, "\x7fELF")          // Linux ELF binary
                        || str_starts_with($head, "\xCA\xFE\xBA\xBE") // Mach-O / Java class
                        || str_starts_with($head, '#!')               // shell / interpreter script
                        || stripos($head, '<?php') !== false          // embedded PHP
                        || stripos($head, '<script') !== false;       // embedded HTML/JS

                    if ($isUnsafe) {
                        $validator->errors()->add('cv', 'This file looks unsafe (it appears to contain a program or script) and was rejected. Please upload a genuine PDF or Word document.');
                        SpamSignals::recordStrikeAndMaybeBlock($this->ip(), 'public_form', 5, 60);
                    }
                }
            }
        });
    }
}
