/* Recheck text when dynamic prices render or the viewport changes. */
(() => {
 const scope = document.querySelector('.cch-public-content');
 if (!scope) return;
 const originals = new WeakMap();
 const parse = value => {
  const v=value.replace(/\bnone\b/g,'0').match(/[\d.-]+/g)?.map(Number);
  if (!v || v.length<3) return null;
  if (value.startsWith('okl')) {
   const [L,x,y]=v;
   const a=value.startsWith('oklch')?x*Math.cos(y*Math.PI/180):x;
   const b=value.startsWith('oklch')?x*Math.sin(y*Math.PI/180):y;
   const l=(L+.3963377774*a+.2158037573*b)**3;
   const m=(L-.1055613458*a-.0638541728*b)**3;
   const z=(L-.0894841775*a-1.291485548*b)**3;
   const channels=[4.0767416621*l-3.3077115913*m+.2309699292*z,-1.2684380046*l+2.6097574011*m-.3413193965*z,-.0041960863*l-.7034186147*m+1.707614701*z];
   return [...channels.map(c=>Math.max(0,Math.min(1,c<=.0031308?12.92*c:1.055*Math.max(0,c)**(1/2.4)-.055))*255),v[3]??1];
  }
  if (value.startsWith('rgb')) return [...v.slice(0,3),v[3]??1];
  return null;
 };
 const blend = (a,b) => a.slice(0,3).map((c,i) => c*a[3]+b[i]*(1-a[3]));
 const luminance = a => a.slice(0,3).reduce((sum,c,i) => {
  c/=255; return sum+(c<=.04045?c/12.92:((c+.055)/1.055)**2.4)*[.2126,.7152,.0722][i];
 },0);
 const ratio = (a,b) => {const x=luminance(a),y=luminance(b);return (Math.max(x,y)+.05)/(Math.min(x,y)+.05);};
 let frame;
 function apply() {
  const cache = new WeakMap();
  function background(el) {
   if (!el) return [[255,255,255]];
   if (cache.has(el)) return cache.get(el);
   const c=parse(getComputedStyle(el).backgroundColor)||[0,0,0,0];
   const parent=c[3]===1?[[255,255,255]]:background(el.parentElement);
   const base=parent.map(b=>c[3]===1?c.slice(0,3):blend(c,b));
   const stops=[...getComputedStyle(el).backgroundImage.matchAll(/(?:rgba?|oklch|oklab)\([^)]*\)/g)].map(m=>parse(m[0])).filter(Boolean);
   const bg=stops.length?stops.flatMap(stop=>base.map(b=>blend(stop,b))):base;
   cache.set(el,bg);return bg;
  }
  document.querySelectorAll('.cch-public-content *, .site-header *, footer *').forEach(el => {
   if (![...el.childNodes].some(n=>n.nodeType===3&&n.textContent.trim())) return;
   if (el.matches('script,style,i,[class*="fa-"],pre,code,kbd,samp')||el.closest('pre,code,svg')) return;
   if (originals.has(el)) {el.classList.add('cch-contrast-adjusted');const o=originals.get(el);if(o.value)el.style.setProperty('color',o.value,o.priority);else el.style.removeProperty('color');}
   // Preserve the requested white label on solid brand-blue buttons, including nested spans.
   const button=el.closest('a,button,[role="button"],input[type="submit"]');
   const buttonColor=button?parse(getComputedStyle(button).backgroundColor):null;
   const badge=el.closest('.discount-badge,.plan-card > .absolute.top-0 span');
   if(badge || (buttonColor && buttonColor[3]===1 && buttonColor[0]<60 && buttonColor[1]>=80 && buttonColor[1]<=200 && buttonColor[2]>150 && buttonColor[2]>buttonColor[1]+25)) {
    if(!originals.has(el))originals.set(el,{value:el.style.getPropertyValue('color'),priority:el.style.getPropertyPriority('color')});
    el.classList.add('cch-contrast-adjusted');el.style.setProperty('color','#fff','important');return;
   }
   const s=getComputedStyle(el),color=parse(s.color);
   if (!el.getClientRects().length||s.visibility==='hidden'||s.webkitTextFillColor==='transparent'||!color||color[3]===0) return;
   const bg=background(el),large=parseFloat(s.fontSize)>=24||(parseFloat(s.fontSize)>=18.66&&Number(s.fontWeight)>=700);
   const contrast=value=>Math.min(...bg.map(b=>ratio(blend(value,b),b)));
   if (contrast(color)>=(large?3:4.5)) return;
   if (!originals.has(el)) originals.set(el,{value:el.style.getPropertyValue('color'),priority:el.style.getPropertyPriority('color')});
   el.classList.add('cch-contrast-adjusted');
   el.style.setProperty('color',contrast([30,41,59,1])>contrast([248,250,252,1])?'#1e293b':'#f8fafc','important');
  });
 }
 const schedule=()=>{cancelAnimationFrame(frame);frame=requestAnimationFrame(apply);};
 schedule();window.addEventListener('load',schedule,{once:true});window.addEventListener('resize',schedule,{passive:true});
 document.fonts?.ready.then(schedule);
 // Recheck the final background after billing-tab and hover transitions finish.
 document.addEventListener?.('transitionend',event=>{if(event.propertyName==='background-color')schedule();},true);
 document.addEventListener?.('focusin',schedule,true);
 document.addEventListener?.('pointerover',schedule,{passive:true});
 new MutationObserver(records=>{
  const clean=value=>(value||'').replace(/\bcch-contrast-adjusted\b/g,'').trim();
  if(records.some(record=>record.type==='childList'||record.attributeName!=='class'||clean(record.oldValue)!==clean(record.target.getAttribute('class'))))schedule();
 }).observe(scope,{childList:true,subtree:true,attributes:true,attributeOldValue:true,attributeFilter:['class','aria-pressed','open']});
})();
