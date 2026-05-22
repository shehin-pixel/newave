<?php
require_once __DIR__ . '/_bootstrap.php';

api_require_method('POST');

$input = api_input();
$name = trim($input['name'] ?? '');
$email = trim($input['email'] ?? '');
$message = trim($input['message'] ?? '');

if ($name === '' || $email === '' || $message === '') {
    api_response(['ok' => false, 'error' => 'Name, email, and message are required.'], 422);
}

$saved = backend_save_contact_message($input);

api_response([
    'ok' => $saved,
    'database' => db_is_available(),
    'message' => $saved ? 'Message saved.' : 'Database unavailable.',
], $saved ? 201 : 503);
