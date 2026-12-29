/* =====================================================================
   Hashtag Media — ev-kit.js
   Shared animation for the OOH Advertising, Vehicle Branding,
   Exhibition Stall and Brand Merchandise pages. Each page also loads
   its own file (ooh.js · vehicle.js · stall.js · merch.js), which plays
   that page's pictures with the helpers in window.EK below.
   1. Colour flow   — the page colour eases between dark and cream
   2. Hero text     — the heading rises in
   3. The problem   — each problem lights its part of the picture
   4. Reveals       — headings, text and cards come up as they enter
   Helpers: EK.hero()   pins the hero and plays its picture on scroll
            EK.follow() moves a picture along as cards scroll past
   Without GSAP, or with reduced motion, everything simply shows.
   ===================================================================== */
(function () {
  'use strict';
  var body = document.body, html = document.documentElement;
  if (!body || !body.classList.contains('ekp')) return;
  var gsap = window.gsap, ST = window.ScrollTrigger, HM = window.HM || {};
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var anim = !!(gsap && ST) && !reduce;
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  var ready = function (cb) { if (HM.ready) HM.ready(cb); else cb(); };
  var later = function (cb) {
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', cb); else cb();
  };
  var EK = window.EK = { anim: anim, gsap: gsap, ST: ST, $: $, $$: $$, ready: ready };
  if (!anim) return;                                   // reduced motion / no GSAP: the page shows as it is
  gsap.registerPlugin(ST);
  html.classList.add('ek-js');
  var wide = window.matchMedia('(min-width: 1000px)');
  EK.wide = wide;

  /* =================================================================
     EK.hero — pins the hero while its timeline plays.
     o.tl      the timeline (0 → 1)
     o.stepAt  where each step chip starts (0 → 1)
     o.update  called with the progress on every frame
     ================================================================= */
  EK.hero = function (o) {
    var hero = $('[data-ek-hero]'), hint = $('.ek-hint', hero);
    if (!hero || !o.tl) return;
    var steps = $$('[data-ek-steps] li', hero), stepAt = o.stepAt || [0, .25, .5, .75];
    var m = {};
    var measure = function () {
      var vh = window.innerHeight, H = hero.offsetHeight;
      m.pinTop = H > vh + 2 ? vh - H : 0;
      m.vh = vh;
    };
    measure();
    if (hint) o.tl.to(hint, { opacity: 0, duration: .04 }, 0);
    o.tl.to({}, { duration: .01 }, .99);
    var setSteps = function (p) {
      var cur = 0;
      for (var i = 0; i < stepAt.length; i++) if (p >= stepAt[i]) cur = i;
      steps.forEach(function (li, i) {
        li.classList.toggle('on', i < cur || (i === cur && p > .96));
        li.classList.toggle('now', i === cur && p <= .96);
      });
    };
    setSteps(0);
    ST.create({
      trigger: hero,
      start: function () { return m.pinTop < 0 ? 'bottom bottom' : 'top top'; },
      end: function () { return '+=' + Math.round(m.vh * (o.length || 1.5)); },
      pin: true, scrub: .6, anticipatePin: 1, invalidateOnRefresh: true,
      animation: o.tl,
      onRefreshInit: measure
    });
    /* the picture follows the timeline itself, so it stays right
       while the scrub catches up after the scroll stops */
    o.tl.eventCallback('onUpdate', function () {
      var p = o.tl.progress();
      setSteps(p);
      if (o.update) o.update(p);
    });
  };

  /* =================================================================
     EK.follow — big screens: render(f) follows the cards as they scroll
     past (f goes 0 → cards-1). Small screens: it plays once when the
     picture comes in.
     ================================================================= */
  EK.follow = function (sec, cards, pic, render) {
    if (!sec || !cards.length) return;
    var last = cards.length - 1;
    var mm = gsap.matchMedia();
    mm.add('(min-width: 1000px)', function () {
      var go = function () {
        var line = window.innerHeight * .62, tops = cards.map(function (c) { return c.getBoundingClientRect().top; });
        var k = -1;
        for (var i = 0; i < tops.length; i++) if (tops[i] <= line) k = i;
        var f = k < 0 ? -1 : k >= last ? last : k + (line - tops[k]) / Math.max(1, tops[k + 1] - tops[k]);
        render(f, true);
      };
      ST.create({ trigger: sec, start: 'top bottom', end: 'bottom top', onUpdate: go, onRefresh: go });
      go();
    });
    mm.add('(max-width: 999px)', function () {
      var st = { f: -1 };
      render(-1, false);
      ST.create({
        trigger: pic || sec, start: 'top 72%', once: true,
        onEnter: function () { gsap.to(st, { f: last, duration: .5 + cards.length * .4, ease: 'power1.inOut', onUpdate: function () { render(st.f, false); } }); }
      });
    });
  };

  /* =================================================================
     1. COLOUR FLOW — the section crossing the middle of the screen
        sets the page colour
     ================================================================= */
  (function () {
    var TONES = { ink: '#17122b', paper: '#f2ece2', violet: '#5233ee' };
    var toned = $$('#main [data-tone]');
    if (!toned.length) toned = $$('[data-tone]');
    if (!toned.length) return;
    html.classList.add('ek-tones');
    var cur = '', queued = false;
    var pick = function () {
      queued = false;
      var line = window.innerHeight * .5, p = toned[0];
      for (var i = 0; i < toned.length; i++) {
        if (toned[i].getBoundingClientRect().top <= line) p = toned[i]; else break;
      }
      var t = p.getAttribute('data-tone');
      if (t !== cur && TONES[t]) { cur = t; body.style.backgroundColor = TONES[t]; }
    };
    var queue = function () { if (!queued) { queued = true; requestAnimationFrame(pick); } };
    window.addEventListener('scroll', queue, { passive: true });
    window.addEventListener('resize', queue);
    ST.addEventListener('refresh', queue);
    setInterval(queue, 1000);
    pick();
  })();

  /* =================================================================
     2. HERO TEXT — the heading rises in, then the picture
     ================================================================= */
  (function () {
    var hero = $('[data-ek-hero]');
    if (!hero) return;
    var lines = $$('.ek-h1 .ln > span', hero), ins = $$('[data-ek-in]', hero), stage = $('.ek-stage', hero);
    gsap.set(lines, { yPercent: 115 });
    gsap.set(ins, { opacity: 0, y: 24 });
    if (stage) gsap.set(stage, { opacity: 0, y: 40 });
    ready(function () {
      gsap.timeline({ defaults: { ease: 'power4.out' } })
        .to(lines, { yPercent: 0, duration: 1.1, stagger: .1 }, 0)
        .to(ins, { opacity: 1, y: 0, duration: .8, stagger: .08, ease: 'power3.out' }, .25)
        .to(stage || [], { opacity: 1, y: 0, duration: 1.1, ease: 'expo.out' }, .3);
    });
  })();

  /* sections below the hero are set up after the page file has pinned
     the hero, so their start points are worked out below the pin */
  later(function () {
    /* =================================================================
       3. THE PROBLEM — problem n lights part n of the picture
          ([data-ek-pv] items, in the same order)
       ================================================================= */
    (function () {
      var sec = $('[data-ek-prob]');
      if (!sec) return;
      /* parts go by order, or by number when they carry one (data-ek-pv="2"),
         so one problem can light several bits of the picture */
      var parts = [], vis = $('[data-ek-vis]', sec);
      $$('[data-ek-pv]', sec).forEach(function (el, k) {
        var v = el.getAttribute('data-ek-pv'), i = v === '' ? k : +v;
        (parts[i] = parts[i] || []).push(el);
      });
      var set = function (i, on) { (parts[i] || []).forEach(function (el) { el.classList.toggle('on', on); }); };
      $$('[data-ek-pr]', sec).forEach(function (li, i) {
        ST.create({
          trigger: li, start: 'top 66%',
          onEnter: function () { li.classList.add('on'); if (wide.matches) set(i, true); },
          onLeaveBack: function () { li.classList.remove('on'); if (wide.matches) set(i, false); }
        });
      });
      /* small screens: the picture sits above the list, so its parts light one by one when it comes in */
      if (vis) {
        ST.create({
          trigger: vis, start: 'top 70%',
          onEnter: function () {
            if (wide.matches) return;
            parts.forEach(function (p, i) { gsap.delayedCall(.25 + i * .45, function () { if (!wide.matches) set(i, true); }); });
          }
        });
      }
    })();

    /* =================================================================
       4. REVEALS — [data-ek-up] rises in; [data-ek-pop] drops in with a
          little tilt (data-r = the tilt it starts from)
       ================================================================= */
    var ups = $$('[data-ek-up]');
    if (ups.length) {
      gsap.set(ups, { opacity: 0, y: 32 });
      ST.batch(ups, {
        start: 'top 90%', once: true,
        onEnter: function (b) { gsap.to(b, { opacity: 1, y: 0, duration: .8, stagger: .08, ease: 'power3.out', overwrite: true }); }
      });
    }
    var pops = $$('[data-ek-pop]');
    if (pops.length) {
      pops.forEach(function (p) { gsap.set(p, { opacity: 0, y: 60, rotation: +(p.getAttribute('data-r') || 0) }); });
      ST.batch(pops, {
        start: 'top 88%', once: true,
        onEnter: function (b) {
          b.forEach(function (p, i) {
            gsap.to(p, {
              opacity: 1, y: 0, rotation: 0, duration: 1.1, delay: i * .12, ease: 'back.out(1.5)',
              onComplete: function () { p.classList.add('in'); gsap.set(p, { clearProps: 'opacity,transform,translate,rotate' }); }
            });
          });
        }
      });
    }

    ready(function () { setTimeout(function () { ST.refresh(); }, 120); });
  });
})();
