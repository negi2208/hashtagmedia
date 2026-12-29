/* =====================================================================
   Hashtag Media — aeo.js  (AEO / Answer Engine Optimization page only)
   1. Colour flow   — the page colour eases between dark and cream
   2. Hero          — the AI answer box: a question types in, the answer
                      streams, "Your Brand" gets marked, next engine
   3. The problem   — a scan line reads the sample site as you scroll
                      and flags each of the 4 problems
   4. Services      — a chat: the question on the left, "typing…", then
                      the answer and its little visual on the right
   5. Why us        — the results page builds itself
   6. Reveals       — headings and lists come up as they enter
   Every module sits in its own function, so names never clash.
   Without GSAP, or with reduced motion, everything simply shows.
   ===================================================================== */
(function () {
  'use strict';
  var body = document.body, html = document.documentElement;
  if (!body || !body.classList.contains('aeop')) return;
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
  if (anim) { gsap.registerPlugin(ST); html.classList.add('ae-js'); }

  /* =================================================================
     1. COLOUR FLOW — the section crossing 60% down the screen sets
        the page colour
     ================================================================= */
  (function () {
    var TONES = { ink: '#17122b', paper: '#f2ece2' };
    var toned = $$('#main [data-tone]');
    if (!toned.length) toned = $$('[data-tone]');
    if (!toned.length) return;
    html.classList.add('ae-tones');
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

  /* split a paragraph into word spans (keeps <b> etc. as one piece) */
  var splitWords = function (el) {
    if (!el || el.getAttribute('data-split')) return $$('.ae-w', el);
    el.setAttribute('data-split', '1');
    Array.prototype.slice.call(el.childNodes).forEach(function (n) {
      if (n.nodeType === 3) {
        var frag = document.createDocumentFragment();
        n.textContent.split(/(\s+)/).forEach(function (part) {
          if (!part) return;
          if (/^\s+$/.test(part)) { frag.appendChild(document.createTextNode(part)); return; }
          var s = document.createElement('span'); s.className = 'ae-w'; s.textContent = part; frag.appendChild(s);
        });
        n.parentNode.replaceChild(frag, n);
      } else if (n.nodeType === 1) { n.classList.add('ae-w'); }
    });
    return $$('.ae-w', el);
  };
  /* type text into an element over time (a tween on a counter) */
  var typeIn = function (el, full, speed) {
    var c = { n: 0 };
    return gsap.fromTo(c, { n: 0 }, {
      n: full.length, duration: Math.max(.4, full.length * (speed || .032)), ease: 'none',
      onUpdate: function () { el.textContent = full.slice(0, Math.round(c.n)); }
    });
  };

  /* =================================================================
     2. HERO — the AI answer box
     ================================================================= */
  (function () {
    var hero = $('[data-hero]'), stage = $('[data-stage]');
    if (!hero || !stage) return;
    var box = $('[data-box]', stage), qas = $$('[data-qa]', stage), engs = $$('[data-eng] span', stage);
    var named = $('[data-named]', stage);
    if (!anim) return;

    /* starting states */
    var hin = $$('[data-hin]', hero), lines = $$('.ae-h1 .ln > span', hero);
    gsap.set(hin, { opacity: 0, y: 18 });
    gsap.set(lines, { yPercent: 110 });
    gsap.set(box, { opacity: 0, y: 50, rotationX: 14, transformOrigin: '50% 100%' });
    gsap.set(named, { opacity: 0, scale: .4 });

    /* one loop through the three questions */
    var loopTl = gsap.timeline({ repeat: -1, paused: true });
    var show = function (i, e) {
      qas.forEach(function (q, k) { q.classList.toggle('on', k === i); });
      engs.forEach(function (s, k) { s.classList.toggle('on', k === e); });
    };
    qas.forEach(function (qa, i) {
      var qp = $('.ae-q', qa), q = $('[data-q]', qa), full = q.textContent;
      var label = $('.ae-a', qa), words = splitWords($('[data-a]', qa)), brand = $('.ae-brand', qa), src = $('[data-src]', qa);
      var e = parseInt(qa.getAttribute('data-e'), 10) || 0;
      loopTl
        .call(function () {
          show(i, e); q.textContent = ''; qp.classList.add('typing'); if (brand) brand.classList.remove('hit');
        })
        .set([label, src], { opacity: 0, y: 8 })
        .set(words, { opacity: 0 })
        .set(qa, { opacity: 1 })
        .add(typeIn(q, full, .03), '+=.25')
        .call(function () { qp.classList.remove('typing'); })
        .to(label, { opacity: 1, y: 0, duration: .35, ease: 'power2.out' }, '+=.35')
        .to(words, { opacity: 1, duration: .3, stagger: .045, ease: 'none' }, '+=.25')
        .call(function () { if (brand) brand.classList.add('hit'); }, null, '-=.4')
        .fromTo(named, { opacity: 0, scale: .4, rotation: -20 }, { opacity: 1, scale: 1, rotation: -6, duration: .6, ease: 'back.out(2.4)' }, '+=.15')
        .to(src, { opacity: 1, y: 0, duration: .4, ease: 'power2.out' }, '-=.35')
        .to({}, { duration: 3.2 })
        .to(qa, { opacity: 0, duration: .35 })
        .to(named, { opacity: 0, scale: .7, duration: .3 }, '<');
    });

    /* the first question starts empty, so nothing flashes before it types */
    if (qas[0]) {
      $('[data-q]', qas[0]).textContent = '';
      gsap.set([$('.ae-a', qas[0]), $('[data-src]', qas[0])].concat($$('.ae-w', qas[0])), { opacity: 0 });
    }

    ready(function () {
      gsap.timeline({ defaults: { ease: 'power3.out' } })
        .to(lines, { yPercent: 0, duration: 1, stagger: .1 }, .1)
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
     3. THE PROBLEM — the scan line reads the site as you scroll
     ================================================================= */
  (function () {
    var sec = $('[data-prob]'), site = $('[data-site]');
    if (!sec || !site || !anim) return;
    var scan = $('[data-scan]', site), bodyEl = $('.ae-site-body', site);
    var zones = $$('[data-z]', site), items = $$('[data-p]', sec);
    var mids = [];
    var measure = function () {
      mids = zones.map(function (z) { return z.offsetTop + z.offsetHeight * .5; });
    };
    measure();
    var set = function (p) {
      var h = bodyEl.offsetHeight, y = p * h;
      gsap.set(scan, { y: y });
      scan.classList.toggle('run', p > .001 && p < .999);
      zones.forEach(function (z, i) {
        var hit = y >= mids[i];
        z.classList.toggle('hit', hit);
        var li = items[parseInt(z.getAttribute('data-z'), 10)];
        if (li) li.classList.toggle('on', hit);
      });
    };
    ST.create({
      trigger: site, start: 'top 78%', end: 'bottom 40%', scrub: .5,
      onUpdate: function (self) { set(self.progress); },
      onRefresh: function (self) { measure(); set(self.progress); }
    });
    set(0);
  })();

  /* =================================================================
     4. SERVICES — the chat
     ================================================================= */
  (function () {
    var sec = $('[data-svc]');
    if (!sec) return;
    var turns = $$('[data-turn]', sec), idx = $$('.ae-idx li', sec);

    /* the list of services (beside the heading) jumps to a service */
    idx.forEach(function (li) {
      var a = $('a', li);
      a.addEventListener('click', function (ev) {
        var t = $(a.getAttribute('href'));
        if (!t) return;
        ev.preventDefault();
        var y = t.getBoundingClientRect().top + window.pageYOffset - (window.innerHeight * .22);
        if (HM.lenis) HM.lenis.scrollTo(y, { duration: anim ? 1.1 : 0, immediate: !anim });
        else window.scrollTo({ top: y, behavior: anim ? 'smooth' : 'auto' });
      });
    });
    if (!anim) return;

    var mark = function (i) { idx.forEach(function (li, k) { li.classList.toggle('on', k === i); }); };
    turns.forEach(function (turn, i) {
      ST.create({ trigger: turn, start: 'top 60%', end: 'bottom 60%', onToggle: function (self) { if (self.isActive) mark(i); } });

      var you = $('.ae-you span', turn), dots = $('.ae-dots', turn), ans = $('.ae-ans', turn), vis = $('[data-vis]', turn);
      gsap.set(you, { opacity: 0, y: 18, scale: .94, transformOrigin: '0% 100%' });
      gsap.set(ans, { opacity: 0, y: 26 });
      var tl = gsap.timeline({ paused: true, defaults: { ease: 'power3.out' } });
      tl.to(you, { opacity: 1, y: 0, scale: 1, duration: .55, ease: 'back.out(1.6)' })
        .to(dots, { opacity: 1, duration: .2 }, '+=.15')
        .to(dots, { opacity: 0, duration: .2 }, '+=.75')
        .to(ans, { opacity: 1, y: 0, duration: .7 }, '-=.1');
      if (vis) visIn(tl, vis);
      ST.create({ trigger: turn, start: 'top 80%', once: true, onEnter: function () { tl.play(); } });
    });

    /* desktop: the question stays in view beside its answer, then fades
       as the answer ends, so only one question shows on the left */
    gsap.matchMedia().add('(min-width: 1000px)', function () {
      turns.forEach(function (turn) {
        gsap.fromTo($('.ae-you', turn), { opacity: 1 }, {
          opacity: 0, ease: 'none',
          scrollTrigger: { trigger: turn, start: 'bottom 50%', end: 'bottom 25%', scrub: true }
        });
      });
    });

    /* each service's little visual */
    function visIn(tl, vis) {
      var kind = vis.getAttribute('data-vis');
      if (kind === 'audit') {
        tl.from($$('.ae-aud li', vis), { opacity: 0, x: -16, duration: .45, stagger: .14 }, '-=.25')
          .from($$('.ae-aud b', vis), { scale: 0, duration: .45, stagger: .14, ease: 'back.out(2.4)' }, '-=.3');
      } else if (kind === 'content') {
        var ba = $('.ae-ba', vis);
        tl.from($('.ae-ba .a', vis), { opacity: 0, x: 18, duration: .55 }, '-=.15')
          .add(function () { ba.classList.add('hit'); }, '-=.2');
      } else if (kind === 'schema') {
        tl.from($$('.ae-chips span', vis), { opacity: 0, y: 10, scale: .8, duration: .35, stagger: .08, ease: 'back.out(2)' }, '-=.25')
          .from($$('.ae-json span', vis), { opacity: 0, x: -8, duration: .3, stagger: .08 }, '-=.1');
      } else if (kind === 'entity') {
        tl.from($$('.ae-ent li', vis), { opacity: 0, y: 12, duration: .4, stagger: .12 }, '-=.25')
          .from($$('.ae-ent b', vis), { opacity: 0, scale: 0, duration: .4, stagger: .14, ease: 'back.out(2.4)' }, '-=.2');
      } else if (kind === 'track') {
        tl.from($$('.ae-trk tbody tr', vis), { opacity: 0, y: 10, duration: .35, stagger: .1 }, '-=.25')
          .from($$('.ae-trk tbody b', vis), { scale: 0, duration: .35, stagger: .05, ease: 'back.out(2.4)' }, '-=.1');
      }
    }
  })();

  /* =================================================================
     5. WHY US — the results page builds itself
     ================================================================= */
  (function () {
    var serp = $('[data-serp]');
    if (!serp || !anim) return;
    var qbar = $('.ae-serp-q', serp), ai = $('[data-sp="ai"]', serp), res = $$('[data-sp="res"]', serp);
    var brand = $('.ae-brand', serp), labs = $$('.ae-lab', serp);
    var textNode = null;
    Array.prototype.slice.call(qbar.childNodes).forEach(function (n) { if (n.nodeType === 3 && n.textContent.trim()) textNode = n; });
    var full = textNode ? textNode.textContent : '';
    var qs = document.createElement('span');
    if (textNode) { qbar.replaceChild(qs, textNode); qs.textContent = full; }
    gsap.set(ai, { opacity: 0, y: 20 });
    gsap.set(res, { opacity: 0, y: 20 });
    gsap.set(labs, { opacity: 0, scale: .3 });
    var tl = gsap.timeline({ paused: true, defaults: { ease: 'power3.out' } });
    tl.add(function () { qs.textContent = ''; })
      .add(typeIn(qs, full, .035), '+=.1')
      .to(ai, { opacity: 1, y: 0, duration: .7 }, '+=.15')
      .add(function () { if (brand) brand.classList.add('hit'); }, '-=.2')
      .to(res, { opacity: 1, y: 0, duration: .6, stagger: .12 }, '-=.1')
      .to(labs, { opacity: 1, scale: 1, duration: .5, stagger: .25, ease: 'back.out(2.6)' }, '-=.4');
    ST.create({ trigger: serp, start: 'top 75%', once: true, onEnter: function () { tl.play(); } });
  })();

  /* =================================================================
     6. REVEALS — headings, lists and the closing boxes
     ================================================================= */
  (function () {
    if (!anim) return;
    $$('.ae-prob-copy > .ae-kick, .ae-prob-copy > .ae-h2, .ae-prob-copy > .ae-lede, .ae-svc-side > *, .ae-svc-head > .ae-idx, .ae-why-copy > .ae-kick, .ae-why-copy > .ae-h2, .ae-cta-box, .ae-rel .container > *').forEach(function (el) {
      gsap.from(el, { opacity: 0, y: 34, duration: .9, ease: 'power3.out', scrollTrigger: { trigger: el, start: 'top 88%', once: true } });
    });
    $$('.ae-plist, .ae-wlist').forEach(function (list) {
      gsap.from(list.children, { opacity: 0, x: -24, duration: .6, stagger: .1, ease: 'power3.out', scrollTrigger: { trigger: list, start: 'top 85%', once: true } });
    });
    $$('.ae-site, .ae-serp-wrap').forEach(function (el) {
      gsap.from(el, { opacity: 0, y: 40, rotation: 1.2, duration: 1, ease: 'power3.out', scrollTrigger: { trigger: el, start: 'top 90%', once: true } });
    });
    /* fonts change sizes: measure again once they are in */
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(function () { ST.refresh(); });
    window.addEventListener('load', function () { ST.refresh(); });
  })();
})();
