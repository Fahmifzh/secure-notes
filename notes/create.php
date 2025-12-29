<?php
require_once "../config/database.php";
require_once "../config/session.php";

// Proteksi login
if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit;
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = trim($_POST["title"]);
    $content = trim($_POST["content"]);

    if ($title === "" || $content === "") {
        $message = "Judul dan catatan tidak boleh kosong";
    } else {
        $stmt = $pdo->prepare(
            "INSERT INTO notes (user_id, title, content) VALUES (?, ?, ?)"
        );
        $stmt->execute([
            $_SESSION["user_id"],
            $title,
            $content
        ]);

        header("Location: list.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Catatan</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="bg">
    <div class="card">
        <h2>Tambah Catatan 📝</h2>

        <?php if ($message): ?>
            <p class="message"><?= htmlspecialchars($message) ?></p>
        <?php endif; ?>

        <form method="post">
            <input type="text" name="title" placeholder="Judul catatan" required>
            <textarea name="content" placeholder="Isi catatan" rows="5" required></textarea>
            <button type="submit">Simpan</button>
        </form>

        <p class="link">
            <a href="dashboard.php">⬅ Kembali</a>
        </p>
    </div>
</body>
</html>
