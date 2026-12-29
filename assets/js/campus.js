/* =====================================================================
   Hashtag Media — campus.js  (Campus Activation page only)
   Loaded after ev-kit.js, which runs the colour flow, the hero text,
   the notice-board notes and the reveals (incl. the access passes).
   1. Hero — scrolling pins the campus: the stall plan is drawn, the
             college's permission gets stamped and pinned, the stall goes
             up, the prize wheel spins, students walk in, and a phone
             films it and posts it
   2. Map  — the campus map lights the spot for the service you are reading
   Without GSAP, or with reduced motion, everything simply shows.
   ===================================================================== */
(function () {
  'use strict';
  var EK = window.EK;
  if (!EK || !EK.anim) return;
  var gsap = EK.gsap, $ = EK.$, $$ = EK.$$;

  /* =================================================================
     1. HERO
     ================================================================= */
  (function () {
    var scene = $('[data-cp-scene]');
    if (!scene) return;
    var plan = $('[data-cp-plan]', scene), planParts = $$('[data-cp-pp]', scene);
    var perm = $('[data-cp-perm]', scene), ok = $('[data-cp-ok]', scene);
    var stall = $('[data-cp-stall]', scene), canopy = $('[data-cp-canopy]', scene), cans = $$('[data-cp-can]', scene);
    var wbox = $('[data-cp-wbox]', scene), wheel = $('[data-cp-wheel]', scene);
    var kids = $$('[data-cp-kid]', scene);
    var phone = $('[data-cp-phone]', scene), heart = $('[data-cp-heart]', scene), posted = $('[data-cp-posted]', scene);
    var rep = $('[data-cp-rep]');

    /* start: just the college and the plan.
       The letter is drawn at 62% in the corner, so 1.613 = full size,
       and x/y put it in the middle of the picture. */
    gsap.set(plan, { opacity: 1 });
    gsap.set(planParts, { opacity: 0, scale: .85, transformOrigin: '50% 100%' });
    gsap.set(perm, { x: 380, y: 40, scale: 1.613, rotation: -4, opacity: 0, transformOrigin: '50% 50%' });
    gsap.set(ok, { opacity: 0, scale: 2.4, transformOrigin: '50% 50%' });
    gsap.set(stall, { opacity: 0, scale: .6, transformOrigin: '50% 100%' });
    gsap.set(canopy, { y: -70 });
    gsap.set(cans, { scale: 0, transformOrigin: '50% 100%' });
    gsap.set(wbox, { opacity: 0, scale: .5, transformOrigin: '50% 100%' });
    gsap.set(wheel, { rotation: 0, transformOrigin: '50% 50%' });
    kids.forEach(function (k) {
      var side = +(k.getAttribute('data-cp-kid') || 1);
      gsap.set(k, { x: side * 230, opacity: 0 });
    });
    gsap.set(phone, { y: 120, rotation: -12, opacity: 0, transformOrigin: '50% 100%' });
    gsap.set([heart, posted], { scale: 0, transformOrigin: '50% 50%' });
    gsap.set(rep, { opacity: 0, y: -14 });

    var tl = gsap.timeline({ defaults: { ease: 'none' } });
    /* 1 · plan: the dashed stall outline */
    tl.to(planParts, { opacity: 1, scale: 1, duration: .06, stagger: .03, ease: 'back.out(2)' }, .02)
    /* 2 · permission: the letter drops in, gets stamped, gets pinned in the corner */
      .to(perm, { opacity: 1, y: 118, duration: .07, ease: 'power2.out' }, .22)
      .to(ok, { opacity: 1, scale: 1, duration: .04, ease: 'back.out(2.4)' }, .31)
      .to(perm, { x: 0, y: 0, scale: 1, rotation: 0, duration: .08, ease: 'power2.inOut' }, .37)
    /* 3 · activate: the stall goes up, the wheel spins, the students walk in */
      .to(plan, { opacity: 0, duration: .05 }, .46)
      .to(stall, { opacity: 1, scale: 1, duration: .07, ease: 'back.out(1.6)' }, .46)
      .to(canopy, { y: 0, duration: .07, ease: 'bounce.out' }, .5)
      .to(cans, { scale: 1, duration: .04, stagger: .015, ease: 'back.out(3)' }, .56)
      .to(wbox, { opacity: 1, scale: 1, duration: .05, ease: 'back.out(2)' }, .54)
      .to(wheel, { rotation: 900, duration: .4, ease: 'power2.out' }, .57);
    kids.forEach(function (k, i) {
      tl.to(k, { x: 0, opacity: 1, duration: .09, ease: 'power1.out' }, .58 + i * .018);
    });
    /* 4 · coverage: the phone comes up, a like, posted, then the report */
    tl.to(phone, { y: 0, rotation: 0, opacity: 1, duration: .08, ease: 'back.out(1.3)' }, .76)
      .to(heart, { scale: 1, duration: .04, ease: 'back.out(3)' }, .85)
      .to(posted, { scale: 1, duration: .04, ease: 'back.out(3)' }, .88)
      .to(rep, { opacity: 1, y: 0, duration: .06, ease: 'power2.out' }, .9);

    EK.hero({ tl: tl, stepAt: [0, .22, .46, .76], length: 1.6 });
  })();

  /* =================================================================
     2. MAP — one spot per service
     ================================================================= */
  (function () {
    var sec = $('[data-cp-svc]');
    if (!sec) return;
    var cards = $$('[data-cp-card]', sec), spots = $$('[data-cp-spot]', sec), walks = $$('[data-cp-walk]', sec), map = $('[data-cp-map]', sec);
    EK.follow(sec, cards, map, function (f, big) {
      var k = Math.round(f), now = big ? k : Math.floor(f + .001);
      spots.forEach(function (s, i) {
        var on = i <= f + .001 || (big && i <= k);
        s.classList.toggle('on', on);
        s.classList.toggle('now', f >= 0 && i === now);
        if (walks[i]) walks[i].classList.toggle('on', on);
      });
      cards.forEach(function (c, i) { c.classList.toggle('on', big && i === k); });
    });
  })();
})();
