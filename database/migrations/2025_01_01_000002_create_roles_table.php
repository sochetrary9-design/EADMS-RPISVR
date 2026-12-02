<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Table: roles
     * Defines user roles (e.g., Super Admin, Admin, Manager, Staff, Viewer).
     */
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id('role_id');
            $table->string('role_name', 100)->unique()->comment('e.g., Super Admin, Admin, Document Manager, Staff, Viewer');
            $table->text('description')->nullable()->comment('Scope and purpose of this role');
            $table->boolean('is_system')->default(false)->comment('System roles cannot be deleted by users');
            $table->timestamps();

            $table->index('role_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('roles');
    }
};
