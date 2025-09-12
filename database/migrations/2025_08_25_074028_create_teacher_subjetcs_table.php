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
      Schema::create('teacher_subjects', function (Blueprint $table) {
    $table->id();

    // Foreign key to users (only teachers will be allowed logically)
    $table->foreignId('teacher_id')->constrained('users')->onDelete('cascade');

    // Foreign key to subjects
    $table->foreignId('subject_id')->constrained('subjects')->onDelete('cascade');

    // Foreign key to sections
    $table->foreignId('section_id')->constrained('sections')->onDelete('cascade');

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teacher_subjects');
    }
};
    