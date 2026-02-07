<?php

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Foundation\Application;
use Illuminate\Contracts\Console\Kernel;
use App\Models\Section;

// Bootstrap Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

echo "Creating BSCS 3B Section\n";
echo "========================\n\n";

try {
    // Check if BSCS 3B already exists
    $existingSection = Section::where('name', 'BSCS 3B')
        ->orWhere('code', 'BSCS 3B')
        ->first();

    if ($existingSection) {
        echo "✓ BSCS 3B section already exists!\n";
        echo "  - ID: {$existingSection->id}\n";
        echo "  - Name: {$existingSection->name}\n";
        echo "  - Code: {$existingSection->code}\n";
        echo "  - Batch: {$existingSection->batch}\n";
        return;
    }

    // Create BSCS 3B section
    $section = Section::create([
        'name' => 'BSCS 3B',
        'code' => 'BSCS 3B',
        'batch' => '2024-2025', // Assuming current batch
        'description' => 'Bachelor of Science in Computer Science - Section 3B'
    ]);

    echo "✓ BSCS 3B section created successfully!\n";
    echo "  - ID: {$section->id}\n";
    echo "  - Name: {$section->name}\n";
    echo "  - Code: {$section->code}\n";
    echo "  - Batch: {$section->batch}\n";

    // Verify the section was created
    $verifySection = Section::find($section->id);
    if ($verifySection) {
        echo "\n✓ Section verification successful!\n";
    } else {
        echo "\n✗ Section verification failed!\n";
    }

} catch (Exception $e) {
    echo "Error creating BSCS 3B section: " . $e->getMessage() . "\n";
}
