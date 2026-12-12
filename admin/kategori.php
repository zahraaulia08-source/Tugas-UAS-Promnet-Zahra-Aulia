<?php
require_once '../layouts/header.php';

// cara agar user selain admin gabisa akses walaupun tau url
if($_SESSION['level'] != 'admin'){
    echo "<script>alert('Anda tidak berhak menggunakan halaman ini!');
    window.location='dashboard.php';
    </script>";
} 

// Proses form disini
if (isset($_POST['simpan'])) {
    $nama_kategori = mysqli_real_escape_string($koneksi, $_POST['nama_kategori']);
     // Nangkep ID kategori
    $id_kategori = mysqli_real_escape_string($koneksi, $_POST['id_kategori'] ?? '');

    if ($id_kategori == "") {
         // Kalau ID kosong -> masukin sebagai kategori baru ke tabel 'kategori'
        $query = "INSERT INTO kategori (nama_kategori) VALUES ('$nama_kategori')";
    } else {
          // Kalau ID ada -> ubah nama kategori yang dipilih sesuai ID-nya
        $query = "UPDATE kategori SET nama_kategori = '$nama_kategori' WHERE id_kategori = '$id_kategori'";
    }

    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Data Berhasil Disimpan!'); window.location='kategori.php';</script>";
    }
}
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];

    // Cek apakah kategori masih dipakai di tabel buku
    $cek = mysqli_query($koneksi, "SELECT * FROM buku WHERE id_kategori = '$id'");
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('Kategori gagal dihapus karena masih digunakan oleh data buku!'); window.location='kategori.php';</script>";
        exit;
    }


     // Kalau nggak dipakai buku mana pun, hapus kategorinya dari tabel 'kategori'
    mysqli_query($koneksi, "DELETE FROM kategori WHERE id_kategori = '$id'");
    echo "<script>alert('Kategori berhasil dihapus!'); window.location='kategori.php';</script>";
    exit;
}


?>

<!-- KOLOM KIRI: FORM TAMBAH / EDIT KATEGORI -->
<div class="row">
    <div class="col-md-4">
        <div class="card card-custom p-4 bg-white mb-4">
            <h5 class="fw-bold mb-4">Form Kategori</h5>
            <form action="" method="POST">
                <input type="hidden" name="id_kategori" id="id_kategori">
                <div class="mb-3">
                    <label for="" class="form-label">Nama kategori</label>
                    <input type="text" name="nama_kategori" id="nama_kategori"
                        class="form-control" placeholder="Contoh Pemrograman">
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" name="simpan" class="btn btn-success px-4">Simpan Data</button>
                    <button type="reset" class="btn btn-light" onclick="resetForm()">Reset</button>
                </div>
            </form>
        </div>
    </div>

    <!-- KOLOM KANAN: DAFTAR SEMUA KATEGORI -->
    <div class="col-md-8">
        <div class="card card-custom p-4 bg-white mb-4">
            <h5 class="fw-bold mb-4">Daftar Kategori</h5>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th width="50">No</th>
                            <th>Nama Kategori</th>
                            <th widht="150" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        
                        // Ngambil semua data dari tabel 'kategori', diurutkan dari yang terbaru (DESC)
                        $query = mysqli_query($koneksi, "SELECT * FROM kategori 
                            ORDER BY id_kategori DESC");
                        while ($row = mysqli_fetch_assoc($query)):

                        ?>
                            <tr>
                                <td class="text-center"><?= $no++ ?></td>
                                <td><?= $row['nama_kategori']; ?></td>
                                <td class="text-center">

                                    <!-- Tombol Edit: ngirim ID & Nama Kategori ke fungsi JavaScript editData() -->
                                    <button class="btn btn-sm btn-info text-white" onclick="editData(<?=
                                    $row['id_kategori'] ?>, '<?= $row['nama_kategori'] ?>')">
                                        <i class="fas fa-edit"></i>
                                    </button>

                                    <!-- Tombol Hapus: ngirim ID lewat link ?hapus= -->
                                    <a href="?hapus=<?= $row['id_kategori'] ?>" class="btn btn-sm 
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

    <!-- Fungsinya untuk Reset Form dan mode edit -->
    <script>
        // Balikin form ke mode "Tambah Baru" pas tombol Reset diklik 
        function resetForm() {
            document.getElementById('id_kategori').value = "";
            document.querySelector('button[name="simpan"]').innerHTML = "Simpan Data";
        }

         // Masukin ID & Nama Kategori ke kotak input di kiri pas tombol biru (Edit)
        function editData(id, nama) {
            document.getElementById('id_kategori').value = id;
            document.getElementById('nama_kategori').value = nama;

             // Ganti tulisan tombol hijau dari "Simpan Data" jadi "Update Data"
            document.querySelector('button[name="simpan"]').innerHTML = "Update Data";
        }
    </script>






    <?php require_once '../layouts/footer.php';
