<?php

// Simple test script to verify click tracking functionality
require_once 'vendor/autoload.php';

use Illuminate\Http\Request;
use App\Http\Controllers\StudentsController;
use App\Models\User;
use App\Models\Student;
use App\Models\Announcement;
use App\Models\Event;

// Create a mock request
$request = new Request();
$request->merge([
    'type' => 'announcement',
    'id' => 1,
    '_token' => 'test-token'
]);

// Mock authenticated user
$user = User::first(); // Get first user
if (!$user) {
    echo "No users found in database. Please seed the database first.\n";
    exit(1);
}

// Mock student relationship
$student = $user->student;
if (!$student) {
    echo "User is not a student. Please assign student role.\n";
    exit(1);
}

// Create controller instance
$controller = new StudentsController();

// Test the trackClick method
try {
    $response = $controller->trackClick($request);
    $responseData = json_decode($response->getContent(), true);

    if ($responseData['success']) {
        echo "✅ Click tracking test passed!\n";
        echo "Response: " . $response->getContent() . "\n";
    } else {
        echo "❌ Click tracking test failed!\n";
        echo "Error: " . $responseData['message'] . "\n";
    }
} catch (Exception $e) {
    echo "❌ Exception occurred: " . $e->getMessage() . "\n";
}
