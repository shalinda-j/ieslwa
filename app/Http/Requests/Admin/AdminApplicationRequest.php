<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validates a membership application submitted manually by an admin (e.g. a
 * paper / walk-in application entered on an applicant's behalf). Mirrors the
 * public {@see \App\Http\Requests\Frontend\MembershipApplicationRequest} but
 * omits the anti-spam (honeypot / reCAPTCHA / disposable-email) checks, which
 * only make sense for anonymous public submissions.
 */
class AdminApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // gated by the admin.access middleware on the route group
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
        return [
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'email' => ['required', 'email:rfc,strict', 'max:255', 'not_regex:/[\r\n]/', 'unique:members,email', 'unique:member_applications,applicant_email'],
            'phone' => ['required', 'string', 'max:20', 'regex:/^[\d\s\+\-\(\)]+$/'],
            'membership_type' => ['required', 'string', 'max:100'],
            'qualifications' => ['required', 'string', 'min:5', 'max:2000'],
            'experience' => ['required', 'string', 'min:5', 'max:5000'],
            'cv' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:1048576'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.unique' => 'A member or application with this email already exists.',
            'cv.mimes' => 'CV must be a PDF or Word document.',
            'cv.max' => 'CV file size is too large.',
        ];
    }
}
