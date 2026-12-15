<x-kecamatan-layout>
    <x-slot name="title">
        Arsip Pengajuan - {{ $unit->nama }} - {{ $tahun }}
    </x-slot>

    <x-slot name="header">
        Arsip Pengajuan - {{ $unit->nama }} - {{ $tahun }}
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

            .nav-tabs.nav-bordered li a {
                border-bottom: solid 2px #EEE;
            }

            .nav-tabs.nav-bordered li a.active {
                color: #555;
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
                                    Klik tombol <b><i class="mdi mdi-dots-horizontal"></i></b> untuk membuka tombol aksi.
                                </li>

                                <li class="mb-2">
                                    Klik tombol <b><i class="uil-eye"></i></b> untuk melihat pratinjau pengajuan rekomendasi.
                                </li>
                                <li class="mb-2">
                                    Klik tombol <b><i class="uil-pen"></i></b> untuk melihat detail pengajuan rekomendasi dan memproses pengajuan.
                                </li>
                                <li class="mb-2">
                                    Anda dapat mendownload surat rekomendasi setelah pengajuan disetujui.
                                </li>
                                <li class="mb-2">
                                    Klik tombol <b><i class="uil-print"></i></b> untuk mendownload surat rekomendasi.
                                </li>
                                <li class="mb-2">
                                    Pilih antara surat rekomendasi dengan tanda tangan basah atau dengan TTE (melalui aplikasi Srikandi).
                                </li>
                                <li class="mb-2">
                                    Klik tombol <b><i class="uil-upload"></i></b> untuk mengupload surat rekomendasi yang telah ditanda tangani.
                                </li>
                                <li class="mb-2">
                                    Surat rekomendasi yang diupload bisa didownload oleh pemohon/PKA jika status pengajuan sudah SELESAI.
                                </li>
                                <li class="mb-2">
                                    Permohonan rekomendasi yang berstatus selesai tidak dapat diubah kembali.
                                </li>
                            </ul>
                            <hr>
                        </div>
                    </div>

                    <div class="page-aside-right">
                        <div class="table-responsive">
                            <table id="datatable-buttons" class="table table-hover dt-responsive nowrap w-100" data-tahun="{{ $tahun }}" data-unit="{{ $unit->uuid }}">
                                <thead class="table-light ">
                                    <tr>
                                        <th data-priority="0">No.</th>
                                        <th data-priority="1">Tanggal</th>
                                        <th>PKA</th>
                                        <th data-priority="4">Desa</th>
                                        <th data-priority="5" width="20%">Nama&nbsp;Pengajuan</th>
                                        <th data-priority="7">No. SPP</th>
                                        <th data-priority="8">Nominal</th>
                                        <th>Bidang</th>
                                        <th>Lampiran</th>
                                        <th data-priority="6">Sumber @mobile() Dana @endmobile()</th>
                                        <th data-priority="3">Status</th>
                                        <th data-priority="2" width="5%">Aksi</th>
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

    @include('kecamatan.modal.modal-rekom')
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
        {{-- <script src="{{ assetJS('/resources/k-arsip-desa.js') }}"></script> --}}
        <script src="{{ route('js', 'kecamatan-arsip-perdesa.js') }}"></script>
    </x-slot>

    <x-slot name="script">
        {{-- @include('kecamatan.js.js-rekom') --}}
    </x-slot>


</x-kecamatan-layout>
