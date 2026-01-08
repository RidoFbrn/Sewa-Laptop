<?php
include '../koneksi.php';
$id = $_GET['id'];
$data = $conn->query("SELECT * FROM penyewa WHERE id_penyewa=$id")->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
  <title>Edit Penyewa</title>
  <link rel="stylesheet" href="form.css">
</head>
<body>
  <div class="form-container">
    <h2>Edit Penyewa</h2>
    <form action="proses.php" method="post">
      <input type="hidden" name="id" value="<?= $data['id_penyewa'] ?>">

      <label>Nama:</label>
      <input type="text" name="nama" value="<?= $data['nama'] ?>" required>

      <label>Email:</label>
      <input type="email" name="email" value="<?= $data['email'] ?>" required>

      <label>Telepon:</label>
      <input type="text" name="telepon" value="<?= $data['no_hp'] ?>" required>

      <label>Alamat:</label>
      <textarea name="alamat" required><?= $data['alamat'] ?></textarea>

      <button type="submit" name="update">Update</button>
    </form>
  </div>
</body>
</html>
