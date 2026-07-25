<?php

// Aktifkan session jika belum berjalan agar $_SESSION tidak error
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'config/app.php';

// --- SISTEM PROTEKSI AKSES HALAMAN BERDASARKAN LEVEL ---
$script_name = basename($_SERVER['SCRIPT_NAME']);

if (isset($_SESSION['level'])) {
    // 1. Jika Operator Mahasiswa (level 3) nekad/tidak sengaja buka index.php (Barang)
    if (($_SESSION['level'] == 3 || $_SESSION['level'] == '3') && $script_name == 'index.php') {
        header("Location: mahasiswa.php");
        exit;
    }
    
    // 2. Jika Operator Barang (level 2) nekad/tidak sengaja buka mahasiswa.php
    if (($_SESSION['level'] == 2 || $_SESSION['level'] == '2') && $script_name == 'mahasiswa.php') {
        header("Location: index.php");
        exit;
    }
}
?>

<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" 
    rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" 
    crossorigin="anonymous">
    
    <!-- DataTables Bootstrap 5 CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap5.min.css">

    <!-- Font Awesome 5 CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <title><?= $title ?? 'FULL CRUD PHP' ?></title>
    
  </head>
  <body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
      <div class="container-fluid">
        <a class="navbar-brand" href="#">CRUD PHP</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            
            <!-- Menu BARANG: Tampil untuk Admin (1) & Operator Barang (2) -->
            <?php if (isset($_SESSION['level']) && ($_SESSION['level'] == 1 || $_SESSION['level'] == 2 || $_SESSION['level'] == '1' || $_SESSION['level'] == '2')) : ?>
            <li class="nav-item">
              <a class="nav-link" href="index.php">BARANG</a>
            </li>
            <?php endif; ?>

            <!-- Menu MAHASISWA: Tampil untuk Admin (1) & Operator Mahasiswa (3) -->
            <?php if (isset($_SESSION['level']) && ($_SESSION['level'] == 1 || $_SESSION['level'] == 3 || $_SESSION['level'] == '1' || $_SESSION['level'] == '3')) : ?>
            <li class="nav-item">
              <a class="nav-link" href="mahasiswa.php">MAHASISWA</a>
            </li>
            <?php endif; ?>

            <!-- Menu MODAL & KELUAR: Tampil untuk SEMUA Level -->
            <li class="nav-item">
              <a class="nav-link" href="crud-modal.php">AKUN</a>
            </li>

            <li class="nav-item">
              <a class="nav-link" href="logout.php" onclick="return confirm('Yakin Ingin Keluar.?')">Keluar</a>
            </li>

          </ul> 
        </div>

        <!-- Tampilan Nama User di Pojok Kanan Navbar -->
        <div>
            <a class="navbar-brand" href="#"><?= $_SESSION['nama'] ?? 'User'; ?></a>
        </div>
      </div>
    </nav>