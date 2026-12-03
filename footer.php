<footer class="site-footer">
  <div class="container">
    <div class="site-footer__top">
      <div>
        <a class="brand" href="<?= $base ?>/index.php" aria-label="Navaacharan home"><img class="brand__logo" src="<?= $base ?>/images/logo.png?v=<?= $logo_ver ?>" alt="Navaacharan by Systematrix" width="1019" height="168"></a>
        <p>Building with HTTPS — Honesty, Trust, Transparency, Partnership &amp; Security. R&amp;D and software solutions, from research to deployment.</p>
      </div>

      <div class="footer-col">
        <h4>Pages</h4>
        <ul>
          <li><a href="<?= $base ?>/index.php">Home</a></li>
          <li><a href="<?= $base ?>/who-we-are.php">Who We Are</a></li>
          <li><a href="<?= $base ?>/services.php">Services</a></li>
          <li><a href="<?= $base ?>/cybersecurity.php">Cybersecurity</a></li>
          <li><a href="<?= $base ?>/industries.php">Industries</a></li>
          <li><a href="<?= $base ?>/contact.php">Contact</a></li>
        </ul>
      </div>

      <div class="footer-col">
        <h4>Get in touch</h4>
        <ul>
          <li><a href="tel:+919307958935">+91 93079 58935</a></li>
          <li><a href="mailto:info@navaacharan.com">info@navaacharan.com</a></li>
          <li>Thane, Mumbai,<br>Maharashtra, India</li>
        </ul>
      </div>
    </div>

    <div class="site-footer__bottom">
      <span>&copy; <span data-year>2026</span> Navaacharan. All rights reserved.</span>
      <span class="legal">
        <a href="<?= $base ?>/contact.php">Privacy Policy</a>
        <a href="<?= $base ?>/contact.php">Terms</a>
      </span>
    </div>
  </div>
</footer>

<script src="<?= $base ?>/js/main.js?v=<?= $js_ver ?>"></script>
<script>
  // Failsafe: if main.js fails to initialise (e.g. a stale/cached script or JS error),
  // never leave reveal-on-scroll content hidden.
  addEventListener('load', function () {
    setTimeout(function () {
      if (!window.__navReady) {
        var els = document.querySelectorAll('[data-reveal]');
        for (var i = 0; i < els.length; i++) els[i].classList.add('is-in');
      }
    }, 800);
  });
</script>
</body>
</html>
