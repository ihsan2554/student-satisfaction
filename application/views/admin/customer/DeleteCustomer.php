<!-- ===== NAVBAR ===== -->
<nav class="navbar navbar-main navbar-expand-lg px-0 mx-4 shadow-none border-radius-xl" 
     id="navbarBlur" 
     navbar-scroll="true">

    <div class="container-fluid py-1 px-3">

        <nav aria-label="breadcrumb">

            <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">

                <li class="breadcrumb-item text-sm">
                    <a class="opacity-5 text-dark" href="javascript:;">
                        Pages
                    </a>
                </li>

                <li class="breadcrumb-item text-sm text-dark active" aria-current="page">
                    Hapus Kuesioner
                </li>

            </ol>

            <h6 class="font-weight-bolder mb-0">
                Hapus Data Responden
            </h6>

        </nav>

        <div class="collapse navbar-collapse mt-sm-0 mt-2 me-md-0 me-sm-4">

            <div class="ms-md-auto pe-md-3 d-flex align-items-center">

                <h6 class="text-sm font-weight-bolder mb-0">
                    Sistem Monitoring Kepuasan Mahasiswa Terhadap Fasilitas Kampus
                </h6>

            </div>

        </div>

    </div>

</nav>



<!-- ===== STYLE ===== -->
<style>

.card{
    border:none;
    border-radius:16px;
    box-shadow:0 4px 12px rgba(0,0,0,0.05);
}

.card-header{
    border-radius:16px 16px 0 0 !important;
    border-bottom:none;
}

