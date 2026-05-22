<?php
require_once __DIR__ . '/payment_config.php';

$secret = stripe_webhook_secret();
$payload = file_get_contents('php://input');
$signature = $_SERVER['HTTP_STRIPE_SIGNATURE'] ?? '';

if ($secret !== '') {
    $timestamp = '';
    $hashes = [];
    foreach (explode(',', $signature) as $part) {
        [$key, $value] = array_pad(explode('=', $part, 2), 2, '');
        if ($key === 't') {
            $timestamp = $value;
        } elseif ($key === 'v1') {
            $hashes[] = $value;
        }
    }

    $signedPayload = $timestamp . '.' . $payload;
    $expected = hash_hmac('sha256', $signedPayload, $secret);
    $valid = false;
    foreach ($hashes as $hash) {
        if (hash_equals($expected, $hash)) {
            $valid = true;
            break;
        }
    }

    if (!$valid) {
        http_response_code(400);
        exit('Invalid signature');
    }
}

$event = json_decode((string)$payload, true);
if (($event['type'] ?? '') === 'checkout.session.completed') {
    $dir = __DIR__ . DIRECTORY_SEPARATOR . 'data';
    if (!is_dir($dir)) {
        mkdir($dir, 0775, true);
    }
    file_put_contents($dir . DIRECTORY_SEPARATOR . 'stripe-webhook.log', date('c') . ' ' . $payload . PHP_EOL, FILE_APPEND);
}

http_response_code(200);
echo 'ok';
