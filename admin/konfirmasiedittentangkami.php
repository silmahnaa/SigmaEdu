<?php
session_start();
include('../koneksi/koneksi.php');

// Ambil data dari form dengan method post
$nama_pengembang1 = $_POST['nama_pengembang1']?? '';    // JIKA KOSONG, DIISI STRING KOSONG
$nama_pengembang2 = $_POST['nama_pengembang2'] ?? ''; 
$deskripsi    = $_POST['deskripsi'] ?? '';  

// Ambil data lama untuk ambil nama file foto lama
$sql = "SELECT * FROM `tentang_kami` LIMIT 1";
$query = mysqli_query($koneksi, $sql);
$data = mysqli_fetch_assoc($query);

// ID UNIK UNTUK TABEL TENTANG_KAMI
$id_tentang = $data['id_tentang'];
// NAMA FILE FOTO LAMA PENGEMBANG 1
$foto_lama1 = $data['foto_pengembang1'];
// NAMA FILE FOTO LAMA PENGEMBANG 2
$foto_lama2 = $data['foto_pengembang2'];

// Cek input wajib
if (empty($nama_pengembang1)) {
    header("Location: edittentangkami.php?notif=editkosong&jenis=nama pengembang 1");
    exit();
} elseif (empty($nama_pengembang2)) {
    header("Location: edittentangkami.php?notif=editkosong&jenis=nama pengembang 2");
    exit();
}

// Siapkan variabel untuk foto
$foto_pengembang1 = $foto_lama1;
$foto_pengembang2 = $foto_lama2;

// Cek dan proses upload foto 1
if (!empty($_FILES['foto_pengembang1']['tmp_name'])) {
    $lokasi1 = $_FILES['foto_pengembang1']['tmp_name']; // LOKASI FILE SEMENTARA
    $nama1 = $_FILES['foto_pengembang1']['name'];   // NAMA FILE ASLI
    $tujuan1 = '../images/' . $nama1;    // TUJUAN AKHIR SIMPAN FILE

    // JIKA BERHASIL DIPINDAHKAN KE FOLDER FOTO
    if (move_uploaded_file($lokasi1, $tujuan1)) {
        // HAPUS FOTO LAMA JIKA ADA
        if (!empty($foto_lama1)) {
            // unlink("foto/$foto_lama1");
        }
        // GANTI VARIABEL DENGAN NAMA FILE BARU
        $foto_pengembang1 = $nama1;
    }
}

// Cek dan proses upload foto 2
if (!empty($_FILES['foto_pengembang2']['tmp_name'])) {
    $lokasi2 = $_FILES['foto_pengembang2']['tmp_name'];
    $nama2 = $_FILES['foto_pengembang2']['name'];
    $tujuan2 = '../images/' . $nama2;

    if (move_uploaded_file($lokasi2, $tujuan2)) {
        if (!empty($foto_lama2)) {
            // unlink('foto/' . $foto_lama2);
        }
        $foto_pengembang2 = $nama2;
    }
}

// Update ke database
$sql_update = "UPDATE `tentang_kami` SET 
    `nama_pengembang1` = '$nama_pengembang1',
    `foto_pengembang1` = '$foto_pengembang1',
    `nama_pengembang2` = '$nama_pengembang2',
    `foto_pengembang2` = '$foto_pengembang2',
    `deskripsi` = '$deskripsi'
    WHERE `id_tentang` = '$id_tentang'";

mysqli_query($koneksi, $sql_update);

// SETELAH BERHASIL, KEMBALI KE HALAMAN TENTANGKAMI
header("Location: tentangkami.php?notif=editberhasil");
exit();
?>
