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

        $selectedQuestions = $quiz
            ->questions()
            ->pluck('questions.id')
            ->toArray();

        return view(
            'quizzes.manage-questions',
            compact(
                'quiz',
                'questions',
                'selectedQuestions'
            )
        );
    }

    public function update(
        Request $request,
        Quiz $quiz
    ) {
        $user = auth()->user();

        abort_unless(
            $user->isSuperAdmin()
                || $quiz->organization_id === $user->organization_id,
            403
        );

        $selectedQuestions = Question::whereIn(
            'id',
            $request->question_ids ?? []
        )->get();

        abort_unless(
            $selectedQuestions->count() === count($request->question_ids ?? []),
            403
        );

        abort_unless(
            $user->isSuperAdmin()
                ? $selectedQuestions->every(
                    fn ($question) =>
                        $question->organization_id === $quiz->organization_id
                )
                : $selectedQuestions->every(
                    fn ($question) =>
                        $question->organization_id === $user->organization_id
                ),
            403
        );

        $quiz->questions()->sync(
            $request->question_ids ?? []
        );

        return redirect()
            ->route('quizzes.index')
            ->with(
                'success',
                'Questions assigned successfully.'
            );
    }
}
