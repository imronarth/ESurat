<div class="modal fade" id="modalEditUser">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title">Ubah Password</h4>
            </div>
            <form action="<?= site_url('user/simpanpwd'); ?>" class="formEditUser">
                <div class="modal-body">
                    <?= csrf_field(); ?>
                    <div class="form-group mb-0">
                        <label for="id">Id User</label>
                        <input type="text" name="id" id="id" class="form-control" value="<?= $id ?>" readonly>
                        <div class="invalid-feedback help-block">
                        </div>
                    </div>
                    <div class="form-group mb-0">
                        <label for="username">Username</label>
                        <input type="text" name="username" id="username" class="form-control" value="<?= $username ?>" readonly>
                        <div class="invalid-feedback help-block">
                        </div>
                    </div>
                    <div class="form-group mb-0" id="divnewpass">
                        <label for="newpass">New Password</label>
                        <input type="password" name="newpass" id="newpass" class="form-control">
                        <div class="invalid-feedback help-block errnewpass">
                            <p class="notepass">Password minimal 5 karakter</p>
                        </div>
                    </div>
                    <div class="form-group mb-0" id="divrenewpass">
                        <label for="renewpass">Retype New Password</label>
                        <input type="password" name="renewpass" id="renewpass" class="form-control">
                        <div class="invalid-feedback help-block errrenewpass">
                            <p class="noterepass">Password yang dimasukkan harus sama</p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                    <button type="submit" name="simpan" class="btn bg-maroon btnSimpan"></i>Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('.formEditUser').submit(function(e) {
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
                        if (response.error.newpass) {
                            $('#divnewpass').addClass("has-error");
                            $('.errnewpass').html(response.error.newpass);
                        } else {
                            $('#divnewpass').removeClass("has-error");
                            $('.errnewpass').html('');
                        }

                        if (response.error.renewpass) {
                            $('#divrenewpass').addClass("has-error");
                            $('.errrenewpass').html(response.error.renewpass);
                        } else {
                            $('#divnewpass').removeClass("has-error");
                            $('.errrenewpass').html('');
                        }
                    } else {
                       $('#modalEditUser').modal('hide');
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