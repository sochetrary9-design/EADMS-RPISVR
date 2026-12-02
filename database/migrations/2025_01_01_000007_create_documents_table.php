<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Table: documents
     * The central table of the EADMS system.
     * Depends on: document_categories, departments, users
     */
    public function up(): void
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->id('document_id');

            // Document identity
            $table->string('document_no', 80)->unique()->comment('Official document reference number, e.g., ០០១/២៦/ក.ស.ជ.');
            $table->string('title', 500)->comment('Full document title');

            // Classification foreign keys
            $table->unsignedBigInteger('category_id')->comment('Type of document: Circular, Decree, Report...');
            $table->unsignedBigInteger('department_id')->comment('Issuing/receiving department');
            $table->unsignedBigInteger('created_by')->comment('FK to users.user_id — who registered the document');

            // Content fields
            $table->text('description')->nullable()->comment('Brief summary or remarks about the document');
            $table->text('reference_documents')->nullable()->comment('Related document numbers for cross-reference');

            // Date tracking
            $table->date('issue_date')->nullable()->comment('Date the document was officially issued');
            $table->date('receive_date')->nullable()->comment('Date the document was received by this institution');

            // Status workflow: Draft -> Pending Review -> Approved/Rejected -> Archived
            $table->enum('status', [
                'draft',
                'pending_review',
                'approved',
                'rejected',
                'archived'
            ])->default('draft')->comment('Current lifecycle stage of the document');

            // Security classification
            $table->enum('security_level', [
                'public',
                'normal',
                'confidential',
                'secret'
            ])->default('normal')->comment('Data sensitivity classification');

            // Total attached files count (denormalized for performance)
            $table->unsignedInteger('files_count')->default(0)->comment('Cached count of attached files');

            $table->timestamps();
            $table->softDeletes();

            // Foreign key constraints
            $table->foreign('category_id')
                  ->references('category_id')
                  ->on('document_categories')
                  ->onDelete('restrict');

            $table->foreign('department_id')
                  ->references('department_id')
                  ->on('departments')
                  ->onDelete('restrict');

            $table->foreign('created_by')
                  ->references('user_id')
                  ->on('users')
                  ->onDelete('restrict');

            // Composite indexes for the core search/filter queries
            $table->index(['status', 'security_level', 'department_id'], 'idx_docs_search');
            $table->index(['issue_date', 'receive_date'], 'idx_docs_dates');
            $table->index(['category_id', 'status'], 'idx_docs_category_status');
            $table->index('document_no');
            $table->fullText(['title', 'description', 'document_no'], 'ft_docs_search');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
