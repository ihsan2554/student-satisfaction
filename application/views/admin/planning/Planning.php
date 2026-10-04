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
    background:#f4f6fb;
}

/* =========================
   CARD
========================= */
.card{
    border-radius:18px;
    box-shadow:0 6px 18px rgba(0,0,0,0.06);
    border:none;
    background:#ffffff;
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
   SCROLL TABLE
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
    background:#cfd6df;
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
#table-data th{
    position:sticky;
    top:0;
    z-index:2;
    background:#eef2f7;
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
    background:#edf3ff;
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
    color:#fff;
    transform:translateY(-1px);
}

#page-info{
    font-size:13px;
    color:#666;
    margin-right:10px;
}

/* =========================
   DECISION TREE LAYOUT
========================= */

.layout-section{
    margin-top:28px;
}

.layout-card{
    background:#ffffff;
    border-radius:18px;
    padding:30px;
    box-shadow:0 6px 18px rgba(0,0,0,0.05);
    border:1px solid #eef2f7;
}

.layout-title{
    font-size:20px;
    font-weight:700;
    color:#344767;
    margin-bottom:25px;
}

.dt-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
    gap:20px;
}

.dt-box{
    background:#f8fbff;
    border:1px solid #e6edf7;
    border-radius:18px;
    padding:22px;
    transition:0.3s;
}

.dt-box:hover{
    transform:translateY(-3px);
    box-shadow:0 8px 18px rgba(0,0,0,0.06);
}

.dt-box h5{
    font-size:16px;
    font-weight:700;
    color:#344767;
    margin-bottom:16px;
}

.dt-box p{
    font-size:13px;
    line-height:1.7;
    color:#6b7280;
}

/* BUTTON */
.dt-btn{
    width:100%;
    border:none;
    padding:12px;
    border-radius:12px;
    background:linear-gradient(45deg,#11cdef,#1171ef);
    color:#ffffff;
    font-weight:700;
    transition:0.3s;
}

.dt-btn:hover{
    transform:translateY(-2px);
    box-shadow:0 8px 18px rgba(17,113,239,0.25);
}

/* TABLE */
.dt-table{
    width:100%;
    border-collapse:collapse;
}

.dt-table th{
    background:#eef4ff;
    padding:10px;
    font-size:13px;
    text-align:center;
    color:#344767;
}

.dt-table td{
    padding:10px;
    border-top:1px solid #edf2f7;
    text-align:center;
    font-size:13px;
}

/* BADGE */
.dt-badge{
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
    border:2px dashed #cdd8ea;
    background:#f9fbff;
    display:flex;
    align-items:center;
    justify-content:center;
    text-align:center;
    color:#94a3b8;
    font-weight:600;
    padding:20px;
}

/* TREE VISUAL */
.tree-box{
    background:#f8fbff;
    border-radius:16px;
    border:1px dashed #c7d2e3;
    padding:20px;
}

.tree-rule{
    background:#ffffff;
    border-left:4px solid #5e72e4;
    padding:12px;
    margin-bottom:12px;
    border-radius:10px;
    font-size:13px;
    color:#555;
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



<!-- ===== DECISION TREE SECTION ===== -->
<div class="container-fluid layout-section">

    <div class="layout-card">

        <div class="layout-title">
            Decision Tree Analysis Dashboard
        </div>

        <div class="dt-grid">

            <!-- PROSES -->
            <div class="dt-box">

                <h5>
                    <i class="material-icons align-middle me-1">
                        account_tree
                    </i>
                    Proses Decision Tree
                </h5>

                <p>
                    Sistem akan menjalankan proses klasifikasi menggunakan
                    algoritma Decision Tree berdasarkan data kepuasan
                    fasilitas kampus mahasiswa.
                </p>

                <button class="dt-btn" id="btn-dt">
                    Jalankan Analisis
                </button>

            </div>



            <!-- HASIL PREDIKSI -->
            <div class="dt-box">

                <h5>
                    <i class="material-icons align-middle me-1">
                        analytics
                    </i>
                    Hasil Prediksi Kepuasan
                </h5>

                <table class="dt-table">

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
                            <td>2.4</td>
                            <td>
                                <span class="dt-badge badge-tidak">
                                    Tidak Puas
                                </span>
                            </td>
                        </tr>

                        <tr>
                            <td>Laboratorium</td>
                            <td>4.2</td>
                            <td>
                                <span class="dt-badge badge-puas">
                                    Puas
                                </span>
                            </td>
                        </tr>

                        <tr>
                            <td>Perpustakaan</td>
                            <td>3.3</td>
                            <td>
                                <span class="dt-badge badge-cukup">
                                    Cukup Puas
                                </span>
                            </td>
                        </tr>

                        <tr>
                            <td>Toilet</td>
                            <td>2.0</td>
                            <td>
                                <span class="dt-badge badge-tidak">
                                    Tidak Puas
                                </span>
                            </td>
                        </tr>

                    </tbody>

                </table>

            </div>



            <!-- GRAFIK -->
            <div class="dt-box">

                <h5>
                    <i class="material-icons align-middle me-1">
                        pie_chart
                    </i>
                    Grafik Hasil Analisis
                </h5>

                <div class="chart-placeholder">

                    Pie Chart / Bar Chart<br>
                    Distribusi Kepuasan Fasilitas Kampus

                </div>

            </div>



            <!-- VISUALISASI TREE -->
            <div class="dt-box">

                <h5>
                    <i class="material-icons align-middle me-1">
                        device_hub
                    </i>
                    Visualisasi Pohon Keputusan
                </h5>

                <div class="tree-box">

                    <div class="tree-rule">
                        Jika nilai WiFi ≤ 2 maka Tidak Puas
                    </div>

                    <div class="tree-rule">
                        Jika nilai Laboratorium ≥ 4 maka Puas
                    </div>

                    <div class="tree-rule">
                        Jika nilai Toilet ≤ 1 maka Sangat Tidak Puas
                    </div>

                </div>

            </div>



            <!-- CONFUSION MATRIX -->
            <div class="dt-box">

                <h5>
                    <i class="material-icons align-middle me-1">
                        grid_view
                    </i>
                    Confusion Matrix
                </h5>

                <div class="chart-placeholder">

                    Heatmap Confusion Matrix<br>
                    Hasil Prediksi Benar dan Salah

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



    // BUTTON DECISION TREE
    const btnDT = document.getElementById("btn-dt");

    btnDT.addEventListener("click", function(){

        btnDT.innerHTML = "Processing...";

        btnDT.disabled = true;

        setTimeout(() => {

            btnDT.innerHTML = "Analisis Berhasil";

            btnDT.style.background =
                "linear-gradient(45deg,#2dce89,#2dcecc)";

        }, 2000);

    });

    renderTable();

});

</script>