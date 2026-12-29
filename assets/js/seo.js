/* =====================================================================
   Hashtag Media — seo.js  (SEO Services page only)
   1. page colour flows from section to section
   2. hero: headline rolls in; the search bar types a few searches
   3. zoom: scrolling zooms into the search button; it grows into the
      whole screen and opens on the services, which then scroll inside
      (pinned; screens at least 480px tall)
   4. services: each card zooms up into place, then its picture plays
   5. problem: the audit runs in the terminal, one check at a time
   6. tools: keycap pad + panel (plays on its own until someone clicks)
   7. why us: the "ads vs SEO" chart draws as you scroll
   8. let's talk: the search box types a few searches
   9. section headings and cards rise in
   Every module sits in its own function, so names never clash.
   Without GSAP, or with reduced motion, everything simply shows.
   ===================================================================== */
(function () {
  'use strict';
  var body = document.body, html = document.documentElement;
  if (!body || !body.classList.contains('seop')) return;
  html.classList.add('so-js');
  var gsap = window.gsap, ST = window.ScrollTrigger, HM = window.HM || {};
  var hasG = !!(gsap && ST);
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var ready = function (cb) { if (HM.ready) HM.ready(cb); else cb(); };
  var watch = function (el, cb, th, margin) {        // in-view helper
    if (!el) return;
    if (!('IntersectionObserver' in window)) { cb(true); return; }
    new IntersectionObserver(function (en) { cb(en[0].isIntersecting); }, { threshold: th || 0, rootMargin: margin || '0px' }).observe(el);
  };
  /* types text into an element, one letter at a time */
  var typeInto = function (el, txt, speed, cb) {
    var i = 0;
    el.textContent = '';
    (function step() {
      i += 1;
      el.textContent = txt.slice(0, i);
      if (i < txt.length) setTimeout(step, speed + Math.random() * speed * .8);
      else if (cb) cb();
    })();
  };
  if (hasG) gsap.registerPlugin(ST);

  /* =================================================================
     1. COLOUR FLOW — the section crossing 60% down the screen sets
        the page colour
     ================================================================= */
  (function () {
    var TONES = { ink: '#17122b', paper: '#f2ece2' };
    var toned = $$('#main [data-tone]');
    if (!toned.length) return;
    html.classList.add('so-tones');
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

  /* small maths helpers for the zoom */
  var clamp01 = function (v) { return v < 0 ? 0 : v > 1 ? 1 : v; };
  var smooth = function (a, b, v) { v = clamp01((v - a) / (b - a)); return v * v * (3 - 2 * v); };
  HM.soZoom = 0;                                     // how far the zoom has gone (0..1)

  /* =================================================================
     4 (shared). SERVICES — a card "comes in": it zooms up into place and
     its little picture starts. Cards that arrive together stagger.
     ================================================================= */
  var svcSec = $('[data-svc]');
  var cards = svcSec ? $$('[data-sv]', svcSec) : [];
  var cardsIn = function (list) {
    list.forEach(function (c, i) {
      if (c.classList.contains('is-in')) return;
      c.style.setProperty('--d', (i * .09).toFixed(2));
      c.classList.add('is-in');
      setTimeout(function () { c.style.removeProperty('--d'); }, 1500);
    });
  };
  if (svcSec && !reduce) html.classList.add('so-svjs');

  /* =================================================================
     2. HERO — headline rolls in; the search bar types searches
     ================================================================= */
  (function () {
    var hero = $('[data-hero]');
    if (!hero) return;
    var bar = $('[data-zbar]', hero), qEl = bar ? $('[data-hq]', bar) : null;
    var qs = [];
    try { qs = JSON.parse(bar.getAttribute('data-qs')) || []; } catch (err) { qs = []; }
    var heroIn = true;
    watch(hero, function (v) { heroIn = v; });

    var erase = function (cb) {
      (function step() {
        var t = qEl.textContent;
        if (!t.length) { cb(); return; }
        qEl.textContent = t.slice(0, -1);
        setTimeout(step, 24);
      })();
    };
    var typing = function () {
      if (!qEl || reduce || !qs.length) return;
      var i = 0;
      var loop = function () {
        /* hold while the hero is off screen or the zoom has started */
        if (!heroIn || document.hidden || HM.soZoom > .01) { setTimeout(loop, 700); return; }
        typeInto(qEl, qs[i % qs.length], 46, function () {
          i += 1;
          setTimeout(function () {
            if (HM.soZoom > .01) { setTimeout(loop, 700); return; }
            erase(loop);
          }, 2300);
        });
      };
      qEl.textContent = '';
      loop();
    };
    if (!hasG || reduce) { typing(); return; }

    var lns = $$('.so-h1-b .ln > span', hero), bits = $$('[data-hin]', hero), under = $('.so-h1-u', hero);
    gsap.set(lns, { yPercent: 110 });
    gsap.set(bits, { opacity: 0, y: 22 });
    if (under) gsap.set(under, { scaleX: 0 });
    if (qEl) qEl.textContent = '';
    var intro = gsap.timeline({ paused: true, onComplete: function () { if (HM.soMeasure) HM.soMeasure(); } });
    intro.to(bits, { opacity: 1, y: 0, duration: .6, ease: 'power3.out', stagger: .08, clearProps: 'transform,opacity' }, 0)
      .to(lns, { yPercent: 0, duration: .85, ease: 'power4.out', stagger: .12 }, .1)
      .to(under, { scaleX: 1, duration: .7, ease: 'power2.inOut' }, .8)
      .add(typing, .9);
    ready(function () { intro.play(); });
  })();

  /* =================================================================
     3. ZOOM — the hero's search button grows into the screen and opens
        on the services (both sit in one pinned screen, .so-zwrap).
        The services are cut to a circle the size of the button; the
        hero is scaled around the button so the two stay together.
     ================================================================= */
  (function () {
    var wrap = $('[data-zwrap]'), hero = $('[data-hero]'), svc = svcSec;
    if (!wrap || !hero || !svc || !hasG || reduce || !gsap.matchMedia) return;
    var C = $('[data-zc]', hero), btn = $('[data-zbtn]', hero), inner = $('[data-svin]', svc), tint = $('.so-svc-tint', svc);
    if (!C || !btn || !inner) return;
    var fades = $$('[data-zf]', hero), head = $('[data-svhead]', svc);
    var headKids = head ? $$(':scope > *', head) : [];

    gsap.matchMedia().add('(min-height:480px)', function () {
      html.classList.add('so-zon');
      svc.setAttribute('data-tone', 'ink');           // the page stays dark until the circle covers it
      var g = {}, need = true, proxy = { p: 0 }, lastCov = null;

      var measure = function () {
        var keep = C.style.transform;
        C.style.transform = 'none';
        var wr = wrap.getBoundingClientRect(), cr = C.getBoundingClientRect(), br = btn.getBoundingClientRect();
        C.style.transform = keep;
        g.W = wrap.clientWidth; g.H = wrap.clientHeight;
        g.Lx = cr.left - wr.left; g.Ly = cr.top - wr.top;             // the hero block, inside the pinned screen
        g.ux = br.left + br.width / 2 - cr.left;                      // the button centre, inside the hero block
        g.uy = br.top + br.height / 2 - cr.top;
        g.bx = g.Lx + g.ux; g.by = g.Ly + g.uy;                       // ...and on the screen
        g.r0 = Math.max(10, br.width / 2);
        g.R = Math.sqrt(g.W * g.W + g.H * g.H) / 2 * 1.04;            // centre to corner
        g.K = g.R / g.r0;                                             // how much the button has to grow
        g.Z = g.H * (g.W < 720 ? 1.3 : 1.6);                          // scroll used by the zoom
        g.S = Math.max(0, inner.offsetHeight - g.H);                  // scroll used by the services inside
        need = false;
      };

      var render = function () {
        if (need) measure();
        var dist = proxy.p * (g.Z + g.S);
        var pz = clamp01(dist / g.Z), ps = g.S ? clamp01((dist - g.Z) / g.S) : 0;
        HM.soZoom = pz;

        /* 1 · the headline, buttons, cue and status bar drift up and fade */
        var f = smooth(0, .24, pz);
        fades.forEach(function (el) {
          el.style.opacity = f ? (1 - f).toFixed(3) : '';
          el.style.transform = f ? 'translate(0,' + (-60 * f).toFixed(1) + 'px)' : '';
        });

        /* 2 · zoom into the search button (growing by the same factor per
           scroll step feels like a steady camera move), drifting it to
           the middle of the screen */
        var z = clamp01((pz - .05) / .9);
        z = z * .65 + z * z * .35;
        var s = Math.pow(g.K, z), m = smooth(0, .6, z);
        var px = g.bx + (g.W / 2 - g.bx) * m, py = g.by + (g.H / 2 - g.by) * m;
        /* the hero block only grows a few times over, then it is gone: the
           lime circle carries the zoom from there (very large scales would
           make browsers redraw a huge area) */
        var co = 1 - smooth(.26, .5, z);
        if (z <= 0 || co <= 0) {
          C.style.transform = z <= 0 ? '' : C.style.transform;
          C.style.opacity = z <= 0 ? '' : '0';
          C.style.visibility = z <= 0 ? '' : 'hidden';
        } else {
          C.style.transform = 'translate(' + (px - g.Lx - s * g.ux).toFixed(1) + 'px,' + (py - g.Ly - s * g.uy).toFixed(1) + 'px) scale(' + s.toFixed(4) + ')';
          C.style.opacity = co.toFixed(3);
          C.style.visibility = '';
        }
        btn.style.visibility = z > 0 ? 'hidden' : '';     // the circle takes the button's place

        /* 3 · the button becomes a lime circle that fills the screen and
           clears to the services */
        svc.style.clipPath = z <= 0 ? '' : z >= .999 ? 'none' : 'circle(' + (g.r0 * s).toFixed(1) + 'px at ' + px.toFixed(1) + 'px ' + py.toFixed(1) + 'px)';
        svc.classList.toggle('is-open', z >= .999);       // the little pictures only animate once the circle is gone
        if (tint) tint.style.opacity = (1 - smooth(.55, .86, z)).toFixed(3);
        var sc = 1 + .12 * (1 - smooth(.45, 1, z));
        inner.style.transform = 'translate(0,' + (-ps * g.S).toFixed(1) + 'px)' + (sc > 1.0001 ? ' scale(' + sc.toFixed(4) + ')' : '');
        var hk = smooth(.7, 1, z);
        headKids.forEach(function (el, i) {
          var k = clamp01(hk * 1.35 - i * .17);
          el.style.opacity = k.toFixed(3);
          el.style.transform = k < 1 ? 'translate(0,' + ((1 - k) * 40).toFixed(1) + 'px)' : '';
        });

        /* the page colour turns cream once the circle covers the screen */
        var cov = z >= .97;
        if (cov !== lastCov) { lastCov = cov; svc.setAttribute('data-tone', cov ? 'paper' : 'ink'); }

        /* service cards come in as they reach the screen (once the circle
           is gone, so nothing animates under the round cut) */
        if (z >= .999) {
          var arrive = cards.filter(function (c) { return !c.classList.contains('is-in') && c.getBoundingClientRect().top < g.H * .94; });
          if (arrive.length) cardsIn(arrive);
        }
      };

      var tw = gsap.to(proxy, {
        p: 1, ease: 'none', onUpdate: render,
        scrollTrigger: {
          trigger: wrap, start: 'top top', pin: true, scrub: .5, anticipatePin: 1, invalidateOnRefresh: true,
          end: function () { measure(); return '+=' + Math.round(g.Z + g.S); },
          onRefresh: function () { need = true; render(); }
        }
      });
      HM.soMeasure = function () { need = true; render(); };
      if (document.fonts && document.fonts.ready) document.fonts.ready.then(function () { ST.refresh(); });
      render();

      /* a link to #services lands where the services are fully open */
      var prevFix = HM.anchorFix;
      HM.anchorFix = function (t) {
        if (t === svc && tw.scrollTrigger) return tw.scrollTrigger.start + g.Z;
        return prevFix ? prevFix(t) : t;
      };

      return function () {                           // screen got too short: back to two plain sections
        html.classList.remove('so-zon');
        HM.anchorFix = prevFix; HM.soMeasure = null; HM.soZoom = 0;
        svc.setAttribute('data-tone', 'paper');
        svc.classList.remove('is-open');
        [C, btn, inner, tint, svc].concat(fades, headKids).forEach(function (el) {
          if (el) { el.style.transform = ''; el.style.opacity = ''; el.style.visibility = ''; el.style.clipPath = ''; }
        });
        if (head) head.classList.add('is-in');
        cardsIn(cards);
      };
    });
  })();

  /* =================================================================
     4. SERVICES (no zoom: short screens) — cards come in on scroll
     ================================================================= */
  (function () {
    if (!svcSec || reduce) return;
    var head = $('[data-svhead]', svcSec);
    var zoomOn = function () { return html.classList.contains('so-zon'); };
    if (!('IntersectionObserver' in window)) { if (head) head.classList.add('is-in'); cardsIn(cards); return; }
    var io = new IntersectionObserver(function (en) {
      if (zoomOn()) return;                          // the zoom brings them in instead
      var arrive = [];
      en.forEach(function (e) {
        if (!e.isIntersecting) return;
        if (e.target === head) head.classList.add('is-in'); else arrive.push(e.target);
        io.unobserve(e.target);
      });
      if (arrive.length) cardsIn(arrive);
    }, { rootMargin: '0px 0px -12% 0px' });
    if (head) io.observe(head);
    cards.forEach(function (c) { io.observe(c); });
  })();

  /* =================================================================
     5. PROBLEM — the audit runs, one check at a time
     ================================================================= */
  (function () {
    var term = $('[data-term]');
    if (!term || reduce) return;
    var bodyEl = $('.so-term-body', term), cks = $$('[data-ck]', term), sum = $('[data-sum]', term);
    var done = $('[data-done]', term), first = $('.so-cmd.first [data-tx]', term);
    var txs = [first].concat(cks.map(function (c) { return $('[data-tx]', c); }));
    var texts = txs.map(function (el) { return el.textContent; });
    var started = false, finished = false;
    /* keep the window at its full height, so nothing below jumps */
    var hold = function () {
      if (finished) return;
      html.classList.remove('so-termjs');
      var keep = txs.map(function (el) { return el.textContent; });
      txs.forEach(function (el, i) { el.textContent = texts[i]; });
      var h = bodyEl.offsetHeight;
      txs.forEach(function (el, i) { el.textContent = keep[i]; });
      html.classList.add('so-termjs');
      bodyEl.style.setProperty('--tmh', h + 'px');
    };
    hold();
    if (done) done.textContent = '0';
    txs.forEach(function (el) { el.textContent = ''; });
    window.addEventListener('resize', hold);

    var type = function (el, txt, cb) {
      el.classList.add('is-typing');
      typeInto(el, txt, 20, function () { el.classList.remove('is-typing'); setTimeout(cb, 280); });
    };
    var step = function (i) {
      if (i >= cks.length) { sum.classList.add('is-in'); finished = true; return; }
      var c = cks[i];
      c.classList.add('is-in');
      type(txs[i + 1], texts[i + 1], function () {
        c.classList.add('is-done');
        if (done) done.textContent = String(i + 1);
        setTimeout(function () { step(i + 1); }, 560);
      });
    };
    var run = function () {
      if (started) return;
      started = true;
      type(first, texts[0], function () { step(0); });
    };
    watch(term, function (v) { if (v) run(); }, 0, '0px 0px -30% 0px');
  })();

  /* =================================================================
     6. TOOLS — keycap pad; plays on its own until someone presses a key
     ================================================================= */
  (function () {
    var sec = $('[data-tools]');
    if (!sec) return;
    var keys = $$('.so-key', sec), panels = $$('[data-tp]', sec);
    if (!keys.length) return;
    var bars = panels.map(function (p) { return $('.so-tp-bar i', p); });
    var DUR = 5.6, cur = 0, auto = !reduce, inView = false, paused = false, tween = null, timer = null;

    var arm = function () {
      if (tween) { tween.kill(); tween = null; }
      clearTimeout(timer);
      bars.forEach(function (b) { if (b) b.style.transform = 'scaleX(0)'; });
      sec.classList.toggle('is-auto', auto);
      if (!auto || !inView || paused) return;
      var go = function () { show((cur + 1) % keys.length, false); };
      if (hasG && bars[cur]) tween = gsap.fromTo(bars[cur], { scaleX: 0 }, { scaleX: 1, duration: DUR, ease: 'none', onComplete: go });
      else timer = setTimeout(go, DUR * 1000);
    };
    var show = function (i, focus) {
      keys.forEach(function (k, j) {
        var sel = j === i;
        k.classList.toggle('on', sel);
        k.setAttribute('aria-selected', sel ? 'true' : 'false');
        k.tabIndex = sel ? 0 : -1;
      });
      panels.forEach(function (p, j) { p.classList.toggle('on', j === i); p.hidden = j !== i; });
      var changed = i !== cur;
      cur = i;
      if (focus) keys[i].focus();
      if (changed && hasG && !reduce) {
        gsap.fromTo($$('.so-tp-main, .so-tp-desc, .so-best, .so-tp-rd', panels[i]), { y: 14, opacity: 0 },
          { y: 0, opacity: 1, duration: .5, stagger: .06, ease: 'power3.out', clearProps: 'transform,opacity' });
      }
      arm();
    };
    var stop = function () { auto = false; };
    keys.forEach(function (k, i) { k.addEventListener('click', function () { stop(); show(i, false); }); });
    var grid = $('.so-kgrid', sec);
    if (grid) grid.addEventListener('keydown', function (e) {
      var i = keys.indexOf(e.target);
      if (i < 0) return;
      var n = keys.length, to = -1;
      if (e.key === 'ArrowRight' || e.key === 'ArrowDown') to = (i + 1) % n;
      else if (e.key === 'ArrowLeft' || e.key === 'ArrowUp') to = (i - 1 + n) % n;
      else if (e.key === 'Home') to = 0;
      else if (e.key === 'End') to = n - 1;
      if (to < 0) return;
      e.preventDefault(); stop(); show(to, true);
    });
    /* pause while the visitor is reading */
    var grid2 = $('.so-tools-grid', sec) || sec;
    grid2.addEventListener('mouseenter', function () { paused = true; arm(); });
    grid2.addEventListener('mouseleave', function () { paused = false; arm(); });
    grid2.addEventListener('focusin', function () { paused = true; arm(); });
    grid2.addEventListener('focusout', function () { paused = false; arm(); });
    watch(sec, function (v) { inView = v; arm(); }, .3);
    arm();
  })();

  /* =================================================================
     7. WHY US — the ads line stops, the SEO line keeps climbing
        (the lines are revealed left to right by widening a clip)
     ================================================================= */
  (function () {
    var g = $('[data-graph]');
    if (!g || !hasG || reduce) return;
    var box = $('.so-gr-box', g), clip = $('[data-gclip]', g);
    if (!clip) return;
    html.classList.add('so-grjs');
    var upd = function (p) {
      clip.setAttribute('width', (620 * p).toFixed(1));
      box.style.setProperty('--f', Math.max(0, (p - .9) / .1).toFixed(3));
      g.classList.toggle('is-cut', p > .6);
    };
    var st = ST.create({ trigger: g, start: 'top 80%', end: 'bottom 90%', scrub: .6, onUpdate: function (s) { upd(s.progress); } });
    upd(st.progress);
    ST.addEventListener('refresh', function () { upd(st.progress); });
  })();

  /* =================================================================
     8. LET'S TALK — the search box types a few searches
     ================================================================= */
  (function () {
    var box = $('[data-ctaq]');
    if (!box || reduce) return;
    var q = $('[data-q]', box);
    var words = ['interior designer in panchkula', 'physiotherapist in mohali', 'best cafe in chandigarh', 'your service in panchkula'];
    var i = 0, inV = false, running = false;
    var erase = function (cb) {
      (function step() {
        var t = q.textContent;
        if (!t.length) { cb(); return; }
        q.textContent = t.slice(0, -1);
        setTimeout(step, 22);
      })();
    };
    var loop = function () {
      if (!inV) { running = false; return; }
      running = true;
      erase(function () {
        typeInto(q, words[i % words.length], 48, function () { i += 1; setTimeout(loop, 1900); });
      });
    };
    watch(box, function (v) { inV = v; if (v && !running) loop(); });
  })();

  /* =================================================================
     9. HEADINGS + CARDS — rise in once
        Headings wait until they are 66% down the screen: by then the
        page colour has flipped (at 60%), so light text never shows up
        on a light page or dark text on a dark one.
     ================================================================= */
  if (hasG && !reduce) {
    $$('.so-prob-side, .so-tools-head, .so-why-head, .so-cta-box, .so-faq .fqa-head, .so-rel > .container').forEach(function (h) {
      var kids = $$(':scope > :not(.so-cta-bg):not(.svc-grid)', h);
      gsap.from(kids, { y: 36, opacity: 0, duration: .8, ease: 'power3.out', stagger: .1, clearProps: 'transform,opacity', scrollTrigger: { trigger: h, start: 'top 66%', once: true } });
    });
    var rise = function (sel, start, trig) {
      var els = $$(sel);
      if (!els.length) return;
      gsap.from(els, {
        y: 50, opacity: 0, duration: .8, ease: 'power3.out', stagger: .1, clearProps: 'transform,opacity',
        scrollTrigger: { trigger: trig ? $(trig) : els[0], start: start, once: true }
      });
    };
    rise('[data-term]', 'top 78%');
    rise('.so-kpad, .so-tpanels', 'top 78%', '.so-tools-grid');
    rise('[data-graph], [data-wc]', 'top 80%', '.so-why-grid');
    rise('.so-faq .fqa-help, .so-faq .fqa-item', 'top 66%', '.so-faq .fqa-grid');
    window.addEventListener('load', function () { ST.refresh(); });
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(function () { ST.refresh(); });
  }
})();