<?php
require_once('function.php');
include_once('templates/header.php');

// Ambil semua data user
$buku_user = query("SELECT * FROM users");
$no = 1;

// Generate ID otomatis
$query = mysqli_query($koneksi, "SELECT max(id_user) as kodeTerbesar FROM users");
$data = mysqli_fetch_array($query);
$kodeuser = $data['kodeTerbesar'];

$urutan = (int) substr($kodeuser, 3, 2);
$urutan++;

$string = sprintf("%03s", $urutan);
$huruf = "usr";
$kodeBaru = $huruf . sprintf("%02s", $urutan);

// ======================================================
// PROSES SIMPAN
// ======================================================
if (isset($_POST['simpan'])) {

  $_POST['id_user'] = $kodeBaru;

  if (tambah_user($_POST) > 0) {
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
      <button type="button" class="btn btn-primary btn-icon-split" data-toggle="modal" data-target="#tambahModal">
        <span class="icon text-white-50">
          <i class="fas fa-plus"></i>
        </span>
        <span class="text">Data User</span>
      </button>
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
            if (($id) > 0) {
              // jika data berhasil di hapus maka akan muncul alert
              echo "<script>alert('Data Berhasil di hapus!')</script>";
              // redirect ke halaman buku-user.php
              echo "<script>window.location.href='buku-user.php'</script>";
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
                <td><button type="button" class="btn btn-info btn-icon-split" data-toggle="modal" data-target="#gantiPassword" data-id="<?= $user['id_user'] ?>">
                    <span class="text">Ganti Password</span>
                  </button>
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

// --- BAGIAN FORM MODAL TAMBAH USER ---

<div class="modal-body">
  <form method="post" action="">
    <input type="hidden" name="id_user" id="id_user" value="<?= $kodeuser ?>">
    <div class="form-group row">
      <label for="username" class="col-sm-3 col-form-label">Username</label>
      <div class="col-sm-8">
        <input type="text" class="form-control" id="username" name="username">
      </div>
    </div>
    <div class="form-group row">
      <label for="password" class="col-sm-3 col-form-label">Password</label>
      <div class="col-sm-8">
        <input type="password" class="form-control" id="password" name="password">
      </div>
    </div>
    <div class="form-group row">
      <label for="user_role" class="col-sm-3 col-form-label">User Role</label>
      <div class="col-sm-8">
        <select class="form-control" id="user_role" name="user_role">
          <option value="admin">Administrator</option>
          <option value="operator">Operator</option>
        </select>
      </div>
    </div>
  </form>
</div>

<div class="card-body">
  <form method="post" action="">
    <input type="hidden" name="id_user" id="id_user" value="<?= $id_user ?>">
    <div class="form-group row">
      <label for="username" class="col-sm-3 col-form-label">Username</label>
      <div class="col-sm-8">
        <input type="text" class="form-control" id="username" name="username" value="<?= $data['username'] ?>">
      </div>
    </div>
    <div class="form-group row">
      <label for="user_role" class="col-sm-3 col-form-label">User Role</label>
      <div class="col-sm-8">
        <select class="form-control" id="user_role" name="user_role">
          <option value="admin" <?= $data['user_role'] == 'admin' ? 'selected' : ''; ?>>Administrator</option>
          <option value="operator" <?= $data['user_role'] == 'operator' ? 'selected' : ''; ?>>Operator</option>

        </select>

      </div>
    </div>
    <div class="form-group row">
      <label for="" class="col-sm-3 col-form-label"></label>
      <div class="col-sm-8 d-flex justify-content-end">
        <div>
          <a type="button" class="btn btn-danger btn-icon-split" href="users.php">
            <span class="icon text-white-50">
              <i class="fas fa-chevron-left"></i>
            </span>
            <span class="text">Kembali</span>
          </a>
          <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
        </div>
      </div>
    </div>
  </form>
</div>

<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Ubah / Tambah Data Tamu</h5>
        <button type="button" class="close" data-dismiss="modal">
          <span>&times;</span>
        </button>
      </div>

      <div class="modal-body">
        <form method="post" action="">
          <input type="hidden" name="id_user" id="id_user" value="<?= $kodeuser ?>">
          <div class="form-group row">
            <label for="username" class="col-sm-3 col-form-label">Username</label>
            <div class="col-sm-8">
              <input type="text" class="form-control" id="username" name="username">
            </div>
          </div>
          <div class="form-group row">
            <label for="password" class="col-sm-3 col-form-label">Password</label>
            <div class="col-sm-8">
              <input type="password" class="form-control" id="password" name="password">
            </div>
          </div>
          <div class="form-group row">
            <label for="user_role" class="col-sm-3 col-form-label">User Role</label>
            <div class="col-sm-8">
              <select class="form-control" id="user_role" name="user_role">
                <option value="admin">Administrator</option>
                <option value="operator">Operator</option>
              </select>
            </div>
          </div>
        </form>
      </div>

    </div>
  </div>
</div>

<?php include_once('templates/footer.php'); ?>