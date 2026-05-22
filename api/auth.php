<?php
require_once __DIR__ . '/_bootstrap.php';

api_require_method('POST');

$input = api_input();
$action = $input['action'] ?? 'signin';
$email = trim($input['email'] ?? '');
$password = trim($input['password'] ?? '');
$name = trim($input['name'] ?? '');

if ($email === '' || $password === '') {
    api_response(['ok' => false, 'error' => 'Email and password are required.'], 422);
}

if ($action === 'signup') {
    $user = backend_create_or_update_user($name, $email, $password);
} else {
    $user = backend_authenticate_user($email, $password, $name);
}

if (db_is_available() && !$user) {
    api_response(['ok' => false, 'error' => 'Invalid email or password.'], 401);
}

$_SESSION['auth_user'] = [
    'id' => $user['id'] ?? null,
    'name' => $user['name'] ?? ($name ?: (strtok($email, '@') ?: 'NEWAVE member')),
    'email' => $user['email'] ?? $email,
];

api_response([
    'ok' => true,
    'database' => db_is_available(),
    'user' => $_SESSION['auth_user'],
]);
