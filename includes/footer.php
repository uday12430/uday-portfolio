<footer class="site-footer">
  <div class="container py-4 d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
    <div><a class="brand" href="<?= e(url()) ?>">UDAY<span>.</span></a><small class="d-block footer-muted">Thoughtfully built. Always learning.</small></div>
    <div class="social-links">
      <a href="https://github.com/uday12430" target="_blank" rel="noopener" aria-label="GitHub"><i class="bi bi-github"></i></a>
      <a href="https://www.linkedin.com/" target="_blank" rel="noopener" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
      <a href="<?= e(url('contact.php')) ?>" aria-label="Contact"><i class="bi bi-envelope"></i></a>
    </div>
    <small class="footer-muted">© <?= date('Y') ?> Uday Kumar. All rights reserved.</small>
  </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= e(url('assets/js/script.js')) ?>"></script>
</body>
</html>