<?php

session_start();

include "../config/config.php";

$username = $_POST['username'];
$password = $_POST['password'];

$query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");

if (mysqli_num_rows($query) === 1) {
    $data = mysqli_fetch_assoc($query);

    if (password_verify($password, $data['password'])) {
        $_SESSION['id'] = $data['id'];
        $_SESSION['username'] = $data['username'];
        $_SESSION['role'] = $data['role'];

        if ($data['role'] == 'admin') {
            header("location:../admin/");
            exit;
        } elseif ($data['role'] == 'siswa') {
            header("location:../user/");
            exit;
        }
    } else {
        header("location:./login.php?pesan=gagal");
        exit;
    }
} else {
    header("location:./login.php?pesan=gagal");
    exit;
}
