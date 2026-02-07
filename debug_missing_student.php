<?php

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Http\Request;
use Illuminate\Foundation\Application;
use Illuminate\Contracts\Console\Kernel;
use App\Models\Student;
use App\Models\User;

// Bootstrap Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

echo "Checking Students in Database\n";
echo "=============================\n\n";

try {
    // Get all students with their user data
    $students = Student::with('user')->get();

    echo "Total students found: " . $students->count() . "\n\n";

    if ($students->count() > 0) {
        echo "Student List:\n";
        echo "-------------\n";
        foreach ($students as $student) {
            echo "ID: {$student->student_id}\n";
            echo "Name: {$student->first_name} {$student->last_name}\n";
            echo "Email: {$student->email_address}\n";
            echo "User Name: " . ($student->user ? $student->user->name : 'No user linked') . "\n";
            echo "Section ID: {$student->section_id}\n";
            echo "---\n";
        }
    } else {
        echo "No students found in database.\n";
    }

    // Check for Maria specifically
    echo "\nSearching for Maria:\n";
    $mariaStudents = Student::where('first_name', 'LIKE', '%Maria%')
        ->orWhere('last_name', 'LIKE', '%Maria%')
        ->orWhere('email_address', 'LIKE', '%maria%')
        ->get();

    if ($mariaStudents->count() > 0) {
        echo "Found " . $mariaStudents->count() . " Maria-related records:\n";
        foreach ($mariaStudents as $student) {
            echo "- {$student->first_name} {$student->last_name} ({$student->email_address})\n";
        }
    } else {
        echo "No Maria-related records found.\n";
    }

    // Check for Reyes
    echo "\nSearching for Reyes:\n";
    $reyesStudents = Student::where('first_name', 'LIKE', '%Reyes%')
        ->orWhere('last_name', 'LIKE', '%Reyes%')
        ->orWhere('email_address', 'LIKE', '%reyes%')
        ->get();

    if ($reyesStudents->count() > 0) {
        echo "Found " . $reyesStudents->count() . " Reyes-related records:\n";
        foreach ($reyesStudents as $student) {
            echo "- {$student->first_name} {$student->last_name} ({$student->email_address})\n";
        }
    } else {
        echo "No Reyes-related records found.\n";
    }

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

echo "\nTest CSV Content:\n";
echo "=================\n";
$csvFile = __DIR__ . '/simple_test_students.csv';
if (file_exists($csvFile)) {
    $content = file_get_contents($csvFile);
    echo $content . "\n";
} else {
    echo "CSV file not found.\n";
}
