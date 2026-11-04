(function () {
  'use strict';
  if (window.jooboxGa4) return;
  var node = document.getElementById('joobox-ga4-config');
  if (!node) return;
  var cfg;
  try { cfg = JSON.parse(node.textContent); } catch (e) { return; }
  var consent = false, loaded = false, pageSent = false, sent = {}, queue = [], cart = cfg.cart;
  var externalOptOut = window['ga-disable-' + cfg.id] === true;
  var blocked = externalOptOut || navigator.doNotTrack === '1' || window.doNotTrack === '1' || navigator.globalPrivacyControl === true;
  var allowed = ['view_item', 'view_cart', 'begin_checkout', 'add_to_cart', 'remove_from_cart', 'view_item_list', 'select_item', 'add_shipping_info', 'add_payment_info', 'add_to_wishlist', 'purchase'];
  var identityReady = false, identityPending = false, identityVersion = 0, identityUser = null, purchaseUserData = null, identityController = null;
  var cartRevision = 0, cartStats = {updateCart:0,updatedCart:0,transitions:0,duplicates:0,failed:0,unpriced:0,stale:0}, pendingCartEvents = [], cartDirtyWhileDenied = false, cartBaselineReady = true;
  var serial = Promise.resolve(), epoch = 0, boundApi = null, unsubscribe = null, nativeSeen = false, controller = null;
  var checkoutSent = false, checkoutPending = false, checkoutController = null;
  // Block an already-loaded destination in Basic too; preserve pre-existing external opt-outs.
  window['ga-disable-' + cfg.id] = true;
  window.dataLayer = window.dataLayer || [];
  function gtag() { window.dataLayer.push(arguments); }
  function cleanUrl(raw) {
    try { var url = new URL(raw); return url.origin + url.pathname; } catch (e) { return ''; }
  }
  function cmp() { var api=window.JooboxConsent;if(api)nativeSeen=true;return api&&api.version==='2.0'&&api.settings&&(!api.source||api.source.shop===undefined||String(api.source.shop)===String(cfg.shop))&&typeof api.googleState==='function'?api:null; }
  function ownSignals() { return !cmp() || cmp().settings.googleOwner === 'ga4'; }
  function advanced() { return !!cmp() && cmp().settings.mode === 'advanced' && cmp().settings.googleOwner !== 'disabled' && !(typeof cmp().diagnostics === 'function' && cmp().diagnostics().conflict) && !blocked; }
  function viaGtm() { return !!cmp() && !!cmp().settings.gtm; }
  function send(name, params) {
    if (viaGtm()) {
      window.dataLayer.push({ecommerce: null});
      window.dataLayer.push({event: name, ecommerce: params, user_data: name === 'purchase' ? purchaseUserData : null});
      if (name === 'purchase' && purchaseUserData) window.dataLayer.push({user_data:null});
    }
    else { if (name === 'purchase' && purchaseUserData) params.user_data = purchaseUserData; gtag('event', name, params); }
  }
  function emit(name, params) {
    if ((cfg.cmpExpected || nativeSeen || window.JooboxConsent) && !cmp()) { clearIdentity(); return; }
    if (cmp() && cmp().googleState().analytics_storage !== 'granted' && !advanced()) { clearIdentity(); return; }
    if (!loaded || (!consent && !advanced()) || blocked || allowed.indexOf(name) < 0 || !params || !Array.isArray(params.items)) return;
    if (needsIdentity() && !identityReady) { if(name==='add_to_cart'||name==='remove_from_cart'||name==='begin_checkout')pendingCartEvents.push({name:name,params:params,epoch:epoch}); return; }
    // Whitelist ecommerce properties. Extensions cannot accidentally pass customer fields.
    var output = {currency: params.currency || cfg.cart.currency, items: params.items.slice(0, 200).map(function (item) {
      var result = {};
      ['item_id', 'item_name', 'item_variant', 'id_customization', 'item_brand', 'item_category', 'item_category2', 'item_category3', 'item_category4', 'item_category5', 'item_list_id', 'item_list_name', 'price', 'quantity', 'discount'].forEach(function (key) {
        if (typeof item[key] === 'string' || (typeof item[key] === 'number' && isFinite(item[key]))) result[key] = item[key];
      });
      return result;
    })};
    ['value', 'tax', 'shipping', 'transaction_id', 'shipping_tier', 'payment_type', 'item_list_id', 'item_list_name'].forEach(function (key) {
      if (typeof params[key] === 'string' || (typeof params[key] === 'number' && isFinite(params[key]))) output[key] = params[key];
    });
    if (name === 'begin_checkout' && checkoutSent) return;
    var storageKey;
    if (name === 'purchase') {
      if (!output.transaction_id) return;
      storageKey = 'joobox-ga4:' + cfg.shop + ':' + cfg.id + ':' + output.transaction_id;
      if (sent[storageKey]) return;
      if (consent) { try { if (sessionStorage.getItem(storageKey)) return; } catch (e) {} }
    }
    output.send_to = cfg.id;
    output.debug_mode = cfg.debug;
    output.page_location = cleanUrl(window.location.href);
    output.page_referrer = cleanUrl(document.referrer);
    output.page_title = 'PrestaShop';
    send(name, output);
    if (name === 'begin_checkout') checkoutSent = true;
    if (storageKey) {
      sent[storageKey] = true;
      if (consent) { try { sessionStorage.setItem(storageKey, '1'); } catch (e) {} }
    }
  }
  function identifierConsent() {
    var state = cmp() ? cmp().googleState() : window.jooboxGa4Consent || {};
    return consent && state.analytics_storage === 'granted' && state.ad_user_data === 'granted' && !(cmp() && typeof cmp().diagnostics === 'function' && cmp().diagnostics().conflict);
  }
  function needsIdentity() { return !!cfg.identity && identifierConsent() && (cfg.identity.userId || (cfg.identity.enhanced && queue.some(function(event){return event.name==='purchase' && event.identityOrder>0;}))); }
  function applyIdentity(id) {
    if (identityUser === id) return;
    identityUser = id;
    if (viaGtm()) window.dataLayer.push({event:'jooim_ga4_identity',user_id:id});
    else if (loaded) gtag('config', cfg.id, {user_id:id,send_page_view:false});
  }
  function clearIdentity() {
    identityVersion++;identityReady=false;identityPending=false;purchaseUserData=null;
    if(identityController){identityController.abort();identityController=null;}
    applyIdentity(null);
    if (viaGtm()) window.dataLayer.push({user_data:null});
  }
  function flushPage() {
    if ((consent || advanced()) && !pageSent && (!needsIdentity() || identityReady)) {
      pageSent=true;
      send('page_view',{send_to:cfg.id,page_location:cleanUrl(window.location.href),page_referrer:cleanUrl(document.referrer),page_title:'PrestaShop',debug_mode:cfg.debug});
      queue.forEach(function(event){emit(event.name,event.params);});queue=[];
    }
  }
  function prepareIdentity() {
    if (!needsIdentity() || identityPending || identityReady) return;
    identityPending=true;
    var version=++identityVersion;
    var identityAbort = typeof window.AbortController === 'function' ? new window.AbortController() : null;
    identityController=identityAbort;
    var timeout = typeof window.setTimeout === 'function' && identityAbort ? window.setTimeout(function(){identityAbort.abort();},8000) : null;
    var purchaseEvent=queue.filter(function(event){return event.name==='purchase';})[0];
    var purchase=cfg.identity.enhanced && purchaseEvent && purchaseEvent.identityOrder > 0 ? String(purchaseEvent.identityOrder) : '0';
    fetch(cfg.identity.endpoint,{credentials:'same-origin',cache:'no-store',signal:identityAbort?identityAbort.signal:undefined,headers:{Accept:'application/json','X-Jooim-Analytics':'granted','X-Jooim-Ad-User-Data':'granted','X-Jooim-Order':purchase}})
      .then(function(response){if(!response.ok)throw new Error('identity');return response.json();})
      .then(function(data){
        if(version!==identityVersion || !needsIdentity())return;
        if(cfg.identity.userId && typeof data.user_id==='string' && /^[a-f0-9]{64}$/.test(data.user_id))applyIdentity(data.user_id);
        if(purchase !== '0' && data.user_data && /^[a-f0-9]{64}$/.test(data.user_data.sha256_email_address))purchaseUserData={sha256_email_address:data.user_data.sha256_email_address};
      }).catch(function(){/* Optional identifiers never prevent anonymous ecommerce. */})
      .then(function(){if(timeout!==null)window.clearTimeout(timeout);if(identityController===identityAbort)identityController=null;if(version!==identityVersion || !needsIdentity())return;identityPending=false;identityReady=true;flushPage();flushCartEvents();purchaseUserData=null;});
  }
  function flushCartEvents() {
    if(!consent || (needsIdentity()&&!identityReady))return;
    var pending=pendingCartEvents;pendingCartEvents=[];pending.forEach(function(event){if(event.epoch===epoch)emit(event.name,event.params);});
  }
  function consentState(granted, ads) {
    return {analytics_storage: granted ? 'granted' : 'denied', ad_storage: ads ? 'granted' : 'denied', ad_user_data: ads ? 'granted' : 'denied', ad_personalization: ads ? 'granted' : 'denied'};
  }
  function invalidatePending() {
    epoch++;
    pendingCartEvents=[];
    // A fetch may ignore abort (or never settle). A new grant must not wait for its old chain.
    serial=Promise.resolve();
    if(controller){controller.abort();controller=null;}
    if(checkoutController){checkoutController.abort();checkoutController=null;}
    checkoutPending=false;
    clearIdentity();
  }
  function configureTag() {
    if (!viaGtm()) gtag('config', cfg.id, {user_id:identityUser, send_page_view:false, debug_mode:cfg.debug,
      allow_google_signals:false, allow_ad_personalization_signals:false,
      page_location:cleanUrl(window.location.href),page_referrer:cleanUrl(document.referrer),page_title:'PrestaShop'});
  }
  function setConsent(state) {
    if ((cfg.cmpExpected || nativeSeen || window.JooboxConsent) && !cmp()) { consent=false;window['ga-disable-'+cfg.id]=true;queue=[];cartDirtyWhileDenied=true;invalidatePending();return; }
    state = cmp() ? cmp().googleState() : (state || {});
    if (!cmp()) window.jooboxGa4Consent = state;
    var previousConsent = consent;
    consent = state.analytics_storage === 'granted' && !blocked;
    window['ga-disable-'+cfg.id] = blocked || (!consent && !advanced());
    if (previousConsent !== consent) epoch += 1;
    if (!consent) {
      if (previousConsent || (!cmp() && state.analytics_storage==='denied') || (cmp() && typeof cmp().getState==='function' && cmp().getState('analytics')==='denied')) queue=[];
      if (previousConsent) cartDirtyWhileDenied=true;
      invalidatePending();
    }
    if (!identifierConsent()) clearIdentity();
    var update = consentState(consent, false);
    ['ad_storage', 'ad_user_data', 'ad_personalization'].forEach(function (key) { update[key] = !blocked && state[key] === 'granted' ? 'granted' : 'denied'; });
    if (!loaded && (consent || advanced())) {
      loaded = true;
      if (ownSignals()) {
        gtag('consent', 'default', consentState(false, false));
        gtag('consent', 'update', update);
      }
      if (!viaGtm()) {
        gtag('js', new Date());
        configureTag();
        var existing = Array.prototype.some.call(document.querySelectorAll('script[src]'),function(tag){return typeof tag.src==='string'&&tag.src.indexOf('https://www.googletagmanager.com/gtag/js')===0;});
        var script = document.createElement('script');
        script.async = true;
        script.src = 'https://www.googletagmanager.com/gtag/js?id=' + encodeURIComponent(cfg.id);
        if (!existing) document.head.appendChild(script);
      }
    } else if (loaded && ownSignals()) {
      gtag('consent', 'update', update);
    }
    if (consent && !previousConsent) {
      // Re-arm the existing destination after cleanup, without another loader or page_view.
      if (pageSent) configureTag();
      cartBaselineReady=!cartDirtyWhileDenied;
      var restored=window.prestashop ? responseCart({resp:{cart:window.prestashop.cart}}) : null;
      if(restored && restored.items.every(function(item){return typeof item.price==='number';})){cart=restored;cartBaselineReady=true;}
      cartDirtyWhileDenied=false;syncCart(true);
    }
    prepareIdentity();
    flushPage();flushCartEvents();
  }
  window.jooboxGa4 = {setConsent: setConsent, event: emit, beginCheckout: beginCheckout, refreshIdentity:function(){clearIdentity();prepareIdentity();}, diagnostics:function(){return {loaded:loaded,analyticsConsent:consent,source:cmp()&&cmp().source?cmp().source.id:'legacy-adapter',remoteAcceptance:'not-verified',externalOptOut:externalOptOut,collectionDisabled:window['ga-disable-'+cfg.id]===true,consentEpoch:epoch,checkoutSent:checkoutSent,checkoutPending:checkoutPending,googleOwner:cmp()?cmp().settings.googleOwner:'ga4',cart:Object.assign({},cartStats),cartSourceBound:!!(window.prestashop&&typeof window.prestashop.on==='function')};}};
  queue = (cfg.events || []).slice();
  document.querySelectorAll('.joobox-ga4-event').forEach(function (element) {
    try { queue.push(JSON.parse(element.textContent)); } catch (e) {}
  });
  function bindConsent() {
    var api=cmp();
    if(api&&api!==boundApi&&typeof api.subscribe==='function'){if(unsubscribe)unsubscribe();boundApi=api;unsubscribe=api.subscribe(function(){setConsent();},{id:'jooim_ga4_v2'});}
    else setConsent();
  }
  // Native decisions precede Google's consent commands; stop automatic collection first.
  window.addEventListener('joobox:decision', function () { if(cmp())window['ga-disable-'+cfg.id]=blocked || (cmp().googleState().analytics_storage!=='granted'&&!advanced()); });
  window.addEventListener('joobox:consent', function (event) { setConsent(event.detail); });
  window.addEventListener('joobox:consent-ready', bindConsent);
  function itemKey(item) { return item.item_id + ':' + (item.item_variant || '0') + ':' + (item.id_customization || '0'); }
  // Only raw tax-exclusive prices are accepted. Formatted theme prices may include VAT.
  function responseCart(event) {
    var resp=event && event.resp;
    if(!resp || !resp.cart || !Array.isArray(resp.cart.products))return null;
    var items=[], valid=true;
    resp.cart.products.forEach(function(row){
      var id=row.id_product || row.id, variant=row.id_product_attribute || 0;
      var quantity=Number(row.cart_quantity === undefined ? row.quantity : row.cart_quantity);
      var price=row.price_with_reduction_without_tax;
      if(!/^\d+$/.test(String(id)) || !/^\d+$/.test(String(variant)) || !isFinite(quantity) || quantity<0 || Math.floor(quantity)!==quantity){valid=false;return;}
      if(quantity===0)return;
      var item={item_id:String(id),item_variant:String(variant),item_name:String(row.name || ''),quantity:quantity};
      if(row.id_customization){if(!/^\d+$/.test(String(row.id_customization))){valid=false;return;}item.id_customization=String(row.id_customization);}
      if((typeof price==='number'||typeof price==='string') && String(price).trim()!=='' && isFinite(Number(price)) && Number(price)>=0)item.price=Number(price);
      items.push(item);
    });
    // Ambiguous duplicate identities must be resolved by the canonical endpoint.
    var keys={};items.forEach(function(item){var key=itemKey(item);if(keys[key])valid=false;keys[key]=true;});
    return valid ? {currency:cart.currency,items:items,addOnly:!!(event.reason&&event.reason.linkAction==='add-to-cart')} : null;
  }
  function failedMutation(event) {
    var resp=event && event.resp;
    return !!(resp && (resp.success===false || resp.hasError || resp.hasErrors || (resp.errors && (!Array.isArray(resp.errors)||resp.errors.length))));
  }
  function applyCart(next, baseline) {
    if(!next || !Array.isArray(next.items))return;
    if(baseline || !cartBaselineReady){cart=next;cartBaselineReady=true;return;}
    var before={},after={},changed=false;
    cart.items.forEach(function(item){before[itemKey(item)]=item;});
    next.items.forEach(function(item){after[itemKey(item)]=item;});
    if(next.addOnly && Object.keys(before).some(function(key){return (after[key]?after[key].quantity:0)<before[key].quantity;})){cartStats.stale++;return;}
    Object.keys(Object.assign({},before,after)).forEach(function(key){
      var delta=(after[key]?after[key].quantity:0)-(before[key]?before[key].quantity:0);
      if(!delta || !consent)return;
      var item=Object.assign({},delta>0?after[key]:before[key],{quantity:Math.abs(delta)});
      if(typeof item.price!=='number'||!isFinite(item.price)||item.price<0){cartStats.unpriced++;return;}
      changed=true;
      emit(delta>0?'add_to_cart':'remove_from_cart',{currency:next.currency,value:Math.round(item.price*item.quantity*1000000)/1000000,items:[item]});
    });
    if(changed)cartStats.transitions++;else cartStats.duplicates++;
    cart=next;
  }
  function syncCart(baseline, captured) {
    if(!consent)return;
    var startEpoch=epoch, revision=cartRevision;
    serial=serial.then(function(){
      if(!consent || epoch!==startEpoch)return;
      // An event snapshot is immutable: rapid changes cannot collapse into the latest GET.
      if(captured && captured.items.every(function(item){return typeof item.price==='number';})){
        applyCart(captured,false);return;
      }
      if(typeof window.AbortController==='function')controller=new window.AbortController();
      return fetch(cfg.endpoint,{credentials:'same-origin',cache:'no-store',headers:{Accept:'application/json'},signal:controller?controller.signal:undefined}).then(function(response){
        if(!response.ok)throw new Error('cart');return response.json();
      }).then(function(next){
        if(!consent || epoch!==startEpoch || !next || !Array.isArray(next.items))return;
        // A baseline or fallback GET started before a newer notification is stale.
        if(!captured && revision!==cartRevision){cartStats.stale++;return;}
        if(captured){
          var prices={};cart.items.concat(next.items).forEach(function(item){prices[itemKey(item)]=item;});
          captured.items=captured.items.map(function(item){var known=prices[itemKey(item)];return Object.assign({},known||{},item,typeof item.price==='number'?{}:(known?{price:known.price}:{}));});
          next=captured;
        }
        applyCart(next,baseline===true);
      }).catch(function(){cartStats.failed++;/* Never interfere with checkout. */});
    });
  }
  function beginCheckout() {
    if (!consent || blocked || checkoutSent || checkoutPending) return false;
    var startEpoch=epoch;
    checkoutPending=true;
    var request=typeof window.AbortController==='function'?new window.AbortController():null;
    checkoutController=request;
    var timeout=request&&typeof window.setTimeout==='function'?window.setTimeout(function(){request.abort();},8000):null;
    fetch(cfg.endpoint,{credentials:'same-origin',cache:'no-store',headers:{Accept:'application/json'},signal:request?request.signal:undefined})
      .then(function(response){if(!response.ok)throw Error('checkout');return response.json();})
      .then(function(next){
        if(!consent || epoch!==startEpoch || !next || !Array.isArray(next.items) || !next.items.length)return;
        var value=0,valid=typeof next.currency==='string'&&/^[A-Z]{3}$/.test(next.currency);
        next.items.forEach(function(item){if(typeof item.price!=='number'||!isFinite(item.price)||item.price<0||typeof item.quantity!=='number'||!isFinite(item.quantity)||item.quantity<=0){valid=false;return;}value+=item.price*item.quantity;});
        if(valid&&isFinite(value))emit('begin_checkout',{currency:next.currency,value:Math.round(value*1000000)/1000000,items:next.items});
      }).catch(function(){/* An optional adapter never changes checkout behavior. */})
      .then(function(){if(timeout!==null)window.clearTimeout(timeout);if(epoch===startEpoch){checkoutPending=false;checkoutController=null;}});
    return true;
  }
  function bindTheme() {
    if(!window.prestashop || typeof window.prestashop.on!=='function')return;
    ['updateCart','updatedCart'].forEach(function(source){window.prestashop.on(source,function(event){
      cartStats[source]++;
      if(!consent){cartDirtyWhileDenied=true;return;}
      if(failedMutation(event)){cartStats.failed++;return;}
      cartRevision++;
      syncCart(false,responseCart(event));
    });});
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', bindTheme); else bindTheme();
  window.addEventListener('joobox:ga4-identity-refresh', function(){clearIdentity();prepareIdentity();});
  window.addEventListener('pageshow', function(event){if(event.persisted && consent){clearIdentity();prepareIdentity();}});
  if (cmp()) bindConsent();
  else if (window.jooboxGa4Consent && !cfg.cmpExpected) setConsent(window.jooboxGa4Consent);
}());
