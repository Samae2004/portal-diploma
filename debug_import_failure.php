<?php

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Foundation\Application;
use Illuminate\Contracts\Console\Kernel;
use App\Models\Student;
use App\Models\User;
use App\Models\Section;

// Bootstrap Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

echo "Debugging Maria Reyes Import Failure\n";
echo "=====================================\n\n";

try {
    // Check if BSCS 3B section exists (Maria Reyes is assigned to BSCS 3B)
    echo "1. Checking if BSCS 3B section exists:\n";
    $bscs3b = Section::where('name', 'BSCS 3B')->orWhere('code', 'BSCS 3B')->first();
    if ($bscs3b) {
        echo "   ✓ BSCS 3B section exists (ID: {$bscs3b->id}, Name: {$bscs3b->name}, Code: {$bscs3b->code})\n";
    } else {
        echo "   ✗ BSCS 3B section does NOT exist\n";
        echo "   Available sections:\n";
        $sections = Section::all();
        foreach ($sections as $section) {
            echo "     - ID: {$section->id}, Name: {$section->name}, Code: {$section->code}, Batch: {$section->batch}\n";
        }
    }

    // Check if Maria Reyes email already exists
    echo "\n2. Checking for duplicate email (maria.reyes@example.com):\n";
    $existingUser = User::where('email', 'maria.reyes@example.com')->first();
    if ($existingUser) {
        echo "   ✗ Email already exists in users table (User ID: {$existingUser->id}, Name: {$existingUser->name})\n";
    } else {
        echo "   ✓ Email not found in users table\n";
    }

    $existingStudent = Student::where('email_address', 'maria.reyes@example.com')->first();
    if ($existingStudent) {
        echo "   ✗ Email already exists in students table (Student ID: {$existingStudent->student_id}, Name: {$existingStudent->first_name} {$existingStudent->last_name})\n";
    } else {
        echo "   ✓ Email not found in students table\n";
    }

    // Check if student ID already exists
    echo "\n3. Checking for duplicate student ID (5566778899):\n";
    $existingStudentId = Student::where('student_id', '5566778899')->first();
    if ($existingStudentId) {
        echo "   ✗ Student ID already exists (Name: {$existingStudentId->first_name} {$existingStudentId->last_name})\n";
    } else {
        echo "   ✓ Student ID not found\n";
    }

    // Check if contact number already exists
    echo "\n4. Checking for duplicate contact number (09955667788):\n";
    $existingContact = Student::where('contact_number', '09955667788')->first();
    if ($existingContact) {
        echo "   ✗ Contact number already exists (Name: {$existingContact->first_name} {$existingContact->last_name})\n";
    } else {
        echo "   ✓ Contact number not found\n";
    }

    // Check CSV file content
    echo "\n5. Verifying CSV file content:\n";
    $csvFile = __DIR__ . '/public/templates/student_template.csv';
    if (file_exists($csvFile)) {
        $content = file_get_contents($csvFile);
        $lines = explode("\n", trim($content));
        echo "   CSV file has " . count($lines) . " lines\n";

        // Check if Maria Reyes is in the CSV
        if (strpos($content, 'Reyes,Maria') !== false) {
            echo "   ✓ Maria Reyes found in CSV file\n";

            // Show the exact line
            foreach ($lines as $line) {
                if (strpos($line, 'Reyes,Maria') !== false) {
                    echo "   Line content: $line\n";
                    break;
                }
            }
        } else {
            echo "   ✗ Maria Reyes NOT found in CSV file\n";
        }
    } else {
        echo "   ✗ CSV file not found\n";
    }

    // Test the import class directly
    echo "\n6. Testing StudentsImport class:\n";
    try {
        $import = new \App\Imports\StudentsImport();
        echo "   ✓ StudentsImport class can be instantiated\n";

        if (method_exists($import, 'model')) {
            echo "   ✓ model() method exists\n";
        } else {
            echo "   ✗ model() method missing\n";
        }
    } catch (Exception $e) {
        echo "   ✗ Error with StudentsImport class: " . $e->getMessage() . "\n";
    }

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

echo "\nPossible reasons why Maria Reyes import failed:\n";
echo "1. BSCS 3B section doesn't exist in database\n";
echo "2. Email maria.reyes@example.com already exists\n";
echo "3. Student ID 5566778899 already exists\n";
echo "4. Contact number 09955667788 already exists\n";
echo "5. CSV file encoding or format issue\n";
echo "6. Laravel Excel import error\n";
echo "7. Database transaction rollback due to validation error\n";
