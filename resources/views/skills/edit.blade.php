<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2">
            <h2 class="text-2xl font-semibold text-slate-900">Edit Skill</h2>
            <p class="text-sm text-slate-500">
                Update the skill details without changing its ownership.
            </p>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-3xl space-y-4 px-4 sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900">
                    <p class="font-semibold">Please fix the following:</p>
                    <ul class="mt-2 list-disc space-y-1 pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="mb-6 rounded-xl bg-slate-50 px-4 py-3 text-sm text-slate-600">
                    <span class="font-medium text-slate-900">Organization:</span>
                    {{ $skill->organization?->name ?? 'Global skill' }}
                </div>

                <form method="POST" action="{{ route('skills.update', $skill) }}" class="space-y-5">
                    @csrf
                    @method('PATCH')

                    <div class="space-y-2">
                        <label for="name" class="text-sm font-medium text-slate-700">Name</label>

                        <input
                            id="name"
                            type="text"
                            name="name"
                            value="{{ old('name', $skill->name) }}"
                            class="block w-full rounded-xl border border-slate-300 px-4 py-2.5 text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20">
                    </div>

                    <div class="space-y-2">
                        <label for="description" class="text-sm font-medium text-slate-700">Description</label>

                        <textarea
                            id="description"
                            name="description"
                            rows="5"
                            class="block w-full rounded-xl border border-slate-300 px-4 py-2.5 text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20">{{ old('description', $skill->description) }}</textarea>
                    </div>

                    <div class="flex items-center gap-3">
                        <a
                            href="{{ route('skills.index') }}"
                            class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:border-slate-400 hover:bg-slate-50">
                            Cancel
                        </a>

                        <button
                            type="submit"
                            class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">
                            Update Skill
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
