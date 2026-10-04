<!-- ===== NAVBAR ===== -->
<nav class="navbar navbar-main navbar-expand-lg px-0 mx-4 shadow-none border-radius-xl"
     id="navbarBlur">

    <div class="container-fluid py-2 px-3">

        <div class="d-flex justify-content-between align-items-center w-100">

            <div>

                <nav aria-label="breadcrumb">

                    <ol class="breadcrumb bg-transparent mb-1 px-0 pt-1">

                        <li class="breadcrumb-item text-sm">

                            <a class="text-muted text-decoration-none" href="#">

                                Pages

                            </a>

                        </li>

                        <li class="breadcrumb-item text-sm text-dark active">

                            Evaluasi Model

                        </li>

                    </ol>

                </nav>

                <h6 class="fw-semibold mb-0 text-dark">

                    Analisis Data CSV

                </h6>

            </div>

        </div>

    </div>

</nav>


<!-- ===================================================== -->
<!-- ================= LOADING OVERLAY =================== -->
<!-- ===================================================== -->
<div id="page-loader">

    <div class="loader-box">

        <!-- CUSTOM LOADER -->
        <div class="custom-loader"></div>

        <div class="loader-text">
            Memproses Evaluasi Model...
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


<!-- ===== CONTENT ===== -->
<div class="container-fluid py-4">

    <!-- ===== CARD TABLE ===== -->
    <div class="card shadow-sm border-0 custom-card">

        <!-- HEADER -->
        <div class="card-header bg-white border-0 pt-3 pb-2">

            <h6 class="mb-0 fw-semibold d-flex align-items-center text-dark">

                <i class="material-icons me-2 text-secondary">
                    analytics
                </i>

                Data Analisis Planning

            </h6>

        </div>



       <!-- BODY -->
