<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Topic;
use App\Models\Chapter;
use App\Models\Module;
use App\Models\Skill;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Quiz;

class LMSDemoSeeder extends Seeder
{
    public function run(): void
    {
        $userId = 1;

        $skills = [];

        for ($i = 1; $i <= 10; $i++) {

            $skills[] = Skill::create([
                'organization_id' => null,
                'name' => "Skill {$i}",
                'description' => "Description for Skill {$i}",
                'is_active' => true,
            ]);
        }

        for ($i = 1; $i <= 10; $i++) {

            $topic = Topic::create([
                'title' => "English Topic {$i}",
                'description' => "Description for Topic {$i}",
                'organization_id' => null,
                'created_by' => $userId,
                'is_published' => true,
            ]);

            $chapter = Chapter::create([
                'topic_id' => $topic->id,
                'title' => "Chapter {$i}",
                'description' => "Description for Chapter {$i}",
                'sort_order' => $i,
                'is_published' => true,
            ]);

            Module::create([
                'chapter_id' => $chapter->id,
                'title' => "Module {$i}",
                'content' => "Sample content for Module {$i}",
                'content_type' => 'text',
                'sort_order' => 1,
                'is_published' => true,
            ]);

            $quiz = Quiz::create([
                'organization_id' => null,
                'topic_id' => $topic->id,
                'chapter_id' => $chapter->id,
                'title' => "Quiz {$i}",
                'description' => "Quiz Description {$i}",
                'time_limit_minutes' => 30,
                'passing_percentage' => 40,
                'max_attempts' => 3,
                'is_published' => true,
                'created_by' => $userId,
            ]);

            $question = Question::create([
                'organization_id' => null,
                'created_by' => $userId,
                'question_type' => 'mcq',
                'question_text' => "Sample Question {$i}?",
                'correct_answer_text' => "Option A",
                'explanation' => "Explanation for Question {$i}",
                'marks' => 1,
                'difficulty_level' => rand(1, 3),
                'is_active' => true,
            ]);

            $question->skills()->attach(
                $skills[array_rand($skills)]->id
            );

            QuestionOption::create([
                'question_id' => $question->id,
                'option_text' => 'Option A',
                'is_correct' => true,
                'sort_order' => 1,
            ]);

            QuestionOption::create([
                'question_id' => $question->id,
                'option_text' => 'Option B',
                'is_correct' => false,
                'sort_order' => 2,
            ]);

            QuestionOption::create([
                'question_id' => $question->id,
                'option_text' => 'Option C',
                'is_correct' => false,
                'sort_order' => 3,
            ]);

            QuestionOption::create([
                'question_id' => $question->id,
                'option_text' => 'Option D',
                'is_correct' => false,
                'sort_order' => 4,
            ]);

            $quiz->questions()->attach(
                $question->id,
                [
                    'sort_order' => 1
                ]
            );
        }
    }
}