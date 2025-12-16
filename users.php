<?php
require_once('function.php');
include_once('templates/header.php');

// Ambil semua data tamu
$buku_tamu = query("SELECT * FROM buku_tamu");
$no = 1;

// Generate ID otomatis
$query = mysqli_query($koneksi, "SELECT max(id_tamu) as kodeTerbesar FROM buku_tamu");
$data = mysqli_fetch_array($query);
$kodeTamu = $data['kodeTerbesar'];

$urutan = (int) substr($kodeTamu, 2, 3);
$urutan++;

$string = sprintf("%03s", $urutan);
$huruf = "zt";
$kodeBaru = $huruf . $string;

// ======================================================
// PROSES SIMPAN
// ======================================================
if (isset($_POST['simpan'])) {

  $_POST['id_tamu'] = $kodeBaru;

  if (tambah_tamu($_POST) > 0) {
    echo '<div class="alert alert-success" role="alert">Data berhasil disimpan!</div>';
  } else {
    echo '<div class="alert alert-danger" role="alert">Data gagal disimpan!</div>';
  }
}
?>

<div class="container-fluid">
  <h1 class="h3 mb-4 text-gray-800">Data User</h1>

  <div class="card shadow mb-4">
    <div class="card-header py-3">
      <h6 class="m-0 font-weight-bold text-primary">Daftar Tamu</h6>
    </div>

    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
          <?php
          // panggil file function.php
          require_once 'function.php';

          // jika ada id
          if (isset($_GET['id'])) {
            $id = $_GET['id'];
            if (hapus_tamu($id) > 0) {
              // jika data berhasil di hapus maka akan muncul alert
              echo "<script>alert('Data Berhasil di hapus!')</script>";
              // redirect ke halaman buku-tamu.php
              echo "<script>window.location.href='buku-tamu.php'</script>";
            } else {
              // jika gagal di hapus
              echo "<script>alert('Data Gagal di hapus!')</script>";
            }
          }
          ?>
          <thead>
            <tr>
              <th>No</th>
              <th>Username</th>
              <th>User Role</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php
            // penomoran auto-increment
            $no = 1;
            // Query untuk memanggil semua data dari tabel users
            $users = query("SELECT * FROM users");
            foreach ($users as $user) : ?>
              <tr>
                <td><?= $no++; ?></td>
                <td><?= $user['username'] ?></td>
                <td><?= $user['user_role'] ?></td>
                <td>
                  <a class="btn btn-success" href="edit-user.php?id=<?= $user['id_user'] ?>">Ubah</a>
                  <a onclick="return confirm('Apakah anda yakin ingin menghapus data ini?')" class="btn btn-danger"
                    href="hapus-user.php?id=<?= $user['id_user'] ?>">Hapus</a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">

      <div class="modal-header">
        <button type="button" class="btn btn-primary btn-icon-split" data-toggle="modal" data-target="#tambahModal">
          <span class="icon text-white-50">
            <i class="fas fa-plus"></i>
          </span>
          <span class="text">Data User</span>
        </button>
      </div>

      <div class="modal-body">
        <form method="post" action="">

          <input type="hidden" name="id_tamu" id="id_tamu">

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Nama Tamu</label>
            <div class="col-sm-8">
              <input type="text" name="nama_tamu" class="form-control">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Alamat</label>
            <div class="col-sm-8">
              <textarea name="alamat" class="form-control"></textarea>
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">No. Telepon</label>
            <div class="col-sm-8">
              <input type="text" name="no_hp" class="form-control">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Bertemu Dengan</label>
            <div class="col-sm-8">
              <input type="text" name="bertemu" class="form-control">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Kepentingan</label>
            <div class="col-sm-8">
              <input type="text" name="kepentingan" class="form-control">
            </div>
          </div>

          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Keluar</button>
            <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
          </div>

        </form>
      </div>

    </div>
  </div>
</div>

<?php include_once('templates/footer.php'); ?>