<?php
// Memulai session untuk mengambil data yang disimpan sebelumnya
session_start();

// Mengimpor koneksi ke database
include('../koneksi/koneksi.php');

// Mengecek apakah ada id_materi di dalam session
if(isset($_SESSION['id_materi'])){
    // Ambil id materi dari session
    $id_materi = $_SESSION['id_materi'];

    // Ambil data yang dikirimkan dari form (POST)
    $judul_materi = $_POST['judul_materi'];
    $deskripsi_singkat = $_POST['deskripsi_singkat'];

    // Fiel lama
    $foto = $_POST['foto_lama'];
    $pdf = $_POST['pdf_lama'];
    

    // CEK DAN UPLOAD FILE BARU (JIKA ADA)
    // THUMBNAIL BARU
    if (!empty($_FILES['foto']['name'])) {
        $nama_foto = $_FILES['foto']['name'];
        $lokasi_foto = $_FILES['foto']['tmp_name'];
        $direktori_foto = 'thumbnail_pdf/' . $nama_foto;

        if (move_uploaded_file($lokasi_foto, $direktori_foto)) {
            $foto = $nama_foto;
        }
    }

    // PDF BARU
    if (!empty($_FILES['pdf']['name'])) {
        $nama_pdf = $_FILES['pdf']['name'];
        $lokasi_pdf = $_FILES['pdf']['tmp_name'];
        $direktori_pdf = '../materi/' . $nama_pdf;

        if (move_uploaded_file($lokasi_pdf, $direktori_pdf)) {
            $pdf = $nama_pdf;
        }
    }

    // Validasi jika ada data yang kosong, arahkan kembali ke halaman edit
    if(empty($judul_materi) || empty($deskripsi_singkat) || empty($foto) || empty($pdf)){
        header("Location:editmateri.php?data=".$id_materi."&notif=editkosong");
    } else {
        // Query untuk mengupdate data pada tabel materi
        $sql = "UPDATE `materi` 
                SET `judul_materi` = '$judul_materi', 
                    `deskripsi_singkat` = '$deskripsi_singkat',
                    `foto` = '$foto', 
                    `pdf` = '$pdf' 
                WHERE `id_materi` = '$id_materi'";

        // Eksekusi query update ke database
        mysqli_query($koneksi, $sql);

        // Hapus data sesi id_materi agar tidak digunakan kembali
        unset($_SESSION['id_materi']);

        // Redirect ke halaman materi dengan notifikasi berhasil edit
        header("Location:materi.php?notif=editberhasil");
    }
}
?>
