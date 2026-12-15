$('#togmenu').click(function () {

    if (sessionStorage.getItem("__MENU_MODE__") === "default") {
        sessionStorage.setItem("__REKOM_CONFIG__",
            '{"theme":"light","nav":"vertical","layout":{"mode":"detached","position":"fixed"},"topbar":{"color":"brand"},"menu":{"color":"light"},"sidenav":{"size":"condensed","user":false}}'
        );
        sessionStorage.setItem("__MENU_MODE__", "condensed");
        $('#flipmenu').addClass('mdi-flip-h');
    } else {
        sessionStorage.setItem("__REKOM_CONFIG__",
            '{"theme":"light","nav":"vertical","layout":{"mode":"detached","position":"fixed"},"topbar":{"color":"brand"},"menu":{"color":"light"},"sidenav":{"size":"default","user":false}}'
        );
        sessionStorage.setItem("__MENU_MODE__", "default");
        $('#flipmenu').removeClass('mdi-flip-h');
    }
});

function checkin() {
    setTimeout(
        function () {
            $.ajax({
                url: "/checkin",
                type: "GET",
                dataType: "json",
                cache: false,
                success: function (response) {
                    if (response.x === false) {
                        window.location.href = "/logout";
                    }
                },
                error: function (error) {
                    window.location.href = "/logout";
                }
            });
        }, 5000);
};

function smallAlert(i, m) {
    // alert(i + m);
    setTimeout(
        function () {
            Swal.fire({
                icon: i,
                title: m,
                showConfirmButton: false,
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000
            });
        }, 1000);
};

function htmlAlert(i, t, m, tm) {
    setTimeout(
        function () {
            Swal.fire({
                icon: i,
                title: t,
                html: m,
                showConfirmButton: false,
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: tm
            });
        }, 1000);
};

function toastAlert(v, t, d, c) {
    let cl = '';
    switch (t) {
        case 'success':
            cl = 'bg-success text-white';
            break;
        case 'fail':
            cl = 'bg-danger text-white';
            break;
        default:
            cl = 'text-secondary';
    };
    setTimeout(
        function () {
            Toastify({
                text: v,
                className: cl,
                close: c,
                duration: d,
                stopOnFocus: true,
                oldestFirst: true,
                escapeMarkup: false,
            }).showToast();
        }, 1000);
};

function toastMultipleAlert(v, t, d, c, tm) {
    let cl = '';
    switch (t) {
        case 'success':
            cl = 'bg-success text-white';
            break;
        case 'fail':
            cl = 'bg-danger text-white';
            break;
        default:
            cl = 'text-secondary';
    };
    let i = 1;
    $.each(v, function (key, value) {
        setTimeout(
            function () {
                Toastify({
                    text: value,
                    className: cl,
                    close: c,
                    duration: d,
                    stopOnFocus: true,
                    oldestFirst: true,
                    escapeMarkup: false,
                }).showToast();
            }, i * tm);
        i++;
    });
};

function buttonDisabled(id, txt) {
    if (txt == null || txt == undefined) {
        txt = "MENYIMPAN";
    }
    $(id).attr("disabled", true);
    $(id).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>  ' + txt);
};

function buttonEnabled(id, tm, txt) {
    // alert(txt);
    if (txt == null || txt == undefined) {
        txt = "SIMPAN";
    }
    setTimeout(
        function () {
            $(id).attr("disabled", false);
            $(id).html(txt);
        }, tm);
};

function singkat(d, l) {
    let text = '';
    if (d.length > l) {
        let s = d.substr(0, l);
        let e = s.split(' ');
        let i = 0;
        while (i < (e.length - 1)) {
            text += ' ' + e[i];
            i++;
        }
        text += '...';
    } else {
        text = d;
    }
    return text;
};

function trim(d) {
    let text = '';
    let len = 22;
    if (d.length > len) {
        let len2 = d.length;
        let ar = d.split('');
        console.log(len2);

        let i = 0;
        while (i < len - 3) {
            text += ar[i];
            i++;
        }
        text += '...';
        // while (i > 0) {
        //     text += ar[len2 - i];
        //     i--;
        // }
    }
    else {
        text = d;
    }
    // if (d.length > l) {
    //     let s = d.substr(0, l);
    //     let e = s.split(' ');
    //     let i = 0;
    //     while (i < (e.length - 1)) {
    //         text += ' ' + e[i];
    //         i++;
    //     }
    //     text += '...';
    // } else {
    //     text = d;
    // } abcdefghijklmnopqrstu 0038/SPP/02.2006/2024
    return text;
};

function sumberdana(d) {
    let text = '<span class="badge" style="background-color:';
    text += d.bg;
    text += ';padding:5px 5px 4px 5px;">';
    text += d.singkat;
    text += '</span>';
    return text;
};

