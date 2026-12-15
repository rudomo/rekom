<x-desa-layout>
    <x-slot name="title">
        Pengajuan Rekomendasi Pencairan
    </x-slot>

    <x-slot name="header">
        Pengajuan Rekomendasi Pencairan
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

            .table-responsive {
                overflow-x: hidden !important;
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

                                <li class="mb-2">
                                    Klik tombol <b><i class="mdi mdi-plus-circle"></i> Tambah</b> untuk pengajuan rekom baru.
                                </li>

                                <li class="mb-2">
                                    Klik tombol <b><i class="mdi mdi-dots-horizontal"></i></b> untuk membuka tombol aksi.
                                </li>

                                <li class="mb-2">
                                    Klik tombol <b><i class="uil-eye me-1"></i></b> untuk melihat detail pengajuan rekomendasi.
                                </li>
                                <li class="mb-2">
                                    Klik tombol <b><i class="uil-clipboard-notes"></i></b> untuk melihat detail pengajuan dan mengupload/mengubah file lampiran.
                                </li>
                                <li class="mb-2">
                                    Klik tombol <b><i class="uil-pen"></i></b> untuk mengedit data pengajuan rekomendasi.
                                </li>
                                <li class="mb-2">
                                    Klik tombol <b><i class="mdi mdi-email-send-outline me-1"></i>Kirim Pengajuan</b> untuk mengirim pengajuan.
                                </li>
                                <li class="mb-2">
                                    Pengajuan harus sudah dilengkapi dengan dokumen lampiran sebelum dapat dikirim.
                                </li>
                                <li class="mb-2">
                                    Pengajuan yang <b class="text-danger">DITOLAK</b> dapat dikirim ulang setelah data dan lampiran diperbaiki. Catatan perbaikan pengajuan dapat dilihat pada
                                    detail pengajuan.
                                </li>
                                <li class="mb-2">
                                    Klik tombol <b><i class="uil-trash-alt"></i></b> untuk menghapus pengajuan rekomendasi.
                                </li>
                            </ul>
                            <hr>
                        </div>
                    </div>

                    <div class="page-aside-right">
                        @if (checkStatus('draft'))
                            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                <strong>Perhatian!</strong>
                                <br>Pengajuan baru yang belum dilengkapi dengan lampiran akan berstatus draft.
                                <br>Setelah dokumen lampiran diupload, pengajuan dapat dikirim.
                                <br>Klik <b><i class="mdi mdi-dots-horizontal"></i></b> atau <b><i class="uil-eye me-1"></i></b> untuk mengakses tombol
                                <i class="mdi mdi-email-send-outline me-1"></i>Kirim Pengajuan</a>.
                            </div>
                        @endif

                        @if (checkStatus('ditolak'))
                            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                <strong>Perhatian!</strong>
                                <br>Pengajuan dengan status <b class="text-danger">REVISI</b> dapat dikirim ulang setelah data dan lampiran diperbaiki.
                                <br>Catatan perbaikan pengajuan dapat dilihat pada detail pengajuan.
                            </div>
                        @endif

                        <div class="table-responsive">
                            <table id="datatable-buttons" class="table table-hover dt-responsive nowrap w-100">
                                <thead class="table-light ">
                                    <tr>
                                        {{-- <th>Id</th> --}}
                                        <th data-priority="0">Tanggal</th>
                                        <th data-priority="4">Nama&nbsp;Pengajuan</th>
                                        <th data-priority="3">Sumber @mobile() Dana @endmobile()</th>
                                        <th>No. SPP</th>
                                        <th>Nominal</th>
                                        <th>Bidang</th>
                                        <th data-priority="5">Lampiran</th>
                                        <th data-priority="2">Status</th>
                                        <th data-priority="1" width="5%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="main"> </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('desa.modal.modal-pengajuan')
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
    </x-slot>

    <x-slot name="script">
        @include('desa.js.js-pengajuan')
        <script>
            $(function() {
                $('.select2').select2({
                    selectionTitleAttribute: false,
                    dropdownParent: $('#edit')
                })
            });

            $(function() {
                $('.select3').select2({
                    selectionTitleAttribute: false,
                    dropdownParent: $('#edit'),
                    minimumResultsForSearch: -1
                })
            });

            $(function() {
                $('.select4').select2({
                    selectionTitleAttribute: false,
                    dropdownParent: $('#create')
                })
            });

            $(function() {
                $('.select5').select2({
                    selectionTitleAttribute: false,
                    dropdownParent: $('#create'),
                    minimumResultsForSearch: -1
                })
            });
        </script>
    </x-slot>

</x-desa-layout>
