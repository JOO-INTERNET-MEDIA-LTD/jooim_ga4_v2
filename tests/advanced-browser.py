#!/usr/bin/env python3
from pathlib import Path
import subprocess,tempfile,json,re,html
root=Path(__file__).resolve().parents[1]
subprocess.run(['php','tests/admin-preview.php'],cwd=root,check=True)
source=(root/'views/js/front.js').read_text()
admin=(root/'docs/advanced-admin-preview.html').read_text()
script='''
window.addEventListener('load',async()=>{try{
let count=0;const check=(v,n)=>{count++;if(!v)throw Error(n)};
let tabs=[...document.querySelectorAll('[data-ga4-tab]')],panels=[...document.querySelectorAll('[data-ga4-panel]')];
check(tabs.length===4&&tabs.every(t=>t.tagName==='A'),'Four real fallback tab links');
check(tabs.map(t=>t.textContent).join('|')==='Meranie|Objednávky|Pokročilé|Manuál','Localized tabs');
check(panels.filter(p=>!p.hidden).length===1,'One active tab');tabs[1].click();check(!panels[1].hidden,'Orders opens');
check(document.querySelector('[name=min_order_id]').closest('[data-ga4-panel]')===panels[1],'Order controls grouped');
tabs[1].dispatchEvent(new KeyboardEvent('keydown',{key:'ArrowRight',bubbles:true}));check(!panels[2].hidden,'Keyboard opens Advanced');
check(document.querySelector('[name=user_id][type=checkbox]').closest('[data-ga4-panel]')===panels[2],'Optional identifiers grouped');
check(document.querySelector('[name=ga4_tab]').value==='advanced','POST state');
check(!document.querySelector('form form'),'No nested forms');
check(getComputedStyle(tabs[0]).borderRadius==='0px','Underlined navigation');
check(document.documentElement.scrollWidth<=innerWidth,'No horizontal overflow');
tabs[3].click();check(!panels[3].hidden&&panels[3].querySelector('h3').textContent==='Manuál','Localized Manual opens');check(panels[3].querySelectorAll('h4').length===15,'Complete Manual');check(document.querySelector('.jb-actions').hidden,'Save action hidden in read-only Manual');
document.getElementById('result').textContent=JSON.stringify({pass:true,checks:count});
}catch(e){document.getElementById('result').textContent=JSON.stringify({pass:false,error:e.message})}});
'''
front='''
const state={analytics_storage:'denied',ad_user_data:'denied',ad_storage:'denied',ad_personalization:'denied'};
window.JooboxConsent={version:'2.0',settings:{mode:'basic',gtm:MODE==='gtm'?'GTM-TEST':''},googleState:()=>state};
let resolveIdentity,requests=0;window.fetch=(url)=>url==='/identity'?(requests++,new Promise(resolve=>{resolveIdentity=resolve})):Promise.resolve({ok:true,json:()=>Promise.resolve({currency:'EUR',value:0,items:[]})});
const append=document.head.appendChild.bind(document.head);document.head.appendChild=function(node){if(node.src&&node.src.startsWith('https://www.googletagmanager.com/'))return node;return append(node)};
'''
frontCheck='''
window.addEventListener('load',async()=>{try{
let count=0;const check=(v,n)=>{count++;if(!v)throw Error(n)};const settle=()=>new Promise(r=>setTimeout(r,30));
check(requests===0,'No identity request before consent');state.analytics_storage='granted';window.jooboxGa4.setConsent();check(requests===0,'Analytics alone insufficient');
// Fresh module instance is not needed: late ad-data grant must safely configure future events.
state.ad_user_data='granted';window.jooboxGa4.setConsent();check(requests===1,'One explicit identity request');
if(MODE==='race'){state.ad_user_data='denied';window.jooboxGa4.setConsent();}
resolveIdentity({ok:true,json:()=>Promise.resolve({user_id:'a'.repeat(64),user_data:{sha256_email_address:'b'.repeat(64)}})});await settle();
const configs=dataLayer.filter(c=>c[0]==='config'&&c[2].user_id==='a'.repeat(64));
if(MODE==='race'){check(configs.length===0,'Stale response cannot restore identifier after withdrawal');check(!dataLayer.some(c=>c.user_id==='a'.repeat(64)),'No stale GTM identifier');}
else if(MODE==='gtm'){check(dataLayer.some(c=>c.user_id==='a'.repeat(64)),'GTM User-ID variable supplied');}
else{check(configs.length===1,'Asynchronous User-ID applied');state.ad_user_data='denied';window.jooboxGa4.setConsent();check(dataLayer.some(c=>c[0]==='config'&&c[2].user_id===null),'Withdrawal clears identifier');}
document.getElementById('result').textContent=JSON.stringify({pass:true,checks:count});
}catch(e){document.getElementById('result').textContent=JSON.stringify({pass:false,error:e.message})}});
'''
chrome='/Applications/Google Chrome.app/Contents/MacOS/Google Chrome'
cases=[]
for width in [1440,390]:cases.append(('admin-'+str(width),width,admin+'<pre id="result"></pre><script>'+script+'</script>'))
for mode in ['allow','race','gtm']:
 cfg={'id':'G-TEST1234','shop':1,'cart':{'items':[],'currency':'EUR'},'events':[],'endpoint':'/cart','cmpExpected':True,'identity':{'userId':True,'enhanced':True,'endpoint':'/identity'}}
 body='<!doctype html><meta charset="utf-8"><script type="application/json" id="joobox-ga4-config">'+json.dumps(cfg)+'</script><pre id="result"></pre><script>'+front.replace('MODE',json.dumps(mode))+source+frontCheck.replace('MODE',json.dumps(mode))+'</script>'
 cases.append((mode,1440,body))
for name,width,body in cases:
 path=root/'docs'/('advanced-browser-'+name+'.html');path.write_text(body)
 with tempfile.TemporaryDirectory(prefix='ga4-browser-') as profile:
  r=subprocess.run([chrome,'--headless','--no-sandbox','--no-first-run','--disable-background-networking','--user-data-dir='+profile,'--window-size='+str(width)+',1400','--virtual-time-budget=2500','--dump-dom',path.as_uri()],capture_output=True,text=True,timeout=50)
  match=re.search(r'<pre id="result">(.*?)</pre>',r.stdout);result=json.loads(html.unescape(match.group(1))) if match else {'pass':False,'error':'No result'}
  print(name,json.dumps(result));assert result['pass']