<div class="card-body pt-3">

    <?php if(!empty($csvData)) : ?>

    <!-- ===================================================== -->
    <!-- TABLE -->
    <!-- ===================================================== -->
    <div class="table-responsive custom-scroll">

        <table class="table custom-table mb-0">

            <thead>

                <tr>

                    <th>No</th>

                    <?php foreach($headerCSV as $head) : ?>

                        <th><?= $head; ?></th>

                    <?php endforeach; ?>

                    <!-- ===================================================== -->
                    <!-- KOLOM ANALISIS -->
                    <!-- ===================================================== -->
                    <th>Analisis</th>

                </tr>

            </thead>

            <tbody id="csv-body">

                <?php foreach($csvData as $index => $row) : ?>

                <tr class="csv-row">

                    <!-- ===================================================== -->
                    <!-- NOMOR -->
                    <!-- ===================================================== -->
                    <td>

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



            <!-- ===== PAGINATION ===== -->
            <div id="pagination-area">

                <button id="prev-page">

                    &lsaquo;

                </button>

                <span id="page-info"></span>

                <button id="next-page">

                    &rsaquo;

                </button>

            </div>

            <?php else : ?>

                <div class="alert custom-alert">

                    Data CSV belum diimport dari halaman Project.

                </div>

            <?php endif; ?>

        </div>

    </div>



    <!-- ===== LAYOUT TERPISAH DARI TABLE ===== -->
    <div class="layout-section">

        <div class="layout-card">

            <!-- ===== GRID 2 KOLOM ===== -->
            <div class="layout-grid">

                <!-- ===== RANDOM FOREST ===== -->
                <div class="layout-box">

                    <?php

                    $rf = $_SESSION['rf_result'] ?? [];

                    /*
                    =====================================================
                    DEFAULT VALUE RANDOM FOREST
                    =====================================================
                    */

                    $rfAccuracy         = isset($rf['accuracy']) ? $rf['accuracy'] : 0;
                    $rfPrecision        = isset($rf['precision']) ? $rf['precision'] : 0;
                    $rfRecall           = isset($rf['recall']) ? $rf['recall'] : 0;
                    $rfF1score          = isset($rf['f1score']) ? $rf['f1score'] : 0;

                    $rfTrainingAccuracy = isset($rf['trainingAccuracy']) ? $rf['trainingAccuracy'] : 0;
                    $rfTestingAccuracy  = isset($rf['testingAccuracy']) ? $rf['testingAccuracy'] : 0;
                    $rfGapAccuracy      = isset($rf['gapAccuracy']) ? $rf['gapAccuracy'] : 0;

                    /*
                    =====================================================
                    AUTO STATUS RANDOM FOREST
                    =====================================================
                    */

                    if(
                        $rfTrainingAccuracy == 0 &&
                        $rfTestingAccuracy == 0
                    ){

                        $rfModelStatus = "Belum Ada";
                    }
                    else{

                        if($rfGapAccuracy <= 5){

                            $rfModelStatus = "Good Fit";
                        }
                        elseif($rfGapAccuracy <= 10){

                            $rfModelStatus = "Cukup Baik";
                        }
                        else{

                            $rfModelStatus = "Overfitting";
                        }

                    }

                    /*
                    =====================================================
                    BADGE STATUS RANDOM FOREST
                    =====================================================
                    */

                    if($rfModelStatus == "Good Fit")
                    {
                        $rfStatusBadge = "bg-success text-white";
                    }
                    elseif($rfModelStatus == "Cukup Baik")
                    {
                        $rfStatusBadge = "bg-warning text-dark";
                    }
                    elseif($rfModelStatus == "Overfitting")
                    {
                        $rfStatusBadge = "bg-danger text-white";
                    }
                    else
                    {
                        $rfStatusBadge = "bg-secondary text-white";
                    }

                    ?>

                    <div class="evaluation-card">

                        <!-- HEADER -->
                        <div class="evaluation-header">

                            <i class="material-icons me-2 text-primary">
                                verified
                            </i>

                            Evaluasi Model Random Forest

                        </div>

                        <!-- METRIC GRID -->
                        <div class="metric-grid">

                            <div class="metric-box">

                                <span>Accuracy</span>

                                <strong>

                                    <?= $rfAccuracy; ?>%

                                </strong>

                            </div>

                            <div class="metric-box">

                                <span>Precision</span>

                                <strong>

                                    <?= $rfPrecision; ?>%

                                </strong>

                            </div>

                            <div class="metric-box">

                                <span>Recall</span>

                                <strong>

                                    <?= $rfRecall; ?>%

                                </strong>

                            </div>

                            <div class="metric-box">

                                <span>F1-Score</span>

                                <strong>

                                    <?= $rfF1score; ?>%

                                </strong>

                            </div>

                        </div>

                        <!-- OVERFITTING -->
                        <div class="overfit-section">

                            <div class="overfit-title">

                                Overfitting Analysis

                            </div>

                            <div class="table-responsive">

                                <table class="table overfit-table mb-0">

                                    <thead>

                                        <tr>

                                            <th>Metric</th>

                                            <th>Hasil</th>

                                        </tr>

                                    </thead>

                                    <tbody>

                                        <tr>

                                            <td>Training Accuracy</td>

                                            <td>

                                                <?= $rfTrainingAccuracy; ?>%

                                            </td>

                                        </tr>

                                        <tr>

                                            <td>Testing Accuracy</td>

                                            <td>

                                                <?= $rfTestingAccuracy; ?>%

                                            </td>

                                        </tr>

                                        <tr>

                                            <td>Gap Accuracy</td>

                                            <td>

                                                <?= $rfGapAccuracy; ?>%

                                            </td>

                                        </tr>

                                        <tr>

                                            <td>Status</td>

                                            <td>

                                                <span class="badge <?= $rfStatusBadge; ?>">

                                                    <?= $rfModelStatus; ?>

                                                </span>

                                            </td>

                                        </tr>

                                    </tbody>

                                </table>

                            </div>

                        </div>

                    </div>

                </div>





                <!-- ===== DECISION TREE ===== -->
                <div class="layout-box">

                    <?php

                    $dt = $_SESSION['dt_result'] ?? [];

                    /*
                    =====================================================
                    DEFAULT VALUE DECISION TREE
                    =====================================================
                    */

                    $dtAccuracy         = isset($dt['accuracy']) ? $dt['accuracy'] : 0;
                    $dtPrecision        = isset($dt['precision']) ? $dt['precision'] : 0;
                    $dtRecall           = isset($dt['recall']) ? $dt['recall'] : 0;
                    $dtF1score          = isset($dt['f1score']) ? $dt['f1score'] : 0;

                    $dtTrainingAccuracy = isset($dt['trainingAccuracy']) ? $dt['trainingAccuracy'] : 0;
                    $dtTestingAccuracy  = isset($dt['testingAccuracy']) ? $dt['testingAccuracy'] : 0;
                    $dtGapAccuracy      = isset($dt['gapAccuracy']) ? $dt['gapAccuracy'] : 0;

                    /*
                    =====================================================
                    AUTO STATUS DECISION TREE
                    =====================================================
                    */

                    if(
                        $dtTrainingAccuracy == 0 &&
                        $dtTestingAccuracy == 0
                    ){

                        $dtModelStatus = "Belum Ada";
                    }
                    else{

                        if($dtGapAccuracy <= 5){

                            $dtModelStatus = "Good Fit";
                        }
                        elseif($dtGapAccuracy <= 10){

                            $dtModelStatus = "Cukup Baik";
                        }
                        else{

                            $dtModelStatus = "Overfitting";
                        }

                    }

                    /*
                    =====================================================
                    BADGE STATUS DECISION TREE
                    =====================================================
                    */

                    if($dtModelStatus == "Good Fit")
                    {
                        $dtStatusBadge = "bg-success text-white";
                    }
                    elseif($dtModelStatus == "Cukup Baik")
                    {
                        $dtStatusBadge = "bg-warning text-dark";
                    }
                    elseif($dtModelStatus == "Overfitting")
                    {
                        $dtStatusBadge = "bg-danger text-white";
                    }
                    else
                    {
                        $dtStatusBadge = "bg-secondary text-white";
                    }

                    ?>

                    <div class="evaluation-card">

                        <!-- HEADER -->
                        <div class="evaluation-header">

                            <i class="material-icons me-2 text-primary">
                                verified
                            </i>

                            Evaluasi Model Decision Tree

                        </div>

                        <!-- METRIC GRID -->
                        <div class="metric-grid">

                            <div class="metric-box">

                                <span>Accuracy</span>

                                <strong>

                                    <?= $dtAccuracy; ?>%

                                </strong>

                            </div>

                            <div class="metric-box">

                                <span>Precision</span>

                                <strong>

                                    <?= $dtPrecision; ?>%

                                </strong>

                            </div>

                            <div class="metric-box">

                                <span>Recall</span>

                                <strong>

                                    <?= $dtRecall; ?>%

                                </strong>

                            </div>

                            <div class="metric-box">

                                <span>F1-Score</span>

                                <strong>

                                    <?= $dtF1score; ?>%

                                </strong>

                            </div>

                        </div>

                        <!-- OVERFITTING -->
                        <div class="overfit-section">

                            <div class="overfit-title">

                                Overfitting Analysis

                            </div>

                            <div class="table-responsive">

                                <table class="table overfit-table mb-0">

                                    <thead>

                                        <tr>

                                            <th>Metric</th>

                                            <th>Hasil</th>

                                        </tr>

                                    </thead>

                                    <tbody>

                                        <tr>

                                            <td>Training Accuracy</td>

                                            <td>

                                                <?= $dtTrainingAccuracy; ?>%

                                            </td>

                                        </tr>

                                        <tr>

                                            <td>Testing Accuracy</td>

                                            <td>

                                                <?= $dtTestingAccuracy; ?>%

                                            </td>

                                        </tr>

                                        <tr>

                                            <td>Gap Accuracy</td>

                                            <td>

                                                <?= $dtGapAccuracy; ?>%

                                            </td>

                                        </tr>

                                        <tr>

                                            <td>Status</td>

                                            <td>

                                                <span class="badge <?= $dtStatusBadge; ?>">

                                                    <?= $dtModelStatus; ?>

                                                </span>

                                            </td>

                                        </tr>

                                    </tbody>

                                </table>

                            </div>

                        </div>

                    </div>

                </div>

            </div>





