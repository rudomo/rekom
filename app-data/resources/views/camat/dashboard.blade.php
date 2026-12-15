<x-camat-layout>
    <x-slot name="title">
        Dashboard Camat
    </x-slot>

    <x-slot name="header">
        Dashboard Camat
    </x-slot>

    <x-slot name="map">
        {{-- <li class="breadcrumb-item"><a href="javascript: void(0);" class="link-light">Hyper</a></li>
        <li class="breadcrumb-item"><a href="javascript: void(0);" class="link-light">Dashboard</a></li>
        <li class="breadcrumb-item active">Dashboard</li> --}}
    </x-slot>

    <x-slot name="style">
        <style>
            .placeholder {
                background-color: #BBB;
                color: rgba(160, 160, 160, 0);
            }
        </style>
    </x-slot>

    {{-- MAINSTART --}}
    <div class="row">
        <div class="col-12">
            <div class="card widget-inline">
                <div class="card-body p-0">
                    <div class="row g-0">
                        <div class="col-sm-6 col-lg-3">
                            <div class="card rounded-0 shadow-none m-0">
                                <div class="card-body text-center">
                                    <i class="ri-newspaper-line text-muted font-24"></i>
                                    <h3><span>{{ $pengajuan->count() }}</span></h3>
                                    <p class="text-muted font-15 mb-0">Rekomendasi Diajukan</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-lg-3">
                            <div class="card rounded-0 shadow-none m-0 border-start border-light text-warning">
                                <div class="card-body text-center ">
                                    <i class="ri-newspaper-line text-muted font-24"></i>
                                    <h3><span>{{ $pengajuan->where('status', 'diperiksa')->count() }}</span></h3>
                                    <p class="text-muted font-15 mb-0">Rekomendasi Diperiksa</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-lg-3">
                            <div class="card rounded-0 shadow-none m-0 border-start border-light text-info">
                                <div class="card-body text-center">
                                    <i class="ri-newspaper-line text-muted font-24"></i>
                                    <h3><span>{{ $pengajuan->whereIn('status', ['disetujui', 'selesai'])->count() }}</span></h3>
                                    <p class="text-muted font-15 mb-0">Rekomendasi Disetujui</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-lg-3">
                            <div class="card rounded-0 shadow-none m-0 border-start border-light">
                                <div class="card-body text-center">
                                    <i class="ri-line-chart-line text-muted font-24"></i>
                                    <h3><span>{{ duit($sum) }}</span>
                                        {{-- <h3><span>{{ duit(2890056001) }}</span> --}}
                                    </h3>
                                    <p class="text-muted font-15 mb-0">Pencairan</p>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row placeholder-glow" style="display:flex;">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="header-title">Pengajuan terakhir</h4>
                </div>
                <div class="card-body pt-0 dashboard">
                    @if ($pengajuan->count() == 0)
                        <div class="card-header bg-light-lighten border-top border-bottom border-light py-1 text-center">
                            <p class="m-0">Belum ada pengajuan rekomendasi.</p>
                        </div>
                    @endif
                    @foreach ($pengajuan->where('status', 'diperiksa')->sortByDesc('created_at')->take(5) as $p)
                        <a href="{{ route('kecamatan.check', $p->uuid) }}" class="text-secondary">
                            <div class="row border-bottom py-2">
                                <div class="col-9">
                                    <h5 class="font-14 my-1 text-truncate">
                                        {{ $p->judul }}
                                    </h5>
                                    <span class="text-muted font-13">{{ $p->unit->nama }}, {{ dateId(dateFromTimestamp($p->created_at)) }}</span>
                                </div>
                                <div class="col-3 text-center">
                                    <h5 class="font-14 my-1 fw-normal text-muted ">status</h5>
                                    @if ($p->status == 'dikirim')
                                        {!! status_badge('baru') !!}
                                    @else
                                        {!! status_badge($p->status) !!}
                                    @endif
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>


        {{-- <div class="col-lg-3" @desktop() style="display:flex;" @enddesktop()>
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center placeholder">
                    <h4 class="header-title">Jumlah rekomendasi</h4>
                </div>
                <div class="card-body placeholder">
                    <canvas id="chart2"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-3" @desktop() style="display:flex;" @enddesktop()>
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center placeholder">
                    <h4 class="header-title">Jumlah pencairan</h4>
                </div>
                <div class="card-body placeholder">
                    <canvas id="chart3"></canvas>
                </div>
            </div>
        </div> --}}

        <div class="col-lg-6 d-flex">
            <div class="row">
                <div class="col-6" @desktop() style="display:flex;" @enddesktop()>
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center placeholder">
                            <h4 class="header-title">Rekomendasi tahun {{ date('Y') }}</h4>
                        </div>
                        <div class="card-body placeholder">
                            <canvas id="chart2"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-6" @desktop() style="display:flex;" @enddesktop()>
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center placeholder">
                            <h4 class="header-title">Pencairan tahun {{ date('Y') }}</h4>
                        </div>
                        <div class="card-body placeholder">
                            <canvas id="chart3"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div class="col-lg-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center placeholder">
                    <h4 class="header-title">Pencairan per-bulan tahun {{ date('Y') }}</h4>
                </div>
                <div class="card-body placeholder">
                    <canvas id="chart" style="max-height: 300px;min-height:275px;"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center placeholder">
                    <h4 class="header-title">Rekomendasi per-bulan tahun {{ date('Y') }}</h4>
                </div>
                <div class="card-body placeholder">
                    <canvas id="chart4" style="max-height: 300px;min-height:275px;"></canvas>
                </div>
            </div>
        </div>


    </div>
    {{-- MAINEND --}}
    <x-slot name="toplink">
        <link href="{{ asset('assets/toastify/toastify.css') }}" rel="stylesheet" type="text/css">
    </x-slot>

    <x-slot name="bottomlink">
        <script src="{{ asset('assets/toastify/toastify.js') }}" type="text/javascript"></script>
        <script src="{{ asset('assets/apex/apexcharts-min.js') }}"></script>
        <script src=" https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
        <script src="{{ assetJS('js/resources/k-dashboard.js') }}"></script>
    </x-slot>

    <x-slot name="script"> </x-slot>

</x-camat-layout>
