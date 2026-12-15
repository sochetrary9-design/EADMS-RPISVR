<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Table: permissions
     * Granular system permissions (e.g., document.create, document.approve, user.manage).
     */
    public function up(): void
    {
        Schema::create('permissions', function (Blueprint $table) {
            $table->id('permission_id');
            $table->string('permission_name', 100)->unique()->comment('Machine-readable slug, e.g., document.create, user.manage');
            $table->string('group', 60)->nullable()->comment('Logical grouping: document, user, report, system');
            $table->text('description')->nullable()->comment('Human-readable description of what this permission allows');
            $table->timestamps();

            // Index for fast group-based filtering in the permissions management UI
            $table->index('group');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('permissions');
    }
};
