<?php
session_start();
include "../koneksi/koneksi.php";

if (!isset($_SESSION['id_user'])) {
    http_response_code(403);
    echo "Unauthorized";
    exit;
}

$id_user = $_SESSION['id_user'];
$id_game = isset($_POST['id_game']) ? (int)$_POST['id_game'] : 0;
$skor_baru = isset($_POST['skor']) ? (int)$_POST['skor'] : 0;

if ($id_game > 0 && $skor_baru >= 0) {
    // Cek skor lama
    $cek = mysqli_query($koneksi, "SELECT skor FROM progress_game WHERE id_user=$id_user AND id_game=$id_game");
    if (mysqli_num_rows($cek) > 0) {
        $row = mysqli_fetch_assoc($cek);
        $skor_lama = $row['skor'];

        if ($skor_baru > $skor_lama) {
            // Update jika skor baru lebih tinggi
            mysqli_query($koneksi, "UPDATE progress_game SET skor=$skor_baru WHERE id_user=$id_user AND id_game=$id_game");
            echo json_encode(["status" => "update", "skor_tertinggi" => $skor_baru]);
        } else {
            // Tidak update
            echo json_encode(["status" => "no_update", "skor_tertinggi" => $skor_lama]);
        }
    } else {
        // Insert pertama kali
        mysqli_query($koneksi, "INSERT INTO progress_game (id_user, id_game, skor) VALUES ($id_user, $id_game, $skor_baru)");
        echo json_encode(["status" => "insert", "skor_tertinggi" => $skor_baru]);
    }
} else {
    http_response_code(400);
    echo json_encode(["error" => "Data tidak valid."]);
}
?>
