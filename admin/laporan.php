<?php
require_once '../layouts/header.php';

// Ngitung halaman
// jumlah data yang ditampilkan per halaman
$jumlahDataPerHalaman = 10;
// hitung jumlah seluruh data
$resultTotal = mysqli_query($koneksi, "SELECT * FROM peminjaman");
$jumlahData = mysqli_num_rows($resultTotal);
// hitung jumlah halaman
$jumlahHalaman = ceil($jumlahData / $jumlahDataPerHalaman);
// Halaman aktif
$halamanAktif = isset($_GET["halaman"]) ? (int) $_GET["halaman"] : 1;
// menentukan awal data
$awalData = ($jumlahDataPerHalaman * $halamanAktif) - $jumlahDataPerHalaman;

// NANGKEP FILTER TANGGAL DARI URL (GET)
// Ngambil tanggal awal & tanggal akhir kalau admin lagi nyaring laporan
// berdasarkan periode tanggal tertentu (?tgl_awal=...&tgl_akhir=...).
$filter = "";
$tgl_awal = isset($_GET['tgl_awal']) ? $_GET['tgl_awal'] : '';
$tgl_akhir = isset($_GET['tgl_akhir']) ? $_GET['tgl_akhir'] : '';

?>

<!-- bagian form atas (filter) -->
<div class="row">
    <div class="md-12">
        <div class="card card-custom p-4 bg-white">
            <h5 class="fw-bold mb-0">Filter Laporan Peminjaman</h5>
            <form action="" method="GET" class="row g-3">
                <div class="col-md-4">
                    <label for="" class="form-label">Tanggal Awal</label>
                    <input type="date" name="tgl_awal" class="form-control" value="<?= $tgl_awal ?>">
                </div>
                <div class="col-md-4">
                    <label for="" class="form-label">Tanggal Akhir</label>
                    <input type="date" name="tgl_akhir" class="form-control" value="<?= $tgl_akhir ?>">
                </div>
                <div class="col-md-4 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-success">Filter Data</button>
                    <a href="laporan.php" class="btn btn-light">Reset</a>
                </div>
            </form>
        </div>

        <!-- bagian form riwayat -->
        <div class="card card-custom p-4 bg-white mt-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold mb-0">Riwayat Peminjaman dan Pengembalian</h5>
                <a href="cetak.php?tgl_awal=<?= $tgl_awal ?>&tgl_akhir=<?= $tgl_akhir ?>" 
                class="btn btn-primary px-4">
                    <i class="fas fa-print me-2"></i> Cetak Laporan
                </a>
            </div>

            <?php include '../layouts/search.php'; ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle shadow-sm rounded">
                    <thead class="bg-light">
                        <tr>
                            <th>No.</th>
                            <th>Peminjam</th>
                            <th>Buku </th>
                            <th>Pinjam</th>
                            <th>Kembali</th>
                            <th> Status</th>
                        </tr>
                    </thead>
                    <tbody>

                        <?php
                        // Biar nomor urut nyambung terus pas pindah halaman
                        $no = $awalData + 1;
                        if ($tgl_awal != '' && $tgl_akhir != '') {
                            $filter = "WHERE peminjaman.tgl_pinjam BETWEEN '$tgl_awal' AND '$tgl_akhir'";
                        }

                        // ambil data laporan berdasarkan pagination
                        $query = mysqli_query($koneksi, "SELECT peminjaman.*, buku.judul
                        FROM peminjaman JOIN buku ON peminjaman.id_buku = buku.id_buku
                        $filter ORDER BY peminjaman.tgl_pinjam DESC
                        LIMIT $awalData, $jumlahDataPerHalaman");

                        // untuk mencari data melalui input "cari data..."
                        if (isset($_POST["cari"])) {
                            $keyword = mysqli_real_escape_string($koneksi, $_POST["keyword"]);
                            $query = mysqli_query($koneksi, "SELECT peminjaman.*, buku.judul
                            FROM peminjaman JOIN buku ON peminjaman.id_buku = buku.id_buku
                            WHERE peminjaman.nama_peminjam LIKE '%$keyword%' OR buku.judul LIKE '%$keyword%' OR peminjaman.status LIKE '%$keyword%'
                            ORDER BY peminjaman.tgl_pinjam DESC");
                        }

                         // Kalau datanya kosong, tampilin pesan 
                        while ($row = mysqli_fetch_assoc($query)):
                        if (mysqli_num_rows($query) == 0) {
                            echo "<tr><td colspan='6'>Data tidak ditemukan.</td></tr>";
                        }
                        
                        
                        ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= $row['nama_peminjam'] ?></td>
                                <td><?= $row['judul'] ?></td>
                                <td><?= $row['tgl_pinjam'] ?></td>
                                <td><?= $row['tgl_kembali'] ?></td>
                                <td>
                                    <?php if ($row['status'] == 'dipinjam'): ?>
                                        <span class="badge bg-warning text-dark">Dipinjam</span>
                                    <?php else: ?>
                                        <span class="badge bg-success">Dikembalikan</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>

                </table>
                <?php include '../layouts/pagination.php'; ?>

            </div>

        </div>


    </div>
</div>



<?php require_once '../layouts/footer.php';

?>