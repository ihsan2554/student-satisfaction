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
PATH JSON
=====================================================
*/

$jsonDir =
    APPPATH . 'data/';

$jsonFile =
    $jsonDir . 'laporan_monitoring.json';


/*
=====================================================
BUAT FOLDER JIKA BELUM ADA
=====================================================
*/

if(!is_dir($jsonDir))
{
    mkdir($jsonDir, 0777, true);
}


/*
=====================================================
BUAT FILE JSON JIKA BELUM ADA
=====================================================
*/

if(!file_exists($jsonFile))
{
    file_put_contents(
        $jsonFile,
        json_encode([])
    );
}


/*
=====================================================
AMBIL SESSION
=====================================================
*/

$bestModel =
    $_SESSION['best_model']
    ?? 'Belum Ada Model';

$rf =
    $_SESSION['rf_result']
    ?? [];

$dt =
    $_SESSION['dt_result']
    ?? [];

$planning =
    $_SESSION['planning_result']
    ?? [];

$analisisFasilitas =
    $planning['analisisFasilitas']
    ?? [];

$totalFasilitas =
    $planning['totalFasilitas']
    ?? 0;

$avgKetidakpuasan =
    $planning['avgKetidakpuasan']
    ?? 0;

$totalResponden =
    count(
        $_SESSION['csvData']
        ?? []
    );


/*
=====================================================
MODEL TERBAIK
=====================================================
*/

$modelTerbaik = [];

if(strtolower($bestModel) == 'random forest')
{
    $modelTerbaik = $rf;
}
elseif(strtolower($bestModel) == 'decision tree')
{
    $modelTerbaik = $dt;
}


/*
=====================================================
METRIC MODEL
=====================================================
*/

$accuracy =
    $modelTerbaik['accuracy']
    ?? 0;

$precision =
    $modelTerbaik['precision']
    ?? 0;

$recall =
    $modelTerbaik['recall']
    ?? 0;

$f1score =
    $modelTerbaik['f1score']
    ?? 0;

/*
=====================================================
VALIDASI SEMUA ANALISIS HARUS SELESAI
=====================================================
*/

$rfSelesai =
    !empty($rf);

$dtSelesai =
    !empty($dt);

$planningSelesai =
    !empty($planning);

$modelSelesai =
    !empty($bestModel)
    &&
    $bestModel != 'Belum Ada Model';

$metricSelesai =
    $accuracy > 0
    &&
    $precision > 0
    &&
    $recall > 0
    &&
    $f1score > 0;

$fasilitasSelesai =
    !empty($analisisFasilitas);

$semuaAnalisisSelesai =

    $rfSelesai
    &&
    $dtSelesai
    &&
    $planningSelesai
    &&
    $modelSelesai
    &&
    $metricSelesai
    &&
    $fasilitasSelesai;

/*
=====================================================
AMBIL PRIORITAS TERTINGGI
=====================================================
*/

$topPrioritas = '-';

if(!empty($analisisFasilitas))
{
    $topPrioritas =
        $analisisFasilitas[0]['fasilitas'];
}


/*
=====================================================
LOAD JSON
=====================================================
*/

$jsonData =
    json_decode(
        file_get_contents($jsonFile),
        true
    );

if(!is_array($jsonData))
{
    $jsonData = [];
}


/*
=====================================================
HAPUS DATA
=====================================================
*/

if(isset($_GET['hapus']))
{

    $idHapus =
        trim($_GET['hapus']);

    $dataBaru = [];

    foreach($jsonData as $item)
    {

        if(
            isset($item['id'])
            &&
            $item['id'] != $idHapus
        )
        {

            $dataBaru[] = $item;

        }

    }


/*
=================================================
SIMPAN HASIL HAPUS
=================================================
*/

file_put_contents(
    $jsonFile,
    json_encode(
        array_values($dataBaru),
        JSON_PRETTY_PRINT
    )
);

$_SESSION['laporan_sudah_disimpan'] = true;

    /*
    =================================================
    REFRESH HALAMAN
    =================================================
    */

    header("Location: " . $_SERVER['PHP_SELF']);

    exit;

}


