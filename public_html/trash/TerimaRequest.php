<!DOCTYPE html>
<html lang="en" data-bs-theme="light" data-layout-mode="detached" data-menu-color="light" data-topbar-color="brand"
    data-layout-position="fixed" data-sidenav-size="default" class="menuitem-active">

<head>
    <meta http-equiv="content-type" content="text/html; charset=UTF-8">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="gv7bCVCOTHBbWlUCGLiQe1gDYRxjRTFaC9KNYgQH">

    <title>Manajemen Pengajuan Rekomendasi</title>

    <link rel="shortcut icon" href="http://127.0.0.1:8000/images/favicon.png">

    <link rel="stylesheet" href="http://127.0.0.1:8000/assets/select2/css/select2.css" />
                <link href="http://127.0.0.1:8000/assets/datatables/dataTables.bootstrap5.min.css" rel="stylesheet" type="text/css">
                <link href="http://127.0.0.1:8000/assets/datatables/responsive.bootstrap5.min.css" rel="stylesheet" type="text/css">
                <link href="http://127.0.0.1:8000/assets/datatables/buttons.bootstrap5.min.css" rel="stylesheet" type="text/css">
                <link href="http://127.0.0.1:8000/assets/swal2/sweetalert2.css" rel="stylesheet" type="text/css">
                <link href="http://127.0.0.1:8000/assets/toastify/toastify.css" rel="stylesheet" type="text/css">

    <script src="http://127.0.0.1:8000/js/hyper-config.js"></script>
    <link href="http://127.0.0.1:8000/css/app-saas.min.css" rel="stylesheet" type="text/css" id="app-style">
    <link href="http://127.0.0.1:8000/css/icons.min.css" rel="stylesheet" type="text/css">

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

            .card-drop {
                background-color: #EAEFF4 !important;
                --ct-btn-padding-y: 0.0rem;
                --ct-btn-padding-x: 0.5rem;
            }

            .nav-tabs.nav-bordered li a {
                border-bottom: solid 2px #EEE;
            }

            .nav-tabs.nav-bordered li a.active {
                color: #555;
            }
        </style>
    <style>
        .dtr-data {
            -webkit-box-flex: 0;
            -ms-flex: 0 0 auto;
            flex: 0 0 auto;
            width: 100%;
            display: flex;
            white-space: normal !important;
        }

        table.dataTable>tbody>tr.child ul.dtr-details>li:first-child {
            padding-right: 5px;
        }

        .btn-aksi>.dtr-data {
            display: inline !important;
        }
    </style>

    <script type="module" src="http://[::1]:5173/@vite/client"></script><script type="module" src="http://[::1]:5173/resources/js/app.js"></script></head>

