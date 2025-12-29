<?php
require_once "../config/database.php";
require_once "../config/session.php";

// Proteksi login
if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit;
}

// Ambil ID dari URL
$id = $_GET["id"] ?? null;

// Ambil catatan MILIK user login
$stmt = $pdo->prepare(
    "SELECT * FROM notes WHERE id = ? AND user_id = ?"
);
$stmt->execute([$id, $_SESSION["user_id"]]);
$note = $stmt->fetch();

if (!$note) {
    die("Catatan tidak ditemukan");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = trim($_POST["title"]);
    $content = trim($_POST["content"]);

    $update = $pdo->prepare(
        "UPDATE notes SET title = ?, content = ? WHERE id = ? AND user_id = ?"
    );
    $update->execute([
        $title,
        $content,
        $id,
        $_SESSION["user_id"]
    ]);

    header("Location: list.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Catatan</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="bg">
    <div class="card">
        <h2>Edit Catatan ✏</h2>

        <form method="post">
            <input type="text" name="title"
                   value="<?= htmlspecialchars($note["title"]) ?>" required>
            <textarea name="content" rows="5" required><?= htmlspecialchars($note["content"]) ?></textarea>
            <button type="submit">Update</button>
        </form>

        <p class="link">
            <a href="list.php">⬅ Kembali</a>
        </p>
    </div>
</body>
</html>
