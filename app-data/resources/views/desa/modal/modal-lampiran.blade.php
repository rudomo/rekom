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
                        <div class="mb-3 col-md-6">
                            <x-label :value="__('Nama Lengkap')" for="name2" />
                            <x-input :data="['name', 'name2']" type="text" class="e-name" required />
                            <x-invalid :value="__('Nama harus diisi')" />
                        </div>

                        <div class="mb-3 col-md-6">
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
                        {{-- <div class="mb-3 col-md-6">
                            <x-label :value="__('Jabatan')" for="jabatan2" />
                            <x-input :data="['jabatan', 'jabatan2']" type="text" class="e-jabatan" required />
                            <x-invalid :value="__('Jabatan harus diisi')" />
                        </div> --}}
                    </div>

                    <div class="row">
                        <div class="mb-3 col-md-6">
                            <x-label :value="__('Email')" for="email2" />
                            <x-input :data="['email', 'email2']" type="email" class="e-email" required />
                            <x-invalid :value="__('Email kosong, salah atau sudah digunakan')" />
                        </div>
                        <div class="mb-3 col-md-6">
                            <x-label :value="__('No. HP')" for="hp2" />
                            <x-input :data="['hp', 'hp2']" type="text" class="e-hp" pattern="[0-9]{8,14}" required />
                            <x-invalid :value="__('Nomor HP harus diisi, angka tanpa spasi')" />
                        </div>


                    </div>

                    <div class="row">
                        <div class="mb-3 col-md-6">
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

                        <div class="mb-3 col-md-6">
                            <x-label :value="__('Hak Akses')" for="role" />
                            <select class="form-control e-role select3 custom-select" data-toggle="select2" name="role" id="role2" required>
                                <option value="admin-desa">admin-desa</option>
                                <option value="operator-desa">operator-desa</option>
                            </select>
                            <x-invalid :value="__('Hak akses harus diisi/dipilih')" />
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

<div class="modal fade" id="upload" role="dialog" aria-labelledby="myLargeModalLabelc" aria-hidden="true" data-bs-backdrop="static" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myLargeModalLabelc">
                    Upload Dokumen Lampiran
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
            </div>
            <div class="modal-body">
                <form class="" novalidate="" method="POST" enctype="multipart/form-data"
                    action="{{ route('lampiran.store') }}" id="upform">
                    @csrf
                    <input type="hidden" class="sid" name="sid" value="">
                    <input type="hidden" name="uuid" value="{{ $data->uuid }}">
                    <div class="row">
                        <div class="mb-3 col-md-12">
                            <x-label :value="__('Nama dokumen')" for="unama" />
                            <x-input :data="['nama', 'unama']" type="text" value="" required />
                            <x-invalid :value="__('Nama dokumen harus diisi')" />
                        </div>
                    </div>

                    <div class="row">
                        <div class="mb-3 col-md-12">
                            <x-label :value="__('File .pdf')" for="ufile" />
                            <x-input :data="['file', 'ufile']" type="file" class="" required accept=".pdf" />
                            <x-invalid :value="__('File harus dipilih')" />
                        </div>
                    </div>

                    <div class="row g-2">
                        <div class="col-md-12 text-end">
                            <span class="btn btn-lighter me-2" data-bs-dismiss="modal">Batal</span>
                            <button type="submit" class="btn btn-info submit">
                                SIMPAN
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="update" role="dialog" aria-labelledby="myLargeModalLabelc" aria-hidden="true" data-bs-backdrop="static" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myLargeModalLabelc">
                    Edit / Upload Ulang Dokumen Lampiran
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
            </div>
            <div class="modal-body">
                <form class="" novalidate="" method="POST" enctype="multipart/form-data"
                    action="{{ route('lampiran.update', 'update') }}" id="pform">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="uuid" value="{{ $data->uuid }}">
                    <input type="hidden" class="luuid" name="luuid" value="">
                    <div class="row">
                        <div class="mb-3 col-md-12">
                            <x-label :value="__('Nama dokumen')" for="pnama" />
                            <x-input :data="['nama', 'pnama']" type="text" value="" readonly />
                            <x-invalid :value="__('Nama dokumen harus diisi')" />
                        </div>
                    </div>

                    <div class="row">
                        <div class="mb-3 col-md-12">
                            <x-label :value="__('File .pdf')" for="pfile" />
                            <x-input :data="['file', 'pfile']" type="file" class="" required accept=".pdf" />
                            <x-invalid :value="__('File harus dipilih')" />
                        </div>
                    </div>

                    <div class="row g-2">
                        <div class="col-md-12 text-end">
                            <span class="btn btn-lighter me-2" data-bs-dismiss="modal">Batal</span>
                            <button type="submit" class="btn btn-info submit">
                                SIMPAN
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="view" role="dialog" aria-labelledby="myLargeModalLabelc" aria-hidden="true" tabindex="-1">
    <div class="modal-dialog modal-lg  @mobile() mx-0 @endmobile()">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myLargeModalLabelc">
                    judul
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
            </div>
            <div class="modal-body @mobile() px-0 @endmobile()">
                <iframe
                    src=""
                    class="viewer"
                    frameborder="0"
                    width="100%"
                    height="400">
                </iframe>
            </div>
        </div>
    </div>
</div>

<form class="" novalidate="" method="POST"
    action="{{ route('lampiran.delete') }}" id="del-form">
    @csrf
    <input type="hidden" class="delete" name="uuid" value="">
</form>

<form class="" novalidate="" method="POST"
    action="{{ route('pengajuan.send') }}" id="kirim-form">
    @csrf
    <input type="hidden" name="uuid" value="{{ $data->uuid }}">
</form>

<form class="" novalidate="" method="POST"
    action="{{ route('pengajuan.delete') }}" id="hapus-form">
    @csrf
    <input type="hidden" name="uuid" value="{{ $data->uuid }}">
</form>
