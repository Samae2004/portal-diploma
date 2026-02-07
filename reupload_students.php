<?php

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Foundation\Application;
use Illuminate\Contracts\Console\Kernel;
use App\Models\Student;
use App\Models\User;
use App\Models\Section;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\StudentsImport;

// Bootstrap Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

echo "Re-uploading Students CSV\n";
echo "=========================\n\n";

try {
    // Path to the CSV file
    $csvPath = __DIR__ . '/public/templates/student_template.csv';

    if (!file_exists($csvPath)) {
        echo "✗ CSV file not found at: {$csvPath}\n";
        echo "Please ensure the student_template.csv file exists in public/templates/\n";
        return;
    }

    echo "✓ Found CSV file: {$csvPath}\n";

    // Check CSV content
    $csvContent = file_get_contents($csvPath);
    $lines = explode("\n", trim($csvContent));
    echo "✓ CSV has " . count($lines) . " lines\n";

    // Show first few lines for verification
    echo "\nFirst 3 lines of CSV:\n";
    for ($i = 0; $i < min(3, count($lines)); $i++) {
        echo "  " . ($i + 1) . ": " . trim($lines[$i]) . "\n";
    }

    // Check if BSCS 3B section exists
    $bscs3bSection = Section::where('name', 'BSCS 3B')->first();
    if (!$bscs3bSection) {
        echo "\n✗ BSCS 3B section not found! Creating it...\n";

        $bscs3bSection = Section::create([
            'name' => 'BSCS 3B',
            'code' => 'BSCS 3B',
            'batch' => '2024-2025',
            'description' => 'Bachelor of Science in Computer Science - Section 3B'
        ]);

        echo "✓ Created BSCS 3B section (ID: {$bscs3bSection->id})\n";
    } else {
        echo "\n✓ BSCS 3B section exists (ID: {$bscs3bSection->id})\n";
    }

    // Check current students count
    $studentsBefore = Student::count();
    echo "\nStudents in database before import: {$studentsBefore}\n";

    // Import the CSV using Laravel Excel
    echo "\nStarting import...\n";
    $import = new StudentsImport();
    Excel::import($import, $csvPath);

    $results = $import->getResults();

    // Check students count after import
    $studentsAfter = Student::count();
    echo "\nStudents in database after import: {$studentsAfter}\n";

    $message = "Import completed. ";
    $message .= "Successful: {$results['successful']}, ";
    $message .= "Duplicates: {$results['duplicates']}, ";
    $message .= "Errors: {$results['errors']}";

    echo "\n" . $message . "\n";

    if ($results['errors'] > 0) {
        echo "\nError details:\n" . implode("\n", $results['errors_list']) . "\n";
    }

    // Verify Maria Reyes was imported
    $mariaReyes = Student::where('first_name', 'Maria')
        ->where('last_name', 'Reyes')
        ->with(['section', 'user'])
        ->first();

    if ($mariaReyes) {
        echo "\n✓ Maria Reyes found in database:\n";
        echo "  - ID: {$mariaReyes->id}\n";
        echo "  - Student ID: {$mariaReyes->student_id}\n";
        echo "  - Full Name: {$mariaReyes->first_name} {$mariaReyes->last_name}\n";
        echo "  - Email: {$mariaReyes->email_address}\n";
        echo "  - Section: " . ($mariaReyes->section ? $mariaReyes->section->name : 'NULL') . "\n";
        echo "  - User: " . ($mariaReyes->user ? $mariaReyes->user->name : 'NULL') . "\n";
    } else {
        echo "\n✗ Maria Reyes NOT found in database after import!\n";
    }

} catch (Exception $e) {
    echo "Error during re-upload: " . $e->getMessage() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
}
