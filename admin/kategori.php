<?php   
    Session_start();

    // mengambil file dari koneksi yang berisi $conn agar terhubung ke database
    include '../koneksi.php';

    // proteksi halaman admin
    if(!isset($_SESSION['admin'])){
        header('location:login.php');
        exit;
    }

    // mengambil data kategori dari database
    $data = mysqli_query($conn, "
    SELECT * FROM kategori
    ORDER BY id_kategori DESC
    ");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/fontawesome/css/all.min.css">
    <title>Data Kategori | Admin</title>
</head>
<body class="bg-light">
    <!--NAVBAR-->
    <nav class="navbar navbar-dark bg-primary">
        <div class="container-fluid">
        <!-- judul halaman -->
                <a href="index-admin.php" class="navbar-brand">
                     <i class="fa-solid fa-tags"></i> Data Kategori
                </a>

                <!-- Tombol Kembali -->
            <div class="d-flex">
                <a href="index-admin.php" class="btn btn-light btn-sm me-2">
                     <i class="fa-solid fa-arrow-left"></i> Kembali
                </a>

                <!-- Tombol logout -->
                <a href="../proses/logout.php" class="btn btn-danger btn-sm">
                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                </a>
            </div>
        </div>
    </nav>

    <!-- CONTENT -->
     <div class="container mt-4">
        <div class="card shadow-sm">

            <!-- Card Header -->
             <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="fa-solid fa-list"></i> Kategori Sarana

                </h5>
             </div>

             <div class="card-body">
                    <form method="post" action="../proses/tambah-kategori.php" class="mb-3">
                        <div class="input-group">
                            <input type="text" 
                                   name="ket_kategori" 
                                   class="form-control" 
                                   placeholder="Nama Kategori" required>

                    <button class="btn btn-success sm-2" name="simpan">
                        <i class="fa-solid fa-plus"></i> Tambah
                    </button>
                </div>
            </form>

                <!-- tabel data kategori -->
                 <div class="tabel-responsive">
                    <table class="table table-bordered table-striped ">
                        <thead class="table-light text-center">
                        <tr>
                            <th width="5%">NO</th>
                            <th>Nama Kategori</th>
                            <th width="20%">Aksi</th>
                        </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            while ($row = mysqli_fetch_assoc($data)) {
                            ?>
                            <tr>
                                <td class="text-center">
                                    <?= $no++ ?>
                                </td>

                                <td>
                                    <?= $row['ket_kategori']; ?>
                                </td>

                                <td class="text-center">
                                    <!-- tombol edit -->
                                    <a href="../proses/edit-kategori.php?id=<?= $row['id_kategori']; ?>&nama=<?= $row['ket_kategori']; ?>"
                                    class="btn btn-sm btn-warning">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>

                                    <!-- tombol hapus -->
                                    <a href="../proses/hapus-kategori.php?id=<?= $row['id_kategori']; ?>"
                                    class="btn btn-sm btn-danger" onclick="return confirm('hapus kategori ini?')">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php } ?>
                            </tbody>
                    </table>
                 </div>


             </div>

        </div>
     </div>
    <script src="../assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>