<?php

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Foundation\Application;
use Illuminate\Contracts\Console\Kernel;
use App\Models\Student;
use App\Models\User;

// Bootstrap Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

echo "Checking for Maria Reyes in Database\n";
echo "=====================================\n\n";

try {
    // Check for Maria Reyes specifically
    $mariaReyes = Student::where('first_name', 'Maria')
        ->where('last_name', 'Reyes')
        ->first();

    if ($mariaReyes) {
        echo "✓ Maria Reyes found in database:\n";
        echo "  - Student ID: {$mariaReyes->student_id}\n";
        echo "  - Full Name: {$mariaReyes->first_name} {$mariaReyes->last_name}\n";
        echo "  - Email: {$mariaReyes->email_address}\n";
        echo "  - Section: " . ($mariaReyes->section ? $mariaReyes->section->name : 'No section') . "\n";
        echo "  - User linked: " . ($mariaReyes->user ? 'Yes' : 'No') . "\n";
    } else {
        echo "✗ Maria Reyes NOT found in database\n";
    }

    // Check all students with first name Maria
    echo "\nAll students with first name 'Maria':\n";
    $marias = Student::where('first_name', 'Maria')->get();
    if ($marias->count() > 0) {
        foreach ($marias as $maria) {
            echo "  - {$maria->first_name} {$maria->last_name} ({$maria->email_address})\n";
        }
    } else {
        echo "  No students found with first name 'Maria'\n";
    }

    // Check all students with last name Reyes
    echo "\nAll students with last name 'Reyes':\n";
    $reyeses = Student::where('last_name', 'Reyes')->get();
    if ($reyeses->count() > 0) {
        foreach ($reyeses as $reyes) {
            echo "  - {$reyes->first_name} {$reyes->last_name} ({$reyes->email_address})\n";
        }
    } else {
        echo "  No students found with last name 'Reyes'\n";
    }

    // Check CSV files that contain Maria Reyes
    echo "\nChecking CSV files for Maria Reyes:\n";
    $csvFiles = [
        'complete_student_template.csv',
        'public/templates/student_template.csv',
        'students_data.csv'
    ];

    foreach ($csvFiles as $csvFile) {
        $filePath = __DIR__ . '/' . $csvFile;
        if (file_exists($filePath)) {
            $content = file_get_contents($filePath);
            if (strpos($content, 'Reyes,Maria') !== false) {
                echo "  ✓ Maria Reyes found in: $csvFile\n";
            } else {
                echo "  ✗ Maria Reyes NOT found in: $csvFile\n";
            }
        } else {
            echo "  ✗ File not found: $csvFile\n";
        }
    }

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

echo "\nPossible reasons why Maria Reyes is missing:\n";
echo "1. Wrong CSV file was uploaded (Maria Reyes is in complete_student_template.csv, not simple_test_students.csv)\n";
echo "2. Import failed due to duplicate email or validation error\n";
echo "3. Section 'BSCS 3B' doesn't exist in database\n";
echo "4. Database transaction rolled back due to error\n";
echo "5. User account creation failed\n";
