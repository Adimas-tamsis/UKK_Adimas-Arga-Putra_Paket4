<?php
include "../config/config.php";

if (isset($_POST['submit'])) {
    $id_user = $_POST['id_user'];
    $id_buku = $_POST['id_buku'];
    $durasi  = $_POST['durasi'];

    $tgl_pinjam = date('Y-m-d');
    // Logika menambah tanggal otomatis berdasarkan durasi
    $tgl_kembali = date('Y-m-d', strtotime("+$durasi days"));

    $sql = "INSERT INTO peminjaman (id_user, id_buku, tgl_pinjam, tgl_kembali, status) 
            VALUES ('$id_user', '$id_buku', '$tgl_pinjam', '$tgl_kembali', 'dipinjam')";

    $sql_update_buku = "UPDATE buku SET status='dipinjam' WHERE id='$id_buku'";

    mysqli_query($conn, $sql_update_buku);

    if (mysqli_query($conn, $sql)) {
        header("location:index.php?pesan=berhasil");
    } else {
        echo "Gagal: " . mysqli_error($conn);
    }
}
