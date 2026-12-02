</main>
<footer class="footer glass">
  <div class="wrap grid3">
    <div><h4><?= e(setting('site_name')) ?></h4><p class="muted"><?= e(setting('tagline')) ?></p></div>
    <div><h4>Contact</h4><p class="muted"><?= e(setting('address')) ?><br><?= e(setting('phone')) ?><br><?= e(setting('email')) ?></p></div>
    <div><h4>Quick links</h4><p class="muted"><a href="<?= BASE_URL ?>/charter.php">Citizens Charter</a><br><a href="<?= BASE_URL ?>/feedback.php">Send feedback</a><br><a href="<?= BASE_URL ?>/admin/login.php">Staff login</a></p></div>
  </div>
  <p class="copy">&copy; <?= date('Y') ?> <?= e(setting('site_name')) ?>. All rights reserved.</p>
</footer>
<script src="<?= BASE_URL ?>/assets/js/app.js"></script>
</body>
</html>
