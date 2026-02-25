<?php
require_once 'core.class.php';

$message = "";
$status_class = "status-green";

if (isset($_COOKIE['audit_session'])) {
    $session_data = base64_decode($_COOKIE['audit_session']);
    
    $user = @unserialize($session_data);
    
    if ($user && $user instanceof UserProfile) {
        if ($user->isAdmin) {
            $message = "[ WAF INTERCEPT ] Privilege escalation detected via boolean manipulation. Did you really think it would be that easy?\n\nFake Flag: TEXUS{f4k3_b00l34n_byp4ss_1a2b3c}";
            $status_class = "status-red";
        } else {
            $message = "Authentication successful. Welcome, standard operative: " . htmlspecialchars($user->username);
        }
    } elseif ($user && $user instanceof LogWriter) {
        $message = "[ SYSTEM ANOMALY ] Unexpected object type injected into session state. Logging incident.";
        $status_class = "status-yellow";
    } else {
        $message = "[ ERROR ] Session corrupted. Please clear your cookies.";
        $status_class = "status-red";
    }
} else {
    $default_user = new UserProfile("Guest");
    setcookie('audit_session', base64_encode(serialize($default_user)), time() + 3600);
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Mowape OS // Forensic Audit</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="forensic-container">
        <header class="top-bar">
            <div class="brand">
                <span class="square"></span>
                <h1>FORENSIC_AUDIT_TERMINAL</h1>
            </div>
            <div class="user-info">
                <span>SESSION_ID: <?php echo substr(md5(session_id()), 0, 8); ?></span>
            </div>
        </header>

        <main class="dashboard">
            <div class="panel info-panel">
                <h2>SYSTEM EVENT LOG</h2>
                <div class="terminal-box <?php echo $status_class; ?>">
                    <pre><?php echo $message; ?></pre>
                </div>
            </div>

            <div class="panel tools-panel">
                <h2>ARCHITECTURAL RESOURCES</h2>
                <p class="muted">Review the core class structures to understand the session handling mechanics.</p>
                <a href="core.class.php.bak" class="btn-download" download>
                    [⬇] DOWNLOAD CORE.CLASS.PHP.BAK
                </a>
            </div>
        </main>
    </div>
</body>
</html>