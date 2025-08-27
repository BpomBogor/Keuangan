<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Informasi Kinerja</title>
    <!-- Favicon-->
    <link href="{{ asset('/img/favicon.ico') }}" rel="icon">
    <!-- Custom Google font-->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@100;200;300;400;500;600;700;800;900&amp;display=swap"
        rel="stylesheet" />
    <!-- Bootstrap icons-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css" rel="stylesheet" />
    <!-- Core theme CSS (includes Bootstrap)-->
    <link href="{{ asset('assets/css/styles.css') }}" rel="stylesheet" />
    {{-- <link href="{{ asset('assets/scss/custom.scss') }}" rel="stylesheet" /> --}}
</head>

<body class="d-flex flex-column h-100" data-bs-target="#goTop" data-bs-offset="0">
    <main class="flex-shrink-0" id="topbar">
        <section>
            <!-- Navigation-->
            <nav class="navbar navbar-expand-lg navbar-light bg-white py-3">
                <div class="container px-5">
                    <a class="navbar-brand" href="#home"><span class="fw-bolder text-primary">BBPOM di
                            Bandung</span></a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                        data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                        aria-expanded="false" aria-label="Toggle navigation"><span
                            class="navbar-toggler-icon"></span></button>
                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="navbar-nav ms-auto mb-2 mb-lg-0 small fw-bolder">
                            <li class="nav-item"><a class="nav-link" href="#dashboard">Beranda</a></li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    Perencanaan Kinerja
                                </a>
                                <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                                    <li><a class="dropdown-item" href="#rapk">RAPK</a></li>
                                    <li><a class="dropdown-item" href="#pk">Perjanjian Kinerja</a></li>
                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>
                                    <li><a class="dropdown-item" href="#rkt">Rencana Kinerja Tahunan</a></li>
                                </ul>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    Capaian Kinerja
                                </a>
                                <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                                    <li class="dropdown-submenu">
                                        <a class="dropdown-item" href="#capkin"> TA 2024</a>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item" href="#capkin-tw1">TW 1</a></li>
                                            <li><a class="dropdown-item" href="#capkin-tw2">TW 2</a></li>
                                            <li><a class="dropdown-item" href="#capkin-tw3">TW 3</a></li>
                                            <li><a class="dropdown-item" href="#capkin-tw4">TW </a></li>
                                        </ul>
                                    </li>
                                </ul>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    Laporan Kinerja
                                </a>
                                <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                                    <li class="dropdown-submenu">
                                        <a class="dropdown-item" href="#lapkin"> Laporan Kinerja</a>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item" href="#lapkin-2021">TA 2021</a></li>
                                            <li><a class="dropdown-item" href="#lapkin-2022">TA 2022</a></li>
                                            <li><a class="dropdown-item" href="#lapkin-2023">TA 2023</a></li>
                                        </ul>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>
        </section>

        <section class="py-7 py-md-0" id="home">
            <!-- Header-->
            <header class="py-5">
                <div class="container px-5 pb-5">
                    <div class="row gx-5 align-items-center">
                        <div class="col-xxl-5">
                            <!-- Header text content-->
                            <div class="text-center text-xxl-start">
                                <div class="badge bg-gradient-primary-to-secondary text-white mb-4">
                                    <div class="text-uppercase">&middot; Perencanaan Kinerja &middot; Capaian Kinerja
                                    </div>
                                </div>
                                <div class="fs-3 fw-light text-muted">Balai Besar Pengawas Obat dan Makanan di Bandung
                                </div>
                                <h1 class="display-3 fw-bolder mb-5"><span class="text-gradient d-inline">Informasi
                                        Kinerja</span></h1>
                                <div
                                    class="d-grid gap-3 d-sm-flex justify-content-sm-center justify-content-xxl-start mb-3">
                                    <a class="btn btn-primary btn-lg px-5 py-3 me-sm-3 fs-6 fw-bolder"
                                        href="#dashboard">Lihat Capaian <i class="bi bi-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                        <div class="col-xxl-7">
                            <!-- Header profile picture-->
                            <div class="d-flex justify-content-center mt-5 mt-xxl-0">
                                <div class="profile">
                                    <!-- TIP: For best results, use a photo with a transparent background like the demo example below-->
                                    <!-- Watch a tutorial on how to do this on YouTube (link)-->
                                    <img class="profile-img" src="{{ asset('assets/img/hero-img.png') }}"
                                        alt="..." />

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </header>
        </section>

        <!-- Projects Section-->
        <section id="dashboard" class="py-5">
            <div class="container px-5 mb-5">
                <div class="text-center mb-5">
                    <h1 class="display-5 fw-bolder mb-0"><span class="text-gradient d-inline">Capaian Kinerja TA
                            2024</span></h1>
                </div>
                <div class="row gx-5 justify-content-center">
                    <div class="col-lg-11 col-xl-9 col-xxl-8">
                        <!-- Dashboard TW 1-->
                        <div class="card shadow border-0 rounded-4 mb-5">
                            <div class="card-body p-5">
                                <div class="row align-items-center gx-5">
                                    <div class="col-lg-4">
                                        <h2 class="fw-bolder">Triwulan 1</h2>
                                    </div>

                                    <div class="col text-center text-lg-start mb-4 mb-lg-0">
                                        <div class="bg-gradient-primary-to-secondary p-4 rounded-4">
                                            <div class="text-white fw-bolder mb-2">NPSS 98,00 %</div>
                                            <div class="text-white fw-bolder mb-2">Stakeholder 97,33 %</div>
                                            <div class="text-white fw-bolder mb-2">Internal Process 100 %</div>
                                            <div class="text-white fw-bolder mb-2">Learning & Growth 96,67 %</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Dashboard TW 2-->
                        <div class="card shadow border-0 rounded-4 mb-5">
                            <div class="card-body p-5">
                                <div class="row align-items-center gx-5">
                                    <div class="col-lg-4">
                                        <h2 class="fw-bolder">Triwulan 2</h2>
                                    </div>

                                    <div class="col text-center text-lg-start mb-4 mb-lg-0">
                                        <div class="bg-gradient-primary-to-secondary p-4 rounded-4">
                                            <div class="text-white fw-bolder mb-2">NPSS 101,83 %</div>
                                            <div class="text-white fw-bolder mb-2">Stakeholder 98,14 %</div>
                                            <div class="text-white fw-bolder mb-2">Internal Process 107,36 %</div>
                                            <div class="text-white fw-bolder mb-2">Learning & Growth 100 %</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </section>

        <section id="rapk">
            <div class="container px-5 my-5">
                <div class="text-center mb-5">
                    <h1 class="display-5 fw-bolder mb-0"><span class="text-gradient d-inline">RAPK</span></h1>
                </div>
                <div class="row gx-5 justify-content-center">
                    <div class="col-lg-11 col-xl-9 col-xxl-8">
                        <!-- RAPK Section-->
                        <section>
                            <div class="card shadow border-0 rounded-4 mb-5">
                                <div class="card-body p-5">
                                    <div class="d-flex align-items-center">
                                        <div
                                            class="feature bg-primary bg-gradient-primary-to-secondary text-white rounded-3 me-3">
                                            <i class="bi bi-code-slash"></i>
                                        </div>
                                        <h3 class="fw-bolder mb-0"><span class="text-gradient d-inline">Rencana
                                                Aksi
                                                Perjanjian Kinerja</span></h3>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <!-- Experience Section-->
                        <section>
                            <div class="d-flex align-items-center justify-content-between mb-4">
                                <h2 class="text-primary fw-bolder mb-0">&nbsp;</h2>
                                <!-- Download resume button-->
                                <!-- Note: Set the link href target to a PDF file within your project-->
                                <a class="btn btn-primary px-4 py-3" href="#!">
                                    <div class="d-inline-block bi bi-download me-2"></div>
                                    Download RAPK
                                </a>
                            </div>
                            <!-- Experience Card 1-->
                            <div class="card shadow border-0 rounded-4 mb-5">
                                <div class="card-body p-5">
                                    <div class="row align-items-center gx-5">
                                        <div class="text-primary fw-bolder mb-2">
                                            <span class="text-gradient d-inline">TA 2024</span>
                                        </div>
                                        <div class="col-lg-12">
                                            <button class="btn btn-outline-primary mb-2" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#collapseData1"
                                                aria-expanded="false" aria-controls="collapseData1">
                                                Tampilkan Data
                                            </button>
                                            <div class="collapse" id="collapseData1">
                                                <div><iframe
                                                        src="{{ asset('assets/files/RAPK BBPOM Bandung TA 2024.pdf') }}"
                                                        width="675" height="400"></iframe>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Experience Card 2-->
                            <div class="card shadow border-0 rounded-4 mb-5">
                                <div class="card-body p-5">
                                    <div class="row align-items-center gx-5">
                                        <div class="text-primary fw-bolder mb-2">
                                            <span class="text-gradient d-inline">TA 2023</span>
                                        </div>
                                        <div class="col-lg-12">
                                            <button class="btn btn-outline-primary mb-2" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#collapseData2"
                                                aria-expanded="false" aria-controls="collapseData2">
                                                Tampilkan Data
                                            </button>

                                            <div class="collapse" id="collapseData2">
                                                <div>
                                                    <iframe src="{{ asset('assets/files/RAPK 2023.pdf') }}"
                                                        width="675" height="400">
                                                    </iframe>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>

                        <!-- Divider-->
                        <div class="pb-5"></div>

                    </div>
                </div>
            </div>
        </section>

        <section id="pk">
            <div class="container px-5 my-5">
                <div class="text-center mb-5">
                    <h1 class="display-5 fw-bolder mb-0"><span class="text-gradient d-inline">PK</span></h1>
                </div>
                <div class="row gx-5 justify-content-center">
                    <div class="col-lg-11 col-xl-9 col-xxl-8">
                        <!-- PK Section-->
                        <section>
                            <div class="card shadow border-0 rounded-4 mb-5">
                                <div class="card-body p-5">
                                    <div class="d-flex align-items-center">
                                        <div
                                            class="feature bg-primary bg-gradient-primary-to-secondary text-white rounded-3 me-3">
                                            <i class="bi bi-code-slash"></i>
                                        </div>
                                        <h3 class="fw-bolder mb-0"><span class="text-gradient d-inline">Perjanjian
                                                Kinerja</span></h3>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <!-- Experience Section-->
                        <section>
                            <div class="d-flex align-items-center justify-content-between mb-4">
                                <h2 class="text-primary fw-bolder mb-0">&nbsp;</h2>
                                <!-- Download resume button-->
                                <!-- Note: Set the link href target to a PDF file within your project-->
                                <a class="btn btn-primary px-4 py-3" href="#!">
                                    <div class="d-inline-block bi bi-download me-2"></div>
                                    Download PK
                                </a>
                            </div>
                            <!-- Experience Card 1-->
                            <div class="card shadow border-0 rounded-4 mb-5">
                                <div class="card-body p-5">
                                    <div class="row align-items-center gx-5">
                                        <div class="text-primary fw-bolder mb-2">
                                            <span class="text-gradient d-inline">TA 2024</span>
                                        </div>
                                        <div class="col-lg-12">
                                            <button class="btn btn-outline-primary mb-2" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#collapseData1"
                                                aria-expanded="false" aria-controls="collapseData1">
                                                Tampilkan Data
                                            </button>
                                            <div class="collapse" id="collapseData1">
                                                <div><iframe
                                                        src="{{ asset('assets/files/Perjanjian Kinerja 2024 Balai Besar POM di Bandung.pdf') }}"
                                                        width="675" height="400"></iframe>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Experience Card 2-->
                            <div class="card shadow border-0 rounded-4 mb-5">
                                <div class="card-body p-5">
                                    <div class="row align-items-center gx-5">
                                        <div class="text-primary fw-bolder mb-2">
                                            <span class="text-gradient d-inline">TA 2023</span>
                                        </div>
                                        <div class="col-lg-12">
                                            <button class="btn btn-outline-primary mb-2" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#collapseData2"
                                                aria-expanded="false" aria-controls="collapseData2">
                                                Tampilkan Data
                                            </button>

                                            <div class="collapse" id="collapseData2">
                                                <div>
                                                    <iframe src="{{ asset('assets/files/PK 2023.pdf') }}"
                                                        width="675" height="400">
                                                    </iframe>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>

                        <!-- Divider-->
                        <div class="pb-5"></div>

                    </div>
                </div>
            </div>
        </section>

        <section id="rkt">
            <div class="container px-5 my-5">
                <div class="text-center mb-5">
                    <h1 class="display-5 fw-bolder mb-0"><span class="text-gradient d-inline">RKT</span></h1>
                </div>
                <div class="row gx-5 justify-content-center">
                    <div class="col-lg-11 col-xl-9 col-xxl-8">
                        <!-- RAPK Section-->
                        <section>
                            <div class="card shadow border-0 rounded-4 mb-5">
                                <div class="card-body p-5">
                                    <div class="d-flex align-items-center">
                                        <div
                                            class="feature bg-primary bg-gradient-primary-to-secondary text-white rounded-3 me-3">
                                            <i class="bi bi-code-slash"></i>
                                        </div>
                                        <h3 class="fw-bolder mb-0"><span class="text-gradient d-inline">Rencana
                                                Kinerja Tahunan</span></h3>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <!-- Experience Section-->
                        <section>
                            <div class="d-flex align-items-center justify-content-between mb-4">
                                <h2 class="text-primary fw-bolder mb-0">&nbsp;</h2>
                                <!-- Download resume button-->
                                <!-- Note: Set the link href target to a PDF file within your project-->
                                <a class="btn btn-primary px-4 py-3" href="#!">
                                    <div class="d-inline-block bi bi-download me-2"></div>
                                    Download RKT
                                </a>
                            </div>
                            <!-- Experience Card 1-->
                            <div class="card shadow border-0 rounded-4 mb-5">
                                <div class="card-body p-5">
                                    <div class="row align-items-center gx-5">
                                        <div class="text-primary fw-bolder mb-2">
                                            <span class="text-gradient d-inline">TA 2024</span>
                                        </div>
                                        <div class="col-lg-12">
                                            <button class="btn btn-outline-primary mb-2" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#collapseData1"
                                                aria-expanded="false" aria-controls="collapseData1">
                                                Tampilkan Data
                                            </button>
                                            <div class="collapse" id="collapseData1">
                                                <div><iframe src="{{ asset('assets/files/RKT 2024 - Bandung.pdf') }}"
                                                        width="675" height="400"></iframe>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Experience Card 2-->
                            <div class="card shadow border-0 rounded-4 mb-5">
                                <div class="card-body p-5">
                                    <div class="row align-items-center gx-5">
                                        <div class="text-primary fw-bolder mb-2">
                                            <span class="text-gradient d-inline">TA 2023</span>
                                        </div>
                                        <div class="col-lg-12">
                                            <button class="btn btn-outline-primary mb-2" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#collapseData2"
                                                aria-expanded="false" aria-controls="collapseData2">
                                                Tampilkan Data
                                            </button>

                                            <div class="collapse" id="collapseData2">
                                                <div>
                                                    <iframe src="{{ asset('assets/files/RKT 2023.pdf') }}"
                                                        width="675" height="400">
                                                    </iframe>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>

                        <!-- Divider-->
                        <div class="pb-5"></div>

                    </div>
                </div>
            </div>
        </section>

        <section id="lapkin">
            <div class="container px-5 my-5">
                <div class="text-center mb-5">
                    <h1 class="display-5 fw-bolder mb-0"><span class="text-gradient d-inline">Lapkin</span></h1>
                </div>
                <div class="row gx-5 justify-content-center">
                    <div class="col-lg-11 col-xl-9 col-xxl-8">
                        <!-- RAPK Section-->
                        <section>
                            <div class="card shadow border-0 rounded-4 mb-5">
                                <div class="card-body p-5">
                                    <div class="d-flex align-items-center">
                                        <div
                                            class="feature bg-primary bg-gradient-primary-to-secondary text-white rounded-3 me-3">
                                            <i class="bi bi-code-slash"></i>
                                        </div>
                                        <h3 class="fw-bolder mb-0"><span class="text-gradient d-inline">Laporan
                                                Kinerja</span></h3>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <!-- Experience Section-->
                        <section>
                            <div class="d-flex align-items-center justify-content-between mb-4">
                                <h2 class="text-primary fw-bolder mb-0">&nbsp;</h2>
                                <!-- Download resume button-->
                                <!-- Note: Set the link href target to a PDF file within your project-->
                                <a class="btn btn-primary px-4 py-3" href="#!">
                                    <div class="d-inline-block bi bi-download me-2"></div>
                                    Download Lapkin
                                </a>
                            </div>
                            <section id="lapkin-2023">
                                <!-- Lapkin 2023-->
                                <div class="card shadow border-0 rounded-4 mb-5">
                                    <div class="card-body p-5">
                                        <div class="row align-items-center gx-5">
                                            <div class="text-primary fw-bolder mb-2">
                                                <span class="text-gradient d-inline">TA 2023</span>
                                            </div>
                                            <div class="col-lg-12">
                                                <button class="btn btn-outline-primary mb-2" type="button"
                                                    data-bs-toggle="collapse" data-bs-target="#collapseData1"
                                                    aria-expanded="false" aria-controls="collapseData1">
                                                    Tampilkan Data
                                                </button>
                                                <div class="collapse" id="collapseData1">
                                                    <div><iframe src="{{ asset('assets/files/LAPKIN 2023.pdf') }}"
                                                            width="675" height="400"></iframe>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>

                            <section id="lapkin-2022">
                                <!-- Lapkin 2022-->
                                <div class="card shadow border-0 rounded-4 mb-5">
                                    <div class="card-body p-5">
                                        <div class="row align-items-center gx-5">
                                            <div class="text-primary fw-bolder mb-2">
                                                <span class="text-gradient d-inline">TA 2022</span>
                                            </div>
                                            <div class="col-lg-12">
                                                <button class="btn btn-outline-primary mb-2" type="button"
                                                    data-bs-toggle="collapse" data-bs-target="#collapseData2"
                                                    aria-expanded="false" aria-controls="collapseData2">
                                                    Tampilkan Data
                                                </button>

                                                <div class="collapse" id="collapseData2">
                                                    <div>
                                                        <iframe src="{{ asset('assets/files/LAPKIN 2022.pdf') }}"
                                                            width="675" height="400">
                                                        </iframe>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>

                            <section id="lapkin-2021">
                                <!-- Lapkin 2021-->
                                <div class="card shadow border-0 rounded-4 mb-5">
                                    <div class="card-body p-5">
                                        <div class="row align-items-center gx-5">
                                            <div class="text-primary fw-bolder mb-2">
                                                <span class="text-gradient d-inline">TA 2021</span>
                                            </div>
                                            <div class="col-lg-12">
                                                <button class="btn btn-outline-primary mb-2" type="button"
                                                    data-bs-toggle="collapse" data-bs-target="#collapseData3"
                                                    aria-expanded="false" aria-controls="collapseData3">
                                                    Tampilkan Data
                                                </button>

                                                <div class="collapse" id="collapseData3">
                                                    <div>
                                                        <iframe src="{{ asset('assets/files/LAPKIN 2021.pdf') }}"
                                                            width="675" height="400">
                                                        </iframe>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>
                        </section>

                        <!-- Divider-->
                        <div class="pb-5"></div>

                    </div>
                </div>
            </div>
        </section>

        <section id="capkin">
            <div class="container px-5 my-5">
                <div class="text-center mb-5">
                    <h1 class="display-5 fw-bolder mb-0"><span class="text-gradient d-inline">Capaian Kinerja</span>
                    </h1>
                </div>
                <div class="row gx-5 justify-content-center">
                    <div class="col-lg-11 col-xl-9 col-xxl-8">
                        <!-- RAPK Section-->
                        <section>
                            <div class="card shadow border-0 rounded-4 mb-5">
                                <div class="card-body p-5">
                                    <div class="d-flex align-items-center">
                                        <div
                                            class="feature bg-primary bg-gradient-primary-to-secondary text-white rounded-3 me-3">
                                            <i class="bi bi-code-slash"></i>
                                        </div>
                                        <h3 class="fw-bolder mb-0"><span class="text-gradient d-inline">Capaian
                                                Kinerja</span></h3>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <!-- Experience Section-->
                        <section>
                            <div class="d-flex align-items-center justify-content-between mb-4">
                                <h2 class="text-primary fw-bolder mb-0">&nbsp;</h2>
                                <!-- Download resume button-->
                                <!-- Note: Set the link href target to a PDF file within your project-->
                                <a class="btn btn-primary px-4 py-3" href="#!">
                                    <div class="d-inline-block bi bi-download me-2"></div>
                                    Download Capaian
                                </a>
                            </div>
                            <!-- Experience Card 1-->
                            <section id="capkin-tw1">
                                <div class="card shadow border-0 rounded-4 mb-5">
                                    <div class="card-body p-5">
                                        <div class="row align-items-center gx-5">
                                            <div class="text-primary fw-bolder mb-2">
                                                <span class="text-gradient d-inline">Triwulan I</span>
                                            </div>
                                            <div class="col-lg-12">
                                                <button class="btn btn-outline-primary mb-2" type="button"
                                                    data-bs-toggle="collapse" data-bs-target="#collapseData1"
                                                    aria-expanded="false" aria-controls="collapseData1">
                                                    Tampilkan Data
                                                </button>
                                                <div class="collapse" id="collapseData1">
                                                    <div><iframe src="{{ asset('assets/files/Capaian TW 1.pdf') }}"
                                                            width="675" height="400"></iframe>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>

                            <!-- Experience Card 2-->
                            <section id="capkin-tw2">
                                <div class="card shadow border-0 rounded-4 mb-5">
                                    <div class="card-body p-5">
                                        <div class="row align-items-center gx-5">
                                            <div class="text-primary fw-bolder mb-2">
                                                <span class="text-gradient d-inline">Triwulan II</span>
                                            </div>
                                            <div class="col-lg-12">
                                                <button class="btn btn-outline-primary mb-2" type="button"
                                                    data-bs-toggle="collapse" data-bs-target="#collapseData2"
                                                    aria-expanded="false" aria-controls="collapseData2">
                                                    Tampilkan Data
                                                </button>

                                                <div class="collapse" id="collapseData2">
                                                    <div>
                                                        <iframe src="{{ asset('assets/files/Capaian TW 2.pdf') }}"
                                                            width="675" height="400">
                                                        </iframe>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>


                            <!-- Experience Card 3-->
                            <section id="capkin-tw3">
                                <div class="card shadow border-0 rounded-4 mb-5">
                                    <div class="card-body p-5">
                                        <div class="row align-items-center gx-5">
                                            <div class="text-primary fw-bolder mb-2">
                                                <span class="text-gradient d-inline">Triwulan III</span>
                                            </div>
                                            <div class="col-lg-12">
                                                <button class="btn btn-outline-primary mb-2" type="button"
                                                    data-bs-toggle="collapse" data-bs-target="#collapseData3"
                                                    aria-expanded="false" aria-controls="collapseData3">
                                                    Tampilkan Data
                                                </button>

                                                <div class="collapse" id="collapseData3">
                                                    <div>
                                                        <iframe src="{{ asset('assets/files/Capaian TW 3.pdf') }}"
                                                            width="675" height="400">
                                                        </iframe>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>


                            <!-- Experience Card 4-->
                            <section id="capkin-tw4">
                                <div class="card shadow border-0 rounded-4 mb-5">
                                    <div class="card-body p-5">
                                        <div class="row align-items-center gx-5">
                                            <div class="text-primary fw-bolder mb-2">
                                                <span class="text-gradient d-inline">Triwulan IV</span>
                                            </div>
                                            <div class="col-lg-12">
                                                <button class="btn btn-outline-primary mb-2" type="button"
                                                    data-bs-toggle="collapse" data-bs-target="#collapseData4"
                                                    aria-expanded="false" aria-controls="collapseData4">
                                                    Tampilkan Data
                                                </button>

                                                <div class="collapse" id="collapseData4">
                                                    <div>
                                                        <iframe src="{{ asset('assets/files/Capaian TW 4.pdf') }}"
                                                            width="675" height="400">
                                                        </iframe>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>

                        </section>

                        <!-- Divider-->
                        <div class="pb-5"></div>

                    </div>
                </div>
            </div>
        </section>
    </main>
    <!-- Footer-->
    <footer class="bg-white py-4 mt-auto">
        <div class="container px-5">
            <div class="row align-items-center justify-content-between flex-column flex-sm-row">
                <div class="col-auto">
                    <div class="small m-0">Copyright&copy; <span class="text-primary">Yadi Cahyadi</span> 2024</div>
                </div>
            </div>
        </div>
    </footer>
    <!-- to top -->
    <div id="goTop">
      <a href="#topbar" id="goTopBtn"><i class="bi bi-chevron-up"></i></a>
    </div>
    <!-- Bootstrap core JS-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Core theme JS-->
    <script src="{{ asset('assets/js/scripts.js') }}"></script>
</body>

<script>
      let goTopBtn = document.getElementById("goTopBtn");
      window.onscroll = function () {
        scrollFunction();
      };
      function scrollFunction() {
        if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
          goTopBtn.style.display = "flex";
        } else {
          goTopBtn.style.display = "none";
        }
      }
    </script>

</html>
