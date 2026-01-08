<?php
include '../koneksi.php';

if (isset($_POST['tambah'])) {
    $id_penyewa = $_POST['id_penyewa'];
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $telepon = $_POST['telepon'];
    $alamat = $_POST['alamat'];

    $sql = "INSERT INTO penyewa (id_penyewa, nama, email, no_hp, alamat)
          VALUES ('$id_penyewa','$nama', '$email', '$telepon', '$alamat')";
    $conn->query($sql);
    header("Location: index.php");
}

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $telepon = $_POST['telepon'];
    $alamat = $_POST['alamat'];

    $sql = "UPDATE penyewa SET 
            nama='$nama', 
            email='$email', 
            no_hp='$telepon', 
            alamat='$alamat'
          WHERE id_penyewa=$id";
    $conn->query($sql);
    header("Location: index.php");
}
