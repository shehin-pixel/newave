<?php
if (PHP_SAPI === 'cli') {
    session_save_path(__DIR__ . '/../data');
}
session_start();
require_once __DIR__ . '/../backend.php';

function api_input() {
    $raw = file_get_contents('php://input');
    $json = json_decode((string)$raw, true);
    if (is_array($json)) {
        return $json;
    }
    return $_POST;
}

function api_response($data, $status = 200) {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}

function api_require_method($method) {
    $requestMethod = $_SERVER['REQUEST_METHOD'] ?? (PHP_SAPI === 'cli' ? 'GET' : '');
    if ($requestMethod !== $method) {
        api_response(['ok' => false, 'error' => 'Method not allowed'], 405);
    }
}

function api_auth_user() {
    return $_SESSION['auth_user'] ?? null;
}
