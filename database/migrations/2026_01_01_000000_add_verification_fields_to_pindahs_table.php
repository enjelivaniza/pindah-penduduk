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
        Schema::table('pindahs', function (Blueprint $table) {
            $table->text('catatan_verifikasi')->nullable()->after('status');
            $table->foreignId('verified_by')->nullable()->constrained('users')->onDelete('set null')->after('catatan_verifikasi');
            $table->timestamp('verified_at')->nullable()->after('verified_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pindahs', function (Blueprint $table) {
            $table->dropForeign(['verified_by']);
            $table->dropColumn(['catatan_verifikasi', 'verified_by', 'verified_at']);
        });
    }
};

