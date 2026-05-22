<?php
require_once __DIR__ . '/backend.php';

function newave_orders_path() {
    return __DIR__ . DIRECTORY_SEPARATOR . 'data' . DIRECTORY_SEPARATOR . 'orders.json';
}

function save_order(array $order) {
    $order = normalize_order($order);
    $dir = dirname(newave_orders_path());
    if (!is_dir($dir)) {
        mkdir($dir, 0775, true);
    }

    $orders = [];
    $path = newave_orders_path();
    if (is_file($path)) {
        $decoded = json_decode((string) file_get_contents($path), true);
        if (is_array($decoded)) {
            $orders = $decoded;
        }
    }

    $orders[] = $order;
    file_put_contents($path, json_encode($orders, JSON_PRETTY_PRINT));
    backend_save_order($order);
}

function load_orders() {
    $path = newave_orders_path();
    if (!is_file($path)) {
        return [];
    }

    $decoded = json_decode((string) file_get_contents($path), true);
    if (!is_array($decoded)) {
        return [];
    }

    return array_map('normalize_order', $decoded);
}

function orders_for_email($email) {
    $email = strtolower(trim((string) $email));
    if ($email === '') {
        return [];
    }

    $dbOrders = backend_orders_for_email($email);
    if (!empty($dbOrders)) {
        return $dbOrders;
    }

    $orders = array_filter(load_orders(), function ($order) use ($email) {
        return strtolower(trim((string)($order['customer']['email'] ?? ''))) === $email;
    });

    usort($orders, function ($a, $b) {
        return strtotime($b['created_at'] ?? '') <=> strtotime($a['created_at'] ?? '');
    });

    return array_values($orders);
}

function build_order($paymentMethod, $paymentStatus, array $cart, array $user, $total, $reference = '', array $checkoutDetails = []) {
    $orderStatus = order_current_situation($paymentMethod, $paymentStatus);
    return [
        'id' => 'NW' . date('YmdHis') . random_int(100, 999),
        'created_at' => date('c'),
        'payment_method' => $paymentMethod,
        'payment_status' => $paymentStatus,
        'current_situation' => $orderStatus,
        'secret_password' => order_secret_password(),
        'reference' => $reference,
        'customer' => [
            'name' => $user['name'] ?? '',
            'email' => $user['email'] ?? '',
            'phone' => $checkoutDetails['phone'] ?? '',
            'address' => [
                'line1' => $checkoutDetails['address_line1'] ?? '',
                'line2' => $checkoutDetails['address_line2'] ?? '',
                'city' => $checkoutDetails['city'] ?? '',
                'state' => $checkoutDetails['state'] ?? '',
                'postal_code' => $checkoutDetails['postal_code'] ?? '',
            ],
        ],
        'items' => array_values($cart),
        'total' => (int)$total,
    ];
}

function order_current_situation($paymentMethod, $paymentStatus) {
    $paymentMethod = strtolower((string)$paymentMethod);
    $paymentStatus = strtolower((string)$paymentStatus);

    if (strpos($paymentStatus, 'paid') !== false) {
        return 'Paid - preparing order';
    }

    if (strpos($paymentMethod, 'cash') !== false || strpos($paymentMethod, 'cod') !== false) {
        return 'Confirmed - payment due on delivery';
    }

    return 'Confirmed - payment pending';
}

function order_secret_password() {
    return 'NW-' . random_int(100000, 999999);
}

function normalize_order(array $order) {
    if (empty($order['current_situation'])) {
        $order['current_situation'] = order_current_situation($order['payment_method'] ?? '', $order['payment_status'] ?? '');
    }

    if (empty($order['secret_password'])) {
        $order['secret_password'] = order_fallback_secret_password($order['id'] ?? '');
    }

    return $order;
}

function order_fallback_secret_password($orderId) {
    $seed = preg_replace('/\D/', '', substr(hash('sha256', (string)$orderId), 0, 12));
    $number = str_pad(substr($seed, 0, 6), 6, '0');
    return 'NW-' . $number;
}
