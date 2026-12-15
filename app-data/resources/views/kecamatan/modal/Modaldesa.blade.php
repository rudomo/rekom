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
                    action="{{ route('kecamatan.desa.create.action') }}" id="create-form">
                    @csrf
                    <div class="row">
                        <div class="mb-3 col-md-12">
                            <x-label :value="__('Nama Desa')" for="name" />
                            <x-input :data="['nama', 'name']" type="text" pattern="[a-zA-Z][a-zA-Z ]+" required />
                            <x-invalid :value="__('Nama desa harus diisi dengan benar')" />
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
                <form class="" novalidate="" method="POST" action="{{ route('kecamatan.desa.update.action') }}" id="update-form">
                    @csrf
                    {{-- <input type="hidden" class="e-id" name="id" value=""> --}}
                    <input type="hidden" class="e-id" name="uuid" value="">
                    <div class="row">
                        <div class="mb-3 col-md-12">
                            <x-label :value="__('Nama Desa')" for="name2" />
                            <x-input :data="['nama', 'name2']" type="text" class="e-name" pattern="^(?!admin$)[a-zA-Z][a-zA-Z ]+" required />
                            <x-invalid :value="__('Nama desa harus diisi dengan benar')" />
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
    action="{{ route('kecamatan.desa.delete.action') }}" id="del-form">
    @csrf
    {{-- <input type="hidden" class="d-id" name="id" value=""> --}}
    <input type="hidden" class="d-id" name="uuid" value="">
</form>
