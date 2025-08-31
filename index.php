<?php
require 'function/controller.php';

if (isset($_POST['submit_delete'])) {
  delete_data($_POST['id']);
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Testing PHP</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>

  <div class="container py-3">
    <h4 class="w-100 text-center">Data Mahasiswa</h1>
      <a class="btn btn-primary mt-3" href="views/tambah_mahasiswa.php">Tambah Data</a>
      <table class="table mt-3">
        <thead>
          <tr class="text-center">
            <th>ID</th>
            <th>NIM</th>
            <th>NAMA</th>
            <th>JENIS KELAMIN</th>
            <th>TANGGAL LAHIR</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $data = ambil_data();
          foreach ($data as $row) {
          ?>
            <tr class="text-center">
              <td scope="row"><?php echo $row['id'] ?></td>
              <td><?php echo $row['nim'] ?></td>
              <td><?php echo $row['nama'] ?></td>
              <td><?php echo $row['jenis_kelamin'] ?></td>
              <td><?php echo $row['tgl_lahir'] ?></td>
              <td>
                <a class="btn btn-warning text-white" href="views/edit_mahasiswa.php?id=<?= $row['id'] ?>">Ubah</a>
                <button class="btn btn-danger"  data-bs-toggle="modal" data-bs-target="#modalDelete<?= $row['id'] ?>">Hapus</button>
              </td>
            </tr>
          <?php
          }
          ?>
        </tbody>
      </table>
  </div>

  <!-- modal delete -->
  <?php
  foreach ($data as $d):
  ?>
    <div class="modal fade" id="modalDelete<?= $d['id'] ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h1 class="modal-title fs-5" id="staticBackdropLabel">Apakah Anda Ingin Menghapus Data <?= $d['nama'] ?>?</h1>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <form action="" method="POST">
              <input type="hidden" name="id" value="<?= $d['id'] ?>">
              <button type="submit" name="submit_delete" class="btn btn-danger">Hapus</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  <?php endforeach; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

</body>

</html>