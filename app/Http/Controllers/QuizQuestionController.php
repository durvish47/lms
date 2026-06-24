<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\Question;
use Illuminate\Http\Request;

class QuizQuestionController extends Controller
{
    public function edit(Quiz $quiz)
    {
        $questions = Question::orderBy(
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