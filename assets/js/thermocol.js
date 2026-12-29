/* =====================================================================
   Hashtag Media — thermocol.js  (Thermocol 3D Structures page only)
   1. Colour flow  — the page colour eases between dark and cream
   2. Hero         — the heading rises in; scrolling pins the piece:
                     the hot wire runs across the block, the offcuts
                     drop away, the letters are painted, the lights
                     come on (the steps under it follow along)
   3. The problem  — each problem stamps the stock catalogue
   4. Services     — the foam slabs are cut out by a hot wire
   5. Why us       — the shipping labels stick onto the crate
   6. Reveals      — headings and text come up as they enter
   Every module sits in its own function, so names never clash.
   Without GSAP, or with reduced motion, everything simply shows
   (the piece is already finished).
   ===================================================================== */
(function () {
  'use strict';
  var body = document.body, html = document.documentElement;
  if (!body || !body.classList.contains('tcp')) return;
  var gsap = window.gsap, ST = window.ScrollTrigger, HM = window.HM || {};
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var anim = !!(gsap && ST) && !reduce;
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  var ready = function (cb) { if (HM.ready) HM.ready(cb); else cb(); };
  if (!anim) return;                                   // reduced motion / no GSAP: the page shows as it is
  gsap.registerPlugin(ST);
  html.classList.add('tc-js');

  /* =================================================================
     1. COLOUR FLOW — the section crossing the middle of the screen
        sets the page colour
     ================================================================= */
  (function () {
    var TONES = { ink: '#17122b', paper: '#f2ece2' };
    var toned = $$('#main [data-tone]');
    if (!toned.length) toned = $$('[data-tone]');
    if (!toned.length) return;
    html.classList.add('tc-tones');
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
     2. HERO — the heading, then the block is cut on scroll
     ================================================================= */
  (function () {
    var hero = $('[data-tc-hero]'), scene = $('[data-tc-scene]');
    if (!hero) return;
    var lines = $$('.tc-h1 .ln > span', hero), ins = $$('[data-tc-in]', hero);
    var steps = $$('[data-tc-steps] li', hero);
    gsap.set(lines, { yPercent: 115 });
    gsap.set(ins, { opacity: 0, y: 24 });
    if (scene) gsap.set(scene.parentNode, { opacity: 0, y: 40 });
    ready(function () {
      gsap.timeline({ defaults: { ease: 'power4.out' } })
        .to(lines, { yPercent: 0, duration: 1.1, stagger: .1 }, 0)
        .to(ins, { opacity: 1, y: 0, duration: .8, stagger: .08, ease: 'power3.out' }, .25)
        .to(scene ? scene.parentNode : [], { opacity: 1, y: 0, duration: 1.1, ease: 'expo.out' }, .3);
    });
    if (!scene) return;

    var cutter = $('.tc-cutter', scene), mark = $('.tc-mark', scene), note = $('.tc-note', scene);
    var chunks = $$('.tc-chunk', scene), clips = $$('.tc-pc', scene), hint = $('.tc-hint', hero);

    /* start: the paint is not on yet, the cutter waits on the left */
    clips.forEach(function (r) { gsap.set(r, { attr: { y: 366, height: 0 } }); });
    gsap.set(cutter, { x: 8, opacity: 0 });

    var m = {};
    var measure = function () {
      var vh = window.innerHeight, H = hero.offsetHeight;
      m.pinTop = H > vh + 2 ? vh - H : 0;
      m.vh = vh;
    };
    measure();

    var tl = gsap.timeline({ defaults: { ease: 'none' } });
    tl.to(hint, { opacity: 0, duration: .05 }, 0)
      /* the hot wire runs across the block */
      .to(cutter, { opacity: 1, duration: .03 }, .02)
      .to(cutter, { x: 592, duration: .38 }, .04)
      .to([mark, note], { opacity: 0, duration: .08 }, .36)
      .to(cutter, { opacity: 0, duration: .05 }, .42);
    /* each offcut drops just after the wire passes it */
    chunks.forEach(function (c, i) {
      var at = .08 + i * .055;
      tl.to(c, { y: 240, x: (i % 2 ? 26 : -26), rotation: (i % 2 ? 24 : -30), svgOrigin: (80 + i * 88) + ' 300', opacity: 0, duration: .14, ease: 'power2.in' }, at);
    });
    /* the letters are painted one by one */
    clips.forEach(function (r, i) {
      tl.to(r, { attr: { y: 176, height: 190 }, duration: .1, ease: 'power2.inOut' }, .48 + i * .04);
    });
    tl.to({}, { duration: .01 }, .99);

    var stepAt = [0, .06, .46, .76];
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
      end: function () { return '+=' + Math.round(m.vh * 1.3); },
      pin: true, scrub: .6, anticipatePin: 1, invalidateOnRefresh: true,
      animation: tl,
      onRefreshInit: measure,
      onUpdate: function () {
        var p = tl.progress();
        scene.classList.toggle('is-lit', p > .76);
        setSteps(p);
      }
    });
  })();

  /* =================================================================
     3. THE PROBLEM — each problem stamps the catalogue
     ================================================================= */
  (function () {
    var sec = $('[data-tc-prob]');
    if (!sec) return;
    var stamps = $$('[data-tc-st]', sec);
    $$('[data-tc-pr]', sec).forEach(function (li, i) {
      var st = stamps[i];
      ST.create({
        trigger: li, start: 'top 66%',
        onEnter: function () { li.classList.add('on'); if (st) st.classList.add('on'); },
        onLeaveBack: function () { li.classList.remove('on'); if (st) st.classList.remove('on'); }
      });
    });
  })();

  /* =================================================================
     4. SERVICES — each slab is cut out by a hot wire
     ================================================================= */
  (function () {
    var cards = $$('[data-tc-slab]');
    if (!cards.length) return;
    cards.forEach(function (li) {
      gsap.set($('.tc-slab', li), { clipPath: 'inset(0% 100% 0% 0% round 18px)' });
    });
    ST.batch(cards, {
      start: 'top 86%', once: true,
      onEnter: function (b) {
        b.forEach(function (li, i) {
          var slab = $('.tc-slab', li), wire = $('.tc-slab-wire', li);
          gsap.timeline({ delay: i * .14 })
            .set(wire, { opacity: 1, left: '0%' })
            .fromTo(slab, { clipPath: 'inset(0% 100% 0% 0% round 18px)' }, { clipPath: 'inset(0% 0% 0% 0% round 18px)', duration: .9, ease: 'power2.inOut' }, 0)
            .fromTo(wire, { left: '0%' }, { left: '100%', duration: .9, ease: 'power2.inOut' }, 0)
            .to(wire, { opacity: 0, duration: .25 }, .85)
            .add(function () { gsap.set(slab, { clearProps: 'clipPath' }); });
        });
      }
    });
  })();

  /* =================================================================
     5. WHY US — the labels stick onto the crate
     ================================================================= */
  (function () {
    var crate = $('[data-tc-crate]'), labels = $$('[data-tc-lb]');
    if (!crate || !labels.length) return;
    gsap.set(labels, { opacity: 0, scale: 1.25, y: -20 });
    ST.create({
      trigger: crate, start: 'top 72%', once: true,
      onEnter: function () {
        gsap.fromTo(labels, { opacity: 0, scale: 1.25, y: -20 }, {
          opacity: 1, scale: 1, y: 0, duration: .55, ease: 'back.out(2)', stagger: .18,
          onComplete: function () { gsap.set(labels, { clearProps: 'opacity,scale,translate,transform' }); }
        });
      }
    });
  })();

  /* =================================================================
     6. REVEALS
     ================================================================= */
  var ups = $$('[data-tc-up]');
  if (ups.length) {
    gsap.set(ups, { opacity: 0, y: 32 });
    ST.batch(ups, {
      start: 'top 90%', once: true,
      onEnter: function (b) { gsap.to(b, { opacity: 1, y: 0, duration: .8, stagger: .08, ease: 'power3.out', overwrite: true }); }
    });
  }

  ready(function () { setTimeout(function () { ST.refresh(); }, 120); });
})();