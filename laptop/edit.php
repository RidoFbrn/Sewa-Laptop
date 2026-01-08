<?php
include '../koneksi.php';
$id = $_GET['id'];
$data = $conn->query("SELECT * FROM laptop WHERE id_laptop=$id")->fetch_assoc();
?>

<!DOCTYPE html>
<html>

<head>
    <title>Edit Laptop</title>
    <link rel="stylesheet" href="form.css">
</head>

<body>
    <div class="form-container">
        <h2>Edit Laptop</h2>
        <form action="proses.php" method="post">
            <input type="hidden" name="id" value="<?= $data['id_laptop'] ?>">

            <label>Nama:</label>
            <input type="text" name="nama" value="<?= $data['nama'] ?>" required>

            <label>Merk:</label>
            <input type="text" name="merk" value="<?= $data['merk'] ?>" required>

            <label>Processor:</label>
            <input type="text" name="prosesor" value="<?= $data['prosesor'] ?>" required>

            <label>RAM:</label>
            <input type="text" name="ram" value="<?= $data['ram'] ?>" required>

            <label>Storage:</label>
            <input type="text" name="storage" value="<?= $data['storage'] ?>" required>

            <label>Harga Sewa:</label>
            <input type="text" name="harga_sewa" value="<?= $data['harga_sewa'] ?>" required>

            <button type="submit" name="update">Update</button>
        </form>
    </div>
</body>

</html>