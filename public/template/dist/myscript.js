const flashData = $('.flash-data').data('flashdata');
if(flashData){
    Swal.fire({
        title: "Data Action",
        text : flashData,
        icon: "success",
    })
}

// dokumen kosong
const Data = $('.flash_dokumen').data('flashdata');
if(Data){
    Swal.fire({
        icon: 'error',
        title: "Gagal MemBackup Dokumen",
        text: Data,
    })
}

// redudansi nomor
const Errtxt = $('.flash-error').data('flashdata');
if(Errtxt){
    Swal.fire({
        icon: 'error',
        title: "Gagal Memasukkan Data",
        html: Errtxt,
    })
}
// excel kosong
const ErrDataKsng = $('.flash-kosong').data('flashdata');
if(ErrDataKsng){
    Swal.fire({
        icon: 'error',
        title: "Gagal Memasukkan Data",
        text: ErrDataKsng,
    })
}

// tombol-hapus
$('.tombol-hapus').on('click',function(e){
    e.preventDefault();
    const href = $(this).attr('href');
    Swal.fire({
        title: 'Apakah Anda Yakin?',
        text: "Data Akan Dihapus",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Hapus Data'
        }).then((result) => {
        if (result.isConfirmed) {
            document.location.href =href;
        }
        })
})
// hapus-lampiran
$('.hapus-lampiran').on('click',function(e){
    e.preventDefault();
    const href = $(this).attr('href');
    Swal.fire({
        title: 'Apakah Anda Yakin?',
        text: "Dokumen Akan Dihapus",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Hapus Dokumen'
        }).then((result) => {
        if (result.isConfirmed) {
            document.location.href =href;
        }
        })
})
// anti select enter button
$('select').keypress(function (e) {
    e.preventDefault();
})

// menu active biasa
var path = location.pathname.split('/')
var url = location.origin + '/' + path['1']

$('ul.sidebar-menu li a').each(function(){
    if($(this).attr('href').indexOf(url) !== -1){
        $(this).parent().addClass('active')
    }
})

// menu active dropdown
$('ul.sidebar-menu li.treeview ul.treeview-menu li a').each(function(){
    if($(this).attr('href').indexOf(url) !== -1){
        $(this).parent().addClass('active').parent().parent('li').addClass('active')
    }
})
// view foto user
$(document).ready(function(){
    $('#submitFormNRSMIT').on('click', function(e) {
        e.preventDefault();
        var form = $(this).parents('form');
        Swal.fire({
            title: "Anda Yakin Ingin Mengapus?",
            text: "Pastikan data sudah di Backup, Data yang dihapus tidak akan kembali!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.value) {
                form.submit();
            }
        });
    });
    $('#submitFormBASMIT').on('click', function(e) {
        e.preventDefault();
        var form = $(this).parents('form');
        Swal.fire({
            title: "Anda Yakin Ingin Mengapus?",
            text: "Pastikan data sudah di Backup, Data yang dihapus tidak akan kembali!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.value) {
                form.submit();
            }
        });
    });
    $('#submitFormSPSMIT').on('click', function(e) {
        e.preventDefault();
        var form = $(this).parents('form');
        Swal.fire({
            title: "Anda Yakin Ingin Mengapus?",
            text: "Pastikan data sudah di Backup, Data yang dihapus tidak akan kembali!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.value) {
                form.submit();
            }
        });
    });
    $('#submitFormSPPRGS').on('click', function(e) {
        e.preventDefault();
        var form = $(this).parents('form');
        Swal.fire({
            title: "Anda Yakin Ingin Mengapus?",
            text: "Pastikan data sudah di Backup, Data yang dihapus tidak akan kembali!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.value) {
                form.submit();
            }
        });
    });
    $('#submitFormBAPRGS').on('click', function(e) {
        e.preventDefault();
        var form = $(this).parents('form');
        Swal.fire({
            title: "Anda Yakin Ingin Mengapus?",
            text: "Pastikan data sudah di Backup, Data yang dihapus tidak akan kembali!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.value) {
                form.submit();
            }
        });
    });
    $('#submitFormNRPRGS').on('click', function(e) {
        e.preventDefault();
        var form = $(this).parents('form');
        Swal.fire({
            title: "Anda Yakin Ingin Mengapus?",
            text: "Pastikan data sudah di Backup, Data yang dihapus tidak akan kembali!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.value) {
                form.submit();
            }
        });
    });
    $('#submitFormNRBusol').on('click', function(e) {
        e.preventDefault();
        var form = $(this).parents('form');
        Swal.fire({
            title: "Anda Yakin Ingin Mengapus?",
            text: "Pastikan data sudah di Backup, Data yang dihapus tidak akan kembali!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.value) {
                form.submit();
            }
        });
    });
    $('#submitFormBABusol').on('click', function(e) {
        e.preventDefault();
        var form = $(this).parents('form');
        Swal.fire({
            title: "Anda Yakin Ingin Mengapus?",
            text: "Pastikan data sudah di Backup, Data yang dihapus tidak akan kembali!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.value) {
                form.submit();
            }
        });
    });
    $('#submitFormSPBusol').on('click', function(e) {
        e.preventDefault();
        var form = $(this).parents('form');
        Swal.fire({
            title: "Anda Yakin Ingin Mengapus?",
            text: "Pastikan data sudah di Backup, Data yang dihapus tidak akan kembali!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.value) {
                form.submit();
            }
        });
    });
    $('#submitFormBusol').on('click', function(e) {
        e.preventDefault();
        var form = $(this).parents('form');
        Swal.fire({
            title: "Anda Yakin Ingin Mengapus?",
            text: "Pastikan data sudah di Backup, Data yang dihapus tidak akan kembali!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.value) {
                form.submit();
            }
        });
    });
    $('#submitFormPRGS').on('click', function(e) {
        e.preventDefault();
        var form = $(this).parents('form');
        Swal.fire({
            title: "Anda Yakin Ingin Mengapus?",
            text: "Pastikan data sudah di Backup, Data yang dihapus tidak akan kembali!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.value) {
                form.submit();
            }
        });
    });
    $('#submitFormSMIT').on('click', function(e) {
        e.preventDefault();
        var form = $(this).parents('form');
        Swal.fire({
            title: "Anda Yakin Ingin Mengapus?",
            text: "Pastikan data sudah di Backup, Data yang dihapus tidak akan kembali!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.value) {
                form.submit();
            }
        });
    });
    $('#submitFormALL').on('click', function(e) {
        e.preventDefault();
        var form = $(this).parents('form');
        Swal.fire({
            title: "Anda Yakin Ingin Mengapus?",
            text: "Pastikan data sudah di Backup, Data yang dihapus tidak akan kembali!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.value) {
                form.submit();
            }
        });
    });

    $('#foto').change(function(){
        $("#viewfoto").html('');
        for (var i = 0; i < $(this)[0].files.length; i++) {
            $("#viewfoto").append('<img src="'+window.URL.createObjectURL(this.files[i])+'" width="100px" height="100px"/>');
        }
    });

    // button riwayat
    $('.tombolriwayat').click(function(e) {
        e.preventDefault();
        $.ajax({
            url: "user/riwayat",
            dataType: "json",
            success: function(response) {
                $('.viewModal').html(response.data).show();
                $('#modalRiwayat').modal('show');
            },
            error: function(xhr, ajaxOptions, thrownError) {
                alert(xhr.status + "\n" + xhr.responseText + "\n" + thrownError);
            }
        });
    });
});

