<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE user_profiles MODIFY COLUMN employment_type ENUM('មន្ត្រីរាជការ', 'មន្ត្រីកិច្ចសន្យា', 'គ្រូកិច្ចសន្យា', 'បុគ្គលិកអចិន្ត្រៃយ៍') NOT NULL DEFAULT 'មន្ត្រីរាជការ'");
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::table('user_profiles')
                ->where('employment_type', 'មន្ត្រីកិច្ចសន្យា')
                ->update(['employment_type' => 'គ្រូកិច្ចសន្យា']);

            DB::statement("ALTER TABLE user_profiles MODIFY COLUMN employment_type ENUM('មន្ត្រីរាជការ', 'គ្រូកិច្ចសន្យា', 'បុគ្គលិកអចិន្ត្រៃយ៍') NOT NULL DEFAULT 'មន្ត្រីរាជការ'");
        }
    }
};
