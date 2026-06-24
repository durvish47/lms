<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quizzes', function (Blueprint $table) {

            $table->id();

            $table->foreignId('organization_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->foreignId('topic_id')
                ->nullable()
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('chapter_id')
                ->nullable()
                ->constrained()
                ->cascadeOnDelete();

            $table->string('title');

            $table->text('description')
                ->nullable();

            $table->integer('time_limit_minutes')
                ->default(0);

            $table->integer('passing_percentage')
                ->default(40);

            $table->integer('max_attempts')
                ->default(3);

            $table->boolean('is_published')
                ->default(false);

            $table->foreignId('created_by')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quizzes');
    }
};