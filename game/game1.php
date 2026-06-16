<?php
session_start();
include "../koneksi/koneksi.php"; 

$id_game = 1; 
$query = mysqli_query($koneksi, "SELECT * FROM game WHERE id_game = $id_game");
$data = mysqli_fetch_assoc($query);

$isAdmin = (isset($_SESSION['level']) && $_SESSION['level'] === 'admin');
$homeLink = $isAdmin ? '../homeadmin.php' : '../home.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($data['nama_game']) ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.5/font/bootstrap-icons.min.css">
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">

    <!-- Internal CSS -->
    <style>
        body {
            background-color: #CEE178;
            margin: 0;
            padding: 0;
            font-family: 'Comic Sans MS', cursive;
        }

        .main-container {
            padding-top: 150px;
            max-width: 1100px;
            margin: 20px auto;
            display: flex;
            gap: 20px;
        }

        .game-box {
            background-color: white;
            border-radius: 20px;
            padding: 20px;
            width: 70%;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .desc-box {
            background-color: white;
            border-radius: 20px;
            padding: 20px;
            width: 30%;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        #start-screen {
            background: url('../images/game1.jpg') no-repeat center center;
            background-size: cover;
            border-radius: 15px;
            height: 350px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            color: white;
            text-shadow: 1px 1px 4px #000;
        }

        #start-button {
            background-color: #fcd116;
            border: none;
            width: 100px;
            height: 100px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 48px;
            color: #ff6600;
            cursor: pointer;
            box-shadow: 0 4px 10px rgba(0,0,0,0.3);
            transition: transform 0.2s;
        }

        #start-button:hover {
            transform: scale(1.1);
        }

        #game-screen {
            display: none;
            text-align: center;
            margin-top: 20px;
        }

        .huruf-besar {
            font-size: 100px;
            font-weight: bold;
            margin: 30px 0;
            color: #0077b6;
        }

        .pilihan-huruf button {
            font-size: 28px;
            margin: 8px;
            width: 60px;
            height: 60px;
        }

        #feedback {
            font-size: 24px;
            margin-top: 20px;
        }

        .desc-box h4 {
            font-weight: bold;
        }
    </style>
</head>

<body>

<header class="navbar-section">
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand" href="../home.php"><img src="../images/sigmaedu.png" alt="Logo"></a>                
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link d-flex flex-column align-items-center text-center-link" href="<?= $homeLink ?>#home">
                            <img src="../images/house.png" alt="Home" width="50" height="50">
                            <span>Beranda</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link d-flex flex-column align-items-center text-center-link" href="<?= $homeLink ?>#video">
                            <img src="../images/video.png" alt="Video" width="50" height="50">
                            <span>Video Pembelajaran</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link d-flex flex-column align-items-center text-center-link" href="<?= $homeLink ?>#unduh">
                            <img src="../images/materi.png" alt="Materi" width="50" height="50">
                            <span>Unduh Materi</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link d-flex flex-column align-items-center text-center-link" href="<?= $homeLink ?>#game">
                            <img src="../images/controller.png" alt="Game" width="50" height="50">
                            <span>Game</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link d-flex flex-column align-items-center text-center-link" href="<?= $homeLink ?>#about">
                            <img src="../images/tentangkami.png" alt="Tentang" width="60" height="60">
                            <span>Tentang</span>
                        </a>
                    </li>

                    <?php if ($isAdmin): ?>
                    <li class="nav-item">
                        <a class="nav-link d-flex flex-column align-items-center text-center-link" href="../admin/profil.php">
                            <img src="../images/settings.png" alt="Tentang" width="60" height="60">
                            <span>edit</span>
                        </a>
                    </li>
                    <?php endif; ?>

                    <li class="nav-item">
                        <a class="nav-link d-flex flex-column align-items-center text-center-link" href="../index.php">
                            <img src="../images/logout.png" alt="Logout" width="50" height="50">
                            <span>Logout</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>

<!-- Container Game + Deskripsi -->
<div class="main-container">

    <!-- Kolom Kiri: Game -->
    <div class="game-box">
        <!-- Start Screen -->
        <div id="start-screen">
            <button id="start-button">&#9658;</button>
        </div>

        <!-- Game Screen -->
        <div id="game-screen">
            <h3><?= htmlspecialchars($data['nama_game']) ?></h3>
            <div id="huruf" class="huruf-besar">A</div>
            <div class="pilihan-huruf d-flex flex-wrap justify-content-center"></div>
            <div id="feedback"></div>
        </div>
    </div>

    <!-- Kolom Kanan: Deskripsi -->
    <div class="desc-box">
        <h4><?= htmlspecialchars($data['nama_game']) ?></h4>
        <p><?= htmlspecialchars($data['deskripsi']) ?></p>
    </div>

</div>

<!-- JavaScript Game -->
<script>
const backsound = new Audio("../sounds/backsound.mp3");
backsound.loop = true; // agar berulang terus
backsound.volume = 0.2; // sesuaikan volume
function playHurufSound(h) {
  const audio = new Audio("../sounds/" + h + ".mp3");
  audio.play();
}
function playFeedbackSound(f) {
  const audio = new Audio("../sounds/" + f + ".mp3");
  audio.play();
}

const hurufList = "ABCDEFGHIJKLMNOPQRSTUVWXYZ".split("");
const hurufEl = document.getElementById("huruf"),
      pilihanContainer = document.querySelector(".pilihan-huruf"),
      feedback = document.getElementById("feedback"),
      startBtn = document.getElementById("start-button"),
      startScreen = document.getElementById("start-screen"),
      gameScreen = document.getElementById("game-screen");
let hurufSekarang = "";

startBtn.addEventListener('click', () => {
    startScreen.style.display = "none";
    gameScreen.style.display = "block";
    backsound.play(); // mulai backsound
    acakHuruf();
});

function acakHuruf() {
  const i = Math.floor(Math.random() * hurufList.length);
  hurufSekarang = hurufList[i];
  hurufEl.textContent = hurufSekarang;
  feedback.textContent = "";
  playHurufSound(hurufSekarang);
}

function buatPilihan() {
  hurufList.forEach(h => {
    const btn = document.createElement("button");
    btn.className = "btn btn-outline-primary";
    btn.textContent = h;
    btn.onclick = () => cekJawaban(h);
    pilihanContainer.appendChild(btn);
  });
}

function cekJawaban(pilihan) {
  playHurufSound(pilihan);
  if (pilihan === hurufSekarang) {
    feedback.textContent = "Benar! 🎉";
    feedback.style.color = "green";
    playFeedbackSound('benar');
    setTimeout(acakHuruf, 1000);
  } else {
    feedback.textContent = "Coba lagi!";
    feedback.style.color = "red";
    playFeedbackSound('salah');
  }
}

startBtn.addEventListener('click', () => {
  startScreen.style.display = "none";
  gameScreen.style.display = "block";
  acakHuruf();
});
buatPilihan();
</script>
</body>
</html>