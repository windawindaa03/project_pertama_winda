<?php
session_start();  
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
$role = $_SESSION['role'];

if ($role !== 'dosen' && $role !== 'admin') {
    echo "<script>alert('Akses Ditolak. Anda tidak memiliki izin untuk mengubah data dosen.'); window.location='dosen.php';</script>";
    exit();
}

$nidn = mysqli_real_escape_string($koneksi, $_POST['nidn']);
$nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
$alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
$jabatan = mysqli_real_escape_string($koneksi, $_POST['jabatan']);

$query = "UPDATE dosen SET nama='$nama', alamat='$alamat', jabatan='$jabatan' WHERE nidn='$nidn'";

if (mysqli_query($koneksi, $query)) {
    echo "<script>alert('Data Dosen berhasil diupdate!'); window.location='dosen.php';</script>";
} else {
    echo "<script>
              alert('Data gagal diupdate! Error: " . mysqli_error($koneksi) . "');
              window.location.href='dosen.php';
          </script>";
}
?>