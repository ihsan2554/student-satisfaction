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
FILE JSON
=====================================================
*/

$jsonDir =
    APPPATH . 'data/';

$jsonFile =
    $jsonDir . 'laporan_monitoring.json';


/*
=====================================================
BUAT FOLDER DATA JIKA BELUM ADA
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
        json_encode([], JSON_PRETTY_PRINT)
    );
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
AMBIL DETAIL BERDASARKAN ID
=====================================================
*/

$detail = [];

$id =
    $_GET['id']
    ?? '';

foreach($jsonData as $item)
{

    if(
        isset($item['id'])
        &&
        $item['id'] == $id
    )
    {

        $detail = $item;

        break;

    }

}


/*
=====================================================
JIKA ID TIDAK ADA
=====================================================
*/

if(empty($detail))
{
    die('Data laporan tidak ditemukan');
}


/*
=====================================================
DATA DETAIL DARI JSON
=====================================================
*/

$analisisFasilitas =
    isset($detail['analisisFasilitas'])
    ? $detail['analisisFasilitas']
    : [];

$bestModel =
    isset($detail['model'])
    ? $detail['model']
    : 'Belum Ada Model';

$accuracy =
    isset($detail['accuracy'])
    ? $detail['accuracy']
    : 0;

$precision =
    isset($detail['precision'])
    ? $detail['precision']
    : 0;

$recall =
    isset($detail['recall'])
    ? $detail['recall']
    : 0;

$f1score =
    isset($detail['f1score'])
    ? $detail['f1score']
    : 0;

$trainingAccuracy =
    isset($detail['trainingAccuracy'])
    ? $detail['trainingAccuracy']
    : 0;

$testingAccuracy =
    isset($detail['testingAccuracy'])
    ? $detail['testingAccuracy']
    : 0;

$gapAccuracy =
    isset($detail['gapAccuracy'])
    ? $detail['gapAccuracy']
    : 0;

$statusModel =
    isset($detail['statusModel'])
    ? $detail['statusModel']
    : '-';

$statusBadge =
    isset($detail['statusBadge'])
    ? $detail['statusBadge']
    : 'secondary';

$totalFasilitas =
    isset($detail['totalFasilitas'])
    ? $detail['totalFasilitas']
    : 0;

/*
=====================================================
TOTAL RESPONDEN
(SUMBER AWAL DARI SESSION csvData)
=====================================================
*/

$totalResponden =
    isset($detail['totalResponden'])
    ? $detail['totalResponden']
    : 0;

$avgKetidakpuasan =
    isset($detail['avgKetidakpuasan'])
    ? $detail['avgKetidakpuasan']
    : 0;

/*
=====================================================
SORTING PRIORITAS FASILITAS
=====================================================
*/

if(!empty($analisisFasilitas))
{

    usort($analisisFasilitas, function($a, $b){

        return $b['priorityScore']
            <=> $a['priorityScore'];

    });

}

/*
=====================================================
INFORMASI PRIORITAS
=====================================================
*/

// Ranking 1 (Priority Score tertinggi)
$prioritasUtama =
    !empty($analisisFasilitas)
    ? $analisisFasilitas[0]
    : [];

// Ranking terakhir (Priority Score terendah)
$fasilitasTerbaik =
    !empty($analisisFasilitas)
    ? end($analisisFasilitas)
    : [];

?>


<!-- ===================================================== -->
<!-- ======================== STYLE ====================== -->
<!-- ===================================================== -->

<style>

@media print {

    .no-print{
        display:none !important;
    }

    body{
        -webkit-print-color-adjust:exact !important;
        print-color-adjust:exact !important;
        background:#ffffff !important;
        color:#212529 !important;
        font-family:Arial, Helvetica, sans-serif;
        line-height:1.6;
        letter-spacing:.2px;
    }

    .card{
        box-shadow:none !important;
    }

    .table th{
        font-size:11px !important;
        font-weight:700;
        color:#495057 !important;
        line-height:1.5;
    }

    .table td{
        font-size:12px !important;
        color:#212529 !important;
        line-height:1.6;
    }

}

body{
    background:#f5f7fb;
    font-family:Arial, Helvetica, sans-serif;
    color:#344767;
    line-height:1.6;
}

/* ===================================================== */
/* TABLE */
/* ===================================================== */

.table th{
    font-size:11px;
    font-weight:700;
    color:#8392ab;
    padding:14px;
    white-space:nowrap;
    letter-spacing:.4px;
    text-transform:uppercase;
}

.table td{
    font-size:13px;
    color:#344767;
    padding:14px;
    vertical-align:middle;
    line-height:1.6;
}

/* ===================================================== */
/* PRIORITY BADGE */
/* ===================================================== */

.priority-danger{
    background:#dc3545;
    color:#fff;
    padding:6px 12px;
    border-radius:20px;
    font-size:11px;
    font-weight:700;
    letter-spacing:.3px;
}