<!-- ===================================================== -->
<!-- ===== KESIMPULAN PERBANDINGAN MODEL ===== -->
<!-- ===================================================== -->

<?php

/*
=====================================================
CEK APAKAH DATA MODEL MASIH KOSONG
=====================================================
*/

$rfEmpty =
(
    $rfAccuracy == 0 &&
    $rfPrecision == 0 &&
    $rfRecall == 0 &&
    $rfF1score == 0
);

$dtEmpty =
(
    $dtAccuracy == 0 &&
    $dtPrecision == 0 &&
    $dtRecall == 0 &&
    $dtF1score == 0
);

/*
=====================================================
PENENTUAN MODEL TERBAIK (LOGIC BARU)
=====================================================
*/

if($rfEmpty && $dtEmpty)
{
    $bestModel      = "Belum Ada Model";
    $bestBadge      = "secondary";

    $bestConclusion =
        "Model Random Forest dan Decision Tree belum dijalankan. Silakan lakukan proses training model terlebih dahulu agar hasil evaluasi dapat ditampilkan.";

    $bestAccuracy   = "-";
    $bestPrecision  = "-";
    $bestRecall     = "-";
    $bestF1         = "-";

    $_SESSION['best_model']  = null;
    $_SESSION['best_result'] = [];
}
else
{
    /*
    =====================================================
    PRIORITAS 1 = ACCURACY
    =====================================================
    */

    if($rfAccuracy > $dtAccuracy)
    {
        $winner = "RF";
    }
    elseif($dtAccuracy > $rfAccuracy)
    {
        $winner = "DT";
    }
    else
    {
        /*
        =====================================================
        PRIORITAS 2 = F1 SCORE
        =====================================================
        */

        if($rfF1score > $dtF1score)
        {
            $winner = "RF";
        }
        elseif($dtF1score > $rfF1score)
        {
            $winner = "DT";
        }
        else
        {
            /*
            =====================================================
            PRIORITAS 3 = PRECISION + RECALL
            =====================================================
            */

            $rfSupport = $rfPrecision + $rfRecall;
            $dtSupport = $dtPrecision + $dtRecall;

            if($rfSupport > $dtSupport)
            {
                $winner = "RF";
            }
            elseif($dtSupport > $rfSupport)
            {
                $winner = "DT";
            }
            else
            {
                $winner = "SAMA";
            }
        }
    }



/*
=====================================================
RESET STATUS SIMPAN LAPORAN
=====================================================
*/

unset($_SESSION['laporan_sudah_disimpan']);

    /*
    =====================================================
    HASIL AKHIR
    =====================================================
    */

    if($winner == "RF")
    {
        $bestModel      = "Random Forest";
        $bestBadge      = "success";

        $bestConclusion =
            "Model Random Forest menjadi model terbaik berdasarkan hasil evaluasi model dan digunakan sebagai dasar analisis Prioritas Perbaikan.";

        $bestAccuracy   = $rfAccuracy;
        $bestPrecision  = $rfPrecision;
        $bestRecall     = $rfRecall;
        $bestF1         = $rfF1score;

        $_SESSION['best_model']  = 'Random Forest';
        $_SESSION['best_result'] = isset($_SESSION['rf_result']) ? $_SESSION['rf_result'] : [];
    }
    elseif($winner == "DT")
    {
        $bestModel      = "Decision Tree";
        $bestBadge      = "success";

        $bestConclusion =
            "Model Decision Tree menjadi model terbaik berdasarkan hasil evaluasi model dan digunakan sebagai dasar analisis Prioritas Perbaikan.";

        $bestAccuracy   = $dtAccuracy;
        $bestPrecision  = $dtPrecision;
        $bestRecall     = $dtRecall;
        $bestF1         = $dtF1score;

        $_SESSION['best_model']  = 'Decision Tree';
        $_SESSION['best_result'] = isset($_SESSION['dt_result']) ? $_SESSION['dt_result'] : [];
    }
    else
    {
        $bestModel      = "Kedua Model Sama Baik";
        $bestBadge      = "warning";

        $bestConclusion =
            "Random Forest dan Decision Tree memiliki performa evaluasi yang setara.";

        $bestAccuracy   = "-";
        $bestPrecision  = "-";
        $bestRecall     = "-";
        $bestF1         = "-";

        $_SESSION['best_model']  = null;
        $_SESSION['best_result'] = [];
    }
}

