const { chromium } = require('playwright');

(async () => {
  const browser = await chromium.launch();
  const page = await browser.newPage();

  page.on('console', msg => {
    if (msg.type() === 'error') {
      console.log(`PAGE ERROR: ${msg.text()}`);
    }
  });
  
  page.on('pageerror', exception => {
    console.log(`UNCAUGHT EXCEPTION: ${exception}`);
  });

  await page.goto('http://localhost:5174/admin/login');
  await page.fill('input[type="email"]', 'admin@restaurant.com');
  await page.fill('input[type="password"]', 'admin123');
  await page.click('button[type="submit"]');
  
  await page.waitForTimeout(2000);
  
  const routes = ['/admin/products', '/admin/categories', '/admin/combos', '/admin/sliders', '/admin/orders', '/admin/users'];
  
  for (const r of routes) {
    console.log(`\nNavigating to ${r}...`);
    await page.goto(`http://localhost:5174${r}`);
    await page.waitForTimeout(1000);
  }

  await browser.close();
})();
