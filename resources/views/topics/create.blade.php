<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2">
            <h2 class="page-title">Create Topic</h2>
            <p class="page-subtitle">Create a new learning topic or course.</p>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('topics.store') }}" class="page-card space-y-5">
                @csrf

                <div class="space-y-2">
                    <label for="title">Topic Title</label>
                    <input id="title" type="text" name="title" value="{{ old('title') }}" placeholder="Example: Spoken English Basics" required>
                </div>

                <div class="space-y-2">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="5" placeholder="Describe this topic...">{{ old('description') }}</textarea>
                </div>

                @if(auth()->user()->isSuperAdmin())
                    <div class="space-y-2">
                        <label for="organization_id">Organization</label>
                        <select id="organization_id" name="organization_id">
                            <option value="">Independent Topic</option>
                            @foreach($organizations as $organization)
                                <option value="{{ $organization->id }}" @selected(old('organization_id') == $organization->id)>{{ $organization->name }}</option>
                            @endforeach
                        </select>
                    </div>
                @else
                    <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 text-sm text-slate-600">
                        This topic will be created inside your organization automatically.
                    </div>
                @endif

                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                    <label class="flex items-start gap-3 cursor-pointer">
                        <input type="checkbox" name="allow_self_enrollment" value="1" class="mt-1 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500" @checked(old('allow_self_enrollment'))>
                        <span>
                            <span class="block font-semibold text-slate-900">Allow Self Enrollment</span>
                            <span class="block text-sm text-slate-500">Learners can discover and enroll in this topic themselves.</span>
                        </span>
                    </label>
                </div>

                <div class="flex flex-wrap justify-end gap-3">
                    <a href="{{ route('topics.index') }}" class="btn-secondary">Cancel</a>
                    <button type="submit" class="btn-primary">Save Topic</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
