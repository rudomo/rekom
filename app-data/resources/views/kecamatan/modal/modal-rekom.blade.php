<div class="modal fade" id="view" role="dialog" aria-labelledby="myLargeModalLabel1" aria-hidden="true" tabindex="-1">
    <div class="modal-dialog modal-xlg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myLargeModalLabel1">
                    Detail Pengajuan Rekomendasi
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
            </div>
            <div class="modal-body">

                <div class="alert alert-warning d-none" role="alert" id="catatan">
                    <strong>Catatan:</strong>
                    <br>
                    <span class="alert-body"></span>
                </div>

                <div class="row mb-2">
                    <div class=" col-md-3 fw-bold">
                        Status
                    </div>
                    <div class="col-md-9 status">

                    </div>
                </div>
                {{-- <div class="row mb-2">
                    <div class=" col-md-3 fw-bold ">
                        Catatan
                    </div>
                    <div class="col-md-9 catat fw-semibold text-danger">

                    </div>
                </div> --}}
                <div class="row mb-2">
                    <div class=" col-md-3 fw-bold">
                        Tanggal Pengajuan
                    </div>
                    <div class="col-md-9 tanggal">

                    </div>
                </div>
                <div class="row mb-2">
                    <div class=" col-md-3 fw-bold">
                        Desa
                    </div>
                    <div class="col-md-9 desa fw-bold">

                    </div>
                </div>
                <div class="row mb-2">
                    <div class=" col-md-3 fw-bold">
                        Pemohon/PKA
                    </div>
                    <div class="col-md-9 pka">

                    </div>
                </div>
                <div class="row mb-2">
                    <div class=" col-md-3 fw-bold">
                        Nomor HP/Whatsapp PKA
                    </div>
                    <div class="col-md-9 hp">

                    </div>
                </div>
                <div class="row mb-2">
                    <div class=" col-md-3 fw-bold">
                        Nama/Uraian Pengajuan
                    </div>
                    <div class="col-md-9 nama">

                    </div>
                </div>

                <div class="row mb-2">
                    <div class="col-md-3 fw-bold">
                        Nomor SPP
                    </div>
                    <div class="col-md-9 nomor">

                    </div>
                </div>

                <div class="row mb-2">
                    <div class="col-md-3 fw-bold">
                        Sumber Dana
                    </div>
                    <div class="col-md-9 sumberdana">

                    </div>
                </div>


                <div class="row mb-2">
                    <div class="col-md-3 fw-bold">
                        Bidang Kegiatan
                    </div>
                    <div class="col-md-9 bidang">

                    </div>
                </div>


                <div class="row mb-2">
                    <div class="col-md-3 fw-bold">
                        Nilai
                    </div>
                    <div class="col-md-9 nilai">
                    </div>
                </div>

                <div class="row mb-2">
                    <div class="col-md-3 fw-bold">
                        Terbilang
                    </div>
                    <div class="col-md-9 terbilang text-capitalize">
                    </div>
                </div>

                <div class="row mb-2">
                    <div class="col-md-3 fw-bold">
                        Dokumen Lampiran
                    </div>
                    <div class="col-md-9 berkas">

                    </div>

                </div>

                <div class="mb-3" id="daftar_lampiran">

                </div>
            </div>
            <div class="modal-footer form">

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
                        <a href="#profile-b1" data-bs-toggle="tab" aria-expanded="true" class="nav-link">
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
                                    <input type="hidden" name="uuid" class="uuid">

                                    <div class="row mb-2">
                                        <x-label :value="__('Verifikator 1')" />
                                        <div class="col-md-12 mb-1 input-group input-group-sm">
                                            <label class="input-group-text min-width-100" for="nama-0">Nama</label>
                                            <x-input :data="['data[0][nama]', 'nama-0']" type="text" required />
                                            <x-invalid :value="__('Nama harus diisi')" />
                                        </div>
                                        <div class="col-md-12 mb-1 input-group input-group-sm">
                                            <label class="input-group-text min-width-100" for="jabatan-0">Jabatan</label>
                                            <x-input :data="['data[0][jabatan]', 'jabatan-0']" type="text" required />
                                            <x-invalid :value="__('Jabatan harus diisi')" />
                                        </div>
                                        <div class="col-md-12 input-group input-group-sm">
                                            <label class="input-group-text min-width-100" for="nip-0">NIP</label>
                                            <x-input :data="['data[0][nip]', 'nip-0']" type="text" required />
                                            <x-invalid :value="__('NIP harus diisi')" />
                                        </div>
                                    </div>

                                    <div class="row mb-2">
                                        <x-label :value="__('Verifikator 2')" />
                                        <div class="col-md-12 mb-1 input-group input-group-sm">
                                            <label class="input-group-text min-width-100" for="nama-1">Nama</label>
                                            <x-input :data="['data[1][nama]', 'nama-1']" type="text" required />
                                            <x-invalid :value="__('Nama harus diisi')" />
                                        </div>
                                        <div class="col-md-12 mb-1 input-group input-group-sm">
                                            <label class="input-group-text min-width-100" for="jabatan-1">Jabatan</label>
                                            <x-input :data="['data[1][jabatan]', 'jabatan-1']" type="text" required />
                                            <x-invalid :value="__('Jabatan harus diisi')" />
                                        </div>
                                        <div class="col-md-12 input-group input-group-sm">
                                            <label class="input-group-text min-width-100" for="nip-1">NIP</label>
                                            <x-input :data="['data[1][nip]', 'nip-1']" type="text" required />
                                            <x-invalid :value="__('NIP harus diisi')" />
                                        </div>
                                    </div>
                                    <div class="row mb-2" id="3rd">
                                        <x-label :value="__('Verifikator 3')" />
                                        <div class="col-md-12 mb-1 input-group input-group-sm">
                                            <label class="input-group-text min-width-100" for="nama-2">Nama</label>
                                            <x-input :data="['data[2][nama]', 'nama-2']" type="text" required />
                                            <x-invalid :value="__('Nama harus diisi')" />
                                        </div>
                                        <div class="col-md-12 mb-1 input-group input-group-sm">
                                            <label class="input-group-text min-width-100" for="jabatan-2">Jabatan</label>
                                            <x-input :data="['data[2][jabatan]', 'jabatan-2']" type="text" required />
                                            <x-invalid :value="__('Jabatan harus diisi')" />
                                        </div>
                                        <div class="col-md-12 input-group input-group-sm">
                                            <label class="input-group-text min-width-100" for="nip-2">NIP</label>
                                            <x-input :data="['data[2][nip]', 'nip-2']" type="text" required />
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
                                    <input type="hidden" name="uuid" class="uuid">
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

