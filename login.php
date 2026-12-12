<?php
session_start();
// koneksi database
require_once 'config/db.php'; 

// jika sudah login
if(isset($_SESSION['id_pengguna'])){
    if($_SESSION['level'] == 'admin' || $_SESSION['level'] == 'petugas'){
        header('Location:admin/dashboard.php');
    }else{
        header('Location:user/dashboard.php');
    }
    exit; 
}

$error = "";

// jika login di klik akan di proses disini
if(isset($_POST['login'])){
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password'];

    $query = "SELECT * FROM pengguna WHERE username = '$username'";
    $result = mysqli_query($koneksi, $query);

    if(mysqli_num_rows($result) === 1){
        $user = mysqli_fetch_assoc($result);
        if(password_verify($password, $user['password'])){
            // set session 
            $_SESSION['id_pengguna'] = $user['id_pengguna'];
            $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['level'] = $user['level'];
            $_SESSION['foto'] = $user['foto'];

            if($user['level'] == 'admin' || $user['level'] == 'petugas'){
                header('Location:admin/dashboard.php');
            }else{
                header('Location:user/dashboard.php');
            }
            exit;
        }else{
            $error = "Password salah!";
        }
    }else{
        $error = "Username tidak ditemukan!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login MiniPerpus</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background: linear-gradient(135deg, #1b5e20 0%, #4c494c 100%);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-card{
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 400px;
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

<!-- bagian atas -->
<div class="login-card">
    <div class="text-center mb-4">
        <h3 class="fw-bold text-success">MiniPerpus</h3>
        <p class="text-muted">Silahkan Login untuk mengelola perpus</p>
    </div>

    <!-- tempat menampilkan error -->
    <?php if($error): ?>
        <div class="alert alert-danger">
            <?= $error; ?>
        </div>
    <?php endif; ?>

    <!-- bagian form -->
    <form action="" method="POST"> 
        <div class="mb-3">
            <label for="" class="form-label">Username</label>
            <input type="text" name="username" class="form-control" placeholder="Masukan Username" required>
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Masukan Password" required>
        </div>
        <button type="submit" name="login" class="btn btn-success w-100">Login Sekarang</button>
    </form>

    <div class="text-center mt-4">
        <span class="small text-muted">Belum punya akun?</span> <a href="register.php" class="text-success text-decoration-none small fw-bold">Daftar Sekarang</a><br>
        <a href="index.php" class="text-muted text-decoration-none small">Kembali ke Beranda</a>
    </div>
</div>

</body>
</html>