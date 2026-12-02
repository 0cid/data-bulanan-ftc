
<?php

require "config.php";
require "auth.php";

$keyword = trim($_GET["cari"] ?? "");

if ($keyword !== "") {

    $stmt = $pdo->prepare(
        "SELECT * FROM anggota_ftc
         WHERE nama LIKE ?
         ORDER BY nama ASC"
    );

    $stmt->execute(["%" . $keyword . "%"]);

} else {

    $stmt = $pdo->query(
        "SELECT * FROM anggota_ftc ORDER BY nama ASC"
    );

}

$anggota = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Anggota Fearless Training Club</title>

    <link rel="stylesheet" href="assets/style.css">

</head>

<body>


<header class="header">

    <!-- LOGO KIRI -->
    <div class="header-logo">
        <img src="assets/img/logo-kiri.png"
             alt="Logo Fearless Training Club">
    </div>

    <!-- JUDUL TENGAH -->
    <div class="header-title">
        <h1>FEARLESS TRAINING CLUB</h1>
        <p>Informasi Data Anggota</p>
    </div>

    <!-- LOGO KANAN DAN LOGIN -->
    <div class="header-right">

        <div class="header-logo">
            <img src="assets/img/logo-kanan.png"
                 alt="Logo Organisasi">
        </div>

        <a href="login.php" class="btn">
            Login Admin
        </a>

    </div>

</header>


<main class="container">

    <h2>Daftar Anggota Fearless Training Club</h2>

    <form method="GET" class="search-form">

        <input
            type="text"
            name="cari"
            placeholder="Cari nama anggota..."
            value="<?= e($keyword) ?>"
        >

        <button type="submit" class="btn">
            Cari
        </button>

        <a href="index.php" class="btn secondary">
            Reset
        </a>

    </form>


    <div class="table-wrapper">

        <table>

            <thead>

                <tr>

                    <th>No</th>
                    <th>Nama Anggota</th>
                    <th>Berat Badan</th>
                    <th>5 Kilometer</th>
                    <th>10 Kilometer</th>
                    <th>Waktu 12 Menit</th>
                    <th>Shuttle Run</th>
                    <th>Push Up</th>
                    <th>Sit Up</th>
                    <th>Pull Up</th>
                    <th>Waktu Renang</th>
                    <th>Nilai Akhir</th>

                </tr>

            </thead>


            <tbody>

                <?php if (count($anggota) > 0): ?>

                    <?php foreach ($anggota as $i => $a): ?>

                        <tr>

                            <td><?= $i + 1 ?></td>

                            <td><?= e($a["nama"]) ?></td>

                            <td><?= e($a["berat_badan"] ?? "-") ?></td>

                            <td><?= e($a["km5"] ?? "-") ?></td>

                            <td><?= e($a["km10"] ?? "-") ?></td>

                            <td><?= e($a["waktu12"] ?? "-") ?></td>

                            <td><?= e($a["shuttle_run"] ?? "-") ?></td>

                            <td><?= e($a["push_up"] ?? "-") ?></td>

                            <td><?= e($a["sit_up"] ?? "-") ?></td>

                            <td><?= e($a["pull_up"] ?? "-") ?></td>

                            <td><?= e($a["renang"] ?? "-") ?></td>

                            <td>
                                <?= $a["nilai_akhir"] !== null
                                    ? number_format(
                                        (float)$a["nilai_akhir"],
                                        2,
                                        ',',
                                        ''
                                    )
                                    : "-" ?>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>

                        <td colspan="12">
                            Data anggota belum tersedia.
                        </td>

                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</main>


<footer>

    Fearless Training Club

</footer>

</body>
</html>
