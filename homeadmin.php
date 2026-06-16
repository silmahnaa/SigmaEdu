<?php
session_start();

include("koneksi/koneksi.php");

if (!isset($_SESSION['username'])) {
    header("location:nyobalogin.php");
}




?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Homepage</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9" crossorigin="anonymous">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.5/font/bootstrap-icons.min.css">
        
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <!-- navbar section   -->

    <header class="navbar-section">
        <nav class="navbar navbar-expand-lg">
            <div class="container-fluid">
                <a class="navbar-brand" href="homeadmin.php"><img src="images/sigmaedu.png" alt="Logo"></a>                
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                    aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link d-flex flex-column align-items-center text-center-link" href="homeadmin.php">
                                <img src="images/house.png" alt="Home" width="50" height="50">
                                <span>Beranda</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link d-flex flex-column align-items-center text-center-link" href="homeadmin.php #video">
                                <img src="images/video.png" alt="Video" width="50" height="50">
                                <span>Video Pembelajaran</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link d-flex flex-column align-items-center text-center-link" href="homeadmin.php #unduh">
                                <img src="images/materi.png" alt="Materi" width="50" height="50">
                                <span>Unduh Materi</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link d-flex flex-column align-items-center text-center-link-link" href="homeadmin.php #game">
                                <img src="images/controller.png" alt="Game" width="50" height="50">
                                <span>Game</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-nav-link d-flex flex-column align-items-center text-center-link" href="homeadmin.php #about">
                                <img src="images/tentangkami.png" alt="Tentang" width="60" height="60">
                                <span>Tentang</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-nav-link d-flex flex-column align-items-center text-center-link" href="admin/profil.php">
                                <img src="images/settings.png" alt="Tentang" width="60" height="60">
                                <span>Edit</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link d-flex flex-column align-items-center text-center-link-link" href="index.php">
                                <img src="images/logout.png" alt="Logout" width="50" height="50">
                                <span>Logout</span>
                            </a>
                        </li>
                        
                    </ul>
                </div>
            </div>
        </nav>
    </header>


    <div class="name">
        <center>Halo,
            <?php
            // echo $_SESSION['valid'];
            
            echo $_SESSION['username'];

            ?>
            !
        </center>
    </div>

    <!-- hero section  -->

    <section id="home" class="hero-section">
        <div class="container">


            <div class="row">
                <div class="col-lg-4 col-md-12 col-sm-12 text-content">
                    <h1 data-aos="fade-up"> Belajar Seru di 
                    <span class="warna-s">S</span><span class="warna-i">i</span><span class="warna-g">g</span><span class="warna-m">m</span><span class="warna-a">a</span><span class="warna-e">E</span><span class="warna-d">d</span><span class="warna-u">u</span>!
                    </h1>
                    <p data-aos="fade-up">Temukan dunia belajar yang menyenangkan bersama SigmaEdu! Cocok untuk anak-anak yang ingin belajar sambil bermain.
                    </p>
                    <button class="btn" data-aos="fade-up"><a href="#video">Mulai Belajar</a></button>
                </div>
                
                <div class="col-lg-8 col-md-12 col-sm-12">
                    <img src="images/sigmaboy.png" alt="" class="img-fluid" data-aos="fade-up">
                </div>

            </div>
        </div>
    </section>

   
    <!-- VIDEO PEMBELAJARAN  -->

    <section class="videopem" id="video">
        <div class="container">
            <div class="row text">
                <div class="col-lg-6 col-md-12" data-aos="fade-up">
                    <h3>Video Pembelajaran</h3>
                    <h1>Nonton, Yuk!</h1>
                    <hr>
                </div>
                <div class="col-lg-6col-md-11" data-aos="fade-up">
                    <p>Video belajar yang asyik siap menemani harimu.
                    <br>Ayo kita nonton dan main sambil belajar bersama!</p>
                </div>
            </div>
            <div class="row project">
                <?php
                include "koneksi/koneksi.php";
                $query = mysqli_query($koneksi, "SELECT * FROM video");
                while ($row = mysqli_fetch_assoc($query)) :
                ?>
                
                <div class="col-lg-3 col-md-6 col-sm-12">
                    <div class="card" data-aos="zoom-in">
                        <img src="admin/thumbnail_video/<?= htmlspecialchars($row['foto']) ?>" class="card-img-top" alt="<?= htmlspecialchars($row['judul_video']) ?>">
                        <div class="card-body">
                            <div class="text">
                                <h4 class="card-title"><?= htmlspecialchars($row['judul_video']) ?></h4>
                                <p class="card-text"><?= htmlspecialchars($row['deskripsi_singkat']) ?></p>
                                <a href="video.php?id=<?= $row['id_video'] ?>">
                                    <button>Tonton</button>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </section>


       <!-- UNDUH MATERI  -->

    <section class="mat" id="unduh">
        <div class="container">
            <div class="row text">
                <div class="col-lg-6 col-md-12" data-aos="fade-up">
                    <h3>Unduh Materi</h3>
                    <h1>Coba Latihan</h1>
                    <hr>
                </div>
                <div class="col-lg-6col-md-11" data-aos="fade-up">
                    <p>Belajar sambil bermain? 
                        <br>Yuk cetak lembar belajar dari sini!.</p>
                </div>
            </div>
            <div class="row project">
                <?php
                include "koneksi/koneksi.php";
                $query = mysqli_query($koneksi, "SELECT * FROM materi");
                while ($row = mysqli_fetch_assoc($query)) :
                ?>
                
                <div class="col-lg-3 col-md-6 col-sm-12">
                    <div class="card" data-aos="zoom-in">
                        <img src="admin/thumbnail_pdf/<?= htmlspecialchars($row['foto']) ?>" class="card-img-top" alt="<?= htmlspecialchars($row['judul_materi']) ?>">
                        <div class="card-body">
                            <div class="text">
                                <h4 class="card-title"><?= htmlspecialchars($row['judul_materi']) ?></h4>
                                <p class="card-text"><?= htmlspecialchars($row['deskripsi_singkat']) ?></p>
                                <a href="materi/<?= rawurlencode($row['pdf'])?>" download>
                                    <button>Unduh</button>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </section>



       <!-- GAME -->

    <section class="gim" id="game">
        <div class="container">
            <div class="row text">
                <div class="col-lg-6 col-md-12" data-aos="fade-up">
                    <h3>Game Edukasi</h3>
                    <h1>Main Game</h1>
                    <hr>
                </div>
                <div class="col-lg-6col-md-11" data-aos="fade-up">
                    <p>Main sambil belajar, siapa takut?</p>
                </div>
            </div>
            <div class="row project">

                <?php
                include "koneksi/koneksi.php";
                $query = mysqli_query($koneksi, "SELECT * FROM game");
                while ($row = mysqli_fetch_assoc($query)) :
                ?>
                
                <div class="col-lg-3 col-md-6 col-sm-12">
                    <div class="card" data-aos="zoom-in">
                        <img src="admin/thumbnail_game/<?= htmlspecialchars($row['foto']) ?>" class="card-img-top" alt="<?= htmlspecialchars($row['nama_game']) ?>">
                        <div class="card-body">
                            <div class="text">
                                <h4 class="card-title"><?= htmlspecialchars($row['nama_game']) ?></h4>
                                <p class="card-text"><?= htmlspecialchars($row['deskripsi_singkat']) ?></p>
                                <a href="game/<?= $row['link_game'] ?>">
                                    <button>Mainkan</button>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </section>


       <!-- about section  -->

    <?php
    include "koneksi/koneksi.php";
    $query = mysqli_query($koneksi, "SELECT * FROM tentang_kami WHERE id_tentang = 1");
    $data = mysqli_fetch_assoc($query);
    ?>

    <section class="about-section" id="about">
    <div class="container">
        <div class="about-row row justify-content-center align-items-center">
            <div class="col-lg-5 text-center mb-4 mb-lg-0" data-aos="fade-up">
                <img src="images/sigmaedu2.png" alt="Logo" class="logo img-fluid">
            </div>
            <div class="col-lg-8 text-content" data-aos="fade-up">
                <h1>Tentang Kami</h1>
                <p>
                    <?= nl2br(htmlspecialchars($data['deskripsi'])) ?>
                </p>
            </div>
        </div>
        
        <div class="about-team" data-aos="zoom-in">
            <div class="profile">
                <img src="images/<?= htmlspecialchars($data['foto_pengembang1']) ?>" alt="<?= htmlspecialchars($data['nama_pengembang1']) ?>">
                <p class="name"><?= htmlspecialchars($data['nama_pengembang1']) ?></p>
            </div>
            <div class="profile">
                <img src="images/<?= htmlspecialchars($data['foto_pengembang2']) ?>" alt="<?= htmlspecialchars($data['nama_pengembang2']) ?>">
                <p class="name"><?= htmlspecialchars($data['nama_pengembang2']) ?></p>
            </div>
        </div>

        <div class="about-maskot" data-aos="fade-up">
            <img src="images/sigmabingung.png" alt="Maskot">
        </div>
    </div>
    </section>





    <!-- footer section  -->

    <footer>
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-12 col-sm-12">
                    <p class="logo">
                    <img src="images/sigmaedu.png" alt="Logo" style="height: 90px;">
                    </p>
                </div>
                <div class="col-lg-6 col-md-12 col-sm-12">
                    <ul class="d-flex">
                        <li><a href="#home">Home</a></li>
                        <li><a href="#video">Video Pembelajaran</a></li>
                        <li><a href="#unduh">Unduh Materi</a></li>
                        <li><a href="#game">Game</a></li>
                        <li><a href="#about">Tentang Kami</a></li>
                    </ul>
                </div>

                <div class="col-lg-2 col-md-12 col-sm-12">
                    <p>&copy;2025_SigmaEdu</p>
                </div>

                <div class="col-lg-1 col-md-12 col-sm-12">
                    <!-- back to top  -->

                    <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i
                            class="bi bi-arrow-up-short"></i></a>
                </div>

            </div>

        </div>

    </footer>





    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-HwwvtgBNo3bZJJLYd8oVXjrBZt8cqVSpeBNS5n7C8IVInixGAoxmnlMuBnhbgrkm"
        crossorigin="anonymous"></script>

    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>
    AOS.init({
        once: true, // animasi hanya terjadi 1x
        duration: 1000 // durasi default 1 detik
        });
    </script>

</body>

</html>