import {test,expect,BASE_URL} from '../Support/playwright.js';
for(const width of [1440,768,390]){
 test(`Tanggo ID nel sito, contenuti e contatti a ${width}`,async({page},info)=>{
  await page.setViewportSize({width,height:1000});const errors=[];page.on('pageerror',e=>errors.push(e.message));
  for(const path of ['/#tanggo-access','/moduli#tanggo-access','/ampliamenti#tanggo-access']){
   const response=await page.goto(BASE_URL+path);expect(response.status()).toBe(200);
   await expect(page.locator('#tanggo-access')).toBeVisible();await expect(page.locator('h1')).toHaveCount(1);
   await expect.poll(()=>page.evaluate(()=>document.documentElement.scrollWidth<=innerWidth)).toBe(true);
   if(path.startsWith('/moduli')){
    const image=page.locator('#tanggo-access img');await image.scrollIntoViewIfNeeded();await expect.poll(()=>image.evaluate(e=>e.complete&&e.naturalWidth===1370)).toBe(true);
    await page.locator('#tanggo-access details').evaluate(e=>e.open=true);
    await expect(page.locator('#tanggo-access')).toContainText('bozza');
   }
   await page.locator('#tanggo-access h2').evaluate(e=>e.scrollIntoView({block:'start',behavior:'instant'}));
   await page.screenshot({path:info.outputPath((path.startsWith('/moduli')?'moduli':path.startsWith('/ampliamenti')?'servizi':'home')+'-'+width+'.png'),fullPage:false});
  }
  await page.getByRole('link',{name:'Parliamo di Tanggo ID',exact:true}).click();
  await expect(page).toHaveURL(new RegExp('/contatti\\?interesse=tanggo-access'));
  await expect(page.locator('select[name=interest]')).toHaveValue('tanggo-access');
  await expect(page.locator('select[name=topic]')).toHaveValue('Informazioni e personalizzazioni');
  const catalog=await(await page.request.get(BASE_URL+'/site-assets/catalogo-commerciale.json')).json();expect(catalog.interests['tanggo-access']).toContain('Tanggo ID');
  expect(errors).toEqual([]);
 });
}
