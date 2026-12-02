<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('user_profiles', function (Blueprint $table) {
            $table->id('profile_id');
            $table->unsignedBigInteger('user_id')->unique();
            
            $table->string('employee_id')->unique()->comment('អត្តលេខមន្ត្រី/គ្រូ');
            $table->string('phone')->nullable();
            $table->string('address')->nullable();
            $table->date('date_of_birth')->nullable();
            
            $table->enum('gender', ['Male', 'Female'])->default('Male');
            $table->string('highest_degree')->nullable()->comment('កម្រិតវប្បធម៌');
            $table->string('specialization')->nullable()->comment('ជំនាញឯកទេស');
            
            $table->enum('employment_type', ['មន្ត្រីរាជការ', 'គ្រូកិច្ចសន្យា', 'បុគ្គលិកអចិន្ត្រៃយ៍'])->default('មន្ត្រីរាជការ');
            $table->date('join_date')->nullable();
            
            $table->string('avatar')->nullable()->comment('path to profile photo');
            $table->string('cv_file')->nullable()->comment('path to CV/Degree PDF');
            
            $table->timestamps();
            
            $table->foreign('user_id')
                  ->references('user_id')
                  ->on('users')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_profiles');
    }
};
