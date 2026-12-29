/* =====================================================================
   Hashtag Media — perf.js  (Performance Marketing page only)
   1. page colour flows from section to section
   2. hero: headline rolls in, the dashboard draws itself, leads keep
      landing; scrolling flattens the tilted dashboard
   3. problem: an audit scans the five points and flags each one
   4. services: a ₹ coin runs down the line and comes out a lead
   5. campaign setup: platform + objective switcher (plays on its own
      until someone clicks)
   6. section headings and why-cards rise in
   Every module sits in its own function, so names never clash.
   Without GSAP, or with reduced motion, everything simply shows.
   ===================================================================== */
(function () {
  'use strict';
  var body = document.body, html = document.documentElement;
  if (!body || !body.classList.contains('pmk')) return;
  html.classList.add('pm-js');
  var gsap = window.gsap, ST = window.ScrollTrigger, HM = window.HM || {};
  var hasG = !!(gsap && ST);
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var clamp = function (v, a, b) { return v < a ? a : v > b ? b : v; };
  var ready = function (cb) { if (HM.ready) HM.ready(cb); else cb(); };
  var watch = function (el, cb, th) {               // in-view helper
    if (!el) return;
    if (!('IntersectionObserver' in window)) { cb(true); return; }
    new IntersectionObserver(function (en) { cb(en[0].isIntersecting); }, { threshold: th || 0 }).observe(el);
  };
  var fmt = function (n) { return Math.round(n).toLocaleString('en-IN'); };
  if (hasG) gsap.registerPlugin(ST);

  /* =================================================================
     1. COLOUR FLOW — the section crossing 60% down the screen sets
        the page colour
     ================================================================= */
  (function () {
    var TONES = { ink: '#17122b', paper: '#f2ece2' };
    var toned = $$('#main [data-tone]');
    if (!toned.length) return;
    html.classList.add('pm-tones');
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

  /* =================================================================
     2. HERO
     ================================================================= */
  (function () {
    var hero = $('[data-hero]');
    if (!hero) return;
    var con = $('[data-con]', hero), toast = $('[data-toast]', hero);
    var counts = $$('[data-count]', hero), lines = $$('.pm-c-spend, .pm-c-lead', hero);
    var tabs = $$('[data-ctab]', hero), heroIn = true;
    watch(hero, function (v) { heroIn = v; });

    /* the KPI numbers: leads keep coming in, cost per lead follows */
    var spendEl = $('[data-count="48200"]', hero), leadEl = $('[data-count="186"]', hero), cplEl = $('[data-count="259"]', hero);
    var spend = 48200, leads = 186;
    var countUp = function () {
      counts.forEach(function (el) {
        var to = +el.getAttribute('data-count'), o = { v: 0 };
        gsap.to(o, { v: to, duration: 1.6, ease: 'power2.out', onUpdate: function () { el.textContent = fmt(o.v); } });
      });
    };

    if (hasG && !reduce) {
      var lns = $$('.pm-h1-b .ln > span', hero), bits = $$('[data-hin]', hero);
      var under = $('.pm-h1-u', hero), srcs = $$('[data-src]', hero);
      gsap.set(lns, { yPercent: 110 });
      gsap.set(bits, { opacity: 0, y: 22 });
      if (under) gsap.set(under, { scaleX: 0 });
      gsap.set(con, { opacity: 0, '--cy': '70px' });
      gsap.set(srcs, { opacity: 0, scale: .8 });
      gsap.set(lines, { strokeDashoffset: 1 });
      if (toast) toast.classList.add('is-off');
      counts.forEach(function (el) { el.textContent = '0'; });
      var intro = gsap.timeline({ paused: true });
      intro.to(bits, { opacity: 1, y: 0, duration: .6, ease: 'power3.out', stagger: .07, clearProps: 'transform' }, 0)
        .to(lns, { yPercent: 0, duration: .85, ease: 'power4.out', stagger: .12 }, .1)
        .to(con, { opacity: 1, '--cy': '0px', duration: 1, ease: 'power3.out' }, .3)
        .add(countUp, .75)
        .to(lines, { strokeDashoffset: 0, duration: 1.6, ease: 'power2.inOut', stagger: .15 }, .7)
        .to(srcs, { opacity: 1, scale: 1, duration: .6, ease: 'back.out(1.8)', stagger: .2, clearProps: 'transform' }, 1)
        .add(function () { if (toast) toast.classList.remove('is-off'); }, 2)
        .to(under, { scaleX: 1, duration: .7, ease: 'power2.inOut' }, .9);
      ready(function () { intro.play(); });

      /* scrolling flattens the tilted dashboard */
      if (gsap.matchMedia && con) {
        gsap.matchMedia().add('(min-width:720px)', function () {
          gsap.fromTo(con, { '--ry': '-9deg', '--rx': '5deg' }, {
            '--ry': '0deg', '--rx': '0deg', ease: 'none',
            scrollTrigger: { trigger: hero, start: 'top top', end: 'bottom top', scrub: .6 }
          });
          gsap.to(srcs, { y: -50, ease: 'none', scrollTrigger: { trigger: hero, start: 'top top', end: 'bottom top', scrub: .6 } });
        });
      }
    }

    /* a new lead lands every few seconds */
    if (!toast || reduce) return;
    var tT = $('[data-toast-t]', toast), tS = $('[data-toast-s]', toast);
    var msgs = [
      ['New lead', 'Google Search · “physiotherapist near me”', 0],
      ['New lead', 'Instagram · Instant form', 1],
      ['New call', 'Google Ads · call from the ad', 0],
      ['New WhatsApp chat', 'Facebook · click-to-WhatsApp ad', 1]
    ];
    var mi = 0;
    setInterval(function () {
      if (!heroIn || document.hidden || toast.classList.contains('is-off') && mi === 0) return;
      toast.classList.add('is-off');
      setTimeout(function () {
        mi = (mi + 1) % msgs.length;
        var m = msgs[mi];
        tT.textContent = m[0]; tS.textContent = m[1];
        tabs.forEach(function (t, i) { t.classList.toggle('is-on', i === m[2]); });
        leads += 1;
        if (leadEl) leadEl.textContent = fmt(leads);
        if (cplEl) cplEl.textContent = fmt(spend / leads);
        if (spendEl) spendEl.textContent = fmt(spend);
        toast.classList.remove('is-off');
      }, 450);
    }, 3800);
  })();

  /* =================================================================
     3. PROBLEM — the audit scans each row and flags it
     ================================================================= */
  (function () {
    var audit = $('[data-audit]');
    if (!audit) return;
    var rows = $$('[data-ai]', audit), found = $('[data-found]', audit), bar = $('[data-scanbar]', audit);
    if (reduce) { if (found) found.textContent = rows.length; if (bar) bar.style.width = '100%'; return; }
    html.classList.add('pm-audjs');
    if (found) found.textContent = '0';                // the page ships showing all found (no-JS); the scan counts up from 0
    var run = function () {
      rows.forEach(function (r, i) {
        setTimeout(function () { r.classList.add('is-scan'); }, i * 520);
        setTimeout(function () {
          r.classList.remove('is-scan'); r.classList.add('is-on');
          if (found) found.textContent = i + 1;
          if (bar) bar.style.width = ((i + 1) / rows.length * 100) + '%';
        }, i * 520 + 380);
      });
      setTimeout(function () { audit.classList.add('is-done'); }, rows.length * 520 + 200);
    };
    if (hasG) ST.create({ trigger: audit, start: 'top 72%', once: true, onEnter: run });
    else {
      var done = false;
      watch(audit, function (v) { if (v && !done) { done = true; run(); } }, .35);
    }
  })();

  /* =================================================================
     4. SERVICES — the line fills as you scroll; the ₹ coin rides it,
        each card opens as the coin reaches it, and the coin turns into
        a lead at the bottom
     ================================================================= */
  (function () {
    var flow = $('[data-flow]');
    if (!flow) return;
    var spine = $('.pm-spine', flow), coin = $('[data-coin]', flow), steps = $$('[data-step]', flow);
    var typeIt = function (el) {
      if (!el || el.getAttribute('data-typed')) return;
      el.setAttribute('data-typed', '1');
      var txt = el.getAttribute('data-type') || '', n = 0;
      el.textContent = '';
      var t = setInterval(function () { n += 1; el.textContent = txt.slice(0, n); if (n >= txt.length) clearInterval(t); }, 55);
    };
    var turnOn = function (s) {
      if (s.classList.contains('is-on')) return;
      s.classList.add('is-on');
      typeIt($('.mk-type', s));
    };
    if (reduce) {
      flow.style.setProperty('--p', 1);
      if (coin) coin.classList.add('is-lead');
      steps.forEach(function (s) { s.classList.add('is-on'); });
      return;
    }
    html.classList.add('pm-flowjs');
    var queued = false;
    var tick = function () {
      queued = false;
      var vh = window.innerHeight, line = vh * .58;
      var r = spine.getBoundingClientRect();
      var p = clamp((line - r.top) / Math.max(1, r.height), 0, 1);
      flow.style.setProperty('--p', p.toFixed(4));
      if (coin) coin.classList.toggle('is-lead', p > .985);
      steps.forEach(function (s) {
        var nr = $('.pm-node', s).getBoundingClientRect();
        if (nr.top + nr.height / 2 < line + 30) turnOn(s);
      });
    };
    var queue = function () { if (!queued) { queued = true; requestAnimationFrame(tick); } };
    window.addEventListener('scroll', queue, { passive: true });
    window.addEventListener('resize', queue);
    if (ST) ST.addEventListener('refresh', queue);
    tick();
  })();

  /* =================================================================
     5. CAMPAIGN SETUP — tabs for platform and objective. While the
        section is on screen it steps through the objectives by itself;
        the first click (or keyboard use) hands control to the visitor.
     ================================================================= */
  (function () {
    var set = $('[data-set]');
    if (!set) return;
    html.classList.add('pm-setjs');
    var platBtns = $$('[data-plat]', set), pill = $('.pm-plat-pill', set);
    var builds = $$('[data-build]', set);
    var DUR = 6500, timer = 0, auto = !reduce, inView = false, paused = false;
    var curPlat = 0, curObj = [0, 0];

    var placePill = function () {
      var b = platBtns[curPlat];
      if (!pill || !b) return;
      pill.style.setProperty('--x', b.offsetLeft + 'px');
      pill.style.setProperty('--w', b.offsetWidth + 'px');
    };
    var objBtns = function (pi) { return $$('[data-obj]', builds[pi]); };
    var cfgs = function (pi) { return $$('[data-cfg]', builds[pi]); };

    var showObj = function (pi, oi, focus) {
      var bs = objBtns(pi), cs = cfgs(pi);
      curObj[pi] = oi;
      bs.forEach(function (b, i) {
        var on = i === oi;
        b.classList.toggle('is-on', on);
        b.classList.remove('is-run');
        b.setAttribute('aria-selected', on ? 'true' : 'false');
        b.tabIndex = on ? 0 : -1;
      });
      cs.forEach(function (c, i) { c.classList.toggle('is-on', i === oi); });
      var btn = bs[oi], row = btn && btn.parentNode;
      /* keep the chosen chip in view in the sideways row (phones) — moves
         only that row, never the page */
      if (row && row.scrollWidth > row.clientWidth + 4) {
        var left = btn.offsetLeft - (row.clientWidth - btn.offsetWidth) / 2;
        row.scrollTo({ left: Math.max(0, left), behavior: reduce ? 'auto' : 'smooth' });
      }
      if (focus && btn) btn.focus();
      arm();
    };
    var showPlat = function (pi, focus) {
      curPlat = pi;
      platBtns.forEach(function (b, i) {
        var on = i === pi;
        b.classList.toggle('is-on', on);
        b.setAttribute('aria-selected', on ? 'true' : 'false');
        b.tabIndex = on ? 0 : -1;
      });
      builds.forEach(function (b, i) { b.classList.toggle('is-on', i === pi); });
      placePill();
      if (focus) platBtns[pi].focus();
      showObj(pi, curObj[pi], false);
    };

    /* autoplay: one objective every few seconds, then the other platform */
    function arm() {
      clearTimeout(timer);
      var btn = objBtns(curPlat)[curObj[curPlat]];
      if (!btn) return;
      btn.classList.remove('is-run');
      if (!auto || !inView || paused) return;
      void btn.offsetWidth;
      btn.style.setProperty('--dur', DUR + 'ms');
      btn.classList.add('is-run');
      timer = setTimeout(function () {
        var n = objBtns(curPlat).length, next = curObj[curPlat] + 1;
        if (next < n) showObj(curPlat, next, false);
        else { curObj[1 - curPlat] = 0; curObj[curPlat] = 0; showPlat(1 - curPlat, false); }
      }, DUR);
    }
    var stopAuto = function () { auto = false; clearTimeout(timer); $$('.pm-obj.is-run', set).forEach(function (b) { b.classList.remove('is-run'); }); };

    platBtns.forEach(function (b, i) {
      b.addEventListener('click', function () { stopAuto(); showPlat(i, false); });
    });
    builds.forEach(function (bd, pi) {
      objBtns(pi).forEach(function (b, oi) {
        b.addEventListener('click', function () { stopAuto(); showObj(pi, oi, false); });
      });
    });
    /* arrow keys move between tabs */
    var keys = function (list, go) {
      return function (e) {
        var i = list.indexOf(e.target);
        if (i < 0) return;
        var k = e.key, n = list.length, to = -1;
        if (k === 'ArrowRight' || k === 'ArrowDown') to = (i + 1) % n;
        else if (k === 'ArrowLeft' || k === 'ArrowUp') to = (i - 1 + n) % n;
        else if (k === 'Home') to = 0;
        else if (k === 'End') to = n - 1;
        if (to < 0) return;
        e.preventDefault(); stopAuto(); go(to);
      };
    };
    var platBar = $('.pm-plat', set);
    if (platBar) platBar.addEventListener('keydown', keys(platBtns, function (i) { showPlat(i, true); }));
    builds.forEach(function (bd, pi) {
      var list = objBtns(pi), wrap = $('.pm-objs', bd);
      if (wrap) wrap.addEventListener('keydown', keys(list, function (i) { showObj(pi, i, true); }));
    });
    /* pause while the visitor is reading (mouse over, or keyboard inside) */
    set.addEventListener('mouseenter', function () { paused = true; arm(); });
    set.addEventListener('mouseleave', function () { paused = false; arm(); });
    set.addEventListener('focusin', function () { paused = true; arm(); });
    set.addEventListener('focusout', function () { paused = false; arm(); });
    watch(set, function (v) { inView = v; arm(); }, .3);
    window.addEventListener('resize', placePill);
    window.addEventListener('load', placePill);
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(placePill);
    showPlat(0, false);
  })();

  /* =================================================================
     6. HEADINGS + WHY CARDS — rise in once
        Headings wait until they are 66% down the screen: by then the
        page colour has flipped (at 60%), so light text never shows up
        on a light page or dark text on a dark one.
     ================================================================= */
  if (hasG && !reduce) {
    $$('.pm-prob-side, .pm-svc-head, .pm-set-head, .pm-why-head, .pm-cta-box').forEach(function (h) {
      var kids = $$(':scope > :not(.pm-cta-bg)', h);
      gsap.from(kids, { y: 36, opacity: 0, duration: .8, ease: 'power3.out', stagger: .1, clearProps: 'transform,opacity', scrollTrigger: { trigger: h, start: 'top 66%', once: true } });
    });
    var wcs = $$('[data-wc]');
    if (wcs.length) {
      gsap.from(wcs, {
        y: 60, opacity: 0, duration: .8, ease: 'power3.out', stagger: .1, clearProps: 'transform,opacity',
        scrollTrigger: { trigger: wcs[0].parentNode, start: 'top 82%', once: true }
      });
    }
    window.addEventListener('load', function () { ST.refresh(); });
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(function () { ST.refresh(); });
  }
})();