<body class="show" onload="checkin()">

    <div class="wrapper">
        <div class="navbar-custom">
    <div class="topbar container-fluid">
        <div class="d-flex align-items-center gap-lg-2 gap-1">
            <!-- Sidebar Menu Toggle Button -->

            <!-- Topbar Brand Logo -->
            <div class="logo-topbar">
                <!-- Logo light -->
                <a href="/" class="logo-light">
                    <span class="logo-lg">
                        <img src="http://127.0.0.1:8000/images/logo.png" alt="logo">
                    </span>
                </a>
            </div>

            <button class="button-toggle-menu" id="togmenu">
                <i class="mdi mdi-menu-open" id="flipmenu"></i>
            </button>



        </div>

        <ul class="topbar-menu d-flex align-items-center gap-3">

            


            <li class="dropdown notification-list">
                <a class="nav-link dropdown-toggle arrow-none" data-bs-toggle="dropdown" href="#" role="button"
                    aria-haspopup="false" aria-expanded="false">
                    <i class="ri-notification-3-line font-22"></i>
                    <span id="bell" class="position-absolute translate-middle badge rounded-pill bg-warning font-10"
                        style="top: 23px;left:24px;">2</span>
                </a>
                <div class="dropdown-menu dropdown-menu-end dropdown-menu-animated dropdown-lg py-0"
                    style="position: absolute; inset: 0px 0px auto auto; margin: 0px; transform: translate3d(0px, 72px, 0px);"
                    data-popper-placement="bottom-end">
                    <div class="p-2 border-0">
                        <div class="row align-items-center">
                            <div class="col">
                                <h6 class="m-0 font-16 fw-semibold"> Notification</h6>
                            </div>
                        </div>
                    </div>

                    <div class="px-2" style="max-height: 300px;" data-simplebar="init">
                        <div class="simplebar-wrapper" style="margin: 0px -12px;">
                            <div class="simplebar-height-auto-observer-wrapper">
                                <div class="simplebar-height-auto-observer"></div>
                            </div>
                            <div class="simplebar-mask">
                                <div class="simplebar-offset" style="right: 0px; bottom: 0px;">
                                    <div class="simplebar-content-wrapper" tabindex="0" role="region"
                                        aria-label="scrollable content"
                                        style="height: auto; overflow: hidden scroll;">
                                        <div class="simplebar-content" style="padding: 0px 12px;">


                                            <a href="javascript:void(0);"
                                                class="dropdown-item p-0 notify-item card unread-noti shadow-none mb-2">
                                                <div class="card-body">
                                                    <div class="d-flex align-items-center">
                                                        <div class="flex-shrink-0">
                                                            <div class="notify-icon bg-danger">
                                                                <i class="mdi mdi-file-remove"></i>
                                                            </div>
                                                        </div>
                                                        <div class="flex-grow-1 text-truncate ms-2">
                                                            <h5 class="noti-item-title fw-semibold font-14">
                                                                Ditolak
                                                                <small
                                                                    class="fw-normal text-muted ms-1">1 min
                                                                    ago</small>
                                                            </h5>
                                                            <small class="noti-item-subtitle text-muted">Persetujuan Pencairan Honor Staf Kantor Desa</small>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                            <a href="javascript:void(0);"
                                                class="dropdown-item p-0 notify-item card read-noti shadow-none mb-2">
                                                <div class="card-body">
                                                    <div class="d-flex align-items-center">
                                                        <div class="flex-shrink-0">
                                                            <div class="notify-icon bg-warning">
                                                                <i class="mdi mdi-file-refresh"></i>
                                                            </div>
                                                        </div>
                                                        <div class="flex-grow-1 text-truncate ms-2">
                                                            <h5 class="noti-item-title fw-semibold font-14">
                                                                Diproses <small class="fw-normal text-muted ms-1">1
                                                                    hours ago</small></h5>
                                                            <small class="noti-item-subtitle text-muted">
                                                                Persetujuan Pencairan Dana Pembangunan
                                                            </small>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                            <a href="javascript:void(0);"
                                                class="dropdown-item p-0 notify-item card read-noti shadow-none mb-2">
                                                <div class="card-body">
                                                    <div class="d-flex align-items-center">
                                                        <div class="flex-shrink-0">
                                                            <div class="notify-icon bg-success">
                                                                <i class="mdi mdi-file-check"></i>
                                                            </div>
                                                        </div>
                                                        <div class="flex-grow-1 text-truncate ms-2">
                                                            <h5 class="noti-item-title fw-semibold font-14">
                                                                Disetujui <small class="fw-normal text-muted ms-1">1
                                                                    hours ago</small></h5>
                                                            <small class="noti-item-subtitle text-muted">
                                                                Pencairan Biaya Konsumsi Kegiatan 17 Agustus
                                                            </small>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                            <a href="javascript:void(0);"
                                                class="dropdown-item p-0 notify-item card unread-noti shadow-none mb-2">
                                                <div class="card-body">
                                                    <div class="d-flex align-items-center">
                                                        <div class="flex-shrink-0">
                                                            <div class="notify-icon bg-danger">
                                                                <i class="mdi mdi-file-remove"></i>
                                                            </div>
                                                        </div>
                                                        <div class="flex-grow-1 text-truncate ms-2">
                                                            <h5 class="noti-item-title fw-semibold font-14">
                                                                Ditolak
                                                                <small
                                                                    class="fw-normal text-muted ms-1">1 min
                                                                    ago</small>
                                                            </h5>
                                                            <small class="noti-item-subtitle text-muted">Persetujuan Pencairan Honor Staf Kantor Desa</small>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="simplebar-placeholder" style="width: auto; height: 524px;"></div>
                        </div>
                        <div class="simplebar-track simplebar-horizontal" style="visibility: hidden;">
                            <div class="simplebar-scrollbar" style="width: 0px; display: none;"></div>
                        </div>
                        <div class="simplebar-track simplebar-vertical" style="visibility: visible;">
                            <div class="simplebar-scrollbar"
                                style="height: 171px; display: block; transform: translate3d(0px, 0px, 0px);">
                            </div>
                        </div>
                    </div>
                </div>
            </li>





            <li class="dropdown">
                <a class="nav-link dropdown-toggle arrow-none nav-user px-2" data-bs-toggle="dropdown" href="#"
                    role="button" aria-haspopup="false" aria-expanded="false">
                    <span class="account-user-avatar">
                        <img src="http://127.0.0.1:8000/images/avatar-1.png" alt="user-image" width="32" class="rounded-circle">
                    </span>
                    <span class="d-lg-flex flex-column gap-1 d-none">
                        <h5 class="my-0">Hartono Umum</h5>
                        <h6 class="my-0 fw-normal">adminkecamatan@gmail.com</h6>
                    </span>
                </a>
                <div class="dropdown-menu dropdown-menu-end dropdown-menu-animated profile-dropdown">
                    <!-- item-->
                    <div class=" dropdown-header noti-title">
                        <h6 class="text-overflow m-0">Selamat datang !</h6>
                    </div>

                    <!-- item-->
                    <a href="javascript:void(0);" class="dropdown-item">
                        <i class="mdi mdi-account-circle me-1"></i>
                        <span>My Account</span>
                    </a>

                    <!-- item-->
                    <a href="javascript:void(0);" class="dropdown-item">
                        <i class="mdi mdi-account-edit me-1"></i>
                        <span>Settings</span>
                    </a>

                    <!-- item-->
                    <form method="POST" action="http://127.0.0.1:8000/logout">
                        <input type="hidden" name="_token" value="gv7bCVCOTHBbWlUCGLiQe1gDYRxjRTFaC9KNYgQH" autocomplete="off">                        <a href="http://127.0.0.1:8000/logout" onclick="event.preventDefault();
                        this.closest('form').submit();" class="dropdown-item">
                            <i class="mdi mdi-logout me-1"></i>
                            <span>Logout</span>
                        </a>
                    </form>
                </div>
            </li>
        </ul>
    </div>
