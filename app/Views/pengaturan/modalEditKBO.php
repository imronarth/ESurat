<div class="modal fade" id="modalEditKBO">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title">Ubah Bagan Organisasi</h4>
            </div>
            <form action="<?= site_url('baganorg/save'); ?>" class="formEditKBO">
                <div class="modal-body">
                    <?= csrf_field(); ?>
                    <div class="form-group mb-0">
                        <label for="id_bagan">Id Surat</label>
                        <input type="text" name="id_bagan" id="id_bagan" class="form-control" value="<?= $id_bo ?>" readonly>
                        <div class="invalid-feedback help-block">
                        </div>
                    </div>
                    <div class="form-group mb-0" id="nama_bagan">
                        <label for="nama_bagan">Nama Surat</label>
                        <input maxlength="100" type="text" name="nama_bagan" id="nama_bagan" class="form-control" value="<?= $nama_bagan; ?>">
                        <div class="invalid-feedback help-block errnama">
                        </div>
                    </div>
                    <div class="form-group mb-0">
                        <label for="kode_bagan">Kode Surat</label>
                        <input maxlength="100" type="text" name="kode_bagan" id="kode_bagan" class="form-control" value="<?= $kode_bagan; ?>">
                        <div class="invalid-feedback help-block">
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
        $('.formEditKBO').submit(function(e) {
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
                        if (response.error.nama_bagan) {
                            $('#nama_bagan').addClass("has-error");
                            $('.errnama').html(response.error.nama_bagan);
                        } else {
                            $('#nama_bagan').removeClass("has-error");
                            $('.errnama').html('');
                        }

                    } else {
                        $('#modalEditKBO').modal('hide');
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