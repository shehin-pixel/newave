<?php
session_start();
require_once __DIR__ . '/account_menu.php';
$cartCount = array_sum(array_column($_SESSION['cart'] ?? [], 'quantity'));
$authUser = $_SESSION['auth_user'] ?? null;
$sent = $_SERVER['REQUEST_METHOD'] === 'POST';
$stored = false;
if ($sent) {
    $stored = backend_save_contact_message($_POST);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>NEWAVE | Contact</title>
    <style>
        :root { --bg:#080a0f; --accent:#d4b68d; --accent-soft:#e9d7be; --text:#f8f2eb; --muted:rgba(248,242,235,0.68); --border:rgba(255,255,255,0.12); font-family:Inter,system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif; }
        * { box-sizing:border-box; }
        body { margin:0; min-height:100vh; background:radial-gradient(circle at top left, rgba(212,182,141,0.12), transparent 28%), linear-gradient(180deg,#090b10 0%,#06080d 100%); color:var(--text); line-height:1.5; }
        a { color:inherit; text-decoration:none; } button,input,textarea { font:inherit; }
        .container { width:min(1180px, calc(100% - 2rem)); margin:0 auto; }
        header { position:sticky; top:0; z-index:20; backdrop-filter:blur(20px); background:rgba(8,10,15,0.78); border-bottom:1px solid rgba(255,255,255,0.08); }
        .nav { display:flex; align-items:center; justify-content:space-between; gap:1rem; padding:1rem 0; }
        .brand { font-size:1rem; letter-spacing:0.35em; font-weight:700; text-transform:uppercase; }
        .nav-links,.nav-actions { display:flex; align-items:center; gap:1.4rem; color:var(--muted); font-size:0.95rem; }
        .nav-links a:hover,.nav-links .active { color:var(--text); }
        .icon-button { position:relative; width:40px; height:40px; border-radius:50%; border:1px solid var(--border); display:inline-flex; align-items:center; justify-content:center; background:rgba(255,255,255,0.04); }
        .cart-badge { position:absolute; top:-6px; right:-6px; min-width:20px; height:20px; padding:0 6px; border-radius:999px; display:inline-flex; align-items:center; justify-content:center; background:var(--accent); color:#080a0f; font-size:0.72rem; font-weight:900; }
        .page { padding:4rem 0; display:grid; grid-template-columns:0.9fr 1.1fr; gap:2rem; align-items:start; }
        .eyebrow { text-transform:uppercase; letter-spacing:0.3em; color:var(--accent-soft); font-size:0.78rem; margin:0 0 1rem; }
        h1 { margin:0; font-size:clamp(2.8rem,5vw,4.6rem); line-height:0.95; letter-spacing:-0.03em; }
        p { color:var(--muted); }
        .panel { border:1px solid var(--border); border-radius:1.25rem; background:rgba(255,255,255,0.04); padding:1.2rem; }
        form { display:grid; gap:0.85rem; }
        label { display:grid; gap:0.35rem; color:var(--muted); font-size:0.92rem; }
        input,textarea { width:100%; border:1px solid var(--border); border-radius:0.9rem; padding:0.9rem 1rem; background:rgba(255,255,255,0.06); color:var(--text); outline:0; }
        textarea { min-height:140px; resize:vertical; }
        .submit { border:0; border-radius:999px; padding:0.95rem 1rem; background:var(--accent); color:#080a0f; font-weight:900; cursor:pointer; }
        .notice { border:1px solid rgba(212,182,141,0.42); border-radius:1rem; padding:1rem; color:var(--accent-soft); background:rgba(212,182,141,0.1); }
        .footer { padding:2.5rem 0 3rem; border-top:1px solid rgba(255,255,255,0.08); }
        .footer-bottom { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:0.75rem; color:rgba(255,255,255,0.64); font-size:0.92rem; }
        @media (max-width:800px) { .page{grid-template-columns:1fr;} .nav{flex-direction:column; align-items:flex-start;} .nav-links{flex-wrap:wrap; gap:0.75rem;} }
    </style>
</head>
<body>
    <header>
        <div class="container nav">
            <a class="brand" href="index.php">NEWAVE</a>
            <div class="nav-links">
                <a href="index.php">Home</a><a href="shirts.php">Shirts</a><a href="pants.php">Pants</a><a href="vintage.php">Vintage</a><a href="tshirts.php">T-Shirts</a><a href="formals.php">Formals</a>
            </div>
            <div class="nav-actions">
                <a class="icon-button" href="cart.php" aria-label="Cart">🛒<?php if ($cartCount > 0): ?><span class="cart-badge"><?php echo $cartCount; ?></span><?php endif; ?></a>
                <?php if ($authUser): ?><?php render_account_menu($authUser, 'contact.php'); ?><?php else: ?><button class="auth-trigger" type="button" data-auth-open>Sign In</button><?php endif; ?>
            </div>
        </div>
    </header>
    <main class="container page">
        <section>
            <p class="eyebrow">Contact NEWAVE</p>
            <h1>Talk to us about fits, orders, or collabs.</h1>
            <p>Email us at hello@newave.store or send a quick note here. This demo keeps the message on-screen instead of sending email.</p>
        </section>
        <section class="panel">
            <?php if ($sent): ?><div class="notice">Thanks, <?php echo htmlspecialchars($_POST['name'] ?? 'there', ENT_QUOTES, 'UTF-8'); ?>. Your message <?php echo $stored ? 'has been saved for' : 'is ready for'; ?> the NEWAVE team.</div><?php endif; ?>
            <form method="post">
                <label>Name<input type="text" name="name" required /></label>
                <label>Email<input type="email" name="email" required /></label>
                <label>Message<textarea name="message" required></textarea></label>
                <button class="submit" type="submit">Send Message</button>
            </form>
        </section>
    </main>
    <footer class="footer"><?php $footerTagline = 'Contact and support for NEWAVE shoppers.'; include 'footer_links.php'; ?></footer>
    <?php include 'auth_modal.php'; ?>
</body>
</html>
