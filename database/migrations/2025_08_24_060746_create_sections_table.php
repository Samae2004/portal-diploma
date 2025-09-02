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
        Schema::create('sections', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g., AGRAVANTE, AMPARADO
            $table->string('code', 1); // Single capital letter: H, K
            $table->string('batch'); // e.g., BATCH 9
            $table->timestamps();
            
            // Ensure unique combinations
            $table->unique(['code', 'batch']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sections');
    }
};