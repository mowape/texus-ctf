const puppeteer = require('puppeteer');

const FLAG = "TEXUS{x55_70_4dm1n_c00k13_8b9c0d1e2f3a4b5c}";

async function visitPage(url) {
    const browser = await puppeteer.launch({
        headless: "new",
        args: ['--no-sandbox', '--disable-setuid-sandbox']
    });

    const page = await browser.newPage();

    await page.setCookie({
        name: 'mowape_admin_flag',
        value: FLAG,
        domain: '127.0.0.1',
        httpOnly: false, 
        secure: false,
        sameSite: 'Lax'
    });

    try {
        await page.goto(url, { waitUntil: 'networkidle2', timeout: 5000 });
        await new Promise(r => setTimeout(r, 2000));
    } catch (err) {
        throw err;
    } finally {
        await browser.close();
    }
}

module.exports = { visitPage };