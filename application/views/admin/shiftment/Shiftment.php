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

                            Random Forests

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
            Memproses Random Forest...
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

                Data Analisis Random forests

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
<!-- ========== RANDOM FOREST ANALYSIS DASHBOARD ========= -->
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

    unset($_SESSION['rf_result']);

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

$isRunAnalysis =
    isset($_POST['run_analysis']);

$isReset =
    isset($_POST['reset_analysis']);


/*
=====================================================
RESET ANALISIS
=====================================================
*/

if($isReset)
{

    unset($_SESSION['rf_result']);

}


/*
=====================================================
LOAD SESSION
=====================================================
*/

$hasilPrediksi =
    $_SESSION['rf_result']['hasilPrediksi'] ?? [];

$featureImportance =
    $_SESSION['rf_result']['featureImportance'] ?? [];

$accuracy =
    $_SESSION['rf_result']['accuracy'] ?? 0;

$precision =
    $_SESSION['rf_result']['precision'] ?? 0;

$recall =
    $_SESSION['rf_result']['recall'] ?? 0;

$f1score =
    $_SESSION['rf_result']['f1score'] ?? 0;


/*
=====================================================
OVERFITTING SESSION
=====================================================
*/

$trainingAccuracy =
    $_SESSION['rf_result']['trainingAccuracy'] ?? 0;

$testingAccuracy =
    $_SESSION['rf_result']['testingAccuracy'] ?? 0;

$gapAccuracy =
    $_SESSION['rf_result']['gapAccuracy'] ?? 0;

$modelStatus =
    $_SESSION['rf_result']['modelStatus'] ?? "-";

$modelDescription =
    $_SESSION['rf_result']['modelDescription'] ?? "-";


$tp =
    $_SESSION['rf_result']['tp'] ?? 0;

$tn =
    $_SESSION['rf_result']['tn'] ?? 0;

$fp =
    $_SESSION['rf_result']['fp'] ?? 0;

$fn =
    $_SESSION['rf_result']['fn'] ?? 0;

$totalTraining =
    $_SESSION['rf_result']['totalTraining'] ?? 0;

$totalTesting =
    $_SESSION['rf_result']['totalTesting'] ?? 0;

$datasetInfo =
    $_SESSION['rf_result']['datasetInfo'] ?? [];

$treeSimulation =
    $_SESSION['rf_result']['treeSimulation'] ?? [];

$votingResult =
    $_SESSION['rf_result']['votingResult'] ?? [];

$finalPrediction =
    $_SESSION['rf_result']['finalPrediction'] ?? "-";


/*
=====================================================
DISTRIBUSI LABEL
=====================================================
*/

$totalPuas =
    $_SESSION['rf_result']['totalPuas'] ?? 0;

$totalTidakPuas =
    $_SESSION['rf_result']['totalTidakPuas'] ?? 0;

$statusDistribusi =
    $_SESSION['rf_result']['statusDistribusi'] ?? "-";

$jumlahSangatTidakPuas =
    $_SESSION['rf_result']['jumlahSangatTidakPuas'] ?? 0;

$jumlahTidakPuas =
    $_SESSION['rf_result']['jumlahTidakPuas'] ?? 0;

$jumlahCukupPuas =
    $_SESSION['rf_result']['jumlahCukupPuas'] ?? 0;

$jumlahPuasLikert =
    $_SESSION['rf_result']['jumlahPuasLikert'] ?? 0;

$jumlahSangatPuas =
    $_SESSION['rf_result']['jumlahSangatPuas'] ?? 0;

/*
=====================================================
STATUS ANALISIS
=====================================================
*/

$isAnalysed =
    isset($_SESSION['rf_result']);


/*
=====================================================
FUNCTION RANDOM FOREST
=====================================================
*/

function majorityVote($labels)
{

    $count = array_count_values($labels);

    arsort($count);

    return array_key_first($count);

}


function giniImpurity($labels)
{

    $total = count($labels);

    if($total == 0)
    {

        return 0;

    }

    $count = array_count_values($labels);

    $gini = 1;

    foreach($count as $val)
    {

        $prob = $val / $total;

        $gini -= pow($prob, 2);

    }

    return $gini;

}


function splitDataset($dataset, $featureIndex, $threshold)
{

    $left = [];
    $right = [];

    foreach($dataset as $row)
    {

        if($row['fitur'][$featureIndex] <= $threshold)
        {

            $left[] = $row;

        }
        else
        {

            $right[] = $row;

        }

    }

    return [$left, $right];

}


