/* =====================================================================
   Hashtag Media — influencer.js  (Influencer Marketing page only)
   1. page colour flows from section to section
   2. hero: headline rolls in, our creator pops out of the phone, the
      props pop, Stories / Reels / UGC go round him; he keeps taking
      selfies (a flash, then a little heart floats up); the mouse moves
      the layers; scrolling away spreads the props
   3. "Which one do you need?" chips pop in
   4. problem: the creator cards are swiped away one by one as you
      scroll (pinned); the last card is the fix
   5. services: a sideways track on wide screens (pinned); each little
      screen plays when its card comes in
   6. why us: the two circles slide together as you scroll
   7. our work: the numbers count up; pick a brand on the board and its
      campaign + reels deal in
   8. section headings and cards rise in
   Every module sits in its own function, so names never clash.
   Without GSAP, or with reduced motion, everything simply shows.
   ===================================================================== */
(function () {
  'use strict';
  var body = document.body, html = document.documentElement;
  if (!body || !body.classList.contains('ifm')) return;
  var gsap = window.gsap, ST = window.ScrollTrigger, HM = window.HM || {};
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var anim = !!(gsap && ST) && !reduce;
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  var ready = function (cb) { if (HM.ready) HM.ready(cb); else cb(); };
  var clamp01 = function (v) { return v < 0 ? 0 : v > 1 ? 1 : v; };
  var smooth = function (a, b, v) { v = clamp01((v - a) / (b - a)); return v * v * (3 - 2 * v); };
  var watch = function (el, cb, th, margin) {        // in-view helper
    if (!el) return;
    if (!('IntersectionObserver' in window)) { cb(true); return; }
    new IntersectionObserver(function (en) { cb(en[0].isIntersecting); }, { threshold: th || 0, rootMargin: margin || '0px' }).observe(el);
  };
  var onResize = function (cb) {                     // width/height changes only (not the mobile URL bar)
    var w = window.innerWidth, h = window.innerHeight, t;
    window.addEventListener('resize', function () {
      clearTimeout(t);
      t = setTimeout(function () {
        if (window.innerWidth === w && Math.abs(window.innerHeight - h) < 120) return;
        w = window.innerWidth; h = window.innerHeight; cb();
      }, 200);
    });
  };
  if (anim) { gsap.registerPlugin(ST); html.classList.add('if-js'); }

  /* =================================================================
     1. COLOUR FLOW — the section crossing 60% down the screen sets
        the page colour
     ================================================================= */
  (function () {
    var TONES = { ink: '#17122b', paper: '#f2ece2' };
    var toned = $$('#main [data-tone]');
    if (!toned.length) toned = $$('[data-tone]');
    if (!toned.length) return;
    html.classList.add('if-tones');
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
     2. HERO — the creator, the props, the orbit
     ================================================================= */
  (function () {
    var hero = $('[data-hero]'), stage = $('[data-stage]');
    if (!hero || !stage) return;
    var orbit = $('[data-orbit]', stage), ocs = $$('[data-oc]', stage), props = $$('[data-prop]', stage);
    var fig = $('[data-fig]', stage), likes = $('[data-likes]', stage);
    var guy = $('.if-guy', stage), phone = $('.if-ph', stage);
    var armS = $('.if-arms', stage), armP = $('.if-armp', stage), head = $('.if-head', stage), flash = $('.if-flash', stage), flashFx = $('.if-flashfx', stage);
    var heartSvg = props[0] ? props[0].innerHTML : '';

    /* the orbit: chips go slowly round (always upright) */
    var spin = 0, onScreen = true;
    var placeOrbit = function () {
      ocs.forEach(function (c) {
        var a = (parseFloat(c.getAttribute('data-oc')) + spin) * Math.PI / 180;
        c.style.setProperty('--x', (50 + 50 * Math.cos(a)).toFixed(2) + '%');
        c.style.setProperty('--y', (50 + 50 * Math.sin(a)).toFixed(2) + '%');
      });
    };
    placeOrbit();
    if (!anim) return;

    var loops = [];                                  // idle tweens, paused while the hero is off screen
    var loop = function (tw) { loops.push(tw); return tw; };

    /* starting states */
    var hin = $$('[data-hin]', hero), lines = $$('.if-h1-b .ln > span', hero);
    gsap.set(hin, { opacity: 0, y: 18 });
    gsap.set(lines, { yPercent: 108 });
    gsap.set(phone, { opacity: 0, scale: .86, y: 40, transformOrigin: '50% 100%' });
    gsap.set(guy, { opacity: 0, scale: .82, y: 70, transformOrigin: '50% 90%' });
    gsap.set(props, { opacity: 0, scale: 0, rotation: -25 });
    gsap.set(ocs, { opacity: 0 });
    gsap.set(orbit, { opacity: 0, scale: .9 });
    if (flashFx) gsap.set(flashFx, { opacity: 0, scale: .2, svgOrigin: '174 52' });

    ready(function () {
      var tl = gsap.timeline({ defaults: { ease: 'power3.out' } });
      tl.to(lines, { yPercent: 0, duration: 1, stagger: .1 }, .1)
        .to(hin, { opacity: 1, y: 0, duration: .8, stagger: .07 }, .25)
        .to(orbit, { opacity: 1, scale: 1, duration: 1.1 }, .2)
        .to(phone, { opacity: 1, scale: 1, y: 0, duration: .9, ease: 'back.out(1.5)' }, .3)
        .to(guy, { opacity: 1, scale: 1, y: 0, duration: 1, ease: 'back.out(1.7)' }, .65)
        .to(props, { opacity: 1, scale: 1, rotation: 0, duration: .9, ease: 'elastic.out(1,.55)', stagger: .09 }, 1.1)
        .to(ocs, { opacity: 1, duration: .6, stagger: .12 }, 1.2)
        .add(startIdle, 1.6);
    });

    function startIdle() {
      /* props float, each at its own pace */
      props.forEach(function (p, i) {
        loop(gsap.to(p, { y: i % 2 ? -14 : 12, rotation: i % 2 ? 7 : -6, duration: 2.2 + i * .35, ease: 'sine.inOut', yoyo: true, repeat: -1 }));
      });
      /* him: the selfie arm sways, the peace hand wiggles, the head bobs */
      if (armS) loop(gsap.to(armS, { rotation: -4, svgOrigin: '222 306', duration: 1.6, ease: 'sine.inOut', yoyo: true, repeat: -1 }));
      if (armP) loop(gsap.to(armP, { rotation: 5, svgOrigin: '364 306', duration: 1.1, ease: 'sine.inOut', yoyo: true, repeat: -1 }));
      if (head) loop(gsap.to(head, { rotation: 3, y: -3, svgOrigin: '290 250', duration: 1.9, ease: 'sine.inOut', yoyo: true, repeat: -1 }));
      if (guy) loop(gsap.to(guy, { y: -6, duration: 2.4, ease: 'sine.inOut', yoyo: true, repeat: -1 }));
      /* the orbit */
      gsap.ticker.add(function () { if (onScreen) { spin += .06; placeOrbit(); } });
      /* a selfie every few seconds: the flash fires (a burst of light
         with sparkle rays), then a heart floats up */
      var snap = gsap.timeline({ repeat: -1, repeatDelay: 2.4 })
        .to(flash, { attr: { r: 9 }, fill: '#ffffff', duration: .08 }, 0)
        .to(flash, { attr: { r: 4.5 }, fill: '#fff6c8', duration: .4 }, .12);
      if (flashFx) {
        snap.set(flashFx, { opacity: 1, scale: .2, rotation: 0 }, 0)
          .to(flashFx, { scale: 1.1, rotation: 12, duration: .14, ease: 'power3.out' }, 0)
          .to(flashFx, { opacity: 0, scale: 1.35, rotation: 22, duration: .55, ease: 'power2.out' }, .14);
      }
      loop(snap.call(likeHeart, null, .1));
    }
    function likeHeart() {
      if (!likes || !flash || !onScreen) return;
      var sr = stage.getBoundingClientRect(), fr = flash.getBoundingClientRect();
      if (!sr.width) return;
      var h = document.createElement('i');
      h.innerHTML = heartSvg;
      h.style.left = (fr.left + fr.width / 2 - sr.left) + 'px';
      h.style.top = (fr.top - sr.top) + 'px';
      likes.appendChild(h);
      gsap.fromTo(h, { opacity: 1, scale: .3, x: 0, y: 0 }, {
        scale: 1, x: (Math.random() - .5) * 50, y: -110 - Math.random() * 40, opacity: 0, rotation: (Math.random() - .5) * 40,
        duration: 1.8, ease: 'power1.out', onComplete: function () { h.remove(); }
      });
    }

    /* pause the idle loops while the hero is off screen */
    watch(hero, function (on) {
      onScreen = on;
      loops.forEach(function (t) { if (on) t.resume(); else t.pause(); });
    }, 0);

    /* the mouse moves the layers (deeper props move more) */
    if (window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
      var qx = props.map(function (p) { return gsap.quickTo(p, 'x', { duration: .9, ease: 'power3.out' }); });
      var fx = gsap.quickTo(fig, 'x', { duration: 1.1, ease: 'power3.out' }), fy = gsap.quickTo(fig, 'y', { duration: 1.1, ease: 'power3.out' });
      var ox = gsap.quickTo(orbit, 'x', { duration: 1.2, ease: 'power3.out' });
      hero.addEventListener('pointermove', function (e) {
        var r = hero.getBoundingClientRect(), mx = (e.clientX - r.left) / r.width - .5, my = (e.clientY - r.top) / r.height - .5;
        props.forEach(function (p, i) { qx[i](mx * 26 * (parseFloat(p.getAttribute('data-d')) || 1)); });
        fx(mx * 10); fy(my * 6); ox(-mx * 14);
      });
    }

    /* scrolling away: the stage sinks a little, the props drift outwards */
    gsap.timeline({ scrollTrigger: { trigger: hero, start: 'top top', end: 'bottom top', scrub: .6 } })
      .to(stage, { y: 80, ease: 'none' }, 0)
      .to($$('.pr-h1,.pr-badge,.pr-star', stage), { xPercent: 60, yPercent: -40, ease: 'none' }, 0)
      .to($$('.pr-h2,.pr-bub', stage), { xPercent: -60, yPercent: -30, ease: 'none' }, 0);
  })();

  /* =================================================================
     3. "WHICH ONE DO YOU NEED?" — the chips pop in
     ================================================================= */
  (function () {
    var box = $('[data-chips]');
    if (!box || !anim) return;
    var items = $$('li', box);
    gsap.set(items, { opacity: 0, y: 26, scale: .9 });
    ST.create({
      trigger: box, start: 'top 92%', once: true,
      onEnter: function () { gsap.to(items, { opacity: 1, y: 0, scale: 1, duration: .7, ease: 'back.out(1.8)', stagger: .07, delay: .2 }); }
    });
  })();

  /* =================================================================
     4. PROBLEM — swipe the creator cards away as you scroll
     ================================================================= */
  (function () {
    var sec = $('[data-prob]'), deck = $('[data-deck]');
    if (!sec || !deck) return;
    var cards = $$('[data-card]', deck), N = cards.length - 1;   // the last card (the fix) stays
    var pn = $('[data-pn]', sec), pbar = $('[data-pbar]', sec), head = $('.if-prob-head', sec);
    if (!anim || N < 1) return;
    var st = null, W = 0, lastN = -1;

    var rot = cards.map(function (c) { return parseFloat(getComputedStyle(c).getPropertyValue('--r')) || 0; });
    var stamps = cards.map(function (c) { return $('.if-stamp', c); });

    var render = function (p) {
      var at = p * N;
      cards.forEach(function (c, i) {
        var local = i < N ? clamp01(at - i) : 0;
        var fly = i < N ? smooth(.32, 1, local) : 0;
        var d = Math.max(0, i - at);                 // how deep in the pile
        var show = d < 3.2;
        if (fly > 0) {
          gsap.set(c, { x: -fly * W * 1.35, y: fly * 30, rotation: -fly * 24, scale: 1, autoAlpha: 1 - smooth(.5, .95, fly), zIndex: 100 - i });
        } else {
          gsap.set(c, { x: 0, y: d * 16, rotation: rot[i] * Math.min(1, d), scale: 1 - Math.min(d, 3) * .045, autoAlpha: show ? 1 - smooth(2.2, 3.2, d) : 0, zIndex: 100 - i });
        }
        if (stamps[i]) gsap.set(stamps[i], { opacity: smooth(.04, .3, local), scale: 1.25 - .25 * smooth(.04, .3, local) });
      });
      var n = Math.min(N, Math.floor(at + .02) + 1);
      if (n !== lastN && pn) { lastN = n; pn.textContent = (n < 10 ? '0' : '') + n; }
      if (pbar) pbar.style.setProperty('--p', Math.max(.04, Math.min(1, at / N)).toFixed(3));
    };

    var build = function () {
      if (st) { st.kill(true); st = null; }
      html.classList.remove('if-stack');
      gsap.set(cards, { clearProps: 'all' });
      deck.style.removeProperty('--ch');
      sec.style.removeProperty('min-height');
      var vh = window.innerHeight, vw = window.innerWidth, one = vw < 1000;
      if (vh < 460) return;                          // too short to pin: the cards stay a list
      html.classList.add('if-stack');
      var hh = one ? head.offsetHeight + 40 : 0;
      var ch = Math.round(Math.min(500, Math.max(one ? 330 : 360, vh - hh - (one ? 60 : 90))));
      if (one && hh + ch + 60 > vh) {                // doesn't fit under the heading: list
        html.classList.remove('if-stack');
        return;
      }
      deck.style.setProperty('--ch', ch + 'px');
      W = deck.offsetWidth;
      render(0);
      st = ST.create({
        trigger: sec, start: one ? 'top top' : 'center center', end: '+=' + Math.round(N * vh * .62),
        pin: true, anticipatePin: 1, invalidateOnRefresh: true,
        onUpdate: function (self) { render(self.progress); },
        onRefresh: function (self) { W = deck.offsetWidth; render(self.progress); }
      });
    };
    build();
    onResize(function () { build(); ST.refresh(); });
  })();

  /* =================================================================
     5. SERVICES — the sideways track; each little screen plays once
        its card comes in
     ================================================================= */
  (function () {
    var sec = $('[data-svc]'), pin = $('[data-svcpin]'), track = $('[data-track]');
    if (!sec || !track) return;
    var cards = $$('[data-sc]', track);

    /* the little screens: one timeline each, paused, played on arrival */
    var plays = cards.map(function (c, i) {
      if (!anim) return null;
      var ui = $('.if-sc-ui', c), tl = gsap.timeline({ paused: true, defaults: { ease: 'power3.out' } });
      if (i === 0) {
        var rows = $$('.if-u-row', ui), bars = $$('.if-u-fit i', ui), good = $$('.if-u-row.good', ui);
        tl.from($('.if-u-search', ui), { opacity: 0, y: 10, duration: .4 })
          .from(rows, { opacity: 0, x: 24, duration: .5, stagger: .14 }, .2)
          .from(bars, { scaleX: 0, duration: .8, stagger: .14 }, .4)
          .add(function () { good.forEach(function (g) { g.classList.add('on'); }); }, 1.2)
          .from($('.if-u-foot', ui), { opacity: 0, duration: .4 }, 1.2);
      } else if (i === 1) {
        tl.from($$('.if-u-chat p', ui), { opacity: 0, y: 14, scale: .92, duration: .45, stagger: .5, transformOrigin: '50% 100%' })
          .from($('.if-u-ok', ui), { opacity: 0, scale: .4, duration: .6, ease: 'back.out(2.4)' }, '+=.15');
      } else if (i === 2) {
        tl.from($$('.if-u-days > i', ui), { opacity: 0, scaleY: .6, duration: .4, stagger: .04, transformOrigin: '50% 100%' })
          .from($$('.if-u-post', ui), { opacity: 0, y: -36, duration: .7, ease: 'bounce.out', stagger: .25 }, .3)
          .from($('.if-u-line', ui), { opacity: 0, y: 8, duration: .4 }, '-=.2');
      } else {
        var path = $('.if-u-line2 path', ui), len = path && path.getTotalLength ? path.getTotalLength() : 300;
        tl.from($$('.if-u-kpi i', ui), { scaleX: 0, duration: .9, stagger: .15 })
          .fromTo(path, { strokeDasharray: len, strokeDashoffset: len }, { strokeDashoffset: 0, duration: 1.2, ease: 'power2.inOut' }, .2);
      }
      tl.progress(1).progress(0);                    // record the "from" states, then rewind
      return tl;
    });
    var play = function (i) { if (plays[i]) plays[i].play(); };
    var reset = function (i) { if (plays[i]) plays[i].pause(0); };

    var tw = null, ios = [];
    var build = function () {
      if (tw) { tw.scrollTrigger.kill(true); tw.kill(); tw = null; }
      ios.forEach(function (s) { s.kill(); }); ios = [];
      html.classList.remove('if-hpin');
      gsap.set(track, { clearProps: 'transform' });
      if (!anim) return;
      var wide = window.innerWidth >= 900 && window.innerHeight >= 460;
      if (wide) {
        html.classList.add('if-hpin');
        var dist = function () { return Math.max(0, track.scrollWidth - window.innerWidth); };
        tw = gsap.to(track, {
          x: function () { return -dist(); }, ease: 'none',
          scrollTrigger: { trigger: pin, start: 'top top', end: function () { return '+=' + dist(); }, pin: true, scrub: .6, anticipatePin: 1, invalidateOnRefresh: true }
        });
        cards.forEach(function (c, i) {
          ios.push(ST.create({ trigger: c, containerAnimation: tw, start: 'left 78%', onEnter: function () { play(i); }, onLeaveBack: function () { reset(i); } }));
        });
      } else {
        cards.forEach(function (c, i) {
          ios.push(ST.create({ trigger: c, start: 'top 75%', onEnter: function () { play(i); }, onLeaveBack: function () { reset(i); } }));
        });
      }
    };
    build();
    onResize(function () { build(); ST.refresh(); });
  })();

  /* =================================================================
     6. WHY US — their followers and your customers slide together
     ================================================================= */
  (function () {
    var venn = $('[data-venn]');
    if (!venn || !anim) return;
    var a = $('[data-va]', venn), b = $('[data-vb]', venn), x = $('[data-vx]', venn);
    gsap.set(x, { transformOrigin: '50% 50%' });
    ST.create({
      trigger: venn, start: 'top 85%', end: 'center 45%', scrub: .6,
      onUpdate: function (self) {
        var p = self.progress, k = 1 - smooth(0, .85, p);
        gsap.set(a, { x: -70 * k });
        gsap.set(b, { x: 70 * k });
        var lx = smooth(.8, 1, p);
        gsap.set(x, { opacity: lx, scale: .6 + .4 * lx });
      }
    });
    var items = $$('[data-wi]');
    gsap.set(items, { opacity: 0, x: -24 });
    ST.create({ trigger: items[0] || venn, start: 'top 85%', once: true, onEnter: function () { gsap.to(items, { opacity: 1, x: 0, duration: .7, ease: 'power3.out', stagger: .12 }); } });
  })();

  /* =================================================================
     7. OUR WORK — the numbers count up, the polaroids get pinned on
        the board, and picking a brand deals in its campaign + reels
        (the picking works with reduced motion too, just without motion)
     ================================================================= */
  (function () {
    var sec = $('[data-work]');
    if (!sec) return;
    var tabs = $$('[data-bt]', sec), cases = $$('[data-case]', sec), strip = $('[data-pols]', sec);

    /* numbers: count up once they come in */
    if (anim) {
      $$('[data-count]', sec).forEach(function (el) {
        var to = parseInt(el.getAttribute('data-count'), 10) || 0, o = { v: 0 };
        el.textContent = '0';
        ST.create({
          trigger: el, start: 'top 92%', once: true,
          onEnter: function () { gsap.to(o, { v: to, duration: 1.6, ease: 'power2.out', onUpdate: function () { el.textContent = Math.round(o.v); } }); }
        });
      });
      var stats = $$('.if-stat', sec);
      if (stats.length) gsap.from(stats, { opacity: 0, y: 30, duration: .8, ease: 'power3.out', stagger: .1, scrollTrigger: { trigger: stats[0], start: 'top 90%', once: true } });
      /* the polaroids drop onto the board one by one (CSS transitions, see .if-pols.pre) */
      if (strip) {
        strip.classList.add('pre');
        ST.create({ trigger: strip, start: 'top 88%', once: true, onEnter: function () { strip.classList.remove('pre'); } });
      }
    }

    if (!tabs.length || tabs.length !== cases.length) return;
    html.classList.add('if-tabs');
    var cur = -1, token = 0;

    var bring = function (c) {                       // a short screen: glide down/up so the picked campaign is in view
      var r = c.getBoundingClientRect(), vh = innerHeight;
      if (r.top > 70 && r.top < vh * .7) return;
      var y = r.top + scrollY - Math.min(110, vh * .16);
      if (HM.lenis) HM.lenis.scrollTo(y, { duration: anim ? 1 : 0, immediate: !anim });
      else scrollTo({ top: y, behavior: anim ? 'smooth' : 'auto' });
    };
    var centreTab = function (t) {                   // keep the picked polaroid in view in the sideways strip
      if (!strip || strip.scrollWidth <= strip.clientWidth + 2) return;
      strip.scrollTo({ left: Math.max(0, t.offsetLeft - (strip.clientWidth - t.offsetWidth) / 2), behavior: anim ? 'smooth' : 'auto' });
    };
    var dealIn = function (c) {
      var txt = $$('.if-case-txt > *', c), ph = $$('.if-phone', c);
      gsap.fromTo(txt, { opacity: 0, y: 18 }, { opacity: 1, y: 0, duration: .5, ease: 'power3.out', stagger: .05, clearProps: 'opacity,transform' });
      gsap.fromTo(ph, { opacity: 0, y: 90, rotation: function (i) { return i % 2 ? 7 : -7; } }, {
        opacity: 1, y: 0, rotation: 0, duration: .75, ease: 'back.out(1.4)', stagger: .08, delay: .05, clearProps: 'opacity,transform'
      });
    };
    var show = function (i, how) {
      i = (i + cases.length) % cases.length;
      if (i === cur) return;
      var my = ++token, nu = cases[i], old = $('.if-case.on', sec);
      cur = i;
      tabs.forEach(function (t, k) { t.setAttribute('aria-selected', k === i ? 'true' : 'false'); t.tabIndex = k === i ? 0 : -1; });
      if (how !== 'instant') centreTab(tabs[i]);
      var swap = function () {
        if (my !== token) return;
        cases.forEach(function (c) { c.classList.remove('on'); });
        nu.classList.add('on');
        var r = $('[data-phones]', nu);
        if (r) r.scrollLeft = 0;
        if (anim && how !== 'instant') { dealIn(nu); ST.refresh(); }
        if (how !== 'instant') bring(nu);
      };
      if (anim && old && how !== 'instant') {
        var outs = [$('.if-case-txt', old)].concat($$('.if-phone', old));
        gsap.killTweensOf(outs);
        gsap.to($$('.if-phone', old), { opacity: 0, y: 40, duration: .22, ease: 'power2.in', stagger: .03 });
        gsap.to(outs[0], { opacity: 0, duration: .24, onComplete: function () { gsap.set(outs, { clearProps: 'opacity,transform' }); swap(); } });
      } else swap();
    };

    tabs.forEach(function (t, k) {
      t.addEventListener('click', function () { show(k); });
      t.addEventListener('keydown', function (e) {
        var d = e.key === 'ArrowRight' ? 1 : e.key === 'ArrowLeft' ? -1 : 0;
        if (!d) return;
        e.preventDefault();
        show(cur + d);
        tabs[cur].focus();
      });
    });
    $$('[data-prev]', sec).forEach(function (b) { b.addEventListener('click', function () { show(cur - 1); }); });
    $$('[data-next]', sec).forEach(function (b) { b.addEventListener('click', function () { show(cur + 1); }); });
    show(0, 'instant');
  })();

  /* =================================================================
     8. HEADINGS AND THE REST — rise in once
     ================================================================= */
  (function () {
    if (!anim) return;
    $$('.if-prob-head, .if-why-copy > .if-kick, .if-why-copy > .if-h2, .if-work-head, .if-board, .if-cta-box, .if-rel .container > *').forEach(function (el) {
      gsap.from(el, { opacity: 0, y: 34, duration: .9, ease: 'power3.out', scrollTrigger: { trigger: el, start: 'top 88%', once: true } });
    });
    $$('.if-venn').forEach(function (el) {
      gsap.from(el, { opacity: 0, y: 40, rotation: 1.5, duration: 1, ease: 'power3.out', scrollTrigger: { trigger: el, start: 'top 90%', once: true } });
    });
    /* fonts change sizes: measure again once they are in */
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(function () { ST.refresh(); });
    window.addEventListener('load', function () { ST.refresh(); });
  })();
})();
