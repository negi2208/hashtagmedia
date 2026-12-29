/* =====================================================================
   Hashtag Media — stall.js  (Exhibition Stall Design page only)
   Loaded after ev-kit.js, which runs the colour flow, the hero text,
   the hall plan pins and the reveals.
   1. Hero      — scrolling pins the stall: the space is marked out, the
                  plan is drawn, the floor and walls go up, the graphics,
                  header, counter and "#" block go on, the lights come on
                  and the visitors walk in
   2. Blueprint — the numbered spot for the service you are reading lights up
   3. Compare   — the slider between the 3D visual and the real stall
   Without GSAP, or with reduced motion, everything simply shows
   (the compare slider still works).
   ===================================================================== */
(function () {
  'use strict';

  /* =================================================================
     3. COMPARE — works with or without GSAP
     ================================================================= */
  var cmp = document.querySelector('[data-st-cmp]');
  if (cmp) {
    var range = cmp.querySelector('[data-st-range]');
    var put = function () { cmp.style.setProperty('--at', range.value + '%'); };
    if (range) { range.addEventListener('input', put); put(); }
  }

  var EK = window.EK;
  if (!EK || !EK.anim) return;
  var gsap = EK.gsap, $ = EK.$, $$ = EK.$$;

  /* =================================================================
     1. HERO
     ================================================================= */
  (function () {
    var scene = $('[data-st-scene]');
    if (!scene) return;
    var tag = $('[data-st-tag]', scene), wire = $$('.st-wire polygon', scene);
    var plat = $('.st-plat', scene), back = $('.st-back', scene), side = $('.st-side', scene);
    var gfx = $$('.st-gfx', scene), fascia = $('.st-fascia', scene);
    var counter = $('.st-counter', scene), cube = $('.st-cube', scene);
    var lights = $('.st-lights', scene), ppl = $$('[data-st-p]', scene);
    var rep = $('[data-st-rep]', scene);

    /* start: just the empty space on the hall floor */
    scene.classList.remove('is-lit');
    gsap.set(tag, { opacity: 0, y: 14 });
    gsap.set(wire, { opacity: 0 });
    gsap.set(plat, { opacity: 0, y: 26 });
    gsap.set([back, side], { opacity: 0, y: 90 });
    gsap.set(gfx, { opacity: 0 });
    gsap.set(fascia, { opacity: 0, y: -70 });
    gsap.set([counter, cube], { opacity: 0, y: -50 });
    gsap.set(lights, { opacity: 0 });
    gsap.set(ppl, { opacity: 0, x: -40, y: 50 });
    gsap.set(rep, { opacity: 0, y: -14 });

    var tl = gsap.timeline({ defaults: { ease: 'none' } });
    /* 1 · plan: the space gets its tag, the stall is drawn in lines */
    tl.to(tag, { opacity: 1, y: 0, duration: .05, ease: 'back.out(2)' }, .02)
      .to(wire, { opacity: 1, duration: .03, stagger: .012 }, .06)
    /* 2 · build: floor, then the two walls rise */
      .to(plat, { opacity: 1, y: 0, duration: .07, ease: 'power2.out' }, .24)
      .to(back, { opacity: 1, y: 0, duration: .09, ease: 'power2.out' }, .3)
      .to(side, { opacity: 1, y: 0, duration: .09, ease: 'power2.out' }, .36)
      .to(wire, { opacity: 0, duration: .05 }, .42)
    /* 3 · brand: graphics, header sign, counter, "#" block */
      .to(gfx, { opacity: 1, duration: .07, stagger: .04 }, .5)
      .to(fascia, { opacity: 1, y: 0, duration: .07, ease: 'back.out(1.6)' }, .56)
      .to(counter, { opacity: 1, y: 0, duration: .07, ease: 'back.out(1.8)' }, .62)
      .to(cube, { opacity: 1, y: 0, duration: .07, ease: 'back.out(2.2)' }, .67)
    /* 4 · show day: lights on, visitors walk in, the report */
      .to(lights, { opacity: 1, duration: .03 }, .76)
      .to(ppl, { opacity: 1, x: 0, y: 0, duration: .1, stagger: .03, ease: 'power1.out' }, .8)
      .to(rep, { opacity: 1, y: 0, duration: .06, ease: 'power2.out' }, .9);

    EK.hero({
      tl: tl, stepAt: [0, .22, .48, .76], length: 1.5,
      update: function (p) { scene.classList.toggle('is-lit', p > .78); }
    });
  })();

  /* =================================================================
     2. BLUEPRINT — the spot for the service you are reading
     ================================================================= */
  (function () {
    var sec = $('[data-st-svc]');
    if (!sec) return;
    var cards = $$('[data-st-card]', sec), spots = $$('[data-st-spot]', sec), bp = $('[data-st-bp]', sec);
    EK.follow(sec, cards, bp, function (f, big) {
      var k = Math.round(f);
      spots.forEach(function (s, i) { s.classList.toggle('on', big ? i === k : i <= f + .001); });
      cards.forEach(function (c, i) { c.classList.toggle('on', big && i === k); });
    });
  })();
})();
