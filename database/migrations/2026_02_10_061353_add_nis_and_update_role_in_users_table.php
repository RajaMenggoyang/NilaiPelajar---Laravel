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
        Schema::table('users', function (Blueprint $table) {
            $table->string('nis')->nullable()->unique()->after('id');
            // Updating enum is tricky in Laravel migration without Doctrine/DBAL sometimes.
            // But since 'role' was added via migration, we can modify it or just ensure 'siswa' is accepted if we used string. 
            // In 2026_02_10_035438_add_role_to_users_table.php, we used ENUM.
            // Direct modification of ENUM in MySQL:
            DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('superadmin', 'admin', 'user', 'siswa') DEFAULT 'siswa'");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('nis');
            DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('superadmin', 'admin', 'user') DEFAULT 'user'");
        });
    }
};
