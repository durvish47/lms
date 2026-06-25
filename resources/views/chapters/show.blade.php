<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-2xl font-semibold text-slate-900">{{ $chapter->title }}</h2>
                <p class="mt-1 text-sm text-slate-500">Chapter details and content status.</p>
            </div>

            <div class="flex flex-wrap gap-2">
                <a href="{{ route('chapters.edit', $chapter) }}" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">Edit</a>
                <a href="{{ route('chapters.index') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Back</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-5xl space-y-6 px-4 sm:px-6 lg:px-8">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <dl class="grid gap-6 md:grid-cols-2">
                    <div>
                        <dt class="text-sm font-medium text-slate-500">Topic</dt>
                        <dd class="mt-1 text-base font-semibold text-slate-900">{{ $chapter->topic?->title }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-slate-500">Sort Order</dt>
                        <dd class="mt-1 text-base font-semibold text-slate-900">{{ $chapter->sort_order }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-slate-500">Status</dt>
                        <dd class="mt-1">
                            <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $chapter->is_published ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                {{ $chapter->is_published ? 'Published' : 'Draft' }}
                            </span>
                        </dd>
                    </div>
                </dl>

                <p class="mt-6 text-sm leading-6 text-slate-600">{{ $chapter->description ?: 'No description available.' }}</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <form method="POST" action="{{ route('chapters.publish', $chapter) }}" onsubmit="return confirm('Change this chapter publication status?');">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="inline-flex items-center justify-center rounded-xl {{ $chapter->is_published ? 'border border-amber-300 bg-amber-50 text-amber-800' : 'bg-emerald-600 text-white' }} px-4 py-2.5 text-sm font-semibold shadow-sm transition {{ $chapter->is_published ? 'hover:bg-amber-100' : 'hover:bg-emerald-500' }}">
                        {{ $chapter->is_published ? 'Unpublish Chapter' : 'Publish Chapter' }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