</div>
        <div class="leftside-menu menuitem-active">

    <!-- Brand Logo Light -->
    <a href="http://127.0.0.1:8000/home" class="logo logo-light">
        <span class="logo-lg">
            <img src="http://127.0.0.1:8000/images/logo.png" alt="logo">
        </span>
    </a>

    <!-- Brand Logo Dark -->
    <a href="http://127.0.0.1:8000/home" class="logo logo-dark">
        <span class="logo-lg">
            <img src="http://127.0.0.1:8000/images/logo-dark.png" alt="dark logo">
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
                                    <a href="http://127.0.0.1:8000/kecamatan" class="side-nav-link">
                                        <i class="ri-dashboard-line"></i>
                                        <span> Dashboards </span>
                                    </a>
                                </li>

                                <li class="side-nav-item">
                                    <a href="http://127.0.0.1:8000/kecamatan/pengajuan" class="side-nav-link">
                                        <i class="ri-newspaper-line"></i>
                                                                                    <span class="badge bg-danger text-white float-end me-3">
                                                2
                                                <script>
                                                    let title = document.title;
                                                    let notif = "2";
                                                    document.title = "(" + notif + ") " + title;
                                                </script>
                                            </span>
                                                                                <span> Pengajuan Rekom </span>
                                    </a>
                                </li>

                                <li class="side-nav-item">
                                    <a data-bs-toggle="collapse" href="#desax" aria-expanded="false"
                                        aria-controls="desax" class="side-nav-link">
                                        
                                        <i class="ri-newspaper-line"></i>
                                        <span> Per-Desa </span>
                                        <span class="menu-arrow"></span>
                                    </a>
                                    <div class="collapse" id="desax">
                                        <ul class="side-nav-second-level">
                                                                                            <li>
                                                    <a href="http://127.0.0.1:8000/kecamatan/pengajuan/desa/4b89e87d-9c09-4bdf-908f-509ea1234c4d">Babadan
                                                                                                                    <span class="badge rounded-pill bg-danger font-10" style="right:-10%;">
                                                                1
                                                            </span>
                                                        
                                                    </a>
                                                </li>
                                                                                            <li>
                                                    <a href="http://127.0.0.1:8000/kecamatan/pengajuan/desa/503396e2-0f2b-4a57-b200-4502bec4cf9d">Cekok
                                                                                                                    <span class="badge rounded-pill bg-danger font-10" style="right:-10%;">
                                                                1
                                                            </span>
                                                        
                                                    </a>
                                                </li>
                                                                                            <li>
                                                    <a href="http://127.0.0.1:8000/kecamatan/pengajuan/desa/716b37e8-18b5-4b3a-ba25-eb665d5e12aa">Bareng
                                                        
                                                    </a>
                                                </li>
                                                                                            <li>
                                                    <a href="http://127.0.0.1:8000/kecamatan/pengajuan/desa/5bb1a994-2f88-4c38-900b-d5dddc759070">Gupolo
                                                        
                                                    </a>
                                                </li>
                                                                                            <li>
                                                    <a href="http://127.0.0.1:8000/kecamatan/pengajuan/desa/063a9025-3217-43ea-96a1-d2b1c4b30dcd">Japan
                                                        
                                                    </a>
                                                </li>
                                                                                            <li>
                                                    <a href="http://127.0.0.1:8000/kecamatan/pengajuan/desa/be4d48b6-ed33-4002-a04b-61ec1b7ffb34">Kadipaten
                                                        
                                                    </a>
                                                </li>
                                                                                            <li>
                                                    <a href="http://127.0.0.1:8000/kecamatan/pengajuan/desa/125eebcf-8943-420d-9362-155c3b297eba">Kertosari
                                                        
                                                    </a>
                                                </li>
                                                                                            <li>
                                                    <a href="http://127.0.0.1:8000/kecamatan/pengajuan/desa/0ff8218a-18b1-4458-82fb-380dfdb43a70">Lembah
                                                        
                                                    </a>
                                                </li>
                                                                                            <li>
                                                    <a href="http://127.0.0.1:8000/kecamatan/pengajuan/desa/7614aaa4-df35-43f5-9a1d-b46589b49b73">Ngunut
                                                        
                                                    </a>
                                                </li>
                                                                                            <li>
                                                    <a href="http://127.0.0.1:8000/kecamatan/pengajuan/desa/f14a4c0e-e604-4910-a18b-9ce07b0abcef">Patihan Wetan
                                                        
                                                    </a>
                                                </li>
                                                                                            <li>
                                                    <a href="http://127.0.0.1:8000/kecamatan/pengajuan/desa/dfa071be-ec0c-4aab-920c-e5d2a33f5ebe">Polorejo
                                                        
                                                    </a>
                                                </li>
                                                                                            <li>
                                                    <a href="http://127.0.0.1:8000/kecamatan/pengajuan/desa/ee1e243d-b737-4987-aa4e-6da9d7e72fa1">Pondok
                                                        
                                                    </a>
                                                </li>
                                                                                            <li>
                                                    <a href="http://127.0.0.1:8000/kecamatan/pengajuan/desa/4111dfbb-7092-4dbd-9c45-4a60ba81c925">Purwosari
                                                        
                                                    </a>
                                                </li>
                                                                                            <li>
                                                    <a href="http://127.0.0.1:8000/kecamatan/pengajuan/desa/71ceb9db-0df3-4d39-a285-c3b8dba598b0">Sukosari
                                                        
                                                    </a>
                                                </li>
                                                                                            <li>
                                                    <a href="http://127.0.0.1:8000/kecamatan/pengajuan/desa/3c483147-d067-4585-878f-0e8b494ff4c6">Trisono
                                                        
                                                    </a>
                                                </li>
                                                                                    </ul>
                                    </div>
                                </li>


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
                                                    <a href="http://127.0.0.1:8000/kecamatan/dana">Sumber Dana</a>
                                                </li>
                                                <li>
                                                    <a href="http://127.0.0.1:8000/kecamatan/master">Master Template</a>
                                                </li>
                                                <li>
                                                    <a href="http://127.0.0.1:8000/kecamatan/template">Template Pengajuan</a>
                                                </li>
                                                <li>
                                                    <a href="http://127.0.0.1:8000/kecamatanOperator">Operator</a>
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
                                                    <a href="http://127.0.0.1:8000/kecamatan/profile">Profil Kecamatan</a>
                                                </li>
                                                <li>
                                                    <a href="http://127.0.0.1:8000/kecamatan/jabatan/kecamatan">Daftar Jabatan</a>
                                                </li>
                                                <li>
                                                    <a href="http://127.0.0.1:8000/kecamatan/user">Daftar Pengguna</a>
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
                                                    <a href="http://127.0.0.1:8000/kecamatan/desa">Daftar Desa</a>
                                                </li>
                                                <li>
                                                    <a href="http://127.0.0.1:8000/kecamatan/jabatan/desa">Daftar Jabatan</a>
                                                </li>
                                                <li>
                                                    <a href="http://127.0.0.1:8000/kecamatan/user/desa">Daftar Pengguna</a>
                                                </li>
                                            </ul>
                                        </div>
                                    </li>





                                    <li class="side-nav-title mt-1">Dev</li>

                                    <li class="side-nav-item">
                                        <a href="http://127.0.0.1:8000/logout" class="side-nav-link">
                                            <i class="ri-logout-circle-r-line"></i>
                                            <span> Logout </span>
                                        </a>
                                    </li>
                                

                                <!-- Help Box -->
                                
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

        <div class="content-page">
            <div class="content">
                <div class="container-fluid">

                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box">
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        
                                    </ol>
                                </div>
                                <h4 class="page-title">Daftar Pengajuan - Semua Desa/Kelurahan</h4>
                            </div>

                        </div>
                    </div>

                    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">

                    <div class="page-aside-left p-0">
                        <div class="d-grid rounded px-1">
                            <h6 class="text-uppercase mt-0">Petunjuk
                                <div class="card-widgets float-end" style="margin-top: -5px;">
                                    <a data-bs-toggle="collapse" href="#cardCollpase1" role="button" aria-expanded="false" aria-controls="cardCollpase1"><i
                                            class="mdi mdi-minus"></i></a>
                                </div>
                            </h6>
                            <ul class="font-13 ps-2 " id="cardCollpase1">

                                <li class="mb-2">
                                    Klik tombol <b><i class="mdi mdi-dots-horizontal"></i></b> untuk membuka tombol aksi.
                                </li>

                                <li class="mb-2">
                                    Klik tombol <b><i class="uil-eye"></i></b> untuk melihat detail pengajuan rekomendasi.
                                </li>

                            </ul>
                            <hr>
                        </div>
                    </div>

                    <div class="page-aside-right">
                        <div class="table-responsive">
                            <table id="datatable-buttons" class="table table-hover dt-responsive nowrap w-100">
                                <thead class="table-light ">
                                    <tr>
                                        
                                        <th data-priority="0">Tanggal</th>
                                        <th data-priority="3">Desa</th>
                                        <th>PKA</th>
                                        <th data-priority="4">Nama&nbsp;Pengajuan</th>
                                        <th>No. SPP</th>
                                        <th>Nominal</th>
                                        <th>Bidang</th>
                                        <th>Lampiran</th>
                                        <th data-priority="5">Sumber </th>
                                        <th data-priority="2">Status</th>
                                        <th data-priority="1" width="5%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="main"> </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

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
                <div class="row mb-2">
                    <div class=" col-md-3 fw-bold">
                        Status
                    </div>
                    <div class="col-md-9 status">

                    </div>
                </div>
                <div class="row mb-2">
                    <div class=" col-md-3 fw-bold ">
                        Catatan
                    </div>
                    <div class="col-md-9 catat fw-semibold text-danger">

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
                        Desa/Kelurahan
                    </div>
                    <div class="col-md-9 desa fw-bold">

                    </div>
                </div>
                <div class="row mb-2">
                    <div class=" col-md-3 fw-bold">
                        Pemohon / PKA
                    </div>
                    <div class="col-md-9 pka">

                    </div>
                </div>
                <div class="row mb-2">
                    <div class=" col-md-3 fw-bold">
                        Nomor HP / Whatsapp PKA
                    </div>
                    <div class="col-md-9 hp">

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
                        Dokumen Lampiran
                    </div>
                    <div class="col-md-9 berkas">

                    </div>

                </div>

                <div class="mb-3" id="daftar_lampiran">

                </div>
            </div>
            <div class="modal-footer form">

            </div>
        </div>
    </div>
