<?php
session_start();
require_once __DIR__ . '/account_menu.php';

$cart = $_SESSION['cart'] ?? [];
$id = $_GET['id'] ?? $_POST['id'] ?? '';

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

if ($id === '' || !isset($cart[$id])) {
    header('Location: cart.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['cart'][$id]['selected_size'] = trim($_POST['selected_size'] ?? '');
    $_SESSION['cart'][$id]['selected_color'] = trim($_POST['selected_color'] ?? '');
    header('Location: product_overview.php?id=' . urlencode($id) . '&saved=1');
    exit;
}

$item = $_SESSION['cart'][$id];
$cartCount = array_sum(array_column($_SESSION['cart'] ?? [], 'quantity'));
$authUser = $_SESSION['auth_user'] ?? null;
$sizes = preg_split('/\s+/', trim($item['sizes'] ?? ''));
$colors = preg_split('/\s*\/\s*|\s*,\s*/', trim($item['color'] ?? ''));
$selectedSize = $item['selected_size'] ?? ($sizes[0] ?? '');
$selectedColor = $item['selected_color'] ?? ($colors[0] ?? '');

$relatedCatalog = [
    'Shirts' => [
        ['name' => 'Linear Oxford Shirt', 'collection' => 'Plain', 'price' => '₹999', 'color' => 'White', 'sizes' => 'S M L XL XXL', 'image' => 'https://images.unsplash.com/photo-1512436991641-6745cdb1723f?auto=format&fit=crop&w=900&q=80', 'url' => 'shirts.php'],
        ['name' => 'Metro Checked Overshirt', 'collection' => 'Checks', 'price' => '₹1,699', 'color' => 'Charcoal', 'sizes' => 'S M L XL', 'image' => 'https://images.unsplash.com/photo-1603252109303-2751441dd157?auto=format&fit=crop&w=900&q=80', 'url' => 'shirts.php'],
        ['name' => 'Mosaic Printed Shirt', 'collection' => 'Printed', 'price' => '₹1,199', 'color' => 'Black', 'sizes' => 'S M L XL', 'image' => 'https://images.unsplash.com/photo-1607345366928-199ea26cfe3e?auto=format&fit=crop&w=900&q=80', 'url' => 'shirts.php'],
    ],
    'Pants' => [
        ['name' => 'Linear Straight Fit Jeans', 'collection' => 'Jeans', 'price' => '₹1,499', 'color' => 'Washed Blue', 'sizes' => '28 30 32 34 36', 'image' => 'https://images.unsplash.com/photo-1542272604-787c3835535d?auto=format&fit=crop&w=900&q=80', 'url' => 'pants.php'],
        ['name' => 'Urban Utility Cargo Pants', 'collection' => 'Cargo', 'price' => '₹1,699', 'color' => 'Olive', 'sizes' => 'S M L XL XXL', 'image' => 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=900&q=80', 'url' => 'pants.php'],
        ['name' => 'Wide Leg Baggy Denim', 'collection' => 'Baggy', 'price' => '₹1,899', 'color' => 'Ice Blue', 'sizes' => '28 30 32 34 36', 'image' => 'https://images.unsplash.com/photo-1555689502-c4b22d76c56f?auto=format&fit=crop&w=900&q=80', 'url' => 'pants.php'],
    ],
    'T-Shirts' => [
        ['name' => 'Core Heavyweight Tee', 'collection' => 'Plain', 'price' => '₹499', 'color' => 'Black', 'sizes' => 'S M L XL XXL', 'image' => 'assets/tshirt-model.jpg', 'url' => 'tshirts.php'],
        ['name' => 'Jacquard Half-Zip Polo', 'collection' => 'Polo', 'price' => '₹1,199', 'color' => 'Ivory', 'sizes' => 'S M L XL', 'image' => 'https://images.unsplash.com/photo-1562157873-818bc0726f68?auto=format&fit=crop&w=900&q=80', 'url' => 'tshirts.php'],
        ['name' => 'Vintage Graphic Tee', 'collection' => 'Printed', 'price' => '₹899', 'color' => 'Washed Navy', 'sizes' => 'S M L XL', 'image' => 'https://images.unsplash.com/photo-1523398002811-999ca8dec234?auto=format&fit=crop&w=900&q=80', 'url' => 'tshirts.php'],
    ],
    'Formals' => [
        ['name' => 'Black Two-Piece Suit', 'collection' => 'Suits', 'price' => '₹4,999', 'color' => 'Black', 'sizes' => '38 40 42 44', 'image' => 'assets/formal-suit-model.jpg', 'url' => 'formals.php'],
        ['name' => 'Crisp White Formal Shirt', 'collection' => 'Formal Shirts', 'price' => '₹1,299', 'color' => 'White', 'sizes' => 'S M L XL XXL', 'image' => 'https://images.unsplash.com/photo-1594938298603-c8148c4dae35?auto=format&fit=crop&w=900&q=80', 'url' => 'formals.php'],
        ['name' => 'Navy Structured Blazer', 'collection' => 'Blazers', 'price' => '₹3,499', 'color' => 'Navy', 'sizes' => '38 40 42 44', 'image' => 'https://images.unsplash.com/photo-1507679799987-c73779587ccf?auto=format&fit=crop&w=900&q=80', 'url' => 'formals.php'],
    ],
    'Vintage' => [
        ['name' => 'Archive Cuban Collar Shirt', 'collection' => 'Vintage Shirts', 'price' => '₹1,499', 'color' => 'Olive Print', 'sizes' => 'M L XL', 'image' => 'https://images.unsplash.com/photo-1617137968427-85924c800a22?auto=format&fit=crop&w=900&q=80', 'url' => 'vintage.php'],
        ['name' => 'Washed Blue Straight Jeans', 'collection' => 'Vintage Pants', 'price' => '₹1,399', 'color' => 'Vintage Blue', 'sizes' => '28 30 32 34 36', 'image' => 'https://images.unsplash.com/photo-1542272604-787c3835535d?auto=format&fit=crop&w=900&q=80', 'url' => 'vintage.php'],
        ['name' => 'Heritage Flannel Check Shirt', 'collection' => 'Checks', 'price' => '₹1,099', 'color' => 'Navy / Rust', 'sizes' => 'S M L XL XXL', 'image' => 'https://images.unsplash.com/photo-1589310243389-96a5483213a8?auto=format&fit=crop&w=900&q=80', 'url' => 'vintage.php'],
    ],
];
$related = array_values(array_filter($relatedCatalog[$item['category']] ?? [], fn($product) => $product['name'] !== $item['name']));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>NEWAVE | <?php echo h($item['name']); ?></title>
    <style>
        :root { --bg:#080a0f; --accent:#d4b68d; --accent-soft:#e9d7be; --text:#f8f2eb; --muted:rgba(248,242,235,0.68); --border:rgba(255,255,255,0.12); font-family:Inter,system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif; }
        * { box-sizing:border-box; }
        body { margin:0; min-height:100vh; background:radial-gradient(circle at top left, rgba(212,182,141,0.12), transparent 28%), linear-gradient(180deg,#090b10 0%,#06080d 100%); color:var(--text); line-height:1.5; }
        img { display:block; width:100%; height:100%; object-fit:cover; }
        a { color:inherit; text-decoration:none; } button,select { font:inherit; }
        .container { width:min(1180px, calc(100% - 2rem)); margin:0 auto; }
        header { position:sticky; top:0; z-index:20; backdrop-filter:blur(20px); background:rgba(8,10,15,0.78); border-bottom:1px solid rgba(255,255,255,0.08); }
        .nav { display:flex; align-items:center; justify-content:space-between; gap:1rem; padding:1rem 0; }
        .brand { font-size:1rem; letter-spacing:0.35em; font-weight:700; text-transform:uppercase; }
        .nav-links,.nav-actions { display:flex; align-items:center; gap:1.4rem; color:var(--muted); font-size:0.95rem; }
        .nav-links a:hover,.nav-links .active { color:var(--text); }
        .icon-button { position:relative; width:40px; height:40px; border-radius:50%; border:1px solid var(--border); display:inline-flex; align-items:center; justify-content:center; color:var(--accent-soft); background:linear-gradient(145deg, rgba(255,255,255,0.12), rgba(255,255,255,0.04)); box-shadow:inset 0 1px 0 rgba(255,255,255,0.12), 0 12px 26px rgba(0,0,0,0.2); transition:transform 0.2s ease, background 0.2s ease, border-color 0.2s ease, color 0.2s ease; }
        .icon-button:hover { transform:translateY(-1px); border-color:rgba(212,182,141,0.48); background:rgba(212,182,141,0.14); color:var(--text); }
        .nav-icon { width:18px; height:18px; fill:none; stroke:currentColor; stroke-width:2; stroke-linecap:round; stroke-linejoin:round; }
        .cart-badge { position:absolute; top:-7px; right:-7px; min-width:20px; height:20px; padding:0 6px; border:2px solid #080a0f; border-radius:999px; display:inline-flex; align-items:center; justify-content:center; background:var(--accent); color:#080a0f; font-size:0.72rem; font-weight:900; box-shadow:0 6px 16px rgba(212,182,141,0.3); }
        .overview { display:grid; grid-template-columns:0.9fr 1.1fr; gap:2rem; align-items:start; padding:4rem 0 2rem; }
        .image-panel { aspect-ratio:4/5; border:1px solid var(--border); border-radius:1.4rem; overflow:hidden; background:rgba(255,255,255,0.04); }
        .detail-panel { border:1px solid var(--border); border-radius:1.4rem; background:rgba(255,255,255,0.04); padding:1.25rem; display:grid; gap:1rem; }
        .eyebrow { margin:0; color:var(--accent-soft); text-transform:uppercase; letter-spacing:0.28em; font-size:0.78rem; }
        h1 { margin:0; font-size:clamp(2.4rem,5vw,4rem); line-height:0.95; letter-spacing:-0.03em; }
        .muted { color:var(--muted); margin:0; }
        .price { color:#f3e4cc; font-size:1.4rem; font-weight:900; }
        .selection-form { display:grid; gap:0.85rem; }
        .selectors { display:grid; grid-template-columns:1fr 1fr; gap:0.8rem; }
        label { display:grid; gap:0.4rem; color:var(--muted); font-size:0.9rem; }
        select { width:100%; border:1px solid var(--border); border-radius:0.9rem; padding:0.85rem 1rem; color:var(--text); background:#111317; outline:0; }
        .save, .add { border:0; border-radius:999px; padding:0.9rem 1rem; background:var(--accent); color:#080a0f; font-weight:900; cursor:pointer; }
        .save { width:100%; margin-top:0.15rem; }
        .notice { border:1px solid rgba(212,182,141,0.42); border-radius:1rem; padding:0.85rem 1rem; color:var(--accent-soft); background:rgba(212,182,141,0.1); }
        .related { padding:1rem 0 4rem; }
        .related h2 { margin:0 0 1rem; font-size:1.8rem; }
        .grid { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:1rem; }
        .card { border:1px solid var(--border); border-radius:1rem; overflow:hidden; background:rgba(255,255,255,0.04); }
        .card-image { aspect-ratio:4/5; }
        .card-body { padding:1rem; display:grid; gap:0.55rem; }
        .card h3 { margin:0; font-size:1rem; }
        .footer { padding:2.5rem 0 3rem; border-top:1px solid rgba(255,255,255,0.08); }
        .footer-bottom { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:0.75rem; color:rgba(255,255,255,0.64); font-size:0.92rem; }
        @media (max-width:850px) { .overview{grid-template-columns:1fr;} .grid{grid-template-columns:1fr;} .selectors{grid-template-columns:1fr;} .nav{flex-direction:column; align-items:flex-start;} .nav-links{flex-wrap:wrap; gap:0.75rem;} }
    </style>
</head>
<body>
    <header>
        <div class="container nav">
            <a class="brand" href="index.php">NEWAVE</a>
            <div class="nav-links">
                <a href="index.php">Home</a>
                <a href="cart.php" class="active">Cart</a>
            </div>
            <div class="nav-actions">
                <a class="icon-button" href="cart.php" aria-label="Cart"><svg class="nav-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 8h12l-1 12H7L6 8Z"></path><path d="M9 8a3 3 0 0 1 6 0"></path></svg><?php if ($cartCount > 0): ?><span class="cart-badge"><?php echo $cartCount; ?></span><?php endif; ?></a>
                <?php if ($authUser): ?>
                    <?php render_account_menu($authUser, 'product_overview.php?id=' . urlencode($id)); ?>
                <?php else: ?>
                    <button class="auth-trigger" type="button" data-auth-open>Sign In</button>
                <?php endif; ?>
            </div>
        </div>
    </header>
    <main class="container">
        <section class="overview">
            <div class="image-panel"><img src="<?php echo h($item['image']); ?>" alt="<?php echo h($item['name']); ?>" /></div>
            <div class="detail-panel">
                <p class="eyebrow"><?php echo h($item['category']); ?> / <?php echo h($item['collection']); ?></p>
                <h1><?php echo h($item['name']); ?></h1>
                <p class="muted">Choose the exact size and color for this cart item before checkout.</p>
                <div class="price"><?php echo h($item['price']); ?></div>
                <?php if (($_GET['saved'] ?? '') === '1'): ?><div class="notice">Selection saved to your cart.</div><?php endif; ?>
                <form class="selection-form" method="post">
                    <input type="hidden" name="id" value="<?php echo h($id); ?>" />
                    <div class="selectors">
                        <label>Size
                            <select name="selected_size" required>
                                <?php foreach ($sizes as $size): if ($size === '') continue; ?>
                                    <option value="<?php echo h($size); ?>" <?php echo $selectedSize === $size ? 'selected' : ''; ?>><?php echo h($size); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                        <label>Color
                            <select name="selected_color" required>
                                <?php foreach ($colors as $color): if ($color === '') continue; ?>
                                    <option value="<?php echo h($color); ?>" <?php echo $selectedColor === $color ? 'selected' : ''; ?>><?php echo h($color); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                    </div>
                    <button class="save" type="submit">Save Selection</button>
                </form>
                <p class="muted">Quantity in cart: <?php echo (int)$item['quantity']; ?></p>
            </div>
        </section>
        <section class="related">
            <h2>Related dresses</h2>
            <div class="grid">
                <?php foreach ($related as $product): ?>
                    <article class="card">
                        <div class="card-image"><img src="<?php echo h($product['image']); ?>" alt="<?php echo h($product['name']); ?>" /></div>
                        <div class="card-body">
                            <p class="eyebrow"><?php echo h($product['collection']); ?></p>
                            <h3><?php echo h($product['name']); ?></h3>
                            <p class="muted">Color: <?php echo h($product['color']); ?></p>
                            <strong><?php echo h($product['price']); ?></strong>
                            <form action="add_to_cart.php" method="post">
                                <input type="hidden" name="name" value="<?php echo h($product['name']); ?>" />
                                <input type="hidden" name="category" value="<?php echo h($item['category']); ?>" />
                                <input type="hidden" name="collection" value="<?php echo h($product['collection']); ?>" />
                                <input type="hidden" name="price" value="<?php echo h($product['price']); ?>" />
                                <input type="hidden" name="color" value="<?php echo h($product['color']); ?>" />
                                <input type="hidden" name="sizes" value="<?php echo h($product['sizes']); ?>" />
                                <input type="hidden" name="image" value="<?php echo h($product['image']); ?>" />
                                <input type="hidden" name="url" value="<?php echo h($product['url']); ?>" />
                                <input type="hidden" name="redirect" value="cart.php" />
                                <button class="add" type="submit">Add Related</button>
                            </form>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
    </main>
    <footer class="footer"><?php $footerTagline = 'Dress overview and cart styling choices.'; include 'footer_links.php'; ?></footer>
    <?php include 'auth_modal.php'; ?>
</body>
</html>
