<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            return;
        }

        DB::statement(
            "ALTER TABLE enrollments MODIFY enrollment_type ENUM('self', 'admin', 'trainer', 'superadmin') NOT NULL"
        );
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            return;
        }

        DB::statement(
            "ALTER TABLE enrollments MODIFY enrollment_type ENUM('self', 'admin', 'trainer') NOT NULL"
        );
    }
};
