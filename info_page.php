<?php
session_start();
require_once __DIR__ . '/account_menu.php';
$cartCount = array_sum(array_column($_SESSION['cart'] ?? [], 'quantity'));
$authUser = $_SESSION['auth_user'] ?? null;
$pageTitle = $pageTitle ?? 'Info';
$pageHeading = $pageHeading ?? 'NEWAVE';
$pageCopy = $pageCopy ?? '';
$pageAction = $pageAction ?? '';
$self = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>NEWAVE | <?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></title>
    <style>
        :root { --bg:#080a0f; --accent:#d4b68d; --accent-soft:#e9d7be; --text:#f8f2eb; --muted:rgba(248,242,235,0.68); --border:rgba(255,255,255,0.12); font-family:Inter,system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif; }
        * { box-sizing:border-box; }
        body { margin:0; min-height:100vh; background:radial-gradient(circle at top left, rgba(212,182,141,0.12), transparent 28%), linear-gradient(180deg,#090b10 0%,#06080d 100%); color:var(--text); line-height:1.5; }
        a { color:inherit; text-decoration:none; } button { font:inherit; }
        .container { width:min(1180px, calc(100% - 2rem)); margin:0 auto; }
        header { position:sticky; top:0; z-index:20; backdrop-filter:blur(20px); background:rgba(8,10,15,0.78); border-bottom:1px solid rgba(255,255,255,0.08); }
        .nav { display:flex; align-items:center; justify-content:space-between; gap:1rem; padding:1rem 0; }
        .brand { font-size:1rem; letter-spacing:0.35em; font-weight:700; text-transform:uppercase; }
        .nav-links,.nav-actions { display:flex; align-items:center; gap:1.4rem; color:var(--muted); font-size:0.95rem; }
        .nav-links a:hover { color:var(--text); }
        .icon-button { position:relative; width:40px; height:40px; border-radius:50%; border:1px solid var(--border); display:inline-flex; align-items:center; justify-content:center; background:rgba(255,255,255,0.04); }
        .cart-badge { position:absolute; top:-6px; right:-6px; min-width:20px; height:20px; padding:0 6px; border-radius:999px; display:inline-flex; align-items:center; justify-content:center; background:var(--accent); color:#080a0f; font-size:0.72rem; font-weight:900; }
        .page { padding:4.5rem 0; max-width:760px; }
        .eyebrow { text-transform:uppercase; letter-spacing:0.3em; color:var(--accent-soft); font-size:0.78rem; margin:0 0 1rem; }
        h1 { margin:0; font-size:clamp(2.8rem,5vw,4.6rem); line-height:0.95; letter-spacing:-0.03em; }
        p { color:var(--muted); font-size:1rem; max-width:680px; }
        .panel { margin-top:2rem; border:1px solid var(--border); border-radius:1.25rem; background:rgba(255,255,255,0.04); padding:1.2rem; }
        .submit { display:inline-flex; align-items:center; justify-content:center; border:0; border-radius:999px; padding:0.9rem 1.1rem; background:var(--accent); color:#080a0f; font-weight:900; cursor:pointer; }
        .link-button { margin-top:1rem; }
        .footer { padding:2.5rem 0 3rem; border-top:1px solid rgba(255,255,255,0.08); }
        .footer-bottom { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:0.75rem; color:rgba(255,255,255,0.64); font-size:0.92rem; }
        @media (max-width:800px) { .nav{flex-direction:column; align-items:flex-start;} .nav-links{flex-wrap:wrap; gap:0.75rem;} }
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
                <?php if ($authUser): ?><?php render_account_menu($authUser, $self); ?><?php else: ?><button class="auth-trigger" type="button" data-auth-open>Sign In</button><?php endif; ?>
            </div>
        </div>
    </header>
    <main class="container page">
        <p class="eyebrow"><?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></p>
        <h1><?php echo htmlspecialchars($pageHeading, ENT_QUOTES, 'UTF-8'); ?></h1>
        <div class="panel">
            <p><?php echo htmlspecialchars($pageCopy, ENT_QUOTES, 'UTF-8'); ?></p>
            <?php echo $pageAction; ?>
        </div>
    </main>
    <footer class="footer"><?php include 'footer_links.php'; ?></footer>
    <?php include 'auth_modal.php'; ?>
</body>
</html>
