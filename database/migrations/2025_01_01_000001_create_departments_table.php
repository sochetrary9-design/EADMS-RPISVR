<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Table: departments
     * Stores all institutional departments/faculties of RPITSSVR.
     */
    public function up(): void
    {
        Schema::create('departments', function (Blueprint $table) {
            $table->id('department_id');
            $table->string('department_name', 150)->unique()->comment('Full name of the department');
            $table->string('code', 20)->nullable()->unique()->comment('Short department code, e.g., IT, ADMIN');
            $table->text('description')->nullable()->comment('Brief description of department responsibilities');
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
            $table->softDeletes();

            // Index for fast lookups by name and status
            $table->index(['status', 'department_name']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('departments');
    }
};
