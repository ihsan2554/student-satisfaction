<!-- ===================== NAVBAR ======================== -->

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

                            Pioritas Perbaikan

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
            Memproses Pioritas Perbaikan...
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

<!-- ===================================================== -->
<!-- ===================== CONTENT ======================= -->
<!-- ===================================================== -->

<div class="container-fluid py-4">

<?php

/*
=====================================================
SESSION
=====================================================
*/

if(session_status() == PHP_SESSION_NONE)
{
    session_start();
}


/*
=====================================================
AUTO RESET JIKA DATA CSV KOSONG
=====================================================
*/

if(empty($csvData))
{

    unset($_SESSION['planning_result']);

    unset($_SESSION['best_model']);

    unset($_SESSION['dt_result']);

    unset($_SESSION['rf_result']);

}


/*
=====================================================
STATUS ANALISIS
=====================================================
*/

$analisisDijalankan = false;


/*
=====================================================
CEK MODEL SUDAH DIANALISIS
=====================================================
*/

$modelSiap =
(
    isset($_SESSION['rf_result'])
    &&
    isset($_SESSION['dt_result'])
);


/*
=====================================================
RESET MANUAL ANALISIS
=====================================================
*/

if(isset($_POST['reset_analisis']))
{

    $analisisDijalankan = false;

    unset($_SESSION['planning_result']);

    $analisisFasilitas = [];

    $totalKetidakpuasan = 0;

    $totalFasilitas = 0;

    $avgKetidakpuasan = 0;

}


/*
=====================================================
JALANKAN ANALISIS
=====================================================
*/
if(
    isset($_POST['jalankan_analisis'])
    &&
    $modelSiap
)
{


    $analisisDijalankan = true;

    /*
    =================================================
    CEK AKURASI MODEL
    =================================================
    */

    $rfAccuracy = 0;

    if(isset($_SESSION['rf_result']['accuracy']))
    {

        $rfAccuracy =
            (float)$_SESSION['rf_result']['accuracy'];

    }

    $dtAccuracy = 0;

    if(isset($_SESSION['dt_result']['accuracy']))
    {

        $dtAccuracy =
            (float)$_SESSION['dt_result']['accuracy'];

    }


    /*
    =================================================
    PILIH MODEL TERBAIK
    =================================================
    */

    if($rfAccuracy >= $dtAccuracy)
    {

        $_SESSION['best_model'] =
            'Random Forest';

    }
    else
    {

        $_SESSION['best_model'] =
            'Decision Tree';

    }

}


/*
=====================================================
AUTO DETEKSI ANALISIS
=====================================================
*/

if(
    !empty($csvData)
    &&
    isset($_SESSION['planning_result'])
)
{

    $analisisDijalankan = true;

}


/*
=====================================================
LOAD SESSION
=====================================================
*/

if(
    !empty($csvData)
    &&
    isset($_SESSION['planning_result'])
)
{

    $analisisDijalankan =
        $_SESSION['planning_result']['analisisDijalankan']
        ?? false;

}


/*
=====================================================
BEST MODEL
=====================================================
*/

$bestModel =
    isset($_SESSION['best_model'])
    ? $_SESSION['best_model']
    : 'Belum Ada Model';


/*
=====================================================
AMBIL SESSION MODEL
=====================================================
*/

$modelSession = [];


/*
=====================================================
DECISION TREE
=====================================================
*/

if(strtolower($bestModel) == 'decision tree')
{

    $modelSession =
        $_SESSION['dt_result']
        ?? [];

}


/*
=====================================================
RANDOM FOREST
=====================================================
*/

elseif(strtolower($bestModel) == 'random forest')
{

    $modelSession =
        $_SESSION['rf_result']
        ?? [];

}


/*
=====================================================
HASIL PREDIKSI
=====================================================
*/

$hasilPrediksi =
    $modelSession['hasilPrediksi']
    ?? [];


/*
=====================================================
FEATURE IMPORTANCE
=====================================================
*/

$featureImportance =
    $modelSession['featureImportance']
    ?? [];


/*
=====================================================
LOAD SESSION ANALISIS
=====================================================
*/

$analisisFasilitas =
    $_SESSION['planning_result']['analisisFasilitas']
    ?? [];

$totalKetidakpuasan =
    $_SESSION['planning_result']['totalKetidakpuasan']
    ?? 0;

$totalFasilitas =
    $_SESSION['planning_result']['totalFasilitas']
    ?? 0;

$avgKetidakpuasan =
    $_SESSION['planning_result']['avgKetidakpuasan']
    ?? 0;


/*
=====================================================
ANALISIS PRIORITAS PERBAIKAN
=====================================================
*/

