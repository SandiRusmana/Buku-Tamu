<?php
require_once('function.php');
include_once('templates/header.php');

// Ambil semua data tamu
$buku_tamu = query("SELECT * FROM buku");
$no = 1;

// ======================================================
// GENERATE ID TAMU OTOMATIS
// ======================================================
$query = mysqli_query($koneksi, "SELECT max(id_tamu) as kodeTerbesar FROM buku");
$data = mysqli_fetch_array($query);
$kodeTamu = $data['kodeTerbesar'];

$urutan = (int) substr($kodeTamu, 2, 3);
$urutan++;

$string = sprintf("%03s", $urutan);
$huruf = "zt";
$kodeBaru = $huruf . $string;  // ID baru, contoh: zt002

// ======================================================
// PROSES SIMPAN
// ======================================================
if (isset($_POST['simpan'])) {

    // ID dibuat otomatis DI SINI (bukan dari modal)
    $_POST['id_tamu'] = $kodeBaru;

    if (tambah_tamu($_POST) > 0) {
        echo '<div class="alert alert-success" role="alert">Data berhasil disimpan!</div>';
    } else {
        echo '<div class="alert alert-danger" role="alert">Data gagal disimpan!</div>';
    }
}

?>

<div class="container-fluid">
  <h1 class="h3 mb-4 text-gray-800">BukuTamu</h1>

  <div class="card shadow mb-4">
    <div class="card-header py-3">
      <h6 class="m-0 font-weight-bold text-primary">Daftar Tamu</h6>
    </div>

    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
          <thead>
            <tr>
              <th>No</th>
              <th>Tanggal</th>
              <th>Nama Tamu</th>
              <th>Alamat</th>
              <th>No. Tlp/HP</th>
              <th>Bertemu Dengan</th>
              <th>Kepentingan</th>
              <th>Aksi</th>
            </tr>
          </thead>

          <tbody>
            <?php foreach ($buku_tamu as $tamu) : ?>
              <tr>
                <td><?= $no++; ?></td>
                <td><?= $tamu['tanggal'] ?></td>
                <td><?= $tamu['nama_tamu'] ?></td>
                <td><?= $tamu['alamat'] ?></td>
                <td><?= $tamu['no_hp'] ?></td>
                <td><?= $tamu['bertemu'] ?></td>
                <td><?= $tamu['kepentingan'] ?></td>
                <td>
                  <button class="btn btn-success btn-sm" data-toggle="modal" data-target="#exampleModal">
                    Ubah
                  </button>
                  <button class="btn btn-danger btn-sm">Hapus</button>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>

        </table>
      </div>
    </div>
  </div>

</div>

<!-- ======================================================
  MODAL UBAH DATA
====================================================== -->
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

          <!-- ID otomatis (TIDAK perlu value) -->
          <input type="hidden" name="id_tamu" id="id_tamu">

          <div class="form-group row">
            <label class="col-sm-3 col-form-label" for="nama_tamu">Nama Tamu</label>
            <div class="col-sm-8">
              <input type="text" id="nama_tamu" name="nama_tamu" class="form-control">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label" for="alamat">Alamat</label>
            <div class="col-sm-8">
              <textarea id="alamat" name="alamat" class="form-control"></textarea>
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label" for="no_hp">No. Telepon</label>
            <div class="col-sm-8">
              <input type="text" id="no_hp" name="no_hp" class="form-control">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label" for="bertemu">Bertemu Dengan</label>
            <div class="col-sm-8">
              <input type="text" id="bertemu" name="bertemu" class="form-control">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label" for="kepentingan">Kepentingan</label>
            <div class="col-sm-8">
              <input type="text" id="kepentingan" name="kepentingan" class="form-control">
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

<?php
include_once('templates/footer.php');
?>
