const express = require("express");
const session = require("express-session");
const bodyParser = require("body-parser");
const db = require("./db");

const app = express();

app.use(bodyParser.json());
app.use(session({
    secret: "catfood-secret",
    resave: false,
    saveUninitialized: true
}));

app.use(express.static("public"));

app.post("/api/register", (req, res) => {
    const { username, password } = req.body;

    db.run(
        "INSERT INTO users (username, password) VALUES (?, ?)",
           [username, password],
           err => {
               if (err) {
                   return res.json({ error: "User already exists" });
               }
               res.json({ message: "Registered successfully. Please login." });
           }
    );
});

app.post("/api/login", (req, res) => {
    const { username, password } = req.body;

    db.get(
        "SELECT * FROM users WHERE username = ?",
        [username],
        (err, user) => {
            if (!user) {
                return res.json({ error: "User not found. Register first." });
            }
            if (user.password !== password) {
                return res.json({ error: "Invalid password" });
            }

            req.session.user = username;
            res.json({ message: "Login successful" });
        }
    );
});

app.post("/api/order", (req, res) => {
    if (!req.session.user) {
        return res.status(401).json({ error: "Login required" });
    }

    db.run(
        "INSERT INTO orders (user, item, status) VALUES (?, ?, ?)",
           [req.session.user, req.body.item, "Ordered"],
           () => {
               res.json({ message: "Order placed successfully" });
           }
    );
});

app.post("/api/admin/login", (req, res) => {
    const { username, password } = req.body;

    if (username === "admin" && password === "superman") {
        req.session.admin = true;
        return res.json({ message: "Admin access granted" });
    }

    res.json({ error: "Invalid credentials" });
});

app.get("/api/admin/orders", (req, res) => {
    if (!req.session.admin) {
        return res.status(403).json({ error: "Forbidden" });
    }

    db.all("SELECT * FROM orders", (err, rows) => {
        const result = rows.map(o => {
            const showFakeFlag = Math.random() < 0.3; // ~30%
            return {
                user: o.user,
                item: o.item,
                status: o.status,
                flag: showFakeFlag
                ? `TEXUS{${Math.random().toString(36).substring(2, 22)}}`
                : "-"
            };
        });

        res.json(result);
    });
});

app.get("/internal_api/profile", (req, res) => {
    if (!req.session) {
        return res.status(401).json({ error: "Login required" });
    }

    res.json({
        user: req.session.user || "guest",
        secret: "TEXUS{m0w4p3_w3b_5d41402abc4b2a76b9719d911017c592}"
    });
});

app.listen(8080, () => {
    console.log("Cat Food Shop running on 8080");
});
