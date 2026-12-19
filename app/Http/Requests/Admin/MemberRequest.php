<?php

namespace App\Http\Requests\Admin;

use App\Enums\MemberStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MemberRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('manage members');
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $memberId = $this->route('member')?->id;

        return [
            'membership_type_id' => ['required', 'exists:membership_types,id'],
            'title' => ['nullable', 'string', 'max:20'],
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'unique:members,email,'.$memberId],
            'phone' => ['nullable', 'string', 'max:20'],
            'mobile' => ['nullable', 'string', 'max:20'],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'gender' => ['nullable', 'in:male,female,other'],
            'nationality' => ['nullable', 'string', 'max:100'],
            'address' => ['nullable', 'string'],
            'city' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:20'],
            'country' => ['nullable', 'string', 'max:100'],
            'qualification' => ['nullable', 'string'],
            'institution' => ['nullable', 'string', 'max:255'],
            'year_of_graduation' => ['nullable', 'integer', 'min:1900', 'max:'.(date('Y') + 10)],
            'professional_experience' => ['nullable', 'string'],
            'current_employer' => ['nullable', 'string', 'max:255'],
            'job_title' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(MemberStatus::values())],
            'notes' => ['nullable', 'string'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'membership_type_id.required' => 'Please select a membership type.',
            'membership_type_id.exists' => 'The selected membership type is invalid.',
            'email.unique' => 'This email is already registered.',
            'date_of_birth.before' => 'Date of birth must be in the past.',
        ];
    }
}
