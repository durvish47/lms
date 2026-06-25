<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-2xl font-semibold text-slate-900">Question {{ $question->question_code }}</h2>
                <p class="mt-1 text-sm text-slate-500">Read-only question details with edit and status controls.</p>
            </div>

            <div class="flex flex-wrap gap-2">
                <a href="{{ route('questions.edit', $question) }}" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">Edit</a>
                <a href="{{ route('questions.index') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Back</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-5xl space-y-6 px-4 sm:px-6 lg:px-8">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <dl class="grid gap-6 md:grid-cols-2">
                    <div>
                        <dt class="text-sm font-medium text-slate-500">Type</dt>
                        <dd class="mt-1 text-base font-semibold text-slate-900">{{ strtoupper($question->question_type) }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-slate-500">Marks</dt>
                        <dd class="mt-1 text-base font-semibold text-slate-900">{{ $question->marks }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-slate-500">Difficulty</dt>
                        <dd class="mt-1 text-base font-semibold text-slate-900">{{ $question->difficulty_level }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-slate-500">Status</dt>
                        <dd class="mt-1">
                            <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $question->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                {{ $question->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </dd>
                    </div>
                </dl>

                <div class="mt-6 space-y-4">
                    <div>
                        <p class="text-sm font-semibold text-slate-700">Question</p>
                        <p class="mt-2 whitespace-pre-wrap text-sm leading-6 text-slate-600">{{ $question->question_text }}</p>
                    </div>

                    @if($question->correct_answer_text)
                        <div>
                            <p class="text-sm font-semibold text-slate-700">Correct Answer</p>
                            <p class="mt-2 whitespace-pre-wrap text-sm leading-6 text-slate-600">{{ $question->correct_answer_text }}</p>
                        </div>
                    @endif

                    @if($question->explanation)
                        <div>
                            <p class="text-sm font-semibold text-slate-700">Explanation</p>
                            <p class="mt-2 whitespace-pre-wrap text-sm leading-6 text-slate-600">{{ $question->explanation }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="grid gap-6 md:grid-cols-2">
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-slate-900">Skills</h3>
                    <div class="mt-4 flex flex-wrap gap-2">
                        @forelse($question->skills as $skill)
                            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">{{ $skill->name }}</span>
                        @empty
                            <p class="text-sm text-slate-500">No skills linked.</p>
                        @endforelse
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-slate-900">Options</h3>
                    <div class="mt-4 space-y-3">
                        @forelse($question->options as $option)
                            <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700">
                                {{ $option->option_text }}
                                @if($option->is_correct)
                                    <span class="ml-2 rounded-full bg-emerald-100 px-2 py-0.5 text-[11px] font-semibold text-emerald-700">Correct</span>
                                @endif
                            </div>
                        @empty
                            <p class="text-sm text-slate-500">No options stored.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <form method="POST" action="{{ route('questions.status', $question) }}" onsubmit="return confirm('Change this question status?');">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="inline-flex items-center justify-center rounded-xl {{ $question->is_active ? 'border border-amber-300 bg-amber-50 text-amber-800' : 'bg-emerald-600 text-white' }} px-4 py-2.5 text-sm font-semibold shadow-sm transition {{ $question->is_active ? 'hover:bg-amber-100' : 'hover:bg-emerald-500' }}">
                        {{ $question->is_active ? 'Deactivate Question' : 'Activate Question' }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
