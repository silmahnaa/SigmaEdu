<?php
session_start();
include "../koneksi/koneksi.php";

$id_game = 3;
$query = mysqli_query($koneksi, "SELECT * FROM game WHERE id_game = $id_game");
$data = mysqli_fetch_assoc($query);

$isAdmin = (isset($_SESSION['level']) && $_SESSION['level'] === 'admin');
$homeLink = $isAdmin ? '../homeadmin.php' : '../home.php';
?>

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
            background: url('../images/game3.jpg') no-repeat center center;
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

        #game-container {
            max-width: 800px;
            margin: auto;
        }

        #gambar-container {
            width: 200px;
            height: 200px;
            margin: 30px auto;
            position: relative;
            overflow: hidden;
        }

        .gambar-warna {
            position: absolute;
            width: 100%;
            height: auto;
            left: -100%;
            opacity: 0;
            transition: all 0.8s ease;
        }

        .gambar-masuk {
            left: 0;
            opacity: 1;
        }

        .gambar-keluar {
            left: 100%;
            opacity: 0;
        }

        .warna-button {
            padding: 10px 20px;
            margin: 10px;
            border: none;
            border-radius: 12px;
            color: white;
            font-weight: bold;
            font-size: 18px;
            cursor: pointer;
            transition: transform 0.2s;
        }

        .warna-button:hover {
            transform: scale(1.1);
        }

        .feedback-icon {
            font-size: 36px;
            margin-top: 10px;
        }

        #result-section {
            text-align: center;
        }
        
        .hidden {
            display: none;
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
<audio id="suara-benar" src="../sounds/benar.mp3"></audio>
<audio id="suara-salah" src="../sounds/salah.mp3"></audio>

<div class="main-container">
    <div class="game-box">
        <div id="start-screen">
            <button id="start-button">&#9658;</button>
        </div>

        <div id="game-screen" class="hidden">
            <h3 id="judul-game" class="text-center"><?= htmlspecialchars($data['nama_game']) ?></h3>
            <div id="gambar-container" class="text-center mb-4"></div>
            <div id="feedback" class="feedback-icon"></div>
            <div id="button-container"></div>
        </div>

        <div id="result-section" class="hidden">
            <h3>Permainan Selesai!</h3>
            <p>Skor Tertinggi: <span id="high-score">0</span>/8</p>
            <p>Skor: <span id="skor"></span>/8</p>
            <button onclick="location.reload()" class="btn btn-warning">Mulai Lagi</button>
        </div>
    </div>

    <div class="desc-box">
        <h4><?= htmlspecialchars($data['nama_game']) ?></h4>
        <p><?= htmlspecialchars($data['deskripsi']) ?></p>
    </div>
</div>


    <script>
    const warnaList = [
        { nama: 'merah', warnaHex: '#E74C3C' },
        { nama: 'kuning', warnaHex: '#F1C40F' },
        { nama: 'hijau', warnaHex: '#2ECC71' },
        { nama: 'biru', warnaHex: '#3498DB' },
        { nama: 'ungu', warnaHex: '#9B59B6' },
        { nama: 'jingga', warnaHex: '#E67E22' },
        { nama: 'hitam', warnaHex: '#2D3436' },
        { nama: 'putih', warnaHex: '#ECF0F1', warnaTeks: '#2C3E50' }
    ];

    const soalList = [...warnaList].sort(() => 0.5 - Math.random());
    let warnaAktif = [...warnaList];
    let indexSoal = 0;
    let skor = 0;

    const gambarContainer = document.getElementById("gambar-container");
    const buttonContainer = document.getElementById("button-container");
    const feedback = document.getElementById("feedback");
    const resultSection = document.getElementById("result-section");
    const skorAkhir = document.getElementById("skor");
    /*const highScore = document.getElementById("high-score");*/

    const startButton = document.getElementById("start-button");
    const backsound = document.getElementById("backsound");
    const gameScreen = document.getElementById("game-screen");
    const startScreen = document.getElementById("start-screen");

    startButton.addEventListener("click", () => {
        // Putar backsound
        backsound.play();
        backsound.loop=true;

        document.getElementById("start-screen").style.display = "none";
        gameScreen.style.display = "block";


        // Sembunyikan layar awal dan tampilkan game
        startScreen.classList.add("hidden");
        gameScreen.classList.remove("hidden");

        // Panggil fetch untuk simpan progres awal
        fetch('simpan_progress.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: `id_game=3&skor=${skor}`
        })
        .then(res => res.json())
        .then(data => {
        document.getElementById("high-score").textContent = data.skor_tertinggi ?? skor;
        })
        .catch(error => {
        console.error("Gagal kirim skor:", error);
        });

        // Tampilkan soal pertama
        tampilkanSoal();
    });

    function tampilkanSoal() {
        feedback.textContent = "";

        if (indexSoal >= soalList.length) {
            resultSection.classList.remove("hidden");
            skorAkhir.textContent = skor;

            // Simpan skor akhir ke database
            console.log("Progres awal dikirim")
            fetch('simpan_progress.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `id_game=3&skor=${skor}`
            }).then(response => response.json())
              .then(data => {
                if (data.status) {
                    document.getElementById("high-score").textContent = data.highscore ?? skor;
                }
              });

            return;
        }

        gambarContainer.innerHTML = "";

        const gambar = document.createElement("img");
        gambar.src = `images/${soalList[indexSoal].nama}.png`;
        gambar.alt = soalList[indexSoal].nama;
        gambar.className = "gambar-warna";
        gambarContainer.appendChild(gambar);

        setTimeout(() => {
            gambar.classList.add("gambar-masuk");
        }, 100);

        buttonContainer.innerHTML = "";
        warnaAktif.forEach((warna) => {
            const btn = document.createElement("button");
            btn.className = "warna-button";
            btn.style.backgroundColor = warna.warnaHex;
            btn.style.color = warna.warnaTeks || "white";
            btn.textContent = warna.nama.toUpperCase();

            btn.onclick = () => {
                const benar = warna.nama === soalList[indexSoal].nama;
                feedback.textContent = benar ? "✅" : "❌";
                // Putar suara
                const suaraBenar = document.getElementById("suara-benar");
                const suaraSalah = document.getElementById("suara-salah");

if (benar) {
    suaraBenar.currentTime = 0; // reset audio
    suaraBenar.play();
} else {
    suaraSalah.currentTime = 0;
    suaraSalah.play();
}


                if (benar) {
                    skor++;
                    warnaAktif = warnaAktif.filter(w => w.nama !== warna.nama);
                }

                document.querySelectorAll('.warna-button').forEach(button => {
                    button.disabled = true;
                });

                gambar.classList.remove("gambar-masuk");
                gambar.classList.add("gambar-keluar");

                setTimeout(() => {
  indexSoal++;
  
  if (indexSoal >= soalList.length) {
    // Animasi keluar dulu (optional)
    gambarContainer.innerHTML = "";
    buttonContainer.innerHTML = "";
    feedback.textContent = "";

    setTimeout(() => {
      resultSection.classList.remove("hidden");
      skorAkhir.textContent = skor;

      // Simpan skor ke database
    console.log("Progres awal dikirim")
    fetch('simpan_progress.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: `id_game=3&skor=${skor}`
    })
    .then(res => res.json())
    .then(data => {
    document.getElementById("high-score").textContent = data.skor_tertinggi ?? skor;
    })
    .catch(error => {
        console.error("Gagal kirim skor:", error);
    });
    }, 500); // waktu buffer animasi
  
} else {
    tampilkanSoal();
  }

}, 1000);

            };

            buttonContainer.appendChild(btn);
        });
    }
</script>

</body>
</html>
