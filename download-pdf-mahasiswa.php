<?php

session_start();

if (!isset($_SESSION["login"])) {
    echo "<script>
            alert('Anda harus login terlebih dahulu!');
            document.location.href = 'login.php';
          </script>";
    exit;
}

if ($_SESSION['level'] != 1 and $_SESSION['level'] != 3) {
    echo "<script>
            alert('Anda tidak memiliki akses ke halaman ini!');
            document.location.href = 'crud-modal.php';
          </script>";
    exit;
}

require __DIR__ . '/vendor/autoload.php';
require 'config/app.php';

use Spipu\Html2Pdf\Html2Pdf;

$data_barang = select("SELECT * FROM mahasiswa");

$content = '<style type="text/css">
                .gambar {
                    width: 50px;
                }
            </style>';

$content .= '
<page>
    <table border="1" cellspacing="0" cellpadding="10">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Program Studi</th>
            <th>Jenis Kelamin</th>
            <th>Telepon</th>
            <th>Email</th>
            <th>Foto</th>
        </tr>';

$no = 1;
foreach ($data_barang as $barang) {
    // Jalur lokasi file foto di komputer
    $path_foto = __DIR__ . '/assets/img/' . $barang['foto'];

    // Cek apakah file foto benar-benar ada
    if (!empty($barang['foto']) && file_exists($path_foto)) {
        $foto_html = '<img src="' . $path_foto . '" class="gambar">';
    } else {
        $foto_html = '<span>No Image</span>';
    }

    $content .= '
        <tr>
            <td>' . $no++ . '</td>
            <td>' . $barang['nama'] . '</td>
            <td>' . $barang['prodi'] . '</td>
            <td>' . $barang['jk'] . '</td>
            <td>' . $barang['telepon'] . '</td>
            <td>' . $barang['email'] . '</td>
            <td>' . $foto_html . '</td>
        </tr>';
}

$content .= '
    </table>
</page>';

$html2pdf = new Html2Pdf();
$html2pdf->writeHTML($content);
ob_start();
$html2pdf->output('Laporan-mahasiswa.pdf');