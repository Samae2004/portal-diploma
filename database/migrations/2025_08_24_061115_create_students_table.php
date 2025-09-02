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
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            
            // Foreign key to users table
            $table->foreignId('user_id')
                  ->unique()
                  ->constrained('users')
                  ->onDelete('cascade');
            
            // Personal Information
            $table->string('last_name');
            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('extension_name')->nullable(); // Jr., Sr., III, etc.
            
            // Contact Information
            $table->string('contact_number');
            $table->string('email_address');
            
            // Address Information
            $table->string('street_no')->nullable();
            $table->string('street_address');
            $table->string('barangay');
            $table->string('municipality_city');
            $table->string('district_province');
            
            // Personal Details
            $table->enum('sex', ['Male', 'Female']);
            $table->date('date_of_birth');
            $table->integer('age');
            $table->enum('civil_status', ['Single', 'Married', 'Divorced', 'Widowed']);
            $table->string('highest_grade_completed');
            $table->string('nationality')->default('Filipino');
             
            // Foreign key to sections table
            $table->foreignId('section_id')
                  ->constrained('sections')
                  ->onDelete('restrict');
            
            $table->timestamps();
            
            // Indexes
            $table->index('section_id');
            $table->index('last_name');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};