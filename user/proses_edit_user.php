<?php
session_start();
include "../config/config.php";

if (isset($_POST['submit'])) {
    $id = $_POST['id'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Logika: Cek apakah password diisi atau tidak
    if (!empty($password)) {
        // Jika password diisi, update Username dan Password
        $sql = "UPDATE users SET username='$username', password='$password' WHERE id='$id'";
    } else {
        // Jika password kosong, update Username saja
        $sql = "UPDATE users SET username='$username' WHERE id='$id'";
    }

    $update = mysqli_query($conn, $sql);

    if ($update) {
        header("location:kelola_user.php?pesan=update_sukses");
    } else {
        echo "Gagal mengupdate data: " . mysqli_error($conn);
    }
} else {
    header("location:index.php");
}
