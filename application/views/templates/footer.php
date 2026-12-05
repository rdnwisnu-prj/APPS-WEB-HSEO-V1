<?php
$ver = function ($rel) {
    $f = FCPATH . $rel;
    return base_url($rel) . (is_file($f) ? '?v=' . filemtime($f) : '');
};
$crm = base_url('assets/crm/');
?>
            </div>
            <!-- /.content -->
            <footer class="footer d-block d-md-flex justify-content-between text-md-start text-center">
                <p class="mb-md-0 mb-1">Copyright &copy; <?= date('Y') ?> <a href="<?= base_url() ?>" target="_blank" rel="noopener" class="link-primary text-decoration-underline">Cakra Training Center</a></p>
                <div class="d-flex align-items-center gap-2 footer-links justify-content-center justify-content-md-end">
                    <span>Dikembangkan oleh IT Cakra</span>
                </div>
            </footer>
        </div>
        <!-- /.page-wrapper -->
    </div>
    <!-- /.main-wrapper -->

    <script>
        var base_url = '<?= base_url(); ?>';
        var globalChartData = <?= isset($chart_data) && !empty($chart_data) ? json_encode($chart_data, JSON_HEX_TAG | JSON_HEX_AMP) : 'null'; ?>;
        window.HX_ADMIN_TOAST = true; // panel admin: toast kanan atas (top-end)
    </script>
    <script src="<?= $crm ?>vendor/jquery/jquery-3.7.1.min.js"></script>
    <script src="<?= $crm ?>js/bootstrap.bundle.min.js"></script>
    <script src="<?= $crm ?>plugins/simplebar/simplebar.min.js"></script>
    <script src="<?= $crm ?>plugins/sweetalert2/sweetalert2.min.js"></script>
    <script src="<?= $crm ?>plugins/flatpickr/flatpickr.min.js"></script>
    <script src="<?= $crm ?>plugins/choices.js/public/assets/scripts/choices.min.js"></script>
    <script src="<?= $crm ?>plugins/quill/quill.min.js"></script>
    <script src="<?= $crm ?>plugins/datatables/js3/dataTables.min.js"></script>
    <script src="<?= $crm ?>plugins/datatables/js3/dataTables.bootstrap5.min.js"></script>
    <?php if (!empty($use_apexchart)) : ?><script src="<?= $crm ?>plugins/apexchart/apexcharts.min.js"></script><?php endif; ?>
    <script src="<?= $ver('assets/crm/js/script.js') ?>"></script>
    <script src="<?= $ver('assets/crm/js/ctc-admin.js') ?>"></script>
    <script src="<?= $ver('assets/crm/js/ctc-search.js') ?>"></script>
    <script src="<?= $ver('assets/js/admin-editor.js') ?>"></script>
    <script src="<?= $ver('assets/js/offcanvas-crud.js') ?>"></script>
    <script src="<?= $ver('assets/js/proses.js') ?>"></script>
    <script src="<?= $ver('assets/js/datatable.js') ?>"></script>
</body>

</html>
