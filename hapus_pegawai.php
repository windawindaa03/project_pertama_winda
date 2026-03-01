<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
$role = $_SESSION['role'];

if ($role !== 'pegawai' && $role !== 'admin') {
    echo "<script>alert('Akses Ditolak. Anda tidak memiliki izin untuk menghapus data pegawai.'); window.location='pegawai.php';</script>";
    exit();
}
if (isset($_GET['nik'])) {
    $nik = mysqli_real_escape_string($koneksi, $_GET['nik']);
    
    $query = "DELETE FROM pegawai WHERE nik='$nik'";
    $result = mysqli_query($koneksi, $query);
    if ($result) {
        echo "<script>alert('Data Pegawai dengan NIK $nik berhasil dihapus!'); window.location='pegawai.php';</script>";
    } else {
        echo "<script>
                  alert('Data gagal dihapus! Error: " . mysqli_error($koneksi) . "');
                  window.location.href='pegawai.php';
              </script>";
    }
} else {
    header("Location: pegawai.php");
    exit();
}
?>