<!-- ===== NAVBAR ===== -->
<nav class="navbar navbar-main navbar-expand-lg px-0 mx-4 shadow-none border-radius-xl" 
     id="navbarBlur" navbar-scroll="true">

    <div class="container-fluid py-1 px-3">

        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">

                <li class="breadcrumb-item text-sm">
                    <a class="opacity-5 text-dark" href="javascript:;">Pages</a>
                </li>

                <li class="breadcrumb-item text-sm text-dark active" aria-current="page">
                    Fasilitas
                </li>

            </ol>

            <h6 class="font-weight-bolder mb-0">Tambah Fasilitas</h6>
        </nav>

        <div class="collapse navbar-collapse mt-sm-0 mt-2 me-md-0 me-sm-4" id="navbar">
            <div class="ms-md-auto pe-md-3 d-flex align-items-center">
                <h6 class="text-sm font-weight-bolder mb-0">
                    Sistem Monitoring Kepuasan Mahasiswa
                </h6>
            </div>
        </div>

    </div>
</nav>

<br>

<!-- ===== FORM SECTION ===== -->
<div class="d-flex justify-content-center">

    <div class="col-lg-10 col-md-12">

        <div class="card shadow-sm border-0" style="border-radius: 14px;">

            <!-- ===== CARD HEADER ===== -->
            <div class="card-header bg-white border-0 pt-4 px-4">

                <div class="d-flex align-items-center">
                    <i class="material-icons text-dark me-3">inventory_2</i>

                    <div>
                        <h5 class="mb-1 font-weight-bold">
                            Tambah Data Fasilitas
                        </h5>

                        <p class="text-sm text-secondary mb-0">
                            Form untuk menambahkan data fasilitas baru
                        </p>
                    </div>
                </div>

            </div>

            <!-- ===== CARD BODY ===== -->
            <div class="card-body pt-3 px-4 pb-4">

                <form action="<?= site_url('admin/addProduct'); ?>" method="post">

                    <!-- ===== NAMA FASILITAS ===== -->
                    <div class="mb-4">

                        <label class="form-label font-weight-bold">
                            Nama Fasilitas
                        </label>

                        <div class="input-group input-group-outline">
                            <input type="text"
                                   name="product_name"
                                   class="form-control"
                                   placeholder="Masukkan nama fasilitas">
                        </div>

                    </div>

                    <!-- ===== INFORMASI FASILITAS ===== -->
                    <div class="mb-4">

                        <label class="form-label font-weight-bold">
                            Informasi Fasilitas
                        </label>

                        <div class="input-group input-group-outline">
                            <textarea name="summary"
                                      rows="4"
                                      class="form-control"
                                      placeholder="Masukkan informasi fasilitas"></textarea>
                        </div>

                    </div>

                    <!-- ===== KEGUNAAN FASILITAS ===== -->
                    <div class="mb-4">

                        <label class="form-label font-weight-bold">
                            Kegunaan Fasilitas
                        </label>

                        <div class="input-group input-group-outline">
                            <textarea name="application"
                                      rows="4"
                                      class="form-control"
                                      placeholder="Masukkan kegunaan fasilitas"></textarea>
                        </div>

                    </div>

                    <!-- ===== ACTION BUTTON ===== -->
                    <div class="d-flex justify-content-end gap-2">

                        <a href="<?= site_url('admin/product'); ?>"
                           class="btn btn-outline-dark mb-0">

                            Kembali
                        </a>

                        <button type="submit"
                                class="btn bg-gradient-dark mb-0">

                            Simpan
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>