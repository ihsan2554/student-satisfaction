<nav class="navbar navbar-main navbar-expand-lg px-0 mx-4 shadow-none border-radius-xl" id="navbarBlur" navbar-scroll="true">
        <div class="container-fluid py-1 px-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
                    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Pages</a></li>
                    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Monitoring</li>
                </ol>
                <h6 class="font-weight-bolder mb-0">Input Hasil Monitoring</h6>
            </nav>
        <div class="collapse navbar-collapse mt-sm-0 mt-2 me-md-0 me-sm-4" id="navbar">
            <div class="ms-md-auto pe-md-3 d-flex align-items-center">
            <h6 class="text-sm font-weight-bolder mb-0">Sistem Monitoring Kepuasan Mahasiswa</h6>
            </div>
        </div>
    </nav>
</br>

    <!-- End Navbar -->
    <div class="container-fluid ">
    <div class="pb-4">
        <div class="row">
            <div class="d-flex align-items-center">
                <h4 class="mb-0">Monitoring Kepuasan</h4>
            </div>
        </div>
    </div>

      <div class="row">

        <div class="col-lg-6">
          <div class="row">
            <div class="col-md-12 mb-lg-0 mb-4">
              <div class="card">

                <div class="card-header pb-0 p-3">
                  <div class="row d-flex">
                      <div class="col pb-2 pl-4 align-items-center">
                      <span class="text-lg">
                        Mahasiswa :  <b><?= $detail['staff_name']?></b><br/>
                      </span>
                      <span class="text-sm mb-0">Detail hasil monitoring kepuasan</span>
                      </div>
                  </div>
                </div>

                <div class="card-body p-3">
                  <div class="row">
                    <div class="col-md mb-md-0 mb-4">

                    <ul class="list-group">
                        <li class="list-group-item border-0 d-flex p-4 mb-2 bg-gray-100 border-radius-lg">

                        <div class=" d-flex flex-column">
                            <span class="mb-3 text-sm">
                                Kuesioner : </br>
                                <b><?= $detail['plan_name']?></b>
                            </span>

                            <span class="mb-3 text-sm">
                                Fasilitas : </br>
                                <b><?= $detail['product_name']?></b>
                            </span>
                        </div>

                        <div class="pl-5 d-flex flex-column">
                            <span class="mb-3 text-sm">
                                Kategori : </br>
                                <b><?= $detail['diameter']?> </b>
                            </span>

                            <span class="mb-3 text-sm">
                                Semester : </br>
                                <b><?= $detail['shift_name']?></b>
                            </span>
                        </div>

                        <div class="pl-5 d-flex flex-column">
                            <span class="mb-3 text-sm">
                                Tanggal Input : </br>
                                <b><?= $detail['start_date']?></b>
                            </span>

                            <span class="mb-3 text-sm">
                                Target Responden : </br>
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
          </div>
        </div>

        <div class="col-lg-6">
          <div class="card pb-4">

          <form action="<?= site_url('leader/addsorting2/'); ?>" method="post">

            <div class="card-header pb-0 p-3">

            <div class="row">
                <div class="col-8 pl-4 align-items-center">
                    <span class="text-lg mb-0">
                        <b>Input Hasil Monitoring</b>
                    </span></br>

                    <span class="text-sm mb-0">
                        Input hasil kepuasan mahasiswa
                    </span>
                </div>

                <div class="col-4 text-end">
                    <button type="submit" class="btn btn-info btn-sm mb-0">
                        Simpan
                    </button>
                </div>
            </div>

            <div class="card-body p-3 pb-0">

            <div class="d-flex pt-2" method="post">

                    <div class="row d-flex">

                        <div class="col-5">
                            <span>Jumlah Puas</span></br>

                            <div class="input-group input-group-dynamic mb-4">
                                <label class="form-label"></label>

                                <input type="number" name="finished" class="form-control">

                                <input type="hidden" name="ps_status" value="0">

                                <input type="hidden" name="id_planshift" value="<?= $detail['id_planshift']?>">

                                <p class="text-end pt-2">Mahasiswa</p>
                            </div>
                        </div>

                        <div class="col-2">
                        </div>

                        <div class="col-5 pl-3">
                            <span>Jumlah Tidak Puas</span></br>

                            <div class="input-group input-group-dynamic mb-4">
                                <label class="form-label"></label>

                                <input type="number" name="waste" class="form-control">

                                <p class="text-end pt-2">Mahasiswa</p>
                            </div>
                        </div>

                    </div>

                </form>

            </div>

          </div>

        </div>
        
      </div>
    </div>