const express = require("express");
const jwt = require("jsonwebtoken");
const cookieParser = require("cookie-parser");
const path = require("path");
const crypto = require("crypto");
const app = express();
app.use(express.json());
app.use(express.urlencoded({ extended: true }));
app.use(cookieParser());
app.use(express.static("public"));


const { privateKey, publicKey } = crypto.generateKeyPairSync('rsa', {
    modulusLength: 2048,
    publicKeyEncoding: { type: 'spki', format: 'pem' },
    privateKeyEncoding: { type: 'pkcs8', format: 'pem' }
});



app.get("/api/v1/resource", (req, res) => {
    const file = req.query.file;
    if (!file) return res.send("Missing file parameter.");

    if (file.includes("../") || file.includes("..%2f") || file === "/etc/passwd") {
        return res.send(`
            <body style="background:black; color:#0f0; font-family:monospace;">
                root:x:0:0:root:/root:/bin/bash<br>
                mowape:x:1000:1000:TEXUS{f4k3_d1r_7r4v_m0w4p3_l4ugh5}:/home/mowape:/bin/bash<br><br>
                <span style="color:red"><b>[SYSTEM ALERT]</b> Mowape: "Directory traversal? Really? Did you just run DirBuster and pray? I laid this trap specifically for you. Have a fake flag, script kiddie."</span>
            </body>
        `);
    }
    
    if (file === "manual.txt") {
        return res.send("MOWAPE SYSTEM MANUAL: Do not attempt to bypass cryptographic signatures. Mathematical laws govern this domain.");
    }
    res.status(404).send("File not found.");
});

app.post("/api/v1/auth/legacy", (req, res) => {
    const { username } = req.body;
    if (username && (username.includes("'") || username.includes("OR") || username.includes("="))) {
        return res.json({
            error: "SQL Syntax Error",
            flag: "TEXUS{f4k3_sql1_byp455_9a8b7c6d}",
            message: "Mowape: 'Aww, did you drop a little quote mark? SQLi is dead here. Move along.'"
        });
    }
    res.json({ error: "Invalid legacy credentials." });
});


const baitPaths = ['/backup', '/secret', '/manager', '/config'];

baitPaths.forEach(targetPath => {
    app.get(targetPath, (req, res) => {
         res.send(`
            <body style="background:#111; color:red; font-family:monospace; text-align:center; padding:50px;">
                <h1>RESTRICTED ${targetPath.toUpperCase()} AREA</h1>
                <p>TEXUS{f4k3_d1r_bust3r_${targetPath.substring(1)}_99384}</p>
                <p><b>Mowape:</b> 'Ah, you found ${targetPath} using directory-list-2.3-big.txt? Very original. Did you really think I'd leave my actual files named that? Keep fuzzing, script kiddie.'</p>
            </body>
         `);
    });
});



app.get("/.well-known/jwks.json", (req, res) => {
    res.type("text/plain");
    res.send(publicKey);
});

app.get("/api/auth/guest", (req, res) => {
    const token = jwt.sign({ user: "guest", role: "student" }, privateKey, { algorithm: "RS256" });
    res.cookie("session", token, { httpOnly: false }); // httpOnly false so they can easily pull it in console
    res.json({ message: "Guest session initialized.", token: token });
});

app.post("/api/admin/vault", (req, res) => {
    const token = req.cookies.session;
    if (!token) return res.status(401).json({ error: "No cryptographic token provided." });

    try {
        const unverifiedToken = jwt.decode(token, { complete: true });
        if (!unverifiedToken || !unverifiedToken.header) {
            return res.status(400).json({ error: "Malformed token format." });
        }

        let decoded;
        
        if (unverifiedToken.header.alg === 'HS256') {
            decoded = jwt.verify(token, publicKey, { algorithms: ['HS256'] });
        } else {
            decoded = jwt.verify(token, publicKey, { algorithms: ['RS256'] });
        }
        
        if (decoded.user === "mowape" && decoded.role === "admin") {
            return res.json({ 
                success: true, 
                flag: "TEXUS{jW7_c0nfU510n_m0w4p3_8f9c2b1a}",
                data: "Mowape's Secret Key Vault Accessed. Wait... you used my public key to forge a symmetric signature?! Impressive."
            });
        }
        res.status(403).json({ error: `Access Denied. Role '${decoded.role}' is insufficient.` });
    } catch (err) {
        res.status(400).json({ error: "Cryptographic signature validation failed." });
    }
});

app.listen(8080, () => {
    console.log("Mowape Identity Matrix running on port 8080");
});
