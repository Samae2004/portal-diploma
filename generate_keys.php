<?php

require_once 'vendor/autoload.php';

use Minishlink\WebPush\VAPID;

try {
    $keys = VAPID::createVapidKeys();

    echo "VAPID Keys Generated Successfully!\n\n";
    echo "Public Key: " . $keys['publicKey'] . "\n";
    echo "Private Key: " . $keys['privateKey'] . "\n\n";

    echo "Add these to your .env file:\n";
    echo "VAPID_PUBLIC_KEY=" . $keys['publicKey'] . "\n";
    echo "VAPID_PRIVATE_KEY=" . $keys['privateKey'] . "\n";

} catch (Exception $e) {
    echo "Error generating VAPID keys: " . $e->getMessage() . "\n";
}
