<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmailSubscriber;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EmailSubscriberController extends Controller
{
    private function guardAdmin(): void
    {
        $user = auth()->user();
        if (! $user || ! $user->hasAnyRole(['Admin', 'Super Admin', 'admin', 'super_admin'])) {
            abort(403);
        }
    }

    public function index(Request $request)
    {
        $this->guardAdmin();

        $status = $request->input('status', 'all');
        $search = trim((string) $request->input('q', ''));

        $query = EmailSubscriber::query();

        if (in_array($status, ['active', 'unsubscribed', 'bounced'], true)) {
            $query->where('status', $status);
        }

        if ($search !== '') {
            $like = '%'.str_replace(['%', '_'], ['\\%', '\\_'], $search).'%';
            $query->where(function ($q) use ($like) {
                $q->where('email', 'like', $like)->orWhere('name', 'like', $like);
            });
        }

        $subscribers = $query->orderByDesc('created_at')->paginate(25)->withQueryString();

        $stats = [
            'total' => EmailSubscriber::count(),
            'active' => EmailSubscriber::where('status', 'active')->count(),
            'unsubscribed' => EmailSubscriber::where('status', 'unsubscribed')->count(),
            'bounced' => EmailSubscriber::where('status', 'bounced')->count(),
        ];

        return view('admin.email-subscribers.index', compact('subscribers', 'stats', 'status', 'search'));
    }

    public function store(Request $request)
    {
        $this->guardAdmin();

        $validated = $request->validate([
            'email' => ['required', 'email:rfc', 'max:255', 'unique:email_subscribers,email'],
            'name' => ['nullable', 'string', 'max:255'],
        ]);

        EmailSubscriber::create([
            'email' => strtolower(trim($validated['email'])),
            'name' => $validated['name'] ?? null,
            'status' => 'active',
            'subscribed_at' => now(),
        ]);

        return redirect()->route('admin.email-subscribers.index')
            ->with('success', 'Subscriber added.');
    }

    public function update(Request $request, EmailSubscriber $email_subscriber)
    {
        $this->guardAdmin();

        $request->validate([
            'action' => 'required|in:subscribe,unsubscribe,mark_bounced',
        ]);

        match ($request->input('action')) {
            'subscribe' => $email_subscriber->subscribe(),
            'unsubscribe' => $email_subscriber->unsubscribe(),
            'mark_bounced' => $email_subscriber->update(['status' => 'bounced']),
        };

        return redirect()->route('admin.email-subscribers.index')
            ->with('success', 'Subscriber updated.');
    }

    public function destroy(EmailSubscriber $email_subscriber)
    {
        $this->guardAdmin();

        $email_subscriber->delete();

        return redirect()->route('admin.email-subscribers.index')
            ->with('success', 'Subscriber removed.');
    }

    public function export(): StreamedResponse
    {
        $this->guardAdmin();

        $filename = 'iesl-subscribers-'.now()->format('Y-m-d').'.csv';

        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Email', 'Name', 'Status', 'Subscribed at', 'Unsubscribed at', 'Created at']);

            EmailSubscriber::orderByDesc('created_at')->chunk(500, function ($rows) use ($out) {
                foreach ($rows as $r) {
                    fputcsv($out, [
                        $r->email,
                        $r->name,
                        $r->status,
                        optional($r->subscribed_at)->toDateTimeString(),
                        optional($r->unsubscribed_at)->toDateTimeString(),
                        optional($r->created_at)->toDateTimeString(),
                    ]);
                }
            });

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Cache-Control' => 'no-store',
        ]);
    }
}
