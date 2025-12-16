<?php
include_once('templates/header.php');
require_once('function.php');

// Tentukan id_tamu dari GET (saat buka) atau dari POST (saat submit)
$id_tamu = null;
if (isset($_GET['id']) && $_GET['id'] !== '') {
    $id_tamu = $_GET['id'];
} elseif (isset($_POST['id_tamu']) && $_POST['id_tamu'] !== '') {
    $id_tamu = $_POST['id_tamu'];
}

// Jika tidak ada id sama sekali, redirect
if (!$id_tamu) {
    echo "<script>
            alert('ID tidak ditemukan!');
            document.location.href='buku-tamu.php';
          </script>";
    exit;
}

// Proses ketika tombol simpan ditekan
if (isset($_POST['simpan'])) {
    // ubah_tamu seharusnya menerima $_POST dan mengembalikan >0 saat sukses
    if (ubah_tamu($_POST) > 0) {
        echo "<script>
                alert('Data berhasil diubah!');
                document.location.href='buku-tamu.php';
              </script>";
        exit;
    } else {
        // Jika gagal, beritahu namun lanjutkan untuk menampilkan form lagi (dengan data terbaru dari DB)
        echo "<script>alert('Data gagal diubah!');</script>";
        // lanjut ke pengambilan data di bawah supaya $data tidak null
    }
}

// Ambil data tamu dari DB (pasti dilakukan sehingga $data selalu ada)
$result = query("SELECT * FROM buku_tamu WHERE id_tamu = '$id_tamu'");

// Periksa hasil query
if (!$result || count($result) === 0) {
    echo "<script>
            alert('Data tamu tidak ditemukan!');
            document.location.href='buku-tamu.php';
          </script>";
    exit;
}

$data = $result[0];
?>
<!-- Begin Page Content -->
<h1 class="h3 mb-4 text-gray-800">Ubah Data Tamu</h1>

<div class="card shadow mb-4">
  <div class="card-header py-3">
    <h6>Data Tamu</h6>
  </div>

  <div class="card-body">
    <form method="post" action="">
      <!-- selalu ada id_tamu di form agar saat submit kita masih punya id -->
      <input type="hidden" name="id_tamu" value="<?= htmlspecialchars($data['id_tamu']) ?>">

      <div class="form-group row">
        <label class="col-sm-3 col-form-label">Nama Tamu</label>
        <div class="col-sm-8">
          <input type="text" class="form-control" name="nama_tamu" value="<?= htmlspecialchars($data['nama_tamu'] ?? '') ?>">
        </div>
      </div>

      <div class="form-group row">
        <label class="col-sm-3 col-form-label">Alamat</label>
        <div class="col-sm-8">
          <textarea class="form-control" name="alamat"><?= htmlspecialchars($data['alamat'] ?? '') ?></textarea>
        </div>
      </div>

      <div class="form-group row">
        <label class="col-sm-3 col-form-label">No. Telepon</label>
        <div class="col-sm-8">
          <input type="text" class="form-control" name="no_hp" value="<?= htmlspecialchars($data['no_hp'] ?? '') ?>">
        </div>
      </div>

      <div class="form-group row">
        <label class="col-sm-3 col-form-label">Bertemu dengan</label>
        <div class="col-sm-8">
          <input type="text" class="form-control" name="bertemu" value="<?= htmlspecialchars($data['bertemu'] ?? '') ?>">
        </div>
      </div>

      <div class="form-group row">
        <label class="col-sm-3 col-form-label">Kepentingan</label>
        <div class="col-sm-8">
          <input type="text" class="form-control" name="kepentingan" value="<?= htmlspecialchars($data['kepentingan'] ?? '') ?>">
        </div>
      </div>

      <div class="form-group row">
        <div class="col-sm-8 offset-sm-3 d-flex justify-content-end">
          <a class="btn btn-danger mr-2" href="buku-tamu.php">
            Kembali
          </a>
          <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
        </div>
      </div>

    </form>
  </div>
</div>

<?php
include_once('templates/footer.php');
?>
