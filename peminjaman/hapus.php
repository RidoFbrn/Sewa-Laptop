<?php
include '../koneksi.php';

$id = $_GET['id'];
$conn->query("DELETE FROM data_sewa WHERE id_sewa = '$id'");
header("Location: index.php");
?>
