<div class="modal fade" id="alasan" role="dialog" aria-labelledby="myLargeModalLabelc" aria-hidden="true" data-bs-backdrop="static" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myLargeModalLabelc">
                    Tolak Dokumen Lampiran
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
            </div>
            <div class="modal-body">
                <form class="" novalidate="" method="POST" enctype="multipart/form-data"
                    action="{{ route('kecamatan.lampiran.tolak') }}" id="tolak-form">
                    @csrf
                    <input type="hidden" class="uuid" name="uuid" value="">
                    <div class="row">
                        <div class="mb-3 col-md-12">
                            <x-label :value="__('Alasan penolakan')" for="value" />
                            <x-textarea :data="['catatan', 'value']" rows="3" required />
                            <x-invalid :value="__('Alasan penolakan harus diisi')" />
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

<div class="modal fade" id="aksi" role="dialog" aria-labelledby="myLargeModalLabelc" aria-hidden="true" data-bs-backdrop="static" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myLargeModalLabelc">
                    Status Pengajuan Rekomendasi
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
            </div>
            <div class="modal-body">
                <form class="" novalidate="" method="POST" enctype="multipart/form-data"
                    action="{{ route('kecamatan.rekom.aksi') }}" id="denied">
                    @csrf
                    <input type="hidden" class="uuid" name="uuid" value="{{ $data->uuid }}">
                    <div class="row">
                        <div class=" col-md-12">
                            <x-label :value="__('Status')" />
                        </div>

                        <div class="form-radio-secondary  col-6 mb-2">
                            <input type="radio" id="checkp" name="status" value="diperiksa" class="form-check-input" @if ($data->status == 'diperiksa') checked @endif required>
                            <label class="form-check-label text-body" for="checkp">Diperiksa </label>
                        </div>


                        <div class="form-radio-secondary col-6 mb-2">
                            <input type="radio" id="checkbaik" name="status" value="revisi" class="form-check-input " @if ($data->status == 'revisi') checked @endif required>
                            <label class="form-check-label text-body" for="checkbaik">Revisi </label>
                        </div>

                        <div class="form-radio-secondary  col-6">
                            <input type="radio" id="checksetuju" name="status" value="setuju" class="form-check-input" @if ($data->status == 'disetujui') checked @endif required>
                            <label class="form-check-label text-body" for="checksetuju">Setuju </label>
                            <x-invalid :value="__('Status harus dipilih')" />
                        </div>


                        <div class="form-radio-secondary col-6">
                            <input type="radio" id="checktolak" name="status" value="tolak" class="form-check-input " @if ($data->status == 'ditolak') checked @endif required>
                            <label class="form-check-label text-danger" for="checktolak">Tolak </label>

                        </div>

                    </div>
                    <div class="row mt-3">
                        <div class="mb-3 col-md-12">
                            <x-label :value="__('Catatan')" for="value2" />
                            <x-textarea :data="['catatan', 'value2']" :value="$data->catatan" rows="3" />
                            <x-invalid :value="__('Catatan harus diisi')" />
                        </div>
                    </div>

                    <div class="row g-2">
                        <div class="col-md-12 text-end">
                            <span class="btn btn-light me-2" data-bs-dismiss="modal">Batal</span>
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

