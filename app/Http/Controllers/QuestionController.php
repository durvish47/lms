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
        $user = auth()->user();
        $organizationId = $user->isSuperAdmin()
            ? ($request->organization_id ?? null)
            : $user->organization_id;

        $selectedSkills = collect();

        if ($request->filled('skills')) {
            $selectedSkills = Skill::whereIn(
                'id',
                $request->skills
            )->get();

            abort_unless(
                $selectedSkills->count() === count($request->skills),
                403
            );

            if ($user->isSuperAdmin() && $organizationId === null) {
                $skillOrganizations = $selectedSkills
                    ->pluck('organization_id')
                    ->filter()
                    ->unique()
                    ->values();

                abort_unless(
                    $skillOrganizations->count() <= 1,
                    403
                );

                $organizationId = $skillOrganizations->first();
            }

            abort_unless(
                $selectedSkills->every(
                    fn ($skill) =>
                        $skill->organization_id === $organizationId
                ),
                403
            );
        }

        $question = Question::create([

            'organization_id' =>
                $organizationId,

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

        if ($selectedSkills->isNotEmpty()) {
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
