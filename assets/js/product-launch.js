/* =====================================================================
   Hashtag Media — product-launch.js  (Product Launch Events page only)
   1. Colour flow  — the page colour eases between dark and cream
   2. Hero         — the heading rises in; scrolling pins the stage:
                     3-2-1 on the big screen, the cloth is pulled off,
                     the spotlights come up and the press cameras flash
   3. The problem  — the buzz line draws as you read the problems
   4. Services     — each card's cover lifts as it comes in
   5. Why us       — the key words get marked
   6. Reveals      — headings and text come up as they enter
   Every module sits in its own function, so names never clash.
   Without GSAP, or with reduced motion, everything simply shows
   (the product is already revealed).
   ===================================================================== */
(function () {
  'use strict';
  var body = document.body, html = document.documentElement;
  if (!body || !body.classList.contains('pdlp')) return;
  var gsap = window.gsap, ST = window.ScrollTrigger, HM = window.HM || {};
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var anim = !!(gsap && ST) && !reduce;
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  var ready = function (cb) { if (HM.ready) HM.ready(cb); else cb(); };
  if (!anim) return;                                   // reduced motion / no GSAP: the page shows as it is
  gsap.registerPlugin(ST);
  html.classList.add('pdl-js');

  /* =================================================================
     1. COLOUR FLOW — the section crossing the middle of the screen
        sets the page colour
     ================================================================= */
  (function () {
    var TONES = { ink: '#17122b', paper: '#f2ece2' };
    var toned = $$('#main [data-tone]');
    if (!toned.length) toned = $$('[data-tone]');
    if (!toned.length) return;
    html.classList.add('pdl-tones');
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
     2. HERO — the heading, then the reveal on scroll
     ================================================================= */
  (function () {
    var hero = $('[data-pdl-hero]'), stage = $('[data-pdl-stage]');
    if (!hero) return;
    var lines = $$('.pdl-h1 .ln > span', hero), ins = $$('[data-pdl-in]', hero);
    gsap.set(lines, { yPercent: 115 });
    gsap.set(ins, { opacity: 0, y: 24 });
    if (stage) gsap.set(stage, { opacity: 0, y: 40 });
    ready(function () {
      gsap.timeline({ defaults: { ease: 'power4.out' } })
        .to(lines, { yPercent: 0, duration: 1.1, stagger: .1 }, 0)
        .to(ins, { opacity: 1, y: 0, duration: .8, stagger: .08, ease: 'power3.out' }, .25)
        .to(stage, { opacity: 1, y: 0, duration: 1.1, ease: 'expo.out' }, .3);
    });
    if (!stage) return;

    var s0 = $('.pdl-scr.s0', stage), nums = $$('.pdl-scr.n', stage), s1 = $('.pdl-scr.s1', stage);
    var beams = $$('.pdl-beam', stage), rays = $('.pdl-rays', stage), cloth = $('.pdl-cloth', stage);
    var prod = $('.pdl-prod', stage), tag = $('.pdl-new', stage), hint = $('.pdl-hint', hero);
    var press = $$('.pdl-ph', stage), flash = $('.pdl-flash', stage);

    gsap.set(nums, { opacity: 0, scale: 1.5 });
    gsap.set(s1, { opacity: 0, scale: .6 });
    gsap.set(rays, { opacity: 0, scale: .6 });
    gsap.set(tag, { scale: 0, rotation: -40 });

    var m = {};
    var measure = function () {
      var vh = window.innerHeight, H = hero.offsetHeight;
      m.pinTop = H > vh + 2 ? vh - H : 0;
      m.vh = vh;
    };
    measure();

    var tl = gsap.timeline({ defaults: { ease: 'none' } });
    tl.to(hint, { opacity: 0, duration: .05 }, 0)
      .to(s0, { opacity: 0, y: -12, duration: .04 }, .03)
      .to(beams, { opacity: .38, duration: .22 }, .06);
    /* 3 · 2 · 1 on the big screen */
    nums.forEach(function (n, i) {
      var at = .08 + i * .075;
      tl.to(n, { opacity: 1, scale: 1, duration: .03, ease: 'power2.out' }, at)
        .to(n, { opacity: 0, scale: .7, duration: .03, ease: 'power2.in' }, at + .05);
    });
    /* the cloth tightens, then flies off */
    tl.to(cloth, { scaleY: .95, scaleX: 1.03, duration: .03 }, .27)
      .to(cloth, { yPercent: -125, xPercent: 45, rotation: 24, scaleX: .7, scaleY: .9, duration: .14, ease: 'power2.in' }, .31)
      .to(cloth, { opacity: 0, duration: .04 }, .41)
      /* the product, the lights and the screen */
      .to(beams, { opacity: 1, duration: .05 }, .33)
      .to(rays, { opacity: 1, scale: 1, duration: .12, ease: 'power2.out' }, .33)
      .fromTo(prod, { scale: .9 }, { scale: 1, duration: .1, ease: 'back.out(3)' }, .34)
      .to(s1, { opacity: 1, scale: 1, duration: .06, ease: 'back.out(2)' }, .34)
      .to(tag, { scale: 1, rotation: 14, duration: .06, ease: 'back.out(3)' }, .43)
      .to({}, { duration: .01 }, .99);                 // the cameras flash over the rest

    /* camera flashes, fired as the scroll passes each point */
    var SHOTS = [.47, .53, .58, .64, .7, .76, .82, .88], CAMS = [2, 0, 4, 1, 3, 0, 2, 4], last = 0;
    var fire = function (i) {
      var ph = press[CAMS[i] % press.length];
      if (ph) gsap.fromTo(ph, { '--fl': 1 }, { '--fl': 0, duration: .55, ease: 'power2.out', overwrite: true });
      gsap.fromTo(flash, { opacity: .6 }, { opacity: 0, duration: .45, ease: 'power2.out', overwrite: true });
    };

    ST.create({
      trigger: hero,
      start: function () { return m.pinTop < 0 ? 'bottom bottom' : 'top top'; },
      end: function () { return '+=' + Math.round(m.vh * 1.25); },
      pin: true, scrub: .6, anticipatePin: 1, invalidateOnRefresh: true,
      animation: tl,
      onRefreshInit: measure,
      onUpdate: function () {
        var p = tl.progress();
        stage.classList.toggle('is-on', p > .06);
        stage.classList.toggle('is-live', p > .36);
        if (p > last) SHOTS.forEach(function (at, i) { if (last < at && p >= at) fire(i); });
        last = p;
      }
    });
  })();

  /* =================================================================
     3. THE PROBLEM — the buzz line draws, the problems light up
     ================================================================= */
  (function () {
    var sec = $('[data-pdl-prob]'), chart = $('[data-pdl-chart]', sec);
    if (!sec || !chart) return;
    var grid = $('.pdl-prob-grid', sec), line = $('.pdl-plot .line', chart), dot = $('.pdl-plot .dot', chart), clip = $('.pdl-clip', chart);
    var len = line.getTotalLength(), st = { p: 0 };
    var draw = function () {
      var at = len * st.p, pt = line.getPointAtLength(at);
      line.style.strokeDasharray = len;
      line.style.strokeDashoffset = len - at;
      dot.setAttribute('cx', pt.x.toFixed(1)); dot.setAttribute('cy', pt.y.toFixed(1));
      clip.setAttribute('width', pt.x.toFixed(1));
    };
    draw();
    var narrow = window.matchMedia('(max-width: 999px)').matches;
    gsap.to(st, {
      p: 1, ease: 'none', onUpdate: draw,
      scrollTrigger: narrow
        ? { trigger: chart, start: 'top 80%', end: 'bottom 35%', scrub: .5 }
        : { trigger: grid, start: 'top 60%', end: 'bottom 75%', scrub: .5 }
    });
    $$('[data-pdl-pr]', sec).forEach(function (li) {
      ST.create({
        trigger: li, start: 'top 66%',
        onEnter: function () { li.classList.add('on'); },
        onLeaveBack: function () { li.classList.remove('on'); }
      });
    });
  })();

  /* =================================================================
     4. SERVICES — the covers lift
     ================================================================= */
  (function () {
    var cards = $$('[data-pdl-card]');
    if (!cards.length) return;
    var cols = function () { var w = window.innerWidth; return w >= 1200 ? 4 : w >= 640 ? 2 : 1; };
    cards.forEach(function (c, i) {
      var cover = $('.pdl-cover', c), inner = $('.pdl-card', c);
      ST.create({
        trigger: c, start: 'top 84%', once: true,
        onEnter: function () {
          var d = (i % cols()) * .12;
          gsap.timeline({ delay: d })
            .to(cover, { yPercent: -112, rotation: -3, duration: .95, ease: 'expo.inOut' }, 0)
            .from(inner, { y: 24, duration: .9, ease: 'power3.out' }, .25)
            .set(cover, { display: 'none' });
        }
      });
    });
  })();

  /* =================================================================
     5. WHY US — the key words get marked
     ================================================================= */
  $$('[data-pdl-wy]').forEach(function (row) {
    ST.create({ trigger: row, start: 'top 80%', once: true, onEnter: function () { row.classList.add('on'); } });
  });

  /* =================================================================
     6. REVEALS
     ================================================================= */
  var ups = $$('[data-pdl-up]');
  if (ups.length) {
    gsap.set(ups, { opacity: 0, y: 32 });
    ST.batch(ups, {
      start: 'top 90%', once: true,
      onEnter: function (b) { gsap.to(b, { opacity: 1, y: 0, duration: .8, stagger: .08, ease: 'power3.out', overwrite: true }); }
    });
  }

  ready(function () { setTimeout(function () { ST.refresh(); }, 120); });
})();