?>

            <!-- ===== SUMMARY CARD ===== -->
            <div class="summary-card">

                <!-- TITLE -->
                <div class="summary-header">

                    <div class="summary-icon">

                        <i class="material-icons">
                            insights
                        </i>

                    </div>

                    <div>

                        <div class="summary-title">

                            Kesimpulan Analisis Model

                        </div>

                        <div class="summary-subtitle">

                            Perbandingan performa Random Forest dan Decision Tree

                        </div>

                    </div>

                </div>



                <!-- BADGE -->
                <div class="summary-badge-area">

                    <span class="badge bg-<?= $bestBadge; ?> text-white">

                        Model Terbaik :
                        <?= $bestModel; ?>

                    </span>

                </div>



                <!-- GRID -->
                <div class="summary-grid">

                    <div class="summary-box">

                        <span>Accuracy</span>

                        <strong>

                            <?= $bestAccuracy; ?>

                            <?= $bestAccuracy !== "-" ? "%" : ""; ?>

                        </strong>

                    </div>

                    <div class="summary-box">

                        <span>Precision</span>

                        <strong>

                            <?= $bestPrecision; ?>

                            <?= $bestPrecision !== "-" ? "%" : ""; ?>

                        </strong>

                    </div>

                    <div class="summary-box">

                        <span>Recall</span>

                        <strong>

                            <?= $bestRecall; ?>

                            <?= $bestRecall !== "-" ? "%" : ""; ?>

                        </strong>

                    </div>

                    <div class="summary-box">

                        <span>F1-Score</span>

                        <strong>

                            <?= $bestF1; ?>

                            <?= $bestF1 !== "-" ? "%" : ""; ?>

                        </strong>

                    </div>

                </div>



                <!-- KESIMPULAN -->
                <div class="summary-conclusion">

                    <?= $bestConclusion; ?>

                </div>

            </div>

        </div>

    </div>

