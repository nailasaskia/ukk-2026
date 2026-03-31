<?php
    session_start();

     include '../koneksi.php';

    if (!isset($_SESSION['admin'])) {
        header("Location: login.php");
        exit();
    }

   
    //guery gabungan
    $query = mysqli_query($conn, "
     SELECT 
        ia.tanggal,
        s.nis,
        s.kelas,
        k.ket_kategori,
        ia.ket AS pengaduan,
        a.feedback
    FROM input_aspirasi ia
    JOIN siswa s ON ia.nis = s.nis
    JOIN kategori k ON ia.id_kategori = k.id_kategori
    LEFT JOIN aspirasi a ON ia.id_kategori = a.id_pelaporan
    ORDER BY ia.tanggal DESC ");
?>
 
 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/fontawesome/css/all.min.css">
    <title>Laporan | Admin</title>
</head>
<body class="bg-light">
    <!--NAVBAR-->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container-fluid">
        <span class="navbar-brand fw-bold" href="#">
             <i class="fa-solid fa-school text-white"></i> SIPSAB - Admin
        </span>

        <div class="d-flex">
            <span class="text-white me-3">
                <i class="fa-solid fa-user"></i>
                <?= $_SESSION['admin'] ?>
            </span>
            
            <div class="d-flex">
                <!-- Tombol kembali -->
                <a href="index-admin.php" class="btn btn-light btn-sm me-2">
                     <i class="fa-solid fa-arrow-left"></i> Kembali
                </a>
                <!-- Tombol Cetak -->
                <a href="cetak-laporan.php" class="btn btn-warning btn-sm me-2">
                     <i class="fa-solid fa-print"></i> Cetak
                </a>
            
                <!-- Tombol logout -->
                <a href="../proses/logout.php" class="btn btn-danger btn-sm">
                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                </a>
            </div>
        </div>
    </div>
  </nav>
    
    <div class="container mt-4">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5>
                <i class="fa-solid fa-file-invoice"></i> 
                Laporan Pengaduan Sarana Sekolah
                </h5>
            </div>


            <!-- Isi laporan akan ditampilkan di sini -->
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>NIS</th>
                                <th>Kelas</th>
                                <th>Kategori</th>
                                <th>Pengaduan</th>
                                <th>Feedback</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $no = 1;
                                while ($row = mysqli_fetch_assoc($query)) :
                            ?>
                                <tr>
                                    <td class="text-center"><?= $no++ ?></td>
                                    <td><?= date('d-m-Y', strtotime($row['tanggal'])) ?></td>
                                    <td class="text-center"><?= htmlspecialchars($row['nis']) ?></td>
                                    <td class="text-center"><?= htmlspecialchars($row['kelas']) ?></td>
                                    <td><?= htmlspecialchars($row['ket_kategori']) ?></td>
                                    <td><?= htmlspecialchars($row['pengaduan']) ?></td>
                                    <td><?= $row['feedback'] ? htmlspecialchars($row['feedback']) : '<em>Belum ada tanggapan</em>' ;?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <script src="../assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>