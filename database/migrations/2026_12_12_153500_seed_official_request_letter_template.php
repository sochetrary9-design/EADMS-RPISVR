<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Seed លិខិតគោរពជូន (សំណើចាត់តាំងមន្ត្រី) under លិខិតចេញ category.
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
            ->where('studio_key', 'official_request_letter')
            ->orWhere('title', 'LIKE', '%គោរពជូន%')
            ->exists();

        if (!$exists) {
            DB::table('document_templates')->insert([
                'title'       => 'លិខិតគោរពជូន (សំណើចាត់តាំងមន្ត្រី)',
                'description' => 'ទម្រង់លិខិតគោរពជូនស្នើសុំចាត់តាំងមន្ត្រីរាជការ មានតារាងបញ្ជីឈ្មោះ ២ ជាន់ (អក្សរខ្មែរ / ឡាតាំង ភេទ តួនាទី ទូរស័ព្ទ អ៊ីម៉ែល)',
                'category_id' => $outgoingCatId,
                'studio_key'  => 'official_request_letter',
                'file_path'   => '',
                'created_at'  => $now,
                'updated_at'  => $now,
            ]);
        } else {
            DB::table('document_templates')
                ->where('title', 'LIKE', '%គោរពជូន%')
                ->update([
                    'studio_key' => 'official_request_letter',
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
            ->where('studio_key', 'official_request_letter')
            ->delete();
    }
};