function tanggal_id(data) {
    let d = data.split('T');
    let t = d[0].split('-');
    let b = "";
    switch (t[1]) {
        case "01":
            b = "Januari";
            break;
        case "02":
            b = "Februari";
            break;
        case "03":
            b = "Maret";
            break;
        case "04":
            b = "April";
            break;
        case "05":
            b = "Mei";
            break;
        case "06":
            b = "Juni";
            break;
        case "07":
            b = "Juli";
            break;
        case "08":
            b = "Agustus";
            break;
        case "09":
            b = "September";
            break;
        case "10":
            b = "Oktober";
            break;
        case "11":
            b = "November";
            break;
        case "12":
            b = "Desember";
            break;
        default:

    }
    return t[2] + ' ' + b + ' ' + t[0];
};

function status_badge(s, c) {
    let kelas = "";
    if (c) {
        kelas = c;
    }
    let secondary = '<span class="badge badge-outline-secondary ' + kelas + '" style="padding:5px 5px 4px 5px;">';
    let success = '<span class="badge badge-outline-success ' + kelas + '" style="padding:5px 5px 4px 5px;">';
    let warning = '<span class="badge badge-outline-warning ' + kelas + '" style="padding:5px 5px 4px 5px;">';
    let danger = '<span class="badge badge-outline-danger ' + kelas + '" style="padding:5px 5px 4px 5px;">';
    let info = '<span class="badge badge-outline-info ' + kelas + '" style="padding:5px 5px 4px 5px;">';
    let primary = '<span class="badge badge-outline-primary ' + kelas + '" style="padding:5px 5px 4px 5px;">';
    let dark = '<span class="badge badge-outline-dark ' + kelas + '" style="padding:5px 5px 4px 5px;">';

    let b = "";
    switch (s) {
        case "draft":
            b = secondary + s.toUpperCase() + '</span>';
            break;
        case "dikirim":
            b = warning + s.toUpperCase() + '</span>';
            break;
        case "diperiksa":
            b = warning + s.toUpperCase() + '</span>';
            break;
        case "disetujui":
            b = info + s.toUpperCase() + '</span>';
            break;
        case "selesai":
            b = primary + s.toUpperCase() + '</span>';
            break;
        case "ditolak":
            b = danger + s.toUpperCase() + '</span>';
            break;
        case "diterima":
            b = success + s.toUpperCase() + '</span>';
            break;
        case "baru":
            b = secondary + s.toUpperCase() + '</span>';
            break;
        case "revisi":
            b = danger + s.toUpperCase() + '</span>';
            break;
        default:
            b = secondary + s.toUpperCase() + '</span>';
    }
    return b;
};

function getUrlParameter(name) {
    name = name.replace(/[\[]/, '\\[').replace(/[\]]/, '\\]');
    var regex = new RegExp('[\\?&]' + name + '=([^&#]*)');
    var results = regex.exec(location.href);
    return results === null ? null : decodeURIComponent(results[1].replace(/\+/g, '    '));
};

function numToMonth(s) {
    let index = parseInt(s) - 1;
    // let b = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember']
    let b = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des']
    // switch (s) {
    //     case "01":
    //         b = "xxx"
    //         break;
    //     case "02":
    //         b = "xxx"
    //         break;
    //     case "03":
    //         b = "xxx"
    //         break;
    //     case "04":
    //         b = "xxx"
    //         break;
    //     case "05":
    //         b = "xxx"
    //         break;
    //     case "06":
    //         b = "xxx"
    //         break;
    //     case "07":
    //         b = "xxx"
    //         break;
    //     case "08":
    //         b = "xxx"
    //         break;
    //     case "09":
    //         b = "xxx"
    //         break;
    //     case "10":
    //         b = "xxx"
    //         break;
    //     case "11":
    //         b = "xxx"
    //         break;
    //     case "12":
    //         b = "xxx"
    //         break;
    // }
    return b[index];
}

function easyWang(i) {
    let n = parseInt(i);
    // let t = 0;
    if (n < 999999) {
        return 'Rp. ' + n.toLocaleString('id');
    }

    if (n >= 999999 && n <= 999999999) {
        return 'Rp. ' + (n / 1000000).toLocaleString('id') + ' Juta';
    }

    if (n > 999999999) {
        return 'Rp. ' + (n / 1000000000).toLocaleString('id') + ' M';
    }
}


function tog(v) {
    return v ? "addClass" : "removeClass";
}
$(document).on("input", ".clearable", function () {
    $(this)[tog(this.value)]("x");
}).on("mousemove", ".x", function (e) {
    $(this)[tog(this.offsetWidth - 25 < e.clientX - this.getBoundingClientRect().left)]("onX");
}).on("touchstart click", ".onX", function (ev) {
    ev.preventDefault();
    $(this).removeClass("x onX").val("").change();
});