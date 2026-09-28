<?php
$secret = 'PUT_A_LONG_RANDOM_SECRET_HERE';

$payload = file_get_contents('php://input');
$sig = $_SERVER['HTTP_X_HUB_SIGNATURE_256'] ?? '';

if (!hash_equals('sha256=' . hash_hmac('sha256', $payload, $secret), $sig)) {
    http_response_code(403);
    exit('Forbidden');
}

// wait for the panel's git pull to finish, then run the deploy in the background
$script = realpath(__DIR__ . '/../auto-deploy.sh');
exec("nohup bash -c 'sleep 20; bash $script' > /dev/null 2>&1 &");

echo 'OK';