if(
    !empty($csvData)
    &&
    !empty($headerCSV)
    &&
    $analisisDijalankan
)
{

    /*
    =================================================
    RESET
    =================================================
    */

    $analisisFasilitas = [];

    $totalKetidakpuasan = 0;

    $totalFasilitas = 0;


    /*
    =================================================
    TOTAL KOLOM CSV
    =================================================
    */

    $totalKolom =
        count($headerCSV);


    /*
    =================================================
    TARGET / LABEL
    =================================================
    */

    $indexTarget =
        $totalKolom - 1;


    /*
    =================================================
    LOOP HEADER CSV
    =================================================
    */

    foreach($headerCSV as $index => $namaFitur)
    {

        /*
        =================================================
        SKIP TARGET / LABEL
        =================================================
        */

        if($index == $indexTarget)
        {
            continue;
        }


        /*
        =================================================
        SKIP KOLOM KOSONG
        =================================================
        */

        if(trim($namaFitur) == '')
        {
            continue;
        }


        /*
        =================================================
        VARIABLE
        =================================================
        */

        $totalNilai = 0;

        $jumlahData = 0;


        /*
        =================================================
        HITUNG RATA RATA ASLI CSV
        =================================================
        */

        foreach($csvData as $row)
        {

            if(
                isset($row[$index])
                &&
                is_numeric($row[$index])
            )
            {

                $nilai =
                    (float)$row[$index];

                /*
                =========================================
                VALIDASI SKALA LIKERT
                =========================================
                */

                if(
                    $nilai >= 1
                    &&
                    $nilai <= 5
                )
                {

                    $totalNilai += $nilai;

                    $jumlahData++;

                }

            }

        }


        /*
        =================================================
        SKIP JIKA BUKAN DATA ANGKA
        =================================================
        */

        if($jumlahData <= 0)
        {
            continue;
        }


        /*
        =================================================
        RATA RATA ASLI
        =================================================
        */

        $rataRata =
            $totalNilai / $jumlahData;

        $rataRata =
            round($rataRata, 2);


        /*
        =================================================
        HITUNG TINGKAT KETIDAKPUASAN
        =================================================

        1 = Sangat Tidak Puas
        5 = Sangat Puas

        Semakin kecil rata-rata:
        semakin tinggi tingkat ketidakpuasan
        =================================================
        */

        $tingkatKetidakpuasan =
            ((5 - $rataRata) / 4) * 100;


        /*
        =================================================
        BATAS NILAI
        =================================================
        */

        if($tingkatKetidakpuasan < 0)
        {
            $tingkatKetidakpuasan = 0;
        }

        if($tingkatKetidakpuasan > 100)
        {
            $tingkatKetidakpuasan = 100;
        }


        /*
        =================================================
        FORMAT
        =================================================
        */

        $tingkatKetidakpuasan =
            round($tingkatKetidakpuasan, 2);


        /*
        =================================================
        AMBIL FEATURE IMPORTANCE
        =================================================
        */

        $importanceValue = 0;

        foreach($featureImportance as $importance)
        {

            if(
                strtolower(trim($importance['nama']))
                ==
                strtolower(trim($namaFitur))
            )
            {

                $importanceValue =
                    (float)$importance['nilai'];

                break;

            }

        }


        /*
        =================================================
        PRIORITY SCORE
        =================================================
        */

        $priorityScore =
            (
                ($tingkatKetidakpuasan * 0.7)
                +
                ($importanceValue * 0.3)
            );

        $priorityScore =
            round($priorityScore, 2);


/*
=================================================
STATUS KEPUASAN
=================================================
*/

if($rataRata <= 1.8)
{

    $kategori =
        "Sangat Tidak Puas";

    $badge =
        "danger";

}
elseif($rataRata <= 2.6)
{

    $kategori =
        "Tidak Puas";

    $badge =
        "danger";

}
elseif($rataRata <= 3.4)
{

    $kategori =
        "Cukup Puas";

    $badge =
        "warning";

}
elseif($rataRata <= 4.2)
{

    $kategori =
        "Puas";

    $badge =
        "primary";

}
else
{

    $kategori =
        "Sangat Puas";

    $badge =
        "success";

}


/*
=================================================
PRIORITAS PERBAIKAN
=================================================
*/

if($rataRata <= 1.8)
{

    $prioritas =
        "Sangat Tinggi";

    $priorityClass =
        "priority-danger";

}
elseif($rataRata <= 2.6)
{

    $prioritas =
        "Tinggi";

    $priorityClass =
        "priority-warning";

}
elseif($rataRata <= 3.4)
{

    $prioritas =
        "Sedang";

    $priorityClass =
        "priority-primary";

}
else
{

    $prioritas =
        "Rendah";

    $priorityClass =
        "priority-success";

}


/*
=================================================
REKOMENDASI
=================================================
*/

if($rataRata <= 1.8)
{

    $rekomendasi =
        "Fasilitas memiliki tingkat prioritas sangat tinggi dan perlu ditingkatkan segera secara menyeluruh.";

}
elseif($rataRata <= 2.6)
{

    $rekomendasi =
        "Fasilitas perlu evaluasi berkala dan peningkatan kualitas pelayanan pengguna.";

}
elseif($rataRata <= 3.4)
{

    $rekomendasi =
        "Fasilitas perlu monitoring rutin untuk menjaga kualitas layanan secara optimal.";

}
else
{

    $rekomendasi =
        "Fasilitas sudah cukup baik dan perlu dipertahankan kualitas pelayanannya.";

}

        /*
        =================================================
        SIMPAN ANALISIS
        =================================================
        */

        $analisisFasilitas[] = [

            'fasilitas'                 => $namaFitur,

            'rata'                      => $rataRata,

            'kategori'                  => $kategori,

            'badge'                     => $badge,

            'tingkatKetidakpuasan'      => $tingkatKetidakpuasan,

            'importance'                => $importanceValue,

            'priorityScore'             => $priorityScore,

            'prioritas'                 => $prioritas,

            'class'                     => $priorityClass,

            'rekomendasi'               => $rekomendasi,

            'model'                     => $bestModel

        ];


        /*
        =================================================
        SUMMARY
        =================================================
        */

        $totalKetidakpuasan +=
            $tingkatKetidakpuasan;

        $totalFasilitas++;

    }


/*
=================================================
SORTING PRIORITAS
=================================================
*/

usort($analisisFasilitas, function($a, $b){

    return $b['priorityScore']
        <=> $a['priorityScore'];

});


/*
=================================================
RINGKASAN PRIORITAS DASHBOARD
=================================================

Digunakan hanya untuk menampilkan informasi
pada dashboard.

Tidak mempengaruhi proses analisis,
Random Forest, Decision Tree,
Feature Importance maupun Priority Score.

=================================================
*/

$prioritasUtama = [];

$fasilitasTerbaik = [];

$totalPrioritasTinggi = 0;


/*
=================================================
CEK DATA HASIL ANALISIS
=================================================
*/

if(!empty($analisisFasilitas))
{

    /*
    =============================================
    RANKING 1
    =============================================
    */

    $prioritasUtama =
        $analisisFasilitas[0];


    /*
    =============================================
    FASILITAS TERBAIK
    (RANKING TERAKHIR)
    =============================================
    */

    $fasilitasTerbaik =
        $analisisFasilitas[
            count($analisisFasilitas) - 1
        ];


    /*
    =============================================
    HITUNG JUMLAH PRIORITAS TINGGI
    =============================================
    */

    foreach($analisisFasilitas as $item)
    {

        if(
            $item['prioritas'] == 'Sangat Tinggi'
            ||
            $item['prioritas'] == 'Tinggi'
        )
        {

            $totalPrioritasTinggi++;

        }

    }

}


    /*
    =================================================
    SUMMARY FINAL
    =================================================
    */

    $avgKetidakpuasan =
        $totalFasilitas > 0
        ? $totalKetidakpuasan / $totalFasilitas
        : 0;


    $avgKetidakpuasan =
        round($avgKetidakpuasan, 2);



/*
=====================================================
RESET STATUS SIMPAN LAPORAN
=====================================================
*/

unset($_SESSION['laporan_sudah_disimpan']);

    /*
    =================================================
    SIMPAN SESSION
    =================================================
    */

    $_SESSION['planning_result'] = [

        'analisisDijalankan' =>
            $analisisDijalankan,

        'analisisFasilitas' =>
            $analisisFasilitas,

        'totalKetidakpuasan' =>
            $totalKetidakpuasan,

        'totalFasilitas' =>
            $totalFasilitas,

        'avgKetidakpuasan' =>
            $avgKetidakpuasan,

        'bestModel' =>
            $bestModel

    ];

}


