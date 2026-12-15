<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

/**
 * DepartmentSeeder
 *
 * Seeds the initial departments of RPITSSVR (Techo Sen Svay Rieng Regional Polytechnic Institute).
 * These represent the core administrative offices and academic departments with complete bilingual names.
 */
class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            // [OFFICES / ការិយាល័យ]
            [
                'department_name' => 'ការិយាល័យរដ្ឋបាល និងបុគ្គលិក',
                'name_en'         => 'Administration and Personnel Office',
                'code'            => 'ADMIN',
                'description'     => 'Administration and Personnel Office',
                'status'          => 'active',
            ],
            [
                'department_name' => 'ការិយាល័យហិរញ្ញវត្ថុ',
                'name_en'         => 'Finance Office',
                'code'            => 'FIN',
                'description'     => 'Finance Office',
                'status'          => 'active',
            ],
            [
                'department_name' => 'ការិយាល័យសិក្សា',
                'name_en'         => 'Academic Affairs Office',
                'code'            => 'ACAD',
                'description'     => 'Academic Affairs Office',
                'status'          => 'active',
            ],
            [
                'department_name' => 'ការិយាល័យស្រាវជ្រាវ និងទំនាក់ទំនង',
                'name_en'         => 'Research and Public Relations Office',
                'code'            => 'RPR',
                'description'     => 'Research and Public Relations Office',
                'status'          => 'active',
            ],
            [
                'department_name' => 'ការិយាល័យធានាគុណភាពផ្ទៃក្នុង',
                'name_en'         => 'Internal Quality Assurance Office',
                'code'            => 'IQA',
                'description'     => 'Internal Quality Assurance Office',
                'status'          => 'active',
            ],

            // [DEPARTMENTS / ដេប៉ាតឺម៉ង់]
            [
                'department_name' => 'ដេប៉ាតឺម៉ង់អគ្គិសនី',
                'name_en'         => 'Department of Electrical Engineering',
                'code'            => 'ELEC',
                'description'     => 'Department of Electrical Engineering',
                'status'          => 'active',
            ],
            [
                'department_name' => 'ដេប៉ាតឺម៉ង់យន្តសាស្ត្ររថយន្ត',
                'name_en'         => 'Department of Automotive Mechanics',
                'code'            => 'AUTO',
                'description'     => 'Department of Automotive Mechanics',
                'status'          => 'active',
            ],
            [
                'department_name' => 'ដេប៉ាតឺម៉ង់អក្សរសាស្ត្រអង់គ្លេស',
                'name_en'         => 'Department of English Literature',
                'code'            => 'ENG',
                'description'     => 'Department of English Literature',
                'status'          => 'active',
            ],
            [
                'department_name' => 'ដេប៉ាតឺម៉ង់វិទ្យាសាស្ត្រកុំព្យូទ័រ',
                'name_en'         => 'Department of Computer Science',
                'code'            => 'IT-SW',
                'description'     => 'Department of Computer Science',
                'status'          => 'active',
            ],
            [
                'department_name' => 'ដេប៉ាតឺម៉ង់គណនេយ្យ',
                'name_en'         => 'Department of Accounting',
                'code'            => 'ACC',
                'description'     => 'Department of Accounting',
                'status'          => 'active',
            ],
            [
                'department_name' => 'ដេប៉ាតឺម៉ង់វិទ្យាសាស្ត្រនិងវេជ្ជសាស្ត្រសត្វ',
                'name_en'         => 'Department of Animal Science and Veterinary Medicine',
                'code'            => 'VET',
                'description'     => 'Department of Animal Science and Veterinary Medicine',
                'status'          => 'active',
            ],
        ];

        foreach ($departments as $dept) {
            Department::updateOrCreate(
                ['code' => $dept['code']],
                $dept
            );
        }

        $this->command->info('✅  Departments seeded: ' . count($departments) . ' organizational units updated/created.');
    }
}
