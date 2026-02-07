<?php

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Foundation\Application;
use Illuminate\Contracts\Console\Kernel;
use App\Models\Student;
use App\Models\Section;
use App\Models\User;

// Bootstrap Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

echo "Debugging Student Index Query\n";
echo "==============================\n\n";

try {
    // Check total students in database
    $totalStudents = Student::count();
    echo "Total students in database: {$totalStudents}\n\n";

    // Check Maria Reyes specifically
    $mariaReyes = Student::where('first_name', 'Maria')
        ->where('last_name', 'Reyes')
        ->with(['section', 'user'])
        ->first();

    if ($mariaReyes) {
        echo "Maria Reyes found:\n";
        echo "  - ID: {$mariaReyes->id}\n";
        echo "  - Student ID: {$mariaReyes->student_id}\n";
        echo "  - Full Name: {$mariaReyes->first_name} {$mariaReyes->last_name}\n";
        echo "  - Email: {$mariaReyes->email_address}\n";
        echo "  - Section ID: {$mariaReyes->section_id}\n";
        echo "  - User ID: {$mariaReyes->user_id}\n";

        // Check section relationship
        if ($mariaReyes->section) {
            echo "  - Section: {$mariaReyes->section->name} (ID: {$mariaReyes->section->id})\n";
        } else {
            echo "  - Section: NULL (missing relationship!)\n";
        }

        // Check user relationship
        if ($mariaReyes->user) {
            echo "  - User: {$mariaReyes->user->name} (ID: {$mariaReyes->user->id})\n";
        } else {
            echo "  - User: NULL (missing relationship!)\n";
        }
    } else {
        echo "Maria Reyes NOT found in database\n";
    }

    echo "\n--- Testing the same query as StudentManageController index ---\n\n";

    // Simulate the index query
    $query = Student::with(['section', 'user']);

    // Order by last name, then first name (same as controller)
    $query->orderBy('last_name', 'asc')->orderBy('first_name', 'asc');

    // Get all students (no pagination for debugging)
    $students = $query->get();

    echo "Query returned {$students->count()} students:\n\n";

    $foundMaria = false;
    foreach ($students as $student) {
        $fullName = trim($student->first_name . ' ' . ($student->middle_name ? $student->middle_name . ' ' : '') . $student->last_name);
        echo "  - {$fullName} (ID: {$student->id}, Student ID: {$student->student_id})\n";

        if ($student->first_name === 'Maria' && $student->last_name === 'Reyes') {
            $foundMaria = true;
            echo "    *** FOUND MARIA REYES ***\n";
        }
    }

    if (!$foundMaria) {
        echo "\n*** MARIA REYES NOT FOUND IN QUERY RESULTS ***\n";
    }

    // Check for students with missing relationships
    echo "\n--- Checking for students with missing relationships ---\n\n";

    $studentsWithMissingSection = Student::whereDoesntHave('section')->get();
    if ($studentsWithMissingSection->count() > 0) {
        echo "Students with missing section relationship:\n";
        foreach ($studentsWithMissingSection as $student) {
            $fullName = trim($student->first_name . ' ' . ($student->middle_name ? $student->middle_name . ' ' : '') . $student->last_name);
            echo "  - {$fullName} (Section ID: {$student->section_id})\n";
        }
    } else {
        echo "All students have section relationships\n";
    }

    $studentsWithMissingUser = Student::whereDoesntHave('user')->get();
    if ($studentsWithMissingUser->count() > 0) {
        echo "\nStudents with missing user relationship:\n";
        foreach ($studentsWithMissingUser as $student) {
            $fullName = trim($student->first_name . ' ' . ($student->middle_name ? $student->middle_name . ' ' : '') . $student->last_name);
            echo "  - {$fullName} (User ID: {$student->user_id})\n";
        }
    } else {
        echo "All students have user relationships\n";
    }

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

echo "\nPossible reasons why Maria Reyes is not showing in the all student page:\n";
echo "1. Missing section relationship (section_id points to non-existent section)\n";
echo "2. Missing user relationship (user_id points to non-existent user)\n";
echo "3. Section or user was deleted after student creation\n";
echo "4. Database foreign key constraint issues\n";
echo "5. Soft deleted records (if using soft deletes)\n";
