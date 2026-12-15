<script>
    $(document).ready(function() {
        "use strict";
        // let tombol = '';
        // tombol += '<button type="button" class="btn btn-outline-secondary ybutton" data-bs-toggle="modal" data-bs-target="#eye"> <i class="uil-eye"></i> </button>';
        // tombol += '<button type="button" class="btn btn-outline-secondary lbutton"> <i class="uil-down-arrow"></i> </button>';
        // tombol += '<button type="button" class="btn btn-outline-secondary ebutton" data-bs-toggle="modal" data-bs-target="#edit"> <i class="uil-pen"></i> </button>';
        // tombol += '<button type="button" class="btn btn-outline-secondary dbutton"> <i class="uil-trash-alt"></i> </button>';

        let wrapper_1 = '<a href="#" class="btn btn-sm btn-light dropdown-toggle arrow-none card-drop" data-bs-toggle="dropdown" aria-expanded="true">';
        wrapper_1 += '<i class="mdi mdi-dots-horizontal fs-5"></i></a><div class="dropdown-menu dropdown-menu-end" data-popper-placement="bottom-end">';
        let wrapper_2 = '</div>';

        let btn_detail = '<a href="javascript:void(0);" class="dropdown-item ybutton" data-bs-toggle="modal" data-bs-target="#eye">';
        btn_detail += '<i class="uil-eye me-1"></i>Lihat Template</a>';
        let btn_download = '<a href="javascript:void(0);" class="dropdown-item lbutton"><i class="uil-down-arrow me-1"></i>Download</a>';

        let btn_edit = '<a href="javascript:void(0);" class="dropdown-item ebutton" data-bs-toggle="modal" data-bs-target="#edit"><i class="uil-pen me-1"></i>Edit Data</a>';
        let btn_delete = '<a href="javascript:void(0);" class="dropdown-item dbutton text-danger"><i class="uil-trash-alt me-1"></i>Hapus</a>';



        var a = $("#datatable-buttons").DataTable({
            @notmobile()
            dom: '<"container-fluid"<"row"<"col ps-0"B><"col pe-0"f>>>rtip',
            @elsenotmobile()
            dom: 'Bfrtip',
            @endnotmobile()
            ajax: "{{ route('kecamatan.master.show') }}",
            dataSrc: 'data',
            columnDefs: [{
                    data: 'nama',
                    targets: 0
                },
                {
                    data: 'DT_RowId',
                    render: function(data, type, row) {
                        let btn = wrapper_1;
                        btn += btn_detail;
                        btn += btn_download;
                        btn += btn_edit;
                        btn += btn_delete;
                        btn += wrapper_2;
                        return btn;
                    },
                    orderable: false,
                    targets: 1
                }
            ],
            lengthChange: !1,
            order: [
                [0, "asc"]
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
                },
                {
                    @desktop()
                    text: '<i class="mdi mdi-plus-circle me-1"></i> Tambah',
                    className: 'add-bt ms-2 btn-rounded btn-success',
                    @enddesktop()
                    @mobile()
                    text: '<i class="mdi mdi-plus-circle"></i>',
                    className: 'mb-1 add-bt btn-success',
                    @endmobile()
                },
            ],
            language: {
                lengthMenu: "Menampilkan _MENU_ data per halaman",
                search: "",
                searchPlaceholder: "Pencarian",
                info: "Menampilkan data ke _START_ sampai _END_ dari _TOTAL_ data",
                infoEmpty: "",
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
        });

        a.buttons().container().appendTo("#datatable-buttons_wrapper .col-md-6:eq(0)"), $(
            "#alternative-page-datatable").DataTable({
            pagingType: "full_numbers",
            drawCallback: function() {
                $(".dataTables_paginate > .pagination").addClass("pagination-rounded")
            }
        });
        a.buttons('.add-bt')
            .nodes()
            .attr('data-bs-toggle', 'modal');
        a.buttons('.add-bt')
            .nodes()
            .attr('data-bs-target', '#create');

        a.on('click', '.ebutton', function(e) {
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

            $('.e-id').val(data['DT_RowId']);
            $('.e-name').val(data['nama']);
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
            $("#preview").attr('src', '');
            $("#preview").attr('src', '//docs.google.com/gview?url=' + data['url'] + '&embedded=true');
        });

        a.on('click', '.lbutton', function(e) {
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
            window.location.href = data['url'];
            // $("#preview").attr('src', '//docs.google.com/gview?url=' + data['file'] + '&embedded=true');
        });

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

            $('.d-id').val(data['DT_RowId']);

            Swal.fire({
                title: 'Anda yakin?',
                text: "Master template ini akan dihapus.",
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


        // -------------------------------------------------------------------------------------------------------------------
        $('#edit').on('click', '.update-button', function(e) {
            e.preventDefault();
            var form = $("#update-form");
            form.addClass('was-validated');
            if (form[0].checkValidity() === false) {
                event.preventDefault()
                event.stopPropagation()
            } else {
                buttonDisabled("#edit .update-button", true);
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

                            $('#edit').modal('hide');
                            form.removeClass('was-validated');

                        } else {
                            toastAlert('<b>Error 401</b>: Access denied due to invalid credentials.', 'fail', 10000, false);
                        }
                        buttonEnabled("#edit .update-button", 1500);
                    },
                    error: function(error) {
                        if (error.responseJSON.errors) {
                            toastMultipleAlert(error.responseJSON.errors, 'fail', 5000, true, 1000);
                        } else {
                            toastAlert(error.responseJSON.message, 'fail', 10000, true);
                        }
                        buttonEnabled("#edit .update-button", 1500);
                    }
                });
            }
        });

        // --------------------------------------------------------------------------------
        $('#create').on('click', '.create-button', function(e) {
            e.preventDefault();
            var form = $("#create-form");
            var frmf = $("#create-form")[0];
            form.addClass('was-validated');
            if (form[0].checkValidity() === false) {
                event.preventDefault()
                event.stopPropagation()
            } else {
                buttonDisabled("#create .create-button", true);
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

                            $('#create').modal('hide');
                            form.removeClass('was-validated');
                            document.getElementById("create-form").reset();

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
                        buttonEnabled("#create .create-button", 1500);
                    }
                });
                // buttonEnabled("#create .create-button", 1000);
            }
        });
        // -----------------------------------------------------------------------


        // ----------------------------------------------------

        $("#create").on('shown.bs.modal', function() {
            $('#nama').focus();
        });
        $("#edit").on('shown.bs.modal', function() {
            $('#nama2').focus();
        });

        // ----------------------------------------------------
        $('#eye').on('click', '#refresh', function(e) {

            // $("#form button").addClass("placeholder bg-info");
            $("#refresh").prop('readonly', true);
            $("#refresh").attr("disabled", true);
            $("#refresh").html('<span class="spinner-border spinner-border-sm"></span> Memuat ulang');
            document.getElementById('preview').src = document.getElementById('preview').src;

            setTimeout(
                function() {
                    $("#refresh").html('Muat ulang');
                    $("#refresh").prop('readonly', false);
                    $("#refresh").attr("disabled", false);
                }, 2000);

        });

        $("#create").on('hidden.bs.modal', function() {
            $(".c-email").removeAttr("pattern");
            $("#create-form").removeClass('was-validated');
        });

        $("#edit").on('hidden.bs.modal', function() {
            // $(".e-name").attr("pattern", "[a-zA-Z][a-zA-Z ]+");
            $("#update-form").removeClass('was-validated');
            // $("#update-form").reset();
            document.getElementById("update-form").reset();
        });
        // 

        $('.button-toggle-menu').click(function() {
            setTimeout(function() {
                a.columns.adjust().draw();
            }, 500);
        });
    });
</script>
