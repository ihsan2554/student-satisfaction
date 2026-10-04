<!-- ===== NAVBAR ===== -->
<nav class="navbar navbar-main navbar-expand-lg px-0 mx-4 shadow-none border-radius-xl"
     id="navbarBlur" navbar-scroll="true">

    <div class="container-fluid py-1 px-3">

        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
                <li class="breadcrumb-item text-sm">
                    <a class="opacity-5 text-dark" href="javascript:;">Pages</a>
                </li>

                <li class="breadcrumb-item text-sm text-dark active" aria-current="page">
                    Production
                </li>
            </ol>

            <h6 class="font-weight-bolder mb-0">Add Production</h6>
        </nav>

        <!-- Right Title -->
        <div class="collapse navbar-collapse mt-sm-0 mt-2 me-md-0 me-sm-4" id="navbar">
            <div class="ms-md-auto pe-md-3 d-flex align-items-center">
                <h6 class="text-sm font-weight-bolder mb-0">
                    Production System
                </h6>
            </div>
        </div>

    </div>
</nav>


<!-- ===== MAIN CONTENT ===== -->
<div class="container-fluid py-4">

    <div class="row justify-content-center">

        <div class="col-lg-10 col-md-12">

            <div class="card shadow-sm border-0"
                 style="border-radius: 16px;">

                <!-- ===== CARD HEADER ===== -->
                <div class="card-header bg-white border-0 pb-0 pt-4 px-4">

                    <div class="d-flex align-items-center">

                        <div class="icon icon-shape bg-gradient-dark shadow text-center border-radius-md me-3">
                            <i class="material-icons opacity-10">precision_manufacturing</i>
                        </div>

                        <div>
                            <h5 class="mb-1">Create Production Data</h5>
                            <p class="text-sm text-secondary mb-0">
                                Form to create new production data
                            </p>
                        </div>

                    </div>

                </div>


                <!-- ===== FORM ===== -->
                <form action="<?= site_url('admin/addShiftment'); ?>" method="post">

                    <div class="card-body px-4 py-4">

                        <div class="row">

                            <!-- LEFT -->
                            <div class="col-lg-8">

                                <div class="card bg-gray-100 border-0 shadow-none"
                                     style="border-radius: 14px;">

                                    <div class="card-body">

                                        <label class="form-label fw-bold">
                                            Staff Head
                                        </label>

                                        <div class="input-group input-group-outline">

                                            <select class="selectpicker form-control"
                                                    name="id_plan"
                                                    data-style="btn btn-white w-100"
                                                    data-live-search="true">

                                                <option disabled selected>
                                                    Select Production Staff
                                                </option>

                                                <?php if (!empty($planshift)) : ?>
                                                    <?php foreach ($planshift as $value) : ?>

                                                        <option value="<?= $value->id_planshift; ?>">
                                                            <?= $value->staff_name; ?>
                                                        </option>

                                                    <?php endforeach; ?>
                                                <?php endif; ?>

                                            </select>

                                        </div>

                                    </div>

                                </div>

                            </div>


                            <!-- RIGHT -->
                            <div class="col-lg-4 mt-4 mt-lg-0">

                                <div class="card border shadow-xs h-100"
                                     style="border-radius: 14px;">

                                    <div class="card-body d-flex flex-column justify-content-between">

                                        <div>

                                            <h6 class="mb-2">
                                                Confirmation
                                            </h6>

                                            <p class="text-sm text-secondary mb-0">
                                                Create and save this production data?
                                            </p>

                                        </div>

                                        <div class="d-flex gap-2 mt-4">

                                            <a href="<?= site_url('admin/plan_shift'); ?>"
                                               class="btn btn-outline-dark btn-sm mb-0 w-50">
                                                Back
                                            </a>

                                            <button type="submit"
                                                    class="btn bg-gradient-dark btn-sm mb-0 w-50">
                                                Save
                                            </button>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </form>
                <!-- ===== END FORM ===== -->

            </div>

        </div>

    </div>

</div>