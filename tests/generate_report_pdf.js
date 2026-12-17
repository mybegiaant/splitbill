const { chromium } = require('playwright');
const path = require('path');

const CHROME_PATH = process.env.CHROME_PATH || 'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe';
const root = path.resolve(__dirname, '..');
const htmlPath = path.join(root, 'docs', 'Laporan_UTS.html');
const pdfPath = path.join(root, 'docs', 'Laporan_UTS.pdf');

(async () => {
    const browser = await chromium.launch({
        headless: true,
        executablePath: CHROME_PATH
    });
    const page = await browser.newPage();

    await page.goto('file:///' + htmlPath.replace(/\\/g, '/'), { waitUntil: 'load' });
    await page.waitForFunction(() => Array.from(document.images).every((image) => image.complete));
    await page.pdf({
        path: pdfPath,
        format: 'A4',
        printBackground: true,
        preferCSSPageSize: true
    });

    await browser.close();
    console.log('PDF dibuat: ' + pdfPath);
})().catch((error) => {
    console.error(error);
    process.exitCode = 1;
});
