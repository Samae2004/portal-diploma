<?php

// Simple test to check if the teacher dashboard controller can be instantiated and the index method called without undefined variable errors

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';

$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

try {
    // Create a mock teacher user
    $user = new stdClass();
    $user->id = 1;
    $user->name = 'Test Teacher';

    // Mock authentication
    Auth::shouldReceive('user')->andReturn($user);

    // Create controller instance
    $controller = app(\App\Http\Controllers\TeacherController::class);

    // Call the index method
    $response = $controller->index();

    // Check if the response contains the expected data
    $viewData = $response->getData();

    if (isset($viewData['announcements']) && isset($viewData['events'])) {
        echo "SUCCESS: Teacher dashboard loads without undefined variable errors.\n";
        echo "Announcements count: " . $viewData['announcements']->count() . "\n";
        echo "Events count: " . $viewData['events']->count() . "\n";
    } else {
        echo "ERROR: Missing announcements or events data in view.\n";
    }

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
