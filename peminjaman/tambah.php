<?php
include '../koneksi.php';

// Ambil data penyewa & laptop
$penyewa = $conn->query("SELECT id_penyewa, nama FROM penyewa");
$laptop = $conn->query("SELECT id_laptop, nama FROM laptop");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Tambah Peminjaman</title>
  <link rel="stylesheet" href="form.css">
</head>
<body>
<div class="main-content">
  <form action="proses.php" method="POST" class="form-box">
    <h2 style="text-align: center;">Tambah Data Peminjaman</h2>
    
    <label>ID Sewa:</label>
    <input type="text" name="id_sewa" required>

    <label>Pilih Penyewa:</label>
    <select name="id_penyewa" required>
      <option value="">-- Pilih --</option>
      <?php while ($p = $penyewa->fetch_assoc()): ?>
        <option value="<?= $p['id_penyewa'] ?>"><?= $p['id_penyewa'] ?></option>
      <?php endwhile; ?>
    </select>

    <label>Pilih Laptop:</label>
    <select name="id_laptop" required>
      <option value="">-- Pilih --</option>
      <?php while ($l = $laptop->fetch_assoc()): ?>
        <option value="<?= $l['id_laptop'] ?>"><?= $l['nama'] ?></option>
      <?php endwhile; ?>
    </select>

    <label>Tanggal Pinjam:</label>
    <input type="date" name="tanggal_pinjam" required>

    <label>Tanggal Kembali:</label>
    <input type="date" name="tanggal_kembali" required>

    <button type="submit" name="tambah">Simpan</button>
  </form>
</div>
</body>
</html>
