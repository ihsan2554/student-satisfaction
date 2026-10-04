<!-- ===================================================== -->
<!-- ================= LOADING OVERLAY =================== -->
<!-- ===================================================== -->
<div id="page-loader">

    <div class="loader-box">

        <!-- CUSTOM LOADER -->
        <div class="custom-loader"></div>

        <div class="loader-text">
            Memproses Import Data...
        </div>

    </div>

</div>


<!-- ===================================================== -->
<!-- ================= LOADING STYLE ===================== -->
<!-- ===================================================== -->
<style>

/* FULL SCREEN LOADER */
#page-loader{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:#ffffff;
    z-index:99999;

    display:flex;
    align-items:center;
    justify-content:center;
}

/* BOX */
.loader-box{
    text-align:center;
}

/* TEXT */
.loader-text{
    margin-top:14px;
    font-size:15px;
    font-weight:600;
    color:#0d6efd; /* biru */
    letter-spacing:0.3px;
}

/* CUSTOM LOADER (PUNYA KAMU) */
.custom-loader {
  width: 52px;
  height: 52px;
  display: grid;
  border:4px solid #0000;
  border-radius: 50%;
  border-color:#E4E4ED #0000;
  animation: s6 1s infinite linear;
  margin:0 auto;
}

.custom-loader::before,
.custom-loader::after {    
  content:"";
  grid-area: 1/1;
  margin:2px;
  border:inherit;
  border-radius: 50%;
}

.custom-loader::before {
  border-color:#0d6efd #0000; /* disesuaikan jadi biru */
  animation:inherit; 
  animation-duration: 0.5s;
  animation-direction: reverse;
}

.custom-loader::after {
  margin:8px;
}

/* ANIMASI ROTATE */
@keyframes s6 { 
  100%{transform: rotate(1turn)}
}

</style>


<!-- ===================================================== -->
<!-- ================= LOADING SCRIPT ==================== -->
<!-- ===================================================== -->
<script>

window.addEventListener('load', function () {

    let loader = document.getElementById('page-loader');

    loader.style.transition = '0.35s ease';
    loader.style.opacity = '0';

    setTimeout(function () {
        loader.style.display = 'none';
    }, 350);

});

</script>

<div class="container-fluid py-4">


<?php if($this->session->flashdata('import_error')) : ?>

<div class="modal fade"
     id="modalImportError"
     tabindex="-1"
     data-bs-backdrop="static"
     data-bs-keyboard="false"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content border-0 shadow rounded-4">

            <!-- HEADER -->
            <div class="modal-header border-0 justify-content-center pb-0">

                <div class="text-center">

                    <div class="mb-3">

                        <div style="
                            width:80px;
                            height:80px;
                            margin:auto;
                            border-radius:50%;
                            background:#fff4e5;
                            display:flex;
                            align-items:center;
                            justify-content:center;
                            font-size:42px;
                        ">
                            ⚠️
                        </div>

                    </div>

                    <h4 class="fw-bold text-danger mb-1">

                        Import Data Gagal

                    </h4>

                </div>

            </div>

            <!-- BODY -->
            <div class="modal-body text-center pt-2">

                <p class="text-secondary mb-0"
                   style="font-size:15px;line-height:1.7;">

                    <?= $this->session->flashdata('import_error'); ?>

                </p>

            </div>

            <!-- FOOTER -->
            <div class="modal-footer border-0 justify-content-center pt-0 pb-4">

                <button
                    type="button"
                    class="btn btn-danger px-5 rounded-pill"
                    id="btnCloseImport">

                    OK

                </button>

            </div>

        </div>

    </div>

</div>

<script>

document.addEventListener("DOMContentLoaded",function(){

    const modalElement =
        document.getElementById("modalImportError");

    const modal =
        new bootstrap.Modal(modalElement);

    modal.show();

document
    .getElementById("btnCloseImport")
    .addEventListener("click",function(){

        fetch("<?= site_url('admin/clearImportError'); ?>")
        .then(function(){

            modal.hide();

        });

    });

});

</script>

<?php endif; ?>

    <div class="card shadow-sm border-0">

        <!-- ===================================================== -->
        <!-- HEADER -->
        <!-- ===================================================== -->
        <div class="card-header bg-white border-0 pb-2">

            <h6 class="mb-0 font-weight-bold d-flex align-items-center">

                <i class="material-icons me-2 text-primary">
                    upload_file
                </i>

                Import Data CSV / Excel

            </h6>

        </div>

        <!-- ===================================================== -->
        <!-- BODY -->
        <!-- ===================================================== -->
        <div class="card-body pt-3">

<!-- ===================================================== -->
<!-- KETENTUAN IMPORT -->
<!-- ===================================================== -->
<div class="shadow-sm mb-4 p-4 rounded-3"
     style="background:#f8f9fa; border:1px solid #e9ecef;">

    <div class="d-flex align-items-start">

        <i class="material-icons text-warning me-2">
            warning
        </i>

        <div>

            <h6 class="font-weight-bold mb-2">
                Ketentuan Import Data
            </h6>

            <ul class="mb-0 pl-3">


