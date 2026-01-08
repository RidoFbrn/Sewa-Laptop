<?php include '../koneksi.php' ?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Sewa Laptop</title>
    <link rel="stylesheet" href="../css/dashboard.css">
    <link rel="stylesheet" href="table.css">
</head>

<body>
    <div class="sidebar">
        <h2>Sewa Laptop</h2>
        <ul>
            <li><a href="#">Penyewa</a></li>
            <li><a href="../laptop/index.php">Laptop</a></li>
            <li><a href="../peminjaman/index.php">Peminjaman</a></li>
        </ul>
    </div>

    <div class="main-content">
        <header>
            <h1>Dashboard</h1>
        </header>

        <section id="penyewa">
            <h2>Data Penyewa</h2>
            <a href="tambah.php" class="btn-tambah">+ Tambah Penyewa</a>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Penyewa</th>
                        <th>Email</th>
                        <th>Telepon</th>
                        <th>Alamat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT * FROM penyewa";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0):
                        while ($row = $result->fetch_assoc()):
                            ?>
                            <tr>
                                <td><?= $row['id_penyewa'] ?></td>
                                <td><?= htmlspecialchars($row['nama']) ?></td>
                                <td><?= htmlspecialchars($row['email']) ?></td>
                                <td><?= htmlspecialchars($row['no_hp']) ?></td>
                                <td><?= htmlspecialchars($row['alamat']) ?></td>
                                <td>
                                    <a href="edit.php?id=<?= $row['id_penyewa'] ?>" class="btn-edit">Edit</a>
                                    <a href="hapus.php?id=<?= $row['id_penyewa'] ?>" class="btn-hapus" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                                </td>
                            </tr>
                            <?php
                        endwhile;
                    else:
                        ?>
                        <tr>
                            <td colspan="6">Belum ada data penyewa.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </section>

    </div>
</body>

</html>