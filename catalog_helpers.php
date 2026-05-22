<?php
require_once __DIR__ . '/backend.php';

function catalog_database_products($categorySlug = '') {
    if (!db_is_available()) {
        return [];
    }

    $products = backend_products($categorySlug);
    $mapped = [];
    foreach ($products as $product) {
        $mapped[] = [
            'product_id' => $product['id'],
            'name' => $product['name'],
            'category' => $product['category'],
            'collection' => $product['collection'] ?: 'Collection',
            'price' => $product['price'],
            'color' => implode(' / ', $product['colors'] ?? []),
            'sizes' => implode(' ', $product['sizes'] ?? []),
            'image' => $product['image_url'] ?: 'assets/hero-tshirt-model.jpg',
            'url' => $product['source_page'] ?: (($product['category_slug'] ?? '') . '.php'),
        ];
    }

    return $mapped;
}

function catalog_append_database_products(array $staticProducts, $categorySlug) {
    $seen = [];
    foreach ($staticProducts as $product) {
        $seen[strtolower(trim((string)($product['name'] ?? '')))] = true;
    }

    foreach (catalog_database_products($categorySlug) as $product) {
        $key = strtolower(trim((string)$product['name']));
        if ($key !== '' && !isset($seen[$key])) {
            $staticProducts[] = $product;
            $seen[$key] = true;
        }
    }

    return $staticProducts;
}

function catalog_append_all_database_products(array $staticProducts) {
    $seen = [];
    foreach ($staticProducts as $product) {
        $seen[strtolower(trim((string)($product['name'] ?? ''))) . '|' . strtolower(trim((string)($product['category'] ?? '')))] = true;
    }

    foreach (catalog_database_products() as $product) {
        $key = strtolower(trim((string)$product['name'])) . '|' . strtolower(trim((string)$product['category']));
        if ($key !== '|' && !isset($seen[$key])) {
            $staticProducts[] = $product;
            $seen[$key] = true;
        }
    }

    return $staticProducts;
}
