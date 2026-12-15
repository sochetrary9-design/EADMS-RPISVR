<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Table: reports
     * Records metadata for each generated management report.
     * Depends on: users
     */
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id('report_id');

            $table->unsignedBigInteger('generated_by')->comment('User who generated this report');

            // Report identity
            $table->string('report_name', 200)->comment('Descriptive report title, e.g., Monthly Document Summary – June 2025');
            $table->string('report_type', 80)->comment('Type: document_summary, user_activity, audit_log, department_stats');
            $table->date('report_date')->comment('The reference date/period this report covers');

            // Date range filter used when generating this report
            $table->date('date_from')->nullable()->comment('Start of the reporting period');
            $table->date('date_to')->nullable()->comment('End of the reporting period');

            // Optional department filter scope
            $table->unsignedBigInteger('department_id')->nullable()->comment('If report was scoped to a specific department');

            // Report output file
            $table->string('file_path', 500)->nullable()->comment('Path to the exported PDF/Excel file');

            // Report parameters stored for reproducibility
            $table->json('parameters')->nullable()->comment('JSON of filters/settings used when generating');

            // Report status
            $table->enum('status', ['pending', 'generated', 'failed'])->default('generated');

            $table->timestamps();

            // Foreign key constraints
            $table->foreign('generated_by')
                  ->references('user_id')
                  ->on('users')
                  ->onDelete('restrict');

            $table->foreign('department_id')
                  ->references('department_id')
                  ->on('departments')
                  ->onDelete('set null');

            // Indexes for report listing/filtering
            $table->index(['generated_by', 'created_at'], 'idx_reports_user');
            $table->index(['report_type', 'report_date'], 'idx_reports_type_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
