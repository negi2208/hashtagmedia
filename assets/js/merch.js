/* =====================================================================
   Hashtag Media — merch.js  (Brand Merchandise page only)
   Loaded after ev-kit.js, which runs the colour flow, the hero text,
   the quality-check stamps and the reveals.
   1. Hero   — scrolling pins the gift box: the sample tee is approved,
               the other items come in and get branded, everything is
               packed, the lid closes, the bow goes on and it ships
   2. Slip   — the order slip prints the line for the service you are reading
   3. Stamps — each approved stamp lands as it comes into view
   Without GSAP, or with reduced motion, everything simply shows.
   ===================================================================== */
(function () {
  'use strict';
  var EK = window.EK;
  if (!EK || !EK.anim) return;
  var gsap = EK.gsap, ST = EK.ST, $ = EK.$, $$ = EK.$$;

  /* =================================================================
     1. HERO
     ================================================================= */
  (function () {
    var scene = $('[data-mc-scene]');
    if (!scene) return;
    var items = $$('[data-mc-item]', scene);
    var tee = $('[data-mc-item="tee"]', scene);
    var rest = items.filter(function (el) { return el !== tee; });
    var restLogos = [];
    rest.forEach(function (el) { restLogos = restLogos.concat($$('.mc-logo', el)); });
    var ok = $('[data-mc-ok]', scene), tag = $('[data-mc-tag]', scene);
    var lid = $('[data-mc-lid]', scene), bow = $('[data-mc-bow]', scene);
    var label = $('[data-mc-label]', scene), rep = $('[data-mc-rep]', scene), pack = $$('[data-mc-pack]', scene);
    /* where each item sits, so it can fly into the box (300, 240) */
    var into = items.map(function (el) {
      var m = /translate\(\s*([-\d.]+)[ ,]+([-\d.]+)/.exec(el.parentNode.getAttribute('transform') || '');
      return m ? { x: 300 - parseFloat(m[1]), y: 244 - parseFloat(m[2]) } : { x: 0, y: 0 };
    });
    var teeAt = into[items.indexOf(tee)] || { x: 0, y: 0 };

    /* start: the open box, and the sample tee waiting to be approved */
    gsap.set(rest, { opacity: 0, scale: .4, transformOrigin: '50% 50%' });
    gsap.set(restLogos, { scale: 0, transformOrigin: '50% 50%' });
    gsap.set(tee, { x: teeAt.x, y: teeAt.y - 96, scale: 1.5, transformOrigin: '50% 50%' });
    gsap.set(ok, { opacity: 0, scale: 2.4, transformOrigin: '50% 50%' });
    gsap.set(lid, { x: 150, y: 82, rotation: 6, svgOrigin: '228 220' });
    gsap.set(bow, { scale: 0, transformOrigin: '50% 100%' });
    gsap.set(label, { opacity: 0, y: -24 });
    gsap.set(rep, { opacity: 0, y: -14 });

    var tl = gsap.timeline({ defaults: { ease: 'none' } });
    /* 1 · sample: approved */
    tl.to(ok, { opacity: 1, scale: 1, duration: .05, ease: 'back.out(2.4)' }, .08)
      .to(tag, { opacity: 0, duration: .04 }, .2)
    /* 2 · brand: the tee goes back, the rest come in and get the logo */
      .to(tee, { x: 0, y: 0, scale: 1, duration: .08, ease: 'power2.inOut' }, .25)
      .to(rest, { opacity: 1, scale: 1, duration: .06, stagger: .03, ease: 'back.out(1.8)' }, .29)
      .to(restLogos, { scale: 1, duration: .04, stagger: .025, ease: 'back.out(3)' }, .36)
    /* 3 · pack: into the box, lid on, bow on */
    items.forEach(function (el, i) {
      tl.to(el, { x: into[i].x, y: into[i].y, scale: .25, opacity: 0, duration: .08, ease: 'power2.in' }, .53 + i * .02);
    });
    tl.to(lid, { x: 0, y: 0, rotation: 0, duration: .07, ease: 'back.out(1.4)' }, .68)
      .to(bow, { scale: 1, duration: .04, ease: 'back.out(3)' }, .75)
    /* 4 · deliver: the label, then the order report */
      .to(pack, { scale: 1.3, duration: .07, ease: 'back.out(1.6)', svgOrigin: '300 300' }, .78)
      .to(label, { opacity: 1, y: 0, duration: .04, ease: 'back.out(2)' }, .82)
      .to(rep, { opacity: 1, y: 0, duration: .06, ease: 'power2.out' }, .87);

    EK.hero({ tl: tl, stepAt: [0, .25, .52, .78], length: 1.5 });
  })();

  /* =================================================================
     2. SLIP — one printed line per service
     ================================================================= */
  (function () {
    var sec = $('[data-mc-svc]');
    if (!sec) return;
    var cards = $$('[data-mc-card]', sec), lines = $$('[data-mc-line]', sec), slip = $('[data-mc-slip]', sec);
    EK.follow(sec, cards, slip, function (f, big) {
      var k = Math.round(f);
      lines.forEach(function (l, i) {
        l.classList.toggle('on', i <= f + .001 || (big && i <= k));
        l.classList.toggle('now', big && i === k);
      });
      cards.forEach(function (c, i) { c.classList.toggle('on', big && i === k); });
    });
  })();

  /* =================================================================
     3. STAMPS
     ================================================================= */
  (function () {
    var st = $$('[data-mc-st]');
    if (!st.length) return;
    ST.batch(st, {
      start: 'top 84%', once: true,
      onEnter: function (b) { b.forEach(function (el, i) { setTimeout(function () { el.classList.add('in'); }, i * 140); }); }
    });
  })();
})();
