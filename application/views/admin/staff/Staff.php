<?php
session_start();
?>

<!-- ===================================================== -->
<!-- ===================== NAVBAR ======================== -->
<!-- ===================================================== -->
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

                            Decision Tree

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
            Memproses Decision Tree ...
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

    <!-- ===================================================== -->
    <!-- ==================== TABLE CARD ===================== -->
    <!-- ===================================================== -->
    <div class="card shadow-sm border-0 custom-card">

        <!-- HEADER -->
        <div class="card-header bg-white border-0 pt-3 pb-2">

            <h6 class="mb-0 fw-semibold d-flex align-items-center text-dark">

                <i class="material-icons me-2 text-secondary">
                    analytics
                </i>

                Data Analisis Decision Tree

            </h6>

        </div>



        <!-- BODY -->
        <div class="card-body pt-3">

            <?php if(!empty($csvData)) : ?>

           <!-- TABLE -->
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

                <!-- NOMOR -->
                <td>

                    <?= $index + 1; ?>

                </td>

                <!-- DATA CSV -->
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
            <!-- PAGINATION -->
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


<!-- ===================================================== -->
<!-- ========== DECISION TREE ANALYSIS DASHBOARD ========= -->
<!-- ===================================================== -->
<div class="layout-section">

    <div class="layout-card">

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
AUTO RESET JIKA DATA KOSONG
=====================================================
*/

if(empty($csvData))
{

    unset($_SESSION['dt_result']);

}

/*
=====================================================
VALIDASI DATA
=====================================================
*/

$jumlahData =
    !empty($csvData)
    ? count($csvData)
    : 0;

$jumlahAtribut =
    !empty($headerCSV)
    ? count($headerCSV)
    : 0;


/*
=====================================================
MINIMAL DATA
=====================================================
*/

$minimalData = 200;

$bolehAnalisis =
    $jumlahData >= $minimalData;


/*
=====================================================
STATUS BUTTON
=====================================================
*/

$isRunDT =
    isset($_POST['run_dt_analysis']);

$isResetDT =
    isset($_POST['reset_dt_analysis']);


/*
=====================================================
RESET ANALISIS
=====================================================
*/

if($isResetDT)
{
    unset($_SESSION['dt_result']);
}


/*
=====================================================
LOAD SESSION
=====================================================
*/

$hasilPrediksi =
    $_SESSION['dt_result']['hasilPrediksi'] ?? [];

$featureImportance =
    $_SESSION['dt_result']['featureImportance'] ?? [];

$accuracy =
    $_SESSION['dt_result']['accuracy'] ?? 0;

$precision =
    $_SESSION['dt_result']['precision'] ?? 0;

$recall =
    $_SESSION['dt_result']['recall'] ?? 0;

$f1score =
    $_SESSION['dt_result']['f1score'] ?? 0;


/*
=====================================================
OVERFITTING SESSION
=====================================================
*/

$trainingAccuracy =
    $_SESSION['dt_result']['trainingAccuracy'] ?? 0;

$testingAccuracy =
    $_SESSION['dt_result']['testingAccuracy'] ?? 0;

$gapAccuracy =
    $_SESSION['dt_result']['gapAccuracy'] ?? 0;

$modelStatus =
    $_SESSION['dt_result']['modelStatus'] ?? "-";

$modelDescription =
    $_SESSION['dt_result']['modelDescription'] ?? "-";


$tp =
    $_SESSION['dt_result']['tp'] ?? 0;

$tn =
    $_SESSION['dt_result']['tn'] ?? 0;

$fp =
    $_SESSION['dt_result']['fp'] ?? 0;

$fn =
    $_SESSION['dt_result']['fn'] ?? 0;

$totalTraining =
    $_SESSION['dt_result']['totalTraining'] ?? 0;

$totalTesting =
    $_SESSION['dt_result']['totalTesting'] ?? 0;

$datasetInfo =
    $_SESSION['dt_result']['datasetInfo'] ?? [];

$decisionRules =
    $_SESSION['dt_result']['decisionRules'] ?? [];

$treeDepth =
    $_SESSION['dt_result']['treeDepth'] ?? 0;

$totalNode =
    $_SESSION['dt_result']['totalNode'] ?? 0;

$totalLeaf =
    $_SESSION['dt_result']['totalLeaf'] ?? 0;

$rootAttribute =
    $_SESSION['dt_result']['rootAttribute'] ?? '-';

/*
=====================================================
DISTRIBUSI LABEL
=====================================================
*/

$totalPuas =
    $_SESSION['dt_result']['totalPuas'] ?? 0;

$totalTidakPuas =
    $_SESSION['dt_result']['totalTidakPuas'] ?? 0;

$statusDistribusi =
    $_SESSION['dt_result']['statusDistribusi'] ?? "-";


$jumlahSangatTidakPuas =
    $_SESSION['dt_result']['jumlahSangatTidakPuas'] ?? 0;

$jumlahTidakPuas =
    $_SESSION['dt_result']['jumlahTidakPuas'] ?? 0;

$jumlahCukupPuas =
    $_SESSION['dt_result']['jumlahCukupPuas'] ?? 0;

$jumlahPuasLikert =
    $_SESSION['dt_result']['jumlahPuasLikert'] ?? 0;

$jumlahSangatPuas =
    $_SESSION['dt_result']['jumlahSangatPuas'] ?? 0;


/*
=====================================================
STATUS ANALISIS
=====================================================
*/

$isAnalysed =
    isset($_SESSION['dt_result']);


/*
=====================================================
FUNCTION ENTROPY
=====================================================
*/

function hitungEntropy($dataset)
{

    $totalData = count($dataset);

    if($totalData == 0)
    {
        return 0;
    }

    $jumlah1 = 0;
    $jumlah0 = 0;

    foreach($dataset as $data)
    {

        if($data['label'] == 1)
        {
            $jumlah1++;
        }
        else
        {
            $jumlah0++;
        }

    }

    $entropy = 0;

    $prob1 = $jumlah1 / $totalData;
    $prob0 = $jumlah0 / $totalData;

    if($prob1 > 0)
    {
        $entropy -= $prob1 * log($prob1, 2);
    }

    if($prob0 > 0)
    {
        $entropy -= $prob0 * log($prob0, 2);
    }

    return $entropy;

}


/*
=====================================================
FUNCTION INFORMATION GAIN
=====================================================
*/

function hitungInformationGain($dataset, $fiturIndex, $threshold)
{

    $totalEntropy = hitungEntropy($dataset);

    $left = [];
    $right = [];

    foreach($dataset as $data)
    {

        if($data['fitur'][$fiturIndex] <= $threshold)
        {
            $left[] = $data;
        }
        else
        {
            $right[] = $data;
        }

    }

    $totalData = count($dataset);

    $leftEntropy = hitungEntropy($left);
    $rightEntropy = hitungEntropy($right);

    $weightedEntropy =
        ((count($left) / $totalData) * $leftEntropy)
        +
        ((count($right) / $totalData) * $rightEntropy);

    return $totalEntropy - $weightedEntropy;

}


/*
=====================================================
FUNCTION MAJORITY LABEL
=====================================================
*/

function majorityLabel($dataset)
{

    $label1 = 0;
    $label0 = 0;

    foreach($dataset as $data)
    {

        if($data['label'] == 1)
        {
            $label1++;
        }
        else
        {
            $label0++;
        }

    }

    return ($label1 >= $label0) ? 1 : 0;

}


