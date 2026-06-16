<?php
include('../koneksi/koneksi.php');

// Ambil data dari tabel tentang_kami, hanya 1 baris
$sql_d = "SELECT * FROM `tentang_kami` LIMIT 1";
$query_d = mysqli_query($koneksi, $sql_d);
$data_d = mysqli_fetch_assoc($query_d);

// Ambil data untuk ditampilkan dalam form
$id_tentang = $data_d['id_tentang'];
$foto_pengembang1 = $data_d['foto_pengembang1'];
$nama_pengembang1 = $data_d['nama_pengembang1'];
$foto_pengembang2 = $data_d['foto_pengembang2'];
$nama_pengembang2 = $data_d['nama_pengembang2'];
$deskripsi = $data_d['deskripsi'];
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
            <h3><i class="fas fa-edit"></i> Edit Tentang Kami</h3>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="tentangkami.php">Tentang Kami</a></li>
              <li class="breadcrumb-item active">Edit Tentang Kami</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">

    <div class="card card-info">
      <div class="card-header">
        <h3 class="card-title"style="margin-top:5px;"><i class="far fa-list-alt"></i> Form Edit Tentang Kami</h3>
        <div class="card-tools">
          <a href="tentangkami.php" class="btn btn-sm btn-warning float-right"><i class="fas fa-arrow-alt-circle-left"></i> Kembali</a>
        </div>
      </div>
      <!-- /.card-header -->
      <!-- form start -->
      </br>
      <div class="col-sm-10">
        <!-- MENAMBAH NOTIF JIKA ADA DATA KOSONG -->
        <?php if((!empty($_GET['notif']))&&(!empty($_GET['jenis']))){?>
          <?php if($_GET['notif']=="editkosong"){?>
              <div class="alert alert-danger" role="alert">Maaf data
              <?php echo $_GET['jenis'];?> wajib di isi</div>
          <?php }?>
        <?php }?>
      </div>

      <form class="form-horizontal" method="post" action="konfirmasiedittentangkami.php" enctype="multipart/form-data">
        <div class="card-body">          
          <div class="form-group row">
            <label for="foto" class="col-sm-12 col-form-label"><span class="text-info">
            <i class="fas fa-user-circle"></i> <u>Tentang Kami</u></span></label>
          </div>
          <!-- INPUT FOTO PENGEMBANG 1 -->
          <div class="form-group row">
            <label for="foto_pengembang1" class="col-sm-3 col-form-label">Foto Pengembang 1</label>
            <div class="col-sm-7">
              <div class="custom-file">
                <input type="file" class="custom-file-input" name="foto_pengembang1" id="customFile1">
                <label class="custom-file-label" for="customFile">Choose file</label>
              </div>  
            </div>
          </div>
          <!-- INPUT NAMA PENGEMBANG 1 -->
          <div class="form-group row">
            <label for="nama_pengembang1" class="col-sm-3 col-form-label">Nama Pengembang 1</label>
            <div class="col-sm-7">
              <input type="text" class="form-control" name="nama_pengembang1" id="nama_pengembang1" value="<?php echo $nama_pengembang1; ?>">
            </div>
          </div>
          <!-- INPUT FOTO PENGEMBANG 2 -->
          <div class="form-group row">
            <label for="foto_pengembang2" class="col-sm-3 col-form-label">Foto Pengembang 2</label>
            <div class="col-sm-7">
              <div class="custom-file">
                <input type="file" class="custom-file-input" name="foto_pengembang2" id="customFile2">
                <label class="custom-file-label" for="customFile">Choose file</label>
              </div>  
            </div>
          </div>
          <!-- INPUT NAMA PENGEMBANG 2 -->
          <div class="form-group row">
            <label for="nama_pengembang2" class="col-sm-3 col-form-label">Nama Pengembang 2</label>
            <div class="col-sm-7">
              <input type="text" class="form-control" name="nama_pengembang2" id="nama_pengembang2" value="<?php echo $nama_pengembang2; ?>">
            </div>
          </div>
          <!-- INPUT DESKRIPSI -->
          <div class="form-group row">
            <label for="deskripsi" class="col-sm-3 col-form-label">Deskripsi Web</label>
            <div class="col-sm-7">
              <textarea class="form-control" name="deskripsi" id="deskripsi" rows="12"><?php echo $deskripsi; ?></textarea>
            </div>
          </div>
        </div>
        <!-- /.card-body -->
        <div class="card-footer">
          <div class="col-sm-12">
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
