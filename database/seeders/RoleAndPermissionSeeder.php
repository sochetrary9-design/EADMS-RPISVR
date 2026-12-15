<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\Permission;
use Illuminate\Database\Seeder;

/**
 * RoleAndPermissionSeeder
 *
 * Seeds the 5 hierarchical roles of the RPITSSVR EADMS system and all granular
 * permissions, then assigns the correct permission set to each role.
 *
 * Role Hierarchy (most → least privileged):
 *   1. Super Admin      — Full system access, cannot be restricted
 *   2. Admin            — Manage users, categories, departments; all document actions
 *   3. Document Manager — Full document CRUD, approve/reject, generate reports
 *   4. Staff            — Create drafts, upload files, view own department documents
 *   5. Viewer           — Read-only access to approved public/normal documents
 */
class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        // =====================================================
        // STEP 1: Create all permission records
        // =====================================================
        $permissionGroups = [
            'document' => [
                ['permission_name' => 'document.view',     'description' => 'View document list and detail'],
                ['permission_name' => 'document.create',   'description' => 'Register a new document'],
                ['permission_name' => 'document.edit',     'description' => 'Edit existing document metadata'],
                ['permission_name' => 'document.delete',   'description' => 'Soft-delete a document'],
                ['permission_name' => 'document.download', 'description' => 'Download document attachments'],
                ['permission_name' => 'document.approve',  'description' => 'Approve a pending document'],
                ['permission_name' => 'document.reject',   'description' => 'Reject a pending document with remarks'],
                ['permission_name' => 'document.archive',  'description' => 'Move an approved document to archived'],
                ['permission_name' => 'document.restore',  'description' => 'Restore a soft-deleted document'],
            ],
            'user' => [
                ['permission_name' => 'user.view',         'description' => 'View user list and profiles'],
                ['permission_name' => 'user.create',       'description' => 'Create new user accounts'],
                ['permission_name' => 'user.edit',         'description' => 'Edit user accounts and status'],
                ['permission_name' => 'user.delete',       'description' => 'Deactivate or delete user accounts'],
                ['permission_name' => 'user.manage_roles', 'description' => 'Assign or change user roles'],
            ],
            'department' => [
                ['permission_name' => 'department.view',   'description' => 'View department list'],
                ['permission_name' => 'department.create', 'description' => 'Create new departments'],
                ['permission_name' => 'department.edit',   'description' => 'Edit department information'],
                ['permission_name' => 'department.delete', 'description' => 'Deactivate departments'],
            ],
            'category' => [
                ['permission_name' => 'category.view',     'description' => 'View document categories'],
                ['permission_name' => 'category.create',   'description' => 'Create document categories'],
                ['permission_name' => 'category.edit',     'description' => 'Edit document categories'],
                ['permission_name' => 'category.delete',   'description' => 'Delete document categories'],
            ],
            'report' => [
                ['permission_name' => 'report.view',       'description' => 'View generated reports'],
                ['permission_name' => 'report.generate',   'description' => 'Generate management reports'],
                ['permission_name' => 'report.export',     'description' => 'Export reports to PDF/Excel'],
            ],
            'log' => [
                ['permission_name' => 'log.view',          'description' => 'View system audit logs'],
            ],
            'system' => [
                ['permission_name' => 'system.settings',   'description' => 'Modify system-wide settings'],
                ['permission_name' => 'system.roles',      'description' => 'Manage roles and permissions matrix'],
            ],
        ];

        $createdPermissions = [];
        foreach ($permissionGroups as $group => $permissions) {
            foreach ($permissions as $perm) {
                $permission = Permission::firstOrCreate(
                    ['permission_name' => $perm['permission_name']],
                    [
                        'group'       => $group,
                        'description' => $perm['description'],
                    ]
                );
                $createdPermissions[$perm['permission_name']] = $permission->permission_id;
            }
        }

        $this->command->info('✅  Permissions seeded: ' . count($createdPermissions) . ' permissions.');

        // =====================================================
        // STEP 2: Create all roles
        // =====================================================
        $roles = [
            [
                'role_name'   => 'admin',
                'description' => 'អ្នកគ្រប់គ្រងប្រព័ន្ធ',
                'is_system'   => true,
            ],
            [
                'role_name'   => 'director',
                'description' => 'នាយកវិទ្យាស្ថាន',
                'is_system'   => true,
            ],
            [
                'role_name'   => 'deputy_director',
                'description' => 'នាយករង',
                'is_system'   => true,
            ],
            [
                'role_name'   => 'head_dept',
                'description' => 'ប្រធានការិយាល័យ / ប្រធានដេប៉ាតឺម៉ង់',
                'is_system'   => true,
            ],
            [
                'role_name'   => 'admin_staff',
                'description' => 'មន្ត្រីរដ្ឋបាល',
                'is_system'   => true,
            ],
            [
                'role_name'   => 'staff',
                'description' => 'លោកគ្រូ-អ្នកគ្រូ / មន្ត្រីទូទៅ',
                'is_system'   => false,
            ],
        ];

        // Clear existing roles to avoid conflicts when refreshing
        Role::query()->delete();

        foreach ($roles as $roleData) {
            Role::create($roleData);
        }

        $this->command->info('✅  Roles seeded: ' . count($roles) . ' roles.');

        // =====================================================
        // STEP 3: Assign permissions to each role
        // =====================================================
        $getIds = fn (array $slugs) => array_values(
            array_intersect_key($createdPermissions, array_flip($slugs))
        );

        // admin — gets ALL permissions (IT System Administrator)
        $adminRole = Role::where('role_name', 'admin')->first();
        $adminRole?->permissions()->sync(array_values($createdPermissions));

        // director & deputy_director — full view + approve/reject/archive across all departments; no user/system management
        $leadershipPermIds = $getIds([
            'document.view', 'document.download', 'document.approve', 'document.reject', 'document.archive',
            'category.view',
            'department.view',
            'report.view', 'report.generate', 'report.export',
            'log.view',
        ]);
        $director = Role::where('role_name', 'director')->first();
        $director?->permissions()->sync($leadershipPermIds);

        $deputyDirector = Role::where('role_name', 'deputy_director')->first();
        $deputyDirector?->permissions()->sync($leadershipPermIds);

        // head_dept — manages own department docs, approves/rejects, reports
        $headDept = Role::where('role_name', 'head_dept')->first();
        $headDept?->permissions()->sync($getIds([
            'document.view', 'document.create', 'document.edit', 'document.delete',
            'document.download', 'document.approve', 'document.reject', 'document.archive',
            'category.view',
            'department.view',
            'report.view', 'report.generate', 'report.export',
            'log.view',
        ]));

        // admin_staff — manages users, docs, but no system settings
        $adminStaff = Role::where('role_name', 'admin_staff')->first();
        $adminStaff?->permissions()->sync($getIds([
            'document.view', 'document.create', 'document.edit', 'document.delete',
            'document.download', 'document.archive', 'document.restore',
            'user.view', 'user.create', 'user.edit', 'user.delete',
            'department.view', 'department.create', 'department.edit',
            'category.view', 'category.create', 'category.edit',
            'report.view', 'report.generate',
            'log.view',
        ]));

        // staff — create drafts, upload, view and download in own department
        $staff = Role::where('role_name', 'staff')->first();
        $staff?->permissions()->sync($getIds([
            'document.view', 'document.create', 'document.edit', 'document.download',
            'category.view',
            'department.view',
        ]));

        $this->command->info('✅  Role-Permission assignments completed.');
    }
}
