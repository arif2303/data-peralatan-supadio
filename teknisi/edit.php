<?php
include 'koneksi.php';

// Ambil data alat berdasarkan ID
$id = $_GET['id'];
$result = mysqli_query($connection, "SELECT * FROM teknisi1 WHERE id_alat = $id");
$row = mysqli_fetch_assoc($result);

// Proses update jika form disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $nama_alat  = $_POST['nama_alat'];
  $tersedia   = $_POST['tersedia'];
  $keterangan = $_POST['keterangan'];

  // Cek jika ada file gambar baru diupload
  if (!empty($_FILES['gambar']['tmp_name'])) {
    $gambar = addslashes(file_get_contents($_FILES['gambar']['tmp_name']));
    $query = "UPDATE teknisi1 
              SET nama_alat='$nama_alat', tersedia='$tersedia', keterangan='$keterangan', gambar='$gambar' 
              WHERE id_alat=$id";
  } else {
    $query = "UPDATE teknisi1 
              SET nama_alat='$nama_alat', tersedia='$tersedia', keterangan='$keterangan' 
              WHERE id_alat=$id";
  }

  if (mysqli_query($connection, $query)) {
    echo "<script>alert('Data berhasil diperbarui'); window.location.href='index.php';</script>";
  } else {
    echo "Error: " . mysqli_error($connection);
  }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Edit Data Alat</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    img.preview {
      max-width: 100px;
      margin-top: 10px;
    }
  </style>
</head>
<body>
  <div class="container mt-5">
    <h3>Edit Data Alat</h3>
    <form action="" method="POST" enctype="multipart/form-data">
      <div class="mb-3">
        <label>Nama Alat</label>
        <input type="text" name="nama_alat" class="form-control" value="<?= $row['nama_alat'] ?>" required>
      </div>
      <div class="mb-3">
        <label>Ketersediaan</label>
        <select name="tersedia" class="form-control" required>
          <option value="Ya" <?= ($row['tersedia'] == 'Ya') ? 'selected' : '' ?>>Ya</option>
          <option value="Tidak" <?= ($row['tersedia'] == 'Tidak') ? 'selected' : '' ?>>Tidak</option>
        </select>
      </div>
      <div class="mb-3">
        <label>Keterangan</label>
        <textarea name="keterangan" class="form-control"><?= $row['keterangan'] ?></textarea>
      </div>
      <div class="mb-3">
        <label>Gambar Alat</label>
        <input type="file" name="gambar" accept="image/*" class="form-control">
        <?php if (!empty($row['gambar'])): ?>
          <img class="preview" src="data:image/jpeg;base64,<?= base64_encode($row['gambar']) ?>" alt="Gambar lama">
        <?php endif; ?>
        <small class="form-text text-muted">Biarkan kosong jika tidak ingin mengganti gambar.</small>
      </div>
      <button type="submit" class="btn btn-primary">Update</button>
      <a href="index.php" class="btn btn-secondary">Kembali</a>
    </form>
  </div>
</body>
</html>
