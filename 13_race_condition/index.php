<?php
$db_file = __DIR__ . '/db.json';
if (!file_exists($db_file)) {
    file_put_contents($db_file, json_encode(["balance" => 0, "promo_used" => false, "flag_purchased" => false]));
}

$message = "";
$status_class = "sys-standby";

$db = json_decode(file_get_contents($db_file), true);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'redeem') {
        $promo = $_POST['promo_code'] ?? '';

        if (preg_match("/' OR/i", $promo) || preg_match("/\" OR/i", $promo)) {
            $message = "CRITICAL FAULT: SQL SYNTAX REJECTED BY QUANTUM PARSER.\n[Fake Flag: TEXUS{f4k3_sqli_pr0m0_9z8y7x}]";
            $status_class = "sys-error";
        }
        elseif ($promo === 'APEX-WELCOME') {
            
            if ($db['promo_used'] === false) {
                
                usleep(250000); 

                $current_db = json_decode(file_get_contents($db_file), true);
                $current_db['balance'] += 500;
                $current_db['promo_used'] = true; 
                
                file_put_contents($db_file, json_encode($current_db));
                
                $db = $current_db; 
                $message = "AUTHORIZATION ACCEPTED. +500 Q-CREDITS ALLOCATED.";
                $status_class = "sys-success";
            } else {
                $message = "REJECTION: TOKEN 'APEX-WELCOME' ALREADY CONSUMED.";
                $status_class = "sys-error";
            }
        } else {
            $message = "REJECTION: INVALID OR EXPIRED TOKEN.";
            $status_class = "sys-error";
        }
    }

    if ($action === 'purchase') {
        $item = $_POST['item'] ?? '';
        $cost = (int)$_POST['cost'] ?? 0;

        if ($cost < 0) {
            $message = "CRITICAL FAULT: NEGATIVE INTEGER INJECTION DETECTED.\n[Fake Flag: TEXUS{f4k3_n3g4t1v3_m4th_1a2b3c}]";
            $status_class = "sys-error";
        }
        elseif ($item === 'blueprint' && $cost === 2500) {
            if ($db['balance'] >= 2500) {
                $db['balance'] -= 2500;
                $db['flag_purchased'] = true;
                file_put_contents($db_file, json_encode($db));
                $message = "TRANSACTION VERIFIED. DECRYPTING BLUEPRINT...";
                $status_class = "sys-success";
            } else {
                $message = "TRANSACTION DENIED: INSUFFICIENT FUNDS.";
                $status_class = "sys-error";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Aetheris // Quantum Ledger</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Share+Tech+Mono&display=swap" rel="stylesheet">
</head>
<body>
    <div class="stars"></div>
    <div class="grid-floor"></div>
    <div class="scanlines"></div>

    <div class="hud-wrapper">
        <header class="hud-top">
            <div class="hud-brand">
                <div class="spinning-core"></div>
                <h1>AETHERIS <span class="dim">// QUANTUM_LEDGER</span></h1>
            </div>
            <div class="hud-status">
                <span>NODE: 0x9A4F</span> | 
                <span class="blinking">SYNC: STABLE</span>
            </div>
        </header>

        <main class="hud-center">
            
            <div class="panel panel-left">
                <div class="panel-header">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
                    <h2>TOKEN INJECTION</h2>
                </div>
                <div class="panel-content">
                    <p class="lore-text">Enter operative authorization token to sync balance. <br><br>[ DETECTED TOKEN: <span class="highlight">APEX-WELCOME</span> ]</p>
                    <form method="POST" class="cyber-form">
                        <input type="hidden" name="action" value="redeem">
                        <div class="input-wrapper">
                            <input type="text" name="promo_code" placeholder="ENTER_TOKEN" required autocomplete="off">
                            <div class="input-glitch"></div>
                        </div>
                        <button type="submit" class="cyber-button">
                            <span>INITIALIZE SYNC</span>
                        </button>
                    </form>
                </div>
            </div>

            <div class="panel panel-main">
                <div class="hologram-ring">
                    <div class="balance-container">
                        <span class="balance-label">CURRENT ASSETS</span>
                        <div class="balance-value"><?php echo number_format($db['balance']); ?></div>
                        <span class="balance-currency">Q-CREDITS</span>
                    </div>
                </div>

                <div class="sys-output <?php echo $status_class; ?>">
                    <?php if ($message): ?>
                        <pre>> <?php echo htmlspecialchars($message); ?></pre>
                    <?php else: ?>
                        <pre>> SYSTEM STANDBY. AWAITING INPUT...</pre>
                    <?php endif; ?>
                </div>

                <?php if ($db['flag_purchased']): ?>
                    <div class="flag-decrypted">
                        <div class="alert-header">DECRYPTION SUCCESSFUL</div>
                        <div class="flag-text">TEXUS{t0ct0u_r4c3_c0nd1t10n_m4st3r_9z8y7x}</div>
                    </div>
                <?php endif; ?>
            </div>

            <div class="panel panel-right">
                <div class="panel-header">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="9" y1="21" x2="9" y2="9"/></svg>
                    <h2>ASSET REQUISITION</h2>
                </div>
                <div class="panel-content">
                    <div class="store-item">
                        <div class="item-visual"></div>
                        <div class="item-details">
                            <h3>CLASSIFIED BLUEPRINT</h3>
                            <p>Level 9 Architecture Data</p>
                            <div class="cost">2,500 QC</div>
                        </div>
                        <form method="POST" class="buy-form">
                            <input type="hidden" name="action" value="purchase">
                            <input type="hidden" name="item" value="blueprint">
                            <input type="hidden" name="cost" value="2500">
                            <button type="submit" class="cyber-button btn-small">
                                <span>ACQUIRE</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

        </main>

        <footer class="hud-bottom">
            <a href="reset.php" class="reset-btn">[ FORMAT LEDGER ]</a>
            <div class="decorative-bar"></div>
        </footer>
    </div>
</body>
</html>