<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $nama_alat   = $_POST['nama_alat'];
  $tersedia    = $_POST['tersedia'];
  $keterangan  = $_POST['keterangan'];
  // $gambar      = addslashes(file_get_contents($_FILES['gambar']['tmp_name']));

  $query = "INSERT INTO teknisi1 (nama_alat, tersedia, keterangan, gambar)
            VALUES ('$nama_alat', '$tersedia', '$keterangan', '$gambar')";

  if (mysqli_query($connection, $query)) {
    echo "<script>alert('Data berhasil ditambahkan'); window.location.href='index.php';</script>";
  } else {
    echo "Error: " . mysqli_error($connection);
  }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Tambah Data Alat</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <div class="container mt-5">
    <h3>Tambah Data Alat</h3>
    <form action="" method="POST" enctype="multipart/form-data">
      <div class="mb-3">
        <label>Nama Alat</label>
        <input type="text" name="nama_alat" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>Ketersediaan</label>
        <select name="tersedia" class="form-control" required>
          <option value="Ya">Ya</option>
          <option value="Tidak">Tidak</option>
        </select>
      </div>
      <div class="mb-3">
        <label>Keterangan</label>
        <textarea name="keterangan" class="form-control"></textarea>
      </div>
      <!-- <div class="mb-3">
        <label>Gambar Alat</label>
        <input type="file" name="gambar" accept="image/*" class="form-control" required>
      </div> -->
      <button type="submit" class="btn btn-primary">Simpan</button>
      <a href="index.php" class="btn btn-secondary">Kembali</a>
    </form>
  </div>
</body>
</html>
