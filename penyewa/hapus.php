<?php
include '../koneksi.php';

$id = $_GET['id'];
$conn->query("DELETE FROM penyewa WHERE id_penyewa=$id");

header("Location: index.php");
