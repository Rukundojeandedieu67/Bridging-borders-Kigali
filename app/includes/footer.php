</main>
<?php $returnTo = basename((string) (parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: 'index.php')); ?>
<footer class="site-footer">
    <div class="footer-inner">
        <div class="footer-brand"><img src="assets/img/bbk_logo.png" alt="BBK logo"><div><strong>Bridging Borders Kigali</strong><p>Stories move communities forward.</p></div></div>
        <div class="footer-links"><a href="stories.php">Stories</a><a href="get-involved.php">Get involved</a><a href="contact.php">Contact</a></div>
        <div class="footer-contact"><span>Project Coordinator</span><strong>Joseph Manirakiza</strong><a href="mailto:hello@bridgingborderskigali.org">hello@bridgingborderskigali.org</a></div>
    </div>
    <div class="footer-newsletter">
        <div><span class="section-label">Stay updated</span><p>Receive new stories and project updates from BBK.</p></div>
        <?php if (isset($_GET['subscribed'])): ?><div class="success">You are on the list. Thank you.</div><?php elseif (isset($_GET['subscription_error'])): ?><div class="form-error">Please enter a valid email address.</div><?php else: ?><form method="post" action="subscribe.php"><input type="hidden" name="return_to" value="<?= escaped($returnTo) ?>"><?= csrf_field() ?><label class="sr-only" for="newsletter-email">Email address</label><input id="newsletter-email" type="email" name="email" placeholder="Email address" required><input class="honeypot" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true"><button class="button button-coral" type="submit">Subscribe</button></form><?php endif; ?>
    </div>
    <div class="footer-bottom"><span>© 2026 Bridging Borders Kigali. All rights reserved.</span><span>Made for more inclusive conversations.</span></div>
</footer>
<script src="assets/js/script.js"></script>
</body>
</html>
