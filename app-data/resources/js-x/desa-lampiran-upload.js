
$(document).ready(function () {
    "use strict";
    var x = $('#main');


    x.on('click', '.ybutton', function (e) {
        e.preventDefault();
        let id = $(this).closest('tr').attr('id');
        let src = "../../../viewer?file=../lampiran/" + id;
        let name = $("#" + id + " .xlabel").text();

        $("#view .modal-title").html(name);
        $("#view .viewer").attr("src", src);
    });

    $("#view").on('hide.bs.modal', function () {
        $("#view .viewer").attr("src", '');
    });

    x.on('click', '.dbutton', function (e) {
        e.preventDefault();
        let id = $(this).closest('tr').attr('id');
        $('.delete').val(id);

        Swal.fire({
            title: 'Anda yakin?',
            text: "Dokumen lampiran ini akan dihapus.",
            icon: 'warning',
            iconColor: '#fa5c7c',
            showCancelButton: true,
            confirmButtonColor: '#fa5c7c',
            cancelButtonColor: '#dadee2',
            confirmButtonText: 'Ya, hapus!!',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.value) {
                var form = $("#del-form");
                var data = form.serialize();
                console.log(data);
                $.ajax({
                    type: form.attr('method'),
                    url: form.attr('action'),
                    data: data,
                    success: function (response) {
                        if (response.success === true) {
                            toastAlert(response.message, 'success', 2000, false);
                            // a.ajax.reload();
                            if (response.sid == null) {
                                setTimeout(
                                    function () {
                                        $("#" + response.id).remove();
                                    }, 1500);

                            } else {
                                let row =
                                    '<a href="#" class="btn btn-sm btn-light dropdown-toggle arrow-none card-drop" data-bs-toggle="dropdown" aria-expanded="true">';
                                row += '<i class="mdi mdi mdi-dots-horizontal fs-5"></i></a>';
                                row += '<div class="dropdown-menu dropdown-menu-end" data-popper-placement="top-end">';
                                row += '<a href="javascript:void(0);" class="dropdown-item tambah" data-bs-toggle="modal" data-bs-target="#upload">';
                                row += '<i class="uil-upload me-1"></i>Upload Dokumen</a></div>';
                                let status = status_badge("tidak ada", '');
                                setTimeout(
                                    function () {
                                        $("#" + response.id + " .text-center").html(status);
                                        $("#" + response.id + " .text-end").html(row);
                                        $("#" + response.id).prop("id", response.sid);
                                    }, 1500);
                            }
                        } else {
                            toastAlert('<b>Error 401</b>: Access denied due to invalid credentials.', 'fail', 10000, false);
                        }
                    },
                    error: function (error) {
                        if (error.responseJSON.errors) {
                            toastMultipleAlert(error.responseJSON.errors, 'fail', 5000, true, 1000);
                        } else {
                            toastAlert(error.responseJSON.message, 'fail', 10000, true);
                        }
                    }
                });
            }
        });
    });


    // -------------------------------------------------------------------------------------------------------------------------------------------
    $('body').on('click', '.tambah', function (e) {
        e.preventDefault();
        let sid = $(this).closest('tr').data('syarat');
        // let name = $(this).closest('tr').children(".xlabel").text();
        let name = $("#" + sid + " .xlabel").text();

        document.getElementById("upform").reset();
        $("#upload .sid").val('');
        $("#upload #unama").val('');

        $("#upload #upform").removeClass('was-validated');

        $("#upload .sid").val(sid);
        $("#upload #unama").val(name);
        if (name == "") {
            $("#upload #unama").prop('readonly', false);
        } else {
            $("#upload #unama").prop('readonly', true);
        }
    });

    $("#upload").on('shown.bs.modal', function () {
        $('#unama').focus();
    });

    $('#upload').on('click', '.submit', function (e) {
        e.preventDefault();
        var form = $("#upform");
        var btn = $("#upload .submit");
        form.addClass('was-validated');
        if (form[0].checkValidity() === false) {
            event.preventDefault()
            event.stopPropagation()
        } else {
            buttonDisabled(btn);
            var data = new FormData(form[0]);
            $.ajax({
                type: form.attr('method'),
                url: form.attr('action'),
                data: data,
                processData: false,
                contentType: false,
                success: function (response) {
                    if (response.success === true) {
                        toastAlert(response.message, 'success', 2000, false);
                        $('#upload').modal('hide');
                        form.removeClass('was-validated');
                        document.getElementById("upform").reset();
                        let tr = '<tr id="' + response.data.uuid + '"></tr>';

                        let row = '<td>';
                        row += '<span class="xlabel">' + response.data.nama + '</span>';
                        row += '</td><td class="text-center">' + status_badge('ada');
                        row += '</td><td class="text-end" width="2%">';
                        row +=
                            '<a href="#" class="btn btn-sm btn-light dropdown-toggle arrow-none card-drop" data-bs-toggle="dropdown" aria-expanded="true">';
                        row += '<i class="mdi mdi mdi-dots-horizontal fs-5"></i></a>';
                        row += '<div class="dropdown-menu dropdown-menu-end" data-popper-placement="top-end">';
                        row += '<a href="javascript:void(0);" class="dropdown-item ybutton"';
                        row += '" data-bs-toggle="modal" data-bs-target="#view"><i class="uil-eye me-1"></i>Lihat Dokumen</a>';
                        row += '<a href="javascript:void(0);" class="dropdown-item pbutton" data-bs-toggle="modal" data-bs-target="#update">';
                        row += '<i class="uil-upload me-1"></i>Edit / Upload Ulang</a>';
                        row += '<a href="javascript:void(0);" class="dropdown-item text-danger dbutton"><i class="uil-trash-alt me-1"></i>Hapus</a>';
                        row += '</div>';
                        row += '</td>';
                        setTimeout(
                            function () {
                                if (response.data.status == "create") {
                                    $("#main").append(tr);
                                    $("#" + response.data.uuid).html(row);
                                }
                                if (response.data.status == "update") {
                                    $("#" + response.data.sid).html(row);
                                    $("#" + response.data.sid).prop("id", response.data.uuid);
                                }
                            }, 1500);
                    } else {
                        toastAlert('<b>Error 401</b>: Access denied due to invalid credentials.', 'fail', 10000, false);
                    }
                    buttonEnabled(btn, 1500);
                },
                error: function (error) {
                    if (error.responseJSON.errors) {
                        toastMultipleAlert(error.responseJSON.errors, 'fail', 5000, true, 1000);
                    } else {
                        toastAlert(error.responseJSON.message, 'fail', 10000, true);
                    }
                    buttonEnabled(btn, 1500);
                }
            });
            buttonEnabled(btn, 1500);
        }
    });

    x.on('click', '.pbutton', function (e) {
        e.preventDefault();
        let luuid = $(this).closest('tr').attr('id');
        // let name = $(this).closest('tr').children(".xlabel").text();
        let name = $("#" + luuid + " .xlabel").text();

        document.getElementById("pform").reset();
        $("#update .luuid").val('');

        $("#update .luuid").val(luuid);
        $("#update #pnama").val(name);

        $("#update #upform").removeClass('was-validated');
    });

    $('#update').on('click', '.submit', function (e) {
        e.preventDefault();
        var form = $("#pform");
        var btn = $("#update .submit");
        form.addClass('was-validated');
        if (form[0].checkValidity() === false) {
            event.preventDefault()
            event.stopPropagation()
        } else {
            buttonDisabled(btn);
            var data = new FormData(form[0]);
            $.ajax({
                type: form.attr('method'),
                url: form.attr('action'),
                data: data,
                processData: false,
                contentType: false,
                success: function (response) {
                    if (response.success === true) {
                        toastAlert(response.message, 'success', 2000, false);
                        $('#update').modal('hide');
                        form.removeClass('was-validated');
                        document.getElementById("upform").reset();
                        $("#" + response.data.uuid + " .ybutton").data('file', response.data.file);
                        $("#" + response.data.uuid + " .text-center").html(status_badge('ada'));
                        if (response.data.tolak === 0) {
                            $(".alert").removeClass("text-bg-danger").addClass("text-bg-secondary");
                            $(".alert strong").html("draft");
                        }
                    } else {
                        toastAlert('<b>Error 401</b>: Access denied due to invalid credentials.', 'fail', 10000, false);
                    }
                    buttonEnabled(btn, 1500);
                },
                error: function (error) {
                    if (error.responseJSON.errors) {
                        toastMultipleAlert(error.responseJSON.errors, 'fail', 5000, true, 1000);
                    } else {
                        toastAlert(error.responseJSON.message, 'fail', 10000, true);
                    }
                    buttonEnabled(btn, 1500);
                }
            });
            buttonEnabled(btn, 1500);
        }
    });
    // 
    $('#button').on('click', '.kirim', function (e) {
        e.preventDefault();
        Swal.fire({
            title: 'Anda yakin?',
            text: "Pengajuan akan dikirim dan tidak bisa diubah",
            icon: 'warning',
            iconColor: '#39afd1',
            showCancelButton: true,
            confirmButtonColor: '#39afd1',
            cancelButtonColor: '#dadee2',
            confirmButtonText: 'Ya, Kirim!!',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.value) {
                var form = $("#kirim-form");
                var data = form.serialize();
                console.log(data);
                $.ajax({
                    type: form.attr('method'),
                    url: form.attr('action'),
                    data: data,
                    success: function (response) {
                        if (response.success === true) {
                            toastAlert(response.message, 'success', 2000, false);
                            setTimeout(
                                function () {
                                    let url = "/desa/pengajuan/";
                                    window.location.href = url;
                                }, 1500);
                        } else {
                            toastAlert('<b>Error 401</b>: Access denied due to invalid credentials.', 'fail', 10000, false);
                        }
                    },
                    error: function (error) {
                        if (error.responseJSON.errors) {
                            toastMultipleAlert(error.responseJSON.errors, 'fail', 5000, true, 1000);
                        } else {
                            toastAlert(error.responseJSON.message, 'fail', 10000, true);
                        }
                    }
                });
            }
        });
    });

    // 
    $('#button').on('click', '.hapus', function (e) {
        e.preventDefault();
        Swal.fire({
            title: 'Anda yakin?',
            text: "Pengajuan akan dihapus.",
            icon: 'warning',
            iconColor: '#fa5c7c',
            showCancelButton: true,
            confirmButtonColor: '#fa5c7c',
            cancelButtonColor: '#dadee2',
            confirmButtonText: 'Ya, Hapus!!',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.value) {
                var form = $("#hapus-form");
                var data = form.serialize();
                console.log(data);
                $.ajax({
                    type: form.attr('method'),
                    url: form.attr('action'),
                    data: data,
                    success: function (response) {
                        if (response.success === true) {
                            toastAlert(response.message, 'success', 2000, false);
                            setTimeout(
                                function () {
                                    let url = "/desa/pengajuan/";
                                    window.location.href = url;
                                }, 1500);
                        } else {
                            toastAlert('<b>Error 401</b>: Access denied due to invalid credentials.', 'fail', 10000, false);
                        }
                    },
                    error: function (error) {
                        if (error.responseJSON.errors) {
                            toastMultipleAlert(error.responseJSON.errors, 'fail', 5000, true, 1000);
                        } else {
                            toastAlert(error.responseJSON.message, 'fail', 10000, true);
                        }
                    }
                });
            }
        });
    });
    // 


    $('#cetak').on('click', function (e) {
        e.preventDefault();
        let uuid = $(this).data('uuid');
        buttonDisabled($('#cetak'), 'Proses...');
        $.ajax({
            url: "/desa/cetak/" + $(this).data('uuid'),
            type: "GET",
            dataType: "json",
            cache: false,
            success: function (response) {
                if (response.success === true) {
                    toastAlert(response.message, 'success', 2000, false);
                    setTimeout(
                        function () {
                            window.location = "/desa/cetak/download/" + uuid + "/" + response.file;
                            // window.open("/desa/cetak/download/" + response.file, '_blank').focus();
                            buttonEnabled($('#cetak'), 1000, '<i class="uil-print me-1"></i> Cetak Surat');
                        }, 1500);
                }
            },
            error: function (error) {
                if (error.responseJSON.errors) {
                    toastMultipleAlert(error.responseJSON.errors, 'fail', 5000, true, 1000);
                } else {
                    toastAlert(error.responseJSON.message, 'fail', 10000, true);
                }
                buttonEnabled($('#cetak'), 1000, '<i class="uil-print me-1"></i> Cetak Surat');
            }
        });
    });
});

