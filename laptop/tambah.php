<!DOCTYPE html>
<html>

<head>
    <title>Tambah Laptop</title>
    <link rel="stylesheet" href="form.css">
</head>

<body>
    <div class="form-container">
        <h2>Tambah Laptop</h2>
        <form action="proses.php" method="post">

            <label>ID Laptop:</label>
            <input type="text" name="id_laptop" required>

            <label>Nama:</label>
            <input type="text" name="nama" required>

            <label>Merk:</label>
            <input type="text" name="merk" required>

            <label>Processor:</label>
            <input type="text" name="prosesor" required>

            <label>RAM:</label>
            <input type="text" name="ram" required>

            <label>Storage:</label>
            <input type="text" name="storage" required>

            <label>Harga Sewa:</label>
            <input type="text" name="harga_sewa" required>

            <button type="submit" name="tambah">Simpan</button>
        </form>
    </div>
</body>

</html>