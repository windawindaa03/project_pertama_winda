<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['username'])) {
  header("Location: login.php");
  exit();
}
$role = $_SESSION['role'];
$nama_user = isset($_SESSION['nama']) ? $_SESSION['nama'] : $_SESSION['username'];

$total_mhs   = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS jml FROM mahasiswa"))['jml'];
$total_dosen = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS jml FROM dosen"))['jml'];
$total_peg   = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS jml FROM pegawai"))['jml'];
$total_calon_mhs = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS jml FROM calon_mhs"))['jml'];
?>

<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <title>Dashboard</title>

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

  <nav class="navbar navbar-expand-lg navbar-light navbar-custom fixed-top">
    <div class="container-fluid">
      <a class="navbar-brand text-white" href="#"><strong>SELAMAT DATANG <?= strtoupper(htmlspecialchars($nama_user)); ?></strong></a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <div class="ms-auto d-flex align-items-center">

          <div class="icon me-4">
            <i class="fas fa-envelope-square me-3 text-white"></i>
            <i class="fas fa-bell-slash me-3 text-white"></i>
          </div>

          <div class="dropdown">
            <a class="text-white text-decoration-none dropdown-toggle" href="#" role="button" id="userDropdown" data-bs-toggle="dropdown">
              <i class="fas fa-user-circle me-2"></i><?= htmlspecialchars($nama_user); ?>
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
    <div class="row g-0 mt-5">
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

      <h3><i class="fas fa-tachometer-alt me-2"></i> Dashboard</h3>
      <hr>

      <div class="row text-white">

        <!-- Card Mahasiswa - Tampil untuk admin dan mahasiswa -->
        <?php if ($role == 'admin' || $role == 'mahasiswa'): ?>
          <div class="col-md-3">
            <div class="card mb-3" style="background-color: #78c2fa">
              <div class="card-body">
                <h5 class="card-title"><i class="fas fa-user-graduate me-2"></i>Mahasiswa</h5>
                <p class="card-text">Total: <?= $total_mhs ?></p>
              </div>
            </div>
          </div>
        <?php endif; ?>

        <!-- Card Dosen - Tampil untuk admin dan dosen -->
        <?php if ($role == 'admin' || $role == 'dosen'): ?>
          <div class="col-md-3">
            <div class="card mb-3" style="background-color: #8cdeb8">
              <div class="card-body">
                <h5 class="card-title"><i class="fas fa-chalkboard-teacher me-2"></i>Dosen</h5>
                <p class="card-text">Total: <?= $total_dosen ?></p>
              </div>
            </div>
          </div>
        <?php endif; ?>

        <!-- Card Pegawai - Tampil untuk admin dan pegawai -->
        <?php if ($role == 'admin' || $role == 'pegawai'): ?>
          <div class="col-md-3">
            <div class="card mb-3" style="background-color: #f77cc2">
              <div class="card-body">
                <h5 class="card-title"><i class="fas fa-users me-2"></i>Pegawai</h5>
                <p class="card-text">Total: <?= $total_peg ?></p>
              </div>
            </div>
          </div>
        <?php endif; ?>

        <!-- Card Calon Mahasiswa - Tampil untuk admin dan calon_mahasiswa -->
        <?php if ($role == 'admin' || $role == 'calon_mahasiswa'): ?>
          <div class="col-md-3">
            <div class="card mb-3" style="background-color: #e586dfff">
              <div class="card-body">
                <h5 class="card-title"><i class="fas fa-user-plus me-2"></i>Calon Mahasiswa</h5>
                <p class="card-text">Total: <?= $total_calon_mhs ?></p>
              </div>
            </div>
          </div>
        <?php endif; ?>

      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>