.priority-warning{
    background:#ff9800;
    color:#fff;
    padding:6px 12px;
    border-radius:20px;
    font-size:11px;
    font-weight:700;
    letter-spacing:.3px;
}

.priority-primary{
    background:#0d6efd;
    color:#fff;
    padding:6px 12px;
    border-radius:20px;
    font-size:11px;
    font-weight:700;
    letter-spacing:.3px;
}

.priority-success{
    background:#198754;
    color:#fff;
    padding:6px 12px;
    border-radius:20px;
    font-size:11px;
    font-weight:700;
    letter-spacing:.3px;
}

/* ===================================================== */
/* TITLE */
/* ===================================================== */

.report-title{
    font-size:24px;
    font-weight:700;
    color:#344767;
    letter-spacing:.4px;
}

.report-subtitle{
    font-size:13px;
    color:#8392ab;
    line-height:1.7;
}

/* ===================================================== */
/* SUMMARY BOX */
/* ===================================================== */

.summary-box{
    background:#f8f9fa;
    border-radius:14px;
    padding:18px;
    border:1px solid #edf2f7;
}

.summary-box span{
    display:block;
    font-size:12px;
    color:#8392ab;
    margin-bottom:6px;
    letter-spacing:.3px;
}

.summary-box h5{
    margin:0;
    font-weight:700;
    color:#344767;
    line-height:1.5;
}

/* ===================================================== */
/* ALERT */
/* ===================================================== */

.analysis-alert{
    background:#3b82f6;
    color:#fff;
    border:none;
    border-radius:14px;
    padding:18px;
    line-height:1.8;
}

/* ===================================================== */
/* CARD */
/* ===================================================== */

.top-card{
    border-radius:18px;
}

/* ===================================================== */
/* CUSTOM TABLE */
/* ===================================================== */

.custom-table thead{
    background:#f8f9fa;
}

.custom-table tbody tr:hover{
    background:#f9fbff;
}

.custom-table td{
    line-height:1.7;
}

</style>



<!-- ===================================================== -->
<!-- ======================= CONTENT ===================== -->
<!-- ===================================================== -->

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4 no-print">

        <div>

            <h4 class="report-title mb-1">

                Laporan Sistem Monitoring

            </h4>

            <div class="report-subtitle">

                Analisis kepuasan mahasiswa berbasis machine learning

            </div>

        </div>

                <button onclick="window.print()"

                class="btn btn-danger shadow-sm px-4">

            CETAK



        </button>

    </div>

    <div class="card shadow-sm border-0 top-card mb-4">

        <div class="card-body p-4">

            <div class="row align-items-center">

                <div class="col-lg-8">

                    <h5 class="fw-bold text-dark mb-2">

                        Laporan Analisis Kepuasan Mahasiswa

                    </h5>

                    <p class="text-sm text-muted mb-0">

                        Sistem melakukan evaluasi model machine learning
                        serta analisis prioritas perbaikan fasilitas
                        berdasarkan tingkat ketidakpuasan pengguna.

                    </p>

                </div>

                <div class="col-lg-4 mt-4 mt-lg-0">

                    <div class="summary-box">

                        <span>Model Terbaik</span>

                        <h5>

                            <?= $bestModel; ?>

                        </h5>

                    </div>

                </div>

            </div>

        </div>

    </div>



    <div class="row">

        <div class="col-lg-6 mb-4">

            <div class="card shadow-sm border-0 h-100"
                 style="border-radius:16px;">

                <div class="card-header bg-white border-0">

                    <h6 class="fw-bold mb-0">

                        Informasi Model Terbaik

                    </h6>

                </div>

                <div class="card-body">

                    <table class="table mb-0">

                        <tbody>

                            <tr>
                                <td>Accuracy</td>
                                <td class="text-end fw-bold">
                                    <?= $accuracy; ?>%
                                </td>
                            </tr>

                            <tr>
                                <td>Precision</td>
                                <td class="text-end fw-bold">
                                    <?= $precision; ?>%
                                </td>
                            </tr>

                            <tr>
                                <td>Recall</td>
                                <td class="text-end fw-bold">
                                    <?= $recall; ?>%
                                </td>
                            </tr>

                            <tr>
                                <td>F1-Score</td>
                                <td class="text-end fw-bold">
                                    <?= $f1score; ?>%
                                </td>
                            </tr>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>



        <div class="col-lg-6 mb-4">

            <div class="card shadow-sm border-0 h-100"
                 style="border-radius:16px;">

                <div class="card-header bg-white border-0">

                    <h6 class="fw-bold mb-0">

                        Overfitting Analysis

                    </h6>

                </div>

                <div class="card-body">

                    <table class="table mb-0">

                        <tbody>

                            <tr>
                                <td>Training Accuracy</td>
                                <td class="text-end fw-bold">
                                    <?= $trainingAccuracy; ?>%
                                </td>
                            </tr>

                            <tr>
                                <td>Testing Accuracy</td>
                                <td class="text-end fw-bold">
                                    <?= $testingAccuracy; ?>%
                                </td>
                            </tr>

                            <tr>
                                <td>Gap Accuracy</td>
                                <td class="text-end fw-bold">
                                    <?= $gapAccuracy; ?>%
                                </td>
                            </tr>

                            <tr>
                                <td>Status</td>
                                <td class="text-end">

                                    <span class="badge bg-gradient-<?= $statusBadge; ?>">

                                        <?= strtoupper($statusModel); ?>

                                    </span>

                                </td>
                            </tr>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>



    <div class="card-body">

    <div class="row">

        <!-- ===================================================== -->
        <!-- TOTAL FASILITAS -->
        <!-- ===================================================== -->

        <div class="col-md-4 mb-3">

            <div class="summary-box">

                <span>

                    Total Fasilitas Dianalisis

                </span>

                <h5>

                    <?= $totalFasilitas; ?>

                </h5>

            </div>

        </div>



        <!-- ===================================================== -->
        <!-- TOTAL RESPONDEN -->
        <!-- ===================================================== -->

        <div class="col-md-4 mb-3">

            <div class="summary-box">

                <span>

                    Total Responden

                </span>

                <h5>

                    <?= $totalResponden; ?>

                </h5>

            </div>

        </div>



        <!-- ===================================================== -->
        <!-- RATA-RATA KETIDAKPUASAN -->
        <!-- ===================================================== -->

        <div class="col-md-4 mb-3">

            <div class="summary-box">

                <span>

                    Rata-rata Ketidakpuasan

                </span>

                <h5>

                    <?= $avgKetidakpuasan; ?>%

                </h5>

            </div>

        </div>



 <!-- ===================================================== -->
