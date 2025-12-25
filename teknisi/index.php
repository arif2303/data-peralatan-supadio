<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <link rel="icon" href="bmkg-logo.ico" type="image/x-icon">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Alat Stasiun</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- DataTables Bootstrap 5 CSS -->
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">

    <style>
      body {
        background-color: #f8f9fa;
      }
      .card {
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
      }
      .card-header {
        background-color: #0d6efd;
        color: white;
        font-weight: 600;
        font-size: 1.2rem;
      }
      table thead {
        background-color: #e9ecef;
      }
      .btn-success {
        border-radius: 6px;
      }
      .btn-sm {
        border-radius: 6px;
      }
    </style>
  </head>

  <body>
    <div class="container mt-5">
      <div class="card">
        <div class="card-header">
          DATA ALAT STASIUN METEOROLOGI KELAS I SUPADIO
        </div>
        <div class="card-body">
          <div class="d-flex justify-content-between mb-3">
            <a href="tambah.php" class="btn btn-success">+ Tambah Data</a>
          </div>
          <div class="table-responsive">
            <table class="table table-striped table-bordered" id="myTable">
              <thead>
                <tr>
                  <th>NO.</th>
                  <th>NAMA ALAT</th>
                  <th>KETERSEDIAAN</th>
                  <th>KETERANGAN</th>
                  <th>AKSI</th>
                </tr>
              </thead>
              <tbody>
                <?php 
                  include('koneksi.php');
                  $no = 1;
                  $query = mysqli_query($connection,"SELECT * FROM teknisi1");
                  while($row = mysqli_fetch_array($query)){
                ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td><?= $row['nama_alat'] ?></td>
                  <td><?= $row['tersedia'] ?></td>
                  <td><?= $row['keterangan'] ?></td>
                  <td class="text-center">
                    <a href="edit.php?id=<?= $row['id_alat'] ?>" class="btn btn-sm btn-primary">Edit</a>
                    <a href="hapus.php?id=<?= $row['id_alat'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus data ini?')">Hapus</a>
                  </td>
                </tr>
                <?php } ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script>
      $(document).ready(function () {
          $('#myTable').DataTable();
      });
    </script>
  </body>
</html>
