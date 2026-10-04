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

                <li class="breadcrumb-item text-sm text-dark active"
                    aria-current="page">

                    Monitoring

                </li>

            </ol>

            <h6 class="font-weight-bolder mb-0">
                Update Monitoring
            </h6>

        </nav>



        <div class="collapse navbar-collapse mt-sm-0 mt-2 me-md-0 me-sm-4"
             id="navbar">

            <div class="ms-md-auto pe-md-3 d-flex align-items-center">

                <h6 class="text-sm font-weight-bolder mb-0">
                    Sistem Monitoring Kepuasan Mahasiswa
                </h6>

            </div>

        </div>

    </div>

</nav>



<br>



<!-- ===== CONTENT ===== -->
<div class="d-flex justify-content-center">

    <div class="col-lg-10 col-md-12">

        <div class="card">

            <div class="card-header card-header-primary">

                <div class="row">

                    <div class="col-7 align-items-center pl-4">

                        <h4 class="mb-0">
                            Update Data Monitoring
                        </h4>

                        <span class="text-sm mb-0 text-end">
                            Form untuk memperbarui data monitoring
                        </span>

                    </div>

                </div>



                <!-- ===== FORM START ===== -->
                <form class="d-flex pt-4"
                      action="<?= site_url('admin/updatePlanning'); ?>"
                      method="post">

                    <div class="col-8">

                        <div class="card border-0 d-flex p-4 pt-0 mb-2 bg-gray-100">

                            <!-- ===== ROW 1 ===== -->
                            <div class="row d-flex">

                                <!-- NAMA MONITORING -->
                                <div class="col-6">

                                    <span>
                                        Nama Monitoring
                                    </span>

                                    <br>

                                    <div class="input-group input-group-dynamic mb-4">

                                        <label class="form-label"></label>

                                        <input type="hidden"
                                               name="id_plan"
                                               value="<?= $detail['id_plan']; ?>">

                                        <input type="hidden"
                                               name="pl_status"
                                               value="1">

                                        <input type="text"
                                               name="plan_name"
                                               value="<?= $detail['plan_name']?>"
                                               class="form-control w-100">

                                    </div>

                                </div>



                                <!-- FASILITAS -->
                                <div class="col-6">

                                    <span>
                                        Fasilitas Monitoring
                                    </span>

                                    <br>

                                    <div class="input-group input-group-dynamic mb-4">

                                        <select class="selectpicker form-control w-100"
                                                name="id_project"
                                                data-style="btn btn-link"
                                                data-live-search="true">

                                            <option disabled selected>
                                                Pilih Fasilitas
                                            </option>

                                            <?php if (!empty($project)) : foreach ($project as $value) : ?>

                                                <option value="<?= $value->id_project; ?>"
                                                    <?= $detail['id_project'] === $value->id_project ? 'selected' : ''; ?>>

                                                    <?= $value->project_name; ?>

                                                </option>

                                            <?php endforeach; endif; ?>

                                        </select>

                                    </div>

                                </div>

                            </div>



                            <!-- ===== ROW 2 ===== -->
                            <div class="row d-flex pt-4">

                                <!-- TARGET RESPONDEN -->
                                <div class="col-6">

                                    <span>
                                        Target Responden
                                    </span>

                                    <br>

                                    <div class="input-group input-group-dynamic mb-4">

                                        <label class="form-label"></label>

                                        <input type="number"
                                               value="<?= $detail['qty_target']?>"
                                               name="qty_target"
                                               class="form-control w-100">

                                    </div>

                                </div>



                                <!-- TANGGAL MONITORING -->
                                <div class="col-6">

                                    <span>
                                        Tanggal Monitoring
                                    </span>

                                    <br>

                                    <div class="input-group input-group-dynamic mb-4">

                                        <label class="form-label"></label>

                                        <input type="date"
                                               value="<?= $detail['end_date']?>"
                                               name="end_date"
                                               class="form-control w-100">

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>



                    <!-- ===== SIDE CONFIRM ===== -->
                    <div class="col-4">

                        <div class="p-2">

                            <span>
                                Apakah Anda yakin ingin memperbarui data ini?
                            </span>

                            <br>

                        </div>



                        <div class="d-flex">

                            <div class="pt-2 pl-2">

                                <a class="btn btn-outline-dark btn-sm mb-0"
                                   href="<?= site_url('admin/planning'); ?>">

                                   Kembali

                                </a>

                            </div>



                            <div class="pt-2 pl-2">

                                <button class="btn btn-dark btn-sm mb-0"
                                        type="submit">

                                    Update

                                </button>

                            </div>

                        </div>

                    </div>
                    <!-- ===== END SIDE CONFIRM ===== -->

                </form>
                <!-- ===== FORM END ===== -->

            </div>

        </div>

    </div>

</div>