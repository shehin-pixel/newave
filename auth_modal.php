<?php
require_once __DIR__ . '/account_menu.php';

$authUser = $_SESSION['auth_user'] ?? null;
$currentUrl = basename($_SERVER['PHP_SELF']) . (!empty($_SERVER['QUERY_STRING']) ? '?' . $_SERVER['QUERY_STRING'] : '');
$authMessages = [
    'missing' => 'Enter your email and password.',
    'invalid' => 'We could not sign you in with those details.',
    'signin_first' => 'No account was found. Create an account first.',
];
$authMessage = $authMessages[$_GET['auth'] ?? ''] ?? '';
?>
<style>
    .auth-trigger,
    .auth-user,
    .auth-logout {
        padding: 0.75rem 1.25rem;
        border: 1px solid var(--border);
        border-radius: 999px;
        background: rgba(255,255,255,0.06);
        color: var(--text);
        font-weight: 600;
        cursor: pointer;
    }
    .auth-user { color: var(--accent-soft); }
    .auth-logout { color: var(--muted); padding-inline: 1rem; }
    .account-menu {
        position: relative;
        display: inline-flex;
        align-items: center;
    }
    .account-dropdown {
        position: absolute;
        top: calc(100% + 0.55rem);
        right: 0;
        z-index: 80;
        min-width: 190px;
        display: none;
        padding: 0.45rem;
        border: 1px solid var(--border);
        border-radius: 0.95rem;
        background: rgba(8,10,15,0.98);
        box-shadow: 0 22px 60px rgba(0,0,0,0.36);
    }
    .account-menu.is-open .account-dropdown { display: grid; }
    .account-dropdown a,
    .account-dropdown button {
        width: 100%;
        border: 0;
        border-radius: 0.7rem;
        padding: 0.75rem 0.85rem;
        background: transparent;
        color: var(--text);
        text-align: left;
        text-decoration: none;
        cursor: pointer;
        font: inherit;
    }
    .account-dropdown a:hover,
    .account-dropdown button:hover {
        background: rgba(255,255,255,0.08);
    }
    .account-dropdown form { margin: 0; }
    .auth-panel {
        position: fixed;
        inset: 0;
        z-index: 60;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 1rem;
        background: rgba(0,0,0,0.58);
    }
    .auth-panel.is-open { display: flex; }
    .auth-card {
        width: min(420px, 100%);
        border: 1px solid var(--border);
        border-radius: 1.25rem;
        background: rgba(8,10,15,0.96);
        box-shadow: 0 30px 90px rgba(0,0,0,0.42);
        padding: 1.25rem;
    }
    .auth-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 1rem;
    }
    .auth-head h2 { margin: 0; font-size: 1.5rem; }
    .auth-head p { margin: 0.25rem 0 0; color: var(--muted); font-size: 0.92rem; }
    .auth-close {
        width: 38px;
        height: 38px;
        border: 1px solid var(--border);
        border-radius: 999px;
        background: rgba(255,255,255,0.06);
        color: var(--text);
        cursor: pointer;
    }
    .auth-tabs {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0.5rem;
        margin-bottom: 1rem;
    }
    .auth-tab {
        border: 1px solid var(--border);
        border-radius: 999px;
        padding: 0.7rem 1rem;
        background: rgba(255,255,255,0.04);
        color: var(--muted);
        font-weight: 800;
        cursor: pointer;
    }
    .auth-tab.is-active {
        background: var(--accent);
        color: #080a0f;
        border-color: transparent;
    }
    .auth-form { display: none; gap: 0.75rem; }
    .auth-form.is-active { display: grid; }
    .auth-form label {
        display: grid;
        gap: 0.35rem;
        color: var(--muted);
        font-size: 0.9rem;
    }
    .auth-form input {
        width: 100%;
        border: 1px solid var(--border);
        border-radius: 0.9rem;
        padding: 0.85rem 1rem;
        background: rgba(255,255,255,0.06);
        color: var(--text);
        outline: 0;
    }
    .auth-submit {
        border: 0;
        border-radius: 999px;
        padding: 0.9rem 1rem;
        background: var(--accent);
        color: #080a0f;
        font-weight: 900;
        cursor: pointer;
    }
    .auth-note {
        margin: 0.75rem 0 0;
        color: var(--muted);
        font-size: 0.86rem;
    }
    .auth-alert {
        border: 1px solid rgba(212,182,141,0.42);
        border-radius: 0.9rem;
        padding: 0.8rem 1rem;
        margin-bottom: 1rem;
        background: rgba(212,182,141,0.1);
        color: var(--accent-soft);
        font-size: 0.9rem;
    }
</style>

