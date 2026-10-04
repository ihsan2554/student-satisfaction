<!-- ===== NAVBAR ===== -->
<nav class="navbar navbar-main navbar-expand-lg px-0 mx-4 shadow-none border-radius-xl" 
     id="navbarBlur" navbar-scroll="true">

    <div class="container-fluid py-1 px-3">

        <nav aria-label="breadcrumb">

            <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">

                <li class="breadcrumb-item text-sm">
                    <a class="opacity-5 text-dark" href="javascript:;">
                        Pages
                    </a>
                </li>

                <li class="breadcrumb-item text-sm text-dark active">
                    Data Kuesioner
                </li>

            </ol>

            <h6 class="font-weight-bolder mb-0">
                Data Kuesioner Mahasiswa
            </h6>

        </nav>

        <div class="collapse navbar-collapse mt-sm-0 mt-2 me-md-0 me-sm-4">

            <div class="ms-md-auto pe-md-3 d-flex align-items-center">

                <h6 class="text-sm font-weight-bolder mb-0">
                    Sistem Monitoring Kepuasan Mahasiswa Terhadap Fasilitas Kampus
                </h6>

            </div>

        </div>

    </div>

</nav>



<!-- ===== CSS (IMPROVED) ===== -->
<style>

body{
    background:#f4f6fb;
}

/* CARD */
.card{
    border-radius:16px;
    box-shadow:0 6px 18px rgba(0,0,0,0.06);
    border:none;
}

.card-header{
    background:#ffffff;
    color:#344767;
    border-bottom:1px solid #f0f0f0;
    border-radius:16px 16px 0 0 !important;
    font-weight:600;
}

/* TABLE SCROLL */
.custom-scroll-table{
    overflow-x:auto;
    overflow-y:hidden;
    white-space:nowrap;
    scrollbar-width:thin;
}

.custom-scroll-table::-webkit-scrollbar{
    height:6px;
}

.custom-scroll-table::-webkit-scrollbar-track{
    background:#f1f1f1;
}

.custom-scroll-table::-webkit-scrollbar-thumb{
    background:#c5c5c5;
    border-radius:10px;
}

.custom-scroll-table::-webkit-scrollbar-thumb:hover{
    background:#9e9e9e;
}

/* TABLE */
#table-data{
    min-width:2600px;
    border-collapse:separate;
    border-spacing:0;
}

/* HEADER */
#table-data th{
    position:sticky;
    top:0;
    z-index:2;
    background:#eef2f7;
    color:#344767;
    font-size:12px;
    text-transform:uppercase;
    letter-spacing:0.5px;
    text-align:center;
    padding:14px 12px;
    border-bottom:2px solid #e5e7eb;
}

/* BODY */
#table-data td{
    vertical-align:middle;
    text-align:center;
    padding:13px 12px;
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

/* NAMA ALIGN */
#table-data th:nth-child(2),
#table-data td:nth-child(2){
    text-align:left !important;
    font-weight:600;
}

/* BUTTON TAMBAH */
.btn-add{
    background:#5e72e4;
    color:#fff !important;
    font-weight:600;
    border-radius:8px;
    transition:.3s;
    padding:9px 16px;
    font-size:13px;
    box-shadow:0 3px 8px rgba(94,114,228,0.3);
}

.btn-add:hover{
    background:#324cdd;
    transform:translateY(-1px);
}

/* BUTTON ACTION */
.btn-detail{
    border-radius:8px;
    padding:5px 10px;
    transition:.2s;
}

.btn-detail:hover{
    transform:scale(1.05);
}

/* PAGINATION */
#custom-pagination{
    display:flex;
    justify-content:center;
    align-items:center;
    gap:8px;
    margin-top:20px;
}

#custom-pagination button{
    border:none;
    background:#fff;
    color:#344767;
    font-size:13px;
    padding:6px 12px;
    border-radius:8px;
    box-shadow:0 2px 6px rgba(0,0,0,0.08);
    transition:.2s;
}

#custom-pagination button:hover{
    background:#5e72e4;
    color:#fff;
}

#custom-pagination button:disabled{
    opacity:.5;
    cursor:not-allowed;
}

/* INFO */
#page-info{
    color:#666;
    font-size:13px;
    font-weight:500;
    margin-right:10px;
}

</style>



