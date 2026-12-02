<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Table: role_permissions
     * Many-to-Many pivot table linking roles to their permitted actions.
     */
    public function up(): void
    {
        Schema::create('role_permissions', function (Blueprint $table) {
            $table->id('role_permission_id');

            $table->unsignedBigInteger('role_id');
            $table->unsignedBigInteger('permission_id');

            // Each role-permission pair must be unique (no duplicates)
            $table->unique(['role_id', 'permission_id']);

            $table->timestamps();

            // Foreign keys with cascade delete: removing a role/permission removes assignments
            $table->foreign('role_id')
                  ->references('role_id')
                  ->on('roles')
                  ->onDelete('cascade');

            $table->foreign('permission_id')
                  ->references('permission_id')
                  ->on('permissions')
                  ->onDelete('cascade');

            // Index for fast permission checks per role
            $table->index(['role_id', 'permission_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('role_permissions');
    }
};
