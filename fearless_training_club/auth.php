
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isAdmin() {
    return isset($_SESSION["admin_id"]);
}

function requireAdmin() {

    if (!isAdmin()) {
        header("Location: login.php");
        exit;
    }

}

function csrfToken() {

    if (empty($_SESSION["csrf_token"])) {

        $_SESSION["csrf_token"] = bin2hex(
            random_bytes(32)
        );

    }

    return $_SESSION["csrf_token"];
}

function verifyCsrf() {

    $token = $_POST["csrf_token"] ?? "";

    if (
        !is_string($token) ||
        !hash_equals(csrfToken(), $token)
    ) {

        http_response_code(403);
        exit("Permintaan tidak valid.");

    }

}

function e($value) {

    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        "UTF-8"
    );

}

?>
