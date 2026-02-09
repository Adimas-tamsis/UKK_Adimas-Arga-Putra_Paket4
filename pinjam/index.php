<?php
session_start();
include "../config/config.php";

// Ambil data dengan JOIN agar muncul Nama Siswa dan Judul Buku, bukan ID-nya saja
$sql = "SELECT peminjaman.*, users.username, buku.judul 
        FROM peminjaman 
        JOIN users ON peminjaman.id_user = users.id 
        JOIN buku ON peminjaman.id_buku = buku.id 
        ORDER BY id_pinjam DESC";
$query = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Daftar Peminjaman</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container mt-5">
        <div class="d-flex justify-content-between mb-3">
            <h3>Data Peminjaman Buku</h3>
            <a href="tambah_pinjam.php" class="btn btn-primary">+ Tambah Transaksi</a>
        </div>

        <div class="card shadow-sm">
            <table class="table table-striped mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama Siswa</th>
                        <th>Judul Buku</th>
                        <th>Tgl Pinjam</th>
                        <th>Deadline</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1;
                    while ($d = mysqli_fetch_assoc($query)) : ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= $d['username']; ?></td>
                            <td><?= $d['judul']; ?></td>
                            <td><?= $d['tgl_pinjam']; ?></td>
                            <td><?= $d['tgl_kembali']; ?></td>
                            <td>
                                <span class="badge <?= $d['status'] == 'dipinjam' ? 'bg-warning' : 'bg-success' ?>">
                                    <?= $d['status']; ?>
                                </span>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>