/*
=====================================================
AUTO SIMPAN HASIL ANALISIS
=====================================================
*/

if(
    $semuaAnalisisSelesai
    &&
    empty($_SESSION['laporan_sudah_disimpan'])
)
{

    /*
    =================================================
    CEK DUPLIKAT
    =================================================
    */

    $sudahAda = false;

    foreach($jsonData as $item)
    {

        if(
            isset($item['model'])
            &&
            isset($item['topPrioritas'])
            &&
            isset($item['tanggal'])
        )
        {

if(
    $item['model'] == $bestModel
    &&
    isset($item['accuracy'])
    &&
    $item['accuracy'] == $accuracy
)
{
    $sudahAda = true;
    break;
}

        }

    }

/*
=====================================================
SIMPAN DATA BARU
=====================================================
*/

if(!$sudahAda)
{

    $dataBaru = [

        'id' =>
            uniqid(),

        'tanggal' =>
            date('d-m-Y H:i:s'),

'model' =>
    $bestModel,

'totalResponden' =>
    $totalResponden,

'accuracy' =>
    $accuracy,

        'precision' =>
            $precision,

        'recall' =>
            $recall,

        'f1score' =>
            $f1score,

        'trainingAccuracy' =>
            $modelTerbaik['trainingAccuracy'] ?? 0,

        'testingAccuracy' =>
            $modelTerbaik['testingAccuracy'] ?? 0,

        'gapAccuracy' =>
            $modelTerbaik['gapAccuracy'] ?? 0,

        'statusModel' =>
            $modelTerbaik['gapAccuracy'] <= 5
                ? 'Good Fit'
                : (
                    $modelTerbaik['gapAccuracy'] <= 10
                    ? 'Cukup Baik'
                    : 'Overfitting'
                ),

        'statusBadge' =>
            $modelTerbaik['gapAccuracy'] <= 5
                ? 'success'
                : (
                    $modelTerbaik['gapAccuracy'] <= 10
                    ? 'warning'
                    : 'danger'
                ),

        'topPrioritas' =>
            $topPrioritas,

        'totalFasilitas' =>
            $totalFasilitas,

        'avgKetidakpuasan' =>
            $avgKetidakpuasan,

        'analisisFasilitas' =>
            $analisisFasilitas,

        'status' =>
            'Analisis Selesai'

    ];


        $jsonData[] = $dataBaru;

        $_SESSION['laporan_sudah_disimpan'] = true;


        file_put_contents(
            $jsonFile,
            json_encode(
                $jsonData,
                JSON_PRETTY_PRINT
            )
        );

    }

}

/*
=====================================================
LOAD ULANG JSON
=====================================================
*/

$jsonData =
    json_decode(
        file_get_contents($jsonFile),
        true
    );

if(!is_array($jsonData))
{
    $jsonData = [];
}

?>


<!-- ===================================================== -->
<!-- ==================== PAGE CONTENT =================== -->
<!-- ===================================================== -->

<div class="container-fluid py-4">

    <!-- ===================================================== -->
    <!-- HEADER -->
    <!-- ===================================================== -->

    <div class="report-header">

        <div>

            <h4 class="report-title">
                Laporan Hasil Analisis
            </h4>

            <p class="report-description">
                Riwayat hasil analisis fasilitas berdasarkan tingkat
                ketidakpuasan pengguna yang telah diproses oleh sistem.
            </p>

        </div>

        <div class="report-badge">

            <?= !empty($jsonData) ? count($jsonData) : 0; ?>

            Laporan

        </div>

    </div>

    <!-- ===================================================== -->
    <!-- CARD -->
    <!-- ===================================================== -->

    <div class="table-wrapper">

        <div class="table-header">

            <div>

                <h6 class="table-title">
                    Data Laporan Analisis
                </h6>

                <span class="table-subtitle">
                    Riwayat monitoring dan evaluasi fasilitas
                </span>

            </div>

        </div>

        <div class="table-responsive">

            <table class="table table-hover align-items-center mb-0 custom-table">

                <thead>

                    <tr>

                        <th>NO</th>
                        <th>TANGGAL</th>
