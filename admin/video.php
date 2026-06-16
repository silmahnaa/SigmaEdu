<?php
include('../koneksi/koneksi.php');

// CEK PARAMETER AKSI DAN DATA ADA DI URL 
if ((isset($_GET['aksi'])) && (isset($_GET['data']))) {
  if ($_GET['aksi'] == 'hapus') {
    $id_video = $_GET['data']; // AMBIL id_video DARI URL

    
    $sql_dh = "DELETE FROM `video` WHERE `id_video` = '$id_video'";
    mysqli_query($koneksi, $sql_dh);
    header("Location:video.php?notif=hapusberhasil");
    exit;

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
          <h3><i class="fas fa-video"></i> Data Video</h3> <!-- Ganti ikon agar relevan dengan konten video -->
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item active"> Data Video</li>
          </ol>
        </div>
      </div>
    </div>
  </section>

  <!-- Main content -->
  <section class="content">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title"><i class="fas fa-list-ul"></i> Daftar Video</h3>
        <!-- FORM TAMBAH DATA VIDEO -->
        <div class="card-tools">
          <a href="tambahvideo.php" class="btn btn-sm btn-info float-right"><i class="fas fa-plus"></i> Tambah Video</a>
        </div>
      </div>

      <!-- /.card-header -->
       <!-- FORM PENCARIAN -->
      <div class="card-body">
        <div class="col-sm-12">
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

          <!-- MENAMBAH NOTIF JIKA DATA BERHASIL DITAMBAH, DIEDIT, DAN DIHAPUS -->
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
              
          <table class="table table-bordered">
            <thead>
              <tr>
                <th width="5%"><center>No</center></th>
                <th width="12%"><center>Judul</center></th>
                <th width="15%"><center>Deskripsi Singkat</center></th>
                <th width="20%"><center>Deskripsi</center></th>
                <th width="18%"><center>Thumbnail Video</center></th>
                <th width="20%"><center>Video</center></th>
                <th width="10%"><center>Aksi</center></th>
              </tr>
            </thead>
            <tbody>
              
              <?php
              // MENGATUR POSISI DAN BATAS PAGINASI
              $batas = 2;
              $halaman = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
              $posisi = ($halaman - 1) * $batas;

              $sql_video_base = "SELECT `id_video`, `judul_video`, `deskripsi_singkat`, `deskripsi`, `foto`, `link_video` 
              FROM `video`";
              $where = "";
              if (isset($_GET["katakunci"])) {
                $katakunci_video = mysqli_real_escape_string($koneksi, $_GET["katakunci"]);
                $where = " WHERE `judul_video` LIKE '%$katakunci_video%'";
              }
              $order = " ORDER BY `id_video` ASC"; // ASC agar data lama tampil duluan

              // HITUNG TOTAL DATA
              $sql_jum = $sql_video_base . $where;
              $query_jum = mysqli_query($koneksi, $sql_jum);
              $jum_data = mysqli_num_rows($query_jum);
              $jum_halaman = ceil($jum_data / $batas);

              // TAMPILKAN DATA SESUAI HALAMAN
              $sql_video = $sql_video_base . $where . $order . " LIMIT $posisi, $batas";
              $query_video = mysqli_query($koneksi, $sql_video);
              $no = $posisi + 1;
              while($data_v = mysqli_fetch_row($query_video)){
                $id_video = $data_v[0];
                $judul_video = $data_v[1];
                $deskripsi_singkat = $data_v[2];
                $deskripsi = $data_v[3];
                $foto = $data_v[4];
                $link_video = $data_v[5];
              ?>

              <!-- TAMPILAN PEMANGGILAN DATA -->
              <tr>
                <td><center><?php echo $no; ?></center></td>
                <td><?php echo $judul_video; ?></td>
                <td><?php echo $deskripsi_singkat; ?></td>
                <td><?php echo $deskripsi; ?></td>
                <td><center><img src="thumbnail_video/<?php echo $foto; ?>" alt="Thumbnail" width="100"></center></td>

                <td>
                  <!-- Embed video dari YouTube -->
                  <center>
                  <div class="video-container">
                    <iframe src="https://www.youtube.com/embed/<?= htmlspecialchars($link_video) ?>" frameborder="0" allowfullscreen></iframe>
                  </div>
                  </center>
                </td>

                <td align="center">
                  <!-- Tombol Edit -->
                  <a href="editvideo.php?data=<?php echo $id_video; ?>" class="btn btn-xs btn-info"><i class="fas fa-edit"></i> Edit</a>
                  <!-- Tombol Hapus dengan konfirmasi -->
                  <a href="video.php?aksi=hapus&data=<?php echo $id_video; ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')" class="btn btn-xs btn-warning"><i class="fas fa-trash"></i> Hapus</a>
                </td>
              </tr>
              <?php $no++; } ?>
            </tbody>
          </table>
        </div>
      </div>
      <!-- /.card-body -->
      <div class="card-footer clearfix">
        <ul class="pagination pagination-sm m-0 float-right">
          <?php
          $katakunci_url = isset($_GET["katakunci"]) ? "&katakunci=" . $_GET["katakunci"] : "";

          // Tombol sebelumnya
          if ($halaman > 1) {
            echo '<li class="page-item"><a class="page-link" href="video.php?halaman='.($halaman-1).$katakunci_url.'">&laquo;</a></li>';
          }

          // Nomor halaman
          for ($i = 1; $i <= $jum_halaman; $i++) {
            if ($i == $halaman) {
              echo '<li class="page-item active"><a class="page-link">'.$i.'</a></li>';
            } else {
              echo '<li class="page-item"><a class="page-link" href="video.php?halaman='.$i.$katakunci_url.'">'.$i.'</a></li>';
            }
          }

          // Tombol selanjutnya
          if ($halaman < $jum_halaman) {
            echo '<li class="page-item"><a class="page-link" href="video.php?halaman='.($halaman+1).$katakunci_url.'">&raquo;</a></li>';
          }
          ?>
        </ul>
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
