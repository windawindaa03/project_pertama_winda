<?php
session_start();  
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
$role = $_SESSION['role'];

if ($role !== 'pegawai' && $role !== 'admin') {
    echo "<script>alert('Akses Ditolak. Anda tidak memiliki izin untuk mengubah data pegawai.'); window.location='pegawai.php';</script>";
    exit();
}
$nik = mysqli_real_escape_string($koneksi, $_POST['nik']);
$nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
$bagian = mysqli_real_escape_string($koneksi, $_POST['bagian']);

 
$query = "UPDATE pegawai SET nama='$nama', bagian='$bagian' WHERE nik='$nik'";

 
if (mysqli_query($koneksi, $query)) {
    echo "<script>alert('Data Pegawai berhasil diupdate!'); window.location='pegawai.php';</script>";
} else {
    echo "<script>
              alert('Data gagal diupdate! Error: " . mysqli_error($koneksi) . "');
              window.location.href='pegawai.php';
          </script>";
}
?>