/*
=====================================================
FUNCTION BUILD TREE
=====================================================
*/
function buildDecisionTree(
    $dataset,
    $maxDepth = 5,
    $depth = 0,
    $minSamplesSplit = 15,
    $minGain = 0.03
)
{

    /*
    =====================================================
    DATA KOSONG
    =====================================================
    */

    if(count($dataset) == 0)
    {

        return [
            'type'  => 'leaf',
            'label' => 0
        ];

    }


    /*
    =====================================================
    OVERFITTING
    =====================================================
    */

    if(count($dataset) < $minSamplesSplit)
    {

        return [
            'type'  => 'leaf',
            'label' => majorityLabel($dataset)
        ];

    }


    /*
    =====================================================
    CEK LABEL
    =====================================================
    */

    $firstLabel = $dataset[0]['label'];

    $allSame = true;

    foreach($dataset as $data)
    {

        if($data['label'] != $firstLabel)
        {

            $allSame = false;
            break;

        }

    }

    if($allSame)
    {

        return [
            'type'  => 'leaf',
            'label' => $firstLabel
        ];

    }


    /*
    =====================================================
    BATAS DEPTH
    =====================================================
    */

    if($depth >= $maxDepth)
    {

        return [
            'type'  => 'leaf',
            'label' => majorityLabel($dataset)
        ];

    }


    /*
    =====================================================
    TOTAL FITUR
    =====================================================
    */

    $jumlahFitur =
        count($dataset[0]['fitur']);

    $bestGain = -1;

    $bestFeature = 0;

    $bestThreshold = 0;


    /*
    =====================================================
    LOOP FITUR
    =====================================================
    */

    for($i = 0; $i < $jumlahFitur; $i++)
    {

        $nilaiFitur = [];

        foreach($dataset as $data)
        {

            $nilaiFitur[] =
                $data['fitur'][$i];

        }


        /*
        =================================================
        SORT DATA
        =================================================
        */

        sort($nilaiFitur);


        /*
        =================================================
        AMBIL MULTI THRESHOLD
        =================================================
        */

        $thresholdList = [];

$totalNilai = count($nilaiFitur);

if($totalNilai >= 1000)
{
    $step = max(1, floor($totalNilai / 40));
}
elseif($totalNilai >= 500)
{
    $step = max(1, floor($totalNilai / 30));
}
else
{
    $step = max(1, floor($totalNilai / 15));
}

        for(
            $j = 1;
            $j < count($nilaiFitur);
            $j += $step
        )
        {

            $thresholdList[] =
                (
                    $nilaiFitur[$j - 1]
                    +
                    $nilaiFitur[$j]
                ) / 2;

        }


        /*
        =================================================
        HITUNG GAIN
        =================================================
        */

        foreach($thresholdList as $threshold)
        {

            $gain =
                hitungInformationGain(
                    $dataset,
                    $i,
                    $threshold
                );

            if(
                $gain > $bestGain
                &&
                $gain > $minGain
            )
            {

                $bestGain      = $gain;
                $bestFeature   = $i;
                $bestThreshold = $threshold;

            }

        }

    }


    /*
    =====================================================
    JIKA TIDAK ADA GAIN BAGUS
    =====================================================
    */

    if($bestGain <= 0)
    {

        return [
            'type'  => 'leaf',
            'label' => majorityLabel($dataset)
        ];

    }


    /*
    =====================================================
    SPLIT DATA
    =====================================================
    */

    $left = [];
    $right = [];

    foreach($dataset as $data)
    {

        if(
            $data['fitur'][$bestFeature]
            <=
            $bestThreshold
        )
        {

            $left[] = $data;

        }
        else
        {

            $right[] = $data;

        }

    }


    /*
    =====================================================
    CEGAH SPLIT KOSONG
    =====================================================
    */

    if(
        count($left) == 0
        ||
        count($right) == 0
    )
    {

        return [
            'type'  => 'leaf',
            'label' => majorityLabel($dataset)
        ];

    }


    /*
    =====================================================
    BUILD TREE
    =====================================================
    */

    return [

        'type'      => 'node',

        'feature'   => $bestFeature,

        'threshold' => round(
            $bestThreshold,
            4
        ),

        'gain'      => round(
            $bestGain,
            6
        ),


        'left' => buildDecisionTree(

            $left,

            $maxDepth,

            $depth + 1,

            $minSamplesSplit,

            $minGain

        ),


        'right' => buildDecisionTree(

            $right,

            $maxDepth,

            $depth + 1,

            $minSamplesSplit,

            $minGain

        )

    ];

}


/*
=====================================================
FUNCTION PREDIKSI TREE
=====================================================
*/

function predictDecisionTree($tree, $fitur)
{

    if($tree['type'] == 'leaf')
    {
        return $tree['label'];
    }

    $feature = $tree['feature'];
    $threshold = $tree['threshold'];

    if($fitur[$feature] <= $threshold)
    {
        return predictDecisionTree(
            $tree['left'],
            $fitur
        );
    }
    else
    {
        return predictDecisionTree(
            $tree['right'],
            $fitur
        );
    }

}


/*
=====================================================
FUNCTION HITUNG NODE
=====================================================
*/

function hitungNode($tree)
{

    if($tree['type'] == 'leaf')
    {
        return 1;
    }

    return
        1 +
        hitungNode($tree['left']) +
        hitungNode($tree['right']);

}


/*
=====================================================
FUNCTION HITUNG LEAF
=====================================================
*/

function hitungLeaf($tree)
{

    if($tree['type'] == 'leaf')
    {
        return 1;
    }

    return
        hitungLeaf($tree['left']) +
        hitungLeaf($tree['right']);

}


/*
=====================================================
FUNCTION EXTRACT RULES
=====================================================
*/

function extractRules(
    $tree,
    $headerFitur,
    $path = [],
    &$rules = []
)
{

    /*
    =====================================================
    JIKA SUDAH LEAF / HASIL AKHIR
    =====================================================
    */

    if($tree['type'] == 'leaf')
    {

        $rules[] = [

            'conditions' => $path,

            'label' =>
                ($tree['label'] == 1)
                ? 'Puas'
                : 'Tidak Puas'

        ];

        return;

    }


    /*
    =====================================================
    NAMA FITUR
    =====================================================
    */

    $fiturNama =
        $headerFitur[$tree['feature']];

    $threshold =
        round($tree['threshold'], 2);


    /*
    =====================================================
    RULE KIRI
    =====================================================
    */

    $leftPath = $path;

    $leftPath[] =
        "{$fiturNama} ≤ {$threshold}";


    extractRules(
        $tree['left'],
        $headerFitur,
        $leftPath,
        $rules
    );


    /*
    =====================================================
    RULE KANAN
    =====================================================
    */

    $rightPath = $path;

    $rightPath[] =
        "{$fiturNama} > {$threshold}";


    extractRules(
        $tree['right'],
        $headerFitur,
        $rightPath,
        $rules
    );

}


/*
=====================================================
PROSES ANALISIS
=====================================================
*/

