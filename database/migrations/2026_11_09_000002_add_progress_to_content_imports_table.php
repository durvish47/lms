<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('content_imports', function (Blueprint $table) {
            $table->unsignedTinyInteger('progress_percentage')->default(0)->after('status');
            $table->string('progress_message')->nullable()->after('progress_percentage');
        });
    }

    public function down(): void
    {
        Schema::table('content_imports', function (Blueprint $table) {
            $table->dropColumn(['progress_percentage', 'progress_message']);
        });
    }
};
