<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('document_templates', function (Blueprint $table) {
            if (!Schema::hasColumn('document_templates', 'category_id')) {
                $table->foreignId('category_id')
                    ->nullable()
                    ->after('description')
                    ->constrained('document_categories', 'category_id')
                    ->nullOnDelete();
            }

            if (!Schema::hasColumn('document_templates', 'studio_key')) {
                $table->string('studio_key', 100)
                    ->nullable()
                    ->after('category_id')
                    ->index();
            }

            if (Schema::hasColumn('document_templates', 'file_path')) {
                $table->string('file_path')->nullable()->change();
            }
        });

        // Auto-link any existing លិខិតឧទ្ទេសនាម record to its Studio builder
        DB::table('document_templates')
            ->where(function ($q) {
                $q->where('title', 'LIKE', '%ឧទ្ទេសនាម%')
                  ->orWhere('title', 'LIKE', '%Introduction Letter%');
            })
            ->whereNull('studio_key')
            ->update(['studio_key' => 'introduction_letter']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('document_templates', function (Blueprint $table) {
            if (Schema::hasColumn('document_templates', 'category_id')) {
                $table->dropForeign(['category_id']);
                $table->dropColumn('category_id');
            }

            if (Schema::hasColumn('document_templates', 'studio_key')) {
                $table->dropIndex(['studio_key']);
                $table->dropColumn('studio_key');
            }
        });
    }
};
