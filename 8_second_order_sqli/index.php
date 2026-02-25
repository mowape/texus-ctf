<?php
require 'db.php';

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $action = $_POST['action'] ?? '';

    if (preg_match("/' OR 1=1/i", $username) || preg_match("/' OR '1'='1/i", $username)) {
        die("<div style='background:#0a0a0a; color:#ff003c; padding:50px; font-family:monospace;'>Mowape: 'Still trying First-Order SQLi in 2026? How embarrassing. Fake Flag: TEXUS{f4k3_f1rst_0rd3r_sqli_2b3c4d}'</div>");
    }

    if ($action === 'register') {
        try {
            $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (:username, :password)");
            $stmt->execute(['username' => $username, 'password' => password_hash($password, PASSWORD_DEFAULT)]);
            $msg = "Syndicate ID created. You may now log in.";
        } catch (PDOException $e) {
            $msg = "Username already exists in the Syndicate.";
        }
    } elseif ($action === 'login') {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username");
        $stmt->execute(['username' => $username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header("Location: dashboard.php");
            exit;
        } else {
            $msg = "Invalid credentials. The Syndicate rejects you.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>The Syndicate // Vanguard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="terminal">
        <h1>SYNDICATE_VANGUARD</h1>
        <p class="subtitle">"My front door is impenetrable. Prove you understand data flow." — Mowape</p>
        
        <?php if ($msg) echo "<p class='msg'>[!] $msg</p>"; ?>

        <form method="POST">
            <input type="text" name="username" placeholder="Alias" required>
            <input type="password" name="password" placeholder="Passphrase" required>
            <div class="btn-group">
                <button type="submit" name="action" value="login" class="btn">INITIALIZE LOGIN</button>
                <button type="submit" name="action" value="register" class="btn btn-outline">REGISTER ID</button>
            </div>
        </form>
    </div>
</body>
</html>