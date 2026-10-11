<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2">
            <h2 class="page-title">Edit Skill</h2>
            <p class="page-subtitle">Update the skill without changing its ownership.</p>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <div class="page-card">
                <div class="mb-5 rounded-xl bg-slate-50 px-4 py-3 text-sm text-slate-600">
                    <span class="font-medium text-slate-900">Organization:</span>
                    {{ $skill->organization?->name ?? 'Global skill' }}
                </div>

                <form method="POST" action="{{ route('skills.update', $skill) }}" class="space-y-5">
                    @csrf
                    @method('PATCH')

                    <div class="space-y-2">
                        <label for="name">Name</label>
                        <input id="name" type="text" name="name" value="{{ old('name', $skill->name) }}">
                    </div>

                    <div class="space-y-2">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" rows="5">{{ old('description', $skill->description) }}</textarea>
                    </div>

                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('skills.index') }}" class="btn-secondary">Cancel</a>
                        <button type="submit" class="btn-primary">Update Skill</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
