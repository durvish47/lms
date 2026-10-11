<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\Question;
use Illuminate\Http\Request;

class QuizQuestionController extends Controller
{
    public function edit(Quiz $quiz)
    {
        $user = auth()->user();

        abort_unless(
            $user->isSuperAdmin()
                || $quiz->organization_id === $user->organization_id,
            403
        );

        $questions = Question::when(
            !$user->isSuperAdmin(),
            fn ($query) => $query->where(
                'organization_id',
                $user->organization_id
            )
        )->orderBy(
            'question_text'
        )->get();

        $selectedQuestionOrders = $quiz->questions()
            ->withPivot('sort_order')
            ->orderByPivot('sort_order')
            ->get()
            ->mapWithKeys(fn ($question) => [$question->id => $question->pivot->sort_order])
            ->all();

        return view(
            'quizzes.manage-questions',
            compact(
                'quiz',
                'questions',
                'selectedQuestionOrders'
            )
        );
    }

    public function update(
        Request $request,
        Quiz $quiz
    ) {
        $user = auth()->user();

        $validated = $request->validate([
            'question_ids' => ['nullable', 'array'],
            'question_ids.*' => ['integer', 'exists:questions,id'],
            'question_orders' => ['nullable', 'array'],
            'question_orders.*' => ['nullable', 'integer', 'min:1'],
        ]);

        abort_unless(
            $user->isSuperAdmin()
                || $quiz->organization_id === $user->organization_id,
            403
        );

        $questionIds = collect($validated['question_ids'] ?? [])
            ->map(fn ($questionId) => (int) $questionId)
            ->filter()
            ->unique()
            ->values();

        $selectedQuestionQuery = Question::query()
            ->whereIn('id', $questionIds);

        if (! $user->isSuperAdmin()) {
            $selectedQuestionQuery->where('organization_id', $user->organization_id);
        }

        $selectedQuestions = $selectedQuestionQuery->get();

        if ($selectedQuestions->count() !== $questionIds->count()) {
            return back()
                ->withErrors([
                    'question_ids' => 'One or more selected questions are no longer available for this quiz.',
                ])
                ->withInput();
        }

        $questionOrderMap = collect($validated['question_orders'] ?? [])
            ->map(fn ($value) => $value !== null ? (int) $value : null)
            ->all();

        $orderedQuestions = $selectedQuestions
            ->sortBy(function ($question) use ($questionOrderMap) {
                $order = $questionOrderMap[$question->id] ?? PHP_INT_MAX;

                return str_pad((string) $order, 6, '0', STR_PAD_LEFT) . '-' . str_pad((string) $question->id, 10, '0', STR_PAD_LEFT);
            })
            ->values();

        $syncData = [];

        foreach ($orderedQuestions as $index => $question) {
            $syncData[$question->id] = [
                'sort_order' => $index + 1,
            ];
        }

        $quiz->questions()->sync($syncData);

        return redirect()
            ->route('quizzes.show', $quiz)
            ->with(
                'success',
                'Questions assigned successfully.'
            );
    }
}
