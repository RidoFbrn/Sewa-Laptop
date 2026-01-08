<?php
include '../koneksi.php';

if (isset($_POST['tambah'])) {
  $id     = $_POST['id_sewa'];
  $penyewa= $_POST['id_penyewa'];
  $laptop = $_POST['id_laptop'];
  $tgl1   = $_POST['tanggal_pinjam'];
  $tgl2   = $_POST['tanggal_kembali'];

  $sql = "INSERT INTO data_sewa (id_sewa, id_penyewa, id_laptop, tanggal_pinjam, tanggal_kembali)
          VALUES ('$id', '$penyewa', '$laptop', '$tgl1', '$tgl2')";
  $conn->query($sql);
  header("Location: index.php");
}

if (isset($_POST['update'])) {
  $id     = $_POST['id_sewa'];
  $penyewa= $_POST['id_penyewa'];
  $laptop = $_POST['id_laptop'];
  $tgl1   = $_POST['tanggal_pinjam'];
  $tgl2   = $_POST['tanggal_kembali'];

  $sql = "UPDATE data_sewa SET 
            id_penyewa = '$penyewa',
            id_laptop = '$laptop',
            tanggal_pinjam = '$tgl1',
            tanggal_kembali = '$tgl2'
          WHERE id_sewa = '$id'";
  $conn->query($sql);
  header("Location: index.php");
}
?>
