import { chromium } from 'playwright';
import AxeBuilder from '@axe-core/playwright';
import { spawn, execFileSync } from 'node:child_process';
import { randomBytes } from 'node:crypto';
import {
    mkdirSync,
    mkdtempSync,
    writeFileSync,
    rmSync,
    existsSync,
} from 'node:fs';
import { resolve, join } from 'node:path';
import assert from 'node:assert/strict';
import { setTimeout as delay } from 'node:timers/promises';

assert(!existsSync('public/hot'), 'Stop Vite before browser QA');
assert(existsSync('public/build/manifest.json'), 'Build assets first');
mkdirSync('evidence', { recursive: true });
mkdirSync('storage/framework/testing', { recursive: true });
const root = mkdtempSync(resolve('storage/framework/testing/qa-'));
const origin = 'http://127.0.0.1:8179';
const password = randomBytes(24).toString('base64url') + '#9aA';
const env = {
    ...process.env,
    APP_ENV: 'browser',
    APP_URL: origin,
    APP_DEBUG: 'false',
    APP_KEY: 'base64:' + randomBytes(32).toString('base64'),
    DB_CONNECTION: 'sqlite',
    DB_DATABASE: join(root, 'browser.sqlite'),
    DB_URL: '',
    SESSION_DRIVER: 'database',
    CACHE_STORE: 'database',
    PRIVATE_STORAGE_PATH: join(root, 'uploads'),
    SESSION_SECURE_COOKIE: 'false',
    APP_CONFIG_CACHE: 'bootstrap/cache/browser-only.php',
    MAIL_MAILER: 'array',
};
writeFileSync(env.DB_DATABASE, '', { flag: 'wx' });
const browser = await chromium.launch({
    channel: process.env.QA_BROWSER || 'msedge',
    headless: true,
});
let server;
let page;
const log = [];
const errors = [];
const report = (message) => {
    console.log(message);
    log.push(message);
};
const open = async (path, status = 200) => {
    const response = await page.goto(origin + path);
    assert.equal(response.status(), status, path);
    if (status === 200) await page.locator('#app').waitFor();
};
async function start() {
    server = spawn(
        'php',
        [
            '-d',
            'zend_extension=opcache',
            '-d',
            'opcache.enable_cli=1',
            '-S',
            '127.0.0.1:8179',
            '../vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php',
        ],
        { env, cwd: resolve('public'), stdio: 'ignore', windowsHide: true },
    );
    for (let i = 0; i < 60; i++) {
        await delay(200);
        assert.equal(server.exitCode, null, 'Test port in use');
        try {
            if ((await fetch(origin + '/up')).ok) return;
        } catch {
            continue;
        }
    }
    throw Error('Test server failed');
}
async function stop() {
    if (server?.exitCode === null) {
        const closed = new Promise((done) => server.once('close', done));
        server.kill();
        await closed;
    }
}
const size = async (width) => {
    await page.setViewportSize({
        width,
        height: width === 390 ? 844 : width === 768 ? 1024 : 960,
    });
    await delay(300);
};
async function shot(name, fullPage = false) {
    await page.evaluate(() => document.fonts.ready);
    await delay(450);
    const overflow = await page.evaluate(
        () => document.documentElement.scrollWidth - innerWidth,
    );
    await page.screenshot({
        path: 'evidence/' + name + '.png',
        fullPage,
        animations: 'disabled',
    });
    assert.ok(overflow <= 1, name + ' overflow ' + overflow);
    report(name + ' captured without horizontal overflow');
}
async function audit(name) {
    const results = await new AxeBuilder({ page })
        .withTags(['wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa'])
        .analyze();
    report(name + ' axe violations ' + results.violations.length);
    if (results.violations.length)
        console.log(
            JSON.stringify(
                results.violations.map((v) => [
                    v.id,
                    v.nodes[0].target,
                    v.nodes[0].failureSummary,
                ]),
            ),
        );
    for (const violation of results.violations)
        errors.push([
            violation.id,
            violation.nodes
                .slice(0, 3)
                .map((n) => [n.target, n.failureSummary]),
        ]);
}
const heading = (text) =>
    page.getByRole('heading', { name: text, exact: true });
