(function () {
  'use strict';
  if (window.jooboxGa4) return;
  var node = document.getElementById('joobox-ga4-config');
  if (!node) return;
  var cfg;
  try { cfg = JSON.parse(node.textContent); } catch (e) { return; }
  var consent = false, loaded = false, pageSent = false, sent = {}, queue = [], cart = cfg.cart;
  var blocked = navigator.doNotTrack === '1' || window.doNotTrack === '1' || navigator.globalPrivacyControl === true;
  var allowed = ['view_item', 'view_cart', 'begin_checkout', 'add_to_cart', 'remove_from_cart', 'view_item_list', 'select_item', 'add_shipping_info', 'add_payment_info', 'add_to_wishlist', 'purchase'];
  var serial = Promise.resolve(), epoch = 0, boundApi = null, nativeSeen = false, controller = null;
  window.dataLayer = window.dataLayer || [];
  function gtag() { window.dataLayer.push(arguments); }
  function cleanUrl(raw) {
    try { var url = new URL(raw); return url.origin + url.pathname; } catch (e) { return ''; }
  }
  function cmp() { var api=window.JooboxConsent;if(api)nativeSeen=true;return api&&api.version==='2.0'&&api.settings&&typeof api.googleState==='function'?api:null; }
  function ownSignals() { return !cmp() || cmp().settings.googleOwner === 'ga4'; }
  function advanced() { return !!cmp() && cmp().settings.mode === 'advanced' && !(typeof cmp().diagnostics === 'function' && cmp().diagnostics().conflict) && !blocked; }
  function viaGtm() { return !!cmp() && !!cmp().settings.gtm; }
  function send(name, params) {
    if (viaGtm()) {
      window.dataLayer.push({ecommerce: null});
      window.dataLayer.push({event: name, ecommerce: params});
    }
    else gtag('event', name, params);
  }
  function emit(name, params) {
    if ((cfg.cmpExpected || nativeSeen || window.JooboxConsent) && !cmp()) return;
    if (cmp() && cmp().googleState().analytics_storage !== 'granted' && !advanced()) return;
    if ((!consent && !advanced()) || blocked || allowed.indexOf(name) < 0 || !params || !Array.isArray(params.items)) return;
    // Whitelist ecommerce properties. Extensions cannot accidentally pass customer fields.
    var output = {currency: params.currency || cfg.cart.currency, items: params.items.slice(0, 200).map(function (item) {
      var result = {};
      ['item_id', 'item_name', 'item_variant', 'item_brand', 'item_category', 'item_list_id', 'item_list_name', 'price', 'quantity', 'discount'].forEach(function (key) {
        if (typeof item[key] === 'string' || (typeof item[key] === 'number' && isFinite(item[key]))) result[key] = item[key];
      });
      return result;
    })};
    ['value', 'tax', 'shipping', 'transaction_id', 'shipping_tier', 'payment_type', 'item_list_id', 'item_list_name'].forEach(function (key) {
      if (typeof params[key] === 'string' || (typeof params[key] === 'number' && isFinite(params[key]))) output[key] = params[key];
    });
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
    if (storageKey) {
      sent[storageKey] = true;
      if (consent) { try { sessionStorage.setItem(storageKey, '1'); } catch (e) {} }
    }
  }
  function consentState(granted, ads) {
    return {analytics_storage: granted ? 'granted' : 'denied', ad_storage: ads ? 'granted' : 'denied', ad_user_data: ads ? 'granted' : 'denied', ad_personalization: ads ? 'granted' : 'denied'};
  }
  function setConsent(state) {
    if ((cfg.cmpExpected || nativeSeen || window.JooboxConsent) && !cmp()) { consent=false;epoch++;if(controller)controller.abort();return; }
    state = cmp() ? cmp().googleState() : (state || {});
    var previousConsent = consent;
    consent = state.analytics_storage === 'granted' && !blocked;
    if (previousConsent !== consent) epoch += 1;
    if (!consent && controller) controller.abort();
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
        gtag('config', cfg.id, {send_page_view: false, debug_mode: cfg.debug, allow_google_signals: false, allow_ad_personalization_signals: false, page_location: cleanUrl(window.location.href), page_referrer: cleanUrl(document.referrer), page_title: 'PrestaShop'});
        var existing = Array.prototype.some.call(document.querySelectorAll('script[src]'),function(tag){return typeof tag.src==='string'&&tag.src.indexOf('https://www.googletagmanager.com/gtag/js')===0;});
        var script = document.createElement('script');
        script.async = true;
        script.src = 'https://www.googletagmanager.com/gtag/js?id=' + encodeURIComponent(cfg.id);
        if (!existing) document.head.appendChild(script);
      }
    } else if (loaded && ownSignals()) {
      gtag('consent', 'update', update);
    }
    if (consent && !previousConsent) syncCart(true);
    if ((consent || advanced()) && !pageSent) {
      pageSent = true;
      send('page_view', {send_to: cfg.id, page_location: cleanUrl(window.location.href), page_referrer: cleanUrl(document.referrer), page_title: 'PrestaShop', debug_mode: cfg.debug});
      queue.forEach(function (event) { emit(event.name, event.params); });
      queue = [];
    }
  }
  window.jooboxGa4 = {setConsent: setConsent, event: emit, diagnostics:function(){return {loaded:loaded,analyticsConsent:consent,source:cmp()&&cmp().source?cmp().source.id:'legacy-adapter',remoteAcceptance:'not-verified'};}};
  queue = (cfg.events || []).slice();
  document.querySelectorAll('.joobox-ga4-event').forEach(function (element) {
    try { queue.push(JSON.parse(element.textContent)); } catch (e) {}
  });
  function bindConsent() {
    var api=cmp();
    if(api&&api!==boundApi&&typeof api.subscribe==='function'){boundApi=api;api.subscribe(function(){setConsent();},{id:'jooim_ga4_v2'});}
    else setConsent();
  }
  window.addEventListener('joobox:consent', function (event) { if(!boundApi)setConsent(event.detail); });
  window.addEventListener('joobox:consent-ready', bindConsent);
  function itemKey(item) { return item.item_id + ':' + (item.item_variant || '0'); }
  function syncCart(baseline) {
    if (!consent) return;
    var startEpoch = epoch;
    serial = serial.then(function () {
      if (!consent || epoch !== startEpoch) return;
      if(typeof window.AbortController==='function')controller=new window.AbortController();
      return fetch(cfg.endpoint, {credentials: 'same-origin', cache: 'no-store',signal:controller?controller.signal:undefined}).then(function (response) {
        if (!response.ok) throw new Error('cart');
        return response.json();
      }).then(function (next) {
        if (!consent || epoch !== startEpoch || !next || !Array.isArray(next.items)) return;
        if (baseline === true) { cart = next; return; }
        var before = {}, after = {};
        cart.items.forEach(function (item) { before[itemKey(item)] = item; });
        next.items.forEach(function (item) { after[itemKey(item)] = item; });
        Object.keys(Object.assign({}, before, after)).forEach(function (key) {
          var delta = (after[key] ? after[key].quantity : 0) - (before[key] ? before[key].quantity : 0);
          if (!delta || !consent) return;
          var item = Object.assign({}, delta > 0 ? after[key] : before[key], {quantity: Math.abs(delta)});
          emit(delta > 0 ? 'add_to_cart' : 'remove_from_cart', {currency: next.currency, value: item.price * item.quantity, items: [item]});
        });
        cart = next;
      }).catch(function () { /* Never interfere with checkout. */ });
    });
  }
  function bindTheme() {
    if (window.prestashop && typeof window.prestashop.on === 'function') window.prestashop.on('updatedCart', function () { syncCart(false); });
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', bindTheme); else bindTheme();
  if (cmp()) bindConsent();
  else if (window.jooboxGa4Consent && !cfg.cmpExpected) setConsent(window.jooboxGa4Consent);
}());
