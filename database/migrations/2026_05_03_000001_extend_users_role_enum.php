<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Étendre l'ENUM du rôle pour autoriser cabinet_admin
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin','rh','cabinet_admin') NOT NULL DEFAULT 'rh'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin','rh') NOT NULL DEFAULT 'rh'");
    }
};
