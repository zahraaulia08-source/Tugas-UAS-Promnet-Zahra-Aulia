<?php
require_once '../layouts/header.php';

// cara agar user selain admin gabisa akses walaupun tau url
if ($_SESSION['level'] != 'admin') {
    echo "<script>alert('Anda tidak berhak menggunakan halaman ini!');
window.location='dashboard.php';
    </script>";
}

// Proses form disini
if (isset($_POST['simpan'])) {
    $nama_penerbit = mysqli_real_escape_string($koneksi, $_POST['nama_penerbit']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $telepon = mysqli_real_escape_string($koneksi, $_POST['telepon']);
    // Nangkep ID penerbit dari kotak tersembunyi (kosong kalau nambah baru, terisi kalau edit)
    $id_penerbit = mysqli_real_escape_string($koneksi, $_POST['id_penerbit'] ?? '');

    if ($id_penerbit == "") {
        $query = "INSERT INTO penerbit (nama_penerbit, alamat, telepon) VALUES ('$nama_penerbit', '$alamat', '$telepon')";
    } else {
        $query = "UPDATE penerbit SET nama_penerbit = '$nama_penerbit', alamat = '$alamat', telepon = '$telepon' WHERE id_penerbit = '$id_penerbit'";
    }


    // Jalanin perintah ke database, kasih notif berhasil, lalu refresh halaman
    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Data Berhasil Disimpan!'); window.location='penerbit.php';</script>";
    }
}

// Menghapus Data Penerbit
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];

    // Cek apakah penerbit masih dipakai di tabel buku
    $cek = mysqli_query($koneksi, "SELECT * FROM buku WHERE id_penerbit = '$id'");
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('Penerbit gagal dihapus karena masih digunakan oleh data buku!'); window.location='penerbit.php';</script>";
        exit;
    }


    // Kalau aman (nggak dipakai buku mana pun), hapus penerbitnya dari tabel 'penerbit'
    mysqli_query($koneksi, "DELETE FROM penerbit WHERE id_penerbit = '$id'");
    echo "<script>alert('Penerbit berhasil dihapus!'); window.location='penerbit.php';</script>";
    exit;
}



?>



<!-- TAMPILAN 2 KOLOM BERDAMPINGAN -->
<div class="row">
    <!-- KOLOM KIRI: FORM TAMBAH / EDIT PENERBIT -->
    <div class="col md-4">
        <div class="card card-custom p-4 bg-white mb-4">
            <h5 class="fw-bold mb-4">Form Penerbit</h5>
            <form action="" method="POST">
                <input type="hidden" name="id_penerbit" id="id_penerbit">
                <div class="mb-3">
                    <label for="" class="form-label">Nama Penerbit</label>
                    <input type="text" name="nama_penerbit" id="nama_penerbit"
                        class="form-control" placeholder="Contoh Zahra" required>
                </div>

                <div class="mb-3">
                    <label for="" class="form-label">Alamat</label>
                    <textarea name="alamat" id="alamat" class="form-control" rows="2"
                        placeholder="Masukkan alamat penerbit"></textarea>
                </div>

                <div class="mb-3">
                    <label for="" class="form-label">Telepon</label>
                    <input type="text" name="telepon" id="telepon"
                        class="form-control" placeholder="Contoh 0878xxxxxxx">
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" name="simpan" class="btn btn-success px-4">Simpan Data</button>
                    <button type="reset" class="btn btn-light" onclick="resetForm()">Reset</button>
                </div>
            </form>
        </div>
    </div>



    <!-- KOLOM KANAN: DAFTAR SEMUA PENERBIT -->
    <div class="col-md-8">
        <div class="card card-custom p-4 bg-white mb-4">
            <h5 class="fw-bold mb-4">Daftar Penerbit</h5>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th width="50">No</th>
                            <th>Nama Penerbit</th>
                            <th>Alamat</th>
                            <th>Telepon</th>
                            <th width="150" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php

                        $no = 1;
                        // Ngambil semua data dari tabel 'penerbit', diurutkan dari yang terbaru 
                        $query = mysqli_query($koneksi, "SELECT * FROM penerbit
                            ORDER BY id_penerbit DESC");

                        // Nampilin data penerbit satu per satu ke baris tabel
                        while ($row = mysqli_fetch_assoc($query)):

                        ?>


                            <tr>
                                <td class="text-center"><?= $no++ ?></td>
                                <td><?= $row['nama_penerbit' ]; ?></td>
                                <td><?= $row['alamat']; ?></td>
                                <td><?= $row['telepon']; ?></td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-info text-white" onclick="editData(<?=                                                                  $row['id_penerbit'] ?>, '<?= $row['nama_penerbit'] ?>', '<?= $row['alamat'] ?>', '<?= $row['telepon'] ?>')">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <a href="?hapus=<?= $row['id_penerbit'] ?>" class="btn btn-sm 
                                    btn-danger" onclick="return confirm('Yakin akan menghapus data?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>

                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Fungsi mode edit Reset Form -->
    <!-- Ngebuat 1 form di sebelah kiri bisa gantian dipake buat Tambah & Edit tanpa
    perlu pindah halaman atau bikin pop-up baru. -->
    <script>
        function resetForm() {
             // Balikin form ke mode "Tambah Baru" & kosongin semua kotak pas tombol Reset diklik
    
            document.getElementById('id_penerbit').value = "";
            document.getElementById('nama_penerbit').value = "";
            document.getElementById('alamat').value = "";
            document.getElementById('telepon').value = "";
            document.querySelector('button[name="simpan"]').innerHTML = "Simpan Data";
        }

         // Masukin ID, Nama, Alamat & Telepon ke kotak input di kiri pas tombol biru (Edit) diklik
        function editData(id, nama, alamat, telepon) {
            document.getElementById('id_penerbit').value = id;
            document.getElementById('nama_penerbit').value = nama;
            document.getElementById('alamat').value = alamat;
            document.getElementById('telepon').value = telepon;

             // Ganti tulisan tombol hijau dari "Simpan Data" jadi "Update Data"
            document.querySelector('button[name="simpan"]').innerHTML = "Update Data";
        }
    </script>

    <?php require_once '../layouts/footer.php';
