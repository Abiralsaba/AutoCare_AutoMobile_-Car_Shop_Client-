import { execFileSync } from 'node:child_process';
import { existsSync } from 'node:fs';
import { expect, request, test } from '@playwright/test';

test('navigation, catalogue and keyboard interactions', async ({ page }, info) => {
    const errors: string[] = [];
    page.on('pageerror', (error) => errors.push(error.message));
    await page.goto('/');
    await expect(page.getByRole('heading', { name: /The right part.*The right care/i })).toBeVisible();
    await expect(page.getByRole('link', { name: 'Browse All Parts' })).toBeEnabled();
    expect(await page.locator('html').evaluate((element) => element.scrollWidth)).toBe(await page.evaluate(() => innerWidth));

    if (info.project.name === 'mobile') {
        const menu = page.getByRole('button', { name: 'Open navigation' });
        await menu.click();
        await expect(page.getByRole('dialog')).toBeVisible();
        await page.keyboard.press('Escape');
        await expect(menu).toBeFocused();
        await menu.click();
        await page.getByRole('navigation', { name: 'Mobile navigation' }).getByRole('link', { name: 'Shop by Category' }).click();
    } else {
        const menu = page.getByRole('button', { name: 'Shop by Category' });
        await menu.focus();
        await page.keyboard.press('Enter');
        await expect(menu).toHaveAttribute('aria-expanded', 'true');
        await page.keyboard.press('Escape');
        await expect(menu).toBeFocused();
        await expect(menu).toHaveAttribute('aria-expanded', 'false');
        await menu.click();
        await page.getByRole('link', { name: 'View all categories' }).click();
    }
    await expect(page).toHaveURL(/\/categories$/);
    await page.getByRole('main').getByRole('link', { name: /^Brakes/ }).click();
    await expect(page.getByRole('heading', { name: 'Brakes' })).toBeVisible();
    await expect(page.getByText('Parts are on the way')).toBeVisible();
    expect(errors).toEqual([]);
});

test('all photographed categories are presented in a complete catalogue grid', async ({ page }) => {
    await page.goto('/');
    const categories = page.locator('.storefront-category-grid');
    await expect(categories.locator('.part-category')).toHaveCount(11);
    await expect(categories.locator('img')).toHaveCount(11);
    await expect(categories.getByRole('link', { name: /Engine & Filters/ })).toBeVisible();
    await expect(categories.getByRole('link', { name: /Car Care/ })).toBeVisible();
    await categories.getByRole('link', { name: /Car Care/ }).click();
    await expect(page).toHaveURL(/\/categories\/car-care$/);
});

test('search, URL filters and navigation history', async ({ page }) => {
    await page.goto('/');
    await page.getByRole('searchbox', { name: 'Search parts' }).focus();
    const search = page.locator('#site-search-enhanced');
    await search.fill('brake');
    await expect(page.locator('.search-suggestions').getByRole('status')).toContainText('No matching parts');
    await search.press('Enter');
    await expect(page).toHaveURL(/\/search\?q=brake/);
    await expect(page.getByText('No parts match these filters')).toBeVisible();
    await page.getByLabel('Availability').selectOption('in');
    await page.getByLabel('Sort by').selectOption('price_asc');
    await page.getByRole('button', { name: 'Apply Filters' }).click();
    await expect(page).toHaveURL(/stock=in&sort=price_asc/);
    await page.getByRole('link', { name: 'Remove In stock' }).click();
    await expect(page).not.toHaveURL(/stock=in/);
    await page.goBack();
    await expect(page).toHaveURL(/stock=in/);
    await page.reload();
    await expect(page.getByLabel('Availability')).toHaveValue('in');
});

test('workshop appointment and quotation persist in the test database', async ({ page }) => {
    await page.goto('/workshop');
    await page.getByRole('main').getByRole('link', { name: 'Book a Service' }).click();
    await expect(page.getByRole('heading', { name: 'Appointment details' })).toBeVisible();
    await page.getByLabel('Full name').fill('Browser Test Customer');
    await page.getByLabel('Mobile number').fill('01711111111');
    await page.getByLabel('Vehicle make and model').fill('Browser Test Vehicle');
    await page.getByLabel('Requested service').selectOption({ label: 'Vehicle Repair' });
    await page.getByLabel('Preferred date').fill((await page.getByLabel('Preferred date').getAttribute('min'))!);
    await page.getByRole('button', { name: 'Request Appointment' }).click();
    await expect(page.getByRole('status')).toContainText(/AC-B-[A-Z0-9]+/);
    await page.goto('/workshop/quote');
    await page.getByLabel('Full name').fill('Browser Test Customer');
    await page.getByLabel('Mobile number').fill('01711111111');
    await page.getByLabel('Vehicle make and model').fill('Browser Test Vehicle');
    await page.getByLabel('Tell us about the work').fill('Browser test quotation for a workshop visit.');
    await page.getByRole('button', { name: 'Send Quote Request' }).click();
    await expect(page.getByRole('status')).toContainText(/AC-Q-[A-Z0-9]+/);
});