</div>

<div class="modal fade " id="cetak" role="dialog" aria-labelledby="myLargeModalLabel1" aria-hidden="true" tabindex="-1">
    <div class="modal-dialog  modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myLargeModalLabel1">
                    Cetak / Download Surat Rekomendasi
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
            </div>
            <div class="modal-body mb-2 pt-0">
                <ul class="nav nav-tabs nav-bordered nav-justified mb-3 border-0">
                    <li class="nav-item">
                        <a href="#home-b1" data-bs-toggle="tab" aria-expanded="false" class="nav-link active">
                            <span class="d-md-none d-block">Tanda Tangan Basah</span>
                            <span class="d-none d-md-block fw-semibold">Tanda Tangan Basah</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#profile-b1" data-bs-toggle="tab" aria-expanded="true" class="nav-link ">
                            <span class="d-md-none d-block">TTE / Srikandi</span>
                            <span class="d-none d-md-block  fw-semibold">TTE / Srikandi</span>
                        </a>
                    </li>
                </ul>

                <div class="tab-content">
                    <div class="tab-pane show active" id="home-b1">
                        <div class="row">
                            <div class="col-md-12">
                                <form class="needs-validation" novalidate method="POST"
                                    action="http://127.0.0.1:8000/kecamatan/cetak/ttd" id="cetak-form">
                                    <input type="hidden" name="_token" value="gv7bCVCOTHBbWlUCGLiQe1gDYRxjRTFaC9KNYgQH" autocomplete="off">                                    <input type="hidden" name="uuid" class="uuid">

                                    <div class="row mb-3">
                                        <label class="form-label mb-1">
    Verifikator 1
