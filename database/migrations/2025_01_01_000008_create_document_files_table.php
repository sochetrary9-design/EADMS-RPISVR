<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Table: document_files
     * Physical files attached to a document (PDF, DOCX, XLSX, images, etc.).
     * Depends on: documents, users
     */
    public function up(): void
    {
        Schema::create('document_files', function (Blueprint $table) {
            $table->id('file_id');

            $table->unsignedBigInteger('document_id')->comment('Parent document this file belongs to');
            $table->unsignedBigInteger('uploaded_by')->comment('User who uploaded the file');

            // File metadata
            $table->string('original_name', 255)->comment('Original filename from user\'s machine');
            $table->string('file_name', 255)->comment('Hashed/UUID filename stored on disk for security');
            $table->string('file_path', 500)->comment('Relative storage path, e.g., documents/2025/01/uuid.pdf');
            $table->string('file_extension', 10)->comment('File extension in lowercase, e.g., pdf, docx');
            $table->string('mime_type', 100)->nullable()->comment('MIME type, e.g., application/pdf');
            $table->unsignedBigInteger('file_size')->comment('File size in bytes');

            // Version control
            $table->unsignedSmallInteger('version')->default(1)->comment('Version number for the same document, starts at 1');
            $table->boolean('is_primary')->default(false)->comment('The main/primary attachment for the document');
            $table->text('remark')->nullable()->comment('Uploader\'s notes about this file version');

            $table->timestamps();

            // Foreign key constraints
            $table->foreign('document_id')
                  ->references('document_id')
                  ->on('documents')
                  ->onDelete('cascade')
                  ->comment('Deleting a document removes all its files');

            $table->foreign('uploaded_by')
                  ->references('user_id')
                  ->on('users')
                  ->onDelete('restrict');

            // Indexes
            $table->index('document_id');
            $table->index(['document_id', 'version'], 'idx_files_doc_version');
            $table->index(['document_id', 'is_primary'], 'idx_files_primary');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('document_files');
    }
};
