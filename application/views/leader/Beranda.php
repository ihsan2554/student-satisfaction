<?php
// ======================================================
// AMBIL DATA UNTUK CHART
// ======================================================
$koneksi = new mysqli("localhost", "root", "", "db_production");

$query_chart = $koneksi->query("
    SELECT 
        p.plan_name,
        p.qty_target,
        f.total_finished
    FROM planning p
    LEFT JOIN finished_report f 
        ON p.id_project = f.id_project
    ORDER BY p.id_project ASC
");

$labels = [];
$target = [];
$finished_chart = [];

while ($row = $query_chart->fetch_assoc()) {
    $labels[]          = $row['plan_name'];
    $target[]          = $row['qty_target'];
    $finished_chart[]  = $row['total_finished'];
}

// ======================================================
// INFO MAX & MIN
// ======================================================
$max_target    = !empty($target) ? max($target) : 0;
$min_target    = !empty($target) ? min($target) : 0;

$max_finished  = !empty($finished_chart) ? max($finished_chart) : 0;
$min_finished  = !empty($finished_chart) ? min($finished_chart) : 0;

$label_max_target   = $labels[array_search($max_target, $target)] ?? '-';
$label_min_target   = $labels[array_search($min_target, $target)] ?? '-';

$label_max_finished = $labels[array_search($max_finished, $finished_chart)] ?? '-';
$label_min_finished = $labels[array_search($min_finished, $finished_chart)] ?? '-';

// ======================================================
// CONVERT JSON UNTUK CHART JS
// ======================================================
$labels_json   = json_encode($labels);
$target_json   = json_encode($target);
$finished_json = json_encode($finished_chart);
?>



<!-- ====================================================== -->
<!-- NAVBAR -->
<!-- ====================================================== -->
<nav class="navbar navbar-main navbar-expand-lg px-0 mx-4 shadow-none border-radius-xl align-items-center"
     id="navbarBlur"
     navbar-scroll="true">

    <div class="container-fluid py-2 px-3 d-flex justify-content-between align-items-center">

        <!-- LEFT -->
        <div class="d-flex flex-column">

            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0">

                    <li class="breadcrumb-item text-sm">
                        <a class="opacity-5 text-dark" href="javascript:;">
                            Pages
                        </a>
                    </li>

                    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">
                        Dashboard
                    </li>

                </ol>
            </nav>

            <h6 class="font-weight-bolder mb-0">
                Dashboard Monitoring
            </h6>

        </div>

        <!-- RIGHT -->
        <div class="d-flex align-items-center gap-3">

            <h6 class="text-sm font-weight-bolder mb-0 me-3">
                Sistem Monitoring Kepuasan Mahasiswa
            </h6>

            <a href="<?= site_url('leader/logout'); ?>"
               class="btn gradient-dark mb-0 d-flex align-items-center">

                Logout
                <i class="material-icons ms-1">arrow_forward</i>

            </a>

        </div>

    </div>
</nav>



<!-- ====================================================== -->
<!-- STYLE -->
<!-- ====================================================== -->
<style>

.navbar-main{
    height:80px !important;
    display:flex;
    align-items:center;
}

/* CAROUSEL */
.carousel-fade .carousel-item{
    opacity:0;
    transition:opacity 1.5s ease-in-out;
}

.carousel-fade .carousel-item.active{
    opacity:1;
}

#dashboardCarousel{
    border-radius:15px;
    overflow:hidden;
    box-shadow:0 4px 12px rgba(0,0,0,0.15);
    margin:0 15px 30px 15px;
}

#dashboardCarousel .carousel-inner img{
    width:100%;
    height:350px;
    object-fit:cover;
}

/* INDICATOR */
.carousel-indicators li{
    width:12px;
    height:12px;
    border-radius:50%;
    background:#aaa;
}

.carousel-indicators .active{
    background:#dbd9d9ff;
    transform:scale(1.2);
}

/* CARD */
.card.card-stats{
    min-height:160px;
    border-radius:12px;
    box-shadow:0 3px 10px rgba(0,0,0,0.1);
    transition:0.2s;
}

.card.card-stats:hover{
    transform:translateY(-5px);
}

/* CHART */
canvas{
    width:100% !important;
    max-height:380px;
}

.chart-scroll{
    overflow-x:auto;
    white-space:nowrap;
}

.chart-wrapper{
    width:1600px;
}

.navbar-main{
    height:80px !important;
    display:flex;
    align-items:center;
}

/* CAROUSEL */
.carousel-fade .carousel-item{
    opacity:0;
    transition:opacity 1.5s ease-in-out;
}

.carousel-fade .carousel-item.active{
    opacity:1;
}

