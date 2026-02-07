<?php

require_once 'vendor/autoload.php';

use App\Imports\StudentsImport;
use Maatwebsite\Excel\Facades\Excel;

// Create a simple CSV content
$csvContent = "student_id,last_name,first_name,middle_name,extension_name,contact_number,email_address,street_no,street_address,barangay,municipality_city,district_province,sex,age,civil_status,date_of_birth,highest_grade_completed,section\nSTU001,Dela Cruz,Juan,,Jr.,9123456789,juan.delacruz@student.edu,,N/A,N/A,N/A,N/A,Male,18,Single,2006-01-01,Grade 12,BSIT 3A\n";

// Create a temporary file
$tempFile = tmpfile();
fwrite($tempFile, $csvContent);
$path = stream_get_meta_data($tempFile)['uri'];

try {
    // Test the import
    $import = new StudentsImport('student');
    Excel::import($import, $path);

    $results = $import->getResults();
    echo "Import completed successfully!\n";
    echo "Results: " . json_encode($results, JSON_PRETTY_PRINT) . "\n";

} catch (Exception $e) {
    echo "Import failed: " . $e->getMessage() . "\n";
    echo "Stack trace: " . $e->getTraceAsString() . "\n";
}

fclose($tempFile);
