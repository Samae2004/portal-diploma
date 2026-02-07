<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$studentCount = \App\Models\Student::count();
$userCount = \App\Models\User::count();

echo "Students in database: $studentCount\n";
echo "Users in database: $userCount\n";

$students = \App\Models\Student::all();
foreach ($students as $student) {
    echo "Student: {$student->first_name} {$student->last_name} (ID: {$student->student_id})\n";
}
