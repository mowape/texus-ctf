<?php
$flag = "TEXUS{lf1_t0_rc3_l0g_p01s0n_7x8y9z}";
@file_put_contents(__DIR__ . '/flag.txt', $flag);

$log_file = __DIR__ . '/mowape_access.log';
$user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
$request_uri = $_SERVER['REQUEST_URI'] ?? '/';
$log_entry = "[" . date('Y-m-d H:i:s') . "] SYS_QUERY -> URI: {$request_uri} | IDENT: {$user_agent}\n";
@file_put_contents($log_file, $log_entry, FILE_APPEND);

$page = $_GET['page'] ?? 'home.php';
$output = "";

if (strpos($page, '/etc/passwd') !== false) {
    $output = "<div class='glitch-error' data-text='CRITICAL FAULT'>CRITICAL FAULT</div>
               <p class='mowape-msg'>Mowape: 'Trying to read /etc/passwd? Do you think I host my elite architecture on a default Linux install? Fake Flag: TEXUS{f4k3_3tc_p4sswd_9x8y7z}'</p>";
}
elseif (strpos($page, 'php://filter') !== false) {
    $output = "<div class='glitch-error' data-text='ACCESS DENIED'>ACCESS DENIED</div>
               <p class='mowape-msg'>Mowape: 'Base64 encoding my source code with PHP wrappers? Nice try, but I patched that. Fake Flag: TEXUS{f4k3_php_wr4pp3r_5m6n7o}'</p>";
} else {
    $filtered_page = str_replace('../', '', $page);
    $target_file = __DIR__ . "/pages/" . $filtered_page;

    if (file_exists($target_file) && !is_dir($target_file)) {
        ob_start();
        include($target_file);
        $output = ob_get_clean();
    } else {
        $output = "<div class='glitch-error' data-text='SECTOR NOT FOUND'>SECTOR NOT FOUND</div>
                   <p class='sys-msg'>ERR 404: Node '{$filtered_page}' does not exist in the Neural Archive.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Mowape // Neural Archive</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;600;700&family=Share+Tech+Mono&display=swap" rel="stylesheet">
</head>
<body>
    <div class="scanlines"></div>
    <div class="ui-wrapper">
        <aside class="glass-panel sidebar">
            <div class="brand">
                <div class="logo-pulse"></div>
                <h2>MOWAPE_OS</h2>
                <span class="version">v9.9.4 // APEX</span>
            </div>
            <nav class="cyber-nav">
                <a href="?page=home.php" class="nav-item">
                    <span class="nav-hex">[0x01]</span> NODE_HOME
                </a>
                <a href="?page=about.php" class="nav-item">
                    <span class="nav-hex">[0x02]</span> CORE_ARCHITECT
                </a>
            </nav>
            <div class="system-status">
                <p>LFI FILTER: <span class="status-green">ONLINE</span></p>
                <p>ANALYTICS: <span class="status-green">LOGGING</span></p>
            </div>
        </aside>

        <main class="glass-panel display-core">
            <div class="display-header">
                <div class="header-data">
                    <span class="label">CURRENT SECTOR:</span> 
                    <span class="value"><?php echo htmlspecialchars($page); ?></span>
                </div>
                <div class="header-data">
                    <span class="label">ENCRYPTION:</span> 
                    <span class="value">QUANTUM-AES</span>
                </div>
            </div>
            
            <div class="data-stream">
                <?php echo $output; ?>
            </div>
        </main>
    </div>
</body>
</html>