/*
=====================================================
SUMMARY FINAL
=====================================================
*/

$avgKetidakpuasan =
    $totalFasilitas > 0
    ? round(
        $totalKetidakpuasan
        / $totalFasilitas,
        2
    )
    : 0;

?>

<!-- ===================================================== -->
<!-- ===================== TABLE CARD ==================== -->
<!-- ===================================================== -->

<div class="card shadow-sm border-0 custom-card">

    <div class="card-header bg-white border-0 pt-3 pb-2">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

            <h6 class="mb-0 fw-semibold d-flex align-items-center text-dark">

                <i class="material-icons me-2 text-secondary">
                    analytics
                </i>

                Data Analisis Planning

            </h6>

            <!-- ===================================================== -->
            <!-- MODEL TERBAIK -->
            <!-- ===================================================== -->

            <div class="best-model-badge">

                <i class="material-icons">
                    psychology
                </i>

                Model Terbaik :
                <strong>

                    <?= isset($bestModel) ? $bestModel : '-'; ?>

                </strong>

            </div>

        </div>

    </div>

    <div class="card-body pt-3">

        <?php if(!empty($csvData)) : ?>

        <!-- ===================================================== -->
        <!-- TABLE CSV -->
        <!-- ===================================================== -->

        <div class="table-responsive custom-scroll">

            <table class="table custom-table mb-0">

                <thead>

                    <tr>

                        <th>No</th>

                        <?php foreach($headerCSV as $head) : ?>

                            <th><?= $head; ?></th>

                        <?php endforeach; ?>

                        <th>Analisis</th>

                    </tr>

                </thead>

                <tbody id="csv-body">

                    <?php foreach($csvData as $index => $row) : ?>

                    <tr class="csv-row">

                        <td>

                            <?= $index + 1; ?>

                        </td>

<?php foreach($row as $value) : ?>

    <td class="<?= (is_numeric($value) && $value >= 1 && $value <= 5) ? 'text-center' : ''; ?>">

        <?= $value; ?>

    </td>

<?php endforeach; ?>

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
                &lsaquo;
            </button>

            <span id="page-info"></span>

            <button id="next-page">
                &rsaquo;
            </button>

        </div>

        <?php else : ?>

            <div class="empty-import">

                <i class="material-icons">
                    upload_file
                </i>

                <h5>

                    Data CSV Belum Diimport

                </h5>

                <p>

                    Silahkan import data dari halaman project untuk memulai analisis.

                </p>

            </div>

        <?php endif; ?>

    </div>

</div>



<!-- ===================================================== -->
<!-- =========== HALAMAN PRIORITAS PERBAIKAN ============= -->
<!-- ===================================================== -->

<div class="layout-section">

    <div class="layout-card">

        <!-- ===================================================== -->
        <!-- HEADER -->
        <!-- ===================================================== -->

        <div class="dashboard-header">

            <div>

                <div class="priority-main-title">

                    <i class="material-icons">
                        insights
                    </i>

                    Halaman Prioritas Perbaikan

                </div>

                <div class="priority-subtitle">

                    Analisis prioritas peningkatan layanan berdasarkan model machine learning terbaik.

                </div>

            </div>

            <div class="dashboard-badge">

                <i class="material-icons">
                    psychology
                </i>

                <?= isset($bestModel) ? $bestModel : '-'; ?>

            </div>

        </div>


 <!-- ===================================================== -->
<!-- SUMMARY CARD -->
<!-- ===================================================== -->

<div class="summary-grid">

    <!-- ===================================================== -->
    <!-- TOTAL FASILITAS -->
    <!-- ===================================================== -->

    <div class="summary-card">

        <div class="summary-icon bg-primary-soft">

            <i class="material-icons">
                dataset
            </i>

        </div>

        <div>

            <div class="summary-label">

                Total Fasilitas

            </div>

            <div class="summary-value">

                <?= isset($totalFasilitas) ? $totalFasilitas : 0; ?>

            </div>

        </div>

    </div>



    <!-- ===================================================== -->
    <!-- RATA KETIDAKPUASAN -->
    <!-- ===================================================== -->

    <div class="summary-card">

        <div class="summary-icon bg-danger-soft">

            <i class="material-icons">
                sentiment_dissatisfied
            </i>

        </div>

        <div>

            <div class="summary-label">

                Rata Ketidakpuasan

            </div>

            <div class="summary-value text-danger">

                <?= $avgKetidakpuasan; ?>%

            </div>

        </div>

    </div>



    <!-- ===================================================== -->
    <!-- MODEL TERBAIK -->
    <!-- ===================================================== -->

    <div class="summary-card">

        <div class="summary-icon bg-warning-soft">

            <i class="material-icons">
                smart_toy
            </i>

        </div>

        <div>

            <div class="summary-label">

                Model Terbaik

            </div>

            <div class="summary-value text-warning">

                <?= isset($bestModel) ? $bestModel : '-'; ?>

            </div>

        </div>

    </div>

