<?php
require_once '../layouts/header.php';

if ($_SESSION['level'] == 'admin' || $_SESSION['level'] == 'petugas') {
    echo "<script>window.location='../admin/dashboard.php';</script>";
    exit;
}

$id_pengguna = $_SESSION['id_pengguna'];

// Hitung statistik untuk user
$total_buku = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM buku"))['total'];
$sedang_dipinjam = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM peminjaman WHERE id_pengguna = '$id_pengguna' AND status = 'dipinjam'"))['total'];
$sudah_kembali = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM peminjaman WHERE id_pengguna = '$id_pengguna' AND status = 'dikembalikan'"))['total'];
?>

<!-- Banner Selamat Datang -->
<div class="card card-custom p-4 bg-white mb-4 border-start border-success border-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h4 class="fw-bold mb-1">Selamat Datang, <?= $_SESSION['nama_lengkap'] ?>!</h4>
            <p class="text-muted mb-0">Temukan koleksi buku favoritmu dan kelola peminjaman dengan mudah di MiniPerpus.</p>
        </div>
    </div>
</div>

<!-- 3 Kartu Statistik -->
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card card-custom p-4 bg-white">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1">Koleksi Buku</p>
                    <h3 class="fw-bold mb-0"><?= $total_buku ?></h3>
                </div>
                <div class="bg-success bg-opacity-10 text-success p-3 rounded-3">
                    <i class="fas fa-book fa-2x"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card card-custom p-4 bg-white">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1">Sedang Dipinjam</p>
                    <h3 class="fw-bold mb-0"><?= $sedang_dipinjam ?></h3>
                </div>
                <div class="bg-warning bg-opacity-10 text-warning p-3 rounded-3">
                    <i class="fas fa-clock fa-2x"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card card-custom p-4 bg-white">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1">Riwayat Dikembalikan</p>
                    <h3 class="fw-bold mb-0"><?= $sudah_kembali ?></h3>
                </div>
                <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-3">
                    <i class="fas fa-check-circle fa-2x"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Koleksi Buku Terbaru -->
<div class="card card-custom p-4 bg-white">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">Koleksi Buku Terbaru</h5>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light">
                <tr>
                    <th>Sampul </th>
                    <th>Judul Buku </th>
                    <th>Kategori </th>
                    <th>Penulis </th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query_terbaru = mysqli_query($koneksi, "SELECT buku.*, kategori.nama_kategori FROM buku 
                LEFT JOIN kategori ON buku.id_kategori = kategori.id_kategori 
                ORDER BY buku.id_buku DESC LIMIT 5");
                
                while ($b = mysqli_fetch_assoc($query_terbaru)):
                ?>
                    <tr>
                        <td>
                            <img src="../uploads/sampul/<?= $b['sampul'] ?>" alt="Cover" width="45" class="rounded">
                        </td>
                        <td class="fw-semibold"><?= $b['judul'] ?></td>
                        <td><?= $b['nama_kategori'] ?></td>
                        <td><?= $b['penulis'] ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>


<?php
require_once '../layouts/footer.php';
?>
