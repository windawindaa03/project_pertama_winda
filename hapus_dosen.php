<?php
session_start(); 
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
$role = $_SESSION['role'];

if ($role !== 'dosen' && $role !== 'admin') {
    echo "<script>alert('Akses Ditolak. Anda tidak memiliki izin untuk menghapus data dosen.'); window.location='dosen.php';</script>";
    exit();
}
if (isset($_GET['nidn'])) {
    $nidn = mysqli_real_escape_string($koneksi, $_GET['nidn']);
    
    $query = "DELETE FROM dosen WHERE nidn='$nidn'";
    $result = mysqli_query($koneksi, $query);
    if ($result) {
        echo "<script>alert('Data Dosen berhasil dihapus!'); window.location='dosen.php';</script>";
    } else {
        echo "<script>
                  alert('Data gagal dihapus! Error: " . mysqli_error($koneksi) . "');
                  window.location.href='dosen.php';
              </script>";
    }
} else {
    header("Location: dosen.php");
    exit();
}
?>