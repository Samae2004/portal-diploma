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
        Schema::table('project_files', function (Blueprint $table) {
            $table->string('original_name')->nullable()->after('file_path');
            $table->string('file_name')->nullable()->after('original_name');
            $table->unsignedBigInteger('file_size')->nullable()->after('file_name');
            $table->string('file_type')->nullable()->after('file_size');
            $table->string('mime_type')->nullable()->after('file_type');
            $table->text('description')->nullable()->after('mime_type');
            $table->unsignedInteger('download_count')->default(0)->after('description');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('project_files', function (Blueprint $table) {
            $table->dropColumn(['download_count', 'description', 'mime_type', 'file_type', 'file_size', 'file_name', 'original_name']);
        });
    }
};
