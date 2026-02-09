<?php
session_start();
include "../config/config.php";

// Pastikan yang akses adalah siswa
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'siswa') {
    header("location:../index.php");
    exit;
}

$id_buku = $_GET['id'];
$id_user = $_SESSION['id']; // Ambil ID Siswa dari session login
$tgl_pinjam = date('Y-m-d');
$tgl_kembali = date('Y-m-d', strtotime('+7 days')); // Deadline 7 hari

// 1. Cek ketersediaan buku sekali lagi (keamanan)
$cek_buku = mysqli_query($conn, "SELECT status FROM buku WHERE id='$id_buku'");
$b = mysqli_fetch_assoc($cek_buku);

if ($b['status'] == 'tersedia') {
    // 2. Insert ke tabel peminjaman
    $sql_pinjam = "INSERT INTO peminjaman (id_user, id_buku, tgl_pinjam, tgl_kembali, status) 
                   VALUES ('$id_user', '$id_buku', '$tgl_pinjam', '$tgl_kembali', 'dipinjam')";

    // 3. Update status buku jadi dipinjam
    $sql_update_buku = "UPDATE buku SET status='dipinjam' WHERE id='$id_buku'";

    if (mysqli_query($conn, $sql_pinjam) && mysqli_query($conn, $sql_update_buku)) {
        header("location:../book/index.php?pesan=pinjam_berhasil");
    } else {
        echo "Gagal memproses pinjaman: " . mysqli_error($conn);
    }
} else {
    echo "<script>alert('Maaf, buku ini baru saja dipinjam orang lain!'); window.location='../buku/index.php';</script>";
}
