<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['username'])) {
  header("Location: login.php");
  exit();
}
$role = $_SESSION['role'];
if ($role !== 'pegawai' && $role !== 'admin') {
  header("Location: dashboard.php");
  exit();
}
$nama_user = isset($_SESSION['nama']) ? $_SESSION['nama'] : $_SESSION['username'];
?>>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <title>Data Pegawai</title>

  <style>
    .nav-link:hover {
      background-color: #03e3fc;
      color: white !important;
    }

    .navbar-custom {
      background-color: #ee8bb6ff !important;
    }

    .sidebar-custom {
      background-color: #ee8bb6ff !important;
      min-height: 100vh;
    }
  </style>
</head>

<body>

  <!-- NAVBAR -->
  <nav class="navbar navbar-expand-lg navbar-light navbar-custom fixed-top">
    <div class="container-fluid">

      <a class="navbar-brand text-white" href="#">
        <strong>SELAMAT DATANG <?php echo strtoupper(htmlspecialchars($nama_user)); ?></strong>
      </a>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarSupportedContent">

        <div class="ms-auto d-flex align-items-center">

          <div class="icon me-4">
            <i class="fas fa-envelope-square me-3 text-white"></i>
            <i class="fas fa-bell-slash me-3 text-white"></i>
          </div>

          <!-- USER DROPDOWN -->
          <div class="dropdown">
            <a class="dropdown-toggle text-white text-decoration-none" href="#" role="button"
              id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="fas fa-user-circle me-2"></i><?php echo $nama_user; ?>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="dashboard.php"><i class="fas fa-home me-2"></i>Dashboard</a></li>
              <li>
                <hr class="dropdown-divider">
              </li>
              <li><a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
            </ul>
          </div>

        </div>

      </div>
    </div>
  </nav>

    <!-- SIDEBAR -->
    <div class="row g-0 mt-2">
       <div class="col-md-2 sidebar-custom pt-4">
            <ul class="nav flex-column ms-3 mb-5">

        <!-- DASHBOARD - Semua role bisa akses -->
        <li>
          <a class="nav-link active text-white" href="dashboard.php">
            <i class="fas fa-tachometer-alt me-2"></i>Dashboard
          </a>
          <hr>
        </li>

        <!-- MAHASISWA - Hanya role mahasiswa dan admin -->
        <?php if ($role == 'mahasiswa' || $role == 'admin'): ?>
          <li>
            <a class="nav-link text-white" href="mahasiswa.php">
              <i class="fas fa-user-graduate me-2"></i>Daftar Mahasiswa
            </a>
            <hr>
          </li>
        <?php endif; ?>

        <!-- DOSEN - Hanya role dosen dan admin -->
        <?php if ($role == 'dosen' || $role == 'admin'): ?>
          <li>
            <a class="nav-link text-white" href="dosen.php">
              <i class="fas fa-chalkboard-teacher me-2"></i>Daftar Dosen
            </a>
            <hr>
          </li>
        <?php endif; ?>

        <!-- PEGAWAI - Hanya role pegawai dan admin -->
        <?php if ($role == 'pegawai' || $role == 'admin'): ?>
          <li>
            <a class="nav-link text-white" href="pegawai.php">
              <i class="fas fa-users me-2"></i>Daftar Pegawai
            </a>
            <hr>
          </li>
        <?php endif; ?>

        <!-- CALON MAHASISWA - Hanya role calon_mahasiswa dan admin -->
        <?php if ($role == 'calon_mahasiswa' || $role == 'admin'): ?>
          <li>
            <a class="nav-link text-white" href="index.php">
              <i class="fas fa-user-plus me-2"></i>Daftar Calon Mahasiswa
            </a>
            <hr>
          </li>
        <?php endif; ?>

      </ul>
    </div>

    <!-- CONTENT -->
    <div class="col-md-10 p-5">


      <h3><i class="fas fa-users me-2"></i> Data Pegawai</h3>
      <hr>

      <button class="btn btn-primary mb-2" data-bs-toggle="modal" data-bs-target="#tambahDataModal">
        <i class="fas fa-plus-circle me-2"></i>Tambah Data Pegawai
      </button>

      <!-- TABEL -->
      <table class="table table-bordered table-striped">
        <thead>
          <tr>
            <th>NO</th>
            <th>NIK</th>
            <th>NAMA PEGAWAI</th>
            <th>BAGIAN</th>
            <th>AKSI</th>
          </tr>
        </thead>
        <tbody>

          <?php
          $no = 1;
          $query = mysqli_query($koneksi, "SELECT * FROM pegawai");

          while ($data = mysqli_fetch_assoc($query)) {
          ?>
            <tr>
              <td><?php echo $no++; ?></td>
              <td><?php echo $data['nik']; ?></td>
              <td><?php echo $data['nama']; ?></td>
              <td><?php echo $data['bagian']; ?></td>
              <td>

                <button class="btn btn-success btn-sm edit-button"
                  data-bs-toggle="modal"
                  data-bs-target="#editDataModal"
                  data-nik="<?php echo $data['nik']; ?>"
                  data-nama="<?php echo $data['nama']; ?>"
                  data-bagian="<?php echo $data['bagian']; ?>">
                  <i class="fas fa-edit"></i> Edit
                </button>

                <a href="hapus_pegawai.php?nik=<?php echo $data['nik']; ?>"
                  class="btn btn-danger btn-sm"
                  onclick="return confirm('Yakin ingin menghapus data ini?')">
                  <i class="fas fa-trash-alt"></i> Delete
                </a>

              </td>
            </tr>
          <?php } ?>

        </tbody>
      </table>
    </div>
  </div>

  <!-- MODAL TAMBAH -->
  <div class="modal fade" id="tambahDataModal" tabindex="-1">
    <div class="modal-dialog">
      <div class="modal-content">

        <div class="modal-header">
          <h5 class="modal-title">Tambah Data Pegawai</h5>
          <button class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
          <form action="tambah_pegawai.php" method="POST">

            <div class="mb-3">
              <label class="form-label">NIK</label>
              <input type="text" class="form-control" name="nik" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Nama Pegawai</label>
              <input type="text" class="form-control" name="nama" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Bagian</label>
              <input type="text" class="form-control" name="bagian" required>
            </div>

            <button class="btn btn-primary" type="submit">Simpan</button>
          </form>
        </div>

      </div>
    </div>
  </div>

  <!-- MODAL EDIT -->
  <div class="modal fade" id="editDataModal" tabindex="-1">
    <div class="modal-dialog">
      <div class="modal-content">

        <div class="modal-header">
          <h5 class="modal-title">Edit Data Pegawai</h5>
          <button class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
          <form action="ubah_pegawai.php" method="POST">

            <input type="hidden" id="edit-nik" name="nik">

            <div class="mb-3">
              <label class="form-label">Nama Pegawai</label>
              <input type="text" class="form-control" id="edit-nama" name="nama" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Bagian</label>
              <input type="text" class="form-control" id="edit-bagian" name="bagian" required>
            </div>

            <button class="btn btn-primary" type="submit">Update</button>
          </form>
        </div>

      </div>
    </div>
  </div>

  <!-- SCRIPT EDIT -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    document.addEventListener("DOMContentLoaded", () => {
      const buttons = document.querySelectorAll(".edit-button");

      buttons.forEach(btn => {
        btn.addEventListener("click", function() {
          document.getElementById("edit-nik").value = this.dataset.nik;
          document.getElementById("edit-nama").value = this.dataset.nama;
          document.getElementById("edit-bagian").value = this.dataset.bagian;
        });
      });
    });
  </script>

</body>

</html>