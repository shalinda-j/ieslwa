<?php

namespace App\Http\Requests\Admin;

use App\Enums\EventStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EventRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('manage events');
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'event_type' => ['required', 'in:webinar,seminar,workshop,conference,cpd_course,other'],
            'category_id' => ['nullable', 'exists:event_categories,id'],
            'venue' => ['nullable', 'string', 'max:255'],
            'venue_type' => ['required', 'in:physical,online,hybrid'],
            'online_link' => ['nullable', 'url', 'max:500'],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'start_time' => ['nullable'],
            'end_time' => ['nullable'],
            'registration_deadline' => ['nullable', 'date'],
            'max_participants' => ['nullable', 'integer', 'min:1'],
            'registration_fee' => ['nullable', 'numeric', 'min:0'],
            'member_fee' => ['nullable', 'numeric', 'min:0'],
            'featured_image' => ['nullable', 'image'],
            'status' => ['required', Rule::in(EventStatus::values())],
            'is_featured' => ['boolean'],
            'cpd_points' => ['nullable', 'numeric', 'min:0'],
            'organizer' => ['nullable', 'string', 'max:255'],
            'contact_person' => ['nullable', 'string', 'max:255'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:20'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Event title is required.',
            'start_date.required' => 'Start date is required.',
            'end_date.after_or_equal' => 'End date must be after or equal to start date.',
            'online_link.url' => 'Please enter a valid URL for the online link.',
        ];
    }
}
