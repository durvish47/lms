<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('organizations', function (Blueprint $table) {
            $table->string('contact_name')->nullable()->after('phone');
            $table->string('contact_email')->nullable()->after('contact_name');
            $table->text('description')->nullable()->after('contact_email');
        });
    }

    public function down(): void
    {
        Schema::table('organizations', function (Blueprint $table) {
            $table->dropColumn(['contact_name', 'contact_email', 'description']);
        });
    }
};
