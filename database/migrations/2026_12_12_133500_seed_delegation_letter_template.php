<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Seed លិខិតផ្ទេរសិទ្ធិ (ល.ផ.ស) under លិខិតចេញ category.
     */
    public function up(): void
    {
        $now = now();

        $outgoingCatId = DB::table('document_categories')
            ->where('code', 'LC')
            ->orWhere('category_name', 'លិខិតចេញ')
            ->value('category_id');

        if (!$outgoingCatId) {
            $outgoingCatId = DB::table('document_categories')->value('category_id');
        }

        $exists = DB::table('document_templates')
            ->where('studio_key', 'delegation_letter')
            ->orWhere('title', 'LIKE', '%ផ្ទេរសិទ្ធ%')
            ->exists();

        if (!$exists) {
            DB::table('document_templates')->insert([
                'title'       => 'លិខិតផ្ទេរសិទ្ធិ (ល.ផ.ស)',
                'description' => 'ទម្រង់លិខិតផ្ទេរសិទ្ធិគ្រប់គ្រង និងចុះហត្ថលេខាស្តីទី (ថ្នាក់នាយក និងថ្នាក់ការិយាល័យ/ដេប៉ាតឺម៉ង់)',
                'category_id' => $outgoingCatId,
                'studio_key'  => 'delegation_letter',
                'file_path'   => '',
                'created_at'  => $now,
                'updated_at'  => $now,
            ]);
        } else {
            DB::table('document_templates')
                ->where('title', 'LIKE', '%ផ្ទេរសិទ្ធ%')
                ->update([
                    'studio_key' => 'delegation_letter',
                    'updated_at' => $now,
                ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('document_templates')
            ->where('studio_key', 'delegation_letter')
            ->delete();
    }
};
