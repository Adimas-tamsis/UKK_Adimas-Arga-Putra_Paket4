<?php

session_start();

include "../config/config.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("location:../index.php");
    exit;
}

$id = $_GET['id'];

$query = mysqli_query($conn, "SELECT * FROM buku WHERE id='$id'");
$result = mysqli_fetch_assoc($query);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=\, initial-scale=1.0">
    <title>Document</title>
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
        <div class="card-header">Form Edit Buku</div>
        <?php if (isset($_GET['pesan']) && $_GET['pesan'] == 'sukses') { ?>
            <div class="alert alert-info" role="alert">
                Berhasil Menambahkan Data Buku Baru!
            </div>
        <?php } ?>
        <form action="./process_edit.php" method="POST">
            <div class="mb-3">
                <!-- <label for="exampleInputEmail1" class="form-label">Judul</label> -->
                <input type="hidden" name="id" class="form-control" value="<?= $result['id'] ?>" required>
                <!-- <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div> -->
            </div>
            <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">Judul</label>
                <input type="text" name="judul" class="form-control" value="<?= $result['judul'] ?>" required>
                <!-- <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div> -->
            </div>
            <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">Penerbit</label>
                <input type="text" name="penerbit" class="form-control" value="<?= $result['penerbit'] ?>" id="exampleInputEmail1" required>
                <!-- <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div> -->
            </div>
            <div class="mb-3">
                <label for="exampleInputPassword1" class="form-label">Penulis</label>
                <input type="text" name="penulis" class="form-control" value="<?= $result['penulis'] ?>" required>
            </div>
            <button type="submit" name="update" class="btn btn-primary">Submit</button>
        </form>
    </div>
</body>

</html>