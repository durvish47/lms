<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2">
            <h2 class="text-2xl font-semibold text-slate-900">Edit Organization</h2>
            <p class="text-sm text-slate-500">Update ownership-safe organization details.</p>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-4xl space-y-4 px-4 sm:px-6 lg:px-8">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <form method="POST" action="{{ route('organizations.update', $organization) }}" class="space-y-5">
                    @csrf
                    @method('PATCH')

                    <div class="space-y-2">
                        <label for="name" class="text-sm font-medium text-slate-700">Name</label>
                        <input id="name" type="text" name="name" value="{{ old('name', $organization->name) }}" class="block w-full rounded-xl border border-slate-300 px-4 py-2.5" required>
                    </div>

                    <div class="space-y-2">
                        <label for="slug" class="text-sm font-medium text-slate-700">Slug</label>
                        <input id="slug" type="text" name="slug" value="{{ old('slug', $organization->slug) }}" class="block w-full rounded-xl border border-slate-300 px-4 py-2.5" required>
                    </div>

                    <div class="grid gap-5 md:grid-cols-2">
                        <div class="space-y-2">
                            <label for="email" class="text-sm font-medium text-slate-700">Email</label>
                            <input id="email" type="email" name="email" value="{{ old('email', $organization->email) }}" class="block w-full rounded-xl border border-slate-300 px-4 py-2.5">
                        </div>

                        <div class="space-y-2">
                            <label for="phone" class="text-sm font-medium text-slate-700">Phone</label>
                            <input id="phone" type="text" name="phone" value="{{ old('phone', $organization->phone) }}" class="block w-full rounded-xl border border-slate-300 px-4 py-2.5">
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label for="status" class="text-sm font-medium text-slate-700">Status</label>
                        <select id="status" name="status" class="block w-full rounded-xl border border-slate-300 px-4 py-2.5" required>
                            <option value="active" @selected(old('status', $organization->status) === 'active')>Active</option>
                            <option value="inactive" @selected(old('status', $organization->status) === 'inactive')>Inactive</option>
                        </select>
                    </div>

                    <div class="flex items-center gap-3">
                        <a href="{{ route('organizations.show', $organization) }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Cancel</a>
                        <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">Update Organization</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