#dashboardCarousel{
    border-radius:15px;
    overflow:hidden;
    box-shadow:0 4px 12px rgba(0,0,0,0.15);
    margin:0 15px 30px 15px;
}

#dashboardCarousel .carousel-inner img{
    width:100%;
    height:350px;
    object-fit:cover;
}

/* INDICATOR */
.carousel-indicators li{
    width:12px;
    height:12px;
    border-radius:50%;
    background:#aaa;
}

.carousel-indicators .active{
    background:#dbd9d9ff;
    transform:scale(1.2);
}

/* CARD */
.card.card-stats{
    min-height:160px;
    border-radius:12px;
    box-shadow:0 3px 10px rgba(0,0,0,0.1);
    transition:0.2s;
}

.card.card-stats:hover{
    transform:translateY(-5px);
}

/* ==========================================
   DASHBOARD CARD TEXT
========================================== */

.card-stats .card-category{
    font-size:15px !important;
    font-weight:500;
}

.card-stats .card-title{
    font-size:20px !important;
    line-height:1.3;
    font-weight:700;
    word-break:break-word;
    margin-top:10px;
    min-height:52px;
}

/* CHART */
canvas{
    width:100% !important;
    max-height:380px;
}

.chart-scroll{
    overflow-x:auto;
    white-space:nowrap;
}

.chart-wrapper{
    width:1600px;
}

</style>



<!-- ====================================================== -->
<!-- CAROUSEL -->
<!-- ====================================================== -->
<div id="dashboardCarousel"
     class="carousel slide carousel-fade mb-4"
     data-ride="carousel"
     data-interval="4000">

    <!-- INDICATOR -->
    <ol class="carousel-indicators custom-indicators">

        <li data-target="#dashboardCarousel"
            data-slide-to="0"
            class="active">
        </li>

        <li data-target="#dashboardCarousel"
            data-slide-to="1">
        </li>

        <li data-target="#dashboardCarousel"
            data-slide-to="2">
        </li>

    </ol>

    <!-- IMAGE -->
    <div class="carousel-inner">

        <div class="carousel-item active">
            <img class="d-block w-100"
                 src="https://blogger.googleusercontent.com/img/b/R29vZ2xl/AVvXsEh4LdRIdL6JxX529ST69OxJDCBdfR7ANjppNEd2fovmUSLi6szuKI_wnhK5zBuJRvDqdsOPgMkHeNxQiJh2Ph65vcJ4R94RW_ERztABJQaqRmEVsIyqbigcP6DIh9-Wy15iG1w5e6VwN-fJXXKEJynd7BlaLGXKfGnw_9fxYeEjkqPNq0Z_51zin-_jVsih/s1536/a22.png">
        </div>

        <div class="carousel-item">
            <img class="d-block w-100"
                 src="https://blogger.googleusercontent.com/img/b/R29vZ2xl/AVvXsEiNnB5fghqnQe1S_qJdCssxBRJ1KPdDxaP7XeyfWQRGPwbUhrB30QdH9GkfBIiIydRv1ICExBnt2d57i0Zt4Bk6FXt4BfBiG4Y6gzZAX3ssOLrRyAED6a-P1RAIha5so219mmlYhHg1h0w6cn895qfGN12sbQyiF9DIo7EkzSyI-0PvtGpzYeZ7B9ZHYvhF/s1536/a2.png">
        </div>

        <div class="carousel-item">
            <img class="d-block w-100"
                 src="https://blogger.googleusercontent.com/img/b/R29vZ2xl/AVvXsEhscD2N-V-YE73XrVxykxbYc4ZSu7btoE5seZqR2I2h-OW7KKs7XPU6v7CLs69kIfJkpIyscE3vJG3MQ9NnQLddHNZvSB2wh2annPSE0PjqiYZVbiPm_ySSrHUUb_pIzbxH6jeIC9c8T3eHme5kPEkqPpc_0L7FxNCqMDA3AquAN6t3KmZECxEXJe5yDiPp/s1536/a222.png">
        </div>

    </div>

    <!-- BUTTON -->
    <a class="carousel-control-prev"
       href="#dashboardCarousel"
       role="button"
       data-slide="prev">

        <span class="carousel-control-prev-icon"></span>

    </a>

    <a class="carousel-control-next"
       href="#dashboardCarousel"
       role="button"
       data-slide="next">

        <span class="carousel-control-next-icon"></span>

    </a>

</div>



<!-- ====================================================== -->
<!-- CONTENT -->
<!-- ====================================================== -->
<div class="content">
<div class="container-fluid">



<?php

if(session_status() == PHP_SESSION_NONE)
{
    session_start();
}

/*
=====================================================
TINGKAT KEPUASAN
=====================================================
*/

