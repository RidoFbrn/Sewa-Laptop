<?php include '../koneksi.php'; ?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Sewa Laptop</title>
    <link rel="stylesheet" href="../css/dashboard.css">
    <link rel="stylesheet" href="card.css">
</head>

<body>
    <div class="sidebar">
        <h2>Sewa Laptop</h2>
        <ul>
            <li><a href="../penyewa/index.php">Penyewa</a></li>
            <li><a href="../laptop/index.php">Laptop</a></li>
            <li><a href="#">Peminjaman</a></li>
        </ul>
    </div>

    <div class="main-content">
        <header>
            <h1>Dashboard</h1>
        </header>

        <section id="peminjaman">
            <h2>Data Peminjaman</h2>
            <a href="tambah.php" class="btn-tambah">+ Tambah Peminjaman</a>
            <div class="card-container">
                <?php
                $query = "
      SELECT 
        p.id_sewa,
        p.tanggal_pinjam,
        p.tanggal_kembali,
        py.id_penyewa,
        py.nama AS nama_penyewa,
        py.email,
        py.no_hp,
        py.alamat,
        l.id_laptop,
        l.nama AS nama_laptop,
        l.merk,
        l.prosesor,
        l.ram,
        l.storage,
        l.harga_sewa,
        DATEDIFF(p.tanggal_kembali,p.tanggal_pinjam) AS total_hari,
        DATEDIFF(p.tanggal_kembali,p.tanggal_pinjam) * l.harga_sewa AS total_biaya
      FROM 
        data_sewa p
      JOIN 
        penyewa py ON p.id_penyewa = py.id_penyewa
      JOIN 
        laptop l ON p.id_laptop = l.id_laptop
      ORDER BY 
        p.tanggal_pinjam DESC
    ";

                $result = $conn->query($query);
                while ($row = $result->fetch_assoc()):
                    ?>
                    <div class="card-horizontal">
                        <div class="card-content">
                            <div class="card-section">
                                <h3>Penyewa</h3>
                                <p><strong>ID:</strong> <?= $row['id_penyewa'] ?></p>
                                <p><strong>Nama:</strong> <?= $row['nama_penyewa'] ?></p>
                                <p><strong>Email:</strong> <?= $row['email'] ?></p>
                                <p><strong>No HP:</strong> <?= $row['no_hp'] ?></p>
                                <p><strong>Alamat:</strong> <?= $row['alamat'] ?></p>
                            </div>
                            <div class="card-section">
                                <h3>Laptop</h3>
                                <p><strong>ID:</strong> <?= $row['id_laptop'] ?></p>
                                <p><strong>Nama:</strong> <?= $row['nama_laptop'] ?></p>
                                <p><strong>Merk:</strong> <?= $row['merk'] ?></p>
                                <p><strong>Processor:</strong> <?= $row['prosesor'] ?></p>
                                <p><strong>RAM:</strong> <?= $row['ram'] ?></p>
                                <p><strong>Storage:</strong> <?= $row['storage'] ?></p>
                                <p><strong>Harga Sewa:</strong> Rp<?= number_format($row['harga_sewa'], 0, ',', '.') ?></p>
                            </div>
                            <div class="card-section">
                                <h3>Peminjaman</h3>
                                <p><strong>ID Sewa:</strong> <?= $row['id_sewa'] ?></p>
                                <p><strong>Tgl Pinjam:</strong> <?= $row['tanggal_pinjam'] ?></p>
                                <p><strong>Tgl Kembali:</strong> <?= $row['tanggal_kembali'] ?></p>
                                <p><strong>Total Hari:</strong> <?= $row['total_hari'] ?></p>
                                <p><strong>Total Biaya:</strong> <?= $row['total_biaya'] ?></p>
                            </div>
                            <div class="card-actions" style="margin-top: 10px;">
                                <a href="edit.php?id=<?= $row['id_sewa'] ?>" class="btn-edit">Edit</a>
                                <a href="hapus.php?id=<?= $row['id_sewa'] ?>" class="btn-hapus"
                                    onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </section>

    </div>

</body>

</html>