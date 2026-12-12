<?php
require_once '../layouts/header.php';

// NGAMBIL DATA PROFIL PENGGUNA YANG LAGI LOGIN
$id_pengguna = $_SESSION['id_pengguna'];
$user = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM pengguna 
WHERE id_pengguna = '$id_pengguna'"));

// logic untuk meng update

// Proses tambah/update data
if (isset($_POST['update'])) {
    // Nangkep ketikan nama lengkap, username, sama password baru)
    $nama_lengkap = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password_baru = $_POST['password'];

    // menghandel upload Foto Profil
    $foto = $user['foto']; 
    if ($_FILES['foto']['name'] != "") {
        $nama_file = time() . '_' . $_FILES['foto']['name'];
        $tmp_file = $_FILES['foto']['tmp_name'];
        $path = "../uploads/profil/" . $nama_file;
        
        if (move_uploded_file($tmp_file, $path)) {
            $foto = $nama_file;
            // hapus foto lama
            if ($user['foto'] != "default.png" && file_exists('../uploads/profil/' . $user['foto'])) {
                unlink("../uploads/profil/" . $user['foto']);
            }
            $_SESSION['foto'] = $foto;
        }
    }
    
    $query = "UPDATE pengguna SET nama_lengkap='$nama_lengkap', username='$username', 
    foto='$foto'";

     // Kalau kotak password baru diisi, acak passwordnya (password_hash) & ikutin ke query UPDATE.
    // Kalau dikosongin, password lama nggak ikut diubah.
    if (!empty($password_baru)) {
        $hash = password_hash($password_baru, PASSWORD_DEFAULT);
        $query .= ", password='$hash'";
    }
    $query .= " WHERE id_pengguna = '$id_pengguna'";

    if (mysqli_query($koneksi, $query)) {
        $_SESSION['nama_lengkap'] = $nama_lengkap;
        echo "<script>alert('Data pengguna berhasil disimpan!'); window.location='profil.php';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan data: " . mysqli_error($koneksi) . "');</script>";
    }
}



?>

<!-- tampilan 2 kolom -->

<!-- kolom kiri foto dan level akun -->
<div class="row">
    <div class="col-md-4">
        <div class="card card-custom p-4 bg-white text-center">
            <img src="../uploads/profil/<?= $user['foto'] ?>" alt="Foto Profil" class="rounded-circle 
            mx-auto mb-3" style="width: 150px; height: 150px;object-fit:cover">
            <h5 class="fw-bold"><?= $user['nama_lengkap'] ?></h5>
            <span class="badge bg-success mb-3"><?= $user['level'] ?></span>
        </div>
    </div>
    <!-- yang kolom profil -->
        <div class="col-md-8">
        <div class="card card-custom p-4 bg-white">
            <h5 class="fw-bold mb-4">Pengaturan Profil</h5>
            <form action="" method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="" class="form-label=">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" class="form-control" 
                value="<?= $user['nama_lengkap'] ?>" required>
            </div>
            <div class="mb-3">
                <label for="" class="form-label=">Username</label>
                <input type="text" name="username" class="form-control" 
                value="<?= $user['username'] ?>" required>
            </div>
            <div class="mb-3">
                <label for="" class="form-label=">Password Baru</label>
                <input type="text" name="password" class="form-control" 
                placeholder="Kosongkan jika tidak ingin menganti password.">
            </div>
            <div class="mb-3">
                <label for="" class="form-label=">Foto Profil</label>
                <input type="file" name="foto" class="form-control" 
                accept="image/*">
            </div>
            <button type="submit" name="update" class="btn btn-success px-4">Simpan Perubahan</button>
            </form>
        </div>
    </div>
</div>









<?php
require_once '../layouts/footer.php';
?>