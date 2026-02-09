<?php
include "../config/config.php";
$users = mysqli_query($conn, "SELECT * FROM users WHERE role='siswa'");
$buku = mysqli_query($conn, "SELECT * FROM buku");
?>

<!DOCTYPE html>
<html>

<head>
    <title>Input Pinjaman</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container mt-5">
        <div class="card mx-auto" style="max-width: 500px;">
            <div class="card-header bg-primary text-white text-center">Form Peminjaman Baru</div>
            <div class="card-body">
                <form action="proses_pinjam.php" method="POST">
                    <div class="mb-3">
                        <label>Pilih Siswa</label>
                        <select name="id_user" class="form-select" required>
                            <option value="">-- Pilih Siswa --</option>
                            <?php while ($u = mysqli_fetch_assoc($users)) : ?>
                                <option value="<?= $u['id'] ?>"><?= $u['username'] ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Pilih Buku</label>
                        <select name="id_buku" class="form-select" required>
                            <option value="">-- Pilih Buku --</option>
                            <?php while ($b = mysqli_fetch_assoc($buku)) : ?>
                                <option value="<?= $b['id'] ?>"><?= $b['judul'] ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Durasi Pinjam (Hari)</label>
                        <input type="number" name="durasi" class="form-control" value="7">
                    </div>
                    <button type="submit" name="submit" class="btn btn-primary w-100">Proses Pinjam</button>
                </form>
            </div>
        </div>
    </div>
</body>

</html>