</div>



<!-- ===================================================== -->
<!-- INFORMASI PRIORITAS -->
<!-- ===================================================== -->

<div class="row mt-4">

    <!-- ===================================================== -->
    <!-- PRIORITAS PERBAIKAN UTAMA -->
    <!-- ===================================================== -->

    <div class="col-lg-6 mb-4">

        <div class="card border-0 shadow-sm h-100">

            <div class="card-body">

                <div class="d-flex align-items-center">

                    <div class="summary-icon bg-warning-soft me-3">

                        <i class="material-icons">
                            priority_high
                        </i>

                    </div>

                    <div class="flex-grow-1">

                        <div class="summary-label">

                            Prioritas Perbaikan Utama

                        </div>

                        <h4 class="mb-2 fw-bold" style="color:#d97706;">

                            <?= !empty($prioritasUtama)
                                ? $prioritasUtama['fasilitas']
                                : '-'; ?>

                        </h4>

                        <span class="badge rounded-pill bg-warning text-white px-3 py-2">

                            Ranking #1

                        </span>

                        <?php if(!empty($prioritasUtama)) : ?>

                        <span class="badge rounded-pill bg-light text-secondary border px-3 py-2 ms-2">

                            Score :
                            <?= number_format($prioritasUtama['priorityScore'],2); ?>

                        </span>

                        <?php endif; ?>

                    </div>

                </div>

            </div>

        </div>

    </div>



    <!-- ===================================================== -->
    <!-- FASILITAS TERBAIK -->
    <!-- ===================================================== -->

    <div class="col-lg-6 mb-4">

        <div class="card border-0 shadow-sm h-100">

            <div class="card-body">

                <div class="d-flex align-items-center">

                    <div class="summary-icon bg-success-soft me-3">

                        <i class="material-icons">
                            verified
                        </i>

                    </div>

                    <div class="flex-grow-1">

                        <div class="summary-label">

                            Fasilitas Terbaik

                        </div>

                        <h4 class="mb-2 fw-bold text-success">

                            <?= !empty($fasilitasTerbaik)
                                ? $fasilitasTerbaik['fasilitas']
                                : '-'; ?>

                        </h4>

                        <span class="badge rounded-pill bg-success text-white px-3 py-2">

                            Dipertahankan

                        </span>

                        <?php if(!empty($fasilitasTerbaik)) : ?>

                        <span class="badge rounded-pill bg-light text-secondary border px-3 py-2 ms-2">

                            Score :
                            <?= number_format($fasilitasTerbaik['priorityScore'],2); ?>

                        </span>

                        <?php endif; ?>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>


        <!-- ===================================================== -->
        <!-- BUTTON ACTION -->
        <!-- ===================================================== -->

        <form method="POST" class="button-group">

           <button type="submit"
        name="jalankan_analisis"
        class="run-button"
        <?= !$modelSiap ? 'disabled' : ''; ?>>

                <i class="material-icons">
                    play_arrow
                </i>

                Jalankan Analisis

            </button>

            <button type="submit"
                    name="reset_analisis"
                    class="reset-button">

                <i class="material-icons">
                    restart_alt
                </i>

                Reset Analisis

            </button>

        </form>



        <!-- ===================================================== -->
        <!-- LAYOUT DALAM -->
        <!-- ===================================================== -->

        <div class="inside-layout-grid">

            <!-- ===================================================== -->
            <!-- HASIL ANALISIS KEPUASAN -->
            <!-- ===================================================== -->

            <div class="inside-layout-card">

                <div class="inside-title">

                    <i class="material-icons">
                        analytics
                    </i>

                   Interpretasi Tingkat Kepuasan per Atribut

                </div>

                <?php if($analisisDijalankan && !empty($analisisFasilitas)) : ?>

                    <table class="table mini-table">

                        <thead>

                            <tr>

                                <th>Fasilitas</th>
                                <th>Rata-Rata</th>
                                <th>Status</th>

                            </tr>

                        </thead>

                        <tbody>

                            <?php foreach(array_slice($analisisFasilitas,0,5) as $item) : ?>

                            <tr>

                                <td>

                                    <?= isset($item['fasilitas']) ? $item['fasilitas'] : '-'; ?>

                                </td>

                                <td>

                                    <?= isset($item['rata']) ? round($item['rata'],2) : 0; ?>

                                </td>

                                <td>

                                    <span class="priority-badge <?= isset($item['class']) ? $item['class'] : 'priority-primary'; ?>">

                                        <?= isset($item['prioritas']) ? $item['prioritas'] : '-'; ?>

                                    </span>

                                </td>

                            </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                <?php else : ?>

                    <div class="empty-layout">

                        <i class="material-icons">
                            auto_graph
                        </i>

                        <p>

                            Jalankan analisis untuk melihat hasil analisis kepuasan.

                        </p>

                    </div>

                <?php endif; ?>

            </div>



            <!-- ===================================================== -->
            <!-- TINGKAT KETIDAKPUASAN -->
            <!-- ===================================================== -->

            <div class="inside-layout-card">

                <div class="inside-title">

                    <i class="material-icons">
                        bar_chart
                    </i>

                    Tingkat Ketidakpuasan

                </div>

                <?php if($analisisDijalankan && !empty($analisisFasilitas)) : ?>

                    <?php foreach(array_slice($analisisFasilitas,0,5) as $item) : ?>

                    <div class="feature-item">

                        <div class="feature-top">

                            <span>

                                <?= isset($item['fasilitas']) ? $item['fasilitas'] : '-'; ?>

                            </span>

                            <span>

                                <?= isset($item['tingkatKetidakpuasan']) ? round($item['tingkatKetidakpuasan']) : 0; ?>%

                            </span>

                        </div>

                        <div class="feature-bar">

                            <div class="feature-fill"
                                 style="width:<?= isset($item['tingkatKetidakpuasan']) ? round($item['tingkatKetidakpuasan']) : 0; ?>%">

                            </div>

                        </div>

                    </div>

                    <?php endforeach; ?>

                <?php else : ?>

                    <div class="empty-layout">

                        <i class="material-icons">
                            leaderboard
                        </i>

                        <p>

                            Jalankan analisis untuk melihat tingkat ketidakpuasan.

                        </p>

                    </div>

                <?php endif; ?>

            </div>

        </div>



        <!-- ===================================================== -->
