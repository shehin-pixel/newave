<?php
if (is_file(__DIR__ . '/database_config.local.php')) {
    require_once __DIR__ . '/database_config.local.php';
}

function db_config($name, $default) {
    if (defined($name) && constant($name) !== '') {
        return constant($name);
    }

    $value = getenv($name);
    return $value !== false && $value !== '' ? $value : $default;
}

function db() {
    static $pdo = null;
    static $failed = false;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    if ($failed) {
        return null;
    }

    $host = db_config('DB_HOST', 'localhost');
    $name = db_config('DB_NAME', 'newave_store');
    $user = db_config('DB_USER', 'root');
    $pass = db_config('DB_PASS', '');
    $charset = db_config('DB_CHARSET', 'utf8mb4');

    try {
        $pdo = new PDO(
            "mysql:host={$host};dbname={$name};charset={$charset}",
            $user,
            $pass,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]
        );
        return $pdo;
    } catch (Throwable $e) {
        $failed = true;
        return null;
    }
}

function db_is_available() {
    return db() instanceof PDO;
}

function backend_money($paise) {
    return '₹' . number_format(((int)$paise) / 100);
}

function backend_price_to_paise($price) {
    return (int) preg_replace('/[^\d]/', '', (string)$price) * 100;
}

function backend_payment_method_code($method) {
    return stripos((string)$method, 'stripe') !== false ? 'stripe' : 'cod';
}

function backend_payment_status_code($status) {
    $status = strtolower((string)$status);
    if (strpos($status, 'paid') !== false) {
        return 'paid';
    }
    if (strpos($status, 'fail') !== false) {
        return 'failed';
    }
    if (strpos($status, 'refund') !== false) {
        return 'refunded';
    }
    return 'pending';
}

function backend_order_status_code($paymentStatus) {
    return backend_payment_status_code($paymentStatus) === 'paid' ? 'paid' : 'confirmed';
}

function backend_order_situation_label($status, $paymentMethod, $paymentStatus) {
    $status = strtolower((string)$status);
    $paymentMethod = strtolower((string)$paymentMethod);
    $paymentStatus = strtolower((string)$paymentStatus);

    if ($status === 'delivered') {
        return 'Delivered';
    }
    if ($status === 'shipped') {
        return 'Shipped';
    }
    if ($status === 'processing') {
        return 'Processing';
    }
    if ($status === 'cancelled') {
        return 'Cancelled';
    }
    if ($paymentStatus === 'paid') {
        return 'Paid - preparing order';
    }
    if ($paymentMethod === 'cod') {
        return 'Confirmed - payment due on delivery';
    }
    return 'Confirmed - payment pending';
}

function backend_order_secret_column_exists() {
    static $exists = null;
    if ($exists !== null) {
        return $exists;
    }

    $pdo = db();
    if (!$pdo) {
        return false;
    }

    try {
        $stmt = $pdo->query("SHOW COLUMNS FROM orders LIKE 'secret_password'");
        $exists = (bool)$stmt->fetch();
    } catch (Throwable $e) {
        $exists = false;
    }

    return $exists;
}

function backend_order_secret_verified_column_exists() {
    static $exists = null;
    if ($exists !== null) {
        return $exists;
    }

    $pdo = db();
    if (!$pdo) {
        return false;
    }

    try {
        $stmt = $pdo->query("SHOW COLUMNS FROM orders LIKE 'secret_verified_at'");
        $exists = (bool)$stmt->fetch();
    } catch (Throwable $e) {
        $exists = false;
    }

    return $exists;
}

