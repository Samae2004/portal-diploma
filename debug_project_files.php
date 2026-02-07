<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\ProjectFile;
use App\Models\User;

echo "Checking for admin users...\n";

// Find an admin user
$adminUser = User::whereHas('roles', function($q) {
    $q->where('name', 'admin');
})->first();

if (!$adminUser) {
    echo "No admin user found. Creating a system user...\n";
    // Create a system user if no admin exists
    $adminUser = User::create([
        'name' => 'System Administrator',
        'email' => 'system@diploma-portal.com',
        'password' => bcrypt('password'),
    ]);
    $adminUser->assignRole('admin');
    echo "Created system admin user with ID: {$adminUser->id}\n";
} else {
    echo "Found admin user: {$adminUser->name} (ID: {$adminUser->id})\n";
}

// Update all project files with null uploaded_by to use the admin user
$nullFiles = ProjectFile::whereNull('uploaded_by')->get();

echo "Found {$nullFiles->count()} files with null uploaded_by\n";

foreach ($nullFiles as $file) {
    $file->update(['uploaded_by' => $adminUser->id]);
    echo "Updated file ID {$file->id} to uploaded_by {$adminUser->id}\n";
}

echo "Fix completed!\n\n";

echo "Checking project files after fix...\n";

$files = ProjectFile::with('uploadedBy')->get();

foreach ($files as $file) {
    echo "File ID: {$file->id}\n";
    echo "File Path: {$file->file_path}\n";
    echo "Uploaded By ID: " . ($file->uploaded_by ?? 'NULL') . "\n";

    if ($file->uploadedBy) {
        echo "Uploader Name: {$file->uploadedBy->name}\n";
        echo "Uploader Roles: " . implode(', ', $file->uploadedBy->getRoleNames()->toArray()) . "\n";
    } else {
        echo "Uploader: NULL\n";
    }

    echo "---\n";
}

echo "Total files: " . $files->count() . "\n";