function buildDecisionTree(
    $dataset,
    $maxDepth = 5,
    $minSamples = 5,
    $depth = 0,
    $maxFeatures = 2,
    &$featureCounter = []
)
{

    $labels =
        array_column($dataset, 'label');

    $uniqueLabels =
        array_unique($labels);


    /*
    =====================================================
    STOPPING CRITERIA
    =====================================================
    */

    if(
        count($uniqueLabels) == 1 ||
        count($dataset) <= $minSamples ||
        $depth >= $maxDepth
    )
    {

        return [

            'type' =>
                'leaf',

            'label' =>
                majorityVote($labels)

        ];

    }


    /*
    =====================================================
    RANDOM FEATURE SELECTION
    =====================================================
    */

    $totalFeatures =
        count($dataset[0]['fitur']);

    $featureIndexes =
        range(0, $totalFeatures - 1);

    shuffle($featureIndexes);

    $selectedFeatures =
        array_slice(
            $featureIndexes,
            0,
            min($maxFeatures, $totalFeatures)
        );


    /*
    =====================================================
    FIND BEST SPLIT
    =====================================================
    */

    $bestGini = PHP_INT_MAX;

    $bestFeature = null;

    $bestThreshold = null;

    $bestLeft = [];

    $bestRight = [];


    foreach($selectedFeatures as $feature)
    {

        $values = [];

        foreach($dataset as $row)
        {

            $values[] =
                $row['fitur'][$feature];

        }

        $uniqueValues =
            array_unique($values);

        shuffle($uniqueValues);

$thresholdCandidates =
    array_slice(
        $uniqueValues,
        0,
        min(100, count($uniqueValues))
    );


        foreach($thresholdCandidates as $threshold)
        {

            list($left, $right) =
                splitDataset(
                    $dataset,
                    $feature,
                    $threshold
                );

            if(
                count($left) == 0 ||
                count($right) == 0
            )
            {

                continue;

            }

            $leftLabels =
                array_column($left, 'label');

            $rightLabels =
                array_column($right, 'label');

            $gini =
                (
                    (
                        count($left)
                        /
                        count($dataset)
                    )
                    *
                    giniImpurity($leftLabels)
                )
                +
                (
                    (
                        count($right)
                        /
                        count($dataset)
                    )
                    *
                    giniImpurity($rightLabels)
                );

            if($gini < $bestGini)
            {

                $bestGini =
                    $gini;

                $bestFeature =
                    $feature;

                $bestThreshold =
                    $threshold;

                $bestLeft =
                    $left;

                $bestRight =
                    $right;

            }

        }

    }


    /*
    =====================================================
    JIKA TIDAK ADA SPLIT
    =====================================================
    */

    if($bestFeature === null)
    {

        return [

            'type' =>
                'leaf',

            'label' =>
                majorityVote($labels)

        ];

    }


    /*
    =====================================================
    FEATURE IMPORTANCE COUNTER
    =====================================================
    */

    if(!isset($featureCounter[$bestFeature]))
    {

        $featureCounter[$bestFeature] = 0;

    }

    $featureCounter[$bestFeature]++;


    /*
    =====================================================
    BUILD TREE
    =====================================================
    */

    return [

        'type' =>
            'node',

        'feature' =>
            $bestFeature,

        'threshold' =>
            $bestThreshold,

        'left' =>
            buildDecisionTree(
                $bestLeft,
                $maxDepth,
                $minSamples,
                $depth + 1,
                $maxFeatures,
                $featureCounter
            ),

        'right' =>
            buildDecisionTree(
                $bestRight,
                $maxDepth,
                $minSamples,
                $depth + 1,
                $maxFeatures,
                $featureCounter
            )

    ];

}


function predictTree($tree, $fitur)
{

    if($tree['type'] == 'leaf')
    {

        return $tree['label'];

    }

    if(
        $fitur[$tree['feature']]
        <=
        $tree['threshold']
    )
    {

        return
            predictTree(
                $tree['left'],
                $fitur
            );

    }

    return
        predictTree(
            $tree['right'],
            $fitur
        );

}


/*
=====================================================
PROSES ANALISIS
=====================================================
*/

