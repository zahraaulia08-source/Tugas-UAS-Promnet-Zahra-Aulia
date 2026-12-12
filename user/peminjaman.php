<?php
require_once '../layouts/header.php';

// batasin akses, ini khusus user
if($_SESSION['level'] == 'admin' || $_SESSION['level'] == 'petugas'){
    echo "<script>window.location='../admin/dashboard.php';</script>";
    exit;
}

$id_pengguna = $_SESSION['id_pengguna'];

// Proses pinjam buku oleh user
if (isset($_POST['pinjam'])) {
    $id_buku = $_POST['id_buku'];
    $nama_peminjam = mysqli_real_escape_string($koneksi, $_SESSION['nama_lengkap']);
    $tgl_pinjam = $_POST['tgl_pinjam'];

    $cek_stok = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT stok FROM buku WHERE id_buku = '$id_buku'"));

    if ($cek_stok['stok'] > 0) {
        // Simpan transaksi peminjaman baru dengan status awal 'dipinjam'
        $query = "INSERT INTO peminjaman (id_buku, id_pengguna, nama_peminjam, tgl_pinjam, status) 
        VALUES ('$id_buku', '$id_pengguna', '$nama_peminjam', '$tgl_pinjam', 'dipinjam')";

        if (mysqli_query($koneksi, $query)) {
            // Kalau berhasil dipinjam, otomatis kurangi stok buku tersebut sebanyak 1
            mysqli_query($koneksi, "UPDATE buku SET stok = stok - 1 WHERE id_buku='$id_buku'");
            echo "<script>alert('Peminjaman berhasil diajukan!'); window.location='peminjaman.php';</script>";
            exit;
        }
    } else {
        // Kalau stoknya keburu 0, tampilkan pesan gagal
        echo "<script>alert('Maaf, stok buku sudah habis dipinjam!'); window.location='peminjaman.php';</script>";
        exit;
    }
}
?>


<div class="row">
    <div class="col-md-12">
        <button type="button" class="btn btn-success mb-4" data-bs-toggle="modal" data-bs-target="#modalPinjam">
            <i class="fas fa-plus me-2"></i>Pinjam Buku
        </button>
    </div>
</div>

<!-- Daftar Buku yang Sedang Dipinjam User Ini -->
<div class="card card-custom p-4 bg-white">
    <h5 class="fw-bold mb-4">Buku yang Sedang Saya Pinjam</h5>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="bg-light">
                <tr>
                    <th>No. </th>
                    <th>Judul Buku</th>
                    <th>Tgl Pinjam</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                // Ngambil data peminjaman digabung (JOIN) sama tabel buku biar judulnya muncul,
                // disaring buat id user yang login & statusnya masih 'dipinjam'
                $query = mysqli_query($koneksi, "SELECT peminjaman.*, buku.judul
                FROM peminjaman
                JOIN buku ON peminjaman.id_buku = buku.id_buku
                WHERE peminjaman.id_pengguna = '$id_pengguna' AND status = 'dipinjam'
                ORDER BY id_peminjaman DESC");

                // Kalau user lagi nggak minjam buku apa-apa, tampilin pesan
                if (mysqli_num_rows($query) == 0) {
                    echo "<tr><td colspan='4' class='text-center text-muted'>Tidak ada buku yang sedang dipinjam.</td></tr>";
                }


                while ($row = mysqli_fetch_assoc($query)):
                ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td class="fw-bold"><?= $row['judul'] ?></td>
                        <td><?= $row['tgl_pinjam'] ?></td>
                        <td>
                            <span class="badge bg-warning text-dark">Dipinjam</span>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Form Pinja buku -->
<div class="modal fade" id="modalPinjam" tabindex="-1" aria-labelledby="modalPinjamLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fs-5 fw-bold" id="modalPinjamLabel">Form Peminjaman Buku</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="" method="post">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Peminjam</label>
                        <input type="text" class="form-control" value="<?= $_SESSION['nama_lengkap'] ?>" readonly>
                    </div>

                     <!-- Pilihan Buku, otomatis narik daftar buku yang stoknya masih tersedia > 0 -->
                    <div class="mb-3">
                        <label class="form-label">Buku Yang Dipinjam</label>
                        <select name="id_buku" class="form-select" required>
                            <option value="">Pilih Buku</option>
                            <?php
                            $buku = mysqli_query($koneksi, "SELECT * FROM buku WHERE stok > 0");
                            while ($b = mysqli_fetch_assoc($buku)) {
                            ?>
                                <option value="<?= $b['id_buku'] ?>"><?= $b['judul'] ?> (Stok: <?= $b['stok'] ?>)</option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tanggal Pinjam</label>
                        <input type="date" name="tgl_pinjam" class="form-control" value="<?= date('Y-m-d') ?>" required>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary" name="pinjam">Ajukan Peminjaman</button>
                </div>
            </form>
        </div>
    </div>
</div>



<?php
require_once '../layouts/footer.php';



?>