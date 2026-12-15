<x-desa-layout>
    <x-slot name="title">
        Data Profil Desa
    </x-slot>

    <x-slot name="header">
        Profil Desa
    </x-slot>

    <x-slot name="map">
        <li class="breadcrumb-item"><a href="{{ route('desa.dashboard') }}" class="link-light">Dashboard</a></li>
        <li class="breadcrumb-item active">Profil Desa</li>
    </x-slot>

    <x-slot name="style">
    </x-slot>

    {{-- MAINSTART --}}


    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <!-- End Left sidebar -->
                    <div class="page-aside-left p-0">
                        <div class="d-grid rounded">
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
                                    Data kecamatan digunakan pada kop surat rekomendasi.
                                </li>
                                <li class="mb-2">
                                    Tulis alamat dengan lengkap, contoh: JL. Raya Ngrayun No. 01, Ngrayun, Ponorogo, Jawa Timur
                                </li>
                                <li class="mb-2">
                                    Data camat digunakan pada tandatangan surat rekomendasi.
                                </li>
                                <li class="mb-2">
                                    Pastikan data diisi dengan benar.
                                </li>
                            </ul>
                            <hr>
                        </div>
                    </div>
                    <div class="page-aside-right">
                        <form class="needs-validation placeholder-glow" novalidate method="POST" action="{{ route('desa.profile.update') }}" id="form">
                            @csrf
                            {{-- <input type="hidden" name="uuid" id="uuid" value=""> --}}
                            <h4 class="header-title mb-2 text-dark">DATA DESA</h4>
                            <div class="row">
                                <div class="mb-3 col-md-6 ">
                                    <x-label :value="__('Nama Desa')" for="nama" />
                                    <x-input :data="['nama', 'nama']" type="text" pattern="[a-zA-Z][a-zA-Z ]+" required class="placeholder bg-light" disabled />
                                    <x-invalid :value="__('Nama desa harus diisi dengan benar')" />
                                </div>
                                <div class="mb-3 col-md-6">
                                    <x-label :value="__('Kode Desa')" for="kode" />
                                    <x-input :data="['kode', 'kode']" type="text" required class="placeholder bg-light" disabled />
                                    <x-invalid :value="__('Kode perangkat daerah harus diisi dengan benar')" />
                                </div>
                            </div>
                            <div class="row">
                                <div class="mb-3 col-md-6">
                                    <x-label :value="__('Alamat Desa')" for="alamat" />
                                    <x-textarea :data="['alamat', 'alamat']" required class="placeholder bg-light" style="height: 127px;" disabled />
                                    <x-invalid :value="__('Alamat desa harus diisi dengan benar')" />
                                </div>
                                <div class="mb-3 col-md-6">
                                    <div class="row">
                                        <div class="mb-3 col-md-12">
                                            <x-label :value="__('Kode Pos')" for="kodepos" />
                                            <x-input :data="['kodepos', 'kodepos']" type="text" pattern="[0-9]{5}" required class="placeholder bg-light" disabled />
                                            <x-invalid :value="__('Kodepos harus diisi dengan benar')" />
                                        </div>
                                        <div class="col-md-12">
                                            <x-label :value="__('Nomor Telepon')" for="telp" />
                                            <x-input :data="['telp', 'telp']" type="text" required class="placeholder bg-light" disabled />
                                            <x-invalid :value="__('Nomor telepon harus diisi dengan benar')" />
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="mb-3 col-md-6">
                                    <x-label :value="__('Alamat Email *')" for="email" />
                                    <x-input :data="['email', 'email']" type="email" class="placeholder bg-light" disabled />
                                    <x-invalid :value="__('Isi dengan alamat email yang benar, kosongi jika tidak ada')" />
                                    <span class="text-muted small">* Kosongi jika tidak ada.</span>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <x-label :value="__('Alamat Website *')" for="website" />
                                    <x-input :data="['website', 'website']" type="text" class="placeholder bg-light" disabled />
                                    <x-invalid :value="__('Isi dengan alamat website yang benar, kosongi jika tidak ada')" />
                                    <span class="text-muted small">* Kosongi jika tidak ada.</span>

                                </div>
                            </div>

                            <hr class="mt-3">
                            <h4 class="header-title mb-2 mt-1 text-dark">DATA KEPALA DESA</h4>
                            <div class="row">
                                <div class="mb-3 col-md-6">
                                    <x-label :value="__('Nama Lengkap Kepala Desa')" for="kepala" />
                                    <x-input :data="['kepala', 'kepala']" type="text" required class="placeholder bg-light" disabled />
                                    <x-invalid :value="__('Nama lengkap kepala desa harus diisi dengan benar')" />
                                </div>
                                {{-- <div class="mb-3 col-md-6">
                                    <x-label :value="__('NIP Camat')" for="nip" />
                                    <x-input :data="['nip', 'nip']" type="text" required class="placeholder bg-light" disabled />
                                    <x-invalid :value="__('NIP Camat harus diisi dengan benar')" />
                                </div> --}}
                            </div>
                            {{-- <div class="row">
                                <div class="mb-3 col-md-6">
                                    <x-label :value="__('Pangkat/Golongan Camat')" for="pangkat" />
                                    <x-input :data="['pangkat', 'pangkat']" type="text" required class="placeholder bg-light" disabled />
                                    <x-invalid :value="__('Pangkat/Golongan Camat harus diisi dengan benar')" />
                                </div>
                                <div class="col-md-6"> </div>
                            </div> --}}
                            <div class="col-md-12 text-end ">
                                <button type="submit" class="btn btn-info placeholder bg-info" disabled>
                                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> MENGAMBIL DATA
                                </button>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
    {{-- @include('kecamatan.modal.Modaluserdesa') --}}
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
        <script src="{{ asset('assets/select2/js/select2.no.title.plugin.js') }}"></script>
        {{-- <script src="{{ asset('/resources/desa-profile.js') }}"></script> --}}
        <script src="{{ asset('/resources/desa-profile.js') }}"></script>
    </x-slot>

    <x-slot name="script">

    </x-slot>

</x-desa-layout>
