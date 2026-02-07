<?php

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Foundation\Application;
use Illuminate\Contracts\Console\Kernel;
use App\Models\User;

// Bootstrap Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

echo "All Users in Database:\n";
echo "=====================\n\n";

$users = User::all();

foreach ($users as $user) {
    echo "Email: {$user->email}\n";
    echo "Name: {$user->name}\n";
    echo "Roles: " . $user->getRoleNames()->join(', ') . "\n";
    echo "Has Student: " . ($user->student ? 'Yes' : 'No') . "\n";
    echo "---\n";
}