<th>MODEL</th>
<th>JUMLAH RESPONDEN</th>
<th>ACCURACY</th>
                        <th>FASILITAS PRIORITAS</th>
                        <th>JUMLAH FASILITAS</th>
                        <th>AVG KETIDAKPUASAN</th>
                        <th>STATUS</th>
                        <th>AKSI</th>

                    </tr>

                </thead>

                <tbody>

                    <?php if(!empty($jsonData)) : ?>

                    <?php foreach($jsonData as $index => $row) : ?>

                    <tr>

                        <!-- NOMOR -->

                        <td>

                            <?= $index + 1; ?>

                        </td>

                        <!-- TANGGAL -->

                        <td>

                            <?= $row['tanggal']; ?>

                        </td>

                        <!-- MODEL -->

<td>
    <span class="badge bg-gradient-success">
        <?= $row['model']; ?>
    </span>
</td>

<td>
    <?= $row['totalResponden'] ?? 0; ?> Responden
</td>

<td>
    <?= $row['accuracy']; ?>%
</td>

                        <!-- PRIORITAS -->

                        <td>

                            <?= $row['topPrioritas']; ?>

                        </td>

                        <!-- TOTAL -->

                        <td>

                            <?= $row['totalFasilitas']; ?> Fasilitas

                        </td>

                        <!-- AVG -->

                        <td>

                            <?= $row['avgKetidakpuasan']; ?>%

                        </td>

                        <!-- STATUS -->

                        <td>

                            <span class="priority-badge priority-primary">

                                <?= $row['status']; ?>

                            </span>

                        </td>

                        <!-- AKSI -->

                        <td class="text-nowrap">

                            <?php if (!empty($sorting)) : ?>

                            <?php foreach ($sorting as $value) : ?>

                            <a href="<?= site_url('admin/detail_sorting/'.$value->id_planshift.'/print?id='.$row['id']); ?>"
                               class="btn btn-dark btn-sm btn-action">

                                DETAIL

                            </a>

                            <?php break; ?>

                            <?php endforeach; ?>

                            <?php endif; ?>

                            <a href="<?= current_url(); ?>?hapus=<?= $row['id']; ?>"
                               onclick="return confirm('Yakin ingin menghapus data laporan ini?')"
                               class="btn btn-danger btn-sm btn-action">

                                HAPUS

                            </a>

                        </td>

                    </tr>

                    <?php endforeach; ?>

                    <?php else : ?>

                    <tr>

                        <td colspan="10" class="text-center empty-data">

                            Data laporan belum tersedia

                        </td>

                    </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>



<!-- ===================================================== -->
<!-- ======================== STYLE ====================== -->
<!-- ===================================================== -->

<style>

body{
    background:#f5f7fb;
}

/* ===================================================== */
/* CONTAINER */
/* ===================================================== */

/* ===================================================== */
/* HEADER PAGE */
/* ===================================================== */

.report-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
    gap:20px;
}

.report-title{
    margin:0;
    font-size:24px;
    font-weight:700;
    color:#1d3557;
}

.report-description{
    margin:6px 0 0;
    color:#6c757d;
    font-size:14px;
}

