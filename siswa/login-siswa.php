<?php
session_start();
include "../koneksi.php";
if (isset($_SESSION['siswa'])) {
    header("Location: index.siswa.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/fontawesome/css/all.min.css">
    <title>Login Siswa | SIPSAB</title>
</head>

<body class="bg-light d-flex justify-content-center align-items-center vh-100">

    <div class="col-md-4">
        <div class="card shadow">
            <div class="card-header bg-success text-white text-center">
                <h5 class="mb-0">
                    <i class="fa-solid fa-user"></i> Login Siswa
                </h5>
            </div>

            <div class="card-body">
                <form method="POST" action="../proses/login-siswa.php">
                    
                    <div class="mb-3">
                        <label class="form-label">Nis</label>
                        <input type="text" name="nis" class="form-control" required>
                    </div>


                    <div class="d-grid">
                        <button type="submit" name="login" class="btn btn-success">
                            <i class="fa-solid fa-arrow-right-to-bracket"></i> Login
                        </button>
                    </div>

                </form>
            </div>
        </div>

        <div class="text-center mt-3">
            <a href="../index.php" class="text-decoration-none" >
                <i class="fa-solid fa-arrow-left"></i> Kembali ke halaman utama
            </a>
        </div>
    </div>

<script src="../assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>