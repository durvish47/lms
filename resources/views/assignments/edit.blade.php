<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-semibold text-slate-900">Edit Assignment</h2>
            <p class="mt-1 text-sm text-slate-500">Update assignment details, groups, and publication status.</p>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('assignments.update', $assignment) }}" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                @method('PATCH')
                @include('assignments._form', ['buttonLabel' => 'Update Assignment'])
            </form>
        </div>
    </div>
</x-app-layout>
