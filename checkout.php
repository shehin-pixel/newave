<?php
session_start();

require_once __DIR__ . '/payment_config.php';
require_once __DIR__ . '/order_store.php';

if (empty($_SESSION['auth_user'])) {
    header('Location: cart.php?checkout=1');
    exit;
}

$cart = $_SESSION['cart'] ?? [];
if (empty($cart)) {
    header('Location: cart.php');
    exit;
}

$method = $_POST['payment_method'] ?? '';
$checkoutDetails = [
    'phone' => trim($_POST['phone'] ?? ''),
    'address_line1' => trim($_POST['address_line1'] ?? ''),
    'address_line2' => trim($_POST['address_line2'] ?? ''),
    'city' => trim($_POST['city'] ?? ''),
    'state' => trim($_POST['state'] ?? ''),
    'postal_code' => trim($_POST['postal_code'] ?? ''),
];

if ($checkoutDetails['phone'] === '' || $checkoutDetails['address_line1'] === '' || $checkoutDetails['city'] === '' || $checkoutDetails['state'] === '' || $checkoutDetails['postal_code'] === '') {
    $_SESSION['payment_error'] = 'Add phone and delivery address before payment.';
    header('Location: cart.php?checkout=1');
    exit;
}

$total = 0;
foreach ($cart as $item) {
    $total += ((int) preg_replace('/[^\d]/', '', (string)$item['price'])) * (int)$item['quantity'];
}

if ($method === 'cod') {
    $order = build_order('Cash on Delivery', 'Pending collection', $cart, $_SESSION['auth_user'], $total, '', $checkoutDetails);
    save_order($order);
    $_SESSION['last_order'] = $order;
    $_SESSION['cart'] = [];
    header('Location: order_success.php?method=cod');
    exit;
}

if ($method !== 'stripe') {
    header('Location: cart.php?checkout=1');
    exit;
}

$secretKey = stripe_secret_key();
if ($secretKey === '') {
    $_SESSION['payment_error'] = 'Stripe is not configured yet. Add STRIPE_SECRET_KEY to your environment.';
    header('Location: cart.php?checkout=1');
    exit;
}

$baseUrl = site_base_url();
$params = [
    'mode' => 'payment',
    'payment_method_types[0]' => 'card',
    'success_url' => $baseUrl . '/order_success.php?method=stripe&session_id={CHECKOUT_SESSION_ID}',
    'cancel_url' => $baseUrl . '/cart.php?checkout=1',
    'customer_email' => $_SESSION['auth_user']['email'] ?? '',
    'client_reference_id' => session_id(),
    'metadata[customer_name]' => $_SESSION['auth_user']['name'] ?? '',
    'metadata[customer_email]' => $_SESSION['auth_user']['email'] ?? '',
    'metadata[customer_phone]' => $checkoutDetails['phone'],
    'metadata[delivery_city]' => $checkoutDetails['city'],
];

$index = 0;
foreach ($cart as $item) {
    $params["line_items[$index][quantity]"] = (int)$item['quantity'];
    $params["line_items[$index][price_data][currency]"] = 'inr';
    $params["line_items[$index][price_data][unit_amount]"] = price_to_paise($item['price']);
    $params["line_items[$index][price_data][product_data][name]"] = $item['name'];
    $params["line_items[$index][price_data][product_data][description]"] = trim(($item['category'] ?? '') . ' / ' . ($item['collection'] ?? ''));
    $index++;
}

$ch = curl_init('https://api.stripe.com/v1/checkout/sessions');
curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => http_build_query($params),
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_USERPWD => $secretKey . ':',
    CURLOPT_HTTPHEADER => ['Content-Type: application/x-www-form-urlencoded'],
]);
$response = curl_exec($ch);
$status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

$payload = json_decode((string)$response, true);
if ($error || $status < 200 || $status >= 300 || empty($payload['url'])) {
    $_SESSION['payment_error'] = $payload['error']['message'] ?? ($error ?: 'Stripe Checkout could not be started.');
    header('Location: cart.php?checkout=1');
    exit;
}

$_SESSION['pending_stripe_order'] = [
    'cart' => $cart,
    'total' => $total,
    'session_id' => $payload['id'] ?? '',
    'checkout_details' => $checkoutDetails,
];

header('Location: ' . $payload['url']);
exit;
