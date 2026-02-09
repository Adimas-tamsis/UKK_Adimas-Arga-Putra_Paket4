<?php

include "../config/config.php";

$username = $_POST['username'];
$email = $_POST['email'];
$password = $_POST['password'];

$password_aman = password_hash($password, PASSWORD_DEFAULT);

$query = mysqli_query($conn, "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$password_aman')");

if ($query) {
    header("location:./index.php?pesan=sukses");
    exit;
} else {
    header("location:./index.php?pesan=gagal");
    exit;
}
