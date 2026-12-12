

<!--  Manggil header.php -->
<?php
require_once '../layouts/header.php';

// Proses pinjam
if (isset($_POST['pinjam'])) {
     // Nangkep data dari form peminjaman
    $id_buku = $_POST['id_buku'];
    $nama_peminjam = mysqli_real_escape_string($koneksi, $_POST['nama_peminjam']);
    $tgl_pinjam = $_POST['tgl_pinjam'];
    $id_pengguna = $_SESSION['id_pengguna'];

    // pastiin stok bukunya masih ada (> 0)
    $cek_stok = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT stok FROM buku WHERE id_buku = '$id_buku'"));


    if ($cek_stok['stok'] > 0) {
        // Masukin transaksi baru ke tabel 'peminjaman' dengan status awal 'dipinjam'
        $query = "INSERT INTO peminjaman (id_buku, id_pengguna, nama_peminjam, tgl_pinjam, status) 
        VALUES ('$id_buku', '$id_pengguna', '$nama_peminjam', '$tgl_pinjam', 'dipinjam')";


        if (mysqli_query($koneksi, $query)) {
             // Kalau transaksi berhasil dicatat, otomatis kurangi stok buku tersebut sebanyak 1
            mysqli_query($koneksi, "UPDATE buku SET stok = stok - 1 WHERE id_buku='$id_buku'");
            echo "<script>alert('peminjaman Berhasil dibuat!'); window.location='peminjaman.php';</script>";
        }
    } else {
    // Kalau stoknya keburu 0, tolak peminjaman
        echo "<script>alert('Maaf, stok buku sudah habis dipinjam!'); window.location='peminjaman.php';</script>";
    }
}





// Pengembalian
if (isset($_GET['kembali'])) {
    $id = $_GET['kembali'];
    $tg_kembali = date('Y-m-d');

    // mendapatkan id buku yang dipinjam
    $data_pinjam = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT id_buku FROM peminjaman 
    WHERE id_peminjaman ='$id'"));
    $id_buku = $data_pinjam['id_buku'];

    // update status peminjaman & tanggal kembali
    mysqli_query($koneksi, "UPDATE peminjaman SET status = 'dikembalikan', tgl_kembali = '$tg_kembali' WHERE id_peminjaman = '$id'");

    // kembalikan stok buku
    mysqli_query($koneksi, "UPDATE buku SET stok = stok + 1 WHERE id_buku = '$id_buku'");
    echo "<script>alert('Buku Berhasil dikembalikan!'); window.location='peminjaman.php';</script>";
}

?>

<!-- TOMBOL PEMICU POP-UP CATAT PEMINJAMAN -->
<div class="row">
    <div class="col-md-12">
        <button type="button" class="btn btn-success mb-4"
            data-bs-toggle="modal" data-bs-target="#modalPinjam"
            <i class="fas fa-plus me-2"></i>Catat Peminjaman Buku
        </button>
    </div>
</div>

<!-- Card -->
<div class="card card-custom p-4 bg-white">
    <h5 class="fw-bold mb-4">Daftar Peminjaman Aktif</h5>
    <!-- table -->
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="bg-light">
                <tr>
                    <th>No.</th>
                    <th> Nama Peminjam</th>
                    <th>Judul Buku</th>
                    <th>Tgl Pinjam</th>
                    <th>status </th>
                    <th class="text-center"> Aksi </th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                // Ngambil data peminjaman digabung (JOIN) sama tabel buku biar judul bukunya
                // muncul, dan disaring (WHERE) cuma yang statusnya 'dipinjam' aja
                $query = mysqli_query($koneksi, "SELECT peminjaman.*, buku.judul
                FROM peminjaman
                JOIN buku ON peminjaman.id_buku = buku.id_buku
                WHERE status = 'dipinjam'
                ORDER BY id_peminjaman DESC");

                 // Nampilin baris demi baris transaksi yang masih aktif ke tabel
                while ($row = mysqli_fetch_assoc($query)):
                ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td class="fw-bold"><?= $row['nama_peminjam'] ?></td>
                        <td><?= $row['judul'] ?></td>
                        <td><?= $row['tgl_pinjam'] ?></td>
                        <td>
                            <span class="badge bg-warning text-dark">Dipinjam</span>
                        </td>
                        <td class="text-center">

                        <!-- Tombol Kembalikan: ngirim ID peminjaman lewat link ?kembali= -->
                            <a href="?kembali=<?= $row['id_peminjaman'] ?>" class="btn btn-sm 
                            btn-success" onclick="return confirm('Proses pengembalian buku ini?')">
                                <i class="fas fa-undo me-1"></i> Kembalikan
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>



<!-- POP-UP FORM CATAT PEMINJAMAN BARU (MODAL) -->

<div class="modal fade" id="modalPinjam" tabindex="-1" aria-labelledby="modalPinjamLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fs-5 fw-bold">Peminjaman Buku</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form action="" method="post">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Peminjam</label>
                        <input type="text" name="nama_peminjam" id="nama_peminjam" class="form-control" required>
                    </div>


                     <!-- otomatis narik daftar buku yang stoknya masih tersedia > 0 -->
                    <div class="mb-3">
                        <label class="form-label">Buku Yang Dipinjam</label>
                        <select name="id_buku" class="form-select" required>
                            <option value="">Pilih Buku</option>
                            <?php
                            $buku = mysqli_query($koneksi, "SELECT * FROM buku WHERE stok > 0");
                            while ($b = mysqli_fetch_assoc($buku)) {
                            ?>
                                <option value="<?= $b['id_buku'] ?>"><?= $b['judul'] ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Tanggal Pinjam</label>
                        <input type="date" name="tgl_pinjam" class="form-control" value="<? date('Y-m-d') ?>" required>
                    </div>
                </div>


                
                <!-- penutup modal body -->
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" name="pinjam">Simpan Peminjaman</button>
                </div>
            </form>
        </div>
    </div>
</div>





<?php
require_once '../layouts/footer.php';
?>