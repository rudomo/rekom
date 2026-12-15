<script>
    $(document).ready(function() {
        "use strict";
        let wrapper_1 = '<a href="#" class="btn btn-sm btn-light dropdown-toggle arrow-none card-drop" data-bs-toggle="dropdown" aria-expanded="true">';
        wrapper_1 += '<i class="mdi mdi-dots-horizontal fs-5"></i></a><div class="dropdown-menu dropdown-menu-end" data-popper-placement="bottom-end">';
        let wrapper_2 = '</div>';
        let btn_edit = '<a href="javascript:void(0);" class="dropdown-item ebutton" data-bs-toggle="modal" data-bs-target="#edit"><i class="uil-pen me-1"></i>Edit Desa</a>';
        let btn_delete = '<a href="javascript:void(0);" class="dropdown-item dbutton text-danger"><i class="uil-trash-alt me-1"></i>Hapus Desa</a>';

        var a = $("#datatable-buttons").DataTable({
            @notmobile()
            dom: '<"container-fluid"<"row"<"col ps-0"B><"col pe-0"f>>>rtip',
            @elsenotmobile()
            dom: 'Bfrtip',
            @endnotmobile()
            ajax: "{{ route('kecamatan.desa.api') }}",
            dataSrc: 'data',
            columnDefs: [{
                    data: 'nama',
                    targets: 0
                },
                {
                    data: 'DT_RowId',
                    render: function(data, type, row) {
                        let btn = wrapper_1;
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
            buttons: [
                {{--
                {
                    @desktop()
                    text: '<i class="uil-arrow-left"></i>Kembali',
                    @enddesktop()
                    @mobile()
                    text: '<i class="uil-arrow-left"></i>',
                    className: 'mb-1',
                    @endmobile()
                    action: function(e, dt, node, config) {
                        window.open(
                            "{{ route('home') }}",
                            "_self");
                    }
                },
                --}}

                {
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
                    text: '<i class="mdi mdi-plus-circle me-1"></i> Tambah Desa',
                    className: 'add-bt ms-2 btn-rounded btn-success',
                    @enddesktop()
                    @mobile()
                    text: '<i class="mdi mdi-plus-circle"></i>',
                    className: 'mb-1 add-bt btn-success',
                    @endmobile()
                },
            ],
            language: {
                lengthMenu: "Menampilkan _MENU_ pegawai per halaman",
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

        // a.on('click', '.pbutton', function(e) {
        //     let id = null;
        //     if ($(this).closest('tr').hasClass('child')) {
        //         id = $(this).closest('tr').prev().attr('id');
        //     } else {
        //         id = $(this).closest('tr').attr('id');
        //     }
        //     let all_data = a.rows().data();
        //     let result = $.grep(all_data, function(e) {
        //         return e.DT_RowId == id;
        //     });
        //     let data = result[0];


        //     $('.p-id').val(data['id']);
        //     $('.p-name').val(data['name']);
        //     $('.p-email').val(data['email']);
        //     $('#password').val('');
        //     $('#confirmPassword').val('');
        // });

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

            $('.e-id').val(data['uuid']);
            $('.e-name').val(data['nama']);
            // $('.e-email').val(data['email']);
            // $('.e-hp').val(data['hp']);
            // $('.e-jabatan').val(data['jabatan']);
            // $('.e-desa').val(data['unit_id']).trigger('change');
            // $('.e-role').val(data['role']).trigger('change');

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

            $('.d-id').val(data['uuid']);

            Swal.fire({
                title: 'Anda yakin?',
                text: "Semua data terkait desa ini akan dihapus.",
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
                $("#edit .update-button").attr("disabled", true);
                $("#edit .update-button").html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>  MENYIMPAN');
                var data = form.serialize();
                $.ajax({
                    type: form.attr('method'),
                    url: form.attr('action'),
                    data: data,
                    success: function(response) {
                        if (response.success === true) {
                            toastAlert(response.message, 'success', 2000, false);
                            a.ajax.reload();
                            //end
                            $('#edit').modal('hide');
                            form.removeClass('was-validated');
                        } else {
                            toastAlert('<b>Error 401</b>: Access denied due to invalid credentials.', 'fail', 10000, false);
                        }
                    },
                    error: function(error) {
                        if (error.responseJSON.errors) {
                            toastMultipleAlert(error.responseJSON.errors, 'fail', 5000, true, 1000);
                            if (error.responseJSON.errors.nama) {
                                let nama = $('.e-name').val();
                                $(".e-name").attr("pattern", "^(?!" + nama + "$)[a-zA-Z][a-zA-Z ]+");
                            }
                        } else {
                            toastAlert(error.responseJSON.message, 'fail', 10000, true);
                        }
                    }
                });
                setTimeout(
                    function() {
                        $("#edit .update-button").attr("disabled", false);
                        $("#edit .update-button").html('SIMPAN');
                    }, 1000);
            }
        });

        // --------------------------------------------------------------------------------
        $('#create').on('click', '.create-button', function(e) {
            e.preventDefault();
            var form = $("#create-form")
            form.addClass('was-validated');
            if (form[0].checkValidity() === false) {
                event.preventDefault()
                event.stopPropagation()
            } else {
                $("#create .create-button").attr("disabled", true);
                $("#create .create-button").html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>  MENYIMPAN');
                var data = form.serialize();
                $.ajax({
                    type: form.attr('method'),
                    url: form.attr('action'),
                    data: data,
                    success: function(response) {
                        if (response.success === true) {
                            toastAlert(response.message, 'success', 2000, false);
                            a.ajax.reload();

                            //end
                            $('#create').modal('hide');
                            form.removeClass('was-validated');
                            document.getElementById("create-form").reset();
                            $('.c-desa').val('').trigger('change');
                            $('.c-role').val('').trigger('change');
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
                setTimeout(
                    function() {
                        $("#create .create-button").attr("disabled", false);
                        $("#create .create-button").html('SIMPAN');
                    }, 1000);
            }
        });
        // -----------------------------------------------------------------------


        // ----------------------------------------------------

        $("#create").on('shown.bs.modal', function() {
            $('#name').focus();
        });
        $("#edit").on('shown.bs.modal', function() {
            $('#name2').focus();
        });

        // ----------------------------------------------------


        $("#create").on('hidden.bs.modal', function() {
            $(".c-email").removeAttr("pattern");
            $("#create-form").removeClass('was-validated');
        });

        $("#edit").on('hidden.bs.modal', function() {
            $(".e-name").attr("pattern", "[a-zA-Z][a-zA-Z ]+");
            $("#update-form").removeClass('was-validated');
        });
        // 

        $('.button-toggle-menu').click(function() {
            setTimeout(function() {
                a.columns.adjust().draw();
            }, 500);
        });
    });
</script>
