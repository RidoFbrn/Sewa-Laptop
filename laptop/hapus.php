<?php
include '../koneksi.php';

$id = $_GET['id'];
$conn->query("DELETE FROM laptop WHERE id_laptop=$id");

header("Location: index.php");
