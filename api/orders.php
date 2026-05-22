<?php
require_once __DIR__ . '/_bootstrap.php';

api_require_method('GET');

$authUser = api_auth_user();
if (!$authUser) {
    api_response(['ok' => false, 'error' => 'Sign in required.'], 401);
}

$orders = backend_orders_for_email($authUser['email'] ?? '');

api_response([
    'ok' => true,
    'database' => db_is_available(),
    'orders' => $orders,
]);
