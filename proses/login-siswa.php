<?php

session_start();

include "../koneksi.php";
if (!isset($_POST['login']) ) {
    header("location: ../login-siswa.php");
    exit;
} 

// mengecek nis apakah ada di tabel siswa
$nis = mysqli_real_escape_string($conn, $_POST['nis']);

$query = mysqli_query(
    $conn, 
    "SELECT * FROM siswa WHERE nis ='$nis'"
);

//mengecek jumlah data yang di temukan di tabel siswa
if (mysqli_num_rows($query) == 1) {
    $data = mysqli_fetch_assoc($query);

//menyimpan nis siswa ke session
    $_SESSION['siswa'] = [
        'nis' => $data['nis'],
        'nama'=> $data['nama'],
        'kelas'=>$data['kelas']
    ];

//jika data login siswa valid/ benar dan ada di database maka masuk ke halaman siswa.
    header("location: ../siswa/index-siswa.php");
    exit;

//jika nis salah atau tidak ada di database
 } else {

 //maka tampilan pemeberitahuan nis salah, dan kembali ke halaman login siswa.
    echo"<script> alert('Nis tidak terdaftar')
    window.location='../siswa/login-siswa.php';
    </script>";
 }




?>