<?php
require_once __DIR__ . '/_bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $cart = array_values($_SESSION['cart'] ?? []);
    $total = 0;
    foreach ($cart as $item) {
        $total += backend_price_to_paise($item['price'] ?? 0) * (int)($item['quantity'] ?? 1);
    }

    api_response([
        'ok' => true,
        'items' => $cart,
        'count' => array_sum(array_column($cart, 'quantity')),
        'total_paise' => $total,
        'total' => backend_money($total),
    ]);
}

if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    $_SESSION['cart'] = [];
    api_response(['ok' => true, 'items' => []]);
}

api_response(['ok' => false, 'error' => 'Method not allowed'], 405);
