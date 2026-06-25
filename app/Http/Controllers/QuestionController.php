<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Http\Requests\StoreQuestionRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class QuestionController extends Controller
{
    public function index(): View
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
            ->paginate(12)
            ->withQueryString();

        return view(
            'questions.index',
            compact('questions')
        );
    }

    public function create(): View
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

    public function store(StoreQuestionRequest $request): RedirectResponse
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

    public function show(Question $question): View
    {
        $this->authorizeQuestion($question);

        $question->load('skills', 'options');

        return view('questions.show', compact('question'));
    }

    public function edit(Question $question): View
    {
        $this->authorizeQuestion($question);

        $question->load('skills', 'options');
        $skills = $this->availableSkills();

        return view('questions.edit', compact('question', 'skills'));
    }

    public function update(StoreQuestionRequest $request, Question $question): RedirectResponse
    {
        $this->authorizeQuestion($question);

        $selectedSkills = $this->validatedSkills(
            (array) $request->input('skills', []),
            $question->organization_id
        );

        $question->update([
            'question_type' => $request->question_type,
            'question_text' => $request->question_text,
            'correct_answer_text' => $request->correct_answer_text,
            'explanation' => $request->explanation,
            'marks' => $request->marks,
            'difficulty_level' => $request->difficulty_level,
        ]);

        $question->skills()->sync($selectedSkills->pluck('id')->all());

        if (
            $request->question_type !== 'fill_blank'
            && $request->has('option_ids')
        ) {
            foreach ($request->option_ids as $index => $optionId) {
                $option = $question->options()
                    ->where('id', $optionId)
                    ->first();

                if (!$option) {
                    continue;
                }

                $option->update([
                    'option_text' => $request->options[$index] ?? $option->option_text,
                    'is_correct' => in_array(
                        (string) $optionId,
                        array_map('strval', $request->correct_options ?? []),
                        true
                    ),
                    'sort_order' => $index + 1,
                ]);
            }
        }

        return redirect()
            ->route('questions.show', $question)
            ->with('success', 'Question updated successfully.');
    }

    public function toggleStatus(Question $question): RedirectResponse
    {
        $this->authorizeQuestion($question);

        $question->update([
            'is_active' => !$question->is_active,
        ]);

        return back()->with(
            'success',
            $question->is_active ? 'Question activated successfully.' : 'Question deactivated successfully.'
        );
    }

    private function availableSkills()
    {
        $user = auth()->user();

        return Skill::when(
            !$user->isSuperAdmin(),
            fn ($query) => $query->where('organization_id', $user->organization_id)
        )->orderBy('name')->get();
    }

    private function validatedSkills(array $skillIds, ?int $organizationId)
    {
        $skills = Skill::whereIn('id', $skillIds)->get();

        abort_unless($skills->count() === count($skillIds), 403);

        abort_unless(
            $skills->every(
                fn ($skill) => $skill->organization_id === $organizationId
            ),
            403
        );

        return $skills;
    }

    private function authorizeQuestion(Question $question): void
    {
        $user = auth()->user();

        abort_unless(
            $user->isSuperAdmin()
                || $question->organization_id === $user->organization_id,
            403
        );
    }
}
