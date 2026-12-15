<div class="modal fade" id="create" role="dialog" aria-labelledby="myLargeModalLabel1" aria-hidden="true" data-bs-backdrop="static" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myLargeModalLabel1">
                    Tambah master template
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
            </div>
            <div class="modal-body">
                <form class="" novalidate="" method="POST" enctype="multipart/form-data"
                    action="{{ route('kecamatan.master.create') }}" id="create-form">
                    @csrf
                    <div class="row">
                        <div class="mb-3 col-md-12">
                            <x-label :value="__('Nama Template')" for="nama" />
                            <x-input :data="['nama', 'nama']" type="text" required />
                            <x-invalid :value="__('Nama templete harus diisi')" />
                        </div>
                        <div class="mb-3 col-md-12">
                            <x-label :value="__('File .docx')" for="file" />
                            <x-input :data="['file', 'file']" type="file" required accept=".docx" />
                            <x-invalid :value="__('File harus diisi')" />
                        </div>
                    </div>

                    <div class="row g-2">
                        <div class="col-md-12 text-end">
                            <button type="button" class="btn btn-lighter me-2" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-info create-button">
                                {{-- <button type="submit" class="btn btn-info"> --}}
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
                    Edit master template
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
            </div>
            <div class="modal-body">
                <form class="" novalidate="" method="POST" action="{{ route('kecamatan.master.update') }}" id="update-form">
                    @csrf
                    {{-- <input type="hidden" class="e-id" name="id" value=""> --}}
                    <input type="hidden" class="e-id" name="uuid" value="">
                    <div class="row">
                        <div class="mb-3 col-md-12">
                            <x-label :value="__('Nama Template')" for="nama2" />
                            <x-input :data="['nama', 'nama2']" class="e-name" type="text" required />
                            <x-invalid :value="__('Nama templete harus diisi')" />
                        </div>
                        <div class="mb-3 col-md-12">
                            <x-label :value="__('File .docx')" for="file2" />
                            <x-input :data="['file', 'file2']" type="file" accept=".docx" />
                            <x-invalid :value="__('File harus diisi')" />
                            <span class="text-muted small">(tidak perlu diisi jika tidak diubah)</span>
                        </div>
                        <div class="row g-2">
                            <div class="col-md-12 text-end">
                                <button type="button" class="btn btn-lighter me-2" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-info update-button">
                                    SIMPAN
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="eye" role="dialog" aria-labelledby="modal3" aria-hidden="true" data-bs-backdrop="static" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="modal3">
                    Preview template
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
            </div>

            <div class="modal-body">
                <button class="btn btn-sm btn-secondary ps-1 pe-1 font-12" id="refresh">
                    Muat ulang
                </button>
                <div class="iframe-container">
                    <iframe src="" allow="autoplay" style="width:100%;" id="preview"></iframe>
                </div>

            </div>
        </div>
    </div>
</div>


<form class="" novalidate="" method="POST"
    action="{{ route('kecamatan.master.delete') }}" id="del-form">
    @csrf
    <input type="hidden" class="d-id" name="uuid" value="">
</form>
