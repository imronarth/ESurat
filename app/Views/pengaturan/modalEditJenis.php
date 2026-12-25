<div class="modal fade" id="modalEditJenis">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title">Ubah Jenis Surat</h4>
            </div>
            <form action="<?= site_url('jenissurat/save'); ?>" class="formEditJenis">
                <div class="modal-body">
                    <?= csrf_field(); ?>
                    <div class="form-group mb-0">
                        <label for="id_jns_srt">Id</label>
                        <input type="text" name="id_jns_srt" id="id_jns_srt" class="form-control" value="<?= $id_jenis; ?>" readonly>
                        <div class="invalid-feedback help-block">
                        </div>
                    </div>
                    <div class="form-group mb-0" id="nama_jenis">
                        <label for="nama_jenis">Nama Jenis</label>
                        <input maxlength="100" type="text" name="nama_jenis" id="nama_jenis" class="form-control" value="<?= $nama_jenis; ?>">
                        <div class="invalid-feedback help-block errnama">
                        </div>
                    </div>
                    <div class="form-group mb-0" id="kode_jenis">
                        <label for="kode_jenis">Kode Jenis</label>
                        <input maxlength="100" type="text" name="kode_jenis" id="kode_jenis" class="form-control" value="<?= $kode_jenis; ?>">
                        <div class="invalid-feedback help-block errkode">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                    <button type="submit" name="simpan" class="btn bg-orange btnSimpan"></i>Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('.formEditJenis').submit(function(e) {
            e.preventDefault();
            $.ajax({
                type: "post",
                url: $(this).attr('action'),
                data: $(this).serialize(),
                dataType: "json",
                beforeSend: function() {
                    $('.btnSimpan').attr('disable', 'disabled');
                    $('.btnSimpan').html('<i class="fa fa-spin fa-spinner">');
                },
                complete: function() {
                    $('.btnSimpan').removeAttr('disable');
                    $('.btnSimpan').html('Simpan');
                },
                success: function(response) {
                    if (response.error) {
                        if (response.error.nama_jenis) {
                            $('#nama_jenis').addClass("has-error");
                            $('.errnama').html(response.error.nama_jenis);
                        } else {
                            $('#nama_jenis').removeClass("has-error");
                            $('.errnama').html('');
                        }
                        if (response.error.kode_jenis) {
                            $('#kode_jenis').addClass("has-error");
                            $('.errkode').html(response.error.kode_jenis);
                        } else {
                            $('#kode_jenis').removeClass("has-error");
                            $('.errkode').html('');
                        }

                    } else {
                        $('#modalEditJenis').modal('hide');
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: response.sukses
                        }).then(function() {
                            window.location.reload()
                        })
                    }
                },
                error: function(xhr, ajaxOptions, thrownError) {
                    alert(xhr.status + "\n" + xhr.responseText + "\n" + thrownError);
                }
            });
            return false;
        });
    });
</script>