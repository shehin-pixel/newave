<?php
session_start();
require_once __DIR__ . '/catalog_helpers.php';
require_once __DIR__ . '/account_menu.php';
$cartCount = array_sum(array_column($_SESSION['cart'] ?? [], 'quantity'));
$authUser = $_SESSION['auth_user'] ?? null;

$collections = [
    'all' => 'All',
    'shirts' => 'Vintage Shirts',
    'pants' => 'Vintage Pants',
    'denim' => 'Denim',
    'printed' => 'Printed',
    'checks' => 'Checks',
    'workwear' => 'Workwear',
    'formals' => 'Formal Vintage',
];

$vintageItems = [
    [
        'name' => 'Archive Cuban Collar Shirt',
        'type' => 'Shirt',
        'collection' => 'Printed',
        'price' => '₹1,499',
        'color' => 'Olive Print',
        'sizes' => 'M L XL',
        'fit' => 'Relaxed resort fit',
        'era' => '90s inspired',
        'condition' => 'Excellent thrift condition',
        'analysis' => 'Open collar, soft drape, and faded print make it strong for vintage summer styling.',
        'image' => 'https://images.unsplash.com/photo-1617137968427-85924c800a22?auto=format&fit=crop&w=900&q=80',
    ],
    [
        'name' => 'Washed Blue Straight Jeans',
        'type' => 'Pant',
        'collection' => 'Denim',
        'price' => '₹1,399',
        'color' => 'Vintage Blue',
        'sizes' => '28 30 32 34 36',
        'fit' => 'Straight leg',
        'era' => 'Classic 90s denim',
        'condition' => 'Naturally faded',
        'analysis' => 'The straight cut and worn wash pair well with oversized shirts and minimal tees.',
        'image' => 'https://images.unsplash.com/photo-1542272604-787c3835535d?auto=format&fit=crop&w=900&q=80',
    ],
    [
        'name' => 'Heritage Flannel Check Shirt',
        'type' => 'Shirt',
        'collection' => 'Checks',
        'price' => '₹1,099',
        'color' => 'Navy / Rust',
        'sizes' => 'S M L XL XXL',
        'fit' => 'Boxy layer fit',
        'era' => 'Grunge workwear',
        'condition' => 'Softened cotton',
        'analysis' => 'The brushed texture and heavier check pattern make it useful as both shirt and overshirt.',
        'image' => 'https://images.unsplash.com/photo-1589310243389-96a5483213a8?auto=format&fit=crop&w=900&q=80',
    ],
    [
        'name' => 'Pleated Formal Vintage Pants',
        'type' => 'Pant',
        'collection' => 'Formal Vintage',
        'price' => '₹1,899',
        'color' => 'Charcoal',
        'sizes' => '30 32 34 36',
        'fit' => 'Relaxed pleated',
        'era' => 'Old-school tailoring',
        'condition' => 'Premium finish',
        'analysis' => 'Pleats and a wider fall give this pant the refined vintage tailoring feel.',
        'image' => 'assets/formal-pants.jpg',
    ],
    [
        'name' => 'Faded Oxford Button Shirt',
        'type' => 'Shirt',
        'collection' => 'Vintage Shirts',
        'price' => '₹999',
        'color' => 'Off White',
        'sizes' => 'S M L XL',
        'fit' => 'Regular vintage fit',
        'era' => 'College classic',
        'condition' => 'Clean and crisp',
        'analysis' => 'Simple texture and a clean collar make it a reliable base for vintage smart casual looks.',
        'image' => 'https://images.unsplash.com/photo-1512436991641-6745cdb1723f?auto=format&fit=crop&w=900&q=80',
    ],
    [
        'name' => 'Wide Skate Denim Pants',
        'type' => 'Pant',
        'collection' => 'Vintage Pants',
        'price' => '₹1,599',
        'color' => 'Black Wash',
        'sizes' => '28 30 32 34 36',
        'fit' => 'Baggy wide leg',
        'era' => 'Y2K street',
        'condition' => 'Washed and broken-in',
        'analysis' => 'The loose silhouette gives the outfit a vintage streetwear base without feeling costume-like.',
        'image' => 'https://images.unsplash.com/photo-1555689502-c4b22d76c56f?auto=format&fit=crop&w=900&q=80',
    ],
    [
        'name' => 'Indigo Utility Denim Shirt',
        'type' => 'Shirt',
        'collection' => 'Workwear',
        'price' => '₹1,599',
        'color' => 'Indigo',
        'sizes' => 'S M L XL',
        'fit' => 'Structured utility fit',
        'era' => 'Workwear archive',
        'condition' => 'Heavy cotton feel',
        'analysis' => 'Utility pockets and denim texture give it the practical vintage workwear identity.',
        'image' => 'https://images.unsplash.com/photo-1578932750294-f5075e85f44a?auto=format&fit=crop&w=900&q=80',
    ],
    [
        'name' => 'Coffee Brown Tailored Pants',
        'type' => 'Pant',
        'collection' => 'Formal Vintage',
        'price' => '₹1,799',
        'color' => 'Coffee',
        'sizes' => '30 32 34 36 38',
        'fit' => 'Tapered formal',
        'era' => 'Retro office wear',
        'condition' => 'Sharp crease',
        'analysis' => 'The darker brown tone and clean taper work well with printed shirts or tucked polos.',
        'image' => 'https://images.unsplash.com/photo-1624378439575-d8705ad7ae80?auto=format&fit=crop&w=900&q=80',
    ],
    [
        'name' => 'Stone Embellished Party Shirt',
        'type' => 'Shirt',
        'collection' => 'Vintage Shirts',
        'price' => '₹1,999',
        'color' => 'Light Blue',
        'sizes' => 'M L XL XXL',
        'fit' => 'Statement regular fit',
        'era' => 'Retro party wear',
        'condition' => 'Occasion ready',
        'analysis' => 'Subtle embellishment gives the shirt a dressed-up vintage look without overpowering the outfit.',
        'image' => 'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?auto=format&fit=crop&w=900&q=80',
    ],
    [
        'name' => 'Olive Utility Cargo Pants',
        'type' => 'Pant',
        'collection' => 'Workwear',
        'price' => '₹1,699',
        'color' => 'Olive',
        'sizes' => 'S M L XL XXL',
        'fit' => 'Relaxed cargo',
        'era' => 'Military workwear',
        'condition' => 'Durable daily wear',
        'analysis' => 'Cargo pockets, olive tone, and relaxed shape make it a strong vintage utility piece.',
        'image' => 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=900&q=80',
    ],
    [
        'name' => 'Monsoon Printed Shirt',
        'type' => 'Shirt',
        'collection' => 'Printed',
        'price' => '₹1,299',
        'color' => 'Navy',
        'sizes' => 'S M L XL XXL',
        'fit' => 'Easy half-sleeve fit',
        'era' => 'Vacation vintage',
        'condition' => 'Lightweight',
        'analysis' => 'The printed surface works best with plain jeans or formal vintage trousers.',
        'image' => 'https://images.unsplash.com/photo-1523398002811-999ca8dec234?auto=format&fit=crop&w=900&q=80',
    ],
    [
        'name' => 'Ice Wash Baggy Jeans',
        'type' => 'Pant',
        'collection' => 'Denim',
        'price' => '₹1,899',
        'color' => 'Ice Blue',
        'sizes' => '28 30 32 34 36',
        'fit' => 'Wide leg baggy',
        'era' => 'Late 90s denim',
        'condition' => 'Soft worn wash',
        'analysis' => 'The pale wash and volume make it ideal for oversized vintage shirts and streetwear layers.',
        'image' => 'https://images.unsplash.com/photo-1555689502-c4b22d76c56f?auto=format&fit=crop&w=900&q=80',
    ],
];
$vintageItems = catalog_append_database_products($vintageItems, 'vintage');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>NEWAVE | Vintage Collection</title>
    <style>
        :root {
            --bg: #080a0f;
            --surface: rgba(255,255,255,0.05);
            --surface-strong: rgba(255,255,255,0.1);
            --accent: #d4b68d;
            --accent-soft: #e9d7be;
            --text: #f8f2eb;
            --muted: rgba(248,242,235,0.68);
            --border: rgba(255,255,255,0.12);
            font-family: Inter, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            margin: 0;
            min-height: 100vh;
            background: radial-gradient(circle at top left, rgba(212,182,141,0.12), transparent 28%),
                linear-gradient(180deg, #090b10 0%, #06080d 100%);
            color: var(--text);
            line-height: 1.5;
        }
        img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        a { color: inherit; text-decoration: none; }
        button { font: inherit; }
        .container {
            width: min(1180px, calc(100% - 2rem));
            margin: 0 auto;
        }
        header {
            position: sticky;
            top: 0;
            z-index: 20;
            backdrop-filter: blur(20px);
            background: rgba(8,10,15,0.78);
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }
        .nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 1rem 0;
        }
        .brand {
            font-size: 1rem;
            letter-spacing: 0.35em;
            font-weight: 700;
            text-transform: uppercase;
        }
        .nav-links {
            display: flex;
            align-items: center;
            gap: 1.4rem;
            color: var(--muted);
            font-size: 0.95rem;
        }
        .nav-links a:hover,
        .nav-links .active { color: var(--text); }
        .nav-actions {
            display: flex;
            align-items: center;
            gap: 0.85rem;
        }
        .icon-button {
            position: relative;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 1px solid var(--border);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: var(--muted);
            background: rgba(255,255,255,0.04);
            cursor: pointer;
        }
        .cart-badge {
            position: absolute;
            top: -6px;
            right: -6px;
            min-width: 20px;
            height: 20px;
            padding: 0 6px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: var(--accent);
            color: #080a0f;
            font-size: 0.72rem;
            font-weight: 900;
        }
        .nav-icon { width:18px; height:18px; fill:none; stroke:currentColor; stroke-width:2; stroke-linecap:round; stroke-linejoin:round; }
        .icon-button { color:var(--accent-soft); background:linear-gradient(145deg, rgba(255,255,255,0.12), rgba(255,255,255,0.04)); box-shadow:inset 0 1px 0 rgba(255,255,255,0.12), 0 12px 26px rgba(0,0,0,0.2); transition:transform 0.2s ease, background 0.2s ease, border-color 0.2s ease, color 0.2s ease; }
        .icon-button:hover { transform:translateY(-1px); border-color:rgba(212,182,141,0.48); background:rgba(212,182,141,0.14); color:var(--text); }
        .cart-badge { top:-7px; right:-7px; border:2px solid #080a0f; box-shadow:0 6px 16px rgba(212,182,141,0.3); }
        .search-form {
            width: 40px;
            height: 40px;
            border: 1px solid var(--border);
            border-radius: 999px;
            display: flex;
            align-items: center;
            background: linear-gradient(145deg, rgba(255,255,255,0.1), rgba(255,255,255,0.04));
            overflow: hidden;
            box-shadow: inset 0 1px 0 rgba(255,255,255,0.1), 0 12px 26px rgba(0,0,0,0.18);
            transition: width 0.24s ease, background 0.24s ease, border-color 0.24s ease;
        }
        .search-form.is-open,
        .search-form:focus-within {
            width: 240px;
            border-color: rgba(212,182,141,0.44);
            background: rgba(255,255,255,0.08);
        }
        .search-form .icon-button {
            border: 0;
            background: transparent;
            box-shadow: none;
            flex: 0 0 40px;
        }
        .search-input {
            width: 0;
            min-width: 0;
            border: 0;
            outline: 0;
            opacity: 0;
            color: var(--text);
            background: transparent;
            transition: width 0.24s ease, opacity 0.2s ease;
        }
        .search-form.is-open .search-input,
        .search-form:focus-within .search-input {
            width: 170px;
            opacity: 1;
        }
        .search-input::placeholder { color: var(--muted); }
        .sign-in {
            padding: 0.75rem 1.25rem;
            border: 1px solid var(--border);
            border-radius: 999px;
            background: rgba(255,255,255,0.06);
            color: var(--text);
            font-weight: 600;
            cursor: pointer;
        }
        .page-hero {
            display: grid;
            grid-template-columns: 0.9fr 1.1fr;
            gap: 2rem;
            align-items: stretch;
            padding: 4rem 0 2rem;
        }
        .page-copy {
            display: flex;
            flex-direction: column;
            justify-content: center;
            max-width: 560px;
        }
        .eyebrow {
            text-transform: uppercase;
            letter-spacing: 0.3em;
            color: var(--accent-soft);
            font-size: 0.78rem;
            margin: 0 0 1rem;
        }
        h1 {
            margin: 0;
            font-size: clamp(2.8rem, 5vw, 4.6rem);
            line-height: 0.95;
            letter-spacing: -0.03em;
        }
        .page-copy p {
            margin: 1.5rem 0 0;
            color: var(--muted);
            max-width: 520px;
        }
        .hero-panel {
            min-height: 430px;
            border-radius: 1.8rem;
            overflow: hidden;
            border: 1px solid var(--border);
            background: #111317;
            position: relative;
        }
        .hero-panel::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(8,10,15,0.02), rgba(8,10,15,0.72));
        }
        .hero-label {
            position: absolute;
            left: 1.25rem;
            right: 1.25rem;
            bottom: 1.25rem;
            z-index: 1;
            display: flex;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
            padding: 1rem 1.15rem;
            border-radius: 1rem;
            border: 1px solid rgba(255,255,255,0.12);
            background: rgba(0,0,0,0.36);
            backdrop-filter: blur(12px);
        }
        .hero-label strong { color: #f3e4cc; }
        .hero-label span { color: rgba(248,242,235,0.7); }
        .toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            margin: 2rem 0 1.25rem;
            flex-wrap: wrap;
        }
        .toolbar h2 {
            margin: 0;
            font-size: 1.9rem;
            letter-spacing: -0.03em;
        }
        .chips {
            display: flex;
            gap: 0.7rem;
            flex-wrap: wrap;
        }
        .chip {
            border: 1px solid var(--border);
            border-radius: 999px;
            padding: 0.7rem 1rem;
            color: var(--muted);
            background: rgba(255,255,255,0.04);
            font-weight: 700;
            font-size: 0.9rem;
        }
        .chip:first-child {
            color: #080a0f;
            background: var(--accent);
            border-color: transparent;
        }
        .product-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 1.1rem;
            padding-bottom: 4rem;
        }
        .product-card {
            border: 1px solid var(--border);
            border-radius: 1.3rem;
            overflow: hidden;
            background: rgba(255,255,255,0.04);
            transition: transform 0.22s ease, border-color 0.22s ease, background 0.22s ease;
        }
        .product-card:hover {
            transform: translateY(-4px);
            border-color: rgba(212,182,141,0.4);
            background: rgba(255,255,255,0.07);
        }
        .product-image {
            aspect-ratio: 4 / 5;
            background: rgba(255,255,255,0.06);
        }
        .product-info {
            padding: 1rem;
            display: grid;
            gap: 0.55rem;
        }
        .product-meta {
            display: flex;
            justify-content: space-between;
            gap: 0.75rem;
            color: var(--accent-soft);
            font-size: 0.78rem;
            letter-spacing: 0.16em;
            text-transform: uppercase;
        }
        .product-info h3 {
            margin: 0;
            font-size: 1.05rem;
            line-height: 1.25;
        }
        .details {
            display: grid;
            gap: 0.25rem;
            color: var(--muted);
            font-size: 0.9rem;
        }
        .analysis {
            margin: 0;
            color: rgba(248,242,235,0.78);
            font-size: 0.9rem;
            line-height: 1.55;
        }
        .price-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding-top: 0.35rem;
        }
        .price {
            color: #f3e4cc;
            font-weight: 800;
            font-size: 1.05rem;
        }
        .add {
            border: 1px solid rgba(212,182,141,0.42);
            border-radius: 999px;
            padding: 0.5rem 0.8rem;
            background: rgba(212,182,141,0.12);
            color: var(--accent-soft);
            font-weight: 800;
            cursor: pointer;
        }
        .footer {
            padding: 2.5rem 0 3rem;
            border-top: 1px solid rgba(255,255,255,0.08);
        }
        .footer-bottom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 0.75rem;
            color: rgba(255,255,255,0.64);
            font-size: 0.92rem;
        }
        @media (max-width: 980px) {
            .page-hero { grid-template-columns: 1fr; }
            .product-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .nav { flex-wrap: wrap; }
        }
        @media (max-width: 680px) {
            .container { width: calc(100% - 1.25rem); }
            .nav { flex-direction: column; align-items: stretch; gap: 0.8rem; }
            .nav-links { gap: 0.75rem; flex-wrap: wrap; }
            .nav-actions { justify-content: space-between; flex-wrap: wrap; }
            .search-form.is-open,
            .search-form:focus-within { width: 100%; }
            .search-form.is-open .search-input,
            .search-form:focus-within .search-input { width: calc(100% - 48px); }
            .hero-panel { min-height: 360px; }
            .product-grid { grid-template-columns: 1fr; }
            .toolbar { align-items: flex-start; }
            .chip { padding: 0.62rem 0.85rem; }
        }
    </style>