if($bolehAnalisis && $isRunDT)
{

    $hasilPrediksi      = [];
    $featureImportance  = [];
    $decisionRules      = [];

    $accuracy  = 0;
    $precision = 0;
    $recall    = 0;
    $f1score   = 0;


    /*
    =====================================================
    OVERFITTING VARIABLE
    =====================================================
    */

    $trainingAccuracy = 0;
    $testingAccuracy  = 0;
    $gapAccuracy      = 0;
    $modelStatus      = "-";


    $tp = 0;
    $tn = 0;
    $fp = 0;
    $fn = 0;

    $datasetInfo = [];

    $treeDepth = 5;
    $totalNode = 0;
    $totalLeaf = 0;
    $rootAttribute = '-';


   /*
=====================================================
AMBIL KOLOM LIKERT HASIL IMPORT
=====================================================
*/

$kolomLikert =
    $_SESSION['kolomLikert'] ?? [];

$numericColumns = [];

foreach($kolomLikert as $colIndex)
{

    if(isset($headerCSV[$colIndex]))
    {

        $numericColumns[$colIndex] =
            $headerCSV[$colIndex];

    }

}


    /*
    =====================================================
    VALIDASI NUMERIC COLUMN
    =====================================================
    */

    if(count($numericColumns) >= 2)
    {

        $dataset = [];

$jumlahSangatTidakPuas = 0;
$jumlahTidakPuas = 0;
$jumlahCukupPuas = 0;
$jumlahPuasLikert = 0;
$jumlahSangatPuas = 0;

        foreach($csvData as $row)
        {

            $fitur = [];

            foreach($numericColumns as $colIndex => $namaKolom)
            {

                if(
                    isset($row[$colIndex]) &&
                    is_numeric($row[$colIndex])
                )
                {
                    $fitur[] = (float)$row[$colIndex];
                }

            }

            if(count($fitur) >= 2)
            {

                $target = end($fitur);
                array_pop($fitur);

                $label =
                    ($target >= 3.4)
                    ? 1
                    : 0;

                $dataset[] = [

                    'fitur' => $fitur,
                    'label' => $label

                ];

$rataLikert = array_sum($fitur);

if(count($fitur) > 0)
{
    $rataLikert = $rataLikert / count($fitur);

    if($rataLikert <= 1.8)
    {
        $jumlahSangatTidakPuas++;
    }
    elseif($rataLikert <= 2.6)
    {
        $jumlahTidakPuas++;
    }
    elseif($rataLikert <= 3.4)
    {
        $jumlahCukupPuas++;
    }
    elseif($rataLikert <= 4.2)
    {
        $jumlahPuasLikert++;
    }
    else
    {
        $jumlahSangatPuas++;
    }
}

            }

        }

/*
=====================================================
DISTRIBUSI LABEL
=====================================================
*/

$totalPuas = 0;
$totalTidakPuas = 0;

foreach($dataset as $data)
{
    if($data['label'] == 1)
    {
        $totalPuas++;
    }
    else
    {
        $totalTidakPuas++;
    }
}

$selisihLabel =
    abs($totalPuas - $totalTidakPuas);

$totalLabel =
    $totalPuas + $totalTidakPuas;

$persenSelisih =
    ($totalLabel > 0)
    ? ($selisihLabel / $totalLabel) * 100
    : 0;

$statusDistribusi =
    ($persenSelisih <= 10)
    ? "Dataset Seimbang"
    : "Dataset Sedikit Tidak Seimbang";

       /*
=====================================================
CEK DATASET
=====================================================
*/

if(count($dataset) >= 50)
{

    /*
    =====================================================
    SHUFFLE
    =====================================================
    */

    mt_srand(12345);

    shuffle($dataset);


    /*
    =====================================================
    AUTO STRATIFIED SPLIT DATA
    =====================================================
    */

    $totalDataset =
        count($dataset);


/*
=====================================================
AUTO TRAIN TEST SPLIT
=====================================================
*/

$totalDataset = count($dataset);

$trainPercent = 0.70;

/*
=====================================================
AUTO PARAMETER DECISION TREE
=====================================================
*/

if($totalDataset >= 1000)
{
    $treeDepth = 6;
    $minSamplesSplit = 10;
    $minGain = 0.02;
}
elseif($totalDataset >= 500)
{
    $treeDepth = 5;
    $minSamplesSplit = 12;
    $minGain = 0.025;
}
elseif($totalDataset >= 200)
{
    $treeDepth = 4;
    $minSamplesSplit = 10;
    $minGain = 0.02;
}
else
{
    $treeDepth = 3;
    $minSamplesSplit = 20;
    $minGain = 0.05;
}
    /*
    =====================================================
    STRATIFIED SPLIT
    =====================================================
    */

    $positif = [];
    $negatif = [];

    foreach($dataset as $data)
    {

        if($data['label'] == 1)
        {

            $positif[] = $data;

        }
        else
        {

            $negatif[] = $data;

        }

    }


    shuffle($positif);

    shuffle($negatif);


    $trainPos =
        round(
            count($positif)
            *
            $trainPercent
        );

    $trainNeg =
        round(
            count($negatif)
            *
            $trainPercent
        );


    $trainingData =
        array_merge(

            array_slice(
                $positif,
                0,
                $trainPos
            ),

            array_slice(
                $negatif,
                0,
                $trainNeg
            )

        );


    $testingData =
        array_merge(

            array_slice(
                $positif,
                $trainPos
            ),

            array_slice(
                $negatif,
                $trainNeg
            )

        );


    shuffle($trainingData);

    shuffle($testingData);


    $totalTraining =
        count($trainingData);

    $totalTesting =
        count($testingData);

           /*
=====================================================
BUILD TREE
=====================================================
*/

$decisionTree = buildDecisionTree(
    $trainingData,
    $treeDepth,
    0,
    $minSamplesSplit,
    $minGain
);


/*
=====================================================
TRAINING ACCURACY
=====================================================
*/

$correctTraining = 0;

$totalTrainEval =
    count($trainingData);

foreach($trainingData as $train)
{

    $actual =
        $train['label'];

    $prediction =
        predictDecisionTree(
            $decisionTree,
            $train['fitur']
        );

    if($actual == $prediction)
    {

        $correctTraining++;

    }

}

if($totalTrainEval > 0)
{

    $trainingAccuracy =
        round(
            (
                $correctTraining
                /
                $totalTrainEval
            ) * 100,
            2
        );

}
            /*
            =====================================================
            ROOT ATTRIBUTE
            =====================================================
            */

            $rootFeatureIndex =
                $decisionTree['feature'] ?? 0;

            $featureNames =
                array_values($numericColumns);

            array_pop($featureNames);

            $rootAttribute =
                $featureNames[$rootFeatureIndex] ?? '-';


           /*
=====================================================
RULES
=====================================================
*/

extractRules(
    $decisionTree,
    $featureNames,
    [],
    $decisionRules
);

            /*
            =====================================================
            NODE & LEAF
            =====================================================
            */

            $totalNode =
                hitungNode($decisionTree);

            $totalLeaf =
                hitungLeaf($decisionTree);


            /*
            =====================================================
            FEATURE IMPORTANCE
            =====================================================
            */

            foreach($featureNames as $fiturIndex => $namaKolom)
            {

                $nilaiFitur = [];

                foreach($trainingData as $data)
                {
                    $nilaiFitur[] =
                        $data['fitur'][$fiturIndex];
                }

                $threshold =
                    array_sum($nilaiFitur)
                    / count($nilaiFitur);

                $gain = hitungInformationGain(
                    $trainingData,
                    $fiturIndex,
                    $threshold
                );

                $featureImportance[] = [

                    'nama' => $namaKolom,

                    'nilai' => round(
                        $gain * 100,
                        2
                    )

                ];

            }

            usort(
                $featureImportance,
                function($a, $b)
                {
                    return
                        $b['nilai'] <=>
                        $a['nilai'];
                }
            );


            /*
            =====================================================
            TESTING
            =====================================================
            */

            foreach($testingData as $test)
            {

                $actual =
                    $test['label'];

                $prediction =
                    predictDecisionTree(
                        $decisionTree,
                        $test['fitur']
                    );

                if($actual == 1 && $prediction == 1)
                {
                    $tp++;
                }
                elseif($actual == 0 && $prediction == 0)
                {
                    $tn++;
                }
                elseif($actual == 0 && $prediction == 1)
                {
                    $fp++;
                }
                elseif($actual == 1 && $prediction == 0)
                {
                    $fn++;
                }

            }


            /*
=====================================================
EVALUASI MODEL
=====================================================
*/

$totalEval =
    $tp + $tn + $fp + $fn;

if($totalEval > 0)
{

    $accuracy = round(
        (
            ($tp + $tn)
            / $totalEval
        ) * 100,
        2
    );


    /*
    =====================================================
    TESTING ACCURACY
    =====================================================
    */

    $testingAccuracy =
        $accuracy;


    $precision =
        ($tp + $fp) > 0
        ? round(
            (
                $tp /
                ($tp + $fp)
            ) * 100,
            2
        )
        : 0;

    $recall =
        ($tp + $fn) > 0
        ? round(
            (
                $tp /
                ($tp + $fn)
            ) * 100,
            2
        )
        : 0;

    $precisionDec =
        $precision / 100;

    $recallDec =
        $recall / 100;

    $f1score =
        (($precisionDec + $recallDec) > 0)
        ? round(
            (
                2 *
                $precisionDec *
                $recallDec
            )
            /
            (
                $precisionDec +
                $recallDec
            ) * 100,
            2
        )
        : 0;


    /*
    =====================================================
    OVERFITTING CHECK
    =====================================================
    */

    $gapAccuracy =
        round(
            abs(
                $trainingAccuracy
                -
                $testingAccuracy
            ),
            2
        );

    if($gapAccuracy >= 10)
    {

        $modelStatus =
            "Overfitting";

    }
    elseif($gapAccuracy >= 5)
    {

        $modelStatus =
            "Cukup Baik";

    }
    else
    {

        $modelStatus =
            "Good Fit";

    }

/*
=====================================================
KETERANGAN STATUS MODEL
=====================================================
*/

if($modelStatus == "Overfitting")
{

    $modelDescription =
        "Gap akurasi sebesar {$gapAccuracy}%. Model terindikasi overfitting sehingga kemampuan generalisasi perlu ditingkatkan.";

}
elseif($modelStatus == "Cukup Baik")
{

    $modelDescription =
        "Gap akurasi sebesar {$gapAccuracy}%. Model cukup baik dengan sedikit perbedaan antara data training dan testing.";

}
else
{

    $modelDescription =
        "Gap akurasi sebesar {$gapAccuracy}%. Model memiliki kemampuan generalisasi yang baik dan tidak terindikasi overfitting.";

}
}
/*
=====================================================
HASIL INTERPRETASI DATA
=====================================================
*/

/*
Hapus kolom target agar tidak ikut
*/
$fiturColumns = $numericColumns;
array_pop($fiturColumns);

foreach($fiturColumns as $colIndex => $namaKolom)
{

    $values = [];

    foreach($csvData as $row)
    {

        if(
            isset($row[$colIndex]) &&
            is_numeric($row[$colIndex])
        )
        {

            $values[] =
                (float)$row[$colIndex];

        }

    }

    if(count($values) > 0)
    {

        $mean =
            array_sum($values)
            /
            count($values);

        if($mean <= 1.8)
        {

            $kategori =
                "Sangat Tidak Puas";

            $badge =
                "danger";

        }
        elseif($mean <= 2.6)
        {

            $kategori =
                "Tidak Puas";

            $badge =
                "danger";

        }
        elseif($mean <= 3.4)
        {

            $kategori =
                "Cukup Puas";

            $badge =
                "warning";

        }
        elseif($mean <= 4.2)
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

        $hasilPrediksi[] = [

            'nama' =>
                $namaKolom,

            'rata' =>
                round($mean, 2),

            'kategori' =>
                $kategori,

            'badge' =>
                $badge

        ];

    }

}


            /*
            =====================================================
            INFO DATASET
            =====================================================
            */

            $datasetInfo = [

                'totalDataset' =>
                    $totalDataset,

                'totalTraining' =>
                    $totalTraining,

                'totalTesting' =>
                    $totalTesting,

                'jumlahFitur' =>
                    count($featureNames)

            ];


/*
=====================================================
RESET STATUS SIMPAN LAPORAN
=====================================================
*/

unset($_SESSION['laporan_sudah_disimpan']);


/*
=====================================================
SIMPAN SESSION
=====================================================
*/

$_SESSION['dt_result'] = [

    'hasilPrediksi' =>
        $hasilPrediksi,

    'featureImportance' =>
        $featureImportance,

    'accuracy' =>
        $accuracy,

    'precision' =>
        $precision,

    'recall' =>
        $recall,

    'f1score' =>
        $f1score,


    /*
    =====================================================
    OVERFITTING RESULT
    =====================================================
    */

    'trainingAccuracy' =>
        $trainingAccuracy,

    'testingAccuracy' =>
        $testingAccuracy,

    'gapAccuracy' =>
        $gapAccuracy,

    'modelStatus' =>
        $modelStatus,

    'modelDescription' =>
        $modelDescription,


    /*
    =====================================================
    CONFUSION MATRIX
    =====================================================
    */

    'tp' =>
        $tp,

    'tn' =>
        $tn,

    'fp' =>
        $fp,

    'fn' =>
        $fn,


    /*
    =====================================================
    DATASET INFORMATION
    =====================================================
    */

    'totalTraining' =>
        $totalTraining,

    'totalTesting' =>
        $totalTesting,

    'datasetInfo' =>
        $datasetInfo,


    /*
    =====================================================
    DECISION TREE INFORMATION
    =====================================================
    */

    'decisionRules' =>
        $decisionRules,

    'treeDepth' =>
        $treeDepth,

    'totalNode' =>
        $totalNode,

    'totalLeaf' =>
        $totalLeaf,

    'rootAttribute' =>
        $rootAttribute,

'jumlahSangatTidakPuas' => $jumlahSangatTidakPuas,
'jumlahTidakPuas'       => $jumlahTidakPuas,
'jumlahCukupPuas'       => $jumlahCukupPuas,
'jumlahPuasLikert'      => $jumlahPuasLikert,
'jumlahSangatPuas'      => $jumlahSangatPuas,

    /*
    =====================================================
    DISTRIBUSI LABEL
    =====================================================
    */

    'totalPuas' =>
        $totalPuas,

    'totalTidakPuas' =>
        $totalTidakPuas,

    'statusDistribusi' =>
        $statusDistribusi

];

$isAnalysed = true;

        }

    }

}

