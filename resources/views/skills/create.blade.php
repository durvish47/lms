<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2">
            <h2 class="page-title">Create Skill</h2>
            <p class="page-subtitle">Add a new skill to the library.</p>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('skills.store') }}" class="page-card space-y-5">
                @csrf

                <div class="space-y-2">
                    <label for="name">Name</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}">
                </div>

                <div class="space-y-2">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="5">{{ old('description') }}</textarea>
                </div>

                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('skills.index') }}" class="btn-secondary">Cancel</a>
                    <button type="submit" class="btn-primary">Save Skill</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