</label>
                                        <div class="col-md-12 mb-1 input-group">
                                            <label class="input-group-text min-width-100" for="nama-0">Nama</label>
                                            <input name=data[0][nama] id=nama-0 class="form-control text-dark" type="text" required="required" placeholder=" " />



                                            <div class="invalid-feedback">
    Nama harus diisi
</div>
                                        </div>
                                        <div class="col-md-12 input-group">
                                            <label class="input-group-text min-width-100" for="jabatan-0">Jabatan</label>
                                            <input name=data[0][jabatan] id=jabatan-0 class="form-control text-dark" type="text" required="required" placeholder=" " />



                                            <div class="invalid-feedback">
    Jabatan harus diisi
</div>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label class="form-label mb-1">
    Verifikator 2
</label>
                                        <div class="col-md-12 mb-1 input-group">
                                            <label class="input-group-text min-width-100" for="nama-1">Nama</label>
                                            <input name=data[1][nama] id=nama-1 class="form-control text-dark" type="text" required="required" placeholder=" " />



                                            <div class="invalid-feedback">
    Nama harus diisi
</div>
                                        </div>
                                        <div class="col-md-12 input-group">
                                            <label class="input-group-text min-width-100" for="jabatan-1">Jabatan</label>
                                            <input name=data[1][jabatan] id=jabatan-1 class="form-control text-dark" type="text" required="required" placeholder=" " />



                                            <div class="invalid-feedback">
    Jabatan harus diisi
