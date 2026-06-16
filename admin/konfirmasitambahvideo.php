<?php
session_start();
include('../koneksi/koneksi.php');

if (isset($_POST['submit'])) {
    // Ambil data dari form
    $judul_video = $_POST['judul_video'];
    $deskripsi_singkat = $_POST['deskripsi_singkat'];
    $deskripsi = $_POST['deskripsi'];
    $link_video = $_POST['link_video']; // input harus berupa link embed YouTube 

    // Validasi input
    if (empty($judul_video)) {
        header("Location:tambahvideo.php?notif=tambahkosong&jenis=judul video");
        exit;
    } else if (empty($deskripsi_singkat)) {
        header("Location:tambahvideo.php?notif=tambahkosong&jenis=deskripsi singkat");
        exit;
    } else if (empty($deskripsi)) {
        header("Location:tambahvideo.php?notif=tambahkosong&jenis=deskripsi");
        exit;
    } else if (empty($link_video)) {
        header("Location:tambahvideo.php?notif=tambahkosong&jenis=link video");
        exit;
    }

    // UPLOAD THUMBNAIL
    $foto = ''; // Default kosong
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $nama_foto = $_FILES['foto']['name'];
        $lokasi_foto = $_FILES['foto']['tmp_name'];
        $foto = basename($nama_foto); // Simpan hanya nama file
        $direktori_foto = 'thumbnail_video/' . $foto;

        // Proses pindah file
        if (!move_uploaded_file($lokasi_foto, $direktori_foto)) {
            // Jika gagal upload, tampilkan error dan kembali
            echo "<script>alert('Gagal mengupload thumbnail. Pastikan folder thumbnail_video bisa ditulis.'); window.location='tambahvideo.php';</script>";
            exit;
        }
    } else {
        echo "<script>alert('Thumbnail wajib diunggah'); window.location='tambahvideo.php';</script>";
        exit;
    }

    // Simpan ke database
    $sql = "INSERT INTO `video` (`judul_video`, `deskripsi_singkat`, `deskripsi`, `foto`, `link_video`) 
            VALUES ('$judul_video', '$deskripsi_singkat', '$deskripsi', '$foto', '$link_video')";
    mysqli_query($koneksi, $sql);

    // Redirect jika berhasil
    header("Location:video.php?notif=tambahberhasil");
    exit;
}
?>
