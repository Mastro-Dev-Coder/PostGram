import { chromium, devices } from 'playwright';
import fs from 'node:fs';
import path from 'node:path';

const baseUrl = process.env.BASE_URL || 'http://127.0.0.1:8000';
const outDir = path.resolve('public/codester-demo/professional');

fs.mkdirSync(outDir, { recursive: true });

const desktopShots = [
  { name: '01-feed-desktop.png', url: '/feed' },
  { name: '02-explore-desktop.png', url: '/explore' },
  { name: '03-reels-desktop.png', url: '/reels' },
  { name: '04-stories-desktop.png', url: '/stories' },
  { name: '05-stories-create-desktop.png', url: '/stories/create' },
  { name: '06-stories-archive-desktop.png', url: '/stories/archived' },
  { name: '07-profile-desktop.png', url: '/profile/sofia_studio' },
  { name: '08-messages-desktop.png', url: '/messages' },
  { name: '09-settings-desktop.png', url: '/settings' },
  { name: '10-stats-desktop.png', url: '/stats' },
  { name: '11-archive-desktop.png', url: '/archive' },
  { name: '12-admin-dashboard-desktop.png', url: '/admin/dashboard' },
  { name: '13-admin-users-desktop.png', url: '/admin/users' },
  { name: '14-admin-posts-desktop.png', url: '/admin/posts' },
  { name: '15-admin-reports-desktop.png', url: '/admin/reports' },
  { name: '16-admin-stats-desktop.png', url: '/admin/stats' },
  { name: '17-admin-settings-desktop.png', url: '/admin/settings' },
  { name: '18-reels-create-desktop.png', url: '/reels/create' },
];

const mobileShots = [
  { name: '19-feed-mobile.png', url: '/feed' },
  { name: '20-reels-mobile.png', url: '/reels' },
  { name: '21-profile-mobile.png', url: '/profile/sofia_studio' },
  { name: '22-messages-mobile.png', url: '/messages' },
];

async function login(page) {
  await page.goto(`${baseUrl}/login`, { waitUntil: 'domcontentloaded' });
  await page.fill('input[name="email"]', 'sofia@demo.postgram');
  await page.fill('input[name="password"]', 'Demo12345!');
  await Promise.all([
    page.waitForURL('**/feed', { timeout: 15000 }),
    page.click('button[type="submit"]'),
  ]);
}

async function captureDesktop(browser) {
  const context = await browser.newContext({
    viewport: { width: 1728, height: 1117 },
    colorScheme: 'light',
    locale: 'it-IT',
  });
  const page = await context.newPage();

  await login(page);

  for (const shot of desktopShots) {
    await page.goto(`${baseUrl}${shot.url}`, { waitUntil: 'networkidle' });
    await page.waitForTimeout(1200);
    await page.screenshot({
      path: path.join(outDir, shot.name),
      fullPage: false,
      type: 'png',
    });
  }

  await page.goto(`${baseUrl}/feed`, { waitUntil: 'networkidle' });
  await page.waitForTimeout(1200);
  const firstPostUrl = await page.evaluate(() => {
    const links = [...document.querySelectorAll('a[href*="/posts/"]')]
      .map((el) => el.getAttribute('href') || '')
      .filter((href) => /\/posts\/\d+/.test(href));
    return links[0] || null;
  });
  if (firstPostUrl) {
    const fullPostUrl = firstPostUrl.startsWith('http') ? firstPostUrl : `${baseUrl}${firstPostUrl}`;
    await page.goto(fullPostUrl, { waitUntil: 'networkidle' });
    await page.waitForLoadState('networkidle');
    await page.waitForTimeout(1200);
    await page.screenshot({
      path: path.join(outDir, '23-post-single-desktop.png'),
      fullPage: false,
      type: 'png',
    });
  }

  await page.goto(`${baseUrl}/messages`, { waitUntil: 'networkidle' });
  await page.waitForTimeout(800);
  const threadLink = page.locator('a[href^="/messages/"]').first();
  if (await threadLink.count()) {
    await threadLink.click();
    await page.waitForLoadState('networkidle');
    await page.waitForTimeout(1000);
    await page.screenshot({
      path: path.join(outDir, '24-message-thread-desktop.png'),
      fullPage: false,
      type: 'png',
    });
  }

  await context.close();
}

async function captureMobile(browser) {
  const context = await browser.newContext({
    ...devices['iPhone 14 Pro'],
    colorScheme: 'light',
    locale: 'it-IT',
  });
  const page = await context.newPage();

  await login(page);

  for (const shot of mobileShots) {
    await page.goto(`${baseUrl}${shot.url}`, { waitUntil: 'networkidle' });
    await page.waitForTimeout(1000);
    await page.screenshot({
      path: path.join(outDir, shot.name),
      fullPage: false,
      type: 'png',
    });
  }

  await context.close();
}

async function main() {
  const browser = await chromium.launch({ headless: true });
  try {
    await captureDesktop(browser);
    await captureMobile(browser);

    const files = fs.readdirSync(outDir).sort();
    console.log('Generated screenshots:');
    for (const file of files) {
      const stat = fs.statSync(path.join(outDir, file));
      console.log(`${file} (${Math.round(stat.size / 1024)} KB)`);
    }
  } finally {
    await browser.close();
  }
}

main().catch((error) => {
  console.error(error);
  process.exit(1);
});
