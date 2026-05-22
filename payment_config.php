<?php
if (is_file(__DIR__ . '/payment_config.local.php')) {
    require_once __DIR__ . '/payment_config.local.php';
}

function stripe_secret_key() {
    if (defined('STRIPE_SECRET_KEY') && STRIPE_SECRET_KEY !== '') {
        return trim(STRIPE_SECRET_KEY);
    }

    foreach (array_keys(get_defined_constants(true)['user'] ?? []) as $constantName) {
        if (preg_match('/^sk_(test|live)_/', $constantName)) {
            return trim($constantName);
        }
    }

    $key = getenv('STRIPE_SECRET_KEY');
    return $key !== false ? trim($key) : '';
}

function stripe_webhook_secret() {
    if (defined('STRIPE_WEBHOOK_SECRET') && STRIPE_WEBHOOK_SECRET !== '') {
        return trim(STRIPE_WEBHOOK_SECRET);
    }
    $secret = getenv('STRIPE_WEBHOOK_SECRET');
    return $secret !== false ? trim($secret) : '';
}

function site_base_url() {
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $path = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/newave')), '/');
    return $scheme . '://' . $host . ($path === '' ? '' : $path);
}

function price_to_paise($price) {
    return (int) preg_replace('/[^\d]/', '', (string)$price) * 100;
}
