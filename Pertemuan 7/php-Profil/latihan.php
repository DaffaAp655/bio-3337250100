<?php
// Variabel
$nama   = "Budi Santoso";
$nim    = "3411221001";
$ipk    = 3.85;
$aktif  = true;
$skill  = ["HTML", "CSS", "JavaScript", "PHP"];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan PHP Dasar</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <nav class="navbar">
        <a href="profil.php">Profil</a>
        <a href="mahasiswa.php">Mahasiswa</a>
        <a href="daftar.php">Daftar</a>
        <a href="latihan.php" class="active">Latihan</a>
    </nav>

    <h1>Latihan PHP Dasar</h1>

    <section>
        <h2>Data Variabel</h2>
        <?php
        echo "<p><strong>Nama:</strong> {$nama}</p>";
        echo "<p><strong>NIM:</strong> {$nim}</p>";
        echo "<p><strong>IPK:</strong> {$ipk}</p>";
        ?>
    </section>

    <section>
        <h2>Kondisional (if/elseif/else)</h2>
        <?php if ($ipk >= 3.75): ?>
            <p><strong>Status: Cumlaude 🌟</strong></p>
        <?php elseif ($ipk >= 3.0): ?>
            <p>Status: Sangat Memuaskan</p>
        <?php else: ?>
            <p>Status: Memuaskan</p>
        <?php endif; ?>
    </section>

    <section>
        <h2>Foreach (Daftar Skill)</h2>
        <ul>
            <?php foreach ($skill as $item): ?>
                <li><?= $item ?></li>
            <?php endforeach; ?>
        </ul>
    </section>

</body>
</html>
