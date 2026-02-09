<?php

session_start();

include "../config/config.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("location:../index.php");
    exit;
}

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $judul = $_POST['judul'];
    $penerbit = $_POST['penerbit'];
    $penulis = $_POST['penulis'];

    $sql = "UPDATE buku SET judul='$judul', penerbit='$penerbit', penulis='$penulis' WHERE id='$id'";

    $query = mysqli_query($conn, $sql);

    if ($query) {
        header("location:index.php?pesan=update");
        exit;
    } else {
        header("location:./edit.php?pesan=gagal");
        exit;
    }
}
