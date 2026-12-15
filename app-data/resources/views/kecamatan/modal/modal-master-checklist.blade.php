<div class="modal fade" id="create" role="dialog" aria-labelledby="myLargeModalLabel1" aria-hidden="true" data-bs-backdrop="static" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myLargeModalLabel1">
                    Tambah list
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
            </div>
            <div class="modal-body">
                <form class="" novalidate="" method="POST"
                    action="{{ route('kecamatan.msccreate') }}" id="form-create">
                    @csrf
                    <div class="row">
                        <div class="mb-3 col-md-12">
                            <x-label :value="__('Nama Dokumen')" for="name" />
                            <x-input :data="['list', 'name']" type="text" required />
                            <x-invalid :value="__('Nama dokumen harus diisi')" />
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
                    Edit List
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
            </div>
            <div class="modal-body">
                <form class="" novalidate="" method="POST" action="{{ route('kecamatan.mscupdate') }}" id="form-update">
                    @csrf
                    <input type="hidden" class="id" name="id" value="">
                    <div class="row">
                        <div class="mb-3 col-md-12">
                            <x-label :value="__('Nama Dokumen')" for="name2" />
                            <x-input :data="['list', 'name2']" type="text" class="e-name" required />
                            <x-invalid :value="__('Nama dokumen harus diisi')" />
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


<form class="" novalidate="" method="POST" action="{{ route('kecamatan.mscdelete') }}" id="form-delete">
    @csrf
    <input type="hidden" class="id" name="id" value="">
    <input type="hidden" class="list" name="list" value="">
</form>
