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
            <h3><i class="fas fa-plus"></i> Tambah Video</h3>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="video.php">Video</a></li>
              <li class="breadcrumb-item active">Tambah Video</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">

    <div class="card card-info">
      <div class="card-header">
        <h3 class="card-title"style="margin-top:5px;"><i class="far fa-list-alt"></i> Form Tambah Video</h3>
        <div class="card-tools">
          <a href="video.php" class="btn btn-sm btn-warning float-right"><i class="fas fa-arrow-alt-circle-left"></i> Kembali</a>
        </div>
      </div>
      <!-- /.card-header -->
      <!-- form start -->
      </br>
      <div class="col-sm-10">
        <!-- Alert jika ada notifikasi error -->
        <?php if (isset($_GET['notif'])): ?>
          <?php if ($_GET['notif'] == "tambahkosong" && isset($_GET['jenis'])): ?>
            <div class="col-sm-10 mt-3">
              <div class="alert alert-danger" role="alert">
                Maaf data <?= htmlspecialchars($_GET['jenis']) ?> wajib diisi
                <!-- htmlspecialchars() dipakai untuk mencegah Cross-site Scripting (kode jahat yang bisa merusak / mencuri data) jika ada karakter berbahaya di URL dengan mengubahnya menjadi teks biasa -->
              </div>
            </div>
          <?php endif; ?>
        <?php endif; ?>
      </div>
      <form class="form-horizontal" method="post" action="konfirmasitambahvideo.php" enctype="multipart/form-data">
        <div class="card-body">
          <!-- INPUT JUDUL VIDEO -->
          <div class="form-group row">
            <label for="judul" class="col-sm-3 col-form-label">Judul Video</label>
            <div class="col-sm-7">
              <input type="text" class="form-control" id="judul_video" name="judul_video" placeholder="Masukkan judul video">
            </div>
          </div>
          

          <!-- INPUT DESKRIPSI VIDEO SINGKAT -->
          <div class="form-group row">
            <label for="deskripsi_singkat" class="col-sm-3 col-form-label">Deskripsi Singkat</label>
            <div class="col-sm-7">
              <textarea class="form-control" id="deskripsi_singkat" name="deskripsi_singkat" rows="3" placeholder="Masukkan deskripsi singkat video"></textarea>
            </div>
          </div>

          <!-- INPUT DESKRIPSI VIDEO -->
          <div class="form-group row">
            <label for="deskripsi" class="col-sm-3 col-form-label">Deskripsi</label>
            <div class="col-sm-7">
              <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" placeholder="Masukkan deskripsi video"></textarea>
            </div>
          </div>

          <!-- INPUT THUMBNAIL -->
          <div class="form-group row">
            <label for="foto" class="col-sm-3 col-form-label">Thumbnail Video</label>
            <div class="col-sm-7">
              <input type="file" class="form-control-file" name="foto" id="foto" required>
            </div>
          </div>

          <!-- INPUT LINK EMBED VIDEO -->
          <div class="form-group row">
            <label for="video" class="col-sm-3 col-form-label">Link Embed YouTube</label>
            <div class="col-sm-7">
              <input type="text" class="form-control" id="link_video" name="link_video" value="" placeholder="Masukkan kode setelah embed/ (Contoh: abc123DEF)">
            </div>
          </div>
        </div>
        <!-- /.card-body -->
        <div class="card-footer">
          <div class="col-sm-10">
            <button type="submit" name="submit" class="btn btn-info float-right"><i class="fas fa-plus"></i> Tambah</button>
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
