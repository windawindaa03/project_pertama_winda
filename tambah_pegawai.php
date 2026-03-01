<?php
session_start();  
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
$role = $_SESSION['role'];

if ($role !== 'pegawai' && $role !== 'admin') {
    echo "<script>alert('Akses Ditolak. Anda tidak memiliki izin untuk menambah data pegawai.'); window.location='pegawai.php';</script>";
    exit();
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nik = mysqli_real_escape_string($koneksi, $_POST['nik']);
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $bagian = mysqli_real_escape_string($koneksi, $_POST['bagian']);

    $query = "INSERT INTO pegawai (nik, nama, bagian) VALUES ('$nik', '$nama', '$bagian')";
    $result = mysqli_query($koneksi, $query);

    if($result){
        echo "<script>alert('Data berhasil ditambahkan!'); window.location='pegawai.php';</script>";
    } else {
        echo "<script>alert('Data gagal ditambahkan! Error: " . mysqli_error($koneksi) . "'); window.location='pegawai.php';</script>";
    }
} else {
    header("Location: pegawai.php");
    exit();
}
?>