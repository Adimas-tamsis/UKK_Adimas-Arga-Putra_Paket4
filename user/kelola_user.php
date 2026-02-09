<?php
session_start();
include "../config/config.php";

// Proteksi: Hanya Admin yang boleh masuk
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("location:../index.php");
    exit;
}

// Ambil data semua user yang rolenya 'siswa'
$query = mysqli_query($conn, "SELECT * FROM users WHERE role='siswa' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Anggota - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="../index.php">Dashboard Admin</a>
        </div>
    </nav>

    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>Daftar Anggota Perpustakaan</h3>
        </div>

        <?php if (isset($_GET['pesan'])) : ?>
            <?php if ($_GET['pesan'] == 'update_sukses') : ?>
                <div class="alert alert-success">Data anggota berhasil diperbarui! ✅</div>
            <?php elseif ($_GET['pesan'] == 'hapus_sukses') : ?>
                <div class="alert alert-warning">Anggota telah dihapus dari sistem. 🗑️</div>
            <?php elseif ($_GET['pesan'] == 'gagal_hapus_diri') : ?>
                <div class="alert alert-danger">Error: Kamu tidak bisa menghapus akun kamu sendiri! ❌</div>
            <?php endif; ?>
        <?php endif; ?>

        <div class="card shadow-sm">
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th class="ps-3">No</th>
                            <th>Username</th>
                            <th>Role</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        while ($row = mysqli_fetch_assoc($query)) :
                        ?>
                            <tr>
                                <td class="ps-3"><?= $no++; ?></td>
                                <td><?= $row['username']; ?></td>
                                <td><span class="badge bg-info text-dark"><?= $row['role']; ?></span></td>
                                <td class="text-center">
                                    <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>

                                    <a href="hapus_user.php?id=<?= $row['id']; ?>"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('Yakin ingin menghapus anggota ini?')">Hapus</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>

                        <?php if (mysqli_num_rows($query) == 0) : ?>
                            <tr>
                                <td colspan="4" class="text-center py-3 text-muted">Belum ada anggota yang terdaftar.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-3">
            <a href="../admin/" class="btn btn-secondary btn-sm"> Kembali ke Dashboard</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>