<x-kecamatan-layout>
    <x-slot name="title">
        Manajemen template surat rekomendasi
    </x-slot>

    <x-slot name="header">
        Template Rekomendasi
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

            #refresh {
                position: absolute;
                top: 28px;
                left: 12;
                border-radius: 0px;
                background-color: #000;
                opacity: 0.7;
                border: 0px;
                padding-top: 8px;
                padding-bottom: 8px;
                color: #C4C7C5;
            }

            .iframe-container {
                height: 79vh;
                display: flex;
                background: url("../images/loader.gif") center center no-repeat;
            }

            .dtr-data {
                display: inline !important;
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
                                    Klik tombol <b><i class="mdi mdi-plus-circle"></i> Tambah</b> untuk menambah template.
                                </li>
                                <li class="mb-2">
                                    Klik tombol <b><i class="uil-trash-alt"></i></b> untuk menghapus master template.
                                </li>
                                <li class="mb-2">
                                    Klik tombol <b><i class="uil-eye"></i></b> untuk melihat preview master template.
                                </li>
                                <li class="mb-2">
                                    Klik tombol <b><i class="uil-down-arrow"></i></b> untuk mendownload master template.
                                </li>
                                <li class="mb-2">
                                    <a type="button" class="" ebutton" data-bs-toggle="modal" data-bs-target="#sample"><b>Klik di sini</b></a> untuk melihat contoh inputan template.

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
                                        <th data-priority="0">Nama Template</th>
                                        <th data-priority="1" width="5%"> Aksi </th>
                                    </tr>
                                </thead>
                                <tbody id="main"> </tbody>
                            </table>
                        </div>

                        @include('kecamatan.modal.Modaltemplate')
                    </div>
                </div>
            </div>
        </div>
    </div>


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
        @include('kecamatan.js.JStemplate')

    </x-slot>

</x-kecamatan-layout>
