<!-- NO 2 AKSI EDIT DATA -->
<!-- MEMANGGIL DATA GAME -->
<?php
  session_start();
  include('../koneksi/koneksi.php');
  if (isset($_GET['data'])) {
    $id_game = $_GET['data'];
    $_SESSION['id_game'] = $id_game;

    // GET DATA GAME DARI DATABASE
    $sql_d = "SELECT `nama_game`, `deskripsi_singkat`, `deskripsi`, `foto`, `link_game` 
    FROM `game` 
    WHERE `id_game` = '$id_game'";
    $query_d = mysqli_query($koneksi, $sql_d);
    while ($data_d = mysqli_fetch_assoc($query_d)) {
      $nama_game = $data_d['nama_game'];
      $deskripsi_singkat = $data_d['deskripsi_singkat'];
      $deskripsi = $data_d['deskripsi'];
      $fotp = $data_d['foto'];
      $link_game = $data_d['link_game'];
    }
  }
?>

<!DOCTYPE html>
<html>
<head>
<?php include("includes/head.php") ?> 
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">
<?php include("includes/header.php") ?>
<?php include("includes/sidebar.php") ?>

<!-- CONTENT WRAPPER -->
<div class="content-wrapper">

  <!-- HEADER HALAMAN -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h3><i class="fas fa-edit"></i> Edit Game</h3>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="game.php">Game</a></li>
            <li class="breadcrumb-item active">Edit Game</li>
          </ol>
        </div>
      </div>
    </div>
  </section>

  <!-- FORM EDIT GAME -->
  <section class="content">
    <div class="card card-info">
      <div class="card-header">
        <h3 class="card-title" style="margin-top:5px;"><i class="far fa-list-alt"></i> Form Edit Game</h3>
        <div class="card-tools">
          <a href="game.php" class="btn btn-sm btn-warning float-right"><i class="fas fa-arrow-alt-circle-left"></i> Kembali</a>
        </div>
      </div>

      <br/>
      <div class="col-sm-10">
        <!-- NOTIFIKASI DATA TIDAK BOLEH KOSONG -->
        <?php if(!empty($_GET['notif'])){?>
          <?php if($_GET['notif']=="editkosong"){?>
            <div class="alert alert-danger" role="alert">
              Maaf data game wajib diisi.
            </div> 
          <?php } ?>
        <?php } ?>
      </div>

      <!-- FORM MULAI -->
      <form class="form-horizontal" method="post" action="konfirmasieditgame.php" enctype="multipart/form-data">
        <div class="card-body">

          <!-- INPUT JUDUL GAME -->
          <div class="form-group row">
            <label for="nama_game" class="col-sm-3 col-form-label">Judul Game</label>
            <div class="col-sm-7">
              <input type="text" class="form-control" id="nama_game" name="nama_game" value="<?php echo $nama_game; ?>">
            </div>
          </div>

          <!-- INPUT DESKRIPSI SINGKAT -->
          <div class="form-group row">
            <label for="deskripsi_singkat" class="col-sm-3 col-form-label">Deskripsi Singkat</label>
            <div class="col-sm-7">
              <textarea class="form-control" id="deskripsi_singkat" name="deskripsi_singkat" rows="4"><?php echo $deskripsi_singkat; ?></textarea>
            </div>
          </div>

          <!-- INPUT DESKRIPSI LENGKAP -->
          <div class="form-group row">
            <label for="deskripsi" class="col-sm-3 col-form-label">Deskripsi</label>
            <div class="col-sm-7">
              <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4"><?php echo $deskripsi; ?></textarea>
            </div>
          </div>

          <!-- INPUT THUMBNAIL -->
          <div class="form-group row">
            <label for="foto" class="col-sm-3 col-form-label">Thumbnail Game</label>
            <div class="col-sm-7">
              <input type="file" class="form-control-file" name="foto" id="foto">
              <?php if (!empty($foto)): ?>
                <p class="mt-2">Thumbnail saat ini:</p>
                <img src="thumbnail_game/<?php echo $foto; ?>" width="100">
                <input type="hidden" name="foto" value="<?php echo $foto; ?>">
              <?php endif; ?>
            </div>
          </div>

          <!-- INPUT NAMA FILE GAME -->
          <div class="form-group row">
            <label for="link_game" class="col-sm-3 col-form-label">Nama File Game</label>
            <div class="col-sm-7">
              <input type="text" class="form-control" id="link_game" name="link_game" value="<?php echo $link_game; ?>">
            </div>
          </div>

        </div>

        <!-- FOOTER BUTTON -->
        <div class="card-footer">
          <div class="col-sm-10">
            <button type="submit" class="btn btn-info float-right"><i class="fas fa-save"></i> Simpan</button>
          </div>  
        </div>

      </form>
    </div>
  </section>
</div>

<!-- FOOTER & SCRIPT -->
<?php include("includes/footer.php") ?>
</div>
<?php include("includes/script.php") ?>
</body>
</html>
