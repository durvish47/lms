<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2">
            <h2 class="page-title">Course Catalog</h2>
            <p class="page-subtitle">Browse published courses in your organization.</p>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                @forelse($topics as $topic)
                    @php($isEnrolled = $topic->enrollments->isNotEmpty())
                    <div class="page-card flex h-full flex-col justify-between">
                        <div>
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <p class="text-sm text-slate-500">{{ $topic->organization?->name ?? 'Organization' }}</p>
                                    <h3 class="mt-1 text-lg font-semibold text-slate-900">{{ $topic->title }}</h3>
                                </div>
                                <span class="{{ $isEnrolled ? 'badge-success' : 'badge-warning' }}">{{ $isEnrolled ? 'Enrolled' : 'Available' }}</span>
                            </div>

                            <p class="mt-4 text-sm leading-6 text-slate-600">{{ $topic->description ?: 'No description available.' }}</p>

                            <div class="mt-5 text-sm text-slate-600">
                                Modules: <span class="font-semibold text-slate-900">{{ $topic->chapters->sum(fn ($chapter) => $chapter->modules->count()) }}</span>
                            </div>
                        </div>

                        <div class="mt-6 flex flex-col gap-3">
                            @if($isEnrolled)
                                <a href="{{ route('topics.learn', $topic) }}" class="btn-primary w-full">Open Course</a>
                            @else
                                <form method="POST" action="{{ route('courses.enroll', $topic) }}">
                                    @csrf
                                    <button type="submit" class="btn-primary w-full">Enroll in Course</button>
                                </form>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="page-card py-16 text-center md:col-span-2 xl:col-span-3">
                        <p class="text-base font-medium text-slate-900">No courses found.</p>
                    </div>
                @endforelse
            </div>

            @if($topics->hasPages())
                <div class="mt-8">
                    {{ $topics->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
