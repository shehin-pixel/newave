<?php
require_once __DIR__ . '/_bootstrap.php';

api_require_method('GET');

$category = trim($_GET['category'] ?? '');
$products = backend_products($category);

api_response([
    'ok' => true,
    'database' => db_is_available(),
    'products' => $products,
]);
