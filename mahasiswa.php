<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
$role = $_SESSION['role'];
if ($role !== 'mahasiswa' && $role !== 'admin') {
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <title>Data Mahasiswa</title>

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
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light navbar-custom fixed-top">
        <div class="container-fluid">

            <a class="navbar-brand text-white" href="#">
                <strong>SELAMAT DATANG
                    <?php echo strtoupper(htmlspecialchars($nama_user)); ?>
                </strong>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <div class="ms-auto d-flex align-items-center">

                    <div class="icon me-4">
                        <i class="fas fa-envelope-square me-3 text-white"></i>
                        <i class="fas fa-bell-slash me-3 text-white"></i>
                    </div>

                    <!-- Dropdown User -->
                    <div class="dropdown">
                        <a class="text-white text-decoration-none dropdown-toggle" href="#"
                            role="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-user-circle me-2"></i>
                            <?php echo htmlspecialchars($nama_user); ?>
                        </a>

                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                            <li><a class="dropdown-item" href="dashboard.php">
                                    <i class="fas fa-home me-2"></i>Dashboard</a>
                            </li>

                            <li>
                                <hr class="dropdown-divider">
                            </li>

                            <li><a class="dropdown-item" href="logout.php">
                                    <i class="fas fa-sign-out-alt me-2"></i>Logout</a>
                            </li>
                        </ul>
                    </div>

                </div>
            </div>
        </div>
    </nav>

    <!-- Layout -->
    <div class="row g-0 mt-5">

        <!-- SIDEBAR -->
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


            <h3><i class="fas fa-user-graduate me-2"></i> Daftar Mahasiswa</h3>
            <hr>

            <!-- tombol tambah -->
            <button type="button" class="btn btn-primary mb-2" data-bs-toggle="modal" data-bs-target="#tambahDataModal">
                <i class="fas fa-plus-circle me-2"></i>Tambah Data Mahasiswa
            </button>

            <!-- TABEL -->
            <table class="table table-striped table-bordered">
                <thead class="text-center">
                    <tr>
                        <th>NO</th>
                        <th>NIM</th>
                        <th>NAMA</th>
                        <th>JURUSAN</th>
                        <th>ANGKATAN</th>
                        <th>AKSI</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    include 'koneksi.php';

                    $query = mysqli_query($koneksi, "SELECT * FROM mahasiswa");
                    $no = 1;

                    while ($data = mysqli_fetch_assoc($query)) {
                    ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo $data['nim']; ?></td>
                            <td><?php echo $data['nama']; ?></td>
                            <td><?php echo $data['jurusan']; ?></td>
                            <td><?php echo $data['angkatan']; ?></td>

                            <td>
                                <button class="btn btn-success btn-sm me-1 edit-button"
                                    data-bs-toggle="modal"
                                    data-bs-target="#editDataModal"
                                    data-nim="<?php echo $data['nim']; ?>"
                                    data-nama="<?php echo $data['nama']; ?>"
                                    data-jurusan="<?php echo $data['jurusan']; ?>"
                                    data-angkatan="<?php echo $data['angkatan']; ?>">
                                    <i class="fas fa-edit"></i> Edit
                                </button>

                                <a href="hapus_mhs.php?nim=<?php echo $data['nim']; ?>"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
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
                    <h5 class="modal-title">Tambah Data Mahasiswa</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <form action="tambah_mhs.php" method="POST">

                        <div class="mb-3">
                            <label class="form-label">NIM</label>
                            <input type="text" class="form-control" name="nim" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nama</label>
                            <input type="text" class="form-control" name="nama" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Jurusan</label>
                            <input type="text" class="form-control" name="jurusan" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Angkatan</label>
                            <input type="text" class="form-control" name="angkatan" required>
                        </div>

                        <button type="submit" class="btn btn-primary">Simpan</button>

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
                    <h5 class="modal-title">Edit Data Mahasiswa</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <form action="ubah_mhs.php" method="POST">

                        <input type="hidden" id="edit-nim" name="nim">

                        <div class="mb-3">
                            <label class="form-label">Nama</label>
                            <input type="text" class="form-control" id="edit-nama" name="nama" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Jurusan</label>
                            <input type="text" class="form-control" id="edit-jurusan" name="jurusan" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Angkatan</label>
                            <input type="text" class="form-control" id="edit-angkatan" name="angkatan" required>
                        </div>

                        <button type="submit" class="btn btn-primary">Update</button>

                    </form>
                </div>

            </div>
        </div>
    </div>

    <!-- Script Modal Edit -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const editButtons = document.querySelectorAll('.edit-button');

            editButtons.forEach(button => {
                button.addEventListener('click', function() {
                    document.getElementById('edit-nim').value = this.dataset.nim;
                    document.getElementById('edit-nama').value = this.dataset.nama;
                    document.getElementById('edit-jurusan').value = this.dataset.jurusan;
                    document.getElementById('edit-angkatan').value = this.dataset.angkatan;
                });
            });
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>