    <!-- Footer -->
    <footer class="main-footer">
        <strong>Copyright &copy; <?= date('Y') ?> <a href="<?= base_url('dashboard') ?>">CI4 Project <?= esc($user['nim']) ?></a>.</strong>
        Hak cipta dilindungi.
        <div class="float-right d-none d-sm-inline-block">
            <b>CodeIgniter</b> <?= esc(\CodeIgniter\CodeIgniter::CI_VERSION) ?>
        </div>
    </footer>
</div>
<!-- ./wrapper -->

<!-- jQuery -->
<script src="<?= base_url('assets/vendor/jquery/jquery.min.js') ?>"></script>
<!-- Bootstrap 4 -->
<script src="<?= base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<!-- OverlayScrollbars -->
<script src="<?= base_url('assets/vendor/overlayScrollbars/js/jquery.overlayScrollbars.min.js') ?>"></script>
<!-- AdminLTE -->
<script src="<?= base_url('assets/js/adminlte.min.js') ?>"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