<div class="modal fade " id="cek" role="dialog" aria-labelledby="myLargeModalLabel1" aria-hidden="true" tabindex="-1">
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
                    <input type="hidden" name="uuid" class="uuid">

                    <div class="row mb-2 mt-1">
                        <x-label :value="__('Verifikator 1')" />
                        <div class="col-md-12 mb-1 input-group input-group-sm">
                            <label class="input-group-text min-width-100" for="nama-0">Nama</label>
                            <x-input :data="['data[0][nama]', 'nama2-0']" type="text" required />
                            <x-invalid :value="__('Nama harus diisi')" />
                        </div>
                        <div class="col-md-12 mb-1 input-group input-group-sm">
                            <label class="input-group-text min-width-100" for="jabatan-0">Jabatan</label>
                            <x-input :data="['data[0][jabatan]', 'jabatan2-0']" type="text" required />
                            <x-invalid :value="__('Jabatan harus diisi')" />
                        </div>
                        <div class="col-md-12 input-group input-group-sm">
                            <label class="input-group-text min-width-100" for="nip-0">NIP</label>
                            <x-input :data="['data[0][nip]', 'nip2-0']" type="text" required />
                            <x-invalid :value="__('NIP harus diisi')" />
                        </div>
                    </div>

                    <div class="row mb-2">
                        <x-label :value="__('Verifikator 2')" />
                        <div class="col-md-12 mb-1 input-group input-group-sm">
                            <label class="input-group-text min-width-100" for="nama-1">Nama</label>
                            <x-input :data="['data[1][nama]', 'nama2-1']" type="text" required />
                            <x-invalid :value="__('Nama harus diisi')" />
                        </div>
                        <div class="col-md-12 mb-1 input-group input-group-sm">
                            <label class="input-group-text min-width-100" for="jabatan-1">Jabatan</label>
                            <x-input :data="['data[1][jabatan]', 'jabatan2-1']" type="text" required />
                            <x-invalid :value="__('Jabatan harus diisi')" />
                        </div>
                        <div class="col-md-12 input-group input-group-sm">
                            <label class="input-group-text min-width-100" for="nip-1">NIP</label>
                            <x-input :data="['data[1][nip]', 'nip2-1']" type="text" required />
                            <x-invalid :value="__('NIP harus diisi')" />
                        </div>
                    </div>
                    <div class="row mb-3" id="3rd2">
                        <x-label :value="__('Verifikator 3')" />
                        <div class="col-md-12 mb-1 input-group input-group-sm">
                            <label class="input-group-text min-width-100" for="nama-2">Nama</label>
                            <x-input :data="['data[2][nama]', 'nama2-2']" type="text" required />
                            <x-invalid :value="__('Nama harus diisi')" />
                        </div>
                        <div class="col-md-12 mb-1 input-group input-group-sm">
                            <label class="input-group-text min-width-100" for="jabatan-2">Jabatan</label>
                            <x-input :data="['data[2][jabatan]', 'jabatan2-2']" type="text" required />
                            <x-invalid :value="__('Jabatan harus diisi')" />
                        </div>
                        <div class="col-md-12 input-group input-group-sm">
                            <label class="input-group-text min-width-100" for="nip-2">NIP</label>
                            <x-input :data="['data[2][nip]', 'nip2-2']" type="text" required />
                            <x-invalid :value="__('NIP harus diisi')" />
                        </div>
                    </div>
                    <div class="row g-2">
                        {{-- <div class="col-md-12 text-end">
                            <button type="button" class="btn btn-secondary me-2 add-ver float-start"> <i class="uil-plus"></i> Verifikator</button>
                            <div class="btn-group">
                                <button type="submit" class="btn btn-info" id="checklist"> <i class="uil-down-arrow"></i> Download </button>
                                <button type="submit" class="btn btn-info" id="checklist"> <i class="uil-print"></i> Cetak </button>
                            </div>
                        </div> --}}

                        <div class="col-md-12 text-end">
                            {{-- <button type="button" class="btn btn-secondary me-2 add-ver float-start"> <i class="uil-plus"></i> Verifikator</button> --}}
                            {{-- <div class="btn-group"> --}}
                            <button type="submit" class="btn btn-info" id="checklist"> <i class="uil-down-arrow"></i> Download </button>
                            <button type="submit" class="btn btn-info" id="checklist-print"> <i class="uil-print"></i> Cetak </button>
                            {{-- </div> --}}
                        </div>
                    </div>
                </form>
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
                    <input type="hidden" class="uuid" name="uuid" value="">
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

