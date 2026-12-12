<?php
session_start();
require_once 'config/db.php';

// Bagian atas (jika sudah login)
if(isset($_SESSION['id_pengguna'])){
    if($_SESSION['level'] == 'admin'){
        header('Location:admin/dashboard.php');
    }else{
        header('Location:user/katalog.php');
    }
    exit;
}

$error = "";

if(isset($_POST['register'])){
    $nama_lengkap = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password'];
    $konfirmasi_password = $_POST['konfirmasi_password'];

    // cek username sudah dipakai atau belum
    $cek = mysqli_query($koneksi, "SELECT * FROM pengguna WHERE username = '$username'");
    if(mysqli_num_rows($cek) > 0){
        $error = "Username sudah terdaftar!";
    }elseif($password !== $konfirmasi_password){
        $error = "Konfirmasi password tidak sesuai!";
    }else{
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        $level = "user";
        $foto = "default.png";

        $query = "INSERT INTO pengguna (nama_lengkap, username, password, level, foto) 
                  VALUES ('$nama_lengkap', '$username', '$password_hash', '$level', '$foto')";

        if(mysqli_query($koneksi, $query)){
            echo "<script>alert('Registrasi berhasil! Silahkan login.'); window.location='login.php';</script>";
            exit;
        }else{
            $error = "Gagal mendaftar: " . mysqli_error($koneksi);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun MiniPerpus</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background: linear-gradient(135deg, #1b5e20 0%, #4c494c 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .login-card{
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 420px;
            padding: 40px;
        }

        .btn-success{
            background-color: #1b5e20;
            border: none;
            padding: 12px;
            border-radius: 10px;
        }
    </style>
</head>
<body>

<div class="login-card">
    <div class="text-center mb-4">
        <h3 class="fw-bold text-success">MiniPerpus</h3>
        <p class="text-muted">Daftar akun pengunjung perpustakaan</p>
    </div>

    <?php if($error): ?>
        <div class="alert alert-danger">
            <?= $error; ?>
        </div>
    <?php endif; ?>

    <form action="" method="POST">
        <div class="mb-3">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" name="nama_lengkap" class="form-control" placeholder="Masukan Nama Lengkap" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" placeholder="Masukan Username" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Masukan Password" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Konfirmasi Password</label>
            <input type="password" name="konfirmasi_password" class="form-control" placeholder="Ulangi Password" required>
        </div>
        <button type="submit" name="register" class="btn btn-success w-100">Daftar Sekarang</button>
    </form>

    <div class="text-center mt-4">
        <span class="small text-muted">Sudah punya akun?</span> <a href="login.php" class="text-success text-decoration-none small fw-bold">Login</a><br>
        <a href="index.php" class="text-muted text-decoration-none small">Kembali ke Beranda</a>
    </div>
</div>

</body>
</html>