import {readFileSync} from 'node:fs';
import {runInNewContext} from 'node:vm';
import test from 'node:test';
import assert from 'node:assert/strict';
const script=readFileSync(new URL('../../public/js/public-page-contrast.js',import.meta.url),'utf8');
function check({color,backgroundColor,backgroundImage='none'}) {
 const values=new Map();
 const element={childNodes:[{nodeType:3,textContent:'Readable text'}],parentElement:null,
  matches:()=>false,closest:()=>null,getClientRects:()=>[{}],classList:{add(){}},
  style:{getPropertyValue:k=>values.get(k)||'',getPropertyPriority:()=>'',setProperty:(k,v)=>values.set(k,v),removeProperty:k=>values.delete(k)}};
 const listeners={};
 runInNewContext(script,{document:{querySelector:()=>element,querySelectorAll:()=>[element]},
  getComputedStyle:()=>({color:values.get('color')||color,backgroundColor,backgroundImage,fontSize:'16px',fontWeight:'400',visibility:'visible'}),
  window:{addEventListener:(name,fn)=>listeners[name]=fn},requestAnimationFrame:fn=>{fn();return 1;},cancelAnimationFrame(){},MutationObserver:class{observe(){}}});
 listeners.resize();
 return values.get('color')||color;
}
test('uses dark text on pale Tailwind OKLCH backgrounds after a resize',()=>{
 assert.equal(check({color:'rgb(255, 255, 255)',backgroundColor:'oklch(0.971 0.013 17.38)'}),'#1e293b');
});
test('keeps text light on dark panels and dark OKLAB gradients',()=>{
 assert.equal(check({color:'rgb(30, 41, 59)',backgroundColor:'rgb(15, 23, 42)'}),'#f8fafc');
 assert.equal(check({color:'rgb(30, 41, 59)',backgroundColor:'oklch(0.205 0 none)'}),'#f8fafc');
 assert.equal(check({color:'rgb(30, 41, 59)',backgroundColor:'rgba(0, 0, 0, 0)',backgroundImage:'linear-gradient(oklab(0.3 0 0), oklch(0.4 0.05 250))'}),'#f8fafc');
});
test('preserves an existing readable brand color',()=>{
 assert.equal(check({color:'oklch(0.45 0.1 250)',backgroundColor:'rgb(255, 255, 255)'}),'oklch(0.45 0.1 250)');
});
