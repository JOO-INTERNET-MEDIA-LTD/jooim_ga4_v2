/* macOS JavaScriptCore contract runner; no browser/network required. */
ObjC.import('Foundation');
function run(argv) {
  var source = $.NSString.stringWithContentsOfFileEncodingError(argv[0], $.NSUTF8StringEncoding, null).js;
  var total = 0;
  function check(ok, name) { total++; if (!ok) throw new Error(name); }
  function environment(options) {
    options = options || {};
    var appended = [], listeners = {}, theme = {}, memory = {}, next = {currency:'EUR', value:0, items:[]}, requests = 0, lastRequestOptions = null, identityRequests = 0;
    var cfg = {id:'G-ABCD123456', shop:1, debug:false, cart:next, events:[], endpoint:'/module/jooim_ga4_v2/cart'};
    if(options.identity)cfg.identity=options.identity;
    var document = {readyState:'complete', referrer:'https://example.org/path?private=value', head:{appendChild:function(x){appended.push(x);}}, createElement:function(){return {};}, getElementById:function(){return {textContent:JSON.stringify(cfg)};}, querySelectorAll:function(){if(options.noPurchase)return [];return [{textContent:JSON.stringify({name:'purchase',identityOrder:55,params:{transaction_id:'1-5',currency:'EUR',value:10,items:[{item_id:'7',quantity:1,price:10}]}})}];}, addEventListener:function(name,fn){listeners[name]=fn;}};
    var window = {location:{href:'https://shop.test/confirmation?key=private#fragment'},addEventListener:function(name,fn){listeners[name]=fn;},prestashop:{on:function(name,fn){theme[name]=fn;}}};
    if (options.cmp) { cfg.cmpExpected = true; window.JooboxConsent = options.cmp; }
    if (options.expected) cfg.cmpExpected = true;
    var navigator = {doNotTrack:options.dnt?'1':'0',globalPrivacyControl:!!options.gpc};
    var sessionStorage = {getItem:function(k){if(options.storageError)throw new Error('unavailable'); return memory[k];},setItem:function(k,v){if(options.storageError)throw new Error('unavailable');memory[k]=v;}};
    function URL(value) { var match = String(value).match(/^(https?:\/\/[^/]+)([^?#]*)/); if(!match)throw new Error('URL'); this.origin=match[1];this.pathname=match[2]||'/'; }
    var Promise = {resolve:function(){return resolved();}};
    function fetch(url, requestOptions) { requests++; lastRequestOptions = requestOptions; if(url==='/identity'){identityRequests++;return resolved({ok:!options.identityFailure,json:function(){return options.identityPayload || {user_id:'a'.repeat(64),user_data:{sha256_email_address:'b'.repeat(64)}};}});} return resolved({ok:true,json:function(){return next;}}); }
    // Use a thenable-aware test promise for the fetch response/json chain.
    function resolved(value) { if(value && value.then)return value; return {then:function(fn){try{return resolved(fn(value));}catch(e){return rejected(e);}},catch:function(){return this;}}; }
    function rejected(error) { return {then:function(){return this;},catch:function(fn){try{return resolved(fn(error));}catch(e){return rejected(e);}}}; }
    (new Function('window','document','navigator','sessionStorage','URL','Promise','fetch',source))(window,document,navigator,sessionStorage,URL,Promise,fetch);
    return {window:window,appended:appended,listeners:listeners,theme:theme,memory:memory,setCart:function(value){next=value;},requests:function(){return requests;},requestOptions:function(){return lastRequestOptions;},identityRequests:function(){return identityRequests;}};
  }
  var env=environment();
  check(env.appended.length===0 && env.window.dataLayer.length===0 && env.requests()===0,'No tag, pings or cart requests before consent');
  env.window.jooboxGa4.setConsent({analytics_storage:'denied'});
  check(env.appended.length===0,'Denied stays blocked');
  env.window.jooboxGa4.setConsent({analytics_storage:'granted'});
  check(env.appended.length===1,'Tag loads once after consent');
  check(env.requestOptions().headers.Accept==='application/json','Cart fetch explicitly requests JSON');
  var commands=env.window.dataLayer;
  check(commands[0][0]==='consent'&&commands[0][1]==='default'&&commands[0][2].analytics_storage==='denied','Default consent before config');
  function events(name) { return commands.filter(function(x){return x[0]==='event'&&x[1]===name;}); }
  check(events('page_view').length===1&&events('purchase').length===0,'Explicit legacy denial discards preloaded purchase');
  env.window.jooboxGa4.event('purchase',{transaction_id:'1-5',items:[]});
  check(events('purchase').length===1,'Newly authorized purchase can be sent');
  check(events('page_view')[0][2].page_location==='https://shop.test/confirmation','Remove query and fragment');
  check(events('page_view')[0][2].page_referrer==='https://example.org/path','Remove referrer query');
  env.window.jooboxGa4.event('purchase',{transaction_id:'1-5',items:[]});
  check(events('purchase').length===1,'Deduplicate purchase');
  env.window.jooboxGa4.event('view_item',{items:[{item_id:'8',email:'excluded'}],email:'excluded',value:1});
  check(!events('view_item')[0][2].email&&!events('view_item')[0][2].items[0].email,'Whitelist excludes customer fields');
  env.setCart({currency:'EUR',value:20,items:[{item_id:'7',item_variant:'0',quantity:2,price:10}]});
  env.theme.updatedCart();
  check(events('add_to_cart').length===1 && events('add_to_cart')[0][2].value===20,'Cart quantity delta');
  env.setCart({currency:'EUR',value:10,items:[{item_id:'7',item_variant:'0',quantity:1,price:10}]});
  env.theme.updatedCart();
  check(events('remove_from_cart').length===1&&events('remove_from_cart')[0][2].items[0].quantity===1,'Removal delta');
  env.window.jooboxGa4.setConsent({analytics_storage:'denied'});
  var length=commands.length,requestCount=env.requests();
  env.theme.updatedCart();
  env.window.jooboxGa4.event('view_item',{items:[]});
  check(commands.length===length&&env.requests()===requestCount,'Revocation blocks custom events and cart requests');
  env.window.jooboxGa4.setConsent({analytics_storage:'granted'});
  check(env.appended.length===1&&events('page_view').length===1,'Regrant does not duplicate tag or page');
  ['dnt','gpc'].forEach(function(key){var opt={};opt[key]=true;var e=environment(opt);e.window.jooboxGa4.setConsent({analytics_storage:'granted'});check(e.appended.length===0,key+' blocks tag');});
  var deniedStorage=environment({storageError:true});deniedStorage.window.jooboxGa4.setConsent({analytics_storage:'granted'});
  check(deniedStorage.appended.length===1,'Storage denial does not break tracking');
  var current={analytics_storage:'denied',ad_storage:'denied',ad_user_data:'denied',ad_personalization:'denied'};
  var bridge={version:'2.0',settings:{mode:'basic',gtm:''},googleState:function(){return current;}};
  var basic=environment({cmp:bridge});
  basic.window.jooboxGa4.setConsent({analytics_storage:'granted'});
  check(basic.appended.length===0,'CMP denial overrides external grant');
  current.analytics_storage='granted';basic.listeners['joobox:consent-ready']();
  check(basic.appended.length===1,'CMP grant starts direct tag automatically');
  check(!basic.window.dataLayer.some(function(c){return c[0]==='consent';}),'CMP owns consent commands');
  current.analytics_storage='denied';bridge.settings.mode='advanced';
  var advanced=environment({cmp:bridge});check(advanced.appended.length===1&&advanced.requests()===0,'Advanced without cart snapshots');
  bridge.settings.gtm='GTM-TEST123';
  var gtm=environment({cmp:bridge});
  check(gtm.appended.length===0&&gtm.window.dataLayer.some(function(c){return c.event==='page_view';}),'GTM receives events without direct loader');
  var missing=environment({expected:true});missing.window.jooboxGa4.setConsent({analytics_storage:'granted'});
  check(missing.appended.length===0,'Missing active CMP fails closed');
  var malformed=environment();malformed.window.jooboxGa4.setConsent({analytics_storage:'granted'});
  malformed.window.JooboxConsent={version:'unsupported'};
  var size=malformed.window.dataLayer.length;
  malformed.window.jooboxGa4.event('view_item',{items:[]});
  check(malformed.window.dataLayer.length===size,'Malformed authority blocks previously granted legacy integration immediately');
  var custom=environment({cmp:{version:'2.0',settings:{mode:'basic',gtm:'',googleOwner:'ga4'},googleState:function(){return {analytics_storage:'granted'};}}});
  check(custom.window.dataLayer.some(function(c){return c[0]==='consent'&&c[1]==='default';}),'Custom provider assigns Google defaults to GA4');
  var noOwner=environment({cmp:{version:'2.0',settings:{mode:'advanced',gtm:'',googleOwner:'disabled'},googleState:function(){return {analytics_storage:'denied'};}}});
  check(noOwner.appended.length===0,'Advanced cannot preload without its native Google signal owner');
  var conflict=environment({cmp:{version:'2.0',settings:{mode:'advanced',gtm:'',googleOwner:'joobox'},googleState:function(){return {analytics_storage:'denied'};},diagnostics:function(){return {conflict:true};}}});
  check(conflict.appended.length===0,'Conflicting source cannot use Advanced exception');
  env.window.jooboxGa4.event('view_item',{items:[{item_id:'8',item_category:'Tools',item_category2:'Hand tools',item_category3:'Sets',item_category4:'Home',item_category5:'Small'}]});
  check(events('view_item').some(function(c){return c[2].items[0]&&c[2].items[0].item_category5==='Small';}),'All five GA4 category levels retained');
  var identityConfig={userId:true,enhanced:true,endpoint:'/identity'};
  var opted=environment({identity:identityConfig});
  check(opted.identityRequests()===0,'No identifier fetch before consent');
  opted.window.jooboxGa4.setConsent({analytics_storage:'granted',ad_user_data:'denied'});
  check(opted.identityRequests()===0,'Analytics alone never fetches identifiers');
  var both=environment({identity:identityConfig});
  both.window.jooboxGa4.setConsent({analytics_storage:'granted',ad_user_data:'granted'});
  check(both.identityRequests()===1,'Explicit identifier options and both consents fetch once');
  var bi=both.window.dataLayer;
  var idConfig=bi.findIndex(function(c){return c[0]==='config'&&c[2].user_id==='a'.repeat(64);});
  var firstPage=bi.findIndex(function(c){return c[0]==='event'&&c[1]==='page_view';});
  check(idConfig>=0&&idConfig<firstPage,'User-ID configured before first page event');
  var purchase=bi.filter(function(c){return c[0]==='event'&&c[1]==='purchase';});
  check(purchase.length===1&&purchase[0][2].user_data.sha256_email_address==='b'.repeat(64),'Enhanced purchase carries only normalized server hash');
  both.window.jooboxGa4.event('view_item',{items:[],user_data:{email:'excluded'}});
  check(!bi[bi.length-1][2].user_data,'No enhanced fields on other ecommerce events');
  both.window.jooboxGa4.setConsent({analytics_storage:'granted',ad_user_data:'denied'});
  check(bi.some(function(c,i){return i>firstPage&&c[0]==='config'&&c[2].user_id===null;}),'Advertising-data withdrawal clears configured User-ID');
  var failedId=environment({identity:identityConfig,identityFailure:true});
  failedId.window.jooboxGa4.setConsent({analytics_storage:'granted',ad_user_data:'granted'});
  check(failedId.window.dataLayer.some(function(c){return c[0]==='event'&&c[1]==='purchase'&&!c[2].user_data;}),'Identifier endpoint failure keeps anonymous purchase working');
  var guestId=environment({identity:identityConfig,identityPayload:{user_id:null,user_data:{sha256_email_address:'b'.repeat(64)}}});
  guestId.window.jooboxGa4.setConsent({analytics_storage:'granted',ad_user_data:'granted'});
  check(!guestId.window.dataLayer.some(function(c){return c[0]==='config'&&typeof c[2].user_id==='string';}),'Guest purchase never receives a User-ID');
  var gtmState={analytics_storage:'granted',ad_user_data:'granted'};
  var gtmIdentity=environment({identity:identityConfig,cmp:{version:'2.0',settings:{mode:'basic',gtm:'GTM-TEST123'},googleState:function(){return gtmState;}}});
  var dl=gtmIdentity.window.dataLayer;
  check(dl.findIndex(function(c){return c.event==='jooim_ga4_identity';})<dl.findIndex(function(c){return c.event==='purchase';}),'GTM identity configuration trigger precedes purchase');
  var gp=dl.findIndex(function(c){return c.event==='purchase';});
  check(dl[gp].user_data.sha256_email_address==='b'.repeat(64)&&dl[gp+1].user_data===null,'GTM user data is scoped to purchase and immediately cleared');
  var noPurchase=environment({identity:identityConfig,noPurchase:true});
  noPurchase.window.jooboxGa4.setConsent({analytics_storage:'granted',ad_user_data:'granted'});
  check(noPurchase.requestOptions().headers['X-Jooim-Order']==='0','Email data not requested on non-purchase pages');
  return 'PASS '+total+' JavaScriptCore assertions';
}
