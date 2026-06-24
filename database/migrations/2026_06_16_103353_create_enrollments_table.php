<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('enrollments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('topic_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('enrolled_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->enum('enrollment_type', [
                'self',
                'admin',
                'trainer',
            ]);

            $table->timestamp('enrolled_at');

            $table->timestamp('completed_at')
                ->nullable();

            $table->decimal('progress_percent', 5, 2)
                ->default(0);

            $table->enum('status', [
                'active',
                'completed',
                'dropped',
                'expired'
            ])->default('active');

            $table->timestamps();

            $table->unique([
                'user_id',
                'topic_id'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('enrollments');
    }
};
