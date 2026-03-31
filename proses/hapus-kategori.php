<?php
    session_start();

    include '../koneksi.php';

    // mengambil id kategori dari parameter URL
    $id = $_GET['id'];

    //mengecek apakah kategori masih digunakan dihalaman data pengaduan
    $cek = mysqli_query($conn, "SELECT * FROM input_aspirasi WHERE id_kategori = '$id'"); 

    // jika jumlah data lebih dari 0, maka kategori tidak bisa dihapus
    if(mysqli_num_rows($cek) > 0){
        // menampilkan pesan peringatan
        echo "<script>
                alert('Kategori tidak bisa dihapus karena masih digunakan di data pengaduan! '+
                'hapus terlebih dahulu data yang terkait dengan kategori ini di data pengaduan');
                window.location = '../admin/kategori.php';
            </script>";
            exit;
    } 

    // jika kategori tidak digunakan, maka data kategori dapat dihapus
        mysqli_query($conn, "DELETE FROM kategori WHERE id_kategori = '$id'");

        // setelah berhasil dihapus, tendang ke halaman mategori
        header("location: ../admin/kategori.php");
        exit;
    
?>