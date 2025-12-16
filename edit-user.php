<?php
include_once('templates/header.php');
require_once('function.php');

// Tentukan id_user dari GET (saat buka) atau dari POST (saat submit)
$id_user = null;
if (isset($_GET['id']) && $_GET['id'] !== '') {
    $id_user = $_GET['id'];
} elseif (isset($_POST['id_user']) && $_POST['id_user'] !== '') {
    $id_user = $_POST['id_user'];
}

// Jika tidak ada id sama sekali, redirect
if (!$id_user) {
    echo "<script>
            alert('ID tidak ditemukan!');
            document.location.href='buku-user.php';
          </script>";
    exit;
}

// Proses ketika tombol simpan ditekan
if (isset($_POST['simpan'])) {
    // ubah_user seharusnya menerima $_POST dan mengembalikan >0 saat sukses
    if (ubah_user($_POST) > 0) {
        echo "<script>
                alert('Data berhasil diubah!');
                document.location.href='buku-user.php';
              </script>";
        exit;
    } else {
        // Jika gagal, beritahu namun lanjutkan untuk menampilkan form lagi (dengan data terbaru dari DB)
        echo "<script>alert('Data gagal diubah!');</script>";
        // lanjut ke pengambilan data di bawah supaya $data tidak null
    }
}

// Ambil data user dari DB (pasti dilakukan sehingga $data selalu ada)
$result = query("SELECT * FROM users WHERE id_user = '$id_user'");

// Periksa hasil query
if (!$result || count($result) === 0) {
    echo "<script>
            alert('Data user tidak ditemukan!');
            document.location.href='buku-user.php';
          </script>";
    exit;
}

$data = $result[0];
?>
<!-- Begin Page Content -->
<h1 class="h3 mb-4 text-gray-800">Ubah Data user</h1>

<div class="card shadow mb-4">
  <div class="card-header py-3">
    <h6>Data user</h6>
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
</div>

<?php
include_once('templates/footer.php');
?>
