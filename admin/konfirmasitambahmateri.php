<?php
session_start();
include('../koneksi/koneksi.php');

if (isset($_POST['submit'])) {
    $judul_materi = $_POST['judul_materi'];
    $deskripsi_singkat = $_POST['deskripsi_singkat'];

    // Validasi input
    if (empty($judul_materi)) {
        header("Location:tambahmateri.php?notif=tambahkosong&jenis=judul materi");
        exit;
    } else if (empty($deskripsi_singkat)) {
        header("Location:tambahmateri.php?notif=tambahkosong&jenis=deskripsi_singkat");
        exit;
    }

    // UPLOAD THUMBNAIL
    $nama_foto = $_FILES['foto']['name'];
    $lokasi_foto = $_FILES['foto']['tmp_name'];
    $direktori_foto = 'thumbnail_pdf/' . $nama_foto;

    // UPLOAD PDF
    $nama_pdf = $_FILES['pdf']['name'];
    $lokasi_pdf = $_FILES['pdf']['tmp_name'];
    $direktori_pdf = '../materi/' . $nama_pdf;

    $upload_pdf = move_uploaded_file($lokasi_pdf, $direktori_pdf);
    $upload_foto = move_uploaded_file($lokasi_foto, $direktori_foto);
    if ($upload_pdf && $upload_foto) {
        $sql = "INSERT INTO `materi` (`judul_materi`, `foto`, `deskripsi_singkat`, `pdf`) 
                VALUES ('$judul_materi', '$nama_foto', '$deskripsi_singkat', '$nama_pdf')";
        mysqli_query($koneksi, $sql);

        header("Location:materi.php?notif=tambahberhasil");
        exit;
    } else {
        // Kirim notif untuk tahu yang gagal bagian mana
        $error_msg = "Upload gagal. ";
        if (!$upload_pdf) $error_msg .= "File PDF gagal diunggah. ";
        if (!$upload_foto) $error_msg .= "Thumbnail gagal diunggah.";

        // Simpan ke session kalau perlu, atau langsung tampil
        $_SESSION['error_upload'] = $error_msg;
        header("Location:tambahmateri.php?notif=gagalupload");
        exit;
    }
}
?>