<li>
    File harus berformat CSV atau Excel (.xlsx).
</li>

<li>
    Seluruh data wajib terisi dan tidak boleh mengandung nilai kosong (NULL).
</li>

<li>
    Data harus memiliki atribut penilaian dengan skala Likert 1–5.
</li>

<li>
    Setiap responden wajib memiliki minimal 5 nilai penilaian.
</li>

<li>
    Minimal jumlah data yang diupload adalah 200 data responden.
</li>

<li>
    Hanya data yang valid yang dapat digunakan dalam proses analisis.
</li>

            </ul>

        </div>

    </div>

</div>



<!-- ===================================================== -->
<!-- FORM -->
<!-- ===================================================== -->
<div class="card border-0 bg-light p-3 mb-4 rounded-3 shadow-sm">

    <form action="<?= site_url('admin/uploadCSV'); ?>"
          method="post"
          enctype="multipart/form-data">

        <div class="row g-3 align-items-center">

            <!-- INPUT FILE -->
            <div class="col-lg-8">

                <div class="d-flex justify-content-between align-items-center mb-2">

                    <label class="form-label fw-semibold mb-0 text-dark">
                        Upload File CSV / Excel
                    </label>

                    <small class="text-muted">
                        Maksimal 10 MB
                    </small>

                </div>

<input type="file"
       name="filecsv"
       class="form-control form-control-sm shadow-sm"
       accept=".csv,.xlsx"
       required
       style="
           background:#ffffff;
           color:#000;
           font-size:13px;
       ">

            </div>

            <!-- BUTTON AREA -->
            <div class="col-lg-4">

                <div class="d-flex justify-content-end align-items-end gap-2 h-100">

                    <!-- IMPORT -->
                    <button type="submit"
                            class="btn btn-dark btn-sm px-4 shadow-sm">

                        Import

                    </button>

                    <!-- HAPUS -->
                    <a href="<?= site_url('admin/hapusCSV'); ?>"
                       class="btn btn-danger btn-sm px-4 shadow-sm">

                        Hapus

                    </a>

                </div>

            </div>

        </div>

    </form>

</div>

            <?php

            $header  = $this->session->userdata('headerCSV');
            $csvData = $this->session->userdata('csvData');

            ?>

            <!-- ===================================================== -->
            <!-- TABLE CSV -->
            <!-- ===================================================== -->
            <?php if(!empty($csvData)) : ?>

            <div class="table-responsive custom-scroll">

                <table class="table custom-table mb-0 align-middle">

                    <thead>

                        <tr>

                            <th>No</th>

                            <?php foreach($header as $head) : ?>

                                <th><?= $head; ?></th>

                            <?php endforeach; ?>

                            <th>Analisis</th>

                        </tr>

                    </thead>

                    <tbody id="csv-body">

                        <?php foreach($csvData as $index => $row) : ?>

                        <tr class="csv-row">

                            <!-- ===================================================== -->
                            <!-- NOMOR -->
                            <!-- ===================================================== -->
                            <td class="text-muted">

                                <?= $index + 1; ?>

                            </td>

<!-- ===================================================== -->
<!-- DATA CSV -->
<!-- ===================================================== -->

<?php foreach($row as $value) : ?>

    <td class="<?= (is_numeric($value) && $value >= 1 && $value <= 5) ? 'text-center' : ''; ?>">

        <?= $value; ?>

    </td>

<?php endforeach; ?>

<!-- ===================================================== -->
<!-- ANALISIS LIKERT -->
<!-- ===================================================== -->
<td>

<?php

/*
=====================================================
AMBIL KOLOM LIKERT HASIL DETEKSI OTOMATIS
=====================================================
*/

$kolomLikert =
    $this->session->userdata(
        'kolomLikert'
    );

/*
=====================================================
HITUNG TOTAL & JUMLAH DATA
=====================================================
*/

$total  = 0;
$jumlah = 0;

if(!empty($kolomLikert))
{
    foreach($kolomLikert as $indexKolom)
    {
        if(isset($row[$indexKolom]))
        {
            $total += $row[$indexKolom];
            $jumlah++;
        }
    }
}

/*
=====================================================
HITUNG RATA-RATA
=====================================================
*/

$rata = 0;

if($jumlah > 0)
{
    $rata = $total / $jumlah;
}

/*
=====================================================
ANALISIS SKALA LIKERT
=====================================================

1 = Sangat Tidak Puas
2 = Tidak Puas
3 = Cukup Puas
4 = Puas
5 = Sangat Puas
*/

if($rata <= 1.8)
{

    $hasil = "Sangat Tidak Puas";
    $badge = "danger";

}
elseif($rata <= 2.6)
{

    $hasil = "Tidak Puas";
    $badge = "danger";

}
elseif($rata <= 3.4)
{

    $hasil = "Cukup Puas";
    $badge = "warning";

}
elseif($rata <= 4.2)
{

    $hasil = "Puas";
    $badge = "primary";

}
else
{

    $hasil = "Sangat Puas";
    $badge = "success";

}

?>

