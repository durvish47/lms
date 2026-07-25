<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2">
            <h2 class="page-title">Create Learner</h2>
            <p class="page-subtitle">
                Add a learner account and assign it to an organization, or create an independent learner if you are a super admin.
            </p>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('learners.store') }}" class="page-card space-y-5">
                @csrf

                <div class="grid gap-5 md:grid-cols-2">
                    <div class="space-y-2">
                        <label for="name">Name</label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required>
                    </div>

                    <div class="space-y-2">
                        <label for="email">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required>
                    </div>
                </div>

                <div class="grid gap-5 md:grid-cols-2">
                    <div class="space-y-2">
                        <label for="password">Password</label>
                        <input id="password" type="password" name="password" required>
                    </div>

                    <div class="space-y-2">
                        <label for="organization_id">Organization</label>
                        <select id="organization_id" name="organization_id" {{ auth()->user()->isSuperAdmin() ? '' : 'required' }}>
                            @if(auth()->user()->isSuperAdmin())
                                <option value="">Independent learner</option>
                            @endif

                            @foreach($organizations as $organization)
                                <option value="{{ $organization->id }}" @selected(old('organization_id') == $organization->id)>{{ $organization->name }}</option>
                            @endforeach
                        </select>
                        @if(auth()->user()->isSuperAdmin())
                            <p class="text-sm text-slate-500">Leave this blank to create a learner without an organization.</p>
                        @endif
                    </div>
                </div>

                <div class="flex flex-wrap gap-3 pt-2">
                    <a href="{{ route('learners.index') }}" class="btn-secondary">Cancel</a>
                    <button type="submit" class="btn-primary">Create Learner</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
