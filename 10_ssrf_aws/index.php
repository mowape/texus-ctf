<?php
$response_output = '';
$status_class = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['url'])) {
    $url = $_POST['url'];
    $parsed_url = parse_url($url);

    if (isset($parsed_url['scheme']) && strtolower($parsed_url['scheme']) === 'file') {
        $response_output = "[WAF INTERCEPT] LFI Attempt Detected.\nMowape: 'This is a Cloud SSRF challenge, not a 2010 LFI. HTTP/HTTPS only.\nFake Flag: TEXUS{f4k3_f1l3_wr4pp3r_9z8y7x}'";
        $status_class = 'error';
    } 
    elseif (strpos($url, '169.254.169.254') !== false || strpos($url, 'localhost') !== false || strpos($url, '127.0.0.1') !== false) {
        $response_output = "[WAF INTERCEPT] Restricted IP String Detected.\nMowape: 'My WAF caught that instantly. Try harder.\nFake Flag: TEXUS{f4k3_ssr1_bl4ckl1st_5m6n7o}'";
        $status_class = 'error';
    } 
    else {
        $host = $parsed_url['host'] ?? '';
        $path = $parsed_url['path'] ?? '';

        if ($host === '2852039166' || strtolower($host) === '0xa9fea9fe') {
            
            if (strpos($path, 'security-credentials/ec2-default-role') !== false) {
                $response_output = json_encode([
                    "Code" => "Success",
                    "LastUpdated" => date("Y-m-d\TH:i:s\Z"),
                    "Type" => "AWS-HMAC",
                    "AccessKeyId" => "AKIAIOSFODNN7EXAMPLE",
                    "SecretAccessKey" => "TEXUS{ssr1_m3t4d4t4_byp4ss_3x4mpl3}",
                    "Token" => "IQoJb3JpZ2luX2VjEJj...",
                    "Expiration" => date("Y-m-d\TH:i:s\Z", strtotime('+6 hours'))
                ], JSON_PRETTY_PRINT);
                $status_class = 'success';
            } 
            elseif (strpos($path, 'security-credentials') !== false) {
                $response_output = "ec2-default-role";
                $status_class = 'success';
            } 
            else {
                $response_output = "1.0/\n2007-01-19/\n2007-03-01/\n... \nlatest/meta-data/\nlatest/meta-data/iam/security-credentials/";
                $status_class = 'success';
            }
        } else {
            $response_output = "HTTP/1.1 200 OK\nServer: Mowape-Cloud-Router\n\n[ Simulating fetch for {$host}... ]\n[ Target responded in 42ms ]";
            $status_class = 'neutral';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Mowape Cloud // Observability</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="dashboard">
        <aside class="sidebar">
            <div class="brand">
                <span class="logo">M_</span>
                <h2>MOWAPE_CLOUD</h2>
            </div>
            <nav>
                <a href="#" class="active">⛁ Webhook Diagnostics</a>
                <a href="#">⑆ Network Topology</a>
                <a href="#">⚡ IAM Roles</a>
                <a href="#">⚙️ WAF Rules</a>
            </nav>
            <div class="system-status">
                <p>SERVER: <span class="online">ONLINE</span></p>
                <p>WAF: <span class="online">ACTIVE</span></p>
                <p>REGION: ap-south-1</p>
            </div>
        </aside>

        <main class="main-content">
            <header class="top-bar">
                <h1>Observability Deck // Diagnostic Node Alpha</h1>
                <div class="metrics">
                    <div class="metric">CPU: <span>12%</span></div>
                    <div class="metric">RAM: <span>4.2GB</span></div>
                    <div class="metric">NET: <span>1.2Gbps</span></div>
                </div>
            </header>

            <div class="grid-layout">
                <div class="panel control-panel">
                    <h3>[ EXECUTE DIAGNOSTIC ]</h3>
                    <p class="warning">Notice: Outbound requests to AWS Metadata (169.254.169.254) are strictly blocked by the Edge WAF.</p>
                    <form method="POST">
                        <div class="input-group">
                            <span class="prefix">GET</span>
                            <input type="text" name="url" placeholder="http://target-node.internal/api/ping" required>
                        </div>
                        <button type="submit" class="btn-execute">INITIALIZE SEQUENCE</button>
                    </form>
                </div>

                <div class="panel log-panel">
                    <h3>[ LIVE WAF LOGS ]</h3>
                    <ul class="log-list">
                        <li><span class="time"><?php echo date('H:i:s', strtotime('-2 mins')); ?></span> <span class="alert">BLOCK</span> IP 192.168.1.45 (Rule: SQLi)</li>
                        <li><span class="time"><?php echo date('H:i:s', strtotime('-12 mins')); ?></span> <span class="alert">BLOCK</span> IP 10.0.0.5 (Rule: Metadata_IP)</li>
                        <li><span class="time"><?php echo date('H:i:s', strtotime('-45 mins')); ?></span> <span class="pass">ALLOW</span> IP 172.16.0.2 (Rule: HealthCheck)</li>
                    </ul>
                </div>

                <div class="panel terminal-panel <?php echo $status_class; ?>">
                    <div class="terminal-header">
                        <span>Terminal Output</span>
                        <span class="blink">_</span>
                    </div>
                    <pre class="terminal-body"><?php echo $response_output ? htmlspecialchars($response_output) : "Awaiting target URL..."; ?></pre>
                </div>
            </div>
        </main>
    </div>
</body>
</html>