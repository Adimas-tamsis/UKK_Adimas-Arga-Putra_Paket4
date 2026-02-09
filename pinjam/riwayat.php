<?php
session_start();
include "../config/config.php";

// 1. Proteksi: Hanya siswa yang boleh akses halaman ini
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'siswa') {
    header("location:../index.php");
    exit;
}

$id_siswa = $_SESSION['id'];

// 2. Query Gabungkan tabel peminjaman dan buku
$sql = "SELECT peminjaman.*, buku.judul, buku.penulis 
        FROM peminjaman 
        JOIN buku ON peminjaman.id_buku = buku.id 
        WHERE peminjaman.id_user = '$id_siswa' 
        ORDER BY peminjaman.id_pinjam DESC";

$query = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pinjaman Saya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .status-badge {
            width: 100px;
            display: inline-block;
            text-align: center;
        }
    </style>
</head>

<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="#">E-Perpus</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="../book/index.php">Kembali ke Katalog</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="card shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0">Riwayat Peminjaman Buku Anda</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Judul Buku</th>
                                <th>Tanggal Pinjam</th>
                                <th>Batas Kembali</th>
                                <th>Status</th>
                                <th>Catatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            while ($data = mysqli_fetch_assoc($query)) :
                                // Logika cek keterlambatan
                                $tgl_sekarang = date('Y-m-d');
                                $deadline = $data['tgl_kembali'];
                                $terlambat = (strtotime($tgl_sekarang) > strtotime($deadline) && $data['status'] == 'dipinjam');
                            ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td>
                                        <strong><?= $data['judul']; ?></strong><br>
                                        <small class="text-muted"><?= $data['penulis']; ?></small>
                                    </td>
                                    <td><?= date('d M Y', strtotime($data['tgl_pinjam'])); ?></td>
                                    <td>
                                        <span class="<?= $terlambat ? 'text-danger fw-bold' : ''; ?>">
                                            <?= date('d M Y', strtotime($data['tgl_kembali'])); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($data['status'] == 'dipinjam') : ?>
                                            <span class="badge bg-warning text-dark status-badge">Dipinjam</span>
                                        <?php else : ?>
                                            <span class="badge bg-success status-badge">Kembali</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($terlambat) : ?>
                                            <span class="text-danger small">⚠️ Segera kembalikan!</span>
                                        <?php elseif ($data['status'] == 'dikembalikan') : ?>
                                            <span class="text-success small">Tepat waktu</span>
                                        <?php else : ?>
                                            <span class="text-muted small">-</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>

                            <?php if (mysqli_num_rows($query) == 0) : ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4">Kamu belum pernah meminjam buku.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>