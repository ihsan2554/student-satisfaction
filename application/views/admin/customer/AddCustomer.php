<!-- =========================
        STYLE CUSTOM
========================= -->
<style>

    body{
        background:#f4f7fb;
    }

    .main-card{
        border-radius:18px;
        overflow:hidden;
    }

    .section-card{
        border:none;
        border-radius:16px;
        background:#ffffff;
        box-shadow:0 4px 18px rgba(0,0,0,0.05);
    }

    .section-title{
        font-size:20px;
        font-weight:700;
        color:#1e3c72;
    }

    .custom-header{
        background:linear-gradient(90deg,#1e3c72 0%,#2a5298 100%);
        border-radius:18px 18px 0 0;
    }

    .table{
        margin-bottom:0;
    }

    .table td,
    .table th{
        vertical-align:middle;
        padding:10px 12px;
        border-color:#edf1f7;
    }

    /* BAGIAN JUDUL KATEGORI */
    .table-section{
        background:linear-gradient(90deg,#e8f0ff,#dce8ff);
    }

    .table-section td{
        color:#1e3c72 !important;
        font-size:13px;
        font-weight:700;
        letter-spacing:.3px;
        padding:9px 12px;
        border:none;
    }

    /* TEXT BIAR LEBIH KECIL */
    .table .text-xs{
        font-size:12px !important;
        color:#4a5568;
        font-weight:500;
    }

    /* SELECT BIAR RINGKAS DAN DROPDOWN KE BAWAH */
    .form-control-sm{
        height:38px;
        border-radius:10px;
        border:1px solid #dbe4f0;
        font-size:12px;
        box-shadow:none !important;
        background-position:right .75rem center;
    }

    .form-control-sm:focus{
        border-color:#2a5298;
    }

    .form-label{
        color:#1e3c72;
        margin-bottom:6px;
    }

    .bg-side{
        background:#f8fbff;
    }

    /* SCROLL TENGAH */
    .table-scroll{
        max-height:560px;
        overflow-y:auto;
        overflow-x:hidden;
        padding-right:4px;
    }

    /* SCROLL MODERN */
    .table-scroll::-webkit-scrollbar{
        width:6px;
    }

    .table-scroll::-webkit-scrollbar-thumb{
        background:#c7d4ea;
        border-radius:10px;
    }

    .table-scroll::-webkit-scrollbar-track{
        background:#edf2f9;
    }

    .scale-box{
        background:#ffffff;
        border-radius:10px;
        padding:10px 12px;
        box-shadow:0 2px 10px rgba(0,0,0,0.05);
        font-size:13px;
        color:#4a5568;
    }

    .btn-custom{
        background:linear-gradient(90deg,#1e3c72 0%,#2a5298 100%);
        border:none;
        border-radius:10px;
        font-weight:600;
    }

    .btn-outline-primary{
        border-radius:10px;
        font-weight:600;
    }

    /* POSISI SELECT BIAR RAPI KE BAWAH */
    .table td:last-child{
        vertical-align:bottom;
    }

    .table td select{
        min-width:100%;
    }

    @media(max-width:991px){

        .table-scroll{
            max-height:none;
            overflow:visible;
        }

    }

</style>

<!-- =========================
        NAVBAR
========================= -->
<nav class="navbar navbar-main navbar-expand-lg px-0 mx-4 mt-3 shadow-none border-radius-xl"
     id="navbarBlur"
     navbar-scroll="true">

    <div class="container-fluid py-2 px-3">

        <nav aria-label="breadcrumb">

            <ol class="breadcrumb bg-transparent mb-1 pb-0 pt-1 px-0">

                <li class="breadcrumb-item text-sm">
                    <a class="opacity-5 text-dark" href="javascript:;">
                        Pages
                    </a>
                </li>

                <li class="breadcrumb-item text-sm text-dark active">
                    Input Kuesioner
                </li>

            </ol>

            <h5 class="font-weight-bold mb-0">
                Form Kuesioner Mahasiswa
            </h5>

        </nav>

        <div class="ms-md-auto">

            <span class="text-sm font-weight-bold text-dark">
                Sistem Monitoring Kepuasan Mahasiswa
            </span>

        </div>

    </div>

</nav>

<!-- =========================
        CONTENT
========================= -->
<div class="container-fluid py-4">

    <div class="card border-0 shadow-lg main-card">

        <!-- =========================
             HEADER
        ========================== -->
        <div class="card-header border-0 py-4 px-4 custom-header">

            <h4 class="text-white mb-1 fw-bold">
                Form Input Kuesioner
            </h4>

            <p class="text-white text-sm mb-0 opacity-8">
                Input data kepuasan mahasiswa terhadap fasilitas kampus
            </p>

        </div>

        <!-- =========================
             BODY
        ========================== -->
        <div class="card-body p-4">

            <form action="<?= site_url('Admin/addCustomer'); ?>" method="post">

                <div class="row g-4">

                    <!-- =========================
                         DATA MAHASISWA
                    ========================== -->
                    <div class="col-lg-3">

                        <div class="card section-card bg-side h-100">

                            <div class="card-body p-4">

                                <h6 class="section-title mb-4">
                                    Data Mahasiswa
                                </h6>

                                <!-- NAMA -->
                                <div class="mb-3">

                                    <label class="form-label text-sm fw-bold">
                                        Nama Mahasiswa
                                    </label>

                                    <input type="text"
                                           name="cust_name"
                                           class="form-control form-control-sm"
                                           placeholder="Masukkan Nama"
                                           required>

                                </div>

                                <!-- NPM -->
                                <div class="mb-3">

                                    <label class="form-label text-sm fw-bold">
                                        NPM Mahasiswa
                                    </label>

                                    <input type="text"
                                           name="address"
                                           class="form-control form-control-sm"
                                           placeholder="Masukkan NPM"
                                           required>

                                </div>

                                <!-- SEMESTER -->
                                <div class="mb-3">

                                    <label class="form-label text-sm fw-bold">
                                        Semester
                                    </label>

                                    <select name="telp"
                                            class="form-control form-control-sm"
                                            required>

                                        <option value="">
                                            Pilih Semester
                                        </option>

                                        <option value="2">
                                            Semester 2
                                        </option>

                                        <option value="4">
                                            Semester 4
                                        </option>

                                        <option value="6">
                                            Semester 6
                                        </option>

                                        <option value="8">
                                            Semester 8
                                        </option>

                                    </select>

                                </div>

                            </div>

                        </div>

                    </div>

                    <!-- =========================
                         PENILAIAN
                    ========================== -->
                    <div class="col-lg-6">

                        <div class="card section-card">

                            <div class="card-body p-4">

                                <h6 class="section-title mb-4">
                                    Penilaian Fasilitas Kampus
                                </h6>

                                <!-- SCROLL -->
                                <div class="table-scroll">

                                    <div class="table-responsive">

                                        <table class="table align-items-center">

                                            <thead>

                                                <tr>

                                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                        Fasilitas
                                                    </th>

                                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7"
                                                        width="140">
                                                        Nilai
                                                    </th>

                                                </tr>

                                            </thead>

                                            <tbody>

                                                <?php
                                                $nilai = [1,2,3,4,5];
                                                ?>

                                                <!-- RUANG KELAS -->
                                                <tr class="table-section">
                                                    <td colspan="2">
                                                        Ruang Kelas
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td class="text-xs">Kebersihan Ruang Kelas</td>
                                                    <td>
                                                        <select name="kebersihan_kelas" class="form-control form-control-sm" required>
                                                            <option value="">Pilih</option>
                                                            <?php foreach($nilai as $n){ ?>
                                                                <option value="<?= $n; ?>"><?= $n; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td class="text-xs">Kenyamanan Ruang Kelas</td>
                                                    <td>
                                                        <select name="kenyamanan_kelas" class="form-control form-control-sm" required>
                                                            <option value="">Pilih</option>
                                                            <?php foreach($nilai as $n){ ?>
                                                                <option value="<?= $n; ?>"><?= $n; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td class="text-xs">Fasilitas Ruang Kelas</td>
                                                    <td>
                                                        <select name="fasilitas_kelas" class="form-control form-control-sm" required>
                                                            <option value="">Pilih</option>
                                                            <?php foreach($nilai as $n){ ?>
                                                                <option value="<?= $n; ?>"><?= $n; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </td>
                                                </tr>

                                                <!-- LAB KOMPUTER -->
                                                <tr class="table-section">
                                                    <td colspan="2">
                                                        Laboratorium Komputer
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td class="text-xs">Kelayakan Perangkat Labkom</td>
                                                    <td>
                                                        <select name="kelayakan_komputer_lab" class="form-control form-control-sm" required>
                                                            <option value="">Pilih</option>
                                                            <?php foreach($nilai as $n){ ?>
                                                                <option value="<?= $n; ?>"><?= $n; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td class="text-xs">Software Praktikum Labkom</td>
                                                    <td>
                                                        <select name="software_lab" class="form-control form-control-sm" required>
                                                            <option value="">Pilih</option>
                                                            <?php foreach($nilai as $n){ ?>
                                                                <option value="<?= $n; ?>"><?= $n; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </td>
                                                </tr>

                                                <!-- LAB WORKSHOP -->
                                                <tr class="table-section">
                                                    <td colspan="2">
                                                        Laboratorium Workshop
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td class="text-xs">Alat Praktikum Lab Workshop</td>
                                                    <td>
                                                        <select name="alat_hardware" class="form-control form-control-sm" required>
                                                            <option value="">Pilih</option>
                                                            <?php foreach($nilai as $n){ ?>
                                                                <option value="<?= $n; ?>"><?= $n; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td class="text-xs">Kondisi Alat Lab Workshop</td>
                                                    <td>
                                                        <select name="fungsi_hardware" class="form-control form-control-sm" required>
                                                            <option value="">Pilih</option>
                                                            <?php foreach($nilai as $n){ ?>
                                                                <option value="<?= $n; ?>"><?= $n; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </td>
                                                </tr>

                                                <!-- WIFI -->
                                                <tr class="table-section">
                                                    <td colspan="2">
                                                        WiFi Kampus
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td class="text-xs">Kecepatan WiFi</td>
                                                    <td>
                                                        <select name="kecepatan_wifi" class="form-control form-control-sm" required>
                                                            <option value="">Pilih</option>
                                                            <?php foreach($nilai as $n){ ?>
                                                                <option value="<?= $n; ?>"><?= $n; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td class="text-xs">Kestabilan WiFi</td>
                                                    <td>
                                                        <select name="stabilitas_wifi" class="form-control form-control-sm" required>
                                                            <option value="">Pilih</option>
                                                            <?php foreach($nilai as $n){ ?>
                                                                <option value="<?= $n; ?>"><?= $n; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </td>
                                                </tr>

                                                <!-- PERPUSTAKAAN -->
                                                <tr class="table-section">
                                                    <td colspan="2">
                                                        Perpustakaan
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td class="text-xs">Kenyamanan Perpustakaan</td>
                                                    <td>
                                                        <select name="kenyamanan_perpus" class="form-control form-control-sm" required>
                                                            <option value="">Pilih</option>
                                                            <?php foreach($nilai as $n){ ?>
                                                                <option value="<?= $n; ?>"><?= $n; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td class="text-xs">Referensi Perpustakaan</td>
                                                    <td>
                                                        <select name="referensi_perpus" class="form-control form-control-sm" required>
                                                            <option value="">Pilih</option>
                                                            <?php foreach($nilai as $n){ ?>
                                                                <option value="<?= $n; ?>"><?= $n; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </td>
                                                </tr>

                                                <!-- TOILET -->
                                                <tr class="table-section">
                                                    <td colspan="2">
                                                        Toilet
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td class="text-xs">Kebersihan Toilet</td>
                                                    <td>
                                                        <select name="kebersihan_toilet" class="form-control form-control-sm" required>
                                                            <option value="">Pilih</option>
                                                            <?php foreach($nilai as $n){ ?>
                                                                <option value="<?= $n; ?>"><?= $n; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td class="text-xs">Fasilitas Toilet</td>
                                                    <td>
                                                        <select name="fasilitas_toilet" class="form-control form-control-sm" required>
                                                            <option value="">Pilih</option>
                                                            <?php foreach($nilai as $n){ ?>
                                                                <option value="<?= $n; ?>"><?= $n; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </td>
                                                </tr>

                                                <!-- KESELURUHAN -->
                                                <tr class="table-section">
                                                    <td colspan="2">
                                                        Penilaian Keseluruhan
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td class="text-xs">Kepuasan Fasilitas Keseluruhan</td>
                                                    <td>
                                                        <select name="kepuasan_total" class="form-control form-control-sm" required>
                                                            <option value="">Pilih</option>
                                                            <?php foreach($nilai as $n){ ?>
                                                                <option value="<?= $n; ?>"><?= $n; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </td>
                                                </tr>

                                            </tbody>

                                        </table>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                    <!-- =========================
                         KETERANGAN
                    ========================== -->
                    <div class="col-lg-3">

                        <div class="card section-card bg-side h-100">

                            <div class="card-body p-4">

                                <h6 class="section-title mb-4">
                                    Keterangan Skala
                                </h6>

                                <div class="scale-box mb-2">
                                    <b>1</b> = Sangat Tidak Puas
                                </div>

                                <div class="scale-box mb-2">
                                    <b>2</b> = Tidak Puas
                                </div>

                                <div class="scale-box mb-2">
                                    <b>3</b> = Cukup Puas
                                </div>

                                <div class="scale-box mb-2">
                                    <b>4</b> = Puas
                                </div>

                                <div class="scale-box mb-4">
                                    <b>5</b> = Sangat Puas
                                </div>

                                <!-- BUTTON -->
                                <div class="mt-4">

                                    <p class="text-sm mb-3 text-muted">
                                        Simpan data hasil kuesioner?
                                    </p>

                                    <div class="d-grid gap-2">

                                        <a href="<?= site_url('admin/customer'); ?>"
                                           class="btn btn-outline-primary btn-sm">
                                            Kembali
                                        </a>

                                        <button type="submit"
                                                class="btn btn-custom btn-sm text-white">

                                            Simpan Data

                                        </button>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </form>

        </div>

    </div>

</div>