</div>



<!-- ===== STYLE ===== -->
<style>

body{
    background:#f5f7fb;
}

/* =========================
   CARD
========================= */
.custom-card{
    border:none;
    border-radius:18px;
    background:#ffffff;
    box-shadow:0 6px 18px rgba(0,0,0,0.06);
}

/* =========================
   ALERT
========================= */
.custom-alert{
    background:linear-gradient(90deg,#ffb347,#ff9800);
    color:#fff;
    border:none;
    border-radius:12px;
    padding:14px 18px;
    font-size:14px;
}

/* =========================
   TABLE AREA
========================= */
.custom-scroll{
    overflow-x:auto;
    border-radius:14px;
    scrollbar-width:thin;
}

.custom-scroll::-webkit-scrollbar{
    height:7px;
}

.custom-scroll::-webkit-scrollbar-thumb{
    background:#cfd6df;
    border-radius:10px;
}

/* =========================
   TABLE
========================= */
.custom-table{
    width:100%;
    min-width:1200px;
    border-collapse:separate;
    border-spacing:0;
}

.custom-table thead{
    background:#f4f6fb;
}

.custom-table th{
    padding:14px;
    font-size:11px;
    font-weight:700;
    color:#5a6a85;
    text-transform:uppercase;
    border-bottom:1px solid #e9ecef;
    white-space:nowrap;
}

.custom-table td{
    padding:15px;
    font-size:13px;
    color:#344767;
    border-bottom:1px solid #f1f1f1;
    white-space:nowrap;
    vertical-align:middle;
}

.custom-table tbody tr:nth-child(even){
    background:#fafbff;
}

.custom-table tbody tr:hover{
    background:#eef2ff;
    transition:0.2s ease;
}

.badge{
    padding:6px 12px;
    border-radius:20px;
    font-size:11px;
    font-weight:600;
}

/* =========================
   LAYOUT
========================= */
.layout-section{
    margin-top:28px;
}

.layout-card{
    background:#ffffff;
    border-radius:20px;
    padding:30px;
    border:1px solid #e9edf5;
    box-shadow:0 6px 18px rgba(0,0,0,0.05);
}

.layout-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:20px;
}

