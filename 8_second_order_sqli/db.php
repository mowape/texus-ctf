<?php
session_start();

$db_file = __DIR__ . '/syndicate.sqlite';
$needs_setup = !file_exists($db_file);

$pdo = new PDO('sqlite:' . $db_file);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if ($needs_setup) {
    $pdo->exec("CREATE TABLE users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        username TEXT UNIQUE,
        password TEXT,
        is_vip INTEGER DEFAULT 0,
        flag TEXT DEFAULT 'Access Denied. You are not VIP.'
    )");

    $stmt = $pdo->prepare("INSERT INTO users (username, password, is_vip, flag) VALUES (?, ?, 1, ?)");
    $stmt->execute([
        'admin', 
        bin2hex(random_bytes(16)), // Uncrackable password
        'TEXUS{s3c0nd_0rd3r_m4st3rm1nd_1a2b3c}'
    ]);
}
?>