<?php

session_start();

if (isset($_SESSION['role'])) {
    header("location:../index.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Login</title>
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

    .alert {
        margin-top: 30px;
        font-size: 14px;
    }
</style>

<body>
    <div class="card text-bg-light mb-3" style="max-width: 18rem;">
        <div class="card-header">Form Login</div>
        <?php if (isset($_GET['pesan']) && $_GET['pesan'] == 'gagal') { ?>
            <div class="alert alert-danger" role="alert">
                Username atau Password Salah!!
            </div>
        <?php }  ?>
        <form action="./login_process.php" method="POST">
            <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">Username</label>
                <input type="text" class="form-control" name="username" required>
                <!-- <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div> -->
            </div>
            <div class="mb-3">
                <label for="exampleInputPassword1" class="form-label">Password</label>
                <input type="password" class="form-control" id="exampleInputPassword1" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary">Login</button>
        </form>
    </div>
</body>

</html>