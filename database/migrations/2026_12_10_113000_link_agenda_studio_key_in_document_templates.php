<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('document_templates')
            ->where(function ($q) {
                $q->where('title', 'LIKE', '%របៀបវារៈ%')
                  ->orWhere('title', 'LIKE', '%Agenda%');
            })
            ->where(function ($q) {
                $q->whereNull('studio_key')
                  ->orWhere('studio_key', '');
            })
            ->update(['studio_key' => 'agenda']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('document_templates')
            ->where('studio_key', 'agenda')
            ->update(['studio_key' => null]);
    }
};
