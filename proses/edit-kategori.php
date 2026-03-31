<?php

    // mengaktifkan session untuk menyimpan data login admin
    session_start();

    // mengambil file dari koneksi yang berisi $conn agar terhubung ke database
    include '../koneksi.php';

    // proteksi halaman admin
    if(!isset($_SESSION['admin'])){
        header('location: ../admin/login.php');
        exit;
    }

    // cek apakah parameter id_kategori sudah ada di URL
    if(!isset($_GET['id'])){
        header('location: ../admin/kategori.php');
        exit;
    }

    // mengambil data kategori berdasarkan id_kategori yang dikirim melalui URL
    $id = $_GET['id'];
    $nama =$_GET['nama'];

    // mengecek apakah tombol update sudah ditekan
    if(isset($_POST['update'])){
        $nama_baru = htmlspecialchars($_POST['ket_kategori']);

        mysqli_query($conn, " UPDATE kategori SET ket_kategori='$nama_baru' WHERE id_kategori='$id' ");

    // mengambil notifikasi berhasil update dan tendang ke halaman kategori
       echo "<script>
                alert('Data kategori berhasil diupdate!');
                window.location = '../admin/kategori.php';
            </script>";
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/fontawesome/css/all.min.css">
    <title>Edit Kategori | Admin</title>
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow">
            <!-- Card Header -->
            <div class="card-header bg-primary text-light">
                <h5 class="mb-0">
                    <i class="fa-solid fa-pen-to-square"></i> Edit Kategori
                </h5>
            </div>

            <!-- Card Body -->
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label>Nama Kategori</label>
                        <input type="text" 
                               name="ket_kategori"
                               class="form-control" 
                               value="<?= $nama; ?>" required>
                    </div>
                    <!-- tombol simpan dan batal -->
                        <button type="submit" name="update" class="btn btn-success">
                            <i class="fa-solid fa-floppy-disk"></i> update
                        </button>
                        <a href="../admin/kategori.php" class="btn btn-secondary">
                            <i class="fa-solid fa-xmark"></i> Batal
                        </a>
                </form>
            </div>
        </div>
    </div>
    <script src="../assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>