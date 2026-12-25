<div class="modal fade" id="modalHistoryKBO">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title">History Perubahan Kode Bagan Organisasi</h4>
            </div>
            <div class="modal-body table-responsive">
                <p>
                    Bagan Organisasi:
                    <select style="width: 125px;" name="nama" id="nama">
                        <option value="">Semua</option>
                        <?php foreach ($kbo as $j) : ?>
                            <option value="<?= $j['nama_bagan']; ?>"><?= $j['nama_bagan']; ?></option>
                        <?php endforeach; ?>
                    </select>
                </p>
                <table id="riwayat" class="table table-bordered table-striped" style="width: 100%;">
                    <thead>
                        <tr>
                            <th>Id</th>
                            <th>Bagan Organisasi</th>
                            <th>Kode Bagan</th>
                            <th>Start Date</th>
                            <th>End Date</th>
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
        table = $('#riwayat').DataTable({
            // "lengthChange": false,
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
            ajax: {
                url:'<?= site_url('baganorg/ajaxDataHistory'); ?>',
                data: function(d) {
                    d.nama_bagan = $('#nama').val();
                }
            },
            columns: [{
                    data: 'id_hkbo'
                },
                {
                    data: 'nama'
                },
                {
                    data: 'kode'
                },
                {
                    data: 'start_date'
                },
                {
                    data: 'end_date'
                }
            ],
            "order": [
                [0, 'asc']
            ],
        });
        $('#nama').change(function(event) {
            table.ajax.reload();
        });
    });
</script>