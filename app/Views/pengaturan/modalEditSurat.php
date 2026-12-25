<div class="modal fade" id="modalEditSurat">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title">Ubah Surat</h4>
            </div>
            <form action="<?= site_url('kodesurat/save'); ?>" class="formEditSurat">
                <div class="modal-body">
                    <?= csrf_field(); ?>
                    <div class="form-group mb-0">
                        <label for="id_surat">Id Surat</label>
                        <input type="text" name="id_surat" id="id_surat" class="form-control" value="<?= $id_surat ?>" readonly>
                        <div class="invalid-feedback help-block">
                        </div>
                    </div>
                    <div class="form-group mb-0" id="nama_surat">
                        <label for="nama_surat">Nama Surat</label>
                        <input maxlength="100" type="text" name="nama_surat" id="nama_surat" class="form-control" value="<?= $nama_surat ?>">
                        <div class="invalid-feedback help-block errnama">
                        </div>
                    </div>
                    <div class="form-group mb-0" id="kode_surat">
                        <label for="kode_surat">Kode Surat</label>
                        <input maxlength="100" type="text" name="kode_surat" id="kode_surat" class="form-control" value="<?= $kode_surat; ?>">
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
        $('.formEditSurat').submit(function(e) {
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
                        if (response.error.nama_surat) {
                            $('#nama_surat').addClass("has-error");
                            $('.errnama').html(response.error.nama_surat);
                        } else {
                            $('#nama_surat').removeClass("has-error");
                            $('.errnama').html('');
                        }
                        if (response.error.kode_surat) {
                            $('#kode_surat').addClass("has-error");
                            $('.errkode').html(response.error.kode_surat);
                        } else {
                            $('#kode_surat').removeClass("has-error");
                            $('.errkode').html('');
                        }

                    } else {
                        $('#modalEditSurat').modal('hide');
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