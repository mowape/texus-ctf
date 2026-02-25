const express = require("express");
const cookieParser = require("cookie-parser");
const crypto = require("crypto");

const app = express();
app.use(express.json());
app.use(express.urlencoded({ extended: true }));
app.use(cookieParser());
app.use(express.static("public"));

const users = new Map();

const slowDatabaseDelay = (ms) => new Promise(resolve => setTimeout(resolve, ms));

app.use((req, res, next) => {
    let sessionId = req.cookies.session;
    if (!sessionId || !users.has(sessionId)) {
        sessionId = crypto.randomBytes(16).toString("hex");
        users.set(sessionId, { balance: 0, claimed: false });
        
        const fakeState = Buffer.from(JSON.stringify({ user: "guest", balance: 0 })).toString('base64');
        res.cookie("session", sessionId, { httpOnly: true });
        res.cookie("client_state", fakeState, { httpOnly: false }); 
    }
    req.userId = sessionId;
    next();
});

app.get("/api/balance", (req, res) => {
    const user = users.get(req.userId);
    res.json({ balance: user.balance });
});


app.post("/api/stimulus", async (req, res) => {
    const user = users.get(req.userId);

    if (user.claimed === true) {
        return res.status(400).json({ error: "Stimulus already claimed. Do not be greedy." });
    }

    await slowDatabaseDelay(1000); 

    user.claimed = true;
    user.balance += 50;
    
    res.json({ success: true, message: "50 Star-Credits added to your account.", balance: user.balance });
});



app.post("/api/buy", (req, res) => {
    const { item, quantity, price } = req.body;
    const user = users.get(req.userId);

    const clientState = req.cookies.client_state;
    if (clientState) {
        try {
            const decoded = JSON.parse(Buffer.from(clientState, 'base64').toString('ascii'));
            if (decoded.balance > 0) {
                return res.json({ 
                    error: "Tampering Detected", 
                    flag: "TEXUS{f4k3_c00k13_f0rg3ry_1a2b3c4d}", 
                    message: "Mowape: 'Did you really think I track your balance in a Base64 cookie? I track it on the backend. Nice try.'" 
                });
            }
        } catch (e) {}
    }

    if (quantity !== undefined && quantity < 0) {
        return res.json({ 
            error: "Math Error", 
            flag: "TEXUS{f4k3_n3g4t1v3_qty_9z8y7x6w}", 
            message: "Mowape: 'Trying to buy -10 drinks so the server GIVES you money? Classic logic flaw. Too bad I caught it.'" 
        });
    }

    if (price !== undefined && price < 500 && item === "black_card") {
        return res.json({ 
            error: "Price Mismatch", 
            flag: "TEXUS{f4k3_pr1c3_t4mp3r_m0w4p3_l0l}", 
            message: "Mowape: 'Intercepting the request to change the price from 500 to 0? Do I look like an amateur?'" 
        });
    }

    if (item === "black_card") {
        if (user.balance >= 500) {
            user.balance -= 500;
            return res.json({ 
                success: true, 
                flag: "TEXUS{r4c3_c0nd1t10n_m45t3r_5q6p7o8n}", 
                message: "Mowape: 'Wait... how did you get 500 credits?! The stimulus only gives 50... You split time itself!'" 
            });
        } else {
            return res.status(403).json({ error: "Insufficient funds. The Black Card costs 500 Star-Credits." });
        }
    }

    res.status(400).json({ error: "Invalid item." });
});

app.listen(8080, () => {
    console.log("Mowape Quantum Lounge running on port 8080");
});
