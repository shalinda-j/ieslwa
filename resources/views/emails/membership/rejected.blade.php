@component('mail::message')
# Membership Application Update

Dear {{ $application->applicant_name }},

Thank you for your interest in becoming a member of the Institution of Engineers Sri Lanka (IESL).

After careful review of your membership application, we regret to inform you that your application has not been approved at this time.

@if($application->rejection_reason)
**Reason:**
{{ $application->rejection_reason }}
@endif

You may reapply for membership in the future. If you have any questions about this decision or would like more information, please contact our membership department.

@component('mail::button', ['url' => route('membership.apply')])
Apply Again
@endcomponent

Best regards,<br>
IESL Membership Committee
@endcomponent