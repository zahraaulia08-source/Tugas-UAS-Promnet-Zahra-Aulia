<?php
session_start();
require_once '../config/db.php';

// Ngecek apakah yang buka halaman ini udah login
if (!isset($_SESSION['id_pengguna'])) {
    header('Location:../login.php');
}


// Nangkep filter tanggal awal & akhir yang dikirim lewat link URL (?tgl_awal=...&tgl_akhir=...)
$tgl_awal = $_GET['tgl_awal'];
$tgl_akhir = $_GET['tgl_akhir'];

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan - MiniPerpus</title>
    <!-- nah ini desain buat kertas laporan -->
    <style>
        .content {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .content th,
        .content td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }

        .footer {
            margin-top: 30px;
            text-align: right;
        }
    </style>
</head>

<body>
    <!-- kop surat dan buat judul laporan -->
    <div style="text-align:center; border-bottom: 2px solid #000;">
        <h2 style="margin-bottom: 0px;">PERPUSTAKAAN MINI DIGITAL</h2>
        <p style="margin-top:0px;">Jl. Kapten Halim No.130 Purwakarta, Indonesia <br> Telp. (021) 989878 | Email: info.miniperpus@gmail.com</p>
    </div>
    <div style="text-align:center;">
        <h3 style="margin-bottom: 0px;">LAPORAN PEMINJAMAN BUKU</h3>
        <p style="margin-top:0px;">
            <?php if ($tgl_awal && $tgl_akhir): ?>
                Periode: <?= $tgl_awal . ' s/d ' . $tgl_akhir; ?>
            <?php else: ?>
                Semua Data
            <?php endif; ?>
        </p>
    </div>
    
    
    <!-- tabel data peminjaman yang dicetak -->
    <table class="content">
        <thead class="bg-light">
            <tr>
                <th>No.</th>
                <th> Nama Peminjam</th>
                <th>Judul Buku</th>
                <th>Tanggal Pinjam</th>
                <th> Kembali</th>
                <th>Tanggal Status</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $filter = "";
            if ($tgl_awal != '' && $tgl_akhir != '') {
                $filter = "WHERE peminjaman.tgl_pinjam BETWEEN '$tgl_awal' AND '$tgl_akhir'";
            }

            $query = mysqli_query($koneksi, "SELECT peminjaman.*, buku.judul
                        FROM peminjaman JOIN buku ON peminjaman.id_buku = buku.id_buku
                        $filter ORDER BY peminjaman.tgl_pinjam DESC");


            if (mysqli_num_rows($query) == 0) {
                echo "<tr><td colspan='6'>Data tidak ditemukan.</td></tr>";
            }

            while ($row = mysqli_fetch_assoc($query)):
            ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $row['nama_peminjam'] ?></td>
                    <td><?= $row['judul'] ?></td>
                    <td><?= $row['tgl_pinjam'] ?></td>
                    <td><?= $row['tgl_kembali'] ?></td>
                    <td><?= $row['status'] ?></td>

                    </td>
                </tr>

            <?php endwhile; ?>

        </tbody>
    </table>
    <!-- bagian footer untuk ttd -->
    <div class="footer">
        <p>Dicetak pada: <?= date('d/m/Y') ?></p>
        <br><br><br>
        <p><br>(______________________)</p>
        <p>Petugas Perpustakaan</p>
    </div>
</body>

</html>