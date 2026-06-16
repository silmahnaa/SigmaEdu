<?php
include('../koneksi/koneksi.php');

// AMBIL 1 DATA SAJA DARI TABLE TENTANG_KAMI
$sql_d = "SELECT * FROM `tentang_kami` LIMIT 1";
$query_d = mysqli_query($koneksi, $sql_d);
$data_d = mysqli_fetch_assoc($query_d);

// SIMPAN UNTUK TAMPIL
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
            <h3><i class="fas fa-user-tie"></i> Tentang Kami</h3>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item active">Tentang Kami</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
            <div class="card">
              <div class="card-header">
                <div class="card-tools">
                  <a href="edittentangkami.php" class="btn btn-sm btn-info float-right"><i class="fas fa-edit"></i> Edit Tentang Kami</a>
                </div>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <div class="col-sm-12">
                <!-- NOTIF DATA BERHASIL DIUBAH -->
                <?php if(!empty($_GET['notif'])){?>
                  <?php if($_GET['notif']=="editberhasil"){?>
                    <div class="alert alert-success" role="alert">
                      Data Berhasil Diubah
                    </div>
                <?php } ?>
                <?php } ?>
              </div>
                <table class="table table-bordered">
                    <tbody>  
                      <tr>
                        <td colspan="2"><i class="fas fa-user-circle"></i> <strong>Tentang Kami</strong></td>
                      </tr> 
                      <!-- FOTO PENGEMBANG 1 -->
                      <tr>
                        <td width="20%"><strong>Foto Pengembang 1</strong></td>
                        <td width="80%"><img src="../images/<?php echo $foto_pengembang1; ?>" 
                          class="img-fluid" width="200px;"></td>
                      </tr>        
                      <!--  NAMA PENGEMBANG 1    -->
                      <tr>
                        <td width="20%"><strong>Nama Pengembang 1</strong></td>
                        <td width="80%"><?php echo $nama_pengembang1; ?></td>
                      </tr> 
                      <!-- FOTO PENGEMBANG 2 -->
                      <tr>
                        <td width="20%"><strong>Foto Pengembang 2</strong></td>
                        <td width="80%"><img src="../images/<?php echo $foto_pengembang2; ?>" 
                          class="img-fluid" width="200px;"></td>
                      </tr>      
                      <!-- NAMA PENGEMBANG 2 -->
                       <tr>
                        <td width="20%"><strong>Nama Pengembang 2</strong></td>
                        <td width="80%"><?php echo $nama_pengembang2; ?></td>
                      </tr> 
                      <!-- DESKRIPSI WEB -->
                      <tr>
                        <td width="20%"><strong>Deskripsi Website</strong></td>
                        <td width="80%"><?php echo $deskripsi; ?></td>
                      </tr>
                    </tbody>
                  </table>  
              </div>
              <!-- /.card-body -->
              <div class="card-footer clearfix">&nbsp;</div>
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
