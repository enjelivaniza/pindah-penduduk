<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("ALTER TABLE pindahs MODIFY COLUMN status ENUM('diajukan', 'verifikasi', 'diterima', 'ditolak') DEFAULT 'diajukan'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE pindahs MODIFY COLUMN status ENUM('diajukan', 'verifikasi', 'diterima') DEFAULT 'diajukan'");
    }
};
