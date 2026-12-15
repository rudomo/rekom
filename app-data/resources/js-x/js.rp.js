$(document).ready(function () {
    "use strict";
    // let prev = document.referrer;
    // let arr = prev.split("?spp");
    // let back = arr[0];
    var x = $('#main');

    x.on('click', '.open', function (e) {
        e.preventDefault();
        let uuid = $(this).data('bs-target');
        let url = $(uuid + " .viewer").data('url');
        $(uuid + " .viewer").attr('src', url);
        $(this).removeClass('open');
    });

    x.on('click', '.default', function (e) {
        e.preventDefault();
        let a = $(this);
        let uuid = $(this).closest('td').parent().children(':first-child').data('bs-target').replace('#', '');

        var badge_ada = '<span class="badge badge-outline-secondary" style="padding:5px 5px 4px 5px;">ADA</span>';
        var sttd = $(this).closest('td').prev();
        var form = $("#reset-lampiran");
        $("#reset-lampiran .uuid").val(uuid);
        var data = form.serialize();
        $.ajax({
            type: form.attr('method'),
            url: form.attr('action'),
            data: data,
            success: function (response) {
                if (response.success === true) {
                    a.siblings().removeClass('d-none');
                    a.addClass('d-none');
                    a.closest('td').prev().prev().children('.catat').html('');
                    sttd.html(badge_ada);
                    toastAlert(response.message, 'success', 2000, false);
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
    });

    x.on('click', '.terima', function (e) {
        e.preventDefault();
        let a = $(this);
        let uuid = $(this).closest('td').parent().children(':first-child').data('bs-target').replace('#', '');

        var badge_success = '<span class="badge badge-outline-success" style="padding:5px 5px 4px 5px;">DITERIMA</span>';
        var sttd = $(this).closest('td').prev();
        var form = $("#terima-form");
        $("#terima-form .uuid").val(uuid);

        var data = form.serialize();
        $.ajax({
            type: form.attr('method'),
            url: form.attr('action'),
            data: data,
            success: function (response) {
                if (response.success === true) {
                    a.siblings().removeClass('d-none');
                    a.addClass('d-none');
                    a.closest('td').prev().prev().children('.catat').html('');
                    sttd.html(badge_success);
                    toastAlert(response.message, 'success', 2000, false);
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
    });

    x.on('click', '.tolak', function (e) {
        e.preventDefault();
        let uuid = $(this).closest('td').parent().children(':first-child').data('bs-target').replace('#', '');
        $('#tolak-form .uuid').val(uuid);
    });

    $("#alasan").on('shown.bs.modal', function () {
        $('#value').focus();
    });

    $('#alasan').on('click', '.submit', function (e) {
        e.preventDefault();
        var form = $("#tolak-form");
        var btn = $("#tolak-form .submit");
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
                        let badge = '<span class="badge badge-outline-danger" style="padding:5px 5px 4px 5px;">DITOLAK</span>';
                        $("#btn-" + response.uuid + " .tolak").siblings().removeClass('d-none');
                        $("#btn-" + response.uuid + " .tolak").addClass('d-none');
                        $("#btn-" + response.uuid).parent().prev().html(badge);
                        $("#btn-" + response.uuid).parent().prev().prev().children('.catat').html("<br>Catatan: " + response.catat);
                        toastAlert(response.message, 'success', 2000, false);
                        $('#alasan').modal('hide');
                        form.removeClass('was-validated');
                        document.getElementById("tolak-form").reset();
                    } else {
                        toastAlert('<b>Error 401</b>: Access denied due to invalid credentials.', 'fail', 10000, false);
                    }
                    buttonEnabled(btn, 1500, 'SIMPAN');
                },
                error: function (error) {
                    if (error.responseJSON.errors) {
                        toastMultipleAlert(error.responseJSON.errors, 'fail', 5000, true, 1000);
                    } else {
                        toastAlert(error.responseJSON.message, 'fail', 10000, true);
                    }
                    buttonEnabled(btn, 1500, 'SIMPAN');
                }
            });
            buttonEnabled(btn, 1500, 'SIMPAN');
        }
    });




    $("#tolak").on('shown.bs.modal', function () {
        $('#value2').focus();
    });

    $(".checkbutton").on('click', function (e) {
        var uuid = $("#aksi .uuid").val();
        $.ajax({
            type: 'get',
            url: '/kecamatan/checklist/' + uuid,
            success: function (response) {
                var list = '';
                list += '<input type="hidden" name="uuid" value="' + uuid + '">';
                $.each(response.data, function (i, v) {
                    list += '<label class="form-check form-checkbox-danger form-check-label mb-2">';

                    list += '<input type="hidden" name="data[' + i + '][list]" value="' + v.list + '">';
                    list += '<input type="checkbox" class="form-check-input"';
                    if (v.status == "1") {
                        list += 'checked=""';
                    }
                    list += '>';
                    list += '<input type="hidden" name="data[' + i + '][status]" value="' + v.status + '">';
                    list += v.list;
                    list += '</label>';
                });
                setTimeout(
                    function () {
                        $("#checklist").html(list);
                        $("#ct").val(response.catatan);
                    }, 1000);
            },
            error: function (error) { }
        });
        $('#checkmod').modal('show');
    });

    $(".chk-reset").on('click', function (e) {
        var uuid = $("#aksi .uuid").val();
        $.ajax({
            type: 'get',
            url: '/kecamatan/checklist/' + uuid + '/reset',
            success: function (response) {
                var list = '';
                list += '<input type="hidden" name="uuid" value="' + uuid + '">';
                $.each(response.data, function (i, v) {
                    list += '<label class="form-check form-checkbox-danger form-check-label mb-2">';

                    list += '<input type="hidden" name="data[' + i + '][list]" value="' + v.list + '">';
                    list += '<input type="checkbox" class="form-check-input"';
                    if (v.status == "1") {
                        list += 'checked=""';
                    }
                    list += '>';
                    list += '<input type="hidden" name="data[' + i + '][status]" value="' + v.status + '">';
                    list += v.list;
                    list += '</label>';
                });
                setTimeout(
                    function () {
                        $("#checklist").html(list);
                        $("#ct").val(response.catatan);
                    }, 1000);
            },
            error: function (error) { }
        });
        $('#checkmod').modal('show');
    });


    $("#checklist").on('click', 'input[type="checkbox"]', function (e) {
        if ($(this).is(":checked")) {
            $(this).next().val('1');
        }
        else if ($(this).is(":not(:checked)")) {
            $(this).next().val('0');
        }
    });

    $("#checkmod").on('hidden.bs.modal', function () {
        // alert('close');
        var form = $("#checklist-form");
        var data = new FormData(form[0]);
        $.ajax({
            type: form.attr('method'),
            url: form.attr('action'),
            data: data,
            processData: false,
            contentType: false,
            success: function (response) {
                $('#checkmod input[type="checkbox"]').attr('disabled', 'disabled');
            },
            error: function (error) {
                // alert('not ok')
                if (error.responseJSON.errors) {
                    toastMultipleAlert(error.responseJSON.errors, 'fail', 5000, true, 1000);
                } else {
                    toastAlert(error.responseJSON.message, 'fail', 10000, true);
                }
                // buttonEnabled(btn, 1500);
            }
        });
    });








































    $("#btn-group").on('click', ".reset", function (e) {
        // e.preventDefault();

        Swal.fire({
            title: 'Anda yakin?',
            html: "Status pengajuan rekomendasi akan direset.",
            icon: 'warning',
            iconColor: '#fa5c7c',
            showCancelButton: true,
            confirmButtonColor: '#39afd1',
            cancelButtonColor: '#dadee2',
            confirmButtonText: 'Ya, reset!!',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.value) {
                var form = $("#reset-form");
                var data = form.serialize();
                $.ajax({
                    type: form.attr('method'),
                    url: form.attr('action'),
                    data: data,
                    success: function (response) {
                        if (response.success === true) {
                            toastAlert(response.message, 'success', 2000, false);
                            $('.alert').attr('class', 'alert alert-success text-bg-warning');
                            $('.alert strong').html('DIPERIKSA');
                            $('#group-aksi').removeClass('d-none');
                            $('#group-aksi .upload').addClass('d-none');
                            $('#group-aksi .download').addClass('d-none');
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

    $("#btn-group").on('click', ".selesai", function (e) {
        // alert();
        Swal.fire({
            title: 'Anda yakin?',
            html: "Status pengajuan menjadi selesai, status tidak dapat diubah lagi.",
            icon: 'warning',
            iconColor: '#fa5c7c',
            showCancelButton: true,
            confirmButtonColor: '#39afd1',
            cancelButtonColor: '#dadee2',
            confirmButtonText: 'Ya, lanjutkan!!',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.value) {
                var form = $("#fin-form");
                var data = form.serialize();
                $.ajax({
                    type: form.attr('method'),
                    url: form.attr('action'),
                    data: data,
                    success: function (response) {
                        if (response.success === true) {
                            toastAlert(response.message, 'success', 2000, false);
                            $('.alert').attr('class', 'alert alert-info text-bg-primary');
                            $('#group-aksi').removeClass('d-none');
                            $('#group-status').addClass('d-none');
                            $('#group-checklist .checkbutton').addClass('d-none');
                            $('.alert strong').html(response.status);
                            $('.alert .catatan').html('<br>Catatan: ' + $('#aksi #value2').val());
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

        // Swal.fire({
        //     title: 'Anda yakin?',
        //     html: file_alert + "Status pengajuan menjadi selesai, status tidak dapat diubah lagi.",
        //     icon: 'warning',
        //     iconColor: '#fa5c7c',
        //     showCancelButton: true,
        //     confirmButtonColor: '#39afd1',
        //     cancelButtonColor: '#dadee2',
        //     confirmButtonText: 'Ya, lanjutkan!!',
        //     cancelButtonText: 'Batal',
        //     reverseButtons: true
        // }).then((result) => {
        //     if (result.value) {
        //         var form = $("#fin-form");
        //         var data = form.serialize();
        //         $.ajax({
        //             type: form.attr('method'),
        //             url: form.attr('action'),
        //             data: data,
        //             success: function (response) {
        //                 if (response.success === true) {
        //                     toastAlert(response.message, 'success', 2000, false);
        //                     a.ajax.reload();
        //                 } else {
        //                     toastAlert('<b>Error 401</b>: Access denied due to invalid credentials.', 'fail', 10000, false);
        //                 }
        //             },
        //             error: function (error) {
        //                 if (error.responseJSON.errors) {
        //                     toastMultipleAlert(error.responseJSON.errors, 'fail', 5000, true, 1000);
        //                 } else {
        //                     toastAlert(error.responseJSON.message, 'fail', 10000, true);
        //                 }
        //             }
        //         });
        //     }
        // });
    });







    $('#aksi').on('click', '.submit', function (e) {
        // botol
        e.preventDefault();
        var form = $("#denied");
        var btn = $("#denied .submit");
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
                        $('#aksi').modal('hide');
                        form.removeClass('was-validated');
                        $('#aksi').modal('hide');
                        buttonEnabled(btn, 1500);
                        setTimeout(
                            function () {
                                switch (response.status) {
                                    case 'diperiksa':
                                        $('.alert').attr('class', 'alert alert-danger text-bg-warning');

                                        $('#group-aksi').removeClass('d-none');
                                        $('#group-aksi .upload').addClass('d-none');
                                        $('#group-aksi .download').addClass('d-none');
                                        break;
                                    case 'ditolak':
                                        $('.alert').attr('class', 'alert alert-danger text-bg-danger');

                                        $('#group-aksi').addClass('d-none');
                                        $('#group-aksi .upload').addClass('d-none');
                                        $('#group-aksi .download').addClass('d-none');
                                        break;
                                    case 'disetujui':
                                        $('.alert').attr('class', 'alert alert-danger text-bg-info');

                                        $('#group-aksi').removeClass('d-none');
                                        $('#group-aksi .upload').removeClass('d-none');
                                        // $('#group-aksi .download').removeClass('d-none');
                                        break;
                                    case 'revisi':
                                        $('.alert').attr('class', 'alert alert-danger text-bg-danger');

                                        $('#group-aksi').addClass('d-none');
                                        $('#group-aksi .upload').addClass('d-none');
                                        $('#group-aksi .download').addClass('d-none');
                                    default:
                                }
                                $('.alert strong').html(response.status);
                                $('.alert .catatan').html('<br>Catatan: ' + $('#aksi #value2').val());
                            }, 2000);
                    } else {
                        toastAlert('<b>Error 401</b>: Access denied due to invalid credentials.', 'fail', 10000, false);
                        buttonEnabled(btn, 1500, 'SIMPAN');
                    }
                    // buttonEnabled(btn, 1500);
                },
                error: function (error) {
                    if (error.responseJSON.errors) {
                        toastMultipleAlert(error.responseJSON.errors, 'fail', 5000, true, 1000);
                    } else {
                        toastAlert(error.responseJSON.message, 'fail', 10000, true);
                    }
                    buttonEnabled(btn, 1500, 'SIMPAN');
                }
            });
            // buttonEnabled(btn, 1500);
        }
    });

    $('input[type=radio][name=status]').on('change', function () {
        switch ($(this).val()) {
            case 'setuju':
                $("#value2").removeAttr("required");
                $("#value2").val('');
                break;
            case 'tolak':
                $("#value2").attr("required", "required");
            case 'perbaikan':
                $("#value2").attr("required", "required");
                break;
        }
    });

    $("#alasan").on('hidden.bs.modal', function () {
        buttonEnabled($('#tolak-form .submit'), 500, 'SIMPAN');
    });
    $("#aksi").on('hidden.bs.modal', function () {
        buttonEnabled($('#aksi .submit'), 500, 'SIMPAN');
    });












    $("#group-checklist").on('click', '.cek', function (e) {
        var ddid = $("#dd").data("dd-id");
        // $("#cek-form .uuid").val(id);
        let url = "/kecamatan/verifikator/";
        let ajax = url + ddid;
        $.ajax({
            url: ajax,
            success: function (response) {
                if (response.success === true) {
                    if (response.data !== null) {
                        $.each(response.data.data, function (key, value) {
                            if (key === 2) {
                                $("#cek #3rd2").removeClass('d-none').html($("#3rdver2").html());
                                $("#cek .add-ver").html('<i class="uil-minus"></i> Verifikator').addClass('sub-ver').removeClass('add-ver');
                            }
                            $("#nama2-" + key).val(value.nama);
                            $("#jabatan2-" + key).val(value.jabatan);
                            $("#nip2-" + key).val(value.nip);
                        });
                    }
                }
            }
        });
    });


    $("#cek").on('click', '#check-download', function (e) {
        e.preventDefault();
        var form = $("#cek-form");
        var btnold = $('#check-download').html();
        form.addClass('was-validated');
        if (form[0].checkValidity() === false) {
            event.preventDefault()
            event.stopPropagation()
        } else {
            buttonDisabled($('#check-download'), "PROSES");

            $.ajax({
                type: form.attr('method'),
                url: form.attr('action'),
                data: form.serialize(),
                success: function (response) {
                    if (response.success === true) {
                        toastAlert("Dokumen berhasil dibuat.", 'success', 2000, false);
                        $('#cek').modal('hide');
                        setTimeout(
                            function () {
                                window.location = "/checklist/" + response.file;
                            }, 1500);
                    }
                    buttonEnabled($('#check-download'), 2000, btnold);
                },
                error: function (error) {
                    if (error.responseJSON.errors) {
                        toastMultipleAlert(error.responseJSON.errors, 'fail', 5000, true, 1000);
                    } else {
                        toastAlert(error.responseJSON.message, 'fail', 10000, true);
                    }
                    buttonEnabled($('#check-download'), 1500, btnold);
                }
            });
        }
    });

    $("#checklist-print").on('click', function (e) {
        e.preventDefault();
        var form = $("#cek-form");
        var btnold = $('#checklist-print').html();
        form.addClass('was-validated');
        if (form[0].checkValidity() === false) {
            event.preventDefault()
            event.stopPropagation()
        } else {
            buttonDisabled($('#checklist-print'), "PROSES");
            $.ajax({
                type: form.attr('method'),
                url: form.attr('action'),
                data: form.serialize(),
                success: function (response) {
                    if (response.success === true) {
                        toastAlert("Dokumen berhasil dibuat.", 'success', 2000, false);
                        $('#cek').modal('hide');
                        let path_to_google = 'https://docs.google.com/viewerng/viewer?url=';
                        let fileurl = path_to_google + window.location.origin + "/checklist/" + response.file;
                        setTimeout(
                            function () {
                                window.open(fileurl, '_blank').focus();
                            }, 1500);
                    }
                    buttonEnabled($('#checklist-print'), 2000, btnold);
                },
                error: function (error) {
                    if (error.responseJSON.errors) {
                        toastMultipleAlert(error.responseJSON.errors, 'fail', 5000, true, 1000);
                    } else {
                        toastAlert(error.responseJSON.message, 'fail', 10000, true);
                    }
                    buttonEnabled($('#checklist-print'), 1500, btnold);
                }
            });
        }
    });












    $("#group-aksi").on('click', '.cetak', function (e) {
        var ddid = $("#dd").data("dd-id");
        let url = "/kecamatan/verifikator/";
        let ajax = url + ddid;
        $.ajax({
            url: ajax,
            success: function (response) {
                if (response.success === true) {
                    if (response.data !== null) {
                        $.each(response.data.data, function (key, value) {
                            $("#nama-" + key).val(value.nama);
                            $("#jabatan-" + key).val(value.jabatan);
                            $("#nip-" + key).val(value.nip);
                        });
                    }
                }
            }
        });
    });

    //srikandi
    $("#tte").on('click', function (e) {
        e.preventDefault();
        let url = "/kecamatan/cetak/tte/" + $("#tte-form .uuid").val();
        $('#tte').attr("disabled", true);
        $('#tte').html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>  PROSES');

        $.ajax({
            url: url,
            type: "GET",
            success: function (response) {
                if (response.success === true) {
                    setTimeout(
                        function () {
                            $('#cetak').modal('hide');
                            window.location = "/rekomendasi/" + response.file;
                        }, 1500);
                    buttonEnabled($('#tte'), 1500, '<i class="uil-down-arrow"></i> Download');

                }
            },
            error: function (error) {
                if (error.responseJSON.errors) {
                    toastMultipleAlert(error.responseJSON.errors, 'fail', 5000, true, 1000);
                } else {
                    toastAlert(error.responseJSON.message, 'fail', 10000, true);
                }
                buttonEnabled($('#tte'), 1500, '<i class="uil-down-arrow"></i> Download');
            }
        });
    });

    //Tanda Tangan Basah
    $("#ttd").on('click', function (e) {
        e.preventDefault();
        var form = $("#cetak-form");
        form.addClass('was-validated');
        if (form[0].checkValidity() === false) {
            event.preventDefault()
            event.stopPropagation()
        } else {
            $('#ttd').attr("disabled", true);
            $('#ttd').html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>  PROSES');
            $.ajax({
                type: form.attr('method'),
                url: form.attr('action'),
                data: form.serialize(),
                success: function (response) {
                    if (response.success === true) {
                        toastAlert("Dokumen berhasil dibuat.", 'success', 2000, false);
                        $('#cetak').modal('hide');
                        let fileurl = window.location.origin + "/rekomendasi/" + response.file;
                        setTimeout(
                            function () {

                                window.location = fileurl;
                                // window.open("/rekomendasi/" + response.file, '_blank').focus();
                            }, 1500);
                        buttonEnabled($('#ttd'), 1500, '<i class="uil-down-arrow"></i> Download');
                    }
                },
                error: function (error) {
                    if (error.responseJSON.errors) {
                        toastMultipleAlert(error.responseJSON.errors, 'fail', 5000, true, 1000);
                    } else {
                        toastAlert(error.responseJSON.message, 'fail', 10000, true);
                    }
                    buttonEnabled($('#ttd'), 1500, '<i class="uil-down-arrow"></i> Download');
                }
            });
        }
    });
    //Tanda Tangan Basah
    $("#ttd-print").on('click', function (e) {
        e.preventDefault();
        var form = $("#cetak-form");
        form.addClass('was-validated');
        if (form[0].checkValidity() === false) {
            e.preventDefault()
            e.stopPropagation()
        } else {
            $('#ttd-print').attr("disabled", true);
            $('#ttd-print').html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>  PROSES');
            $.ajax({
                type: form.attr('method'),
                url: form.attr('action'),
                data: form.serialize(),
                success: function (response) {
                    if (response.success === true) {
                        toastAlert("Dokumen berhasil dibuat.", 'success', 2000, false);
                        $('#cetak').modal('hide');
                        let path_to_google = 'https://docs.google.com/viewerng/viewer?url=';
                        let fileurl = path_to_google + window.location.origin + "/rekomendasi/" + response.file;
                        setTimeout(
                            function () {
                                window.open(fileurl, '_blank').focus();
                            }, 1500);
                        buttonEnabled($('#ttd-print'), 1500, '<i class="uil-print"></i> Print');
                    }
                },
                error: function (error) {
                    if (error.responseJSON.errors) {
                        toastMultipleAlert(error.responseJSON.errors, 'fail', 5000, true, 1000);
                    } else {
                        toastAlert(error.responseJSON.message, 'fail', 10000, true);
                    }
                    buttonEnabled($('#ttd-print'), 1500, '<i class="uil-print"></i> Print');
                }
            });
        }
    });


    // --------------------------------------------------------------------UPLOAD
    $("#upload").on('hidden.bs.modal', function () {
        $("#upload-form").removeClass('was-validated');
        buttonEnabled($('#upload .upload-button'), 500, '<i class="uil uil-upload"></i> Upload');
    });

    $('#upload-form').on('click', '.upload-button', function (e) {
        e.preventDefault();
        var form = $("#upload-form");
        form.addClass('was-validated');
        if (form[0].checkValidity() === false) {
            e.preventDefault()
            e.stopPropagation()
        } else {
            buttonDisabled("#upload-form .upload-button");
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
                        document.getElementById("upload-form").reset();
                        $('#group-aksi .download').removeClass('d-none');
                    } else {
                        toastAlert('<b>Error 401</b>: Access denied due to invalid credentials.', 'fail', 10000, false);
                    }
                    buttonEnabled($('#upload .upload-button'), 1500, '<i class="uil uil-upload"></i> Upload');
                },
                error: function (error) {
                    if (error.responseJSON.errors) {
                        toastMultipleAlert(error.responseJSON.errors, 'fail', 5000, true, 1000);
                    } else {
                        toastAlert(error.responseJSON.message, 'fail', 10000, true);
                    }
                    buttonEnabled("#upload-form .upload-button", 1500, '<i class="uil uil-upload"></i> Upload');
                }
            });
        }
    });

    $('#group-aksi').on('click', '.download', function (e) {
        let id = $("#upload-form .uuid").val();
        $.ajax({
            url: "/download/get/" + id,
            success: function (response) {
                if (response.success === true) {
                    window.location = "/download/rekomendasi/" + id;
                    // alert();
                } else {
                    toastAlert(response.message, 'fail', 5000, true);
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
    });
});
