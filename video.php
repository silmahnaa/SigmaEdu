<?php
session_start();
include("koneksi/koneksi.php");

$videoId = $_GET['id'] ?? '';

if ($videoId === '') {
    header("Location: home.php");
    exit;
}

$stmt = $koneksi->prepare("SELECT * FROM video WHERE id_video = ?");
$stmt->bind_param("s", $videoId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: home.php");
    exit;
}

$data = $result->fetch_assoc();

$isAdmin = (isset($_SESSION['level']) && $_SESSION['level'] === 'admin');
$homeLink = $isAdmin ? 'homeadmin.php' : 'home.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($data['judul_video']) ?> - SigmaEdu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.5/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>

<body style="background-color:#9EE5F0;">

<!-- Navbar -->
<header class="navbar-section">
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand" href="../home.php"><img src="images/sigmaedu.png" alt="Logo"></a>                
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link d-flex flex-column align-items-center text-center-link" href="<?= $homeLink ?>#home">
                            <img src="images/house.png" alt="Home" width="50" height="50">
                            <span>Beranda</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link d-flex flex-column align-items-center text-center-link" href="<?= $homeLink ?>#video">
                            <img src="images/video.png" alt="Video" width="50" height="50">
                            <span>Video Pembelajaran</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link d-flex flex-column align-items-center text-center-link" href="<?= $homeLink ?>#unduh">
                            <img src="images/materi.png" alt="Materi" width="50" height="50">
                            <span>Unduh Materi</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link d-flex flex-column align-items-center text-center-link" href="<?= $homeLink ?>#game">
                            <img src="images/controller.png" alt="Game" width="50" height="50">
                            <span>Game</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link d-flex flex-column align-items-center text-center-link" href="<?= $homeLink ?>#about">
                            <img src="images/tentangkami.png" alt="Tentang" width="60" height="60">
                            <span>Tentang</span>
                        </a>
                    </li>

                    <?php if ($isAdmin): ?>
                    <li class="nav-item">
                        <a class="nav-link d-flex flex-column align-items-center text-center-link" href="../admin/profil.php">
                            <img src="images/settings.png" alt="Tentang" width="60" height="60">
                            <span>edit</span>
                        </a>
                    </li>
                    <?php endif; ?>

                    <li class="nav-item">
                        <a class="nav-link d-flex flex-column align-items-center text-center-link" href="../index.php">
                            <img src="images/logout.png" alt="Logout" width="50" height="50">
                            <span>Logout</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>

<!-- Video Section -->
<section id="video" class="py-5">
    <div class="container">
        <div class="row justify-content-center align-items-stretch g-4">

            <!-- Kotak Video -->
            <div class="col-md-8">
                <div class="bg-white rounded p-3 shadow h-100">
                    <div class="ratio ratio-16x9">
                        <iframe 
                            src="https://www.youtube.com/embed/<?= htmlspecialchars($data['link_video']) ?>" 
                            title="<?= htmlspecialchars($data['judul_video']) ?>" 
                            allowfullscreen>
                        </iframe>
                    </div>
                </div>
            </div>

            <!-- Kotak Deskripsi -->
            <div class="col-md-4">
                <div class="bg-white rounded p-3 shadow h-100">
                    <h5><strong><?= htmlspecialchars($data['judul_video']) ?></strong></h5>
                    <p><?= htmlspecialchars($data['deskripsi']) ?></p>
                </div>
            </div>

        </div>
    </div>
</section>

</body>
</html>
