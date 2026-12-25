<div class="modal fade" id="modalRiwayat">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title">Riwayat User</h4>
            </div>
            <div class="modal-body table-responsive">
                <table id="riwayat" class="table table-bordered table-striped" style="width: 100%;">
                    <thead>
                        <tr>
                            <th>Id</th>
                            <th>Nama</th>
                            <th>Username</th>
                            <th>Hak Akses</th>
                            <th>Deleted_at</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#riwayat').DataTable({
            "lengthChange": false,
            "language": {
                "search": "Cari",
                "lengthMenu": "Tampilkan _MENU_ data per halaman",
                "zeroRecords": "Maaf, data tidak ditemukan",
                "info": "Menampilkan _PAGE_ halaman dari _PAGES_",
                "infoEmpty": "Tidak ada data untuk ditampilkan",
                "infoFiltered": "(Memproses _MAX_ data)",
                "paginate": {
                    "previous": "<",
                    "next": ">"
                }
            },
            processing: true,
            serverSide: true,
            ajax: '<?= site_url('user/ajaxModalRiwayat'); ?>',
            columnDefs: [{
                    targets: -1,
                    orderable: false
                }, //target -1 means last column
            ],
            "order": []
        });
    });
</script>