<div class="modal fade" id="create" role="dialog" aria-labelledby="myLargeModalLabel1" aria-hidden="true" data-bs-backdrop="static" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myLargeModalLabel1">
                    Tambah desa
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
            </div>
            <div class="modal-body">
                <form class="" novalidate="" method="POST"
                    action="{{ route('kecamatan.dana.create') }}" id="create-form">
                    @csrf
                    <div class="row">
                        <div class="mb-3 col-md-12">
                            <x-label :value="__('Nama Sumber Dana')" for="nama" />
                            <x-input :data="['nama', 'nama']" type="text" required />
                            <x-invalid :value="__('Nama sumber dana harus diisi dengan benar')" />
                        </div>
                        <div class="mb-3 col-md-12">
                            <x-label :value="__('Singkatan')" for="singkat" />
                            <x-input :data="['singkat', 'singkat']" type="text" required />
                            <x-invalid :value="__('Singkatan harus diisi')" />
                        </div>
                        <div class="mb-3 col-md-12">
                            <x-label :value="__('Label Warna')" for="bg" />
                            <x-input :data="['bg', 'bg']" type="color" class="form-control-color" style="width:120px;" required value="#39AFD1" title="Klik untuk pilih warna" />
                        </div>
                    </div>

                    <div class="row g-2">
                        <div class="col-md-12 text-end">
                            <button type="button" class="btn btn-lighter me-2" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-info create-button">
                                SIMPAN
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="edit" role="dialog" aria-labelledby="myLargeModalLabel2" aria-hidden="true" data-bs-backdrop="static" tabindex="-1">
    <div class="modal-dialog ">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myLargeModalLabel2">
                    Edit desa
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
            </div>
            <div class="modal-body">
                <form class="" novalidate="" method="POST" action="{{ route('kecamatan.dana.update') }}" id="update-form">
                    @csrf
                    {{-- <input type="hidden" class="e-id" name="id" value=""> --}}
                    <input type="hidden" class="e-id" name="uuid" value="">
                    <div class="row">
                        <div class="mb-3 col-md-12">
                            <x-label :value="__('Nama Desa')" for="name2" />
                            <x-input :data="['nama', 'name2']" type="text" class="e-name" required />
                            <x-invalid :value="__('Nama sumber dana harus diisi dengan benar')" />
                        </div>
                        <div class="mb-3 col-md-12">
                            <x-label :value="__('Singkatan')" for="singkat2" />
                            <x-input :data="['singkat', 'singkat2']" class="e-singkat" type="text" required />
                            <x-invalid :value="__('Singkatan harus diisi')" />
                        </div>
                        <div class="mb-3 col-md-12">
                            <x-label :value="__('Label Warna')" for="bg2" />
                            <x-input :data="['bg', 'bg2']" type="color" class="form-control-color e-bg" style="width:120px;" required value="#39AFD1" title="Klik untuk pilih warna" />
                        </div>
                    </div>
                    <div class="row g-2">
                        <div class="col-md-12 text-end">
                            <button type="button" class="btn btn-lighter me-2" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-info update-button">
                                SIMPAN
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<form class="" novalidate="" method="POST"
    action="{{ route('kecamatan.dana.delete') }}" id="del-form">
    @csrf
    {{-- <input type="hidden" class="d-id" name="id" value=""> --}}
    <input type="hidden" class="d-id" name="uuid" value="">
</form>
