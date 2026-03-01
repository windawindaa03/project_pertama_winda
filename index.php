<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
$role = $_SESSION['role'];
if ($role !== 'calon_mahasiswa' && $role !== 'admin') {
    header("Location: dashboard.php");
    exit();
}
$nama_user = isset($_SESSION['nama']) ? $_SESSION['nama'] : $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <title>Data Calon Mahasiswa</title>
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

        .btn-pink {
            background-color: #ee8bb6ff;
            color: white;
        }

        .btn-pink:hover {
            background-color: #d479a1;
            color: white;
        }

        #editFotoPreview {
            max-width: 150px;
            border: 2px solid #ddd;
            margin-bottom: 10px;
            display: none;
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
    <div class="row g-0 mt-5">
        <div class="col-md-2 sidebar-custom pt-4">
            <ul class="nav flex-column ms-3 mb-5">
                <li>
                    <a class="nav-link active text-white" href="dashboard.php">
                        <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                    </a>
                    <hr>
                </li>
                <?php if ($role == 'mahasiswa' || $role == 'admin'): ?>
                    <li>
                        <a class="nav-link text-white" href="mahasiswa.php">
                            <i class="fas fa-user-graduate me-2"></i>Daftar Mahasiswa
                        </a>
                        <hr>
                    </li>
                <?php endif; ?>
                <?php if ($role == 'dosen' || $role == 'admin'): ?>
                    <li>
                        <a class="nav-link text-white" href="dosen.php">
                            <i class="fas fa-chalkboard-teacher me-2"></i>Daftar Dosen
                        </a>
                        <hr>
                    </li>
                <?php endif; ?>
                <?php if ($role == 'pegawai' || $role == 'admin'): ?>
                    <li>
                        <a class="nav-link text-white" href="pegawai.php">
                            <i class="fas fa-users me-2"></i>Daftar Pegawai
                        </a>
                        <hr>
                    </li>
                <?php endif; ?>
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
            <h3><i class="fas fa-users me-2"></i> Daftar Calon Mahasiswa</h3>
            <hr>

            <!-- TOMBOL TAMBAH -->
            <button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#tambahDataModal">
                <i class="fas fa-plus-circle me-2"></i>Tambah Data Calon Mahasiswa
            </button>

            <!-- TABEL -->
            <table class="table table-bordered table-striped">
                <thead class="table-light text-center">
                    <tr>
                        <th>NO</th>
                        <th>NIS</th>
                        <th>NAMA</th>
                        <th>JENIS KELAMIN</th>
                        <th>TELEPON</th>
                        <th>ALAMAT</th>
                        <th>FOTO</th>
                        <th>FILE</th>
                        <th>AKSI</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    $no = 1;
                    $query = mysqli_query($koneksi, "SELECT * FROM calon_mhs");
                    while ($data = mysqli_fetch_assoc($query)) { ?>

                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?= $data['nis']; ?></td>
                            <td><?= $data['nama']; ?></td>
                            <td><?= $data['jk']; ?></td>
                            <td><?= $data['telepon']; ?></td>
                            <td><?= $data['alamat']; ?></td>
                            <td class="text-center"><img src="uploads/<?= $data['foto']; ?>" width="50" class="rounded"></td>
                            <td class="text-center"><a href="uploads/<?= $data['file_pendukung']; ?>" target="_blank" class="btn btn-primary mb-3 btn-sm">Download</a></td>
                            <td class="text-center">

                                <button class="btn btn-success btn-sm btn-edit-trigger"
                                    data-nis="<?= $data['nis']; ?>"
                                    data-nama="<?= $data['nama']; ?>"
                                    data-jk="<?= $data['jk']; ?>"
                                    data-telepon="<?= $data['telepon']; ?>"
                                    data-alamat="<?= $data['alamat']; ?>"
                                    data-foto="<?= $data['foto']; ?>"
                                    data-file="<?= $data['file_pendukung']; ?>">
                                    <i class="fas fa-edit"></i> Edit
                                </button>

                                <a href="hapus.php?nis=<?= $data['nis']; ?>"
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
                <form action="tambah.php" method="POST" enctype="multipart/form-data">
                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Data</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-2"><label>NIS</label><input type="text" name="nis" class="form-control" required></div>
                        <div class="mb-2"><label>Nama</label><input type="text" name="nama" class="form-control" required></div>
                        <div class="mb-2"><label>Jenis Kelamin</label>
                            <select name="jk" class="form-control">
                                <option>Laki-laki</option>
                                <option>Perempuan</option>
                            </select>
                        </div>
                        <div class="mb-2"><label>Telepon</label><input type="text" name="telepon" class="form-control" required></div>
                        <div class="mb-2"><label>Alamat</label><textarea name="alamat" class="form-control" required></textarea></div>
                        <div class="mb-2"><label>Foto</label><input type="file" name="foto" class="form-control" required></div>
                        <div class="mb-2"><label>File Pendukung</label><input type="file" name="file_pendukung" class="form-control" required></div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL EDIT -->
    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog">
            <form action="ubah.php" method="POST" enctype="multipart/form-data">
                <div class="modal-content">
                    <div class="modal-header navbar-custom text-white">
                        <h5 class="modal-title">Edit Data Calon Mahasiswa</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="editNis" name="nis">
                        <div class="mb-2"><label>Nama</label><input type="text" id="editNama" name="nama" class="form-control" required></div>
                        <div class="mb-2"><label>Jenis Kelamin</label>
                            <select id="editJk" name="jk" class="form-select">
                                <option value="Laki-laki">Laki-laki</option>
                                <option value="Perempuan">Perempuan</option>
                            </select>
                        </div>
                        <div class="mb-2"><label>Telepon</label><input type="text" id="editTelepon" name="telepon" class="form-control" required></div>
                        <div class="mb-2"><label>Alamat</label><textarea id="editAlamat" name="alamat" class="form-control" required></textarea></div>

                        <div class="mb-3">
                            <label class="fw-bold">Foto Saat Ini:</label><br>
                            <img id="editFotoPreview" src="" class="rounded shadow-sm">
                            <input type="file" name="foto" class="form-control">
                            <small class="text-muted">Biarkan kosong jika tidak ingin mengubah foto.</small>
                        </div>

                        <div class="mb-3">
                            <label class="fw-bold">File Pendukung:</label><br>
                            <a id="editFileLink" href="#" target="_blank" class="btn btn-sm btn-info text-white mb-2">Lihat File Lama</a>
                            <input type="file" name="file_pendukung" class="form-control">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-pink">Update Data</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const editButtons = document.querySelectorAll('.btn-edit-trigger');
            const myEditModal = new bootstrap.Modal(document.getElementById('editModal'));

            editButtons.forEach(btn => {
                btn.addEventListener('click', function() {
                    // Isi field text
                    document.getElementById('editNis').value = this.dataset.nis;
                    document.getElementById('editNama').value = this.dataset.nama;
                    document.getElementById('editJk').value = this.dataset.jk;
                    document.getElementById('editTelepon').value = this.dataset.telepon;
                    document.getElementById('editAlamat').value = this.dataset.alamat;

                    // Preview Foto
                    const fotoName = this.dataset.foto;
                    const previewImg = document.getElementById('editFotoPreview');
                    if (fotoName) {
                        previewImg.src = 'uploads/' + fotoName;
                        previewImg.style.display = 'block';
                    } else {
                        previewImg.style.display = 'none';
                    }

                    // Link File
                    const fileName = this.dataset.file;
                    const fileLink = document.getElementById('editFileLink');
                    if (fileName) {
                        fileLink.href = 'uploads/' + fileName;
                        fileLink.style.display = 'inline-block';
                        fileLink.innerHTML = '<i class="fas fa-download"></i> Lihat: ' + fileName;
                    } else {
                        fileLink.style.display = 'none';
                    }

                    // Tampilkan modal
                    myEditModal.show();
                });
            });
        });
    </script>
</body>

</html>