#!/usr/bin/env python3
"""Actual cart controller through a native-constructor routing double on loopback."""
from pathlib import Path
import socket,subprocess,time,urllib.request,urllib.error,json
root=Path(__file__).resolve().parents[1]
with socket.socket() as sock:
 sock.bind(('127.0.0.1',0));port=sock.getsockname()[1]
server=subprocess.Popen(['php','-S','127.0.0.1:'+str(port),str(root/'tests/fixtures/cart-router.php')],cwd=root,stdout=subprocess.DEVNULL,stderr=subprocess.DEVNULL)
def request(path='',headers=None):
 req=urllib.request.Request('http://127.0.0.1:'+str(port)+'/module/jooim_ga4_v2/cart'+path,headers=headers or {})
 try:res=urllib.request.urlopen(req,timeout=5)
 except urllib.error.HTTPError as error:res=error
 return res.status,res.headers,res.read()
try:
 for attempt in range(60):
  try:request();break
  except urllib.error.URLError:time.sleep(.05)
 count=0
 for headers in [{},{'Accept':'*/*'},{'Accept':'application/json'},{'Accept':'text/html'},{'Origin':'https://shop.test'}]:
  status,meta,body=request(headers=headers)
  assert status==200,(status,body[:200])
  data=json.loads(body);assert data['value']==20.5 and data['items'][0]['quantity']==2
  assert meta['Content-Type']=='application/json; charset=utf-8' and meta['Cache-Control']=='private, no-store'
  assert b'<html' not in body;count+=1
 for scenario in ['empty','foreign']:
  status,meta,body=request('?fixture='+scenario);data=json.loads(body)
  assert status==200 and data['items']==[] and data['value']==0;count+=1
 for path,headers in [('?fixture=disabled',{}),('',{'Origin':'https://foreign.test'}),('',{'Sec-Fetch-Site':'cross-site'})]:
  status,meta,body=request(path,headers);assert status==403 and body==b'{}';count+=1
 print('PASS '+str(count)+' HTTP cases: old/default fetch, JSON/HTML Accept, same-origin, no theme rendering, empty/foreign cart, disabled and cross-origin denial')
finally:
 server.terminate();server.wait(timeout=5)