function backend_column_exists($table, $column) {
    static $cache = [];
    $key = $table . '.' . $column;
    if (isset($cache[$key])) {
        return $cache[$key];
    }

    $pdo = db();
    if (!$pdo) {
        return false;
    }

    try {
        $stmt = $pdo->prepare('
            SELECT COUNT(*)
            FROM INFORMATION_SCHEMA.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE()
                AND TABLE_NAME = ?
                AND COLUMN_NAME = ?
        ');
        $stmt->execute([$table, $column]);
        $cache[$key] = ((int)$stmt->fetchColumn()) > 0;
    } catch (Throwable $e) {
        $cache[$key] = false;
    }

    return $cache[$key];
}

function backend_find_user_by_email($email) {
    $pdo = db();
    if (!$pdo) {
        return null;
    }

    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([strtolower(trim((string)$email))]);
    $user = $stmt->fetch();
    return $user ?: null;
}

function backend_create_or_update_user($name, $email, $password = '') {
    $pdo = db();
    if (!$pdo) {
        return null;
    }

    $email = strtolower(trim((string)$email));
    $name = trim((string)$name) ?: (strtok($email, '@') ?: 'NEWAVE member');
    $existing = backend_find_user_by_email($email);
    $hash = $password !== '' ? password_hash($password, PASSWORD_DEFAULT) : null;

    if ($existing) {
        $sql = $hash
            ? 'UPDATE users SET name = ?, password_hash = ? WHERE id = ?'
            : 'UPDATE users SET name = ? WHERE id = ?';
        $params = $hash ? [$name, $hash, $existing['id']] : [$name, $existing['id']];
        $pdo->prepare($sql)->execute($params);
        return backend_find_user_by_email($email);
    }

    $stmt = $pdo->prepare('INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)');
    $stmt->execute([$name, $email, $hash]);
    return backend_find_user_by_email($email);
}

function backend_is_admin($user = null) {
    $user = $user ?? ($_SESSION['auth_user'] ?? []);
    return strtolower((string)($user['role'] ?? '')) === 'admin'
        || strtolower((string)($user['email'] ?? '')) === 'admin@gmail.com';
}

function backend_authenticate_user($email, $password, $name = '') {
    $user = backend_find_user_by_email($email);
    if (!$user) {
        return backend_create_or_update_user($name, $email, $password);
    }

    if (!empty($user['password_hash']) && !password_verify((string)$password, $user['password_hash'])) {
        return null;
    }

    if (empty($user['password_hash']) && $password !== '') {
        return backend_create_or_update_user($name ?: $user['name'], $email, $password);
    }

    return $user;
}

function backend_save_contact_message(array $message) {
    $pdo = db();
    if (!$pdo) {
        return false;
    }

    $authUser = $_SESSION['auth_user'] ?? [];
    $user = !empty($authUser['email']) ? backend_find_user_by_email($authUser['email']) : null;
    $stmt = $pdo->prepare('
        INSERT INTO contact_messages (user_id, name, email, subject, message)
        VALUES (?, ?, ?, ?, ?)
    ');
    $stmt->execute([
        $user['id'] ?? null,
        trim((string)($message['name'] ?? '')),
        strtolower(trim((string)($message['email'] ?? ''))),
        trim((string)($message['subject'] ?? 'Contact form')),
        trim((string)($message['message'] ?? '')),
    ]);

    return true;
}

function backend_footer_links() {
    $pdo = db();
    if (!$pdo) {
        return [];
    }

    return $pdo->query('
        SELECT label, url
        FROM footer_links
        WHERE is_active = 1
        ORDER BY sort_order, label
    ')->fetchAll();
}

function backend_products($categorySlug = '') {
    $pdo = db();
    if (!$pdo) {
        return [];
    }

    $where = 'p.is_active = 1';
    $params = [];
    if ($categorySlug !== '') {
        $where .= ' AND c.slug = ?';
        $params[] = $categorySlug;
    }

    $stmt = $pdo->prepare("
        SELECT
            p.id,
            p.name,
            p.slug,
            p.description,
            p.price_paise,
            p.currency,
            p.image_url,
            p.source_page,
            p.stock_quantity,
            p.is_featured,
            c.name AS category,
            c.slug AS category_slug,
            col.name AS collection
        FROM products p
        JOIN categories c ON c.id = p.category_id
        LEFT JOIN collections col ON col.id = p.collection_id
        WHERE {$where}
        ORDER BY c.sort_order, p.is_featured DESC, p.name
    ");
    $stmt->execute($params);
    $products = $stmt->fetchAll();

    foreach ($products as &$product) {
        $product['price'] = backend_money($product['price_paise']);
        $product['sizes'] = backend_product_values('product_sizes', 'size_label', $product['id']);
        $product['colors'] = backend_product_values('product_colors', 'color_name', $product['id']);
    }

    return $products;
}

function backend_all_categories() {
    $pdo = db();
    if (!$pdo) {
        return [];
    }

    return $pdo->query('
        SELECT id, name, slug, page_url
        FROM categories
        WHERE is_active = 1
        ORDER BY sort_order, name
    ')->fetchAll();
}

function backend_collections_for_category($categoryId) {
    $pdo = db();
    if (!$pdo) {
        return [];
    }

    $stmt = $pdo->prepare('
        SELECT id, name, slug
        FROM collections
        WHERE category_id = ?
        ORDER BY sort_order, name
    ');
    $stmt->execute([(int)$categoryId]);
    return $stmt->fetchAll();
}

function backend_slugify($value) {
    $slug = strtolower(trim((string)$value));
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
    $slug = trim((string)$slug, '-');
    return $slug !== '' ? $slug : 'dress';
}

function backend_unique_product_slug($name, $productId = 0) {
    $pdo = db();
    $base = backend_slugify($name);
    $slug = $base;
    $suffix = 2;

    while ($pdo) {
        $stmt = $pdo->prepare('SELECT id FROM products WHERE slug = ? AND id <> ? LIMIT 1');
        $stmt->execute([$slug, (int)$productId]);
        if (!$stmt->fetch()) {
            return $slug;
        }
        $slug = $base . '-' . $suffix;
        $suffix++;
    }

    return $slug;
}

function backend_admin_products() {
    $pdo = db();
    if (!$pdo) {
        return [];
    }

    $products = $pdo->query("
        SELECT
            p.*,
            c.name AS category,
            c.slug AS category_slug,
            col.name AS collection
        FROM products p
        JOIN categories c ON c.id = p.category_id
        LEFT JOIN collections col ON col.id = p.collection_id
        ORDER BY p.updated_at DESC, p.id DESC
    ")->fetchAll();

    foreach ($products as &$product) {
        $product['price'] = backend_money($product['price_paise']);
        $product['sizes'] = backend_product_values('product_sizes', 'size_label', $product['id']);
        $product['colors'] = backend_product_values('product_colors', 'color_name', $product['id']);
    }

    return $products;
}

function backend_find_product($productId) {
    $pdo = db();
    if (!$pdo) {
        return null;
    }

    $stmt = $pdo->prepare('SELECT * FROM products WHERE id = ? LIMIT 1');
    $stmt->execute([(int)$productId]);
    $product = $stmt->fetch();
    if (!$product) {
        return null;
    }

    $product['sizes'] = backend_product_values('product_sizes', 'size_label', $product['id']);
    $product['colors'] = backend_product_values('product_colors', 'color_name', $product['id']);
    return $product;
}

function backend_replace_product_values($productId, $table, $column, $values) {
    $pdo = db();
    $allowed = [
        'product_sizes' => 'size_label',
        'product_colors' => 'color_name',
    ];
    if (!$pdo || ($allowed[$table] ?? '') !== $column) {
        return;
    }

    $pdo->prepare("DELETE FROM {$table} WHERE product_id = ?")->execute([(int)$productId]);
    $items = array_values(array_filter(array_unique(array_map('trim', preg_split('/[\s,\/]+/', (string)$values)))));
    $sort = 10;
    foreach ($items as $item) {
        $stmt = $pdo->prepare("INSERT INTO {$table} (product_id, {$column}, sort_order) VALUES (?, ?, ?)");
        $stmt->execute([(int)$productId, $item, $sort]);
        $sort += 10;
    }
}

function backend_save_product(array $data, $productId = 0) {
    $pdo = db();
    if (!$pdo) {
        return false;
    }

    $name = trim((string)($data['name'] ?? ''));
    $price = (int)preg_replace('/[^\d]/', '', (string)($data['price'] ?? '0'));
    if ($name === '' || $price <= 0) {
        return false;
    }

    $categoryId = (int)($data['category_id'] ?? 0);
    $collectionId = (int)($data['collection_id'] ?? 0) ?: null;
    $slug = backend_unique_product_slug($name, (int)$productId);
    $pricePaise = $price * 100;
    $sourcePage = trim((string)($data['source_page'] ?? ''));
    $imageUrl = trim((string)($data['image_url'] ?? ''));
    $stock = max(0, (int)($data['stock_quantity'] ?? 0));
    $featured = !empty($data['is_featured']) ? 1 : 0;
    $active = !empty($data['is_active']) ? 1 : 0;
    $description = trim((string)($data['description'] ?? ''));

    $pdo->beginTransaction();
    try {
        if ((int)$productId > 0) {
            $stmt = $pdo->prepare('
                UPDATE products
                SET category_id = ?, collection_id = ?, name = ?, slug = ?, description = ?,
                    price_paise = ?, image_url = ?, source_page = ?, stock_quantity = ?,
                    is_featured = ?, is_active = ?
                WHERE id = ?
            ');
            $stmt->execute([$categoryId, $collectionId, $name, $slug, $description, $pricePaise, $imageUrl, $sourcePage, $stock, $featured, $active, (int)$productId]);
        } else {
            $stmt = $pdo->prepare('
                INSERT INTO products (
                    category_id, collection_id, name, slug, description, price_paise, image_url,
                    source_page, stock_quantity, is_featured, is_active
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ');
            $stmt->execute([$categoryId, $collectionId, $name, $slug, $description, $pricePaise, $imageUrl, $sourcePage, $stock, $featured, $active]);
            $productId = (int)$pdo->lastInsertId();
        }

        backend_replace_product_values($productId, 'product_sizes', 'size_label', $data['sizes'] ?? '');
        backend_replace_product_values($productId, 'product_colors', 'color_name', $data['colors'] ?? '');
        $pdo->commit();
        return $productId;
    } catch (Throwable $e) {
        $pdo->rollBack();
        return false;
    }
}

function backend_product_values($table, $column, $productId) {
    $pdo = db();
    if (!$pdo) {
        return [];
    }

    $stmt = $pdo->prepare("SELECT {$column} AS value FROM {$table} WHERE product_id = ? ORDER BY sort_order, {$column}");
    $stmt->execute([(int)$productId]);
    return array_column($stmt->fetchAll(), 'value');
}

function backend_save_order(array $order) {
    $pdo = db();
    if (!$pdo) {
        return false;
    }

    $customer = $order['customer'] ?? [];
    $address = $customer['address'] ?? [];
    $email = strtolower(trim((string)($customer['email'] ?? '')));
    $name = trim((string)($customer['name'] ?? '')) ?: (strtok($email, '@') ?: 'NEWAVE customer');
    $user = $email !== '' ? backend_create_or_update_user($name, $email) : null;
    $paymentMethod = backend_payment_method_code($order['payment_method'] ?? '');
    $paymentStatus = backend_payment_status_code($order['payment_status'] ?? '');
    $totalPaise = ((int)($order['total'] ?? 0)) * 100;

    $pdo->beginTransaction();
    try {
        $hasSecretColumn = backend_order_secret_column_exists();
        $columns = '
                order_number, user_id, customer_name, customer_email, status, payment_method,
                payment_status, subtotal_paise, delivery_paise, total_paise, stripe_checkout_session_id';
        $values = '?, ?, ?, ?, ?, ?, ?, ?, 0, ?, ?';
        $updates = '
                payment_status = VALUES(payment_status),
                status = VALUES(status),
                stripe_checkout_session_id = VALUES(stripe_checkout_session_id)';
        $params = [
            $order['id'],
            $user['id'] ?? null,
            $name,
            $email,
            backend_order_status_code($order['payment_status'] ?? ''),
            $paymentMethod,
            $paymentStatus,
            $totalPaise,
            $totalPaise,
            $order['reference'] ?: null,
        ];

        if ($hasSecretColumn) {
            $columns .= ', secret_password';
            $values .= ', ?';
            $updates .= ',
                secret_password = COALESCE(secret_password, VALUES(secret_password))';
            $params[] = $order['secret_password'] ?? null;
        }

        $addressColumns = [
            'customer_phone' => $customer['phone'] ?? '',
            'delivery_address_line1' => $address['line1'] ?? '',
            'delivery_address_line2' => $address['line2'] ?? '',
            'delivery_city' => $address['city'] ?? '',
            'delivery_state' => $address['state'] ?? '',
            'delivery_postal_code' => $address['postal_code'] ?? '',
        ];
        foreach ($addressColumns as $column => $value) {
            if (backend_column_exists('orders', $column)) {
                $columns .= ', ' . $column;
                $values .= ', ?';
                $updates .= ',
                ' . $column . ' = VALUES(' . $column . ')';
                $params[] = $value;
            }
        }

        $stmt = $pdo->prepare("
            INSERT INTO orders ({$columns})
            VALUES ({$values})
            ON DUPLICATE KEY UPDATE {$updates}
        ");
        $stmt->execute($params);

        $orderId = (int)$pdo->lastInsertId();
        if ($orderId === 0) {
            $lookup = $pdo->prepare('SELECT id FROM orders WHERE order_number = ?');
            $lookup->execute([$order['id']]);
            $orderId = (int)$lookup->fetchColumn();
        }

        $pdo->prepare('DELETE FROM order_items WHERE order_id = ?')->execute([$orderId]);
        foreach (($order['items'] ?? []) as $item) {
            $unitPaise = backend_price_to_paise($item['price'] ?? 0);
            $quantity = max(1, (int)($item['quantity'] ?? 1));
            $lineTotal = $unitPaise * $quantity;
            $insertItem = $pdo->prepare('
                INSERT INTO order_items (
                    order_id, product_name, category_name, collection_name, unit_price_paise,
                    quantity, selected_size, selected_color, image_url, product_url, line_total_paise
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ');
            $insertItem->execute([
                $orderId,
                $item['name'] ?? 'Bought item',
                $item['category'] ?? 'Collection',
                $item['collection'] ?? null,
                $unitPaise,
                $quantity,
                $item['selected_size'] ?? null,
                $item['selected_color'] ?? null,
                $item['image'] ?? null,
                $item['url'] ?? null,
                $lineTotal,
            ]);

            if (!empty($item['product_id'])) {
                $stock = $pdo->prepare('UPDATE products SET stock_quantity = GREATEST(stock_quantity - ?, 0) WHERE id = ?');
                $stock->execute([$quantity, (int)$item['product_id']]);
            }
        }

        $payment = $pdo->prepare('
            INSERT INTO payments (order_id, provider, provider_reference, amount_paise, status)
            VALUES (?, ?, ?, ?, ?)
        ');
        $payment->execute([$orderId, $paymentMethod, $order['reference'] ?: null, $totalPaise, $paymentStatus]);
        $pdo->commit();
        return true;
    } catch (Throwable $e) {
        $pdo->rollBack();
        return false;
    }
}

function backend_orders_for_email($email) {
    $pdo = db();
    if (!$pdo) {
        return [];
    }

    $stmt = $pdo->prepare('
        SELECT *
        FROM orders
        WHERE customer_email = ?
        ORDER BY created_at DESC
    ');
    $stmt->execute([strtolower(trim((string)$email))]);
    $orders = [];

    foreach ($stmt->fetchAll() as $row) {
        $itemsStmt = $pdo->prepare('SELECT * FROM order_items WHERE order_id = ? ORDER BY id');
        $itemsStmt->execute([$row['id']]);
        $items = [];
        foreach ($itemsStmt->fetchAll() as $item) {
            $items[] = [
                'name' => $item['product_name'],
                'category' => $item['category_name'],
                'collection' => $item['collection_name'],
                'price' => backend_money($item['unit_price_paise']),
                'quantity' => (int)$item['quantity'],
                'selected_size' => $item['selected_size'],
                'selected_color' => $item['selected_color'],
                'image' => $item['image_url'],
                'url' => $item['product_url'],
            ];
        }

        $orders[] = [
            'id' => $row['order_number'],
            'created_at' => $row['created_at'],
            'payment_method' => $row['payment_method'] === 'stripe' ? 'Stripe' : 'Cash on Delivery',
            'payment_status' => ucfirst($row['payment_status']),
            'current_situation' => backend_order_situation_label($row['status'], $row['payment_method'], $row['payment_status']),
            'secret_password' => $row['secret_password'] ?? '',
            'reference' => $row['stripe_checkout_session_id'] ?? '',
            'customer' => [
                'name' => $row['customer_name'],
                'email' => $row['customer_email'],
                'phone' => $row['customer_phone'] ?? '',
                'address' => [
                    'line1' => $row['delivery_address_line1'] ?? '',
                    'line2' => $row['delivery_address_line2'] ?? '',
                    'city' => $row['delivery_city'] ?? '',
                    'state' => $row['delivery_state'] ?? '',
                    'postal_code' => $row['delivery_postal_code'] ?? '',
                ],
            ],
            'items' => $items,
            'total' => (int)round(((int)$row['total_paise']) / 100),
        ];
    }

    return $orders;
}

function backend_admin_orders() {
    $pdo = db();
    if (!$pdo) {
        return [];
    }

    $orders = $pdo->query('
        SELECT *
        FROM orders
        ORDER BY created_at DESC, id DESC
    ')->fetchAll();

    foreach ($orders as &$order) {
        $itemsStmt = $pdo->prepare('SELECT * FROM order_items WHERE order_id = ? ORDER BY id');
        $itemsStmt->execute([$order['id']]);
        $order['items'] = $itemsStmt->fetchAll();
        $order['current_situation'] = backend_order_situation_label($order['status'], $order['payment_method'], $order['payment_status']);
        $order['payment_label'] = $order['payment_method'] === 'stripe' ? 'Stripe' : 'Cash on Delivery';
        $order['total'] = (int)round(((int)$order['total_paise']) / 100);
        $order['delivery_address'] = array_filter([
            $order['delivery_address_line1'] ?? '',
            $order['delivery_address_line2'] ?? '',
            $order['delivery_city'] ?? '',
            $order['delivery_state'] ?? '',
            $order['delivery_postal_code'] ?? '',
        ]);
    }

    return $orders;
}

function backend_update_order_status($orderId, $status, $paymentStatus, $notes = '') {
    $pdo = db();
    if (!$pdo) {
        return false;
    }

    $allowedStatuses = ['pending', 'confirmed', 'paid', 'processing', 'shipped', 'delivered', 'cancelled'];
    $allowedPaymentStatuses = ['pending', 'paid', 'failed', 'refunded'];
    if (!in_array($status, $allowedStatuses, true) || !in_array($paymentStatus, $allowedPaymentStatuses, true)) {
        return false;
    }

    $stmt = $pdo->prepare('
        UPDATE orders
        SET status = ?, payment_status = ?, notes = ?
        WHERE id = ?
    ');
    return $stmt->execute([$status, $paymentStatus, trim((string)$notes), (int)$orderId]);
}

function backend_verify_order_secret($orderId, $secret) {
    $pdo = db();
    if (!$pdo) {
        return false;
    }

    $stmt = $pdo->prepare('SELECT secret_password FROM orders WHERE id = ? LIMIT 1');
    $stmt->execute([(int)$orderId]);
    $expected = trim((string)$stmt->fetchColumn());
    if ($expected === '' || !hash_equals($expected, trim((string)$secret))) {
        return false;
    }

    if (backend_order_secret_verified_column_exists()) {
        $update = $pdo->prepare('UPDATE orders SET secret_verified_at = CURRENT_TIMESTAMP WHERE id = ?');
        $update->execute([(int)$orderId]);
    }

    return true;
}
