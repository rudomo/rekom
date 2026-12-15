<div class="modal fade" id="create" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" data-bs-backdrop="static" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myLargeModalLabel">
                    Tambah user desa
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
            </div>
            <div class="modal-body">
                <form class="" novalidate="" method="POST"
                    action="{{ route('kecamatan.user.desa.create.api') }}" id="create-form">
                    @csrf

                    <div class="row">
                        <div class="col-md-6">
                            <div class="col-12 mb-3">
                                <x-label :value="__('Nama Lengkap')" for="name" />
                                <x-input :data="['name', 'name']" type="text" required />
                                <x-invalid :value="__('Nama harus diisi')" />
                            </div>
                            <div class="col-12 mb-3">
                                <x-label :value="__('Jabatan')" />
                                <select class="form-control select4 custom-select c-jabatan" data-toggle="select2" name="jabatan" required>
                                    <option value="" selected="selected" disabled="disabled">
                                        Pilih jabatan
                                    </option>
                                    @foreach (getJabatan('desa') as $j)
                                        <li>
                                            <option value="{{ $j->nama }}">{{ $j->nama }}</option>
                                        </li>
                                    @endforeach
                                </select>
                                <x-invalid :value="__('Jabatan harus diisi/dipilih')" />
                            </div>
                            <div class="col-12 mb-3">
                                <x-label :value="__('Email')" for="email" />
                                <x-input :data="['email', 'email']" class="c-email" type="email" required />
                                <x-invalid :value="__('Email kosong, salah atau sudah digunakan')" />
                            </div>
                            <div class="col-12 mb-3">
                                <x-label :value="__('No. HP')" for="hp" />
                                <x-input :data="['hp', 'hp']" type="text" pattern="[0-9]{8,14}" required />
                                <x-invalid :value="__('Nomor HP harus diisi, angka tanpa spasi')" />
                            </div>

                            {{-- <div class="col-12 mb-3"></div> --}}
                        </div>
                        <div class="col-md-6">
                            <div class="col-12 mb-3">
                                <x-label :value="__('Desa')" />
                                <select class="form-control select4 custom-select c-desa" data-toggle="select2" name="unit_uuid" required>
                                    <option value="" selected="selected" disabled="disabled">
                                        Pilih desa
                                    </option>
                                    @foreach (allDesa() as $d)
                                        <li>
                                            <option value="{{ $d->uuid }}">{{ $d->nama }}</option>
                                        </li>
                                    @endforeach
                                </select>
                                <x-invalid :value="__('Desa harus diisi/dipilih')" />
                            </div>
                            <div class="col-12 mb-3">
                                <x-label :value="__('Hak Akses')" />
                                <select class="form-control select5 custom-select c-role" data-toggle="select2" name="role" required>
                                    <option value="" selected="selected" disabled="disabled">
                                        Pilih hak akses
                                    </option>
                                    <option value="admin-desa">admin-desa</option>
                                    <option value="operator-desa">operator-desa</option>
                                </select>
                                <x-invalid :value="__('Hak akses harus diisi/dipilih')" />
                            </div>
                            <div class="col-12 mb-3">
                                <x-label :value="__('Password')" for="password" />
                                <div class="input-group input-group-merge">
                                    <x-input :data="['password', 'password']" type="password" pattern="^(?=.*[A-Za-z])(?=.*\d)[a-zA-Z\d\w\W]{8,}$" required />
                                    <div class="input-group-text" data-password="false">
                                        <span class="password-eye"></span>
                                    </div>
                                    <x-invalid :value="__('Password harus diisi, minimal 8 karakter, harus ada huruf dan angka')" />
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-2">
                        <div class="col-md-12 text-end">
                            <button type="button" class="btn btn-lighter me-2" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-info create-button">
                                SIMPAN
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="edit" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" data-bs-backdrop="static" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myLargeModalLabel">
                    Edit data user
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
            </div>
            <div class="modal-body">
                <form class="" novalidate="" method="POST" action="{{ route('kecamatan.user.desa.update.api') }}" id="update-form">
                    @csrf
                    <input type="hidden" class="e-id" name="uuid" value="">

                    <div class="row">
                        <div class="col-md-6">
                            <div class="col-12 mb-3">
                                <x-label :value="__('Nama Lengkap')" for="name2" />
                                <x-input :data="['name', 'name2']" type="text" class="e-name" required />
                                <x-invalid :value="__('Nama harus diisi')" />
                            </div>
                            <div class="col-12 mb-3">
                                <x-label :value="__('Jabatan')" for="jabatan2" />
                                <select class="form-control e-jabatan select2 custom-select" data-toggle="select2" name="jabatan" id="jabatan2" required>
                                    @foreach (getJabatan('desa') as $d)
                                        <li>
                                            <option value="{{ $d->nama }}">{{ $d->nama }}</option>
                                        </li>
                                    @endforeach
                                </select>
                                <x-invalid :value="__('Jabatan harus diisi/dipilih')" />
                            </div>
                            <div class="col-12 mb-3">
                                <x-label :value="__('Email')" for="email2" />
                                <x-input :data="['email', 'email2']" type="email" class="e-email" required />
                                <x-invalid :value="__('Email kosong, salah atau sudah digunakan')" />
                            </div>
                            <div class="col-12 mb-3"> <x-label :value="__('No. HP')" for="hp2" />
                                <x-input :data="['hp', 'hp2']" type="text" class="e-hp" pattern="[0-9]{8,14}" required />
                                <x-invalid :value="__('Nomor HP harus diisi, angka tanpa spasi')" />
                            </div>

                        </div>
                        <div class="col-md-6">
                            <div class="col-12 mb-3">
                                <x-label :value="__('Desa')" for="desa2" />
                                {{-- <x-input :name="__('desa')" type="text" class="e-desa" required /> --}}
                                <select class="form-control e-desa select2 custom-select" data-toggle="select2" name="unit_uuid" id="desa2" required>
                                    @foreach (allDesa() as $d)
                                        <li>
                                            <option value="{{ $d->uuid }}">{{ $d->nama }}</option>
                                        </li>
                                    @endforeach
                                </select>
                                <x-invalid :value="__('Desa harus diisi/dipilih')" />
                            </div>
                            <div class="col-12 mb-3">
                                <x-label :value="__('Hak Akses')" for="role" />
                                <select class="form-control e-role select3 custom-select" data-toggle="select2" name="role" id="role2" required>
                                    <option value="admin-desa">admin-desa</option>
                                    <option value="operator-desa">operator-desa</option>
                                </select>
                                <x-invalid :value="__('Hak akses harus diisi/dipilih')" />
                            </div>
                        </div>
                    </div>



                    <div class="row g-2">
                        <div class="col-md-12 text-end">
                            <button type="button" class="btn btn-lighter me-2" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-info update-button">
                                SIMPAN
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="pass" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" data-bs-backdrop="static" tabindex="-1">
    <div class="modal-dialog ">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myLargeModalLabel">
                    Ubah password
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
            </div>
            <div class="modal-body">
                <form class="" novalidate="" method="POST"
                    action="{{ route('kecamatan.user.desa.password.api') }}" id="pass-form">
                    @csrf
                    <input type="hidden" class="p-id" name="uuid" value="">
                    <div class="row">
                        <div class="mb-3 col-md-12">
                            <x-label :value="__('Nama Lengkap')" />
                            <x-input type="text" class="p-name bg-light" readonly />
                            <x-invalid :value="__('Nama harus diisi')" />
                        </div>
                    </div>

                    <div class="row">
                        <div class="mb-3 col-md-12">
                            <x-label :value="__('Password baru')" for="password2" />
                            <div class="input-group input-group-merge">
                                <x-input :data="['password', 'password2']" type="password" pattern="^(?=.*[A-Za-z])(?=.*\d)[a-zA-Z\d\w\W]{8,}$" required />
                                <div class="input-group-text" data-password="false">
                                    <span class="password-eye"></span>
                                </div>
                                <x-invalid :value="__('Password harus diisi, minimal 8 karakter, harus ada huruf dan angka')" />
                            </div>

                            {{-- bg-light --}}
                        </div>
                    </div>

                    <div class="row g-2">
                        <div class="col-md-12 text-end">
                            <button type="button" class="btn btn-lighter me-2" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-info pass-button">
                                SIMPAN
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div id="user" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="standard-modalLabel" aria-hidden="true">
    <div class="modal-dialog modal-m-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="standard-modalLabel">Data User / PKA</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
            </div>
            <div class="modal-body">
                <div class="text-center">
                    <img src="/images/avatar-1.jpg" class="rounded-circle avatar-xl img-thumbnail" alt="profile-image">
                </div>

            </div>
        </div>
    </div>
</div>

<form class="" novalidate="" method="POST"
    action="{{ route('kecamatan.user.desa.delete.api') }}" id="del-form">
    @csrf
    <input type="hidden" class="d-id" name="uuid" value="">
</form>