<div class="modal fade" id="checkmod" role="dialog" aria-labelledby="myLargeModalLabelc" aria-hidden="true" tabindex="-1">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myLargeModalLabelc">
                    Checklist Lampiran Pengajuan Rekomendasi
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
            </div>
            <div class="modal-body">
                <form class="" novalidate="" method="POST"
                    action="{{ route('kecamatan.chk.save') }}" id="checklist-form">
                    @csrf

                    <div id="checklist">
                        <label class="form-check form-checkbox-danger form-check-label mb-2">
                            <input type="checkbox" class="form-check-input" disabled>
                            <span class="placeholder col-10 placeholder-lg"></span>
                        </label>
                        <label class="form-check form-checkbox-danger form-check-label mb-2">
                            <input type="checkbox" class="form-check-input" disabled>
                            <span class="placeholder col-8 placeholder-lg"></span>
                        </label>
                        <label class="form-check form-checkbox-danger form-check-label mb-2">
                            <input type="checkbox" class="form-check-input" disabled>
                            <span class="placeholder col-7 placeholder-lg"></span>
                        </label>
                        <label class="form-check form-checkbox-danger form-check-label mb-2">
                            <input type="checkbox" class="form-check-input" disabled>
                            <span class="placeholder col-5 placeholder-lg"></span>
                        </label>
                        <label class="form-check form-checkbox-danger form-check-label mb-2">
                            <input type="checkbox" class="form-check-input" disabled>
                            <span class="placeholder col-9 placeholder-lg"></span>
                        </label>
                        <label class="form-check form-checkbox-danger form-check-label mb-2">
                            <input type="checkbox" class="form-check-input" disabled>
                            <span class="placeholder col-11 placeholder-lg"></span>
                        </label>
                        <label class="form-check form-checkbox-danger form-check-label mb-2">
                            <input type="checkbox" class="form-check-input" disabled>
                            <span class="placeholder col-4 placeholder-lg"></span>
                        </label>
                    </div>

                    <div class="row mt-3">
                        <div class="mb-2 col-md-12">
                            <label class="form-label mb-1" for="ct">
                                Catatan
                            </label>
                            <textarea name="catatan" class="form-control text-dark" rows="5" id="ct"></textarea>
                        </div>
                    </div>

                    <div class="row g-2">
                        <div class="col-md-12 text-end">
                            {{-- <span class="btn btn-lighter me-2" data-bs-dismiss="modal">Tutup</span> --}}

                            <span class="btn btn-warning chk-reset float-start">
                                Reset Checklist
                            </span>
                            <span class="btn btn-light" data-bs-dismiss="modal">Tutup</span>

                            {{-- <button type="submit" class="btn btn-info submit">
                                SIMPAN
                            </button> --}}
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="cek" role="dialog" aria-labelledby="myLargeModalLabel1" aria-hidden="true" tabindex="-1">
    <div class="modal-dialog  modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myLargeModalLabel1">
                    Cetak / Download Checklist
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
            </div>
            <div class="modal-body mb-2 pt-0">
                <form class="needs-validation" novalidate method="POST"
                    action="{{ route('kecamatan.rekom.checklist') }}" id="cek-form">
                    @csrf
                    <input type="hidden" name="uuid" class="uuid" value="{{ $data->uuid }}">

                    <div class="row mb-2 mt-1">
                        <x-label :value="__('Verifikator 1')" />
                        <div class="col-md-12 mb-1 input-group input-group-sm">
                            <label class="input-group-text min-width-100" for="nama-0">Nama</label>
                            <x-input :data="['data[0][nama]', 'nama2-0']" type="text" />
                            <x-invalid :value="__('Nama harus diisi')" />
                        </div>
                        <div class="col-md-12 mb-1 input-group input-group-sm">
                            <label class="input-group-text min-width-100" for="jabatan-0">Jabatan</label>
                            <x-input :data="['data[0][jabatan]', 'jabatan2-0']" type="text" />
                            <x-invalid :value="__('Jabatan harus diisi')" />
                        </div>
                        <div class="col-md-12 input-group input-group-sm">
                            <label class="input-group-text min-width-100" for="nip-0">NIP</label>
                            <x-input :data="['data[0][nip]', 'nip2-0']" type="text" />
                            <x-invalid :value="__('NIP harus diisi')" />
                        </div>
                    </div>

                    <div class="row mb-2">
                        <x-label :value="__('Verifikator 2')" />
                        <div class="col-md-12 mb-1 input-group input-group-sm">
                            <label class="input-group-text min-width-100" for="nama-1">Nama</label>
                            <x-input :data="['data[1][nama]', 'nama2-1']" type="text" />
                            <x-invalid :value="__('Nama harus diisi')" />
                        </div>
                        <div class="col-md-12 mb-1 input-group input-group-sm">
                            <label class="input-group-text min-width-100" for="jabatan-1">Jabatan</label>
                            <x-input :data="['data[1][jabatan]', 'jabatan2-1']" type="text" />
                            <x-invalid :value="__('Jabatan harus diisi')" />
                        </div>
                        <div class="col-md-12 input-group input-group-sm">
                            <label class="input-group-text min-width-100" for="nip-1">NIP</label>
                            <x-input :data="['data[1][nip]', 'nip2-1']" type="text" />
                            <x-invalid :value="__('NIP harus diisi')" />
                        </div>
                    </div>
                    <div class="row mb-3" id="3rd2">
                        <x-label :value="__('Verifikator 3')" />
                        <div class="col-md-12 mb-1 input-group input-group-sm">
                            <label class="input-group-text min-width-100" for="nama-2">Nama</label>
                            <x-input :data="['data[2][nama]', 'nama2-2']" type="text" />
                            <x-invalid :value="__('Nama harus diisi')" />
                        </div>
                        <div class="col-md-12 mb-1 input-group input-group-sm">
                            <label class="input-group-text min-width-100" for="jabatan-2">Jabatan</label>
                            <x-input :data="['data[2][jabatan]', 'jabatan2-2']" type="text" />
                            <x-invalid :value="__('Jabatan harus diisi')" />
                        </div>
                        <div class="col-md-12 input-group input-group-sm">
                            <label class="input-group-text min-width-100" for="nip-2">NIP</label>
                            <x-input :data="['data[2][nip]', 'nip2-2']" type="text" />
                            <x-invalid :value="__('NIP harus diisi')" />
                        </div>
                    </div>
                    <div class="row g-2">
                        <div class="col-md-12 text-end">
                            <button type="submit" class="btn btn-info" id="check-download"> <i class="uil-down-arrow"></i> Download </button>
                            <button type="submit" class="btn btn-info" id="checklist-print"> <i class="uil-print"></i> Cetak </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>



