<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use App\Models\Department;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * UserSeeder
 *
 * Seeds the initial system users for RPITSSVR EADMS.
 * Each user has a unique 'username' for dual login (username OR email).
 *
 * Default usernames & emails:
 *   Admin (IT)     → admin      / admin@rpitssvr.edu.kh
 *   Director       → director   / director@rpitssvr.edu.kh
 *   Head Dept      → head.it    / head.it@rpitssvr.edu.kh
 *   Admin Staff    → admin.staff / admin.staff@rpitssvr.edu.kh
 *   Staff          → staff.it   / staff.it@rpitssvr.edu.kh
 *
 * SECURITY NOTE:
 *   Default passwords MUST be changed immediately in production!
 */
class UserSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole      = Role::where('role_name', 'admin')->firstOrFail();
        $directorRole   = Role::where('role_name', 'director')->firstOrFail();
        $headRole       = Role::where('role_name', 'head_dept')->firstOrFail();
        $adminStaffRole = Role::where('role_name', 'admin_staff')->firstOrFail();
        $staffRole      = Role::where('role_name', 'staff')->firstOrFail();

        $adminDept = Department::where('code', 'ADMIN')->first();
        $itDept    = Department::where('code', 'IT-SW')->first();

        $users = [
            // ─── 1. IT System Admin ──────────────────────────────────────
            [
                'role_id'       => $adminRole->role_id,
                'department_id' => $adminDept?->department_id,
                'name'          => 'ណៃ សុភារ័ត្ន',
                'username'      => 'admin',
                'email'         => 'admin@rpitssvr.edu.kh',
                'password'      => Hash::make('Rpitssvr@2026!'),
                'phone'         => '012-000-001',
                'position'      => 'អ្នកគ្រប់គ្រងប្រព័ន្ធ',
                'status'        => 'active',
            ],

            // ─── 2. Institute Director ──────────────────────────────────
            [
                'role_id'       => $directorRole->role_id,
                'department_id' => $adminDept?->department_id,
                'name'          => 'ហេង ពិសាល',
                'username'      => 'director',
                'email'         => 'director@rpitssvr.edu.kh',
                'password'      => Hash::make('Rpitssvr@2026!'),
                'phone'         => '012-000-009',
                'position'      => 'នាយកវិទ្យាស្ថាន',
                'status'        => 'active',
            ],

            // ─── 3. Head of Department ──────────────────────────────────
            [
                'role_id'       => $headRole->role_id,
                'department_id' => $itDept?->department_id,
                'name'          => 'សុខ វិចិត្រ',
                'username'      => 'head.it',
                'email'         => 'head.it@rpitssvr.edu.kh',
                'password'      => Hash::make('Rpitssvr@2026!'),
                'phone'         => '012-000-002',
                'position'      => 'ប្រធានដេប៉ាតឺម៉ង់ IT',
                'status'        => 'active',
            ],

            // ─── 4. Admin Staff ─────────────────────────────────────────
            [
                'role_id'       => $adminStaffRole->role_id,
                'department_id' => $adminDept?->department_id,
                'name'          => 'ចន្ទ្រ ភក្ដី',
                'username'      => 'admin.staff',
                'email'         => 'admin.staff@rpitssvr.edu.kh',
                'password'      => Hash::make('Rpitssvr@2026!'),
                'phone'         => '012-000-003',
                'position'      => 'មន្ត្រីរដ្ឋបាល',
                'status'        => 'active',
            ],

            // ─── 5. General Staff ───────────────────────────────────────
            [
                'role_id'       => $staffRole->role_id,
                'department_id' => $itDept?->department_id,
                'name'          => 'សៅ ឧត្តម',
                'username'      => 'staff.it',
                'email'         => 'staff.it@rpitssvr.edu.kh',
                'password'      => Hash::make('Rpitssvr@2026!'),
                'phone'         => '012-000-004',
                'position'      => 'លោកគ្រូ',
                'status'        => 'active',
            ],
        ];

        foreach ($users as $userData) {
            User::updateOrCreate(
                ['username' => $userData['username']],
                $userData
            );
        }

        // ─── Console Output ──────────────────────────────────────────────
        $this->command->newLine();
        $this->command->warn('⚠️  DEFAULT CREDENTIALS (Change immediately in production!):');
        $this->command->table(
            ['Role', 'Username', 'Email', 'Default Password'],
            [
                ['admin',       'admin',       'admin@rpitssvr.edu.kh',        'Rpitssvr@2026!'],
                ['director',    'director',    'director@rpitssvr.edu.kh',     'Rpitssvr@2026!'],
                ['head_dept',   'head.it',     'head.it@rpitssvr.edu.kh',      'Rpitssvr@2026!'],
                ['admin_staff', 'admin.staff', 'admin.staff@rpitssvr.edu.kh',  'Rpitssvr@2026!'],
                ['staff',       'staff.it',    'staff.it@rpitssvr.edu.kh',     'Rpitssvr@2026!'],
            ]
        );
        $this->command->newLine();
        $this->command->info('💡  Dual Login: Users can log in using USERNAME or EMAIL.');
        $this->command->info('✅  Users seeded: ' . count($users) . ' users created/updated.');
    }
}
