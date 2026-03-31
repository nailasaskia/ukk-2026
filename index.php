<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/fontawesome/css/all.min.css">
    <title>SIPSAB</title>
    <style>
        body {
            background-color: #ffffff;
        }
        .hero{
            min-height: 100vh;
            display: flex;
            align-items:center;
        }
        .icon-box{
            font-size:50px;
            color: #14abf6;

        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="#">
     <i class="fa-solid fa-school text-white"></i> SIPSAB
    </a>
  </div>
</nav>
<section class="hero">
    <div class="container">
        <div class="row align-items-center">
        <div class="col-md-6 mb-4">
            <h1 class="fw-bold">Sistem Pengaduan Sarana sekolah</h1>
            <p class="text-muted mt-3">
                Sistem ini memungkinkan pengaduan terhadap sarana dan prasarana sekolah secara digital.
            </p>
            <div>
                <a href="siswa/login-siswa.php" class="btn btn-success btn-lg me-2">
                    <i class="fa-solid fa-graduation-cap"></i> Login Siswa</a>
                 <a href="admin/login.php" class="btn btn-outline-dark btn-lg">
                    <i class="fa-solid fa-user"></i> Login Admin</a>
            </div>
        </div>
    
        <div class="col-md-6 text-center">
            <div class="icon-box mb-3">
                <i class="fa-solid fa-comments"></i>
            </div>
            <h5 class="fw-semibold">
                Pengaduan | Umpan balik | Progres 
            </h5>
                <p class="text-muted">
                    Setiap laporan akan di proses dan di tindak lanjuti oleh pihak sekolah.
                    <br>
                    <b>Aplikasi ini dibuat untuk UKK RPL Tahun 2026</b>
                    <b>dibuat oleh: Naila Saskia</b>
                </p>
        </div>
    </div>
</div>
</section>

    <footer class="bg-light py-3 text-center">
        <small class="text-muted">
            &copy; <?php echo date ('Y'); ?>
            SIPSAB - UKK RPL
        </small>
    </footer>
<script scr="../assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>