<?php
session_start();
include "koneksi/koneksi.php";
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Sign Up</title>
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
      font-size: 60px;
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
    .btn-signup {
      background-color: #367BBF;
      color: white;
      font-size: 16px;
      font-family: 'KiddosyRegular', sans-serif;
      width: 106%;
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
    <h1>Ayo bergabung!</h1>
    <p>Silakan isi data di bawah ini.</p>

    <?php
    if (isset($_POST['signup'])) {
      $username = $_POST['username'];
      $email = $_POST['email'];
      $password = $_POST['password'];
      $cpass = $_POST['cpass'];

      if (empty($username) || empty($email) || empty($password) || empty($cpass)) {
        echo "<p style='color: red;'>Semua field harus diisi.</p>";
      } else {
        $check = mysqli_query($koneksi, "SELECT * FROM user WHERE email='$email'");
        if (mysqli_num_rows($check) > 0) {
          echo "<p style='color: red;'>Email sudah terdaftar.</p>";
        } else {
          if ($password === $cpass) {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $insert = mysqli_query($koneksi, "INSERT INTO user(username, email, password, level) VALUES('$username', '$email', '$hashed', 'user')");
            if ($insert) {
            header("Location: nyobalogin.php");
            exit();            
            } else {
              echo "<p style='color: red;'>Terjadi kesalahan saat menyimpan data.</p>";
            }
          } else {
            echo "<p style='color: red;'>Password dan konfirmasi tidak cocok.</p>";
          }
        }
      }
    }
    ?>

    <form action="" method="post">
      <input type="text" name="username" class="form-control" placeholder="Username" required>
      <input type="email" name="email" class="form-control" placeholder="Email" required>
      <input type="password" name="password" class="form-control" placeholder="Password" required>
      <input type="password" name="cpass" class="form-control" placeholder="Confirm Password" required>

      <button type="submit" name="signup" value="signup" class="btn btn-signup">Sign Up</button>

      <div class="link">
        <p>Sudah punya Akun? <a href="nyobalogin.php">Login</a></p>
      </div>
    </form>
  </div>
</div>

</body>
</html>
