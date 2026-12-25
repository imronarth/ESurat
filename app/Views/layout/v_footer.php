</section>
<!-- /.content -->
</div>
<!-- /.content-wrapper -->
<!-- footer -->
<footer class=" main-footer">
    <div class="pull-right hidden-xs">
        <b>Version</b> 1.0
    </div>
    <strong>Copyright &copy; <?= Date("Y"); ?> R3-Number.</strong> All rights
    reserved.
</footer>

</div>
<!-- ./wrapper -->

<!-- jQuery 3 -->
<script src="<?= base_url(); ?>/template/bower_components/jquery/dist/jquery.min.js"></script>
<script>
$(document).ajaxSend(function (_, xhr, options) {
    if (!options.crossDomain && options.type === 'POST') {
        xhr.setRequestHeader('<?= csrf_header() ?>', '<?= csrf_hash() ?>');
    }
});
</script>
<!-- Bootstrap 3.3.7 -->
<script src="<?= base_url(); ?>/template/bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
<!-- DataTables -->
<script src="<?= base_url(); ?>/template/bower_components/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="<?= base_url(); ?>/template/bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>
<!-- SlimScroll -->
<script src="<?= base_url(); ?>/template/bower_components/jquery-slimscroll/jquery.slimscroll.min.js"></script>
<!-- FastClick -->
<script src="<?= base_url(); ?>/template/bower_components/fastclick/lib/fastclick.js"></script>
<!-- AdminLTE App -->
<script src="<?= base_url(); ?>/template/dist/js/adminlte.min.js"></script>
<!-- AdminLTE for demo purposes -->
<script src="<?= base_url(); ?>/template/dist/js/demo.js"></script>
<!-- SweetAlert2 -->
<script src="<?= base_url(); ?>/template/dist/sweetalert2.all.min.js"></script>
<!-- My JS for SweetAlert2 -->
<script src="<?= base_url(); ?>/template/dist/myscript.js"></script>
<!-- fixed colomns datatabels -->
<script src="<?= base_url(); ?>/template/dist/dataTables.fixedColumns.min.js"></script>
<!-- ChartJS -->
<script src="<?= base_url(); ?>/template/bower_components/chart.js/Chart.js"></script>
<!-- number input -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.15/jquery.mask.min.js"></script>

<script>
    $(document).ready(function() {
        $('.sidebar-menu').tree()
    })
</script>
</body>

</html>