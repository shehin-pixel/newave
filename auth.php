<?php
session_start();
require_once __DIR__ . '/backend.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$redirect = trim($_POST['redirect'] ?? ($_SERVER['HTTP_REFERER'] ?? 'index.php'));
$action = $_POST['action'] ?? '';

if ($action === 'logout') {
    unset($_SESSION['auth_user']);
    header('Location: ' . $redirect);
    exit;
}

$email = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');
$name = trim($_POST['name'] ?? '');

function auth_redirect_with($redirect, $code) {
    header('Location: ' . $redirect . (strpos($redirect, '?') !== false ? '&' : '?') . 'auth=' . urlencode($code));
    exit;
}

function auth_users_path() {
    return __DIR__ . DIRECTORY_SEPARATOR . 'data' . DIRECTORY_SEPARATOR . 'users.json';
}

function auth_load_local_users() {
    $path = auth_users_path();
    if (!is_file($path)) {
        return [];
    }

    $decoded = json_decode((string) file_get_contents($path), true);
    return is_array($decoded) ? $decoded : [];
}

function auth_save_local_users(array $users) {
    $dir = dirname(auth_users_path());
    if (!is_dir($dir)) {
        mkdir($dir, 0775, true);
    }

    file_put_contents(auth_users_path(), json_encode($users, JSON_PRETTY_PRINT));
}

function auth_local_user($action, $name, $email, $password) {
    $email = strtolower(trim((string) $email));
    $users = auth_load_local_users();
    $isAdminSeed = $email === 'admin@gmail.com' && (string)$password === 'admin@123';

    if (isset($users[$email])) {
        if (!password_verify((string) $password, (string) ($users[$email]['password_hash'] ?? ''))) {
            return null;
        }

        return [
            'id' => $users[$email]['id'] ?? null,
            'name' => $users[$email]['name'] ?? (strtok($email, '@') ?: 'NEWAVE member'),
            'email' => $email,
            'role' => $users[$email]['role'] ?? 'customer',
        ];
    }

    if ($action !== 'signup' && !$isAdminSeed) {
        return null;
    }

    $users[$email] = [
        'id' => 'local-' . substr(hash('sha256', $email), 0, 12),
        'name' => $isAdminSeed ? 'admin' : (trim((string) $name) ?: (strtok($email, '@') ?: 'NEWAVE member')),
        'email' => $email,
        'password_hash' => password_hash((string) $password, PASSWORD_DEFAULT),
        'role' => $isAdminSeed ? 'admin' : 'customer',
        'created_at' => date('c'),
    ];
    auth_save_local_users($users);

    return [
        'id' => $users[$email]['id'],
        'name' => $users[$email]['name'],
        'email' => $email,
        'role' => $users[$email]['role'],
    ];
}

if ($email === '' || $password === '') {
    auth_redirect_with($redirect, 'missing');
}

if ($action === 'signup' && $name === '') {
    $name = strtok($email, '@') ?: 'NEWAVE member';
}

if ($action === 'signin' || $action === 'signup') {
    if (db_is_available()) {
        $user = $action === 'signup'
            ? backend_create_or_update_user($name, $email, $password)
            : backend_authenticate_user($email, $password, $name);
    } else {
        $user = auth_local_user($action, $name, $email, $password);
    }

    if (!$user) {
        auth_redirect_with($redirect, $action === 'signin' ? 'signin_first' : 'invalid');
    }

    $_SESSION['auth_user'] = [
        'id' => $user['id'] ?? null,
        'name' => $user['name'] ?? ($name !== '' ? $name : (strtok($email, '@') ?: 'NEWAVE member')),
        'email' => $user['email'] ?? $email,
        'role' => $user['role'] ?? 'customer',
    ];
}

header('Location: ' . $redirect);
exit;
