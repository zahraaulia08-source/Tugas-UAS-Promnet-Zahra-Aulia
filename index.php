<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mini Perpustakaan</title>
    <!-- Bootstrap 5 -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
     <!-- Font Awesome  -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css">

    <style>
        :root{
            --premium-green: #1b5e20;
            --premium-green-light: #4c894c;
            --premium-green-dark: #003300;
            --premium-gold: #c5a021;
        }

        body{
            font-family: 'Outfit', sans-serif;
            overflow-x: hidden;
        }
        .navbar{
            background-color: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }
        .hero-section{
            background: linear-gradient(135deg, var(--premium-green-dark) 0%, 
            var(--premium-green) 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .hero-section::after{
            content:'';
            position: absolute;
            top: -10%;
            right: -10%;
            width: 50%;
            height:120%;
            background: rgba(255, 255 , 255, 0.05);
            transform: rotate(15deg);
            z-indez: 1;
        }

        .hero-content{
            position: relative;
            z-index: 2;
        }
        
        .btn-premium{
            background-color: var(--premium-gold);
            color:white;
            border: none;
            padding: 12px 30px;
            border-radius:50px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(197, 160, 33, 0.3);
        }

        .btn-premium:hover{
            background-color: #d4ae24;
            color: white;
            transform: translateY(-3px);
            box-shadow: rgba(197, 160, 33, 0.4);
        }

        .btn-outline-premium{
            color:white;
            border: 2px solid white;
            padding: 11px 29px;
            border-radius:50px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(197, 160, 33, 0.3);
        }

        .btn-outline-premium:hover{
            background-color: white;
            color: var(--premium-green);
        }

        .feature-card{
            border: none;
            border-radius: 20px;
            padding: 30px;
            background: white;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05) ;
            transition: all 0.3s ease;
            height: 100%;
        } 
        .feature-card:hover{
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
        }
        .feature-icon {
            width: 70px;
            height: 70px;
            background: rgba(27, 94, 32, 0.1);
            color: var(--premium-green);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            margin-bottom: 20px;
        }
    </style>


</head>
<body>
    <!-- Navbar -->
     <nav class="navbar navbar-expand-lg navbar-light bg-white fixed-top shadow-sm">
        <div class="container">
            <a href="#" class="navbar-brand fw-bold text-success">
                <i class="fas fa-book-reader me-2"></i>MiniPerpus
            </a>
            <button class="navbar-toggler" type="button" 
            data-bs-toggle="collapse" data-bs-target="#navbarNav">
               <span class="navbar-toggler-icon"></span> 
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                   <li class="nav-item">
                        <a href="#beranda" class="nav-link">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a href="#fitur" class="nav-link">Fitur</a>
                    </li>
                    <li class="nav-item ms-lg-3">
                        <a href="login.php" class="btn btn-success px-4 rounded-pill">Login</a>
                    </li>
                    <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                        <a href="register.php" class="btn btn-outline-success px-4 rounded-pill">Register</a>
                    </li>
                </ul>
            </div>
        </div>
     </nav>

     <!-- Hero Section -->
      <section id="beranda" class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 hero-content">
                    <h1 class="display-3 fw-bold mb-4">Gerbang Ilmu Dalam 
                        <span style="color:var(--premium-gold)">Genggaman</span></h1>
                        <p class="lead mb-5 opacity-75">
                            Kelola Koleksi perpustakaan dengan lebih mudah, cepat, 
                            dan modern menggunakan Sistem Informasi Perpustakaan 
                            Mini.
                        </p>
                        <div class="d-flex gap-3">
                            <a href="login.php" class="btn btn-premium">Mulai 
                                Sekarang</a>
                            <a href="#fitur" class="btn btn-outline-premium"> Pelajari Fitur</a>
                        </div>
                </div>
                <div class="col-lg-6 d-none d-lg-block">
                    <img src="assets/img/library-logo.png" alt="Mini Perpus" 
                    class="img-fluid floating ms-lg-10">
                    
                </div>
            </div> 

        </div>

      </section>

     <!-- Section Fitur -->
<section id="fitur" class="py-5 bg-light">
    <div class="container py-5">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Fitur Utama</h2>
            <p class="text-muted">Kemudahan dalam setiap langkah pengelolaan perpustakaan</p>
        </div>
        <div class="row g-4">
            <!-- kotak 1 -->
            <div class="col-md-6">
                <div class="feature-card text-center">
                    <div class="feature-icon mx-auto">
                        <i class="fas fa-book"></i>
                    </div>
                    <h4>Katalog Buku</h4>
                    <p class="text-muted">
                        Kelola ribuan judul buku dengan mudah beserta kategori dan penerbitnya.
                    </p>
                </div>
            </div>
            <!-- kotak 2 -->
            <div class="col-md-6">
                <div class="feature-card text-center">
                    <div class="feature-icon mx-auto">
                        <i class="fas fa-exchange-alt"></i>
                    </div>
                    <h4>Peminjaman</h4>
                    <p class="text-muted">
                        Sistem transaksi peminjaman dan pengembalian yang terintegrasi.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
       
<!-- Footer -->
 <footer class="py-4 bg-dark text-white text-center">
    <div class="container">
        <p class="mb-0">
            copyright &copy; 2026 MiniPerpus - Library Informastion System.
        </p>
    </div>
 </footer>

 <!-- Bootsrap JS -->
<script src="assets/js/bootstrap.bundle.min.js"></script>

</body>
</html>