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
        Schema::table('announcement_event_clicks', function (Blueprint $table) {
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->morphs('clickable');
            $table->timestamp('clicked_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('announcement_event_clicks', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropMorphs('clickable');
            $table->dropColumn('clicked_at');
        });
    }
};