.layout-box{
    width:100%;
}

/* =========================
   PAGINATION
========================= */
#pagination-area{
    display:flex;
    justify-content:center;
    align-items:center;
    gap:12px;
    margin-top:25px;
    flex-wrap:wrap;
}

#pagination-area button{
    border:none;
    width:36px;
    height:36px;
    border-radius:10px;
    background:#f1f3f9;
    color:#344767;
    font-weight:bold;
    transition:0.2s ease;
    box-shadow:0 2px 6px rgba(0,0,0,0.06);
    cursor:pointer;
}

#pagination-area button:hover{
    background:#344767;
    color:#ffffff;
    transform:translateY(-1px);
}

#page-info{
    font-size:13px;
    color:#6c757d;
}

/* =========================
   RESPONSIVE
========================= */
@media(max-width:992px){

    .layout-grid{
        grid-template-columns:1fr;
    }

}

@media(max-width:768px){

    .layout-card{
        padding:20px;
    }

}

/* =========================
   EVALUATION CARD
========================= */
.evaluation-card{
    background:#ffffff;
    border:1px solid #e9edf5;
    border-radius:18px;
    padding:22px;
    box-shadow:0 6px 18px rgba(0,0,0,0.05);
}

.evaluation-header{
    display:flex;
    align-items:center;
    font-size:16px;
    font-weight:700;
    color:#344767;
    margin-bottom:20px;
    gap:8px;
}

.metric-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:14px;
    margin-bottom:24px;
}

.metric-box{
    background:#f7f9fc;
    border:1px solid #edf1f7;
    border-radius:14px;
    padding:16px;
    transition:0.2s ease;
}

.metric-box:hover{
    background:#f2f6ff;
    transform:translateY(-2px);
}

.metric-box span{
    display:block;
    font-size:12px;
    color:#7b809a;
    margin-bottom:6px;
}

.metric-box strong{
    font-size:18px;
    color:#344767;
    font-weight:700;
}

.overfit-section{
    margin-top:10px;
}

.overfit-title{
    font-size:15px;
    font-weight:700;
    color:#344767;
    margin-bottom:14px;
}

.overfit-table{
    width:100%;
}

.overfit-table th{
    font-size:11px;
    text-transform:uppercase;
    color:#7b809a;
    background:#f7f9fc;
    border-bottom:1px solid #edf1f7;
    padding:12px;
}

