import fs from 'node:fs';
import os from 'node:os';
import {fileURLToPath} from 'node:url';
import {createRequire} from 'node:module';
const {chromium} = process.env.CCH_PLAYWRIGHT_ROOT
 ? createRequire(process.env.CCH_PLAYWRIGHT_ROOT + '/')('playwright')
 : await import('playwright');
const root=fileURLToPath(new URL('../../',import.meta.url));
const baseUrl=process.env.CCH_BASE_URL || 'http://127.0.0.1:8000';
const browser=await chromium.launch({headless:true,executablePath:process.env.CCH_CHROME_PATH || undefined});
const context=await browser.newContext({ignoreHTTPSErrors:true});
await context.route(/tawk|google-analytics|googletagmanager|facebook\.net/,r=>r.abort());
const paths=process.env.CCH_PATHS?.split(',') || ['/', '/shared-hosting','/managed-wordpress-hosting','/woocommerce-hosting','/vps-hosting','/dedicated-server','/nodejs-hosting','/reseller-hosting','/domains','/ssl-certificates','/website-migration','/backups-security','/development','/ai-website-builder','/about-us','/contact','/blog','/knowledge-base','/terms-of-service','/privacy-policy','/refund-policy','/sitemap','/guides','/compare-hosting'];
if (!process.env.CCH_PATHS) {
 for (const listing of ['/blog','/knowledge-base']) {
  try { const response=await context.request.get(baseUrl+listing);const html=await response.text();
   const first=[...html.matchAll(/href=["']([^"']+)/g)]
    .map(match => {try{return new URL(match[1],baseUrl);}catch{return null;}})
    .find(url=>url?.origin===new URL(baseUrl).origin && url.pathname.startsWith(listing+'/'));
   if(first) paths.push(first.pathname);
  }catch(e){console.log('Article discovery failed',listing,e.message.slice(0,80));}
 }
}
const results=[];
for(const path of paths){
 const page=await context.newPage();
 if(process.env.CCH_PREVIEW==='1') await page.route('**/images/**',route=>{
 const name=decodeURIComponent(new URL(route.request().url()).pathname);
 const local=root+'/public'+name;
 if(!name.includes('..') && fs.existsSync(local) && fs.statSync(local).isFile()) return route.fulfill({path:local});
 return route.continue();
 });
 try{
  const response=await page.goto(baseUrl+path,{waitUntil:'domcontentloaded',timeout:45000});
  if(process.env.CCH_PREVIEW==='1') {
   const component=fs.readFileSync(root+'/resources/views/user/partials/content-card.blade.php','utf8');
   const handler=component.match(/onerror="([^"]+)"/)[1];
   await page.evaluate(handler=>{
    document.querySelectorAll('article.group > a:first-child > img').forEach(img=>{
     const fallback=document.createElement('div');
     fallback.className='hidden flex h-48 items-end bg-gradient-to-br from-blue-700 via-sky-500 to-cyan-300 p-6';
     fallback.textContent='CloudCareHost';img.after(fallback);
     img.onerror=new Function(handler);
     if(img.complete&&!img.naturalWidth) img.onerror();
    });
   },handler);
  }
  await page.evaluate(() => document.querySelectorAll('img').forEach(img => img.loading = 'eager'));
  await page.waitForTimeout(2500);
  await page.evaluate(() => document.querySelectorAll('img').forEach(img => img.loading = 'eager'));
  await page.waitForFunction(() => [...document.images].every(img => img.complete), undefined, { timeout: 10000 }).catch(() => {});
  if(process.env.CCH_PREVIEW==='1') await page.evaluate(() => document.querySelector('main')?.classList.add('cch-public-content'));
  if(process.env.CCH_PREVIEW==='1') await page.addStyleTag({content:fs.readFileSync(root+'/public/css/mobile-responsive.css','utf8')});
  for(const width of [320,375,390,768,1024,1440]){
   await page.setViewportSize({width,height:900});await page.waitForTimeout(100);
   const data=await page.evaluate(()=>{
    const vw=innerWidth;
    const visible=el=>{const s=getComputedStyle(el),r=el.getBoundingClientRect();return r.width>0&&r.height>0&&s.display!=='none'&&s.visibility!=='hidden';};
    const label=el=>el.tagName.toLowerCase()+'#'+el.id+'.'+String(el.className).slice(0,130);
    const overflow=[...document.querySelectorAll('header *, main *, footer *')].filter(visible).filter(el=>{
     const r=el.getBoundingClientRect();if(r.left>=-2&&r.right<=vw+2)return false;
     for(let p=el.parentElement;p&&p!==document.body;p=p.parentElement){const s=getComputedStyle(p);if(['auto','scroll','hidden','clip'].includes(s.overflowX))return false;}
     return true;
    }).slice(0,12).map(el=>({el:label(el),left:Math.round(el.getBoundingClientRect().left),right:Math.round(el.getBoundingClientRect().right)}));
    const images=[...document.querySelectorAll('main img')].filter(visible).map(el=>{const r=el.getBoundingClientRect();return {el:label(el),src:el.getAttribute('src'),loaded:el.complete&&el.naturalWidth>0,complete:el.complete,width:Math.round(r.width),height:Math.round(r.height),fit:getComputedStyle(el).objectFit};});
    return {viewport:vw,documentWidth:document.documentElement.scrollWidth,overflow,images:images.filter(i=>!i.loaded||i.width>vw||i.fit==='cover')};
   });results.push({path,status:response.status(),width,...data});
  }
  await page.setViewportSize({width:375,height:900});
  const toggle=page.locator('#mobileMenuButton');
  if(await toggle.count() && await toggle.isVisible()) {
   await toggle.click();await page.waitForTimeout(400);
   const menu=await page.locator('#mobileMenu').boundingBox();
   if(!menu||menu.x < -2 || menu.x+menu.width>377) results.push({path,error:'Open mobile menu exceeds viewport'});
   await toggle.click();
  }
  if(process.env.CCH_SCREENSHOTS==='1') {await page.setViewportSize({width:375,height:900});await page.screenshot({path:'/tmp/cch-mobile-'+(path.replaceAll('/','-')||'home')+'.png',fullPage:true});}
  console.log(path,results.filter(r=>r.path===path).map(r=>`${r.width}:${r.overflow.length}/${r.images.length}`).join(' '));
 }catch(e){results.push({path,error:e.message});console.log(path,'ERROR',e.message.slice(0,150));}
 await page.close();
}
const report=process.env.CCH_REPORT || os.tmpdir()+'/cch-mobile-layout.json';
fs.writeFileSync(report,JSON.stringify(results,null,2));
console.log('Report:',report);
await browser.close();
if (results.some(result => result.error || result.status !== 200 || result.overflow?.length || result.documentWidth > result.width + 2)) process.exitCode=1;
