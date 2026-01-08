<?php
include '../koneksi.php';

// Proses Tambah Data Laptop
if (isset($_POST['tambah'])) {
    $id_laptop = $_POST['id_laptop'];
    $nama = $_POST['nama'];
    $merk = $_POST['merk'];
    $prosesor = $_POST['prosesor'];
    $ram = $_POST['ram'];
    $storage = $_POST['storage'];
    $harga_sewa = $_POST['harga_sewa'];

    $sql = "INSERT INTO laptop (id_laptop, nama, merk, prosesor, ram, storage, harga_sewa)
            VALUES ('$id_laptop', '$nama', '$merk', '$prosesor', '$ram', '$storage', '$harga_sewa')";
    $conn->query($sql);
    header("Location: index.php");
}

// Proses Update Data Laptop
if (isset($_POST['update'])) {
    $id_laptop = $_POST['id'];
    $nama = $_POST['nama'];
    $merk = $_POST['merk'];
    $prosesor = $_POST['prosesor'];
    $ram = $_POST['ram'];
    $storage = $_POST['storage'];
    $harga_sewa = $_POST['harga_sewa'];

    $sql = "UPDATE laptop SET 
              nama='$nama',
              merk='$merk',
              prosesor='$prosesor',
              ram='$ram',
              storage='$storage',
              harga_sewa='$harga_sewa'
            WHERE id_laptop=$id_laptop";
    $conn->query($sql);
    header("Location: index.php");
}
?>