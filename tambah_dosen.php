<?php
session_start();  
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
$role = $_SESSION['role'];

if ($role !== 'dosen' && $role !== 'admin') {
    echo "<script>alert('Akses Ditolak. Anda tidak memiliki izin untuk menambah data dosen.'); window.location='dosen.php';</script>";
    exit();
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nidn = mysqli_real_escape_string($koneksi, $_POST['nidn']);
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $jabatan = mysqli_real_escape_string($koneksi, $_POST['jabatan']);

    $query = "INSERT INTO dosen (nidn, nama, alamat, jabatan) VALUES ('$nidn', '$nama', '$alamat', '$jabatan')";
    $result = mysqli_query($koneksi, $query);

    if($result){
        echo "<script>alert('Data berhasil ditambahkan!'); window.location='dosen.php';</script>";
    } else {
        echo "<script>alert('Data gagal ditambahkan! Error: " . mysqli_error($koneksi) . "'); window.location='dosen.php';</script>";
    }
} else {
    header("Location: dosen.php");
    exit();
}
?>