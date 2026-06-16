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
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h3><i class="fas fa-plus"></i> Tambah Materi</h3>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="materi.php">Materi</a></li>
            <li class="breadcrumb-item active">Tambah Materi</li>
          </ol>
        </div>
      </div>
    </div>
  </section>

  <!-- Main content -->
  <section class="content">
    <div class="card card-info">
      <div class="card-header">
        <h3 class="card-title"><i class="far fa-list-alt"></i> Form Tambah Materi</h3>
        <div class="card-tools">
          <a href="materi.php" class="btn btn-sm btn-warning float-right">
            <i class="fas fa-arrow-alt-circle-left"></i> Kembali
          </a>
        </div>
      </div>

      <!-- Alert jika ada notifikasi error -->
      <?php if (isset($_GET['notif'])): ?>
        <?php if ($_GET['notif'] == "tambahkosong" && isset($_GET['jenis'])): ?>
          <div class="col-sm-10 mt-3">
            <div class="alert alert-danger" role="alert">
              Maaf data <?= htmlspecialchars($_GET['jenis']) ?> wajib diisi
            </div>
          </div>
        <?php elseif ($_GET['notif'] == "gagalupload"): ?>
          <div class="col-sm-10 mt-3">
            <div class="alert alert-danger" role="alert">
              Maaf file PDF gagal diunggah!
            </div>
          </div>
        <?php endif; ?>
      <?php endif; ?>

      <!-- FORM INPUT MATERI -->
      <form class="form-horizontal" method="post" action="konfirmasitambahmateri.php" enctype="multipart/form-data">
        <div class="card-body">
          <div class="form-group row">
            <!-- INPUT JUDUL MATERI -->
            <label for="judul_materi" class="col-sm-3 col-form-label">Judul Materi</label>
            <div class="col-sm-7">
              <input type="text" class="form-control" name="judul_materi" id="judul_materi" placeholder="Masukkan judul materi">
            </div>
          </div>
          <!-- INPUT DESKRIPSI MATERI -->
          <div class="form-group row">
            <label for="deskripsi_singkat" class="col-sm-3 col-form-label">Deskripsi</label>
            <div class="col-sm-7">
              <textarea name="deskripsi_singkat" id="deskripsi_singkat" class="form-control" rows="8" placeholder="Masukkan deskripsi materi"></textarea>
              <!-- CKEditor (jika kamu pakai) -->
              <script>
                ClassicEditor
                  .create(document.querySelector('#deskripsi_singkat'))
                  .catch(error => { console.error(error); });
              </script>
            </div>
          </div>

          <!-- INPUT THUMBNAIL -->
          <div class="form-group row">
            <label for="foto" class="col-sm-3 col-form-label">Thumbnail PDF</label>
            <div class="col-sm-7">
              <input type="file" class="form-control-file" name="foto" id="foto" required>
            </div>
          </div>

          <!-- INPUT PDF -->
          <div class="form-group row">
            <label for="pdf" class="col-sm-3 col-form-label">Upload PDF</label>
            <div class="col-sm-7">
              <input type="file" class="form-control-file" name="pdf" id="pdf" accept="application/pdf">
            </div>
          </div>
        </div>

        <!-- Footer -->
        <div class="card-footer">
          <div class="col-sm-10">
            <button type="submit" name="submit" class="btn btn-info float-right">
              <i class="fas fa-plus"></i> Tambah
            </button>
          </div>  
        </div>
      </form>
    </div>
  </section>
</div>

<?php include("includes/footer.php") ?>
</div>
<?php include("includes/script.php") ?>
</body>
</html>
