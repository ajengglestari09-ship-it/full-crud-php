<?php 
session_start();
if (!isset($_SESSION["login"])) {
    echo "<script>
            alert('Anda harus login terlebih dahulu!');
            document.location.href = 'login.php';
          </script>";
          exit;
    
}

$title = 'Ubah Barang';

include 'layout/header.php';

// Validasi: Cek apakah id_barang ada di URL
if (!isset($_GET['id_barang'])) {
    echo "<script>
            alert('Pilih data yang ingin diubah terlebih dahulu!');
            document.location.href = 'index.php';
          </script>";
    exit;
}

// Ambil id_barang dari URL
$id_barang = (int)$_GET['id_barang'];

// Query data barang berdasarkan id
$barang = select("SELECT * FROM barang WHERE id_barang = $id_barang")[0];

// Cek apakah tombol ubah ditekan
if (isset($_POST['ubah'])) {
    if (update_barang($_POST) > 0) {
        echo "<script>
                alert('Data Barang Berhasil Diubah!');
                document.location.href = 'index.php';
              </script>";
    } else {
        echo "<script>
                alert('Data Barang Gagal Diubah!');
                document.location.href = 'index.php';
              </script>";
    }
}
?>

<div class="container mt-5">
    <h1>Ubah Barang</h1>
    <hr>
    
    <form action="" method="POST">
        <!-- Input Hidden untuk menyimpan id_barang -->
        <input type="hidden" name="id_barang" value="<?= $barang['id_barang']; ?>">

        <div class="mb-3">
            <label for="nama" class="form-label">Nama Barang</label>
            <input type="text" class="form-control" id="nama" name="nama" value="<?= $barang['nama']; ?>" placeholder="Nama Barang . . ." required>
        </div>

        <div class="mb-3">
            <label for="jumlah" class="form-label">Jumlah Barang</label>
            <input type="number" class="form-control" id="jumlah" name="jumlah" value="<?= $barang['jumlah']; ?>" placeholder="Jumlah Barang . . ." required>
        </div>

        <div class="mb-3">
            <label for="harga" class="form-label">Harga Barang</label>
            <input type="number" class="form-control" id="harga" name="harga" value="<?= $barang['harga']; ?>" placeholder="Harga Barang . . ." required>
        </div>

        <button type="submit" name="ubah" class="btn btn-primary" style="float: right;">Ubah</button>
    </form>
</div>

<?php include 'layout/footer.php'; ?>