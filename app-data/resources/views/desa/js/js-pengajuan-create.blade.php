<script>
    $(document).ready(function() {
        "use strict";
        $('#form').on('click', 'button', function(e) {
            e.preventDefault();
            var form = $("#form")
            form.addClass('was-validated');
            if (form[0].checkValidity() === false) {
                event.preventDefault()
                event.stopPropagation()
            } else {
                $("#form button").attr("disabled", true);
                $("#form button").html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>  MENYIMPAN');
                $.ajax({
                    type: form.attr('method'),
                    url: form.attr('action'),
                    data: form.serialize(),
                    success: function(response) {
                        if (response.success === true) {
                            toastAlert(response.message, 'success', 2000, false);
                            $(".form-control").prop('readonly', true);
                            setTimeout(
                                function() {
                                    $("#form button").html('BERHASIL');
                                    // $("#form button").attr("disabled", false);
                                }, 1000);
                            setTimeout(
                                function() {
                                    $("#form button").html('SIMPAN');
                                    $("#form button").attr("disabled", false);
                                    window.location.replace("/desa/lampiran/" + response.uuid);
                                }, 2000);

                        } else {
                            toastAlert('<b>Error 401</b>: Access denied due to invalid credentials.', 'fail', 10000, false);
                        }
                    },
                    error: function(error) {
                        setTimeout(
                            function() {
                                $("#form button").attr("disabled", false);
                                $("#form button").html('SIMPAN');
                            }, 1000);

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
</script>
