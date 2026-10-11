<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2">
            <h2 class="page-title">Create Question</h2>
            <p class="page-subtitle">Add a new question to the question bank.</p>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('questions.store') }}" class="page-card space-y-5">
                @csrf

                <div class="space-y-2">
                    <label for="question_text">Question Text</label>
                    <textarea id="question_text" name="question_text" rows="4" required>{{ old('question_text') }}</textarea>
                </div>

                <div class="grid gap-5 md:grid-cols-2">
                    <div class="space-y-2">
                        <label for="question_type">Question Type</label>
                        <select id="question_type" name="question_type" required>
                            <option value="mcq" @selected(old('question_type') === 'mcq')>MCQ</option>
                            <option value="true_false" @selected(old('question_type') === 'true_false')>True / False</option>
                            <option value="fill_blank" @selected(old('question_type') === 'fill_blank')>Fill in the Blank</option>
                            <option value="multi_select" @selected(old('question_type') === 'multi_select')>Multi Select</option>
                        </select>
                    </div>

                    <div class="space-y-2">
                        <label for="marks">Marks</label>
                        <input id="marks" type="number" name="marks" value="{{ old('marks', 1) }}" min="1" required>
                    </div>
                </div>

                <div class="grid gap-5 md:grid-cols-2">
                    <div class="space-y-2">
                        <label for="difficulty_level">Difficulty Level</label>
                        <select id="difficulty_level" name="difficulty_level">
                            <option value="1" @selected(old('difficulty_level', 1) == 1)>Easy</option>
                            <option value="2" @selected(old('difficulty_level') == 2)>Medium</option>
                            <option value="3" @selected(old('difficulty_level') == 3)>Hard</option>
                        </select>
                    </div>

                    <div class="space-y-2">
                        <label for="explanation">Explanation</label>
                        <textarea id="explanation" name="explanation" rows="5">{{ old('explanation') }}</textarea>
                    </div>
                </div>

                <div class="space-y-3">
                    <label>Skills</label>
                    <div class="grid gap-3 md:grid-cols-2">
                        @foreach($skills as $skill)
                            <label class="flex items-center gap-3 rounded-2xl border border-slate-200 bg-slate-50 p-4 text-sm font-medium text-slate-900">
                                <input type="checkbox" name="skills[]" value="{{ $skill->id }}" class="rounded border-slate-300 text-indigo-600">
                                {{ $skill->name }}
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="space-y-4">
                    <div id="fill_blank_section" class="space-y-2 hidden">
                        <label for="correct_answer_text">Correct Answer</label>
                        <input id="correct_answer_text" type="text" name="correct_answer_text" value="{{ old('correct_answer_text') }}">
                    </div>

                    <div id="options_section" class="space-y-4">
                        <h3 class="text-lg font-semibold text-slate-900">Options</h3>

                        @for($i = 0; $i < 4; $i++)
                            <div class="grid gap-3 md:grid-cols-[1fr_auto_auto] md:items-center">
                                <input type="text" name="options[]" placeholder="Option {{ $i + 1 }}" class="w-full">
                                <label class="flex items-center gap-2 text-sm font-medium text-slate-700 correct-radio">
                                    <input type="radio" name="correct_options[]" value="{{ $i }}" class="rounded border-slate-300 text-indigo-600">
                                    Correct
                                </label>
                                <label class="flex items-center gap-2 text-sm font-medium text-slate-700 correct-checkbox hidden">
                                    <input type="checkbox" name="correct_options[]" value="{{ $i }}" class="rounded border-slate-300 text-indigo-600">
                                    Correct
                                </label>
                            </div>
                        @endfor
                    </div>
                </div>

                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('questions.index') }}" class="btn-secondary">Cancel</a>
                    <button type="submit" class="btn-primary">Save Question</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const questionType = document.getElementById('question_type');
        const fillBlankSection = document.getElementById('fill_blank_section');
        const optionsSection = document.getElementById('options_section');
        const radioButtons = document.querySelectorAll('.correct-radio');
        const checkBoxes = document.querySelectorAll('.correct-checkbox');

        function updateQuestionType() {
            const type = questionType.value;

            if (type === 'fill_blank') {
                fillBlankSection.classList.remove('hidden');
                optionsSection.classList.add('hidden');
            } else {
                fillBlankSection.classList.add('hidden');
                optionsSection.classList.remove('hidden');
            }

            if (type === 'multi_select') {
                radioButtons.forEach(item => item.classList.add('hidden'));
                checkBoxes.forEach(item => item.classList.remove('hidden'));
            } else {
                radioButtons.forEach(item => item.classList.remove('hidden'));
                checkBoxes.forEach(item => item.classList.add('hidden'));
            }
        }

        updateQuestionType();
        questionType.addEventListener('change', updateQuestionType);
    </script>
</x-app-layout>
