#!/usr/bin/env python3
"""Real local browser/HTTP requests with a SYNTHETIC Google transport, never Google."""
from pathlib import Path
import http.server,threading,subprocess,tempfile,json,re,html
root=Path(__file__).resolve().parents[1]
core=(root.parent/'jooim_cookie_banner/views/js/consent-core.js').read_text()
front=(root/'views/js/front.js').read_text()
seen=[]
setup='''
window.__scripts=[];let state='denied';window.dataLayer=[];
const nativePush=dataLayer.push.bind(dataLayer);dataLayer.push=function(command){nativePush(command);if(command[0]==='consent')state=command[2].analytics_storage;if(command[0]==='event'&&state==='granted'&&window['ga-disable-G-SYNTHETIC1']!==true)fetch('/g/collect?en='+encodeURIComponent(command[1]));};
const nativeAppend=document.head.appendChild.bind(document.head);document.head.appendChild=function(node){if(node.src&&node.src.startsWith('https://www.googletagmanager.com/')){__scripts.push(node.src);return node;}return nativeAppend(node);};
'''
checks='''
window.addEventListener('load',async()=>{try{
let n=0;const check=(v,m)=>{n++;if(!v)throw Error(m)};const wait=()=>new Promise(r=>setTimeout(r,100));const events=async()=>await (await fetch('/observed')).json();
const a=JooboxConsent,g=jooboxGa4;
if(sessionStorage.getItem('synthetic-lifecycle-stage')){
 await wait();let e=await events();check(a.allowed('analytics'),'Saved consent restored after real reload');check(e.filter(x=>x==='purchase').length===1,'Purchase dedup after real reload');check(e.filter(x=>x==='page_view').length===2,'One page_view per real page');
 document.getElementById('result').textContent=JSON.stringify({pass:true,checks:n,transport:'synthetic-local-http',events:e});return;
}
check((await events()).length===0&&__scripts.length===0,'Unknown Basic: no vendor loading or collect');
a.choose({});g.event('view_item',{items:[]});await wait();check((await events()).length===0,'Initial rejection: no collect');
a.choose({analytics:true});await wait();
// Explicit rejection discarded the preloaded purchase; a newly authorized transaction is separate.
g.event('purchase',{currency:'EUR',value:10,transaction_id:'synthetic-1',items:[{item_id:'1',price:10,quantity:1}]});await wait();
check((await events()).filter(x=>x==='purchase').length===1,'Authorized purchase delivered once to local sink');
for(let i=0;i<3;i++){
 a.withdraw();let size=(await events()).length;g.event('view_item',{items:[]});await wait();check((await events()).length===size,'Withdrawal blocks new collect');
 a.choose({analytics:true});g.event('view_item',{currency:'EUR',value:10,items:[{item_id:'1',price:10,quantity:1}]});g.event('purchase',{currency:'EUR',transaction_id:'synthetic-1',items:[]});await wait();
 check((await events()).filter(x=>x==='purchase').length===1,'Regrant never duplicates purchase');
}
g.beginCheckout();g.beginCheckout();await wait();
let e=await events();check(e.filter(x=>x==='begin_checkout').length===1,'Confirmed adapter checkout emits once');check(e.filter(x=>x==='page_view').length===1,'Repeated consent notifications never duplicate page_view');check(__scripts.length===1,'Google loader requested only once');
sessionStorage.setItem('synthetic-lifecycle-stage','1');location.reload();
}catch(e){document.getElementById('result').textContent=JSON.stringify({pass:false,error:e.message})}});
'''
cfg={'id':'G-SYNTHETIC1','shop':1,'cmpExpected':True,'debug':True,'endpoint':'/cart','cart':{'currency':'EUR','value':10,'items':[{'item_id':'1','price':10,'quantity':1}]},'events':[{'name':'purchase','params':{'currency':'EUR','transaction_id':'synthetic-1','items':[]}}]}
body='<!doctype html><meta charset="utf-8"><script>'+setup+'</script><script data-joo-shop="1" data-joo-path="/" data-joo-revision="1">'+core+'</script><script type="application/json" id="joobox-ga4-config">'+json.dumps(cfg)+'</script><script>'+front+'</script><pre id="result"></pre><script>'+checks+'</script>'
class Handler(http.server.BaseHTTPRequestHandler):
 def log_message(self,*args):pass
 def do_GET(self):
  if self.path.startswith('/g/collect?en='):
   from urllib.parse import parse_qs,urlsplit
   seen.append(parse_qs(urlsplit(self.path).query)['en'][0]);content=b'{}';kind='application/json'
  elif self.path=='/observed':content=json.dumps(seen).encode();kind='application/json'
  elif self.path=='/cart':content=json.dumps(cfg['cart']).encode();kind='application/json'
  else:content=body.encode();kind='text/html; charset=utf-8'
  self.send_response(200);self.send_header('Content-Type',kind);self.send_header('Cache-Control','no-store');self.end_headers();self.wfile.write(content)
server=http.server.HTTPServer(('127.0.0.1',0),Handler);threading.Thread(target=server.serve_forever,daemon=True).start()
try:
 with tempfile.TemporaryDirectory(prefix='jooim-consent-browser-') as profile:
  run=subprocess.run(['/Applications/Google Chrome.app/Contents/MacOS/Google Chrome','--headless','--no-sandbox','--no-first-run','--disable-background-networking','--user-data-dir='+profile,'--virtual-time-budget=8000','--dump-dom','http://127.0.0.1:'+str(server.server_port)+'/'],stdout=subprocess.PIPE,stderr=subprocess.PIPE,universal_newlines=True,timeout=50)
  match=re.search(r'<pre id="result">(.*?)</pre>',run.stdout);result=json.loads(html.unescape(match.group(1))) if match and match.group(1) else {'pass':False,'error':'No browser result'}
  print(json.dumps(result));assert result['pass'],result
finally:server.shutdown();server.server_close()
