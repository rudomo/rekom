<script>
    function getData() {
        // $("#form").trigger("reset");
        $.ajax({
            url: "{{ route('kecamatan.profile.show') }}",
            type: "GET",
            dataType: "json",
            cache: false,
            success: function(response) {
                // console.log(response.success);
                if (response.success === true) {
                    $.each(response.data[0], function(key, value) {
                        $('#' + key).val(value);
                    });
                    $('#st .' + response.data[0]['st_kepala']).attr("selected", "selected");;
                    $("#form :disabled").prop('disabled', false);
                    $('#form .placeholder').removeClass("placeholder bg-light");
                    $("#form button").html('SIMPAN');
                }
            },
            error: function(error) {
                toastAlert('<b>Error</b>: Gagal mengambil data.', 'fail', 8000, false);
                $('#form .placeholder').removeClass("placeholder bg-light");
            }
        });
    };

    $(document).ready(function() {
        "use strict";
        getData();


        $('#form').on('click', 'button', function(e) {
            e.preventDefault();
            var form = $("#form")
            form.addClass('was-validated');
            if (form[0].checkValidity() === false) {
                event.preventDefault()
                event.stopPropagation()
            } else {
                // alert('pass');
                $("#form button").addClass("placeholder bg-info");
                $(".form-control").prop('readonly', true);
                $("#form button").attr("disabled", true);
                $("#form button").html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>  MENYIMPAN');
                // var data = form.serialize();
                $.ajax({
                    type: form.attr('method'),
                    url: form.attr('action'),
                    data: form.serialize(),
                    success: function(response) {
                        if (response.success === true) {
                            toastAlert(response.message, 'success', 2000, false);
                            $('#pass').modal('hide');
                            form.removeClass('was-validated');
                            document.getElementById("pass-form").reset();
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
                        $("#form button").removeClass("placeholder bg-info");
                        $(".form-control").prop('readonly', false);
                        $("#form button").attr("disabled", false);
                        $("#form button").html('SIMPAN');
                        // getData();
                    }, 1000);
            }
        });
    });
</script>
