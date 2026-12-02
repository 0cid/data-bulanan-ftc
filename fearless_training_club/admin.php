
<?php

require "config.php";
require "auth.php";

requireAdmin();

$message = "";
$editData = null;


// ========================================
// PESAN NOTIFIKASI
// ========================================

if (isset($_SESSION["flash_message"])) {

    $message = $_SESSION["flash_message"];

    unset($_SESSION["flash_message"]);

}


// ========================================
// PROSES FORMULIR
// ========================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    verifyCsrf();

    $action = $_POST["action"] ?? "";


    // ====================================
    // TAMBAH DAN EDIT ANGGOTA
    // ====================================

    if ($action === "save") {

        $id = (int)($_POST["id"] ?? 0);

        $nama = trim($_POST["nama"] ?? "");

        $berat_badan = trim($_POST["berat_badan"] ?? "");

        $km5 = trim($_POST["km5"] ?? "");
        $km10 = trim($_POST["km10"] ?? "");
        $waktu12 = trim($_POST["waktu12"] ?? "");

        $shuttle = trim($_POST["shuttle_run"] ?? "");

        $push = trim($_POST["push_up"] ?? "");
        $sit = trim($_POST["sit_up"] ?? "");
        $pull = trim($_POST["pull_up"] ?? "");

        $renang = trim($_POST["renang"] ?? "");

        $nilai_akhir = trim($_POST["nilai_akhir"] ?? "");

        // Mengubah koma menjadi titik untuk penyimpanan
        $nilai_akhir_db = str_replace(",", ".", $nilai_akhir);


        // ====================================
        // VALIDASI DATA
        // ====================================

        if ($nama === "") {

            $message = "Nama anggota wajib diisi.";

        } elseif (
            $berat_badan !== "" &&
            !preg_match(
                '/^\d+(?:[.,]\d+)?\s*kg$/i',
                $berat_badan
            )
        ) {

            $message = "Format berat badan harus seperti 50 kg atau 52,5 kg.";

        } elseif (
            $nilai_akhir !== "" &&
            (
                !preg_match(
                    '/^\d+(?:[.,]\d{1,2})?$/',
                    $nilai_akhir
                ) ||
                (float)$nilai_akhir_db < 0 ||
                (float)$nilai_akhir_db > 999.99
            )
        ) {

            $message = "Nilai akhir tidak valid. Contoh: 89,24.";

        } elseif (
            !preg_match('/^\d*$/', $push) ||
            !preg_match('/^\d*$/', $sit) ||
            !preg_match('/^\d*$/', $pull)
        ) {

            $message = "Push Up, Sit Up, dan Pull Up harus berupa angka.";

        } else {

            // Mengubah data kosong menjadi NULL
            $berat_badan = $berat_badan === ""
                ? null : $berat_badan;

            $push = $push === ""
                ? null : (int)$push;

            $sit = $sit === ""
                ? null : (int)$sit;

            $pull = $pull === ""
                ? null : (int)$pull;

            $nilai_akhir_db = $nilai_akhir === ""
                ? null : $nilai_akhir_db;


            // ====================================
            // UPDATE ANGGOTA
            // ====================================

            if ($id > 0) {

                $stmt = $pdo->prepare(
                    "UPDATE anggota_ftc SET
                        nama = ?,
                        berat_badan = ?,
                        km5 = ?,
                        km10 = ?,
                        waktu12 = ?,
                        shuttle_run = ?,
                        push_up = ?,
                        sit_up = ?,
                        pull_up = ?,
                        renang = ?,
                        nilai_akhir = ?
                    WHERE id = ?"
                );

                $stmt->execute([
                    $nama,
                    $berat_badan,
                    $km5,
                    $km10,
                    $waktu12,
                    $shuttle,
                    $push,
                    $sit,
                    $pull,
                    $renang,
                    $nilai_akhir_db,
                    $id
                ]);

                $_SESSION["flash_message"] =
                    "Data anggota berhasil diperbarui.";

            }


            // ====================================
            // TAMBAH ANGGOTA
            // ====================================

            else {

                $stmt = $pdo->prepare(
                    "INSERT INTO anggota_ftc
                    (
                        nama,
                        berat_badan,
                        km5,
                        km10,
                        waktu12,
                        shuttle_run,
                        push_up,
                        sit_up,
                        pull_up,
                        renang,
                        nilai_akhir
                    )
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
                );

                $stmt->execute([
                    $nama,
                    $berat_badan,
                    $km5,
                    $km10,
                    $waktu12,
                    $shuttle,
                    $push,
                    $sit,
                    $pull,
                    $renang,
                    $nilai_akhir_db
                ]);

                $_SESSION["flash_message"] =
                    "Data anggota berhasil ditambahkan.";

            }

            header("Location: admin.php");
            exit;

        }


        // Menampilkan kembali isi formulir jika validasi gagal
        $editData = [
            "id" => $id,
            "nama" => $nama,
            "berat_badan" => $berat_badan,
            "km5" => $km5,
            "km10" => $km10,
            "waktu12" => $waktu12,
            "shuttle_run" => $shuttle,
            "push_up" => $push,
            "sit_up" => $sit,
            "pull_up" => $pull,
            "renang" => $renang,
            "nilai_akhir" => $nilai_akhir
        ];

    }


    // ====================================
    // HAPUS ANGGOTA
    // ====================================

    elseif ($action === "delete") {

        $id = (int)($_POST["id"] ?? 0);

        if ($id > 0) {

            $stmt = $pdo->prepare(
                "DELETE FROM anggota_ftc WHERE id = ?"
            );

            $stmt->execute([$id]);

            $_SESSION["flash_message"] =
                "Data anggota berhasil dihapus.";

        }

        header("Location: admin.php");
        exit;

    }

}


