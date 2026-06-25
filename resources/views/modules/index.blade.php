<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-2xl font-semibold text-slate-900">Modules</h2>
                <p class="mt-1 text-sm text-slate-500">Manage learning modules and their publication state.</p>
            </div>

            <a href="{{ route('modules.create') }}" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">Create Module</a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-7xl space-y-4 px-4 sm:px-6 lg:px-8">
            <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                @forelse($modules as $module)
                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <p class="text-sm text-slate-500">{{ $module->chapter?->topic?->title }}</p>
                                <h3 class="mt-1 text-lg font-semibold text-slate-900">{{ $module->title }}</h3>
                            </div>
                            <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $module->is_published ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                {{ $module->is_published ? 'Published' : 'Draft' }}
                            </span>
                        </div>

                        <p class="mt-2 text-sm text-slate-500">{{ $module->chapter?->title }}</p>
                        <p class="mt-4 text-sm leading-6 text-slate-600">{{ \Illuminate\Support\Str::limit($module->content, 120) ?: 'No content available.' }}</p>

                        <div class="mt-4 text-sm text-slate-600">
                            Sort Order: <span class="font-semibold text-slate-900">{{ $module->sort_order }}</span>
                        </div>

                        <div class="mt-6 flex flex-wrap gap-2">
                            <a href="{{ route('modules.show', $module) }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">View</a>
                            <a href="{{ route('modules.edit', $module) }}" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-3 py-2 text-sm font-semibold text-white transition hover:bg-indigo-500">Edit</a>
                            <a href="{{ route('modules.learn', $module) }}" class="inline-flex items-center justify-center rounded-xl border border-indigo-300 bg-indigo-50 px-3 py-2 text-sm font-semibold text-indigo-700 transition hover:bg-indigo-100">Open</a>
                            <form method="POST" action="{{ route('modules.publish', $module) }}" onsubmit="return confirm('Change this module publication status?');">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="inline-flex items-center justify-center rounded-xl {{ $module->is_published ? 'border border-amber-300 bg-amber-50 text-amber-800' : 'bg-emerald-600 text-white' }} px-3 py-2 text-sm font-semibold shadow-sm transition {{ $module->is_published ? 'hover:bg-amber-100' : 'hover:bg-emerald-500' }}">
                                    {{ $module->is_published ? 'Unpublish' : 'Publish' }}
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="rounded-2xl border border-slate-200 bg-white p-16 text-center shadow-sm md:col-span-2 xl:col-span-3">
                        <p class="text-base font-medium text-slate-900">No modules found.</p>
                    </div>
                @endforelse
            </div>

            @if($modules->hasPages())
                <div class="mt-8">
                    {{ $modules->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
