<!-- NO 2 AKSI EDIT DATA -->
<!-- MEMANGGIL DATA MATERI -->
<?php
  session_start();
  include('../koneksi/koneksi.php');
  if (isset($_GET['data'])) {
    $id_materi = $_GET['data'];
    $_SESSION['id_materi'] = $id_materi;

    // Get data materi dari database
    $sql_d = "SELECT `judul_materi`, `deskripsi_singkat`, `foto`, `pdf` 
              FROM `materi` 
              WHERE `id_materi` = '$id_materi'";
    $query_d = mysqli_query($koneksi, $sql_d);
    while ($data_d = mysqli_fetch_assoc($query_d)) {
      $judul_materi = $data_d['judul_materi'];
      $deskripsi_singkat = $data_d['deskripsi_singkat'];
      $foto = $data_d['foto'];
      $pdf = $data_d['pdf'];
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
            <h3><i class="fas fa-edit"></i> Edit Materi</h3>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="materi.php">Materi</a></li>
              <li class="breadcrumb-item active">Edit Materi</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">

    <div class="card card-info">
      <div class="card-header">
        <h3 class="card-title"style="margin-top:5px;"><i class="far fa-list-alt"></i> Form Edit Materi</h3>
        <div class="card-tools">
          <a href="materi.php" class="btn btn-sm btn-warning float-right"><i class="fas fa-arrow-alt-circle-left"></i> Kembali</a>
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
            Maaf data materi wajib di isi
            </div> 
          <?php }?>
        <?php }?>
      </div>
      <!-- FORM UNTUK MENGEDIT DATA MATERI -->
        <form class="form-horizontal" method="post" action="konfirmasieditmateri.php" enctype="multipart/form-data">
          <div class="card-body">
            <div class="form-group row">
              <!-- INPUT JUDUL -->
              <label for="judul_materi" class="col-sm-3 col-form-label">Judul Materi</label>
              <div class="col-sm-7">
                <!-- Input text: isi dengan nilai dari $judul_materi -->
                <input type="text" class="form-control" id="judul_materi" name="judul_materi" value="<?php echo $judul_materi; ?>">
              </div>
            </div>

            <!-- INPUT DESKRIPSI -->
            <div class="form-group row">
              <label for="deskripsi_singkat" class="col-sm-3 col-form-label">Deskripsi</label>
              <div class="col-sm-7">
                <!-- INPUT TEXT UNTUK DESKRIPSI -->
                <textarea class="form-control" id="deskripsi_singkat" name="deskripsi_singkat" rows="4"><?php echo $deskripsi_singkat; ?></textarea>
              </div>
            </div>

            <!-- INPUT THUMBNAIL -->
            <div class="form-group row">
              <label for="foto" class="col-sm-3 col-form-label">Thumbnail PDF</label>
              <div class="col-sm-7">
                <!-- THUMBNAIL BARU -->
                <input type="file" class="form-control-file" name="foto" id="foto">
                <!-- TAMPILAN THUMBNAIL LAMA -->
                <?php if (!empty($foto)): ?>
                  <p class="mt-2">Thumbnail saat ini:</p>
                  <img src="thumbnail_pdf/<?php echo $foto; ?>" width="100">
                  <!-- SIMPAN NAMA LAMA -->
                  <input type="hidden" name="foto" value="<?php echo $foto; ?>">
                <?php endif; ?>
              </div>
            </div>

            <!-- INPUT PDF -->
            <div class="form-group row">
              <label for="pdf" class="col-sm-3 col-form-label">PDF</label>
              <div class="col-sm-7">
                <!-- PDF BARU -->
                <input type="file" class="form-control-file" name="pdf" id="pdf" accept="application/pdf">
                <!-- TAMPILAN PDF LAMA -->
                <?php if (!empty($pdf)): ?>
                  <p class="mt-2">File PDF saat ini: <a href="../materi/<?php echo $pdf; ?>" target="_blank">Lihat PDF</a></p>
                  <!-- SIMPAN NAMA LAMA -->
                  <input type="hidden" name="pdf_lama" value="<?php echo $pdf; ?>">
                <?php endif; ?>
              </div>
            </div>

          <!-- Tombol Simpan -->
          <div class="card-footer">
            <div class="col-sm-10">
              <button type="submit" class="btn btn-info float-right">
                <i class="fas fa-save"></i> Simpan
              </button>
            </div>  
          </div>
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
