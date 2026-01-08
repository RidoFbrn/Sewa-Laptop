<!DOCTYPE html>
<html>

<head>
    <title>Tambah Penyewa</title>
    <link rel="stylesheet" href="form.css">
</head>

<body>
    <div class="form-container">
        <h2>Tambah Penyewa</h2>
        <form action="proses.php" method="post">

            <label>ID Penyewa:</label>
            <input type="text" name="id_penyewa" required>

            <label>Nama:</label>
            <input type="text" name="nama" required>

            <label>Email:</label>
            <input type="email" name="email" required>

            <label>Telepon:</label>
            <input type="text" name="telepon" required>

            <label>Alamat:</label>
            <textarea name="alamat" required></textarea>

            <button type="submit" name="tambah">Simpan</button>
        </form>
    </div>
</body>

</html>