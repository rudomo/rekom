<x-desa-layout>
    <x-slot name="title">
        Detail dan Upload Dokumen Lampiran Pengajuan Rekomendasi Pencairan
    </x-slot>

    <x-slot name="header">
        Detail Pengajuan Rekomendasi dan Upload Lampiran
    </x-slot>

    <x-slot name="map">
        {{-- <li class="breadcrumb-item"><a href="{{ route('kecamatan.dashboard') }}" class="link-light">Dashboard</a></li>
        <li class="breadcrumb-item active">Sumber Dana</li> --}}
    </x-slot>

    <x-slot name="style">
        <style>
            .dataTables_info {
                font-weight: 500 !important;
            }

            .table>tbody>tr>td {
                padding-top: 0.8rem;
                padding-bottom: 0.8rem;
                vertical-align: middle;
            }

            #datatable-buttons_wrapper tr {
                background: #FFFFFF;
            }

            /* .table-responsive {
                overflow-x: hidden !important;
            } */

            .xlabel {
                font-weight: 600 !important;
                min-width: 190px;
            }

            .card-drop {
                background-color: #EAEFF4 !important;
                --ct-btn-padding-y: 0.0rem;
                --ct-btn-padding-x: 0.5rem;
            }
        </style>

    </x-slot>
    {{-- MAINSTART --}}
    <div class="row">
        <div class="col-12">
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


                                @if ($data->status == 'ditolak')
                                    <li class="mb-2">
                                        Pengajuan rekomendasi yang <b class="text-danger">DITOLAK</b> dapat dikirim ulang jika sudah diperbaiki dan berstatus <b
                                            class="text-secondary">DRAFT</b>.
                                    </li>
                                @endif


                                <li class="mb-2">
                                    Klik tombol <b><i class="mdi mdi-plus-circle"></i> Tambah</b> untuk pengajuan rekom baru.
                                </li>

                                <li class="mb-2">
                                    Klik tombol <b><i class="mdi mdi-dots-horizontal"></i></b> untuk membuka tombol aksi.
                                </li>

                                <li class="mb-2">
                                    Klik tombol <b><i class="uil-upload"></i></b> untuk mengupload/mengubah file lampiran.
                                </li>
                                <li class="mb-2">
                                    Klik tombol <b><i class="uil-pen"></i></b> untuk mengedit data pengajuan rekom.
                                </li>
                                <li class="mb-2">
                                    Klik tombol <b><i class="mdi mdi-email-send-outline me-1"></i>Kirim Pengajuan</b> untuk mengirim pengajuan.
                                </li>
                                <li class="mb-2">
                                    Pengajuan harus sudah dilengkapi dengan dokumen lampiran sebelum dapat dikirim.
                                </li>
                                <li class="mb-2">
                                    Klik tombol <b><i class="uil-trash-alt"></i></b> untuk menghapus pengajuan rekom.
                                </li>
                            </ul>
                            <hr>
                        </div>
                    </div>

                    <div class="page-aside-right">
                        <div class="row">
                            <div class="col-md-12">
                                @if ($data->tolak == 0 && $data->ada > 0)
                                    {!! status_alert($data->status, $data->catatan) !!}
                                @else
                                    {!! status_alert($data->status, $data->catatan) !!}
                                @endif

                            </div>
                        </div>


                        <h4 class="header-title mb-2 text-dark">DATA PENGAJUAN</h4>
                        <div class="row mb-2">
                            <div class=" col-md-3 xlabel">
                                Nama/Uraian Pengajuan
                            </div>
                            <div class="col-md-6">
                                {{ $data->judul }}
                            </div>
                        </div>

                        <div class="row mb-2">
                            <div class="col-md-3 xlabel">
                                Nomor SPP
                            </div>
                            <div class="col-md-6">
                                {{ $data->nomor }}
                            </div>
                        </div>

                        <div class="row mb-2">
                            <div class="col-md-3 xlabel">
                                Sumber Dana
                            </div>
                            <div class="col-md-6">
                                {{ $data->sumberdana->nama }}
                                <sup> <span class="badge" style="font-size:1em;background-color:{{ $data->sumberdana->bg }}">{{ $data->sumberdana->singkat }}</span> </sup>
                            </div>
                        </div>

                        <div class="row mb-2">
                            <div class="col-md-3 xlabel">
                                Nilai
                            </div>
                            <div class="col-md-6">
                                <script>
                                    document.write('Rp.' + parseInt({{ $data->nilai }}).toLocaleString("id"));
                                </script>
                            </div>
                        </div>

                        <div class="row mb-2">
                            <div class="col-md-3 xlabel">
                                Nilai Terbilang
                            </div>
                            <div class="col-md-6 text-capitalize">
                                @if ($data->dlmhuruf != null && $data->dlmhuruf != '')
                                    {{ $data->dlmhuruf }}
                                @else
                                    {{ Number::spell($data->nilai, locale: 'id') }} Rupiah
                                @endif
                            </div>
                        </div>


                        <div class="row mb-2">
                            <div class="col-md-3 xlabel">
                                Bidang Kegiatan
                            </div>
                            <div class="col-md-6">
                                {{ $data->bidang->nama }}
                            </div>
                        </div>

                        <h4 class="header-title mt-4 mb-2 text-dark">DOKUMEN LAMPIRAN</h4>
                        <div class="table-responsive">
                            <table class="table table-hover @mobile() mobile @endmobile() mb-1" id="main">
                                @foreach ($data->syarat as $s)
                                    @if ($data->lampiran->where('syarat_id', $s->id)->count() == 1)
                                        @php
                                            $l = $data->lampiran->where('syarat_id', $s->id)->first();
                                        @endphp
                                        <tr id="{{ $l->uuid }}" data-syarat="{{ $s->id }}">
                                            <td>
                                                <span class="xlabel">{{ $l->nama }}</span>
                                                @if ($l->catatan != '' || $l->catatan != null)
                                                    <br><span class="text-danger fs-6 fw-normal">Catatan: {{ $l->catatan }}</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                {!! status_badge($l->status) !!}
                                            </td>
                                            <td class="text-end" width="2%">
                                                <a href="#" class="btn btn-sm btn-light dropdown-toggle arrow-none card-drop" data-bs-toggle="dropdown" aria-expanded="true">
                                                    <i class="mdi mdi mdi-dots-horizontal fs-5"></i>
                                                </a>
                                                <div class="dropdown-menu dropdown-menu-end" data-popper-placement="top-end">
                                                    <a href="javascript:void(0);" class="dropdown-item ybutton"
                                                        data-file="{{ $l->uuid }}" data-bs-toggle='modal' data-bs-target='#view'>
                                                        <i class="uil-eye me-1"></i>Lihat Dokumen
                                                    </a>
                                                    @if ($l->status != 'diterima')
                                                        <a href="javascript:void(0);" class="dropdown-item pbutton" data-bs-toggle='modal' data-bs-target='#update'>
                                                            <i class="uil-upload me-1"></i>Edit / Upload Ulang
                                                        </a>
                                                        <a href="javascript:void(0);" class="dropdown-item text-danger dbutton">
                                                            <i class="uil-trash-alt me-1"></i>Hapus
                                                        </a>
                                                    @endif

                                                </div>
                                            </td>
                                        </tr>
                                    @else
                                        <tr id="{{ $s->id }}" data-syarat="{{ $s->id }}">
                                            <td><span class="xlabel">{{ $s->nama }}</span></td>
                                            <td class="text-center">
                                                {!! status_badge('tidak ada') !!}
                                            </td>
                                            <td class="text-end" width="2%">
                                                <a href="#" class="btn btn-sm btn-light dropdown-toggle arrow-none card-drop" data-bs-toggle="dropdown" aria-expanded="true">
                                                    <i class="mdi mdi mdi-dots-horizontal fs-5"></i>
                                                </a>
                                                <div class="dropdown-menu dropdown-menu-end" data-popper-placement="top-end">

                                                    <a href="javascript:void(0);" class="dropdown-item tambah" data-bs-toggle='modal' data-bs-target='#upload'>
                                                        <i class="uil-upload me-1"></i>Upload Dokumen
                                                    </a>

                                                </div>
                                            </td>
                                        </tr>
                                    @endif
                                @endforeach
                                @foreach ($data->lampiran->where('syarat_id', null) as $d)
                                    <tr id="{{ $d->uuid }}">
                                        <td>
                                            <span class="xlabel">{{ $d->nama }}</span>
                                            @if ($d->catatan != '' || $d->catatan != null)
                                                <br><span class="text-danger fs-6 fw-normal">Catatan: {{ $d->catatan }}</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            {!! status_badge($d->status) !!}
                                        </td>
                                        <td class="text-end" width="2%">
                                            <a href="#" class="btn btn-sm btn-light dropdown-toggle arrow-none card-drop" data-bs-toggle="dropdown" aria-expanded="true">
                                                <i class="mdi mdi mdi-dots-horizontal fs-5"></i>
                                            </a>
                                            <div class="dropdown-menu dropdown-menu-end" data-popper-placement="top-end">
                                                <a href="javascript:void(0);" class="dropdown-item ybutton" data-file="{{ $d->uuid }}" data-bs-toggle='modal'
                                                    data-bs-target='#view'>
                                                    <i class="uil-eye me-1"></i>Lihat Dokumen
                                                </a>
                                                @if ($d->status != 'diterima')
                                                    <a href="javascript:void(0);" class="dropdown-item pbutton" data-bs-toggle='modal' data-bs-target='#update'>
                                                        <i class="uil-upload me-1"></i>Edit / Upload Ulang
                                                    </a>
                                                    <a href="javascript:void(0);" class="dropdown-item text-danger dbutton">
                                                        <i class="uil-trash-alt me-1"></i>Hapus
                                                    </a>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </table>
                        </div>

                        <div class="row text-end mb-3">
                            <div class="col-md-12" id="plus">

                                <span class="btn btn-light btn-sm border text-secondary tambah" data-bs-toggle='modal' data-bs-target='#upload'>
                                    <i class="mdi mdi-plus"></i> Tambah Lampiran
                                </span>
                            </div>
                        </div>

                        <div class="row text-end mb-3">
                            <div class="col-12 text-end" id="button">
                                <div class="btn-group">
                                    <button class="btn btn-secondary" id="cetak" data-uuid="{{ $data->uuid }}">
                                        <i class="uil-print me-1"></i> Cetak Surat
                                    </button>
                                </div>
                                <div class="btn-group dropup @if ($data->status == 'selesai') d-none @endif" id="group-status">
                                    <a href="javascript:void(0);" class="btn btn-info" data-bs-toggle="dropdown" aria-expanded="true">
                                        AKSI PENGAJUAN <i class="mdi mdi-dots-vertical fs-5"></i>
                                    </a>

                                    <div class="dropdown-menu dropdown-menu-end" data-popper-placement="top-end">
                                        {{-- <a href="javascript:void(0);" class="dropdown-item tambah" data-bs-toggle='modal' data-bs-target='#upload'>
                                            <i class="mdi mdi-plus me-1"></i>Tambah Lampiran
                                        </a> --}}

                                        <a href="javascript:void(0);" class="dropdown-item hapus">
                                            <i class="uil-trash-alt me-1"></i>Hapus Pengajuan
                                        </a>

                                        <a href="{{ route('pengajuan.edit', $data->uuid) }}" class="dropdown-item reset">
                                            <i class="uil-edit-alt me-1"></i>Edit Pengajuan
                                        </a>

                                        <a href="javascript:void(0);" class="dropdown-item text-primary kirim">
                                            <i class="uil-envelope-send me-1"></i>Kirim Pengajuan
                                        </a>
                                    </div>
                                </div>

                            </div>
                            {{-- <div class="col-md-12" id="button">




                                <span class="btn btn-light hapus">
                                    HAPUS
                                </span>
                                <a class="btn btn-light ms-2" href="{{ route('pengajuan.edit', $data->uuid) }}">
                                    EDIT PENGAJUAN
                                </a>
                                <span class="btn btn-info ms-2 kirim">
                                    KIRIM PENGAJUAN
                                </span>
                            </div> --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    @include('desa.modal.modal-lampiran')
    {{--  --}}
    <x-slot name="toplink">
        <link rel="stylesheet" href="{{ asset('assets/select2/css/select2.css') }}" />
        <link href="{{ asset('assets/datatables/dataTables.bootstrap5.min.css') }}" rel="stylesheet" type="text/css">
        <link href="{{ asset('assets/datatables/responsive.bootstrap5.min.css') }}" rel="stylesheet" type="text/css">
        <link href="{{ asset('assets/datatables/buttons.bootstrap5.min.css') }}" rel="stylesheet" type="text/css">
        <link href="{{ asset('assets/swal2/sweetalert2.css') }}" rel="stylesheet" type="text/css">
        <link href="{{ asset('assets/toastify/toastify.css') }}" rel="stylesheet" type="text/css">
    </x-slot>
    <x-slot name="bottomlink">
        <script src="{{ asset('assets/toastify/toastify.js') }}" type="text/javascript"></script>
        <script src="{{ asset('assets/swal2/sweetalert2.js') }}" type="text/javascript"></script>
        <script src="{{ asset('assets/datatables/jquery.dataTables.min.js') }}"></script>
        <script src="{{ asset('assets/datatables/dataTables.bootstrap5.min.js') }}"></script>
        <script src="{{ asset('assets/datatables/dataTables.responsive.min.js') }}"></script>
        <script src="{{ asset('assets/datatables/responsive.bootstrap5.min.js') }}"></script>
        <script src="{{ asset('assets/datatables/dataTables.buttons.min.js') }}"></script>
        <script src="{{ asset('assets/datatables/buttons.bootstrap5.min.js') }}"></script>
        <script src="{{ asset('assets/datatables/buttons.html5.min.js') }}"></script>
        <script src="{{ asset('assets/datatables/button.jszip.min.js') }}"></script>
        <script src="{{ asset('assets/datatables/buttons.colVis.min.js') }}"></script>
        <script src="{{ asset('assets/datatables/buttons.print.min.js') }}"></script>
        <script src="{{ asset('assets/select2/js/select2.full.min.js') }}"></script>
        <script src="{{ asset('assets/select2/js/select2.no.title.plugin.js') }}"></script>
        {{-- <script src="{{ asset('resources/js.dl.js') }}?{{ date('his') }}"></script> --}}

        <script src="{{ route('js', 'desa-lampiran-upload.js') }}"></script>
    </x-slot>

    <x-slot name="script">

    </x-slot>

</x-desa-layout>
