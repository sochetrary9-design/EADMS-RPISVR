<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Seed Batch 1 Core Administrative Letters and link existing certificate template.
     */
    public function up(): void
    {
        $now = now();

        // 1. Link existing "លិខិតចេញបញ្ជាក់ការសិក្សា" / "លិខិតបញ្ជាក់" card to certificate_letter studio_key
        $certLinked = DB::table('document_templates')
            ->where(function ($q) {
                $q->where('title', 'LIKE', '%បញ្ជាក់%')
                  ->orWhere('title', 'LIKE', '%Certificate%');
            })
            ->update([
                'studio_key' => 'certificate_letter',
                'updated_at' => $now,
            ]);

        // Resolve default "លិខិតចេញ" (LC) category
        $outgoingCatId = DB::table('document_categories')
            ->where('code', 'LC')
            ->orWhere('category_name', 'លិខិតចេញ')
            ->value('category_id');

        if (!$outgoingCatId) {
            $outgoingCatId = DB::table('document_categories')->value('category_id');
        }

        $batch1 = [
            [
                'studio_key'  => 'request_letter',
                'title'       => 'លិខិតស្នើ (ល.ស.ន)',
                'description' => 'ទម្រង់លិខិតស្នើផ្លូវការ (ផ្ទៃក្រៅ និងផ្ទៃក្នុងមានចំណាររបស់ថ្នាក់ដឹកនាំ)',
                'category_id' => $outgoingCatId,
            ],
            [
                'studio_key'  => 'notification_letter',
                'title'       => 'សេចក្តីជូនដំណឹង (ស.ជ.ណ)',
                'description' => 'ទម្រង់សេចក្តីជូនដំណឹងផ្លូវការ (មានចំណងជើង និងពុំមានចំណងជើង)',
                'category_id' => $outgoingCatId,
            ],
            [
                'studio_key'  => 'directive_letter',
                'title'       => 'លិខិតបង្គាប់ការ (ល.ប.ក)',
                'description' => 'ទម្រង់លិខិតបង្គាប់ការ ចាត់តាំងគណៈកម្មការ និងក្រុមការងារបច្ចេកទេស',
                'category_id' => $outgoingCatId,
            ],
            [
                'studio_key'  => 'mission_order',
                'title'       => 'លិខិតបញ្ជាបេសកកម្ម (ល.ប.ប)',
                'description' => 'ទម្រង់លិខិតបញ្ជាបេសកកម្ម ចាត់តាំងមន្ត្រីចុះបំពេញការងារផ្លូវការ',
                'category_id' => $outgoingCatId,
            ],
        ];

        if ($certLinked === 0) {
            $batch1[] = [
                'studio_key'  => 'certificate_letter',
                'title'       => 'លិខិតបញ្ជាក់ (ល.ប.ជ)',
                'description' => 'ទម្រង់លិខិតបញ្ជាក់ការសិក្សា (សិស្ស/និស្សិត) និងបញ្ជាក់ការងារ (មន្ត្រី/គ្រូ)',
                'category_id' => $outgoingCatId,
            ];
        }

        foreach ($batch1 as $tpl) {
            $exists = DB::table('document_templates')
                ->where('studio_key', $tpl['studio_key'])
                ->orWhere('title', $tpl['title'])
                ->exists();

            if (!$exists) {
                DB::table('document_templates')->insert([
                    'title'       => $tpl['title'],
                    'description' => $tpl['description'],
                    'category_id' => $tpl['category_id'],
                    'studio_key'  => $tpl['studio_key'],
                    'file_path'   => '',
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ]);
            } else {
                DB::table('document_templates')
                    ->where('title', $tpl['title'])
                    ->where(function ($q) {
                        $q->whereNull('studio_key')->orWhere('studio_key', '');
                    })
                    ->update([
                        'studio_key' => $tpl['studio_key'],
                        'updated_at' => $now,
                    ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('document_templates')
            ->whereIn('studio_key', [
                'request_letter',
                'notification_letter',
                'directive_letter',
                'mission_order',
            ])
            ->delete();

        DB::table('document_templates')
            ->where('studio_key', 'certificate_letter')
            ->update(['studio_key' => null]);
    }
};
