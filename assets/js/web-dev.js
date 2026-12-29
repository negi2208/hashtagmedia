/* =====================================================================
   Hashtag Media — web-dev.js  (Website Development page only)
   1. page colour flows from section to section
   2. hero: the code types itself and the website builds in the browser
   3. project filter (Our work)
   4. tools keypad (tabs that press themselves)
   5. what we do — service cards ride out of a machine on a conveyor belt (carousel)
   6. PAPER PEEL — the hero peels off like a sheet of paper on scroll
   7. LAPTOP — opens, turns to face you and zooms into the screen;
      the projects on the screen are the real section underneath
   8. site audit rows
   ===================================================================== */
(function () {
  'use strict';
  var gsap = window.gsap, ST = window.ScrollTrigger, HM = window.HM || {};
  var html = document.documentElement;
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (!gsap || !ST || !document.body.classList.contains('wdv')) return;
  var clamp = function (v, a, b) { return v < a ? a : v > b ? b : v; };
  var seg = function (p, a, b) { return clamp((p - a) / (b - a), 0, 1); };
  var smooth = function (q) { return q * q * (3 - 2 * q); };

  /* =================================================================
     1. COLOUR FLOW — whichever section crosses the line 55% down the
        screen sets the page colour (checked on every scroll + once a second)
     ================================================================= */
  var TONES = { night: '#161029', ink: '#0f0b19', paper: '#f1ece3', violet: '#5233ee', lilac: '#e7e1fb' };
  var toned = $$('#main [data-tone]');
  if (toned.length) {
    html.classList.add('wv-flow');
    var curTone = '', toneTick = false;
    var setTone = function (t) {
      if (t === curTone || !TONES[t]) return;
      curTone = t; document.body.style.backgroundColor = TONES[t]; document.body.setAttribute('data-flow', t);
    };
    var pickTone = function () {
      toneTick = false;
      var line = window.innerHeight * .55, pick = toned[0];
      for (var i = 0; i < toned.length; i++) {
        if (toned[i].getBoundingClientRect().top <= line) pick = toned[i]; else break;
      }
      setTone(pick.getAttribute('data-tone'));
    };
    var queueTone = function () { if (!toneTick) { toneTick = true; requestAnimationFrame(pickTone); } };
    window.addEventListener('scroll', queueTone, { passive: true });
    window.addEventListener('resize', queueTone);
    ST.addEventListener('refresh', queueTone);
    setInterval(queueTone, 1000);
    pickTone();
  }

  /* typing helper: reveal each code line left → right, one character step at a time */
  var typeLines = function (tl, lines, speed) {
    lines.forEach(function (ln) {
      var txt = $('.wv-txt', ln) || ln, n = Math.max(3, txt.textContent.length);
      tl.add(function () { $$('.wv-ln', ln.parentNode).forEach(function (l) { l.classList.remove('cur'); }); ln.classList.add('cur'); });
      tl.fromTo(txt, { clipPath: 'inset(0 100% 0 0)' }, { clipPath: 'inset(0 0% 0 0)', duration: n * (speed || .026), ease: 'steps(' + n + ')' });
    });
    return tl;
  };

  /* =================================================================
     2. HERO — headline rises in; code types, the site appears piece by piece
     ================================================================= */
  var hero = $('.wv-hero');
  if (hero && !reduce) {
    var intro = gsap.timeline({ paused: true });
    intro.from($$('.wv-line', hero), { yPercent: 70, opacity: 0, duration: .9, ease: 'power4.out', stagger: .12 })
      .from($$('.wv-chips, .wv-h1-k, .wv-lede, .wv-ctas, .wv-rate', hero), { y: 24, opacity: 0, duration: .7, ease: 'power3.out', stagger: .08 }, .15)
      .from($$('.wv-build > .wv-editor, .wv-build > .wv-browser', hero), { y: 80, opacity: 0, rotation: 0, duration: 1, ease: 'power3.out', stagger: .15 }, .2);
    if (HM.ready) HM.ready(function () { intro.play(); }); else intro.play();
  }

  var build = $('[data-build]'), btl = null, buildActive = false;
  if (build) {
    var bLines = $$('.wv-editor .wv-ln', build), pvs = $$('[data-pv]', build), ping = $('[data-ping]', build);
    if (reduce) {
      gsap.set(pvs.concat(ping), { autoAlpha: 1 });
    } else {
      btl = gsap.timeline({ repeat: -1, repeatDelay: .6, paused: true, delay: .8 });
      btl.set($$('.wv-txt', build), { clipPath: 'inset(0 100% 0 0)', autoAlpha: 1 })
        .set(pvs, { autoAlpha: 0, y: 14, scale: .94 })
        .set(ping, { autoAlpha: 0, y: 24, scale: .9 });
      bLines.forEach(function (ln, i) {
        typeLines(btl, [ln], .024);
        var pv = pvs.filter(function (p) { return +p.getAttribute('data-pv') === i; })[0];
        if (pv) btl.to(pv, { autoAlpha: 1, y: 0, scale: 1, duration: .45, ease: 'back.out(2.2)' });
        btl.to({}, { duration: .15 });
      });
      btl.to(ping, { autoAlpha: 1, y: 0, scale: 1, duration: .55, ease: 'back.out(2.2)' })
        .to({}, { duration: 2.8 })
        .to([ping].concat(pvs), { autoAlpha: 0, duration: .35, stagger: .03 })
        .to($$('.wv-txt', build), { autoAlpha: 0, duration: .3 }, '<')
        .add(function () { bLines.forEach(function (l) { l.classList.remove('cur'); }); });
    }
  }

  /* =================================================================
     3. OUR WORK — filter projects by technology (works without motion too)
     ================================================================= */
  var work = $('[data-work]'), wFilter = $('[data-work-filter]'), wEmpty = $('[data-work-empty]');
  var onFilter = null;                     // the laptop re-copies its screen after a filter
  if (work && wFilter) {
    var projs = $$('[data-proj]', work), fBtns = $$('[data-filter]', wFilter);
    wFilter.addEventListener('click', function (e) {
      var b = e.target.closest('[data-filter]');
      if (!b) return;
      var f = b.getAttribute('data-filter'), shown = [];
      fBtns.forEach(function (x) { var on = x === b; x.classList.toggle('on', on); x.setAttribute('aria-pressed', on ? 'true' : 'false'); });
      projs.forEach(function (p) {
        var ok = f === 'all' || (' ' + p.getAttribute('data-proj') + ' ').indexOf(' ' + f + ' ') > -1;
        p.hidden = !ok;
        if (ok) shown.push(p);
      });
      shown.forEach(function (p, i) { p.classList.toggle('alt', i % 2 === 1); });
      if (wEmpty) wEmpty.hidden = shown.length > 0;
      if (!reduce && shown.length) {
        gsap.fromTo(shown, { opacity: 0 }, { opacity: 1, duration: .5, ease: 'power2.out', stagger: .06, clearProps: 'opacity' });
      }
      if (onFilter) onFilter();
      ST.refresh();
    });
  }

  /* =================================================================
     4. TOOLS — keypad tabs. While the section is on screen the keys
        press themselves one after another; tapping one stops that.
     ================================================================= */
  var tools = $('[data-tools]');
  if (tools) {
    var keys = $$('.wv-key', tools), tps = $$('[data-tp]', tools);
    var kCur = 0, kAuto = !reduce, kIn = false, kBar = null, KHOLD = 3.4;
    var kShow = function (i, focus) {
      kCur = (i + keys.length) % keys.length;
      keys.forEach(function (b, k) { var on = k === kCur; b.classList.toggle('on', on); b.setAttribute('aria-selected', on ? 'true' : 'false'); b.tabIndex = on ? 0 : -1; });
      tps.forEach(function (p, k) { p.hidden = k !== kCur; p.classList.toggle('on', k === kCur); });
      if (focus) keys[kCur].focus();
      if (reduce) return;
      var p = tps[kCur], bar = $('.wv-tp-bar i', p);
      gsap.fromTo($$('.wv-tp-main, .wv-tp-desc, .wv-best', p), { y: 16, opacity: 0 }, { y: 0, opacity: 1, duration: .45, ease: 'power2.out', stagger: .06, overwrite: true });
      if (kBar) { kBar.kill(); kBar = null; }
      gsap.set($$('.wv-tp-bar i', tools), { scaleX: 0 });
      if (kAuto && kIn) kBar = gsap.to(bar, { scaleX: 1, duration: KHOLD, ease: 'none', onComplete: function () { kShow(kCur + 1); } });
    };
    var kStop = function () { kAuto = false; tools.classList.remove('is-auto'); };
    keys.forEach(function (b, k) {
      b.tabIndex = k === kCur ? 0 : -1;
      b.addEventListener('click', function () { kStop(); kShow(k); });
      b.addEventListener('keydown', function (e) {
        var d = { ArrowRight: 1, ArrowDown: 1, ArrowLeft: -1, ArrowUp: -1 }[e.key];
        if (e.key === 'Home') d = -kCur;
        if (e.key === 'End') d = keys.length - 1 - kCur;
        if (d !== undefined) { e.preventDefault(); kStop(); kShow(kCur + d, true); }
      });
    });
    if (!reduce) {
      tools.classList.add('is-auto');
      ST.create({
        trigger: tools, start: 'top 65%', end: 'bottom 35%', refreshPriority: -1,   // after the hero peel pin below
        onToggle: function (s) { kIn = s.isActive; if (kIn) kShow(kCur); else if (kBar) { kBar.kill(); kBar = null; } }
      });
    }
  }

  /* =================================================================
     5. WHAT WE DO — the site factory. One website card per service rides
        out of the machine door on a conveyor belt: the belt stops on each
        card, then moves on. Arrows, a swipe or the names under it jump
        straight to a service. Drawn in a 1600×900 box and scaled.
        Reduced motion: no auto-play, the arrows still work.
     ================================================================= */
  var conv = $('[data-conv]');
  if (conv) (function () {        // own scope: the peel code below reuses short names
    var box = conv.closest('[data-wwd]') || conv.parentNode, ccs = $$('[data-cc]', conv);
    var gos = $$('[data-go]', box), bar = $('[data-wwd-bar]', box), list = $('[data-wwd-list]', box);
    var prevB = $('[data-prev]', box), nextB = $('[data-next]', box);
    var nowN = $('[data-now-n]', box), nowT = $('[data-now-t]', box), nowD = $('[data-now-d]', box);
    var N = ccs.length, SVGNS = 'http://www.w3.org/2000/svg';
    var D = [435, 652], E = [1720, 905], S0 = .18, S1 = 1.3, Z0 = 1 / S0, Z1 = 1 / S1, CX = [58, -150];
    var sAt = function (t) { return 1 / (Z0 - (Z0 - Z1) * t); };
    var pAt = function (s) { var k = (s - S0) / (S1 - S0); return [D[0] + (E[0] - D[0]) * k, D[1] + (E[1] - D[1]) * k]; };
    var edge = function (t, sign) { var s = sAt(t), p = pAt(s); return [p[0] + sign * CX[0] * s, p[1] + sign * CX[1] * s]; };
    var pt = function (q) { return q[0].toFixed(1) + ' ' + q[1].toFixed(1); };
    /* the belt itself: top surface, the side band and a few rollers (drawn once) */
    var bTop = 'M' + pt(edge(0, 1)) + 'L' + pt(edge(1, 1)) + 'L' + pt(edge(1, -1)) + 'L' + pt(edge(0, -1)) + 'Z';
    var nearA = edge(0, -1), nearB = edge(1, -1), thick = function (t) { return 30 * sAt(t); };
    var bSide = 'M' + pt(nearA) + 'L' + pt(nearB) + 'L' + pt([nearB[0], nearB[1] + thick(1)]) + 'L' + pt([nearA[0], nearA[1] + thick(0)]) + 'Z';
    $('[data-belt-top]', conv).setAttribute('d', bTop);
    $('[data-belt-lit]', conv).setAttribute('d', bTop);
    $('[data-belt-side]', conv).setAttribute('d', bSide);
    var gRoll = $('[data-belt-rollers]', conv);
    [.3, .55, .74, .88, .98].forEach(function (t) {
      var q = edge(t, -1), s = sAt(t), c = document.createElementNS(SVGNS, 'circle');
      c.setAttribute('cx', q[0].toFixed(1)); c.setAttribute('cy', (q[1] + thick(t) * .5).toFixed(1)); c.setAttribute('r', (11 * s).toFixed(1));
      c.setAttribute('class', 'wv-belt-roll'); c.setAttribute('stroke-width', (3 * s).toFixed(1));
      gRoll.appendChild(c);
    });
    var slats = document.createElementNS(SVGNS, 'path');
    slats.setAttribute('class', 'wv-belt-slat');
    $('[data-belt-slats]', conv).appendChild(slats);

    var W = 0, H = 0, cw = 0, ch = 0;
    var cMeasure = function () { W = conv.clientWidth; H = conv.clientHeight; cw = ccs[0].offsetWidth; ch = ccs[0].offsetHeight; };
    conv.classList.add('on');
    if (box.classList) box.classList.add('is-live');
    if (bar) bar.hidden = false;
    cMeasure();

    /* belt position "pos" = which card is on show (2.5 = half-way from the 3rd to the 4th).
       Each card sits GAP further back along the belt than the one before it. */
    var SHOW = (Z0 - 1 / .78) / (Z0 - Z1), GAP = .2, cur = -1;
    var pad = function (k) { return (k < 9 ? '0' : '') + (k + 1); };
    var setActive = function (k) {
      cur = k;
      gos.forEach(function (b, j) { b.setAttribute('aria-pressed', j === k ? 'true' : 'false'); });
      var c = ccs[k];
      if (nowN) nowN.textContent = pad(k);
      if (nowT) nowT.textContent = $('.wv-cc-txt strong', c).textContent;
      if (nowD) nowD.textContent = $('.wv-cc-txt p', c).textContent;
      if (!reduce && nowT) gsap.fromTo([nowT, nowD], { y: 14, opacity: 0 }, { y: 0, opacity: 1, duration: .45, ease: 'power2.out', stagger: .05, overwrite: true });
      /* phones: keep the highlighted name in view (scrolls the row only, never the page) */
      if (list && gos[k] && list.scrollWidth > list.clientWidth + 2) {
        var li = gos[k].parentNode;
        list.scrollTo({ left: Math.max(0, li.offsetLeft - (list.clientWidth - li.offsetWidth) / 2), behavior: reduce ? 'auto' : 'smooth' });
      }
    };
    var place = function (pos) {
      var d = '', SL = 26, u = pos * GAP;
      for (var i = 0; i < N; i++) {
        var k = ((i - pos) % N + N) % N;
        if (k > N / 2) k -= N;                         // > 0 still to come · < 0 already gone
        var t = SHOW - k * GAP, el = ccs[i];
        if (t <= 0 || t >= 1) { el.style.visibility = 'hidden'; continue; }
        var s = sAt(t), p = pAt(s);
        var a = t < .06 ? t / .06 : t > .94 ? (1 - t) / .06 : 1;
        var x = p[0] / 1600 * W - cw / 2, y = p[1] / 900 * H - ch;
        el.style.visibility = '';
        el.style.transform = 'translate(' + x.toFixed(1) + 'px,' + y.toFixed(1) + 'px) scale(' + s.toFixed(4) + ')';
        el.style.opacity = a.toFixed(3);
        el.style.zIndex = 4 + Math.round(s * 100);
        el.style.setProperty('--dim', Math.max(0, .55 - s * .7).toFixed(3));   // far away = in the machine's shadow
      }
      for (var j = 0; j < SL; j++) {
        var tj = ((u + j / SL) % 1 + 1) % 1;
        if (tj > .01) d += 'M' + pt(edge(tj, 1)) + 'L' + pt(edge(tj, -1));
      }
      slats.setAttribute('d', d);
      slats.setAttribute('stroke-width', '3');
      var act = ((Math.round(pos) % N) + N) % N;
      if (act !== cur) setActive(act);
    };

    /* the carousel: hold → move one card → hold … ; arrows / names / swipe jump straight there.
       The machine's "building…" bar fills while it waits for the next card. */
    var P = { p: 0 }, tgt = 0, mv = null, hold = null, inView = false, hovered = false, HOLD = 1.6;
    var prog = $('.wv-mach-scr em', conv);
    var render = function () { place(P.p); };
    var stopHold = function () { if (hold) { hold.kill(); hold = null; } };
    var schedule = function (wait) {
      stopHold();
      if (reduce || !inView) return;
      hold = gsap.fromTo(prog, { scaleX: 0 }, { scaleX: 1, duration: wait || HOLD, ease: 'none', paused: hovered, onComplete: function () { hold = null; go(tgt + 1); } });
    };
    var go = function (to, user) {
      stopHold();
      if (mv) { mv.kill(); mv = null; }
      var dist = Math.abs(to - P.p);
      tgt = to;
      if (reduce) { P.p = to; render(); return; }
      gsap.set(prog, { scaleX: 0 });
      mv = gsap.to(P, {
        p: to, duration: Math.min(1.4, .6 + .12 * Math.max(0, dist - 1)), ease: 'power2.inOut', onUpdate: render,
        onComplete: function () { mv = null; schedule(user ? 3 : HOLD); }   // after a click, give a little longer to read
      });
    };
    var jump = function (k) {                          // the shortest way round to card k
      var r = Math.round(tgt), base = r - ((r % N) + N) % N, best = base + k;
      [best - N, best + N].forEach(function (c) { if (Math.abs(c - tgt) < Math.abs(best - tgt)) best = c; });
      if (best !== tgt) go(best, true);
    };
    if (prevB) prevB.addEventListener('click', function () { go(tgt - 1, true); });
    if (nextB) nextB.addEventListener('click', function () { go(tgt + 1, true); });
    gos.forEach(function (b, k) { b.addEventListener('click', function () { jump(k); }); });
    /* drag the belt: pull it right for the next card, left for the previous one */
    var sx = null;
    conv.addEventListener('pointerdown', function (e) { sx = e.clientX; });
    conv.addEventListener('pointerup', function (e) {
      if (sx === null) return;
      var dx = e.clientX - sx; sx = null;
      if (Math.abs(dx) > 36) go(tgt + (dx > 0 ? 1 : -1), true);
    });
    conv.addEventListener('pointercancel', function () { sx = null; });
    /* a mouse resting on the stage or the controls pauses it */
    [conv, bar, list].forEach(function (el) {
      if (!el) return;
      el.addEventListener('pointerenter', function (e) { if (e.pointerType !== 'mouse') return; hovered = true; if (hold) hold.pause(); });
      el.addEventListener('pointerleave', function (e) { if (e.pointerType !== 'mouse') return; hovered = false; if (hold) hold.resume(); });
    });

    if (!reduce) gsap.set(prog, { scaleX: 0 });
    render();
    ST.create({
      trigger: conv, start: 'top 85%', end: 'bottom 15%', refreshPriority: -1,   // after the hero peel pin below
      onToggle: function (s) {
        inView = s.isActive;
        if (!inView) { if (hold) hold.pause(); return; }
        if (!mv) { if (hold) { if (!hovered) hold.resume(); } else schedule(HOLD); }
      }
    });
    window.addEventListener('resize', function () { cMeasure(); render(); });
  })();

  if (reduce) return;   // everything below is motion only — the page is complete without it

  /* =================================================================
     6. PAPER PEEL — the hero is a sheet of paper. While the page is held
        in place, its bottom-left corner lifts and rolls up toward the
        top-right, showing the paper back (cream, with a faint grid) and
        the next section underneath. Scroll back up = it lies back down.
        The hero is cut with clip-path; the rolled paper is painted on a
        canvas on top.
     ================================================================= */
  var peel = $('[data-peel]'), auditRows = $$('[data-audit-row]'), auditDone = false;
  var playAudit = function () {
    if (auditDone) return; auditDone = true;
    gsap.to(auditRows, { x: 0, opacity: 1, duration: .5, ease: 'power2.out', stagger: .22 });
  };
  if (auditRows.length) gsap.set(auditRows, { x: -24, opacity: 0 });

  if (peel) {
    var pHero = $('.wv-hero', peel), cv = $('[data-peel-cv]', peel), cx = cv.getContext('2d');
    html.classList.add('wv-peel-on');
    var P = { p: 0, idle: 0, W: 0, V: 0, H: 0, dpr: 1, n0: 1, n1: 0, u0: 0, u1: 1, rMax: 100, dRest: 50, dEnd: 1000, last: -1 };
    /* the faint grid printed on the back of the sheet */
    var pc = document.createElement('canvas'); pc.width = pc.height = 26;
    var pcx = pc.getContext('2d'); pcx.fillStyle = 'rgba(82,51,238,.11)'; pcx.fillRect(0, 25, 26, 1); pcx.fillRect(25, 0, 1, 26);
    var grid = cx.createPattern(pc, 'repeat');

    /* geometry: C = bottom-left corner of the screen. n points from it toward
       the top-right (the way the fold travels), u runs along the fold line.
       Every point is (t along u, w along n) measured from C. */
    var pt = function (t, w) { return [t * P.u0 + w * P.n0, P.V + t * P.u1 + w * P.n1]; };
    var wOf = function (x, y) { return x * P.n0 + (y - P.V) * P.n1; };
    var path = function (A, B) {
      cx.beginPath(); cx.moveTo(A[0][0], A[0][1]);
      for (var i = 1; i < A.length; i++) cx.lineTo(A[i][0], A[i][1]);
      for (i = B.length - 1; i >= 0; i--) cx.lineTo(B[i][0], B[i][1]);
      cx.closePath();
    };
    var shadowOnly = function (A, B, col, blur, ox, oy) {   // draws just the shadow of a shape
      cx.save(); cx.translate(-6000, 0); path(A, B);
      cx.shadowColor = col; cx.shadowBlur = blur * P.dpr;
      cx.shadowOffsetX = (6000 + ox) * P.dpr; cx.shadowOffsetY = oy * P.dpr;
      cx.fillStyle = '#000'; cx.fill(); cx.restore();
    };

    var pRender = function () {
      var p = P.p;
      var d = P.dRest + P.idle * (1 - seg(p, 0, .08)) + (P.dEnd - P.dRest) * Math.pow(p, 1.08);
      if (Math.abs(d - P.last) < .2) return;
      P.last = d;
      var done = p >= .999;
      pHero.style.visibility = done ? 'hidden' : '';
      if (btl) { if (done || !buildActive) btl.pause(); else btl.play(); }
      cx.setTransform(P.dpr, 0, 0, P.dpr, 0, 0);
      cx.clearRect(0, 0, P.W, P.V);
      if (done) return;

      /* front of the sheet: hero rectangle minus everything behind the fold line */
      var top = P.V - P.H, rect = [[0, top], [P.W, top], [P.W, P.V], [0, P.V]], poly = [], i;
      for (i = 0; i < 4; i++) {
        var A = rect[i], B = rect[(i + 1) % 4], wa = wOf(A[0], A[1]) - d + 1.5, wb = wOf(B[0], B[1]) - d + 1.5;   // +1.5px tucks under the roll (no seam)
        if (wa >= 0) poly.push(A);
        if ((wa >= 0) !== (wb >= 0)) { var k = wa / (wa - wb); poly.push([A[0] + (B[0] - A[0]) * k, A[1] + (B[1] - A[1]) * k]); }
      }
      var off = P.H - P.V;
      pHero.style.clipPath = poly.length > 2
        ? 'polygon(' + poly.map(function (q) { return q[0].toFixed(1) + 'px ' + (q[1] + off).toFixed(1) + 'px'; }).join(',') + ')'
        : 'polygon(0 0,0 0,0 0)';

      /* the lifted part rolls over a cylinder (radius r) sitting on the fold line */
      var r = Math.min(P.rMax, 10 + d * .12), hr = Math.PI * r / 2, fr = Math.PI * r;
      var tv = [0, P.W * P.u0, -P.V * P.u1, P.W * P.u0 - P.V * P.u1];
      var tMin = Math.min.apply(null, tv), tMax = Math.max.apply(null, tv);
      var N = 110, UI = [], BI = [], BO = [], LI = [], LO = [], SH = [], any = false, flapMax = 0;
      for (var j = 0; j <= N; j++) {
        var t = tMin + (tMax - tMin) * j / N;
        var wmin = Math.max(-t * P.u0 / P.n0, -t * P.u1 / P.n1);
        var wmax = Math.min((P.W - t * P.u0) / P.n0, (top - P.V - t * P.u1) / P.n1);
        var s0 = Math.max(0, d - wmax), s1 = d - wmin;
        var fi = 0, fo = 0, bi = 0, bo = 0, li = 0, lo = 0;
        if (wmax > wmin && s1 > s0) {
          any = true;
          if (s0 < hr) { fi = r * Math.sin(s0 / r); fo = r * Math.sin(Math.min(s1, hr) / r); }          // front face going up
          if (s1 > hr && s0 < fr) {                                                                     // paper back, over the top
            bi = r * Math.sin(Math.min(s1, fr) / r); bo = r * Math.sin(Math.max(s0, hr) / r);
            if (fo > bi) fo = Math.max(fi, bi);
          } else if (s0 < hr) { bi = bo = fo; }                                                       // no back yet: park it on the paper's edge (no slivers)
          if (s1 > fr) { li = Math.max(s0, fr) - fr; lo = s1 - fr; if (lo > flapMax) flapMax = lo; }  // flat flap lying back over the page
        }
        var xin = s0 < hr ? fi : (s0 < fr ? bi : 0);          // nearest bit of paper to the fold line
        UI.push(pt(t, d - xin));
        BI.push(pt(t, d - bi)); BO.push(pt(t, d - bo));
        LI.push(pt(t, d + (li > 0 ? li : lo > 0 ? -1 : 0))); LO.push(pt(t, d + lo));   // flap tucks 1px under the roll
        SH.push(pt(t, d - Math.max(fo, bo)));
      }
      if (!any) return;
      var g0 = pt(0, d), g1 = pt(0, d - r);

      /* shadows: the roll on the page underneath, the flap on the hero */
      shadowOnly(UI, SH, 'rgba(23,18,43,.45)', 36, -P.n0 * 14, -P.n1 * 14 + 6);
      if (flapMax > .5) shadowOnly(LI, LO, 'rgba(0,0,0,.55)', 26, P.n0 * 10, P.n1 * 10 + 6);

      /* the whole roll first in the dark front colour (the hero side bending up)… */
      var gf = cx.createLinearGradient(g0[0], g0[1], g1[0], g1[1]);
      gf.addColorStop(0, '#161029'); gf.addColorStop(.72, '#271d4f'); gf.addColorStop(1, '#0a0713');
      path(UI, SH); cx.fillStyle = gf; cx.fill();

      /* …then the paper back where it shows over the top: grid mirrored across the roll */
      var Q = pt(0, d - fr / 2), a = 2 * P.u0 * P.u0 - 1, b = 2 * P.u0 * P.u1, dd = 2 * P.u1 * P.u1 - 1;
      if (grid.setTransform && window.DOMMatrix) grid.setTransform(new DOMMatrix([a, b, b, dd, Q[0] - (a * Q[0] + b * Q[1]), Q[1] - (b * Q[0] + dd * Q[1])]));
      var gb = cx.createLinearGradient(g0[0], g0[1], g1[0], g1[1]);
      gb.addColorStop(0, '#ece4d4'); gb.addColorStop(.16, '#fffdf8'); gb.addColorStop(.6, '#e6dece'); gb.addColorStop(1, '#b4aa95');
      path(BI, BO); cx.fillStyle = gb; cx.fill(); cx.fillStyle = grid; cx.fill();

      if (flapMax > .5) {
        var f1 = pt(0, d + flapMax);
        var gl = cx.createLinearGradient(g0[0], g0[1], f1[0], f1[1]);
        gl.addColorStop(0, '#e9e1d1'); gl.addColorStop(.12, '#f8f4eb'); gl.addColorStop(1, '#fdfbf6');
        path(LI, LO); cx.fillStyle = gl; cx.fill(); cx.fillStyle = grid; cx.fill();
      }
    };

    var pMeasure = function () {
      P.W = document.documentElement.clientWidth; P.V = window.innerHeight;
      peel.style.setProperty('--peelV', P.V + 'px');
      P.H = Math.max(pHero.offsetHeight, P.V);
      peel.style.setProperty('--peelTop', (P.H - P.V) + 'px');
      P.dpr = Math.min(window.devicePixelRatio || 1, 2);
      cv.width = Math.round(P.W * P.dpr); cv.height = Math.round(P.V * P.dpr);
      var nx = P.W, ny = -P.V * .9, l = Math.sqrt(nx * nx + ny * ny);
      P.n0 = nx / l; P.n1 = ny / l; P.u0 = -P.n1; P.u1 = P.n0;
      P.rMax = clamp(Math.sqrt(P.W * P.W + P.V * P.V) * .085, 58, 150);
      P.dRest = P.W < 600 ? 52 : 70;
      P.dEnd = P.W * P.n0 - P.V * P.n1 + P.rMax * 1.3 + 150;     // fold has passed the top-right corner
      P.last = -1; pRender();
    };
    pMeasure();
    ST.addEventListener('refreshInit', pMeasure);
    ST.create({
      trigger: pHero, start: 'bottom bottom', end: function () { return '+=' + Math.round(window.innerHeight * 1.5); },
      pin: peel, pinSpacing: true, anticipatePin: 1,
      onUpdate: function (s) { P.p = s.progress; pRender(); if (s.progress > .45) playAudit(); },
      onRefresh: function (s) { P.p = s.progress; P.last = -1; pRender(); if (s.progress > .45) playAudit(); }
    });

    /* every few seconds the corner lifts a little — "peel me" */
    var flick = function () {
      if (P.p === 0 && !document.hidden && pHero.getBoundingClientRect().bottom < window.innerHeight + 300) {
        gsap.to(P, { idle: P.W < 600 ? 26 : 40, duration: .55, ease: 'sine.out', yoyo: true, repeat: 1, onUpdate: pRender });
      }
      gsap.delayedCall(3.6, flick);
    };
    gsap.delayedCall(2.4, flick);
  } else if (auditRows.length) {
    ST.create({ trigger: $('[data-audit]'), start: 'top 72%', once: true, onEnter: playAudit });
  }

  /* =================================================================
     7. LAPTOP — a closed laptop lies on a desk mat. Scroll: the lid opens,
        the view turns to face the screen, then zooms into it. The screen
        shows a copy of the projects section at exactly the size it will
        have, so when the zoom ends the real section takes over and the page
        just carries on. Scroll back = it all plays in reverse.
     ================================================================= */
  var lapWrap = $('[data-lapwrap]');
  if (lapWrap && work) {
    var stage = $('[data-lap]', lapWrap), zoomEl = $('[data-lap-zoom]', lapWrap), persp = $('[data-lap-persp]', lapWrap);
    var world = $('[data-lap-world]', lapWrap), lid = $('[data-lap-lid]', lapWrap), base = $('[data-lap-base]', lapWrap);
    var scr = $('[data-lap-screen]', lapWrap), vp = $('[data-lap-vp]', lapWrap), scrOff = $('[data-lap-off]', lapWrap);
    var cap = $('.wv-lap-cap', lapWrap), hint = $('.wv-lap-hint', lapWrap), flat = $('[data-lap-flat]', lapWrap), flatOn = false;
    html.classList.add('wv-lap-on');
    var K = { p: 0, s: .5, VW: 0, VH: 0, lw: 0, lh: 0, ld: 0, top: 0 }, TILT = 70;

    var makeCopy = function () {
      var c = work.cloneNode(true);
      ['id', 'data-tone', 'data-work'].forEach(function (a) { c.removeAttribute(a); });
      $$('[id],[data-work-filter],[data-work-empty],[data-proj]', c).forEach(function (el) {
        el.removeAttribute('id'); el.removeAttribute('data-work-filter'); el.removeAttribute('data-work-empty'); el.removeAttribute('data-proj');
      });
      c.classList.remove('is-in'); c.classList.add('is-copy');
      vp.innerHTML = ''; vp.appendChild(c);
    };
    var kApply = function () {
      var p = K.p;
      var e1 = smooth(seg(p, 0, .34)), e2 = smooth(seg(p, .26, .6)), ez = smooth(seg(p, .6, 1));
      var T = 12 * e1 + (TILT - 12) * e2;                       // camera: top view → facing the screen
      var LA = -180 + 80 * e1 + (100 - TILT) * e2;              // lid: closed → up → square to the camera
      var ty0 = K.top - K.VH / 2, ty1 = K.lh / 2;
      var ty = ty0 + (ty1 - ty0) * smooth(seg(p, .1, .6));
      var Z = Math.pow(1 / K.s, ez);
      zoomEl.style.transform = 'translate(0px,' + ty.toFixed(2) + 'px) scale(' + Z.toFixed(4) + ')';
      world.style.transform = 'rotateX(' + T.toFixed(3) + 'deg)';
      lid.style.transform = 'rotateX(' + LA.toFixed(3) + 'deg)';
      persp.style.perspectiveOrigin = '0px ' + (K.ld * .3 + (-K.lh * .5 - K.ld * .3) * e2).toFixed(1) + 'px';
      scrOff.style.opacity = (1 - smooth(seg(p, .3, .5))).toFixed(3);
      var c = smooth(seg(p, .3, .44));                          // caption leaves before the lid rises into it
      cap.style.opacity = (1 - c).toFixed(3);
      cap.style.transform = 'translateY(' + (-70 * c).toFixed(1) + 'px)';
      hint.style.opacity = (1 - seg(p, 0, .05)).toFixed(3);
      /* once the lid squarely faces the camera, the screen moves to a flat 2D layer
         sitting exactly on top of it — browsers keep flat layers sharp while zooming */
      var wantFlat = e2 >= 1;
      if (wantFlat !== flatOn) { flatOn = wantFlat; (flatOn ? flat : scr).insertBefore(vp, (flatOn ? flat : scr).firstChild); }
      var inside = p >= .998;
      work.classList.toggle('is-in', inside);
      stage.style.visibility = inside ? 'hidden' : '';
      flat.style.visibility = flatOn && !inside ? 'visible' : 'hidden';   // its own visibility beats the stage's
    };
    var kMeasure = function () {
      K.VW = document.documentElement.clientWidth; K.VH = window.innerHeight;
      lapWrap.style.setProperty('--lapV', K.VH + 'px');
      /* the closed laptop (plus the mat's top edge) must fit between the caption and the
         "scroll to open" hint — on short screens it gets smaller instead of overlapping */
      stage.style.removeProperty('--lw');
      var capB = cap.offsetTop + cap.offsetHeight + 22, room = K.VH - capB - 60;
      if (room / .8 < lid.offsetWidth) stage.style.setProperty('--lw', Math.max(200, Math.floor(room / .8)) + 'px');
      K.lw = lid.offsetWidth; K.lh = lid.offsetHeight; K.ld = base.offsetHeight;
      var ov = K.lh * .14 + K.lw * .05;                         // mat showing above the laptop
      K.top = capB + ov + Math.max(0, (room - ov - K.ld) / 2);  // top edge of the closed laptop
      K.s = Math.min(scr.clientWidth / K.VW, scr.clientHeight / K.VH) || .5;
      vp.style.width = K.VW + 'px'; vp.style.height = K.VH + 'px';
      vp.style.transform = 'translate(-50%,-50%) scale(' + K.s.toFixed(5) + ')';
      persp.style.perspective = Math.round(K.lw * 2.5) + 'px';
      zoomEl.style.transformOrigin = '0px ' + (-K.lh / 2).toFixed(1) + 'px';
      var sw = scr.clientWidth, sh = scr.clientHeight;
      flat.style.width = sw + 'px'; flat.style.height = sh + 'px';
      flat.style.left = (-sw / 2) + 'px'; flat.style.top = (-K.lh / 2 - sh / 2) + 'px';
      kApply();
    };
    makeCopy();
    kMeasure();
    ST.addEventListener('refreshInit', kMeasure);
    ST.create({
      trigger: lapWrap, start: 'top top', end: function () { return '+=' + Math.round(window.innerHeight * 3); },
      pin: lapWrap, pinSpacing: true, anticipatePin: 1,
      onUpdate: function (s) { K.p = s.progress; kApply(); },
      onRefresh: function (s) { K.p = s.progress; kApply(); }
    });
    onFilter = makeCopy;
  }

  /* the hero's live build only runs while it's on screen */
  if (btl) {
    ST.create({
      trigger: build, start: 'top bottom', end: 'bottom top', pinnedContainer: peel || undefined,
      onToggle: function (s) {
        buildActive = s.isActive;
        if (buildActive && !(peel && $('.wv-hero', peel).style.visibility === 'hidden')) btl.play(); else btl.pause();
      }
    });
  }

  /* section titles rise in (not the ones that must match the laptop screen) */
  $$('.wv-h2').forEach(function (h) {
    if (h.closest('.wv-work')) return;
    gsap.from(h, { y: 40, opacity: 0, duration: .9, ease: 'power3.out', scrollTrigger: { trigger: h, start: 'top 86%', once: true, pinnedContainer: h.closest('[data-peel]') || undefined } });
  });

  var refresh = function () { ST.refresh(); };
  if (document.fonts && document.fonts.ready) document.fonts.ready.then(refresh);
  window.addEventListener('load', refresh);
})();
