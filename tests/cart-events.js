/* JavaScriptCore native-Promise regression suite. Synthetic carts; no network. */
var source=readFile(arguments[0] || 'views/js/front.js'), checks=0;
function check(ok,name){checks++;if(!ok)throw Error(name);}
function item(q,id,variant,custom){var row={item_id:String(id||17),item_variant:String(variant||0),item_name:'Synthetic item',price:0.1,quantity:q};if(custom)row.id_customization=String(custom);return row;}
function snapshot(items){return {currency:'EUR',items:items};}
function notification(items,extra){return Object.assign({reason:{linkAction:'add-to-cart'},resp:{success:true,errors:'',cart:{products:items.map(function(row){return {id_product:row.item_id,id_product_attribute:row.item_variant,id_customization:row.id_customization||0,name:row.item_name,cart_quantity:row.quantity,price_with_reduction_without_tax:row.price};})}}},extra||{});}
function env(initial,options){
 options=options||{};var handlers={},requests=[],next=snapshot(initial||[]),state={analytics_storage:'denied',ad_storage:'denied',ad_user_data:'denied',ad_personalization:'denied'};
 var cfg={id:'G-TEST1234',shop:2,cart:next,events:[{name:'view_item',params:snapshot([item(1)])},{name:'view_cart',params:next},{name:'begin_checkout',params:next}],endpoint:'/cart'};
 if(options.noCheckout)cfg.events=cfg.events.filter(function(e){return e.name!=='begin_checkout';});
 if(options.identity){cfg.identity={userId:true,endpoint:'/identity'};state.ad_user_data='granted';}
 var window={location:{href:'https://synthetic.invalid/product'},addEventListener:function(){},prestashop:{on:function(n,f){handlers[n]=f;}},AbortController:function(){this.signal={};this.abort=function(){this.signal.aborted=true;};}};
 if(options.native){cfg.cmpExpected=true;window.JooboxConsent={version:'2.0',settings:{mode:'basic',googleOwner:'banner'},source:{id:'joobox'},googleState:function(){return state;}};}
 if(options.externalOptOut)window['ga-disable-G-TEST1234']=true;
 var document={readyState:'complete',referrer:'',getElementById:function(){return {textContent:JSON.stringify(cfg)};},querySelectorAll:function(){return [];},createElement:function(){return {};},head:{appendChild:function(){}},addEventListener:function(){}};
 function fetch(url,opts){requests.push(opts);if(options.defer || (options.identity&&url==='/identity'))return new Promise(function(resolve){requests[requests.length-1].resolve=resolve;});return Promise.resolve({ok:true,json:function(){return Promise.resolve(next);}});}
 new Function('window','document','navigator','sessionStorage','URL','fetch',source)(window,document,{}, {getItem:function(){return null;},setItem:function(){}},function(v){this.origin='https://synthetic.invalid';this.pathname='/product';},fetch);
 return {api:window.jooboxGa4,handlers:handlers,requests:requests,state:state,events:function(n){return window.dataLayer.filter(function(c){return c[0]==='event'&&c[1]===n;}).map(function(c){return c[2];});},grant:function(){state.analytics_storage='granted';window.jooboxGa4.setConsent(state);},deny:function(){state.analytics_storage='denied';window.jooboxGa4.setConsent(state);},next:function(v){next=v;},resolve:function(i,v){requests[i].resolve({ok:true,json:function(){return Promise.resolve(v);}});}};
}
async function settle(){for(var i=0;i<30;i++)await Promise.resolve();}
(async function(){
 var e=env();check(e.requests.length===0,'Unknown consent: no cart requests');e.handlers.updateCart(notification([item(1)]));await settle();check(e.events('add_to_cart').length===0,'Unknown consent blocks mutation');
 e.grant();await settle();check(e.events('page_view').length===1,'One explicit page view');['view_item','view_cart','begin_checkout'].forEach(function(n){check(e.events(n).length===1,'Preserve '+n);});
 e.handlers.updateCart(notification([item(1)]));await settle();check(e.events('add_to_cart')[0].items[0].quantity===1,'updateCart only first addition');
 e.handlers.updateCart(notification([item(2)]));await settle();check(e.events('add_to_cart')[1].items[0].quantity===1,'1 to 2 reports delta one');
 e.handlers.updateCart(notification([item(5)]));await settle();check(e.events('add_to_cart')[2].items[0].quantity===3&&e.events('add_to_cart')[2].value===0.3,'Multi-add decimal value');
 var count=e.events('add_to_cart').length;e.next(snapshot([item(5)]));e.handlers.updatedCart();await settle();check(e.events('add_to_cart').length===count,'Both event types deduplicated by state');
 e.handlers.updateCart(notification([item(5)]));await settle();check(e.events('add_to_cart').length===count,'No-op suppressed');
 e.handlers.updateCart(notification([item(6)],{resp:{success:false,errors:['Out of stock']}}));await settle();check(e.events('add_to_cart').length===count,'Failed and stock-limited additions ignored');
 e.handlers.updateCart(notification([item(5),item(1,18)]));await settle();check(e.events('add_to_cart').slice(-1)[0].items[0].item_id==='18','Different product');
 e.handlers.updateCart(notification([item(5),item(1,18),item(2,17,4)]));await settle();check(e.events('add_to_cart').slice(-1)[0].items[0].item_variant==='4','Different combination remains separate');
 e.handlers.updateCart(notification([item(5),item(1,18),item(2,17,4),item(1,17,4,88)]));await settle();check(e.events('add_to_cart').slice(-1)[0].items[0].id_customization==='88','Customization remains separate');
 var rapid=env();rapid.grant();await settle();rapid.handlers.updateCart(notification([item(1)]));rapid.handlers.updateCart(notification([item(2)]));rapid.handlers.updateCart(notification([item(5)]));await settle();check(rapid.events('add_to_cart').map(function(c){return c.items[0].quantity;}).join(',')==='1,1,3','Rapid captured responses retain each delta');
 rapid.handlers.updateCart(notification([item(2)]));await settle();check(rapid.events('remove_from_cart').length===0&&rapid.api.diagnostics().cart.stale===1,'Stale additive snapshot cannot fabricate removal');
 var remove=env([item(2)]);remove.grant();await settle();remove.next(snapshot([item(1)]));remove.handlers.updatedCart();await settle();remove.next(snapshot([]));remove.handlers.updatedCart();await settle();check(remove.events('remove_from_cart').length===2&&remove.events('remove_from_cart').every(function(c){return c.items[0].quantity===1&&c.items[0].item_id==='17';}),'Preserve 2 to 1 and 1 to zero removal');
 remove.handlers.updatedCart();await settle();check(remove.events('remove_from_cart').length===2,'No duplicate removal');
 var full=env([item(4,19,3)]);full.grant();await settle();full.next(snapshot([]));full.handlers.updatedCart();await settle();check(full.events('remove_from_cart')[0].items[0].quantity===4&&full.events('remove_from_cart')[0].items[0].item_variant==='3','Full line removal delta and combination');
 var race=env([],{defer:true});race.grant();await settle();race.handlers.updateCart(notification([item(1)]));race.resolve(0,snapshot([item(1)]));await settle();check(race.events('add_to_cart').length===1,'Late baseline cannot absorb first addition');
 var fallback=env();fallback.grant();await settle();var raw=notification([item(2)]);delete raw.resp.cart.products[0].price_with_reduction_without_tax;fallback.next(snapshot([item(2)]));fallback.handlers.updateCart(raw);await settle();check(fallback.events('add_to_cart')[0].value===0.2,'Canonical endpoint supplies missing tax-exclusive price');
 var stale=env([],{defer:true});stale.grant();await settle();stale.resolve(0,snapshot([]));await settle();stale.handlers.updatedCart();await settle();stale.handlers.updateCart(notification([item(2)]));stale.resolve(1,snapshot([item(1)]));await settle();check(stale.events('add_to_cart').length===1&&stale.events('add_to_cart')[0].items[0].quantity===2,'Stale fallback GET discarded after newer notification');
 var revoke=env([],{defer:true});revoke.grant();await settle();revoke.deny();revoke.resolve(0,snapshot([item(3)]));await settle();check(revoke.events('add_to_cart').length===0,'Withdrawal invalidates stale response');revoke.handlers.updateCart(notification([item(4)]));await settle();check(revoke.requests.length===1,'Denied changes make no requests');
 var native=env([],{native:true});native.grant();await settle();native.handlers.updateCart(notification([item(1)]));await settle();check(native.events('add_to_cart').length===1&&native.api.diagnostics().source==='joobox','Native CMP analytics grant with ads denied');native.deny();native.handlers.updateCart(notification([item(2)]));await settle();check(native.events('add_to_cart').length===1,'Native CMP withdrawal');
 var dirty=env();dirty.handlers.updateCart(notification([item(4)]));dirty.grant();await settle();check(dirty.events('add_to_cart').length===0,'Consent initialization never replays denied mutations');
 var identity=env([],{identity:true});identity.grant();await settle();identity.handlers.updateCart(notification([item(1)]));await settle();check(identity.events('add_to_cart').length===0,'Cart waits for optional identity readiness');identity.resolve(0,{user_id:'a'.repeat(64)});await settle();check(identity.events('add_to_cart').length===1,'Cart event retained while identity fetch pending');
 var interleaved=env();interleaved.grant();await settle();interleaved.handlers.updateCart(notification([item(1)]));interleaved.handlers.updatedCart();interleaved.handlers.updateCart(notification([item(2)]));await settle();check(interleaved.events('add_to_cart').map(function(c){return c.items[0].quantity;}).join(',')==='1,1'&&interleaved.events('remove_from_cart').length===0,'Interleaved dual notifications preserve rapid additions');
 var resume=env([],{defer:true});resume.grant();await settle();
 resume.deny();resume.grant();await settle();
 check(resume.requests.length===2,'Regrant starts a new request even if aborted old transport never settles');
 resume.resolve(1,snapshot([]));await settle();
 resume.handlers.updateCart(notification([item(1)]));await settle();
 check(resume.events('add_to_cart').length===1,'New cart events resume without resolving denied request');
 resume.resolve(0,snapshot([item(99)]));await settle();
 check(resume.events('add_to_cart').length===1,'Abandoned epoch cannot replay old data');
 var checkout=env([item(2)]);checkout.grant();await settle();
 var beforeCheckout=checkout.events('begin_checkout').length;
 checkout.api.beginCheckout();checkout.api.beginCheckout();await settle();
 check(checkout.events('begin_checkout').length===beforeCheckout,'Already-rendered checkout deduplicates adapter calls');
 var adapter=env([item(2)],{noCheckout:true});
 check(adapter.api.beginCheckout()===false&&adapter.requests.length===0,'Checkout adapter cannot request without consent');
 adapter.grant();await settle();check(adapter.events('begin_checkout').length===0,'Cart view alone is not checkout');
 check(adapter.api.beginCheckout()===true,'Explicit adapter confirms actual checkout entry');adapter.api.beginCheckout();await settle();
 check(adapter.events('begin_checkout').length===1&&adapter.events('begin_checkout')[0].value===0.2&&adapter.events('begin_checkout')[0].currency==='EUR','Adapter sends current tax-exclusive item sum once');
 adapter.deny();adapter.grant();await settle();adapter.api.beginCheckout();await settle();
 check(adapter.events('begin_checkout').length===1,'Regrant cannot duplicate completed checkout signal');
 var checkoutRace=env([item(1)],{noCheckout:true,defer:true});checkoutRace.grant();await settle();checkoutRace.api.beginCheckout();checkoutRace.deny();checkoutRace.resolve(1,snapshot([item(1)]));await settle();
 check(checkoutRace.events('begin_checkout').length===0,'Withdrawal invalidates in-flight checkout response');
 var switcher=env();check(switcher.api.diagnostics().collectionDisabled===true,'Unknown Basic disables existing Google automatic collection');switcher.grant();await settle();check(!switcher.api.diagnostics().collectionDisabled,'Explicit grant re-enables module-owned Google flag');switcher.deny();check(switcher.api.diagnostics().collectionDisabled,'Withdrawal disables Google automatic events');switcher.grant();await settle();check(!switcher.api.diagnostics().collectionDisabled,'Regrant clears module-owned disable flag');
 var optedOut=env([],{externalOptOut:true});optedOut.grant();await settle();check(optedOut.api.diagnostics().collectionDisabled&&optedOut.events('page_view').length===0,'External opt-out is never overridden by module regrant');
 check(e.events('scroll').length===0&&e.events('user_engagement').length===0,'No duplicate manual automatic events');
 check(e.api.diagnostics().remoteAcceptance==='not-verified'&&e.api.diagnostics().cart.duplicates>=2,'Safe counters without provider acceptance claims');
 print('PASS '+checks+' asynchronous cart assertions');
})().catch(function(error){print('FAIL '+error.message+' '+error.stack);quit(1);});
