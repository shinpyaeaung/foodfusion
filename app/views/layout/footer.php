</main>
<footer class="site-footer">
    <div class="footer-links">
        <a href="#privacy" data-open-modal="privacy-modal">Privacy Policy</a>
        <a href="#cookies" data-open-modal="cookie-modal">Cookie Policy</a>
    </div>
    <p>© <?= date('Y'); ?> FoodFusion. Crafted for home cooks everywhere.</p>
</footer>
<div class="cookie-banner" id="cookie-banner" role="dialog" aria-label="Cookie notice">
    <p>We use cookies to improve your experience. By continuing, you accept our cookie policy.</p>
    <button id="accept-cookies">Accept</button>
</div>
<?php include __DIR__ . '/../auth/join-modal.php'; ?>
<?php include __DIR__ . '/../pages/policy-modals.php'; ?>
</body>
</html>