.overfit-table td{
    font-size:13px;
    color:#344767;
    padding:12px;
    border-bottom:1px solid #f1f3f5;
}

/* =========================
   SUMMARY MODEL
========================= */
.summary-card{
    margin-top:30px;
    background:linear-gradient(135deg,#ffffff,#f7faff);
    border:1px solid #e7edf7;
    border-radius:22px;
    padding:28px;
    box-shadow:0 8px 22px rgba(0,0,0,0.06);
}

.summary-header{
    display:flex;
    align-items:center;
    gap:14px;
    margin-bottom:22px;
}

.summary-icon{
    width:55px;
    height:55px;
    border-radius:16px;
    background:#eef3ff;
    display:flex;
    align-items:center;
    justify-content:center;
}

.summary-icon i{
    font-size:28px;
    color:#3b82f6;
}

.summary-title{
    font-size:20px;
    font-weight:700;
    color:#344767;
}

.summary-subtitle{
    font-size:13px;
    color:#7b809a;
    margin-top:3px;
}

.summary-badge-area{
    margin-bottom:22px;
}

.summary-grid{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:16px;
    margin-bottom:22px;
}

.summary-box{
    background:#ffffff;
    border:1px solid #edf1f7;
    border-radius:16px;
    padding:18px;
    text-align:center;
}

.summary-box span{
    display:block;
    font-size:12px;
    color:#7b809a;
    margin-bottom:8px;
}

.summary-box strong{
    font-size:20px;
    color:#344767;
    font-weight:700;
}

.summary-conclusion{
    background:#f7f9fc;
    border-left:5px solid #3b82f6;
    padding:18px;
    border-radius:14px;
    font-size:14px;
    line-height:1.8;
    color:#4b5563;
}

@media(max-width:768px){

    .metric-grid{
        grid-template-columns:1fr;
    }

    .summary-grid{
        grid-template-columns:1fr 1fr;
    }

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
    padding:10px 8px;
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
    margin-bottom:6px;
}

.rf-status.success{
    background:#ebfff3;
    color:#198754;
}

.rf-status.primary{
    background:#eef2ff;
    color:#0d6efd;
}

.rf-status.warning{
    background:#fff7e6;
    color:#ff9800;
}

.rf-status.danger{
    background:#ffeaea;
    color:#dc3545;
}

/* ===================================================== */
/* ANALISIS TEXT */
/* ===================================================== */

.analysis-box small{
    font-size:12px;
    color:#7b809a;
    line-height:1.4;
    white-space:nowrap;
}

/* ===================================================== */
/* TABLE */
/* ===================================================== */

.custom-table td{
    padding:15px;
    font-size:14px;
    font-weight:400;
    color:#344767;
    border-bottom:1px solid #f1f1f1;
    vertical-align:middle;
}

/* ===================================================== */
/* MOBILE */
/* ===================================================== */

@media(max-width:768px){

    .analysis-box{
        min-width:120px;
        padding:8px 4px;
    }

    .rf-status{
        font-size:11px;
        padding:7px 14px;
    }

    .analysis-box small{
        font-size:11px;
    }

}

</style>



<!-- ===== SCRIPT ===== -->
<script>

document.addEventListener("DOMContentLoaded", function(){

    const rows = document.querySelectorAll(".csv-row");

    if(rows.length <= 0)
    {
        return;
    }

    const rowsPerPage = 10;

    let currentPage = 1;

    const totalPages = Math.ceil(rows.length / rowsPerPage);

    const pageInfo = document.getElementById("page-info");

    function showPage(page)
    {
        const start = (page - 1) * rowsPerPage;

        const end = start + rowsPerPage;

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

        if(currentPage < totalPages)
        {
            currentPage++;

            showPage(currentPage);
        }

    };

    document.getElementById("prev-page").onclick = function(){

        if(currentPage > 1)
        {
            currentPage--;

            showPage(currentPage);
        }

    };

    showPage(1);

});

</script>