<?php

session_start();

include "../config/config.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("location:../index.php");
    exit;
}

$querysiswa = mysqli_query($conn, "SELECT * FROM users WHERE role='siswa'");
$jumlahsiswa = mysqli_num_rows($querysiswa);

$queryadmin = mysqli_query($conn, "SELECT * FROM users WHERE role='admin'");
$jumlahadmin = mysqli_num_rows($queryadmin);


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<style>
    .collapse {
        margin-left: 800px;
    }

    .container1 {
        background-color: green;
        width: 100%;
        height: 500px;
        margin-top: 30px;
        text-align: center;
    }

    .container {
        margin-top: 60px;
        margin-left: 190px;
    }

    .card {
        display: grid;
        margin: 20px;
    }
</style>

<body>
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid">
            <a class="navbar-brand" href="./index.php">Dashboard Admin</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNavDropdown">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="../index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../book/">Buku</a>
                    </li>
                    <!-- <li class="nav-item">
                        <a class="nav-link" href="#">Peminjaman</a>
                    </li> -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Menu Lainnya
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="../user/kelola_user.php">kelola Anggota</a></li>
                            <!-- <li><a class="dropdown-item" href="./register/index.php">Kelola Data Buku</a></li> -->
                            <li><a class="dropdown-item" href="../pinjam/">Transaksi</a></li>
                            <li><a class="dropdown-item" href="../logout/logout.php">Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container1">
        <h2>Selamat Datang <?= $_SESSION['username'] ?> Di Dashboard Admin</h2>
        <h4>Anda login Sebagai <?= $_SESSION['role'] ?></h4>

        <div class="row">
            <div class="col-md-4">
                <div class="card text-bg-primary mb-3">
                    <div class="card-header">Jumlah Siswa</div>
                    <div class="card-body">
                        <h5 class="card-title"><?= $jumlahsiswa ?> Orang</h5>
                        <p class="card-text">Total siswa terdaftar.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card text-bg-success mb-3">
                    <div class="card-header">Total Admin</div>
                    <div class="card-body">
                        <h5 class="card-title"><?= $jumlahadmin ?> Orang</h5>
                        <p class="card-text">Total pengelola sistem.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card text-bg-warning mb-3">
                    <div class="card-header">Peminjaman</div>
                    <div class="card-body">
                        <h5 class="card-title">Transaksi</h5>
                        <p class="card-text">Total buku yang sedang dipinjam.</p>
                    </div>
                </div>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>
</body>

</html>