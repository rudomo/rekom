<script>
    $(document).ready(function() {
        "use strict";
        let wrapper_1 = '<a href="#" class="btn btn-sm btn-light dropdown-toggle arrow-none card-drop" data-bs-toggle="dropdown" aria-expanded="true">';
        wrapper_1 += '<i class="mdi mdi-dots-horizontal fs-5"></i></a><div class="dropdown-menu dropdown-menu-end" data-popper-placement="bottom-end">';
        let wrapper_2 = '</div>';
        let btn_preview = '<a href="javascript:void(0);" class="dropdown-item ybutton" data-bs-toggle="modal" data-bs-target="#view"><i class="uil-eye me-1"></i>Preview</a>';
        let btn_detail = '<a href="javascript:void(0);" class="dropdown-item ebutton"><i class="uil-pen me-1"></i>Periksa Pengajuan</a>';
        let btn_cetak = '<a href="javascript:void(0);" class="dropdown-item cetak" data-bs-toggle="modal" data-bs-target="#cetak">';
        btn_cetak += '<i class="uil-print me-1"></i>Cetak Rekomendasi</a>';
        let btn_upload = '<a href="javascript:void(0);" class="dropdown-item upload" data-bs-toggle="modal" data-bs-target="#upload">';
        btn_upload += '<i class="ri-upload-2-line me-1"></i>Upload Rekomendasi</a>';
        let btn_selesai = '<a href="javascript:void(0);" class="dropdown-item selesai text-primary"><i class="uil-check-square me-1"></i>Selesai</a>';
        let btn_download = '<a href="javascript:void(0);" class="dropdown-item download"><i class="ri-download-2-line me-1"></i>Download Rekomendasi</a>';
        let spp = '';
        if (getUrlParameter('spp') !== null) {
            spp = getUrlParameter('spp');
        }
        let ajax = "/kecamatan/pengajuan/desa/" + $("#datatable-buttons").attr("data-unit") + "/api";

        var a = $("#datatable-buttons").DataTable({
            @notmobile()
            dom: '<"container-fluid"<"row"<"col ps-0"B><"col pe-0"f>>>rtip',
            @elsenotmobile()
            dom: 'Bfrtip',
            @endnotmobile()
            ajax: ajax,
            dataSrc: 'data',
            columnDefs: [{
                    data: 'created_at',
                    render: function(data, type, row) {
                        let d = data.split('T');
                        let t = d[0].split('-');
                        return t[2] + '-' + t[1] + '-' + t[0];
                    },
                    targets: 0
                },
                {
                    data: 'unit',
                    render: function(data, type, row) {
                        return data.nama;
                    },
                    visible: false,
                    targets: 1
                },
                {
                    data: 'user',
                    render: function(data, type, row) {
                        return data.name;
                    },

                    targets: 2
                },
                {
                    data: 'judul',
                    className: 'text-wrap',
                    targets: 3
                },
                {
                    data: 'nomor',
                    className: 'text-truncate',
                    targets: 4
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
                    targets: 5
                },
                {
                    data: 'bidang',
                    render: function(data, type, row) {
                        return data.nama;
                    },
                    targets: 6
                },
                {
                    data: "lampiran_count",
                    render: function(data, type, row) {
                        let text = row.lampiran_count;
                        text += ' berkas';
                        return text;
                    },
                    targets: 7
                },
                {
                    data: 'sumberdana',
                    render: function(data, type, row) {
                        return sumberdana(row.sumberdana);
                    },
                    targets: 8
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
                        return status_badge(data);
                    },
                    targets: 9
                },
                {
                    data: "status",
                    render: function(data, type, row) {
                        let btn = wrapper_1 + btn_preview;
                        if (row.status != 'draft' && row.status != 'selesai') {
                            btn += btn_detail
                        }
                        if (row.status == 'disetujui') {
                            btn += btn_cetak;
                            btn += btn_upload;
                            if (row.file !== null) {
                                btn += btn_download;
                            }
                            btn += btn_selesai;

                        }
                        if (row.status == 'selesai') {
                            btn += btn_cetak;
                            btn += btn_upload;
                            if (row.file != null) {
                                btn += btn_download;
                            }
                        }
                        btn += wrapper_2
                        return btn;
                    },
                    orderable: false,
                    targets: 10
                }
            ],
            lengthChange: !1,
            // ordering: true,
            order: [
                [0, "desc"]
            ],
            buttons: [{
                    extend: 'colvis',
                    @desktop()
                    text: 'Kolom',
                    @enddesktop()
                    @mobile()
                    text: '<i class="mdi mdi-table-eye"></i>',
                    className: 'mb-1',
                    @endmobile()
                }, {
                    extend: 'collection',
                    text: 'Status',
                    className: 'sbtn-parent',
                    @mobile()
                    className: 'mb-1 sbtn-parent',
                    @endmobile()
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
                    @mobile()
                    text: '<i class="mdi mdi-microsoft-excel"></i>',
                    className: 'mb-1',
                    @endmobile()
                    title: 'Data Pengajuan Rekomendasi',
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9]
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
                lampir += '<div class="row mb-1 mt-2 ms-0 me-0 @mobile() border-0 border-bottom pb-1 @endmobile() "><div class="col-md-3"> </div>';
                lampir += '<div class="col-md-8 @desktop() border-0 border-bottom pb-1 @enddesktop()">' + value.nama;
                if (value.catatan !== "" && value.catatan !== null) {
                    lampir += '<br><span class="text-danger fs-6">Catatan: ' + value.catatan + '</span>';
                }
                lampir += '</div>';
                lampir += '<div class="col-md-1 text-end @desktop() border-0 border-bottom pb-1 @enddesktop()">';

                lampir += status_badge(value.status) + '</span></div></div>';
            });


            $("#view .form").html('');
            let $footer = '<button type="button" class="btn btn-outline-light me-2" data-bs-dismiss="modal">Tutup</button>';

            let hp = data.user.hp;
            hp.indexOf('0') == 0 ? hp = hp.replace('0', '62') : hp;
            let pka = data.user.name + ' <span class="text-muted">/ ' + data.user.jabatan + '</span>';

            let wa = '<a href="https://wa.me/' + hp + '?text=Halo, Bapak/Ibu ' + data.user.name + '" class="link-secondary" target="_blank">';
            wa += '+' + hp + '</a> <span class="small text-muted">(klik untuk membuka whatsapp)</span>';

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
            buttonEnabled($('#tte'), 500);
            buttonEnabled($('#ttd'), 500);
        });
        $("#upload").on('hidden.bs.modal', function() {
            $("#upload-form").removeClass('was-validated');
            buttonEnabled($('#upload .upload-button'), 500);
            $("#upload .upload-button").val("UPLOAD");
            // document.getElementById("upload-form").reset();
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

            let url = "/kecamatan/verifikator";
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
                                    window.location = "/rekomendasi/" + response.file;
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
                        buttonEnabled($('#ttd'), 1500);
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
                a.columns([9]).search('').draw();
            } else {
                a.columns([9]).search($(this).text()).draw();
            }
            // 

            $(".table-responsive .dt-button-background").remove();
            $(".table-responsive .dt-button-collection").remove();
        });

        $(".table-responsive").on('click', '.filter-reset', function(e) {
            a.search('').draw();
            a.columns().search('').draw();
            $(".table-responsive #datatable-buttons_filter input").val("");
        });

        if (getUrlParameter('spp') !== null) {
            a.columns([4]).search(spp).draw();
        }





        $(".table-responsive #datatable-buttons_filter label").addClass("btn-group");
        $(".table-responsive #datatable-buttons_filter .btn-group").append('<button class="btn btn-light border text-secondary filter-reset">reset</button>');
        // --------------------------------------------------------------------------------

        // console.log(getUrlParameter('spp'));

    });
</script>
