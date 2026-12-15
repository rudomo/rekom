<x-desa-layout>
    <x-slot name="title">
        Arsip Rekomendasi Tahun {{ $tahun }}
    </x-slot>

    <x-slot name="header">
        Arsip Rekomendasi Tahun {{ $tahun }}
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



                    <div class="row">


                        <div class="table-responsive">
                            <table id="datatable-buttons" class="table table-hover dt-responsive nowrap w-100" data-tahun="{{ $tahun }}">
                                <thead class="table-light ">
                                    <tr>
                                        <th data-priority="0">Tanggal</th>
                                        <th data-priority="4">Nama&nbsp;Pengajuan</th>
                                        <th data-priority="3">Sumber Dana</th>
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
        {{-- <script src="{{ assetJS('/resources/d-arsip.js') }}"></script> --}}
        <script src="{{ route('js', 'desa-arsip.js') }}"></script>
    </x-slot>

    <x-slot name="script">
        {{-- @include('desa.js.js-pengajuan') --}}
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
