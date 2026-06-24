<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quiz_attempts', function (Blueprint $table) {

            $table->id();

            $table->foreignId('quiz_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->integer('attempt_number')
                ->default(1);

            $table->decimal('score_percentage', 5, 2)
                ->default(0);

            $table->integer('total_questions')
                ->default(0);

            $table->integer('correct_answers')
                ->default(0);

            $table->integer('incorrect_answers')
                ->default(0);

            $table->timestamp('started_at');

            $table->timestamp('submitted_at')
                ->nullable();

            $table->boolean('is_passed')
                ->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quiz_attempts');
    }
};