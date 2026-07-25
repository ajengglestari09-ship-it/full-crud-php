<?php

function select($query) {
    global $db;

    $result = mysqli_query($db, $query);
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }

    return $rows;
}

function create_barang($data) {
    global $db;

    $nama    = strip_tags($_POST['nama']);
    $jumlah  = strip_tags($_POST['jumlah']);
    $harga   = strip_tags($_POST['harga']);
    $barcode = rand(100000, 999999);

    // Perbaikan: Menambahkan koma sebelum CURRENT_TIMESTAMP()
    $query = "INSERT INTO barang VALUES (null, '$nama', '$jumlah', '$harga', '$barcode', CURRENT_TIMESTAMP())";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

function update_barang($data) {
    global $db;

    $id_barang = strip_tags($_POST['id_barang']);
    $nama      = strip_tags($_POST['nama']);
    $jumlah    = strip_tags($_POST['jumlah']);
    $harga     = strip_tags($_POST['harga']);

    $query = "UPDATE barang SET nama='$nama', jumlah='$jumlah', harga='$harga' WHERE id_barang=$id_barang";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

function delete_barang($id_barang) {
    global $db;

    $query = "DELETE FROM barang WHERE id_barang=$id_barang";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

function create_mahasiswa($data) {
    global $db;

    $nama    = strip_tags($_POST['nama']);
    $prodi   = strip_tags($_POST['prodi']);
    $jk      = strip_tags($_POST['jk']);
    $telepon = strip_tags($_POST['telepon']);
    $alamat  = $post['alamat'];
    $email   = strip_tags($_POST['email']);

    // Perbaikan: Panggil fungsi upload_file() tanpa tanda $ dan cek keberhasilannya
    $foto = upload_file();

    if (!$foto) {
        return false;
    }
    
    $query = "INSERT INTO mahasiswa VALUES (null, '$nama', '$prodi', '$jk', '$telepon', '$alamat', '$email', '$foto')";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

function upload_file() {
    $namaFile   = $_FILES['foto']['name'];
    $ukuranFile = $_FILES['foto']['size'];
    $error      = $_FILES['foto']['error'];
    $tmpName    = $_FILES['foto']['tmp_name'];

    // Cek apakah yang diupload adalah gambar
    $ekstensiGambarValid = ['jpg', 'jpeg', 'png'];
    $ekstensiGambar      = explode('.', $namaFile);
    $ekstensiGambar      = strtolower(end($ekstensiGambar));

    if (!in_array($ekstensiGambar, $ekstensiGambarValid)) {
        echo "<script>
                alert('Format file tidak valid!');
                document.location.href = 'tambah-mahasiswa.php';
              </script>";
        die();
    }

    // Cek jika ukurannya terlalu besar
    if ($ukuranFile > 1000000) {
        echo "<script>
                alert('Ukuran gambar terlalu besar!');
              </script>";
        return false;
    }

    // Lolos pengecekan, gambar siap diupload
    $namaFileBaru  = uniqid();
    $namaFileBaru .= '.';
    $namaFileBaru .= $ekstensiGambar;

    move_uploaded_file($tmpName, 'assets/img/' . $namaFileBaru);

    return $namaFileBaru;
}

function delete_mahasiswa($id_mahasiswa) {
    global $db;

    $foto = select("SELECT foto FROM mahasiswa WHERE id_mahasiswa=$id_mahasiswa")[0];
    if (file_exists("assets/img/" . $foto['foto'])) {
        unlink("assets/img/" . $foto['foto']);
    }

    // Hapus data mahasiswa dari database
    $query = "DELETE FROM mahasiswa WHERE id_mahasiswa=$id_mahasiswa";
    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

function update_mahasiswa($post) {
    global $db;

    $id_mahasiswa = strip_tags($_POST['id_mahasiswa']);
    $nama         = strip_tags($_POST['nama']);
    $prodi        = strip_tags($_POST['prodi']);
    $jk           = strip_tags($_POST['jk']);
    $telepon      = strip_tags($_POST['telepon']);
    $alamat  = $post['alamat'];
    $email        = strip_tags($_POST['email']);
    $fotoLama     = strip_tags($_POST['fotoLama']);

    if ($_FILES['foto']['error'] === 4) {
        // Jika tidak ada file baru yang diunggah, gunakan foto lama
        $foto = $fotoLama;
    } else {
        // Jika ada file baru yang diunggah, lakukan proses upload
        $foto = upload_file();
        if (!$foto) {
            return false; // Jika upload gagal, hentikan proses
        }
    }

    $query = "UPDATE mahasiswa SET nama='$nama', prodi='$prodi', jk='$jk', telepon='$telepon', alamat='$alamat',
    email='$email', foto='$foto' WHERE id_mahasiswa=$id_mahasiswa";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

function create_akun($data) {
    global $db;

    $nama     = strip_tags($_POST['nama']);
    $username = strip_tags($_POST['username']);
    $email    = strip_tags($_POST['email']);
    $password = password_hash(strip_tags($_POST['password']), PASSWORD_DEFAULT);
    $level    = strip_tags($_POST['level']);

    $query = "INSERT INTO akun VALUES (null, '$nama', '$username', '$email', '$password', '$level')";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

function update_akun($data) {
    global $db;

    $id_akun  = strip_tags($_POST['id_akun']);
    $nama     = strip_tags($_POST['nama']);
    $username = strip_tags($_POST['username']);
    $email    = strip_tags($_POST['email']);
    $password = password_hash(strip_tags($_POST['password']), PASSWORD_DEFAULT);
    $level    = strip_tags($_POST['level']);

    $query = "UPDATE akun SET nama='$nama', username='$username', email='$email', 
    password='$password', level='$level' WHERE id_akun=$id_akun";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

function delete_akun($id_akun) {
    global $db;

    $query = "DELETE FROM akun WHERE id_akun=$id_akun";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}