?>

<!-- ===================================================== -->
<!-- HEADER -->
<!-- ===================================================== -->
<div class="rf-header">

    <div>

        <div class="layout-title">

            Decision Tree Analysis Dashboard

        </div>

        <div class="rf-subtitle">

            Analisis machine learning Decision Tree
            menggunakan metode Entropy dan Information Gain
            berdasarkan dataset hasil import sistem.

        </div>

    </div>

    <div class="rf-badge">

        <i class="material-icons">
            account_tree
        </i>

        Machine Learning

    </div>

</div>



<!-- ===================================================== -->
<!-- INFO -->
<!-- ===================================================== -->
<div class="rf-info-grid">

    <!-- TOTAL DATASET -->
    <div class="rf-info-card">

        <div class="rf-icon bg-primary-soft">

            <i class="material-icons">
                dataset
            </i>

        </div>

        <div>

            <div class="rf-label">
                Total Dataset
            </div>

            <div class="rf-value">
                <?= number_format($jumlahData); ?>
            </div>

        </div>

    </div>



    <!-- TOTAL ATRIBUT -->
    <div class="rf-info-card">

        <div class="rf-icon bg-success-soft">

            <i class="material-icons">
                view_column
            </i>

        </div>

        <div>

            <div class="rf-label">
                Total Atribut
            </div>

            <div class="rf-value">
                <?= number_format($jumlahAtribut); ?>
            </div>

        </div>

    </div>



    <!-- STRUKTUR -->
    <div class="rf-info-card">

        <div class="rf-icon bg-warning-soft">

            <i class="material-icons">
                schema
            </i>

        </div>

        <div>

            <div class="rf-label">
                Struktur Model
            </div>

            <div class="rf-value">
                Decision Tree
            </div>

        </div>

    </div>



    <!-- STATUS -->
    <div class="rf-info-card">

        <div class="rf-icon bg-danger-soft">

            <i class="material-icons">
                verified
            </i>

        </div>

        <div>

            <div class="rf-label">
                Status
            </div>

            <div class="rf-value">

                <?php if($bolehAnalisis) : ?>

                    Siap Analisis

                <?php else : ?>

                    Belum Valid

                <?php endif; ?>

            </div>

        </div>

    </div>

