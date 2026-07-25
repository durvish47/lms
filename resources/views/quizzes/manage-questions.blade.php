<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2">
            <h2 class="page-title">Manage Questions</h2>
            <p class="page-subtitle">{{ $quiz->title }}</p>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <form
                method="POST"
                action="{{ route('quizzes.questions.update', $quiz) }}"
                class="page-card space-y-6"
                x-data="{
                    selectedQuestionIds: @js(array_map('strval', array_keys($selectedQuestionOrders))),
                    selectedQuestionOrders: @js($selectedQuestionOrders),
                    questionMap: @js($questions->mapWithKeys(fn ($question) => [
                        (string) $question->id => [
                            'id' => $question->id,
                            'label' => \Illuminate\Support\Str::limit($question->question_text, 120),
                            'text' => $question->question_text,
                            'code' => $question->question_code,
                            'type' => strtoupper($question->question_type),
                            'marks' => $question->marks,
                            'difficulty' => $question->difficulty_level ?: 'N/A',
                        ],
                    ])),
                    init() {
                        window.addEventListener('quiz-question-selection-changed', (event) => {
                            const nextSelected = Array.isArray(event?.detail?.selected)
                                ? event.detail.selected.map((value) => String(value))
                                : [];

                            this.syncQuestionOrders(nextSelected);
                        });
                    },
                    syncQuestionOrders(nextSelected) {
                        const preservedOrders = {};
                        const existingOrders = { ...this.selectedQuestionOrders };
                        let nextOrder = 1;

                        nextSelected.forEach((questionId, index) => {
                            const existing = Number(existingOrders[questionId]);

                            if (Number.isFinite(existing) && existing > 0) {
                                preservedOrders[questionId] = existing;
                                nextOrder = Math.max(nextOrder, existing + 1);
                            } else {
                                preservedOrders[questionId] = index + 1;
                            }
                        });

                        this.selectedQuestionIds = nextSelected;
                        this.selectedQuestionOrders = preservedOrders;
                    },
                    selectedQuestions() {
                        return this.selectedQuestionIds.map((questionId) => this.questionMap[questionId]).filter(Boolean);
                    },
                    removeQuestion(questionId) {
                        const nextSelected = this.selectedQuestionIds.filter((item) => item !== String(questionId));
                        this.syncQuestionOrders(nextSelected);
                    },
                    selectedCount() {
                        return this.selectedQuestionIds.length;
                    },
                }"
                x-init="init()"
            >
                @csrf

                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5 space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h3 class="text-lg font-semibold text-slate-900">Pick Questions</h3>
                            <p class="mt-1 text-sm text-slate-500">Search questions, choose the ones you want, then set their order below.</p>
                        </div>
                        <span class="rounded-full bg-white px-3 py-1 text-xs font-semibold uppercase tracking-wide text-slate-600">{{ $questions->count() }} available</span>
                    </div>

                    <x-searchable-multi-select
                        name="question_ids"
                        label="Questions"
                        placeholder="Search and select questions"
                        change-event="quiz-question-selection-changed"
                        :selected="array_keys($selectedQuestionOrders)"
                        :options="$questions->map(fn ($question) => [
                            'value' => $question->id,
                            'label' => \Illuminate\Support\Str::limit($question->question_text, 120),
                            'searchable' => $question->question_text . ' ' . $question->question_code . ' ' . $question->question_type . ' ' . $question->marks . ' ' . $question->difficulty_level,
                            'meta' => array_filter([
                                'Code: ' . $question->question_code,
                                'Type: ' . strtoupper($question->question_type),
                                'Marks: ' . $question->marks,
                                'Difficulty: ' . ($question->difficulty_level ?: 'N/A'),
                            ]),
                        ])"
                    />
                </div>

                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <h3 class="text-lg font-semibold text-slate-900">Selected Questions</h3>
                        <span class="rounded-full bg-white px-3 py-1 text-xs font-semibold uppercase tracking-wide text-slate-600" x-text="`${selectedCount()} selected`"></span>
                    </div>

                    <div class="mt-4 space-y-3">
                        <template x-if="selectedQuestions().length">
                            <div class="grid gap-3">
                                <template x-for="question in selectedQuestions()" :key="question.id">
                                    <div class="rounded-xl border border-slate-200 bg-white px-4 py-4">
                                        <div class="flex flex-wrap items-start justify-between gap-4">
                                            <div class="min-w-0">
                                                <p class="text-sm font-semibold text-slate-900" x-text="question.label"></p>
                                                <div class="mt-2 flex flex-wrap gap-2 text-xs font-semibold text-slate-600">
                                                    <span class="rounded-full bg-slate-100 px-2.5 py-1" x-text="question.code"></span>
                                                    <span class="rounded-full bg-slate-100 px-2.5 py-1" x-text="question.type"></span>
                                                    <span class="rounded-full bg-slate-100 px-2.5 py-1" x-text="`Marks: ${question.marks}`"></span>
                                                    <span class="rounded-full bg-slate-100 px-2.5 py-1" x-text="`Difficulty: ${question.difficulty}`"></span>
                                                </div>
                                            </div>

                                            <button type="button" class="btn-secondary !px-3 !py-2 text-xs" x-on:click="removeQuestion(question.id)">Remove</button>
                                        </div>

                                        <div class="mt-4 max-w-xs space-y-2">
                                            <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Order</label>
                                            <input
                                                type="number"
                                                min="1"
                                                :name="`question_orders[${question.id}]`"
                                                x-model="selectedQuestionOrders[question.id]"
                                                class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"
                                                placeholder="Enter order"
                                            >
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </template>
                        <p x-cloak x-show="selectedQuestions().length === 0" class="text-sm text-slate-500">No questions selected yet. Use the search popup above to add questions.</p>
                    </div>
                </div>

                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('quizzes.index') }}" class="btn-secondary">Back</a>
                    <button type="submit" class="btn-primary">Save Questions</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