<!-- ===== HEADER BAR ===== -->
<div class="container-fluid mt-3">

    <div class="card">

        <div class="card-header d-flex justify-content-between align-items-center px-4 py-3">

            <div class="d-flex align-items-center">

                <i class="material-icons me-2">
                    assignment
                </i>

                <h6 class="mb-0">
                    Data Responden Kuesioner
                </h6>

            </div>

            <a href="<?= site_url('admin/customer/addcustomer'); ?>" 
               class="btn btn-add">

                <i class="material-icons me-1">add</i>
                Tambah Kuesioner

            </a>

        </div>

    </div>

</div>



<!-- ===== MAIN CONTENT ===== -->
<div class="container-fluid mt-4">

    <div class="row gx-4">

        <div class="col-12 mb-4">

            <div class="card">

                <div class="card-header pb-1 px-4 pt-3">

                    <h6 class="mb-1">
                        Tabel Data Kuesioner
                    </h6>

                    <span class="text-sm text-secondary">
                        Detail data kepuasan mahasiswa terhadap fasilitas kampus
                    </span>

                </div>

                <div class="card-body pt-3 p-3">

                    <div class="table-responsive custom-scroll-table">

                        <table id="table-data" class="table mb-0">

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
                                    <th>Alat Praktikum Lab Workshop</th>
                                    <th>Kondisi Alat Lab Workshop</th>
                                    <th>Kecepatan WiFi</th>
                                    <th>Kestabilan WiFi</th>
                                    <th>Kenyamanan Perpustakaan</th>
                                    <th>Referensi Perpustakaan</th>
                                    <th>Kebersihan Toilet</th>
                                    <th>Fasilitas Toilet</th>
                                    <th>Kepuasan Fasilitas Keseluruhan</th>
                                    <th>Action</th>
                                </tr>
                            </thead>

                            <tbody id="tbody-original">

                                <?php if (!empty($customer)) : ?>
                                <?php $i = 1; ?>

                                <?php foreach (array_reverse($customer) as $value) : ?>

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

                                    <td><strong><?= $value->kepuasan_total; ?></strong></td>

                                    <td>

                                        <a href="<?= site_url('admin/customer/'.$value->id_cust.'/view'); ?>" 
                                           class="btn btn-sm btn-outline-primary btn-detail">
                                            <i class="material-icons" style="font-size:16px;">visibility</i>
                                        </a>

                                        <a href="<?= site_url('admin/customer/'.$value->id_cust.'/delete'); ?>" 
                                           class="btn btn-sm btn-outline-danger btn-detail">
                                            <i class="material-icons" style="font-size:16px;">delete</i>
                                        </a>

                                    </td>

                                </tr>

                                <?php endforeach; ?>

                                <?php else : ?>

                                <tr>
                                    <td colspan="19" class="text-center text-muted py-4">
                                        Tidak ada data kuesioner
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

    </div>

</div>



<!-- ===== SCRIPT ===== -->
<script>

document.addEventListener("DOMContentLoaded", function () {

    const tbody = document.getElementById("tbody-original");

    const rowsData = Array.from(
        tbody.querySelectorAll("tr")
    ).map(row => row.innerHTML);

    let currentPage = 1;

    const rowsPerPage = 10;

    const pageInfo = document.getElementById("page-info");

    const totalPages = Math.ceil(rowsData.length / rowsPerPage);

    function renderTable() {

        tbody.innerHTML = "";

        let start = (currentPage - 1) * rowsPerPage;
        let end = Math.min(start + rowsPerPage, rowsData.length);

        for (let i = start; i < end; i++) {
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

        document.getElementById("first-page").disabled = currentPage === 1;
        document.getElementById("prev-page").disabled = currentPage === 1;
        document.getElementById("next-page").disabled = currentPage === totalPages || totalPages === 0;
        document.getElementById("last-page").disabled = currentPage === totalPages || totalPages === 0;
    }

    document.getElementById("first-page").onclick = () => { currentPage = 1; renderTable(); }
    document.getElementById("prev-page").onclick = () => { if (currentPage > 1) currentPage--; renderTable(); }
    document.getElementById("next-page").onclick = () => { if (currentPage < totalPages) currentPage++; renderTable(); }
    document.getElementById("last-page").onclick = () => { currentPage = totalPages; renderTable(); }

    renderTable();

});

</script>