<?php
session_start();
include('../koneksi/koneksi.php');

// CEK APAKAH USER SUDAH LOGIN
if (isset($_SESSION['id_user'])) {
    // MENYIMPAN ID_USER DARI SESSION
    $id_user = $_SESSION['id_user'];
    // MENGAMBIL DATA YANG DIINPUT DARI FORM
    $username = $_POST['username'];
    $email = $_POST['email'];

     // JIKA USERNAME KOSONG, KEMBALIKAN KE FORM DENGAN NOTIF
    if (empty($username)) {
        header("Location:editprofil.php?notif=editkosong&jenis=username");
    // JIKA EMAIL KOSONG, KEMBALIKAN KE FORM DENGAN NOTIF
    } else if (empty($email)) {
        header("Location:editprofil.php?notif=editkosong&jenis=email");
    // JIKA SEMUA DATA TERISI, LAKUKAN UPDATE KE DATABASE
    } else {
        $sql = "UPDATE `user` 
                SET `username` = '$username', 
                    `email` = '$email' 
                WHERE `id_user` = '$id_user'";
        // UPDATE
        mysqli_query($koneksi, $sql);

        // SETELAH BERHASIL DIUPDATE, KEMBALIKAN KE HALAMAN PROFIL DENGAN NOTIF
        header("Location:profil.php?notif=editberhasil");
    }
}
?>
