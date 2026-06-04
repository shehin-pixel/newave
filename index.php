<?php
session_start();
// NEWAVE landing page
require_once __DIR__ . '/account_menu.php';
$cartCount = array_sum(array_column($_SESSION['cart'] ?? [], 'quantity'));
$authUser = $_SESSION['auth_user'] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>NEWAVE | Curated Indian Menswear</title>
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
        * {
            box-sizing: border-box;
        }
        html {
            scroll-behavior: smooth;
        }
        body {
            margin: 0;
            min-height: 100vh;
            background: radial-gradient(circle at top, rgba(212,182,141,0.08), transparent 24%),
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
        .nav-links a {
            transition: color 0.2s ease;
        }
        .nav-links a:hover { color: var(--text); }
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
            transition: transform 0.2s ease, background 0.2s ease, color 0.2s ease;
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
        .nav-icon {
            width: 18px;
            height: 18px;
            fill: none;
            stroke: currentColor;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }
        .icon-button {
            color: var(--accent-soft);
            background: linear-gradient(145deg, rgba(255,255,255,0.12), rgba(255,255,255,0.04));
            box-shadow: inset 0 1px 0 rgba(255,255,255,0.12), 0 12px 26px rgba(0,0,0,0.2);
        }
        .icon-button:hover {
            border-color: rgba(212,182,141,0.48);
            background: rgba(212,182,141,0.14);
        }
        .cart-badge {
            top: -7px;
            right: -7px;
            border: 2px solid #080a0f;
            box-shadow: 0 6px 16px rgba(212,182,141,0.3);
        }
        .icon-button:hover {
            transform: translateY(-1px);
            border-color: rgba(212,182,141,0.48);
            background: rgba(212,182,141,0.14);
            color: var(--text);
        }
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
        .search-input::placeholder {
            color: var(--muted);
        }
        .sign-in, .auth-user, .history-link {
            padding: 0.75rem 1.25rem;
            border: 1px solid var(--border);
            border-radius: 999px;
            background: rgba(255,255,255,0.06);
            color: var(--text);
            font-weight: 600;
            cursor: pointer;
        }
        .history-link {
            color: var(--accent-soft);
        }
        .sign-up {
            color: var(--muted);
            font-size: 0.88rem;
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
        }
        .sign-up a {
            color: var(--accent-soft);
        }
        .hero {
            display: grid;
            grid-template-columns: 1.05fr 0.95fr;
            gap: 2.5rem;
            align-items: center;
            padding: 4.5rem 0 3rem;
        }

        .hero-copy {
            max-width: 560px;
        }
        .eyebrow {
            text-transform: uppercase;
            letter-spacing: 0.3em;
            color: var(--accent-soft);
            font-size: 0.78rem;
            margin-bottom: 1.2rem;
        }
        .hero-copy h1 {
            margin: 0;
            font-size: clamp(3rem, 5vw, 4.4rem);
            line-height: 0.95;
            letter-spacing: -0.03em;
        }
        .hero-copy p {
            margin: 1.75rem 0 2.5rem;
            color: var(--muted);
            font-size: 1rem;
            max-width: 520px;
        }
        .hero-actions {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }
        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 999px;
            padding: 0.95rem 1.8rem;
            font-weight: 700;
            transition: transform 0.2s ease, background 0.2s ease, border-color 0.2s ease;
            cursor: pointer;
        }
        .button-primary {
            background: linear-gradient(135deg, #d4b68d, #b0916f);
            color: #080a0f;
        }
        .button-secondary {
            border: 1px solid var(--border);
            color: var(--text);
            background: rgba(255,255,255,0.04);
        }
        .button:hover { transform: translateY(-1px); }
        .hero-visual {
            position: relative;
            min-height: 580px;
            border-radius: 2rem;
            overflow: hidden;
            box-shadow: 0 40px 120px rgba(0,0,0,0.35);
            background: #111317;
        }
        .hero-visual::before {
            content: "";
            position: absolute;
            inset: 0;
            background: url('assets/hero-boy-model.png') center center/cover no-repeat;
            opacity: 0.95;
            filter: saturate(0.92) contrast(1.05) brightness(0.75);
            transform: scale(1.03);
        }
        .hero-visual::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(8,10,15,0.12), rgba(8,10,15,0.8));
        }
        .hero-visual .hero-tag {
            position: absolute;
            inset: auto 1.5rem 1.5rem;
            padding: 1rem 1.25rem;
            border-radius: 999px;
            border: 1px solid rgba(255,255,255,0.12);
            background: rgba(0,0,0,0.35);
            color: #f3e4cc;
            font-size: 0.85rem;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            z-index: 1;
            backdrop-filter: blur(10px);
        }
        .collections {
            margin: 4rem 0 1.5rem;
        }
        .section-title {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 1.75rem;
        }
        .section-title h2 {
            margin: 0;
            font-size: 1.95rem;
            letter-spacing: -0.03em;
        }
        .section-title a {
            color: var(--accent-soft);
            font-size: 0.95rem;
            font-weight: 700;
        }
        .collection-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1.2rem;
        }
        .collection-card {
            position: relative;
            border-radius: 1.8rem;
            overflow: hidden;
            min-height: 340px;
            border: 1px solid var(--border);
            background: rgba(255,255,255,0.03);
            transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
        }
        .collection-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 30px 80px rgba(0,0,0,0.25);
            border-color: rgba(212,182,141,0.35);
        }
        .collection-card::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(0,0,0,0.06), rgba(0,0,0,0.6));
            transition: opacity 0.3s ease;
        }
        .collection-copy {
            position: absolute;
            inset: auto 1.5rem 1.5rem;
            display: grid;
            gap: 0.3rem;
            z-index: 1;
            color: #f6e5cf;
        }
        .collection-copy span {
            text-transform: uppercase;
            letter-spacing: 0.25em;
            color: rgba(246,229,207,0.82);
            font-size: 0.82rem;
        }
        .collection-copy h3 {
            margin: 0;
            font-size: 1.35rem;
            line-height: 1.1;
        }
        .collection-copy p {
            margin: 0;
            color: rgba(246,229,207,0.9);
            font-size: 0.95rem;
            max-width: 240px;
        }
        .collection-copy .price {
            margin-top: 0.8rem;
            font-size: 1.05rem;
            font-weight: 700;
            color: #f3e4cc;
        }
        .split-cta {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 1.2rem;
            margin: 4rem 0 5rem;
        }
        .card-cta {
            border-radius: 1.8rem;
            border: 1px solid var(--border);
            background: rgba(255,255,255,0.03);
            padding: 2rem;
            min-height: 180px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 0.8rem;
        }
        .card-cta h3 {
            margin: 0;
            font-size: 1.4rem;
        }
        .card-cta p {
            margin: 0;
            color: var(--muted);
            line-height: 1.75;
        }
        .footer {
            padding: 2.5rem 0 3rem;
        }
        .footer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            gap: 1rem;
            margin-bottom: 1.5rem;
        }
        .footer-grid a {
            display: inline-block;
            color: var(--muted);
            transition: color 0.2s ease;
            font-size: 0.95rem;
        }
        .footer-grid a:hover { color: var(--text); }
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
            .hero { grid-template-columns: 1fr; }
            .split-cta { grid-template-columns: 1fr; }
            .nav { flex-wrap: wrap; }
            .section-title { flex-direction: column; align-items: flex-start; }
        }
        @media (max-width: 680px) {
            .nav { flex-direction: column; align-items: stretch; gap: 0.8rem; }
            .nav-links { gap: 0.75rem; flex-wrap: wrap; }
            .hero-actions { flex-direction: column; align-items: stretch; }
            .collection-grid { grid-template-columns: 1fr; }
            .hero-visual { min-height: 420px; }
            .container { width: calc(100% - 1.25rem); }
        }
        @media (max-width: 520px) {
            .brand { font-size: 0.95rem; }
            .hero-copy h1 { font-size: 2.6rem; }
            .hero-copy p { margin-bottom: 1.5rem; }
            .button { width: 100%; }
            .nav-actions { justify-content: space-between; flex-wrap: wrap; }
            .search-form.is-open,
            .search-form:focus-within { width: 100%; }
            .search-form.is-open .search-input,
            .search-form:focus-within .search-input { width: calc(100% - 48px); }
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
                <a href="vintage.php">Vintage</a>
                <a href="tshirts.php">T-Shirts</a>
                <a href="formals.php">Formals</a>
                <?php if ($authUser): ?>
                    <a href="history.php">History</a>
                <?php endif; ?>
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
        <section class="hero">
            <div class="hero-copy">
                <p class="eyebrow">Vintage • Streetwear • Essentials</p>
                <h1>Curated Indian Menswear</h1>
                <p>Minimal, luxe, and thoughtfully sourced pieces for the contemporary Indian wardrobe.</p>
                <div class="hero-actions">
                    <a class="button button-primary" href="shirts.php">Shop Now</a>
                    <a class="button button-secondary" href="#collections">Explore</a>
                </div>
            </div>
            <div class="hero-visual" aria-hidden="true">
                <div class="hero-tag">Premium T-shirt drop</div>
            </div>
        </section>

        <section id="collections" class="collections">
            <div class="section-title">
                <h2>Collections</h2>
                <a href="#footer">Discover more</a>
            </div>
            <div class="collection-grid">
                <a id="shirts" class="collection-card" href="shirts.php">
                    <img src="https://images.unsplash.com/photo-1512436991641-6745cdb1723f?auto=format&fit=crop&w=900&q=80" alt="Man wearing a white shirt" />
                    <div class="collection-copy">
                        <span>Shirts</span>
                        <h3>Premium shirts</h3>
                        <p>Elevated essentials with luxe drape.</p>
                        <div class="price">₹799+</div>
                    </div>
                </a>
                <a id="pants" class="collection-card" href="pants.php">
                    <img src="assets/formal-pants.jpg" alt="Formal pants model" />
                    <div class="collection-copy">
                        <span>Pants</span>
                        <h3>Signature trousers</h3>
                        <p>Precision-cut pants with premium fabric and modern tailoring.</p>
                        <div class="price">₹999+</div>
                    </div>
                </a>
                <a id="vintage" class="collection-card" href="vintage.php">
                    <img src="assets/vintage-model.jpg" alt="Male model wearing vintage jeans and shirt" />
                    <div class="collection-copy">
                        <span>Vintage</span>
                        <h3>Heritage pieces</h3>
                        <p>Rare finds curated for modern styling.</p>
                        <div class="price">₹1499+</div>
                    </div>
                </a>
                <a id="tshirts" class="collection-card" href="tshirts.php">
                    <img src="assets/tshirt-model.jpg" alt="Male model wearing a premium t-shirt" />
                    <div class="collection-copy">
                        <span>T-Shirts</span>
                        <h3>Luxury basics</h3>
                        <p>Soft textures, understated elegance.</p>
                        <div class="price">₹499+</div>
                    </div>
                </a>
                <a id="formals" class="collection-card" href="formals.php">
                    <img src="assets/formal-suit-model.jpg" alt="Male model wearing a black formal suit" />
                    <div class="collection-copy">
                        <span>Formals</span>
                        <h3>Elevated tailoring</h3>
                        <p>Sharp silhouettes with premium finish.</p>
                        <div class="price">₹1999+</div>
                    </div>
                </a>
            </div>
        </section>

        <section class="split-cta">
            <div class="card-cta">
                <h3>Designed for detail</h3>
                <p>Newave brings premium thrifted menswear into a modern Indian luxury aesthetic.</p>
            </div>
            <div class="card-cta">
                <h3>Effortless luxury</h3>
                <p>Seamless browsing, curated fits, and minimal premium shopping that feels refined.</p>
            </div>
        </section>
    </main>

    <footer id="footer" class="footer container">
        <div class="footer-grid">
            <a href="instagram.php">Instagram</a>
            <a href="contact.php">Contact</a>
            <a href="about.php">About</a>
            <a href="privacy.php">Privacy Policy</a>
            <a href="terms.php">Terms</a>
        </div>
        <div class="footer-bottom">
            <span>© 2026 NEWAVE</span>
            <span>Curated premium thrift fashion.</span>
        </div>
    </footer>
    <?php include 'auth_modal.php'; ?>
</body>
</html>
