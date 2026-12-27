import {chromium} from '/Users/jorgeluccitelli/Herd/Schedinedinotifica/node_modules/@playwright/test/index.mjs';
const origin='https://demo.schedinedinotifica.test:18443';
const browser=await chromium.launch({headless:true}),context=await browser.newContext(),page=await context.newPage();
await context.addInitScript(()=>{new MutationObserver(()=>{if(document.documentElement&&!document.documentElement.hasAttribute('data-access-avvio')&&window.tanggoContesto&&window.accessProntoMs===undefined)window.accessProntoMs=performance.now();}).observe(document,{subtree:true,attributes:true,attributeFilter:['data-access-avvio']});});
try{
await page.goto(origin+'/login');const fixture=await page.evaluate(async()=>await(await fetch('/access-ui-fixture.json')).json());
await page.locator('[name=login]').fill(fixture.login);await page.locator('[name=password]').fill(fixture.password);await page.getByRole('button',{name:'Accedi',exact:true}).click();await page.getByRole('button',{name:'Sì, salva',exact:true}).click();const login=page.waitForResponse(r=>r.request().method()==='POST'&&new URL(r.url()).pathname==='/login');await page.getByRole('button',{name:'OK',exact:true}).click();await login;
await page.goto(origin+'/tanggo-access?struttura_id='+fixture.hotels[0]);
const risultati=[];
for(let i=0;i<3;i++){
 const t0=Date.now(),next=page.waitForEvent('popup');await page.getByRole('link',{name:/Acquisisci documenti/}).click();const popup=await next;await popup.waitForFunction(()=>window.accessProntoMs!==undefined);
 risultati.push({prova:i+1,totale_ms:Date.now()-t0,...await popup.evaluate(()=>({interfaccia_ms:Math.round(window.accessProntoMs),contesto:performance.getEntriesByType('resource').filter(r=>r.name.includes('/api/contesto')).map(r=>({ms:Math.round(r.duration),inizio:Math.round(r.startTime)})),risorse:performance.getEntriesByType('resource').sort((a,b)=>b.responseEnd-a.responseEnd).slice(0,12).map(r=>({url:new URL(r.name).pathname,inizio:Math.round(r.startTime),fine:Math.round(r.responseEnd),ms:Math.round(r.duration)}))}))});await popup.close();
}
console.log(JSON.stringify(risultati,null,2));
}finally{await context.close();await browser.close();}
