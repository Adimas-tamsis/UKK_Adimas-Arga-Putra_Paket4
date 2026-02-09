<?php

session_start();

include "../config/config.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("location:../index.php");
    exit;
}

$id = $_GET['id'];

$query = mysqli_query($conn, "DELETE FROM buku WHERE id='$id'");

if ($query) {
    header("location:./index.php?pesan=hapus");
    exit;
}