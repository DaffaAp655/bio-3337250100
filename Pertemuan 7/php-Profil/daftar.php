<?php
$daftar = [
    ["nama" => "Budi Santoso", "nim" => "001", "ipk" => 3.85],
    ["nama" => "Ani Rahayu", "nim" => "002", "ipk" => 3.72],
    ["nama" => "Citra Dewi", "nim" => "003", "ipk" => 3.91],
    ["nama" => "Dodi Pratama", "nim" => "004", "ipk" => 2.95],
    ["nama" => "Eka Wulandari", "nim" => "005", "ipk" => 3.55],
];
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <nav class="navbar">
        <a href="profil.php">Profil</a>
        <a href="mahasiswa.php">Mahasiswa</a>
        <a href="daftar.php" class="active">Daftar</a>
        <a href="latihan.php">Latihan</a>
    </nav>

    <h1>Daftar Mahasiswa</h1>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>NIM</th>
                <th>IPK</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($daftar as $i => $mhs): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><strong><?= $mhs['nama'] ?></strong></td>
                    <td><?= $mhs['nim'] ?></td>
                    <td><?= number_format($mhs['ipk'], 2) ?></td>
                    <td>
                        <?php if ($mhs['ipk'] >= 3.75): ?>
                            <span class="status-badge status-cumlaude">Cumlaude 🌟</span>
                        <?php else: ?>
                            <span class="status-badge status-reguler">Reguler</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</body>

</html>