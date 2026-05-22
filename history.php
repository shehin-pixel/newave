<?php
session_start();
require_once __DIR__ . '/order_store.php';
require_once __DIR__ . '/account_menu.php';

$authUser = $_SESSION['auth_user'] ?? null;
$cartCount = array_sum(array_column($_SESSION['cart'] ?? [], 'quantity'));
$orders = $authUser ? orders_for_email($authUser['email'] ?? '') : [];

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function money_value($value) {
    return '&#8377;' . number_format((int)$value);
}

function item_total($item) {
    $price = (int) preg_replace('/[^\d]/', '', (string)($item['price'] ?? '0'));
    return $price * (int)($item['quantity'] ?? 1);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>NEWAVE | Purchase History</title>
    <style>
        :root { --bg:#080a0f; --accent:#d4b68d; --accent-soft:#e9d7be; --text:#f8f2eb; --muted:rgba(248,242,235,0.68); --border:rgba(255,255,255,0.12); font-family:Inter,system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif; }
        * { box-sizing:border-box; }
        body { margin:0; min-height:100vh; background:radial-gradient(circle at top left, rgba(212,182,141,0.12), transparent 28%), linear-gradient(180deg,#090b10 0%,#06080d 100%); color:var(--text); line-height:1.5; }
        img { display:block; width:100%; height:100%; object-fit:cover; }
        a { color:inherit; text-decoration:none; }
        button { font:inherit; }
        .container { width:min(1180px, calc(100% - 2rem)); margin:0 auto; }
        header { position:sticky; top:0; z-index:20; backdrop-filter:blur(20px); background:rgba(8,10,15,0.78); border-bottom:1px solid rgba(255,255,255,0.08); }
        .nav { display:flex; align-items:center; justify-content:space-between; gap:1rem; padding:1rem 0; }
        .brand { font-size:1rem; letter-spacing:0.35em; font-weight:700; text-transform:uppercase; }
        .nav-links { display:flex; align-items:center; gap:1.4rem; color:var(--muted); font-size:0.95rem; }
        .nav-links a:hover, .nav-links .active { color:var(--text); }
        .nav-actions { display:flex; align-items:center; gap:0.85rem; }
        .icon-button { position:relative; width:40px; height:40px; border-radius:50%; border:1px solid var(--border); display:inline-flex; align-items:center; justify-content:center; color:var(--text); background:rgba(255,255,255,0.08); cursor:pointer; }
        .cart-badge { position:absolute; top:-6px; right:-6px; min-width:20px; height:20px; padding:0 6px; border-radius:999px; display:inline-flex; align-items:center; justify-content:center; background:var(--accent); color:#080a0f; font-size:0.72rem; font-weight:900; }
        .sign-in, .auth-user { padding:0.75rem 1.1rem; border:1px solid var(--border); border-radius:999px; background:rgba(255,255,255,0.06); color:var(--text); font-weight:700; cursor:pointer; }
        .page-head { padding:4rem 0 2rem; display:grid; gap:1rem; }
        .eyebrow { text-transform:uppercase; letter-spacing:0.3em; color:var(--accent-soft); font-size:0.78rem; margin:0; }
        h1 { margin:0; font-size:clamp(2.8rem,5vw,4.6rem); line-height:0.95; letter-spacing:-0.03em; }
        .page-head p, .empty, .meta { margin:0; color:var(--muted); }
        .history-list { display:grid; gap:1rem; padding-bottom:4rem; }
        .order-card, .empty { border:1px solid var(--border); border-radius:1.25rem; background:rgba(255,255,255,0.04); }
        .order-card { overflow:hidden; }
        .order-head { display:flex; align-items:flex-start; justify-content:space-between; gap:1rem; padding:1.1rem; border-bottom:1px solid rgba(255,255,255,0.08); }
        .order-head h2 { margin:0 0 0.25rem; font-size:1.05rem; }
        .status { color:var(--accent-soft); font-weight:800; text-align:right; }
        .status span { display:block; color:var(--muted); font-size:0.86rem; font-weight:600; margin-top:0.2rem; }
        .secret-line { color:var(--accent-soft); font-weight:800; letter-spacing:0.04em; }
        .items { display:grid; }
        .history-item { display:grid; grid-template-columns:84px 1fr auto; gap:1rem; padding:1rem 1.1rem; border-bottom:1px solid rgba(255,255,255,0.08); }
        .history-item:last-child { border-bottom:0; }
        .thumb { aspect-ratio:4/5; border-radius:0.8rem; overflow:hidden; background:rgba(255,255,255,0.06); }
        .item-copy { display:grid; gap:0.25rem; align-content:start; }
        .item-copy h3 { margin:0; font-size:1rem; }
        .price { color:#f3e4cc; font-weight:900; text-align:right; white-space:nowrap; }
        .order-total { display:flex; justify-content:space-between; gap:1rem; padding:1rem 1.1rem; border-top:1px solid rgba(255,255,255,0.1); font-size:1.1rem; font-weight:900; }
        .empty { padding:2rem; }
        .empty .button { display:inline-flex; margin-top:1rem; border:0; border-radius:999px; padding:0.85rem 1.2rem; background:var(--accent); color:#080a0f; font-weight:900; cursor:pointer; }
        @media (max-width:800px) { .nav{flex-wrap:wrap;} .order-head{display:grid;} .status{text-align:left;} }
        @media (max-width:620px) { .container{width:calc(100% - 1.25rem);} .nav{align-items:flex-start; flex-direction:column;} .nav-links,.nav-actions{gap:0.75rem; flex-wrap:wrap;} .history-item{grid-template-columns:72px 1fr;} .price{grid-column:2; text-align:left;} }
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
                <a class="active" href="history.php">History</a>
            </div>
            <div class="nav-actions">
                <a class="icon-button" href="cart.php" aria-label="Cart">&#128722;<?php if ($cartCount > 0): ?><span class="cart-badge"><?php echo $cartCount; ?></span><?php endif; ?></a>
                <?php if ($authUser): ?>
                    <?php render_account_menu($authUser, 'history.php'); ?>
                <?php else: ?>
                    <button class="sign-in auth-trigger" type="button" data-auth-open data-auth-redirect="history.php">Sign In</button>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <main class="container">
        <section class="page-head">
            <p class="eyebrow">Purchase history</p>
            <h1>Your previous orders.</h1>
            <p>Review the pieces you already bought, including quantity, item price, payment status, and order total.</p>
        </section>

        <?php if (!$authUser): ?>
            <section class="empty">
                Sign in to view your previous bought list and prices.
                <br />
                <button class="button auth-trigger" type="button" data-auth-open data-auth-redirect="history.php">Sign In</button>
            </section>
        <?php elseif (empty($orders)): ?>
            <section class="empty">
                No purchase history yet. Once you complete an order, it will appear here with each item and price.
                <br />
                <a class="button" href="shirts.php">Start Shopping</a>
            </section>
        <?php else: ?>
            <section class="history-list">
                <?php foreach ($orders as $order): ?>
                    <article class="order-card">
                        <div class="order-head">
                            <div>
                                <h2>Order <?php echo h($order['id'] ?? ''); ?></h2>
                                <p class="meta"><?php echo h(date('d M Y, h:i A', strtotime($order['created_at'] ?? 'now'))); ?> | <?php echo h($order['payment_method'] ?? ''); ?></p>
                            </div>
                            <div class="status">
                                <?php echo h($order['current_situation'] ?? $order['payment_status'] ?? ''); ?>
                                <span>Payment: <?php echo h($order['payment_status'] ?? ''); ?></span>
                                <span class="secret-line">Secret: <?php echo h($order['secret_password'] ?? ''); ?></span>
                            </div>
                        </div>
                        <?php if (!empty($order['customer']['address'])): ?>
                            <div class="meta" style="padding:0 1.1rem 0.8rem;">Delivery: <?php echo h(implode(', ', array_filter($order['customer']['address']))); ?></div>
                        <?php endif; ?>
                        <div class="items">
                            <?php foreach (($order['items'] ?? []) as $item): ?>
                                <div class="history-item">
                                    <a class="thumb" href="<?php echo h($item['url'] ?? 'index.php'); ?>">
                                        <img src="<?php echo h($item['image'] ?? ''); ?>" alt="<?php echo h($item['name'] ?? 'Bought item'); ?>" />
                                    </a>
                                    <div class="item-copy">
                                        <h3><?php echo h($item['name'] ?? 'Bought item'); ?></h3>
                                        <div class="meta"><?php echo h($item['category'] ?? ''); ?><?php echo !empty($item['collection']) ? ' / ' . h($item['collection']) : ''; ?></div>
                                        <div class="meta">Qty: <?php echo (int)($item['quantity'] ?? 1); ?><?php echo !empty($item['selected_size']) ? ' | Size: ' . h($item['selected_size']) : ''; ?><?php echo !empty($item['selected_color']) ? ' | Color: ' . h($item['selected_color']) : ''; ?></div>
                                    </div>
                                    <div class="price">
                                        <?php echo h($item['price'] ?? ''); ?>
                                        <?php if ((int)($item['quantity'] ?? 1) > 1): ?>
                                            <br /><span class="meta"><?php echo money_value(item_total($item)); ?> total</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="order-total">
                            <span>Order Total</span>
                            <span><?php echo money_value($order['total'] ?? 0); ?></span>
                        </div>
                    </article>
                <?php endforeach; ?>
            </section>
        <?php endif; ?>
    </main>
    <?php include 'auth_modal.php'; ?>
</body>
</html>
