<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * DatabaseSeeder
 *
 * Master seeder for the RPITSSVR Electronic Administrative Document Management System.
 * Executes all seeders in strict dependency order:
 *
 *   1. DepartmentSeeder         — No foreign key dependencies
 *   2. RoleAndPermissionSeeder  — No foreign key dependencies
 *   3. DocumentCategorySeeder   — No foreign key dependencies
 *   4. UserSeeder               — Requires roles & departments
 *
 * Run via: php artisan db:seed
 * Reset & reseed via: php artisan migrate:fresh --seed
 */
class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->command->info('');
        $this->command->info('╔════════════════════════════════════════════════════╗');
        $this->command->info('║   RPITSSVR EADMS — Database Initialization          ║');
        $this->command->info('║   Techo Sen Svay Rieng Regional Polytechnic        ║');
        $this->command->info('╚════════════════════════════════════════════════════╝');
        $this->command->info('');

        $this->call([
            DepartmentSeeder::class,
            RoleAndPermissionSeeder::class,
            DocumentCategorySeeder::class,
            UserSeeder::class,
        ]);

        $this->command->info('');
        $this->command->info('🎉  Database seeding completed successfully!');
        $this->command->info('    RPITSSVR EADMS is ready for use.');
        $this->command->info('');
    }
}
