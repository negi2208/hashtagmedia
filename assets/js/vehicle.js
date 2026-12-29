/* =====================================================================
   Hashtag Media — vehicle.js  (Vehicle Branding page only)
   Loaded after ev-kit.js, which runs the colour flow, the hero text,
   the group chat and the reveals.
   1. Hero  — scrolling pins the street: the route is planned, the auto
              is wrapped in your brand, it drives off with a branded
              canter, cab and e-rickshaw, and the report comes in
   2. Bays  — each vehicle drives into its bay as it comes into view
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
    var scene = $('[data-vb-scene]');
    if (!scene) return;
    var route = $('[data-vb-route]', scene), path = $('[data-vb-path]', scene);
    var cr = $('.vb-cr', scene), peel = $('.vb-peel', scene), bg = $('[data-vb-bg]', scene), lane = $('[data-vb-lane]', scene);
    var convoy = $('[data-vb-convoy]', scene);
    var wheels = $$('.vb-wh', scene), rep = $('[data-vb-rep]', scene), flash = $('[data-ek-flash]', scene);
    var L = path && path.getTotalLength ? path.getTotalLength() : 200;

    /* start: a plain auto, no route yet */
    gsap.set(route, { opacity: 0, y: -14, rotation: -8 });
    gsap.set(path, { strokeDasharray: L + ' ' + L, strokeDashoffset: L });
    gsap.set(cr, { attr: { width: 0 } });
    gsap.set(peel, { attr: { x: 16 }, opacity: 0 });
    gsap.set(convoy, { x: -860 });
    gsap.set(wheels, { transformOrigin: '50% 50%' });
    gsap.set(rep, { opacity: 0, y: -14 });
    gsap.set(flash, { opacity: 0 });

    var tl = gsap.timeline({ defaults: { ease: 'none' } });
    /* 1 · route: the plan comes in and its line draws */
    tl.to(route, { opacity: 1, y: 0, rotation: -2, duration: .07, ease: 'back.out(1.8)' }, .02)
      .to(path, { strokeDashoffset: 0, duration: .12, ease: 'power1.inOut' }, .07)
    /* 2 · wrap: the brand goes on, front to back */
      .to(peel, { opacity: 1, duration: .01 }, .22)
      .to(cr, { attr: { width: 98 }, duration: .18, ease: 'power1.inOut' }, .22)
      .to(peel, { attr: { x: 112 }, duration: .18, ease: 'power1.inOut' }, .22)
      .to(peel, { opacity: 0, duration: .02 }, .41)
    /* 3 · on the road: the street slides by, the convoy overtakes */
      .to(bg, { x: -600, duration: .38 }, .46)
      .to(lane, { strokeDashoffset: -600, duration: .38 }, .46)
      .to(convoy, { x: 1300, duration: .38, ease: 'power1.inOut' }, .46)
      .to(wheels, { rotation: 1800, duration: .38 }, .46)
    /* 4 · proof */
      .to(flash, { opacity: .85, duration: .012 }, .84)
      .to(flash, { opacity: 0, duration: .04 }, .852)
      .to(rep, { opacity: 1, y: 0, duration: .06, ease: 'power2.out' }, .86);

    EK.hero({
      tl: tl, stepAt: [0, .2, .45, .82], length: 1.5,
      update: function (p) { scene.classList.toggle('vb-scene-drive', p > .46 && p < .84); }
    });
  })();

  /* =================================================================
     2. BAYS — the vehicles drive in
     ================================================================= */
  (function () {
    var bays = $$('[data-vb-bay]');
    if (!bays.length) return;
    ST.batch(bays, {
      start: 'top 82%', once: true,
      onEnter: function (b) { b.forEach(function (el, i) { setTimeout(function () { el.classList.add('in'); }, i * 160); }); }
    });
  })();
})();
