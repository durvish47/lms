<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2">
            <h2 class="page-title">Create Group</h2>
            <p class="page-subtitle">Create a group and assign trainers and learners.</p>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('groups.store') }}" class="space-y-6">
                @csrf

                <div class="page-card space-y-5">
                    <div class="space-y-2">
                        <label for="name">Group Name</label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required>
                    </div>

                    <div class="space-y-2">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" rows="4">{{ old('description') }}</textarea>
                    </div>
                </div>

                <div class="page-card space-y-5">
                    <h3 class="text-lg font-semibold text-slate-900">Assign Trainers</h3>
                    <div class="grid gap-4 md:grid-cols-2">
                        @forelse($trainers as $trainer)
                            <label class="flex items-start gap-3 rounded-2xl border border-slate-200 bg-slate-50 p-4">
                                <input type="checkbox" name="trainers[]" value="{{ $trainer->id }}" class="mt-1 rounded border-slate-300 text-indigo-600">
                                <span class="text-sm font-medium text-slate-900">{{ $trainer->name }}</span>
                            </label>
                        @empty
                            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 text-sm text-slate-500 md:col-span-2">No trainers available.</div>
                        @endforelse
                    </div>
                </div>

                <div class="page-card space-y-5">
                    <h3 class="text-lg font-semibold text-slate-900">Assign Learners</h3>
                    <div class="grid gap-4 md:grid-cols-2">
                        @forelse($learners as $learner)
                            <label class="flex items-start gap-3 rounded-2xl border border-slate-200 bg-slate-50 p-4">
                                <input type="checkbox" name="learners[]" value="{{ $learner->id }}" class="mt-1 rounded border-slate-300 text-indigo-600">
                                <span class="text-sm font-medium text-slate-900">{{ $learner->name }}</span>
                            </label>
                        @empty
                            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 text-sm text-slate-500 md:col-span-2">No learners available.</div>
                        @endforelse
                    </div>
                </div>

                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('groups.index') }}" class="btn-secondary">Cancel</a>
                    <button type="submit" class="btn-primary">Save Group</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
