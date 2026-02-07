<?php

require_once 'vendor/autoload.php';

use App\Models\User;
use App\Models\PushSubscription;
use App\Http\Controllers\PushNotificationController;
use Illuminate\Http\Request;

// Test push notification functionality
echo "Testing Push Notifications\n";
echo "========================\n\n";

// Test 1: Check if PushSubscription model exists
echo "Test 1: PushSubscription Model\n";
try {
    $subscription = new PushSubscription();
    echo "✓ PushSubscription model exists\n";
} catch (Exception $e) {
    echo "✗ PushSubscription model error: " . $e->getMessage() . "\n";
}

// Test 2: Check if PushNotificationController exists
echo "\nTest 2: PushNotificationController\n";
try {
    $controller = new PushNotificationController();
    echo "✓ PushNotificationController exists\n";
} catch (Exception $e) {
    echo "✗ PushNotificationController error: " . $e->getMessage() . "\n";
}

// Test 2.5: Check if WebPush library is available
echo "\nTest 2.5: WebPush Library\n";
try {
    $webPush = new \Minishlink\WebPush\WebPush();
    echo "✓ WebPush library is available\n";
} catch (Exception $e) {
    echo "✗ WebPush library error: " . $e->getMessage() . "\n";
}

// Test 3: Check VAPID keys
echo "\nTest 3: VAPID Keys\n";
try {
    $vapid = config('webpush.vapid');
    if ($vapid['public_key'] && $vapid['private_key']) {
        echo "✓ VAPID keys are configured\n";
    } else {
        echo "✗ VAPID keys are missing\n";
    }
} catch (Exception $e) {
    echo "✗ VAPID config error: " . $e->getMessage() . "\n";
}

// Test 4: Check database connection and table
echo "\nTest 4: Database Table\n";
try {
    $count = PushSubscription::count();
    echo "✓ push_subscriptions table exists, current records: $count\n";
} catch (Exception $e) {
    echo "✗ Database error: " . $e->getMessage() . "\n";
}

// Test 5: Check service worker file
echo "\nTest 5: Service Worker File\n";
if (file_exists('public/sw.js')) {
    echo "✓ Service worker file exists\n";
} else {
    echo "✗ Service worker file missing\n";
}

echo "\nTesting Complete\n";
