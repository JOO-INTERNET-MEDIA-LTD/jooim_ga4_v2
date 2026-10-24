/* Scoped, idempotent tabs with functional server fallback links. */
(function(w,d){
 'use strict';
 var bound=w.JooimGa4SettingsBound||(w.JooimGa4SettingsBound=new WeakSet());
 function init(){
  if(d.readyState==='loading')return;
  d.querySelectorAll('[data-ga4-settings]').forEach(function(root){
   if(bound.has(root))return;bound.add(root);
   var tabs=Array.from(root.querySelectorAll('[data-ga4-tab]'));
   function activate(name,focus){
    tabs.forEach(function(tab){var active=tab.dataset.ga4Tab===name;tab.setAttribute('aria-selected',String(active));tab.tabIndex=active?0:-1;if(active&&focus)tab.focus();});
    root.querySelectorAll('[data-ga4-panel]').forEach(function(panel){panel.hidden=panel.dataset.ga4Panel!==name;});
    root.querySelector('[name=ga4_tab]').value=name;
    var actions=root.querySelector('.jb-actions');if(actions)actions.hidden=name==='manual';
   }
   tabs.forEach(function(tab,i){tab.addEventListener('click',function(e){e.preventDefault();activate(tab.dataset.ga4Tab,false);});tab.addEventListener('keydown',function(e){var n=e.key==='Home'?0:e.key==='End'?tabs.length-1:e.key==='ArrowRight'?(i+1)%tabs.length:e.key==='ArrowLeft'?(i+tabs.length-1)%tabs.length:-1;if(n>=0){e.preventDefault();activate(tabs[n].dataset.ga4Tab,true);}});});
   root.addEventListener('invalid',function(e){var panel=e.target.closest('[data-ga4-panel]');if(panel)activate(panel.dataset.ga4Panel,false);},true);
   activate(root.querySelector('[name=ga4_tab]').value,false);
  });
 }
 d.addEventListener('DOMContentLoaded',init);init();
 if(w.MutationObserver){var pending=false;new w.MutationObserver(function(){if(pending)return;pending=true;(w.requestAnimationFrame||function(fn){w.setTimeout(fn,0);})(function(){pending=false;init();});}).observe(d.documentElement,{childList:true,subtree:true});}
})(window,document);
