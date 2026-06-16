<?php
session_start();
include('../koneksi/koneksi.php');

if (isset($_POST['submit'])) {
    // AMBIL DATA DARI FORM
    $nama_game = $_POST['nama_game'];
    $deskripsi_singkat = $_POST['deskripsi_singkat'];
    $deskripsi = $_POST['deskripsi'];
    $link_game = $_POST['link_game']; // Diisi dengan nama file PHP game (misalnya: "tebakgambar.php")

    // VALIDASI: CEK APAKAH ADA YANG KOSONG
    if (empty($nama_game)) {
        header("Location:tambahgame.php?notif=tambahkosong&jenis=nama game");
        exit;
    } else if (empty($deskripsi_singkat)) {
        header("Location:tambahgame.php?notif=tambahkosong&jenis=deskripsi singkat game");
        exit;
    } else if (empty($deskripsi)) {
        header("Location:tambahgame.php?notif=tambahkosong&jenis=deskripsi");
        exit;
    } else if (empty($link_game)) {
        header("Location:tambahgame.php?notif=tambahkosong&jenis=nama link game");
        exit;
    }

    // PROSES UPLOAD THUMBNAIL
    $foto = ''; // Default: kosong
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $nama_foto = $_FILES['foto']['name'];
        $lokasi_foto = $_FILES['foto']['tmp_name'];
        $foto = basename($nama_foto); // Hanya nama file-nya saja
        $direktori_foto = 'thumbnail_game/' . $foto;

        // Pindahkan file ke folder tujuan
        if (!move_uploaded_file($lokasi_foto, $direktori_foto)) {
            echo "<script>alert('Gagal mengupload thumbnail. Pastikan folder thumbnail_game dapat ditulis.'); window.location='tambahgame.php';</script>";
            exit;
        }
    } else {
        echo "<script>alert('Thumbnail wajib diunggah'); window.location='tambahgame.php';</script>";
        exit;
    }

    // SIMPAN KE DATABASE
    $sql = "INSERT INTO `game` (`nama_game`, `deskripsi_singkat`, `deskripsi`, `foto`, `link_game`) 
            VALUES ('$nama_game', '$deskripsi_singkat', '$deskripsi', '$foto', '$link_game')";
    mysqli_query($koneksi, $sql);

    // REDIRECT JIKA BERHASIL
    header("Location:game.php?notif=tambahberhasil");
    exit;
}
?>
