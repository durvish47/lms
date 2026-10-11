<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-semibold text-slate-900">Create Assignment</h2>
            <p class="mt-1 text-sm text-slate-500">Publish or save as draft, then assign to one or more groups.</p>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('assignments.store') }}" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                @include('assignments._form', ['buttonLabel' => 'Create Assignment'])
            </form>
        </div>
    </div>
</x-app-layout>
