<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('user_profiles', function (Blueprint $table) {
            if (!Schema::hasColumn('user_profiles', 'full_name_en')) {
                $table->string('full_name_en', 150)->nullable()->after('employee_id')->comment('Full Name (English / Latin)');
            }
            if (!Schema::hasColumn('user_profiles', 'rank_or_grade')) {
                $table->string('rank_or_grade', 100)->nullable()->after('specialization')->comment('Rank / Civil Servant Grade');
            }
        });
    }

    public function down(): void
    {
        Schema::table('user_profiles', function (Blueprint $table) {
            $dropCols = [];
            if (Schema::hasColumn('user_profiles', 'full_name_en')) {
                $dropCols[] = 'full_name_en';
            }
            if (Schema::hasColumn('user_profiles', 'rank_or_grade')) {
                $dropCols[] = 'rank_or_grade';
            }
            if (!empty($dropCols)) {
                $table->dropColumn($dropCols);
            }
        });
    }
};