<div class="auth-panel" id="authPanel" aria-hidden="true">
    <div class="auth-card" role="dialog" aria-modal="true" aria-labelledby="authTitle">
        <div class="auth-head">
            <div>
                <h2 id="authTitle">Welcome to NEWAVE</h2>
                <p>Sign in to keep your cart and checkout details ready.</p>
            </div>
            <button class="auth-close" type="button" data-auth-close aria-label="Close sign in">x</button>
        </div>
        <div class="auth-tabs" role="tablist" aria-label="Account options">
            <button class="auth-tab is-active" type="button" data-auth-tab="signin">Sign In</button>
            <button class="auth-tab" type="button" data-auth-tab="signup">Sign Up</button>
        </div>
        <?php if ($authMessage): ?>
            <div class="auth-alert"><?php echo htmlspecialchars($authMessage, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>
        <form class="auth-form is-active" data-auth-form="signin" action="auth.php" method="post">
            <input type="hidden" name="action" value="signin" />
            <input type="hidden" name="redirect" value="<?php echo htmlspecialchars($currentUrl, ENT_QUOTES, 'UTF-8'); ?>" />
            <label>Email<input type="email" name="email" placeholder="you@example.com" required /></label>
            <label>Password<input type="password" name="password" placeholder="Your password" required /></label>
            <button class="auth-submit" type="submit">Sign In</button>
        </form>
        <form class="auth-form" data-auth-form="signup" action="auth.php" method="post">
            <input type="hidden" name="action" value="signup" />
            <input type="hidden" name="redirect" value="<?php echo htmlspecialchars($currentUrl, ENT_QUOTES, 'UTF-8'); ?>" />
            <label>Name<input type="text" name="name" placeholder="Your name" required /></label>
            <label>Email<input type="email" name="email" placeholder="you@example.com" required /></label>
            <label>Password<input type="password" name="password" placeholder="Create a password" required /></label>
            <button class="auth-submit" type="submit">Create Account</button>
        </form>
        <p class="auth-note">Demo mode: account details are saved only in this browser session.</p>
    </div>
</div>

<script>
    (() => {
        const panel = document.getElementById('authPanel');
        if (!panel) return;
        const openers = document.querySelectorAll('[data-auth-open]');
        const closers = panel.querySelectorAll('[data-auth-close]');
        const tabs = panel.querySelectorAll('[data-auth-tab]');
        const forms = panel.querySelectorAll('[data-auth-form]');
        const accountMenus = document.querySelectorAll('[data-account-menu]');

        const setRedirect = (url) => {
            if (!url) return;
            panel.querySelectorAll('input[name="redirect"]').forEach((input) => {
                input.value = url;
            });
        };
        const openPanel = (redirectUrl) => {
            setRedirect(redirectUrl);
            panel.classList.add('is-open');
            panel.setAttribute('aria-hidden', 'false');
            const firstInput = panel.querySelector('.auth-form.is-active input:not([type="hidden"])');
            if (firstInput) firstInput.focus();
        };
        const closePanel = () => {
            panel.classList.remove('is-open');
            panel.setAttribute('aria-hidden', 'true');
        };
        const switchTab = (target) => {
            tabs.forEach((tab) => tab.classList.toggle('is-active', tab.dataset.authTab === target));
            forms.forEach((form) => form.classList.toggle('is-active', form.dataset.authForm === target));
        };

        openers.forEach((button) => button.addEventListener('click', () => openPanel(button.dataset.authRedirect)));
        accountMenus.forEach((menu) => {
            const toggle = menu.querySelector('[data-account-toggle]');
            if (!toggle) return;
            toggle.addEventListener('click', (event) => {
                event.stopPropagation();
                const isOpen = menu.classList.toggle('is-open');
                toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                accountMenus.forEach((other) => {
                    if (other !== menu) {
                        other.classList.remove('is-open');
                        const otherToggle = other.querySelector('[data-account-toggle]');
                        if (otherToggle) otherToggle.setAttribute('aria-expanded', 'false');
                    }
                });
            });
        });
        document.addEventListener('click', () => {
            accountMenus.forEach((menu) => {
                menu.classList.remove('is-open');
                const toggle = menu.querySelector('[data-account-toggle]');
                if (toggle) toggle.setAttribute('aria-expanded', 'false');
            });
        });
        closers.forEach((button) => button.addEventListener('click', closePanel));
        tabs.forEach((tab) => tab.addEventListener('click', () => switchTab(tab.dataset.authTab)));
        if (new URLSearchParams(window.location.search).has('auth')) openPanel();
        panel.addEventListener('click', (event) => {
            if (event.target === panel) closePanel();
        });
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') closePanel();
        });
    })();
</script>
