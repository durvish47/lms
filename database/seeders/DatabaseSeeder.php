<?php

namespace Database\Seeders;

use App\Models\Badge;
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
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)
            ->forgetCachedPermissions();

        DB::transaction(function (): void {

            /*
            |--------------------------------------------------------------------------
            | Roles
            |--------------------------------------------------------------------------
            */

            foreach ([
                'superadmin',
                'admin',
                'trainer',
                'learner',
            ] as $roleName) {
                Role::firstOrCreate([
                    'name' => $roleName,
                    'guard_name' => 'web',
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | Organizations: 5
            |--------------------------------------------------------------------------
            */

            $organizationData = [
                [
                    'name' => 'BrightPath Academy',
                    'slug' => 'brightpath-academy',
                    'email' => 'hello@brightpath.test',
                    'phone' => '9000000001',
                    'status' => 'active',
                ],
                [
                    'name' => 'Nova Skills Institute',
                    'slug' => 'nova-skills-institute',
                    'email' => 'hello@novaskills.test',
                    'phone' => '9000000002',
                    'status' => 'active',
                ],
                [
                    'name' => 'FutureLearn Hub',
                    'slug' => 'futurelearn-hub',
                    'email' => 'hello@futurelearn.test',
                    'phone' => '9000000003',
                    'status' => 'active',
                ],
                [
                    'name' => 'CodeCraft Learning',
                    'slug' => 'codecraft-learning',
                    'email' => 'hello@codecraft.test',
                    'phone' => '9000000004',
                    'status' => 'active',
                ],
                [
                    'name' => 'SkillForge Institute',
                    'slug' => 'skillforge-institute',
                    'email' => 'hello@skillforge.test',
                    'phone' => '9000000005',
                    'status' => 'active',
                ],
            ];

            $organizations = collect();

            foreach ($organizationData as $data) {
                $organizations->push(
                    Organization::updateOrCreate(
                        ['slug' => $data['slug']],
                        $data
                    )
                );
            }

            /*
            |--------------------------------------------------------------------------
            | Super Admin: 1
            |--------------------------------------------------------------------------
            */

            $superAdmin = User::updateOrCreate(
                ['email' => 'admin@lms.com'],
                [
                    'name' => 'LMS Super Admin',
                    'organization_id' => null,
                    'user_type' => 'independent',
                    'is_active' => true,
                    'email_verified_at' => now(),
                    'password' => Hash::make('Admin@12345'),
                ]
            );

            $superAdmin->syncRoles(['superadmin']);

            /*
            |--------------------------------------------------------------------------
            | Admins: 5 | Trainers: 10 | Learners: 25
            |--------------------------------------------------------------------------
            */

            $admins = collect();
            $trainers = collect();
            $learners = collect();

            foreach ($organizations as $organizationIndex => $organization) {
                $organizationNumber = $organizationIndex + 1;

                $admin = User::updateOrCreate(
                    [
                        'email' => "admin{$organizationNumber}@lms.test",
                    ],
                    [
                        'name' => "{$organization->name} Admin",
                        'organization_id' => $organization->id,
                        'user_type' => 'organization',
                        'is_active' => true,
                        'email_verified_at' => now(),
                        'password' => Hash::make('Admin@12345'),
                    ]
                );

                $admin->syncRoles(['admin']);
                $admins->push($admin);

                for ($trainerNumber = 1; $trainerNumber <= 2; $trainerNumber++) {
                    $trainer = User::updateOrCreate(
                        [
                            'email' => "trainer{$trainerNumber}.org{$organizationNumber}@lms.test",
                        ],
                        [
                            'name' => "Trainer {$trainerNumber} - {$organization->name}",
                            'organization_id' => $organization->id,
                            'user_type' => 'organization',
                            'is_active' => true,
                            'email_verified_at' => now(),
                            'password' => Hash::make('Trainer@12345'),
                        ]
                    );

                    $trainer->syncRoles(['trainer']);
                    $trainers->push($trainer);
                }

                for ($learnerNumber = 1; $learnerNumber <= 5; $learnerNumber++) {
                    $learner = User::updateOrCreate(
                        [
                            'email' => "learner{$learnerNumber}.org{$organizationNumber}@lms.test",
                        ],
                        [
                            'name' => "Learner {$learnerNumber} - {$organization->name}",
                            'organization_id' => $organization->id,
                            'user_type' => 'organization',
                            'is_active' => true,
                            'email_verified_at' => now(),
                            'password' => Hash::make('Learner@12345'),
                        ]
                    );

                    $learner->syncRoles(['learner']);
                    $learners->push($learner);
                }
            }

            /*
            |--------------------------------------------------------------------------
            | Independent Learners: 5
            |--------------------------------------------------------------------------
            */

            for ($number = 1; $number <= 5; $number++) {
                $learner = User::updateOrCreate(
                    [
                        'email' => "independent{$number}@lms.test",
                    ],
                    [
                        'name' => "Independent Learner {$number}",
                        'organization_id' => null,
                        'user_type' => 'independent',
                        'is_active' => true,
                        'email_verified_at' => now(),
                        'password' => Hash::make('Learner@12345'),
                    ]
                );

                $learner->syncRoles(['learner']);
                $learners->push($learner);
            }

            /*
            |--------------------------------------------------------------------------
            | Groups: 5
            |--------------------------------------------------------------------------
            */

            $groups = collect();

            foreach ($organizations as $organizationIndex => $organization) {
                $organizationTrainers = $trainers
                    ->where('organization_id', $organization->id)
                    ->values();

                $organizationLearners = $learners
                    ->where('organization_id', $organization->id)
                    ->values();

                $group = Group::updateOrCreate(
                    [
                        'organization_id' => $organization->id,
                        'name' => 'Foundation Batch ' . ($organizationIndex + 1),
                    ],
                    [
                        'description' => 'Demo learning batch for organization learners.',
                        'status' => 'active',
                        'created_by' => $admins[$organizationIndex]->id,
                    ]
                );

                $group->trainers()->sync(
                    $organizationTrainers->pluck('id')->all()
                );

                $group->learners()->sync(
                    $organizationLearners->pluck('id')->all()
                );

                $groups->push($group);
            }

            /*
            |--------------------------------------------------------------------------
            | Topics: 5 | Chapters: 25 | Modules: 125
            |--------------------------------------------------------------------------
            */

            $topicTitles = [
                'Spoken English Basics',
                'Professional Communication',
                'Web Development Fundamentals',
                'Digital Productivity Skills',
                'Career Readiness Essentials',
            ];

            $topics = collect();

            foreach ($organizations as $organizationIndex => $organization) {
                $topic = Topic::updateOrCreate(
                    [
                        'organization_id' => $organization->id,
                        'title' => $topicTitles[$organizationIndex],
                    ],
                    [
                        'description' => 'A structured demo course with chapters, modules, quizzes and learner tracking.',
                        'created_by' => $admins[$organizationIndex]->id,
                        'is_published' => true,
                        'allow_self_enrollment' => false,
                    ]
                );

                $topics->push($topic);

                for ($chapterNumber = 1; $chapterNumber <= 5; $chapterNumber++) {
                    $chapter = Chapter::updateOrCreate(
                        [
                            'topic_id' => $topic->id,
                            'title' => "Chapter {$chapterNumber}: Core Concepts",
                        ],
                        [
                            'description' => "Core concepts and practice material for chapter {$chapterNumber}.",
                            'sort_order' => $chapterNumber,
                            'is_published' => true,
                        ]
                    );

                    for ($moduleNumber = 1; $moduleNumber <= 5; $moduleNumber++) {
                        Module::updateOrCreate(
                            [
                                'chapter_id' => $chapter->id,
                                'title' => "Module {$chapterNumber}.{$moduleNumber}",
                            ],
                            [
                                'content' => "Demo learning content for module {$chapterNumber}.{$moduleNumber}.",
                                'content_url' => null,
                                'content_type' => 'text',
                                'sort_order' => $moduleNumber,
                                'is_published' => true,
                            ]
                        );
                    }
                }
            }

            /*
            |--------------------------------------------------------------------------
            | Skills: 25
            |--------------------------------------------------------------------------
            */

            $skills = collect();

            foreach ($organizations as $organizationIndex => $organization) {
                for ($skillNumber = 1; $skillNumber <= 5; $skillNumber++) {
                    $skill = Skill::updateOrCreate(
                        [
                            'organization_id' => $organization->id,
                            'name' => "Skill {$skillNumber} - Org " . ($organizationIndex + 1),
                        ],
                        [
                            'description' => "Demo skill {$skillNumber} for {$organization->name}.",
                            'is_active' => true,
                        ]
                    );

                    $skills->push($skill);
                }
            }

            /*
            |--------------------------------------------------------------------------
            | Questions: 25 | Options: 100 | Question-Skill Links: 25
            |--------------------------------------------------------------------------
            */

            $questions = collect();

            foreach ($topics as $topicIndex => $topic) {
                $topicSkills = $skills
                    ->where('organization_id', $topic->organization_id)
                    ->values();

                for ($questionNumber = 1; $questionNumber <= 5; $questionNumber++) {
                    $question = Question::updateOrCreate(
                        [
                            'organization_id' => $topic->organization_id,
                            'question_code' => 'Q-' . $topic->id . '-' . $questionNumber,
                        ],
                        [
                            'created_by' => $topic->created_by,
                            'question_type' => 'multiple_choice',
                            'question_text' => "Demo question {$questionNumber} for {$topic->title}?",
                            'correct_answer_text' => null,
                            'explanation' => 'The first option is the correct answer in this demo question.',
                            'marks' => 1,
                            'difficulty_level' => 1,
                            'is_active' => true,
                        ]
                    );

                    $question->skills()->sync([
                        $topicSkills[($questionNumber - 1) % 5]->id,
                    ]);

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

                    $questions->push($question);
                }
            }

            /*
            |--------------------------------------------------------------------------
            | Quizzes: 5 | Quiz Questions: 25
            |--------------------------------------------------------------------------
            */

            $quizzes = collect();

            foreach ($topics as $topicIndex => $topic) {
                $quiz = Quiz::updateOrCreate(
                    [
                        'topic_id' => $topic->id,
                        'title' => $topic->title . ' Final Assessment',
                    ],
                    [
                        'organization_id' => $topic->organization_id,
                        'chapter_id' => null,
                        'description' => 'Final assessment for this course.',
                        'time_limit_minutes' => 30,
                        'passing_percentage' => 60,
                        'max_attempts' => 3,
                        'is_published' => true,
                        'created_by' => $topic->created_by,
                    ]
                );

                $topicQuestions = $questions
                    ->where('organization_id', $topic->organization_id)
                    ->values();

                $quizQuestionData = [];

                foreach ($topicQuestions as $index => $question) {
                    $quizQuestionData[$question->id] = [
                        'sort_order' => $index + 1,
                    ];
                }

                $quiz->questions()->sync($quizQuestionData);

                $quizzes->push($quiz);
            }

            /*
            |--------------------------------------------------------------------------
            | Enrollments: 25
            | Module Progress: 350+
            | Quiz Attempts: 10
            | Question Attempts: 50
            | Certificates: 10
            |--------------------------------------------------------------------------
            */

            foreach ($topics as $topicIndex => $topic) {
                $organizationLearners = $learners
                    ->where('organization_id', $topic->organization_id)
                    ->values();

                $topicModuleIds = Module::whereIn(
                    'chapter_id',
                    Chapter::where('topic_id', $topic->id)
                        ->pluck('id')
                )
                ->orderBy('id')
                ->pluck('id');

                foreach ($organizationLearners as $learnerIndex => $learner) {
                    $isCompleted = $learnerIndex < 2;

                    Enrollment::updateOrCreate(
                        [
                            'user_id' => $learner->id,
                            'topic_id' => $topic->id,
                        ],
                        [
                            'enrolled_by' => $topic->created_by,
                            'enrollment_type' => 'admin',
                            'enrolled_at' => now()->subDays(20),
                            'completed_at' => $isCompleted
                                ? now()->subDays(2)
                                : null,
                            'progress_percent' => $isCompleted
                                ? 100
                                : 40,
                            'status' => $isCompleted
                                ? 'completed'
                                : 'active',
                        ]
                    );

                    $moduleIdsToComplete = $isCompleted
                        ? $topicModuleIds
                        : $topicModuleIds->take(10);

                    foreach ($moduleIdsToComplete as $moduleId) {
                        ModuleProgress::updateOrCreate(
                            [
                                'user_id' => $learner->id,
                                'module_id' => $moduleId,
                            ],
                            [
                                'started_at' => now()->subDays(15),
                                'completed_at' => now()->subDays(3),
                                'progress_percent' => 100,
                                'time_spent_seconds' => 900,
                            ]
                        );
                    }

                    if (!$isCompleted) {
                        continue;
                    }

                    $quiz = $quizzes[$topicIndex];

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
                            'started_at' => now()->subDays(2)->subMinutes(20),
                            'submitted_at' => now()->subDays(2),
                            'is_passed' => true,
                        ]
                    );

                    foreach ($quiz->questions as $question) {
                        $correctOption = $question->options()
                            ->where('is_correct', true)
                            ->first();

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
                            'certificate_number' => 'CERT-' . strtoupper(
                                substr(
                                    md5(
                                        $learner->id .
                                        '-' .
                                        $topic->id
                                    ),
                                    0,
                                    12
                                )
                            ),
                            'issued_at' => now()->subDays(2),
                        ]
                    );
                }
            }

            /*
            |--------------------------------------------------------------------------
            | Badges: 5 | User Badge Links: 30
            |--------------------------------------------------------------------------
            */

            $badgeData = [
                [
                    'title' => 'First Lesson',
                    'icon' => '🎯',
                    'description' => 'Completed the first learning module.',
                ],
                [
                    'title' => 'Course Finisher',
                    'icon' => '🏆',
                    'description' => 'Completed an entire learning topic.',
                ],
                [
                    'title' => 'Quiz Master',
                    'icon' => '🧠',
                    'description' => 'Scored 100 percent in a quiz.',
                ],
                [
                    'title' => 'Fast Learner',
                    'icon' => '⚡',
                    'description' => 'Completed learning modules consistently.',
                ],
                [
                    'title' => 'Learning Champion',
                    'icon' => '🥇',
                    'description' => 'Reached multiple learning milestones.',
                ],
            ];

            $badges = collect();

            foreach ($badgeData as $data) {
                $badges->push(
                    Badge::updateOrCreate(
                        ['title' => $data['title']],
                        $data
                    )
                );
            }

            foreach ($learners->take(10) as $learner) {
                $learner->badges()->syncWithoutDetaching([
                    $badges[0]->id => [
                        'earned_at' => now()->subDays(10),
                    ],
                    $badges[1]->id => [
                        'earned_at' => now()->subDays(2),
                    ],
                    $badges[2]->id => [
                        'earned_at' => now()->subDays(2),
                    ],
                ]);
            }

            $this->call(DemoContentSeeder::class);
        });

        app(PermissionRegistrar::class)
            ->forgetCachedPermissions();
    }
}
