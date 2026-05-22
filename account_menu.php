<?php
require_once __DIR__ . '/backend.php';

if (!function_exists('render_account_menu')) {
    function render_account_menu($authUser, $redirect = '') {
        if (!$authUser) {
            return;
        }

        $redirect = $redirect !== '' ? $redirect : (basename($_SERVER['PHP_SELF']) . (!empty($_SERVER['QUERY_STRING']) ? '?' . $_SERVER['QUERY_STRING'] : ''));
        $firstName = strtok((string)($authUser['name'] ?? 'Account'), ' ') ?: 'Account';
        ?>
        <div class="account-menu" data-account-menu>
            <button class="auth-user" type="button" data-account-toggle aria-expanded="false">Hi, <?php echo htmlspecialchars($firstName, ENT_QUOTES, 'UTF-8'); ?></button>
            <div class="account-dropdown" data-account-dropdown>
                <a href="history.php">My Orders</a>
                <a href="cart.php">Cart</a>
                <?php if (backend_is_admin($authUser)): ?>
                    <a href="admin.php">Admin</a>
                <?php endif; ?>
                <form action="auth.php" method="post">
                    <input type="hidden" name="action" value="logout" />
                    <input type="hidden" name="redirect" value="<?php echo htmlspecialchars($redirect, ENT_QUOTES, 'UTF-8'); ?>" />
                    <button type="submit">Logout</button>
                </form>
            </div>
        </div>
        <?php
    }
}
