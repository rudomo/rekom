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

            /* Chrome, Safari, Edge, Opera */
            input::-webkit-outer-spin-button,
            input::-webkit-inner-spin-button {
                -webkit-appearance: none;
                margin: 0;
            }

            /* Firefox */
            input[type=number] {
                -moz-appearance: textfield;
            }
        </style>
    </x-slot>
    {{-- MAINSTART --}}
    <div class="row">
        <div class="col-12">
            @include('desa.modal.pengajuan-create')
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
                <script src="{{ asset('resources/js.dpc.js') }}"></script>
            </x-slot>

            <x-slot name="script">
                <script>
                    $(function() {
                        $('.select-bidang').select2({
                            selectionTitleAttribute: false,
                            minimumResultsForSearch: -1,
                            placeholder: "Pilih bidang kegiatan"
                        });
                        $('.select2-search__field').css("width", "auto");
                    });

                    $(function() {
                        $('.select-sumberdana').select2({
                            selectionTitleAttribute: false,
                            minimumResultsForSearch: -1,
                            placeholder: "Pilih sumber dana"
                        });
                        $('.select2-search__field').css("width", "auto");
                    });

                    $(function() {
                        $('.select3').select2({
                            selectionTitleAttribute: false,
                            // dropdownParent: $('#create'),
                            minimumResultsForSearch: -1,
                        });
                        $('.select2-search__field').css("width", "auto");
                    });
                </script>
            </x-slot>

</x-desa-layout>
