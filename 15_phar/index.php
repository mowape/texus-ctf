<?php
require_once 'engine.class.php';

$output_message = "";
$status_class = "sys-standby";
$upload_dir = __DIR__ . '/uploads/';

if (isset($_FILES['matrix_file'])) {
    $file = $_FILES['matrix_file'];
    $filename = basename($file['name']);
    $target_path = $upload_dir . $filename;
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

    if ($ext !== 'jpg' && $ext !== 'jpeg' && $ext !== 'png') {
        $output_message = "CRITICAL FAULT: INVALID MATRIX TOPOLOGY.\n[ Fake Flag: TEXUS{f4k3_sh3ll_upl04d_1a2b3c} ]";
        $status_class = "sys-error";
    } else {
        if (move_uploaded_file($file['tmp_name'], $target_path)) {
            $output_message = "MATRIX ASSIMILATED: uploads/{$filename}";
            $status_class = "sys-success";
        } else {
            $output_message = "FAULT: CORE INTEGRATION FAILED. FS_LOCKED.";
            $status_class = "sys-error";
        }
    }
}

if (isset($_POST['diagnostic_path'])) {
    $path = $_POST['diagnostic_path'];

    if (strpos($path, 'php://') !== false || strpos($path, 'file://') !== false) {
        $output_message = "WAF INTERCEPT: UNAUTHORIZED STREAM WRAPPER.\n[ Fake Flag: TEXUS{f4k3_lf1_wr4pp3r_9z8y7x} ]";
        $status_class = "sys-error";
    } else {
        if (file_exists($path)) {
            $output_message = "INTEGRITY VERIFIED: " . htmlspecialchars($path);
            $status_class = "sys-success";
        } else {
            $output_message = "FAULT: MATRIX TRAJECTORY UNKNOWN.";
            $status_class = "sys-error";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PhantomTrace // Neural Core</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500;900&family=Share+Tech+Mono&display=swap" rel="stylesheet">
</head>
<body>
    <div class="boot-sequence"></div>

    <canvas id="neural-canvas"></canvas>
    
    <div class="scanlines"></div>
    <div class="vignette"></div>
    
    <div class="hud-corners">
        <div class="corner top-left"></div>
        <div class="corner top-right"></div>
        <div class="corner bottom-left"></div>
        <div class="corner bottom-right"></div>
    </div>

    <div class="interface-layer">
        <header class="cyber-header">
            <h1 class="glitch-chromatic" data-text="PHANTOMTRACE">PHANTOMTRACE</h1>
            <div class="status-bar">
                <span class="pulse-dot"></span> AUTONOMOUS THREAT ENGINE // ACTIVE
            </div>
        </header>

        <main class="core-grid">
            <div class="cyber-panel terminal-wrapper">
                <div class="panel-decorator">SYS_LOG //</div>
                <div class="terminal-screen <?php echo $status_class; ?>">
                    <pre id="decoder-text" data-target="<?php echo $output_message ? htmlspecialchars($output_message) : "> SENTINEL AWAITING DATA INGESTION..."; ?>"></pre>
                </div>
                <div class="arch-link">
                    <a href="engine.class.php.bak" target="_blank">[ DOWNLOAD_CORE_ENGINE.BAK ]</a>
                </div>
            </div>

            <div class="action-stack">
                <div class="cyber-panel action-panel">
                    <div class="panel-decorator">PHASE 01: INGEST</div>
                    <form method="POST" enctype="multipart/form-data" class="action-form">
                        <div class="stealth-upload">
                            <input type="file" name="matrix_file" accept=".jpg,.jpeg,.png" required id="file-input">
                            <label for="file-input" id="file-label">INITIALIZE VISUAL MATRIX</label>
                        </div>
                        <button type="submit" class="blade-btn">ASSIMILATE</button>
                    </form>
                </div>

                <div class="cyber-panel action-panel alert-panel">
                    <div class="panel-decorator">PHASE 02: DETONATE</div>
                    <form method="POST" class="action-form">
                        <input type="text" name="diagnostic_path" placeholder="TARGET TRAJECTORY (e.g. uploads/img.jpg)" required class="blade-input">
                        <button type="submit" class="blade-btn btn-danger">EXECUTE DIAGNOSTIC</button>
                    </form>
                </div>
            </div>
        </main>
    </div>

    <script>
        const decoderEl = document.getElementById('decoder-text');
        const targetText = decoderEl.getAttribute('data-target');
        const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789@#$%&*<>';
        let iteration = 0;
        
        const decryptInterval = setInterval(() => {
            decoderEl.innerText = targetText.split('').map((letter, index) => {
                if(index < iteration) return letter;
                if(letter === ' ' || letter === '\n') return letter;
                return chars[Math.floor(Math.random() * chars.length)];
            }).join('');
            if(iteration >= targetText.length) clearInterval(decryptInterval);
            iteration += 1/2; 
        }, 30);

        document.getElementById('file-input').addEventListener('change', function(e) {
            document.getElementById('file-label').innerText = e.target.files[0] ? e.target.files[0].name : 'INITIALIZE VISUAL MATRIX';
        });

        const canvas = document.getElementById('neural-canvas');
        const ctx = canvas.getContext('2d');
        let width, height;
        let particles = [];
        let mouse = { x: -1000, y: -1000 }; 

        function resize() {
            width = canvas.width = window.innerWidth;
            height = canvas.height = window.innerHeight;
        }
        window.addEventListener('resize', resize);
        resize();

        window.addEventListener('mousemove', (e) => {
            mouse.x = e.clientX;
            mouse.y = e.clientY;
        });

        class Particle {
            constructor() {
                this.x = Math.random() * width;
                this.y = Math.random() * height;
                this.vx = (Math.random() - 0.5) * 1;
                this.vy = (Math.random() - 0.5) * 1;
                this.radius = Math.random() * 2 + 1;
            }
            update() {
                this.x += this.vx;
                this.y += this.vy;
                if (this.x < 0 || this.x > width) this.vx *= -1;
                if (this.y < 0 || this.y > height) this.vy *= -1;
            }
            draw() {
                ctx.beginPath();
                ctx.arc(this.x, this.y, this.radius, 0, Math.PI * 2);
                ctx.fillStyle = 'rgba(255, 0, 60, 0.8)';
                ctx.fill();
            }
        }

        for (let i = 0; i < 120; i++) particles.push(new Particle());

        function animate() {
            ctx.clearRect(0, 0, width, height);
            
            for (let i = 0; i < particles.length; i++) {
                particles[i].update();
                particles[i].draw();
                
                for (let j = i; j < particles.length; j++) {
                    const dx = particles[i].x - particles[j].x;
                    const dy = particles[i].y - particles[j].y;
                    const dist = Math.sqrt(dx * dx + dy * dy);
                    
                    if (dist < 120) {
                        ctx.beginPath();
                        ctx.strokeStyle = `rgba(255, 0, 60, ${0.2 - dist/600})`;
                        ctx.lineWidth = 1;
                        ctx.moveTo(particles[i].x, particles[i].y);
                        ctx.lineTo(particles[j].x, particles[j].y);
                        ctx.stroke();
                    }
                }

                const mdx = particles[i].x - mouse.x;
                const mdy = particles[i].y - mouse.y;
                const mDist = Math.sqrt(mdx * mdx + mdy * mdy);
                if (mDist < 150) {
                    ctx.beginPath();
                    ctx.strokeStyle = `rgba(255, 51, 102, ${0.5 - mDist/300})`;
                    ctx.lineWidth = 2;
                    ctx.moveTo(particles[i].x, particles[i].y);
                    ctx.lineTo(mouse.x, mouse.y);
                    ctx.stroke();
                }
            }
            requestAnimationFrame(animate);
        }
        animate();
    </script>
</body>
</html>