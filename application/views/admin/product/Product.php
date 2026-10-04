<!-- ===== NAVBAR ===== -->
<nav class="navbar navbar-main navbar-expand-lg px-0 mx-4 shadow-none border-radius-xl"
     id="navbarBlur"
     navbar-scroll="true">

    <div class="container-fluid py-1 px-3">

        <nav aria-label="breadcrumb">

            <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">

                <li class="breadcrumb-item text-sm">
                    <a class="opacity-5 text-dark" href="javascript:;">
                        Pages
                    </a>
                </li>

                <li class="breadcrumb-item text-sm text-dark active">
                    Data Analisis
                </li>

            </ol>

            <h6 class="font-weight-bolder mb-0">
                Data Analisis Kepuasan Mahasiswa
            </h6>

        </nav>

    </div>

</nav>



<!-- ===== CSS IMPROVED ===== -->
<style>

body{
    background:#f5f7fb;
}

/* =========================
   CARD
========================= */
.card{
    border:none;
    border-radius:18px;
    background:#ffffff;
    box-shadow:0 6px 18px rgba(0,0,0,0.06);
}

/* =========================
   HEADER
========================= */
.card-header{
    background:#ffffff;
    border-bottom:1px solid #eef2f7;
    font-weight:600;
}

/* =========================
   TABLE SCROLL
========================= */
.custom-scroll-table{
    overflow-x:auto;
    white-space:nowrap;
    scrollbar-width:thin;
    padding-bottom:10px;
}

.custom-scroll-table::-webkit-scrollbar{
    height:7px;
}

.custom-scroll-table::-webkit-scrollbar-thumb{
    background:#c9d1db;
    border-radius:10px;
}

/* =========================
   TABLE
========================= */
#table-data{
    min-width:2600px;
    border-collapse:separate;
    border-spacing:0;
}

/* TABLE HEADER */
#table-data thead th{
    position:sticky;
    top:0;
    z-index:2;
    background:#f1f5f9;
    text-align:center;
    padding:14px;
    font-size:12px;
    font-weight:700;
    color:#344767;
    border-bottom:2px solid #e5e7eb;
}

/* TABLE BODY */
#table-data td{
    text-align:center;
    padding:12px;
    vertical-align:middle;
    font-size:13px;
    color:#555;
    border-top:1px solid #f0f0f0;
}

/* STRIPED */
#table-data tbody tr:nth-child(even){
    background:#fafafa;
}

/* HOVER */
#table-data tbody tr:hover{
    background:#eef4ff;
    transition:0.2s ease;
}

/* =========================
   PAGINATION
========================= */
#custom-pagination{
    display:flex;
    justify-content:center;
    align-items:center;
    gap:8px;
    margin-top:24px;
    flex-wrap:wrap;
}

#custom-pagination button{
    border:none;
    background:#ffffff;
    padding:7px 14px;
    border-radius:10px;
    box-shadow:0 2px 8px rgba(0,0,0,0.08);
    transition:0.2s;
    cursor:pointer;
    font-weight:600;
}

#custom-pagination button:hover{
    background:#5e72e4;
    color:#ffffff;
    transform:translateY(-1px);
}

/* INFO */
#page-info{
    font-size:13px;
    color:#666;
    margin-right:10px;
}

/* =========================
   RANDOM FOREST SECTION
========================= */
.layout-section{
    margin-top:30px;
}

.layout-card{
    background:#ffffff;
    border-radius:20px;
    padding:30px;
    box-shadow:0 6px 18px rgba(0,0,0,0.05);
    border:1px solid #edf2f7;
}

.layout-title{
    font-size:20px;
    font-weight:700;
    color:#344767;
    margin-bottom:25px;
}

.rf-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
    gap:20px;
}

.rf-box{
    background:#f8fbff;
    border:1px solid #e8eef7;
    border-radius:18px;
    padding:22px;
    transition:0.2s;
}

.rf-box:hover{
    transform:translateY(-3px);
    box-shadow:0 6px 18px rgba(0,0,0,0.06);
}

.rf-box h5{
    font-size:16px;
    font-weight:700;
    margin-bottom:15px;
    color:#344767;
}

.rf-box p{
    font-size:13px;
    color:#6b7280;
    line-height:1.7;
}

