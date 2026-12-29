/* =====================================================================
   Hashtag Media — wedding.js  (Wedding Planning page only)
   1. Colour flow  — the page colour eases between dark and cream
   2. Hero         — the heading rises in; scrolling pins the mandap and
                     builds it over the dashed plan: pillars, canopy,
                     marigold strings, then the lights, diyas and petals
   3. The problem  — the notifications land on the phone one by one
   4. Services     — the arch cards open up
   5. Why us       — the marigold string reaches each reason
   6. Reveals      — headings and text come up as they enter
   Every module sits in its own function, so names never clash.
   Without GSAP, or with reduced motion, everything simply shows
   (the mandap is already built and lit).
   ===================================================================== */
(function () {
  'use strict';
  var body = document.body, html = document.documentElement;
  if (!body || !body.classList.contains('wedp')) return;
  var gsap = window.gsap, ST = window.ScrollTrigger, HM = window.HM || {};
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var anim = !!(gsap && ST) && !reduce;
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  var ready = function (cb) { if (HM.ready) HM.ready(cb); else cb(); };
  if (!anim) return;                                   // reduced motion / no GSAP: the page shows as it is
  gsap.registerPlugin(ST);
  html.classList.add('wed-js');

  /* =================================================================
     1. COLOUR FLOW — the section crossing the middle of the screen
        sets the page colour
     ================================================================= */
  (function () {
    var TONES = { ink: '#17122b', paper: '#f2ece2' };
    var toned = $$('#main [data-tone]');
    if (!toned.length) toned = $$('[data-tone]');
    if (!toned.length) return;
    html.classList.add('wed-tones');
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
     2. HERO — the heading, then the mandap is built on scroll
     ================================================================= */
  (function () {
    var hero = $('[data-wed-hero]'), scene = $('[data-wed-scene]');
    if (!hero) return;
    var lines = $$('.wed-h1 .ln > span', hero), ins = $$('[data-wed-in]', hero);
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

    var bp = $('.wed-bp', scene), fp = $('.wed-fp', scene), roof = $('.wed-roof', scene);
    var ladis = $$('.wed-ladi', scene), wclip = $('.wed-wclip', scene), plan = $('.wed-plan', scene);
    var hint = $('.wed-hint', hero);

    gsap.set([bp, fp], { scaleY: 0, transformOrigin: '50% 100%' });
    gsap.set(roof, { y: -150, opacity: 0 });
    gsap.set(ladis, { scaleY: 0, transformOrigin: '50% 0%' });
    gsap.set(wclip, { attr: { height: 0 } });

    var m = {};
    var measure = function () {
      var vh = window.innerHeight, H = hero.offsetHeight;
      m.pinTop = H > vh + 2 ? vh - H : 0;
      m.vh = vh;
    };
    measure();

    var tl = gsap.timeline({ defaults: { ease: 'none' } });
    tl.to(hint, { opacity: 0, duration: .05 }, 0)
      /* the pillars go up */
      .to(bp, { scaleY: 1, duration: .14, ease: 'power2.out' }, .03)
      .to(fp, { scaleY: 1, duration: .16, ease: 'power3.out' }, .06)
      /* the canopy comes down onto them */
      .to(roof, { opacity: 1, duration: .04 }, .2)
      .to(roof, { y: 0, duration: .16, ease: 'back.out(1.3)' }, .2)
      .to(plan, { opacity: 0, duration: .1 }, .32)
      /* the marigold strings drop, from the middle out */
      .to(ladis, { scaleY: 1, duration: .1, ease: 'power2.out', stagger: { each: .02, from: 'center' } }, .36)
      /* and the pillars get wrapped */
      .to(wclip, { attr: { height: 212 }, duration: .14 }, .5)
      .to({}, { duration: .01 }, .99);                 // lights and petals over the rest

    ST.create({
      trigger: hero,
      start: function () { return m.pinTop < 0 ? 'bottom bottom' : 'top top'; },
      end: function () { return '+=' + Math.round(m.vh * 1.2); },
      pin: true, scrub: .6, anticipatePin: 1, invalidateOnRefresh: true,
      animation: tl,
      onRefreshInit: measure,
      onUpdate: function () {
        var p = tl.progress();
        scene.classList.toggle('is-lit', p > .64);
        scene.classList.toggle('is-live', p > .7);
      }
    });
  })();

  /* =================================================================
     3. THE PROBLEM — the notifications land one by one
     ================================================================= */
  (function () {
    var phone = $('[data-wed-phone]');
    if (!phone) return;
    var t = 0;
    var buzz = function () {
      phone.classList.remove('buzz');
      void phone.offsetWidth;                          // restart the shake
      phone.classList.add('buzz');
      clearTimeout(t);
      t = setTimeout(function () { phone.classList.remove('buzz'); }, 460);
    };
    $$('[data-wed-note]', phone).forEach(function (n) {
      ST.create({
        trigger: n, start: 'top 82%',
        onEnter: function () { n.classList.add('in'); buzz(); },
        onLeaveBack: function () { n.classList.remove('in'); }
      });
    });
  })();

  /* =================================================================
     4. SERVICES — the arches open up
     ================================================================= */
  (function () {
    var cards = $$('[data-wed-card] .wed-card');
    if (!cards.length) return;
    gsap.set(cards, { clipPath: 'circle(0% at 50% 100%)' });
    gsap.set($$('.wed-card-ic'), { scale: 0, rotation: -90 });
    ST.batch(cards, {
      start: 'top 86%', once: true,
      onEnter: function (b) {
        gsap.to(b, {
          clipPath: 'circle(150% at 50% 100%)', duration: 1.1, ease: 'power3.inOut', stagger: .12,
          onComplete: function () { gsap.set(this.targets(), { clearProps: 'clipPath' }); }
        });
        gsap.fromTo(b.map(function (c) { return $('.wed-card-ic', c); }), { scale: 0, rotation: -90 }, {
          scale: 1, rotation: 0, duration: .7, ease: 'back.out(2.2)', stagger: .12, delay: .45,
          onComplete: function () { gsap.set(this.targets(), { clearProps: 'transform,scale,rotate' }); }
        });
      }
    });
  })();

  /* =================================================================
     5. WHY US — the string reaches each reason
     ================================================================= */
  $$('.wed-vow').forEach(function (row) {
    ST.create({
      trigger: row, start: 'top 68%',
      onEnter: function () { row.classList.add('on'); },
      onLeaveBack: function () { row.classList.remove('on'); }
    });
  });

  /* =================================================================
     6. REVEALS
     ================================================================= */
  var ups = $$('[data-wed-up]');
  if (ups.length) {
    gsap.set(ups, { opacity: 0, y: 32 });
    ST.batch(ups, {
      start: 'top 90%', once: true,
      onEnter: function (b) { gsap.to(b, { opacity: 1, y: 0, duration: .8, stagger: .08, ease: 'power3.out', overwrite: true }); }
    });
  }

  ready(function () { setTimeout(function () { ST.refresh(); }, 120); });
})();