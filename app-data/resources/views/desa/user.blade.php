<x-desa-layout>
    <x-slot name="title">
        Manajemen User Desa {{ Auth::user()->unit->nama }}
    </x-slot>

    <x-slot name="header">
        Daftar User / PKA
    </x-slot>

    <x-slot name="map">
        {{-- <li class="breadcrumb-item"><a href="{{ route('desa.dashboard') }}" class="link-light">Dashboard</a></li>
        <li class="breadcrumb-item active">User</li> --}}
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
                                {{-- @mobile() --}}
                                <div class="card-widgets float-end" style="margin-top: -5px;">
                                    <a data-bs-toggle="collapse" href="#cardCollpase1" role="button" aria-expanded="false" aria-controls="cardCollpase1"><i
                                            class="mdi mdi-minus"></i></a>
                                </div>
                                {{-- @endmobile() --}}
                            </h6>
                            <ul class="font-13 ps-2 @mobile() collapse @endmobile()" id="cardCollpase1">

                                <li class="mb-2">
                                    Klik tombol <b><i class="mdi mdi-dots-horizontal"></i></b> untuk membuka tombol edit dan ubah password.
                                </li>
                                <li class="mb-2">
                                    Klik tombol <b><i class="uil-pen"></i></b> untuk mengubah data user.
                                </li>
                                <li class="mb-2">
                                    Klik tombol <b><i class="uil-key-skeleton"></i></b> untuk mengubah password user.
                                </li>

                            </ul>
                            <hr>
                        </div>
                    </div>
                    <!-- End Left sidebar -->

                    <div class="page-aside-right">
                        <div class="table-responsive">
                            <table id="datatable-buttons" class="table table-hover dt-responsive nowrap w-100">
                                <thead class="table-light ">
                                    <tr>
                                        {{-- <th>Id</th> --}}
                                        <th data-priority="0">Nama</th>
                                        <th data-priority="2">Email</th>
                                        <th>No. HP</th>
                                        <th>Jabatan</th>
                                        <th data-priority="3">Hak Akses</th>
                                        <th data-priority="1" width="5%">@mobile() Aksi @endmobile() </th>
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
    {{--  --}}

    {{--  --}}
    @include('desa.modal.modal-user')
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
        @include('desa.js.js-user')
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
                    dropdownParent: $('#create'),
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

            function tog(v) {
                return v ? "addClass" : "removeClass";
            }
            $(document).on("input", ".clearable", function() {
                $(this)[tog(this.value)]("x");
            }).on("mousemove", ".x", function(e) {
                $(this)[tog(this.offsetWidth - 25 < e.clientX - this.getBoundingClientRect().left)]("onX");
            }).on("touchstart click", ".onX", function(ev) {
                ev.preventDefault();
                $(this).removeClass("x onX").val("").change();
            });
        </script>
    </x-slot>

</x-desa-layout>
