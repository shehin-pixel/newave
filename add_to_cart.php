<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$name = trim($_POST['name'] ?? '');
$category = trim($_POST['category'] ?? 'Collection');
$collection = trim($_POST['collection'] ?? '');
$price = trim($_POST['price'] ?? '');
$color = trim($_POST['color'] ?? '');
$sizes = trim($_POST['sizes'] ?? '');
$image = trim($_POST['image'] ?? '');
$url = trim($_POST['url'] ?? 'index.php');
$productId = (int)($_POST['product_id'] ?? 0);
$redirect = trim($_POST['redirect'] ?? ($_SERVER['HTTP_REFERER'] ?? 'index.php'));

if ($name === '' || $price === '') {
    header('Location: ' . $redirect);
    exit;
}

$id = sha1($name . '|' . $category . '|' . $price);

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (!isset($_SESSION['cart'][$id])) {
    $_SESSION['cart'][$id] = [
        'name' => $name,
        'category' => $category,
        'collection' => $collection,
        'price' => $price,
        'color' => $color,
        'sizes' => $sizes,
        'image' => $image,
        'url' => $url,
        'product_id' => $productId,
        'quantity' => 0,
    ];
}

$_SESSION['cart'][$id]['quantity']++;
header('Location: ' . $redirect);
exit;
