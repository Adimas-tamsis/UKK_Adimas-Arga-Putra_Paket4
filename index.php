<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<style>
    body {
        background-color: #0AC4E0;
    }

    .container1 {
        /* background-color: greenyellow; */
        text-align: center;
        height: 500px;
    }

    .container {
        margin-top: 90px;
    }

    .title {
        margin-top: 30px;
    }

    .collapse {
        margin-left: 800px;
    }
</style>


<body>
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid">
            <a class="navbar-brand" href="./index.php">Perpustakaan Dewantara</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNavDropdown">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="./index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="./book/">Buku</a>
                    </li>
                    <!-- <li class="nav-item">
                        <a class="nav-link" href="#">Peminjaman</a>
                    </li> -->
                    <!-- <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Menu Lainnya
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="./login/login.php">Login</a></li>
                            <li><a class="dropdown-item" href="./register/index.php">Register</a></li>
                        </ul>
                    </li> -->
                    <?php if (!isset($_SESSION['role'])) { ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Menu Lainnya
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="./login/login.php">Login</a></li>
                                <li><a class="dropdown-item" href="./register/index.php">Register</a></li>
                            </ul>
                        </li>
                    <?php } ?>
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') { ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Menu Lainnya
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="./admin/">Dashboard</a></li>
                                <li><a class="dropdown-item" href="./logout/logout.php">Logout</a></li>
                            </ul>
                        </li>
                    <?php } ?>
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'siswa') { ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Menu Lainnya
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="./user/">Dashboard</a></li>
                                <li><a class="dropdown-item" href="./user/">Peminjaman Buku</a></li>
                                <li><a class="dropdown-item" href="./user/">Pengembalian Buku</a></li>
                                <li><a class="dropdown-item" href="./logout/logout.php">Logout</a></li>
                            </ul>
                        </li>
                    <?php } ?>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container1">
        <h2 class="title">Selamat Datang Di Website Perpustakaan Sekolah</h2>

        <h4 class="sub-title">Website Yang Menyediakan Fitur Lengkap Serta Manajemen Sistem Yang Solid!!</h4>

        <div class="container text-center">
            <div class="row">
                <div class="col">
                    <div class="card text-bg-primary mb-3" style="max-width: 18rem;">
                        <div class="card-header">Fitur</div>
                        <div class="card-body">
                            <h5 class="card-title">Fitur Menarik</h5>
                            <p class="card-text">Menyediakan Fitur - Fitur keren serta interaktif bagi pengguna agar nyaman dengan tampilan website kami.</p>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card text-bg-primary mb-3" style="max-width: 18rem;">
                        <div class="card-header">Manajemen Sistem</div>
                        <div class="card-body">
                            <h5 class="card-title">Manajemen Terstruktur</h5>
                            <p class="card-text">Sistem manajemen yang Terstruktur dan Rapi agar mudah mengelola banyak data dalam satu waktu serta efisiensi sumber daya.</p>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card text-bg-primary mb-3" style="max-width: 18rem;">
                        <div class="card-header">Operasional Database</div>
                        <div class="card-body">
                            <h5 class="card-title">Database Terpusat</h5>
                            <p class="card-text">Dengan sistem database yang terpusat memudahkan untuk mengatur dan mengelola data - data pada website kami.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>
</body>

</html>