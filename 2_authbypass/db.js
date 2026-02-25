const sqlite3 = require("sqlite3").verbose();

const db = new sqlite3.Database("app.db");

db.serialize(() => {
    db.run(`
    CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        username TEXT UNIQUE,
        password TEXT
    )
    `);

    db.run(`
    CREATE TABLE IF NOT EXISTS orders (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user TEXT,
        item TEXT,
        status TEXT
    )
    `);
});

module.exports = db;
