<?php
require_once "../config/database.php";
require_once "../config/session.php";

// Proteksi login
if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit;
}

$id = $_GET["id"] ?? null;

// Hapus hanya jika milik user login
$stmt = $pdo->prepare(
    "DELETE FROM notes WHERE id = ? AND user_id = ?"
);
$stmt->execute([$id, $_SESSION["user_id"]]);

header("Location: list.php");
exit;
