<div class="card">
    <div class="card-body">
        <div class="page-aside-left p-0">
            <div class="d-grid rounded px-1">
                <h6 class="text-uppercase mt-0">Petunjuk
                    <div class="card-widgets float-end" style="margin-top: -5px;">
                        <a data-bs-toggle="collapse" href="#cardCollpase1" role="button" aria-expanded="false" aria-controls="cardCollpase1"><i
                                class="mdi mdi-minus"></i></a>
                    </div>
                </h6>
                <ul class="font-13 ps-2 @mobile() collapse @endmobile()" id="cardCollpase1">
                    <li class="mb-2">
                        Klik tombol <b><i class="mdi mdi-plus-circle"></i> Tambah</b> untuk pengajuan rekom baru.
                    </li>
                    <li class="mb-2">
                        Klik tombol <b><i class="uil-pen"></i></b> untuk mengedit data pengajuan rekom.
                    </li>
                    <li class="mb-2">
                        Klik tombol <b><i class="uil-upload"></i></b> untuk mengupload/mengubah file lampiran.
                    </li>
                    <li class="mb-2">
                        Klik tombol <b><i class="uil-trash-alt"></i></b> untuk menghapus pengajuan rekom.
                    </li>
                </ul>
                <hr>
            </div>
        </div>

        <div class="page-aside-right">
            <form class="needs-validation" novalidate method="POST" action="{{ route('pengajuan.store') }}" id="form">
                @csrf

                <h4 class="header-title mb-3 text-dark">DATA PENGAJUAN REKOMENDASI</h4>
                <div class="row">
                    <div class="mb-3 col-md-12 ">
                        <x-label :value="__('Nama/Uraian Pengajuan')" for="nama" />
                        <x-input :data="['nama', 'nama']" type="text" required />
                        <x-invalid :value="__('Nama pengajuan harus diisi dengan benar')" />
                    </div>
                </div>

                <div class="row">
                    <div class="mb-3 col-md-12 ">
                        {{-- @mobile()
                        <x-label :value="__('Nomor SPP')" for="nomor" />
                        @elsemobile() --}}
                        <x-label :value="__('Nomor Surat / Nomor SPP')" for="nomor" />
                        {{-- @endmobile() --}}

                        <x-input :data="['nomor', 'nomor']" type="text" required />
                        <x-invalid :value="__('Nomor surat harus diisi dengan benar')" />
                    </div>
                </div>

                <div class="row">
                    <div class="mb-3 col-md-12 ">
                        <x-label :value="__('Nilai')" for="nilai" />
                        <x-input :data="['nilai', 'nilai']" type="number" min="1" oninput="this.value = Math.abs(this.value)" required />
                        <x-invalid :value="__('Nilai harus diisi dengan benar')" />
                    </div>
                </div>

                {{-- <div class="row">
                    <div class="mb-3 col-md-12 ">
                        <x-label :value="__('Nilai Dalam Huruf')" for="dlmhuruf" />
                        <x-input :data="['dlmhuruf', 'dlmhuruf']" type="text" required />
                        <x-invalid :value="__('Nilai harus diisi dengan benar')" />
                    </div>
                </div> --}}

                <div class="row">
                    <div class="mb-3 col-md-12">
                        <x-label :value="__('Sumber Dana')" for="sumberdana" />
                        <select class="form-control select-sumberdana custom-select c-dana" data-toggle="select2" name="sumberdana" required>
                            <option></option>
                            @foreach ($sumberdana as $d)
                                <option value="{{ $d->sumber->uuid }}">{{ $d->sumber->singkat }} - {{ $d->nama }} </option>
                            @endforeach
                        </select>
                        <x-invalid :value="__('Sumber dana harus diisi/dipilih')" />
                    </div>
                </div>
                <div class="row">
                    <div class="mb-3 col-md-12">
                        <x-label :value="__('Bidang Kegiatan')" for="bidang" />
                        <select class="form-control select-bidang custom-select c-dana" data-toggle="select2" name="bidang" required>
                            <option></option>
                            @foreach ($bidang as $d)
                                <option value="{{ $d->uuid }}">{{ $d->nama }} </option>
                            @endforeach
                        </select>
                        <x-invalid :value="__('Bidang kegiatan harus diisi/dipilih')" />
                    </div>
                </div>

                <div class="col-md-12 text-end ">
                    <button type="submit" class="btn btn-info  bg-info">
                        <span role="status" aria-hidden="true"></span> SIMPAN
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
