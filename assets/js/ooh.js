/* =====================================================================
   Hashtag Media — ooh.js  (OOH Advertising page only)
   Loaded after ev-kit.js, which runs the colour flow, the hero text,
   the problem notes and the reveals.
   Hero: scrolling pins the hoarding: the site is checked, the poster
   is pasted up sheet by sheet, the lamps come on as the traffic goes
   by, a photo is taken and the proof comes in.
   Without GSAP, or with reduced motion, the finished hoarding shows.
   ===================================================================== */
(function () {
  'use strict';
  var EK = window.EK;
  if (!EK || !EK.anim) return;
  var gsap = EK.gsap, $ = EK.$, $$ = EK.$$;
  var scene = $('[data-ooh-scene]');
  if (!scene) return;

  var pin = $('[data-ooh-pin]', scene), chks = $$('[data-ooh-chk]', scene);
  var crs = $$('.ooh-cr', scene), rolls = $$('.ooh-roll', scene);
  var near = $('[data-ooh-car="near"]', scene), far = $('[data-ooh-car="far"]', scene);
  var wheels = $$('.ooh-wh', scene), proof = $('[data-ooh-proof]', scene), flash = $('[data-ek-flash]', scene);

  /* start: an empty site, lamps off, no traffic */
  scene.classList.remove('is-lit');
  gsap.set(crs, { attr: { height: 0 } });
  gsap.set(rolls, { opacity: 0 });
  gsap.set(chks, { opacity: 0, x: -10 });
  gsap.set(pin, { opacity: 0, y: -60 });
  gsap.set(near, { x: -220 });
  gsap.set(far, { x: 900 });
  gsap.set(wheels, { transformOrigin: '50% 50%' });
  gsap.set(proof, { opacity: 0, y: -16, rotation: 14 });
  gsap.set(flash, { opacity: 0 });

  var tl = gsap.timeline({ defaults: { ease: 'none' } });
  /* 1 · plan: the pin drops on the site and it gets its checks */
  tl.to(pin, { opacity: 1, y: 0, duration: .08, ease: 'bounce.out' }, .02)
    .to(chks, { opacity: 1, x: 0, duration: .05, stagger: .04, ease: 'power2.out' }, .09)
    .to(pin, { opacity: 0, y: -20, duration: .05 }, .25);
  /* 2 · install: four sheets are pasted from the top down */
  crs.forEach(function (r, i) {
    var at = .27 + i * .075, roll = rolls[i];
    tl.to(roll, { opacity: 1, duration: .01 }, at)
      .to(r, { attr: { height: 160 }, duration: .11, ease: 'power1.inOut' }, at)
      .to(roll, { attr: { y: 202 }, duration: .11, ease: 'power1.inOut' }, at)
      .to(roll, { opacity: 0, duration: .02 }, at + .11);
  });
  /* 3 · light up: the traffic goes by */
  tl.to(near, { x: 760, duration: .3, ease: 'power1.inOut' }, .6)
    .to(far, { x: -180, duration: .32, ease: 'power1.inOut' }, .6)
    .to(wheels, { rotation: 1440, duration: .32 }, .6)
  /* 4 · proof: a photo, and the proof comes in */
    .to(flash, { opacity: .85, duration: .012 }, .84)
    .to(flash, { opacity: 0, duration: .04 }, .852)
    .to(proof, { opacity: 1, y: 0, rotation: 4, duration: .07, ease: 'back.out(2)' }, .86);

  EK.hero({
    tl: tl, stepAt: [0, .25, .58, .82], length: 1.5,
    update: function (p) { scene.classList.toggle('is-lit', p > .6); }
  });
})();