<!-- TABLE PRIORITAS -->
<!-- ===================================================== -->

<?php if($analisisDijalankan && !empty($analisisFasilitas)) : ?>

<div class="table-responsive priority-scroll mt-4">

    <table class="table priority-main-table">

        <thead>

            <tr>

                <th>Ranking</th>
                <th>Fasilitas</th>
                <th>Rata-Rata</th>
                <th>Tingkat Ketidakpuasan</th>

                <!-- ============================================= -->
                <!-- FEATURE IMPORTANCE -->
                <!-- ============================================= -->

                <th>Feature Importance</th>

                <!-- ============================================= -->
                <!-- PRIORITY SCORE -->
                <!-- ============================================= -->

                <th>Priority Score</th>

                <th>Model</th>
                <th>Prioritas</th>
                <th>Rekomendasi Otomatis</th>

            </tr>

        </thead>

        <tbody>

            <?php foreach($analisisFasilitas as $i => $item) : ?>

            <tr>

                <!-- ============================================= -->
                <!-- RANKING -->
                <!-- ============================================= -->

                <td>

                    <div class="ranking-badge">

                        #<?= $i + 1; ?>

                    </div>

                </td>


                <!-- ============================================= -->
                <!-- FASILITAS -->
                <!-- ============================================= -->

                <td class="facility-name">

                    <?= isset($item['fasilitas']) ? $item['fasilitas'] : '-'; ?>

                </td>


                <!-- ============================================= -->
                <!-- RATA RATA -->
                <!-- ============================================= -->

                <td>

                    <?= isset($item['rata']) ? round($item['rata'],2) : 0; ?>

                </td>


                <!-- ============================================= -->
                <!-- KETIDAKPUASAN -->
                <!-- ============================================= -->

                <td>

                    <div class="progress-flex">

                        <div class="progress-line">

                            <div class="progress-fill danger-fill"
                                 style="width:<?= isset($item['tingkatKetidakpuasan']) ? round($item['tingkatKetidakpuasan']) : 0; ?>%">

                            </div>

                        </div>

                        <span>

                            <?= isset($item['tingkatKetidakpuasan']) ? round($item['tingkatKetidakpuasan']) : 0; ?>%

                        </span>

                    </div>

                </td>


                <!-- ============================================= -->
                <!-- FEATURE IMPORTANCE -->
                <!-- ============================================= -->

                <td>

                    <div class="progress-flex">

                        <div class="progress-line">

                            <div class="progress-fill primary-fill"
                                 style="width:<?= isset($item['importance']) ? round($item['importance']) : 0; ?>%">

                            </div>

                        </div>

                        <span>

                            <?= isset($item['importance']) ? round($item['importance'],2) : 0; ?>%

                        </span>

                    </div>

                </td>


                <!-- ============================================= -->
                <!-- PRIORITY SCORE -->
                <!-- ============================================= -->

                <td>

                    <span class="priority-badge priority-warning">

                        <?= isset($item['priorityScore']) ? round($item['priorityScore'],2) : 0; ?>

                    </span>

                </td>


                <!-- ============================================= -->
                <!-- MODEL -->
                <!-- ============================================= -->

                <td>

                    <span class="priority-badge priority-primary">

                        <?= isset($item['model']) ? $item['model'] : $bestModel; ?>

                    </span>

                </td>


                <!-- ============================================= -->
                <!-- PRIORITAS -->
                <!-- ============================================= -->

                <td>

                    <span class="priority-badge <?= isset($item['class']) ? $item['class'] : 'priority-primary'; ?>">

                        <?= isset($item['prioritas']) ? $item['prioritas'] : '-'; ?>

                    </span>

                </td>


                <!-- ============================================= -->
                <!-- REKOMENDASI -->
                <!-- ============================================= -->

                <td class="recommendation-text">

                    <?= isset($item['rekomendasi']) ? $item['rekomendasi'] : '-'; ?>

                </td>

            </tr>

            <?php endforeach; ?>

        </tbody>

    </table>

</div>

<?php else : ?>

<div class="empty-big-layout">

    <i class="material-icons">
        psychology_alt
    </i>

    <h5>

        Analisis Belum Dijalankan

    </h5>

    <p>

        Klik tombol "Jalankan Analisis" untuk memulai proses prioritas perbaikan.

    </p>

</div>

<?php endif; ?>

</div>

</div>

</div>

<!-- ===================================================== -->
<!-- ======================= STYLE ======================= -->
<!-- ===================================================== -->

<style>

body{
    background:#f5f7fb;
    overflow-x:hidden;
}

/* ===================================================== */
/* GLOBAL */
/* ===================================================== */

*{
    box-sizing:border-box;
}

table{
    border-collapse:collapse;
}

/* ===================================================== */
/* CARD */
/* ===================================================== */

.custom-card,
.layout-card{
    border:none;
    border-radius:24px;
    background:#ffffff;
    box-shadow:0 8px 24px rgba(15,23,42,0.06);
    overflow:hidden;
}

.layout-section{
    margin-top:30px;
}

.layout-card{
    padding:30px;
}

/* ===================================================== */
/* HEADER */
/* ===================================================== */

.dashboard-header{
    display:flex;
    justify-content:space-between;
    align-items:flex-start;
    gap:20px;
    margin-bottom:25px;
    flex-wrap:wrap;
}

