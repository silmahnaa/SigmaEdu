<?php
include('../koneksi/koneksi.php');

$id = 1; // ID yang mau diupdate, karena cuman ada 1
// MENGAMBIL DATA NAMA_WEB DAN TAHUN DARI FORM
$nama_web = mysqli_real_escape_string($koneksi, $_POST['nama_web']);
$tahun = mysqli_real_escape_string($koneksi, $_POST['tahun']);
// DIREKTORI TUJUAN UNTUK MENYIMPAN FILE LOGO YANG DIUPLOAD
$upload_dir = '../images/';
// CEK APAKAH FILE LOGO DIUPLOAD DAN TIDAK ADA ERROR
if (isset($_FILES['logo']) && $_FILES['logo']['error'] == 0) {
    // MENGAMBIL NAMA FILE ASLI DARI FILE YANG DIUPLOAD
    $filename = basename($_FILES['logo']['name']);
    // MEMBUAT TUJUAN PENYIMPANAN FILE
    $target_file = $upload_dir . $filename;
    // MENGAMBIL JENIS FILE (JPG, PNG, DLL) DENGAN HURUF KECIL
    $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // UPLOAD FILE KE FOLDER TUJUAN
    if (move_uploaded_file($_FILES['logo']['tmp_name'], $target_file)) {
        // Update database dengan logo baru
        $sql = "UPDATE konfigurasi_web SET logo='$filename', nama_web='$nama_web', tahun='$tahun' WHERE id_konfigurasi_web=$id";
    } else {
        // JIKA GAGAL MENGUPLOAD FILE, TAMPILKAN PESAN DAN HENTIKAN PROSES
        die("Gagal mengupload file logo.");
    }
} else {
    // JIKA TIDAK ADA FILE LOGO YANG DIUPLOAD, HANYA UPDATE NAMA WEB DAN TAHUN
    $sql = "UPDATE konfigurasi_web SET nama_web='$nama_web', tahun='$tahun' WHERE id_konfigurasi_web=$id";
}
// UPDATE DATABASE
if (mysqli_query($koneksi, $sql)) {
    // JIKA BERHASIL, ARAHKAN KEMBALI KE KONFIGURASIWEB DENGAN NOTIFIKASI
    header("Location: konfigurasiweb.php?notif=editberhasil");
    exit();
} else {
    // JIKA TERJADI ERROR, TAMPILKAN PESAN ERROR
    echo "Error saat update data: " . mysqli_error($koneksi);
}
?>
