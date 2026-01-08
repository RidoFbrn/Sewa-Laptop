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
            <li><a href="../penyewa/index.php">Penyewa</a></li>
            <li><a href="#">Laptop</a></li>
            <li><a href="../peminjaman/index.php">Peminjaman</a></li>
        </ul>
    </div>

    <div class="main-content">
        <header>
            <h1>Dashboard</h1>
        </header>

        <section id="laptop">
            <h2>Data Laptop</h2>
            <div class="top-menu">
                <a href="tambah.php" class="btn-tambah">+ Tambah Laptop</a>

                <div class="filter-list">
                    <?php
                    $selectedMerk = isset($_GET['merk']) ? $_GET['merk'] : '';
                    echo '<a href="index.php" class="' . ($selectedMerk == '' ? 'active' : '') . '">Semua</a>';

                    $merkList = $conn->query("SELECT DISTINCT merk FROM laptop ORDER BY merk ASC");
                    while ($m = $merkList->fetch_assoc()) {
                        $merk = $m['merk'];
                        $active = ($selectedMerk == $merk) ? 'active' : '';
                        echo '<a href="index.php?merk=' . urlencode($merk) . '" class="' . $active . '">' . htmlspecialchars($merk) . '</a>';
                    }
                    ?>
                </div>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Merk</th>
                        <th>Processor</th>
                        <th>RAM</th>
                        <th>Storage</th>
                        <th>Harga Sewa</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $filterMerk = isset($_GET['merk']) && $_GET['merk'] != '' ? $_GET['merk'] : '';
                    $query = "SELECT * FROM laptop";
                    if ($filterMerk != '') {
                        $query .= " WHERE merk = '$filterMerk'";
                    }

                    $result = $conn->query($query);
                    if ($result->num_rows > 0):
                        while ($row = $result->fetch_assoc()):
                            ?>
                            <tr>
                                <td><?= htmlspecialchars($row['id_laptop']) ?></td>
                                <td><?= htmlspecialchars($row['nama']) ?></td>
                                <td><?= htmlspecialchars($row['merk']) ?></td>
                                <td><?= htmlspecialchars($row['prosesor']) ?></td>
                                <td><?= htmlspecialchars($row['ram']) ?></td>
                                <td><?= htmlspecialchars($row['storage']) ?></td>
                                <td><?= htmlspecialchars($row['harga_sewa']) ?></td>
                                <td>
                                    <a href="edit.php?id=<?= $row['id_laptop'] ?>" class="btn-edit">Edit</a>
                                    <a href="hapus.php?id=<?= $row['id_laptop'] ?>" class="btn-hapus"
                                        onclick="return confirm('Hapus data ini?')">Hapus</a>
                                </td>
                            </tr>
                        <?php endwhile; else: ?>
                        <tr>
                            <td colspan="8" style="text-align:center;">Data tidak ditemukan.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
        </section>
    </div>
</body>

</html>