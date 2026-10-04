<!-- ===== NAVBAR ===== -->
<nav class="navbar navbar-main navbar-expand-lg px-0 mx-4 shadow-none border-radius-xl"
     id="navbarBlur"
     navbar-scroll="true">

    <div class="container-fluid py-1 px-3">

        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">

                <li class="breadcrumb-item text-sm">
                    <a class="opacity-5 text-dark" href="javascript:;">
                        Halaman
                    </a>
                </li>

                <li class="breadcrumb-item text-sm text-dark active"
                    aria-current="page">
                    Kuesioner
                </li>

            </ol>

            <h6 class="font-weight-bolder mb-0">
                Hasil Kuesioner
            </h6>
        </nav>

        <!-- Right Title -->
        <div class="collapse navbar-collapse mt-sm-0 mt-2 me-md-0 me-sm-4"
             id="navbar">

            <div class="ms-md-auto pe-md-3 d-flex align-items-center">
                <h6 class="text-sm font-weight-bolder mb-0">
                    Detail Kuesioner
                </h6>
            </div>

        </div>

    </div>
</nav>


<!-- ===== MAIN CONTENT ===== -->
<div class="container-fluid py-4">

    <!-- PAGE TITLE -->
    <div class="d-flex align-items-center mb-4">

        <div class="icon icon-shape bg-gradient-dark shadow text-center border-radius-md me-3">
            <i class="material-icons opacity-10">assignment</i>
        </div>

        <div>
            <h4 class="mb-0">Hasil Kuesioner</h4>
            <p class="text-sm text-secondary mb-0">
                Detail data dan hasil kuesioner mahasiswa
            </p>
        </div>

    </div>


    <div class="row">

        <!-- ===== LEFT CARD ===== -->
        <div class="col-lg-6 mb-4">

            <div class="card shadow-sm border-0 h-100"
                 style="border-radius: 16px;">

                <!-- Header -->
                <div class="card-header bg-white border-0 pt-4 pb-0 px-4">

                    <h5 class="mb-1">
                        Data Mahasiswa
                    </h5>

                    <p class="text-sm text-secondary mb-0">
                        Detail data kuesioner ini
                    </p>

                </div>


                <!-- Body -->
                <div class="card-body px-4 py-4">

                    <div class="card bg-gray-100 border-0 shadow-none"
                         style="border-radius: 14px;">

                        <div class="card-body">

                            <div class="row">

                                <!-- Column 1 -->
                                <div class="col-md-4 mb-3 mb-md-0">

                                    <div class="mb-4">
                                        <label class="text-xs text-secondary text-uppercase fw-bold">
                                            Nama Mahasiswa
                                        </label>

                                        <h6 class="mb-0">
                                            <?= $detail['staff_name']?>
                                        </h6>
                                    </div>

                                    <div>
                                        <label class="text-xs text-secondary text-uppercase fw-bold">
                                            Kategori
                                        </label>

                                        <h6 class="mb-0">
                                            <?= $detail['plan_name']?>
                                        </h6>
                                    </div>

                                </div>


                                <!-- Column 2 -->
                                <div class="col-md-4 mb-3 mb-md-0">

                                    <div class="mb-4">
                                        <label class="text-xs text-secondary text-uppercase fw-bold">
                                            Fasilitas
                                        </label>

                                        <h6 class="mb-0">
                                            <?= $detail['product_name']?>
                                        </h6>
                                    </div>

                                    <div>
                                        <label class="text-xs text-secondary text-uppercase fw-bold">
                                            Nilai
                                        </label>

                                        <h6 class="mb-0">
                                            <?= $detail['diameter']?> %
                                        </h6>
                                    </div>

                                </div>


                                <!-- Column 3 -->
                                <div class="col-md-4">

                                    <div class="mb-4">
                                        <label class="text-xs text-secondary text-uppercase fw-bold">
                                            Semester
                                        </label>

                                        <h6 class="mb-0">
                                            <?= $detail['shift_name']?>
                                        </h6>
                                    </div>

                                    <div class="mb-4">
                                        <label class="text-xs text-secondary text-uppercase fw-bold">
                                            Tanggal Input
                                        </label>

                                        <h6 class="mb-0">
                                            <?= $detail['start_date']?>
                                        </h6>
                                    </div>

                                    <div>
                                        <label class="text-xs text-secondary text-uppercase fw-bold">
                                            Total Skor
                                        </label>

                                        <h6 class="mb-0 text-success">
                                            <?= $detail['qty_target']?> Poin
                                        </h6>
                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>



        <!-- ===== RIGHT CARD ===== -->
        <div class="col-lg-6 mb-4">

            <div class="card shadow-sm border-0"
                 style="border-radius: 16px;">

                <!-- FORM -->
                <form action="<?= site_url('admin/addsorting2/'); ?>"
                      method="post">

                    <!-- Header -->
                    <div class="card-header bg-white border-0 pt-4 pb-0 px-4">

                        <div class="d-flex justify-content-between align-items-center">

                            <div>
                                <h5 class="mb-1">
                                    Input Hasil Kuesioner
                                </h5>

                                <p class="text-sm text-secondary mb-0">
                                    Input hasil penilaian mahasiswa
                                </p>
                            </div>

                            <button type="submit"
                                    class="btn bg-gradient-info btn-sm mb-0">
                                Simpan
                            </button>

                        </div>

                    </div>


                    <!-- Body -->
                    <div class="card-body px-4 py-4">

                        <div class="row">

                            <!-- Finished Goods -->
                            <div class="col-md-6">

                                <label class="form-label fw-bold">
                                    Nilai Kepuasan
                                </label>

                                <div class="input-group input-group-outline mb-4">

                                    <input type="number"
                                           name="finished"
                                           class="form-control">

                                    <input type="hidden"
                                           name="ps_status"
                                           value="0">

                                    <input type="hidden"
                                           name="id_planshift"
                                           value="<?= $detail['id_planshift']?>">

                                </div>

                                <p class="text-sm text-secondary">
                                    Total nilai kepuasan mahasiswa
                                </p>

                            </div>


                            <!-- Waste -->
                            <div class="col-md-6">

                                <label class="form-label fw-bold">
                                    Kritik & Saran
                                </label>

                                <div class="input-group input-group-outline mb-4">

                                    <input type="text"
                                           name="waste"
                                           class="form-control">

                                </div>

                                <p class="text-sm text-secondary">
                                    Masukkan kritik dan saran mahasiswa
                                </p>

                            </div>

                        </div>

                    </div>

                </form>
                <!-- END FORM -->

            </div>

        </div>

    </div>

</div>