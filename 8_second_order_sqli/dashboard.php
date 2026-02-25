<?php
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$msg = '';
$vip_data = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_alias'])) {
        $new_alias = $_POST['new_alias'] ?? '';

        if (preg_match("/<script>/i", $new_alias) || preg_match("/onerror=/i", $new_alias)) {
            die("<div style='background:#0a0a0a; color:#ff003c; padding:50px; font-family:monospace;'>Mowape: 'XSS? In a database architecture challenge? Focus, architect. Fake Flag: TEXUS{f4k3_xss_p1v0t_9z8y7x}'</div>");
        }

        try {
            $stmt = $pdo->prepare("UPDATE users SET username = :username WHERE id = :id");
            $stmt->execute(['username' => $new_alias, 'id' => $_SESSION['user_id']]);
            $_SESSION['username'] = $new_alias;
            $msg = "Alias updated successfully.";
        } catch (PDOException $e) {
            $msg = "Alias update failed. Might be taken.";
        }
    }

    if (isset($_POST['generate_vip'])) {
        $current_user = $_SESSION['username'];

        $query = "SELECT is_vip, flag FROM users WHERE username = '$current_user'";
        
        try {
            $result = $pdo->query($query);
            $vip_data = $result->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $msg = "Database Error: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Syndicate // Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="terminal">
        <h1>OPERATIVE_DASHBOARD</h1>
        <p>Current Alias: <span class="highlight"><?php echo htmlspecialchars($_SESSION['username']); ?></span></p>
        
        <?php if ($msg) echo "<p class='msg'>[!] $msg</p>"; ?>

        <div class="panel">
            <h3>UPDATE ALIAS</h3>
            <form method="POST">
                <input type="text" name="new_alias" placeholder="New Alias" required>
                <button type="submit" name="update_alias" class="btn">COMMIT UPDATE</button>
            </form>
        </div>

        <div class="panel">
            <h3>VIP ACCESS PORTAL</h3>
            <p>Only the 'admin' has VIP clearance.</p>
            <form method="POST">
                <button type="submit" name="generate_vip" class="btn btn-red">GENERATE VIP PASS</button>
            </form>

            <?php if ($vip_data): ?>
                <div class="vip-result">
                    <p>STATUS: <?php echo $vip_data['is_vip'] ? '<span style="color:#00ff00">VIP VERIFIED</span>' : '<span style="color:#ff003c">REJECTED</span>'; ?></p>
                    <p>CLEARANCE DATA: <?php echo htmlspecialchars($vip_data['flag']); ?></p>
                </div>
            <?php endif; ?>
        </div>
        
        <br>
        <a href="index.php" style="color: #666;">[ Disconnect ]</a>
    </div>
</body>
</html>