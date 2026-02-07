<?php

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Foundation\Application;
use Illuminate\Contracts\Console\Kernel;
use App\Models\User;

// Bootstrap Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

echo "Checking User Passwords:\n";
echo "=======================\n\n";

$users = User::all();

foreach ($users as $user) {
    echo "Email: {$user->email}\n";
    echo "Name: {$user->name}\n";
    echo "Password Hash: " . (empty($user->password) ? 'EMPTY' : 'SET') . "\n";
    echo "---\n";
}
