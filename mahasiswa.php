<?php

// Aktifkan session jika belum berjalan
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. Cek Apakah User Sudah Login
if (!isset($_SESSION["login"])) {
    echo "<script>
            alert('Anda harus login terlebih dahulu!');
            document.location.href = 'login.php';
          </script>";
    exit;
}

// 2. Membatasi halaman: Hanya Admin (level 1) dan Operator Mahasiswa (level 3) yang boleh masuk
if (isset($_SESSION['level'])) {
    if ($_SESSION['level'] != 1 && $_SESSION['level'] != 3 && $_SESSION['level'] != '1' && $_SESSION['level'] != '3') {
        echo "<script>
                alert('Anda tidak memiliki akses ke halaman ini!');
                document.location.href = 'crud-modal.php';
              </script>";
        exit;
    }
}

$title = 'Daftar Mahasiswa';

// Panggil header (di dalamnya ada navbar & include config/app.php)
include 'layout/header.php';

// Ambil data mahasiswa dari database
$data_mahasiswa = select("SELECT * FROM mahasiswa ORDER BY id_mahasiswa ASC");

?>

<div class="container mt-5">
    <h1><i class="fas fa-users"></i> Data Mahasiswa</h1>
    <hr>
    
    <a href="tambah-mahasiswa.php" class="btn btn-primary mb-3">
        <i class="fas fa-plus-circle"></i> Tambah
    </a>

      <a href="download-excel-mahasiswa.php" class="btn btn-success mb-3">
        <i class="fas fa-file-excel"></i> Download Excel
    </a>

      <a href="download-pdf-mahasiswa.php" class="btn btn-danger mb-3">
        <i class="fas fa-file-pdf"></i> Download PDF
    </a>
    
    <table class="table table-bordered table-striped mt-3" id="table">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Prodi</th>
                <th>Jenis Kelamin</th>
                <th>Telepon</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $i = 1; ?>
            <?php foreach ($data_mahasiswa as $mahasiswa) : ?>
            <tr>
                <td><?= $i++; ?></td>
                <td><?= $mahasiswa['nama']; ?></td>
                <td><?= $mahasiswa['prodi']; ?></td>
                <td><?= $mahasiswa['jk']; ?></td>
                <td><?= isset($mahasiswa['telepon']) ? $mahasiswa['telepon'] : '-'; ?></td>
                <td width="25%" class="text-center">
                    <a href="detail-mahasiswa.php?id_mahasiswa=<?= $mahasiswa['id_mahasiswa']; ?>"
                       class="btn btn-secondary btn-sm">Detail</a>
                    <a href="ubah-mahasiswa.php?id_mahasiswa=<?= $mahasiswa['id_mahasiswa']; ?>"
                       class="btn btn-success btn-sm">Ubah</a>
                    <a href="hapus-mahasiswa.php?id_mahasiswa=<?= $mahasiswa['id_mahasiswa']; ?>"
                       class="btn btn-danger btn-sm" 
                       onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include 'layout/footer.php'; ?>