<div class="modal fade " id="cetak" role="dialog" aria-labelledby="myLargeModalLabel1" aria-hidden="true" tabindex="-1">
    <div class="modal-dialog  modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myLargeModalLabel1">
                    Cetak / Download Surat Rekomendasi
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
            </div>
            <div class="modal-body mb-2 pt-0">
                <ul class="nav nav-tabs nav-bordered nav-justified mb-3 border-0">
                    <li class="nav-item">
                        <a href="#home-b1" data-bs-toggle="tab" aria-expanded="false" class="nav-link active">
                            <span class="d-md-none d-block">Tanda Tangan Basah</span>
                            <span class="d-none d-md-block fw-semibold">Tanda Tangan Basah</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#profile-b1" data-bs-toggle="tab" aria-expanded="true" class="nav-link ">
                            <span class="d-md-none d-block">TTE / Srikandi</span>
                            <span class="d-none d-md-block  fw-semibold">TTE / Srikandi</span>
                        </a>
                    </li>
                </ul>

                <div class="tab-content">
                    <div class="tab-pane show active" id="home-b1">
                        <div class="row">
                            <div class="col-md-12">
                                <form class="needs-validation" novalidate method="POST"
                                    action="{{ route('kecamatan.rekom.print.ttd') }}" id="cetak-form">
                                    @csrf
                                    <input type="hidden" name="uuid" class="uuid" value="{{ $data->uuid }}">

                                    <div class="row mb-2">
                                        <x-label :value="__('Verifikator 1')" />
                                        <div class="col-md-12 mb-1 input-group input-group-sm">
                                            <label class="input-group-text min-width-100" for="nama-0">Nama</label>
                                            <x-input :data="['data[0][nama]', 'nama-0']" type="text" />
                                            <x-invalid :value="__('Nama harus diisi')" />
                                        </div>
                                        <div class="col-md-12 mb-1 input-group input-group-sm">
                                            <label class="input-group-text min-width-100" for="jabatan-0">Jabatan</label>
                                            <x-input :data="['data[0][jabatan]', 'jabatan-0']" type="text" />
                                            <x-invalid :value="__('Jabatan harus diisi')" />
                                        </div>
                                        <div class="col-md-12 input-group input-group-sm">
                                            <label class="input-group-text min-width-100" for="nip-0">NIP</label>
                                            <x-input :data="['data[0][nip]', 'nip-0']" type="text" />
                                            <x-invalid :value="__('NIP harus diisi')" />
                                        </div>
                                    </div>

                                    <div class="row mb-2">
                                        <x-label :value="__('Verifikator 2')" />
                                        <div class="col-md-12 mb-1 input-group input-group-sm">
                                            <label class="input-group-text min-width-100" for="nama-1">Nama</label>
                                            <x-input :data="['data[1][nama]', 'nama-1']" type="text" />
                                            <x-invalid :value="__('Nama harus diisi')" />
                                        </div>
                                        <div class="col-md-12 mb-1 input-group input-group-sm">
                                            <label class="input-group-text min-width-100" for="jabatan-1">Jabatan</label>
                                            <x-input :data="['data[1][jabatan]', 'jabatan-1']" type="text" />
                                            <x-invalid :value="__('Jabatan harus diisi')" />
                                        </div>
                                        <div class="col-md-12 input-group input-group-sm">
                                            <label class="input-group-text min-width-100" for="nip-1">NIP</label>
                                            <x-input :data="['data[1][nip]', 'nip-1']" type="text" />
                                            <x-invalid :value="__('NIP harus diisi')" />
                                        </div>
                                    </div>
                                    <div class="row mb-2" id="3rd">
                                        <x-label :value="__('Verifikator 3')" />
                                        <div class="col-md-12 mb-1 input-group input-group-sm">
                                            <label class="input-group-text min-width-100" for="nama-2">Nama</label>
                                            <x-input :data="['data[2][nama]', 'nama-2']" type="text" />
                                            <x-invalid :value="__('Nama harus diisi')" />
                                        </div>
                                        <div class="col-md-12 mb-1 input-group input-group-sm">
                                            <label class="input-group-text min-width-100" for="jabatan-2">Jabatan</label>
                                            <x-input :data="['data[2][jabatan]', 'jabatan-2']" type="text" />
                                            <x-invalid :value="__('Jabatan harus diisi')" />
                                        </div>
                                        <div class="col-md-12 input-group input-group-sm">
                                            <label class="input-group-text min-width-100" for="nip-2">NIP</label>
                                            <x-input :data="['data[2][nip]', 'nip-2']" type="text" />
                                            <x-invalid :value="__('NIP harus diisi')" />
                                        </div>
                                    </div>
                                    <div class="row g-2">
                                        <div class="col-md-12 text-end">
                                            {{-- <button type="button" class="btn btn-secondary me-2 add-ver float-start"> <i class="uil-plus"></i> Verifikator</button> --}}
                                            {{-- <div class="btn-group"> --}}
                                            <button type="submit" class="btn btn-info" id="ttd"> <i class="uil-down-arrow"></i> Download </button>
                                            <button type="submit" class="btn btn-info" id="ttd-print"> <i class="uil-print"></i> Cetak </button>
                                            {{-- </div> --}}
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane " id="profile-b1">
                        <div class="row">
                            {{-- <div class=" col-md-12">

                            </div> --}}
                            <div class="col-md-12">
                                <div class="alert alert-info text-bg-info border-0 mb-4 ">
                                    <ul class="mb-0 ps-2">
                                        <li class="mb-1">Gunakan file .docx yang didownload untuk registrasi surat keluar pada aplikasi Srikandi.</b></li>
                                        {{-- <li class="mb-1">Data bisa diedit dengan aplikasi office jika ada kesalahan.</li> --}}
                                        <li class="mb-1">Variabel pada dokumen akan terisi sendiri ketika diupload ke aplikasi srikandi.</li>
                                        {{-- <li class="mb-1">Dengan menyentang <b>Selesai</b>, status pengajuan akan diubah menjadi <b>Selesai</b> pada saat upload file berhasil</li>
                                        <li class="mb-1">Pengajuan yang berstatus <b>Selesai</b> tidak bisa diubah lagi. </li> --}}
                                    </ul>
                                </div>
                                {{-- <div class="mb-4">
                                    Gunakan file .docx yang didownload untuk registrasi surat keluar pada aplikasi Srikandi.
                                </div> --}}
                                <form id="tte-form">
                                    @csrf
                                    <input type="hidden" name="uuid" class="uuid" value="{{ $data->uuid }}">
                                    <div class="row g-2">
                                        <div class="col-md-12 text-end">
                                            {{-- <button type="button" class="btn btn-outline-light me-2" data-bs-dismiss="modal">Tutup</button> --}}
                                            <button type="submit" class="btn btn-info" id="tte">
                                                <i class="uil-down-arrow"></i> Download
                                            </button>
                                        </div>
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


