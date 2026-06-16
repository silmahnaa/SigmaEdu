<?php
include('../koneksi/koneksi.php');
if((isset($_GET['aksi']))&&(isset($_GET['data']))){
  if($_GET['aksi']=='hapus'){
    $id_materi = $_GET['data'];
    
    $sql_dh = "DELETE from `materi` where `id_materi` = '$id_materi'";
    mysqli_query($koneksi,$sql_dh);
    header("Location:materi.php?notif=hapusberhasil");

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
            <h3><i class="fas fa-materi"></i> Materi</h3>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item active"> Materi</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title" style="margin-top:5px;"><i class="fas fa-list-ul"></i> Daftar  Materi</h3>
                <div class="card-tools">
                  <a href="tambahmateri.php" class="btn btn-sm btn-info float-right"><i class="fas fa-plus"></i> Tambah  Materi</a>
                </div>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
              <div class="col-md-12">
                  <form method="" action="">
                    <div class="row">
                        <div class="col-md-4 bottom-10">
                          <input type="text" class="form-control" id="kata_kunci" name="katakunci">
                        </div>
                        <div class="col-md-5 bottom-10">
                          <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i>&nbsp; Search</button>
                        </div>
                    </div><!-- .row -->
                  </form>
                </div><br>
              <div class="col-sm-12">
                <!-- MENAMBAH NOTIF JIKA DATA BERHASIL DITAMBAH, DIEDIT, DAN DIHAPUS -->
                <div class="col-sm-12">
                  <?php if(!empty($_GET['notif'])){?>
                    <?php if($_GET['notif']=="tambahberhasil"){?>
                      <div class="alert alert-success" role="alert">
                        Data Berhasil Ditambahkan</div>
                    <?php 
                    } else if($_GET['notif']=="editberhasil"){?>
                      <div class="alert alert-success" role="alert">
                        Data Berhasil Diubah</div>
                    <?php 
                    } else if($_GET['notif']=="hapusberhasil"){?>
                      <div class="alert alert-success" role="alert">
                        Data Berhasil Dihapus</div>
                    <?php }?>
                  <?php }?>
                </div>
              </div>
                <table class="table table-bordered">
                  <thead>                  
                    <tr>
                      <th width="5%"><center>No</center></th>
                      <th width="20%"><center>Judul</center></th>
                      <th width="30%"><center>Deskripsi</center></th>
                      <th width="20%"><center>Thumbnail PDF</center></th>
                      <th width="15%"><center>PDF</center></th>
                      <th width="10%"><center>Aksi</center></th>
                    </tr>
                  </thead>
                  <tbody>
                    
                    <!-- CRUD DATA MATERI -->

                    <?php
                    // MENGATUR POSISI DAN BATAS PAGINASI
                    $batas = 2;
                    $halaman = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
                    $posisi = ($halaman - 1) * $batas;

                    // QUERY PENCARIAN
                    $sql_base = "SELECT `id_materi`, `judul_materi`, `deskripsi_singkat`, `foto`, `pdf` 
                    FROM `materi`";
                    $where = "";
                    if (isset($_GET["katakunci"])) {
                      $katakunci_materi = $_GET["katakunci"];
                      $where = " WHERE `judul_materi` LIKE '%$katakunci_materi%'";
                    }
                    $order = " ORDER BY `judul_materi` DESC";  // agar data baru tampil dullu

                    // HITUNG TOTAL DATA
                    $sql_jum = $sql_base . $where;
                    $query_jum = mysqli_query($koneksi, $sql_jum);
                    $jum_data = mysqli_num_rows($query_jum);
                    $jum_halaman = ceil($jum_data / $batas);

                    // TAMPILKAN DATA SESUAI HALAMAN
                    $sql_materi = $sql_base . $where . $order . " LIMIT $posisi, $batas";
                    $query_materi = mysqli_query($koneksi, $sql_materi);
                    $no = $posisi + 1;

                    while($data_u = mysqli_fetch_row($query_materi)){
                      $id_materi = $data_u[0];
                      $judul_materi = $data_u[1];
                      $deskripsi_singkat = $data_u[2];
                      $foto = $data_u[3];
                      $pdf = $data_u[4];
                    ?>

                    <!-- TAMPILAN / PEMANGGILAN DATA -->
                    <tr>
                      <td><center><?php echo $no;?></center></td>
                      <td><?php echo $judul_materi;?></td>
                      <td><?php echo $deskripsi_singkat; ?></td>
                      <td><center><img src="thumbnail_pdf/<?php echo $foto; ?>" alt="Thumbnail" width="100"></center></td>
                      <td><center><?php echo $pdf; ?>
                        <?php if (!empty($pdf)) { ?>
                          <a href="../materi/<?php echo $pdf; ?>" target="_blank">Lihat PDF</a>
                        <?php } else { ?>
                          <em>Tidak ada file</em>
                        <?php } ?></center>
                      </td>
                      <td align="center">
                        <a href="editmateri.php?data=<?php echo $id_materi; ?>"
                        class="btn btn-xs btn-info"><i class="fas fa-edit"></i> Edit</a>
                        <a href="javascript:if(confirm('Anda yakin ingin menghapus data <?php echo $judul_materi; ?>?')) 
                        window.location.href = 'materi.php?aksi=hapus&data=<?php echo $id_materi; ?>&notif=hapusberhasil'"
                        class="btn btn-xs btn-warning"><i class="fas fa-trash"></i> Hapus</a>
                      </td>
                    </td>
                  </tr>
                  <?php $no++;}?>

                  </tbody>
                </table>
              </div>
              <!-- /.card-body -->
              <div class="card-footer clearfix">
                <ul class="pagination pagination-sm m-0 float-right">
                  <?php
                  $katakunci_url = isset($_GET["katakunci"]) ? "&katakunci=" . $_GET["katakunci"] : "";

                  // Tombol sebelumnya
                  if ($halaman > 1) {
                    echo '<li class="page-item"><a class="page-link" href="materi.php?halaman='.($halaman-1).$katakunci_url.'">&laquo;</a></li>';
                  }

                  // Nomor halaman
                  for ($i = 1; $i <= $jum_halaman; $i++) {
                    if ($i == $halaman) {
                      echo '<li class="page-item active"><a class="page-link">'.$i.'</a></li>';
                    } else {
                      echo '<li class="page-item"><a class="page-link" href="materi.php?halaman='.$i.$katakunci_url.'">'.$i.'</a></li>';
                    }
                  }

                  // Tombol selanjutnya
                  if ($halaman < $jum_halaman) {
                    echo '<li class="page-item"><a class="page-link" href="materi.php?halaman='.($halaman+1).$katakunci_url.'">&raquo;</a></li>';
                  }
                  ?>
                </ul>
              </div>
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
