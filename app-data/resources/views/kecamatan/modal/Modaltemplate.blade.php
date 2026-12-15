<div class="modal fade" id="create" role="dialog" aria-labelledby="myLargeModalLabel1" aria-hidden="true" data-bs-backdrop="static" tabindex="-1">
    <div class="modal-dialog modal-xlg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myLargeModalLabel1">
                    Tambah template pengajuan
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
            </div>
            <div class="modal-body">
                <form class="" novalidate="" method="POST"
                    action="{{ route('kecamatan.template.create') }}" id="create-form">
                    @csrf
                    <div class="row">
                        <div class="mb-3 col-md-7">
                            <x-label :value="__('Sumber Dana')" for="sumberdana" />
                            <select class="form-control select6 custom-select c-dana" data-toggle="select2" name="sumberdana" required id="sda">
                                @foreach ($sd as $d)
                                    <option value="{{ $d->id }}">{{ $d->singkat }} - {{ $d->nama }} </option>
                                @endforeach
                            </select>
                            <x-invalid :value="__('Sumber dana harus diisi/dipilih')" />
                        </div>
                        <div class="mb-3 col-md-5">
                            <x-label :value="__('Master Template')" for="file" />
                            <select class="form-control c-template select5 custom-select" data-toggle="select2" name="file" id="file" required>
                                <option></option>
                                @foreach (getTemplate() as $d)
                                    <option value="{{ $d->uuid }}">{{ $d->nama }}</option>
                                @endforeach
                            </select>
                            <x-invalid :value="__('Master template harus dipilih')" />
                        </div>
                    </div>

                    <div class="row">
                        <div class="mb-3 col-md-12">
                            <x-label :value="__('Dokumen Lampiran')" />
                            <div id="upload">
                                <div class="input-group mb-1">
                                    <input type="text" class="form-control form-sm" name="nama_laporan[]" placeholder="Nama dokumen / file lampiran..."
                                        required>
                                    <span class="btn btn-secondary plus">
                                        <i class="mdi mdi-plus"></i>
                                    </span>
                                    <x-invalid :value="__('Dokumen lampiran tidak boleh kosong')" />
                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="mb-3 col-md-12">
                            <label for="paragrafatas" class="form-label mb-1">Isi Paragraf 1 <span class="text-muted small">(bagian atas)</span></label>
                            <x-textarea :data="['paragrafatas', 'paragrafatas']" required style="height: 120px;" />
                            <x-invalid :value="__('Paragraf harus diisi')" />
                        </div>

                    </div>

                    <div class="row">
                        <div class="mb-3 col-md-12">
                            <label for="paragrafbawah" class="form-label mb-1">Isi Paragraf 2 <span class="text-muted small">(bagian bawah)</span></label>
                            <x-textarea :data="['paragrafbawah', 'paragrafbawah']" required style="height: 120px;" />
                            <x-invalid :value="__('Paragraf harus diisi')" />
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer form">
                <button type="button" class="btn btn-outline-light me-2" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-info create-button">
                    SIMPAN
                </button>
            </div>
        </div>
    </div>
</div>
{{-- ------------------------------------------------------------------------------------------------------------------------------------- --}}
<div id="upload-hidden" class="d-none">
    <div class="input-group mb-1">
        <input type="text" class="form-control form-sm" name="nama_laporan[]" placeholder="Nama dokumen / file lampiran..." required>
        <span class="btn btn-light border text-secondary reset">
            <i class="mdi mdi-close"></i>
        </span>
        <x-invalid :value="__('Dokumen lampiran tidak boleh kosong')" />
    </div>
</div>

