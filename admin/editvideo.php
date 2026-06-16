<!-- NO 2 AKSI EDIT DATA -->
<!-- MEMANGGIL DATA VIDEO -->
<?php
  session_start();
  include('../koneksi/koneksi.php');
  if (isset($_GET['data'])) {
    $id_video = $_GET['data'];
    $_SESSION['id_video'] = $id_video;

    // Get data materi dari database
    $sql_d = "SELECT `judul_video`, `deskripsi_singkat`, `deskripsi`, `foto`, `link_video` 
              FROM `video` 
              WHERE `id_video` = '$id_video'";
    $query_d = mysqli_query($koneksi, $sql_d);
    while ($data_d = mysqli_fetch_assoc($query_d)) {
      $judul_video = $data_d['judul_video'];
      $deskripsi_singkat = $data_d['deskripsi_singkat'];
      $deskripsi = $data_d['deskripsi'];
      $foto = $data_d['foto'];
      $link_video = $data_d['link_video'];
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

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h3><i class="fas fa-edit"></i> Edit Video</h3>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="katgoribuku.php">Video</a></li>
              <li class="breadcrumb-item active">Edit Video</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">

    <div class="card card-info">
      <div class="card-header">
        <h3 class="card-title"style="margin-top:5px;"><i class="far fa-list-alt"></i> Form Edit Video</h3>
        <div class="card-tools">
          <a href="video.php" class="btn btn-sm btn-warning float-right"><i class="fas fa-arrow-alt-circle-left"></i> Kembali</a>
        </div>
      </div>
      <!-- /.card-header -->
      <!-- form start -->
      </br>
      <div class="col-sm-10">
        <!-- MENAMBAH NOTIF DATA MATERI TIDAK BOLEH KOSONG -->
        <?php if(!empty($_GET['notif'])){?>
          <?php if($_GET['notif']=="editkosong"){?>
            <div class="alert alert-danger" role="alert">
            Maaf data video wajib di isi
            </div> 
          <?php }?>
        <?php }?>
      </div>

      <!-- FORM UNTUK MENGEDIT DATA VIDEO -->
        <form class="form-horizontal" method="post" action="konfirmasieditvideo.php" enctype="multipart/form-data">
          <div class="card-body">
            <!-- INPUT JUDUL VIDEO -->
            <div class="form-group row">
              <label for="judul_video" class="col-sm-3 col-form-label">Judul Video</label>
              <div class="col-sm-7">
                <!-- Input text: isi dengan nilai dari $judul_video -->
                <input type="text" class="form-control" id="judul_video" name="judul_video" value="<?php echo $judul_video; ?>">
              </div>
            </div>

            <!-- INPUT TEXT UNTUK DESKRIPSI SINGKAT -->
            <div class="form-group row">
              <label for="deskripsi_singkat" class="col-sm-3 col-form-label">Deskripsi Singkat</label>
              <div class="col-sm-7">
                <textarea class="form-control" id="deskripsi_singkat" name="deskripsi_singkat" rows="4"><?php echo $deskripsi_singkat; ?></textarea>
              </div>
            </div>

            <!-- INPUT TEXT UNTUK DESKRIPSI -->
            <div class="form-group row">
              <label for="deskripsi" class="col-sm-3 col-form-label">Deskripsi</label>
              <div class="col-sm-7">
                <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4"><?php echo $deskripsi; ?></textarea>
              </div>
            </div>

            <!-- INPUT THUMBNAIL -->
            <div class="form-group row">
              <label for="foto" class="col-sm-3 col-form-label">Thumbnail Video</label>
              <div class="col-sm-7">
                <!-- THUMBNAIL BARU -->
                <input type="file" class="form-control-file" name="foto" id="foto">
                <!-- TAMPILAN THUMBNAIL LAMA -->
                <?php if (!empty($foto)): ?>
                  <p class="mt-2">Thumbnail saat ini:</p>
                  <img src="thumbnail_video/<?php echo $foto; ?>" width="100">
                  <!-- SIMPAN NAMA LAMA -->
                  <input type="hidden" name="foto_lama" value="<?php echo $foto; ?>">
                <?php endif; ?>
              </div>
            </div>

            <!-- INPUT LINK EMBED YT -->
            <div class="form-group row">
              <label for="link_video" class="col-sm-3 col-form-label">Link Embed YouTube</label>
              <div class="col-sm-7">
                <input type="text" class="form-control" id="link_video" name="link_video" value="<?php echo $link_video; ?>">
              </div>
            </div>
          </div>


        <!-- /.card-body -->
        <div class="card-footer">
          <div class="col-sm-10">
            <button type="submit" class="btn btn-info float-right"><i class="fas fa-save"></i> Simpan</button>
          </div>  
        </div>
        <!-- /.card-footer -->
      </form>
    </div>
    <!-- /.card -->

    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
  <?php include("includes/footer.php") ?>

</div>
<!-- ./wrapper -->

<?php include("includes/script.php") ?>
</body>
</html>
