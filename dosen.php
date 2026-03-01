<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
$role = $_SESSION['role'];
if ($role !== 'dosen' && $role !== 'admin') {
    header("Location: dashboard.php");
    exit();
}
$nama_user = isset($_SESSION['nama']) ? $_SESSION['nama'] : $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <title>Data Dosen</title>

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
                <strong>SELAMAT DATANG <?= strtoupper(htmlspecialchars($nama_user)); ?></strong>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <div class="ms-auto d-flex align-items-center">
                    <div class="icon me-4">
                        <i class="fas fa-envelope-square me-3 text-white"></i>
                        <i class="fas fa-bell-slash me-3 text-white"></i>
                    </div>

                    <!-- DROPDOWN USER -->
                    <div class="dropdown">
                        <a class="text-white text-decoration-none dropdown-toggle" href="#"
                            id="userDropdown" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle me-2"></i><?= htmlspecialchars($nama_user); ?>
                        </a>

                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="dashboard.php">
                                    <i class="fas fa-home me-2"></i>Dashboard
                                </a></li>

                            <li>
                                <hr class="dropdown-divider">
                            </li>

                            <li><a class="dropdown-item" href="logout.php">
                                    <i class="fas fa-sign-out-alt me-2"></i>Logout
                                </a></li>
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

            <h3><i class="fas fa-chalkboard-teacher me-2"></i>Daftar Dosen</h3>
            <hr>

            <!-- TOMBOL TAMBAH -->
            <button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalTambah">
                <i class="fas fa-plus-circle me-2"></i>Tambah Data Dosen
            </button>

            <!-- TABEL -->
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>NO</th>
                        <th>NIDN</th>
                        <th>NAMA</th>
                        <th>ALAMAT</th>
                        <th>JABATAN</th>
                        <th>AKSI</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    include 'koneksi.php';
                    $data = mysqli_query($koneksi, "SELECT * FROM dosen");
                    $no = 1;

                    while ($row = mysqli_fetch_assoc($data)) {
                    ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= $row['nidn']; ?></td>
                            <td><?= $row['nama']; ?></td>
                            <td><?= $row['alamat']; ?></td>
                            <td><?= $row['jabatan']; ?></td>

                            <td>
                                <button class="btn btn-success btn-sm edit-btn"
                                    data-bs-toggle="modal" data-bs-target="#modalEdit"
                                    data-nidn="<?= $row['nidn']; ?>"
                                    data-nama="<?= $row['nama']; ?>"
                                    data-alamat="<?= $row['alamat']; ?>"
                                    data-jabatan="<?= $row['jabatan']; ?>">
                                    <i class="fas fa-edit"></i> Edit
                                </button>

                                <a href="hapus_dosen.php?nidn=<?= $row['nidn']; ?>"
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
    <div class="modal fade" id="modalTambah">
        <div class="modal-dialog">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Tambah Dosen</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <form action="tambah_dosen.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label">NIDN</label>
                            <input type="text" name="nidn" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nama</label>
                            <input type="text" name="nama" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Alamat</label>
                            <input type="text" name="alamat" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Jabatan</label>
                            <input type="text" name="jabatan" class="form-control" required>
                        </div>

                        <button class="btn btn-primary">Simpan</button>
                    </form>
                </div>

            </div>
        </div>
    </div>

    <!-- MODAL EDIT -->
    <div class="modal fade" id="modalEdit">
        <div class="modal-dialog">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Edit Data Dosen</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <form action="ubah_dosen.php" method="POST">
                        <input type="hidden" id="edit-nidn" name="nidn">

                        <div class="mb-3">
                            <label class="form-label">Nama</label>
                            <input type="text" id="edit-nama" name="nama" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Alamat</label>
                            <input type="text" id="edit-alamat" name="alamat" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Jabatan</label>
                            <input type="text" id="edit-jabatan" name="jabatan" class="form-control" required>
                        </div>

                        <button class="btn btn-primary">Update</button>
                    </form>
                </div>

            </div>
        </div>
    </div>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const buttons = document.querySelectorAll(".edit-btn");

            buttons.forEach(btn => {
                btn.addEventListener("click", function() {
                    document.getElementById("edit-nidn").value = this.dataset.nidn;
                    document.getElementById("edit-nama").value = this.dataset.nama;
                    document.getElementById("edit-alamat").value = this.dataset.alamat;
                    document.getElementById("edit-jabatan").value = this.dataset.jabatan;
                });
            });
        });
    </script>

</body>

</html>