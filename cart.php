<?php
session_start();
require_once __DIR__ . '/payment_config.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$authUser = $_SESSION['auth_user'] ?? null;
$paymentError = $_SESSION['payment_error'] ?? '';
unset($_SESSION['payment_error']);

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function price_to_int($price) {
    return (int) preg_replace('/[^\d]/', '', (string)$price);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';
    $action = $_POST['action'] ?? '';

    if ($action === 'clear') {
        $_SESSION['cart'] = [];
    } elseif ($id !== '' && isset($_SESSION['cart'][$id])) {
        if ($action === 'increase') {
            $_SESSION['cart'][$id]['quantity']++;
        } elseif ($action === 'decrease') {
            $_SESSION['cart'][$id]['quantity']--;
            if ($_SESSION['cart'][$id]['quantity'] <= 0) {
                unset($_SESSION['cart'][$id]);
            }
        } elseif ($action === 'remove') {
            unset($_SESSION['cart'][$id]);
        }
    }
}

$showPayment = ((($_POST['action'] ?? '') === 'checkout') || (($_GET['checkout'] ?? '') === '1')) && !empty($_SESSION['cart']) && $authUser;
$cart = $_SESSION['cart'];
$cartCount = array_sum(array_column($cart, 'quantity'));
$total = 0;
foreach ($cart as $item) {
    $total += price_to_int($item['price']) * (int)$item['quantity'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>NEWAVE | Cart</title>
    <style>
        :root { --bg:#080a0f; --accent:#d4b68d; --accent-soft:#e9d7be; --text:#f8f2eb; --muted:rgba(248,242,235,0.68); --border:rgba(255,255,255,0.12); font-family: Inter, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; }
        * { box-sizing:border-box; }
        body { margin:0; min-height:100vh; background:radial-gradient(circle at top left, rgba(212,182,141,0.12), transparent 28%), linear-gradient(180deg,#090b10 0%,#06080d 100%); color:var(--text); line-height:1.5; }
        img { display:block; width:100%; height:100%; object-fit:cover; }
        a { color:inherit; text-decoration:none; }
        button, input { font:inherit; }
        .container { width:min(1180px, calc(100% - 2rem)); margin:0 auto; }
        header { position:sticky; top:0; z-index:20; backdrop-filter:blur(20px); background:rgba(8,10,15,0.78); border-bottom:1px solid rgba(255,255,255,0.08); }
        .nav { display:flex; align-items:center; justify-content:space-between; gap:1rem; padding:1rem 0; }
        .brand { font-size:1rem; letter-spacing:0.35em; font-weight:700; text-transform:uppercase; }
        .nav-links { display:flex; align-items:center; gap:1.4rem; color:var(--muted); font-size:0.95rem; }
        .nav-links a:hover, .nav-links .active { color:var(--text); }
        .nav-actions { display:flex; align-items:center; gap:0.85rem; }
        .icon-button { position:relative; width:40px; height:40px; border-radius:50%; border:1px solid var(--border); display:inline-flex; align-items:center; justify-content:center; color:var(--accent-soft); background:linear-gradient(145deg, rgba(255,255,255,0.12), rgba(255,255,255,0.04)); box-shadow:inset 0 1px 0 rgba(255,255,255,0.12), 0 12px 26px rgba(0,0,0,0.2); cursor:pointer; transition:transform 0.2s ease, background 0.2s ease, border-color 0.2s ease, color 0.2s ease; }
        .icon-button:hover { transform:translateY(-1px); border-color:rgba(212,182,141,0.48); background:rgba(212,182,141,0.14); color:var(--text); }
        .nav-icon { width:18px; height:18px; fill:none; stroke:currentColor; stroke-width:2; stroke-linecap:round; stroke-linejoin:round; }
        .history-link { display:inline-flex; align-items:center; justify-content:center; border:1px solid var(--border); border-radius:999px; padding:0.65rem 1rem; color:var(--accent-soft); background:rgba(255,255,255,0.06); font-weight:800; }
        .cart-badge { position:absolute; top:-7px; right:-7px; min-width:20px; height:20px; padding:0 6px; border:2px solid #080a0f; border-radius:999px; display:inline-flex; align-items:center; justify-content:center; background:var(--accent); color:#080a0f; font-size:0.72rem; font-weight:900; box-shadow:0 6px 16px rgba(212,182,141,0.3); }
        .page-head { padding:4rem 0 2rem; display:grid; gap:1rem; }
        .eyebrow { text-transform:uppercase; letter-spacing:0.3em; color:var(--accent-soft); font-size:0.78rem; margin:0; }
        h1 { margin:0; font-size:clamp(2.8rem,5vw,4.6rem); line-height:0.95; letter-spacing:-0.03em; }
        .page-head p { margin:0; color:var(--muted); max-width:620px; }
        .layout { display:grid; grid-template-columns:1fr 360px; gap:1.2rem; align-items:start; padding-bottom:4rem; }
        .cart-list, .summary, .empty { border:1px solid var(--border); border-radius:1.3rem; background:rgba(255,255,255,0.04); }
        .cart-list { overflow:hidden; }
        .cart-item { display:grid; grid-template-columns:120px 1fr auto; gap:1rem; padding:1rem; border-bottom:1px solid rgba(255,255,255,0.08); }
        .cart-item:last-child { border-bottom:0; }
        .thumb { aspect-ratio:4/5; border-radius:0.9rem; overflow:hidden; background:rgba(255,255,255,0.06); }
        .item-info { display:grid; gap:0.35rem; align-content:start; }
        .item-info h3 { margin:0; font-size:1.05rem; }
        .meta { color:var(--muted); font-size:0.92rem; }
        .price { color:#f3e4cc; font-weight:800; }
        .qty { display:flex; align-items:center; gap:0.55rem; justify-content:flex-end; }
        .qty button, .remove, .checkout, .clear, .option { border:1px solid rgba(212,182,141,0.42); border-radius:999px; background:rgba(212,182,141,0.12); color:var(--accent-soft); font-weight:800; cursor:pointer; }
        .qty button { width:34px; height:34px; }
        .remove { padding:0.45rem 0.8rem; margin-top:0.75rem; }
        .summary { padding:1.2rem; position:sticky; top:92px; display:grid; gap:1rem; }
        .summary-row { display:flex; justify-content:space-between; gap:1rem; color:var(--muted); }
        .summary-row.total { color:var(--text); font-size:1.25rem; font-weight:900; padding-top:1rem; border-top:1px solid rgba(255,255,255,0.1); }
        .checkout { width:100%; padding:0.9rem 1rem; background:var(--accent); color:#080a0f; border-color:transparent; }
        .clear { width:100%; padding:0.8rem 1rem; }
        .payment-overlay { position:fixed; inset:0; z-index:50; pointer-events:none; background:rgba(0,0,0,0); transition:background 0.24s ease; }
        .payment-overlay.is-open { pointer-events:auto; background:rgba(0,0,0,0.48); }
        .payment-sidebar { position:fixed; top:0; right:0; width:min(420px, calc(100% - 1rem)); height:100vh; padding:1.2rem; display:grid; align-content:start; gap:1rem; border-left:1px solid var(--border); background:rgba(8,10,15,0.96); box-shadow:-30px 0 80px rgba(0,0,0,0.35); transform:translateX(105%); transition:transform 0.24s ease; overflow:auto; }
        .payment-overlay.is-open .payment-sidebar { transform:translateX(0); }
        .payment-head { display:flex; align-items:center; justify-content:space-between; gap:1rem; }
        .payment-head h2 { margin:0; }
        .close-pay { border:1px solid var(--border); border-radius:999px; width:38px; height:38px; background:rgba(255,255,255,0.06); color:var(--text); cursor:pointer; }
        .payment-grid { display:grid; gap:0.75rem; }
        .checkout-fields { display:grid; gap:0.65rem; }
        .checkout-fields input { width:100%; border:1px solid var(--border); border-radius:0.85rem; padding:0.8rem 0.9rem; background:rgba(255,255,255,0.06); color:var(--text); outline:0; }
        .checkout-fields input::placeholder { color:var(--muted); }
        .option { border-radius:1rem; padding:1rem; text-align:left; color:var(--text); background:rgba(255,255,255,0.05); }
        .option span { display:block; color:var(--muted); font-size:0.86rem; margin-top:0.25rem; }
        .empty { padding:2rem; margin-bottom:4rem; color:var(--muted); }
        .checkout-note { margin:0; color:var(--muted); font-size:0.88rem; text-align:center; }
        .payment-form { margin:0; }
        .payment-alert { border:1px solid rgba(212,182,141,0.42); border-radius:1rem; padding:0.85rem 1rem; color:var(--accent-soft); background:rgba(212,182,141,0.1); }
        @media (max-width:900px) { .layout{grid-template-columns:1fr;} .summary{position:static;} .nav{flex-wrap:wrap;} }
        @media (max-width:620px) { .container{width:calc(100% - 1.25rem);} .nav{align-items:flex-start; flex-direction:column;} .nav-links{gap:0.75rem; flex-wrap:wrap;} .nav-actions{flex-wrap:wrap;} .cart-item{grid-template-columns:88px 1fr;} .qty{grid-column:1/-1; justify-content:flex-start;} }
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
                <?php if ($authUser): ?><a href="history.php">History</a><?php endif; ?>
                <a class="active" href="cart.php">Cart</a>
            </div>
            <a class="icon-button" href="cart.php" aria-label="Cart"><svg class="nav-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 8h12l-1 12H7L6 8Z"></path><path d="M9 8a3 3 0 0 1 6 0"></path></svg><?php if ($cartCount > 0): ?><span class="cart-badge"><?php echo $cartCount; ?></span><?php endif; ?></a>
        </div>
    </header>

    <main class="container">
        <section class="page-head">
            <p class="eyebrow">Shopping cart</p>
            <h1>Your selected fits.</h1>
            <p>Increase or decrease quantities, remove items, and check the total before choosing a payment option.</p>
        </section>

        <?php if (empty($cart)): ?>
            <div class="empty">Your cart is empty. Add a dress from any collection page and it will appear here.</div>
        <?php else: ?>
            <section class="layout">
                <div class="cart-list">
                    <?php foreach ($cart as $id => $item): ?>
                        <article class="cart-item">
                            <a class="thumb" href="product_overview.php?id=<?php echo h(urlencode($id)); ?>">
                                <img src="<?php echo h($item['image']); ?>" alt="<?php echo h($item['name']); ?>" />
                            </a>
                            <div class="item-info">
                                <h3><a href="product_overview.php?id=<?php echo h(urlencode($id)); ?>"><?php echo h($item['name']); ?></a></h3>
                                <div class="meta"><?php echo h($item['category']); ?> / <?php echo h($item['collection']); ?></div>
                                <div class="meta">Color: <?php echo h($item['selected_color'] ?? $item['color']); ?></div>
                                <div class="meta">Size: <?php echo h($item['selected_size'] ?? 'Choose in overview'); ?></div>
                                <div class="price"><?php echo h($item['price']); ?></div>
                                <form method="post">
                                    <input type="hidden" name="id" value="<?php echo h($id); ?>" />
                                    <button class="remove" type="submit" name="action" value="remove">Remove</button>
                                </form>
                            </div>
                            <div class="qty">
                                <form method="post">
                                    <input type="hidden" name="id" value="<?php echo h($id); ?>" />
                                    <button type="submit" name="action" value="decrease">-</button>
                                </form>
                                <strong><?php echo (int)$item['quantity']; ?></strong>
                                <form method="post">
                                    <input type="hidden" name="id" value="<?php echo h($id); ?>" />
                                    <button type="submit" name="action" value="increase">+</button>
                                </form>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>

                <aside class="summary">
                    <div class="summary-row">
                        <span>Items</span>
                        <strong><?php echo array_sum(array_column($cart, 'quantity')); ?></strong>
                    </div>
                    <div class="summary-row">
                        <span>Delivery</span>
                        <strong>Free</strong>
                    </div>
                    <div class="summary-row total">
                        <span>Total</span>
                        <span>₹<?php echo number_format($total); ?></span>
                    </div>
                    <?php if ($authUser): ?>
                        <form method="post">
                            <button class="checkout" type="submit" name="action" value="checkout">Pay Now</button>
                        </form>
                        <a class="clear" href="history.php" style="text-align:center;">View Purchase History</a>
                    <?php else: ?>
                        <button class="checkout auth-trigger" type="button" data-auth-open data-auth-redirect="cart.php?checkout=1">Sign In to Pay</button>
                        <p class="checkout-note">Create an account or sign in before choosing payment.</p>
                    <?php endif; ?>
                    <form method="post">
                        <button class="clear" type="submit" name="action" value="clear">Clear Cart</button>
                    </form>
                </aside>
            </section>

            <div class="payment-overlay <?php echo $showPayment ? 'is-open' : ''; ?>" id="paymentPanel">
                <aside class="payment-sidebar" aria-label="Payment options">
                    <div class="payment-head">
                        <h2>Choose Payment</h2>
                        <a class="close-pay" href="cart.php" aria-label="Close payment options">×</a>
                    </div>
                    <div class="summary-row total">
                        <span>Payable</span>
                        <span>₹<?php echo number_format($total); ?></span>
                    </div>
                    <div class="payment-grid">
                        <?php if ($paymentError): ?>
                            <div class="payment-alert"><?php echo h($paymentError); ?></div>
                        <?php endif; ?>
                        <?php if (stripe_secret_key() === ''): ?>
                            <div class="payment-alert">Stripe card payments need STRIPE_SECRET_KEY in your server environment.</div>
                        <?php endif; ?>
                        <form class="payment-form" action="checkout.php" method="post">
                            <div class="checkout-fields">
                                <input name="phone" placeholder="Phone number" required />
                                <input name="address_line1" placeholder="Address line 1" required />
                                <input name="address_line2" placeholder="Address line 2" />
                                <input name="city" placeholder="City" required />
                                <input name="state" placeholder="State" required />
                                <input name="postal_code" placeholder="PIN / Postal code" required />
                            </div>
                            <button class="option" type="submit" name="payment_method" value="stripe">Stripe Card<span>Pay securely by debit or credit card</span></button>
                            <button class="option" type="submit" name="payment_method" value="cod">Cash on Delivery<span>Place the order now and pay when it arrives</span></button>
                        </form>
                    </div>
                </aside>
            </div>
        <?php endif; ?>
    </main>
    <?php include 'auth_modal.php'; ?>
</body>
</html>
