<?php
session_start();
include "../config/config.php";

// Proteksi: Cek apakah sudah login
if (!isset($_SESSION['role'])) {
    header("location:../login/login.php");
    exit;
}

// Ambil data semua buku
$query = mysqli_query($conn, "SELECT * FROM buku ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Buku - Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .card-img-top {
            height: 250px;
            object-fit: contain;
            background-color: #f8f9fa;
            padding: 20px;
        }

        .card {
            transition: transform 0.2s;
            border: none;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .navbar-nav {
            margin-left: auto;
        }
    </style>
</head>

<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">E-Perpus</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link" href="../index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link active" href="index.php">Buku</a></li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            Menu <?= ucfirst($_SESSION['role']); ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <?php if ($_SESSION['role'] == 'admin') { ?>
                                <li><a class="dropdown-item" href="../user/index.php">Kelola Anggota</a></li>
                                <li><a class="dropdown-item" href="../pinjam/index.php">Data Transaksi</a></li>
                            <?php } else { ?>
                                <li><a class="dropdown-item" href="../pinjam/riwayat.php">Pinjaman Saya</a></li>
                            <?php } ?>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item text-danger" href="../logout/logout.php">Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Katalog Buku</h2>
            <?php if ($_SESSION['role'] == 'admin') { ?>
                <a href="create.php" class="btn btn-primary">+ Tambah Buku Baru</a>
            <?php } ?>
        </div>

        <?php if (isset($_GET['pesan'])) : ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php
                if ($_GET['pesan'] == 'sukses') echo "Buku berhasil ditambahkan!";
                if ($_GET['pesan'] == 'hapus') echo "Buku berhasil dihapus!";
                if ($_GET['pesan'] == 'pinjam_berhasil') echo "Permintaan pinjam berhasil diproses!";
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="row">
            <?php while ($data = mysqli_fetch_assoc($query)) : ?>
                <div class="col-md-4 col-lg-3 mb-4">
                    <div class="card h-100">
                        <img src="https://cdn-icons-png.freepik.com/512/8832/8832880.png" class="card-img-top" alt="Cover">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?= $data['judul'] ?></h5>
                            <p class="card-text mb-1 text-muted">By: <?= $data['penulis'] ?></p>
                            <p class="small text-secondary mb-3"><?= $data['penerbit'] ?></p>

                            <div class="mt-auto">
                                <div class="mb-3">
                                    <?php if ($data['status'] == 'tersedia') : ?>
                                        <span class="badge bg-success">Tersedia</span>
                                    <?php else : ?>
                                        <span class="badge bg-danger">Dipinjam</span>
                                    <?php endif; ?>
                                </div>

                                <?php if ($_SESSION['role'] == 'siswa') : ?>
                                    <?php if ($data['status'] == 'tersedia') : ?>
                                        <a href="../pinjam/proses_pinjam_siswa.php?id=<?= $data['id'] ?>"
                                            class="btn btn-primary w-100"
                                            onclick="return confirm('Pinjam buku ini selama 7 hari?')">Pinjam Buku</a>
                                    <?php else : ?>
                                        <button class="btn btn-secondary w-100" disabled>Tidak Tersedia</button>
                                    <?php endif; ?>
                                <?php endif; ?>

                                <?php if ($_SESSION['role'] == 'admin') : ?>
                                    <div class="d-flex gap-2">
                                        <a href="edit.php?id=<?= $data['id'] ?>" class="btn btn-warning flex-fill">Edit</a>
                                        <a href="delete.php?id=<?= $data['id'] ?>"
                                            class="btn btn-danger flex-fill"
                                            onclick="return confirm('Hapus buku ini?')">Hapus</a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>