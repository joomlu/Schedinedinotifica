import { test, expect } from '@playwright/test';

for (const width of [1440, 1281, 768, 390]) {
  test(`manuale Jo integrato ${width}`, async ({ page }, info) => {
    await page.setViewportSize({width, height: 960});
    const errors = []; page.on('pageerror', e => errors.push(e.message));
    await page.goto('/');
    const menu = page.locator('.menu-toggle');
    if (await menu.isVisible()) await menu.click();
    await page.locator('#site-nav a[href="/manuali"]').click();
    await expect(page.locator('#jo-list .jo-chapter')).toHaveCount(215);
    await expect(page.locator('#site-nav a[aria-current="page"]')).toHaveText('Impara con Jo');
    expect(await page.locator('iframe').count()).toBe(0);
    await expect(page.locator('.interior-hero .interior-hero-copy h1')).toContainText('Impara con Jo');
    await expect(page.locator('.interior-hero .lead')).toBeVisible();
    await expect(page.locator('#jo-panel-testo')).toBeHidden();
    await expect(page.locator('#jo-panel-video')).toBeVisible();
    await expect(page.locator('#jo-resume')).toBeHidden();
    // La rete esterna è vietata dal runner: verifichiamo il recupero, senza dichiarare playback remoto.
    await expect(page.locator('#jo-retry')).toBeVisible();
    await expect(page.locator('#jo-status')).toContainText('istruzioni restano disponibili');
    await page.locator('#jo-tab-testo').click();
    await expect(page.locator('#jo-tab-testo')).toHaveAttribute('aria-selected', 'true');
    await expect(page.locator('#jo-panel-video')).toBeHidden();
    await expect(page.locator('#jo-panel-testo')).toBeVisible();
    const reader = await page.locator('.jo-written-scroll').evaluate(e => ({height:e.clientHeight, content:e.scrollHeight, viewport:innerHeight}));
    expect(reader.height).toBeLessThanOrEqual(reader.viewport * .7 + 1);
    expect(reader.content).toBeGreaterThan(reader.height);
    await page.locator('#jo-tab-testo').press('ArrowLeft');
    await expect(page.locator('#jo-tab-video')).toBeFocused();
    await expect(page.locator('#jo-panel-testo')).toBeHidden();
    for (const query of ['creare un cliente', 'crear un cliente', 'inserire un cliente']) {
      await page.locator('#jo-query').fill(query);
      await expect(page.locator('.jo-chapter').first()).toContainText('03.01');
    }
    await page.locator('.jo-chapter').first().click();
    await expect(page.locator('#jo-title')).toContainText('03.01');
    await page.locator('#jo-tab-testo').click();
    await expect(page.locator('#jo-steps li').first()).toBeVisible();
    await page.locator('#jo-steps button').first().click();
    await expect(page.locator('#jo-tab-video')).toHaveAttribute('aria-selected', 'true');
    await expect(page.locator('#jo-panel-testo')).toBeHidden();
    expect(await page.locator('#jo-video').evaluate(e => e.paused)).toBe(true);
    await expect(page).toHaveURL(/lezione=03.01/);
    await page.reload();
    await expect(page.locator('#jo-title')).toContainText('03.01');
    await page.locator('#jo-query').fill('zzzzzzzzzz');
    await expect(page.locator('#jo-results')).toContainText('Nessuna lezione');
    await page.locator('#jo-reset').click();
    await expect(page.locator('.jo-chapter')).toHaveCount(215);
    await page.locator('#jo-section').selectOption({index: 2});
    const module = await page.locator('#jo-section').inputValue();
    expect(await page.locator('.jo-chapter small').allTextContents()).toEqual(expect.arrayContaining([module]));
    await page.goto('/manuali?lezione=14.04#guida-jo');
    await expect(page.locator('#jo-title')).toContainText('14.04');
    await expect(page.locator('#jo-video')).toHaveAttribute('src', /14.04.*\.mp4$/);
    await page.locator('#jo-next').click();
    await expect(page.locator('#jo-title')).toContainText('14.05');
    await page.locator('#jo-prev').click();
    await expect(page.locator('#jo-title')).toContainText('14.04');
    expect(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth)).toBe(true);
    // Tutti i collegamenti del menu devono restare entro la viewport anche sul desktop stretto.
    if (width > 1280) {
      for (const link of await page.locator('#site-nav a:visible').all()) {
        const box = await link.boundingBox(); expect(box.x + box.width).toBeLessThanOrEqual(width);
      }
    }
    expect(errors).toEqual([]);
    await page.addStyleTag({content:'html { scroll-behavior:auto!important } * { transition:none!important }'});
    await page.evaluate(() => { document.activeElement?.blur(); window.scrollTo({top:0, behavior:'instant'}); });
    await expect.poll(() => page.evaluate(() => scrollY)).toBe(0);
    await page.screenshot({path: info.outputPath(`manuale-${width}.png`), fullPage:true});
    await page.locator('#jo-tab-testo').click();
    await page.locator('#jo-viewer').scrollIntoViewIfNeeded();
    await page.screenshot({path:info.outputPath(`passaggi-${width}.png`)});
  });
}

test('testo del manuale disponibile senza JavaScript', async ({ browser, baseURL }) => {
  const context = await browser.newContext({javaScriptEnabled:false});
  const page = await context.newPage(); await page.goto(baseURL + '/manuali');
  await expect(page.locator('noscript details')).toHaveCount(215);
  await page.locator('noscript summary').first().click();
  await expect(page.locator('noscript details').first().locator('li').first()).toBeVisible();
  await context.close();
});
