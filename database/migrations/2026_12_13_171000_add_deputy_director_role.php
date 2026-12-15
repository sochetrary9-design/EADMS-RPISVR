<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Add the deputy_director (នាយករង) leadership role and mirror director permissions.
     */
    public function up(): void
    {
        $now = now();

        $existingRoleId = DB::table('roles')
            ->where('role_name', 'deputy_director')
            ->value('role_id');

        if (!$existingRoleId) {
            $existingRoleId = DB::table('roles')->insertGetId([
                'role_name'   => 'deputy_director',
                'description' => 'នាយករង',
                'is_system'   => true,
                'created_at'  => $now,
                'updated_at'  => $now,
            ]);
        } else {
            DB::table('roles')
                ->where('role_id', $existingRoleId)
                ->update([
                    'description' => 'នាយករង',
                    'is_system'   => true,
                    'updated_at'  => $now,
                ]);
        }

        $permissionSlugs = [
            'document.view',
            'document.download',
            'document.approve',
            'document.reject',
            'document.archive',
            'category.view',
            'department.view',
            'report.view',
            'report.generate',
            'report.export',
            'log.view',
        ];

        $permissionIds = DB::table('permissions')
            ->whereIn('permission_name', $permissionSlugs)
            ->pluck('permission_id');

        foreach ($permissionIds as $permissionId) {
            $exists = DB::table('role_permissions')
                ->where('role_id', $existingRoleId)
                ->where('permission_id', $permissionId)
                ->exists();

            if (!$exists) {
                DB::table('role_permissions')->insert([
                    'role_id'       => $existingRoleId,
                    'permission_id' => $permissionId,
                    'created_at'    => $now,
                    'updated_at'    => $now,
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $roleId = DB::table('roles')
            ->where('role_name', 'deputy_director')
            ->value('role_id');

        if ($roleId) {
            DB::table('role_permissions')->where('role_id', $roleId)->delete();
            DB::table('roles')->where('role_id', $roleId)->delete();
        }
    }
};
