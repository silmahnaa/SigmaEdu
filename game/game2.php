<?php
session_start();
include "../koneksi/koneksi.php";

$id_game = 2;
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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.5/font/bootstrap-icons.min.css">
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        body {
            background-color: #CEE178;
            margin: 0;
            padding: 0;
            font-family: 'Comic Sans MS', cursive;
        }
        .main-container {
            padding-top: 150px;
            max-width: 1300px;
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
            background: url('../images/game2.jpg') no-repeat center center;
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
            text-align: center;
            margin-top: 20px;
        }
        .draggable {
            width: 60px;
            height: 60px;
            background-color: #FFD700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 20px;
            margin: 5px;
            border-radius: 10px;
            cursor: grab;
        }
        .drop-zone {
            width: 60px;
            height: 60px;
            border: 2px dashed #ccc;
            display: inline-block;
            margin: 5px;
            border-radius: 10px;
        }

        .hidden {
            display: none;
        }

        #result-section {
            text-align: center;
            margin-top: 50px;
        }

        @keyframes zoomFadeIn {
          from {
            opacity: 0;
            transform: scale(0.5);
          }
          to {
            opacity: 1;
            transform: scale(1);
          }
        }

        .gambar-animasi {
          opacity: 0;
          animation: zoomFadeIn 0.4s ease forwards;
        }

        .fade-out {
          opacity: 0;
          transition: opacity 0.5s ease;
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

<audio id="backsound" src="../sounds/backsound.mp3"></audio>
<audio id="pop-sound" src="../sounds/pop1.mp3"></audio>


<div class="main-container">
    <div class="game-box">
        <div id="start-screen">
            <button id="start-button">&#9658;</button>
        </div>
        <div id="game-screen" class="hidden">
            <h3 id="judul-game" class="text-center"><?= htmlspecialchars($data['nama_game']) ?></h3>
            <div id="gambar-container" class="text-center mb-4"></div>
            <div id="drop-container" class="text-center mb-4"></div>
            <div id="angka-container" class="text-center"></div>
            <div class="text-center mt-3">
              <button id="btn-kirim" class="btn btn-success hidden">Kirim Jawaban</button>
            </div>
        </div>
        <div id="result-section" class="hidden">
            <h4>Permainan Selesai!</h4>
            <p>Skor Tertinggi: <span id="high-score">0</span>/10</p>
            <h5>Skor: <span id="skor"></span>/10</h5>
            <button onclick="location.reload()" class="btn btn-warning">Mulai Lagi</button>
        </div>
    </div>
    <div class="desc-box">
        <h4><?= htmlspecialchars($data['nama_game']) ?></h4>
        <p><?= htmlspecialchars($data['deskripsi']) ?></p>
    </div>
</div>
<script>
const gambarList = ["1.png","2.png","3.png","4.png","5.png","6.png","7.png","8.png","9.png","10.png"];
const angkaList = ["1","2","3","4","5","6","7","8","9","10"];

function acak(array) {
    for (let i = array.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [array[i], array[j]] = [array[j], array[i]];
    }
}
acak(gambarList);
acak(angkaList);

const startBtn = document.getElementById("start-button");
const gameScreen = document.getElementById("game-screen");
const gambarContainer = document.getElementById("gambar-container");
const dropContainer = document.getElementById("drop-container");
const angkaContainer = document.getElementById("angka-container");

startBtn.addEventListener("click", () => {
    const backsound = document.getElementById("backsound");
    backsound.play();
    backsound.loop = true;

    document.getElementById("start-screen").style.display = "none"; // Tambahan langsung
    gameScreen.style.display = "block"; // Tambahan langsung
    mulaiGame();
    document.getElementById("btn-kirim").addEventListener("click", () => {
      cekJawaban();
});

});



function mulaiGame() {
    for (let i = 0; i < 10; i++) {
        setTimeout(() => {
            // Buat gambar dengan animasi dan suara
            const img = document.createElement("img");
            img.src = `images/${gambarList[i]}`;
            img.alt = gambarList[i];
            img.width = 130;
            img.height = 130;
            img.style.margin = "5px";
            img.classList.add("gambar-animasi");
            gambarContainer.appendChild(img);

            // Efek suara
            const popSound = document.getElementById("pop-sound");
            if (popSound) {
                popSound.currentTime = 0;
                popSound.play();
            }

            // Buat drop zone
            const drop = document.createElement("div");
            drop.className = "drop-zone";
            drop.dataset.jawaban = gambarList[i].split(".")[0];
            drop.ondragover = e => e.preventDefault();
            drop.ondrop = e => {
                const dragged = document.getElementById(e.dataTransfer.getData("text"));
                if (drop.children.length === 0) drop.appendChild(dragged);
            };
            dropContainer.appendChild(drop);

            // Observasi isi drop zone
            const observer = new MutationObserver(() => {
              const allFilled = [...document.querySelectorAll(".drop-zone")]
              .every(dz => dz.children.length > 0);
              if (allFilled) {
                document.getElementById("btn-kirim").classList.remove("hidden");
              }
            });
            observer.observe(drop, { childList: true });
        }, i * 300); // delay 300ms per item
    }

            // Angka langsung muncul tanpa delay
            angkaList.forEach((angka, idx) => {
              const box = document.createElement("div");
              box.className = "draggable";
              box.draggable = true;
              box.id = "angka-" + idx;
              box.textContent = angka;
              box.ondragstart = e => e.dataTransfer.setData("text", box.id);
              angkaContainer.appendChild(box);
            });
}



function cekJawaban() {
  const dropZones = document.querySelectorAll(".drop-zone");
  let skor = 0;
  dropZones.forEach(drop => {
    const anak = drop.firstElementChild;
    if (anak && anak.textContent === drop.dataset.jawaban) skor++;
  });
  document.getElementById("skor").textContent = skor;

  // Kirim skor ke server
  fetch('simpan_progress.php', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/x-www-form-urlencoded'
    },
    body: `id_game=2&skor=${skor}`
  })
  .then(res => res.json())
  .then(data => {
    document.getElementById("high-score").textContent = data.skor_tertinggi ?? skor;
  })
  .catch(error => {
    console.error("Gagal kirim skor:", error);
  });

  // Mulai proses fade-out
  const elemenFade = [
    document.getElementById("judul-game"),
    document.getElementById("gambar-container"),
    document.getElementById("drop-container"),
    document.getElementById("angka-container"),
    document.getElementById("btn-kirim")
  ];

  let delay = 0;
  elemenFade.forEach((el, index) => {
    setTimeout(() => {
      el.classList.add("fade-out");
    }, delay);
    delay += 300; // jeda antar elemen
  });

  // Setelah animasi selesai semua, tampilkan hasil
  setTimeout(() => {
    elemenFade.forEach(el => el.style.display = "none");
    document.getElementById("result-section").classList.remove("hidden");
  }, delay + 500); // jeda total + buffer
}

</script>
</body>
</html>
