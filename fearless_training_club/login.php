
<?php

require "config.php";
require "auth.php";

if (isAdmin()) {

    header("Location: admin.php");
    exit;

}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    verifyCsrf();

    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    $stmt = $pdo->prepare(
        "SELECT * FROM admins WHERE username = ?"
    );

    $stmt->execute([$username]);

    $admin = $stmt->fetch();

    if (
        $admin &&
        password_verify(
            $password,
            $admin["password_hash"]
        )
    ) {

        session_regenerate_id(true);

        $_SESSION["admin_id"] = $admin["id"];
        $_SESSION["admin_username"] = $admin["username"];

        header("Location: admin.php");
        exit;

    } else {

        $error = "Username atau password salah.";

    }

}

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Login Admin FTC</title>

    <link rel="stylesheet" href="assets/style.css">

</head>

<body>

<div class="login-container">

    <h2>Login Admin</h2>

    <p>Fearless Training Club</p>

    <?php if ($error): ?>

        <div class="error">
            <?= e($error) ?>
        </div>

    <?php endif; ?>

    <form method="POST">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= e(csrfToken()) ?>"
        >

        <label>Username</label>

        <input
            type="text"
            name="username"
            placeholder="Masukkan username"
            required
        >

        <label>Password</label>

        <input
            type="password"
            name="password"
            placeholder="Masukkan password"
            required
        >

        <button type="submit" class="btn full">
            Login
        </button>

    </form>

    <a href="index.php">Kembali ke halaman utama</a>

</div>

</body>
</html>
