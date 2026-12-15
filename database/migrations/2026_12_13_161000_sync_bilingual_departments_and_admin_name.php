<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        $departments = [
            ['code' => 'ADMIN', 'department_name' => 'ការិយាល័យរដ្ឋបាល និងបុគ្គលិក', 'name_en' => 'Administration and Personnel Office'],
            ['code' => 'FIN',   'department_name' => 'ការិយាល័យហិរញ្ញវត្ថុ',           'name_en' => 'Finance Office'],
            ['code' => 'ACAD',  'department_name' => 'ការិយាល័យសិក្សា',                 'name_en' => 'Academic Affairs Office'],
            ['code' => 'RPR',   'department_name' => 'ការិយាល័យស្រាវជ្រាវ និងទំនាក់ទំនង', 'name_en' => 'Research and Public Relations Office'],
            ['code' => 'IQA',   'department_name' => 'ការិយាល័យធានាគុណភាពផ្ទៃក្នុង',     'name_en' => 'Internal Quality Assurance Office'],
            ['code' => 'ELEC',  'department_name' => 'ដេប៉ាតឺម៉ង់អគ្គិសនី',             'name_en' => 'Department of Electrical Engineering'],
            ['code' => 'AUTO',  'department_name' => 'ដេប៉ាតឺម៉ង់យន្តសាស្ត្ររថយន្ត',     'name_en' => 'Department of Automotive Mechanics'],
            ['code' => 'ENG',   'department_name' => 'ដេប៉ាតឺម៉ង់អក្សរសាស្ត្រអង់គ្លេស',  'name_en' => 'Department of English Literature'],
            ['code' => 'IT-SW', 'department_name' => 'ដេប៉ាតឺម៉ង់វិទ្យាសាស្ត្រកុំព្យូទ័រ', 'name_en' => 'Department of Computer Science'],
            ['code' => 'ACC',   'department_name' => 'ដេប៉ាតឺម៉ង់គណនេយ្យ',               'name_en' => 'Department of Accounting'],
            ['code' => 'VET',   'department_name' => 'ដេប៉ាតឺម៉ង់វិទ្យាសាស្ត្រនិងវេជ្ជសាស្ត្រសត្វ', 'name_en' => 'Department of Animal Science and Veterinary Medicine'],
        ];

        foreach ($departments as $dept) {
            DB::table('departments')
                ->where('code', $dept['code'])
                ->update([
                    'name_en'    => $dept['name_en'],
                    'updated_at' => $now,
                ]);
        }

        // Update primary admin user name to សាន សុខបញ្ញា
        DB::table('users')
            ->where('username', 'admin')
            ->orWhere('email', 'admin@rpitssvr.edu.kh')
            ->update([
                'name'       => 'សាន សុខបញ្ញា',
                'updated_at' => $now,
            ]);
    }

    public function down(): void
    {
        // Non-destructive data sync migration
    }
};
