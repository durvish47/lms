@csrf

<div class="grid gap-6 lg:grid-cols-2">
    <div>
        <label class="block text-sm font-medium text-slate-700">Title</label>
        <input type="text" name="title" value="{{ old('title', $assignment->title) }}" class="mt-1 w-full rounded-xl border-slate-300" required>
        @error('title')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700">Topic</label>
        <select name="topic_id" class="mt-1 w-full rounded-xl border-slate-300" required>
            <option value="">Select topic</option>
            @foreach($topics as $topic)
                <option value="{{ $topic->id }}" @selected(old('topic_id', $assignment->topic_id) == $topic->id)>{{ $topic->title }}</option>
            @endforeach
        </select>
        @error('topic_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700">Due Date</label>
        <input type="datetime-local" name="due_date" value="{{ old('due_date', optional($assignment->due_date)->format('Y-m-d\TH:i')) }}" class="mt-1 w-full rounded-xl border-slate-300">
        @error('due_date')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700">Maximum Marks</label>
        <input type="number" step="0.01" min="1" name="max_marks" value="{{ old('max_marks', $assignment->max_marks ?: 100) }}" class="mt-1 w-full rounded-xl border-slate-300" required>
        @error('max_marks')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700">Status</label>
        <select name="status" class="mt-1 w-full rounded-xl border-slate-300" required>
            <option value="draft" @selected(old('status', $assignment->status ?: 'draft') === 'draft')>Draft</option>
            <option value="published" @selected(old('status', $assignment->status ?: 'draft') === 'published')>Published</option>
        </select>
        @error('status')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    <div class="flex items-center gap-3 pt-7">
        <input type="checkbox" name="allow_resubmission_until_reviewed" value="1" class="rounded border-slate-300 text-indigo-600" @checked(old('allow_resubmission_until_reviewed', $assignment->allow_resubmission_until_reviewed ?? true))>
        <label class="text-sm font-medium text-slate-700">Allow resubmission until reviewed</label>
    </div>
</div>

<div class="mt-6">
    <label class="block text-sm font-medium text-slate-700">Description</label>
    <textarea name="description" rows="7" class="mt-1 w-full rounded-xl border-slate-300">{{ old('description', $assignment->description) }}</textarea>
    @error('description')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
</div>

<div class="mt-6">
    <label class="block text-sm font-medium text-slate-700">Groups</label>
    <div class="mt-3 grid gap-3 md:grid-cols-2 xl:grid-cols-3">
        @forelse($groups as $group)
            <label class="flex items-start gap-3 rounded-2xl border border-slate-200 bg-slate-50 p-4">
                <input type="checkbox" name="group_ids[]" value="{{ $group->id }}" class="mt-1 rounded border-slate-300 text-indigo-600" @checked(collect(old('group_ids', $selectedGroups ?? []))->contains($group->id))>
                <span>
                    <span class="block font-semibold text-slate-900">{{ $group->name }}</span>
                    <span class="block text-sm text-slate-500">{{ $group->organization?->name ?? 'Organization' }}</span>
                </span>
            </label>
        @empty
            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 text-sm text-slate-500">No groups available.</div>
        @endforelse
    </div>
    @error('group_ids')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
</div>

<div class="mt-8 flex flex-wrap gap-3">
    <a href="{{ route('assignments.index') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Cancel</a>
    <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">{{ $buttonLabel }}</button>
</div>
