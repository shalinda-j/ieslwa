<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmailTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class EmailTemplateController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $templates = EmailTemplate::latest()->get();

        return view('admin.email-templates.index', compact('templates'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.email-templates.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:email_templates,name|max:255',
            'subject' => 'required|string|max:255',
            'body' => 'required|string',
            'type' => 'required|in:general,news_alert,contact_response,member_welcome,event_notification',
            'variables' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        // Convert comma-separated variables to array
        if (! empty($validated['variables'])) {
            $variables = array_map('trim', explode(',', $validated['variables']));
            $validated['variables'] = $variables;
        }

        $validated['is_active'] = $request->boolean('is_active');

        EmailTemplate::create($validated);

        return redirect()->route('admin.email-templates.index')
            ->with('success', 'Email template created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(EmailTemplate $emailTemplate)
    {
        return view('admin.email-templates.show', compact('emailTemplate'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(EmailTemplate $emailTemplate)
    {
        return view('admin.email-templates.edit', compact('emailTemplate'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, EmailTemplate $emailTemplate)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:email_templates,name,'.$emailTemplate->id,
            'subject' => 'required|string|max:255',
            'body' => 'required|string',
            'type' => 'required|in:general,news_alert,contact_response,member_welcome,event_notification',
            'variables' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        // Convert comma-separated variables to array
        if (! empty($validated['variables'])) {
            $variables = array_map('trim', explode(',', $validated['variables']));
            $validated['variables'] = $variables;
        }

        $validated['is_active'] = $request->boolean('is_active');

        $emailTemplate->update($validated);

        return redirect()->route('admin.email-templates.index')
            ->with('success', 'Email template updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(EmailTemplate $emailTemplate)
    {
        $emailTemplate->delete();

        return redirect()->route('admin.email-templates.index')
            ->with('success', 'Email template deleted successfully!');
    }

    /**
     * Send a test render of this template to an admin-supplied address.
     * Variables in {{var}} placeholders are substituted with sample text
     * so the admin can see what the actual email will look like.
     */
    public function sendTest(Request $request, EmailTemplate $emailTemplate)
    {
        $validated = $request->validate([
            'recipient' => 'required|email:rfc',
        ]);

        $sampleData = [];
        foreach (($emailTemplate->variables ?? []) as $var) {
            $sampleData[$var] = '[sample '.$var.']';
        }

        $rendered = $emailTemplate->render($sampleData);

        try {
            Mail::html($rendered['body'], function ($message) use ($validated, $rendered) {
                $message->to($validated['recipient'])->subject('[TEST] '.$rendered['subject']);
            });

            return back()->with('success', 'Test email sent to '.$validated['recipient']);
        } catch (\Throwable $e) {
            Log::error('Test email send failed', ['template' => $emailTemplate->id, 'error' => $e->getMessage()]);

            return back()->with('error', 'Could not send test email: '.$e->getMessage());
        }
    }
}
