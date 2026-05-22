<?php
session_start();
require_once __DIR__ . '/backend.php';

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function admin_redirect($status = '') {
    $anchor = strpos($status, 'order_') === 0 ? '#orders' : '';
    header('Location: admin.php' . ($status !== '' ? '?status=' . urlencode($status) : '') . $anchor);
    exit;
}

function admin_upload_image() {
    if (empty($_FILES['image_file']['name']) || ($_FILES['image_file']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return trim($_POST['image_url'] ?? '');
    }

    if (($_FILES['image_file']['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        return trim($_POST['image_url'] ?? '');
    }

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/gif' => 'gif',
    ];
    $type = mime_content_type($_FILES['image_file']['tmp_name']);
    if (!isset($allowed[$type])) {
        return trim($_POST['image_url'] ?? '');
    }

    $dir = __DIR__ . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'uploads';
    if (!is_dir($dir)) {
        mkdir($dir, 0775, true);
    }

    $fileName = 'dress-' . date('YmdHis') . '-' . random_int(1000, 9999) . '.' . $allowed[$type];
    $target = $dir . DIRECTORY_SEPARATOR . $fileName;
    if (!move_uploaded_file($_FILES['image_file']['tmp_name'], $target)) {
        return trim($_POST['image_url'] ?? '');
    }

    return 'assets/uploads/' . $fileName;
}

if (!backend_is_admin()) {
    http_response_code(403);
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>NEWAVE | Admin Sign In</title>
        <style>
            :root { --accent:#d4b68d; --accent-soft:#e9d7be; --text:#f8f2eb; --muted:rgba(248,242,235,0.68); --border:rgba(255,255,255,0.12); font-family:Inter,system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif; }
            * { box-sizing:border-box; }
            body { margin:0; min-height:100vh; display:grid; place-items:center; background:linear-gradient(180deg,#090b10 0%,#06080d 100%); color:var(--text); }
            .panel { width:min(420px, calc(100% - 2rem)); border:1px solid var(--border); border-radius:1rem; padding:1.25rem; background:rgba(255,255,255,0.04); }
            h1 { margin:0 0 0.5rem; font-size:2rem; }
            p { color:var(--muted); }
            form { display:grid; gap:0.8rem; }
            input { width:100%; border:1px solid var(--border); border-radius:0.8rem; padding:0.85rem 1rem; background:rgba(255,255,255,0.06); color:var(--text); }
            button, a { border:0; border-radius:999px; padding:0.85rem 1rem; background:var(--accent); color:#080a0f; font-weight:900; text-align:center; text-decoration:none; cursor:pointer; }
        </style>
    </head>
    <body>
        <main class="panel">
            <h1>Admin Sign In</h1>
            <p>Use admin@gmail.com with the admin password to manage dresses.</p>
            <form action="auth.php" method="post">
                <input type="hidden" name="action" value="signin" />
                <input type="hidden" name="redirect" value="admin.php" />
                <input type="email" name="email" value="admin@gmail.com" required />
                <input type="password" name="password" placeholder="Password" required />
                <button type="submit">Sign In</button>
            </form>
            <p><a href="index.php">Back to store</a></p>
        </main>
    </body>
    </html>
    <?php
    exit;
}

if (!db_is_available()) {
    exit('Database is required for admin product management.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'save_product') {
        $productId = (int)($_POST['product_id'] ?? 0);
        $categoryId = (int)($_POST['category_id'] ?? 0);
        $categories = backend_all_categories();
        $sourcePage = '';
        foreach ($categories as $category) {
            if ((int)$category['id'] === $categoryId) {
                $sourcePage = $category['page_url'];
                break;
            }
        }

        $saved = backend_save_product([
            'name' => $_POST['name'] ?? '',
            'category_id' => $categoryId,
            'collection_id' => $_POST['collection_id'] ?? 0,
            'description' => $_POST['description'] ?? '',
            'price' => $_POST['price'] ?? '',
            'image_url' => admin_upload_image(),
            'source_page' => $sourcePage,
            'stock_quantity' => $_POST['stock_quantity'] ?? 0,
            'is_featured' => $_POST['is_featured'] ?? 0,
            'is_active' => $_POST['is_active'] ?? 0,
            'sizes' => $_POST['sizes'] ?? '',
            'colors' => $_POST['colors'] ?? '',
        ], $productId);

        admin_redirect($saved ? 'saved' : 'error');
    }

    if ($action === 'toggle_product') {
        $pdo = db();
        $stmt = $pdo->prepare('UPDATE products SET is_active = IF(is_active = 1, 0, 1) WHERE id = ?');
        $stmt->execute([(int)($_POST['product_id'] ?? 0)]);
        admin_redirect('updated');
    }

    if ($action === 'update_order') {
        $updated = backend_update_order_status(
            (int)($_POST['order_id'] ?? 0),
            $_POST['status_value'] ?? '',
            $_POST['payment_status'] ?? '',
            $_POST['notes'] ?? ''
        );
        admin_redirect($updated ? 'order_updated' : 'order_error');
    }

    if ($action === 'verify_secret') {
        $verified = backend_verify_order_secret((int)($_POST['order_id'] ?? 0), $_POST['secret_password'] ?? '');
        admin_redirect($verified ? 'order_secret_verified' : 'order_secret_wrong');
    }
}

$categories = backend_all_categories();
$products = backend_admin_products();
$orders = backend_admin_orders();
$editProduct = !empty($_GET['edit']) ? backend_find_product((int)$_GET['edit']) : null;
$selectedCategory = (int)($editProduct['category_id'] ?? ($categories[0]['id'] ?? 0));
$collections = $selectedCategory ? backend_collections_for_category($selectedCategory) : [];
$collectionsByCategory = [];
foreach ($categories as $category) {
    $collectionsByCategory[(int)$category['id']] = backend_collections_for_category((int)$category['id']);
}
$status = $_GET['status'] ?? '';
$orderStatuses = ['pending', 'confirmed', 'paid', 'processing', 'shipped', 'delivered', 'cancelled'];
$paymentStatuses = ['pending', 'paid', 'failed', 'refunded'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>NEWAVE | Admin</title>
    <style>
        :root { --accent:#d4b68d; --accent-soft:#e9d7be; --text:#f8f2eb; --muted:rgba(248,242,235,0.68); --border:rgba(255,255,255,0.12); font-family:Inter,system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif; }
        * { box-sizing:border-box; }
        body { margin:0; min-height:100vh; background:radial-gradient(circle at top left, rgba(212,182,141,0.12), transparent 28%), linear-gradient(180deg,#090b10 0%,#06080d 100%); color:var(--text); line-height:1.5; }
        a { color:inherit; text-decoration:none; }
        img { display:block; width:100%; height:100%; object-fit:cover; }
        button, input, textarea, select { font:inherit; }
        .container { width:min(1180px, calc(100% - 2rem)); margin:0 auto; }
        header { position:sticky; top:0; z-index:20; background:rgba(8,10,15,0.86); backdrop-filter:blur(20px); border-bottom:1px solid rgba(255,255,255,0.08); }
        .nav { display:flex; justify-content:space-between; align-items:center; gap:1rem; padding:1rem 0; }
        .brand { letter-spacing:0.35em; font-weight:800; }
        .nav-actions { display:flex; gap:0.75rem; align-items:center; flex-wrap:wrap; }
        .button, button { border:0; border-radius:999px; padding:0.75rem 1rem; background:var(--accent); color:#080a0f; font-weight:900; cursor:pointer; }
        .button.secondary, .ghost { border:1px solid var(--border); background:rgba(255,255,255,0.06); color:var(--text); }
        .hero { padding:3rem 0 1.5rem; }
        .eyebrow { margin:0 0 0.7rem; text-transform:uppercase; letter-spacing:0.3em; color:var(--accent-soft); font-size:0.78rem; }
        h1 { margin:0; font-size:clamp(2.4rem,5vw,4rem); line-height:0.95; }
        .layout { display:grid; grid-template-columns:420px 1fr; gap:1rem; align-items:start; padding-bottom:4rem; }
        .panel, .product, .order-card { border:1px solid var(--border); border-radius:1rem; background:rgba(255,255,255,0.04); }
        .panel { padding:1rem; display:grid; gap:0.85rem; position:sticky; top:88px; }
        .grid { display:grid; grid-template-columns:1fr 1fr; gap:0.75rem; }
        label { display:grid; gap:0.35rem; color:var(--muted); font-size:0.9rem; }
        input, textarea, select { width:100%; border:1px solid var(--border); border-radius:0.75rem; padding:0.75rem 0.85rem; background:rgba(255,255,255,0.06); color:var(--text); outline:0; }
        select option { color:#080a0f; }
        textarea { min-height:92px; resize:vertical; }
        .checks { display:flex; gap:1rem; flex-wrap:wrap; color:var(--muted); }
        .checks label { display:flex; align-items:center; gap:0.45rem; }
        .checks input { width:auto; }
        .alert { border:1px solid rgba(212,182,141,0.42); border-radius:0.9rem; padding:0.8rem 1rem; color:var(--accent-soft); background:rgba(212,182,141,0.1); }
        .list { display:grid; gap:0.75rem; }
        .product { display:grid; grid-template-columns:110px 1fr auto; gap:1rem; padding:0.8rem; align-items:center; }
        .thumb { aspect-ratio:4/5; border-radius:0.75rem; overflow:hidden; background:rgba(255,255,255,0.06); }
        .meta { color:var(--muted); font-size:0.92rem; }
        .status { color:var(--accent-soft); font-weight:800; }
        .actions { display:flex; gap:0.5rem; flex-wrap:wrap; justify-content:flex-end; }
        .section-head { display:flex; align-items:end; justify-content:space-between; gap:1rem; margin:0 0 1rem; }
        .orders { display:grid; gap:0.85rem; padding-bottom:4rem; }
        .order-card { padding:1rem; display:grid; gap:0.85rem; }
        .order-top { display:flex; justify-content:space-between; gap:1rem; flex-wrap:wrap; }
        .order-top h3 { margin:0; }
        .order-controls { display:grid; grid-template-columns:1fr 1fr; gap:0.75rem; }
        .order-actions { display:flex; gap:0.6rem; flex-wrap:wrap; align-items:end; }
        .verify-form { display:flex; gap:0.5rem; flex-wrap:wrap; align-items:end; }
        .verify-form input { width:180px; }
        .items-line { color:var(--muted); font-size:0.9rem; }
        .verified { color:#9ce3b0; font-weight:800; }
        .wrong { color:#ffb3a7; }
        @media (max-width:900px) { .layout{grid-template-columns:1fr;} .panel{position:static;} .product{grid-template-columns:84px 1fr;} .actions{grid-column:1/-1; justify-content:flex-start;} }
        @media (max-width:620px) { .container{width:calc(100% - 1.25rem);} .grid,.order-controls{grid-template-columns:1fr;} .nav{align-items:flex-start; flex-direction:column;} }
    </style>
</head>
<body>
    <header>
        <div class="container nav">
            <a class="brand" href="index.php">NEWAVE</a>
            <div class="nav-actions">
                <a class="button secondary" href="index.php">Store</a>
                <form action="auth.php" method="post" style="margin:0;">
                    <input type="hidden" name="action" value="logout" />
                    <input type="hidden" name="redirect" value="admin.php" />
                    <button class="ghost" type="submit">Logout</button>
                </form>
            </div>
        </div>
    </header>
    <main class="container">
        <section class="hero">
            <p class="eyebrow">Admin dashboard</p>
            <h1>Dress manager.</h1>
            <p class="meta">Only admin users can upload dress information and edit catalog display details.</p>
            <div class="nav-actions" style="margin-top:1rem;">
                <a class="button secondary" href="#products">Products</a>
                <a class="button secondary" href="#orders">Orders</a>
            </div>
        </section>

        <section class="layout" id="products">
            <form class="panel" method="post" enctype="multipart/form-data">
                <input type="hidden" name="action" value="save_product" />
                <input type="hidden" name="product_id" value="<?php echo h($editProduct['id'] ?? '0'); ?>" />
                <h2><?php echo $editProduct ? 'Edit Dress' : 'Upload Dress'; ?></h2>
                <?php if ($status): ?><div class="alert"><?php echo h(ucfirst($status)); ?></div><?php endif; ?>
                <label>Name<input name="name" value="<?php echo h($editProduct['name'] ?? ''); ?>" required /></label>
                <div class="grid">
                    <label>Category
                        <select name="category_id" required>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?php echo (int)$category['id']; ?>" <?php echo $selectedCategory === (int)$category['id'] ? 'selected' : ''; ?>><?php echo h($category['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <label>Collection
                        <select name="collection_id" id="collectionSelect" data-current="<?php echo (int)($editProduct['collection_id'] ?? 0); ?>">
                            <option value="">No collection</option>
                            <?php foreach ($collections as $collection): ?>
                                <option value="<?php echo (int)$collection['id']; ?>" <?php echo (int)($editProduct['collection_id'] ?? 0) === (int)$collection['id'] ? 'selected' : ''; ?>><?php echo h($collection['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                </div>
                <div class="grid">
                    <label>Price INR<input name="price" inputmode="numeric" value="<?php echo h(isset($editProduct['price_paise']) ? (int)$editProduct['price_paise'] / 100 : ''); ?>" required /></label>
                    <label>Stock<input name="stock_quantity" inputmode="numeric" value="<?php echo h($editProduct['stock_quantity'] ?? '1'); ?>" /></label>
                </div>
                <label>Description<textarea name="description"><?php echo h($editProduct['description'] ?? ''); ?></textarea></label>
                <label>Image URL<input name="image_url" value="<?php echo h($editProduct['image_url'] ?? ''); ?>" /></label>
                <label>Upload Image<input type="file" name="image_file" accept="image/*" /></label>
                <div class="grid">
                    <label>Sizes<input name="sizes" value="<?php echo h(implode(' ', $editProduct['sizes'] ?? [])); ?>" placeholder="S M L XL" /></label>
                    <label>Colors<input name="colors" value="<?php echo h(implode(', ', $editProduct['colors'] ?? [])); ?>" placeholder="Black, White" /></label>
                </div>
                <div class="checks">
                    <label><input type="checkbox" name="is_featured" value="1" <?php echo !empty($editProduct['is_featured']) ? 'checked' : ''; ?> /> Featured</label>
                    <label><input type="checkbox" name="is_active" value="1" <?php echo !isset($editProduct['is_active']) || !empty($editProduct['is_active']) ? 'checked' : ''; ?> /> Active</label>
                </div>
                <button type="submit"><?php echo $editProduct ? 'Save Changes' : 'Upload Dress'; ?></button>
                <?php if ($editProduct): ?><a class="button secondary" href="admin.php">New Dress</a><?php endif; ?>
            </form>

            <div class="list">
                <?php foreach ($products as $product): ?>
                    <article class="product">
                        <div class="thumb"><img src="<?php echo h($product['image_url'] ?: 'assets/hero-tshirt-model.jpg'); ?>" alt="<?php echo h($product['name']); ?>" /></div>
                        <div>
                            <strong><?php echo h($product['name']); ?></strong>
                            <div class="meta"><?php echo h($product['category']); ?><?php echo $product['collection'] ? ' / ' . h($product['collection']) : ''; ?> | <?php echo h($product['price']); ?></div>
                            <div class="meta">Sizes: <?php echo h(implode(' ', $product['sizes'])); ?> | Colors: <?php echo h(implode(', ', $product['colors'])); ?></div>
                            <div class="status"><?php echo !empty($product['is_active']) ? 'Active' : 'Hidden'; ?><?php echo !empty($product['is_featured']) ? ' | Featured' : ''; ?></div>
                        </div>
                        <div class="actions">
                            <a class="button secondary" href="admin.php?edit=<?php echo (int)$product['id']; ?>">Edit</a>
                            <form method="post" style="margin:0;">
                                <input type="hidden" name="action" value="toggle_product" />
                                <input type="hidden" name="product_id" value="<?php echo (int)$product['id']; ?>" />
                                <button class="ghost" type="submit"><?php echo !empty($product['is_active']) ? 'Hide' : 'Show'; ?></button>
                            </form>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <section id="orders">
            <div class="section-head">
                <div>
                    <p class="eyebrow">Order operations</p>
                    <h2>Current orders.</h2>
                    <p class="meta">Update customer-facing situation and verify the order secret password during pickup or delivery.</p>
                </div>
            </div>

            <div class="orders">
                <?php if (empty($orders)): ?>
                    <div class="order-card meta">No orders yet.</div>
                <?php endif; ?>
                <?php foreach ($orders as $order): ?>
                    <article class="order-card">
                        <div class="order-top">
                            <div>
                                <h3><?php echo h($order['order_number']); ?></h3>
                                <div class="meta"><?php echo h($order['customer_name']); ?> | <?php echo h($order['customer_email']); ?></div>
                                <div class="meta">Phone: <?php echo h($order['customer_phone'] ?? 'Not provided'); ?></div>
                                <div class="meta">Delivery: <?php echo h(implode(', ', $order['delivery_address'] ?? [])); ?></div>
                                <div class="meta"><?php echo h(date('d M Y, h:i A', strtotime($order['created_at']))); ?> | <?php echo h($order['payment_label']); ?> | ₹<?php echo number_format((int)$order['total']); ?></div>
                            </div>
                            <div class="status">
                                <?php echo h($order['current_situation']); ?>
                                <div class="meta">Secret: <?php echo h($order['secret_password']); ?></div>
                                <?php if (!empty($order['secret_verified_at'])): ?>
                                    <div class="verified">Verified <?php echo h(date('d M, h:i A', strtotime($order['secret_verified_at']))); ?></div>
                                <?php endif; ?>
                                <?php if ($status === 'order_secret_wrong'): ?><div class="wrong">Secret password did not match.</div><?php endif; ?>
                            </div>
                        </div>

                        <?php if (!empty($order['items'])): ?>
                            <div class="items-line">
                                <?php
                                $itemLabels = [];
                                foreach ($order['items'] as $item) {
                                    $itemLabels[] = ($item['product_name'] ?? 'Item') . ' x' . (int)($item['quantity'] ?? 1);
                                }
                                echo h(implode(' | ', $itemLabels));
                                ?>
                            </div>
                        <?php endif; ?>

                        <form method="post">
                            <input type="hidden" name="action" value="update_order" />
                            <input type="hidden" name="order_id" value="<?php echo (int)$order['id']; ?>" />
                            <div class="order-controls">
                                <label>Current Situation
                                    <select name="status_value">
                                        <?php foreach ($orderStatuses as $option): ?>
                                            <option value="<?php echo h($option); ?>" <?php echo $order['status'] === $option ? 'selected' : ''; ?>><?php echo h(ucwords($option)); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </label>
                                <label>Payment Status
                                    <select name="payment_status">
                                        <?php foreach ($paymentStatuses as $option): ?>
                                            <option value="<?php echo h($option); ?>" <?php echo $order['payment_status'] === $option ? 'selected' : ''; ?>><?php echo h(ucwords($option)); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </label>
                            </div>
                            <label>Admin Notes<textarea name="notes"><?php echo h($order['notes'] ?? ''); ?></textarea></label>
                            <div class="order-actions">
                                <button type="submit">Update Order</button>
                            </div>
                        </form>

                        <form class="verify-form" method="post">
                            <input type="hidden" name="action" value="verify_secret" />
                            <input type="hidden" name="order_id" value="<?php echo (int)$order['id']; ?>" />
                            <label>Verify Secret<input name="secret_password" placeholder="NW-000000" /></label>
                            <button class="ghost" type="submit">Verify</button>
                        </form>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
    </main>
    <script>
        (() => {
            const categorySelect = document.querySelector('select[name="category_id"]');
            const collectionSelect = document.getElementById('collectionSelect');
            const collections = <?php echo json_encode($collectionsByCategory); ?>;
            if (!categorySelect || !collectionSelect) return;

            const renderCollections = () => {
                const selected = collectionSelect.dataset.current || collectionSelect.value;
                const options = collections[categorySelect.value] || [];
                collectionSelect.innerHTML = '<option value="">No collection</option>';
                options.forEach((item) => {
                    const option = document.createElement('option');
                    option.value = item.id;
                    option.textContent = item.name;
                    option.selected = String(item.id) === String(selected);
                    collectionSelect.appendChild(option);
                });
                collectionSelect.dataset.current = '';
            };

            categorySelect.addEventListener('change', renderCollections);
            renderCollections();
        })();
    </script>
</body>
</html>
