{{-- Shared form partial for create + edit. Caller provides $template (may be a new instance) and $action ('store' or 'update'). --}}
@php
    $isEdit = isset($template) && $template->exists;
    $name = old('name', $template->name ?? '');
    $subject = old('subject', $template->subject ?? '');
    $body = old('body', $template->body ?? '');
    $type = old('type', $template->type ?? 'general');
    $variablesValue = old('variables', is_array($template->variables ?? null) ? implode(', ', $template->variables) : '');
    $isActive = old('is_active', $isEdit ? $template->is_active : true);

    $types = [
        'general' => 'General',
        'news_alert' => 'News alert',
        'contact_response' => 'Contact response',
        'member_welcome' => 'Member welcome',
        'event_notification' => 'Event notification',
    ];
@endphp

<form action="{{ $isEdit ? route('admin.email-templates.update', $template) : route('admin.email-templates.store') }}" method="POST"
      class="admin-card p-6 space-y-5">
    @csrf
    @if($isEdit) @method('PUT') @endif

    <div class="form-group">
        <label class="form-label" for="name">Template name <span class="text-red-500">*</span></label>
        <input type="text" name="name" id="name" required maxlength="255"
               value="{{ $name }}"
               class="form-input @error('name') form-input-error @enderror"
               placeholder="e.g. member-welcome-2026">
        <p class="form-hint">Lowercase, hyphenated. Used by the EmailService to look up this template.</p>
        @error('name') <p class="form-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</p> @enderror
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div class="form-group">
            <label class="form-label" for="type">Type <span class="text-red-500">*</span></label>
            <select name="type" id="type" required class="form-select">
                @foreach($types as $value => $label)
                    <option value="{{ $value }}" {{ $type === $value ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
            @error('type') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <div class="form-group">
            <label class="form-label" for="is_active">Active</label>
            <label class="flex items-center gap-2 mt-2.5 cursor-pointer">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" id="is_active" value="1"
                       class="w-4 h-4 text-brand-600 border-slate-300 rounded focus:ring-brand-500"
                       {{ $isActive ? 'checked' : '' }}>
                <span class="text-sm text-slate-700">Active templates are usable; inactive ones are kept but not sent.</span>
            </label>
        </div>
    </div>

    <div class="form-group">
        <label class="form-label" for="subject">Subject <span class="text-red-500">*</span></label>
        <input type="text" name="subject" id="subject" required maxlength="255"
               value="{{ $subject }}"
               class="form-input @error('subject') form-input-error @enderror"
               placeholder="e.g. Welcome to IESL WA, @{{name}}!">
        <p class="form-hint">Use <code class="bg-slate-100 px-1 rounded">@{{variable}}</code> placeholders. Listed variables below get substituted at send time.</p>
        @error('subject') <p class="form-error">{{ $message }}</p> @enderror
    </div>

    <div class="form-group">
        <label class="form-label" for="body">HTML body <span class="text-red-500">*</span></label>
        <textarea name="body" id="body" rows="14" required
                  class="form-textarea font-mono text-sm @error('body') form-input-error @enderror"
                  placeholder="<p>Hi @{{name}},</p>&#10;<p>Thanks for joining IESL WA.</p>">{{ $body }}</textarea>
        <p class="form-hint">Plain HTML. Use placeholders like <code class="bg-slate-100 px-1 rounded">@{{name}}</code> and <code class="bg-slate-100 px-1 rounded">@{{event_title}}</code>.</p>
        @error('body') <p class="form-error">{{ $message }}</p> @enderror

        <x-ocr-uploader target="body" label="Auto-fill HTML body from a document or PDF (will be inserted as plain text — edit to add HTML tags)" />
    </div>

    <div class="form-group">
        <label class="form-label form-label-optional" for="variables">Variables</label>
        <input type="text" name="variables" id="variables"
               value="{{ $variablesValue }}"
               class="form-input"
               placeholder="name, email, event_title, event_date">
        <p class="form-hint">Comma-separated list of placeholder names this template expects. Used to show admins what data to pass when sending.</p>
        @error('variables') <p class="form-error">{{ $message }}</p> @enderror
    </div>

    <div class="flex flex-wrap items-center gap-3 pt-3 border-t border-slate-100">
        <button type="submit" class="btn-admin-primary">
            <i class="fas fa-save"></i> {{ $isEdit ? 'Save changes' : 'Create template' }}
        </button>
        <a href="{{ route('admin.email-templates.index') }}" class="btn-admin-secondary">Cancel</a>
    </div>
</form>
