<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Issue;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class IssueController extends Controller
{
    use AuthorizesRequests;

    /**
     * Display a listing of issues.
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', Issue::class);

        $query = Issue::with(['reporter', 'assignee']);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by priority
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Filter by assigned user
        if ($request->filled('assigned_to')) {
            $query->where('assigned_to', $request->assigned_to);
        }

        // Search
        if ($request->filled('search')) {
            $search = str_replace(['%', '_'], ['\%', '\_'], $request->search);
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $issues = $query->latest()->paginate(20);
        $users = User::whereHas('roles', function ($q) {
            $q->whereIn('name', ['Admin', 'Super Admin', 'admin', 'super_admin']);
        })->get();

        return view('admin.issues.index', compact('issues', 'users'));
    }

    /**
     * Show the form for creating a new issue.
     */
    public function create()
    {
        $this->authorize('create', Issue::class);

        $users = User::whereHas('roles', function ($q) {
            $q->whereIn('name', ['Admin', 'Super Admin', 'admin', 'super_admin']);
        })->get();

        return view('admin.issues.create', compact('users'));
    }

    /**
     * Store a newly created issue.
     */
    public function store(Request $request)
    {
        $this->authorize('create', Issue::class);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:open,in_progress,resolved,closed',
            'priority' => 'required|in:low,medium,high,critical',
            'category' => 'nullable|string|max:100',
            'assigned_to' => 'nullable|exists:users,id',
        ]);

        $actorId = \App\Support\AdminActor::id()
            ?? User::query()->orderBy('id')->value('id');

        if (! $actorId) {
            return back()->withInput()->with('error', 'No valid user account is available to report this issue.');
        }

        $validated['reporter_id'] = $actorId;

        Issue::create($validated);

        return redirect()->route('admin.issues.index')
            ->with('success', 'Issue created successfully.');
    }

    /**
     * Display the specified issue.
     */
    public function show(Issue $issue)
    {
        $this->authorize('view', $issue);

        $issue->load(['reporter', 'assignee']);

        return view('admin.issues.show', compact('issue'));
    }

    /**
     * Show the form for editing the specified issue.
     */
    public function edit(Issue $issue)
    {
        $this->authorize('update', $issue);

        $users = User::whereHas('roles', function ($q) {
            $q->whereIn('name', ['Admin', 'Super Admin', 'admin', 'super_admin']);
        })->get();

        return view('admin.issues.edit', compact('issue', 'users'));
    }

    /**
     * Update the specified issue.
     */
    public function update(Request $request, Issue $issue)
    {
        $this->authorize('update', $issue);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:open,in_progress,resolved,closed',
            'priority' => 'required|in:low,medium,high,critical',
            'category' => 'nullable|string|max:100',
            'assigned_to' => 'nullable|exists:users,id',
        ]);

        $issue->update($validated);

        return redirect()->route('admin.issues.index')
            ->with('success', 'Issue updated successfully.');
    }

    /**
     * Remove the specified issue.
     */
    public function destroy(Issue $issue)
    {
        $this->authorize('delete', $issue);

        $issue->delete();

        return redirect()->route('admin.issues.index')
            ->with('success', 'Issue deleted successfully.');
    }

    /**
     * Assign issue to a user.
     */
    public function assign(Request $request, Issue $issue)
    {
        $this->authorize('update', $issue);

        $validated = $request->validate([
            'assigned_to' => 'required|exists:users,id',
        ]);

        $issue->update([
            'assigned_to' => $validated['assigned_to'],
            'status' => 'in_progress',
        ]);

        return redirect()->back()
            ->with('success', 'Issue assigned successfully.');
    }

    /**
     * Resolve an issue.
     */
    public function resolve(Issue $issue)
    {
        $this->authorize('update', $issue);

        $issue->update(['status' => 'resolved']);

        return redirect()->back()
            ->with('success', 'Issue marked as resolved.');
    }

    /**
     * Close an issue.
     */
    public function close(Issue $issue)
    {
        $this->authorize('update', $issue);

        $issue->update(['status' => 'closed']);

        return redirect()->back()
            ->with('success', 'Issue closed successfully.');
    }
}