test('dark workshop and vehicle breakdown support keyboard, touch and reduced motion', async ({ page }, info) => {
    await page.emulateMedia({ reducedMotion: 'reduce' });
    await page.goto('/workshop');

    await expect(page.locator('body')).toHaveCSS('background-color', 'rgb(8, 8, 9)');
    await expect(page.locator('.site-header')).toHaveCSS('background-color', 'rgb(13, 12, 14)');
    await expect(page.locator('.garage-title-line span').first()).toHaveCSS('animation-name', 'none');
    expect(await page.locator('html').evaluate((element) => element.scrollWidth)).toBe(await page.evaluate(() => innerWidth));

    const diagram = page.locator('[data-breakdown]');
    const bodywork = diagram.getByRole('button', { name: 'View bodywork' });
    await expect(bodywork).toHaveAttribute('aria-pressed', 'true');

    const powertrain = diagram.getByRole('button', { name: 'View powertrain' });
    await powertrain.focus();
    await page.keyboard.press('Enter');
    await expect(diagram.locator('#garage-layer-powertrain')).toHaveAttribute('open', '');
    await expect(diagram.locator('#garage-layer-powertrain summary')).toBeFocused();
    await expect(diagram.getByText('The engine and drivetrain', { exact: false })).toBeVisible();

    const wheels = diagram.getByRole('button', { name: 'View wheels & chassis' });
    if (info.project.name === 'mobile') await wheels.tap();
    else await wheels.click();
    await expect(wheels).toHaveAttribute('aria-pressed', 'true');
    await expect(powertrain).toHaveAttribute('aria-pressed', 'false');
    await expect(diagram.locator('[data-breakdown-stage]')).toHaveAttribute('data-active-layer', 'wheels');
    await expect(diagram.locator('#garage-layer-wheels').getByRole('link', { name: 'Vehicle Repair' })).toBeVisible();

    await page.goto('/workshop/booking');
    await expect(page.locator('body')).toHaveCSS('background-color', 'rgb(8, 8, 9)');
    await expect(page.getByLabel('Full name')).toHaveCSS('background-color', 'rgb(25, 24, 27)');
});

test('guest commerce stays empty and the admin dashboard redirects guests', async ({ page }) => {
    await page.goto('/cart');
    await expect(page.getByRole('heading', { name: 'Your cart is empty' })).toBeVisible();
    await page.goto('/checkout');
    await expect(page.getByRole('heading', { name: 'Add parts to check out' })).toBeVisible();
    await page.goto('/track-order');
    await page.getByLabel('Order reference').fill('AC-O-DOESNOTEXIST');
    await page.getByLabel('Mobile number').fill('01711111111');
    await page.getByRole('button', { name: 'Track Order' }).click();
    await expect(page.getByRole('alert')).toContainText('couldn’t find an order');
    await page.goto('/admin');
    await expect(page).toHaveURL(/\/admin\/login$/);
    await expect(page.getByRole('heading', { name: 'Sign in' })).toBeVisible();
});


test('register, add a test part, check out and review the order', async ({ page }) => {
    toggleTestPart(true);
    try {
        await page.goto('/register');
        const email = 'qa-' + crypto.randomUUID() + '@example.test';
        await page.getByLabel('Full name').fill('Browser Test Buyer');
        await page.getByLabel('Email address').fill(email);
        await page.getByLabel('Password', { exact: true }).fill('local-test-password-1337');
        await page.getByLabel('Confirm password').fill('local-test-password-1337');
        await page.getByRole('button', { name: 'Create an Account' }).click();
        await expect(page).toHaveURL(/\/account$/);

        await page.goto('/shop');
        await page.getByRole('button', { name: 'Add Browser Test Part to cart' }).click();
        await expect(page.getByRole('status')).toContainText('Browser Test Part added to cart.');
        await expect(page.getByRole('link', { name: 'Cart, 1 items' })).toBeVisible();

        await page.goto('/products/browser-test-part');
        await page.getByRole('button', { name: 'Add to Cart' }).click();
        await expect(page.getByRole('status')).toContainText('Part added to your cart.');
        await expect(page.getByRole('link', { name: 'Cart, 2 items' })).toBeVisible();
        await page.getByRole('link', { name: 'Go to Checkout' }).click();
        await page.getByLabel('Mobile number').fill('01711111111');
        await page.getByLabel('Complete delivery address').fill('Test address in Baridhara, Dhaka');
        await page.getByRole('button', { name: 'Place Order' }).click();
        await expect(page.getByRole('heading', { name: 'Order Received' })).toBeVisible();
        await expect(page.getByText('Browser Test Part', { exact: true })).toBeVisible();
        await expect(page.getByText('Cash on delivery', { exact: true })).toBeVisible();

        await page.goto('/account/orders');
        await expect(page.getByRole('main').getByRole('link', { name: /AC-O-/ })).toBeVisible();
        await page.getByRole('button', { name: 'Sign Out' }).click();
        await expect(page).toHaveURL('http://127.0.0.1:8081/');
    } finally {
        toggleTestPart(false);
    }
});

