<?php
session_start();
include('../koneksi/koneksi.php');

// CEK APAKAH USER SUDAH LOGIN
if(isset($_SESSION['id_user'])) {
$id_user = $_SESSION['id_user'];

//AMBIL DATA `username` DAN `email` DARI TABEL `user` BERDASARKAN `id_user` YANG SEDANG LOGIN
$sql = "SELECT `username`, `email` 
FROM `user`
WHERE `id_user`='$id_user'";

//EKSEKUSI QUERY MENGGUNAKAN MYSQLI DAN SIMPAN HASILNYA DALAM VARIABEL
$query = mysqli_query($koneksi, $sql);

// AMBIL NILAI USERNAME DAN EMAIL UNTUK DITAMPILKAN DI HALAMAN
while($data = mysqli_fetch_row($query)){
  $user = $data[0];
  $email = $data[1];
  // $level = $data[2];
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
  <!-- KOMPONEN NAVIGASI UNTUK UX -->
  <?php include("includes/header.php") ?>
  <?php include("includes/sidebar.php") ?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h3><i class="fas fa-user-tie"></i> Profil</h3>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item active">Profil</li>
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
                  <!-- TOMBOL EDIT PROFIL -->
                  <a href="editprofil.php" class="btn btn-sm btn-info float-right"><i class="fas fa-edit"></i> Edit Profil</a>
                </div>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <div class="col-sm-12">
                  <!-- MENAMPILKAN NOTIF -->
                  <?php if(!empty($_GET['notif'])){
                    if($_GET['notif']=="editberhasil"){?>
                    <div class="alert alert-success" role="alert">
                      Data Berhasil Diubah</div>
                    <?php }?>
                  <?php }?>

                    <!-- <div class="alert alert-success" role="alert">Data Berhasil Diubah</div> -->
                </div>
                <!-- UNTUK MENAMPILKAN DATA DALAM TABEL -->
                <table class="table table-bordered">
                    <tbody>  
                      <tr>
                        <td colspan="2"><i class="fas fa-user-circle"></i> <strong>PROFIL<strong></td>
                      </tr> 
                      <!-- MENAMPILKAN USERNAME -->
                      <tr>
                        <td width="20%"><strong>Username<strong></td>
                        <td width="80%"><?php echo $user; ?></td>
                      </tr>   
                      <!-- MENAMPILKAN EMAIL -->
                      <tr>
                        <td width="20%"><strong>Email<strong></td>
                        <td width="80%"><?php echo $email; ?></td>
                      </tr>
                      <!-- <tr>
                        <td width="20%"><strong>Level<strong></td>
                        <td width="80%"><?php echo $level; ?></td>
                      </tr> -->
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
