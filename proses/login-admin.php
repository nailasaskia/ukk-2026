<?php  
session_start();
include "../koneksi.php";

// Jika tombol login tidak ditekan
if(!isset($_POST['login'])) {
    header("location:../admin/login.php");
    exit;
}

// Ambil data dari form login.php
$username = mysqli_real_escape_string($conn, $_POST['username']);
$password = md5(mysqli_real_escape_string($conn, $_POST['password']));

// Query cek admin
$query = mysqli_query(
    $conn,
    "SELECT * FROM admin WHERE username='$username' AND password='$password'"
);

// Jika ditemukan 1 data
if (mysqli_num_rows($query) == 1){

    $_SESSION['admin'] = $username;

    // Arahkan ke dashboard admin
    header("location:../admin/index-admin.php");
    exit;

}else{

    echo "<script>
        alert('Username atau Password salah');
        window.location='../admin/login.php';
    </script>";
    exit;
}
?>