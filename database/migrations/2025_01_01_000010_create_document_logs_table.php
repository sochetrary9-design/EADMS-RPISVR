<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Table: document_logs
     * Granular activity log for every action performed on documents.
     * This is the primary audit trail for institutional compliance.
     * Depends on: documents, users
     */
    public function up(): void
    {
        Schema::create('document_logs', function (Blueprint $table) {
            $table->id('log_id');

            $table->unsignedBigInteger('document_id')->nullable()->comment('Nullable to allow logging system-wide events not tied to a single document');
            $table->unsignedBigInteger('user_id')->comment('Actor who performed the action');

            // Action classification
            $table->string('action', 60)->comment('Verb: created, updated, deleted, downloaded, status_changed, uploaded_file, viewed');
            $table->string('module', 60)->default('document')->comment('System module: document, user, department, report, auth');

            // Contextual data
            $table->text('description')->nullable()->comment('Human-readable description of what happened');
            $table->json('old_values')->nullable()->comment('JSON snapshot of record state before change');
            $table->json('new_values')->nullable()->comment('JSON snapshot of record state after change');

            // Request context for security forensics
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent')->nullable();

            // Append-only: no updated_at
            $table->timestamp('created_at')->useCurrent();

            // Foreign key constraints
            $table->foreign('document_id')
                  ->references('document_id')
                  ->on('documents')
                  ->onDelete('set null')
                  ->comment('Preserve logs even when document is soft-deleted');

            $table->foreign('user_id')
                  ->references('user_id')
                  ->on('users')
                  ->onDelete('restrict');

            // Indexes for audit log queries
            $table->index(['document_id', 'created_at'], 'idx_logs_doc_timeline');
            $table->index(['user_id', 'created_at'], 'idx_logs_user_activity');
            $table->index(['action', 'module', 'created_at'], 'idx_logs_action_search');
            $table->index('ip_address');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('document_logs');
    }
};
