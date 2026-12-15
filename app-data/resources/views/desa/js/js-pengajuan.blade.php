<script>
    $(document).ready(function() {
        "use strict";
        let wrapper_1 = '<a href="#" class="btn btn-sm btn-light dropdown-toggle arrow-none card-drop" data-bs-toggle="dropdown" aria-expanded="true">';
        wrapper_1 += '<i class="mdi mdi-dots-horizontal fs-5"></i></a><div class="dropdown-menu dropdown-menu-end" data-popper-placement="bottom-end">';
        let wrapper_2 = '</div>';
        let btn_upload = '<a href="javascript:void(0);" class="dropdown-item ubutton"><i class="uil-clipboard-notes me-1"></i>Detail/Upload</a>';
        let btn_edit = '<a href="javascript:void(0);" class="dropdown-item ebutton" data-bs-toggle="modal" data-bs-target="#edit"><i class="uil-pen me-1"></i>Edit</a>';
        let btn_detail = '<a href="javascript:void(0);" class="dropdown-item ybutton"  data-bs-toggle="modal" data-bs-target="#view"><i class="uil-eye me-1"></i>Pratinjau</a>';
        let btn_detail_lengkap = '<a href="javascript:void(0);" class="dropdown-item ubutton"><i class="uil-clipboard-notes me-1"></i>Detail Pengajuan</a>';
        let btn_kirim = '<a href="javascript:void(0);" class="dropdown-item sbutton text-primary"><i class="mdi mdi-email-send-outline me-1"></i>Kirim Pengajuan</a>';
        let btn_delete = '<a href="javascript:void(0);" class="dropdown-item text-danger dbutton"><i class="uil-trash-alt me-1"></i>Hapus</a>';
        let btn_download = '<a href="javascript:void(0);" class="dropdown-item download text-primary"><i class="uil-down-arrow me-1"></i>Download Rekomendasi</a>';

        let spp = '';
        if (getUrlParameter('spp') !== null) {
            spp = getUrlParameter('spp');
        }

        var a = $("#datatable-buttons").DataTable({
            initComplete: function() {
                $('div.dataTables_filter input').addClass('clearable');
            },
            @notmobile()
            dom: '<"container-fluid"<"row"<"col ps-0"B><"col pe-0"f>>>rtip',
            @elsenotmobile()
            dom: 'Bfrtip',
            @endnotmobile()
            ajax: "{{ route('pengajuan.show', 'api') }}",
            dataSrc: 'data',
            columnDefs: [{
                    data: 'created_at',
                    render: function(data, type, row) {
                        let d = data.split('T');
                        let t = d[0].split('-');
                        if (type === 'display' || type === 'filter') {
                            return parseInt(t[2]) + ' ' + numToMonth(t[1]) + ' ' + t[0];
                        }
                        return data;
                    },
                    targets: 0
                },
                {
                    data: 'judul',
                    @desktop()
                    render: function(data, type, row) {
                        return singkat(row.judul, 45);
                    },
                    className: 'text-wrap',
                    @enddesktop()
                    targets: 1
                },
                {
                    data: 'sumberdana',
                    render: function(data, type, row) {
                        return sumberdana(row.sumberdana);
                    },
                    targets: 2
                },
                {
                    data: 'nomor',
                    targets: 3
                },
                {
                    data: 'nilai',
                    render: function(data, type, row) {
                        return parseInt(data).toLocaleString("id");
                    },
                    targets: 4
                },
                {
                    data: 'bidang',
                    render: function(data, type, row) {
                        return data.nama;
                    },
                    targets: 5
                },
                {
                    data: "lampiran_count",
                    render: function(data, type, row) {
                        let text = row.lampiran_count;
                        text += ' berkas';
                        return text;
                    },
                    targets: 6
                },
                {
                    data: 'status',
                    render: function(data, type, row) {
                        let badge = '';

                        badge += status_badge(data, '');


                        if ((row.status == 'disetujui' || row.status == 'selesai' || row.status == 'diperiksa') && row.catatan !== null) {
                            badge +=
                                '<br><span class="badge badge-outline-danger me-1" style="padding:5px 5px 4px 5px;">ADA CATATAN</span>';
                        }

                        if (row.lampiran_count > 0 && row.status == 'draft' && row.tolak == 0) {
                            badge += '<br>' + status_badge("BISA DIKIRIM", '');
                        }


                        return badge;
                    },
                    targets: 7
                },
                {
                    data: "status",
                    render: function(data, type, row) {
                        let btn = wrapper_1 + btn_detail;
                        if (row.status == 'draft' || row.status == 'revisi') {
                            btn += btn_upload + btn_edit
                        }
                        if (row.lampiran_count > 0 && row.status == 'draft' && row.tolak == 0) {
                            btn += btn_kirim;
                        }
                        if (row.status == 'draft' || row.status == 'revisi') {
                            btn += btn_delete
                        }
                        if (row.status == 'selesai' && row.file != null && row.file != '') {
                            btn += btn_download
                        }
                        if (row.status != 'draft') {
                            btn += btn_detail_lengkap;
                        }
                        btn += wrapper_2
                        return btn;
                    },
                    // defaultContent: wrapper_1 + ,
                    orderable: false,
                    // className: 'btn-aksi',
                    targets: 8
                }
            ],
            lengthChange: !1,
            order: [
                [0, "desc"]
            ],
            buttons: [{
                extend: 'colvis',
                @desktop()
                text: 'Kolom',
                className: 'btn-rounded-e',
                @enddesktop()
                @mobile()
                text: '<i class="mdi mdi-table-eye"></i>',
                className: 'mb-1',
                @endmobile()
            }, {
                @desktop()
                text: '<i class="mdi mdi-plus-circle me-1"></i> Tambah Pengajuan',
                className: 'add-bt ms-2 btn-rounded btn-success',
                @enddesktop()
                @mobile()
                // text: '<i class="mdi mdi-plus-circle"></i>',
                text: '<i class="mdi mdi-plus-circle me-1"></i> Tambah Pengajuan',
                className: 'mb-1 add-bt btn-success',
                @endmobile()
                action: function(e, dt, node, config) {
                    window.open("{{ route('pengajuan.create') }}",
                        "_self");
                }
            }, ],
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
            "oSearch": {
                "sSearch": spp
            },
            deferRender: true,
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

            let lampir = "";
            $.each(data.lampiran, function(index, value) {
                lampir += '<div class="row mb-1 mt-2 ms-0 me-0 border-0 @mobile() border-bottom pb-1 @endmobile()"><div class="col-md-3"> </div>';
                lampir += '<div class="col-md-8 @desktop() border-0 border-bottom pb-1 @enddesktop()">' + value.nama;
                if (value.catatan != "" && value.catatan != null) {
                    lampir += '<br><span class="text-danger fs-6">Catatan: ' + value.catatan + '</span>';
                }
                lampir += '</div>';
                lampir += '<div class="col-md-1 text-end @desktop() border-0 border-bottom pb-1 @enddesktop()">';

                lampir += status_badge(value.status) + '</span></div></div>';
            });

            $("#view .form").html('');
            let $footer = '<button type="button" class="btn btn-outline-light me-2" data-bs-dismiss="modal">Tutup</button>';
            if (data.lampiran_count > 0 && data.status == "draft" && data.tolak == 0) {
                badge += ' ' + status_badge("bisa dikirim");
                // $footer += '<button type="submit" class="btn btn-info send-btn" data-uuid="">KIRIM PENGAJUAN</button>';
            }

            let alertbody = '';
            switch (data.status) {
                case 'selesai':
                    $("#alert .alert-title").html("Pengajuan Rekomendasi Selesai");
                    alertbody += 'Surat rekomendasi dapat diambil di kantor kecamatan.';
                    if (data.file != null && data.file != '') {
                        alertbody += '<br>Surat rekomendasi juga dapat didownload pada tombol ';
                        alertbody += '<span class="text-info"><i class="uil-down-arrow me-1"></i>Download Rekomendasi</span>.';
                    }
                    alertbody += '<br>Hubungi petugas kecamatan untuk info lebih lengkap.';
                    $("#alert .alert-body").html(alertbody);
                    $("#alert").removeClass('d-none').addClass('alert-info');
                    break;
                case 'revisi':
                    $("#alert .alert-title").html("Pengajuan Rekomendasi Harus Diperbaiki");
                    alertbody += 'Perbiki dan kirim ulang pengajuan rekomendasi.';
                    $("#alert .alert-body").html(alertbody);
                    $("#alert").removeClass('d-none').addClass('alert-info');
                    break;
                case 'ditolak':
                    $("#alert .alert-title").html("Pengajuan Rekomendasi Ditolak");
                    // alertbody += 'Perbiki dan kirim ulang pengajuan rekomendasi.';
                    // $("#alert .alert-body").html(alertbody);
                    $("#alert").removeClass('d-none').addClass('alert-danger');
                    break;
                default:
                    // code block
            }

            if (data.catatan != null) {
                $("#catatan").removeClass('d-none');
                $("#catatan .alert-body").html(data.catatan);
            }

            $("#view .form").html($footer);
            $("#view .status").html(badge);
            // $("#view .catat").html(catat);
            $("#view .tanggal").html(tanggal);
            $("#view .nama").html(data.judul);
            $("#view .nomor").html(data.nomor);
            $("#view .sumberdana").html(dana);
            $("#view .bidang").html(data.bidang.nama);
            $("#view .nilai").html('Rp. ' + parseInt(data.nilai).toLocaleString("id"));
            $("#view .terbilang").html(data.dlmhuruf);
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
            let url = "/desa/pengajuan/" + id + "/edit";
            window.location.href = url;
        });

        a.on('click', '.ubutton', function(e) {
            let id = null;
            if ($(this).closest('tr').hasClass('child')) {
                id = $(this).closest('tr').prev().attr('id');
            } else {
                id = $(this).closest('tr').attr('id');
            }
            let url = "/desa/lampiran/" + id;
            window.location.href = url;
        });

        $('.button-toggle-menu').click(function() {
            setTimeout(function() {
                a.columns.adjust().draw();
            }, 500);
        });

        a.on('click', '.download', function(e) {
            let id = null;
            if ($(this).closest('tr').hasClass('child')) {
                id = $(this).closest('tr').prev().attr('id');
            } else {
                id = $(this).closest('tr').attr('id');
            }
            $.ajax({
                url: "{{ route('file.rekom.get.download', '') }}/" + id,
                success: function(response) {
                    if (response.success === true) {
                        window.location = "{{ route('file.rekom.download', '') }}/" + id;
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


        // -------------------------------------------------------------------------------------------------------------------

        a.on('click', '.dbutton', function(e) {
            e.preventDefault();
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

            $('.delete').val(data['uuid']);

            Swal.fire({
                title: 'Anda yakin?',
                text: "Data pengajuan dan lampiran akan dihapus.",
                icon: 'warning',
                iconColor: '#fa5c7c',
                showCancelButton: true,
                confirmButtonColor: '#39afd1',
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

        a.on('click', '.sbutton', function(e) {
            e.preventDefault();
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

            $('#send-form .uuid').val(data.uuid);

            Swal.fire({
                title: 'Anda yakin?',
                text: "Data pengajuan akan dikirim dan tidak bisa diubah",
                icon: 'warning',
                iconColor: '#fa5c7c',
                showCancelButton: true,
                confirmButtonColor: '#39afd1',
                cancelButtonColor: '#dadee2',
                confirmButtonText: 'Ya, kirim!!',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.value) {
                    var form = $("#send-form");
                    var data = form.serialize();
                    console.log(data);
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

        // $('#view').on('click', '.send-btn', function(e) {
        //     e.preventDefault();
        //     let uuid = $(this).data('uuid');
        //     $('#send-form .uuid').val(uuid);
        //     var form = $("#send-form");

        //     form.addClass('was-validated');
        //     if (form[0].checkValidity() === false) {
        //         event.preventDefault()
        //         event.stopPropagation()
        //     } else {
        //         buttonDisabled(this, true);
        //         var data = form.serialize();
        //         $.ajax({
        //             type: form.attr('method'),
        //             url: form.attr('action'),
        //             data: data,
        //             success: function(response) {
        //                 if (response.success === true) {
        //                     toastAlert(response.message, 'success', 2000, false);
        //                     a.ajax.reload();
        //                     setTimeout(
        //                         function() {
        //                             $('#view').modal('hide');
        //                         }, 1500);
        //                     form.removeClass('was-validated');
        //                 } else {
        //                     toastAlert('<b>Error 401</b>: Access denied due to invalid credentials.', 'fail', 10000, false);
        //                 }
        //                 buttonEnabled(btn, 1500);
        //             },
        //             error: function(error) {
        //                 if (error.responseJSON.errors) {
        //                     toastMultipleAlert(error.responseJSON.errors, 'fail', 5000, true, 1000);
        //                     if (error.responseJSON.errors.email) {
        //                         let email = $('.e-email').val();
        //                         email = "^(?!" + email.replace(".", "\.") + "$).*";
        //                         $(".e-email").attr("pattern", email);
        //                     }
        //                 } else {
        //                     toastAlert(error.responseJSON.message, 'fail', 10000, true);
        //                 }
        //             }
        //         });
        //     }
        //     buttonEnabled(this, 1500);
        // });

        // --------------------------------------------------------------------------------
        $("#view").on('hidden.bs.modal', function() {
            $("#alert").addClass('d-none').removeClass('alert-info').removeClass('alert-warning').removeClass('alert-danger');
            $("#alert .alert-title").html("");
            $("#alert .alert-body").html("");
            $("#catatan").addClass("d-none");
            $("#catatan .alert-body").html("");
        });
        $(".table-responsive").on('click', '.onX', function(e) {
            a.search('').draw();
            a.columns().search('').draw();
            $(".table-responsive #datatable-buttons_filter input").val("");
        });

        if (getUrlParameter('spp') !== null) {
            a.columns([3]).search(spp).draw();
            $('div.dataTables_filter input').addClass('x');
        }

    });
</script>
