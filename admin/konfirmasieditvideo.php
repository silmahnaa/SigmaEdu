<?php
// Memulai session untuk mengambil data yang disimpan sebelumnya
session_start();

// Mengimpor koneksi ke database
include('../koneksi/koneksi.php');

// Mengecek apakah ada id_video di dalam session
if(isset($_SESSION['id_video'])){
    // Ambil id video dari session
    $id_video = $_SESSION['id_video'];

    // Ambil data yang dikirimkan dari form (POST)
    $judul_video = $_POST['judul_video'];
    $deskripsi_singkat = $_POST['deskripsi_singkat'];
    $deskripsi = $_POST['deskripsi'];
    $link_video = $_POST['link_video'];

    // Ambil data thumbnail lama dari input hidden
    $foto_lama = $_POST['foto_lama'] ?? '';

    // Validasi jika ada data yang kosong, arahkan kembali ke halaman edit
    if(empty($judul_video) || empty($deskripsi_singkat) || empty($deskripsi) || empty($link_video)){
        header("Location:editvideo.php?data=".$id_video."&notif=editkosong");
    } else {
        // Cek apakah user mengupload thumbnail baru
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
            $nama_foto_baru = $_FILES['foto']['name'];
            $lokasi_foto_baru = $_FILES['foto']['tmp_name'];
            $folder_simpan = 'thumbnail_video/' . $nama_foto_baru;

            // Simpan thumbnail baru ke folder
            if (move_uploaded_file($lokasi_foto_baru, $folder_simpan)) {
                $foto = $nama_foto_baru;
            } else {
                // Jika upload gagal, tetap gunakan thumbnail lama
                $foto = $foto_lama;
            }
        } else {
            // Jika tidak ada thumbnail baru diupload, gunakan thumbnail lama
            $foto = $foto_lama;
        }

        // Query untuk mengupdate data pada tabel video
        $sql = "UPDATE `video` 
        SET `judul_video` = '$judul_video', 
        `deskripsi_singkat` = '$deskripsi_singkat', 
        `deskripsi` = '$deskripsi', 
        `foto` = '$foto',
        `link_video` = '$link_video' 
        WHERE `id_video` = '$id_video'";

        // Eksekusi query update ke database
        mysqli_query($koneksi, $sql);

        // Hapus data sesi id_video agar tidak digunakan kembali
        unset($_SESSION['id_video']);

        // Redirect ke halaman video dengan notifikasi berhasil edit
        header("Location:video.php?notif=editberhasil");
    }
}
?>
