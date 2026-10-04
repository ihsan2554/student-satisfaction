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
                    Import CSV
                </li>

            </ol>

            <h6 class="font-weight-bolder mb-0">
                Import Data CSV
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

<div class="d-flex justify-content-center">

    <div class="col-lg-10 col-md-12">

        <div class="card">

            <div class="card-header card-header-primary">

                <div class="row">

                    <div class="col-12 align-items-center pl-4">

                        <h4 class="mb-0">
                            Import File CSV
                        </h4>

                        <span class="text-sm mb-0 text-end">
                            Upload file CSV untuk dianalisis sistem
                        </span>

                    </div>

                </div>

                <div class="d-flex pt-4">

                    <div class="col-12">

                        <div class="card border-0 d-flex p-4 pt-0 mb-2 bg-gray-100">

                            <form class="pt-4"
                                  action="<?= site_url('admin/uploadCSV'); ?>"
                                  method="post"
                                  enctype="multipart/form-data">

                                <div class="row">

                                    <div class="col-lg-12">

                                        <span>
                                            Upload File CSV
                                        </span>

                                        <div class="input-group input-group-dynamic mb-4">

                                            <input type="file"
                                                   name="filecsv"
                                                   accept=".csv"
                                                   class="form-control"
                                                   required>

                                        </div>

                                    </div>

                                </div>

                                <div class="row">

                                    <div class="col-lg-12">

                                        <button class="btn btn-dark btn-sm mb-0"
                                                type="submit">

                                            Import & Analisis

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


<!-- HASIL ANALISIS CSV -->

<?php if(isset($csvData)) : ?>

<div class="d-flex justify-content-center mt-4">

    <div class="col-lg-10">

        <div class="card">

            <div class="card-header bg-success text-white">

                <h5 class="mb-0">
                    Hasil Import CSV
                </h5>

            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-bordered table-striped">

                        <thead>

                            <tr>

                                <?php foreach($header as $head) : ?>

                                    <th>
                                        <?= $head; ?>
                                    </th>

                                <?php endforeach; ?>

                                <th>
                                    Analisis
                                </th>

                            </tr>

                        </thead>

                        <tbody>

                            <?php foreach($csvData as $row) : ?>

                            <tr>

                                <?php foreach($row as $value) : ?>

                                    <td>
                                        <?= $value; ?>
                                    </td>

                                <?php endforeach; ?>

                                <td>

                                    <?php

                                    $prediksi = "Data Diproses";

                                    foreach($row as $v)
                                    {
                                        if(is_numeric($v))
                                        {
                                            if($v >= 4)
                                            {
                                                $prediksi = "Baik";
                                            }
                                            else
                                            {
                                                $prediksi = "Kurang";
                                            }

                                            break;
                                        }
                                    }

                                    ?>

                                    <span class="badge bg-success">
                                        <?= $prediksi; ?>
                                    </span>

                                </td>

                            </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>

<?php endif; ?>