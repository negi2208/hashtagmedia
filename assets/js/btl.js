/* =====================================================================
   Hashtag Media — btl.js  (BTL Activation page only)
   1. Colour flow  — the page colour eases between dark and cream
   2. Hero         — the heading rises in; scrolling pins the street:
                     the promo van drives in, its side opens into a
                     sampling counter, the crew pops up, people walk
                     over, a photo is taken and the report comes in
                     (the steps under it follow along)
   3. The problem  — each problem fills one gap in the report
   4. Services     — the route on the map is drawn stop by stop
   5. Why us       — the crew passes swing onto the rope
   6. Reveals      — headings and text come up as they enter
   Every module sits in its own function, so names never clash.
   Without GSAP, or with reduced motion, everything simply shows
   (the activation is already running).
   ===================================================================== */
(function () {
  'use strict';
  var body = document.body, html = document.documentElement;
  if (!body || !body.classList.contains('btlp')) return;
  var gsap = window.gsap, ST = window.ScrollTrigger, HM = window.HM || {};
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var anim = !!(gsap && ST) && !reduce;
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  var ready = function (cb) { if (HM.ready) HM.ready(cb); else cb(); };
  if (!anim) return;                                   // reduced motion / no GSAP: the page shows as it is
  gsap.registerPlugin(ST);
  html.classList.add('btl-js');

  /* =================================================================
     1. COLOUR FLOW — the section crossing the middle of the screen
        sets the page colour
     ================================================================= */
  (function () {
    var TONES = { ink: '#17122b', paper: '#f2ece2' };
    var toned = $$('#main [data-tone]');
    if (!toned.length) toned = $$('[data-tone]');
    if (!toned.length) return;
    html.classList.add('btl-tones');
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
     2. HERO — the heading, then the activation runs on scroll
     ================================================================= */
  (function () {
    var hero = $('[data-btl-hero]'), scene = $('[data-btl-scene]');
    if (!hero) return;
    var lines = $$('.btl-h1 .ln > span', hero), ins = $$('[data-btl-in]', hero);
    var steps = $$('[data-btl-steps] li', hero);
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

    var van = $('.btl-van', scene), wheels = $$('.btl-wh', scene), pin = $('.btl-pin', scene);
    var hatch = $('.btl-hatch', scene), awn = $('.btl-awn', scene), ctr = $('.btl-ctr', scene);
    var flags = $$('.btl-flag', scene), cups = $$('.btl-cup', scene), crew = $('.btl-crew', scene);
    var people = $$('.btl-pw', scene), bub = $('.btl-bub', scene), heart = $('.btl-heart', scene);
    var flash = $('.btl-flash', scene), rep = $('[data-btl-rep]', scene), hint = $('.btl-hint', hero);
    var DRIVE = 640;                                    // how far left the van starts
    var turns = DRIVE / (2 * Math.PI * 22) * 360;       // wheel turns for that distance

    /* start: an empty street with the spot marked.
       Each pivot is set first, while the part is still at full size
       (a pivot worked out on a part already squashed to 0 goes wrong). */
    scene.classList.remove('is-lit');
    gsap.set(van, { x: -DRIVE });
    wheels.forEach(function (w) { gsap.set(w, { svgOrigin: w.getAttribute('data-cx') + ' 282' }); });
    gsap.set([awn, hatch, ctr], { transformOrigin: '50% 0%' });
    gsap.set(flags.concat(cups), { transformOrigin: '50% 100%' });
    gsap.set(bub, { transformOrigin: '70% 100%' });
    gsap.set(heart, { transformOrigin: '50% 50%' });
    gsap.set([awn, ctr].concat(flags), { scaleY: 0 });
    gsap.set(cups.concat(bub), { scale: 0 });
    gsap.set(crew, { y: 72 });
    people.forEach(function (p) { gsap.set(p, { x: p.getAttribute('data-from') === 'r' ? 340 : -340 }); });
    gsap.set(heart, { opacity: 0, scale: .4, y: 10 });
    gsap.set(flash, { opacity: 0 });
    gsap.set(rep, { opacity: 0, y: -14 });

    var m = {};
    var measure = function () {
      var vh = window.innerHeight, H = hero.offsetHeight;
      m.pinTop = H > vh + 2 ? vh - H : 0;
      m.vh = vh;
    };
    measure();

    var tl = gsap.timeline({ defaults: { ease: 'none' } });
    tl.to(hint, { opacity: 0, duration: .05 }, 0)
      /* the van drives in and parks on the spot */
      .to(van, { x: 0, duration: .28, ease: 'power2.out' }, .02)
      .to(wheels, { rotation: turns, duration: .28, ease: 'power2.out' }, .02)
      .to(pin, { opacity: 0, duration: .06 }, .2)
      /* the side opens into a counter */
      .to(hatch, { scaleY: 0, duration: .05, ease: 'power2.in' }, .31)
      .to(awn, { scaleY: 1, duration: .07, ease: 'back.out(2)' }, .34)
      .to(flags, { scaleY: 1, duration: .07, stagger: .03, ease: 'back.out(1.6)' }, .34)
      .to(ctr, { scaleY: 1, duration: .06, ease: 'power2.out' }, .39)
      .to(crew, { y: 0, duration: .08, ease: 'back.out(1.4)' }, .42)
      .to(cups, { scale: 1, duration: .04, stagger: .02, ease: 'back.out(2)' }, .46);
    /* people walk over */
    people.forEach(function (p, i) {
      tl.to(p, { x: 0, duration: .2, ease: 'power1.out' }, .52 + i * .05);
    });
    /* sampling, a photo, the report */
    tl.to(bub, { scale: 1, duration: .05, ease: 'back.out(2)' }, .74)
      .to(heart, { opacity: 1, scale: 1, y: 0, duration: .05, ease: 'back.out(2)' }, .8)
      .to(heart, { y: -14, duration: .1 }, .85)
      .to(flash, { opacity: 1, duration: .015 }, .86)
      .to(flash, { opacity: 0, duration: .04 }, .875)
      .to(rep, { opacity: 1, y: 0, duration: .06, ease: 'power2.out' }, .88)
      .to({}, { duration: .01 }, .99);

    var stepAt = [0, .3, .52, .86];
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
      end: function () { return '+=' + Math.round(m.vh * 1.4); },
      pin: true, scrub: .6, anticipatePin: 1, invalidateOnRefresh: true,
      animation: tl,
      onRefreshInit: measure
    });
    /* the scene state follows the timeline itself, so it stays right
       while the scrub catches up after the scroll stops */
    tl.eventCallback('onUpdate', function () {
      var p = tl.progress();
      scene.classList.toggle('is-lit', p > .3);
      scene.classList.toggle('is-walk', p > .52 && p < .78);
      setSteps(p);
    });
  })();

  /* =================================================================
     3. THE PROBLEM — each problem fills one gap in the report
     ================================================================= */
  (function () {
    var sec = $('[data-btl-prob]');
    if (!sec) return;
    var rows = $$('[data-btl-rw]', sec), clip = $('[data-btl-clip]', sec);
    var wide = window.matchMedia('(min-width: 1000px)');
    /* big screens: the report stays on screen, so each problem fills its own gap */
    $$('[data-btl-pr]', sec).forEach(function (li, i) {
      var row = rows[i];
      ST.create({
        trigger: li, start: 'top 66%',
        onEnter: function () { li.classList.add('on'); if (row && wide.matches) row.classList.add('on'); },
        onLeaveBack: function () { li.classList.remove('on'); if (row && wide.matches) row.classList.remove('on'); }
      });
    });
    /* small screens: the report sits above the list, so its gaps fill in one by one when it comes in */
    if (clip) {
      ST.create({
        trigger: clip, start: 'top 70%',
        onEnter: function () {
          if (wide.matches) return;
          rows.forEach(function (r, i) { gsap.delayedCall(.25 + i * .4, function () { if (!wide.matches) r.classList.add('on'); }); });
        }
      });
    }
  })();

  /* =================================================================
     4. SERVICES — the route is drawn stop by stop
        big screens: it follows the stop cards as they scroll past
        small screens: it draws itself once the map comes in
     ================================================================= */
  (function () {
    var sec = $('[data-btl-svc]');
    if (!sec) return;
    var route = $('[data-btl-route]', sec), map = $('[data-btl-map]', sec);
    var pts = $$('[data-btl-pt]', sec), cards = $$('[data-btl-sc]', sec);
    if (!route || !pts.length || typeof route.getTotalLength !== 'function') return;
    var L = route.getTotalLength();
    /* how far along the route each stop sits */
    var at = pts.map(function (g) {
      var d = $('.dot', g), x = +d.getAttribute('cx'), y = +d.getAttribute('cy'), best = 0, bd = 1e9;
      for (var s = 0; s <= 300; s++) {
        var q = route.getPointAtLength(L * s / 300), dd = (q.x - x) * (q.x - x) + (q.y - y) * (q.y - y);
        if (dd < bd) { bd = dd; best = L * s / 300; }
      }
      return best;
    });
    var last = pts.length - 1;
    route.style.strokeDasharray = L + ' ' + L;
    var render = function (f, withCards) {
      f = Math.max(0, Math.min(last, f));
      var k = Math.min(last - 1, Math.floor(f)), len = at[k] + (at[k + 1] - at[k]) * (f - k);
      route.style.strokeDashoffset = (L - len).toFixed(1);
      pts.forEach(function (g, i) { g.classList.toggle('on', i <= f + .001); });
      cards.forEach(function (c, i) { c.classList.toggle('on', withCards && i <= f + .001 && i > f - 1); });
    };
    render(0, false);

    var mm = gsap.matchMedia();
    mm.add('(min-width: 1000px)', function () {
      var follow = function () {
        var line = window.innerHeight * .62, tops = cards.map(function (c) { return c.getBoundingClientRect().top; });
        var k = -1;
        for (var i = 0; i < tops.length; i++) if (tops[i] <= line) k = i;
        var f = k < 0 ? 0 : k >= last ? last : k + (line - tops[k]) / Math.max(1, tops[k + 1] - tops[k]);
        render(f, true);
      };
      ST.create({ trigger: sec, start: 'top bottom', end: 'bottom top', onUpdate: follow, onRefresh: follow });
      follow();
    });
    mm.add('(max-width: 999px)', function () {
      var go = { f: 0 };
      render(0, false);
      ST.create({
        trigger: map, start: 'top 72%', once: true,
        onEnter: function () { gsap.to(go, { f: last, duration: 2.6, ease: 'power1.inOut', onUpdate: function () { render(go.f, false); } }); }
      });
    });
  })();

  /* =================================================================
     5. WHY US — the crew passes swing onto the rope
     ================================================================= */
  (function () {
    var passes = $$('[data-btl-pass]');
    if (!passes.length) return;
    passes.forEach(function (p, i) { gsap.set(p, { opacity: 0, y: -40, rotation: i % 2 ? 16 : -16, transformOrigin: '50% 0%' }); });
    ST.batch(passes, {
      start: 'top 86%', once: true,
      onEnter: function (b) {
        b.forEach(function (p, i) {
          gsap.to(p, {
            opacity: 1, y: 0, rotation: 0, duration: 1.5, delay: i * .14, ease: 'elastic.out(1, .45)',
            onComplete: function () { gsap.set(p, { clearProps: 'opacity,transform,translate,rotate' }); }
          });
        });
      }
    });
  })();

  /* =================================================================
     6. REVEALS
     ================================================================= */
  var ups = $$('[data-btl-up]');
  if (ups.length) {
    gsap.set(ups, { opacity: 0, y: 32 });
    ST.batch(ups, {
      start: 'top 90%', once: true,
      onEnter: function (b) { gsap.to(b, { opacity: 1, y: 0, duration: .8, stagger: .08, ease: 'power3.out', overwrite: true }); }
    });
  }

  ready(function () { setTimeout(function () { ST.refresh(); }, 120); });
})();