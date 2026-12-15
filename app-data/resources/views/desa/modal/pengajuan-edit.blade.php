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

            <form class="needs-validation" novalidate method="PATCH" action="{{ route('pengajuan.update', $data->uuid) }}" id="form">
                @csrf

                <input type="hidden" name="uuid" value="{{ $data->uuid }}">
                <h4 class="header-title mb-3 text-dark">DATA PENGAJUAN REKOMENDASI </h4>

                @if ($data->status == 'ditolak')
                    <div class="alert text-bg-danger">
                        Status Pengajuan: <strong>DITOLAK</strong><br>
                        Catatan : {{ $data->catatan }}
                    </div>
                @endif
                <div class="row">
                    <div class="mb-3 col-md-12 ">
                        <x-label :value="__('Nama/Uraian Pengajuan')" for="nama" />
                        <x-input :data="['nama', 'nama']" type="text" required value="{{ $data->judul }}" />
                        <x-invalid :value="__('Nama pengajuan harus diisi dengan benar')" />
                    </div>
                </div>

                <div class="row">
                    <div class="mb-3 col-md-12 ">
                        @mobile()
                        <x-label :value="__('Nomor SPP')" for="nomor" />
                        @elsemobile()
                        <x-label :value="__('Nomor Surat Permintaan Pembayaran (SPP)')" for="nomor" />
                        @endmobile()

                        <x-input :data="['nomor', 'nomor']" type="text" required value="{{ $data->nomor }}" />
                        <x-invalid :value="__('Nomor Surat Permintaan Pembayaran (SPP) harus diisi dengan benar')" />
                    </div>
                </div>

                <div class="row">
                    <div class="mb-3 col-md-12 ">
                        <x-label :value="__('Nilai')" for="nilai" />
                        <x-input :data="['nilai', 'nilai']" type="number" min="1" oninput="this.value = Math.abs(this.value)" required value="{{ $data->nilai }}" />
                        <x-invalid :value="__('Nilai pencairan harus diisi dengan benar')" />
                    </div>
                </div>

                {{-- <div class="row">
                    <div class="mb-3 col-md-12 ">
                        <x-label :value="__('Nilai Dalam Huruf')" for="dlmhuruf" />
                        <x-input :data="['dlmhuruf', 'dlmhuruf']" type="text" required value="{{ $data->judul }}" />
                        <x-invalid :value="__('Nilai harus diisi dengan benar')" />
                    </div>
                </div> --}}

                <div class="row">
                    <div class="mb-3 col-md-12">
                        <x-label :value="__('Sumber Dana')" for="sumberdana" />
                        <select class="form-control select-sumberdana custom-select" data-toggle="select2" name="sumberdana" required>
                            <option></option>
                            @foreach ($sumberdana as $d)
                                <option value="{{ $d->sumber->uuid }}"
                                    @if ($data->sumberdana_id == $d->sumber->id) selected="selected" @endif>{{ $d->sumber->singkat }} - {{ $d->nama }} </option>
                            @endforeach
                        </select>
                        <x-invalid :value="__('Sumber dana harus diisi/dipilih')" />
                    </div>
                </div>
                <div class="row">
                    <div class="mb-3 col-md-12">
                        <x-label :value="__('Bidang Kegiatan')" for="bidang" />
                        <select class="form-control select-bidang custom-select" data-toggle="select2" name="bidang" required>
                            <option></option>
                            @foreach ($bidang as $d)
                                <option value="{{ $d->uuid }}" @if ($data->bidang_id == $d->id) selected="selected" @endif>{{ $d->nama }} </option>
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
