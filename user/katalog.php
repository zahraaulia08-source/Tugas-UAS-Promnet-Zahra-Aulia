<?php
require_once '../layouts/header.php';

// batasi akses
if($_SESSION['level'] == 'admin' || $_SESSION['level'] == 'petugas'){
    echo "<script>window.location='../admin/dashboard.php';</script>";
    exit;
}

// pagination
// jumlah data yang ditampilkan per halaman
$jumlahDataPerHalaman = 10;

// hitung jumlah seluruh data
$resultTotal = mysqli_query($koneksi, "SELECT * FROM buku");
$jumlahData = mysqli_num_rows($resultTotal);

// hitung jumlah halaman
$jumlahHalaman = ceil($jumlahData / $jumlahDataPerHalaman);

// Halaman aktif
$halamanAktif = isset($_GET["halaman"]) ? (int) $_GET["halaman"] : 1;

// menentukan awal data
$awalData = ($jumlahDataPerHalaman * $halamanAktif) - $jumlahDataPerHalaman;

?>

<!-- KARTU KATALOG BUKU -->
<div class="card card-custom p-4 bg-white">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold mb-0">Katalog Buku</h5>
        <!-- manggil search -->
        <?php include '../layouts/search.php'; ?>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="bg-light">
                <tr>
                    <th>No.</th>
                    <th>Sampul</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Penerbit</th>
                    <th>Penulis</th>
                    <th>Stok</th>
                </tr>
            </thead>
            <tbody>
        <?php
        
        // Biar nomor urutnya nyambung terus pas pindah halaman
        $no = $awalData + 1;
        // ambil data buku berdasarkan pagination
            $query = mysqli_query($koneksi, "SELECT buku.*, kategori.nama_kategori, penerbit.nama_penerbit FROM buku
            LEFT JOIN kategori ON buku.id_kategori = kategori.id_kategori
            LEFT JOIN penerbit ON buku.id_penerbit = penerbit.id_penerbit
            ORDER BY buku.id_buku DESC
            LIMIT $awalData, $jumlahDataPerHalaman");
            
        // untuk mencari data melalui input "cari data..."
            if (isset($_POST["cari"])) {
                $keyword = mysqli_real_escape_string($koneksi, $_POST["keyword"]);
                $query = mysqli_query($koneksi, "SELECT buku.*, kategori.nama_kategori, penerbit.nama_penerbit FROM buku
                LEFT JOIN kategori ON buku.id_kategori = kategori.id_kategori LEFT JOIN penerbit ON buku.id_penerbit = penerbit.id_penerbit
                WHERE buku.judul LIKE '%$keyword%' OR buku.penulis LIKE '%$keyword%' OR kategori.nama_kategori LIKE '%$keyword%' OR penerbit.nama_penerbit LIKE '%$keyword%'
                ORDER BY buku.id_buku DESC");
            }

                while($row = mysqli_fetch_assoc($query)):
                ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td>
                            <img src="../uploads/sampul/<?= $row['sampul'] ?>" alt="Cover" width="50" class="rounded">
                        </td>
                        <td><?= $row['judul'] ?></td>
                        <td><?= $row['nama_kategori'] ?></td>
                        <td><?= $row['nama_penerbit'] ?></td>
                        <td><?= $row['penulis'] ?></td>
                        <td><?= $row['stok'] ?></td>
                    </tr>
                <?php endwhile; ?>

            </tbody>
        </table>
    </div>
    <?php include '../layouts/pagination.php'; ?>
</div>



<?php
require_once '../layouts/footer.php';
?>