<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Student;
use App\Models\Section;

echo "Finding Julie...\n";

// Find Julie by first name
$julie = Student::where('first_name', 'Julie')->first();

if (!$julie) {
    echo "Julie not found in students table.\n";
    exit;
}

echo "Found Julie: {$julie->first_name} {$julie->last_name} (ID: {$julie->id})\n";
echo "Current section: " . ($julie->section ? $julie->section->name : 'No section') . "\n";

// Find AGRAVANTE section
$agravante = Section::where('name', 'AGRAVANTE')->first();

if (!$agravante) {
    echo "AGRAVANTE section not found.\n";
    exit;
}

echo "Found AGRAVANTE section: ID {$agravante->id}\n";

// Update Julie's section
$julie->section_id = $agravante->id;
$julie->save();

echo "Julie has been moved to AGRAVANTE section.\n";
echo "New section: {$julie->section->name}\n";
