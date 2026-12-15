<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add 'username' field to users table for dual login (username OR email).
     * Run after: 2025_01_01_000005_create_users_table.php
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Add username after email — unique, nullable during migration
            // (will be backfilled by seeder before setting NOT NULL in production)
            $table->string('username', 80)
                  ->unique()
                  ->nullable()
                  ->after('email')
                  ->comment('Unique login handle, e.g. admin, sokha.m — used for dual login');

            // Index for fast lookup during authentication
            $table->index('username');
        });
    }

    /**
     * Reverse the migration.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['username']);
            $table->dropColumn('username');
        });
    }
};
