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
                    Monitoring
                </li>

            </ol>

            <h6 class="font-weight-bolder mb-0">
                Detail Monitoring
            </h6>
        </nav>

        <!-- Right Title -->
        <div class="collapse navbar-collapse mt-sm-0 mt-2 me-md-0 me-sm-4"
             id="navbar">

            <div class="ms-md-auto pe-md-3 d-flex align-items-center">
                <h6 class="text-sm font-weight-bolder mb-0">
                    Detail Monitoring Kepuasan
                </h6>
            </div>

        </div>

    </div>
</nav>


<!-- ===== MAIN CONTENT ===== -->
<div class="container-fluid py-4">

    <!-- ===== PAGE TITLE ===== -->
    <div class="d-flex align-items-center mb-4">

        <div class="icon icon-shape bg-gradient-dark shadow text-center border-radius-md me-3">
            <i class="material-icons opacity-10">analytics</i>
        </div>

        <div>
            <h4 class="mb-0">
                Monitoring Sedang Berjalan...
            </h4>

            <p class="text-sm text-secondary mb-0">
                Pantau data fasilitas dan hasil kepuasan mahasiswa
            </p>
        </div>

    </div>


    <div class="row">

        <!-- ===== LEFT SIDE ===== -->
        <div class="col-lg-6">

            <!-- ===== DETAIL MONITORING ===== -->
            <div class="card shadow-sm border-0 mb-4"
                 style="border-radius: 16px;">

                <!-- Header -->
                <div class="card-header bg-white border-0 pt-4 pb-0 px-4">

                    <h5 class="mb-1">
                        Detail Monitoring
                    </h5>

                    <p class="text-sm text-secondary mb-0">
                        Informasi monitoring kepuasan mahasiswa
                    </p>

                </div>


                <!-- Body -->
                <div class="card-body px-4 py-4">

                    <div class="card bg-gray-100 border-0 shadow-none"
                         style="border-radius: 14px;">

                        <div class="card-body">

                            <div class="row">

                                <!-- COL 1 -->
                                <div class="col-md-4 mb-3 mb-md-0">

                                    <div class="mb-4">
                                        <label class="text-xs text-secondary text-uppercase fw-bold">
                                            Penanggung Jawab
                                        </label>

                                        <h6 class="mb-0">
                                            <?= $detail['staff_name']?>
                                        </h6>
                                    </div>

                                    <div>
                                        <label class="text-xs text-secondary text-uppercase fw-bold">
                                            Perencanaan
                                        </label>

                                        <h6 class="mb-0">
                                            <?= $detail['plan_name']?>
                                        </h6>
                                    </div>

                                </div>


                                <!-- COL 2 -->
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
                                            Kategori
                                        </label>

                                        <h6 class="mb-0">
                                            <?= $detail['diameter']?> 
                                        </h6>
                                    </div>

                                </div>


                                <!-- COL 3 -->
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
                                            Tanggal Monitoring
                                        </label>

                                        <h6 class="mb-0">
                                            <?= $detail['start_date']?>
                                        </h6>
                                    </div>

                                    <div>
                                        <label class="text-xs text-secondary text-uppercase fw-bold">
                                            Target Responden
                                        </label>

                                        <h6 class="mb-0 text-success">
                                            <?= $detail['qty_target']?> Mahasiswa
                                        </h6>
                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>



            <!-- ===== DATA FASILITAS ===== -->
            <div class="card shadow-sm border-0"
                 style="border-radius: 16px;">

                <!-- Header -->
                <div class="card-header bg-white border-0 pt-4 pb-0 px-4">

                    <h5 class="mb-1">
                        Data Fasilitas
                    </h5>

                    <p class="text-sm text-secondary mb-0">
                        Data fasilitas pada monitoring ini
                    </p>

                </div>


                <!-- Table -->
                <div class="card-body px-4 py-4">

                    <div class="table-responsive">

                        <table class="table align-items-center mb-0">

                            <thead>

                                <tr>

                                    <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7">
                                        No
                                    </th>

                                    <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7">
                                        Fasilitas
                                    </th>

                                    <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7">
                                        Digunakan
                                    </th>

                                    <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7 text-center">
                                        Action
                                    </th>

                                </tr>

                            </thead>


                            <tbody>

                                <?php if (!empty($p_material)) : $i = 1; foreach ($p_material as $value) : ?>

                                <tr>

                                    <td>
                                        <span class="text-sm">
                                            <?= $i++; ?>
                                        </span>
                                    </td>

                                    <td>
                                        <span class="text-sm font-weight-bold">
                                            <?= $value->material_name?>
                                        </span>
                                    </td>

                                    <td>
                                        <span class="badge bg-gradient-info">
                                            <?= $value->used_stock?> Kali
                                        </span>
                                    </td>

                                    <td class="text-center">

                                        <a href="<?= site_url('admin/deleteMaterial/'.$value->id_pmaterial.'/'.$value->id_material); ?>"
                                           class="btn btn-link text-danger text-gradient px-2 mb-0">

                                            <i class="material-icons text-sm me-1">
                                                delete
                                            </i>

                                            Hapus

                                        </a>

                                    </td>

                                </tr>

                                <?php endforeach; endif; ?>

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>



        <!-- ===== RIGHT SIDE ===== -->
        <div class="col-lg-6">

            <div class="card shadow-sm border-0"
                 style="border-radius: 16px;">

                <!-- Header -->
                <div class="card-header bg-white border-0 pt-4 pb-0 px-4">

                    <h5 class="mb-1">
                        Status Monitoring...
                    </h5>

                    <p class="text-sm text-secondary mb-0">
                        Selesaikan seluruh proses monitoring sebelum ditutup
                    </p>

                </div>


                <!-- Table -->
                <div class="card-body px-4 py-4">

                    <div class="table-responsive">

                        <table class="table align-items-center mb-0">

                            <thead>

                                <tr>

                                    <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7">
                                        No
                                    </th>

                                    <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7">
                                        Fasilitas
                                    </th>

                                    <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7">
                                        Status
                                    </th>

                                    <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7 text-center">
                                        Action
                                    </th>

                                </tr>

                            </thead>


                            <tbody>

                                <?php if (!empty($p_machine)) : $i = 1; foreach ($p_machine as $value) : ?>

                                <tr>

                                    <td>
                                        <span class="text-sm">
                                            <?= $i++; ?>
                                        </span>
                                    </td>

                                    <td>
                                        <span class="text-sm font-weight-bold">
                                            <?= $value->machine_name?> /
                                            <?= $value->capacity?> Mahasiswa
                                        </span>
                                    </td>

                                    <td>

                                        <?php if ($value->mc_stats == 1): ?>

                                            <span class="badge bg-gradient-success">
                                                SELESAI
                                            </span>

                                        <?php else: ?>

                                            <span class="badge bg-gradient-danger">
                                                PROSES...
                                            </span>

                                        <?php endif; ?>

                                    </td>

                                    <td class="text-center">

                                        <?php if ($value->mc_stats == 2): ?>

                                            <a href="<?= site_url('admin/finishMachine/'.$value->id_pmachine.'/'.$value->id_machine); ?>"
                                               class="btn btn-link text-info text-gradient px-2 mb-0">

                                                <i class="material-icons text-sm me-1">
                                                    logout
                                                </i>

                                                Selesai

                                            </a>

                                        <?php endif; ?>

                                    </td>

                                </tr>

                                <?php endforeach; endif; ?>

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>