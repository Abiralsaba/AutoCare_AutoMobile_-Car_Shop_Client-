import { defineConfig, devices } from '@playwright/test';

const chromium = process.env.CI ? {} : { channel: 'chrome' as const };

export default defineConfig({
    testDir: './tests/Browser',
    fullyParallel: false,
    workers: 1,
    use: { baseURL: 'http://127.0.0.1:8081', trace: 'retain-on-failure' },
    projects: [
        { name: 'desktop', use: { ...devices['Desktop Chrome'], ...chromium, viewport: { width: 1440, height: 1000 } } },
        { name: 'mobile', use: { ...devices['Pixel 7'], ...chromium } },
    ],
    webServer: {
        command: './scripts/browser-server',
        url: 'http://127.0.0.1:8081/up',
        reuseExistingServer: false,
        timeout: 30000,
    },
});