<!-- ===================================================== -->
<!-- ANALYSIS BOX -->
<!-- ===================================================== -->
<div class="analysis-box">

    <span class="rf-status <?= $badge; ?>">

        <?= $hasil; ?>

    </span>

    <div class="analysis-average">

        <small>

            Rata-rata:
            <?= round($rata, 2); ?>

        </small>

    </div>

</div>

</td>

                        </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

            <!-- ===================================================== -->
            <!-- PAGINATION -->
            <!-- ===================================================== -->
            <div id="pagination-area">

                <button id="prev-page">

                    &lt;

                </button>

                <span id="page-info"></span>

                <button id="next-page">

                    &gt;

                </button>

            </div>

            <?php endif; ?>

        </div>

    </div>

</div>



<!-- ===================================================== -->
<!-- STYLE -->
<!-- ===================================================== -->
<style>

/* ===================================================== */
/* SCROLL */
/* ===================================================== */

.custom-scroll{
    overflow-x:auto;
    border-radius:14px;
}

/* ===================================================== */
/* TABLE */
/* ===================================================== */

.custom-table{
    width:100%;
    min-width:1200px;
    border-collapse:separate;
    border-spacing:0;
}

.custom-table thead{
    background:#f8f9fa;
}

.custom-table th{
    padding:14px;
    font-size:11px;
    font-weight:700;
    color:#344767;
    border-bottom:1px solid #e0e0e0;
    text-transform:uppercase;
    white-space:nowrap;
}

.custom-table td{
    padding:14px;
    font-size:13px;
    color:#344767;
    border-bottom:1px solid #f0f0f0;
    vertical-align:middle;
    white-space:nowrap;
}

.custom-table tbody tr:nth-child(even){
    background:#fafafa;
}

.custom-table tbody tr:hover{
    background:#eef3ff;
    transition:0.2s;
}

/* ===================================================== */
/* ANALYSIS BOX */
/* ===================================================== */

.analysis-box{
    display:flex;
    flex-direction:column;
    align-items:center;
    justify-content:center;
    text-align:center;
    min-width:140px;
    padding:10px 6px;
}

/* ===================================================== */
/* STATUS */
/* ===================================================== */

.rf-status{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    padding:8px 16px;
    border-radius:999px;
    font-size:12px;
    font-weight:600;
    line-height:1.2;
    white-space:nowrap;
}

/* ===================================================== */
/* WARNA STATUS */
/* ===================================================== */

.rf-status.success{
    background:#d8f8e5;
    color:#198754;
}

.rf-status.primary{
    background:#dfe9ff;
    color:#0d6efd;
}

.rf-status.warning{
    background:#fff1d6;
    color:#ff9800;
}

.rf-status.danger{
    background:#ffe0e0;
    color:#dc3545;
}

/* ===================================================== */
/* RATA RATA */
/* ===================================================== */

.analysis-average{
    margin-top:6px;
}

.analysis-average small{
    font-size:12px;
    color:#7b809a;
    white-space:nowrap;
}

/* ===================================================== */
/* PAGINATION */
/* ===================================================== */

#pagination-area{
    display:flex;
    justify-content:center;
    align-items:center;
    gap:10px;
    margin-top:20px;
}

#pagination-area button{
    border:none;
    width:34px;
    height:34px;
    border-radius:8px;
    background:#f1f3f9;
    color:#344767;
    font-weight:bold;
    transition:0.2s;
}

#pagination-area button:hover{
    background:#344767;
    color:#fff;
}

#page-info{
    font-size:12px;
    color:#777;
}

/* ===================================================== */
/* MOBILE */
/* ===================================================== */

@media(max-width:768px){

    .custom-table{
        min-width:1000px;
    }

    .analysis-box{
        min-width:120px;
    }

    .rf-status{
        font-size:11px;
        padding:7px 14px;
    }

    .analysis-average small{
        font-size:11px;
    }

}



</style>



<!-- ===================================================== -->
<!-- SCRIPT -->
<!-- ===================================================== -->
<script>

document.addEventListener("DOMContentLoaded", function(){

    const rows =
        document.querySelectorAll(".csv-row");

    if(rows.length <= 0){
        return;
    }

    const rowsPerPage = 10;

    let currentPage = 1;

    const totalPages =
        Math.ceil(rows.length / rowsPerPage);

    const pageInfo =
        document.getElementById("page-info");

    function showPage(page){

        const start =
            (page - 1) * rowsPerPage;

        const end =
            start + rowsPerPage;

        rows.forEach((row, index) => {

            row.style.display =
                (index >= start && index < end)
                ? ""
                : "none";

        });

        pageInfo.innerHTML =
            `Menampilkan ${start + 1} - ${Math.min(end, rows.length)} dari ${rows.length} data`;

    }

    document.getElementById("next-page").onclick = function(){

        if(currentPage < totalPages){

            currentPage++;

            showPage(currentPage);

        }

    };

    document.getElementById("prev-page").onclick = function(){

        if(currentPage > 1){

            currentPage--;

            showPage(currentPage);

        }

    };

    showPage(1);

});

</script>