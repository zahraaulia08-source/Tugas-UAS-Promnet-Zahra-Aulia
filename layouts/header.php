<?php
session_start();
require_once '../config/db.php';

// Cek Login
if (!isset($_SESSION['id_pengguna'])) {
    header('location:../login.php');
    exit;
}


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Mini Perpus</title>
    <!-- Bootstrap 5 -->
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <!-- Font Awesome  -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css">


    <style>
        :root {
            --sidebar-bg: #1b5e20;
            --premium-gold: #c5a021;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: #f4f7f6;
        }

        #wrapper {
            display: flex;
            min-height: 100vh;
        }

        #sidebar-wrapper {
            width: 280px;
            background: var(--sidebar-bg);
            color: white;
            transition: all 0.3s;
            position: relative;
            z-index: 1000;
        }

        .sidebar-heading {
            padding: 2rem 1.5rem;
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--premium-gold);
            text-align: center;
        }

        .list-group-item {
            background-color: transparent;
            color: rgba(255, 255, 255, 0.8);
            border: none;
            padding: 1rem 1.5rem;
            transition: all 0.3s;
            display: flex;
            align-items: center;
        }

        .list-group-item i {
            width: 25px;
            margin-right: 15px;
        }

        .list-group-item:hover,
        .list-group-item:active {
            background-color: rgba(255, 255, 255, 0.2);
            color: white;
            border-left: 4px solid var(--premium-gold);
        }

        #page-content-wrapper {
            flex: 1;
            padding: 20px;
            width: 100%;
            overflow-x: hidden;
        }

        .top-navbar {
            background: white;
            padding: 15px 30px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        .card-custom {
            border: none;
            border-radius: 20px;
            box-shadow: 4px 15px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s;
        }

        .card-custom:hover {
            transform: translateY(-5px);
        }

        .profile-img-nav {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }

        .pagination-wrapper {
            display: flex;
            justify-content: center;
            margin-top: 25px;
            padding: 15px;
            background-color: #f8fafc;
            border: 1px solid #eef2f7;
            border-radius: 12px;
        }

        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .pagination a,
        .pagination-disabled {
            display: flex;
            justify-content: center;
            align-items: center;
            min-width: 42px;
            height: 42px;
            padding: 0 14px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            border-radius: 10px;
            transition: all 0.2s ease;
        }

        .pagination a {
            color: #374151;
            background-color: #ffffff;
            border: 1px solid #e5e7eb;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06);
        }

        .pagination a:hover {
            background-color: #1b5e20;
            color: white;
            border-color: #1b5e20;
            transform: translateY(-2px);
        }

        .pagination a.active {
            background-color: #1b5e20;
            color: white;
            border-color: #1b5e20;
        }

        .pagination .prev,
        .pagination .next {
            padding-left: 18px;
            padding-right: 18px;
        }

        .pagination-disabled {
            color: #9ca3af;
            background-color: #f3f4f6;
            border: 1px solid #e5e7eb;
            cursor: not-allowed;
        }


        @media (max-width: 768px) {
            #sidebar-wrapper {
                margin-left: -280px;
                position: fixed;
                height: 100vh;
                box-shadow: 10px 0 15px rgba(0, 0, 0, 0.01);
            }

            #wrapper.toggled #sidebar-wrapper {
                margin-left: 0;
            }

            #wrapper.toggled:after {
                content: "";
                position: fixed;
                top: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.05);
                z-index: 999;
            }
        }
    </style>


</head>