test('representative widths, network and reduced motion', async ({ page }, info) => {
    test.skip(info.project.name !== 'desktop', 'Viewport sweep uses the desktop browser context.');
    await page.emulateMedia({ reducedMotion: 'reduce' });
    const errors: string[] = [];
    page.on('pageerror', (error) => errors.push(error.message));
    page.on('response', (response) => {
        if (response.status() >= 400) errors.push(response.status() + ' ' + response.url());
    });
    for (const width of [360, 390, 768, 1024, 1440, 1920]) {
        await page.setViewportSize({ width, height: 900 });
        await page.goto('/');
        await expect(page.locator('.storefront-hero h1')).toBeVisible();
        expect(await page.locator('html').evaluate((element) => element.scrollWidth)).toBe(width);
        expect(await page.locator('.storefront-hero-actions').evaluate((element) => parseFloat(getComputedStyle(element).animationDuration))).toBeLessThan(.01);
    }
    expect(errors).toEqual([]);
});

test('two sessions cannot order the last unit twice', async ({}, info) => {
    test.skip(info.project.name !== 'desktop', 'Concurrency is browser-independent.');
    toggleTestPart(true, 1);
    const options = { baseURL: 'http://127.0.0.1:8081', extraHTTPHeaders: { Accept: 'application/json' } };
    const buyers = await Promise.all([request.newContext(options), request.newContext(options)]);
    try {
        const product = (await (await buyers[0].get('/api/v1/products?q=AUTOC-BROWSER-TEST')).json()).data[0];
        const forms = await Promise.all(buyers.map(async (buyer) => {
            const form = (await (await buyer.get('/api/v1/forms/checkout')).json()).data;
            const headers = { 'X-CSRF-TOKEN': form.csrf_token };
            const add = await buyer.post('/api/v1/cart/' + product.id, { headers, data: { quantity: 1 } });
            expect(add.status()).toBe(200);
            return {
                headers,
                data: { form_key: form.form_key, quote_key: (await add.json()).data.quote_key,
                    name: 'Concurrency Test Buyer', phone: '01711111111', address: 'Fixture address in Dhaka' },
            };
        }));
        const responses = await Promise.all(buyers.map((buyer, index) => buyer.post('/api/v1/checkout', forms[index])));
        expect(responses.map((response) => response.status()).sort()).toEqual([201, 422]);
        expect((await responses.find((response) => response.status() === 422)?.json()).errors.form[0]).toContain('Stock has changed');
        const products = await buyers[0].get('/api/v1/products?q=AUTOC-BROWSER-TEST');
        expect((await products.json()).data[0].stock).toBe(0);
    } finally {
        await Promise.all(buyers.map((buyer) => buyer.dispose()));
        toggleTestPart(false);
    }
});

function toggleTestPart(published: boolean, stock = 4) {
    const managedPhp = '/opt/homebrew/opt/php@8.4/bin/php';
    const php = existsSync(managedPhp) ? managedPhp : 'php';
    const change = published
        ? "DB::table('products')->updateOrInsert(['sku' => 'AUTOC-BROWSER-TEST'], ['name' => 'Browser Test Part', 'slug' => 'browser-test-part', 'price_minor' => 125000, 'stock' => " + stock + ", 'published_at' => now()]);"
        : "DB::table('products')->where('sku', 'AUTOC-BROWSER-TEST')->update(['published_at' => null]);";
    execFileSync(php, ['artisan', 'tinker', '--env=testing', '--execute', change], {
        env: { ...process.env, APP_ENV: 'testing', DB_CONNECTION: 'mariadb', DB_DATABASE: 'auto_care_test_db', DB_USERNAME: 'auto_care_test', DB_URL: '' },
        stdio: 'pipe',
    });
}
