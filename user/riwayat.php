<?php
require_once '../layouts/header.php';

// pastikan hanya user biasa yang masuk halaman ini
if($_SESSION['level'] == 'admin' || $_SESSION['level'] == 'petugas'){
    echo "<script>window.location='../admin/dashboard.php';</script>";
    exit;
}

$id_pengguna = $_SESSION['id_pengguna'];
?>


<div class="card card-custom p-4 bg-white">
    <h5 class="fw-bold mb-4">Riwayat Peminjaman Saya</h5>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="bg-light">
                <tr>
                    <th>No.</th>
                    <th>Judul Buku</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                $query = mysqli_query($koneksi, "SELECT peminjaman.*, buku.judul 
                FROM peminjaman JOIN buku ON peminjaman.id_buku = buku.id_buku 
                WHERE peminjaman.id_pengguna = '$id_pengguna' ORDER BY peminjaman.id_peminjaman DESC");

                if(mysqli_num_rows($query) == 0){
                echo "<tr><td colspan='5' class='text-center text-muted'>Belum ada riwayat peminjaman.</td></tr>";
                }

                while($row = mysqli_fetch_assoc($query)):
                ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td class="fw-bold"><?= $row['judul'] ?></td>
                        <td><?= $row['tgl_pinjam'] ?></td>
                        <td><?= !empty($row['tgl_kembali']) ? $row['tgl_kembali'] : '-' ?></td>
                        <td>
                            <?php if($row['status'] == 'dipinjam'): ?>
                                <span class="badge bg-warning text-dark">Dipinjam</span>
                            <?php else: ?>
                                <span class="badge bg-success">Dikembalikan</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php
require_once '../layouts/footer.php';
?>