</head>
<body>
    <header>
        <div class="container nav">
            <a class="brand" href="index.php">NEWAVE</a>
            <div class="nav-links">
                <a href="index.php">Home</a>
                <a href="shirts.php">Shirts</a>
                <a href="pants.php">Pants</a>
                <a class="active" href="vintage.php">Vintage</a>
                <a href="tshirts.php">T-Shirts</a>
                <a href="formals.php">Formals</a>
            </div>
            <div class="nav-actions">
                <form class="search-form" action="search.php" method="get">
                    <button class="icon-button" type="button" aria-label="Search" onclick="const form=this.closest('form'); const input=form.querySelector('input'); if(form.classList.contains('is-open') && input.value.trim()){ form.submit(); return; } form.classList.add('is-open'); input.focus();"><svg class="nav-icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"></circle><path d="m16.5 16.5 4 4"></path></svg></button>
                    <input class="search-input" type="search" name="q" placeholder="Search dress" />
                </form>
                <a class="icon-button" href="cart.php" aria-label="Cart"><svg class="nav-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 8h12l-1 12H7L6 8Z"></path><path d="M9 8a3 3 0 0 1 6 0"></path></svg><?php if ($cartCount > 0): ?><span class="cart-badge"><?php echo $cartCount; ?></span><?php endif; ?></a>
                <?php if ($authUser): ?>
                    <?php render_account_menu($authUser, basename($_SERVER['PHP_SELF'])); ?>
                <?php else: ?>
                    <button class="sign-in auth-trigger" type="button" data-auth-open>Sign In</button>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <main class="container">
        <section class="page-hero">
            <div class="page-copy">
                <p class="eyebrow">Vintage shirts / vintage pants / archive fits</p>
                <h1>Vintage pieces with a reason to exist.</h1>
                <p>Each NEWAVE vintage item is selected by silhouette, texture, condition, and styling range, so the page mixes shirts and pants that can actually build full outfits.</p>
            </div>
            <div class="hero-panel">
                <img src="assets/vintage-model.jpg" alt="Male model wearing a vintage shirt and jeans" />
                <div class="hero-label">
                    <strong>Analysed vintage edit</strong>
                    <span>Starting ₹999</span>
                </div>
            </div>
        </section>

        <section>
            <div class="toolbar">
                <h2>Shop Vintage</h2>
                <div class="chips" aria-label="Vintage collections">
                    <?php foreach ($collections as $slug => $label): ?>
                        <a class="chip" href="#<?php echo $slug; ?>"><?php echo $label; ?></a>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="product-grid">
                <?php foreach ($vintageItems as $item): ?>
                    <article class="product-card">
                        <div class="product-image">
                            <img src="<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>" />
                        </div>
                        <div class="product-info">
                            <div class="product-meta">
                                <span><?php echo $item['type']; ?></span>
                                <span><?php echo $item['collection']; ?></span>
                            </div>
                            <h3><?php echo $item['name']; ?></h3>
                            <div class="details">
                                <span>Color: <?php echo $item['color']; ?></span>
                                <span>Sizes: <?php echo $item['sizes']; ?></span>
                                <span>Fit: <?php echo $item['fit']; ?></span>
                                <span>Era: <?php echo $item['era']; ?></span>
                                <span>Condition: <?php echo $item['condition']; ?></span>
                            </div>
                            <p class="analysis"><?php echo $item['analysis']; ?></p>
                            <div class="price-row">
                                <span class="price"><?php echo $item['price']; ?></span>
                                <form action="add_to_cart.php" method="post">
                                    <input type="hidden" name="name" value="<?php echo $item['name']; ?>" />
                                    <input type="hidden" name="category" value="Vintage" />
                                    <input type="hidden" name="collection" value="<?php echo $item['type']; ?> / <?php echo $item['collection']; ?>" />
                                    <input type="hidden" name="price" value="<?php echo $item['price']; ?>" />
                                    <input type="hidden" name="color" value="<?php echo $item['color']; ?>" />
                                    <input type="hidden" name="sizes" value="<?php echo $item['sizes']; ?>" />
                                    <input type="hidden" name="image" value="<?php echo $item['image']; ?>" />
                                    <input type="hidden" name="product_id" value="<?php echo (int)($item['product_id'] ?? 0); ?>" />
                                    <input type="hidden" name="url" value="vintage.php" />
                                    <input type="hidden" name="redirect" value="vintage.php" />
                                    <button class="add" type="submit">Add</button>
                                </form>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
    </main>

    <footer class="footer">
        <div class="container" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(120px,1fr));gap:1rem;margin-bottom:1.5rem;">
            <a href="instagram.php">Instagram</a>
            <a href="contact.php">Contact</a>
            <a href="about.php">About</a>
            <a href="privacy.php">Privacy Policy</a>
            <a href="terms.php">Terms</a>
        </div>
        <div class="container footer-bottom">
            <span>© 2026 NEWAVE</span>
            <span>Vintage shirts and pants, curated for full fits.</span>
        </div>
    </footer>
    <?php include 'auth_modal.php'; ?>
</body>
</html>
