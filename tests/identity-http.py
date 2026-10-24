#!/usr/bin/env python3
from pathlib import Path
import subprocess,socket,time,urllib.request,urllib.error,json
root=Path(__file__).resolve().parents[1]
with socket.socket() as s:s.bind(('127.0.0.1',0));port=s.getsockname()[1]
server=subprocess.Popen(['php','-S','127.0.0.1:'+str(port),str(root/'tests/fixtures/identity-router.php')],cwd=root,stdout=subprocess.DEVNULL,stderr=subprocess.DEVNULL)
base={'X-Jooim-Analytics':'granted','X-Jooim-Ad-User-Data':'granted','X-Jooim-Order':'55','Accept':'application/json'}
def request(path='',headers=None,method='GET'):
 req=urllib.request.Request('http://127.0.0.1:'+str(port)+'/identity'+path,headers=base if headers is None else headers,method=method)
 try:r=urllib.request.urlopen(req,timeout=5)
 except urllib.error.HTTPError as e:r=e
 return r.status,r.headers,r.read()
try:
 for _ in range(60):
  try:request();break
  except urllib.error.URLError:time.sleep(.05)
 status,headers,body=request();data=json.loads(body)
 assert status==200 and len(data['user_id'])==64 and len(data['user_data']['sha256_email_address'])==64
 assert b'@' not in body and b'Test.Example' not in body
 assert 'no-store' in headers['Cache-Control'] and headers['Vary']=='Cookie'
 cases=1
 for path,h,method,expected in [('',{},'GET',403),('',dict(base,Origin='https://foreign.test'),'GET',403),('',dict(base,DNT='1'),'GET',403),('',dict(base,**{'Sec-GPC':'1'}),'GET',403),('',dict(base,**{'Sec-Fetch-Site':'cross-site'}),'GET',403),('?id_shop=2',base,'GET',403),('',base,'POST',403),('',dict(base,**{'X-Jooim-Order':'['}),'GET',400),('',dict(base,**{'X-Jooim-Ad-User-Data':'denied'}),'GET',403)]:
  status,meta,body=request(path,h,method);assert status==expected and body==b'{}',(path,method,status,expected);cases+=1
 for order in ['0','56','57']:
  status,meta,body=request(headers=dict(base,**{'X-Jooim-Order':order}));assert status==200 and json.loads(body)['user_data'] is None;cases+=1
 status,meta,body=request('?fixture=guest');assert json.loads(body)['user_id'] is None and json.loads(body)['user_data'] is not None;cases+=1
 status,meta,body=request('?fixture=anonymous');assert json.loads(body)=={'user_id':None,'user_data':None};cases+=1
 print('PASS '+str(cases)+' private identifier HTTP cases: session/shop/order ownership, consent-intent headers, origin, DNT/GPC, guests, no raw email and no-store')
finally:server.terminate();server.wait(timeout=5)
