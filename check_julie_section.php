<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Student;

echo "Checking Julie's section...\n";

// Find Julie by first name
$julie = Student::where('first_name', 'july')->first();

if (!$julie) {
    echo "Julie not found in students table.\n";
    exit;
}

echo "Found Julie: {$julie->first_name} {$julie->last_name} (ID: {$julie->id})\n";
echo "Current section: " . ($julie->section ? $julie->section->name : 'No section') . "\n";
echo "Section ID: {$julie->section_id}\n";
