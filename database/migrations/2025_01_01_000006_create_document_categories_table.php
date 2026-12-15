<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Table: document_categories
     * Classification of documents: e.g., Circular, Decree, Report, Letter.
     */
    public function up(): void
    {
        Schema::create('document_categories', function (Blueprint $table) {
            $table->id('category_id');
            $table->string('category_name', 120)->unique()->comment('e.g., លិខិតចេញ, លិខិតចូល, ព្រះរាជក្រឹត្យ, របាយការណ៍');
            $table->string('code', 20)->nullable()->unique()->comment('Short code for the category');
            $table->text('description')->nullable();
            $table->string('color', 7)->nullable()->comment('Hex color for UI badge display, e.g., #3B82F6');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('document_categories');
    }
};
