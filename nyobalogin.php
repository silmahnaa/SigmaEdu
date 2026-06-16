<?php
session_start();
include "koneksi/koneksi.php";

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $pass = $_POST['password'];

    if (empty($email)) {
        $error = "Email tidak boleh kosong";
    } elseif (empty($pass)) {
        $error = "Password tidak boleh kosong";
    } else {
        $sql = "SELECT * FROM user WHERE email='$email'";
        $res = mysqli_query($koneksi, $sql);

        if (mysqli_num_rows($res) > 0) {
            $row = mysqli_fetch_assoc($res);
            $hash = $row['password'];

            if (password_verify($pass, $hash)) {
                $_SESSION['id_user'] = $row['id_user'];
                $_SESSION['username'] = $row['username'];
                $_SESSION['level'] = $row['level']; // Simpan level ke session

                // Arahkan berdasarkan level
                if ($row['level'] === 'admin') {
                  $_SESSION['level'] = 'admin';
                  header("Location: homeadmin.php");
                } else {
                  $_SESSION['level'] = 'user';
                  header("Location: home.php");
                }
                exit;
            } else {
                $error = "Password salah";
            }
        } else {
            $error = "Email tidak ditemukan";
        }
    }
}
?>


<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login</title>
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

    .warna-s { color: #E15726; }
    .warna-i { color: #E37917; }
    .warna-g { color: #E3D816; }
    .warna-m { color: #288CDE; }
    .warna-a { color: #A641AD; }
    .warna-e, .warna-d, .warna-u { color: #5A5DA3; }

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
    <h1>Selamat Datang di
      <span class="warna-s">S</span><span class="warna-i">i</span><span class="warna-g">g</span><span class="warna-m">m</span><span class="warna-a">a</span><span class="warna-e">E</span><span class="warna-d">d</span><span class="warna-u">u</span>!
    </h1>
    <p>Yuk, belajar sambil bermain! Login dulu, ya, biar kamu bisa nonton video, unduh materi seru, dan main game edukatif!</p>

    <?php if (!empty($error)): ?>
      <div class="error-message"><?= $error ?></div>
    <?php endif; ?>

    <form action="" method="post">
  <input type="email" name="email" class="form-control" placeholder="Email" required>
  <input type="password" name="password" class="form-control" placeholder="Password" required>
  <button type="submit" name="login" class="btn btn-login">Login</button>

  <div style="display: flex; justify-content: space-between; margin-top: 10px;">
    <div class="link">
      <p>Belum punya Akun? <a href="signup2.php"> Buat Akun</a></p>
    </div>
    <div class="link" style="text-align: right;">
      <p><a href="konfirmasiemail.php">Lupa Password?</a></p>
    </div>
  </div>
</form>
  </div>
</div>

</body>
</html>
