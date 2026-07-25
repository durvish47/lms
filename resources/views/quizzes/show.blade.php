<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-2xl font-semibold text-slate-900">{{ $quiz->title }}</h2>
                <p class="mt-1 text-sm text-slate-500">Quiz overview and publication controls.</p>
            </div>

            <div class="flex flex-wrap gap-2">
                <a href="{{ route('quizzes.edit', $quiz) }}" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">Edit</a>
                <a href="{{ route('quizzes.questions.edit', $quiz) }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Manage Questions</a>
                <a href="{{ route('quizzes.index') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Back</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-5xl space-y-6 px-4 sm:px-6 lg:px-8">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <dl class="grid gap-6 md:grid-cols-2">
                    <div>
                        <dt class="text-sm font-medium text-slate-500">Topic</dt>
                        <dd class="mt-1 text-base font-semibold text-slate-900">{{ $quiz->topic?->title ?? 'Not linked' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-slate-500">Chapter</dt>
                        <dd class="mt-1 text-base font-semibold text-slate-900">{{ $quiz->chapter?->title ?? 'Not linked' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-slate-500">Status</dt>
                        <dd class="mt-1">
                            <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $quiz->is_published ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                {{ $quiz->is_published ? 'Published' : 'Draft' }}
                            </span>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-slate-500">Attempts</dt>
                        <dd class="mt-1 text-base font-semibold text-slate-900">{{ $quiz->max_attempts }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-slate-500">Time Limit</dt>
                        <dd class="mt-1 text-base font-semibold text-slate-900">{{ $quiz->time_limit_minutes }} minutes</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-slate-500">Passing Percentage</dt>
                        <dd class="mt-1 text-base font-semibold text-slate-900">{{ $quiz->passing_percentage }}%</dd>
                    </div>
                </dl>

                <p class="mt-6 text-sm leading-6 text-slate-600">{{ $quiz->description ?: 'No description available.' }}</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <form method="POST" action="{{ route('quizzes.publish', $quiz) }}" onsubmit="return confirm('Change this quiz publication status?');">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="inline-flex items-center justify-center rounded-xl {{ $quiz->is_published ? 'border border-amber-300 bg-amber-50 text-amber-800' : 'bg-emerald-600 text-white' }} px-4 py-2.5 text-sm font-semibold shadow-sm transition {{ $quiz->is_published ? 'hover:bg-amber-100' : 'hover:bg-emerald-500' }}">
                        {{ $quiz->is_published ? 'Unpublish Quiz' : 'Publish Quiz' }}
                    </button>
                </form>
            </div>

            <div class="grid gap-6 md:grid-cols-2">
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm md:col-span-2">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h3 class="text-lg font-semibold text-slate-900">Questions</h3>
                            <p class="mt-1 text-sm text-slate-500">Ordered as they appear in the quiz.</p>
                        </div>
                        <a href="{{ route('quizzes.questions.edit', $quiz) }}" class="inline-flex items-center justify-center rounded-xl border border-indigo-300 bg-indigo-50 px-4 py-2.5 text-sm font-semibold text-indigo-700 transition hover:bg-indigo-100">Manage Order</a>
                    </div>

                    <div class="mt-4 space-y-3">
                        @forelse($quiz->questions as $question)
                            <div class="flex items-center justify-between gap-4 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                                <div>
                                    <p class="text-sm font-semibold text-slate-900">{{ \Illuminate\Support\Str::limit($question->question_text, 90) }}</p>
                                    <p class="mt-1 text-xs text-slate-500">{{ $question->question_code }}</p>
                                </div>
                                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">#{{ $question->pivot->sort_order }}</span>
                            </div>
                        @empty
                            <p class="text-sm text-slate-500">No questions linked.</p>
                        @endforelse
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm md:col-span-2">
                    <h3 class="text-lg font-semibold text-slate-900">Attempts</h3>
                    <div class="mt-4 space-y-3">
                        @forelse($quiz->attempts as $attempt)
                            <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700">
                                Attempt {{ $attempt->attempt_number }} - {{ $attempt->score_percentage }}%
                            </div>
                        @empty
                            <p class="text-sm text-slate-500">No attempts yet.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