</div>



<?php if($isAnalysed) : ?>

<!-- ===================================================== -->
<!-- INFO ANALISIS -->
<!-- ===================================================== -->
<div class="rf-info-grid mb-4">

    <!-- SPLIT DATASET -->
    <div class="rf-info-card split-card">

        <div class="rf-icon bg-info-soft">

            <i class="material-icons">
                hub
            </i>

        </div>

        <div>

            <div class="rf-label">
                Pembagian Dataset
            </div>

            <div class="rf-value split-text">

                <?= number_format($totalTraining); ?> Data Training

                <span class="split-divider">
                    |
                </span>

                <?= number_format($totalTesting); ?> Data Testing

            </div>

        </div>

    </div>



    <!-- JUMLAH FITUR -->
    <div class="rf-info-card">

        <div class="rf-icon bg-primary-soft">

            <i class="material-icons">
                tune
            </i>

        </div>

        <div>

            <div class="rf-label">
                Jumlah Fitur
            </div>

            <div class="rf-value">

                <?= $datasetInfo['jumlahFitur'] ?? 0; ?>

            </div>

        </div>

    </div>

    <!-- TOTAL NODE -->
    <div class="rf-info-card">

        <div class="rf-icon bg-warning-soft">

            <i class="material-icons">
                account_tree
            </i>

        </div>

        <div>

            <div class="rf-label">
                Total Node
            </div>

            <div class="rf-value">

                <?= $totalNode ?? 0; ?> Node

            </div>

        </div>

    </div>



    <!-- TOTAL LEAF -->
    <div class="rf-info-card">

        <div class="rf-icon bg-danger-soft">

            <i class="material-icons">
                call_split
            </i>

        </div>

        <div>

            <div class="rf-label">
                Total Leaf
            </div>

            <div class="rf-value">

                <?= $totalLeaf ?? 0; ?> Leaf

            </div>

        </div>

    </div>

    <!-- DISTRIBUSI LABEL -->

<div class="rf-info-card">

<div class="rf-icon bg-success-soft">

    <i class="material-icons">
        pie_chart
    </i>

</div>

<div>

    <div class="rf-label">
Distribusi Label Target (Y)
    </div>

    <div class="rf-value">
        Puas: <?= number_format($totalPuas); ?>
        &nbsp;|&nbsp;
        Tidak Puas: <?= number_format($totalTidakPuas); ?>
    </div>

</div>

</div>

<!-- STATUS DISTRIBUSI -->

<div class="rf-info-card">

    <div class="rf-icon bg-warning-soft">

        <i class="material-icons">
            balance
        </i>

    </div>

    <div>

        <div class="rf-label">
            Status Distribusi
        </div>

        <div class="rf-value">

            <?= $statusDistribusi; ?>

        </div>

    </div>

</div>

<!-- DISTRIBUSI TINGKAT KEPUASAN -->
<div class="rf-info-card rf-distribution-card">

    <div class="rf-icon bg-info-soft">
        <i class="material-icons">
            sentiment_satisfied
        </i>
    </div>

    <div class="rf-distribution-content">

        <div class="rf-label">
Distribusi Skor Mentah
        </div>

        <div class="rf-distribution-grid">

            <!-- Kolom Kiri -->
            <div class="rf-distribution-column">

                <div class="rf-distribution-item">
                    <span>Sangat Tidak Puas</span>
                    <strong><?= number_format($jumlahSangatTidakPuas); ?></strong>
                </div>

                <div class="rf-distribution-item">
                    <span>Tidak Puas</span>
                    <strong><?= number_format($jumlahTidakPuas); ?></strong>
                </div>

                <div class="rf-distribution-item">
                    <span>Cukup Puas</span>
                    <strong><?= number_format($jumlahCukupPuas); ?></strong>
                </div>

            </div>

            <!-- Kolom Kanan -->
            <div class="rf-distribution-column">

                <div class="rf-distribution-item">
                    <span>Puas</span>
                    <strong><?= number_format($jumlahPuasLikert); ?></strong>
                </div>

                <div class="rf-distribution-item">
                    <span>Sangat Puas</span>
                    <strong><?= number_format($jumlahSangatPuas); ?></strong>
                </div>

            </div>

        </div>

    </div>

</div>



</div>

<?php endif; ?>



<!-- ===================================================== -->
<!-- WARNING -->
<!-- ===================================================== -->
<?php if(!$bolehAnalisis) : ?>

<div class="rf-warning">

    <i class="material-icons">
        warning
    </i>

    <div>

        <strong>
            Analisis belum dapat dilakukan
        </strong>

        <div class="mt-1">

            Dataset saat ini hanya
            <strong><?= number_format($jumlahData); ?> data</strong>.

            Sistem membutuhkan minimal
            <strong><?= number_format($minimalData); ?> data</strong>

            agar hasil Decision Tree lebih valid.

        </div>

    </div>

</div>

<?php endif; ?>



<!-- ===================================================== -->
<!-- BUTTON -->
<!-- ===================================================== -->
<form method="POST">

    <div class="rf-button-group">

        <!-- RUN -->
        <button
            type="submit"
            name="run_dt_analysis"
            class="rf-btn rf-btn-primary"
            <?= !$bolehAnalisis ? 'disabled' : ''; ?>
        >

            <i class="material-icons">
                play_arrow
            </i>

            Jalankan Analisis

        </button>



        <!-- RESET -->
        <button
            type="submit"
            name="reset_dt_analysis"
            class="rf-btn rf-btn-danger"
        >

            <i class="material-icons">
                delete
            </i>

            Reset Analisis

        </button>

    </div>

</form>



<!-- ===================================================== -->
<!-- HASIL PREDIKSI -->
<!-- ===================================================== -->
<div class="rf-grid-2">

    <!-- HASIL -->
    <div class="rf-panel">

        <div class="rf-section-title">

            <i class="material-icons">
                insights
            </i>

            Interpretasi Tingkat Kepuasan per Atribut

        </div>

        <div class="table-responsive">

            <table class="table rf-table">

                <thead>

                    <tr>

                        <th>Fitur</th>
                        <th>Rata-rata</th>
                        <th>Interpretasi</th>

                    </tr>

                </thead>

                <tbody>

                <?php if($isAnalysed && !empty($hasilPrediksi)) : ?>

                    <?php foreach($hasilPrediksi as $hasil) : ?>

                    <tr>

                        <td>

                            <?= htmlspecialchars($hasil['nama']); ?>

                        </td>

                        <td>

                            <?= number_format($hasil['rata'], 2); ?>

                        </td>

                        <td>

                            <span class="rf-status <?= $hasil['badge']; ?>">

                                <?= $hasil['kategori']; ?>

                            </span>

                        </td>

                    </tr>

                    <?php endforeach; ?>

                <?php else : ?>

                    <tr>

                        <td colspan="3" class="text-center text-muted py-4">

                            Jalankan analisis untuk melihat hasil prediksi.

                        </td>

                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>



    <!-- FEATURE IMPORTANCE -->
    <div class="rf-panel">

        <div class="rf-section-title">

            <i class="material-icons">
                auto_graph
            </i>

            Information Gain / Feature Importance

        </div>

        <?php if($isAnalysed && !empty($featureImportance)) : ?>

            <?php foreach($featureImportance as $fitur) : ?>

            <div class="importance-item">

                <div class="importance-label">

                    <span>

                        <?= htmlspecialchars($fitur['nama']); ?>

                    </span>

                    <span>

                        <?= number_format($fitur['nilai'], 2); ?>%

                    </span>

                </div>

                <div class="importance-bar">

                    <div
                        class="importance-fill"
                        style="width:<?= min($fitur['nilai'], 100); ?>%;"
                    ></div>

                </div>

            </div>

            <?php endforeach; ?>

        <?php else : ?>

            <div class="text-center text-muted py-4">

                Jalankan analisis untuk melihat feature importance.

            </div>

        <?php endif; ?>

    </div>

