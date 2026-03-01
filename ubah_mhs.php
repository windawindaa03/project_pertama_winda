<?php
session_start();  
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$role = $_SESSION['role'];

if ($role !== 'mahasiswa' && $role !== 'admin') {
    echo "<script>alert('Akses Ditolak. Anda tidak memiliki izin untuk mengubah data mahasiswa.'); window.location='mahasiswa.php';</script>";
    exit();
}
$nim = mysqli_real_escape_string($koneksi, $_POST['nim']);
$nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
$jurusan = mysqli_real_escape_string($koneksi, $_POST['jurusan']);
$angkatan = mysqli_real_escape_string($koneksi, $_POST['angkatan']);
 
$result = mysqli_query($koneksi, 
    "UPDATE mahasiswa SET 
        nama='$nama', 
        jurusan='$jurusan', 
        angkatan='$angkatan' 
    WHERE nim='$nim'");

if ($result) {
    echo "<script>alert('Data Mahasiswa berhasil diubah.'); window.location='mahasiswa.php';</script>";
} else {
    echo "<script>alert('Gagal mengubah data Mahasiswa: " . mysqli_error($koneksi) . "'); window.location='mahasiswa.php';</script>";
}
?>