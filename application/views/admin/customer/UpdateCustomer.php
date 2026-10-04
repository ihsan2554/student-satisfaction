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
                    Update Kuesioner
                </li>

            </ol>

            <h6 class="font-weight-bolder mb-0">
                Update Data Responden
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
}

.form-control:focus{
    border-color:#1e3c72;
    box-shadow:0 0 0 0.15rem rgba(30,60,114,.15);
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

</style>



<!-- ===== CONTENT ===== -->
<div class="container-fluid py-4">

    <div class="row justify-content-center">

        <div class="col-lg-11">

            <div class="card">

                <!-- HEADER -->
                <div class="card-header bg-gradient-primary p-4">

                    <h4 class="text-white mb-1">
                        Update Data Kuesioner
                    </h4>

                    <p class="text-white text-sm mb-0">
                        Form untuk memperbarui data kepuasan mahasiswa
                    </p>

                </div>

                <!-- BODY -->
                <div class="card-body p-4">

                    <form action="<?= site_url('admin/updateCustomer'); ?>" 
                          method="post">

                        <!-- ID -->
                        <input type="hidden"
                               name="id_cust"
                               value="<?= $detail['id_cust']; ?>">

                        <div class="row">

                            <!-- FORM -->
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
                                                   name="cust_name"
                                                   value="<?= $detail['cust_name']; ?>"
                                                   class="form-control"
                                                   required>

                                        </div>

                                        <!-- NPM -->
                                        <div class="col-md-6 mb-3">

                                            <label class="form-label">
                                                NPM Mahasiswa
                                            </label>

                                            <input type="text"
                                                   name="address"
                                                   value="<?= $detail['address']; ?>"
                                                   class="form-control"
                                                   required>

                                        </div>

                                        <!-- SEMESTER -->
                                        <div class="col-md-6 mb-3">

                                            <label class="form-label">
                                                Semester
                                            </label>

                                            <select name="telp"
                                                    class="form-control"
                                                    required>

                                                <option value="2" <?= ($detail['telp'] == '2') ? 'selected' : ''; ?>>
                                                    Semester 2
                                                </option>

                                                <option value="4" <?= ($detail['telp'] == '4') ? 'selected' : ''; ?>>
                                                    Semester 4
                                                </option>

                                                <option value="6" <?= ($detail['telp'] == '6') ? 'selected' : ''; ?>>
                                                    Semester 6
                                                </option>

                                                <option value="8" <?= ($detail['telp'] == '8') ? 'selected' : ''; ?>>
                                                    Semester 8
                                                </option>

                                            </select>

                                        </div>

                                    </div>

                                </div>



                                <!-- PENILAIAN -->
                                <div class="mb-4">

                                    <h6 class="section-title">
                                        Penilaian Fasilitas Kampus
                                    </h6>

                                    <div class="row">

                                        <!-- KEBERSIHAN KELAS -->
                                        <div class="col-md-6 mb-3">

                                            <label class="form-label">
                                                Kebersihan Ruang Kelas
                                            </label>

                                            <select class="form-control"
                                                    name="kebersihan_kelas"
                                                    required>

                                                <?php for($i=1; $i<=5; $i++): ?>

                                                <option value="<?= $i; ?>"
                                                    <?= ($detail['kebersihan_kelas'] == $i) ? 'selected' : ''; ?>>

                                                    <?= $i; ?>

                                                </option>

                                                <?php endfor; ?>

                                            </select>

                                        </div>

                                        <!-- KENYAMANAN KELAS -->
                                        <div class="col-md-6 mb-3">

                                            <label class="form-label">
                                                Kenyamanan Ruang Kelas
                                            </label>

                                            <select class="form-control"
                                                    name="kenyamanan_kelas"
                                                    required>

                                                <?php for($i=1; $i<=5; $i++): ?>

                                                <option value="<?= $i; ?>"
                                                    <?= ($detail['kenyamanan_kelas'] == $i) ? 'selected' : ''; ?>>

                                                    <?= $i; ?>

                                                </option>

                                                <?php endfor; ?>

                                            </select>

                                        </div>

                                        <!-- FASILITAS KELAS -->
                                        <div class="col-md-6 mb-3">

                                            <label class="form-label">
                                                Fasilitas Ruang Kelas
                                            </label>

                                            <select class="form-control"
                                                    name="fasilitas_kelas"
                                                    required>

                                                <?php for($i=1; $i<=5; $i++): ?>

                                                <option value="<?= $i; ?>"
                                                    <?= ($detail['fasilitas_kelas'] == $i) ? 'selected' : ''; ?>>

                                                    <?= $i; ?>

                                                </option>

                                                <?php endfor; ?>

                                            </select>

                                        </div>

                                        <!-- LAB KOMPUTER -->
                                        <div class="col-md-6 mb-3">

                                            <label class="form-label">
                                                Kelayakan Perangkat Labkom
                                            </label>

                                            <select class="form-control"
                                                    name="kelayakan_komputer_lab"
                                                    required>

                                                <?php for($i=1; $i<=5; $i++): ?>

                                                <option value="<?= $i; ?>"
                                                    <?= ($detail['kelayakan_komputer_lab'] == $i) ? 'selected' : ''; ?>>

                                                    <?= $i; ?>

                                                </option>

                                                <?php endfor; ?>

                                            </select>

                                        </div>

                                        <!-- SOFTWARE -->
                                        <div class="col-md-6 mb-3">

                                            <label class="form-label">
                                                Software Praktikum Labkom
                                            </label>

                                            <select class="form-control"
                                                    name="software_lab"
                                                    required>

                                                <?php for($i=1; $i<=5; $i++): ?>

                                                <option value="<?= $i; ?>"
                                                    <?= ($detail['software_lab'] == $i) ? 'selected' : ''; ?>>

                                                    <?= $i; ?>

                                                </option>

                                                <?php endfor; ?>

                                            </select>

                                        </div>

                                        <!-- ALAT HARDWARE -->
                                        <div class="col-md-6 mb-3">

                                            <label class="form-label">
                                                Alat Praktikum Lab Workshop
                                            </label>

                                            <select class="form-control"
                                                    name="alat_hardware"
                                                    required>

                                                <?php for($i=1; $i<=5; $i++): ?>

                                                <option value="<?= $i; ?>"
                                                    <?= ($detail['alat_hardware'] == $i) ? 'selected' : ''; ?>>

                                                    <?= $i; ?>

                                                </option>

                                                <?php endfor; ?>

                                            </select>

                                        </div>

                                        <!-- KONDISI HARDWARE -->
                                        <div class="col-md-6 mb-3">

                                            <label class="form-label">
                                                Kondisi Alat Lab Workshop
                                            </label>

                                            <select class="form-control"
                                                    name="fungsi_hardware"
                                                    required>

                                                <?php for($i=1; $i<=5; $i++): ?>

                                                <option value="<?= $i; ?>"
                                                    <?= ($detail['fungsi_hardware'] == $i) ? 'selected' : ''; ?>>

                                                    <?= $i; ?>

                                                </option>

                                                <?php endfor; ?>

                                            </select>

                                        </div>

                                        <!-- WIFI -->
                                        <div class="col-md-6 mb-3">

                                            <label class="form-label">
                                                Kecepatan WiFi
                                            </label>

                                            <select class="form-control"
                                                    name="kecepatan_wifi"
                                                    required>

                                                <?php for($i=1; $i<=5; $i++): ?>

                                                <option value="<?= $i; ?>"
                                                    <?= ($detail['kecepatan_wifi'] == $i) ? 'selected' : ''; ?>>

                                                    <?= $i; ?>

                                                </option>

                                                <?php endfor; ?>

                                            </select>

                                        </div>

                                        <!-- STABILITAS WIFI -->
                                        <div class="col-md-6 mb-3">

                                            <label class="form-label">
                                                Kestabilan WiFi
                                            </label>

                                            <select class="form-control"
                                                    name="stabilitas_wifi"
                                                    required>

                                                <?php for($i=1; $i<=5; $i++): ?>

                                                <option value="<?= $i; ?>"
                                                    <?= ($detail['stabilitas_wifi'] == $i) ? 'selected' : ''; ?>>

                                                    <?= $i; ?>

                                                </option>

                                                <?php endfor; ?>

                                            </select>

                                        </div>

                                        <!-- PERPUSTAKAAN -->
                                        <div class="col-md-6 mb-3">

                                            <label class="form-label">
                                                Kenyamanan Perpustakaan
                                            </label>

                                            <select class="form-control"
                                                    name="kenyamanan_perpus"
                                                    required>

                                                <?php for($i=1; $i<=5; $i++): ?>

                                                <option value="<?= $i; ?>"
                                                    <?= ($detail['kenyamanan_perpus'] == $i) ? 'selected' : ''; ?>>

                                                    <?= $i; ?>

                                                </option>

                                                <?php endfor; ?>

                                            </select>

                                        </div>

                                        <!-- REFERENSI -->
                                        <div class="col-md-6 mb-3">

                                            <label class="form-label">
                                                Referensi Perpustakaan
                                            </label>

                                            <select class="form-control"
                                                    name="referensi_perpus"
                                                    required>

                                                <?php for($i=1; $i<=5; $i++): ?>

                                                <option value="<?= $i; ?>"
                                                    <?= ($detail['referensi_perpus'] == $i) ? 'selected' : ''; ?>>

                                                    <?= $i; ?>

                                                </option>

                                                <?php endfor; ?>

                                            </select>

                                        </div>

                                        <!-- TOILET -->
                                        <div class="col-md-6 mb-3">

                                            <label class="form-label">
                                                Kebersihan Toilet
                                            </label>

                                            <select class="form-control"
                                                    name="kebersihan_toilet"
                                                    required>

                                                <?php for($i=1; $i<=5; $i++): ?>

                                                <option value="<?= $i; ?>"
                                                    <?= ($detail['kebersihan_toilet'] == $i) ? 'selected' : ''; ?>>

                                                    <?= $i; ?>

                                                </option>

                                                <?php endfor; ?>

                                            </select>

                                        </div>

                                        <!-- FASILITAS TOILET -->
                                        <div class="col-md-6 mb-3">

                                            <label class="form-label">
                                                Fasilitas Toilet
                                            </label>

                                            <select class="form-control"
                                                    name="fasilitas_toilet"
                                                    required>

                                                <?php for($i=1; $i<=5; $i++): ?>

                                                <option value="<?= $i; ?>"
                                                    <?= ($detail['fasilitas_toilet'] == $i) ? 'selected' : ''; ?>>

                                                    <?= $i; ?>

                                                </option>

                                                <?php endfor; ?>

                                            </select>

                                        </div>

                                        <!-- KEPUASAN TOTAL -->
                                        <div class="col-md-6 mb-3">

                                            <label class="form-label">
                                                Kepuasan Fasilitas Keseluruhan
                                            </label>

                                            <select class="form-control"
                                                    name="kepuasan_total"
                                                    required>

                                                <?php for($i=1; $i<=5; $i++): ?>

                                                <option value="<?= $i; ?>"
                                                    <?= ($detail['kepuasan_total'] == $i) ? 'selected' : ''; ?>>

                                                    <?= $i; ?>

                                                </option>

                                                <?php endfor; ?>

                                            </select>

                                        </div>

                                    </div>

                                </div>

                            </div>



                            <!-- SIDEBAR -->
                            <div class="col-lg-4">

                                <div class="info-box mb-4">

                                    <h6 class="font-weight-bold mb-3">
                                        Keterangan Skala
                                    </h6>

                                    <div class="scale-item">
                                        <b>1</b> = Sangat Tidak Puas
                                    </div>

                                    <div class="scale-item">
                                        <b>2</b> = Tidak Puas
                                    </div>

                                    <div class="scale-item">
                                        <b>3</b> = Cukup Puas
                                    </div>

                                    <div class="scale-item">
                                        <b>4</b> = Puas
                                    </div>

                                    <div class="scale-item">
                                        <b>5</b> = Sangat Puas
                                    </div>

                                </div>

                                <div class="info-box">

                                    <p class="text-sm mb-3">
                                        Apakah Anda yakin ingin memperbarui data kuesioner ini?
                                    </p>

                                    <div class="d-grid gap-2">

                                        <a href="<?= site_url('admin/customer'); ?>"
                                           class="btn btn-outline-dark btn-custom">

                                            Kembali

                                        </a>

                                        <button type="submit"
                                                class="btn text-white btn-custom"
                                                style="background:linear-gradient(90deg,#1e3c72 0%, #2a5298 100%); border:none;">

                                            Simpan Perubahan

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