<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2">
            <h2 class="page-title">Create Organization</h2>
            <p class="page-subtitle">Add a new tenant organization and contact details.</p>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('organizations.store') }}" class="page-card space-y-5">
                @csrf

                <div class="grid gap-5 md:grid-cols-2">
                    <div class="space-y-2">
                        <label for="name">Name</label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required>
                    </div>

                    <div class="space-y-2">
                        <label for="slug">Slug</label>
                        <input id="slug" type="text" name="slug" value="{{ old('slug') }}" required>
                    </div>
                </div>

                <div class="grid gap-5 md:grid-cols-2">
                    <div class="space-y-2">
                        <label for="email">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}">
                    </div>

                    <div class="space-y-2">
                        <label for="phone">Phone</label>
                        <input id="phone" type="text" name="phone" value="{{ old('phone') }}">
                    </div>
                </div>

                <div class="flex flex-wrap gap-3 pt-2">
                    <a href="{{ route('organizations.index') }}" class="btn-secondary">Cancel</a>
                    <button type="submit" class="btn-primary">Save Organization</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
