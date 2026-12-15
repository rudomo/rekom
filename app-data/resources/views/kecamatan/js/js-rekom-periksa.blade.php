<script>
    $(document).ready(function() {
        "use strict";
        let prev = document.referrer;
        let arr = prev.split("/?spp");
        let back = arr[0];
        // alert(back);
        var x = $('#main');

        x.on('click', '.open', function(e) {
            e.preventDefault();
            let uuid = $(this).data('bs-target');
            let url = $(uuid + " .viewer").data('url');
            $(uuid + " .viewer").attr('src', url);
            $(this).removeClass('open');
        });

        x.on('click', '.default', function(e) {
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
                success: function(response) {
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
                error: function(error) {
                    if (error.responseJSON.errors) {
                        toastMultipleAlert(error.responseJSON.errors, 'fail', 5000, true, 1000);
                    } else {
                        toastAlert(error.responseJSON.message, 'fail', 10000, true);
                    }
                }
            });
        });

        x.on('click', '.terima', function(e) {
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
                success: function(response) {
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
                error: function(error) {
                    if (error.responseJSON.errors) {
                        toastMultipleAlert(error.responseJSON.errors, 'fail', 5000, true, 1000);
                    } else {
                        toastAlert(error.responseJSON.message, 'fail', 10000, true);
                    }
                }
            });
        });

        x.on('click', '.tolak', function(e) {
            e.preventDefault();
            let uuid = $(this).closest('td').parent().children(':first-child').data('bs-target').replace('#', '');
            $('#tolak-form .uuid').val(uuid);
        });

        $("#alasan").on('shown.bs.modal', function() {
            $('#value').focus();
        });

        $('#alasan').on('click', '.submit', function(e) {
            e.preventDefault();
            var form = $("#tolak-form");
            var btn = $("#tolak-form .submit");
            form.addClass('was-validated');
            if (form[0].checkValidity() === false) {
                event.preventDefault()
                event.stopPropagation()
            } else {
                buttonDisabled(btn, true);
                var data = new FormData(form[0]);
                $.ajax({
                    type: form.attr('method'),
                    url: form.attr('action'),
                    data: data,
                    processData: false,
                    contentType: false,
                    success: function(response) {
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
                        buttonEnabled(btn, 1500);
                    },
                    error: function(error) {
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


        // -------------------------------------------------------------------------------------------------------------------------------------------
        $("#btn-group").on('click', ".yes", function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Anda yakin?',
                text: "Pengajuan rekomendasi akan disetujui.",
                icon: 'warning',
                iconColor: '#fa5c7c',
                showCancelButton: true,
                confirmButtonColor: '#39afd1',
                cancelButtonColor: '#dadee2',
                confirmButtonText: 'Ya, setujui!!',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.value) {
                    var form = $("#yes-form");
                    var data = form.serialize();
                    console.log(data);
                    buttonDisabled('.yes');
                    $.ajax({
                        type: form.attr('method'),
                        url: form.attr('action'),
                        data: data,
                        success: function(response) {
                            if (response.success === true) {
                                toastAlert(response.message, 'success', 2000, false);
                            } else {
                                toastAlert('<b>Error 401</b>: Access denied due to invalid credentials.', 'fail', 10000, false);
                            }

                            setTimeout(
                                function() {
                                    $('.alert').attr('class', 'alert alert-info text-bg-info');
                                    $('.alert strong').html('DISETUJUI');
                                    $('.alert .catatan').html('');
                                }, 2000);
                            setTimeout(
                                function() {
                                    let url = back + "/?spp=" + response.spp;
                                    window.location.href = url;
                                }, 2000);
                        },
                        error: function(error) {
                            if (error.responseJSON.errors) {
                                toastMultipleAlert(error.responseJSON.errors, 'fail', 5000, true, 1000);
                            } else {
                                toastAlert(error.responseJSON.message, 'fail', 10000, true);
                            }
                            buttonEnabled('.yes', 1000);
                            setTimeout(
                                function() {
                                    $('.yes').text('SETUJU');
                                }, 1000);
                        }
                    });
                }
            });
        });

        $("#tolak").on('shown.bs.modal', function() {
            $('#value2').focus();
        });

        $('#tolak').on('click', '.submit', function(e) {
            e.preventDefault();
            var form = $("#denied");
            var btn = $("#denied .submit");
            form.addClass('was-validated');
            if (form[0].checkValidity() === false) {
                event.preventDefault()
                event.stopPropagation()
            } else {
                buttonDisabled(btn, true);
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
                            $('#tolak').modal('hide');
                            form.removeClass('was-validated');
                            document.getElementById("denied").reset();
                            setTimeout(
                                function() {
                                    $('.alert').attr('class', 'alert alert-danger text-bg-danger');
                                    $('.alert strong').html('DITOLAK');
                                    $('.alert .catatan').html('<br>Catatan: ' + response.catatan);
                                    // $('.no').remove();
                                    // $('.yes').remove();
                                }, 2000);
                            setTimeout(
                                function() {
                                    let url = back + "/?spp=" + response.spp;
                                    window.location.href = url;
                                }, 2000);
                        } else {
                            toastAlert('<b>Error 401</b>: Access denied due to invalid credentials.', 'fail', 10000, false);
                        }
                        buttonEnabled(btn, 1500);
                    },
                    error: function(error) {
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

        $("#btn-group").on('click', ".reset", function(e) {
            e.preventDefault();
            var form = $("#reset-form");
            var data = form.serialize();
            buttonDisabled('.reset');
            $.ajax({
                type: form.attr('method'),
                url: form.attr('action'),
                data: data,
                success: function(response) {
                    if (response.success === true) {
                        toastAlert(response.message, 'success', 2000, false);
                        let b = '<button class="btn btn-light ms-2 no" data-bs-toggle="modal" data-bs-target="#tolak">TOLAK</button>';
                        b += '<button class="btn btn-success ms-2 yes">SETUJU</button>';
                        $("#btn-group").html(b);
                        $('.alert').attr('class', 'alert alert-success text-bg-success');
                        $('.alert strong').html('DIPERIKSA');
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
                    setTimeout(
                        function() {
                            $('#btn-group .reset').attr("disabled", false);
                            $('#btn-group .reset').html("RESET");
                        }, 1500);
                }
            });
        });

    });
</script>
