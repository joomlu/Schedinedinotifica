import assert from 'node:assert/strict';
import {readFile,mkdtemp,rm} from 'node:fs/promises';
import {join} from 'node:path';import {tmpdir} from 'node:os';import {pathToFileURL} from 'node:url';
const actual=process.env.APP_URL,issuer='https://schedina.example.test',origin='https://access.example.test';
assert.match(actual,/^http:\/\/127\.0\.0\.1:\d+$/);assert.equal(process.env.APP_ENV,'testing');assert.ok(process.env.ISOLATED_BROKER);
const fixture=JSON.parse(await readFile('public/access-ui-fixture.json','utf8'));
const {creaMultitenant}=await import(pathToFileURL(join(process.env.ACCESS_CANDIDATE,'selfie/multitenant.mjs')));
const {schedaPerApi}=await import(pathToFileURL(join(process.env.ACCESS_CANDIDATE,'dist/scheda-italiana.mjs')));
const data=await mkdtemp(join(tmpdir(),'access-integrazione-')),secret='s'.repeat(64);
const transport=async(url,options)=>{const u=new URL(url);assert.equal(u.origin,issuer);assert.ok(u.pathname.startsWith('/api/access/v1/'));return fetch(actual+u.pathname,{...options,redirect:'manual'});};
const app=await creaMultitenant({online:{reception:origin,guest:'https://checkin.example.test',password:'Password-autonoma-fittizia-123!',dataDirectory:data},schedinaAccesso:{origin:issuer,token:secret},transport});
const jar=()=>new Map();const store=(cookies,response)=>{for(const value of response.headers.getSetCookie()){const [name,...parts]=value.split(';')[0].split('=');cookies.set(name,parts.join('='));}};
async function php(cookies,path,body){const response=await fetch(actual+path,{method:body?'POST':'GET',redirect:'manual',headers:{Cookie:[...cookies].map(([k,v])=>k+'='+v).join('; '),...(body?{'Content-Type':'application/x-www-form-urlencoded',Origin:actual}: {})},...(body?{body:new URLSearchParams(body)}:{})});store(cookies,response);return response;}
const csrf=html=>{const token=/<input[^>]*name="_token"[^>]*value="([^"]+)"/.exec(html)?.[1];assert.ok(token,'Token CSRF del modulo presente');return token;};
async function login(name){const cookies=jar(),form=await php(cookies,'/login');const response=await php(cookies,'/login',{_token:csrf(await form.text()),login:name,password:fixture.password});assert.ok([302,303].includes(response.status));assert.ok(!response.headers.get('Location').endsWith('/login'));return cookies;}
function access(){const cookies=jar();return async(path,body,version,method)=>{const response=await app.reception(new Request(origin+path,{method:method||(body?'POST':'GET'),headers:{Cookie:[...cookies].map(([k,v])=>k+'='+v).join('; '),Origin:origin,...(body?{'Content-Type':'application/json'}:{}),...(version?{'X-Tanggo-Contesto':version}:{})},...(body?{body:JSON.stringify(body)}:{})}));store(cookies,response);return response;};}
const user=await login(fixture.login),admin=await login(fixture.admin_login),bozze=[];const clients=[];
try{
 for(const [index,sid] of fixture.hotels.entries()){
  const call=access();clients.push(call);const init=await call('/schedina/avvia?struttura_id='+sid);assert.equal(init.status,303);const auth=new URL(init.headers.get('Location'));
  const authorized=await php(user,auth.pathname+auth.search);assert.ok([302,303].includes(authorized.status));const callback=new URL(authorized.headers.get('Location'));assert.equal(callback.origin,origin);
  assert.equal((await call(callback.pathname+callback.search)).status,303);
  const ctx=await(await call('/api/contesto')).json();assert.equal(ctx.strutture.length,1);assert.ok(!JSON.stringify(ctx).includes(secret));const selected=await call('/api/contesto',{struttura_id:ctx.strutture[0].id});assert.equal(selected.status,200);const version=(await selected.json()).versione;
  const document={documentType:'passport',data:{surname:'FITTIZIO',givenNames:'INTEGRAZIONE',birthDate:'01/01/1990',birthPlace:'ROMA (RM)',sex:'M',nationality:'ITALIANA',issuingCountry:'ITALIA',documentNumber:'TEST-INTEGRAZIONE-'+index,issueDate:'01/01/2020',expiryDate:'01/01/2099',issuingAuthority:'MINISTRO AFFARI ESTERI',residenceCountry:'ITALIA',residenceMunicipality:'ROMA',residenceAddress:'VIA FITTIZIA 1'},images:[{label:'Fittizia',url:'data:image/jpeg;base64,/9j/2Q=='}]};
  const saved=await call('/api/v1/documents',document,version);assert.equal(saved.status,201);const record=await saved.json();
  const payload={revisione:record.revision,dati_controllati:true,prenotazione:{riferimento:'INTEGRAZIONE-'+index,camere_occupate:1,letti_occupati:1},gruppo:{tipo_alloggiato:'16',data_arrivo:'2027-01-02',data_partenza:'2027-01-04',adulti_dichiarati:1,minori_dichiarati:0,componenti:[]}};
  const reply=await call('/api/schedina/documenti/'+record.id,payload,version),result=await reply.json();assert.equal(reply.status,200,JSON.stringify(result));assert.equal(result.stato,'inviata',JSON.stringify(result));assert.ok(result.risposta.schedina_id>0);bozze.push(result.risposta.schedina_id);
  const duplicate=await(await call('/api/schedina/documenti/'+record.id,payload,version)).json();assert.equal(duplicate.risposta.schedina_id,result.risposta.schedina_id);
  // Riutilizzo della stessa pratica nel percorso invito → verifica → check-in.
  const inviteResponse=await call('/api/selfie',{fase:'documenti',prenotazione:{riferimento:'INTEGRAZIONE-'+index,telefono_ospite:'+390000000001',email_ospite:'ospite@example.test',numero_ospiti:'1',camere_occupate:'1',letti_occupati:'1'}},version);assert.equal(inviteResponse.status,201);const invite=await inviteResponse.json(),guestToken=new URL(invite.url).hash.slice(1).split('.')[1],checkinPath='/api/selfie/'+invite.id;
  async function guest(path,method,body,image=false){return app.guest(new Request('https://checkin.example.test'+path,{method,headers:{Origin:'https://checkin.example.test','X-Selfie-Token':guestToken,...(body?{'Content-Type':image?'image/jpeg':'application/json'}:{})},...(body?{body:image?body:JSON.stringify(body)}:{})}));}
  const intake=await guest('/requests/'+invite.id+'/documenti','POST',{scheda:schedaPerApi(document),gruppo:payload.gruppo,confermato:true});assert.equal(intake.status,201,await intake.clone().text());const submitted=await intake.json();
  assert.equal((await call(checkinPath+'/approva-dati',{documentId:record.id,documentRevision:record.revision,intakeRevision:submitted.revisione,portraitIndex:0},version)).status,200);
  const early=await(await call('/api/schedina/'+invite.id,{},version)).json();assert.equal(early.risposta.schedina_id,result.risposta.schedina_id);
  assert.equal((await call(checkinPath+'/abilita-selfie',{},version)).status,200);
  assert.equal((await guest('/requests/'+invite.id,'POST',Buffer.from([255,216,255,217]),true)).status,200);
  assert.equal((await call(checkinPath,null,version,'PUT')).status,200);
  assert.equal((await guest('/requests/'+invite.id,'PUT')).status,200);
  assert.equal((await call(checkinPath+'/checkin',{},version)).status,200);
  const confirmed=await(await call('/api/schedina/'+invite.id,{},version)).json();assert.equal(confirmed.risposta.schedina_id,result.risposta.schedina_id);
  const back=new URL(result.bozza_url);assert.equal(back.searchParams.get('struttura_id'),String(sid));assert.equal(back.searchParams.get('schedina_id'),String(result.risposta.schedina_id));const redirected=await php(user,back.pathname+back.search);assert.ok(redirected.headers.get('Location').endsWith('/schedine/'+result.risposta.schedina_id+'/modifica'));
 }
 const settings=await php(admin,'/superadmin/tanggo-access'),token=csrf(await settings.text());
 assert.ok([302,303].includes((await php(admin,'/superadmin/tanggo-access',{_token:token,_method:'PUT',ambito:'struttura:'+fixture.hotels[0],abilitato:'0'})).status));
 assert.equal((await clients[0]('/api/contesto')).status,401);assert.equal((await clients[1]('/api/contesto')).status,200);
 await php(admin,'/superadmin/tanggo-access',{_token:token,_method:'PUT',ambito:'struttura:'+fixture.hotels[0],abilitato:'1'});
 await php(user,'/logout');assert.equal((await clients[1]('/api/contesto')).status,401);
 process.stdout.write(JSON.stringify({bozze,hotel:2,duplicati:0,revoca_locale:true,logout_condiviso:true,checkin_completi:2,documenti_reali:0}));
}finally{await app.close();await rm(data,{recursive:true,force:true});}
