<?php
session_start();
include "koneksi/koneksi.php";

if (!isset($_SESSION['reset_email'])) {
    header("Location: konfirmasi_email.php"); // Kalau tidak ada email di sesi, redirect
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["konfirmasi"])) {
    $email = $_SESSION['reset_email'];
    $passwordBaru = $_POST["password"];

    // Validasi tambahan bisa ditambahkan di sini (misalnya minimal karakter, dll)

    // Enkripsi password
    $passwordHash = password_hash($passwordBaru, PASSWORD_DEFAULT);

    // Update ke database
    $query = "UPDATE user SET password = ? WHERE email = ?";
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "ss", $passwordHash, $email);
    if (mysqli_stmt_execute($stmt)) {
        // Password berhasil diubah, hapus session dan redirect
        unset($_SESSION['reset_email']);
        header("Location: nyobalogin.php?reset=success");
        exit;
    } else {
        $error = "Gagal mengubah password. Silakan coba lagi.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Lupa Password</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    @font-face {
      font-family: 'KiddosyRegular';
      src: url('css/kiddosy/KiddosyRegular.ttf') format('truetype');
    }

    body {
      margin: 0;
      font-family: 'KiddosyRegular', sans-serif;
      background: #9DD7E0;
    }

    .header {
      background-color: #2B547E;
      padding: 12px 12px 12px 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .container {
      display: flex;
      justify-content: center;
      align-items: center;
      height: 90vh;
      padding: 20px;
    }

    .left img {
      height: 450px;
      width: auto;
      padding-left: 40px; 
    }

    .left, .right {
      flex-basis: 50%;
      padding: 20px;
    }

    .right {
      max-width: 400px;
    }

    h1 {
      font-size: 50px;
      font-weight: bold;
      margin-bottom: 10px;
      color: #194463;
    }

    .form-control {
      width: 100%;
      padding: 12px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 6px;
    }

    .btn {
      padding: 10px 20px;
      border-radius: 6px;
      border: none;
      cursor: pointer;
    }

    .btn-login {
      background-color: #367BBF;
      color: white;
      font-family: 'KiddosyRegular', sans-serif;
      width: 106%;
      font-size: 16px;
    }

    .link {
      margin-top: 10px;
      text-align: left;
    }

    .link a {
      text-decoration: none;
      color: #356FC7;
    }

    @media (max-width: 768px) {
      .container {
        flex-direction: column;
        height: auto;
      }
      .left {
        display: none;
      }
    }

    .error-message {
      color: red;
      margin-bottom: 15px;
    }
  </style>
</head>
<body>

<div class="header">
  <div class="logo">
    <img src="images/sigmaedu.png" alt="Logo" style="width: auto; height: 80px;">
  </div>
</div>

<div class="container">
  <div class="left">
    <img src="images/sigmaboii.png" alt="Ilustrasi">
  </div>
  <div class="right">
    <h1>Lupa Password</h1>
    <p>Silahkan atur ulang password Anda.</p>

    <?php if (!empty($error)): ?>
      <div class="error-message"><?= $error ?></div>
    <?php endif; ?>

    <form action="" method="post">
      <input type="password" name="password" class="form-control" placeholder="Password Baru" required>
      <button type="submit" name="konfirmasi" class="btn btn-login">Ubah Password</button>
    </form>
  </div>
</div>

</body>
</html>
