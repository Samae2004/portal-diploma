<?php

require_once 'vendor/autoload.php';

use App\Models\Student;
use App\Models\User;

try {
    // Check if students were created with correct age
    $students = Student::whereIn('student_id', ['STU001', 'STU002', 'STU003'])->get();

    echo "Checking imported students:\n\n";

    foreach ($students as $student) {
        echo "Student ID: {$student->student_id}\n";
        echo "Name: {$student->first_name} {$student->last_name}\n";
        echo "Age: {$student->age}\n";
        echo "Date of Birth: {$student->date_of_birth}\n";
        echo "Expected Age: 18\n";
        echo "Age Correct: " . ($student->age == 18 ? 'YES' : 'NO') . "\n";
        echo "---\n";
    }

    if ($students->count() == 0) {
        echo "No students found with IDs STU001, STU002, STU003\n";
    }

} catch (Exception $e) {
    echo "Error checking results: " . $e->getMessage() . "\n";
}
