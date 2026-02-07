<?php

require_once __DIR__ . '/vendor/autoload.php';

// Bootstrap Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Imports\StudentsImport;
use Illuminate\Support\Facades\DB;

echo "Testing Batch Upload Fix\n";
echo "========================\n\n";

// Test with the user's data CSV
$csvFile = __DIR__ . '/test_user_data.csv';

if (!file_exists($csvFile)) {
    echo "❌ Test CSV file not found: $csvFile\n";
    exit(1);
}

echo "✅ Test CSV file found\n";

// Read the CSV manually to simulate the controller
$handle = fopen($csvFile, 'r');
if ($handle === false) {
    echo "❌ Could not open CSV file\n";
    exit(1);
}

// Read header
$headers = fgetcsv($handle);
if ($headers === false) {
    echo "❌ Could not read header row\n";
    fclose($handle);
    exit(1);
}

echo "✅ Headers read: " . implode(', ', $headers) . "\n";

// Read first data row
$row = fgetcsv($handle);
if ($row === false) {
    echo "❌ Could not read data row\n";
    fclose($handle);
    exit(1);
}

fclose($handle);

// Convert to associative array
$data = [];
foreach ($headers as $index => $header) {
    $data[$header] = $row[$index] ?? '';
}

echo "✅ Data row converted to array\n";
echo "Data: " . json_encode($data) . "\n\n";

// Test the import
$import = new StudentsImport('student');

try {
    DB::beginTransaction();

    $result = $import->model($data);

    if ($result) {
        echo "✅ Import successful\n";
        $results = $import->getResults();
        echo "Results: " . json_encode($results) . "\n";

        // Check if student was created
        $student = DB::table('students')->where('student_id', $data['student_id'])->first();
        if ($student) {
            echo "✅ Student record found in database\n";
            echo "Student data: " . json_encode($student) . "\n";
        } else {
            echo "❌ Student record not found in database\n";
        }

        // Check if user was created
        $user = DB::table('users')->where('email', $data['email_address'])->first();
        if ($user) {
            echo "✅ User record found in database\n";
            echo "User data: " . json_encode($user) . "\n";
        } else {
            echo "❌ User record not found in database\n";
        }

    } else {
        echo "❌ Import failed\n";
        $results = $import->getResults();
        echo "Errors: " . json_encode($results['errors']) . "\n";
    }

    DB::rollBack(); // Don't commit test data

} catch (Exception $e) {
    DB::rollBack();
    echo "❌ Exception during import: " . $e->getMessage() . "\n";
}

echo "\nTest completed.\n";