<div class="modal fade" id="edit" role="dialog" aria-labelledby="myLargeModalLabel1" aria-hidden="true" data-bs-backdrop="static" tabindex="-1">
    <div class="modal-dialog modal-xlg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myLargeModalLabel1">
                    Edit template pengajuan
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
            </div>
            <div class="modal-body">
                <form class="" novalidate="" method="POST"
                    action="{{ route('kecamatan.template.update') }}" id="edit-form">
                    @csrf
                    <input type="hidden" value="" class="e-id" name="uuid">
                    <div class="row">
                        <div class="mb-3 col-md-7">
                            <x-label :value="__('Sumber Dana')" for="namax" />
                            <x-input :data="['nama', 'namax']" type="text" class="e-name" readonly />
                        </div>

                        <div class="mb-3 col-md-5">
                            <x-label :value="__('Master Template')" for="filex" />
                            <select class="form-control e-template custom-select select1" data-toggle="select2" name="file" id="filex" required>
                                <option value="" selected="selected" disabled="disabled">
                                    Pilih master template
                                </option>
                                @foreach (getTemplate() as $d)
                                    <li>
                                        <option value="{{ $d->uuid }}">{{ $d->nama }}</option>
                                    </li>
                                @endforeach
                            </select>
                            <x-invalid :value="__('Master template harus dipilih')" />
                        </div>
                    </div>

                    <div class="row">
                        <div class="mb-3 col-md-12">
                            <x-label :value="__('Dokumen Lampiran')" />
                            <div id="edit-template">

                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="mb-3 col-md-12">
                            <label for="paragrafatasx" class="form-label mb-1">Isi Paragraf 1 <span class="text-muted small">(bagian atas)</span></label>
                            <x-textarea :data="['paragrafatas', 'paragrafatasx']" required style="height: 80px;" class="e-p1" />
                            <x-invalid :value="__('Paragraf harus diisi')" />
                        </div>
                    </div>

                    <div class="row">
                        <div class="mb-3 col-md-12">
                            <label for="paragrafbawahx" class="form-label mb-1">Isi Paragraf 2 <span class="text-muted small">(bagian bawah)</span></label>
                            <x-textarea :data="['paragrafbawah', 'paragrafbawahx']" required style="height: 80px;" class="e-p2" />
                            <x-invalid :value="__('Paragraf harus diisi')" />
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer form">
                <button type="button" class="btn btn-outline-light me-2" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-info update-button">
                    SIMPAN
                </button>
            </div>
        </div>
    </div>
</div>