<div id="user" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="standard-modalLabel" aria-hidden="true">
    <div class="modal-dialog modal-m-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="standard-modalLabel">Data User / PKA</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3 text-center">
                    <img src="/images/avatar-1.jpg" class="rounded-circle avatar-xl img-thumbnail" alt="profile-image">
                </div>
                <div class="row mb-2">
                    <div class="col-3 fw-semibold">Nama</div>
                    <div class="col-9">2</div>
                </div>
                <div class="row mb-2">
                    <div class="col-3 fw-semibold">Jabatan</div>
                    <div class="col-9">3</div>
                </div>
                <div class="row mb-2">
                    <div class="col-3 fw-semibold">Desa</div>
                    <div class="col-9">4</div>
                </div>
                <div class="row mb-2">
                    <div class="col-3 fw-semibold">No. HP</div>
                    <div class="col-9">5</div>
                </div>
                <div class="row mb-2">
                    <div class="col-3 fw-semibold">Email</div>
                    <div class="col-9">6</div>
                </div>
            </div>
        </div>
    </div>
</div>

<form class="" novalidate="" method="POST"
    action="{{ route('kecamatan.rekom.selesai') }}" id="fin-form">
    @csrf
    <input type="hidden" class="uuid" name="uuid" value="">
</form>

{{-- <div class="d-none" id="3rdver">
    <x-label :value="__('Verifikator 3')" />
    <div class="col-md-12 mb-1 input-group input-group-sm">
        <label class="input-group-text min-width-100" for="nama-2">Nama</label>
        <x-input :data="['data[2][nama]', 'nama-2']" type="text" required />
        <x-invalid :value="__('Nama harus diisi')" />
    </div>
    <div class="col-md-12 mb-1 input-group input-group-sm">
        <label class="input-group-text min-width-100" for="jabatan-2">Jabatan</label>
        <x-input :data="['data[2][jabatan]', 'jabatan-2']" type="text" required />
        <x-invalid :value="__('Jabatan harus diisi')" />
    </div>
    <div class="col-md-12 input-group input-group-sm">
        <label class="input-group-text min-width-100" for="nip-2">NIP</label>
        <x-input :data="['data[2][nip]', 'nip-2']" type="text" required />
        <x-invalid :value="__('NIP harus diisi')" />
    </div>
</div>

<div class="d-none" id="3rdver2">
    <x-label :value="__('Verifikator 3')" />
    <div class="col-md-12 mb-1 input-group input-group-sm">
        <label class="input-group-text min-width-100" for="nama-2">Nama</label>
        <x-input :data="['data[2][nama]', 'nama2-2']" type="text" required />
        <x-invalid :value="__('Nama harus diisi')" />
    </div>
    <div class="col-md-12 mb-1 input-group input-group-sm">
        <label class="input-group-text min-width-100" for="jabatan-2">Jabatan</label>
        <x-input :data="['data[2][jabatan]', 'jabatan2-2']" type="text" required />
        <x-invalid :value="__('Jabatan harus diisi')" />
    </div>
    <div class="col-md-12 input-group input-group-sm">
        <label class="input-group-text min-width-100" for="nip-2">NIP</label>
        <x-input :data="['data[2][nip]', 'nip2-2']" type="text" required />
        <x-invalid :value="__('NIP harus diisi')" />
    </div>
</div> --}}
