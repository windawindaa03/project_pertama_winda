<?php
session_start();  
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
$role = $_SESSION['role'];

if ($role !== 'mahasiswa' && $role !== 'admin') {
    header("Location: mahasiswa.php"); 
    exit();
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $jurusan = $_POST['jurusan'];
    $angkatan = $_POST['angkatan'];

    $nim_safe = mysqli_real_escape_string($koneksi, $nim);
    $nama_safe = mysqli_real_escape_string($koneksi, $nama);
    $jurusan_safe = mysqli_real_escape_string($koneksi, $jurusan);
    $angkatan_safe = mysqli_real_escape_string($koneksi, $angkatan);

    $input = mysqli_query($koneksi, 
        "INSERT INTO mahasiswa (nim, nama, jurusan, angkatan) 
        VALUES('$nim_safe', '$nama_safe', '$jurusan_safe', '$angkatan_safe')") 
        or die(mysqli_error($koneksi));

    if($input){
        echo "<script>
                  alert('Data Berhasil Disimpan');
                  window.location.href = 'mahasiswa.php';
              </script>";
    } else {
        echo "<script>
                  alert('Gagal Menyimpan Data');
                  window.location.href = 'mahasiswa.php';
              </script>";
    }
} else {
    header("Location: mahasiswa.php"); 
    exit();
}
?>