</div>
                                        </div>
                                    </div>
                                    <div class="row mb-3 d-none" id="3rd">

                                    </div>
                                    <div class="row g-2">
                                        <div class="col-md-12 text-end">
                                            <button type="button" class="btn btn-outline-light me-2" data-bs-dismiss="modal">Tutup</button>
                                            <button type="button" class="btn btn-secondary me-2 add-ver"> <i class="uil-plus"></i> Verifikator</button>
                                            <button type="submit" class="btn btn-info" id="ttd">
                                                Download
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane " id="profile-b1">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="mb-4">
                                    Gunakan file .docx yang didownload untuk registrasi surat keluar pada aplikasi Srikandi.
                                </div>
                                <form id="tte-form">
                                    <input type="hidden" name="_token" value="gv7bCVCOTHBbWlUCGLiQe1gDYRxjRTFaC9KNYgQH" autocomplete="off">                                    <input type="hidden" name="uuid" class="uuid">
                                    <div class="row g-2">
                                        <div class="col-md-12 text-end">
                                            <button type="button" class="btn btn-outline-light me-2" data-bs-dismiss="modal">Tutup</button>
                                            <button type="submit" class="btn btn-info" id="tte">
                                                DOWNLOAD
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="upload" role="dialog" aria-labelledby="myLargeModalLabel2" aria-hidden="true" data-bs-backdrop="static" tabindex="-1">
    <div class="modal-dialog ">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myLargeModalLabel2">
                    Upload Surat Rekomendasi
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
            </div>
            <div class="modal-body">
                <form class="" novalidate="" method="POST" enctype="multipart/form-data"
                    action="http://127.0.0.1:8000/kecamatan/upload" id="upload-form">
                    <input type="hidden" name="_token" value="gv7bCVCOTHBbWlUCGLiQe1gDYRxjRTFaC9KNYgQH" autocomplete="off">                    <input type="hidden" class="uuid" name="uuid" value="">
                    <div class="row">
                        <div class=" col-md-12">
                            <div class="alert alert-info text-bg-info border-0">
                                <ul class="mb-0 ps-2">
                                    <li class="mb-1">File harus berformat <b>.pdf</b></li>
                                    <li class="mb-1">Ukuran file maksimal 500 Kb</li>
                                    <li class="mb-1">Jika mengupload file hasil scan, pastikan hasil scan jelas</li>
                                    
                                </ul>
                            </div>
                        </div>
                        <div class="mb-3 col-md-12">
                            <label class="form-label mb-1" for="file2">
    File Surat Rekomendasi
