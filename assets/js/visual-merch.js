/* =====================================================================
   Hashtag Media — visual-merch.js  (Visual Merchandising page only)
   1. Colour flow  — the page colour eases between dark and cream
   2. Hero         — the heading rises in; scrolling pins the shopfront
                     and dresses the window: the boxes go, the plinths
                     come up, the products move into place, the lights
                     and the sign come on and a shopper stops by
   3. The problem  — the shopper's path draws across the floor plan and
                     each problem drops its marker
   4. Services     — the swing tags drop onto their rails
   5. Why us       — the receipt prints as you scroll
   6. Let's talk   — the OPEN sign flickers on
   7. Reveals      — headings and text come up as they enter
   Every module sits in its own function, so names never clash.
   Without GSAP, or with reduced motion, everything simply shows
   (the window is already dressed).
   ===================================================================== */
(function () {
  'use strict';
  var body = document.body, html = document.documentElement;
  if (!body || !body.classList.contains('vmp')) return;
  var gsap = window.gsap, ST = window.ScrollTrigger, HM = window.HM || {};
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var anim = !!(gsap && ST) && !reduce;
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  var ready = function (cb) { if (HM.ready) HM.ready(cb); else cb(); };
  if (!anim) return;                                   // reduced motion / no GSAP: the page shows as it is
  gsap.registerPlugin(ST);
  html.classList.add('vm-js');

  /* =================================================================
     1. COLOUR FLOW — the section crossing the middle of the screen
        sets the page colour
     ================================================================= */
  (function () {
    var TONES = { ink: '#17122b', paper: '#f2ece2' };
    var toned = $$('#main [data-tone]');
    if (!toned.length) toned = $$('[data-tone]');
    if (!toned.length) return;
    html.classList.add('vm-tones');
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
     2. HERO — the heading, then the window is dressed on scroll
     ================================================================= */
  (function () {
    var hero = $('[data-vm-hero]'), scene = $('[data-vm-scene]');
    if (!hero) return;
    var lines = $$('.vm-h1 .ln > span', hero), ins = $$('[data-vm-in]', hero);
    gsap.set(lines, { yPercent: 115 });
    gsap.set(ins, { opacity: 0, y: 24 });
    if (scene) gsap.set(scene, { opacity: 0, y: 40 });
    ready(function () {
      gsap.timeline({ defaults: { ease: 'power4.out' } })
        .to(lines, { yPercent: 0, duration: 1.1, stagger: .1 }, 0)
        .to(ins, { opacity: 1, y: 0, duration: .8, stagger: .08, ease: 'power3.out' }, .25)
        .to(scene, { opacity: 1, y: 0, duration: 1.1, ease: 'expo.out' }, .3);
    });
    if (!scene) return;

    var boxes = $$('.vm-box', scene), plinths = $$('.vm-plinth', scene), prods = $$('.vm-prod', scene);
    var shopper = $('.vm-shopper', scene), hint = $('.vm-hint', hero);

    /* where the products lie before the window is dressed: a heap on the floor */
    var HEAP = [{ x: -6, y: 50, rotation: -28 }, { x: -50, y: 80, rotation: -82 }, { x: -30, y: 62, rotation: 14 }];
    gsap.set(plinths, { scaleY: 0, transformOrigin: '50% 100%' });
    prods.forEach(function (p, i) { gsap.set(p, Object.assign({ transformOrigin: '50% 50%' }, HEAP[i] || {})); });
    gsap.set(shopper, { x: 110, opacity: 0 });

    var m = {};
    var measure = function () {
      var vh = window.innerHeight, H = hero.offsetHeight;
      m.pinTop = H > vh + 2 ? vh - H : 0;
      m.vh = vh;
    };
    measure();

    var OUT = [{ x: -30, rotation: -30 }, { x: 40, rotation: 24 }, { x: 10, rotation: 50 }];
    var tl = gsap.timeline({ defaults: { ease: 'none' } });
    tl.to(hint, { opacity: 0, duration: .05 }, 0);
    /* the boxes are cleared out */
    boxes.forEach(function (b, i) {
      tl.to(b, { y: 120, x: OUT[i].x, rotation: OUT[i].rotation, transformOrigin: '50% 50%', duration: .12, ease: 'power2.in' }, .04 + i * .03);
    });
    /* the plinths come up and the products move onto them */
    tl.to(plinths, { scaleY: 1, duration: .12, ease: 'back.out(1.6)', stagger: .03 }, .16)
      .to(prods, { x: 0, y: 0, rotation: 0, duration: .16, ease: 'power3.inOut', stagger: .04 }, .24)
      /* a shopper walks up and stops */
      .to(shopper, { opacity: 1, duration: .04 }, .56)
      .to(shopper, { x: 0, duration: .22, ease: 'power1.out' }, .56)
      .to({}, { duration: .01 }, .99);

    ST.create({
      trigger: hero,
      start: function () { return m.pinTop < 0 ? 'bottom bottom' : 'top top'; },
      end: function () { return '+=' + Math.round(m.vh * 1.2); },
      pin: true, scrub: .6, anticipatePin: 1, invalidateOnRefresh: true,
      animation: tl,
      onRefreshInit: measure,
      onUpdate: function () { scene.classList.toggle('is-lit', tl.progress() > .48); }
    });
  })();

  /* =================================================================
     3. THE PROBLEM — the path draws, the markers drop
     ================================================================= */
  (function () {
    var sec = $('[data-vm-prob]'), plan = $('[data-vm-plan]', sec);
    if (!sec || !plan) return;
    var grid = $('.vm-prob-grid', sec), route = $('.route', plan), walker = $('.walker', plan);
    var len = route.getTotalLength(), st = { p: 0 };
    var draw = function () {
      var at = len * st.p, pt = route.getPointAtLength(at);
      route.style.strokeDasharray = len;
      route.style.strokeDashoffset = len - at;
      walker.setAttribute('cx', pt.x.toFixed(1)); walker.setAttribute('cy', pt.y.toFixed(1));
    };
    draw();
    var narrow = window.matchMedia('(max-width: 999px)').matches;
    gsap.to(st, {
      p: 1, ease: 'none', onUpdate: draw,
      scrollTrigger: narrow
        ? { trigger: plan, start: 'top 80%', end: 'bottom 35%', scrub: .5 }
        : { trigger: grid, start: 'top 60%', end: 'bottom 75%', scrub: .5 }
    });
    var marks = $$('[data-vm-mk]', plan);
    $$('[data-vm-pr]', sec).forEach(function (li, i) {
      var mk = marks[i];
      ST.create({
        trigger: li, start: 'top 66%',
        onEnter: function () { li.classList.add('on'); if (mk) mk.classList.add('on'); },
        onLeaveBack: function () { li.classList.remove('on'); if (mk) mk.classList.remove('on'); }
      });
    });
  })();

  /* =================================================================
     4. SERVICES — the tags drop onto their rails
     ================================================================= */
  (function () {
    var tags = $$('[data-vm-tag] .vm-tagw');
    if (!tags.length) return;
    gsap.set(tags, { opacity: 0, y: -70, rotation: function (i) { return i % 2 ? 12 : -12; } });
    ST.batch(tags, {
      start: 'top 88%', once: true,
      onEnter: function (b) {
        gsap.fromTo(b, { opacity: 0, y: -70, rotation: function (i) { return i % 2 ? 12 : -12; } }, {
          opacity: 1, y: 0, rotation: 0, duration: 1.6, ease: 'elastic.out(1, .4)', stagger: .1,
          onComplete: function () { gsap.set(this.targets(), { clearProps: 'transform,rotate,translate' }); }
        });
      }
    });
  })();

  /* =================================================================
     5. WHY US — the receipt prints
     ================================================================= */
  (function () {
    var rc = $('[data-vm-rcpt]'), paper = $('[data-vm-paper]');
    if (!rc || !paper) return;
    gsap.fromTo(paper, { yPercent: -100 }, {
      yPercent: 0, ease: 'none',
      scrollTrigger: { trigger: rc, start: 'top 75%', end: 'top 15%', scrub: .5 }
    });
  })();

  /* =================================================================
     6. LET'S TALK — the OPEN sign comes on
     ================================================================= */
  (function () {
    var sign = $('[data-vm-open]');
    if (!sign) return;
    ST.create({ trigger: sign, start: 'top 80%', once: true, onEnter: function () { sign.classList.add('on'); } });
  })();

  /* =================================================================
     7. REVEALS
     ================================================================= */
  var ups = $$('[data-vm-up]');
  if (ups.length) {
    gsap.set(ups, { opacity: 0, y: 32 });
    ST.batch(ups, {
      start: 'top 90%', once: true,
      onEnter: function (b) { gsap.to(b, { opacity: 1, y: 0, duration: .8, stagger: .08, ease: 'power3.out', overwrite: true }); }
    });
  }

  ready(function () { setTimeout(function () { ST.refresh(); }, 120); });
})();