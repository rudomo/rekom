<x-kecamatan-layout>
    <x-slot name="title">
        Update Profil
    </x-slot>

    <x-slot name="header">
        Update Profil
    </x-slot>

    <x-slot name="map">

    </x-slot>

    <x-slot name="style">
        <link href="{{ asset('assets/croppie/croppie.min.css') }}" rel="stylesheet" type="text/css">

        <style type="text/css">
            .nounderline,
            .violet {
                color: #7c4dff !important;
            }

            .btn-dark {
                background-color: #7c4dff !important;
                border-color: #7c4dff !important;
            }

            .btn-dark .file-upload {
                width: 100%;
                padding: 10px 0px;
                position: absolute;
                left: 0;
                opacity: 0;
                cursor: pointer;
            }

            .profile-img img {
                width: 100%;
                /* height: 150px; */
                cursor: pointer;
                /* border-radius: 50%; */
            }
        </style>
    </x-slot>
    {{-- MAINSTART --}}

    {{-- ------------------------------------------ --}}
    <div class="row">
        <div class="col-lg-12">

            <div class="card">
                <div class="card-body">

                    <div class="row">
                        @if (Auth::user()->role == 'admin-desa' || Auth::user()->role == 'operator-desa')
                            <div class="col-lg-12">
                                <div class="alert alert-warning alert-dismissible">
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                    Jika ada kesalahan pada jabatan atau asal desa, silahkan menghubungi admin kecamatan.
                                </div>
                            </div>
                        @endif

                        <div class="col-lg-3">
                            <div class="card text-center">
                                <div class="card-body">
                                    <h5 class="card-title mb-3">Photo Profil</h5>
                                    <div class="profile-img mb-2">
                                        @if (Auth::user()->photo == null)
                                            <label for="file-upload"> <img src="/images/avatar-1.png" id="profile-pic" class="img-thumbnail"></label>
                                        @else
                                            <label for="file-upload"> <img src="{{ route('avatar', Auth::user()->photo) }}" id="profile-pic" class="img-thumbnail"></label>
                                        @endif
                                    </div>
                                    <label for="file-upload">Klik foto untuk upload foto baru</label>
                                    <div class="btn btn-dark d-none">
                                        <input type="file" class="file-upload" id="file-upload"
                                            name="profile_picture" accept="image/*">
                                        {{-- Klik Untuk Upload Foto --}}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-5">
                            <div class="card ">
                                <div class="card-body">
                                    <h5 class="card-title mb-3">Update Data Akun</h5>
                                    <form class="needs-validation" novalidate method="POST" action="{{ route('account.update') }}" id="form">
                                        @csrf
                                        <div class="col-sm-12 mb-3">
                                            <x-label :value="__('Nama Lengkap')" for="nama" />
                                            <x-input :data="['name', 'nama']" type="text" value="{{ Auth::user()->name }}" required />
                                            <x-invalid :value="__('Nama lengkap harus diisi')" />
                                        </div>

                                        <div class="col-sm-12 mb-3">
                                            <x-label :value="__('Nomor HP / Whatsapp')" for="hp" />
                                            <x-input :data="['hp', 'hp']" type="text" value="{{ Auth::user()->hp }}" required />
                                            <x-invalid :value="__('Nomor HP harus diisi')" />
                                        </div>
                                        <div class="col-sm-12 mb-3">
                                            <x-label :value="__('Alamat Email')" for="email" />
                                            <x-input :data="['email', 'email']" type="email" value="{{ Auth::user()->email }}" required />
                                            <x-invalid :value="__('Alamat email kosong atau sudah dipakai')" />
                                        </div>
										@if (Auth::user()->role == 'admin-desa' || Auth::user()->role == 'operator-desa')
										<div class="col-sm-12 mb-3">
                                            <x-label :value="__('Desa')" />
                                            <x-input type="text" value="{{ Auth::user()->unit->nama }}" class="bg-light" readonly />
                                        </div>
										@endif
                                        <div class="col-sm-12 mb-3">
                                            <x-label :value="__('Jabatan')" />
                                            <x-input type="text" value="{{ Auth::user()->jabatan }}" class="bg-light" readonly />
                                        </div>
                                        <div class="col-sm-12 text-end">
                                            <button class="btn btn-info">Simpan</button>
                                        </div>
                                    </form>

                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="card ">
                                <div class="card-body">

                                    <h5 class="card-title mb-3">Update Password</h5>
                                    <form class="needs-validation" novalidate method="POST" action="{{ route('account.update.password') }}" id="pass">
                                        @csrf
                                        <div class="col-sm-12 mb-3">
                                            <x-label :value="__('Password Lama')" for="old_password" />
                                            <div class="input-group input-group-merge">
                                                <x-input :data="['old_password', 'old_password']" type="password" required />
                                                <div class="input-group-text" data-password="false">
                                                    <span class="password-eye"></span>
                                                </div>
                                                <x-invalid :value="__('Password harus diisi')" />
                                            </div>
                                        </div>
                                        <div class="col-sm-12 mb-3">
                                            <x-label :value="__('Password Baru')" for="password" />
                                            <div class="input-group input-group-merge">
                                                <x-input :data="['password', 'password']" type="password" pattern="^(?=.*[A-Za-z])(?=.*\d)[a-zA-Z\d\w\W]{8,}$" required />
                                                <div class="input-group-text" data-password="false">
                                                    <span class="password-eye"></span>
                                                </div>
                                                <x-invalid :value="__('Password harus diisi, minimal 8 karakter, harus ada huruf dan angka')" />
                                            </div>
                                        </div>
                                        <div class="col-sm-12 mb-3">
                                            <x-label :value="__('Ulangi Password Baru')" for="password_confirmation" />
                                            <div class="input-group input-group-merge">
                                                <x-input :data="['password_confirmation', 'password_confirmation']" type="password" pattern="^(?=.*[A-Za-z])(?=.*\d)[a-zA-Z\d\w\W]{8,}$" required />
                                                <div class="input-group-text" data-password="false">
                                                    <span class="password-eye"></span>
                                                </div>
                                                <x-invalid :value="__('Password harus diisi, minimal 8 karakter, harus ada huruf dan angka')" />
                                            </div>
                                        </div>
                                        <div class="col-sm-12 text-end">
                                            <button class="btn btn-info">Update Password</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- MAINEND --}}

    {{-- MODAL --}}
    <div id="myModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="standard-modalLabel" aria-hidden="true">
        <div class="modal-dialog modal-m-sm">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="standard-modalLabel">Atur Posisi Photo</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                </div>
                <div class="modal-body text-center">
                    <div id="resizer"></div>
                    <button type="button" class="btn btn-primary" id="upload">Upload</button>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL - END --}}
    <x-slot name="toplink">
        <link href="{{ asset('assets/swal2/sweetalert2.css') }}" rel="stylesheet" type="text/css">
        <link href="{{ asset('assets/toastify/toastify.css') }}" rel="stylesheet" type="text/css">
    </x-slot>
    <x-slot name="bottomlink">
        <script src="{{ asset('assets/toastify/toastify.js') }}" type="text/javascript"></script>
        <script src="{{ asset('assets/swal2/sweetalert2.js') }}" type="text/javascript"></script>
        <script src="{{ asset('assets/croppie/croppie.min.js') }}"></script>

        <script>
            $(document).ready(function() {

                var croppie = null;
                var el = document.getElementById('resizer');
                let modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('myModal'));

                $.base64ImageToBlob = function(str) {
                    // extract content type and base64 payload from original string
                    var pos = str.indexOf(';base64,');
                    var type = str.substring(5, pos);
                    var b64 = str.substr(pos + 8);

                    // decode base64
                    var imageContent = atob(b64);

                    // create an ArrayBuffer and a view (as unsigned 8-bit)
                    var buffer = new ArrayBuffer(imageContent.length);
                    var view = new Uint8Array(buffer);

                    // fill the view, using the decoded base64
                    for (var n = 0; n < imageContent.length; n++) {
                        view[n] = imageContent.charCodeAt(n);
                    }

                    // convert ArrayBuffer to Blob
                    var blob = new Blob([buffer], {
                        type: type
                    });

                    return blob;
                }

                $.getImage = function(input, croppie) {
                    if (input.files && input.files[0]) {
                        var reader = new FileReader();
                        reader.onload = function(e) {
                            croppie.bind({
                                url: e.target.result,
                            });
                        }
                        reader.readAsDataURL(input.files[0]);
                    }
                }

                $("#file-upload").on("change", function(event) {
                    let ext = $("#file-upload").val().split('.').pop();
                    if (ext === 'jpg' || ext === 'jpeg' || ext === 'png' || ext === 'gif') {
                        modal.show();
                        $('#myModal').on('shown.bs.modal', function(e) {
                            console.log(croppie);
                            if (croppie === null) {
                                croppie = new Croppie(el, {
                                    viewport: {
                                        width: 250,
                                        height: 250,
                                        // type: 'circle'
                                    },
                                    boundary: {
                                        width: 300,
                                        height: 300
                                    }
                                    // enableOrientation: true
                                });
                                $.getImage(event.target, croppie);
                            }
                        });
                    } else {
                        toastAlert('Gagal. Foto tidak valid.', 'fail', 10000, true);
                    }
                });

                $('#myModal').on('hidden.bs.modal', function(e) {
                    croppie.destroy();
                    croppie = null;
                });

                $("#upload").on("click", function() {
                    croppie.result('base64').then(function(base64) {
                        $("#myModal").modal("hide");
                        $("#profile-pic").attr("src", "/images/upload.gif");

                        var url = "/croppie";
                        var formData = new FormData();
                        formData.append("profile_picture", $.base64ImageToBlob(base64));

                        // This step is only needed if you are using Laravel
                        $.ajaxSetup({
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            }
                        });
                        setTimeout(
                            function() {
                                $.ajax({
                                    type: "POST",
                                    url: url,
                                    data: formData,
                                    processData: false,
                                    contentType: false,
                                    success: function(data) {
                                        if (data.status == "ok") {
                                            $("#profile-pic").attr("src", base64);
                                            $(".account-user-avatar img").attr("src", base64);
                                        } else {
                                            $("#profile-pic").attr("src", "/images/avatar-1.png");
                                        }
                                    },
                                    error: function(error) {
                                        if (error.responseJSON.errors) {
                                            toastMultipleAlert(error.responseJSON.errors, 'fail', 5000, true, 1000);
                                        } else {
                                            toastAlert(error.responseJSON.message, 'fail', 10000, true);
                                        }
                                        $("#profile-pic").attr("src", "/images/avatar-1.png");
                                    }
                                });
                            }, 2500);

                    });
                });
            });

            // -----------------------------------------------------------------
            $('#form').on('click', 'button', function(e) {
                e.preventDefault();
                var form = $("#form")
                form.addClass('was-validated');
                if (form[0].checkValidity() === false) {
                    event.preventDefault()
                    event.stopPropagation()
                } else {
                    // alert('pass');
                    // $("#form button").addClass("placeholder bg-info");
                    $("#form .form-control").prop('readonly', true);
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
                                form.removeClass('was-validated');
                                $(".acc-name").html(response.data.name);
                                $(".acc-mail").html(response.data.email);
                            } else {
                                toastAlert('<b>Error 401</b>: Access denied due to invalid credentials.', 'fail', 10000, false);
                            }
                        },
                        error: function(error) {
                            if (error.responseJSON.errors) {
                                toastMultipleAlert(error.responseJSON.errors, 'fail', 5000, true, 1000);
                                if (error.responseJSON.errors.email) {
                                    let email = $('#email').val();
                                    email = "^(?!" + email.replace(".", "\.") + "$).*";
                                    $("#email").attr("pattern", email);
                                }
                            } else {
                                toastAlert(error.responseJSON.message, 'fail', 10000, true);
                            }
                        }
                    });
                    setTimeout(
                        function() {
                            $("#form button").removeClass("placeholder bg-info");
                            $("#form .form-control").prop('readonly', false);
                            $("#form button").attr("disabled", false);
                            $("#form button").html('Simpan');
                            // getData();
                        }, 1000);
                }
            });

            $('#pass').on('click', 'button', function(e) {
                e.preventDefault();
                var form = $("#pass")
                form.addClass('was-validated');
                if (form[0].checkValidity() === false) {
                    event.preventDefault()
                    event.stopPropagation()
                } else {
                    $("#pass button").attr("disabled", true);
                    $("#pass button").html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>  MENYIMPAN');
                    $.ajax({
                        type: form.attr('method'),
                        url: form.attr('action'),
                        data: form.serialize(),
                        success: function(response) {
                            if (response.success === true) {
                                toastAlert(response.message, 'success', 2000, false);
                                form.removeClass('was-validated');
                            } else {
                                toastAlert('<b>Error 401</b>: Access denied due to invalid credentials.', 'fail', 10000, false);
                            }
                        },
                        error: function(error) {
                            if (error.responseJSON.errors) {
                                if (error.responseJSON.errors.password) {
                                    toastMultipleAlert(error.responseJSON.errors.password, 'fail', 5000, true, 1000);

                                } else {
                                    toastMultipleAlert(error.responseJSON.errors, 'fail', 5000, true, 1000);

                                }
                            } else {
                                toastAlert(error.responseJSON.message, 'fail', 10000, true);
                            }
                        }
                    });
                    setTimeout(
                        function() {
                            $("#pass button").removeClass("placeholder bg-info");
                            $("#pass .form-control").prop('readonly', false);
                            $("#pass button").attr("disabled", false);
                            $("#pass button").html('Update Password');
                            // getData();
                        }, 1000);
                }
            });
        </script>

    </x-slot>

</x-kecamatan-layout>