if($bolehAnalisis && $isRunAnalysis)
{

    /*
=====================================================
RESET VARIABLE
=====================================================
*/

$hasilPrediksi      = [];
$featureImportance  = [];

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

$treeSimulation = [];

$votingResult = [];

$finalPrediction = "-";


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

    if(count($numericColumns) < 2)
    {

        $bolehAnalisis = false;

    }


    /*
    =====================================================
    MEMBANGUN DATASET
    =====================================================
    */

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

                $fitur[] =
                    (float)$row[$colIndex];

            }

        }

        if(count($fitur) >= 2)
        {

            /*
            =====================================================
            TARGET TERAKHIR
            =====================================================
            */

            $target =
                end($fitur);

            array_pop($fitur);


            /*
            =====================================================
            LABEL OTOMATIS
            =====================================================
            */

            $label =
                ($target >= 3.4)
                ? 1
                : 0;


            $dataset[] = [

                'fitur' =>
                    $fitur,

                'label' =>
                    $label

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
AUTO PARAMETER RANDOM FOREST
=====================================================
*/

if($totalDataset >= 1000)
{

    $jumlahTree = 200;

    $maxDepth = 6;

    $minSamples = 10;
}
elseif($totalDataset >= 500)
{

    $jumlahTree = 150;

    $maxDepth = 5;

    $minSamples = 12;
}
elseif($totalDataset >= 200)
{

    $jumlahTree = 100;

    $maxDepth = 4;

    $minSamples = 15;
}
else
{

    $jumlahTree = 75;

    $maxDepth = 3;

    $minSamples = 20;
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
RANDOM FOREST PARAMETER
=====================================================
*/


$maxFeatures =
    max(
        2,
        floor(
            sqrt(
                count($trainingData[0]['fitur'])
            )
        )
    );

        $forest = [];

        $featureCounter = [];


/*
=====================================================
BUILD RANDOM FOREST
=====================================================
*/

for($t = 0; $t < $jumlahTree; $t++)
{

    /*
    =====================================================
    BOOTSTRAP SAMPLING
    =====================================================
    */

    $bootstrap = [];

    for($i = 0; $i < $totalTraining; $i++)
    {

$randomIndex =
    mt_rand(
        0,
        $totalTraining - 1
    );

        $bootstrap[] =
            $trainingData[$randomIndex];

    }


    /*
    =====================================================
    BUILD TREE
    =====================================================
    */

    $tree =
        buildDecisionTree(
            $bootstrap,
            $maxDepth,
            $minSamples,
            0,
            $maxFeatures,
            $featureCounter
        );

    $forest[] = $tree;

}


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

    $fitur =
        $train['fitur'];

    $votes = [];

    foreach($forest as $tree)
    {

        $votes[] =
            predictTree(
                $tree,
                $fitur
            );

    }

    $prediction =
        majorityVote($votes);

    if($prediction == $actual)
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
TESTING RANDOM FOREST
=====================================================
*/

foreach($testingData as $test)
{

    $actual =
        $test['label'];

    $fitur =
        $test['fitur'];

    $votes = [];

    foreach($forest as $tree)
    {

        $votes[] =
            predictTree(
                $tree,
                $fitur
            );

    }

    $prediction =
        majorityVote($votes);


    /*
    =====================================================
    CONFUSION MATRIX
    =====================================================
    */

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

    $accuracy =
        round(
            (
                ($tp + $tn)
                /
                $totalEval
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
        ?
        round(
            (
                $tp
                /
                ($tp + $fp)
            ) * 100,
            2
        )
        :
        0;

    $recall =
        ($tp + $fn) > 0
        ?
        round(
            (
                $tp
                /
                ($tp + $fn)
            ) * 100,
            2
        )
        :
        0;

    $precisionDec =
        $precision / 100;

    $recallDec =
        $recall / 100;

    $f1score =
        (
            ($precisionDec + $recallDec) > 0
        )
        ?
        round(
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
        :
        0;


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
FEATURE IMPORTANCE RANDOM FOREST
=====================================================
*/

$totalSplit =
    array_sum($featureCounter);

/*
Hapus kolom target agar tidak ikut
*/
$fiturColumns = $numericColumns;
array_pop($fiturColumns);

foreach($fiturColumns as $colIndex => $namaKolom)
        {

            $featureIndex =
                array_search(
                    $colIndex,
                    array_keys($numericColumns)
                );

            $importance =
                isset($featureCounter[$featureIndex])
                ?
                round(
                    (
                        $featureCounter[$featureIndex]
                        /
                        $totalSplit
                    ) * 100,
                    2
                )
                :
                0;

            $featureImportance[] = [

                'nama' =>
                    $namaKolom,

                'nilai' =>
                    $importance

            ];

        }


        /*
        =====================================================
        SORT IMPORTANCE
        =====================================================
        */

        usort(
            $featureImportance,
            function($a, $b)
            {

                return
                    $b['nilai']
                    <=>
                    $a['nilai'];

            }
        );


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

        /*
        =====================================================
        INTERPRETASI SKALA LIKERT
        =====================================================
        */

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
                count($trainingData[0]['fitur']),

            'jumlahTree' =>
                $jumlahTree,

            'maxDepth' =>
                $maxDepth

        ];


        /*
        =====================================================
        TREE SIMULATION
        =====================================================
        */

        $votingResult = [

            'Puas' => 0,
            'Tidak Puas' => 0

        ];

        foreach($forest as $index => $tree)
        {

            $sampleTest =
                $testingData[
                    array_rand($testingData)
                ];

            $vote =
                predictTree(
                    $tree,
                    $sampleTest['fitur']
                );

            $hasilVote =
                ($vote == 1)
                ? "Puas"
                : "Tidak Puas";

            $treeSimulation[] = [

                'tree' =>
                    $index + 1,

                'hasil' =>
                    $hasilVote

            ];

            $votingResult[$hasilVote]++;

        }


        /*
        =====================================================
        FINAL PREDICTION
        =====================================================
        */

        arsort($votingResult);

        $finalPrediction =
            array_key_first($votingResult);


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

$_SESSION['rf_result'] = [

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
    TREE SIMULATION
    =====================================================
    */

    'treeSimulation' =>
        $treeSimulation,

    'votingResult' =>
        $votingResult,

    'finalPrediction' =>
        $finalPrediction,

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

?>

<!-- ===================================================== -->
<!-- HEADER -->
<!-- ===================================================== -->
<div class="rf-header">

    <div>

        <div class="layout-title">

            Random Forest Analysis Dashboard

        </div>

        <div class="rf-subtitle">

            Analisis machine learning Random Forest
            menggunakan data asli hasil import sistem.

        </div>

    </div>

    <div class="rf-badge">

        <i class="material-icons">
            psychology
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
                sync_alt
            </i>

        </div>

        <div>

            <div class="rf-label">
                Struktur Analisis
            </div>

            <div class="rf-value">
                Random Forest Classifier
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

                <?= number_format($totalTraining); ?> Training

                <span class="split-divider">
                    |
                </span>

                <?= number_format($totalTesting); ?> Testing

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



    <!-- TREE -->
    <div class="rf-info-card">

        <div class="rf-icon bg-success-soft">

            <i class="material-icons">
                account_tree
            </i>

        </div>

        <div>

            <div class="rf-label">
                Total Decision Tree
            </div>

            <div class="rf-value">

                <?= $datasetInfo['jumlahTree'] ?? 0; ?>

            </div>

        </div>

    </div>



    <!-- FINAL PREDICTION -->
    <div class="rf-info-card">

        <div class="rf-icon bg-warning-soft">

            <i class="material-icons">
                psychology_alt
            </i>

        </div>

        <div>

            <div class="rf-label">
                Final Prediction
            </div>

            <div class="rf-value">

                <?= $finalPrediction; ?>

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

            agar Hasil Random Forest
         lebih valid.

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
            name="run_analysis"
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
            name="reset_analysis"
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

            Feature Importance

        </div>

        <?php if($isAnalysed && !empty($featureImportance)) : ?>

            <?php foreach($featureImportance as $fitur) : ?>

            <?php

            $barClass = "primary";

            if($fitur['nilai'] >= 70)
            {

                $barClass = "success";

            }
            elseif($fitur['nilai'] >= 40)
            {

                $barClass = "warning";

            }
            elseif($fitur['nilai'] <= 20)
            {

                $barClass = "danger";

            }

            ?>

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
                        class="importance-fill <?= $barClass; ?>"
                        style="width:<?= $fitur['nilai']; ?>%;"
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
<!-- RANDOM FOREST PROCESS -->
<!-- ===================================================== -->
<?php if($isAnalysed) : ?>

<?php

$totalVote =
    array_sum($votingResult);

?>

<div class="rf-grid-2 mt-4">

    <!-- ===================================================== -->
<!-- TREE SIMULATION -->
<!-- ===================================================== -->

<style>
/* ===================================== */
/* SCROLLABLE TREE TABLE */
/* ===================================== */
.rf-tree-scroll {
    max-height: 450px; /* tinggi area tabel */
    overflow-y: auto;
    overflow-x: hidden;
    border-radius: 12px;
}

/* Scrollbar modern */
.rf-tree-scroll::-webkit-scrollbar {
    width: 8px;
}

.rf-tree-scroll::-webkit-scrollbar-track {
    background: #f1f5f9;
    border-radius: 10px;
}

.rf-tree-scroll::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 10px;
}

.rf-tree-scroll::-webkit-scrollbar-thumb:hover {
    background: #94a3b8;
}

/* Header tetap saat scroll */
.rf-tree-table thead th {
    position: sticky;
    top: 0;
    background: #fff;
    z-index: 2;
}
</style>

<div class="rf-panel rf-process-panel">

    <div class="rf-section-title">

        <div class="rf-title-icon blue">

            <i class="material-icons">
                account_tree
            </i>

        </div>

        <div>

            <div class="rf-title-main">
                Tree Simulation
            </div>

            <small class="rf-mini-text">
                Hasil prediksi dari setiap Decision Tree.
            </small>

        </div>

    </div>

    <?php if(!empty($treeSimulation)) : ?>

    <!-- SCROLL WRAPPER -->
    <div class="rf-tree-scroll">

        <div class="rf-table-modern">

            <table class="table rf-tree-table">

                <thead>

                    <tr>

                        <th width="70">
                            NO
                        </th>

                        <th>
                            TREE
                        </th>

                        <th class="text-end">
                            HASIL
                        </th>

                    </tr>

                </thead>

                <tbody>

                    <?php foreach($treeSimulation as $index => $tree) : ?>

                    <?php

                    $treeBadge = "primary";

                    if($tree['hasil'] == "Puas")
                    {
                        $treeBadge = "success";
                    }
                    elseif($tree['hasil'] == "Tidak Puas")
                    {
                        $treeBadge = "danger";
                    }

                    ?>

                    <tr>

                        <td class="rf-no">

                            <?= str_pad(($index + 1), 2, "0", STR_PAD_LEFT); ?>

                        </td>

                        <td>

                            <div class="tree-name">

                                <div class="tree-icon-wrap">

                                    <i class="material-icons tree-icon">
                                        device_hub
                                    </i>

                                </div>

                                Tree <?= $tree['tree']; ?>

                            </div>

                        </td>

                        <td class="text-end">

                            <span class="rf-status <?= $treeBadge; ?>">

                                <?= $tree['hasil']; ?>

                            </span>

                        </td>

                    </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    </div>
    <!-- END SCROLL WRAPPER -->

    <div class="tree-footer-info">

        <div>

            <i class="material-icons">
                info
            </i>

            Total Tree:
            <strong><?= count($treeSimulation); ?></strong>

        </div>

        <div>

            Max Depth:
            <strong><?= $datasetInfo['maxDepth'] ?? 0; ?></strong>

        </div>

    </div>

    <?php else : ?>

    <div class="text-center text-muted py-4">

        Tree simulation belum tersedia.

    </div>

    <?php endif; ?>

</div>



    <!-- ===================================================== -->
    <!-- VOTING RESULT -->
    <!-- ===================================================== -->
    <div class="rf-panel rf-process-panel">

        <div class="rf-section-title">

            <div class="rf-title-icon purple">

                <i class="material-icons">
                    how_to_vote
                </i>

            </div>

            <div>

                <div class="rf-title-main">
                    Voting Result
                </div>

                <small class="rf-mini-text">
                    Majority voting dari seluruh Decision Tree.
                </small>

            </div>

        </div>

        <?php if(!empty($votingResult)) : ?>

        <div class="vote-distribution-title">

            DISTRIBUSI VOTE

        </div>

        <div class="vote-header-grid">

            <span>KATEGORI</span>
            <span>JUMLAH</span>
            <span class="text-end">PERSENTASE</span>

        </div>

        <?php foreach($votingResult as $label => $vote) : ?>

        <?php

        $persentase =
            ($totalVote > 0)
            ? round(($vote / $totalVote) * 100)
            : 0;

        $voteClass = "primary";

        if($label == "Puas")
        {

            $voteClass = "success";

        }
        elseif($label == "Tidak Puas")
        {

            $voteClass = "danger";

        }

        ?>

        <div class="vote-modern-item">

            <div class="vote-category">

                <span class="vote-dot <?= $voteClass; ?>"></span>

                <?= $label; ?>

            </div>

            <div class="vote-total">

                <?= $vote; ?> Vote

            </div>

            <div class="vote-progress-wrapper">

                <div class="vote-progress">

                    <div
                        class="vote-progress-fill <?= $voteClass; ?>"
                        style="width:<?= $persentase; ?>%;"
                    ></div>

                </div>

                <div class="vote-percent <?= $voteClass; ?>">

                    <?= $persentase; ?>%

                </div>

            </div>

        </div>

        <?php endforeach; ?>



        <!-- ===================================================== -->
        <!-- FINAL PREDICTION -->
        <!-- ===================================================== -->
        <div class="final-prediction-modern">

            <div class="final-icon">

                <i class="material-icons">
                    emoji_events
                </i>

            </div>

            <div>

                <div class="final-title">

                    FINAL PREDICTION

                </div>

                <div class="final-result">

                    <?= $finalPrediction; ?>

                </div>

                <div class="final-desc">

                    Dihasilkan dari majority voting
                    seluruh Decision Tree.

                </div>

            </div>

        </div>



        <!-- ===================================================== -->
        <!-- KETERANGAN -->
        <!-- ===================================================== -->
        <div class="rf-keterangan">

            <div class="rf-keterangan-title">

                <i class="material-icons">
                    info
                </i>

                Keterangan

            </div>

            <div class="rf-keterangan-text">

                Random Forest menggunakan banyak
                Decision Tree untuk mengurangi
                overfitting dan meningkatkan
                stabilitas prediksi model.

            </div>

        </div>

        <?php else : ?>

        <div class="text-center text-muted py-4">

            Voting result belum tersedia.

        </div>

        <?php endif; ?>

    </div>

</div>

<?php endif; ?>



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

*{
    box-sizing:border-box;
}

body{
    background:#f5f7fb;
    font-family:'Roboto',sans-serif;
    font-size:14px;
    font-weight:400;
    line-height:1.5;
    color:var(--text-main);
    margin:0;
    padding:0;
    overflow-x:hidden;
}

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

.custom-card{
    border:none;
    border-radius:18px;
    background:#ffffff;
    box-shadow:0 6px 18px rgba(0,0,0,0.06);
    overflow:hidden;
}

.custom-alert{
    background:linear-gradient(90deg,#ffb347,#ff9800);
    color:#fff;
    border:none;
    border-radius:12px;
    padding:14px 18px;
    font-size:14px;
    font-weight:500;
}

.custom-scroll{
    overflow-x:auto;
    border-radius:14px;
    scrollbar-width:thin;
    -webkit-overflow-scrolling:touch;
}

.custom-scroll::-webkit-scrollbar{
    height:8px;
}

.custom-scroll::-webkit-scrollbar-thumb{
    background:#d6dceb;
    border-radius:20px;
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

.layout-section{
    margin-top:28px;
}

.layout-card{
    background:#ffffff;
    border-radius:20px;
    padding:30px;
    border:1px solid #e9edf5;
    box-shadow:0 6px 18px rgba(0,0,0,0.05);
    overflow:hidden;
}

.layout-title{
    font-size:18px;
    font-weight:600;
    color:#344767;
    line-height:1.4;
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
    white-space:nowrap;
}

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
    min-height:95px;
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
    line-height:1.4;
    word-break:break-word;
}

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
    align-items:flex-start;
}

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
    justify-content:center;
    gap:10px;
    transition:0.25s ease;
    cursor:pointer;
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
    transform:none;
}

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
    overflow:hidden;
}

.rf-section-title{
    display:flex;
    align-items:center;
    gap:10px;
    font-size:16px;
    font-weight:600;
    color:#344767;
    margin-bottom:18px;
    line-height:1.5;
}

.rf-table{
    width:100%;
}

.rf-table th{
    background:#f5f7fb;
    font-size:13px;
    font-weight:600;
    white-space:nowrap;
}

.rf-table td{
    vertical-align:middle;
    font-size:14px;
}

.rf-status{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    padding:6px 12px;
    border-radius:20px;
    font-size:12px;
    font-weight:600;
    line-height:1.2;
    white-space:nowrap;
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

.importance-item{
    margin-bottom:20px;
}

.importance-item:last-child{
    margin-bottom:0;
}

.importance-label{
    display:flex;
    justify-content:space-between;
    gap:10px;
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
    transition:0.4s ease;
}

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
}

.evaluation-card strong{
    font-size:18px;
    color:#344767;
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
/* TREE SIMULATION */
/* ===================================================== */

.tree-container{
    display:flex;
    flex-direction:column;
    gap:12px;
}

.tree-item{
    display:flex;
    justify-content:space-between;
    align-items:center;
    background:#f8faff;
    border:1px solid #edf1f7;
    border-radius:14px;
    padding:14px 16px;
    transition:0.25s ease;
}

.tree-item:hover{
    transform:translateY(-2px);
    box-shadow:0 6px 14px rgba(0,0,0,0.04);
}

.tree-left{
    display:flex;
    align-items:center;
    gap:10px;
    font-weight:500;
    color:#344767;
}

.tree-icon{
    font-size:20px;
    color:#5b7fff;
}

/* ===================================================== */
/* VOTING RESULT */
/* ===================================================== */

.voting-list{
    display:flex;
    flex-direction:column;
    gap:12px;
}

.vote-item{
    display:flex;
    justify-content:space-between;
    align-items:center;
    background:#f8faff;
    border:1px solid #edf1f7;
    border-radius:14px;
    padding:14px 16px;
    font-size:14px;
}

.final-prediction{
    margin-top:24px;
    background:linear-gradient(135deg,#344767,#5b7fff);
    border-radius:18px;
    padding:24px;
    text-align:center;
    color:#fff;
}

.final-label{
    font-size:13px;
    opacity:0.9;
    margin-bottom:8px;
}

.final-value{
    font-size:24px;
    font-weight:700;
    line-height:1.4;
}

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
    cursor:pointer;
}

#pagination-area button:hover{
    background:#344767;
    color:#fff;
}

#page-info{
    font-size:13px;
    color:#6c757d;
}

/* ===================================================== */
/* RANDOM FOREST MODERN UI */
/* ===================================================== */

.rf-grid-2{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:24px;
}

@media(max-width:991px){

    .rf-grid-2{
        grid-template-columns:1fr;
    }

}

.rf-panel{
    background:#fff;
    border-radius:24px;
    padding:28px;
    border:1px solid #edf2f7;
    box-shadow:0 10px 30px rgba(15,23,42,.05);
}

.rf-section-title{
    display:flex;
    align-items:flex-start;
    gap:16px;
    margin-bottom:24px;
}

.rf-title-icon{
    width:48px;
    height:48px;
    border-radius:14px;
    display:flex;
    align-items:center;
    justify-content:center;
}

.rf-title-icon i{
    color:#fff;
    font-size:22px;
}

.rf-title-icon.blue{
    background:linear-gradient(135deg,#3b82f6,#2563eb);
}

.rf-title-icon.purple{
    background:linear-gradient(135deg,#8b5cf6,#7c3aed);
}

.rf-title-main{
    font-size:22px;
    font-weight:700;
    color:#1e293b;
}

.rf-mini-text{
    color:#64748b;
    font-size:14px;
}

.rf-table-modern{
    border:1px solid #edf2f7;
    border-radius:18px;
    overflow:hidden;
}

.rf-tree-table{
    margin-bottom:0;
}

.rf-tree-table thead{
    background:#f8fafc;
}

.rf-tree-table th{
    padding:18px;
    font-size:13px;
    font-weight:700;
    color:#64748b;
    border:none;
}

.rf-tree-table td{
    padding:18px;
    border-top:1px solid #f1f5f9;
    vertical-align:middle;
}

.rf-no{
    font-weight:700;
    color:#64748b;
}

.tree-name{
    display:flex;
    align-items:center;
    gap:12px;
    font-weight:600;
    color:#334155;
}

.tree-icon-wrap{
    width:34px;
    height:34px;
    border-radius:10px;
    background:#eef4ff;
    display:flex;
    align-items:center;
    justify-content:center;
}

.tree-icon{
    color:#3b82f6;
    font-size:18px;
}

.rf-status{
    padding:8px 14px;
    border-radius:30px;
    font-size:13px;
    font-weight:700;
    display:inline-block;
}

.rf-status.primary{
    background:#e8f0ff;
    color:#2563eb;
}

.rf-status.success{
    background:#dcfce7;
    color:#16a34a;
}

.rf-status.warning{
    background:#fef3c7;
    color:#d97706;
}

.rf-status.danger{
    background:#fee2e2;
    color:#dc2626;
}

.tree-footer-info{
    margin-top:18px;
    background:#f8fafc;
    border-radius:16px;
    padding:16px 20px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    color:#475569;
    font-size:14px;
}

.tree-footer-info i{
    font-size:18px;
    margin-right:5px;
    color:#3b82f6;
}

.vote-distribution-title{
    background:#f8fafc;
    padding:12px 16px;
    border-radius:12px;
    font-size:13px;
    font-weight:700;
    color:#2563eb;
    margin-bottom:20px;
}

.vote-header-grid{
    display:grid;
    grid-template-columns:1.2fr .8fr 1fr;
    font-size:13px;
    font-weight:700;
    color:#64748b;
    margin-bottom:16px;
    padding:0 6px;
}

.vote-modern-item{
    display:grid;
    grid-template-columns:1.2fr .8fr 1fr;
    align-items:center;
    gap:14px;
    padding:18px 6px;
    border-bottom:1px solid #f1f5f9;
}

.vote-category{
    display:flex;
    align-items:center;
    gap:10px;
    font-weight:600;
    color:#334155;
}

.vote-dot{
    width:12px;
    height:12px;
    border-radius:50%;
    display:inline-block;
}

.vote-dot.primary{
    background:#2563eb;
}

.vote-dot.success{
    background:#16a34a;
}

.vote-dot.warning{
    background:#f59e0b;
}

.vote-dot.danger{
    background:#ef4444;
}

.vote-total{
    font-weight:700;
    color:#0f172a;
}

.vote-progress-wrapper{
    display:flex;
    align-items:center;
    gap:12px;
}

.vote-progress{
    flex:1;
    height:10px;
    background:#e5e7eb;
    border-radius:30px;
    overflow:hidden;
}

.vote-progress-fill{
    height:100%;
    border-radius:30px;
}

.vote-progress-fill.primary{
    background:#2563eb;
}

.vote-progress-fill.success{
    background:#16a34a;
}

.vote-progress-fill.warning{
    background:#f59e0b;
}

.vote-progress-fill.danger{
    background:#ef4444;
}

.vote-percent{
    font-size:14px;
    font-weight:700;
    min-width:45px;
    text-align:right;
}

.vote-percent.primary{
    color:#2563eb;
}

.vote-percent.success{
    color:#16a34a;
}

.vote-percent.warning{
    color:#f59e0b;
}

.vote-percent.danger{
    color:#ef4444;
}

.final-prediction-modern{
    margin-top:28px;
    padding:26px;
    border-radius:22px;
    background:linear-gradient(135deg,#ecfdf5,#f0fdf4);
    border:1px solid #bbf7d0;
    display:flex;
    align-items:center;
    gap:20px;
}

.final-icon{
    width:85px;
    height:85px;
    border-radius:50%;
    background:#d1fae5;
    display:flex;
    align-items:center;
    justify-content:center;
}

.final-icon i{
    color:#16a34a;
    font-size:40px;
}

.final-title{
    font-size:14px;
    font-weight:700;
    color:#16a34a;
    margin-bottom:6px;
}

.final-result{
    font-size:42px;
    font-weight:800;
    color:#166534;
    line-height:1;
    margin-bottom:10px;
}

.final-desc{
    color:#475569;
    font-size:15px;
}

.rf-keterangan{
    margin-top:24px;
    border-radius:18px;
    padding:22px;
    background:#f8fafc;
    border:1px solid #dbeafe;
}

.rf-keterangan-title{
    display:flex;
    align-items:center;
    gap:8px;
    font-size:16px;
    font-weight:700;
    color:#1e3a8a;
    margin-bottom:10px;
}

.rf-keterangan-title i{
    color:#2563eb;
}

.rf-keterangan-text{
    color:#475569;
    line-height:1.7;
}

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

    .rf-warning{
        flex-direction:column;
    }

    .rf-info-card{
        padding:18px;
    }

    .tree-item,
    .vote-item{
        flex-direction:column;
        align-items:flex-start;
        gap:10px;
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

    if(rows.length <= 0)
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

    const totalPages =
        Math.ceil(rows.length / rowsPerPage);

    /*
    =====================================================
    FUNCTION SHOW PAGE
    =====================================================
    */

    function showPage(page)
    {

        /*
        =====================================================
        VALIDASI TOTAL PAGE
        =====================================================
        */

        if(totalPages <= 0)
        {

            pageInfo.innerHTML =
                "Tidak ada data";

            prevBtn.disabled = true;
            nextBtn.disabled = true;

            return;

        }

        /*
        =====================================================
        BATASI PAGE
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

            row.style.display =
                (index >= start && index < end)
                ? ""
                : "none";

        });

        /*
        =====================================================
        UPDATE INFO
        =====================================================
        */

        pageInfo.innerHTML =
            `Menampilkan ${start + 1} - ${Math.min(end, rows.length)} dari ${rows.length} data`;

        /*
        =====================================================
        UPDATE BUTTON
        =====================================================
        */

        prevBtn.disabled =
            (page === 1);

        nextBtn.disabled =
            (page === totalPages);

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
    PREV BUTTON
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
    LOAD HALAMAN PERTAMA
    =====================================================
    */
    showPage(1);

});

</script>