<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Http\Requests\StoreQuestionRequest;

class QuestionController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $questions = Question::with('skills')
            ->when(
                !$user->isSuperAdmin(),
                fn ($query) =>
                    $query->where(
                        'organization_id',
                        $user->organization_id
                    )
            )
            ->latest()
            ->get();

        return view(
            'questions.index',
            compact('questions')
        );
    }

    public function create()
    {
        $user = auth()->user();

        $skills = Skill::when(
            !$user->isSuperAdmin(),
            fn ($query) =>
                $query->where(
                    'organization_id',
                    $user->organization_id
                )
        )
        ->orderBy('name')
        ->get();

        return view(
            'questions.create',
            compact('skills')
        );
    }

    public function store(StoreQuestionRequest $request)
    {
        $question = Question::create([

            'organization_id' =>
                auth()->user()->organization_id,

            'created_by' =>
                auth()->id(),

            'question_code' =>
                'Q-' . strtoupper(uniqid()),

            'question_type' =>
                $request->question_type,

            'question_text' =>
                $request->question_text,

            'correct_answer_text' =>
                $request->correct_answer_text,

            'explanation' =>
                $request->explanation,

            'marks' =>
                $request->marks,

            'difficulty_level' =>
                $request->difficulty_level,

            'is_active' => true,
        ]);

        if ($request->filled('skills')) {

            $question->skills()->attach(
                $request->skills
            );
        }

        if (
            $request->question_type !== 'fill_blank'
            &&
            $request->has('options')
        ) {

            foreach (
                $request->options as $index => $option
            ) {

                if (empty($option)) {
                    continue;
                }

                QuestionOption::create([

                    'question_id' =>
                        $question->id,

                    'option_text' =>
                        $option,

                    'is_correct' =>
                        in_array(
                            $index,
                            $request->correct_options ?? []
                        ),

                    'sort_order' =>
                        $index + 1,
                ]);
            }
        }

        return redirect()
            ->route('questions.index')
            ->with(
                'success',
                'Question created successfully.'
            );
    }
}