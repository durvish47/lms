<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2">
            <h2 class="text-2xl font-semibold text-slate-900">Edit Enrollment</h2>
            <p class="text-sm text-slate-500">Update the enrollment lifecycle status.</p>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-4xl space-y-4 px-4 sm:px-6 lg:px-8">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <form method="POST" action="{{ route('enrollments.update', $enrollment) }}" class="space-y-5">
                    @csrf
                    @method('PATCH')

                    <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5 text-sm text-slate-700">
                        <p><span class="font-semibold">Learner:</span> {{ $enrollment->user?->name }}</p>
                        <p class="mt-2"><span class="font-semibold">Topic:</span> {{ $enrollment->topic?->title }}</p>
                    </div>

                    <div class="space-y-2">
                        <label for="status" class="text-sm font-medium text-slate-700">Status</label>
                        <select id="status" name="status" class="block w-full rounded-xl border border-slate-300 px-4 py-2.5" required>
                            @foreach(['active' => 'Active', 'completed' => 'Completed', 'dropped' => 'Dropped', 'expired' => 'Expired'] as $value => $label)
                                <option value="{{ $value }}" @selected(old('status', $enrollment->status) === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex items-center gap-3">
                        <a href="{{ route('enrollments.show', $enrollment) }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Cancel</a>
                        <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">Update Enrollment</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
