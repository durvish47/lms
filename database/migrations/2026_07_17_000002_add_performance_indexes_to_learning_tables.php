<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('topics', function (Blueprint $table) {
            $table->index(['organization_id', 'is_published', 'created_at'], 'topics_org_published_created_index');
        });

        Schema::table('chapters', function (Blueprint $table) {
            $table->index(['topic_id', 'sort_order'], 'chapters_topic_sort_index');
        });

        Schema::table('modules', function (Blueprint $table) {
            $table->index(['chapter_id', 'sort_order'], 'modules_chapter_sort_index');
        });

        Schema::table('module_progress', function (Blueprint $table) {
            $table->index(['user_id', 'progress_percent'], 'module_progress_user_progress_index');
        });

        Schema::table('quizzes', function (Blueprint $table) {
            $table->index(['topic_id', 'chapter_id', 'is_published', 'created_at'], 'quizzes_topic_chapter_published_index');
        });

        Schema::table('questions', function (Blueprint $table) {
            $table->index(['organization_id', 'created_by', 'created_at'], 'questions_org_creator_created_index');
        });

        Schema::table('quiz_attempts', function (Blueprint $table) {
            $table->index(['user_id', 'quiz_id'], 'quiz_attempts_user_quiz_index');
            $table->index(['user_id', 'created_at'], 'quiz_attempts_user_created_index');
        });

        Schema::table('quiz_question', function (Blueprint $table) {
            $table->index(['quiz_id', 'sort_order'], 'quiz_question_quiz_sort_index');
        });

        Schema::table('certificates', function (Blueprint $table) {
            $table->index(['user_id', 'topic_id'], 'certificates_user_topic_index');
        });

        Schema::table('assignments', function (Blueprint $table) {
            $table->index(['organization_id', 'created_at'], 'assignments_org_created_index');
            $table->index(['topic_id', 'created_at'], 'assignments_topic_created_index');
        });
    }

    public function down(): void
    {
        Schema::table('assignments', function (Blueprint $table) {
            $table->dropIndex('assignments_org_created_index');
            $table->dropIndex('assignments_topic_created_index');
        });

        Schema::table('certificates', function (Blueprint $table) {
            $table->dropIndex('certificates_user_topic_index');
        });

        Schema::table('quiz_question', function (Blueprint $table) {
            $table->dropIndex('quiz_question_quiz_sort_index');
        });

        Schema::table('quiz_attempts', function (Blueprint $table) {
            $table->dropIndex('quiz_attempts_user_quiz_index');
            $table->dropIndex('quiz_attempts_user_created_index');
        });

        Schema::table('questions', function (Blueprint $table) {
            $table->dropIndex('questions_org_creator_created_index');
        });

        Schema::table('quizzes', function (Blueprint $table) {
            $table->dropIndex('quizzes_topic_chapter_published_index');
        });

        Schema::table('module_progress', function (Blueprint $table) {
            $table->dropIndex('module_progress_user_progress_index');
        });

        Schema::table('modules', function ($table) {
            $table->dropIndex('modules_chapter_sort_index');
        });

        Schema::table('chapters', function ($table) {
            $table->dropIndex('chapters_topic_sort_index');
        });

        Schema::table('topics', function ($table) {
            $table->dropIndex('topics_org_published_created_index');
        });
    }
};
