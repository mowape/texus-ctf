<?php
// Generate the real flag with a random-looking name so they MUST use `ls` to find it.
$true_flag_file = __DIR__ . '/flag_8b9c0d.txt';
if (!file_exists($true_flag_file)) {
    file_put_contents($true_flag_file, "TEXUS{sst1_3v4l_m4st3r_1a2b3c}");
}

$preview_output = '';
$status_indicator = 'STANDBY';
$status_color = 'status-neutral';
$default_template = "Hello Operative,\n\nSystem status is nominal.\nActive processes: {{ 5 + 5 }}\n\nEnd of transmission.";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['template'])) {
    $template = $_POST['template'];
    $default_template = $template; 

    // 🐇 FAKE FLAG 2: The XSS Trap
    if (preg_match("/<script/i", $template) || preg_match("/onerror=/i", $template)) {
        $preview_output = "[ WAF BLOCK ] Client-side XSS detected on a server-side engine? You lack vision.\n\nFake Flag: TEXUS{f4k3_xss_r3fl3ct10n_9z8y7x}";
        $status_indicator = 'WAF INTERCEPT';
        $status_color = 'status-error';
    }
    // 🐇 FAKE FLAG 3: The Basic Command Injection Trap
    elseif (preg_match("/;\s*ls|\|\|\s*cat/i", $template)) {
        $preview_output = "[ WAF BLOCK ] Bash operators in a text template? Learn how parsers work.\n\nFake Flag: TEXUS{f4k3_b4sh_1nj3ct10n_5m6n7o}";
        $status_indicator = 'WAF INTERCEPT';
        $status_color = 'status-error';
    }
    else {
        // 🔥 THE VULNERABILITY: The Custom M-Core Compiler
        $preview_output = preg_replace_callback('/\{\{(.*?)\}\}/s', function($matches) use (&$status_indicator, &$status_color) {
            $code = trim($matches[1]);

            // 🐇 FAKE FLAG 4: Script Kiddie RCE Trap
            if (preg_match('/system\s*\(|exec\s*\(|passthru\s*\(/i', $code)) {
                $status_indicator = 'COMPILER ERROR';
                $status_color = 'status-error';
                return "[ COMPILER ERROR ] Basic RCE functions are blacklisted. Evolve.\n\nFake Flag: TEXUS{f4k3_b4s1c_rc3_bl4ckl1st_8p9o0n}";
            }

            // The Execution: eval()
            try {
                ob_start();
                $result = @eval("return " . $code . ";");
                $output = ob_get_clean();
                
                $status_indicator = 'SUCCESS';
                $status_color = 'status-success';

                if ($result !== false && $result !== null) {
                    return htmlspecialchars((string)$result);
                }
                return htmlspecialchars((string)$output);
            } catch (Throwable $e) {
                $status_indicator = 'SYNTAX FAULT';
                $status_color = 'status-error';
                return "[ COMPILER ERROR ] Invalid syntax in tag.";
            }
        }, $template);
        
        $preview_output = nl2br($preview_output);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>M-Core // Dynamic Compiler</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="mesh-bg"></div>
    <div class="container">
        <header class="glass-header">
            <div class="brand">
                <div class="logo-orb"></div>
                <h1>M-CORE<span class="light"> // COMPILER V2.4</span></h1>
            </div>
            <div class="header-meta">
                <span>ENGINE: NATIVE_EVAL</span>
                <span class="dot"></span>
                <span>LATENCY: 12ms</span>
            </div>
        </header>

        <main class="workspace">
            <div class="panel glass-panel">
                <div class="panel-header">
                    <h2>TEMPLATE SOURCE</h2>
                    <span class="badge">Syntax: {{ exp }}</span>
                </div>
                <form method="POST" class="editor-form">
                    <textarea name="template" spellcheck="false"><?php echo htmlspecialchars($default_template); ?></textarea>
                    <div class="form-footer">
                        <button type="submit" class="btn-compile">
                            <span class="btn-text">COMPILE TO AST</span>
                            <div class="btn-glow"></div>
                        </button>
                    </div>
                </form>
            </div>

            <div class="panel glass-panel">
                <div class="panel-header">
                    <h2>LIVE PREVIEW</h2>
                    <span class="badge <?php echo $status_color; ?>"><?php echo $status_indicator; ?></span>
                </div>
                <div class="preview-box <?php echo $status_color === 'status-error' ? 'text-error' : ''; ?>">
                    <?php echo $preview_output ? $preview_output : "<span class='muted'>Awaiting template compilation...</span>"; ?>
                </div>
            </div>
        </main>
    </div>
</body>
</html>