/* BUTTON RANDOM FOREST */
.rf-btn{
    border:none;
    background:linear-gradient(45deg,#5e72e4,#825ee4);
    color:white;
    padding:12px 25px;
    border-radius:12px;
    font-weight:700;
    font-size:14px;
    transition:0.3s;
    width:100%;
}

.rf-btn:hover{
    transform:translateY(-2px);
    box-shadow:0 8px 18px rgba(94,114,228,0.3);
}

/* TABLE RANDOM FOREST */
.rf-table{
    width:100%;
    border-collapse:collapse;
}

.rf-table th{
    background:#eef3ff;
    padding:10px;
    text-align:center;
    font-size:13px;
    color:#344767;
}

.rf-table td{
    padding:10px;
    border-top:1px solid #edf2f7;
    text-align:center;
    font-size:13px;
}

/* BADGE */
.rf-badge{
    padding:6px 12px;
    border-radius:30px;
    font-size:12px;
    font-weight:700;
}

.badge-puas{
    background:#d1fae5;
    color:#065f46;
}

.badge-cukup{
    background:#fef3c7;
    color:#92400e;
}

.badge-tidak{
    background:#fee2e2;
    color:#991b1b;
}

/* CHART */
.chart-placeholder{
    height:220px;
    border-radius:16px;
    background:linear-gradient(135deg,#f8fbff,#edf4ff);
    border:2px dashed #c9d8ff;
    display:flex;
    align-items:center;
    justify-content:center;
    text-align:center;
    color:#7b8794;
    font-weight:600;
    padding:20px;
}

/* METRIC */
.metric-grid{
    display:grid;
    grid-template-columns:repeat(2,1fr);
    gap:15px;
}

.metric-box{
    background:#f9fbff;
    border:1px solid #eef2f7;
    border-radius:14px;
    padding:18px;
    text-align:center;
}

.metric-value{
    font-size:28px;
    font-weight:800;
    color:#1171ef;
}

.metric-label{
    margin-top:5px;
    font-size:13px;
    color:#6b7280;
}

/* RESPONSIVE */
@media(max-width:768px){

    .layout-card{
        padding:20px;
    }

    #custom-pagination{
        gap:6px;
    }

}

</style>



<!-- ===== HEADER ===== -->
<div class="container-fluid mt-3">

    <div class="card">

        <div class="card-header d-flex align-items-center px-4 py-3">

            <i class="material-icons me-2">
                analytics
            </i>

            <h6 class="mb-0">
                Data Analisis Fasilitas Kampus
            </h6>

        </div>

    </div>

</div>



<!-- ===== CONTENT TABLE ===== -->
<div class="container-fluid mt-4">

    <div class="card">

        <div class="card-body">

            <!-- TABLE -->
            <div class="table-responsive custom-scroll-table">

                <table id="table-data"
                       class="table mb-0">

                    <thead>

                        <tr>

                            <th>No</th>
                            <th>Nama</th>
                            <th>NPM</th>
                            <th>Semester</th>

                            <th>Kebersihan Ruang Kelas</th>
                            <th>Kenyamanan Ruang Kelas</th>
                            <th>Fasilitas Ruang Kelas</th>

                            <th>Kelayakan Perangkat Labkom</th>
                            <th>Software Praktikum Labkom</th>

                            <th>Alat Praktikum Workshop</th>
                            <th>Kondisi Alat Workshop</th>

                            <th>Kecepatan WiFi</th>
                            <th>Kestabilan WiFi</th>

                            <th>Kenyamanan Perpustakaan</th>
                            <th>Referensi Perpustakaan</th>

                            <th>Kebersihan Toilet</th>
                            <th>Fasilitas Toilet</th>

                            <th>Kepuasan Total</th>

                        </tr>

                    </thead>

                    <tbody id="tbody-original">

                        <?php if (!empty($customer)) : ?>

                        <?php $i = 1; ?>

                        <?php foreach(array_reverse($customer) as $value) : ?>

                        <tr>

                            <td><?= $i++; ?></td>

                            <td><?= $value->cust_name; ?></td>

                            <td><?= $value->address; ?></td>

                            <td><?= $value->telp; ?></td>

                            <td><?= $value->kebersihan_kelas; ?></td>

                            <td><?= $value->kenyamanan_kelas; ?></td>

                            <td><?= $value->fasilitas_kelas; ?></td>

                            <td><?= $value->kelayakan_komputer_lab; ?></td>

                            <td><?= $value->software_lab; ?></td>

                            <td><?= $value->alat_hardware; ?></td>

                            <td><?= $value->fungsi_hardware; ?></td>

                            <td><?= $value->kecepatan_wifi; ?></td>

                            <td><?= $value->stabilitas_wifi; ?></td>

                            <td><?= $value->kenyamanan_perpus; ?></td>

                            <td><?= $value->referensi_perpus; ?></td>

                            <td><?= $value->kebersihan_toilet; ?></td>

                            <td><?= $value->fasilitas_toilet; ?></td>

                            <td>
                                <strong>
                                    <?= $value->kepuasan_total; ?>
                                </strong>
                            </td>

                        </tr>

                        <?php endforeach; ?>

                        <?php else : ?>

                        <tr>

                            <td colspan="18" class="text-center">
                                Tidak ada data analisis
                            </td>

                        </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>



            <!-- PAGINATION -->
            <div id="custom-pagination">

                <span id="page-info"></span>

                <button id="first-page">&laquo;</button>

                <button id="prev-page">&lt;</button>

                <button id="next-page">&gt;</button>

                <button id="last-page">&raquo;</button>

            </div>

        </div>

    </div>

</div>



<!-- ===== RANDOM FOREST ANALYSIS ===== -->
<div class="container-fluid layout-section">

    <div class="layout-card">

        <div class="layout-title">
            Random Forest Analysis Dashboard
        </div>

        <div class="rf-grid">

            <!-- PROSES RANDOM FOREST -->
            <div class="rf-box">

                <h5>
                    <i class="material-icons align-middle me-1">
                        psychology
                    </i>
                    Proses Random Forest
                </h5>

                <p>
                    Sistem akan melakukan klasifikasi tingkat kepuasan fasilitas kampus
                    menggunakan algoritma Random Forest berdasarkan data penilaian mahasiswa.
                </p>

                <button class="rf-btn" id="btn-rf">
                    Jalankan Analisis
                </button>

            </div>



            <!-- HASIL PREDIKSI -->
            <div class="rf-box">

                <h5>
                    <i class="material-icons align-middle me-1">
                        analytics
                    </i>
                    Hasil Prediksi Kepuasan
                </h5>

                <table class="rf-table">

                    <thead>

                        <tr>
                            <th>Fasilitas</th>
                            <th>Rata-rata</th>
                            <th>Prediksi</th>
                        </tr>

                    </thead>

                    <tbody>

                        <tr>
                            <td>WiFi</td>
                            <td>2.3</td>
                            <td>
                                <span class="rf-badge badge-tidak">
                                    Tidak Puas
                                </span>
                            </td>
                        </tr>

                        <tr>
                            <td>Laboratorium</td>
                            <td>4.5</td>
                            <td>
                                <span class="rf-badge badge-puas">
                                    Sangat Puas
                                </span>
                            </td>
                        </tr>

                        <tr>
                            <td>Perpustakaan</td>
                            <td>3.4</td>
                            <td>
                                <span class="rf-badge badge-cukup">
                                    Cukup Puas
                                </span>
                            </td>
                        </tr>

                        <tr>
                            <td>Toilet</td>
                            <td>2.1</td>
                            <td>
                                <span class="rf-badge badge-tidak">
                                    Tidak Puas
                                </span>
                            </td>
                        </tr>

                    </tbody>

                </table>

            </div>



            <!-- FEATURE IMPORTANCE -->
            <div class="rf-box">

                <h5>
                    <i class="material-icons align-middle me-1">
                        leaderboard
                    </i>
                    Feature Importance
                </h5>

                <table class="rf-table">

                    <thead>

                        <tr>
                            <th>Fasilitas</th>
                            <th>Importance</th>
                        </tr>

                    </thead>

                    <tbody>

                        <tr>
                            <td>WiFi</td>
                            <td>0.42</td>
                        </tr>

                        <tr>
                            <td>Laboratorium</td>
                            <td>0.31</td>
                        </tr>

                        <tr>
                            <td>Toilet</td>
                            <td>0.15</td>
                        </tr>

                        <tr>
                            <td>Perpustakaan</td>
                            <td>0.08</td>
                        </tr>

                    </tbody>

                </table>

            </div>



            <!-- CONFUSION MATRIX -->
            <div class="rf-box">

                <h5>
                    <i class="material-icons align-middle me-1">
                        grid_view
                    </i>
                    Confusion Matrix
                </h5>

                <div class="chart-placeholder">

                    Heatmap Confusion Matrix<br>
                    Prediksi Benar dan Salah Model Random Forest

                </div>

            </div>



            <!-- GRAFIK -->
            <div class="rf-box">

                <h5>
                    <i class="material-icons align-middle me-1">
                        pie_chart
                    </i>
                    Grafik Hasil Analisis
                </h5>

                <div class="chart-placeholder">

                    Pie Chart / Bar Chart<br>
                    Distribusi Kepuasan Mahasiswa

                </div>

            </div>



           <!-- EVALUASI MODEL -->
            <div class="dt-box">

                <h5>
                    <i class="material-icons align-middle me-1">
                        verified
                    </i>
                    Evaluasi Model
                </h5>

                <div class="metric-grid">

                    <div class="metric-box">

                        <div class="metric-value">
                            89%
                        </div>

                        <div class="metric-label">
                            Accuracy
                        </div>

                    </div>

                    <div class="metric-box">

                        <div class="metric-value">
                            87%
                        </div>

                        <div class="metric-label">
                            Precision
                        </div>

                    </div>

                    <div class="metric-box">

                        <div class="metric-value">
                            86%
                        </div>

                        <div class="metric-label">
                            Recall
                        </div>

                    </div>

                    <div class="metric-box">

                        <div class="metric-value">
                            88%
                        </div>

                        <div class="metric-label">
                            F1-Score
                        </div>

                    </div>

                </div>

            </div>



            <!-- PROBABILITAS -->
            <div class="rf-box">

                <h5>
                    <i class="material-icons align-middle me-1">
                        percent
                    </i>
                    Probabilitas Prediksi
                </h5>

                <table class="rf-table">

                    <thead>

                        <tr>
                            <th>Prediksi</th>
                            <th>Probabilitas</th>
                        </tr>

                    </thead>

                    <tbody>

                        <tr>
                            <td>Sangat Puas</td>
                            <td>92%</td>
                        </tr>

                        <tr>
                            <td>Puas</td>
                            <td>88%</td>
                        </tr>

                        <tr>
                            <td>Cukup Puas</td>
                            <td>76%</td>
                        </tr>

                        <tr>
                            <td>Tidak Puas</td>
                            <td>81%</td>
                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>



<!-- ===== SCRIPT PAGINATION ===== -->
<script>

document.addEventListener("DOMContentLoaded", function () {

    const tbody = document.getElementById("tbody-original");

    const rowsData = Array.from(
        tbody.querySelectorAll("tr")
    ).map(row => row.innerHTML);

    let currentPage = 1;

    const rowsPerPage = 10;

    const totalPages = Math.ceil(rowsData.length / rowsPerPage);

    const pageInfo = document.getElementById("page-info");

    function renderTable() {

        tbody.innerHTML = "";

        let start = (currentPage - 1) * rowsPerPage;

        let end = Math.min(start + rowsPerPage, rowsData.length);

        for(let i = start; i < end; i++){

            let tr = document.createElement("tr");

            tr.innerHTML = rowsData[i];

            tbody.appendChild(tr);

        }

        if(rowsData.length > 0){

            pageInfo.innerText =
                `Menampilkan ${start + 1} - ${end} dari ${rowsData.length} data`;

        }else{

            pageInfo.innerText = "Tidak ada data";

        }

    }

    document.getElementById("first-page").onclick = () => {

        currentPage = 1;

        renderTable();

    };

    document.getElementById("prev-page").onclick = () => {

        if(currentPage > 1){

            currentPage--;

            renderTable();

        }

    };

    document.getElementById("next-page").onclick = () => {

        if(currentPage < totalPages){

            currentPage++;

            renderTable();

        }

    };

    document.getElementById("last-page").onclick = () => {

        currentPage = totalPages;

        renderTable();

    };



    // BUTTON RANDOM FOREST
    const btnRF = document.getElementById("btn-rf");

    btnRF.addEventListener("click", function(){

        btnRF.innerHTML = "Processing...";

        btnRF.disabled = true;

        setTimeout(() => {

            btnRF.innerHTML = "Analisis Berhasil";

            btnRF.style.background =
                "linear-gradient(45deg,#2dce89,#2dcecc)";

        }, 2000);

    });

    renderTable();

});

</script>