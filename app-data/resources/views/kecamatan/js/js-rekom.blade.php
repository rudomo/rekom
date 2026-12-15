<script>
    $(document).ready(function() {
        // -----------------------------------
        "use strict";
        let wrapper_1 = '<a href="#" class="btn btn-sm btn-light dropdown-toggle arrow-none card-drop" data-bs-toggle="dropdown" aria-expanded="true">';
        wrapper_1 += '<i class="mdi mdi-dots-horizontal fs-5"></i></a><div class="dropdown-menu dropdown-menu-end" data-popper-placement="bottom-end">';
        let wrapper_2 = '</div>';
        let btn_preview = '<a href="javascript:void(0);" class="dropdown-item ybutton" data-bs-toggle="modal" data-bs-target="#view"><i class="uil-eye me-1"></i>Preview</a>';
        let btn_detail = '<a href="javascript:void(0);" class="dropdown-item ebutton"><i class="uil-pen me-1"></i>Periksa Pengajuan</a>';
        let btn_cetak = '<a href="javascript:void(0);" class="dropdown-item cetak" data-bs-toggle="modal" data-bs-target="#cetak">';
        btn_cetak += '<i class="uil-print me-1"></i>Cetak Rekomendasi</a>';
        let btn_cek = '<a href="javascript:void(0);" class="dropdown-item cek" data-bs-toggle="modal" data-bs-target="#cek">';
        btn_cek += '<i class="uil-print me-1"></i>Cetak Checklist</a>';
        let btn_upload = '<a href="javascript:void(0);" class="dropdown-item upload" data-bs-toggle="modal" data-bs-target="#upload">';
        btn_upload += '<i class="ri-upload-2-line me-1"></i>Upload Rekomendasi</a>';
        let btn_selesai = '<a href="javascript:void(0);" class="dropdown-item selesai text-primary"><i class="uil-check-square me-1"></i>Selesai</a>';
        let btn_download = '<a href="javascript:void(0);" class="dropdown-item download"><i class="ri-download-2-line me-1"></i>Download Rekomendasi</a>';
        let spp = '';
        if (getUrlParameter('spp') !== null) {
            spp = getUrlParameter('spp');
        }
        var a = $("#datatable-buttons").DataTable({
            initComplete: function() {
                $('div.dataTables_filter input').addClass('clearable');
            },
            dom: '<"container-fluid"<"row"<"col ps-0"B><"col pe-0"f>>>rtip',
            // pageLength: 5,
            ajax: "/kecamatan/pengajuan/api",
            dataSrc: 'data',
            columnDefs: [{
                    data: 'id',
                    targets: 0
                },
                {
                    data: 'created_at',
                    render: function(data, type, row) {
                        let d = data.split('T');
                        let t = d[0].split('-');
                        if (type === 'display' || type === 'filter') {
                            return parseInt(t[2]) + ' ' + numToMonth(t[1]) + ' ' + t[0];
                        }
                        return data;
                    },
                    targets: 1
                },
                {
                    data: 'user',
                    render: function(data, type, row) {
                        let photo = '/images/avatar-1.png';
                        if (data.photo !== null) {
                            photo = '/images/avatars/' + data.photo;
                        }
                        return '<a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#user" class="text-secondary"><img alt="user" class="me-1 rounded-circle" src="' +
                            photo + '">' + data.name + '</a>';
                    },
                    className: "table-user",
                    targets: 2
                },
                {
                    data: 'unit',
                    render: function(data, type, row) {
                        return data.nama;
                    },
                    targets: 3
                },

                {
                    data: 'judul',
                    className: 'text-wrap',
                    targets: 4
                },
                {
                    data: 'nomor',
                    className: 'text-truncate',
                    targets: 5
                },
                {
                    data: 'nilai',
                    render: function(data, type, row) {
                        if (type === 'display' || type === 'filter') {
                            return "Rp. " + parseInt(data).toLocaleString("id");
                        } else {
                            return data;
                        }
                    },
                    targets: 6
                },
                {
                    data: 'bidang',
                    render: function(data, type, row) {
                        return data.nama;
                    },
                    targets: 7
                },
                {
                    data: "lampiran_count",
                    render: function(data, type, row) {
                        let text = row.lampiran_count;
                        text += ' berkas';
                        return text;
                    },
                    targets: 8
                },
                {
                    data: 'sumberdana',
                    render: function(data, type, row) {
                        return sumberdana(row.sumberdana);
                    },
                    targets: 9
                },
                {
                    data: 'status',
                    render: function(data, type, row) {
                        if (data === "dikirim") {
                            if (row.perbaikan !== 0 || row.catatan !== null) {
                                return status_badge("baru") + "<br>" + status_badge("perbaikan");
                            }
                            return status_badge("baru");
                        }
                        if (row.catatan !== null) {
                            return status_badge(data) +
                                '<span class="badge badge-outline-danger ms-1" style="padding:5px 5px 4px 5px;"><i class="uil-comment-alt-exclamation"></i></span>';
                        }
                        return status_badge(data);
                    },
                    targets: 10
                },
                {
                    data: "status",
                    render: function(data, type, row) {
                        let btn = wrapper_1 + btn_preview;
                        if (row.status != 'draft' && row.status != 'selesai') {
                            btn += btn_detail
                        }

                        if (row.status == 'disetujui' || row.status == 'selesai') {
                            btn += '<hr class="my-1">';
                            btn += btn_cek;
                            btn += btn_cetak;
                            btn += '<hr class="my-1">';
                            btn += btn_upload;
                            if (row.file !== null) {
                                btn += btn_download;
                            }
                        }
                        if (row.status == 'disetujui') {
                            btn += '<hr class="my-1">';
                            btn += btn_selesai;
                        }

                        btn += wrapper_2
                        return btn;
                    },
                    orderable: false,
                    targets: 11
                }
            ],
            lengthChange: !1,
            // ordering: true,
            order: [
                [0, "desc"]
            ],
            buttons: [{
                    extend: 'colvis',
                    text: 'Kolom',
                },
                {
                    extend: 'collection',
                    text: 'Status',
                    className: 'sbtn-parent',
                    buttons: [{
                            text: 'Semua',
                            className: 'sbtn active'
                        },
                        {
                            text: 'Baru',
                            className: 'sbtn'
                        },
                        {
                            text: 'Diperiksa',
                            className: 'sbtn'
                        },
                        {
                            text: 'Disetujui',
                            className: 'sbtn'
                        },
                        {
                            text: 'Ditolak',
                            className: 'sbtn'
                        },
                        {
                            text: 'Selesai',
                            className: 'sbtn'
                        },
                    ]
                },
                {
                    extend: 'excel',
                    title: 'Data Pengajuan Rekomendasi',
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10]
                    }
                },

            ],
            language: {
                lengthMenu: "Menampilkan _MENU_ pegawai per halaman",
                search: "",
                searchPlaceholder: "Pencarian",
                info: "Menampilkan data ke _START_ sampai _END_ dari _TOTAL_ data",
                infoEmpty: "Data tidak ditemukan",
                infoFiltered: "(dari total _MAX_ data)",
                paginate: {
                    previous: "<i class='mdi mdi-chevron-left'>",
                    next: "<i class='mdi mdi-chevron-right'>"
                }
            },
            drawCallback: function() {
                $(".dataTables_paginate > .pagination").addClass("pagination-rounded");
                $(".dataTables_paginate > .pagination > .active > .page-link ").addClass(
                    "bg-secondary");

            },
            deferRender: true,
            "oSearch": {
                "sSearch": spp
            },

        });

        a.buttons().container().appendTo("#datatable-buttons_wrapper .col-md-6:eq(0)"), $(
            "#alternative-page-datatable").DataTable({
            pagingType: "full_numbers",
            drawCallback: function() {
                $(".dataTables_paginate > .pagination").addClass("pagination-rounded")
            }
        });

        a.on('click', '.ybutton', function(e) {
            let id = null;
            if ($(this).closest('tr').hasClass('child')) {
                id = $(this).closest('tr').prev().attr('id');
            } else {
                id = $(this).closest('tr').attr('id');
            }
            let all_data = a.rows().data();
            let result = $.grep(all_data, function(e) {
                return e.DT_RowId == id;
            });
            let data = result[0];

            let tanggal = tanggal_id(data.created_at);
            let dana = data.sumberdana.nama;
            dana += '<sup> <span class="badge" style="font-size:1em;background-color:' + data.sumberdana.bg + '">';
            dana += data.sumberdana.singkat + '</span> </sup>'

            let badge = status_badge(data.status);
            if (data.status == 'dikirim') {
                badge = status_badge('baru');
                if (data.catatan !== null) {
                    badge += " " + status_badge('perbaikan');
                }
            }


            let lampir = "";
            $.each(data.lampiran, function(index, value) {
                lampir += '<div class="row mb-1 mt-2 ms-0 me-0"><div class="col-md-3"> </div>';
                lampir += '<div class="col-8 border-0 border-bottom pb-1">' + value.nama;
                if (value.catatan !== "" && value.catatan !== null) {
                    lampir += '<br><span class="text-danger fs-6">Catatan: ' + value.catatan + '</span>';
                }
                lampir += '</div>';
                lampir += '<div class="col-1 text-end border-0 border-bottom pb-1">';

                lampir += status_badge(value.status) + '</span></div></div>';
            });


            $("#view .form").html('');
            let $footer = '<button type="button" class="btn btn-outline-light me-2" data-bs-dismiss="modal">Tutup</button>';


            let pka = data.user.name + ' <span class="text-muted">/ ' + data.user.jabatan + '</span>';

            let hp = data.user.hp;
            hp.indexOf('0') == 0 ? hp = hp.replace('0', '62') : hp;
            let wa = '<a href="https://wa.me/' + hp + '?text=Halo, Bapak/Ibu ' + data.user.name + '" class="link-secondary" target="_blank">';
            wa += data.user.hp + '</a>';

            if (data.catatan === null) {
                $("#view .catat").parent().addClass('d-none');
            } else {
                $("#view .catat").html(data.catatan);
            }

            $("#view .form").html($footer);
            $("#view .send-btn").attr('data-uuid', data.uuid);

            $("#view .status").html(badge);

            $("#view .tanggal").html(tanggal);
            $("#view .desa").html(data.unit.nama);
            $("#view .pka").html(pka);
            $("#view .hp").html(wa);
            $("#view .nama").html(data.judul);
            $("#view .nomor").html(data.nomor);
            $("#view .sumberdana").html(dana);
            $("#view .bidang").html(data.bidang.nama);
            $("#view .nilai").html('Rp. ' + parseInt(data.nilai).toLocaleString("id"));
            $("#view .berkas").html(data.lampiran_count + " berkas");
            $("#view #daftar_lampiran").html(lampir);
        });

        a.on('click', '.table-user', function(e) {
            let id = null;
            if ($(this).closest('tr').hasClass('child')) {
                id = $(this).closest('tr').prev().attr('id');
            } else {
                id = $(this).closest('tr').attr('id');
            }
            let all_data = a.rows().data();
            let result = $.grep(all_data, function(e) {
                return e.DT_RowId == id;
            });
            let data = result[0];

            let photo = "/images/avatar-1.png";
            if (data.user.photo !== null) {
                photo = "/images/avatars/" + data.user.photo;
            }
            let hp = data.user.hp;
            hp.indexOf('0') == 0 ? hp = hp.replace('0', '62') : hp;
            let wa = '<a href="https://wa.me/' + hp + '?text=Halo, Bapak/Ibu ' + data.user.name + '" class="link-secondary" target="_blank">';
            wa += data.user.hp + '</a>';

            $("#user .modal-body .img-thumbnail").attr("src", photo);
            $("#user .modal-body div:nth-child(2) .col-9").text(data.user.name);
            $("#user .modal-body div:nth-child(3) .col-9").text(data.user.jabatan);
            $("#user .modal-body div:nth-child(4) .col-9").text(data.unit.nama);
            $("#user .modal-body div:nth-child(5) .col-9").html(wa);
            $("#user .modal-body div:nth-child(6) .col-9").text(data.user.email);
        });

        $("#user").on('click', '.img-thumbnail', function(e) {
            // alert();
            if ($(this).hasClass('img-large')) {
                $(this).removeClass('img-large');
            } else {
                $(this).addClass('img-large');
            }
        });

        $("#user").on('hidden.bs.modal', function() {
            $("#user .img-thumbnail").removeClass('img-large');
        });

        a.on('click', '.ebutton', function(e) {
            let id = null;
            if ($(this).closest('tr').hasClass('child')) {
                id = $(this).closest('tr').prev().attr('id');
            } else {
                id = $(this).closest('tr').attr('id');
            }
            let url = "/kecamatan/pengajuan/" + id + "/edit";
            window.location.href = url;
        });

        a.on('click', '.upload', function(e) {
            let id = null;
            if ($(this).closest('tr').hasClass('child')) {
                id = $(this).closest('tr').prev().attr('id');
            } else {
                id = $(this).closest('tr').attr('id');
            }
            $("#upload-form .uuid").val(id);
        });

        a.on('click', '.download', function(e) {
            let id = null;
            if ($(this).closest('tr').hasClass('child')) {
                id = $(this).closest('tr').prev().attr('id');
            } else {
                id = $(this).closest('tr').attr('id');
            }
            $.ajax({
                url: "/download/get/" + id,
                success: function(response) {
                    if (response.success === true) {
                        window.location = "/download/rekomendasi/" + id;
                        // alert();
                    } else {
                        toastAlert(response.message, 'fail', 5000, true);
                    }
                },
                error: function(error) {
                    if (error.responseJSON.errors) {
                        toastMultipleAlert(error.responseJSON.errors, 'fail', 5000, true, 1000);
                    } else {
                        toastAlert(error.responseJSON.message, 'fail', 10000, true);
                    }
                }
            });
        });


        a.on('click', '.selesai', function(e) {
            let id = null;
            if ($(this).closest('tr').hasClass('child')) {
                id = $(this).closest('tr').prev().attr('id');
            } else {
                id = $(this).closest('tr').attr('id');
            }
            let all_data = a.rows().data();
            let result = $.grep(all_data, function(e) {
                return e.DT_RowId == id;
            });
            let data = result[0];
            let file_alert = "";
            if (data.file === null) {
                file_alert = '<b class="text-danger">PERHATIAN!</b> File rekomendasi belum diupload.<br>';
            }

            $("#fin-form .uuid").val(id);

            Swal.fire({
                title: 'Anda yakin?',
                html: file_alert + "Status pengajuan menjadi selesai, status tidak dapat diubah lagi.",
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
                        success: function(response) {
                            if (response.success === true) {
                                toastAlert(response.message, 'success', 2000, false);
                                a.ajax.reload();
                            } else {
                                toastAlert('<b>Error 401</b>: Access denied due to invalid credentials.', 'fail', 10000, false);
                            }
                        },
                        error: function(error) {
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

        $("#cetak").on('click', '.add-ver', function(e) {
            $("#cetak #3rd").removeClass('d-none').html($("#3rdver").html());
            $("#cetak .add-ver").html('<i class="uil-minus"></i> Verifikator').addClass('sub-ver').removeClass('add-ver');
            $
        });

        $("#cetak").on('click', '.sub-ver', function(e) {
            $("#cetak #3rd").addClass('d-none').html('');
            $("#cetak .sub-ver").html('<i class="uil-plus"></i> Verifikator').addClass('add-ver').removeClass('sub-ver');
            $
        });

        $("#cetak").on('hidden.bs.modal', function() {
            $("#cetak #3rd").addClass('d-none').html('');
            $("#cetak .sub-ver").html('<i class="uil-plus"></i> Verifikator').addClass('add-ver').removeClass('sub-ver');
            $("#cetak-form").removeClass('was-validated');
            $("#cetak input.form-control").val('');
            buttonEnabled($('#tte'), 500, '<i class="uil-down-arrow"></i> Download');
            buttonEnabled($('#ttd'), 500, '<i class="uil-down-arrow"></i> Download');
            buttonEnabled($('#ttd-print'), 500, '<i class="uil-print"></i> Print');
        });

        $("#cek").on('hidden.bs.modal', function() {
            $("#cek #3rd2").addClass('d-none').html('');
            $("#cek .sub-ver").html('<i class="uil-plus"></i> Verifikator').addClass('add-ver').removeClass('sub-ver');
            $("#cek-form").removeClass('was-validated');
            $("#cek input.form-control").val('');
            buttonEnabled($('#checklist'), 500, '<i class="uil-down-arrow"></i> Download');
            buttonEnabled($('#checklist-print'), 500, '<i class="uil-print"></i> Print');
        });

        $("#upload").on('hidden.bs.modal', function() {
            $("#upload-form").removeClass('was-validated');
            buttonEnabled($('#upload .upload-button'), 500);
            $("#upload .upload-button").val("UPLOAD");
            // document.getElementById("upload-form").reset();
        });

        $("#cek").on('click', '.add-ver', function(e) {
            $("#cek #3rd2").removeClass('d-none').html($("#3rdver2").html());
            $("#cek .add-ver").html('<i class="uil-minus"></i> Verifikator').addClass('sub-ver').removeClass('add-ver');
            $
        });

        $("#cek").on('click', '.sub-ver', function(e) {
            $("#cek #3rd2").addClass('d-none').html('');
            $("#cek .sub-ver").html('<i class="uil-plus"></i> Verifikator').addClass('add-ver').removeClass('sub-ver');
            $
        });

        a.on('click', '.cetak', function(e) {
            let id = null;
            if ($(this).closest('tr').hasClass('child')) {
                id = $(this).closest('tr').prev().attr('id');
            } else {
                id = $(this).closest('tr').attr('id');
            }
            let all_data = a.rows().data();
            let result = $.grep(all_data, function(e) {
                return e.DT_RowId == id;
            });
            let data = result[0];

            $("#cetak .uuid").val(id);
            let url = "/kecamatan/verifikator/";
            let ajax = url + data.sumberdana_id;
            $.ajax({
                url: ajax,
                success: function(response) {
                    if (response.success === true) {
                        if (response.data !== null) {
                            $.each(response.data.data, function(key, value) {
                                if (key === 2) {
                                    $("#cetak #3rd").removeClass('d-none').html($("#3rdver").html());
                                    $("#cetak .add-ver").html('<i class="uil-minus"></i> Verifikator').addClass('sub-ver').removeClass('add-ver');
                                }
                                $("#nama-" + key).val(value.nama);
                                $("#jabatan-" + key).val(value.jabatan);
                            });
                        }
                    }
                }
            });
        });

        a.on('click', '.cek', function(e) {
            let id = null;
            if ($(this).closest('tr').hasClass('child')) {
                id = $(this).closest('tr').prev().attr('id');
            } else {
                id = $(this).closest('tr').attr('id');
            }
            let all_data = a.rows().data();
            let result = $.grep(all_data, function(e) {
                return e.DT_RowId == id;
            });
            let data = result[0];

            $("#cek .uuid").val(id);

            let url = "/kecamatan/verifikator/";
            let ajax = url + data.sumberdana_id;
            $.ajax({
                url: ajax,
                success: function(response) {
                    if (response.success === true) {
                        if (response.data !== null) {
                            $.each(response.data.data, function(key, value) {
                                if (key === 2) {
                                    $("#cek #3rd2").removeClass('d-none').html($("#3rdver2").html());
                                    $("#cek .add-ver").html('<i class="uil-minus"></i> Verifikator').addClass('sub-ver').removeClass('add-ver');
                                }
                                $("#nama2-" + key).val(value.nama);
                                $("#jabatan2-" + key).val(value.jabatan);
                            });
                        }
                    }
                }
            });
        });
        //srikandi
        $("#tte").on('click', function(e) {
            e.preventDefault();
            let url = "/kecamatan/cetak/tte/" + $("#tte-form .uuid").val();
            $('#tte').attr("disabled", true);
            $('#tte').html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>  PROSES');

            $.ajax({
                url: url,
                type: "GET",
                success: function(response) {
                    if (response.success === true) {
                        setTimeout(
                            function() {
                                $('#cetak').modal('hide');
                                window.location = "/rekomendasi/" + response.file;
                            }, 1500);
                    }
                },
                error: function(error) {
                    if (error.responseJSON.errors) {
                        toastMultipleAlert(error.responseJSON.errors, 'fail', 5000, true, 1000);
                    } else {
                        toastAlert(error.responseJSON.message, 'fail', 10000, true);
                    }
                    buttonEnabled($('#tte'), 1500);
                }
            });
        });

        //Tanda Tangan Basah
        $("#ttd").on('click', function(e) {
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
                    success: function(response) {
                        if (response.success === true) {
                            setTimeout(
                                function() {
                                    $('#cetak').modal('hide');
                                    let fileurl = window.location.origin + "/rekomendasi/" + response.file;
                                    window.location = fileurl;
                                    // window.open("/rekomendasi/" + response.file, '_blank').focus();
                                }, 1500);
                        }
                    },
                    error: function(error) {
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
        $("#ttd-print").on('click', function(e) {
            e.preventDefault();
            var form = $("#cetak-form");
            form.addClass('was-validated');
            if (form[0].checkValidity() === false) {
                event.preventDefault()
                event.stopPropagation()
            } else {
                $('#ttd-print').attr("disabled", true);
                $('#ttd-print').html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>  PROSES');
                $.ajax({
                    type: form.attr('method'),
                    url: form.attr('action'),
                    data: form.serialize(),
                    success: function(response) {
                        if (response.success === true) {
                            setTimeout(
                                function() {
                                    $('#cetak').modal('hide');
                                    let path_to_google = 'https://docs.google.com/viewerng/viewer?url=';
                                    let fileurl = path_to_google + window.location.origin + "/rekomendasi/" + response.file;
                                    window.open(fileurl, '_blank').focus();
                                }, 1500);
                        }
                    },
                    error: function(error) {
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

        $("#checklist").on('click', function(e) {
            e.preventDefault();
            var form = $("#cek-form");
            form.addClass('was-validated');
            if (form[0].checkValidity() === false) {
                event.preventDefault()
                event.stopPropagation()
            } else {
                $('#checklist').attr("disabled", true);
                $('#checklist').html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>  PROSES');
                $.ajax({
                    type: form.attr('method'),
                    url: form.attr('action'),
                    data: form.serialize(),
                    success: function(response) {
                        if (response.success === true) {
                            setTimeout(
                                function() {
                                    $('#cek').modal('hide');
                                    window.location = "/checklist/" + response.file;
                                }, 1500);
                        }
                        // buttonEnabled($('#ttd'), 2000);
                    },
                    error: function(error) {
                        if (error.responseJSON.errors) {
                            toastMultipleAlert(error.responseJSON.errors, 'fail', 5000, true, 1000);
                        } else {
                            toastAlert(error.responseJSON.message, 'fail', 10000, true);
                        }
                        buttonEnabled($('#checklist'), 1500);
                    }
                });
            }
        });

        $('#upload-form').on('click', '.upload-button', function(e) {
            e.preventDefault();
            var form = $("#upload-form");
            form.addClass('was-validated');
            if (form[0].checkValidity() === false) {
                event.preventDefault()
                event.stopPropagation()
            } else {
                buttonDisabled("#upload-form .upload-button", true);
                var data = new FormData(form[0]);
                $.ajax({
                    type: form.attr('method'),
                    url: form.attr('action'),
                    data: data,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.success === true) {
                            toastAlert(response.message, 'success', 2000, false);
                            a.ajax.reload();

                            $('#upload').modal('hide');
                            form.removeClass('was-validated');
                            document.getElementById("upload-form").reset();

                        } else {
                            toastAlert('<b>Error 401</b>: Access denied due to invalid credentials.', 'fail', 10000, false);
                        }
                        buttonEnabled("#create .create-button", 1500);
                    },
                    error: function(error) {
                        if (error.responseJSON.errors) {
                            toastMultipleAlert(error.responseJSON.errors, 'fail', 5000, true, 1000);
                        } else {
                            toastAlert(error.responseJSON.message, 'fail', 10000, true);
                        }
                        buttonEnabled("#upload-form .upload-button", 1500);
                    }
                });
            }
        });

        $('.button-toggle-menu').click(function() {
            setTimeout(function() {
                a.columns.adjust().draw();
            }, 500);
        });

        $(".table-responsive").on('click', '.sbtn', function(e) {
            $(this).siblings().removeClass('active');
            $(this).addClass('active');
            if ($(this).text() === "Semua") {
                // a.search('').draw();
                a.columns([10]).search('').draw();
            } else {
                a.columns([10]).search($(this).text()).draw();
            }
            // 

            $(".table-responsive .dt-button-background").remove();
            $(".table-responsive .dt-button-collection").remove();
        });

        $(".table-responsive").on('click', '.onX', function(e) {
            a.search('').draw();
            a.columns().search('').draw();
            $(".table-responsive #datatable-buttons_filter input").val("");
        });

        if (getUrlParameter('spp') !== null) {
            a.columns([5]).search(spp).draw();
            $('div.dataTables_filter input').addClass('x');
        }





        // $(".table-responsive #datatable-buttons_filter label").addClass("btn-group");
        // $(".table-responsive #datatable-buttons_filter .btn-group").append('<button class="btn btn-light border text-secondary filter-reset">reset</button>');
        // --------------------------------------------------------------------------------

        // console.log(getUrlParameter('spp'));

    });
</script>
