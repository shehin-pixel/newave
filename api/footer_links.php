<?php
require_once __DIR__ . '/_bootstrap.php';

api_require_method('GET');

api_response([
    'ok' => true,
    'database' => db_is_available(),
    'links' => backend_footer_links(),
]);
