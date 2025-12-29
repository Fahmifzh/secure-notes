<?php
require_once "../config/database.php";
require_once "../config/session.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    if ($username === "" || $password === "") {
        $message = "Username dan password wajib diisi";
    } else {
        // Cek username sudah ada atau belum
        $check = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $check->execute([$username]);

        if ($check->rowCount() > 0) {
            $message = "Username sudah digunakan";
        } else {
            // Hash password
            $hash = password_hash($password, PASSWORD_DEFAULT);

            // Simpan user
            $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
            $stmt->execute([$username, $hash]);

            $message = "Registrasi berhasil, silakan login";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register - Secure Notes</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="bg">
    <div class="card">
        <h2>Register 💗</h2>

        <?php if ($message): ?>
            <p class="message"><?= htmlspecialchars($message) ?></p>
        <?php endif; ?>

        <form method="post">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Daftar</button>
        </form>

        <p class="link">
            Sudah punya akun? <a href="login.php">Login</a>
        </p>
    </div>
</body>
</html>
