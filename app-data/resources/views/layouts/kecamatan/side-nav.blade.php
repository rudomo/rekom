<div class="leftside-menu menuitem-active">

    <!-- Brand Logo Light -->
    <a href="{{ route('home') }}" class="logo logo-light">
        <span class="logo-lg">
            <img src="{{ asset('images/logo.png') }}" alt="logo">
        </span>
    </a>

    <!-- Brand Logo Dark -->
    <a href="{{ route('home') }}" class="logo logo-dark">
        <span class="logo-lg">
            <img src="{{ asset('images/logo-dark.png') }}" alt="dark logo">
        </span>
    </a>

    <!-- Sidebar Hover Menu Toggle Button -->
    <!-- <div class="button-sm-hover" data-bs-toggle="tooltip" data-bs-placement="right"
        aria-label="Show Full Sidebar" data-bs-original-title="Show Full Sidebar">
        <i class="ri-checkbox-blank-circle-line align-middle"></i>
    </div> -->

    <!-- Full Sidebar Menu Close Button -->
    <!-- <div class="button-close-fullsidebar">
        <i class="ri-close-fill align-middle"></i>
    </div> -->

    <!-- Sidebar -left -->
    <div class="h-100 show" id="leftside-menu-container" data-simplebar="init">
        <div class="simplebar-wrapper" style="margin: 0px;">
            <div class="simplebar-height-auto-observer-wrapper">
                <div class="simplebar-height-auto-observer"></div>
            </div>
            <div class="simplebar-mask">
                <div class="simplebar-offset" style="right: 0px; bottom: 0px;">
                    <div class="simplebar-content-wrapper" tabindex="0" role="region"
                        aria-label="scrollable content" style="height: 100%; overflow: hidden scroll;">
                        <div class="simplebar-content mt-1" style="padding: 0px;">
                            <!--- Sidemenu -->
                            <ul class="side-nav">

                                <li class="side-nav-title">Menu Operator</li>

                                <li class="side-nav-item">
                                    <a href="{{ route('kecamatan.dashboard') }}" class="side-nav-link">
                                        <i class="ri-dashboard-line"></i>
                                        <span> Dashboards </span>
                                    </a>
                                </li>

                                {{-- <li class="side-nav-item">
                                    <a href="{{ route('kecamatan.rekom') }}" class="side-nav-link">
                                        <i class="ri-newspaper-line"></i>
                                        @if (Onotification('rekom') > 0)
                                            <span class="badge bg-danger text-white float-end me-3">
                                                {{ Onotification('rekom') }}
                                                <script>
                                                    let title = document.title;
                                                    let notif = "{{ Onotification('rekom') }}";
                                                    document.title = "(" + notif + ") " + title;
                                                </script>
                                            </span>
                                        @endif
                                        <span> Pengajuan Berjalan </span>
                                    </a>
                                </li> --}}

                                {{-- <li class="side-nav-item">
                                    <a data-bs-toggle="collapse" href="#desax" aria-expanded="false"
                                        aria-controls="desax" class="side-nav-link">
                                        <i class="ri-newspaper-line"></i>
                                        <span> Per-Desa </span>
                                        <span class="menu-arrow"></span>
                                    </a>
                                    <div class="collapse" id="desax">
                                        <ul class="side-nav-second-level">
                                            @foreach (allDesa() as $d)
                                                <li>
                                                    <a href="{{ route('kecamatan.rekom.desa', $d->uuid) }}">{{ $d->nama }}
                                                        @if ($d->baru > 0)
                                                            <span class="badge rounded-pill bg-danger font-10" style="right:-10%;">
                                                                {{ $d->baru }}
                                                            </span>
                                                        @endif

                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </li> --}}

                                {{--  --}}
                                <li class="side-nav-item">
                                    <a data-bs-toggle="collapse" href="#menu" aria-expanded="false" aria-controls="menu" class="side-nav-link">
                                        <i class="ri-archive-line"></i>
                                        <span> Pengajuan Rekom </span>
                                        <span class="menu-arrow"></span>
                                        @if (Onotification('rekom') > 0)
                                            <span class="badge bg-danger text-white float-end me-4" style="margin-right: 2.5rem !important;">
                                                {{ Onotification('rekom') }}
                                                <script>
                                                    let title = document.title;
                                                    let notif = "{{ Onotification('rekom') }}";
                                                    document.title = "(" + notif + ") " + title;
                                                </script>
                                            </span>
                                        @endif
                                    </a>
                                    <div class="collapse" id="menu">
                                        <ul class="side-nav-second-level">
                                            <li>
                                                <a href="{{ route('kecamatan.rekom') }}">SEMUA
                                                    {{-- @if (Onotification('rekom') > 0)
                                                        <span class="badge bg-danger text-white float-end me-4">
                                                            {{ Onotification('rekom') }}
                                                            <script>
                                                                let title = document.title;
                                                                let notif = "{{ Onotification('rekom') }}";
                                                                document.title = "(" + notif + ") " + title;
                                                            </script>
                                                        </span>
                                                    @endif --}}

                                                </a>
                                            </li>
                                            <li class="side-nav-item">
                                                <a data-bs-toggle="collapse" href="#menu-desa" aria-expanded="false" aria-controls="menu-desa">
                                                    <span>Per-desa</span>
                                                    <span class="menu-arrow"></span>
                                                </a>
                                                <div class="collapse" id="menu-desa">
                                                    <ul class="side-nav-third-level">
                                                        @foreach (allDesa() as $d)
                                                            <li>
                                                                <a href="{{ route('kecamatan.rekom.desa', $d->uuid) }}">{{ $d->nama }}
                                                                    @if ($d->baru > 0)
                                                                        <span class="badge rounded-pill bg-danger font-10" style="right:-10%;">
                                                                            {{ $d->baru }}
                                                                        </span>
                                                                    @endif

                                                                </a>
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </li>


                                {{--  --}}
                                {{-- arsip --}}
                                <li class="side-nav-item">
                                    <a data-bs-toggle="collapse" href="#arsip" aria-expanded="false" aria-controls="arsip" class="side-nav-link">
                                        <i class="ri-archive-fill"></i>
                                        <span> Pengajuan Selesai </span>
                                        <span class="menu-arrow"></span>
                                    </a>
                                    <div class="collapse" id="arsip">
                                        <ul class="side-nav-second-level">
                                            <li>
                                                <a href="{{ route('kecamatan.arsip', [session('ta')]) }}">SEMUA</a>
                                            </li>
                                            <li class="side-nav-item">
                                                <a data-bs-toggle="collapse" href="#arsip-desa" aria-expanded="false" aria-controls="menu-desa">
                                                    <span>Per-desa</span>
                                                    <span class="menu-arrow"></span>
                                                </a>
                                                <div class="collapse" id="arsip-desa">
                                                    <ul class="side-nav-third-level">
                                                        @foreach (allDesa() as $ds)
                                                            <li>
                                                                <a href="{{ route('kecamatan.arsip.desa', [session('ta'), $ds->uuid]) }}">{{ $ds->nama }} </a>
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                    {{-- <div class="collapse" id="arsip">
                                        <ul class="side-nav-third-level">
                                            <li>
                                                <a href="{{ route('kecamatan.arsip', [config('app.app_folder')]) }}">SEMUA</a>
                                            </li>
                                            @foreach (allDesa() as $ds)
                                                <li>
                                                    <a href="{{ route('kecamatan.arsip.desa', [session('ta'), $ds->uuid]) }}">{{ $ds->nama }} </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div> --}}
                                </li>


                                @if (Auth::user()->role == 'admin-kecamatan')
                                    <li class="side-nav-title mt-1">Menu Admin</li>
                                    <li class="side-nav-item">
                                        <a data-bs-toggle="collapse" href="#user4" aria-expanded="false"
                                            aria-controls="user4" class="side-nav-link">
                                            <i class="ri-settings-4-line"></i>
                                            <span> Setting Pengajuan </span>
                                            <span class="menu-arrow"></span>
                                        </a>
                                        <div class="collapse" id="user4">
                                            <ul class="side-nav-second-level">
                                                <li>
                                                    <a href="{{ route('kecamatan.dana') }}">Sumber Dana</a>
                                                </li>
                                                <li>
                                                    <a href="{{ route('kecamatan.master') }}">Master Template</a>
                                                </li>
                                                <li>
                                                    <a href="{{ route('kecamatan.template') }}">Template Pengajuan</a>
                                                </li>
                                                <li>
                                                    <a href="{{ route('kecamatan.masterchecklist') }}">Daftar Checklist</a>
                                                </li>
                                            </ul>
                                        </div>
                                    </li>

                                    <li class="side-nav-item">
                                        <a data-bs-toggle="collapse" href="#mkecamatan" aria-expanded="false"
                                            aria-controls="mkecamatan" class="side-nav-link">
                                            <i class="ri-settings-4-line"></i>
                                            <span>Setting Kecamatan </span>
                                            <span class="menu-arrow"></span>
                                        </a>
                                        <div class="collapse" id="mkecamatan">
                                            <ul class="side-nav-second-level">
                                                <li>
                                                    <a href="{{ route('kecamatan.profile') }}">Profil Kecamatan</a>
                                                </li>
                                                <li>
                                                    <a href="{{ route('kecamatan.desa.jabatan', 'kecamatan') }}">Daftar Jabatan</a>
                                                </li>
                                                <li>
                                                    <a href="{{ route('kecamatan.user') }}">Daftar Pengguna</a>
                                                </li>
                                                <li>
                                                    <a href="{{ route('kecamatanOperator.index') }}">Daftar Operator</a>
                                                </li>
                                            </ul>
                                        </div>
                                    </li>


                                    <li class="side-nav-item">
                                        <a data-bs-toggle="collapse" href="#user1" aria-expanded="false"
                                            aria-controls="user1" class="side-nav-link">
                                            <i class="ri-settings-4-line"></i>
                                            <span>Setting Desa </span>
                                            <span class="menu-arrow"></span>
                                        </a>
                                        <div class="collapse" id="user1">
                                            <ul class="side-nav-second-level">
                                                <li>
                                                    <a href="{{ route('kecamatan.desa') }}">Daftar Desa</a>
                                                </li>
                                                <li>
                                                    <a href="{{ route('kecamatan.desa.jabatan', 'desa') }}">Daftar Jabatan</a>
                                                </li>
                                                <li>
                                                    <a href="{{ route('kecamatan.user.desa') }}">Daftar Pengguna</a>
                                                </li>
                                            </ul>
                                        </div>
                                    </li>
                                @endif


                                <li class="side-nav-title mt-1">Setting</li>

                                <li class="side-nav-item">
                                    <a href="{{ route('kecamatan.account') }}" class="side-nav-link">
                                        <i class="ri-user-settings-line"></i>
                                        <span>Kelola Akun</span>
                                    </a>
                                </li>
                                <li class="side-nav-item">
                                    <a href="{{ route('logout') }}" class="side-nav-link">
                                        <i class="ri-logout-circle-r-line"></i>
                                        <span> Logout </span>
                                    </a>
                                </li>
                                <!-- Help Box -->
                                {{-- <div class="help-box text-white text-center">
                                    <a href="javascript: void(0);" class="float-end close-btn text-white">
                                        <i class="mdi mdi-close"></i>
                                    </a>
                                    <img src="images/help-icon.svg" height="90" alt="Helper Icon Image">
                                    <h5 class="mt-3">Unlimited Access</h5>
                                    <p class="mb-3">Upgrade to plan to get access to unlimited reports</p>
                                    <a href="javascript: void(0);" class="btn btn-secondary btn-sm">Upgrade</a>
                                </div> --}}
                                <!-- end Help Box -->


                            </ul>
                            <!--- End Sidemenu -->

                            <div class="clearfix"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="simplebar-placeholder" style="width: auto; height: 1951px;"></div>
        </div>
        <div class="simplebar-track simplebar-horizontal" style="visibility: hidden;">
            <div class="simplebar-scrollbar" style="width: 0px; display: none;"></div>
        </div>
        <div class="simplebar-track simplebar-vertical" style="visibility: visible;">
            <div class="simplebar-scrollbar"
                style="height: 213px; transform: translate3d(0px, 0px, 0px); display: block;"></div>
        </div>
    </div>
</div>
