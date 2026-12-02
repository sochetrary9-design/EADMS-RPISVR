<?php

namespace Database\Seeders;

use App\Models\DocumentCategory;
use Illuminate\Database\Seeder;

/**
 * DocumentCategorySeeder
 *
 * Seeds the standard document categories used at RPITSSVR.
 * Categories follow Cambodian government document classification conventions.
 * Colors are assigned for UI badge display.
 */
class DocumentCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'category_name' => 'លិខិតចេញ',
                'code'          => 'LC',
                'description'   => 'ឯកសារ/លិខិតចេញពីស្ថាប័នទៅខាងក្រៅ',
                'color'         => '#3B82F6', // Blue
                'is_active'     => true,
            ],
            [
                'category_name' => 'លិខិតចូល',
                'code'          => 'LCH',
                'description'   => 'ឯកសារ/លិខិតមកពីខាងក្រៅចូលមកស្ថាប័ន',
                'color'         => '#10B981', // Green
                'is_active'     => true,
            ],
            [
                'category_name' => 'ព្រះរាជក្រឹត្យ',
                'code'          => 'PRK',
                'description'   => 'ព្រះរាជក្រឹត្យ ពីព្រះមហាក្សត្រ',
                'color'         => '#8B5CF6', // Purple
                'is_active'     => true,
            ],
            [
                'category_name' => 'អនុក្រឹត្យ',
                'code'          => 'ANK',
                'description'   => 'អនុក្រឹត្យ ពីរដ្ឋាភិបាល',
                'color'         => '#6366F1', // Indigo
                'is_active'     => true,
            ],
            [
                'category_name' => 'ប្រកាស',
                'code'          => 'PK',
                'description'   => 'ប្រកាស ពីក្រសួង ឬស្ថាប័ន',
                'color'         => '#F59E0B', // Amber
                'is_active'     => true,
            ],
            [
                'category_name' => 'សេចក្ដីណែនាំ',
                'code'          => 'SNN',
                'description'   => 'សេចក្ដីណែនាំ ក្នុងការអនុវត្ត',
                'color'         => '#14B8A6', // Teal
                'is_active'     => true,
            ],
            [
                'category_name' => 'របាយការណ៍',
                'code'          => 'RPK',
                'description'   => 'របាយការណ៍ ប្រចាំខែ ឆ្នាំ ឬពិសេស',
                'color'         => '#F97316', // Orange
                'is_active'     => true,
            ],
            [
                'category_name' => 'កិច្ចព្រមព្រៀង',
                'code'          => 'KPP',
                'description'   => 'កិច្ចព្រមព្រៀង ភាគីពីរ ឬច្រើន',
                'color'         => '#EF4444', // Red
                'is_active'     => true,
            ],
            [
                'category_name' => 'ផែនការ',
                'code'          => 'PK2',
                'description'   => 'ផែនការ យុទ្ធសាស្ត្រ ឬប្រតិបត្តិការ',
                'color'         => '#EC4899', // Pink
                'is_active'     => true,
            ],
            [
                'category_name' => 'ឯកសារផ្សេងៗ',
                'code'          => 'OTHER',
                'description'   => 'ឯកសាររដ្ឋបាលផ្សេងៗ ដែលមិនចូលក្នុងប្រភេទខាងលើ',
                'color'         => '#64748B', // Slate
                'is_active'     => true,
            ],
        ];

        foreach ($categories as $cat) {
            DocumentCategory::firstOrCreate(
                ['code' => $cat['code']],
                $cat
            );
        }

        $this->command->info('✅  Document categories seeded: ' . count($categories) . ' categories.');
    }
}
