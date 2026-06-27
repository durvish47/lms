<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('assignment_submission_attachments')) {
            Schema::create('assignment_submission_attachments', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('assignment_submission_id');
                $table->foreign('assignment_submission_id', 'asst_sub_attach_submission_fk')
                    ->references('id')
                    ->on('assignment_submissions')
                    ->cascadeOnDelete();
                $table->string('path');
                $table->string('original_name');
                $table->string('mime_type')->nullable();
                $table->unsignedBigInteger('size')->default(0);
                $table->timestamps();
            });

            return;
        }

        Schema::table('assignment_submission_attachments', function (Blueprint $table) {
            $table->foreign('assignment_submission_id', 'asst_sub_attach_submission_fk')
                ->references('id')
                ->on('assignment_submissions')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assignment_submission_attachments');
    }
};
