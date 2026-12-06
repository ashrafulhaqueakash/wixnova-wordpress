/* Wixnova — UI logic (v2.0.3): header hide, filters, tabs, FAQ, review
 * stack, showreel rotator, fullscreen menu, form validation.
 * Motion (reveal / split / count / marquee / parallax / Lenis) lives in
 * assets/js/animations.js — this file must NOT set window.__wixnovaReady
 * and must NOT animate [data-reveal]/[data-count]/[data-wordfill], or
 * animations would run twice. Works without GSAP/Lenis. */
(function(){
  'use strict';
  var root=document.documentElement;
  /* Elementor editor: never hide content for animation — the editor must
     always show the design. Skip all motion/intervals in edit mode. */
  var inEditor=document.body.classList.contains('elementor-editor-active') || document.body.classList.contains('elementor-edit-mode') || (window.elementorFrontend && window.elementorFrontend.isEditMode && window.elementorFrontend.isEditMode());
  if(inEditor){ root.classList.add('anim-fallback'); return; }
  var reduce=window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  /* Header hide on scroll + progress bar.
     The progress bar is owned by GSAP (animations.js, [data-progress])
     when the GSAP engine is active — this listener is the fallback only. */
  var header=document.getElementById('site-header'), bar=document.getElementById('progress-bar'), last=window.scrollY||0;
  function onScroll(){
    var y=window.scrollY||0;
    if(header){ header.classList.toggle('is-hidden', y>last && y>200); }
    if(bar && !window.__wixnovaGsap){ var h=document.documentElement.scrollHeight-window.innerHeight; bar.style.transform='scaleX('+(h>0?y/h:0)+')'; }
    last=y;
  }
  window.addEventListener('scroll',onScroll,{passive:true}); onScroll();
  /* Filters */
  document.querySelectorAll('[data-filter-group]').forEach(function(group){
    var buttons=group.querySelectorAll('[data-filter]');
    buttons.forEach(function(btn){
      btn.addEventListener('click',function(){
        var active=btn.getAttribute('data-filter');
        buttons.forEach(function(b){ b.setAttribute('aria-pressed', b===btn ? 'true':'false'); });
        group.querySelectorAll('[data-filter-item]').forEach(function(item){
          var cats=(item.getAttribute('data-category')||'').split(' ');
          item.classList.toggle('wix-hidden', !(active==='all'||cats.indexOf(active)>-1));
        });
        var count=group.querySelector('[data-filter-count]');
        if(count){ var n=0; group.querySelectorAll('[data-filter-item]').forEach(function(i){ if(!i.classList.contains('wix-hidden'))n++; }); count.textContent=n+' results'; }
        if(window.ScrollTrigger){ window.ScrollTrigger.refresh(); }
      });
    });
  });
  /* Pricing tabs */
  document.querySelectorAll('[data-pricing-tabs]').forEach(function(wrap){
    wrap.querySelectorAll('[data-tab]').forEach(function(btn){
      btn.addEventListener('click',function(){
        var tab=btn.getAttribute('data-tab');
        wrap.querySelectorAll('[data-tab]').forEach(function(b){ b.setAttribute('aria-pressed', b===btn?'true':'false'); });
        wrap.querySelectorAll('[data-tab-panel]').forEach(function(p){ p.classList.toggle('wix-hidden', p.getAttribute('data-tab-panel')!==tab); });
        if(window.ScrollTrigger){ window.ScrollTrigger.refresh(); }
      });
    });
  });
  /* FAQ: one open at a time — ONLY when the animated accordion in
     animations.js has NOT taken over. That file sets
     window.__wixnovaFaqAnimated and animates open/close itself
     (including closing the others); this handler is the safety net for
     reduced-motion / editor / no-GSAP, where the toggle stays instant. */
  document.querySelectorAll('[data-faq]').forEach(function(wrap){
    wrap.querySelectorAll('details.chat').forEach(function(d){
      d.addEventListener('toggle',function(){ if(window.__wixnovaFaqAnimated){return;} if(d.open){ wrap.querySelectorAll('details.chat').forEach(function(o){ if(o!==d)o.open=false; }); } });
    });
  });
  /* Review stack */
  document.querySelectorAll('[data-stack]').forEach(function(wrap){
    var cards=wrap.querySelectorAll('[data-stack-card]'); if(!cards.length)return;
    var cur=0, paused=false;
    function show(i){ cur=((i%cards.length)+cards.length)%cards.length; cards.forEach(function(c,idx){ c.classList.toggle('wix-hidden', idx!==cur); }); wrap.querySelectorAll('[data-stack-dot]').forEach(function(d,idx){ d.classList.toggle('current',idx===cur); }); }
    wrap.querySelectorAll('[data-stack-prev]').forEach(function(b){ b.addEventListener('click',function(){show(cur-1);}); });
    wrap.querySelectorAll('[data-stack-next]').forEach(function(b){ b.addEventListener('click',function(){show(cur+1);}); });
    wrap.querySelectorAll('[data-stack-dot]').forEach(function(d){ d.addEventListener('click',function(){show(parseInt(d.getAttribute('data-stack-dot'),10)||0);}); });
    wrap.addEventListener('mouseenter',function(){paused=true;}); wrap.addEventListener('mouseleave',function(){paused=false;});
    show(0);
    if(!reduce){ setInterval(function(){ if(!paused)show(cur+1); },7000); }
  });
  /* Showreel rotator */
  document.querySelectorAll('[data-showreel]').forEach(function(wrap){
    var slides=wrap.querySelectorAll('.showreel-slide'); if(slides.length<2)return;
    var cur=0, paused=false;
    function show(i){ cur=i%slides.length; slides.forEach(function(s,idx){ s.classList.toggle('active',idx===cur); }); }
    wrap.querySelectorAll('[data-showreel-prev]').forEach(function(b){ b.addEventListener('click',function(){show((cur-1+slides.length)%slides.length);}); });
    wrap.querySelectorAll('[data-showreel-next]').forEach(function(b){ b.addEventListener('click',function(){show(cur+1);}); });
    var toggle=wrap.querySelector('[data-showreel-toggle]');
    if(toggle){ toggle.addEventListener('click',function(){ paused=!paused; toggle.textContent=paused?'Play':'Pause'; }); }
    if(!reduce){ setInterval(function(){ if(!paused)show(cur+1); },5000); }
  });
  /* Mobile / fullscreen menu — pause Lenis smooth scroll while open. */
  var menu=document.getElementById('site-menu'), openBtn=document.querySelector('[data-menu-open]'), closeBtn=document.querySelector('[data-menu-close]');
  function setMenu(open){
    if(!menu)return;
    menu.hidden=!open; document.body.classList.toggle('menu-open',open);
    if(window.__wixnovaLenis){ if(open){ window.__wixnovaLenis.stop(); } else { window.__wixnovaLenis.start(); } }
    if(openBtn)openBtn.setAttribute('aria-expanded',open?'true':'false');
    if(open&&closeBtn)closeBtn.focus();
  }
  if(openBtn)openBtn.addEventListener('click',function(){setMenu(true);});
  if(closeBtn)closeBtn.addEventListener('click',function(){setMenu(false); if(openBtn)openBtn.focus();});
  document.addEventListener('keydown',function(e){ if(e.key==='Escape')setMenu(false); });
  if(menu)menu.querySelectorAll('a').forEach(function(a){ a.addEventListener('click',function(){setMenu(false);}); });
  /* Contact form: preselect service from ?service= */
  try{
    var svc=new URLSearchParams(window.location.search).get('service');
    if(svc){ var cb=document.querySelector('input[type="checkbox"][value="'+svc+'"]'); if(cb)cb.checked=true; }
  }catch(e){}
  /* Newsletter + contact: client-side validation only; WP handles submission */
  document.querySelectorAll('form[data-validate]').forEach(function(form){
    form.addEventListener('submit',function(e){
      var email=form.querySelector('input[type="email"]');
      if(email && !/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(email.value)){ e.preventDefault(); email.setAttribute('aria-invalid','true'); email.focus(); }
    });
  });
})();
