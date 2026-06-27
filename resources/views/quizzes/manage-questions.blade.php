<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2">
            <h2 class="page-title">Manage Questions</h2>
            <p class="page-subtitle">{{ $quiz->title }}</p>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('quizzes.questions.update', $quiz) }}" class="page-card space-y-6">
                @csrf

                <div class="overflow-x-auto rounded-2xl border border-slate-200">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Select</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Question</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Type</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Marks</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 bg-white">
                            @foreach($questions as $question)
                                <tr>
                                    <td class="px-4 py-3 text-center">
                                        <input type="checkbox" name="question_ids[]" value="{{ $question->id }}" @checked(in_array($question->id, $selectedQuestions)) class="rounded border-slate-300 text-indigo-600">
                                    </td>
                                    <td class="px-4 py-3 text-sm text-slate-700">{{ $question->question_text }}</td>
                                    <td class="px-4 py-3 text-sm text-slate-700">{{ $question->question_type }}</td>
                                    <td class="px-4 py-3 text-sm text-slate-700">{{ $question->marks }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('quizzes.index') }}" class="btn-secondary">Back</a>
                    <button type="submit" class="btn-primary">Save Questions</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