.dashboard-badge{
    background:#eef2ff;
    color:#334155;
    padding:14px 18px;
    border-radius:16px;
    display:flex;
    align-items:center;
    gap:10px;
    font-size:13px;
    font-weight:700;
    border:1px solid #dbeafe;
    box-shadow:0 4px 12px rgba(59,130,246,0.08);
    white-space:nowrap;
}

/* ===================================================== */
/* MODEL BADGE */
/* ===================================================== */

.best-model-badge{
    background:#f8fafc;
    border:1px solid #e2e8f0;
    color:#334155;
    padding:10px 16px;
    border-radius:14px;
    display:flex;
    align-items:center;
    gap:8px;
    font-size:12px;
    font-weight:700;
    flex-wrap:wrap;
}

.best-model-badge i{
    font-size:18px;
    color:#4f46e5;
}

/* ===================================================== */
/* TITLE */
/* ===================================================== */

.priority-main-title{
    display:flex;
    align-items:center;
    gap:12px;
    font-size:24px;
    font-weight:700;
    color:#0f172a;
    line-height:1.4;
    letter-spacing:-0.2px;
}

.priority-main-title i{
    color:#6366f1;
    font-size:28px;
}

.priority-subtitle{
    margin-top:10px;
    color:#64748b;
    font-size:13px;
    line-height:1.8;
    max-width:680px;
    font-weight:500;
}

/* ===================================================== */
/* SUMMARY */
/* ===================================================== */

.summary-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(240px,1fr));
    gap:20px;
    margin-top:28px;
    margin-bottom:28px;
}

.summary-card{
    background:#ffffff;
    border:1px solid #edf1f7;
    border-radius:22px;
    padding:22px;
    display:flex;
    align-items:center;
    gap:18px;
    transition:all 0.25s ease;
    min-height:115px;
    box-shadow:0 6px 20px rgba(15,23,42,0.05);
    position:relative;
    overflow:hidden;
}



.summary-card:hover{
    transform:translateY(-3px);
    box-shadow:0 14px 28px rgba(15,23,42,0.08);
}

.summary-icon{
    width:58px;
    height:58px;
    border-radius:18px;
    display:flex;
    align-items:center;
    justify-content:center;
    color:#ffffff;
    flex-shrink:0;
    box-shadow:0 6px 16px rgba(0,0,0,0.08);
}

.summary-icon i{
    font-size:28px;
}

/* ===================================================== */
/* ICON BACKGROUND */
/* ===================================================== */