</div>



<!-- ===================================================== -->
<!-- DECISION RULE -->
<!-- ===================================================== -->

<style>

/* ===================================== */
/* SCROLL */
/* ===================================== */

.rf-rule-scroll{
    max-height:450px;
    overflow-y:auto;
    overflow-x:hidden;
    border-radius:14px;
}

/* ===================================== */
/* SCROLLBAR */
/* ===================================== */

.rf-rule-scroll::-webkit-scrollbar{
    width:8px;
}

.rf-rule-scroll::-webkit-scrollbar-track{
    background:#f1f5f9;
    border-radius:10px;
}

.rf-rule-scroll::-webkit-scrollbar-thumb{
    background:#cbd5e1;
    border-radius:10px;
}

.rf-rule-scroll::-webkit-scrollbar-thumb:hover{
    background:#94a3b8;
}

/* ===================================== */
/* TABLE */
/* ===================================== */

.rf-table{
    width:100%;
    border-collapse:separate;
    border-spacing:0 10px;
}

.rf-table thead th{
    position:sticky;
    top:0;
    background:#ffffff;
    z-index:2;
    font-size:13px;
    font-weight:600;
    color:#64748b;
    border:none;
    padding:14px;
}

/* ===================================== */
/* ROW */
/* ===================================== */

.rf-table tbody tr{
    background:#ffffff;
    transition:0.2s;
}

.rf-table tbody tr:hover{
    background:#f8fafc;
}

/* ===================================== */
/* COLUMN */
/* ===================================== */

.rf-table td{
    vertical-align:middle;
    padding:14px;
    border-top:1px solid #f1f5f9;
    border-bottom:1px solid #f1f5f9;
    font-size:14px;
}

/* ===================================== */
/* NUMBER */
/* ===================================== */

.rf-number{
    width:42px;
    height:42px;
    border-radius:12px;
    background:#f1f5f9;
    display:flex;
    align-items:center;
    justify-content:center;
    font-weight:600;
    color:#334155;
}

/* ===================================== */
/* RULE BOX */
/* ===================================== */

.rf-rule-box{
    display:flex;
    flex-wrap:wrap;
    gap:8px;
    line-height:1.8;
}

/* ===================================== */
/* CONDITION */
/* ===================================== */

.rf-condition{
    background:#eff6ff;
    color:#2563eb;
    padding:6px 12px;
    border-radius:999px;
    font-size:13px;
    font-weight:500;
    display:inline-block;
}

/* ===================================== */
/* STATUS */
/* ===================================== */

.rf-status{
    padding:8px 16px;
    border-radius:999px;
    font-size:13px;
    font-weight:600;
    display:inline-block;
}

.rf-status.success{
    background:#dcfce7;
    color:#15803d;
}

.rf-status.danger{
    background:#fee2e2;
    color:#dc2626;
}

/* ===================================== */
/* EMPTY */
/* ===================================== */

.rf-empty{
    padding:40px 20px;
    text-align:center;
    color:#94a3b8;
    font-size:14px;
}

</style>


<div class="rf-panel mt-4">

    <div class="rf-section-title">

        <i class="material-icons">
            account_tree
        </i>

        Decision Rules

    </div>

    <?php if($isAnalysed && !empty($decisionRules)) : ?>

        <!-- ===================================== -->
        <!-- SCROLL -->
        <!-- ===================================== -->

        <div class="rf-rule-scroll">

            <div class="table-responsive">

                <table class="table rf-table">

                    <thead>

                        <tr>

                            <th width="80">
                                No
                            </th>

                            <th>
                                Rule Decision Tree
                            </th>

                            <th width="160">
                                Hasil
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php foreach($decisionRules as $index => $rule) : ?>

                        <tr>

                            <!-- NUMBER -->

                            <td>

                                <div class="rf-number">

                                    <?= $index + 1; ?>

                                </div>

                            </td>


                            <!-- RULE -->

                            <td>

                                <div class="rf-rule-box">

                                    <?php foreach($rule['conditions'] as $condition) : ?>

                                        <span class="rf-condition">

                                            <?= htmlspecialchars($condition); ?>

                                        </span>

                                    <?php endforeach; ?>

                                </div>

                            </td>


                            <!-- RESULT -->

                            <td>

                                <span class="
                                    rf-status
                                    <?= ($rule['label'] == 'Puas')
                                        ? 'success'
                                        : 'danger'; ?>
                                ">

                                    <?= htmlspecialchars($rule['label']); ?>

                                </span>

                            </td>

                        </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        </div>

    <?php else : ?>

        <div class="rf-empty">

            Jalankan analisis untuk melihat decision rule.

        </div>

    <?php endif; ?>

</div>

<!-- ===================================================== -->
<!-- CONFUSION MATRIX -->
<!-- ===================================================== -->
<div class="rf-grid-2 mt-4">

    <!-- CONFUSION MATRIX -->
    <div class="rf-panel">

        <div class="rf-section-title">

            <i class="material-icons">
                grid_view
            </i>

            Confusion Matrix

        </div>

        <table class="table rf-table text-center">

            <thead>

                <tr>

                    <th></th>
                    <th>Pred Positif</th>
                    <th>Pred Negatif</th>

                </tr>

            </thead>

            <tbody>

                <tr>

                    <td>

                        <strong>
                            Aktual Positif
                        </strong>

                    </td>

                    <td><?= $tp; ?></td>

                    <td><?= $fn; ?></td>

                </tr>

                <tr>

                    <td>

                        <strong>
                            Aktual Negatif
                        </strong>

                    </td>

                    <td><?= $fp; ?></td>

                    <td><?= $tn; ?></td>

                </tr>

            </tbody>

        </table>

    </div>

<!-- ===================================================== -->
<!-- EVALUASI MODEL -->
<!-- ===================================================== -->

<div class="rf-panel">

    <div class="rf-section-title">

        <i class="material-icons">
            verified
        </i>

        Evaluasi Model

    </div>

    <div class="evaluation-grid">

        <!-- ACCURACY -->
        <div class="evaluation-card">

            <span>
                Accuracy
            </span>

            <strong>

                <?= number_format($accuracy, 2); ?>%

            </strong>

        </div>

        <!-- PRECISION -->
        <div class="evaluation-card">

            <span>
                Precision
            </span>

            <strong>

                <?= number_format($precision, 2); ?>%

            </strong>

        </div>

        <!-- RECALL -->
        <div class="evaluation-card">

            <span>
                Recall
            </span>

            <strong>

                <?= number_format($recall, 2); ?>%

            </strong>

        </div>

        <!-- F1 SCORE -->
        <div class="evaluation-card">

            <span>
                F1-Score
            </span>

            <strong>

                <?= number_format($f1score, 2); ?>%

            </strong>

        </div>

    </div>

</div>


<!-- ===================================================== -->
<!-- ========== OVERFITTING ANALYSIS ===================== -->
<!-- ===================================================== -->

