<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Table: document_status_history
     * Immutable audit trail of every status change on a document.
     * Depends on: documents, users
     */
    public function up(): void
    {
        Schema::create('document_status_history', function (Blueprint $table) {
            $table->id('status_id');

            $table->unsignedBigInteger('document_id');
            $table->unsignedBigInteger('changed_by')->comment('User who triggered the status change');

            // The status transition record
            $table->enum('old_status', [
                'draft',
                'pending_review',
                'approved',
                'rejected',
                'archived'
            ])->nullable()->comment('NULL for the initial creation entry');

            $table->enum('new_status', [
                'draft',
                'pending_review',
                'approved',
                'rejected',
                'archived'
            ])->comment('Status after this change');

            $table->text('remark')->nullable()->comment('Reason for status change, mandatory for rejected/archived');

            // This table is append-only; updated_at is not needed
            $table->timestamp('created_at')->useCurrent();

            // Foreign key constraints — restrict to prevent orphaned history
            $table->foreign('document_id')
                  ->references('document_id')
                  ->on('documents')
                  ->onDelete('cascade');

            $table->foreign('changed_by')
                  ->references('user_id')
                  ->on('users')
                  ->onDelete('restrict');

            // Indexes for history timeline queries
            $table->index(['document_id', 'created_at'], 'idx_status_history_timeline');
            $table->index('changed_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('document_status_history');
    }
};
