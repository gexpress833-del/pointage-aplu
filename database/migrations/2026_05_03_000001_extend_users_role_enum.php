<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Étendre l'ENUM du rôle pour autoriser cabinet_admin
        $driver = Schema::getConnection()->getDriverName();
        
        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin','rh','cabinet_admin') NOT NULL DEFAULT 'rh'");
        } elseif ($driver === 'sqlite') {
            // SQLite ne supporte pas ENUM, on change en string avec validation au niveau de l'application
            DB::statement("ALTER TABLE users ADD COLUMN role_tmp VARCHAR(20)");
            DB::statement("UPDATE users SET role_tmp = role");
            DB::statement("ALTER TABLE users DROP COLUMN role");
            DB::statement("ALTER TABLE users RENAME COLUMN role_tmp TO role");
            DB::statement("CREATE TABLE users_valid_roles (role VARCHAR(20) PRIMARY KEY)");
            DB::statement("INSERT INTO users_valid_roles VALUES ('admin'), ('rh'), ('cabinet_admin')");
        } elseif ($driver === 'pgsql') {
            DB::statement("ALTER TABLE users ALTER COLUMN role TYPE VARCHAR(20)");
            DB::statement("ALTER TABLE users ADD CONSTRAINT check_role_valid CHECK (role IN ('admin', 'rh', 'cabinet_admin'))");
        }
    }

    public function down(): void
    {
        $driver = Schema::getConnection()->getDriverName();
        
        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin','rh') NOT NULL DEFAULT 'rh'");
        } elseif ($driver === 'sqlite') {
            DB::statement("DROP TABLE IF EXISTS users_valid_roles");
            DB::statement("ALTER TABLE users ADD COLUMN role_tmp VARCHAR(20)");
            DB::statement("UPDATE users SET role_tmp = role WHERE role IN ('admin', 'rh')");
            DB::statement("ALTER TABLE users DROP COLUMN role");
            DB::statement("ALTER TABLE users RENAME COLUMN role_tmp TO role");
        } elseif ($driver === 'pgsql') {
            DB::statement("ALTER TABLE users DROP CONSTRAINT check_role_valid");
            DB::statement("ALTER TABLE users ALTER COLUMN role TYPE VARCHAR(20)");
        }
    }
};