const button = (text) => page.getByRole('button', { name: text, exact: true });
const link = (text) => page.getByRole('link', { name: text, exact: true });
async function login(email) {
    await open('/login');
    await page.locator('#email').fill(email);
    await page.locator('#password').fill(password);
    await page.locator('[data-test=login-button]').click();
}
try {
    execFileSync('php', ['artisan', 'migrate', '--seed', '--force'], {
        env,
        windowsHide: true,
    });
    execFileSync('php', ['tests/Browser/fixture.php'], {
        env: { ...env, QA_PASSWORD: password },
        windowsHide: true,
    });
    await start();
    const context = await browser.newContext({
        colorScheme: 'light',
        reducedMotion: 'reduce',
    });
    page = await context.newPage();
    page.setDefaultTimeout(14000);
    page.on('pageerror', (e) => errors.push(e.message));
    page.on('console', (msg) => {
        if (
            msg.type() === 'error' &&
            !msg.text().includes('403') &&
            !msg.text().includes('419')
        )
            errors.push(msg.text());
    });
    page.on('response', (r) => {
        if (r.status() >= 400 && ![403, 419].includes(r.status()))
            errors.push([r.status(), r.url()]);
    });
    await size(1440);
    await open('/');
    await heading('Rammel Haya.').waitFor();
    await shot('public-1440');
    await shot('portfolio-full', true);
    await audit('Public');
    await button('Switch to dark mode').click();
    await page.reload();
    await button('Switch to light mode').waitFor();
    await shot('public-dark');
    await button('Switch to light mode').click();
    await size(768);
    await shot('public-768');
    await size(390);
    await shot('public-390');
    await button('Toggle navigation').click();
    await link('Projects').click();
    await page.waitForURL('**/#projects');
    await button('List view').click();
    await page.locator('.work-list').waitFor();
    await button('Grid view').click();
    const links = await page
        .locator('a')
        .evaluateAll((items) => items.map((a) => a.href));
    for (const href of new Set(links)) {
        const url = new URL(href);
        if (url.origin !== origin) continue;
        if (url.hash) {
            assert(await page.locator(url.hash).count());
            continue;
        }
        assert((await context.request.get(href)).ok(), href);
    }
    await page.evaluate(() => {
        document.querySelectorAll('img').forEach((i) => {
            i.loading = 'eager';
        });
    });
    await page.waitForFunction(() =>
        Array.from(document.images).every(
            (i) => i.complete && i.naturalWidth > 0,
        ),
    );
    await heading('STREAM').click();
    await link('All projects').waitFor();
    await open('/');
    await button('Send message').click();
    await page.locator('.contact [role=alert]').first().waitFor();
    await page.locator('.contact input').first().fill('Demo Visitor');
    await page
        .locator('.contact input[type=email]')
        .fill('visitor@example.test');
    await page
        .locator('.contact textarea')
        .fill('Could you share more about your portfolio?');
    await button('Send message').click();
    await page.getByText('Thanks, your message is in my inbox.').waitFor();
    report(
        'Theme persistence, anchors, internal links, images, layout switch, detail and contact validated',
    );
    const csrf = await context.request.post(origin + '/contact', {
        data: { name: 'Check' },
    });
    assert.equal(csrf.status(), 419);
    report('Missing CSRF token rejected with 419');
    await open('/admin/projects');
    assert(page.url().endsWith('/login'));
    await login('owner@example.test');
    await button('Add Project').waitFor();
    await button('Toggle sidebar').click();
    await link('Dashboard Overview').click();
    await heading('Overview').waitFor();
    await shot('dashboard-390');
    await size(768);
    await shot('dashboard-768');
    await size(1440);
    await shot('dashboard-1440');
    await audit('Dashboard');
    await link('Manage Projects').first().click();
    await button('Add Project').waitFor();
    await shot('manage-1440');
    await size(768);
    await shot('manage-768');
    await size(390);
    await shot('manage-390');
    await button('Add Project').click();
    await page.locator('input[name=title]').waitFor();
    await page.locator('input[name=category]').fill('Demo');
    await page.locator('textarea[name=description]').fill('Persistence check');
    await button('Add Project').click();
    await page
        .getByText(/title is required/i)
        .first()
        .waitFor();
    await page
        .getByText(/title is required/i)
        .first()
        .scrollIntoViewIfNeeded();
    await shot('validation-390');
    await page.reload();
    await button('Add Project').waitFor();
    assert.equal(await page.locator('.project-row').count(), 5);
    await button('Add Project').click();
    await page.locator('input[name=title]').fill('QA Example');
    await page.locator('input[name=category]').fill('Demo');
    await page.locator('textarea[name=description]').fill('Persistence check');
    await page.locator('input[name=technologies]').fill('Vue, Laravel');
    await page
        .locator('input[type=file]')
        .setInputFiles('public/portfolio-original.png');
    await page.getByAltText('Image preview').waitFor();
    await shot('project-form', true);
    await button('Add Project').click();
    await heading('QA Example').waitFor();
    await page.getByLabel('Search projects').fill('qa example');
    await page.getByLabel('Filter category').selectOption({ label: 'Demo' });
    assert.equal(await page.locator('.project-row').count(), 1);
    await stop();
    await start();
    await open('/');
    await page.reload();
    await heading('QA Example').waitFor();
    await page.getByAltText('QA Example preview').scrollIntoViewIfNeeded();
    await page.waitForFunction(
        () =>
            document.querySelector('img[alt="QA Example preview"]')
                ?.naturalWidth > 0,
    );
    report(
        'Missing title blocked. Mobile creation, upload, filters and public persistence across PHP restart passed',
    );
    await size(1440);
    await open('/admin/projects');
    await button('Edit QA Example').click();
    await page.locator('input[name=title]').fill('QA Updated');
    await button('Save changes').click();
    await heading('QA Updated').waitFor();
    await open('/');
    await page.reload();
    await heading('QA Updated').waitFor();
    await open('/admin/projects');
    await button('Delete QA Updated').click();
    await button('Cancel').click();
    await button('Delete QA Updated').click();
    await button('Delete project').click();
    await heading('QA Updated').waitFor({ state: 'detached' });
    await open('/');
    await page.reload();
    await heading('STREAM').waitFor();
    assert.equal(await heading('QA Updated').count(), 0);
    report('Edit, cancel, delete and public refresh passed');
    await open('/admin/inbox');
    await page.getByText('Demo Visitor').click();
    await button('Mark as read').waitFor();
    await shot('inbox');
    await button('Mark as read').click();
    await page.getByText('0 unread · 1 total').waitFor();
    await page.reload();
    await page.getByText('0 unread · 1 total').waitFor();
    await page.locator('[data-test=sidebar-menu-button]').click();
    await page.locator('[data-test=logout-button]').click();
    await page.waitForURL(origin + '/');
    await login('member@example.test');
    await page.waitForURL('**/dashboard', { timeout: 5000 }).catch(() => {});
    await open('/admin/projects', 403);
    await open('/admin/inbox', 403);
    report(
        'Inbox read persistence, logout, guest redirect and member 403 passed',
    );
    assert.deepEqual(errors, []);
    report(
        'No unexpected console, page or HTTP errors. Edge ' + browser.version(),
    );
    writeFileSync('reports/browser-results.txt', log.join('\n') + '\n');
} catch (error) {
    if (page) {
        await page.screenshot({ path: '../tmp/failure.png' });
        console.log(
            page.url(),
            (await page.locator('body').innerText()).slice(-850),
        );
    }
    console.log(JSON.stringify(errors));
    throw error;
} finally {
    await browser.close();
    await stop();
    if (root.startsWith(resolve('storage/framework/testing/qa-')))
        rmSync(root, { recursive: true, force: true });
}
