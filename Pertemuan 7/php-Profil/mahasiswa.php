<?php
// Array asosiatif: pasangan kunci => nilai
$mahasiswa = [
    "nama"  => "Budi Santoso",
    "nim"   => "3411221001",
    "prodi" => "Informatika",
    "ipk"   => 3.85,
    "skill" => ["HTML", "CSS", "JavaScript", "PHP"],
];

// Array of arrays (daftar banyak mahasiswa)
$daftar = [
    ["nama" => "Budi",  "ipk" => 3.85],
    ["nama" => "Ani",   "ipk" => 3.72],
    ["nama" => "Citra", "ipk" => 3.91],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Array Asosiatif & Multidimensi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <nav class="navbar">
        <a href="profil.php">Profil</a>
        <a href="mahasiswa.php" class="active">Mahasiswa</a>
        <a href="daftar.php">Daftar</a>
        <a href="latihan.php">Latihan</a>
    </nav>

    <h1>Array Asosiatif & Multidimensi</h1>

    <section>
        <h2>Data Mahasiswa (Array Asosiatif)</h2>
        <p><strong>Nama:</strong> <?= $mahasiswa["nama"] ?></p>
        <p><strong>NIM:</strong> <?= $mahasiswa["nim"] ?></p>
        <p><strong>Prodi:</strong> <?= $mahasiswa["prodi"] ?></p>
        <p><strong>IPK:</strong> <?= $mahasiswa["ipk"] ?></p>
    </section>

    <section>
        <h2>Daftar Mahasiswa (Array Multidimensi)</h2>
        <?php foreach ($daftar as $mhs): ?>
            <p><?= $mhs['nama'] ?> — IPK: <?= $mhs['ipk'] ?></p>
        <?php endforeach; ?>
    </section>

</body>
</html>
