<?php
    // mengaktifkan session untuk menyimpan data login admin
    session_start();

    // mengambil file dari koneksi yang berisi $conn agar terhubung ke database
    include '../koneksi.php';

    // proteksi halaman admin
    if(!isset($_SESSION['admin'])){
        header('location:login.php');
        exit;
    }

    // cek apakah tombol simpan pada form tambah kategori sudah di tekan
    if(isset($_POST['simpan'])){
        $nama = mysqli_real_escape_string($conn, $_POST['ket_kategori']);

        mysqli_query($conn, " INSERT INTO kategori (ket_kategori) VALUES ('$nama') ");
    }

    // setelah query dijalankan untuk menyimpan data ke database, admin akan di arahkan ke halaman kategori
    header('location: ../admin/kategori.php');
?>