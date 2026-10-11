<?php

namespace Database\Seeders;

use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\AssignmentSubmissionAttachment;
use App\Models\Certificate;
use App\Models\Chapter;
use App\Models\Enrollment;
use App\Models\Group;
use App\Models\Module;
use App\Models\ModuleProgress;
use App\Models\Organization;
use App\Models\Question;
use App\Models\QuestionAttempt;
use App\Models\QuestionOption;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\Skill;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class DemoContentSeeder extends Seeder
{
    public function run(): void
    {
        $superAdmin = User::role('superadmin')->firstOrFail();
        $organizations = Organization::orderBy('id')->get();
        $orgTopics = Topic::query()
            ->whereNotNull('organization_id')
            ->orderBy('id')
            ->get();
        $independentLearners = User::role('learner')
            ->whereNull('organization_id')
            ->orderBy('id')
            ->get();

        $globalSkills = $this->seedGlobalSkills($superAdmin);
        $globalTopics = $this->seedGlobalTopics($superAdmin);

        $allTopics = $orgTopics->concat($globalTopics)->values();

        foreach ($allTopics as $topic) {
            $this->seedTopicQuestionsAndQuizzes($topic, $globalSkills);
        }

        $this->seedAssignments($orgTopics);
        $this->seedIndependentLearnerActivity($globalTopics, $independentLearners, $superAdmin);

        app(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
    }

    private function seedGlobalSkills(User $superAdmin): Collection
    {
        $skillData = [
            ['name' => 'Digital Habits', 'description' => 'How to work effectively in digital learning environments.'],
            ['name' => 'AI Productivity', 'description' => 'Using modern tools to speed up routine learning tasks.'],
            ['name' => 'Self Learning', 'description' => 'Building consistent independent learning habits.'],
        ];

        return collect($skillData)->map(function (array $data, int $index) use ($superAdmin) {
            return Skill::updateOrCreate(
                [
                    'organization_id' => null,
                    'name' => $data['name'],
                ],
                [
                    'description' => $data['description'],
                    'is_active' => true,
                ]
            );
        });
    }

    private function seedGlobalTopics(User $superAdmin): Collection
    {
        $topicData = [
            [
                'title' => 'Digital Literacy Foundations',
                'description' => 'A global course for independent learners covering core digital skills and study habits.',
            ],
            [
                'title' => 'AI Productivity Essentials',
                'description' => 'A global course for learning how to use productivity tools and AI responsibly.',
            ],
        ];

        return collect($topicData)->map(function (array $data) use ($superAdmin) {
            $topic = Topic::updateOrCreate(
                [
                    'organization_id' => null,
                    'title' => $data['title'],
                ],
                [
                    'description' => $data['description'],
                    'created_by' => $superAdmin->id,
                    'is_published' => true,
                    'allow_self_enrollment' => true,
                ]
            );

            if (! $topic->chapters()->exists()) {
                for ($chapterNumber = 1; $chapterNumber <= 3; $chapterNumber++) {
                    $chapter = Chapter::updateOrCreate(
                        [
                            'topic_id' => $topic->id,
                            'title' => "{$data['title']} Chapter {$chapterNumber}",
                        ],
                        [
                            'description' => "Chapter {$chapterNumber} for {$data['title']}.",
                            'sort_order' => $chapterNumber,
                            'is_published' => true,
                        ]
                    );

                    for ($moduleNumber = 1; $moduleNumber <= 4; $moduleNumber++) {
                        Module::updateOrCreate(
                            [
                                'chapter_id' => $chapter->id,
                                'title' => "Module {$chapterNumber}.{$moduleNumber}",
                            ],
                            [
                                'content' => "Learning material for {$data['title']} module {$chapterNumber}.{$moduleNumber}.",
                                'content_url' => null,
                                'content_type' => 'text',
                                'sort_order' => $moduleNumber,
                                'is_published' => true,
                            ]
                        );
                    }
                }
            }

            return $topic;
        });
    }

    private function seedTopicQuestionsAndQuizzes(Topic $topic, Collection $globalSkills): void
    {
        $creator = $topic->organization_id
            ? User::find($topic->created_by)
            : User::role('superadmin')->firstOrFail();

        $skills = $topic->organization_id
            ? Skill::where('organization_id', $topic->organization_id)->orderBy('id')->get()
            : $globalSkills;

        $questionPrefix = $topic->organization_id ? 'Q' : 'GQ';
        $questions = collect();

        for ($questionNumber = 1; $questionNumber <= 8; $questionNumber++) {
            $questionType = $questionNumber <= 5 ? 'multiple_choice' : 'fill_blank';
            $question = Question::updateOrCreate(
                [
                    'organization_id' => $topic->organization_id,
                    'question_code' => $questionPrefix . '-' . $topic->id . '-' . $questionNumber,
                ],
                [
                    'created_by' => $creator?->id ?? $topic->created_by,
                    'question_type' => $questionType,
                    'question_text' => "Question {$questionNumber} for {$topic->title}?",
                    'correct_answer_text' => $questionType === 'fill_blank'
                        ? 'Answer ' . $questionNumber
                        : null,
                    'explanation' => $questionType === 'fill_blank'
                        ? "Type Answer {$questionNumber} to match the expected response."
                        : 'The first option is the correct answer in this demo question.',
                    'marks' => 1,
                    'difficulty_level' => ($questionNumber % 3) + 1,
                    'is_active' => true,
                ]
            );

            $questions->push($question);

            if ($questionType === 'multiple_choice') {
                for ($optionNumber = 1; $optionNumber <= 4; $optionNumber++) {
                    QuestionOption::updateOrCreate(
                        [
                            'question_id' => $question->id,
                            'sort_order' => $optionNumber,
                        ],
                        [
                            'option_text' => $optionNumber === 1
                                ? 'Correct answer'
                                : "Incorrect option {$optionNumber}",
                            'is_correct' => $optionNumber === 1,
                        ]
                    );
                }
            }

            if ($skills->isNotEmpty()) {
                $skill = $skills[($questionNumber - 1) % $skills->count()];
                $question->skills()->syncWithoutDetaching([$skill->id]);
            }
        }

        $questionMap = $questions->keyBy(function (Question $question) {
            $parts = explode('-', $question->question_code);

            return (int) end($parts);
        });

        $chapter = $topic->chapters()->orderBy('sort_order')->first();

        if ($chapter) {
            $chapterQuizTitle = $topic->organization_id
                ? "{$topic->title} Chapter Check"
                : "{$topic->title} Starter Check";

            $chapterQuiz = Quiz::updateOrCreate(
                [
                    'topic_id' => $topic->id,
                    'chapter_id' => $chapter->id,
                    'title' => $chapterQuizTitle,
                ],
                [
                    'organization_id' => $topic->organization_id,
                    'description' => 'A short chapter-level quiz for discovery and practice.',
                    'time_limit_minutes' => 20,
                    'passing_percentage' => 60,
                    'max_attempts' => 3,
                    'is_published' => ! ($topic->organization_id === null && str_contains($topic->title, 'AI Productivity')),
                    'created_by' => $creator?->id ?? $topic->created_by,
                ]
            );

            $chapterQuiz->questions()->sync([
                $questionMap[6]->id => ['sort_order' => 1],
                $questionMap[7]->id => ['sort_order' => 2],
                $questionMap[8]->id => ['sort_order' => 3],
            ]);
        }

        $finalQuizTitle = $topic->title . ' Final Assessment';
        $finalAssessmentQuiz = Quiz::updateOrCreate(
            [
                'topic_id' => $topic->id,
                'chapter_id' => null,
                'title' => $finalQuizTitle,
            ],
            [
                'organization_id' => $topic->organization_id,
                'description' => 'Final assessment for this course.',
                'time_limit_minutes' => 30,
                'passing_percentage' => 60,
                'max_attempts' => 3,
                'is_published' => true,
                'created_by' => $creator?->id ?? $topic->created_by,
            ]
        );

        $finalAssessmentQuiz->questions()->sync([
            $questionMap[1]->id => ['sort_order' => 1],
            $questionMap[2]->id => ['sort_order' => 2],
            $questionMap[3]->id => ['sort_order' => 3],
            $questionMap[4]->id => ['sort_order' => 4],
            $questionMap[5]->id => ['sort_order' => 5],
        ]);

        $topic->update([
            'final_assessment_quiz_id' => $finalAssessmentQuiz->id,
        ]);
    }

    private function seedAssignments(Collection $orgTopics): void
    {
        foreach ($orgTopics as $topic) {
            $group = Group::query()
                ->where('organization_id', $topic->organization_id)
                ->orderBy('id')
                ->first();

            $trainer = User::role('trainer')
                ->where('organization_id', $topic->organization_id)
                ->orderBy('id')
                ->first();

            $learners = User::role('learner')
                ->where('organization_id', $topic->organization_id)
                ->orderBy('id')
                ->take(2)
                ->get();

            if (! $group || ! $trainer || $learners->isEmpty()) {
                continue;
            }

            $publishedAssignment = Assignment::updateOrCreate(
                [
                    'organization_id' => $topic->organization_id,
                    'topic_id' => $topic->id,
                    'title' => $topic->title . ' Practice Assignment',
                ],
                [
                    'created_by' => $trainer->id,
                    'description' => 'A practical assignment for the topic overview and learner review flow.',
                    'due_date' => now()->addDays(14),
                    'max_marks' => 100,
                    'status' => 'published',
                    'allow_resubmission_until_reviewed' => true,
                ]
            );

            $publishedAssignment->groups()->sync([$group->id]);

            $draftAssignment = Assignment::updateOrCreate(
                [
                    'organization_id' => $topic->organization_id,
                    'topic_id' => $topic->id,
                    'title' => $topic->title . ' Draft Reflection',
                ],
                [
                    'created_by' => $trainer->id,
                    'description' => 'A draft assignment kept intentionally unpublished for admin and trainer flows.',
                    'due_date' => now()->addDays(21),
                    'max_marks' => 50,
                    'status' => 'draft',
                    'allow_resubmission_until_reviewed' => true,
                ]
            );

            $draftAssignment->groups()->sync([$group->id]);

            $firstLearner = $learners->first();
            $secondLearner = $learners->get(1);

            if ($firstLearner) {
                $firstSubmission = AssignmentSubmission::updateOrCreate(
                    [
                        'assignment_id' => $publishedAssignment->id,
                        'user_id' => $firstLearner->id,
                    ],
                    [
                        'submission_text' => 'Submitted assignment response with a complete answer set.',
                        'submitted_at' => now()->subDays(3),
                        'reviewed_at' => now()->subDays(2),
                        'reviewed_by' => $trainer->id,
                        'score' => 92,
                        'is_passed' => true,
                        'feedback' => 'Strong submission with clear reasoning.',
                        'status' => 'reviewed',
                    ]
                );

                AssignmentSubmissionAttachment::updateOrCreate(
                    [
                        'assignment_submission_id' => $firstSubmission->id,
                        'path' => 'seeded/assignments/' . $publishedAssignment->id . '/' . $firstLearner->id . '.pdf',
                    ],
                    [
                        'original_name' => 'assignment-response.pdf',
                        'mime_type' => 'application/pdf',
                        'size' => 20480,
                    ]
                );
            }

            if ($secondLearner) {
                AssignmentSubmission::updateOrCreate(
                    [
                        'assignment_id' => $publishedAssignment->id,
                        'user_id' => $secondLearner->id,
                    ],
                    [
                        'submission_text' => 'Draft submission waiting for trainer review.',
                        'submitted_at' => now()->subDay(),
                        'reviewed_at' => null,
                        'reviewed_by' => null,
                        'score' => null,
                        'is_passed' => false,
                        'feedback' => null,
                        'status' => 'submitted',
                    ]
                );
            }
        }
    }

    private function seedIndependentLearnerActivity(Collection $globalTopics, Collection $independentLearners, User $superAdmin): void
    {
        if ($globalTopics->isEmpty() || $independentLearners->isEmpty()) {
            return;
        }

        $topicCount = $globalTopics->count();

        foreach ($independentLearners as $index => $learner) {
            $topic = $globalTopics[$index % $topicCount];
            $allModules = Module::query()
                ->whereHas('chapter', fn ($query) => $query->where('topic_id', $topic->id))
                ->orderBy('id')
                ->get();

            $isCompleted = $index === 0;
            $completedModuleIds = $isCompleted
                ? $allModules->pluck('id')
                : $allModules->take(max(1, (int) ceil($allModules->count() / 2)))->pluck('id');

            Enrollment::updateOrCreate(
                [
                    'user_id' => $learner->id,
                    'topic_id' => $topic->id,
                ],
                [
                    'enrolled_by' => $superAdmin->id,
                    'enrollment_type' => 'admin',
                    'enrolled_at' => now()->subDays(10 + $index),
                    'completed_at' => $isCompleted ? now()->subDays(1) : null,
                    'progress_percent' => $isCompleted ? 100 : 55,
                    'status' => $isCompleted ? 'completed' : 'active',
                ]
            );

            foreach ($completedModuleIds as $moduleId) {
                ModuleProgress::updateOrCreate(
                    [
                        'user_id' => $learner->id,
                        'module_id' => $moduleId,
                    ],
                    [
                        'started_at' => now()->subDays(6),
                        'completed_at' => now()->subDays(2),
                        'progress_percent' => 100,
                        'time_spent_seconds' => 900,
                    ]
                );
            }

            if (! $isCompleted) {
                continue;
            }

            $quiz = $topic->finalAssessmentQuiz()->first();

            if (! $quiz) {
                continue;
            }

            $attempt = QuizAttempt::updateOrCreate(
                [
                    'quiz_id' => $quiz->id,
                    'user_id' => $learner->id,
                    'attempt_number' => 1,
                ],
                [
                    'score_percentage' => 100,
                    'total_questions' => 5,
                    'correct_answers' => 5,
                    'incorrect_answers' => 0,
                    'started_at' => now()->subDays(1)->subMinutes(25),
                    'submitted_at' => now()->subDays(1),
                    'is_passed' => true,
                ]
            );

            foreach ($quiz->questions()->orderByPivot('sort_order')->get() as $question) {
                $correctOption = $question->options()->where('is_correct', true)->first();

                QuestionAttempt::updateOrCreate(
                    [
                        'quiz_attempt_id' => $attempt->id,
                        'question_id' => $question->id,
                    ],
                    [
                        'selected_option_id' => $correctOption?->id,
                        'answer_text' => null,
                        'is_correct' => true,
                        'marks_awarded' => $question->marks,
                    ]
                );
            }

            Certificate::updateOrCreate(
                [
                    'user_id' => $learner->id,
                    'topic_id' => $topic->id,
                ],
                [
                    'quiz_attempt_id' => $attempt->id,
                    'certificate_number' => 'CERT-GLB-' . strtoupper(substr(md5($learner->id . '-' . $topic->id), 0, 12)),
                    'issued_at' => now()->subDay(),
                ]
            );
        }
    }
}
