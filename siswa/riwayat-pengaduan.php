<?php
session_start();
include "../koneksi.php";

// cek apakah siswa sudah login
if (!isset($_SESSION['siswa'])) {
    header("location: login-siswa.php");
    exit;
}

// ambil data siswa dari session
$nis   = $_SESSION['siswa']['nis'];
$nama  = $_SESSION['siswa']['nama'];
$kelas = $_SESSION['siswa']['kelas'];

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">
<link rel="stylesheet" href="../assets/fontawesome/css/all.min.css">

<title>Riwayat Pengaduan | SIPSAB</title>
</head>

<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-dark bg-success">
<div class="container-fluid">
<span class="navbar-brand">
<i class="fa-solid fa-graduation-cap"></i> SIPSAB - Siswa
</span>

<a href="../logout.php" class="btn btn-light btn-sm">
<i class="fa-solid fa-right-from-bracket"></i> Logout
</a>
</div>
</nav>

<div class="container mt-4">

<div class="card shadow">

<div class="card-header bg-warning">
<h5 class="mb-0">
<i class="fa-solid fa-clock-rotate-left"></i> Riwayat Pengaduan
</h5>
</div>

<div class="card-body">

<table class="table table-bordered table-striped">

<thead class="table-dark">
<tr>
<th>No</th>
<th>Tanggal</th>
<th>Kategori</th>
<th>Pengaduan</th>
<th>Status</th>
<th>Feedback</th>
</tr>
</thead>

<tbody>

<?php

$no = 1;

$query = mysqli_query($conn,"
SELECT 
p.*,
k.ket_kategori,
a.status,
a.feedback
FROM input_aspirasi p
JOIN kategori k ON p.id_kategori = k.id_kategori
LEFT JOIN aspirasi a ON p.id_pelaporan = a.id_pelaporan
WHERE p.nis='$nis'
ORDER BY p.tanggal DESC
");

while($data = mysqli_fetch_assoc($query)){

?>

<tr>
<td><?= $no++ ?></td>

<td><?= $data['tanggal']; ?></td>

<td><?= $data['ket_kategori']; ?></td>

<td><?= $data['ket'] ;?></td>

<td>
<?php
$status = $data['status'] ?? 'menunggu';

if($status=="proses"){
echo "<span class='badge bg-warning'>Proses</span>";
}elseif($status=="selesai"){
echo "<span class='badge bg-success'>Selesai</span>";
}else{
echo "<span class='badge bg-secondary'>Menunggu</span>";
}
?>
</td>

<td>
<?php
if(empty($data['feedback'])){
echo "-";
}else{
echo $data['feedback'];
}
?>
</td>

</tr>

<?php } ?>

</tbody>

</table>

<a href="index-siswa.php" class="btn btn-secondary">
<i class="fa-solid fa-arrow-left"></i> Kembali
</a>

</div>
</div>

</div>

</body>
</html>