<div class="row mt-4">

    <div class="col-lg-12">

        <div class="card shadow-lg border-0">

            <div class="card-header pb-0">

                <h5 class="mb-0">

                    Overfitting Analysis

                </h5>

            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table align-items-center mb-0">

                        <thead>

                            <tr>

                                <th style="width:30%;">
                                    Metric
                                </th>

                                <th>
                                    Hasil
                                </th>

                            </tr>

                        </thead>

                        <tbody>

                            <tr>

                                <td>
                                    Training Accuracy
                                </td>

                                <td>

                                    <?php if($isAnalysed) : ?>

                                        <?= $trainingAccuracy; ?>%

                                    <?php else : ?>

                                        -

                                    <?php endif; ?>

                                </td>

                            </tr>

                            <tr>

                                <td>
                                    Testing Accuracy
                                </td>

                                <td>

                                    <?php if($isAnalysed) : ?>

                                        <?= $testingAccuracy; ?>%

                                    <?php else : ?>

                                        -

                                    <?php endif; ?>

                                </td>

                            </tr>

                            <tr>

                                <td>
                                    Gap Accuracy
                                </td>

                                <td>

                                    <?php if($isAnalysed) : ?>

                                        <?= $gapAccuracy; ?>%

                                    <?php else : ?>

                                        -

                                    <?php endif; ?>

                                </td>

                            </tr>

                            <tr>

                                <td>
                                    Status
                                </td>

                                <td>

                                    <?php

                                    if(!$isAnalysed)
                                    {

                                        echo '
                                        <span class="badge bg-gradient-secondary">
                                            Belum Dianalisis
                                        </span>';

                                    }
                                    elseif($modelStatus == "Overfitting")
                                    {

                                        echo '
                                        <span class="badge bg-gradient-danger">
                                            Overfitting
                                        </span>';

                                    }
                                    elseif($modelStatus == "Cukup Baik")
                                    {

                                        echo '
                                        <span class="badge bg-gradient-warning">
                                            Cukup Baik
                                        </span>';

                                    }
                                    else
                                    {

                                        echo '
                                        <span class="badge bg-gradient-success">
                                            Good Fit
                                        </span>';

                                    }

                                    ?>

                                </td>

                            </tr>

                            <tr>

                                <td style="vertical-align: top;">

                                    Keterangan

                                </td>

                                <td>

                                    <div style="white-space: normal; word-break: break-word; line-height: 1.6;">

                                        <?php if($isAnalysed) : ?>

                                            <?= htmlspecialchars($modelDescription); ?>

                                        <?php else : ?>

                                            Belum dilakukan analisis model.

                                        <?php endif; ?>

                                    </div>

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
<!-- ======================= STYLE ======================= -->
<!-- ===================================================== -->
<style>

:root{
    --main-color:#344767;
    --primary-soft:#eef2ff;
    --success-soft:#ebfff3;
    --warning-soft:#fff7e6;
    --danger-soft:#ffeaea;
    --border-color:#edf1f7;
    --text-main:#344767;
    --text-muted:#7b809a;
}

/* ===================================================== */
/* BODY */
/* ===================================================== */

body{
    background:#f5f7fb;
    font-family:'Roboto',sans-serif;
    font-size:14px;
    font-weight:400;
    line-height:1.5;
}

/* ===================================================== */
/* INFO COLOR */
/* ===================================================== */

.bg-info-soft{
    background:#eef9ff;
    color:#00b4ff;
}

.bg-primary-soft{
    background:#e9f1ff;
    color:#0d6efd;
}

.bg-success-soft{
    background:#ebfff3;
    color:#198754;
}

.bg-warning-soft{
    background:#fff7e6;
    color:#ff9800;
}

.bg-danger-soft{
    background:#ffeaea;
    color:#dc3545;
}

/* ===================================================== */
/* MAIN CARD */
/* ===================================================== */

.custom-card{
    border:none;
    border-radius:18px;
    background:#ffffff;
    box-shadow:0 6px 18px rgba(0,0,0,0.06);
    overflow:hidden;
}

/* ===================================================== */
/* ALERT */
/* ===================================================== */

.custom-alert{
    background:linear-gradient(90deg,#ffb347,#ff9800);
    color:#fff;
    border:none;
    border-radius:12px;
    padding:14px 18px;
    font-size:14px;
    font-weight:500;
}

/* ===================================================== */
/* TABLE */
/* ===================================================== */

.custom-scroll{
    overflow-x:auto;
    border-radius:14px;
    scrollbar-width:thin;
}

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
    font-size:13px;
    font-weight:600;
    color:#5a6a85;
    text-transform:none;
    border-bottom:1px solid #e9ecef;
    white-space:nowrap;
}

.custom-table td{
    padding:15px;
    font-size:14px;
    font-weight:400;
    color:#344767;
    border-bottom:1px solid #f1f1f1;
    white-space:nowrap;
    vertical-align:middle;
}

.custom-table tbody tr:nth-child(even){
    background:#fafbff;
}

.custom-table tbody tr{
    transition:0.2s ease;
}

.custom-table tbody tr:hover{
    background:#eef2ff;
}

/* ===================================================== */
/* LAYOUT */
/* ===================================================== */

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

/* ===================================================== */
/* HEADER */
/* ===================================================== */

.card-header h6{
    font-size:16px;
    font-weight:600;
}

.card table td{
    vertical-align:middle;
}

.card .badge{
    font-size:12px;
    padding:7px 14px;
    border-radius:30px;
}


.layout-title{
    font-size:18px;
    font-weight:600;
    color:#344767;
}

.rf-subtitle{
    color:#7b809a;
    margin-top:6px;
    font-size:13px;
    line-height:1.5;
    font-weight:400;
}

.rf-header{
    display:flex;
    justify-content:space-between;
    align-items:flex-start;
    gap:20px;
    margin-bottom:25px;
    flex-wrap:wrap;
}

.rf-badge{
    background:#eef2ff;
    color:#344767;
    padding:12px 18px;
    border-radius:14px;
    display:flex;
    align-items:center;
    gap:8px;
    font-size:13px;
    font-weight:500;
    box-shadow:0 4px 12px rgba(52,71,103,0.08);
}

/* ===================================================== */
/* DISTRIBUSI TINGKAT KEPUASAN */
/* ===================================================== */

.rf-distribution-card{

    grid-column:span 2;

    min-height:160px;

    display:flex;

    align-items:center;

}

.rf-distribution-content{

    flex:1;

    display:flex;

    flex-direction:column;

    justify-content:center;

}

.rf-distribution-content .rf-label{

    font-size:14px;

    font-weight:500;

    color:#7b809a;

    margin-bottom:10px;

}

.rf-distribution-grid{

    display:grid;

    grid-template-columns:auto auto;

    justify-content:start;

    column-gap:16px;

    row-gap:6px;

}

.rf-distribution-column{

    display:flex;

    flex-direction:column;

    gap:6px;

    min-width:175px;

}

.rf-distribution-item{

    display:grid;

    grid-template-columns:1fr auto;

    align-items:center;

    gap:8px;

    padding:2px 0;

}

.rf-distribution-item span{

    font-size:14px;

    font-weight:500;

    color:#344767;

    white-space:nowrap;

    line-height:1.4;

}

.rf-distribution-item strong{

    min-width:24px;

    text-align:right;

    font-size:17px;

    font-weight:700;

    color:#1f3b6d;

    line-height:1;

}

@media(max-width:992px){

    .rf-distribution-card{

        grid-column:span 1;

    }

}

@media(max-width:768px){

    .rf-distribution-grid{

        grid-template-columns:1fr;

        row-gap:8px;

    }

    .rf-distribution-column{

        min-width:100%;

        gap:6px;

    }

}

/* ===================================================== */
/* INFO GRID */
/* ===================================================== */

.rf-info-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:18px;
    margin-bottom:25px;
}

.rf-info-card{
    background:#f8faff;
    border:1px solid #edf1f7;
    border-radius:18px;
    padding:20px;
    display:flex;
    align-items:center;
    gap:15px;
    transition:0.3s ease;
}

.rf-info-card:hover{
    transform:translateY(-3px);
    box-shadow:0 8px 18px rgba(0,0,0,0.05);
}

.rf-icon{
    width:55px;
    height:55px;
    border-radius:16px;
    display:flex;
    align-items:center;
    justify-content:center;
    flex-shrink:0;
}

.rf-label{
    font-size:13px;
    color:#7b809a;
    font-weight:400;
}

.rf-value{
    font-size:16px;
    font-weight:600;
    color:#344767;
}

/* ===================================================== */
/* SPLIT DATASET */
/* ===================================================== */

