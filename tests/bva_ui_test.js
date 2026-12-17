const { chromium } = require('playwright');
const fs = require('fs');
const path = require('path');

const BASE_URL = process.env.SPLITBILL_BASE_URL || 'http://127.0.0.1/IPPL';
const OUTPUT_DIR = path.resolve(__dirname, '../docs/bukti');
const CHROME_PATH = process.env.CHROME_PATH || 'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe';

const cases = [
    {
        id: 'TC-01',
        label: 'Boundary - 1',
        qty: 9998,
        accepted: true,
        expected: {
            total: 'Rp 99.980.000',
            memberTotals: ['Rp 33.326.667', 'Rp 33.326.667', 'Rp 33.326.666']
        }
    },
    {
        id: 'TC-02',
        label: 'Boundary',
        qty: 9999,
        accepted: true,
        expected: {
            total: 'Rp 99.990.000',
            memberTotals: ['Rp 33.330.000', 'Rp 33.330.000', 'Rp 33.330.000']
        }
    },
    {
        id: 'TC-03',
        label: 'Boundary + 1',
        qty: 10000,
        accepted: false,
        expected: {
            error: 'Jumlah item "Kopi Susu" maksimal 9999.'
        }
    }
];

function rupiah(value) {
    return 'Rp ' + value.toLocaleString('id-ID');
}

async function fillCommonData(page, qty) {
    for (const name of ['Andi', 'Budi', 'Citra']) {
        await page.fill('#memberName', name);
        await page.click('#addMemberBtn');
    }

    const row = page.locator('.item-row').first();
    await row.locator('[data-field="name"]').fill('Kopi Susu');
    await row.locator('[data-field="price"]').fill('10000');
    await row.locator('[data-field="qty"]').fill(String(qty));

    const checkboxes = row.locator('.member-option input[type="checkbox"]');
    const count = await checkboxes.count();
    for (let i = 0; i < count; i += 1) {
        await checkboxes.nth(i).check();
    }

    await page.fill('#taxPercent', '0');
    await page.fill('#servicePercent', '0');

    const expectedSubtotal = rupiah(10000 * qty);
    await page.waitForFunction(
        (value) => document.querySelector('#liveSubtotal')?.textContent.trim() === value,
        expectedSubtotal,
        { timeout: 5000 }
    );
}

async function runCase(browser, testCase) {
    const context = await browser.newContext({
        viewport: { width: 1440, height: 1000 },
        locale: 'id-ID'
    });
    const page = await context.newPage();
    const pageErrors = [];
    page.on('pageerror', (error) => pageErrors.push(error.message));

    const record = {
        id: testCase.id,
        kasus: testCase.label,
        nilaiInput: testCase.qty,
        expected: testCase.expected,
        actual: {},
        status: 'FAIL',
        screenshots: [],
        pageErrors
    };

    const inputShot = path.join(OUTPUT_DIR, testCase.id + '_input.png');

    try {
        const initialResponse = await page.goto(BASE_URL + '/split.php', { waitUntil: 'domcontentloaded' });
        await page.waitForSelector('#splitForm');
        record.initialHttpStatus = initialResponse ? initialResponse.status() : null;

        await fillCommonData(page, testCase.qty);
        await page.screenshot({ path: inputShot, fullPage: true });
        record.screenshots.push(path.relative(path.resolve(__dirname, '..'), inputShot).replace(/\\/g, '/'));

        await page.click('button[type="submit"]');
        await page.waitForTimeout(500);

        const navigated = page.url().includes('result.php?code=');

        if (testCase.accepted) {
            if (!navigated) {
                record.actual.formError = await page.locator('#formError').innerText().catch(() => '');
                record.actual.currentUrl = page.url();
            } else {
                await page.waitForSelector('.result-total strong');
                const summaries = page.locator('details.member-breakdown summary');
                const summaryCount = await summaries.count();
                for (let i = 0; i < summaryCount; i += 1) {
                    await summaries.nth(i).click();
                }

                record.actual.total = (await page.locator('.result-total strong').first().innerText()).trim();
                record.actual.memberTotals = (await page.locator('.member-card-total strong').allInnerTexts())
                    .map((value) => value.trim());
                record.actual.quantityLabels = (await page.locator('.breakdown-meta').allInnerTexts())
                    .map((value) => value.replace(/\s+/g, ' ').trim());
                record.actual.sessionCode = new URL(page.url()).searchParams.get('code');
                record.actual.currentUrl = page.url();

                const resultShot = path.join(OUTPUT_DIR, testCase.id + '_hasil.png');
                await page.screenshot({ path: resultShot, fullPage: true });
                record.screenshots.push(path.relative(path.resolve(__dirname, '..'), resultShot).replace(/\\/g, '/'));

                const sameMembers = JSON.stringify(record.actual.memberTotals) === JSON.stringify(testCase.expected.memberTotals);
                const hasQuantity = record.actual.quantityLabels.some((label) => label.includes('x' + testCase.qty));
                record.status = record.actual.total === testCase.expected.total && sameMembers && hasQuantity ? 'PASS' : 'FAIL';
            }
        } else {
            record.actual.currentUrl = page.url();
            record.actual.formError = (await page.locator('#formError').innerText().catch(() => '')).replace(/\s+/g, ' ').trim();

            const responseShot = path.join(OUTPUT_DIR, testCase.id + '_respons.png');
            await page.screenshot({ path: responseShot, fullPage: true });
            record.screenshots.push(path.relative(path.resolve(__dirname, '..'), responseShot).replace(/\\/g, '/'));

            record.status = !navigated
                && page.url().includes('/split.php')
                && record.actual.formError.includes(testCase.expected.error)
                ? 'PASS'
                : 'FAIL';
        }
    } catch (error) {
        record.actual.error = error instanceof Error ? error.message : String(error);
        const errorShot = path.join(OUTPUT_DIR, testCase.id + '_error.png');
        await page.screenshot({ path: errorShot, fullPage: true }).catch(() => {});
        record.screenshots.push(path.relative(path.resolve(__dirname, '..'), errorShot).replace(/\\/g, '/'));
    } finally {
        await context.close();
    }

    return record;
}

(async () => {
    fs.mkdirSync(OUTPUT_DIR, { recursive: true });

    const browser = await chromium.launch({
        headless: true,
        executablePath: CHROME_PATH
    });

    const results = [];
    for (const testCase of cases) {
        const record = await runCase(browser, testCase);
        results.push(record);
        console.log(record.id + ': ' + record.status + ' - ' + JSON.stringify(record.actual));
    }

    await browser.close();

    const report = {
        executedAt: new Date().toISOString(),
        baseUrl: BASE_URL,
        browser: 'Google Chrome headless via Playwright',
        results
    };

    fs.writeFileSync(path.join(OUTPUT_DIR, 'hasil_eksekusi.json'), JSON.stringify(report, null, 2), 'utf8');
    process.exitCode = results.some((record) => record.status === 'FAIL') ? 1 : 0;
})().catch((error) => {
    console.error(error);
    process.exitCode = 1;
});
