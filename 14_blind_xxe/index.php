<?php
$output_message = "";
$status_class = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $xml_data = trim($_POST['xml_payload'] ?? '');

    if (empty($xml_data)) {
        $output_message = "FAULT: EMPTY PAYLOAD DETECTED. PROVIDE VALID XML.";
        $status_class = "error-text";
    }
    elseif (strpos($xml_data, '{') === 0) {
        $output_message = "FAULT: INVALID PROTOCOL. EXPECTED XML, RECEIVED JSON.\n[ Fake Flag: TEXUS{f4k3_js0n_1nj3ct10n_5m6n7o} ]";
        $status_class = "error-text";
    }
    elseif (strpos($xml_data, '/etc/passwd') !== false || strpos($xml_data, 'C:/Windows') !== false) {
        $output_message = "FAULT: OS-LEVEL FILE REQUEST DETECTED.\n[ Fake Flag: TEXUS{f4k3_r3fl3ct3d_xx3_1a2b3c} ]";
        $status_class = "error-text";
    }
    elseif (preg_match('/(&\w+;){5,}/', $xml_data) || strpos(strtolower($xml_data), 'lol') !== false) {
        $output_message = "FAULT: ENTITY EXPANSION LOOP DETECTED. DO NOT DOS THE MAINFRAME.\n[ Fake Flag: TEXUS{f4k3_xx3_d0s_9z8y7x} ]";
        $status_class = "error-text";
    }
    else {
        libxml_use_internal_errors(true);
        $dom = new DOMDocument();
        
        $parsed = $dom->loadXML($xml_data, LIBXML_NOENT | LIBXML_DTDLOAD);

        if (!$parsed) {
            $output_message = "FAULT: MALFORMED XML STRUCTURE. VALIDATION FAILED.";
            $status_class = "error-text";
        } else {
            $output_message = "SUCCESS: XML MANIFEST PARSED AND VALIDATED BY MAINFRAME.";
            $status_class = "success-text";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>B2B Supply Chain Gateway</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="brutalist-grid">
        <header class="masthead">
            <h1>SUPPLY CHAIN <span>GATEWAY</span></h1>
            <div class="meta-data">
                <span>PROTOCOL: XML</span>
                <span>STATE: ENFORCED</span>
            </div>
        </header>

        <main class="content-area">
            <div class="input-section">
                <div class="section-title">
                    <h2>// MANIFEST INJECTION</h2>
                </div>
                <form method="POST">
                    <textarea name="xml_payload" placeholder="<manifest>
    <vendor>CORP_ID_99</vendor>
    <shipment>CONTAINER_01</shipment>
</manifest>" required></textarea>
                    <button type="submit">VALIDATE PAYLOAD</button>
                </form>
            </div>

            <div class="output-section">
                <div class="section-title">
                    <h2>// SYSTEM RESPONSE</h2>
                </div>
                <div class="response-box <?php echo $status_class; ?>">
                    <?php if ($output_message): ?>
                        <p><?php echo nl2br(htmlspecialchars($output_message)); ?></p>
                    <?php else: ?>
                        <p class="idle-text">AWAITING XML MANIFEST...</p>
                    <?php endif; ?>
                </div>
                
                <div class="info-block">
                    <h3>ARCHITECTURE DIRECTIVE</h3>
                    <p>This terminal processes Level-1 supply manifests. The parser strictly evaluates XML validity. Output data is routed internally; no data reflection is authorized for external vendor terminals.</p>
                </div>
            </div>
        </main>
    </div>
</body>
</html>