<?php

session_start();

include "../config/config.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("location:../index.php");
    exit;
}

$judul = '';
$penerbit = '';
$penulis = '';

if (isset($_POST['submit'])) {
    $judul = $_POST['judul'];
    $penerbit = $_POST['penerbit'];
    $penulis = $_POST['penulis'];

    
$query = "INSERT INTO buku (judul, penerbit, penulis) VALUES ('$judul', '$penerbit', '$penulis')";
$simpan = mysqli_query($conn, $query);

if ($simpan) {
    header("location:index.php?pesan=sukses");
} else {
    header("location:index.php?pesan=gagal");
}
    
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<style>
    .card {
        background-color: red;
        padding: 20px;
        margin-left: 50%;
        margin-top: 50px;
        transform: translateX(-50%);
    }

    .card-header {
        text-align: center;
        font-size: 20px;
    }

    p {
        margin-top: 10px;
    }
</style>

<body>
    <div class="card text-bg-light mb-3" style="max-width: 18rem;">
        <div class="card-header">Form Tambah Buku</div>
        <?php if (isset($_GET['pesan']) && $_GET['pesan'] == 'sukses') { ?>
            <div class="alert alert-info" role="alert">
                Berhasil Menambahkan Data Buku Baru!
            </div>
        <?php } ?>
        <form method="POST">
            <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">Judul</label>
                <input type="text" name="judul" class="form-control" required>
                <!-- <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div> -->
            </div>
            <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">Penerbit</label>
                <input type="text" name="penerbit" class="form-control" id="exampleInputEmail1" required>
                <!-- <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div> -->
            </div>
            <div class="mb-3">
                <label for="exampleInputPassword1" class="form-label">Penulis</label>
                <input type="text" name="penulis" class="form-control" required>
            </div>
            <button type="submit" name="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>
</body>

</html>