// ========================================
// MENGAMBIL DATA UNTUK DIEDIT
// ========================================

if (
    $editData === null &&
    isset($_GET["edit"])
) {

    $id = (int)$_GET["edit"];

    $stmt = $pdo->prepare(
        "SELECT * FROM anggota_ftc WHERE id = ?"
    );

    $stmt->execute([$id]);

    $editData = $stmt->fetch();

}


// ========================================
// MENGAMBIL SEMUA DATA ANGGOTA
// ========================================

$anggota = $pdo->query(
    "SELECT * FROM anggota_ftc ORDER BY nama ASC"
)->fetchAll();

?>


<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Dashboard Anggota FTC</title>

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
        <h1>DASHBOARD ADMIN FTC</h1>

        <p>
            Selamat datang,
            <?= e($_SESSION["admin_username"]) ?>
        </p>
    </div>

    <!-- LOGO KANAN DAN LOGOUT -->
    <div class="header-right">

        <div class="header-logo">
            <img src="assets/img/logo-kanan.png"
                 alt="Logo Organisasi">
        </div>

        <a href="logout.php" class="btn danger">
            Logout
        </a>

    </div>

</header>



<main class="container">


    <a href="index.php" class="btn secondary">
        Lihat Halaman Pengunjung
    </a>


    <!-- FORMULIR ANGGOTA -->

    <h2>

        <?= $editData
            ? "Edit Anggota Fearless Training Club"
            : "Tambah Anggota Fearless Training Club" ?>

    </h2>


    <?php if ($message): ?>

        <div class="error">
            <?= e($message) ?>
        </div>

    <?php endif; ?>


    <form method="POST" class="athlete-form">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= e(csrfToken()) ?>"
        >

        <input
            type="hidden"
            name="action"
            value="save"
        >

        <input
            type="hidden"
            name="id"
            value="<?= e($editData["id"] ?? "") ?>"
        >


        <label>Nama Anggota</label>

        <input
            type="text"
            name="nama"
            placeholder="Masukkan nama anggota"
            value="<?= e($editData["nama"] ?? "") ?>"
            required
        >


        <label>Berat Badan</label>

        <input
            type="text"
            name="berat_badan"
            placeholder="Contoh: 50 kg"
            value="<?= e($editData["berat_badan"] ?? "") ?>"
        >


        <label>5 Kilometer</label>

        <input
            type="text"
            name="km5"
            placeholder="Contoh: 21 menit"
            value="<?= e($editData["km5"] ?? "") ?>"
        >


        <label>10 Kilometer</label>

        <input
            type="text"
            name="km10"
            placeholder="Contoh: 40 menit"
            value="<?= e($editData["km10"] ?? "") ?>"
        >


        <label>Waktu 12 Menit</label>

        <input
            type="text"
            name="waktu12"
            placeholder="Contoh: 2800 meter"
            value="<?= e($editData["waktu12"] ?? "") ?>"
        >


        <label>Shuttle Run</label>

        <input
            type="text"
            name="shuttle_run"
            placeholder="Contoh: 16 detik"
            value="<?= e($editData["shuttle_run"] ?? "") ?>"
        >


        <label>Push Up</label>

        <input
            type="number"
            name="push_up"
            min="0"
            placeholder="Jumlah Push Up"
            value="<?= e($editData["push_up"] ?? "") ?>"
        >


        <label>Sit Up</label>

        <input
            type="number"
            name="sit_up"
            min="0"
            placeholder="Jumlah Sit Up"
            value="<?= e($editData["sit_up"] ?? "") ?>"
        >


        <label>Pull Up</label>

        <input
            type="number"
            name="pull_up"
            min="0"
            placeholder="Jumlah Pull Up"
            value="<?= e($editData["pull_up"] ?? "") ?>"
        >


        <label>Waktu Renang</label>

        <input
            type="text"
            name="renang"
            placeholder="Contoh: 23 detik"
            value="<?= e($editData["renang"] ?? "") ?>"
        >


        <label>Nilai Akhir</label>

        <input
            type="text"
            name="nilai_akhir"
            inputmode="decimal"
            placeholder="Contoh: 89,24"
            value="<?= isset($editData["nilai_akhir"])
                && $editData["nilai_akhir"] !== ""
                ? e(number_format(
                    (float)$editData["nilai_akhir"],
                    2,
                    ',',
                    ''
                ))
                : "" ?>"
        >


        <button type="submit" class="btn">

            <?= $editData
                ? "Simpan Perubahan"
                : "Tambah Anggota" ?>

        </button>


        <?php if ($editData): ?>

            <a href="admin.php" class="btn secondary">
                Batal Edit
            </a>

        <?php endif; ?>

    </form>


    <!-- TABEL DATA ANGGOTA -->

    <h2>Daftar Anggota Fearless Training Club</h2>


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
                    <th>Aksi</th>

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


                            <td>

                                <a
                                    href="admin.php?edit=<?= (int)$a["id"] ?>"
                                    class="btn small"
                                >
                                    Edit
                                </a>


                                <form
                                    method="POST"
                                    class="inline-form"
                                    onsubmit="return confirm('Yakin ingin menghapus data anggota ini?')"
                                >

                                    <input
                                        type="hidden"
                                        name="csrf_token"
                                        value="<?= e(csrfToken()) ?>"
                                    >

                                    <input
                                        type="hidden"
                                        name="action"
                                        value="delete"
                                    >

                                    <input
                                        type="hidden"
                                        name="id"
                                        value="<?= (int)$a["id"] ?>"
                                    >

                                    <button
                                        type="submit"
                                        class="btn danger small"
                                    >
                                        Hapus
                                    </button>

                                </form>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>

                        <td colspan="13">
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
