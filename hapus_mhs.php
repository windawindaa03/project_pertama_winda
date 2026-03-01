<?php
session_start();  
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
$role = $_SESSION['role'];

if ($role !== 'mahasiswa' && $role !== 'admin') {
    echo "<script>alert('Akses Ditolak. Anda tidak memiliki izin untuk menghapus data mahasiswa.'); window.location='mahasiswa.php';</script>";
    exit();
}
if (isset($_GET['nim'])) {
    $nim = mysqli_real_escape_string($koneksi, $_GET['nim']);
    
    $result = mysqli_query($koneksi, "DELETE FROM mahasiswa WHERE nim='$nim'");
    
    if ($result) {
        echo "<script>alert('Data Mahasiswa dengan NIM $nim berhasil dihapus.'); window.location='mahasiswa.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus data Mahasiswa: " . mysqli_error($koneksi) . "'); window.location='mahasiswa.php';</script>";
    }
} else {
    header("Location: mahasiswa.php");
}
?>