.split-card{
    background:linear-gradient(135deg,#f8fcff,#eef7ff);
    border:1px dashed #cfe4ff;
}

.split-text{
    font-size:15px;
    font-weight:600;
    line-height:1.5;
}

.split-divider{
    margin:0 8px;
    color:#9aa8c7;
}

/* ===================================================== */
/* WARNING */
/* ===================================================== */

.rf-warning{
    background:#fff4e5;
    border:1px solid #ffd59e;
    border-radius:16px;
    padding:20px;
    display:flex;
    gap:15px;
    margin-bottom:25px;
    color:#8a5a00;
    font-size:14px;
}

/* ===================================================== */
/* BUTTON */
/* ===================================================== */

.rf-button-group{
    display:flex;
    gap:15px;
    margin-bottom:30px;
    flex-wrap:wrap;
}

.rf-btn{
    border:none;
    border-radius:14px;
    padding:12px 20px;
    font-size:13px;
    font-weight:500;
    display:flex;
    align-items:center;
    gap:10px;
    transition:0.25s ease;
}

.rf-btn:hover{
    transform:translateY(-2px);
}

.rf-btn-primary{
    background:#344767;
    color:#fff;
}

.rf-btn-primary:hover{
    background:#2c3b57;
}

.rf-btn-danger{
    background:#ffeaea;
    color:#dc3545;
}

.rf-btn-danger:hover{
    background:#ffdede;
}

.rf-btn:disabled{
    opacity:0.6;
    cursor:not-allowed;
}

/* ===================================================== */
/* GRID PANEL */
/* ===================================================== */

.rf-grid-2{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(320px,1fr));
    gap:24px;
}

.rf-panel{
    background:#fff;
    border:1px solid #edf1f7;
    border-radius:18px;
    padding:24px;
    box-shadow:0 3px 10px rgba(0,0,0,0.03);
}

/* ===================================================== */
/* SECTION TITLE */
/* ===================================================== */

.rf-section-title{
    display:flex;
    align-items:center;
    gap:10px;
    font-size:16px;
    font-weight:600;
    color:#344767;
    margin-bottom:18px;
}

/* ===================================================== */
/* RF TABLE */
/* ===================================================== */

.rf-table th{
    background:#f5f7fb;
    font-size:13px;
    font-weight:600;
    text-transform:none;
}

.rf-table td{
    vertical-align:middle;
    font-size:14px;
}

/* ===================================================== */
/* STATUS */
/* ===================================================== */

.rf-status{
    padding:6px 12px;
    border-radius:20px;
    font-size:12px;
    font-weight:600;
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
/* FEATURE IMPORTANCE */
/* ===================================================== */

.importance-item{
    margin-bottom:20px;
}

.importance-label{
    display:flex;
    justify-content:space-between;
    margin-bottom:8px;
    font-size:14px;
    font-weight:500;
}

.importance-bar{
    height:10px;
    background:#edf1f7;
    border-radius:20px;
    overflow:hidden;
}

.importance-fill{
    height:100%;
    border-radius:20px;
    background:linear-gradient(90deg,#344767,#5b7fff);
}

/* ===================================================== */
/* EVALUATION */
/* ===================================================== */

.evaluation-grid{
    display:grid;
    grid-template-columns:repeat(2,1fr);
    gap:15px;
}

.evaluation-card{
    background:#f8faff;
    border-radius:14px;
    padding:18px;
    border:1px solid #edf1f7;
    transition:0.25s ease;
}

.evaluation-card:hover{
    transform:translateY(-2px);
}

.evaluation-card span{
    display:block;
    font-size:13px;
    color:#7b809a;
    margin-bottom:6px;
    font-weight:400;
}

.evaluation-card strong{
    font-size:18px;
    color:#344767;
    font-weight:600;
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
    border:none;
    width:36px;
    height:36px;
    border-radius:10px;
    background:#f1f3f9;
    color:#344767;
    font-weight:bold;
    transition:0.2s ease;
}

#pagination-area button:hover{
    background:#344767;
    color:#fff;
}

#page-info{
    font-size:13px;
    color:#6c757d;
    font-weight:400;
}

/* ===================================================== */
/* MOBILE */
/* ===================================================== */

@media(max-width:768px){

    .layout-card{
        padding:20px;
    }

    .rf-header{
        flex-direction:column;
    }

    .rf-button-group{
        flex-direction:column;
    }

    .rf-btn{
        width:100%;
        justify-content:center;
    }

    .evaluation-grid{
        grid-template-columns:1fr;
    }

    .rf-grid-2{
        grid-template-columns:1fr;
    }

    .custom-table{
        min-width:900px;
    }

}

</style>

<!-- ===================================================== -->
<!-- ======================= SCRIPT ====================== -->
<!-- ===================================================== -->
<script>

document.addEventListener("DOMContentLoaded", function(){

    /*
    =====================================================
    AMBIL SEMUA ROW
    =====================================================
    */

    const rows =
        document.querySelectorAll(".csv-row");

    /*
    =====================================================
    VALIDASI DATA
    =====================================================
    */

    if(!rows || rows.length <= 0)
    {
        return;
    }

    /*
    =====================================================
    ELEMENT PAGINATION
    =====================================================
    */

    const prevBtn =
        document.getElementById("prev-page");

    const nextBtn =
        document.getElementById("next-page");

    const pageInfo =
        document.getElementById("page-info");

    /*
    =====================================================
    VALIDASI ELEMENT
    =====================================================
    */

    if(!prevBtn || !nextBtn || !pageInfo)
    {
        return;
    }

    /*
    =====================================================
    SETTING PAGINATION
    =====================================================
    */

    const rowsPerPage = 10;

    let currentPage = 1;

    const totalRows =
        rows.length;

    const totalPages =
        Math.max(
            1,
            Math.ceil(totalRows / rowsPerPage)
        );

    /*
    =====================================================
    FUNCTION SHOW PAGE
    =====================================================
    */

    function showPage(page)
    {

        /*
        =====================================================
        VALIDASI PAGE
        =====================================================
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
        =====================================================
        HITUNG INDEX
        =====================================================
        */

        const start =
            (page - 1) * rowsPerPage;

        const end =
            start + rowsPerPage;

        /*
        =====================================================
        TAMPILKAN DATA
        =====================================================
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
        =====================================================
        UPDATE PAGE INFO
        =====================================================
        */

        pageInfo.innerHTML =
            `Menampilkan ${start + 1} - ${Math.min(end, totalRows)} dari ${totalRows} data`;

        /*
        =====================================================
        UPDATE BUTTON
        =====================================================
        */

        prevBtn.disabled =
            (page <= 1);

        nextBtn.disabled =
            (page >= totalPages);

        /*
        =====================================================
        UPDATE CURRENT PAGE
        =====================================================
        */

        currentPage = page;

    }

    /*
    =====================================================
    NEXT BUTTON
    =====================================================
    */

    nextBtn.addEventListener("click", function(){

        if(currentPage < totalPages)
        {

            showPage(currentPage + 1);

        }

    });

    /*
    =====================================================
    PREVIOUS BUTTON
    =====================================================
    */

    prevBtn.addEventListener("click", function(){

        if(currentPage > 1)
        {

            showPage(currentPage - 1);

        }

    });

    /*
    =====================================================
    KEYBOARD NAVIGATION
    =====================================================
    */

    document.addEventListener("keydown", function(e){

        /*
        =====================================================
        ARROW RIGHT
        =====================================================
        */

        if(e.key === "ArrowRight")
        {

            if(currentPage < totalPages)
            {

                showPage(currentPage + 1);

            }

        }

        /*
        =====================================================
        ARROW LEFT
        =====================================================
        */

        if(e.key === "ArrowLeft")
        {

            if(currentPage > 1)
            {

                showPage(currentPage - 1);

            }

        }

    });

    /*
    =====================================================
    LOAD HALAMAN PERTAMA
    =====================================================
    */

    showPage(1);

});

</script>