.report-badge{
    background:linear-gradient(135deg,#1d3557,#457b9d);
    color:#fff;
    padding:12px 20px;
    border-radius:14px;
    font-size:14px;
    font-weight:700;
    box-shadow:0 8px 20px rgba(69,123,157,.25);
}

/* ===================================================== */
/* CARD HEADER */
/* ===================================================== */

.table-header{
    padding:22px 25px;
    background:#fff;
    border-bottom:1px solid #edf2f7;
}

.table-title{
    margin:0;
    color:#1d3557;
    font-size:16px;
    font-weight:700;
}

.table-subtitle{
    color:#8392ab;
    font-size:12px;
}

.table-wrapper{
    background:#ffffff;
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 10px 30px rgba(0,0,0,0.06);
    border:1px solid #edf2f7;
}


/* ===================================================== */
/* TABLE */
/* ===================================================== */

.custom-table{
    margin-bottom:0;
    background:#fff;
}

.custom-table thead{
    background:linear-gradient(135deg,#1d3557,#457b9d);
}

.custom-table thead th{
    color:#ffffff;
    font-size:12px;
    font-weight:700;
    letter-spacing:.5px;
    border:none;
    padding:18px 14px;
    white-space:nowrap;
}

.custom-table tbody td{
    font-size:13px;
    color:#344767;
    padding:18px 14px;
    vertical-align:middle;
    border-bottom:1px solid #eef2f7;
}

.custom-table tbody tr{
    transition:all .25s ease;
}

.custom-table tbody tr:hover{
    background:#f8fbff;
    transform:scale(1.002);
}

.custom-table tbody tr:last-child td{
    border-bottom:none;
}

/* ===================================================== */
/* NUMBER */
/* ===================================================== */

.number-badge{
    width:32px;
    height:32px;
    border-radius:50%;
    background:#edf4ff;
    color:#0d6efd;
    font-weight:700;
    display:flex;
    align-items:center;
    justify-content:center;
}

/* ===================================================== */
/* MODEL */
/* ===================================================== */

.model-badge{
    background:linear-gradient(135deg,#28a745,#20c997);
    color:#fff;
    padding:7px 14px;
    border-radius:999px;
    font-size:11px;
    font-weight:700;
    display:inline-block;
}

/* ===================================================== */
/* ACCURACY */
/* ===================================================== */

.accuracy-value{
    font-weight:700;
    color:#198754;
}

/* ===================================================== */
/* PRIORITAS */
/* ===================================================== */

.priority-tag{
    background:#eef6ff;
    color:#0d6efd;
    padding:7px 12px;
    border-radius:999px;
    font-size:11px;
    font-weight:700;
    display:inline-block;
}

/* ===================================================== */
/* STATUS */
/* ===================================================== */

.priority-badge{
    padding:8px 16px;
    border-radius:999px;
    font-size:11px;
    font-weight:700;
    display:inline-block;
}

.priority-primary{
    background:linear-gradient(135deg,#0d6efd,#3b82f6);
    color:#fff;
    box-shadow:0 4px 12px rgba(13,110,253,.25);
}

/* ===================================================== */
/* BUTTON */
/* ===================================================== */

.btn-action{
    border:none;
    border-radius:10px;
    font-size:11px;
    font-weight:700;
    padding:8px 16px;
    transition:.25s;
    margin-bottom:4px;
}

.btn-dark.btn-action{
    background:linear-gradient(135deg,#1d3557,#243b55);
}

.btn-danger.btn-action{
    background:linear-gradient(135deg,#dc3545,#ff4d6d);
}

.btn-action:hover{
    transform:translateY(-2px);
    box-shadow:0 6px 18px rgba(0,0,0,.15);
}

/* ===================================================== */
/* EMPTY DATA */
/* ===================================================== */

.empty-data{
    padding:40px !important;
    color:#8392ab;
    font-weight:600;
}

/* ===================================================== */
/* SCROLLBAR */
/* ===================================================== */

.table-responsive::-webkit-scrollbar{
    height:8px;
}

.table-responsive::-webkit-scrollbar-track{
    background:#e9ecef;
    border-radius:20px;
}

.table-responsive::-webkit-scrollbar-thumb{
    background:#457b9d;
    border-radius:20px;
}

/* ===================================================== */
/* RESPONSIVE */
/* ===================================================== */

@media(max-width:768px){

    .custom-table thead th{
        font-size:11px;
        padding:14px 10px;
    }

    .custom-table tbody td{
        font-size:11px;
        padding:14px 10px;
    }

    .btn-action{
        width:100%;
        margin-bottom:6px;
    }

}

</style>