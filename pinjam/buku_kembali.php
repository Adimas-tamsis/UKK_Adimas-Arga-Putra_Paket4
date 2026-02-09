<?php
session_start();
include "../config/config.php";

// 1. Proteksi: Pastikan hanya admin yang bisa memproses
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("location:../../index.php");
    exit;
}

// 2. Cek apakah ada ID transaksi yang dikirim lewat URL
if (isset($_GET['id'])) {
    $id_pinjam = $_GET['id'];

    // 3. Ambil id_buku dari transaksi ini terlebih dahulu
    // Kita butuh ini untuk mengupdate status buku yang bersangkutan
    $cari_buku = mysqli_query($conn, "SELECT id_buku FROM peminjaman WHERE id_pinjam = '$id_pinjam'");
    $data      = mysqli_fetch_assoc($cari_buku);

    if ($data) {
        $id_buku = $data['id_buku'];

        // 4. Update status di tabel peminjaman menjadi 'dikembalikan'
        $update_peminjaman = mysqli_query($conn, "UPDATE peminjaman SET status = 'dikembalikan' WHERE id_pinjam = '$id_pinjam'");

        // 5. Update status di tabel buku menjadi 'tersedia'
        $update_buku = mysqli_query($conn, "UPDATE buku SET status = 'tersedia' WHERE id = '$id_buku'");

        if ($update_peminjaman && $update_buku) {
            // Berhasil: Alihkan kembali ke halaman transaksi
            header("location:index.php?pesan=kembali_sukses");
            exit;
        } else {
            // Gagal eksekusi query
            echo "Gagal memproses data: " . mysqli_error($conn);
        }
    } else {
        // ID Transaksi tidak ditemukan di database
        header("location:index.php?pesan=not_found");
        exit;
    }
} else {
    // Tidak ada ID yang dikirim
    header("location:index.php");
    exit;
}