// modal edit pwd user
function edit(id) {
    $.ajax({
        type: "post",
        url: "user/editpwd",
        data: {
            id: id
        },
        dataType: "json",
        success: function(response) {
            if (response.sukses) {
                $('.viewModal').html(response.sukses).show();
                $('#modalEditUser').modal('show');
            }
        },
        error: function(xhr, ajaxOptions, thrownError) {
            alert(xhr.status + "\n" + xhr.responseText + "\n" + thrownError);
        }
    });
}
// edit surat
function editSurat(id_surat) {
    $.ajax({
        type: "post",
        url: "kodesurat/edit",
        data: {
            id_surat: id_surat
        },
        dataType: "json",
        success: function(response) {
            if (response.sukses) {
                $('.viewmodalsurat').html(response.sukses).show();
                $('#modalEditSurat').modal('show');
            }
        },
        error: function(xhr, ajaxOptions, thrownError) {
            alert(xhr.status + "\n" + xhr.responseText + "\n" + thrownError);
        }

    });
}
function editjenis(id_jenis) {
    $.ajax({
        type: "post",
        url: "jenissurat/edit",
        data: {
            id_jenis: id_jenis
        },
        dataType: "json",
        success: function(response) {
            if (response.sukses) {
                $('.viewmodaljenis').html(response.sukses).show();
                $('#modalEditJenis').modal('show');
            }
        },
        error: function(xhr, ajaxOptions, thrownError) {
            alert(xhr.status + "\n" + xhr.responseText + "\n" + thrownError);
        }

    });
}

function editKBO(id_bo) {
    $.ajax({
        type: "post",
        url: "baganorg/edit",
        data: {
            id_bo: id_bo
        },
        dataType: "json",
        success: function(response) {
            if (response.sukses) {
                $('.viewmodalkbo').html(response.sukses).show();
                $('#modalEditKBO').modal('show');
            }
        },
        error: function(xhr, ajaxOptions, thrownError) {
            alert(xhr.status + "\n" + xhr.responseText + "\n" + thrownError);
        }
    });
}

function reDelete(id_user){
    $.ajax({
        type: "post",
        url: "user/callback",
        data: {
            id_user: id_user
        },
        dataType: "json",
        success: function (response) {
            if (response.sukses) {
                $('#modalRiwayat').modal('hide');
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
}
