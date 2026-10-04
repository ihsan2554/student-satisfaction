<?php
// === VALIDASI TOMBOL SELESAI ===
// Data fasilitas harus tidak kosong
$fasilitas_filled = !empty($p_material);

// Data monitoring harus semuanya selesai
$monitoring_finished = true;

if (!empty($p_machine)) {
    foreach ($p_machine as $m) {
        if ($m->mc_stats != 1) {
            $monitoring_finished = false;
            break;
        }
    }
} else {
    // Jika data monitoring kosong, tidak boleh selesai
    $monitoring_finished = false;
}
?>

<nav class="navbar navbar-main navbar-expand-lg px-0 mx-4 shadow-none border-radius-xl" id="navbarBlur" navbar-scroll="true">
    <div class="container-fluid py-1 px-3">

        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
                <li class="breadcrumb-item text-sm">
                    <a class="opacity-5 text-dark" href="javascript:;">Pages</a>
                </li>

                <li class="breadcrumb-item text-sm text-dark active" aria-current="page">
                    Monitoring
                </li>
            </ol>

            <h6 class="font-weight-bolder mb-0">
                Detail Monitoring
            </h6>
        </nav>

        <div class="collapse navbar-collapse mt-sm-0 mt-2 me-md-0 me-sm-4" id="navbar">
            <div class="ms-md-auto pe-md-3 d-flex align-items-center">
                <h6 class="text-sm font-weight-bolder mb-0">
                    Detail Monitoring Kepuasan
                </h6>
            </div>
        </div>

    </div>
</nav>

<br>

