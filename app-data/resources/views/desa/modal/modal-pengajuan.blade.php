<div class="modal fade" id="view" role="dialog" aria-labelledby="myLargeModalLabel1" aria-hidden="true" tabindex="-1">
    <div class="modal-dialog modal-xlg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myLargeModalLabel1">
                    Detail Pengajuan Rekomendasi
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
            </div>

            <div class="modal-body">

                <div class="alert d-none" role="alert" id="alert">
                    <strong class="alert-title"></strong>
                    <br>
                    <span class="alert-body"></span>
                </div>

                <div class="alert alert-warning d-none" role="alert" id="catatan">
                    <strong>Catatan:</strong>
                    <br>
                    <span class="alert-body">

                    </span>
                </div>


                <div class="row mb-2">
                    <div class=" col-md-3 fw-bold">
                        Status
                    </div>
                    <div class="col-md-9 status">

                    </div>
                </div>

                <div class="row mb-2">
                    <div class=" col-md-3 fw-bold">
                        Tanggal Pengajuan
                    </div>
                    <div class="col-md-9 tanggal">

                    </div>
                </div>
                <div class="row mb-2">
                    <div class=" col-md-3 fw-bold">
                        Nama/Uraian Pengajuan
                    </div>
                    <div class="col-md-9 nama">

                    </div>
                </div>

                <div class="row mb-2">
                    <div class="col-md-3 fw-bold">
                        Nomor SPP
                    </div>
                    <div class="col-md-9 nomor">

                    </div>
                </div>

                <div class="row mb-2">
                    <div class="col-md-3 fw-bold">
                        Sumber Dana
                    </div>
                    <div class="col-md-9 sumberdana">

                    </div>
                </div>


                <div class="row mb-2">
                    <div class="col-md-3 fw-bold">
                        Bidang Kegiatan
                    </div>
                    <div class="col-md-9 bidang">

                    </div>
                </div>


                <div class="row mb-2">
                    <div class="col-md-3 fw-bold">
                        Nilai
                    </div>
                    <div class="col-md-9 nilai">
                    </div>
                </div>


                <div class="row mb-2">
                    <div class="col-md-3 fw-bold">
                        Terbilang
                    </div>
                    <div class="col-md-9 terbilang text-capitalize">
                    </div>
                </div>

                <div class="row mb-2">
                    <div class="col-md-3 fw-bold">
                        Dokumen Lampiran
                    </div>
                    <div class="col-md-9 berkas">

                    </div>

                </div>

                <div class="mb-3" id="daftar_lampiran">

                </div>
                {{-- 
                <div class="row g-2">
                    <div class="col-md-12 text-end form">

                    </div>
                </div> --}}
            </div>
            <div class="modal-footer form">

            </div>
        </div>
    </div>
</div>

<form class="" novalidate="" method="POST"
    action="{{ route('pengajuan.send') }}" id="send-form">
    @csrf
    <input type="hidden" class="uuid" name="uuid" value="">
</form>

<form class="" novalidate="" method="POST"
    action="{{ route('pengajuan.delete') }}" id="del-form">
    @csrf
    <input type="hidden" class="delete" name="uuid" value="">
</form>
