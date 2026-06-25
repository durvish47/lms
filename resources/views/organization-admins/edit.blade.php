<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2">
            <h2 class="text-2xl font-semibold text-slate-900">Edit Organization Admin</h2>
            <p class="text-sm text-slate-500">Update the admin account and ownership scope.</p>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-4xl space-y-4 px-4 sm:px-6 lg:px-8">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <form method="POST" action="{{ route('organization-admins.update', $admin) }}" class="space-y-5">
                    @csrf
                    @method('PATCH')

                    <div class="space-y-2">
                        <label for="name" class="text-sm font-medium text-slate-700">Name</label>
                        <input id="name" type="text" name="name" value="{{ old('name', $admin->name) }}" class="block w-full rounded-xl border border-slate-300 px-4 py-2.5" required>
                    </div>

                    <div class="space-y-2">
                        <label for="email" class="text-sm font-medium text-slate-700">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email', $admin->email) }}" class="block w-full rounded-xl border border-slate-300 px-4 py-2.5" required>
                    </div>

                    <div class="space-y-2">
                        <label for="organization_id" class="text-sm font-medium text-slate-700">Organization</label>
                        <select id="organization_id" name="organization_id" class="block w-full rounded-xl border border-slate-300 px-4 py-2.5" required>
                            @foreach($organizations as $organization)
                                <option value="{{ $organization->id }}" @selected(old('organization_id', $admin->organization_id) == $organization->id)>{{ $organization->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="space-y-2">
                        <label for="password" class="text-sm font-medium text-slate-700">New Password</label>
                        <input id="password" type="password" name="password" class="block w-full rounded-xl border border-slate-300 px-4 py-2.5" placeholder="Leave blank to keep current password">
                    </div>

                    <div class="flex items-center gap-3">
                        <a href="{{ route('organization-admins.show', $admin) }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Cancel</a>
                        <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">Update Admin</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
