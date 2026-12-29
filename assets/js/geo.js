/* =====================================================================
   Hashtag Media — geo.js  (GEO / Generative Engine Optimization page only)
   1. Colour flow   — the page colour eases between dark and cream
   2. Hero          — the AI shortlist: a prompt types in, AI names a few
                      brands, the empty slot turns into "Your Brand"
                      with its sources, then the next engine
   3. The problem   — the map of what AI finds lights up problem by
                      problem as you scroll; the closing line lights
                      up word by word
   4. Services      — the trust ring fills one signal per service; each
                      card plays its little visual once
   5. Why us        — SEO, AEO and GEO slide together around your brand
   6. Reveals       — headings and lists come up as they enter
   Every module sits in its own function, so names never clash.
   Without GSAP, or with reduced motion, everything simply shows.
   ===================================================================== */
(function () {
  'use strict';
  var body = document.body, html = document.documentElement;
  if (!body || !body.classList.contains('geop')) return;
  var gsap = window.gsap, ST = window.ScrollTrigger, HM = window.HM || {};
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var anim = !!(gsap && ST) && !reduce;
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  var ready = function (cb) { if (HM.ready) HM.ready(cb); else cb(); };
  var watch = function (el, cb, th, margin) {        // in-view helper
    if (!el) return;
    if (!('IntersectionObserver' in window)) { cb(true); return; }
    new IntersectionObserver(function (en) { cb(en[0].isIntersecting); }, { threshold: th || 0, rootMargin: margin || '0px' }).observe(el);
  };
  if (anim) { gsap.registerPlugin(ST); html.classList.add('ge-js'); }

  /* =================================================================
     1. COLOUR FLOW — the section crossing 60% down the screen sets
        the page colour
     ================================================================= */
  (function () {
    var TONES = { ink: '#17122b', paper: '#f2ece2' };
    var toned = $$('#main [data-tone]');
    if (!toned.length) toned = $$('[data-tone]');
    if (!toned.length) return;
    html.classList.add('ge-tones');
    var cur = '', queued = false;
    var pick = function () {
      queued = false;
      var line = window.innerHeight * .6, p = toned[0];
      for (var i = 0; i < toned.length; i++) {
        if (toned[i].getBoundingClientRect().top <= line) p = toned[i]; else break;
      }
      var t = p.getAttribute('data-tone');
      if (t !== cur && TONES[t]) { cur = t; body.style.backgroundColor = TONES[t]; body.setAttribute('data-flow', t); }
    };
    var queue = function () { if (!queued) { queued = true; requestAnimationFrame(pick); } };
    window.addEventListener('scroll', queue, { passive: true });
    window.addEventListener('resize', queue);
    if (ST) ST.addEventListener('refresh', queue);
    setInterval(queue, 1000);
    pick();
  })();

  /* type text into an element over time (a tween on a counter) */
  var typeIn = function (el, full, speed) {
    var c = { n: 0 };
    return gsap.fromTo(c, { n: 0 }, {
      n: full.length, duration: Math.max(.4, full.length * (speed || .032)), ease: 'none',
      onUpdate: function () { el.textContent = full.slice(0, Math.round(c.n)); }
    });
  };

  /* =================================================================
     2. HERO — the AI shortlist
     ================================================================= */
  (function () {
    var hero = $('[data-hero]'), stage = $('[data-stage]');
    if (!hero || !stage || !anim) return;
    var box = $('[data-box]', stage), asks = $$('[data-ask]', stage), engs = $$('[data-eng] span', stage);
    var rec = $('[data-rec]', stage);

    /* starting states */
    var hin = $$('[data-hin]', hero), lines = $$('.ge-h1 .ln > span', hero);
    gsap.set(hin, { opacity: 0, y: 18 });
    gsap.set(lines, { yPercent: 110 });
    gsap.set(box, { opacity: 0, y: 50, rotationX: 14, transformOrigin: '50% 100%' });
    gsap.set(rec, { opacity: 0, scale: .4 });

    var show = function (i, e) {
      asks.forEach(function (a, k) { a.classList.toggle('on', k === i); });
      engs.forEach(function (s, k) { s.classList.toggle('on', k === e); });
    };
    /* one loop through the three prompts */
    var loopTl = gsap.timeline({ repeat: -1, paused: true });
    asks.forEach(function (ask, i) {
      var qp = $('.ge-q', ask), q = $('[data-q]', ask), full = q.textContent;
      var a = $('.ge-a', ask), say = $('[data-say]', ask), rows = $$('[data-row]', ask);
      var slot = $('[data-slot]', ask), me = $('[data-me]', ask), brand = $('.ge-brand', ask), cites = $$('[data-cites] span', ask);
      var e = parseInt(ask.getAttribute('data-e'), 10) || 0;
      loopTl
        .call(function () {
          show(i, e); q.textContent = ''; qp.classList.add('typing'); if (brand) brand.classList.remove('hit');
        })
        .set(a, { opacity: 0 })
        .set(say, { opacity: 0, y: 6 })
        .set(rows, { opacity: 0, y: 12 })
        .set(slot, { opacity: 1, rotationX: 0, scale: 1 })
        .set(me, { opacity: 0, rotationX: -90 })
        .set(cites, { opacity: 0, scale: .6 })
        .set(ask, { opacity: 1 })
        .add(typeIn(q, full, .03), '+=.25')
        .call(function () { qp.classList.remove('typing'); })
        .to(a, { opacity: 1, duration: .3 }, '+=.3')
        .to(say, { opacity: 1, y: 0, duration: .35, ease: 'power2.out' })
        .to(rows, { opacity: 1, y: 0, duration: .45, stagger: .22, ease: 'power3.out' }, '+=.1')
        .to(slot, { scale: 1.04, duration: .28, yoyo: true, repeat: 3, ease: 'sine.inOut' }, '+=.2')
        .to(slot, { opacity: 0, rotationX: 90, duration: .3, ease: 'power2.in' }, '+=.1')
        .to(me, { opacity: 1, rotationX: 0, duration: .5, ease: 'back.out(1.6)' })
        .call(function () { if (brand) brand.classList.add('hit'); }, null, '-=.2')
        .to(cites, { opacity: 1, scale: 1, duration: .35, stagger: .12, ease: 'back.out(2.2)' }, '+=.1')
        .fromTo(rec, { opacity: 0, scale: .4, rotation: -18 }, { opacity: 1, scale: 1, rotation: -5, duration: .6, ease: 'back.out(2.4)' }, '-=.2')
        .to({}, { duration: 3.2 })
        .to(ask, { opacity: 0, duration: .35 })
        .to(rec, { opacity: 0, scale: .7, duration: .3 }, '<');
    });

    /* the first prompt starts empty, so nothing flashes before it types */
    if (asks[0]) {
      $('[data-q]', asks[0]).textContent = '';
      gsap.set($('.ge-a', asks[0]), { opacity: 0 });
    }

    ready(function () {
      gsap.timeline({ defaults: { ease: 'power3.out' } })
        .to(lines, { yPercent: 0, duration: 1, stagger: .09 }, .1)
        .to(hin, { opacity: 1, y: 0, duration: .8, stagger: .07 }, .25)
        .to(box, { opacity: 1, y: 0, rotationX: 0, duration: 1.1 }, .35)
        .add(function () { running = true; if (onScreen) loopTl.play(); }, .9);
    });

    /* idle: the box floats; pause everything while the hero is off screen */
    var floatTw = gsap.to(stage, { y: -10, duration: 3.2, ease: 'sine.inOut', yoyo: true, repeat: -1 });
    var running = false, onScreen = true;
    watch(hero, function (inView) {
      onScreen = inView;
      if (inView) { floatTw.resume(); if (running) loopTl.resume(); }
      else { floatTw.pause(); loopTl.pause(); }
    }, 0, '60px');

    /* a gentle tilt towards the pointer (mouse only) */
    if (window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
      var rx = gsap.quickTo(box, 'rotationX', { duration: .8, ease: 'power3.out' });
      var ry = gsap.quickTo(box, 'rotationY', { duration: .8, ease: 'power3.out' });
      hero.addEventListener('pointermove', function (ev) {
        var r = stage.getBoundingClientRect();
        var dx = (ev.clientX - (r.left + r.width / 2)) / window.innerWidth;
        var dy = (ev.clientY - (r.top + r.height / 2)) / window.innerHeight;
        rx(-dy * 7); ry(dx * 9);
      });
      hero.addEventListener('pointerleave', function () { rx(0); ry(0); });
    }
  })();

  /* =================================================================
     3. THE PROBLEM — the map lights up problem by problem
     ================================================================= */
  (function () {
    var sec = $('[data-prob]'), map = $('[data-map]');
    if (!sec || !map || !anim) return;
    var notes = $$('[data-note]', map), items = $$('[data-p]', sec), bar = $('.ge-map-bar', map);
    var SPOTS = { ai: ['ai'], news: ['news'], web: ['web'], nap: ['gbp', 'dir'], core: ['core'] };
    var node = function (n) { return $('[data-n="' + n + '"]', map); };
    var line = function (n) { return $('[data-l="' + n + '"]', map); };
    var spotsOf = function (k) { return SPOTS[notes[k].getAttribute('data-spot')] || []; };
    bar.classList.add('js');
    var cur = -2;
    var set = function (step) {
      if (step === cur) return;
      cur = step;
      $$('.ge-node', map).forEach(function (n) { n.classList.remove('hit', 'now'); });
      $$('.ge-lines line', map).forEach(function (l) { l.classList.remove('hit'); });
      notes.forEach(function (nt, k) {
        nt.classList.toggle('on', k === step);
        if (items[k]) items[k].classList.toggle('on', k <= step);
        if (k > step) return;
        spotsOf(k).forEach(function (s) {
          var n = node(s), l = line(s);
          if (n) { n.classList.add('hit'); if (k === step) n.classList.add('now'); }
          if (l) l.classList.add('hit');
        });
      });
    };
    var n = notes.length;
    ST.create({
      trigger: map, start: 'top 75%', end: 'bottom 45%', scrub: .4,
      onUpdate: function (self) {
        var p = self.progress;
        set(p < .04 ? -1 : Math.min(n - 1, Math.floor((p - .04) / .9 * n)));
      }
    });
    set(-1);
  })();

  /* the closing line lights up word by word */
  (function () {
    var truth = $('[data-truth]');
    if (!truth || !anim) return;
    gsap.to($$('.ge-tw', truth), {
      opacity: 1, stagger: .1, ease: 'none',
      scrollTrigger: { trigger: truth, start: 'top 85%', end: 'bottom 55%', scrub: .4 }
    });
  })();

  /* =================================================================
     4. SERVICES — the trust ring and the cards
     ================================================================= */
  (function () {
    var sec = $('[data-svc]');
    if (!sec || !anim) return;
    var cards = $$('[data-card]', sec), arcs = $$('[data-arc]', sec), nows = $$('[data-now]', sec);
    var count = $('[data-ring-count]', sec), brand = $('.ge-ring-brand', sec);
    var lit = -1;
    var setLit = function (nOn) {
      if (nOn === lit) return;
      var prev = lit; lit = nOn;
      if (count) count.textContent = nOn;
      arcs.forEach(function (a, k) {
        var on = k < nOn;
        if (on && !a.classList.contains('on') && prev >= 0) {
          var len = parseFloat((a.getAttribute('stroke-dasharray') || '54').split(' ')[0]);
          gsap.fromTo(a, { strokeDashoffset: len }, { strokeDashoffset: 0, duration: .7, ease: 'power3.out' });
        }
        a.classList.toggle('on', on);
      });
      nows.forEach(function (p, k) { p.classList.toggle('on', k === Math.max(0, nOn - 1)); });
      if (brand && nOn === arcs.length && prev < nOn) gsap.fromTo(brand, { scale: 1 }, { scale: 1.15, duration: .25, yoyo: true, repeat: 1, ease: 'power2.out' });
    };
    setLit(0);

    cards.forEach(function (card, i) {
      ST.create({
        trigger: card, start: 'top 62%',
        onEnter: function () { setLit(i + 1); },
        onLeaveBack: function () { setLit(i); }
      });
      /* the card comes up once, then plays its visual */
      var vis = $('[data-vis]', card);
      gsap.set(card, { opacity: 0, y: 40 });
      var tl = gsap.timeline({ paused: true, defaults: { ease: 'power3.out' } });
      tl.to(card, { opacity: 1, y: 0, duration: .8 });
      if (vis) visIn(tl, vis);
      ST.create({ trigger: card, start: 'top 85%', once: true, onEnter: function () { tl.play(); } });
    });

    /* each service's little visual */
    function visIn(tl, vis) {
      var kind = vis.getAttribute('data-vis');
      if (kind === 'audit') {
        tl.from($$('.ge-aud li', vis), { opacity: 0, x: -16, duration: .45, stagger: .14 }, '-=.35')
          .from($$('.ge-aud p b', vis), { scale: 0, duration: .4, stagger: .08, ease: 'back.out(2.4)' }, '-=.3');
      } else if (kind === 'prompts') {
        tl.from($$('.ge-prm li', vis), { opacity: 0, y: 12, duration: .4, stagger: .12 }, '-=.35')
          .from($$('.ge-prm b', vis), { opacity: 0, scale: .4, duration: .4, stagger: .1, ease: 'back.out(2.4)' }, '-=.2');
      } else if (kind === 'entity') {
        tl.from($('.ge-kp', vis), { opacity: 0, y: 12, duration: .45 }, '-=.35')
          .from($$('.ge-src li', vis), { opacity: 0, y: 10, duration: .35, stagger: .1 }, '-=.15')
          .from($$('.ge-src .ic', vis), { scale: 0, duration: .35, stagger: .1, ease: 'back.out(2.6)' }, '-=.3')
          .from($('.ge-same', vis), { opacity: 0, duration: .4 });
      } else if (kind === 'content') {
        var doc = $('.ge-doc', vis);
        tl.add(function () { doc.classList.add('hit'); }, '-=.2')
          .from($('.ge-quote', vis), { opacity: 0, scale: .5, duration: .45, ease: 'back.out(2.2)' }, '+=1');
      } else if (kind === 'mentions') {
        tl.from($$('.ge-men li', vis), { opacity: 0, scale: .5, duration: .4, stagger: .1, ease: 'back.out(2.2)' }, '-=.3');
      } else if (kind === 'track') {
        tl.from($$('.ge-trk tbody tr', vis), { opacity: 0, y: 10, duration: .35, stagger: .1 }, '-=.3')
          .from($$('.ge-trk tbody b', vis), { scale: 0, duration: .3, stagger: .03, ease: 'back.out(2.4)' }, '-=.1');
      }
    }
  })();

  /* =================================================================
     5. WHY US — the three circles slide together around your brand
     ================================================================= */
  (function () {
    var venn = $('[data-venn]');
    if (!venn || !anim) return;
    var ci = $$('[data-ci]', venn), mid = $('[data-mid]', venn);
    gsap.set(ci[0], { x: -50, y: -40, opacity: 0 });
    gsap.set(ci[1], { x: 50, y: -40, opacity: 0 });
    gsap.set(ci[2], { y: 60, opacity: 0 });
    gsap.set(mid, { opacity: 0, scale: .3 });
    var tl = gsap.timeline({ paused: true });
    tl.to(ci, { x: 0, y: 0, opacity: 1, duration: 1, stagger: .15, ease: 'power3.out' })
      .to(mid, { opacity: 1, scale: 1, duration: .6, ease: 'back.out(2.4)' }, '-=.3');
    ST.create({ trigger: venn, start: 'top 75%', once: true, onEnter: function () { tl.play(); } });
  })();

  /* =================================================================
     6. REVEALS — headings, lists and the closing boxes
     ================================================================= */
  (function () {
    if (!anim) return;
    $$('.ge-prob-copy > .ge-kick, .ge-prob-copy > .ge-h2, .ge-svc-head > *, .ge-ring-wrap, .ge-why-copy > .ge-kick, .ge-why-copy > .ge-h2, .ge-cta-box, .ge-rel .container > *').forEach(function (el) {
      gsap.from(el, { opacity: 0, y: 34, duration: .9, ease: 'power3.out', scrollTrigger: { trigger: el, start: 'top 88%', once: true } });
    });
    $$('.ge-plist, .ge-wlist').forEach(function (list) {
      gsap.from(list.children, { opacity: 0, x: -24, duration: .6, stagger: .1, ease: 'power3.out', scrollTrigger: { trigger: list, start: 'top 85%', once: true } });
    });
    $$('.ge-map').forEach(function (el) {
      gsap.from(el, { opacity: 0, y: 40, rotation: 1.2, duration: 1, ease: 'power3.out', scrollTrigger: { trigger: el, start: 'top 90%', once: true } });
    });
    /* fonts change sizes: measure again once they are in */
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(function () { ST.refresh(); });
    window.addEventListener('load', function () { ST.refresh(); });
  })();
})();
