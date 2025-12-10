<?php
require_once('function.php');
include_once('templates/header.php');

// Panggil semua data di awal file
$buku_tamu = query("SELECT * FROM buku");
$no = 1; // Inisialisasi nomor urut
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
              <th>Bertamu Dengan</th>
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
                  <button class="btn btn-success btn-sm" type="button">Ubah</button>
                  <button class="btn btn-danger btn-sm" type="button">Hapus</button>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<?php
include_once('templates/footer.php')
?>