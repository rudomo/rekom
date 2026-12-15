<x-kecamatan-layout>
    <x-slot name="title">
        Pemeriksaan Detail Pengajuan Rekomendasi
    </x-slot>

    <x-slot name="header">
        Pemeriksaan Pengajuan Rekomendasi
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


            .card-drop {
                background-color: #EAEFF4 !important;
                --ct-btn-padding-y: 0.0rem;
                --ct-btn-padding-x: 0.5rem;
                font-size: 0.8rem !important;
                padding-top: 0.1rem;
            }


            @media (max-width: 576px) {
                .content-page {
                    /* padding: 0px !important; */
                    /* padding-bottom: 20px !important; */
                    padding-right: 0px;
                    padding-left: 0px;
                }
            }

            .child {
                width: 100vw;
                position: absolute;
                left: 50%;
                right: 50%;
                margin-left: -50vw;
                margin-right: -50vw;
                z-index: 2;
            }

            .dropup>.btn {
                border-top-right-radius: 0.15rem !important;
                border-bottom-right-radius: 0.15rem !important;
            }

            @media (max-width: 576px) {
                .btn-group>.btn {
                    padding: 3px 7px !important;
                    text-transform: lowercase;
                }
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

                                <li class="mb-2">
                                    Klik tombol <b><i class="mdi mdi-dots-horizontal"></i></b> pada daftar lampiran untuk menerima atau menolak lampiran.
                                </li>
                                <li class="mb-2">
                                    Klik tombol <strong>RESET</strong> untuk mengembalikan status lampiran menjadi <strong>ADA</strong>.
                                </li>
                                <li class="mb-2">
                                    Lampiran yang <strong>DITERIMA</strong> akan muncul pada daftar lampiran surat rekomendasi.
                                </li>
                                <li class="mb-2">
                                    Lampiran yang berstatus <strong>ADA</strong> tidak akan muncul pada daftar lampiran surat rekomendasi.
                                </li>
                                <li class="mb-2">
                                    Pengajuan dapat disetujui jika tidak ada status lampiran yang ditolak. Lampiran boleh tetap berstatus <strong>ADA</strong>, jika lampiran tersebut tidak
                                    perlu tampil pada surat rekomendasi.
                                </li>
                                <li class="mb-2">
                                    Klik tombol <strong>SETUJU / TOLAK</strong> pada bagian paling bawah untuk menyetujui/menolak pengajuan rekomendasi.
                                </li>
                                <li class="mb-2">
                                    Status Pengajuan dapat diubah / direset selama belum berstatus <strong>SELESAI</strong>.
                                </li>
                            </ul>
                            <hr>
                        </div>
                    </div>

                    <div class="page-aside-right">
                        {{-- <form class="needs-validation" novalidate method="POST" action="" id="form"> --}}
                        {{-- @csrf --}}
                        {{-- <input type="hidden" name="uuid" id="uuid" value=""> --}}


                        <div class="row">
                            <div class="col-md-12 mb-3">

                                <div class="row">
                                    <div class="col-md-12">
                                        {!! status_alert($data->status, $data->catatan) !!}
                                        {{-- {{ $data->status }} --}}

                                    </div>
                                </div>

                                {{-- <div class="row mb-2">
                                    <div class="col-md-3 xlabel">Status</div>
                                    <div class="col-md-9 status">
                                        {!! status_badge($data->status) !!}
                                    </div>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-md-3 xlabel">Catatan</div>
                                    <div class="col-md-9 text-danger fw-semibold catatan">
                                        {{ $data->catatan !== null ? $data->catatan : '-' }}
                                    </div>
                                </div>
                                <hr> --}}
                                <div class="row">
                                    <div class="col-md-12">
                                        <h4 class="header-title mb-2 text-dark">DATA PKA/PEMOHON</h4>
                                    </div>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-md-3 xlabel">Nama</div>
                                    <div class="col-md-9">{{ $data->user->name }}</div>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-md-3 xlabel">Jabatan</div>
                                    <div class="col-md-9">{{ $data->user->jabatan }}</div>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-md-3 xlabel">Desa/Kelurahan</div>
                                    <div class="col-md-9">{{ $data->unit->nama }}</div>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-md-3 xlabel">Nomor HP</div>
                                    <div class="col-md-9">
                                        {!! wa_link($data->user->hp, $data->user->name) !!}
                                    </div>
                                </div>
                                <hr>
                                <div class="row mt-3">
                                    <div class="col-md-12">
                                        <h4 class="header-title mb-2 text-dark">DATA PENGAJUAN</h4>
                                    </div>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-md-3 xlabel">Nama/Uraian pengajuan</div>
                                    <div class="col-md-9">{{ $data->judul }}</div>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-md-3 xlabel">Nomor SPP</div>
                                    <div class="col-md-9">{{ $data->nomor }}</div>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-md-3 xlabel">Sumberdana</div>
                                    <div class="col-md-9">
                                        {{ $data->sumberdana->nama }}
                                        <sup> <span class="badge" style="font-size:1em;background-color:{{ $data->sumberdana->bg }}" id="dd"
                                                data-dd-id="{{ $data->sumberdana->id }}">{{ $data->sumberdana->singkat }}</span> </sup>
                                    </div>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-md-3 xlabel">Nilai</div>
                                    <div class="col-md-9">
                                        <script>
                                            document.write('Rp. ' + parseInt({{ $data->nilai }}).toLocaleString("id"));
                                        </script>
                                    </div>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-md-3 xlabel">Terbilang</div>
                                    <div class="col-md-9 text-capitalize">
                                        {{ $data->dlmhuruf }}
                                    </div>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-md-3 xlabel">Bidang kegiatan</div>
                                    <div class="col-md-9">{{ $data->bidang->nama }}</div>
                                </div>


                            </div>


                            {{--  --}}



                        </div>




                        <h4 class="header-title mt-1 mb-2 text-dark">DOKUMEN LAMPIRAN</h4>

                        <div class="table-responsive mb-3">
                            <table class="table accordion-table" id="main">
                                @foreach ($data->syarat as $d)
                                    <tr @mobile() class="mobile" @endmobile()>
                                        <td
                                            @if ($d->lampiran != null) class="cursor-pointer collapsed col-10 open"
                                            data-bs-toggle="collapse"
                                            data-bs-target="#{{ $d->lampiran != null ? $d->lampiran->uuid : '' }}"
                                            aria-expanded="false"
                                            @else 
                                            class="cursor-pointer collapsed col-10" @endif>
                                            <span class="fw-semibold title">
                                                {{ $d->nama }}
                                            </span>
                                            <span class="text-danger fs-6 fw-normal catat">
                                                @if ($d->lampiran != null)
                                                    @if ($d->lampiran->catatan != null || $d->lampiran->catatan != '')
                                                        <br>Catatan: {{ $d->lampiran->catatan }}
                                                    @endif
                                                @endif
                                            </span>
                                        </td>
                                        <td class="col-1 text-center">
                                            @if ($d->lampiran == null)
                                                {!! status_badge('tidak ada') !!}
                                            @else
                                                {!! status_badge($d->lampiran->status) !!}
                                            @endif
                                        </td>
                                        <td class="col-1">
                                            @if ($d->lampiran != null)
                                                <a href="#" class="btn btn-light dropdown-toggle arrow-none card-drop" data-bs-toggle="dropdown" aria-expanded="true">
                                                    <i class="mdi mdi mdi-dots-horizontal"></i>
                                                </a>
                                                <div class="dropdown-menu dropdown-menu-end" data-popper-placement="top-end" id="btn-{{ $d->lampiran->uuid }}">
                                                    <a href="javascript:void(0);"
                                                        class="dropdown-item text-primary default @if ($d->lampiran->status == 'ada') d-none @endif">
                                                        <i class="uil-repeat me-1"></i>Reset
                                                    </a>
                                                    <a href="javascript:void(0);"
                                                        class="dropdown-item terima @if ($d->lampiran->status == 'diterima') d-none @endif">
                                                        <i class="uil-check me-1"></i>Diterima
                                                    </a>
                                                    <a href="javascript:void(0);"
                                                        class="dropdown-item text-danger tolak @if ($d->lampiran->status == 'ditolak') d-none @endif"
                                                        data-bs-toggle="modal" data-bs-target="#alasan">
                                                        <i class="uil-times me-1"></i>Ditolak
                                                    </a>
                                                </div>
                                                {{-- @else
                                                <span class="btn btn-sm btn-invisible"><i class="mdi mdi mdi-dots-horizontal text-invisible"></i></span> --}}
                                            @endif
                                        </td>
                                    </tr>
                                    @if ($d->lampiran != null)
                                        <tr id="{{ $d->lampiran->uuid }}" class="accordion-collapse collapse" data-bs-parent="#main">
                                            <td colspan="3">
                                                <div class="row">
                                                    <div class="col-12 text-end">
                                                        <a class="btn btn-sm btn-secondary mb-2 checkbutton">
                                                            <i class="uil-file-check"></i> Checklist
                                                        </a>
                                                    </div>
                                                </div>
                                                <iframe
                                                    data-url="{{ route('viewer') }}?file={{ route('file.lampiran', $d->lampiran->uuid) }}"
                                                    src=""
                                                    class="viewer @mobile() child @endmobile()"
                                                    frameborder="0"
                                                    width="100%"
                                                    height="600">
                                                </iframe>

                                                @mobile() <div style="margin-top: 386px"></div> @endmobile()
                                            </td>
                                        </tr>
                                    @endif
                                @endforeach


                                @foreach ($data->lampiran as $d)
                                    <tr @mobile() class="mobile" @endmobile()>
                                        <td
                                            class="cursor-pointer collapsed col-10 open"
                                            data-bs-toggle="collapse"
                                            data-bs-target="#{{ $d->uuid }}"
                                            aria-expanded="false">
                                            <span class="fw-semibold title">
                                                {{ $d->nama }}
                                            </span>
                                            <span class="text-danger fs-6 fw-normal catat">
                                                @if ($d->catatan != null || $d->catatan != '')
                                                    <br>Catatan: {{ $d->catatan }}
                                                @endif
                                            </span>
                                        </td>
                                        <td class="col-1 text-center">
                                            {!! status_badge($d->status) !!}
                                        </td>
                                        <td class="col-1">
                                            <a href="#" class="btn btn-light dropdown-toggle arrow-none card-drop" data-bs-toggle="dropdown" aria-expanded="true">
                                                <i class="mdi mdi mdi-dots-horizontal"></i>
                                            </a>
                                            <div class="dropdown-menu dropdown-menu-end" data-popper-placement="top-end" id="btn-{{ $d->uuid }}">
                                                <a href="javascript:void(0);"
                                                    class="dropdown-item text-primary default @if ($d->status == 'ada') d-none @endif">
                                                    <i class="uil-repeat me-1"></i>Reset
                                                </a>
                                                <a href="javascript:void(0);"
                                                    class="dropdown-item terima @if ($d->status == 'diterima') d-none @endif">
                                                    <i class="uil-check me-1"></i>Diterima
                                                </a>
                                                <a href="javascript:void(0);"
                                                    class="dropdown-item text-danger tolak @if ($d->status == 'ditolak') d-none @endif"
                                                    data-bs-toggle="modal" data-bs-target="#alasan">
                                                    <i class="uil-times me-1"></i>Ditolak
                                                </a>
                                            </div>

                                        </td>
                                    </tr>
                                    <tr id="{{ $d->uuid }}" class="accordion-collapse collapse" data-bs-parent="#main">

                                        <td colspan="3" style="">
                                            <div class="row">
                                                <div class="col-12 text-end">
                                                    <a class="btn btn-sm btn-secondary mb-2 checkbutton">
                                                        <i class="uil-file-check"></i> Checklist
                                                    </a>
                                                </div>
                                            </div>
                                            <iframe
                                                data-url="{{ route('viewer') }}?file={{ route('file.lampiran', $d->uuid) }}"
                                                src=""
                                                class="viewer @mobile() child @endmobile()"
                                                frameborder="0"
                                                width="100%"
                                                height="600">
                                            </iframe>
                                            @mobile() <div style="margin-top: 386px"></div> @endmobile()

                                        </td>
                                    </tr>
                                @endforeach
                            </table>
                        </div>

                        <div class="row">
                            <div class="col-12 text-end" id="btn-group">
                                <div class="btn-group dropup" id="group-checklist">
                                    <a href="javascript:void(0);" class="btn btn-secondary " data-bs-toggle="dropdown" aria-expanded="true">
                                        CHECKLIST <i class="mdi mdi-dots-vertical fs-5"></i>
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-end" data-popper-placement="top-end">
                                        <a href="javascript:void(0);" class="dropdown-item checkbutton @if ($data->status == 'selesai') d-none @endif">
                                            <i class="uil-file-check me-1"></i>Checklist</a>
                                        <a href="javascript:void(0);" class="dropdown-item cek" data-bs-toggle="modal" data-bs-target="#cek"><i class="uil-print me-1"></i>Cetak
                                            Checklist</a>

                                    </div>
                                </div>



                                <div class="btn-group dropup @if ($data->status == 'selesai' && Auth::user()->role != 'admin-kecamatan') d-none @endif" id="group-status">
                                    <a href="javascript:void(0);" class="btn btn-secondary" data-bs-toggle="dropdown" aria-expanded="true">
                                        STATUS <i class="mdi mdi-dots-vertical fs-5"></i>
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-end" data-popper-placement="top-end">
                                        <a href="javascript:void(0);"
                                            class="dropdown-item terima @if ($data->status == 'selesai') d-none @endif" data-bs-toggle="modal" data-bs-target="#aksi">
                                            <i class="uil-edit-alt me-1"></i>Ubah Status
                                        </a>
                                        {{-- <hr class="my-1"> --}}

                                        <a href="javascript:void(0);" class="dropdown-item reset">
                                            <i class="uil-repeat me-1"></i>Reset Status
                                        </a>

                                        <hr class="my-1 @if ($data->status == 'selesai') d-none @endif">
                                        <a href="javascript:void(0);" class="dropdown-item text-primary selesai @if ($data->status == 'selesai') d-none @endif">
                                            <i class="uil-check-square me-1"></i>Selesai</a>
                                    </div>
                                </div>

                                <div id="group-aksi"
                                    class="btn-group dropup @if ($data->status != 'disetujui' && $data->status != 'selesai' && $data->status != 'diperiksa') d-none @endif">
                                    <a href="javascript:void(0);" class="btn btn-info" data-bs-toggle="dropdown" aria-expanded="true">
                                        REKOMENDASI <i class="mdi mdi-dots-vertical fs-5"></i>
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-end" data-popper-placement="top-end">
                                        <a href="javascript:void(0);" class="dropdown-item cetak" data-bs-toggle="modal" data-bs-target="#cetak">
                                            <i class="uil-print me-1"></i>Cetak Rekomendasi</a>
                                        <hr class="my-1 @if ($data->status == 'diperiksa') d-none @endif">
                                        <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#upload"
                                            class="dropdown-item upload @if ($data->status == 'diperiksa') d-none @endif">
                                            <i class="ri-upload-2-line me-1"></i>Upload Rekomendasi</a>
                                        <a href="javascript:void(0);"
                                            class="dropdown-item download @if ($data->file == null || $data->status == 'diperiksa') d-none @endif">
                                            <i class="ri-download-2-line me-1"></i>Download Rekomendasi</a>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>




    @include('kecamatan.modal.modal-rekom-periksa')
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
        <script src="{{ route('js', 'kecamatan-rekom-periksa.js') }}"></script>
    </x-slot>

    <x-slot name="script">

    </x-slot>

</x-kecamatan-layout>
