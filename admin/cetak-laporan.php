<?php
    session_start();

     include '../koneksi.php';

    if (!isset($_SESSION['admin'])) {
        header("Location: login.php");
        exit();
    }


?>

 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/fontawesome/css/all.min.css">
    <title> Cetak Laporan</title>
    
</head>
<body class="bg-light" onload="window.print()">
    <h2>LAPORAN PENGADUAN SARANA SEKOLAH</h2>
    <P>Sistem informasi pengaduan sarana </P>
    <table class="table table-bordered table-striped">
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
        $query = mysqli_query($conn, "
        SELECT 
        ia.tanggal,
        s.nis,
        s.kelas,
        k.ket_kategori,
        ia.ket,
        a.feedback
        FROM input_aspirasi ia
        JOIN siswa s ON ia.nis
        JOIN kategori k ON ia.id_kategori = k.id_kategori
        LEFT JOIN aspirasi a ON ia.id_kategori = a.id_pelaporan
        ORDER BY ia.tanggal DESC
        ");

        if(mysqli_num_rows($query) > 0) {
            while($row = mysqli_fetch_assoc($query)) {
        ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= date('Y-m-d', strtotime($row['tanggal']));?></td>
            <td><?= htmlspecialchars($row['nis']); ?></td>
            <td><?= htmlspecialchars($row['kelas']); ?></td>
            <td><?= htmlspecialchars($row['ket_kategori']); ?></td>
            <td style="text-align: left"><?= htmlspecialchars($row['ket']); ?></td>
            <td style="text-align: left"><?= ($row['feedback']) ? htmlspecialchars($row['feedback']) : '-' ?></td>
        </tr>
        <?php
         }
        } else {
            echo "<tr><td colspan='7' class='text-center'>data laporan belum tersedia.</td></tr>";
        }
        ?>
    </tbody>
    </table>
    <script src="../assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>