<?php
session_start();
include "../config/config.php";

// Proteksi Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("location:../index.php");
    exit;
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Jaga-jaga agar admin tidak hapus akunnya sendiri secara tidak sengaja
    if ($id == $_SESSION['id_user']) {
        header("location:index.php?pesan=gagal_hapus_diri");
        exit;
    }

    $query = mysqli_query($conn, "DELETE FROM users WHERE id='$id'");

    if ($query) {
        header("location:index.php?pesan=hapus_sukses");
    } else {
        echo "Gagal menghapus: " . mysqli_error($conn);
    }
} else {
    header("location:index.php");
}
