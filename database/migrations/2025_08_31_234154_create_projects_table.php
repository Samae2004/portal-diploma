<?php

// AL's Project Table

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
        Schema::create('projects', function (Blueprint $table) {
            $table->id(); // PK
            $table->string('name');
            $table->text('description')->nullable();

            // references
            $table->unsignedBigInteger('teacher_subject_id');
            $table->unsignedBigInteger('student_id')->nullable();

            $table->boolean('is_recorded')->default(false);

            $table->timestamps();

            // foreign keys (ensure referenced tables exist)
            $table->foreign('teacher_subject_id')
                  ->references('id')
                  ->on('teacher_subjects')
                  ->onDelete('cascade');

            $table->foreign('student_id')
                  ->references('id')
                  ->on('users')   // ✅ fix: reference users instead of students
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // drop foreign keys first (safe rollback)
        Schema::table('projects', function (Blueprint $table) {
            $table->dropForeign(['teacher_subject_id']);
            $table->dropForeign(['student_id']);
        });

        Schema::dropIfExists('projects');
    } 
};
