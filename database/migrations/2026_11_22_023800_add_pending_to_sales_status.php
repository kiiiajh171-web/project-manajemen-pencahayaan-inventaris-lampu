<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::connection()->getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE `sales` MODIFY `status` ENUM('pending','completed','cancelled') NOT NULL DEFAULT 'completed'");
        }
    }

    public function down(): void
    {
        if (DB::connection()->getDriverName() === 'mysql') {
            DB::statement("UPDATE `sales` SET `status` = 'cancelled' WHERE `status` = 'pending'");
            DB::statement("ALTER TABLE `sales` MODIFY `status` ENUM('completed','cancelled') NOT NULL DEFAULT 'completed'");
        }
    }
};