<!-- PRIORITAS PERBAIKAN UTAMA -->
<!-- ===================================================== -->

<div class="col-md-6 mb-3">

    <div class="summary-box">

        <span>

            Prioritas Perbaikan Utama

        </span>

        <h5>

            <?= !empty($prioritasUtama)
                ? $prioritasUtama['fasilitas']
                : '-'; ?>

        </h5>

        <small class="text-muted">

            Priority Score :
            <strong>

                <?= !empty($prioritasUtama)
                    ? number_format($prioritasUtama['priorityScore'],2)
                    : '-'; ?>

            </strong>

        </small>

    </div>

</div>



<!-- ===================================================== -->
<!-- FASILITAS BERKINERJA BAIK -->
<!-- ===================================================== -->

<div class="col-md-6 mb-3">

    <div class="summary-box">

        <span>

            Fasilitas Terbaik

        </span>

        <h5>

            <?= !empty($fasilitasTerbaik)
                ? $fasilitasTerbaik['fasilitas']
                : '-'; ?>

        </h5>

        <small class="text-muted">

            Priority Score :
            <strong>

                <?= !empty($fasilitasTerbaik)
                    ? number_format($fasilitasTerbaik['priorityScore'],2)
                    : '-'; ?>

            </strong>

        </small>

    </div>

</div>

</div>

</div>



    <div class="card shadow-sm border-0"
         style="border-radius:16px;">

        <div class="card-header bg-white border-0">

            <h6 class="fw-bold mb-0">

                Prioritas Perbaikan Fasilitas

            </h6>

        </div>

        <div class="card-body p-0 px-3 pb-3">

            <div class="table-responsive">

                <table class="table table-hover custom-table mb-0">

                    <thead>

                        <tr>

                            <th>NO</th>

                            <th>FASILITAS</th>

                            <th>RATA-RATA</th>

                            <th>KETIDAKPUASAN</th>

                            <th>IMPORTANCE</th>

                            <th>PRIORITY SCORE</th>

                            <th>PRIORITAS</th>

                            <th>REKOMENDASI</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php if(!empty($analisisFasilitas)) : ?>

                        <?php $no = 1; ?>

                        <?php foreach($analisisFasilitas as $item) : ?>

                        <tr>

                            <td><?= $no++; ?></td>

                            <td><?= $item['fasilitas']; ?></td>

                            <td><?= $item['rata']; ?></td>

                            <td><?= $item['tingkatKetidakpuasan']; ?>%</td>

                            <td><?= $item['importance']; ?></td>

                            <td><?= $item['priorityScore']; ?></td>

                            <td>

                                <span class="<?= $item['class']; ?>">

                                    <?= strtoupper($item['prioritas']); ?>

                                </span>

                            </td>

                            <td style="min-width:280px;">

                                <?= $item['rekomendasi']; ?>

                            </td>

                        </tr>

                        <?php endforeach; ?>

                        <?php else : ?>

                        <tr>

                            <td colspan="8"
                                class="text-center py-4">

                                Data analisis belum tersedia

                            </td>

                        </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>