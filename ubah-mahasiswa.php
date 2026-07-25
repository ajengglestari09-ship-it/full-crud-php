<?php 
session_start();
if (!isset($_SESSION["login"])) {
    echo "<script>
            alert('Anda harus login terlebih dahulu!');
            document.location.href = 'login.php';
          </script>";
          exit;
    
}

$title = 'Ubah Mahasiswa';

include 'layout/header.php';

if (isset($_POST['ubah'])) {
  if (update_mahasiswa($_POST) > 0) {
    echo "<script>
            alert('Data Mahasiswa Berhasil DiUbah!');
            document.location.href = 'mahasiswa.php';
          </script>";
  } else {
    echo "<script>
            alert('Data Mahasiswa Gagal DiUbah!');
            document.location.href = 'mahasiswa.php';
          </script>";
  }
}

$id_mahasiswa = (int)$_GET['id_mahasiswa'];
$mahasiswa = select("SELECT * FROM mahasiswa WHERE id_mahasiswa = $id_mahasiswa")[0];

?>
<div class="container mt-5">
    <h1>Ubah Data Mahasiswa</h1>
    <hr>
    
    <form action="" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id_mahasiswa" value="<?= $mahasiswa['id_mahasiswa']; ?>">
        <input type="hidden" name="fotoLama" value="<?= $mahasiswa['foto']; ?>">
        
        <div class="mb-3">
            <label for="nama" class="form-label">Nama Mahasiswa</label>
            <input type="text" class="form-control" id="nama" name="nama" placeholder="Nama Mahasiswa . . ." required value="<?= $mahasiswa['nama']; ?>">
        </div>
          
        <div class="mb-3 col-6">
            <label for="prodi" class="form-label">Program Prodi</label>
            <select class="form-control" id="prodi" name="prodi" required>
                <?php $prodi = $mahasiswa['prodi']; ?>
                <option value="">-- Pilih Prodi --</option>
                <option value="Teknik Informatika" <?= $prodi == 'Teknik Informatika' ? 'selected' : null ?>>Teknik Informatika</option>
                <option value="Sistem Informasi" <?= $prodi == 'Sistem Informasi' ? 'selected' : null ?>>Sistem Informasi</option>
                <option value="Teknik Komputer" <?= $prodi == 'Teknik Komputer' ? 'selected' : null ?>>Teknik Komputer</option>
            </select>
        </div>
        
        <div class="mb-3 col-6">
            <label for="jk" class="form-label">Jenis Kelamin</label>
            <select class="form-control" id="jk" name="jk" required>
                <?php $jk = $mahasiswa['jk']; ?>
                <option value="">-- Pilih Jenis Kelamin --</option>
                <option value="Laki-laki" <?= $jk == 'Laki-laki' ? 'selected' : null ?>>Laki-laki</option>
                <option value="Perempuan" <?= $jk == 'Perempuan' ? 'selected' : null ?>>Perempuan</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="telepon" class="form-label">Telepon</label>
            <input type="text" class="form-control" id="telepon" name="telepon" placeholder="Telepon . . ." required value="<?= $mahasiswa['telepon']; ?>">
        </div>

         <div class="mb-3">
            <label for="alamat" class="form-label">Alamat</label>
            <textarea name="alamat" id="alamat"><?= $mahasiswa['alamat']; ?></textarea>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" placeholder="Email . . ." required value="<?= $mahasiswa['email']; ?>">
        </div>

        <div class="mb-3">
            <label for="foto" class="form-label">Foto</label>
            <input type="file" class="form-control" id="foto" name="foto">
            <p>
                <small>Gambar Sebelumnya: </small>
            </p>
            <img src="assets/img/<?= $mahasiswa['foto']; ?>" alt="Foto Mahasiswa" width="100px">
        </div>

        <button type="submit" name="ubah" class="btn btn-primary" style="float: right;">Ubah</button>
    </form>
</div>

<?php include 'layout/footer.php'; ?>