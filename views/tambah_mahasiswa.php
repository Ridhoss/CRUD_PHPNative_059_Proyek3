<?php
require '../function/controller.php';

if (isset($_POST['submit'])) {
  tambah_data($_POST['nim'], $_POST['nama'], $_POST['jk'], $_POST['tgl_lahir']);
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tambah Data</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

</head>

<body>

  <div class="container py-3">
    <h4 class="text-center">Tambah Data</h4>
    <form method="POST" action="" class="mt-3">
      <div class="mb-3">
        <label for="NIM" class="form-label">NIM</label>
        <input type="text" class="form-control" id="NIM" name="nim" placeholder="NIM">
      </div>
      <div class="mb-3">
        <label for="NAMA" class="form-label">NAMA</label>
        <input type="text" class="form-control" id="NAMA" name="nama" placeholder="Nama">
      </div>
      <div class="mb-3">
        <p>Jenis Kelamin</p>
        <div class="d-flex gap-3">
          <div class="form-check">
            <input class="form-check-input" type="radio" name="jk" value="L" id="lakilaki">
            <label class="form-check-label" for="lakilaki">
              Laki - Laki
            </label>
          </div>
          <div class="form-check">
            <input class="form-check-input" type="radio" name="jk" value="P" id="perempuan">
            <label class="form-check-label" for="perempuan">
              Perempuan
            </label>
          </div>
        </div>
      </div>
      <div class="mb-3">
        <label for="tgl" class="form-label">Tanggal Lahir</label>
        <input type="date" class="form-control" id="tgl" name="tgl_lahir">
      </div>
      <div class="mt-4 d-flex gap-2">
        <a class="btn btn-secondary" href="../index.php">Kembali</a>
        <button type="submit" class="btn btn-primary" name="submit">Submit</button>
      </div>
    </form>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>


</body>

</html>