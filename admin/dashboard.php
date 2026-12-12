<?php
// menyambungkan ke layout header
require_once '../layouts/header.php';


//  Mengambil data untuk statistik 
$jml_buku = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as 
    total FROM buku"))['total'];
$jml_kategori = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as 
    total FROM kategori"))['total'];
$jml_peminjaman = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as 
    total FROM peminjaman"))['total'];
$jml_pengguna = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as 
    total FROM pengguna"))['total'];

// Data Untuk Grafik
// Ngelompokkin (GROUP BY) transaksi peminjaman berdasarkan bulan pinjamnya
// lalu hasilnya dimasukin ke array PHP biar bisa dibaca sama Chart.js
$label_grafik = [];
$data_grafik = [];
$query_grafik = mysqli_query($koneksi, "SELECT MONTHNAME (tgl_pinjam) as bulan, COUNT(*) as jumlah
FROM peminjaman
GROUP BY MONTH(tgl_pinjam), MONTHNAME(tgl_pinjam) 
ORDER BY MONTH(tgl_pinjam) ASC LIMIT 6");

// Masukin hasil query satu per satu ke dalam array
while ($row = mysqli_fetch_assoc($query_grafik)) {
    $label_grafik[] = $row['bulan'];
    $data_grafik[] = $row['jumlah'];
}
?>

<!-- TAMPILAN 4 KARTU STATISTIK (GRID 4 KOLOM) -->
<div class="row">
    <div class="col-md-3 mb-4">
        <div class="card card-custom bg-white p-3">
            <div class="d-flex align-items-center">
                <div class="feature-icon text-success mb-0 me-3">
                    <i class="fas fa-book"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-0">Total Buku</h6>
                    <h3 class="fw-bold mb-0"><?= $jml_buku ?>
                    </h3>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card card-custom bg-white p-3">
            <div class="d-flex align-items-center">
                <div class="feature-icon text-success mb-0 me-3">
                    <i class="fas fa-tags"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-0">Total Kategori</h6>
                    <h3 class="fw-bold mb-0"><?= $jml_kategori ?>
                    </h3>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card card-custom bg-white p-3">
            <div class="d-flex align-items-center">
                <div class="feature-icon text-success mb-0 me-3">
                    <i class="fas fa-exchange-alt"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-0">Total Peminjaman</h6>
                    <h3 class="fw-bold mb-0"><?= $jml_peminjaman ?>
                    </h3>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card card-custom bg-white p-3">
            <div class="d-flex align-items-center">
                <div class="feature-icon text-success mb-0 me-3">
                    <i class="fas fa-users"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-0">Pengguna</h6>
                    <h3 class="fw-bold mb-0"><?= $jml_pengguna ?>
                    </h3>
                </div>
            </div>
        </div>
    </div>


    <!-- KOTAK KANVAS GRAFIK PEMINJAMAN (CHART.JS) -->
    <div class="row">
        <div class="col-md-12">
            <div class="card card-custom bg-white p-4 h-100">
                <h5 class="fw-bold md-4">
                    Grafik Peminjaman
                </h5>
                <canvas id="myChart"></canvas>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

        <script>
            const ctx = document.getElementById('myChart');

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: <?=  json_encode($label_grafik) ?>,
                    datasets: [{
                        label: 'Jumlah Peminjaman',
                         data: <?=  json_encode($data_grafik) ?>,
                        borderWidth: 1
                    }]
                },
                options: {
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        </script>

        <!-- menyambungkan ke layouts footer -->
        <?php require_once '../layouts/footer.php'; ?>