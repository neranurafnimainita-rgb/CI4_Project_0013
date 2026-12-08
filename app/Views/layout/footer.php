  <footer class="app-footer">
    <strong>Copyright &copy; <?= date('Y') ?> CI4 Admin.</strong> All rights reserved.
  </footer>
</div>

<script src="<?= base_url('assets/vendor/overlayscrollbars/overlayscrollbars.browser.es6.min.js') ?>"></script>
<script src="<?= base_url('assets/vendor/bootstrap/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= base_url('assets/dist/js/adminlte.min.js') ?>"></script>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    var wrapper = document.querySelector('.sidebar-wrapper');
    if (wrapper && window.OverlayScrollbarsGlobal) {
      OverlayScrollbarsGlobal.OverlayScrollbars(wrapper, {
        scrollbars: { theme: 'os-theme-light', autoHide: 'leave', clickScroll: true }
      });
    }
  });
</script>
</body>
</html>