$avgKetidakpuasan =
    $_SESSION['planning_result']['avgKetidakpuasan']
    ?? 0;

$tingkatKepuasan =
    100 - $avgKetidakpuasan;


/*
=====================================================
ANALISIS FASILITAS
=====================================================
*/

$analisisFasilitas =
    $_SESSION['planning_result']['analisisFasilitas']
    ?? [];


/*
=====================================================
FASILITAS PRIORITAS UTAMA
=====================================================
*/

$fasilitasUtama = '-';

if(!empty($analisisFasilitas))
{
    $fasilitasUtama =
        $analisisFasilitas[0]['fasilitas']
        ?? '-';
}


/*
=====================================================
PRIORITAS PERBAIKAN
=====================================================
*/

$prioritasPerbaikan = '-';

if(!empty($analisisFasilitas))
{
    $prioritasPerbaikan =
        $analisisFasilitas[0]['prioritas']
        ?? '-';
}


/*
=====================================================
MODEL TERBAIK
=====================================================
*/

$modelTerbaik =
    $_SESSION['planning_result']['bestModel']
    ?? $_SESSION['best_model']
    ?? '-';

?>

<!-- ====================================================== -->
<!-- CARD -->
<!-- ====================================================== -->

<div class="row pb-3">

    <!-- TINGKAT KEPUASAN -->
    <div class="col-lg-3 col-md-6 col-sm-6">

        <div class="card card-stats">

            <div class="card-header card-header-success card-header-icon">

                <div class="card-icon">
                    <i class="material-icons">sentiment_satisfied</i>
                </div>

                <p class="card-category">
                    Tingkat Kepuasan
                </p>

                <h3 class="card-title">
                    <?= number_format($tingkatKepuasan, 2); ?>%
                </h3>

            </div>

        </div>

    </div>


    <!-- FASILITAS PRIORITAS UTAMA -->
    <div class="col-lg-3 col-md-6 col-sm-6">

        <div class="card card-stats">

            <div class="card-header card-header-warning card-header-icon">

                <div class="card-icon">
                    <i class="material-icons">engineering</i>
                </div>

                <p class="card-category">
                    Fasilitas Prioritas Utama
                </p>

                <h3 class="card-title">
                    <?= $fasilitasUtama; ?>
                </h3>

            </div>

        </div>

    </div>


    <!-- PRIORITAS PERBAIKAN -->
    <div class="col-lg-3 col-md-6 col-sm-6">

        <div class="card card-stats">

            <div class="card-header card-header-danger card-header-icon">

                <div class="card-icon">
                    <i class="material-icons">priority_high</i>
                </div>

                <p class="card-category">
                    Prioritas Perbaikan
                </p>

                <h3 class="card-title">
                    <?= $prioritasPerbaikan; ?>
                </h3>

            </div>

        </div>

    </div>


    <!-- MODEL TERBAIK -->
    <div class="col-lg-3 col-md-6 col-sm-6">

        <div class="card card-stats">

            <div class="card-header card-header-info card-header-icon">

                <div class="card-icon">
                    <i class="material-icons">psychology</i>
                </div>

                <p class="card-category">
                    Model Terbaik
                </p>

                <h3 class="card-title">
                    <?= $modelTerbaik; ?>
                </h3>

            </div>

        </div>

    </div>

</div>


<?php

$chartLabels = [];
$chartValues = [];

if(!empty($_SESSION['planning_result']['analisisFasilitas']))
{
    foreach($_SESSION['planning_result']['analisisFasilitas'] as $item)
    {
        $chartLabels[] = $item['fasilitas'];

        $chartValues[] = $item['tingkatKetidakpuasan'];
    }
}

?>

<script>

const chartLabels =
<?= json_encode($chartLabels); ?>;

const chartValues =
<?= json_encode($chartValues); ?>;

</script>