<body>
    <div id="wrapper" class="d-flex">

        <!-- sidebar -->
        <div id="sidebar-wrapper">
            <div class="sidebar-heading d-flex justify-content-between items-center">
                <span><i class="fas fa-book-reader me-2"></i>MiniPerpus</span>
                <button class="btn btn-link text-white d-md-none" id="sidebar-close">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <div class="list-group list-group-flush">
                <?php if ($_SESSION['level'] == 'admin' || $_SESSION['level'] == 'petugas'): ?>
                    <!-- buat menu dashboard -->
                    <a href="dashboard.php" class="list-group-item list-group-action">
                        <i class="fas fa-th-large"></i>Dashboard
                    </a>

                    <!-- melakukan pembatasan akses master data -->
                    <?php if ($_SESSION['level'] == 'admin'): ?>
                        <div class="mt-3 px-4 mb-2 small text-uppercase opacity-50">Master Data</div>
                        <a href="kategori.php" class="list-group-item list-group-action">
                            <i class="fas fa-tags"></i>Kategori
                        </a>
                        <a href="penerbit.php" class="list-group-item list-group-action">
                            <i class="fas fa-building"></i>Penerbit
                        </a>
                        <a href="buku.php" class="list-group-item list-group-action">
                            <i class="fas fa-book"></i>Buku
                        </a>
                    <?php endif; ?>

                    <!-- Buat judul transaksi -->
                    <div class="mt-3 px-4 mb-2 small text-uppercase opacity-50">Transaksi</div>
                    <a href="peminjaman.php" class="list-group-item list-group-action">
                        <i class="fas fa-exchange-alt"></i>Peminjaman
                    </a>
                    <a href="laporan.php" class="list-group-item list-group-action">
                        <i class="fas fa-file-invoice"></i>Laporan
                    </a>

                    <!-- Buat judul profil -->
                    <div class="mt-3 px-4 mb-2 small text-uppercase opacity-50">Akun</div>
                    <a href="Profil.php" class="list-group-item list-group-action">
                        <i class="fas fa-user-circle"></i>Profil
                    </a>
                    <a href="../logout.php" class="list-group-item list-group-action text-danger">
                        <i class="fas fa-sign-out-alt"></i>Keluar
                    </a>

                <?php else: ?>
                    <!-- menu khusus selain admin & petugas (user) -->
                    <a href="dashboard.php" class="list-group-item list-group-action">
                        <i class="fas fa-th-large"></i>Dashboard
                    </a>
                    <div class="mt-3 px-4 mb-2 small text-uppercase opacity-50">Katalog</div>
                    <a href="katalog.php" class="list-group-item list-group-action">
                        <i class="fas fa-book"></i>Katalog Buku
                    </a>
                    <div class="mt-3 px-4 mb-2 small text-uppercase opacity-50">Transaksi</div>
                    <a href="peminjaman.php" class="list-group-item list-group-action">
                        <i class="fas fa-exchange-alt"></i>Peminjaman
                    </a>
                    <a href="riwayat.php" class="list-group-item list-group-action">
                        <i class="fas fa-history"></i>Riwayat Pinjam
                    </a>

                    <div class="mt-3 px-4 mb-2 small text-uppercase opacity-50">Akun</div>
                    <a href="profil.php" class="list-group-item list-group-action">
                        <i class="fas fa-user-circle"></i>Profil
                    </a>
                    <a href="../logout.php" class="list-group-item list-group-action text-danger">
                        <i class="fas fa-sign-out-alt"></i>Keluar
                    </a>
                <?php endif; ?>
            </div>
        </div>


        <!-- content -->
        <div id="page-content-wrapper">
            <div class="top-navbar d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center">
                    <button class="btn btn-light me-3" id="menu-toggle">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h5 class="mb-0 fw-bold d-none d-md-block">Library Administration Panel</h5>
                </div>
                <div class="d-flex align-items-center">
                    <div class="text-end me-3 d-none d-md-block">
                        <div class="fw-bold">
                            <?= $_SESSION['nama_lengkap'] ?>
                        </div>
                        <small class="text-muted text-uppercase">
                            <?= $_SESSION['level'] ?>
                        </small>
                    </div>
                    <img src="../uploads/profil/<?= ($_SESSION['foto']) ?? 'default.png' ?>"
                        alt="Profil" class="profile-img-nav border border-2 border-success">
                </div>

            </div>


            <div class="container-fluid p-0">
                <!-- Konten halaman disini -->