.bg-gradient-primary{
    background:linear-gradient(90deg,#1e3c72 0%, #2a5298 100%);
}

.form-label{
    font-size:0.85rem;
    font-weight:600;
    color:#344767;
    margin-bottom:6px;
}

.form-control{
    border:1px solid #d2d6da;
    padding:10px 12px;
    border-radius:10px;
    font-size:0.85rem;
    background:#f8f9fa;
}

.section-title{
    font-size:1rem;
    font-weight:700;
    color:#344767;
    margin-bottom:20px;
}

.info-box{
    background:#f8f9fa;
    border-radius:12px;
    padding:16px;
    border:1px solid #eceff1;
}

.btn-custom{
    border-radius:10px;
    padding:10px 18px;
    font-size:0.85rem;
    font-weight:600;
}

.scale-item{
    background:#fff;
    border-radius:10px;
    padding:10px 12px;
    margin-bottom:10px;
    border:1px solid #eceff1;
    font-size:0.85rem;
}

.readonly-box{
    background:#f8f9fa !important;
    cursor:not-allowed;
}

</style>



<!-- ===== CONTENT ===== -->
<div class="container-fluid py-4">

    <div class="row justify-content-center">

        <div class="col-lg-11">

            <div class="card">

                <!-- HEADER -->
                <div class="card-header bg-gradient-primary p-4">

                    <h4 class="text-white mb-1">
                        Hapus Data Kuesioner
                    </h4>

                    <p class="text-white text-sm mb-0">
                        Form untuk menghapus data kepuasan mahasiswa
                    </p>

                </div>

                <!-- BODY -->
                <div class="card-body p-4">

                    <!-- FORM -->
                    <form action="<?= site_url('admin/deleteCustomer/'.$detail['id_cust']); ?>" 
                          method="post">

                        <!-- ID -->
                        <input type="hidden"
                               name="id_cust"
                               value="<?= $detail['id_cust']; ?>">

                        <div class="row">

                            <!-- DATA -->
                            <div class="col-lg-8">

                                <!-- DATA MAHASISWA -->
                                <div class="mb-4">

                                    <h6 class="section-title">
                                        Data Mahasiswa
                                    </h6>

                                    <div class="row">

                                        <!-- NAMA -->
                                        <div class="col-md-6 mb-3">

                                            <label class="form-label">
                                                Nama Mahasiswa
                                            </label>

                                            <input type="text"
                                                   class="form-control readonly-box"
                                                   value="<?= $detail['cust_name']; ?>"
                                                   disabled>

                                        </div>

                                        <!-- NPM -->
                                        <div class="col-md-6 mb-3">

                                            <label class="form-label">
                                                NPM Mahasiswa
                                            </label>

                                            <input type="text"
                                                   class="form-control readonly-box"
                                                   value="<?= $detail['address']; ?>"
                                                   disabled>

                                        </div>

                                        <!-- SEMESTER -->
                                        <div class="col-md-6 mb-3">

                                            <label class="form-label">
                                                Semester
                                            </label>

                                            <input type="text"
                                                   class="form-control readonly-box"
                                                   value="<?= $detail['telp']; ?>"
                                                   disabled>

                                        </div>

                                    </div>

                                </div>



                                <!-- PENILAIAN -->
                                <div class="mb-4">

                                    <h6 class="section-title">
                                        Penilaian Fasilitas Kampus
                                    </h6>

                                    <div class="row">

                                        <!-- KEBERSIHAN -->
                                        <div class="col-md-6 mb-3">

                                            <label class="form-label">
                                                Kebersihan Ruang Kelas
                                            </label>

                                            <input type="text"
                                                   class="form-control readonly-box"
                                                   value="<?= $detail['kebersihan_kelas']; ?>"
                                                   disabled>

                                        </div>

                                        <!-- KENYAMANAN -->
                                        <div class="col-md-6 mb-3">

                                            <label class="form-label">
                                                Kenyamanan Ruang Kelas
                                            </label>

                                            <input type="text"
                                                   class="form-control readonly-box"
                                                   value="<?= $detail['kenyamanan_kelas']; ?>"
                                                   disabled>

                                        </div>

                                        <!-- FASILITAS -->
                                        <div class="col-md-6 mb-3">

                                            <label class="form-label">
                                                Fasilitas Ruang Kelas
                                            </label>

                                            <input type="text"
                                                   class="form-control readonly-box"
                                                   value="<?= $detail['fasilitas_kelas']; ?>"
                                                   disabled>

                                        </div>

                                        <!-- LAB KOMPUTER -->
                                        <div class="col-md-6 mb-3">

                                            <label class="form-label">
                                                Kelayakan Perangkat Labkom
                                            </label>

                                            <input type="text"
                                                   class="form-control readonly-box"
                                                   value="<?= $detail['kelayakan_komputer_lab']; ?>"
                                                   disabled>

                                        </div>

                                        <!-- SOFTWARE -->
                                        <div class="col-md-6 mb-3">

                                            <label class="form-label">
                                                Software Praktikum Labkom
                                            </label>

                                            <input type="text"
                                                   class="form-control readonly-box"
                                                   value="<?= $detail['software_lab']; ?>"
                                                   disabled>

                                        </div>

                                        <!-- HARDWARE -->
                                        <div class="col-md-6 mb-3">

                                            <label class="form-label">
                                                Alat Praktikum Lab Workshop
                                            </label>

                                            <input type="text"
                                                   class="form-control readonly-box"
                                                   value="<?= $detail['alat_hardware']; ?>"
                                                   disabled>

                                        </div>

                                        <!-- FUNGSI -->
                                        <div class="col-md-6 mb-3">

                                            <label class="form-label">
                                                Kondisi Alat Lab Workshop
                                            </label>

                                            <input type="text"
                                                   class="form-control readonly-box"
                                                   value="<?= $detail['fungsi_hardware']; ?>"
                                                   disabled>

                                        </div>

                                        <!-- WIFI -->
                                        <div class="col-md-6 mb-3">

                                            <label class="form-label">
                                                Kecepatan WiFi
                                            </label>

                                            <input type="text"
                                                   class="form-control readonly-box"
                                                   value="<?= $detail['kecepatan_wifi']; ?>"
                                                   disabled>

                                        </div>

                                        <!-- STABILITAS -->
                                        <div class="col-md-6 mb-3">

                                            <label class="form-label">
                                                Kestabilan WiFi
                                            </label>

                                            <input type="text"
                                                   class="form-control readonly-box"
                                                   value="<?= $detail['stabilitas_wifi']; ?>"
                                                   disabled>

                                        </div>

                                        <!-- PERPUSTAKAAN -->
                                        <div class="col-md-6 mb-3">

                                            <label class="form-label">
                                                Kenyamanan Perpustakaan
                                            </label>

                                            <input type="text"
                                                   class="form-control readonly-box"
                                                   value="<?= $detail['kenyamanan_perpus']; ?>"
                                                   disabled>

                                        </div>

                                        <!-- REFERENSI -->
                                        <div class="col-md-6 mb-3">

                                            <label class="form-label">
                                                Referensi Perpustakaan
                                            </label>

                                            <input type="text"
                                                   class="form-control readonly-box"
                                                   value="<?= $detail['referensi_perpus']; ?>"
                                                   disabled>

                                        </div>

                                        <!-- TOILET -->
                                        <div class="col-md-6 mb-3">

                                            <label class="form-label">
                                                Kebersihan Toilet
                                            </label>

                                            <input type="text"
                                                   class="form-control readonly-box"
                                                   value="<?= $detail['kebersihan_toilet']; ?>"
                                                   disabled>

                                        </div>

                                        <!-- FASILITAS TOILET -->
                                        <div class="col-md-6 mb-3">

                                            <label class="form-label">
                                                Fasilitas Toilet
                                            </label>

                                            <input type="text"
                                                   class="form-control readonly-box"
                                                   value="<?= $detail['fasilitas_toilet']; ?>"
                                                   disabled>

                                        </div>

                                        <!-- KEPUASAN -->
                                        <div class="col-md-6 mb-3">

                                            <label class="form-label">
                                                Kepuasan Fasilitas Keseluruhan
                                            </label>

                                            <input type="text"
                                                   class="form-control readonly-box"
                                                   value="<?= $detail['kepuasan_total']; ?>"
                                                   disabled>

                                        </div>

                                    </div>

                                </div>

                            </div>



                            <!-- SIDEBAR -->
                            <div class="col-lg-4">

                                <div class="info-box mb-4">

                                    <h6 class="font-weight-bold mb-3">
                                        Informasi Penghapusan
                                    </h6>

                                    <div class="scale-item">
                                        Data yang dihapus tidak dapat dikembalikan.
                                    </div>

                                    <div class="scale-item">
                                        Pastikan data yang dipilih sudah benar.
                                    </div>

                                    <div class="scale-item">
                                        Klik tombol hapus untuk melanjutkan proses.
                                    </div>

                                </div>

                                <div class="info-box">

                                    <p class="text-sm mb-3">
                                        Apakah Anda yakin ingin menghapus data kuesioner ini?
                                    </p>

                                    <div class="d-grid gap-2">

                                        <a href="<?= site_url('admin/customer'); ?>"
                                           class="btn btn-outline-dark btn-custom">

                                            Kembali

                                        </a>

                                        <button type="submit"
                                                class="btn text-white btn-custom"
                                                style="background:linear-gradient(90deg,#1e3c72 0%, #2a5298 100%); border:none;">

                                            Hapus Data

                                        </button>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>