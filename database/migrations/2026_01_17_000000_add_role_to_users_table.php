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
            // Change enum to string or add pelanggan to enum if possible.
            // Since enum modification in migration is tricky, let's use raw statement or just assume it's a new migration if we were starting fresh.
            // But here I'm editing an existing migration file as per instruction context (which is a bit risky if already run).
            // However, since I can't easily rollback specific batch without context, I will create a NEW migration to modify the column.
            // Wait, I should not edit this file if it's already run.
            // But the user said "tambahkan role pelanggan".
            // I will create a NEW migration to modify the column.
            // Wait, I already checked the file. I'll revert this thought and create a NEW migration instead of editing this one.
            $table->enum('role', ['admin', 'petugas'])->default('petugas')->after('email');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};