.bg-primary-soft{
    background:linear-gradient(135deg,#4f46e5,#7c3aed);
}

.bg-danger-soft{
    background:linear-gradient(135deg,#ef4444,#f97316);
}

.bg-success-soft{
    background:linear-gradient(135deg,#22c55e,#16a34a);
}

.bg-warning-soft{
    background:linear-gradient(135deg,#f59e0b,#f97316);
}



/* ===================================================== */
/* TEXT */
/* ===================================================== */

.summary-label{
    font-size:13px;
    color:#64748b;
    margin-bottom:6px;
    font-weight:600;
    letter-spacing:0.2px;
}

.summary-value{
    font-size:18px;
    font-weight:800;
    color:#0f172a;
    line-height:1.2;
    word-break:break-word;
}

/* ===================================================== */
/* COLOR TEXT */
/* ===================================================== */

.text-danger{
    color:#dc2626 !important;
}

.text-success{
    color:#16a34a !important;
}

.text-warning{
    color:#d97706 !important;
}

/* ===================================================== */
/* ALERT CUSTOM */
/* ===================================================== */

.alert{
    border:none !important;
    border-radius:18px !important;
    padding:16px 20px !important;
    font-size:14px;
    font-weight:600;
    box-shadow:0 4px 14px rgba(15,23,42,0.05);
}

.alert .d-flex{
    display:flex;
    align-items:center;
    gap:10px;
}

/*
=====================================================
RUN BUTTON DISABLED
=====================================================
*/

.run-button:disabled{
    background:#64748b !important;
    color:#ffffff !important;
    cursor:not-allowed !important;
    opacity:0.7;
    box-shadow:none;
    transform:none;
}

.run-button:disabled:hover{
    background:#64748b !important;
    color:#ffffff !important;
    cursor:not-allowed !important;
    transform:none;
    box-shadow:none;
}

/* ===================================================== */
/* ALERT WARNING */
/* ===================================================== */

.alert-warning{
    background:linear-gradient(135deg,#f59e0b,#fbbf24) !important;
    color:#ffffff !important;
}

.alert-warning i{
    color:#ffffff !important;
    font-size:20px;
}


/* ===================================================== */
/* BUTTON */
/* ===================================================== */

.button-group{
    display:flex;
    gap:14px;
    margin-bottom:28px;
    flex-wrap:wrap;
}

.run-button,
.reset-button{
    border:none;
    border-radius:16px;
    padding:14px 24px;
    font-size:13px;
    font-weight:700;
    display:flex;
    align-items:center;
    justify-content:center;
    gap:10px;
    transition:all 0.25s ease;
    cursor:pointer;
    position:relative;
    overflow:hidden;
}

.run-button i,
.reset-button i{
    font-size:18px;
}

/* ===================================================== */
/* RUN BUTTON */
/* ===================================================== */

.run-button{
    background:linear-gradient(135deg,#334155,#1e293b);
    color:#ffffff;
    box-shadow:0 6px 18px rgba(51,65,85,0.25);
}

.run-button:hover{
    background:linear-gradient(135deg,#1e293b,#0f172a);
    transform:translateY(-2px);
    box-shadow:0 10px 22px rgba(15,23,42,0.20);
}

/* ===================================================== */
/* RESET BUTTON */
/* ===================================================== */

.reset-button{
    background:linear-gradient(135deg,#ffeaea,#ffd7d7);
    color:#dc2626;
    box-shadow:0 6px 18px rgba(220,38,38,0.10);
}

.reset-button:hover{
    background:linear-gradient(135deg,#ffdcdc,#ffc9c9);
    transform:translateY(-2px);
    box-shadow:0 10px 22px rgba(220,38,38,0.15);
}

/* ===================================================== */
/* INSIDE LAYOUT */
/* ===================================================== */

.inside-layout-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:22px;
    margin-bottom:25px;
}

.inside-layout-card{
    background:#ffffff;
    border:1px solid #edf1f7;
    border-radius:22px;
    padding:24px;
    min-height:260px;
    transition:0.2s;
    overflow:hidden;
}

.inside-layout-card:hover{
    box-shadow:0 8px 20px rgba(15,23,42,0.05);
}

.inside-title{
    display:flex;
    align-items:center;
    gap:10px;
    font-size:18px;
    font-weight:700;
    color:#1e293b;
    margin-bottom:20px;
}

.inside-title i{
    color:#4f46e5;
}

/* ===================================================== */
/* EMPTY */
/* ===================================================== */

.empty-layout,
.empty-big-layout,
.empty-import{
    display:flex;
    align-items:center;
    justify-content:center;
    flex-direction:column;
    text-align:center;
    color:#94a3b8;
}

.empty-layout{
    height:180px;
}

.empty-big-layout{
    height:260px;
    border:2px dashed #dbeafe;
    border-radius:24px;
    margin-top:15px;
    background:#f8fbff;
    padding:20px;
}

.empty-import{
    padding:60px 20px;
}

.empty-layout i,
.empty-big-layout i,
.empty-import i{
    font-size:55px;
    margin-bottom:15px;
    color:#94a3b8;
}

/* ===================================================== */
/* MINI TABLE */
/* ===================================================== */

.mini-table{
    width:100%;
    margin-bottom:0;
}

.mini-table th{
    font-size:11px;
    text-transform:uppercase;
    color:#64748b;
    border-bottom:1px solid #edf1f7;
    padding:12px 10px;
    white-space:nowrap;
}

.mini-table td{
    padding:14px 10px;
    font-size:13px;
    color:#334155;
    vertical-align:middle;
    border-bottom:1px solid #f1f5f9;
}

/* ===================================================== */
/* FEATURE */
/* ===================================================== */

.feature-item{
    margin-bottom:20px;
}

.feature-top{
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:10px;
    margin-bottom:8px;
    font-size:13px;
    font-weight:600;
    color:#334155;
}

.feature-bar{
    width:100%;
    height:8px;
    background:#e2e8f0;
    border-radius:999px;
    overflow:hidden;
}

.feature-fill{
    height:100%;
    background:linear-gradient(90deg,#3b82f6,#2563eb);
    border-radius:999px;
    transition:width 0.4s ease;
}

/* ===================================================== */
/* TABLE */
/* ===================================================== */

.custom-scroll,
.priority-scroll{
    overflow-x:auto;
    width:100%;
}

.custom-table{
    width:100%;
    min-width:1300px;
}

.custom-table thead{
    background:#f8f9fc;
}

.custom-table th{
    padding:15px;
    font-size:11px;
    text-transform:uppercase;
    color:#6b7280;
    white-space:nowrap;
    border-bottom:1px solid #e5e7eb;
}

.custom-table td{
    padding:15px;
    font-size:13px;
    vertical-align:middle;
    color:#334155;
    border-bottom:1px solid #f1f5f9;
}

.custom-table tbody tr:hover{
    background:#f8fbff;
}

.priority-main-table{
    width:100%;
    min-width:1400px;
}

.priority-main-table thead{
    background:#f8fafc;
}

.priority-main-table th{
    padding:16px;
    font-size:11px;
    text-transform:uppercase;
    color:#64748b;
    white-space:nowrap;
    border-bottom:1px solid #e5e7eb;
}

.priority-main-table td{
    padding:18px 16px;
    font-size:13px;
    border-bottom:1px solid #edf1f7;
    vertical-align:middle;
    color:#334155;
}

/* ===================================================== */
/* ANALYSIS */
/* ===================================================== */

.analysis-box{
    text-align:center;
    min-width:120px;
}

.rf-status{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    padding:8px 15px;
    border-radius:999px;
    font-size:12px;
    font-weight:700;
    min-width:110px;
}

.rf-status.success{
    background:#ebfff3;
    color:#16a34a;
}

.rf-status.primary{
    background:#eef2ff;
    color:#2563eb;
}

.rf-status.warning{
    background:#fff7e6;
    color:#f59e0b;
}

.rf-status.danger{
    background:#ffeaea;
    color:#dc2626;
}

/* ===================================================== */
/* BADGE */
/* ===================================================== */

.ranking-badge{
    width:35px;
    height:35px;
    border-radius:12px;
    background:#eef2ff;
    color:#4f46e5;
    display:flex;
    align-items:center;
    justify-content:center;
    font-weight:700;
}

.priority-badge{
    padding:8px 14px;
    border-radius:999px;
    font-size:11px;
    font-weight:700;
    display:inline-flex;
    align-items:center;
    justify-content:center;
    white-space:nowrap;
}

.priority-danger{
    background:#ffeaea;
    color:#dc2626;
}

.priority-warning{
    background:#fff7e6;
    color:#f59e0b;
}

.priority-primary{
    background:#eef2ff;
    color:#2563eb;
}

.priority-success{
    background:#ebfff3;
    color:#16a34a;
}

/* ===================================================== */
/* PROGRESS */
/* ===================================================== */

.progress-flex{
    display:flex;
    align-items:center;
    gap:12px;
    min-width:180px;
}

.progress-line{
    width:100px;
    height:7px;
    background:#e5e7eb;
    border-radius:999px;
    overflow:hidden;
}

.progress-fill{
    height:100%;
    border-radius:999px;
    transition:width 0.4s ease;
}

.danger-fill{
    background:#ef4444;
}

.success-fill{
    background:#22c55e;
}

/* ===================================================== */
/* TEXT */
/* ===================================================== */

.facility-name{
    font-weight:700;
    color:#1e293b;
    white-space:nowrap;
}

.recommendation-text{
    line-height:1.7;
    min-width:300px;
    color:#475569;
}

/* ===================================================== */
/* PAGINATION */
/* ===================================================== */

#pagination-area{
    display:flex;
    justify-content:center;
    align-items:center;
    gap:12px;
    margin-top:25px;
    flex-wrap:wrap;
}

#pagination-area button{
    width:38px;
    height:38px;
    border:none;
    border-radius:12px;
    background:#f1f5f9;
    font-weight:bold;
    transition:0.2s;
    cursor:pointer;
}

#pagination-area button:hover{
    background:#334155;
    color:#ffffff;
}

#pagination-area button:disabled{
    opacity:0.5;
    cursor:not-allowed;
}

#page-info{
    font-size:13px;
    color:#64748b;
    font-weight:600;
}

/* ===================================================== */
/* RESPONSIVE */
/* ===================================================== */

@media(max-width:1200px){

    .summary-grid{
        grid-template-columns:repeat(2,1fr);
    }

}

@media(max-width:992px){

    .inside-layout-grid{
        grid-template-columns:1fr;
    }

    .summary-grid{
        grid-template-columns:1fr 1fr;
    }

}

@media(max-width:768px){

    .layout-card{
        padding:20px;
    }

    .priority-main-title{
        font-size:20px;
    }

    .summary-grid{
        grid-template-columns:1fr;
    }

    .summary-value{
        font-size:24px;
    }

    .dashboard-header{
        flex-direction:column;
        align-items:flex-start;
    }

    .button-group{
        flex-direction:column;
    }

    .run-button,
    .reset-button{
        width:100%;
    }

    .progress-flex{
        flex-direction:column;
        align-items:flex-start;
    }

    .progress-line{
        width:100%;
    }

}

@media(max-width:576px){

    .layout-card{
        padding:15px;
    }

    .inside-layout-card{
        padding:18px;
    }

    .summary-card{
        padding:16px;
    }

    .summary-value{
        font-size:22px;
    }

}

/*
=====================================================
PROGRESS FLEX
=====================================================
*/

.progress-flex
{
    display: flex;
    align-items: center;
    gap: 10px;
}


/*
=====================================================
PROGRESS LINE
=====================================================
*/

.progress-line
{
    width: 80px;
    height: 6px;
    background: #dcdfe6;
    border-radius: 50px;
    overflow: hidden;
    position: relative;
}


/*
=====================================================
PROGRESS FILL
=====================================================
*/

.progress-fill
{
    height: 100%;
    border-radius: 50px;
    transition: 0.4s ease;
}


/*
=====================================================
DANGER FILL
=====================================================
*/

.danger-fill
{
    background: #ef4444;
}


/*
=====================================================
PRIMARY FILL
=====================================================
*/

.primary-fill
{
    background: #3b82f6;
}

</style>

<!-- ===================================================== -->
<!-- ======================= SCRIPT ====================== -->
<!-- ===================================================== -->

<script>

document.addEventListener("DOMContentLoaded", function(){

    /*
    =====================================================
    VALIDASI TABLE
    =====================================================
    */

    const rows =
        document.querySelectorAll(".csv-row");

    const nextButton =
        document.getElementById("next-page");

    const prevButton =
        document.getElementById("prev-page");

    const pageInfo =
        document.getElementById("page-info");

    /*
    =====================================================
    JIKA TABLE TIDAK ADA
    =====================================================
    */

    if(
        !rows ||
        rows.length === 0 ||
        !nextButton ||
        !prevButton ||
        !pageInfo
    )
    {
        return;
    }

    /*
    =====================================================
    PAGINATION SETTING
    =====================================================
    */

    const rowsPerPage = 10;

    let currentPage = 1;

    const totalRows = rows.length;

    const totalPages =
        Math.ceil(totalRows / rowsPerPage);

    /*
    =====================================================
    FUNCTION SHOW PAGE
    =====================================================
    */

    function showPage(page)
    {

        /*
        =================================================
        VALIDASI PAGE
        =================================================
        */

        if(page < 1)
        {
            page = 1;
        }

        if(page > totalPages)
        {
            page = totalPages;
        }

        /*
        =================================================
        HITUNG DATA
        =================================================
        */

        const start =
            (page - 1) * rowsPerPage;

        const end =
            start + rowsPerPage;

        /*
        =================================================
        TAMPILKAN ROW
        =================================================
        */

        rows.forEach((row, index) => {

            if(index >= start && index < end)
            {
                row.style.display = "";
            }
            else
            {
                row.style.display = "none";
            }

        });

        /*
        =================================================
        INFO HALAMAN
        =================================================
        */

        const startData =
            totalRows > 0
            ? start + 1
            : 0;

        const endData =
            Math.min(end, totalRows);

        pageInfo.innerHTML =
            "Menampilkan " +
            startData +
            " - " +
            endData +
            " dari " +
            totalRows +
            " data";

        /*
        =================================================
        DISABLE BUTTON
        =================================================
        */

        prevButton.disabled =
            page <= 1;

        nextButton.disabled =
            page >= totalPages;

        /*
        =================================================
        STYLE BUTTON
        =================================================
        */

        if(prevButton.disabled)
        {
            prevButton.style.opacity = "0.5";
            prevButton.style.cursor = "not-allowed";
        }
        else
        {
            prevButton.style.opacity = "1";
            prevButton.style.cursor = "pointer";
        }

        if(nextButton.disabled)
        {
            nextButton.style.opacity = "0.5";
            nextButton.style.cursor = "not-allowed";
        }
        else
        {
            nextButton.style.opacity = "1";
            nextButton.style.cursor = "pointer";
        }

    }

    /*
    =====================================================
    NEXT BUTTON
    =====================================================
    */

    nextButton.addEventListener("click", function(){

        if(currentPage < totalPages)
        {

            currentPage++;

            showPage(currentPage);

        }

    });

    /*
    =====================================================
    PREVIOUS BUTTON
    =====================================================
    */

    prevButton.addEventListener("click", function(){

        if(currentPage > 1)
        {

            currentPage--;

            showPage(currentPage);

        }

    });

    /*
    =====================================================
    FIRST LOAD
    =====================================================
    */

    showPage(currentPage);

});

</script>