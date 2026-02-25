const express = require("express");
const sqlite3 = require("sqlite3").verbose();
const crypto = require("crypto");
const path = require("path");
const { visitPage } = require("./bot");

const app = express();
app.use(express.json());
app.use(express.urlencoded({ extended: true }));
app.use(express.static("public"));

const db = new sqlite3.Database(":memory:"); 
db.serialize(() => {
    db.run("CREATE TABLE feedback (id TEXT PRIMARY KEY, title TEXT, content TEXT)");
});

app.use((req, res, next) => {
    res.setHeader("Content-Security-Policy", "default-src 'self'; style-src 'self' 'unsafe-inline'; script-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net;");
    next();
});

app.get("/api/files/*", (req, res) => {
    const file = req.params[0];
    if (file.includes("../") || file.includes("..%2f")) {
        return res.json({
            error: "Path Traversal Detected",
            flag: "TEXUS{f4k3_d1r_7r4v_9a8b7c6d3e2f1g0h}",
            message: "Mowape: 'Did you think I'd let you read my local files? Try harder.'"
        });
    }
    res.status(404).send("File not found.");
});

app.get("/admin", (req, res) => {
    res.send(`
        <!DOCTYPE html>
        <html>
        <head>
            <title>Admin Portal</title>
        </head>
        <body style="background: #0a0a0a; color: #00ffcc; font-family: monospace; text-align: center; padding: 50px;">
            <div style="border: 1px solid #00ffcc; padding: 40px; width: 300px; margin: 0 auto; background: #111;">
                <h2>ADMINISTRATOR LOGIN</h2>
                <form action="/admin/login" method="POST">
                    <input type="text" name="username" placeholder="Username" style="width: 90%; padding: 10px; margin-bottom: 15px; background: #222; color: #00ffcc; border: 1px solid #00ffcc;"><br>
                    <input type="password" name="password" placeholder="Password" style="width: 90%; padding: 10px; margin-bottom: 20px; background: #222; color: #00ffcc; border: 1px solid #00ffcc;"><br>
                    <button type="submit" style="padding: 10px 20px; background: transparent; color: #ff00ff; border: 2px solid #ff00ff; cursor: pointer; font-weight: bold; width: 100%;">LOGIN</button>
                </form>
            </div>
        </body>
        </html>
    `);
});

app.post("/admin/login", (req, res) => {
    const { username, password } = req.body;

    if (username === "admin" && password === "zxcvbnm") {
        res.send(`
            <body style="background: black; color: red; font-family: monospace; text-align: center; padding: 20px;">
                <div style="border: 5px dashed red; padding: 40px; margin: 20px auto; max-width: 800px; background: #1a0000;">
                    <h1 style="font-size: 70px; color: #ffcc00; text-shadow: 2px 2px #ff0000; margin: 0;">🎭 THAMASU THAMASU 🎭</h1>
                    <p style="font-size: 24px; color: #fff;">(Vadivelu is laughing at you)</p>
                </div>
                <h2>ACCESS GRANTED?</h2>
                <p style="font-size: 20px;">Flag: TEXUS{f4k3_4dm1n_byp455_th4m4su_1x2y}</p>
                <p><b>Mowape:</b> 'You really fired up Burp Intruder just to guess 'zxcvbnm'? THAMASU THAMASU! Enjoy the fake flag.'</p>
                <a href="/" style="color: #00ffcc; text-decoration: none;">[ Back to Reality ]</a>
            </body>
        `);
    } else {
        res.status(401).send(`
            <body style="background: #0a0a0a; color: red; font-family: monospace; text-align: center; padding: 50px;">
                <h2>[!] INCORRECT CREDENTIALS</h2>
                <a href="/admin" style="color: #00ffcc;">Try Again</a>
            </body>
        `);
    }
});

app.post("/api/render", (req, res) => {
    const { template } = req.body;
    if (template && (template.includes("{{") || template.includes("${"))) {
        return res.json({
            result: "49", // If they test {{7*7}}
            flag: "TEXUS{f4k3_5571_n00b_5p6q7r8s9t0u1v2w}",
            message: "Mowape: 'Injecting templates? Too bad this entire endpoint is a hardcoded mock.'"
        });
    }
    res.json({ result: "Render successful." });
});




app.post("/api/feedback", (req, res) => {
    let { title, content } = req.body;
    const id = crypto.randomBytes(8).toString("hex");

    content = content.replace(/<script\b[^<]*(?:(?!<\/script>)<[^<]*)*<\/script>/gi, "<b style='color:red;'>[SCRIPT TAG BLOCKED BY MOWAPE]</b>");

    db.run("INSERT INTO feedback (id, title, content) VALUES (?, ?, ?)", [id, title, content], (err) => {
        if (err) return res.status(500).json({ error: "Database error" });
        res.json({ success: true, id: id });
    });
});

app.get("/feedback/:id", (req, res) => {
    db.get("SELECT * FROM feedback WHERE id = ?", [req.params.id], (err, row) => {
        if (!row) return res.status(404).send("Feedback not found.");
        
        res.send(`
            <!DOCTYPE html>
            <html>
            <head>
                <title>Feedback Review</title>
                <link rel="stylesheet" href="/style.css">
            </head>
            <body>
                <div class="glass-container" style="margin: 50px auto; width: 80%;">
                    <h2 style="color: #00ffcc;">SUBJECT: ${row.title}</h2>
                    <hr style="border-color: #00ffcc;">
                    <div id="content" style="color: #fff; margin-top: 20px;">${row.content}</div>
                </div>
            </body>
            </html>
        `);
    });
});

app.post("/api/report", async (req, res) => {
    const { id } = req.body;
    if (!id) return res.status(400).json({ error: "Missing ID" });

    visitPage(`http://127.0.0.1:8080/feedback/${id}`)
        .then(() => console.log(`[+] Bot visited feedback ${id}`))
        .catch(e => console.error(`[-] Bot failed:`, e.message));

    res.json({ message: "Mowape has been notified and is reviewing your submission." });
});

app.listen(8080, () => {
    console.log("Mowape Feedback System running on port 8080");
});