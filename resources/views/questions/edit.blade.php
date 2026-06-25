<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2">
            <h2 class="text-2xl font-semibold text-slate-900">Edit Question</h2>
            <p class="text-sm text-slate-500">Update the question, skills, and answer options.</p>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-5xl space-y-4 px-4 sm:px-6 lg:px-8">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <form method="POST" action="{{ route('questions.update', $question) }}" class="space-y-6">
                    @csrf
                    @method('PATCH')

                    <div class="grid gap-5 md:grid-cols-2">
                        <div class="space-y-2">
                            <label for="question_type" class="text-sm font-medium text-slate-700">Question Type</label>
                            <select id="question_type" name="question_type" class="block w-full rounded-xl border border-slate-300 px-4 py-2.5" required>
                                @foreach(['mcq' => 'MCQ', 'true_false' => 'True / False', 'fill_blank' => 'Fill in the Blank', 'multi_select' => 'Multi Select'] as $value => $label)
                                    <option value="{{ $value }}" @selected(old('question_type', $question->question_type) === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="space-y-2">
                            <label for="marks" class="text-sm font-medium text-slate-700">Marks</label>
                            <input id="marks" type="number" name="marks" min="1" value="{{ old('marks', $question->marks) }}" class="block w-full rounded-xl border border-slate-300 px-4 py-2.5" required>
                        </div>

                        <div class="space-y-2">
                            <label for="difficulty_level" class="text-sm font-medium text-slate-700">Difficulty</label>
                            <select id="difficulty_level" name="difficulty_level" class="block w-full rounded-xl border border-slate-300 px-4 py-2.5" required>
                                <option value="1" @selected(old('difficulty_level', $question->difficulty_level) == 1)>Easy</option>
                                <option value="2" @selected(old('difficulty_level', $question->difficulty_level) == 2)>Medium</option>
                                <option value="3" @selected(old('difficulty_level', $question->difficulty_level) == 3)>Hard</option>
                            </select>
                        </div>

                        <div class="space-y-2">
                            <label class="text-sm font-medium text-slate-700">Question Code</label>
                            <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm font-semibold text-slate-900">{{ $question->question_code }}</div>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label for="question_text" class="text-sm font-medium text-slate-700">Question Text</label>
                        <textarea id="question_text" name="question_text" rows="5" class="block w-full rounded-xl border border-slate-300 px-4 py-2.5" required>{{ old('question_text', $question->question_text) }}</textarea>
                    </div>

                    <div class="space-y-2">
                        <label for="correct_answer_text" class="text-sm font-medium text-slate-700">Correct Answer</label>
                        <input id="correct_answer_text" type="text" name="correct_answer_text" value="{{ old('correct_answer_text', $question->correct_answer_text) }}" class="block w-full rounded-xl border border-slate-300 px-4 py-2.5">
                    </div>

                    <div class="space-y-2">
                        <label for="explanation" class="text-sm font-medium text-slate-700">Explanation</label>
                        <textarea id="explanation" name="explanation" rows="4" class="block w-full rounded-xl border border-slate-300 px-4 py-2.5">{{ old('explanation', $question->explanation) }}</textarea>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                        <p class="text-sm font-semibold text-slate-700">Skills</p>
                        <div class="mt-4 grid gap-3 md:grid-cols-2">
                            @foreach($skills as $skill)
                                <label class="flex items-center gap-3 rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-700">
                                    <input type="checkbox" name="skills[]" value="{{ $skill->id }}" class="rounded border-slate-300 text-indigo-600" @checked(in_array($skill->id, old('skills', $question->skills->pluck('id')->all())))>
                                    {{ $skill->name }}
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div id="fill_blank_section" class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                        <label for="correct_answer_text_fill" class="text-sm font-medium text-slate-700">Correct Answer</label>
                        <p class="mt-2 text-xs text-slate-500">For fill in the blank questions, this value is used as the exact answer.</p>
                    </div>

                    <div id="options_section" class="rounded-2xl border border-slate-200 bg-white p-5">
                        <div class="flex items-center justify-between gap-4">
                            <h3 class="text-lg font-semibold text-slate-900">Options</h3>
                            <span class="text-xs font-semibold uppercase tracking-wide text-slate-500">Keep existing options aligned by row</span>
                        </div>

                        <div class="mt-4 space-y-3">
                            @php
                                $optionCount = max(4, $question->options->count());
                            @endphp
                            @for($i = 0; $i < $optionCount; $i++)
                                @php
                                    $option = $question->options[$i] ?? null;
                                    $optionValue = old("options.$i", $option?->option_text);
                                    $optionId = old("option_ids.$i", $option?->id);
                                    $isCorrect = in_array((string) ($option?->id ?? ''), array_map('strval', $question->options->where('is_correct', true)->pluck('id')->all()), true);
                                @endphp
                                <div class="grid gap-3 md:grid-cols-[1fr_auto]">
                                    <input type="hidden" name="option_ids[]" value="{{ $optionId }}">
                                    <input type="text" name="options[]" value="{{ $optionValue }}" placeholder="Option {{ $i + 1 }}" class="block w-full rounded-xl border border-slate-300 px-4 py-2.5">
                                    <label class="flex items-center gap-2 rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-700">
                                        <input type="checkbox" name="correct_options[]" value="{{ $option?->id ?? $i }}" class="rounded border-slate-300 text-indigo-600" @checked($isCorrect)>
                                        Correct
                                    </label>
                                </div>
                            @endfor
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <a href="{{ route('questions.show', $question) }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Cancel</a>
                        <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">Update Question</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        const questionType = document.getElementById('question_type');
        const fillBlankSection = document.getElementById('fill_blank_section');
        const optionsSection = document.getElementById('options_section');

        function updateQuestionType() {
            const isFillBlank = questionType.value === 'fill_blank';
            fillBlankSection.classList.toggle('hidden', !isFillBlank);
            optionsSection.classList.toggle('hidden', isFillBlank);
        }

        questionType.addEventListener('change', updateQuestionType);
        updateQuestionType();
    </script>
</x-app-layout>
