<?php
// MULAI SESSION UNTUK MENGAMBIL ID_GAME YANG DISIMPAN SAAT EDIT
session_start();

// MENGHUBUNGKAN KE DATABASE
include('../koneksi/koneksi.php');

// CEK APAKAH ADA ID_GAME DI DALAM SESSION
if(isset($_SESSION['id_game'])){
    // AMBIL ID_GAME DARI SESSION
    $id_game = $_SESSION['id_game'];

    // AMBIL DATA YANG DIKIRIM DARI FORM (POST)
    $nama_game = $_POST['nama_game'];
    $deskripsi_singkat = $_POST['deskripsi_singkat'];
    $deskripsi = $_POST['deskripsi'];
    $link_game = $_POST['link_game'];

    // AMBIL THUMBNAIL LAMA (JIKA ADA)
    $foto_lama = $_POST['foto_lama'] ?? '';

    // CEK APAKAH SEMUA FIELD WAJIB TELAH DIISI
    if(empty($nama_game) || empty($deskripsi_singkat) || empty($deskripsi) || empty($link_game)){
        // JIKA ADA YANG KOSONG, KEMBALI KE FORM DENGAN NOTIFIKASI
        header("Location:editgame.php?data=".$id_game."&notif=editkosong");
    } else {
        // CEK APAKAH ADA FILE THUMBNAIL BARU DIUPLOAD
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
            $nama_foto_baru = $_FILES['foto']['name'];
            $lokasi_foto_baru = $_FILES['foto']['tmp_name'];
            $folder_simpan = 'thumbnail_game/' . $nama_foto_baru;

            // SIMPAN FILE THUMBNAIL KE FOLDER
            if (move_uploaded_file($lokasi_foto_baru, $folder_simpan)) {
                $foto = $nama_foto_baru;
            } else {
                // JIKA GAGAL UPLOAD, GUNAKAN THUMBNAIL LAMA
                $foto = $foto_lama;
            }
        } else {
            // JIKA TIDAK ADA FILE BARU, GUNAKAN THUMBNAIL LAMA
            $foto = $foto_lama;
        }

        // QUERY UNTUK MENGUPDATE DATA GAME DI DATABASE
        $sql = "UPDATE `game` 
        SET `nama_game` = '$nama_game', 
        `deskripsi_singkat` = '$deskripsi_singkat', 
        `deskripsi` = '$deskripsi', 
        `foto` = '$foto', 
        `link_game` = '$link_game' 
        WHERE `id_game` = '$id_game'";

        // EKSEKUSI QUERY KE DATABASE
        mysqli_query($koneksi, $sql);

        // HAPUS SESSION ID_GAME UNTUK MENGHINDARI PENGGUNAAN ULANG
        unset($_SESSION['id_game']);

        // ARAHKAN KEMBALI KE HALAMAN game.php DENGAN NOTIFIKASI BERHASIL
        header("Location:game.php?notif=editberhasil");
    }
}
?>