</label>
                            <input name=file id=file2 class="form-control text-dark" type="file" accept=".pdf" required="required" placeholder=" " />



                            <div class="invalid-feedback">
    File harus diisi
</div>
                        </div>
                        

                        <div class="row g-2">
                            <div class="col-md-12 text-end">
                                <button type="button" class="btn btn-outline-light me-2" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-info upload-button">
                                    UPLOAD
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<form class="" novalidate="" method="POST"
    action="http://127.0.0.1:8000/kecamatan/pengajuan/selesai" id="fin-form">
    <input type="hidden" name="_token" value="gv7bCVCOTHBbWlUCGLiQe1gDYRxjRTFaC9KNYgQH" autocomplete="off">    <input type="hidden" class="uuid" name="uuid" value="">
</form>

<div class="d-none" id="3rdver">
    <label class="form-label mb-1">
    Verifikator
</label>
    <div class="col-md-12 mb-1 input-group">
        <label class="input-group-text min-width-100" for="nama-2">Nama</label>
        <input name=data[2][nama] id=nama-2 class="form-control text-dark" type="text" required="required" placeholder=" " />



        <div class="invalid-feedback">
    Nama harus diisi
</div>
    </div>
    <div class="col-md-12 input-group">
        <label class="input-group-text min-width-100" for="jabatan-2">Jabatan</label>
        <input name=data[2][jabatan] id=jabatan-2 class="form-control text-dark" type="text" required="required" placeholder=" " />



        <div class="invalid-feedback">
    Jabatan harus diisi
</div>
    </div>
</div>

                </div>

            </div>

            <footer class="footer">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-6">
                
                <script>
                    document.write(new Date().getFullYear())
                </script> © Dinas Komunikasi Informatika dan Kominfo
            </div>
            <div class="col-md-6">
                
            </div>
        </div>
    </div>
</footer>

        </div>
    </div>
    <script src="http://127.0.0.1:8000/js/vendor.min.js"></script>
    <script src="http://127.0.0.1:8000/js/app.min.js"></script>
    <script src="http://127.0.0.1:8000/js/app.tools.js"></script>
    <script src="http://127.0.0.1:8000/assets/toastify/toastify.js" type="text/javascript"></script>
                <script src="http://127.0.0.1:8000/assets/swal2/sweetalert2.js" type="text/javascript"></script>
                <script src="http://127.0.0.1:8000/assets/datatables/jquery.dataTables.min.js"></script>
                <script src="http://127.0.0.1:8000/assets/datatables/dataTables.bootstrap5.min.js"></script>
                <script src="http://127.0.0.1:8000/assets/datatables/dataTables.responsive.min.js"></script>
                <script src="http://127.0.0.1:8000/assets/datatables/responsive.bootstrap5.min.js"></script>
                <script src="http://127.0.0.1:8000/assets/datatables/dataTables.buttons.min.js"></script>
                <script src="http://127.0.0.1:8000/assets/datatables/buttons.bootstrap5.min.js"></script>
                <script src="http://127.0.0.1:8000/assets/datatables/buttons.html5.min.js"></script>
                <script src="http://127.0.0.1:8000/assets/datatables/button.jszip.min.js"></script>
                <script src="http://127.0.0.1:8000/assets/datatables/buttons.colVis.min.js"></script>
                <script src="http://127.0.0.1:8000/assets/datatables/buttons.print.min.js"></script>
                <script src="http://127.0.0.1:8000/assets/select2/js/select2.full.min.js"></script>
                <script src="http://127.0.0.1:8000/assets/select2/js/select2.no.title.plugin.js"></script>
                <script src="http://127.0.0.1:8000/resources/js-rekom.js"></script>
    
</body>

</html>
