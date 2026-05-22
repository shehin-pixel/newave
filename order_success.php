<?php
session_start();

require_once __DIR__ . '/payment_config.php';
require_once __DIR__ . '/order_store.php';

$method = $_GET['method'] ?? '';
$order = $_SESSION['last_order'] ?? null;

if ($method === 'stripe' && !empty($_GET['session_id']) && !empty($_SESSION['pending_stripe_order'])) {
    $pending = $_SESSION['pending_stripe_order'];
    if (($pending['session_id'] ?? '') === $_GET['session_id']) {
        $secretKey = stripe_secret_key();
        $paid = false;
        if ($secretKey !== '') {
            $ch = curl_init('https://api.stripe.com/v1/checkout/sessions/' . rawurlencode($_GET['session_id']));
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_USERPWD => $secretKey . ':',
            ]);
            $response = curl_exec($ch);
            $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            $session = json_decode((string)$response, true);
            $paid = $status >= 200 && $status < 300 && (($session['payment_status'] ?? '') === 'paid');
        }

        if ($paid) {
            $order = build_order('Stripe', 'Paid', $pending['cart'], $_SESSION['auth_user'] ?? [], $pending['total'], $_GET['session_id'], $pending['checkout_details'] ?? []);
            save_order($order);
            $_SESSION['last_order'] = $order;
            unset($_SESSION['pending_stripe_order']);
            $_SESSION['cart'] = [];
        }
    }
}

if (!$order) {
    header('Location: cart.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>NEWAVE | Order Confirmed</title>
    <style>
        :root { --bg:#080a0f; --accent:#d4b68d; --accent-soft:#e9d7be; --text:#f8f2eb; --muted:rgba(248,242,235,0.68); --border:rgba(255,255,255,0.12); font-family:Inter,system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif; }
        * { box-sizing:border-box; }
        body { margin:0; min-height:100vh; display:grid; place-items:center; background:radial-gradient(circle at top left, rgba(212,182,141,0.12), transparent 28%), linear-gradient(180deg,#090b10 0%,#06080d 100%); color:var(--text); line-height:1.5; }
        a { color:inherit; text-decoration:none; }
        .card { width:min(620px, calc(100% - 2rem)); border:1px solid var(--border); border-radius:1.25rem; background:rgba(255,255,255,0.04); padding:1.5rem; }
        .eyebrow { text-transform:uppercase; letter-spacing:0.3em; color:var(--accent-soft); font-size:0.78rem; margin:0 0 1rem; }
        h1 { margin:0; font-size:clamp(2.4rem,5vw,4rem); line-height:0.95; }
        p, .row { color:var(--muted); }
        .row { display:flex; justify-content:space-between; gap:1rem; border-top:1px solid rgba(255,255,255,0.1); padding-top:0.9rem; margin-top:0.9rem; }
        .row strong { text-align:right; }
        .secret { color:var(--accent-soft); letter-spacing:0.08em; }
        .actions { display:flex; gap:0.75rem; flex-wrap:wrap; margin-top:1.2rem; }
        .button { display:inline-flex; border-radius:999px; padding:0.9rem 1.2rem; background:var(--accent); color:#080a0f; font-weight:900; }
        .button.secondary { border:1px solid var(--border); background:rgba(255,255,255,0.06); color:var(--text); }
    </style>
</head>
<body>
    <main class="card">
        <p class="eyebrow">Order confirmed</p>
        <h1>Thanks for shopping NEWAVE.</h1>
        <p>Your order has been recorded. Keep this reference for support.</p>
        <div class="row"><span>Order ID</span><strong><?php echo htmlspecialchars($order['id'], ENT_QUOTES, 'UTF-8'); ?></strong></div>
        <div class="row"><span>Payment</span><strong><?php echo htmlspecialchars($order['payment_method'], ENT_QUOTES, 'UTF-8'); ?></strong></div>
        <div class="row"><span>Status</span><strong><?php echo htmlspecialchars($order['payment_status'], ENT_QUOTES, 'UTF-8'); ?></strong></div>
        <div class="row"><span>Current Situation</span><strong><?php echo htmlspecialchars($order['current_situation'] ?? 'Confirmed', ENT_QUOTES, 'UTF-8'); ?></strong></div>
        <div class="row"><span>Secret Password</span><strong class="secret"><?php echo htmlspecialchars($order['secret_password'] ?? '', ENT_QUOTES, 'UTF-8'); ?></strong></div>
        <div class="row"><span>Phone</span><strong><?php echo htmlspecialchars($order['customer']['phone'] ?? '', ENT_QUOTES, 'UTF-8'); ?></strong></div>
        <div class="row"><span>Delivery</span><strong><?php echo htmlspecialchars(implode(', ', array_filter($order['customer']['address'] ?? [])), ENT_QUOTES, 'UTF-8'); ?></strong></div>
        <div class="row"><span>Total</span><strong>₹<?php echo number_format((int)$order['total']); ?></strong></div>
        <div class="actions">
            <a class="button" href="index.php">Continue Shopping</a>
            <a class="button secondary" href="history.php">View History</a>
        </div>
    </main>
</body>
</html>