<!-- ====================================================== -->
<!-- CHART -->
<!-- ====================================================== -->
<div class="row mt-3">

    <div class="col-lg-12">

        <div class="card">

            <!-- HEADER -->
            <div class="card-header card-header-info py-2">

                <h4 class="card-title mb-0">
                    Grafik Analisis Kepuasan Fasilitas
                </h4>

                <p class="card-category mb-0">
                    Hasil Evaluasi Kepuasan Mahasiswa
                </p>

            </div>

            <!-- INFO ANALISIS -->
            <div class="card-body py-2">

                <div class="row">

                    <div class="col-md-4 col-12">

                        <small class="text-muted">
                            Total Fasilitas Dianalisis
                        </small>

                        <br>

                        <strong>
                            <?= $_SESSION['planning_result']['totalFasilitas'] ?? 0; ?>
                        </strong>

                    </div>

                    <div class="col-md-4 col-12">

                        <small class="text-muted">
                            Tingkat Kepuasan
                        </small>

                        <br>

                        <strong>
                            <?= number_format(
                                100 - ($_SESSION['planning_result']['avgKetidakpuasan'] ?? 0),
                                2
                            ); ?>%
                        </strong>

                    </div>

                    <div class="col-md-4 col-12">

                        <small class="text-muted">
                            Model Terbaik
                        </small>

                        <br>

                        <strong>
                            <?= $_SESSION['planning_result']['bestModel'] ?? '-'; ?>
                        </strong>

                    </div>

                </div>

            </div>

            <!-- CANVAS -->
            <div class="card-body pt-0 pb-3 chart-scroll">

                <div class="chart-wrapper">

                    <canvas
                        id="chartKepuasan"
                        style="height:400px;">
                    </canvas>

                </div>

            </div>

        </div>

    </div>

</div>


<!-- ====================================================== -->
<!-- TABLE -->
<!-- ====================================================== -->
<div class="row mt-4">

    <!-- FASILITAS DENGAN KEPUASAN TERENDAH -->
<div class="col-lg-6 col-md-12">

    <div class="card">

        <div class="card-header card-header-rose pb-0">

            <h4 class="card-title">
                Fasilitas dengan Kepuasan Terendah
            </h4>

        </div>

        <div class="card-body table-responsive pt-0">

            <table class="table table-hover">

                <thead class="text-rose">

                    <tr>
                        <th>No</th>
                        <th>Fasilitas</th>
                        <th>Ketidakpuasan (%)</th>
                        <th>Kategori</th>
                    </tr>

                </thead>

                <tbody>

                <?php

                $analisisFasilitas =
                    $_SESSION['planning_result']['analisisFasilitas']
                    ?? [];

                if(!empty($analisisFasilitas)) :

                    $i = 1;

                    foreach($analisisFasilitas as $item) :

                ?>

                    <tr>

                        <td><?= $i++; ?></td>

                        <td>
                            <?= $item['fasilitas'] ?? '-'; ?>
                        </td>

                        <td>
                            <?= number_format(
                                $item['tingkatKetidakpuasan'] ?? 0,
                                2
                            ); ?>%
                        </td>

                        <td>
                            <?= $item['kategori'] ?? '-'; ?>
                        </td>

                    </tr>

                <?php

                    endforeach;

                else :

                ?>

                    <tr>

                        <td colspan="4" class="text-center">
                            Belum ada data analisis
                        </td>

                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>



   <!-- DAFTAR PRIORITAS PERBAIKAN -->
<div class="col-lg-6 col-md-12">

    <div class="card">

        <div class="card-header card-header-warning pb-0">

            <h4 class="card-title">
                Daftar Prioritas Perbaikan
            </h4>

        </div>

        <div class="card-body table-responsive pt-0">

            <table class="table table-hover">

                <thead class="text-warning">

                    <tr>
                        <th>No</th>
                        <th>Fasilitas</th>
                        <th>Prioritas</th>
                        <th>Priority Score</th>
                    </tr>

                </thead>

                <tbody>

                <?php

                $analisisFasilitas =
                    $_SESSION['planning_result']['analisisFasilitas']
                    ?? [];

                if(!empty($analisisFasilitas)) :

                    $i = 1;

                    foreach($analisisFasilitas as $item) :

                ?>

                    <tr>

                        <td><?= $i++; ?></td>

                        <td>
                            <?= $item['fasilitas']; ?>
                        </td>

                        <td>
                            <?= $item['prioritas']; ?>
                        </td>

                        <td>
                            <?= $item['priorityScore']; ?>
                        </td>

                    </tr>

                <?php

                    endforeach;

                else :

                ?>

                    <tr>

                        <td colspan="4" class="text-center">
                            Belum ada data analisis
                        </td>

                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>


<!-- ====================================================== -->
<!-- CHART JS -->
<!-- ====================================================== -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const ctx =
document.getElementById('chartKepuasan');

new Chart(ctx, {

    type: 'bar',

    data: {

        labels: chartLabels,

        datasets: [{

            label: 'Tingkat Ketidakpuasan (%)',

            data: chartValues,

           backgroundColor: 'rgba(59,130,246,0.6)',
borderColor: 'rgba(59,130,246,1)',
borderWidth: 1

        }]

    },

    options: {

        responsive: true,

        maintainAspectRatio: false,

        scales: {

            y: {

                beginAtZero: true,

                max: 100,

                title: {

                    display: true,

                    text: 'Persentase (%)'

                }

            }

        },

        plugins: {

            legend: {

                position: 'top'

            }

        }

    }

});

</script>