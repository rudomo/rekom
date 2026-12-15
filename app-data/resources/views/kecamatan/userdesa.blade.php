<x-kecamatan-layout>
    <x-slot name="title">
        Manajemen User Desa
    </x-slot>

    <x-slot name="header">
        Daftar User Desa
    </x-slot>

    <x-slot name="map">
        <li class="breadcrumb-item"><a href="{{ route('kecamatan.dashboard') }}" class="link-light">Dashboard</a></li>
        <li class="breadcrumb-item active">User Desa</li>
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
                                    Klik tombol <b><i class="mdi mdi-plus-circle"></i> Tambah User</b> untuk menambah user.
                                </li>
                                <li class="mb-2">
                                    Klik tombol <b><i class="uil-pen"></i></b> untuk mengubah data user.
                                </li>
                                <li class="mb-2">
                                    Klik tombol <b><i class="uil-key-skeleton"></i></b> untuk mengubah password user.
                                </li>
                                <li class="mb-2">
                                    Klik tombol <b><i class="uil-trash-alt"></i></b> untuk menghapus user. Perhatian,user yang sudah dihapus tidak dapat dikembalikan.
                                </li>
                            </ul>
                            <hr>
                        </div>
                    </div>

                    <div class="page-aside-right">
                        <div class="table-responsive">
                            <table id="datatable-buttons" class="table table-hover dt-responsive nowrap w-100">
                                <thead class="table-light ">
                                    <tr>
                                        {{-- <th>Id</th> --}}
                                        <th data-priority="0">Desa</th>
                                        <th data-priority="1">Nama</th>
                                        <th>No. HP</th>
                                        <th>Email</th>
                                        <th>Jabatan</th>
                                        <th data-priority="3">Hak Akses</th>
                                        <th data-priority="4">Foto</th>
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

    @include('kecamatan.modal.Modaluserdesa')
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
        @include('kecamatan.js.JSuserdesa')
        <script>
            $(function() {
                $('.select6').select2({
                    selectionTitleAttribute: false,
                    dropdownParent: $('#create')
                })
            });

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

</x-kecamatan-layout>
