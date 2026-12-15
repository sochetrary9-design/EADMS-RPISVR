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
                $q->where('title', 'LIKE', '%អញ្ជើញប្រជុំ%')
                  ->orWhere('title', 'LIKE', '%អញ្ជើញ%')
                  ->orWhere('title', 'LIKE', '%Invitation%');
            })
            ->where(function ($q) {
                $q->whereNull('studio_key')
                  ->orWhere('studio_key', '');
            })
            ->update(['studio_key' => 'invitation_letter']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('document_templates')
            ->where('studio_key', 'invitation_letter')
            ->update(['studio_key' => null]);
    }
};
