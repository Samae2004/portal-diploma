<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\ProjectFile;
use Illuminate\Support\Facades\DB;

echo "Fixing project file uploaders with correct users...\n\n";

// Get the correct users
$teacher = DB::table('users')->where('name', 'Teacher User')->first();
$student = DB::table('users')->where('name', 'Eliza Mae G. Econg')->first();

if (!$teacher || !$student) {
    echo "Error: Could not find teacher or student user.\n";
    exit(1);
}

echo "Teacher: {$teacher->name} (ID: {$teacher->id})\n";
echo "Student: {$student->name} (ID: {$student->id})\n\n";

// Get all project files
$files = ProjectFile::all();

if ($files->count() === 0) {
    echo "No project files found.\n";
    exit(0);
}

// Assign files: let's say first 2 files by teacher, last 3 by student
$teacherFiles = $files->take(2);
$studentFiles = $files->skip(2);

echo "Assigning files:\n";

foreach ($teacherFiles as $file) {
    $file->update(['uploaded_by' => $teacher->id]);
    echo "File ID {$file->id}: Assigned to Teacher ({$teacher->name})\n";
}

foreach ($studentFiles as $file) {
    $file->update(['uploaded_by' => $student->id]);
    echo "File ID {$file->id}: Assigned to Student ({$student->name})\n";
}

echo "\nFix completed! Updated {$files->count()} files.\n";
