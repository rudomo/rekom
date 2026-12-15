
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

