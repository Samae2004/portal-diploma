<?php

require_once 'vendor/autoload.php';

use Minishlink\WebPush\VAPID;

try {
    $keys = VAPID::createVapidKeys();

    $envPath = '.env';
    $envContent = file_get_contents($envPath);

    // Replace or add VAPID keys
    $envContent = preg_replace('/^VAPID_PUBLIC_KEY=.*/m', 'VAPID_PUBLIC_KEY=' . $keys['publicKey'], $envContent);
    $envContent = preg_replace('/^VAPID_PRIVATE_KEY=.*/m', 'VAPID_PRIVATE_KEY=' . $keys['privateKey'], $envContent);

    // If keys don't exist, add them
    if (!preg_match('/^VAPID_PUBLIC_KEY=/m', $envContent)) {
        $envContent .= "\nVAPID_PUBLIC_KEY=" . $keys['publicKey'];
    }
    if (!preg_match('/^VAPID_PRIVATE_KEY=/m', $envContent)) {
        $envContent .= "\nVAPID_PRIVATE_KEY=" . $keys['privateKey'];
    }

    file_put_contents($envPath, $envContent);

    echo "VAPID Keys Generated and Updated Successfully!\n";
    echo "Public Key: " . $keys['publicKey'] . "\n";
    echo "Private Key: " . $keys['privateKey'] . "\n";

} catch (Exception $e) {
    echo "Error generating VAPID keys: " . $e->getMessage() . "\n";
}
