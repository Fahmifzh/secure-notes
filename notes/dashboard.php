<?php
require_once "../config/session.php";

// Proteksi halaman
if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Secure Notes</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="bg">
    <div class="card">
        <h2>Halo, <?= htmlspecialchars($_SESSION["username"]) ?> 🌸</h2>

        <p>Selamat datang di Secure Notes</p>

        <div style="margin-top:15px;">
            <a href="create.php">➕ Tambah Catatan</a><br><br>
            <a href="list.php">📄 Lihat Catatan</a><br><br>
            <a href="../auth/logout.php">🚪 Logout</a>
        </div>
    </div>
</body>
</html>
