<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2">
            <h2 class="text-2xl font-semibold text-slate-900">Edit Group</h2>
            <p class="text-sm text-slate-500">Update the group details and memberships.</p>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-6xl space-y-4 px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('groups.update', $group) }}" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm space-y-5">
                    <div class="space-y-2">
                        <label for="name" class="text-sm font-medium text-slate-700">Group Name</label>
                        <input id="name" type="text" name="name" value="{{ old('name', $group->name) }}" class="block w-full rounded-xl border border-slate-300 px-4 py-2.5" required>
                    </div>

                    <div class="space-y-2">
                        <label for="description" class="text-sm font-medium text-slate-700">Description</label>
                        <textarea id="description" name="description" rows="4" class="block w-full rounded-xl border border-slate-300 px-4 py-2.5">{{ old('description', $group->description) }}</textarea>
                    </div>

                    <div class="space-y-2">
                        <label for="status" class="text-sm font-medium text-slate-700">Status</label>
                        <select id="status" name="status" class="block w-full rounded-xl border border-slate-300 px-4 py-2.5">
                            <option value="active" @selected(old('status', $group->status) === 'active')>Active</option>
                            <option value="inactive" @selected(old('status', $group->status) === 'inactive')>Inactive</option>
                        </select>
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-slate-900">Trainers</h3>
                    <div class="mt-4 grid gap-3 md:grid-cols-2">
                        @foreach($trainers as $trainer)
                            <label class="flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700">
                                <input type="checkbox" name="trainers[]" value="{{ $trainer->id }}" class="rounded border-slate-300 text-indigo-600" {{ $group->trainers->contains($trainer->id) ? 'checked' : '' }}>
                                {{ $trainer->name }}
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-slate-900">Learners</h3>
                    <div class="mt-4 grid gap-3 md:grid-cols-2">
                        @foreach($learners as $learner)
                            <label class="flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700">
                                <input type="checkbox" name="learners[]" value="{{ $learner->id }}" class="rounded border-slate-300 text-indigo-600" {{ $group->learners->contains($learner->id) ? 'checked' : '' }}>
                                {{ $learner->name }}
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <a href="{{ route('groups.show', $group) }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Cancel</a>
                    <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">Update Group</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
