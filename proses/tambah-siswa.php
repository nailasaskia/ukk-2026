<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: ../admin/login.php");
    exit();
}

include '../koneksi.php';

// cek apakah form telah disubmit
if (!isset($_POST['simpan'])) {
    header("Location: ../admin/tambah-siswa.php");
    exit;
}

// membersihkan input
$nis = mysqli_real_escape_string($conn, $_POST['nis']);
$kelas = mysqli_real_escape_string($conn, $_POST['kelas']);

// cek apakah NIS sudah ada
$cek = mysqli_query($conn, "SELECT * FROM siswa WHERE nis='$nis'");
if (mysqli_num_rows($cek) > 0) {
    $_SESSION['error'] = "NIS sudah terdaftar!";
    header("Location: ../admin/tambah-siswa.php");
    exit();
}

// simpan data
$simpan = mysqli_query($conn, "INSERT INTO siswa (nis, kelas) VALUES ('$nis', '$kelas')");

if ($simpan) {
    $_SESSION['success'] = "Data siswa berhasil disimpan!";
} else {
    $_SESSION['error'] = "Gagal menyimpan data siswa!";
}

header("Location: ../admin/tambah-siswa.php");
exit();
?>