<div class="modal fade" id="upload" role="dialog" aria-labelledby="myLargeModalLabel2" aria-hidden="true" data-bs-backdrop="static" tabindex="-1">
    <div class="modal-dialog ">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myLargeModalLabel2">
                    Upload Surat Rekomendasi
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
            </div>
            <div class="modal-body">
                <form class="" novalidate="" method="POST" enctype="multipart/form-data"
                    action="{{ route('kecamatan.rekom.upload') }}" id="upload-form">
                    @csrf
                    <input type="hidden" class="uuid" name="uuid" value="{{ $data->uuid }}">
                    <div class="row">
                        <div class=" col-md-12">
                            <div class="alert alert-info text-bg-info border-0">
                                <ul class="mb-0 ps-2">
                                    <li class="mb-1">File harus berformat <b>.pdf</b></li>
                                    <li class="mb-1">Ukuran file maksimal 500 Kb</li>
                                    <li class="mb-1">Jika mengupload file hasil scan, pastikan hasil scan jelas</li>
                                    {{-- <li class="mb-1">Dengan menyentang <b>Selesai</b>, status pengajuan akan diubah menjadi <b>Selesai</b> pada saat upload file berhasil</li>
                                    <li class="mb-1">Pengajuan yang berstatus <b>Selesai</b> tidak bisa diubah lagi. </li> --}}
                                </ul>
                            </div>
                        </div>
                        <div class="mb-3 col-md-12">
                            <x-label :value="__('File Surat Rekomendasi')" for="file2" />
                            <x-input :data="['file', 'file2']" type="file" accept=".pdf" required />
                            <x-invalid :value="__('File harus diisi')" />
                        </div>
                        {{-- <div class="mb-3 col-md-12">
                            <x-label :value="__('Status Pengajuan')" for="selesai" /><br>
                            <input name="status" type="checkbox" class="form-check-input" id="selesai">
                            <label class="form-check-label ms-1" for="selesai"> Selesai</label>
                        </div> --}}

                        <div class="row g-2">
                            <div class="col-md-12 text-end">
                                <button type="button" class="btn btn-outline-light me-2" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-info upload-button">
                                    <i class="uil uil-upload"></i> Upload
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<form class="" novalidate="" method="POST"
    action="{{ route('kecamatan.lampiran.terima') }}" id="terima-form">
    @csrf
    <input type="hidden" class="uuid" name="uuid" value="">
</form>

<form novalidate="" method="POST"
    action="{{ route('kecamatan.lampiran.reset') }}" id="reset-lampiran">
    @csrf
    <input type="hidden" class="uuid" name="uuid" value="">
</form>

<form class="" novalidate="" method="POST"
    action="{{ route('kecamatan.rekom.setuju') }}" id="yes-form">
    @csrf
    <input type="hidden" class="uuid" name="uuid" value="{{ $data->uuid }}">
</form>

<form novalidate="" method="POST"
    action="{{ route('kecamatan.rekom.reset') }}" id="reset-form">
    @csrf
    <input type="hidden" class="uuid" name="uuid" value="{{ $data->uuid }}">
</form>

<form class="" novalidate="" method="POST"
    action="{{ route('kecamatan.rekom.selesai') }}" id="fin-form">
    @csrf
    <input type="hidden" class="uuid" name="uuid" value="{{ $data->uuid }}">
</form>
