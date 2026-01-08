<?php
include '../koneksi.php';

$id = $_GET['id'];
$data = $conn->query("SELECT * FROM data_sewa WHERE id_sewa='$id'")->fetch_assoc();
$penyewa = $conn->query("SELECT id_penyewa, nama FROM penyewa");
$laptop = $conn->query("SELECT id_laptop, nama FROM laptop");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Edit Peminjaman</title>
  <link rel="stylesheet" href="form.css">
</head>
<body>
<div class="main-content">
  <form action="proses.php" method="POST" class="form-box">
    <h2 style="text-align: center;">Edit Data Peminjaman</h2>
    <input type="hidden" name="id_sewa" value="<?= $data['id_sewa'] ?>">

    <label>Pilih Penyewa:</label>
    <select name="id_penyewa">
      <?php while ($p = $penyewa->fetch_assoc()): ?>
        <option value="<?= $p['id_penyewa'] ?>" <?= $p['id_penyewa'] == $data['id_penyewa'] ? 'selected' : '' ?>>
          <?= $p['id_penyewa'] ?>
        </option>
      <?php endwhile; ?>
    </select>

    <label>Pilih Laptop:</label>
    <select name="id_laptop">
      <?php while ($l = $laptop->fetch_assoc()): ?>
        <option value="<?= $l['id_laptop'] ?>" <?= $l['id_laptop'] == $data['id_laptop'] ? 'selected' : '' ?>>
          <?= $l['nama'] ?>
        </option>
      <?php endwhile; ?>
    </select>

    <label>Tanggal Pinjam:</label>
    <input type="date" name="tanggal_pinjam" value="<?= $data['tanggal_pinjam'] ?>">

    <label>Tanggal Kembali:</label>
    <input type="date" name="tanggal_kembali" value="<?= $data['tanggal_kembali'] ?>">

    <button type="submit" name="update">Simpan Perubahan</button>
  </form>
</div>
</body>
</html>