<div class="modal fade" id="eye" role="dialog" aria-labelledby="modal3" aria-hidden="true" data-bs-backdrop="static" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="modal3">
                    Preview template
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
            </div>

            <div class="modal-body">
                <button class="btn btn-sm btn-secondary ps-1 pe-1 font-12" id="refresh">
                    Muat ulang
                </button>
                <div class="iframe-container">
                    <iframe src="" allow="autoplay" style="width:100%;" id="preview"></iframe>
                </div>

            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="sample" role="dialog" aria-labelledby="myLargeModalLabel1" aria-hidden="true" data-bs-backdrop="static" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myLargeModalLabel3">
                    Contoh template pengajuan
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
            </div>
            <div class="modal-body">
                <form>
                    <div class="row">
                        <div class="mb-3 col-md-7">
                            <x-label :value="__('Sumber Dana')" for="sumberdana" />
                            <select class="form-control select2 custom-select" data-toggle="select2">
                                <option value="" disabled="disabled">
                                    Pilih Sumber Dana
                                </option>
                                @foreach ($sd as $d)
                                    <option value="{{ $d->uuid }}" @if ($d->singkat == 'DD') selected="selected" @endif>{{ $d->singkat }} - {{ $d->nama }} </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3 col-md-5">
                            <x-label :value="__('Master Template')" for="file" />
                            <select class="form-control select2 custom-select" data-toggle="select2">
                                <option value="" disabled="disabled">
                                    Pilih master template
                                </option>
                                @foreach (getTemplate() as $d)
                                    <li>
                                        <option value="{{ $d->uuid }}" selected="selected">{{ $d->nama }}</option>
                                    </li>
                                @endforeach
                            </select>
                        </div>
                    </div>


                    <div class="row">
                        <div class="mb-3 col-md-12">
                            <x-label :value="__('Dokumen Lampiran')" />
                            <div>
                                <div class="input-group mb-1">
                                    <span class="btn btn-light border text-secondary plus">
                                        <i class="mdi mdi-plus"></i>
                                    </span>
                                    <input type="text" class="form-control form-sm" value="Pernyataan tanggung jawab belanja">
                                    <span class="btn bg-trans border-trans"> <i class="mdi mdi-close text-trans "></i> </span>
                                    <x-invalid :value="__('')" />
                                </div>
                                <div class="input-group mb-1">
                                    <span class="btn btn-light border text-secondary plus">
                                        <i class="mdi mdi-plus"></i>
                                    </span>
                                    <input type="text" class="form-control form-sm" value="Dokumentasi kegiatan pengadaan barang/jasa">
                                    <span class="btn btn-light border text-secondary reset">
                                        <i class="mdi mdi-close"></i>
                                    </span>
                                    <x-invalid :value="__('')" />
                                </div>
                                <div class="input-group mb-1">
                                    <span class="btn btn-light border text-secondary plus">
                                        <i class="mdi mdi-plus"></i>
                                    </span>
                                    <input type="text" class="form-control form-sm" value="Bukti pengeluaran atau belanja">
                                    <span class="btn btn-light border text-secondary reset">
                                        <i class="mdi mdi-close"></i>
                                    </span>
                                    <x-invalid :value="__('')" />
                                </div>
                                <div class="input-group mb-1">
                                    <span class="btn btn-light border text-secondary plus">
                                        <i class="mdi mdi-plus"></i>
                                    </span>
                                    <input type="text" class="form-control form-sm" value="Laporan Perkembangan Pelaksanaan Kegiatan dan Anggaran">
                                    <span class="btn btn-light border text-secondary reset">
                                        <i class="mdi mdi-close"></i>
                                    </span>
                                    <x-invalid :value="__('')" />
                                </div>
                                <div class="input-group mb-1">
                                    <span class="btn btn-light border text-secondary plus">
                                        <i class="mdi mdi-plus"></i>
                                    </span>
                                    <input type="text" class="form-control form-sm" value="Bukti penerimaan barang/jasa di lokasi kegiatan">
                                    <span class="btn btn-light border text-secondary reset">
                                        <i class="mdi mdi-close"></i>
                                    </span>
                                    <x-invalid :value="__('')" />
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="mb-3 col-md-12">
                            <label for="paragrafatas" class="form-label mb-1">Isi Paragraf 1 <span class="text-muted small">(bagian atas)</span></label>
                            <textarea name="paragrafatas" id="paragrafatasx" class="form-control text-dark e-p1" style="height: 120px;" required="required">Berdasarkan ketentuan Pasal 69 ayat (5) Peraturan Bupati Ponorogo Nomor 43 Tahun 2020 tentang Perubahan Atas Peraturan Bupati Ponorogo Nomor 74 Tahun 2018 tentang Pengelolaan Keuangan Desa, bahwa dalam pengajuan SPP Definitif perlu rekomendasi persetujuan dari Camat. Dalam memberikan persetujuan dimaksud Camat memastikan pencairan yang diajukan telah memenuhi persyaratan dan sesuai dengan peruntukannya yang dituangkan dalam rekomendasi Camat.
Sehubungan hal tersebut, setelah kami lakukan penelitian kelengkapan dokumen persyaratan pencairan SPP Definitif, sebagai berikut :</textarea>
                        </div>
                    </div>

                    <div class="row">
                        <div class="mb-3 col-md-12">
                            <label for="paragrafbawah" class="form-label mb-1">Isi Paragraf 2 <span class="text-muted small">(bagian bawah)</span></label>
                            <textarea name="paragrafbawah" id="paragrafbawahx" class="form-control text-dark e-p2" style="height: 120px;" required="required">Hasil penelitian terhadap kelengkapan persyaratan sebagaimana tersebut di atas telah memenuhi persyaratan, maka permintaan pencairan SPP Definitif Nomor : ${nomor_spp} untuk Desa ${nama_desa} Kecamatan ${kec_nama} disetujui untuk dilakukan pencairan.
Demikian untuk menjadikan maklum dan digunakan sebagaimana mestinya.</textarea>
                        </div>
                    </div>



                    {{-- <div class="row g-2">
                        <div class="col-md-12 text-end">
                            <button type="button" class="btn btn-lighter me-2" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-info create-button">
                                SIMPAN
                            </button>
                        </div>
                    </div> --}}
                </form>
            </div>
        </div>
    </div>
</div>


<form class="" novalidate="" method="POST"
    action="{{ route('kecamatan.template.delete') }}" id="del-form">
    @csrf
    <input type="hidden" class="d-id" name="uuid" value="">
</form>
