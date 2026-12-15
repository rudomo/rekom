<div class="modal fade" id="create" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" data-bs-backdrop="static" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myLargeModalLabel">
                    Tambah operator
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
            </div>
            <div class="modal-body">
                <form class="" novalidate="" method="POST"
                    action="{{ route('kecamatanOperator.store') }}" id="create-form">
                    @csrf
                    {{-- <input type="hidden" name="unit_id" value="{{ Auth::user()->unit_id }}"> --}}
                    <div class="row">
                        <div class="mb-3 col-md-6">
                            <x-label :value="__('Nama User')" for="name" />
                            <select class="form-control select5 custom-select c-u" data-toggle="select2" name="name" required>
                                <option></option>
                                @foreach ($user as $u)
                                    <option value="{{ $u->uuid }}">{{ $u->name }}</option>
                                @endforeach
                            </select>
                            <x-invalid :value="__('Nama harus diisi')" />
                        </div>

                        <div class="mb-3 col-md-6">
                            <x-label :value="__('Sumber Dana')" />
                            <select class="form-control select4 custom-select c-t" data-toggle="select2" name="template[]" multiple="multiple" required placeholder="xx">
                                @foreach ($template as $t)
                                    <option value="{{ $t->uuid }}">{{ $t->nama }} - {{ $t->singkat }}</option>
                                @endforeach
                            </select>
                            <x-invalid :value="__('Jabatan harus diisi/dipilih')" />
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



<form class="" novalidate="" method="DELETE"
    action="{{ route('kecamatanOperator.destroy', 'delete') }}" id="del-form">
    @csrf
    <input type="hidden" class="d-id" name="uuid" value="">
</form>
