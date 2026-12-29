/* =====================================================================
   Hashtag Media — store-launch.js  (Store Launch Events page only)
   1. Colour flow  — the page colour eases between dark and cream
   2. Hero         — the heading rises in; scrolling pins the shop:
                     the scissors cut the ribbon (confetti), the shutter
                     rolls up, the sign flips to "We're open" and
                     people walk in
   3. The problem  — the receipt prints out as you scroll, each problem
                     gets its cross as it leaves the printer
   4. Services     — the tags drop onto their hooks and swing; they
                     swing again when the mouse brushes past
   5. Why us       — each reason lands on the card as a stamp
   6. Reveals      — headings and text come up as they enter
   Every module sits in its own function, so names never clash.
   Without GSAP, or with reduced motion, everything simply shows
   (the shop is already open).
   ===================================================================== */
(function () {
  'use strict';
  var body = document.body, html = document.documentElement;
  if (!body || !body.classList.contains('slp')) return;
  var gsap = window.gsap, ST = window.ScrollTrigger, HM = window.HM || {};
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var anim = !!(gsap && ST) && !reduce;
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  var ready = function (cb) { if (HM.ready) HM.ready(cb); else cb(); };
  if (anim) { gsap.registerPlugin(ST); html.classList.add('sl-js'); }

  /* =================================================================
     1. COLOUR FLOW — the section crossing 60% down the screen sets
        the page colour (only with animation on)
     ================================================================= */
  (function () {
    if (!anim) return;                                 // reduced motion / no GSAP: each section keeps its own colour
    var TONES = { ink: '#17122b', paper: '#f2ece2' };
    var toned = $$('#main [data-tone]');
    if (!toned.length) toned = $$('[data-tone]');
    if (!toned.length) return;
    html.classList.add('sl-tones');
    var cur = '', queued = false;
    var pick = function () {
      queued = false;
      var line = window.innerHeight * .6, p = toned[0];
      for (var i = 0; i < toned.length; i++) {
        if (toned[i].getBoundingClientRect().top <= line) p = toned[i]; else break;
      }
      var t = p.getAttribute('data-tone');
      if (t !== cur && TONES[t]) { cur = t; body.style.backgroundColor = TONES[t]; }
    };
    var queue = function () { if (!queued) { queued = true; requestAnimationFrame(pick); } };
    window.addEventListener('scroll', queue, { passive: true });
    window.addEventListener('resize', queue);
    if (ST) ST.addEventListener('refresh', queue);
    setInterval(queue, 1000);
    pick();
  })();

  if (!anim) return;

  /* =================================================================
     2. HERO — the heading, then opening day on scroll
     ================================================================= */
  (function () {
    var hero = $('[data-sl-hero]'), store = $('[data-sl-store]');
    if (!hero) return;
    var lines = $$('.sl-h1 .ln > span', hero), ins = $$('[data-sl-in]', hero);
    gsap.set(lines, { yPercent: 115 });
    gsap.set(ins, { opacity: 0, y: 24 });
    if (store) gsap.set(store, { opacity: 0, y: 40 });
    ready(function () {
      gsap.timeline({ defaults: { ease: 'power4.out' } })
        .to(lines, { yPercent: 0, duration: 1.1, stagger: .1 }, 0)
        .to(ins, { opacity: 1, y: 0, duration: .8, stagger: .08, ease: 'power3.out' }, .25)
        .to(store, { opacity: 1, y: 0, duration: 1.1, ease: 'expo.out' }, .3)
        .from($$('.sl-bal i', store), { scale: 0, duration: .7, stagger: .07, ease: 'back.out(2.2)', transformOrigin: '50% 120%' }, .7);
    });
    if (!store) return;

    var W = function () { return store.offsetWidth; };
    var scis = $('.sl-scis-w', store), bladeA = $('.sl-blade.a', scis), bladeB = $('.sl-blade.b', scis);
    var ribL = $('.sl-rib.l', store), ribR = $('.sl-rib.r', store), bow = $('.sl-bow', store);
    var shutter = $('.sl-shutter', store), board = $('.sl-board', store), hint = $('.sl-hint', hero);
    var crowd = $$('.sl-crowd i', store), walkers = $$('.sl-p', store), confetti = $('.sl-confetti', store);
    /* where each walker starts, as a share of the shop width (minus = from the left) */
    var from = [-.5, -.42, .5, .44, -.58];

    gsap.set(scis, { xPercent: 150, rotation: -8, opacity: 0 });
    gsap.set(bladeA, { rotation: -14, svgOrigin: '94 50' });
    gsap.set(bladeB, { rotation: 14, svgOrigin: '94 50' });
    walkers.forEach(function (p, i) { gsap.set(p, { x: from[i] * W(), opacity: 0 }); });

    /* confetti: a burst from the cut, then it falls */
    var COLS = ['#d4f36b', '#ff8ccf', '#ffd23f', '#8b7bff', '#f4efe6', '#5233ee'];
    var burst = function () {
      var w = W();
      for (var i = 0; i < 34; i++) {
        var c = document.createElement('i');
        var sz = w * (.014 + Math.random() * .014);
        c.style.width = sz + 'px'; c.style.height = (sz * (Math.random() < .5 ? .45 : 1)) + 'px';
        c.style.background = COLS[i % COLS.length];
        confetti.appendChild(c);
        var dx = (Math.random() - .5) * w * 1.05, up = w * (.12 + Math.random() * .26);
        gsap.timeline({ onComplete: (function (el) { return function () { el.remove(); }; })(c) })
          .to(c, { x: dx * .55, y: -up, rotation: Math.random() * 360, duration: .5, ease: 'power2.out' })
          .to(c, { x: dx, y: w * (.32 + Math.random() * .2), rotation: '+=' + (180 + Math.random() * 360), duration: 1.2, ease: 'power1.in' })
          .to(c, { opacity: 0, duration: .3 }, '-=.3');
      }
    };

    var m = {};
    var measure = function () {
      var vh = window.innerHeight, H = hero.offsetHeight;
      m.pinTop = H > vh + 2 ? vh - H : 0;
      m.vh = vh;
    };
    measure();

    var tl = gsap.timeline({ defaults: { ease: 'none' } });
    tl.to(hint, { opacity: 0, duration: .05 }, 0)
      /* the scissors come in, then snip */
      .to(scis, { xPercent: 0, rotation: 0, duration: .2, ease: 'power2.out' }, 0)
      .to(scis, { opacity: 1, duration: .06 }, 0)
      .to(bladeA, { rotation: 2, duration: .05, ease: 'power3.in' }, .2)
      .to(bladeB, { rotation: -2, duration: .05, ease: 'power3.in' }, .2)
      /* the ribbon falls away, the bow drops */
      .to(ribL, { rotation: 38, scaleX: .7, duration: .16, ease: 'power2.in' }, .25)
      .to(ribR, { rotation: -38, scaleX: .7, duration: .16, ease: 'power2.in' }, .25)
      .to([ribL, ribR], { opacity: 0, duration: .06 }, .36)
      .to(bow, { y: function () { return W() * .3; }, rotation: 50, opacity: 0, duration: .16, ease: 'power2.in' }, .25)
      .to(scis, { xPercent: 70, yPercent: -60, rotation: -24, opacity: 0, duration: .1, ease: 'power2.in' }, .27)
      /* the shutter rolls up */
      .to(shutter, { yPercent: -101, duration: .26, ease: 'power1.inOut' }, .34)
      /* the sign flips */
      .to(board, { rotationY: 180, duration: .1, ease: 'back.out(1.6)' }, .58)
      /* people walk in and fill the shop */
      .to(crowd, { opacity: 1, duration: .08, stagger: .06 }, .8);
    walkers.forEach(function (p, i) {
      var at = .62 + i * .055;
      tl.to(p, { opacity: 1, duration: .04 }, at)
        .to(p, { x: function () { return (from[i] < 0 ? -1 : 1) * W() * .03; }, duration: .2 }, at)
        .to(p, { opacity: 0, scale: .82, duration: .05 }, at + .17);
    });

    var cut = false;
    ST.create({
      trigger: hero,
      start: function () { return m.pinTop < 0 ? 'bottom bottom' : 'top top'; },
      end: function () { return '+=' + Math.round(m.vh * 1.25); },
      pin: true, scrub: .6, anticipatePin: 1, invalidateOnRefresh: true,
      animation: tl,
      onRefreshInit: measure,
      onUpdate: function (st) {
        var p = tl.progress();
        if (p > .24 && !cut) { cut = true; burst(); }
        else if (p < .2 && cut) cut = false;
        store.classList.toggle('is-open', p > .45);
      }
    });
  })();

  /* =================================================================
     3. THE PROBLEM — the receipt prints out
     ================================================================= */
  (function () {
    var rc = $('[data-sl-rc]');
    if (!rc) return;
    var paper = $('[data-sl-paper]', rc), slot = $('.sl-printer', rc), rows = $$('.sl-rc-list li', rc);
    gsap.fromTo(paper, { yPercent: 100 }, {
      yPercent: 0, ease: 'none',
      scrollTrigger: {
        trigger: rc, start: 'top 85%', end: 'bottom 72%', scrub: .5,
        onUpdate: function () {
          var top = slot.getBoundingClientRect().top;
          rows.forEach(function (r) { r.classList.toggle('on', r.getBoundingClientRect().bottom < top - 4); });
        }
      }
    });
  })();

  /* =================================================================
     4. SERVICES — tags drop onto their hooks and swing
     ================================================================= */
  (function () {
    var tags = $$('[data-sl-tag]');
    if (!tags.length) return;
    tags.forEach(function (t, i) {
      var r = (i % 2 ? 1 : -1) * 16;
      ST.create({
        trigger: t.parentNode, start: 'top 88%', once: true,
        onEnter: function () {
          gsap.timeline({ delay: (i % 3) * .12 })
            .fromTo(t, { y: -140, opacity: 0, rotation: r }, { y: 0, opacity: 1, duration: .55, ease: 'power3.in' })
            .to(t, { rotation: 0, duration: 2, ease: 'elastic.out(1.1,.25)' }, '-=.05');
        }
      });
      t.addEventListener('mouseenter', function (e) {
        var b = t.getBoundingClientRect(), dir = e.clientX < b.left + b.width / 2 ? -1 : 1;
        gsap.fromTo(t, { rotation: dir * 6 }, { rotation: 0, duration: 1.6, ease: 'elastic.out(1,.28)', overwrite: 'auto' });
      });
    });
  })();

  /* =================================================================
     5. WHY US — the stamps land one by one
     ================================================================= */
  (function () {
    var card = $('[data-sl-card]');
    if (!card) return;
    var stamps = $$('[data-sl-stamp]', card), landed = 0;
    stamps.forEach(function (st, i) {
      var r = parseFloat(getComputedStyle(st).getPropertyValue('--r')) || 0;
      gsap.set(st, { rotation: r });
      ST.create({
        trigger: card, start: 'top ' + (76 - i * 9) + '%',
        onEnter: function () {
          gsap.fromTo(st, { scale: 2.3, opacity: 0, rotation: r + 24 }, {
            scale: 1, opacity: 1, rotation: r, duration: .38, ease: 'power4.in', overwrite: true,
            onComplete: function () { gsap.fromTo(card, { y: 0 }, { y: 4, duration: .06, yoyo: true, repeat: 1 }); }
          });
          landed++; card.classList.toggle('done', landed >= stamps.length);
        },
        onLeaveBack: function () {
          gsap.to(st, { opacity: 0, scale: 1.6, duration: .25, overwrite: true });
          landed = Math.max(0, landed - 1); card.classList.remove('done');
        }
      });
    });
  })();

  /* =================================================================
     6. REVEALS
     ================================================================= */
  var ups = $$('[data-sl-up]');
  if (ups.length) {
    gsap.set(ups, { opacity: 0, y: 32 });
    ST.batch(ups, {
      start: 'top 90%', once: true,
      onEnter: function (b) { gsap.to(b, { opacity: 1, y: 0, duration: .8, stagger: .08, ease: 'power3.out', overwrite: true }); }
    });
  }

  ready(function () { setTimeout(function () { ST.refresh(); }, 120); });
})();