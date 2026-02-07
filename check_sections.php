<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Section;

echo "Checking existing sections...\n";

$sections = Section::all();

if ($sections->isEmpty()) {
    echo "No sections found in database.\n";
} else {
    echo "Found " . $sections->count() . " sections:\n";
    foreach ($sections as $section) {
        echo "- ID: {$section->id}, Name: '{$section->name}', Code: '{$section->code}', Batch: '{$section->batch}'\n";
    }
}

echo "\nChecking for sections with name 'Default Section'...\n";
$defaultSections = Section::where('name', 'Default Section')->get();
if ($defaultSections->isEmpty()) {
    echo "No 'Default Section' found.\n";
} else {
    echo "Found " . $defaultSections->count() . " 'Default Section' entries:\n";
    foreach ($defaultSections as $section) {
        echo "- ID: {$section->id}, Code: '{$section->code}', Batch: '{$section->batch}'\n";
    }
}
