<?php
require_once "../config/database.php";
require_once "../config/session.php";

// Proteksi login
if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit;
}

// Ambil catatan milik user login
$stmt = $pdo->prepare(
    "SELECT * FROM notes WHERE user_id = ? ORDER BY created_at DESC"
);
$stmt->execute([$_SESSION["user_id"]]);
$notes = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Catatan Saya</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .note {
            background: #f7f7ff;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 10px;
            text-align: left;
        }
        .note h4 {
            margin: 0;
            color: #7a6cff;
        }
        .note p {
            margin: 5px 0 0;
        }
    </style>
</head>
<body class="bg">
    <div class="card">
        <h2>Catatan Saya 💗</h2>

        <?php if (count($notes) === 0): ?>
            <p>Belum ada catatan</p>
        <?php endif; ?>

        <?php foreach ($notes as $note): ?>
    <div class="note">
        <h4><?= htmlspecialchars($note["title"]) ?></h4>
        <p><?= nl2br(htmlspecialchars($note["content"])) ?></p>

        <div style="margin-top:10px;">
            <a href="edit.php?id=<?= $note["id"] ?>">✏ Edit</a> |
            <a href="delete.php?id=<?= $note["id"] ?>"
               onclick="return confirm('Yakin mau hapus catatan ini?')">
               🗑 Hapus
            </a>
        </div>
    </div>
<?php endforeach; ?>


        <p class="link">
            <a href="create.php">➕ Tambah</a> |
            <a href="dashboard.php">🏠 Dashboard</a>
        </p>
    </div>
</body>
</html>
