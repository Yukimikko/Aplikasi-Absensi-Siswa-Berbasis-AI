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
        // Tambahkan kolom 'nama' jika belum ada
        if (!Schema::hasColumn('users', 'nama')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('nama')->nullable()->after('id');
            });
            
            // Jika kolom 'name' ada, copy data dari 'name' ke 'nama'
            if (Schema::hasColumn('users', 'name')) {
                \DB::statement('UPDATE users SET nama = name WHERE nama IS NULL');
            }
        }
        
        // Tambahkan kolom 'level' jika belum ada
        if (!Schema::hasColumn('users', 'level')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('level')->nullable()->default('user')->after('password');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Hapus kolom 'nama' dan 'level' jika ada
            if (Schema::hasColumn('users', 'nama')) {
                $table->dropColumn('nama');
            }
            
            if (Schema::hasColumn('users', 'level')) {
                $table->dropColumn('level');
            }
        });
    }
};
