<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "Searching for user 'Jemuel'...\n";

// Search by name
$userByName = \App\Models\User::where('name', 'like', '%Jemuel%')->first();
if ($userByName) {
    echo "Found user by name: {$userByName->name} (Email: {$userByName->email})\n";
    echo "Roles: " . $userByName->getRoleNames()->implode(', ') . "\n";
    if ($userByName->student) {
        echo "Student ID: {$userByName->student->student_id}\n";
        echo "Section: " . ($userByName->student->section ? $userByName->student->section->name : 'N/A') . "\n";
    }
} else {
    echo "No user found with name containing 'Jemuel'\n";
}

// Search by email
$userByEmail = \App\Models\User::where('email', 'like', '%jemuel%')->first();
if ($userByEmail) {
    echo "Found user by email: {$userByEmail->name} (Email: {$userByEmail->email})\n";
    echo "Roles: " . $userByEmail->getRoleNames()->implode(', ') . "\n";
    if ($userByEmail->student) {
        echo "Student ID: {$userByEmail->student->student_id}\n";
        echo "Section: " . ($userByEmail->student->section ? $userByEmail->student->section->name : 'N/A') . "\n";
    }
} else {
    echo "No user found with email containing 'jemuel'\n";
}

// List all users with student role
echo "\nAll users with student role:\n";
$studentUsers = \App\Models\User::role('student')->get();
foreach ($studentUsers as $user) {
    echo "- {$user->name} ({$user->email})\n";
}
