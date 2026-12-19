<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\ContactReply;
use App\Models\ContactInfo;
use App\Models\ContactSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    /**
     * Display contact management dashboard
     */
    public function index()
    {
        $contactInfo = ContactInfo::active()->ordered()->get();
        $submissions = ContactSubmission::latest()->paginate(10);

        return view('admin.contact.index', compact('contactInfo', 'submissions'));
    }

    /**
     * Store contact information
     */
    public function storeInfo(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:email,phone,address,social',
            'label' => 'required|string|max:255',
            'value' => 'required|string',
            'icon' => 'nullable|string|max:100',
            'order' => 'integer|min:0',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['order'] = $validated['order'] ?? 0;

        ContactInfo::create($validated);

        return redirect()->route('admin.contact.index')
            ->with('success', 'Contact information added successfully!');
    }

    /**
     * Update contact information
     */
    public function updateInfo(Request $request, $id)
    {
        $contactInfo = ContactInfo::findOrFail($id);

        $validated = $request->validate([
            'type' => 'required|in:email,phone,address,social',
            'label' => 'required|string|max:255',
            'value' => 'required|string',
            'icon' => 'nullable|string|max:100',
            'order' => 'integer|min:0',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        $contactInfo->update($validated);

        return redirect()->route('admin.contact.index')
            ->with('success', 'Contact information updated successfully!');
    }

    /**
     * Get contact info (AJAX)
     */
    public function getContactInfo($id)
    {
        $info = ContactInfo::findOrFail($id);

        return response()->json([
            'success' => true,
            'info' => $info,
        ]);
    }

    /**
     * Delete contact information (AJAX)
     */
    public function destroyInfo($id)
    {
        $contactInfo = ContactInfo::findOrFail($id);
        $contactInfo->delete();

        return response()->json([
            'success' => true,
            'message' => 'Contact information deleted successfully!',
        ]);
    }

    /**
     * Display all submissions
     */
    public function submissions(Request $request)
    {
        return redirect()->route('admin.contact.index');
    }

    /**
     * Reply to submission
     */
    public function replySubmission(Request $request, $id)
    {
        $submission = ContactSubmission::findOrFail($id);

        $validated = $request->validate([
            'reply_message' => 'required|string',
        ]);

        try {
            Mail::to($submission->email)
                ->send(new ContactReply($submission, $validated['reply_message']));

            $submission->markAsReplied();

            return redirect()->back()
                ->with('success', 'Reply sent successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to send reply: '.$e->getMessage());
        }
    }

    /**
     * Show submission details
     */
    public function show($id)
    {
        $submission = ContactSubmission::findOrFail($id);

        if ($submission->status === 'new') {
            $submission->markAsRead();
        }

        return view('admin.contact.show', compact('submission'));
    }

    /**
     * Show reply form (redirects to show page with reply section focused)
     */
    public function showReplyForm($id)
    {
        return redirect()->route('admin.contact.show', $id)->with('focus_reply', true);
    }

    /**
     * Get single submission (AJAX)
     */
    public function getSubmission($id)
    {
        $submission = ContactSubmission::findOrFail($id);

        return response()->json([
            'success' => true,
            'submission' => $submission,
        ]);
    }

    /**
     * Mark submission as read (AJAX)
     */
    public function markAsRead($id)
    {
        $submission = ContactSubmission::findOrFail($id);
        $submission->markAsRead();

        return response()->json([
            'success' => true,
            'message' => 'Marked as read',
        ]);
    }

    /**
     * Delete submission (AJAX)
     */
    public function deleteSubmission(Request $request, $id)
    {
        $submission = ContactSubmission::findOrFail($id);
        $submission->delete();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Submission deleted successfully!',
            ]);
        }

        return redirect()->route('admin.contact.index')
            ->with('success', 'Submission deleted successfully!');
    }

    /**
     * Export submissions to CSV
     */
    public function exportSubmissions()
    {
        $submissions = ContactSubmission::latest()->get();

        $filename = 'contact-submissions-'.date('Y-m-d').'.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ];

        $callback = function () use ($submissions) {
            $file = fopen('php://output', 'w');

            // Add headers
            fputcsv($file, ['Name', 'Email', 'Phone', 'Subject', 'Message', 'Status', 'Date']);

            // Add data
            foreach ($submissions as $submission) {
                fputcsv($file, [
                    $this->safeCsvCell($submission->name),
                    $this->safeCsvCell($submission->email),
                    $this->safeCsvCell($submission->phone),
                    $this->safeCsvCell($submission->subject),
                    $this->safeCsvCell($submission->message),
                    $submission->status,
                    $submission->created_at->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function safeCsvCell(?string $value): string
    {
        $value = (string) $value;

        return preg_match('/^[=+\-@]/', ltrim($value)) === 1 ? "'".$value : $value;
    }
}