<div class="container-fluid">

    <div class="pb-4">
        <div class="row">

            <div class="col-10 d-flex align-items-center">
                <h4 class="mb-0">
                    Monitoring Sedang Berjalan...
                </h4>
            </div>

            <div class="col-2 text-end d-flex">
                <div class="pl-4">

                    <!-- === BUTTON SELESAI === -->
                    <?php if ($fasilitas_filled && $monitoring_finished): ?>

                        <a href="<?= site_url('leader/detail_production/'.$detail['id_planshift'].'/addsorting'); ?>"
                           class="btn btn-info btn-sm mb-0">
                            SELESAI
                        </a>

                    <?php else: ?>

                        <button class="btn btn-secondary btn-sm mb-0" disabled>
                            SELESAI
                        </button>

                    <?php endif; ?>

                </div>
            </div>

        </div>
    </div>

    <div class="row">

        <!-- ========================================================= -->
        <!--                      LEFT SIDE CARD                      -->
        <!-- ========================================================= -->

        <div class="col-lg-6">
            <div class="row">

                <!-- DETAIL MONITORING -->
                <div class="col-md-12 mb-lg-0 mb-4">

                    <div class="card">

                        <div class="card-header pb-0 p-3">

                            <div class="row d-flex">
                                <div class="col pb-2 pl-4 align-items-center">

                                    <span class="text-lg">
                                        Mahasiswa :
                                        <b><?= $detail['staff_name']?></b><br/>
                                    </span>

                                    <span class="text-sm mb-0">
                                        Detail monitoring kepuasan mahasiswa
                                    </span>

                                </div>
                            </div>

                        </div>

                        <div class="card-body p-3">

                            <div class="row">
                                <div class="col-md mb-md-0 mb-4">

                                    <ul class="list-group">

                                        <li class="list-group-item border-0 d-flex p-4 mb-2 bg-gray-100 border-radius-lg">

                                            <div class="d-flex flex-column">

                                                <span class="mb-3 text-sm">
                                                    Kuesioner : <br>
                                                    <b><?= $detail['plan_name']?></b>
                                                </span>

                                                <span class="mb-3 text-sm">
                                                    Fasilitas : <br>
                                                    <b><?= $detail['product_name']?></b>
                                                </span>

                                            </div>

                                            <div class="pl-5 d-flex flex-column">

                                                <span class="mb-3 text-sm">
                                                    Kategori : <br>
                                                    <b><?= $detail['diameter']?></b>
                                                </span>

                                                <span class="mb-3 text-sm">
                                                    Semester : <br>
                                                    <b><?= $detail['shift_name']?></b>
                                                </span>

                                            </div>

                                            <div class="pl-5 d-flex flex-column">

                                                <span class="mb-3 text-sm">
                                                    Tanggal Monitoring : <br>
                                                    <b><?= $detail['start_date']?></b>
                                                </span>

                                                <span class="mb-3 text-sm">
                                                    Target Responden : <br>
                                                    <b><?= $detail['qty_target']?> Mahasiswa</b>
                                                </span>

                                            </div>

                                        </li>

                                    </ul>

                                </div>
                            </div>

                        </div>

                    </div>
                </div>

                <!-- TABEL FASILITAS -->
                <div class="col-md-12 mb-lg-0 mb-4">

                    <div class="card mt-4">

                        <div class="card-header pb-0 p-3">

                            <div class="row">

                                <div class="col-8 pl-4 align-items-center">
                                    <span class="text-lg mb-0">
                                        <b>Data Fasilitas</b>
                                    </span><br>

                                    <span class="text-sm mb-0">
                                        Fasilitas yang dimonitor
                                    </span>
                                </div>

                                <div class="col-4 text-end">
                                    <a href="<?= site_url('leader/material/addmaterial'); ?>" 
                                       class="btn btn-outline-dark btn-sm mb-0">
                                        Tambah Fasilitas
                                    </a>
                                </div>

                            </div>

                        </div>

                        <div class="card-body p-3">

                            <div class="table-responsive p-0">

                                <table id="table-data" class="table align-items-center justify-content-center mb-0">

                                    <thead>
                                        <tr>
                                            <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7">
                                                No
                                            </th>

                                            <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7">
                                                Fasilitas
                                            </th>

                                            <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7">
                                                Jumlah
                                            </th>

                                            <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7">
                                                Aksi
                                            </th>
                                        </tr>
                                    </thead>

                                    <tbody class="pl-3">

                                        <?php if (!empty($p_material)) : $i = 1; foreach ($p_material as $value) : ?>

                                        <tr>

                                            <td>
                                                <div class="d-flex pl-3">
                                                    <div class="my-auto">
                                                        <h6 class="mb-0 text-sm">
                                                            <?= $i++; ?>
                                                        </h6>
                                                    </div>
                                                </div>
                                            </td>

                                            <td class="pl-4">
                                                <span class="text-sm font-weight-bold">
                                                    <?= $value->material_name?>
                                                </span>
                                            </td>

                                            <td class="pl-4">
                                                <span class="text-sm font-weight-bold">
                                                    <?= $value->used_stock?> Mahasiswa
                                                </span>
                                            </td>

                                            <td>
                                                <a class="btn btn-link text-danger text-gradient px-3 mb-0"
                                                   href="<?= site_url('leader/deleteMaterial/'.$value->id_pmaterial.'/'.$value->id_material); ?>">

                                                    <i class="material-icons text-sm me-2">delete</i>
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

            </div>
        </div>

        <!-- ========================================================= -->
        <!--                      RIGHT SIDE CARD                     -->
        <!-- ========================================================= -->

        <div class="col-lg-6">

            <div class="card pb-4">

                <div class="card-header pb-0 p-3">

                    <div class="row">

                        <div class="col-8 pl-4 align-items-center">

                            <span class="text-lg mb-0">
                                <b>Monitoring Kepuasan ...</b>
                            </span><br>

                            <span class="text-sm mb-0">
                                Selesaikan monitoring sebelum menutup data !!
                            </span>

                        </div>

                        <div class="col-4 text-end">

                            <a href="<?= site_url('leader/machine/addmachine'); ?>" 
                               class="btn btn-outline-dark btn-sm mb-0">
                                Tambah Monitoring
                            </a>

                        </div>

                    </div>

                </div>

                <div class="card-body p-3 pb-0">

                    <div class="table-responsive p-0">

                        <table id="table-data" class="table align-items-center justify-content-center mb-0">

                            <thead>
                                <tr>

                                    <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7 pl-0">
                                        No
                                    </th>

                                    <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7 pl-2">
                                        Monitoring
                                    </th>

                                    <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7 pl-0">
                                        Status
                                    </th>

                                    <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7 pl-4">
                                    </th>

                                </tr>
                            </thead>

                            <tbody class="pl-3">

                                <?php if (!empty($p_machine)) : $i = 1; foreach ($p_machine as $value) : ?>

                                <tr>

                                    <td>
                                        <div class="d-flex">
                                            <div class="my-auto">
                                                <h6 class="mb-0 text-sm">
                                                    <?= $i++; ?>
                                                </h6>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <span class="text-sm font-weight-bold">
                                            <?= $value->machine_name?> / <?= $value->capacity?> Mahasiswa
                                        </span>
                                    </td>

                                    <td>

                                        <?php if ($value->mc_stats == 1): ?>

                                            <span class="text-xs font-weight-bold text-success">
                                                SELESAI
                                            </span>

                                        <?php elseif ($value->mc_stats == 2): ?>

                                            <span class="text-xs font-weight-bold text-danger">
                                                DIPROSES...
                                            </span>

                                        <?php endif; ?>

                                    </td>

                                    <td class="pl-4">

                                        <?php if ($value->mc_stats == 2): ?>

                                            <?php if ($fasilitas_filled && $monitoring_finished): ?>

                                                <a class="btn btn-link text-info text-gradient px-3 mb-0"
                                                   href="<?= site_url('leader/finishMachine/'.$value->id_pmachine.'/'.$value->id_machine); ?>">

                                                    <i class="material-icons text-sm me-2">logout</i>
                                                    Selesai

                                                </a>

                                            <?php else: ?>

                                                <button class="btn btn-link text-secondary px-3 mb-0" disabled>

                                                    <i class="material-icons text-sm me-2">logout</i>
                                                    Selesai

                                                </button>

                                            <?php endif; ?>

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