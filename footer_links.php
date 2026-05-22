<?php
require_once __DIR__ . '/backend.php';
$footerTagline = $footerTagline ?? 'Curated premium thrift fashion.';
$footerLinks = backend_footer_links();
if (empty($footerLinks)) {
    $footerLinks = [
        ['label' => 'Instagram', 'url' => 'instagram.php'],
        ['label' => 'Contact', 'url' => 'contact.php'],
        ['label' => 'About', 'url' => 'about.php'],
        ['label' => 'Privacy Policy', 'url' => 'privacy.php'],
        ['label' => 'Terms', 'url' => 'terms.php'],
    ];
}
?>
<style>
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
</style>
<div class="container">
    <div class="footer-grid">
        <?php foreach ($footerLinks as $link): ?>
            <a href="<?php echo htmlspecialchars($link['url'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($link['label'], ENT_QUOTES, 'UTF-8'); ?></a>
        <?php endforeach; ?>
    </div>
    <div class="footer-bottom">
        <span>© 2026 NEWAVE</span>
        <span><?php echo htmlspecialchars($footerTagline, ENT_QUOTES, 'UTF-8'); ?></span>
    </div>
</div>
