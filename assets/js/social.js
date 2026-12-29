/* =====================================================================
   Hashtag Media — social.js  (Social Media Marketing page only)
   1. page colour flows from section to section
   2. hero: headline rolls in; new posts keep landing on the profile;
      scrolling zooms the camera into the phone and opens the brief
   3. problem: the engagement line draws itself and goes flat
   4. services: five big cards stack up like a deck as you scroll
   5. made to be shared: a paper plane loops across trailing ribbons
   6. what we do: held in the middle, the three cards open out of a stack
   7. why: the four cards drop onto the wall
   Without GSAP, or with reduced motion, everything simply shows.
   ===================================================================== */
(function () {
  'use strict';
  var body = document.body, html = document.documentElement;
  if (!body || !body.classList.contains('smm')) return;
  html.classList.add('sm-js');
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
  /* position of el inside root, ignoring transforms */
  var off = function (el, root) {
    var x = 0, y = 0;
    while (el && el !== root) { x += el.offsetLeft; y += el.offsetTop; el = el.offsetParent; }
    return { x: x, y: y };
  };
  if (hasG) gsap.registerPlugin(ST);

  /* =================================================================
     1. COLOUR FLOW — the section crossing 55% down the screen sets
        the page colour
     ================================================================= */
  var TONES = { paper: '#f2ece2', night: '#17122b', violet: '#5233ee', lilac: '#e9e3fb', sun: '#ffc83d' };
  (function () {
    var toned = $$('#main [data-tone]');
    if (!toned.length) return;
    html.classList.add('sm-flow');
    var cur = '', queued = false;
    var pick = function () {
      queued = false;
      var line = window.innerHeight * .55, p = toned[0];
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
  var hero = $('[data-hero]'), heroIn = true, zoomP = 0;
  var scene = hero ? $('[data-scene]', hero) : null;
  var zoomEl = hero ? $('[data-zoom]', hero) : null;
  var brief = hero ? $('[data-brief]', hero) : null;
  if (hero) watch(hero, function (v) { heroIn = v; hero.classList.toggle('is-off', !v); });

  /* intro — plays once the Hashtag logo loader has lifted */
  if (hero && hasG && !reduce) {
    var lines = $$('.sm-h1-l > span', hero), scrib = $('.sm-scrib path', hero);
    var bits = $$('.crumbs, .sm-chips, .sm-h1-k, .sm-plats, .sm-ctas, .sm-cue', hero);
    var phone = $('[data-ph]', hero), bubs = $$('.sm-bub', hero);
    gsap.set(lines, { yPercent: 110 });
    gsap.set(bits, { opacity: 0, y: 20 });
    if (scrib) gsap.set(scrib, { strokeDashoffset: 1 });
    gsap.set(phone, { y: 80, opacity: 0 });
    gsap.set(bubs, { opacity: 0 });
    var intro = gsap.timeline({ paused: true });
    intro.to(bits, { opacity: 1, y: 0, duration: .6, ease: 'power3.out', stagger: .06, clearProps: 'transform' }, 0)
      .to(lines, { yPercent: 0, duration: .8, ease: 'power4.out', stagger: .11 }, .08)
      .to(phone, { y: 0, opacity: 1, duration: 1, ease: 'power3.out' }, .3)
      .to(bubs, { opacity: 1, duration: .4, stagger: .18 }, .9);
    if (scrib) intro.to(scrib, { strokeDashoffset: 0, duration: .6, ease: 'power2.inOut' }, .85);
    ready(function () { intro.play(); });
  }

  /* new posts keep landing on the profile grid */
  (function () {
    var grid = hero ? $('[data-grid]', hero) : null;
    if (!grid || reduce) return;
    var postsEl = $('[data-posts]', hero), folEl = $('[data-fol]', hero), toast = $('[data-toast]', hero);
    var base = grid.querySelector('img').getAttribute('src').replace(/w\d+\.webp.*$/, '');
    var pool = ['w01', 'w10', 'w07', 'w11', 'w05', 'w04', 'w02', 'w12', 'w08', 'w03', 'w06', 'w14', 'w09', 'w13'];
    var pi = 0, posts = 9, fol = 2480, tT = 0;
    setInterval(function () {
      if (!heroIn || document.hidden || zoomP > .02) return;
      var lis = $$('li', grid), last = lis[lis.length - 1];
      var before = lis.map(function (li) { return [li.offsetLeft, li.offsetTop]; });
      last.querySelector('img').setAttribute('src', base + pool[pi++ % pool.length] + '.webp');
      grid.insertBefore(last, grid.firstChild);
      last.classList.remove('is-new'); void last.offsetWidth; last.classList.add('is-new');
      if (hasG) {
        lis.forEach(function (li, i) {
          if (li === last) return;
          gsap.fromTo(li, { x: before[i][0] - li.offsetLeft, y: before[i][1] - li.offsetTop }, { x: 0, y: 0, duration: .6, ease: 'power3.out' });
        });
        gsap.fromTo(last, { scale: .3, opacity: 0 }, { scale: 1, opacity: 1, duration: .6, ease: 'back.out(1.7)' });
      }
      posts += 1; fol += 4 + Math.floor(Math.random() * 9);
      if (postsEl) postsEl.textContent = posts;
      if (folEl) folEl.textContent = fol.toLocaleString('en-US');
      if (toast) { toast.classList.add('is-on'); clearTimeout(tT); tT = setTimeout(function () { toast.classList.remove('is-on'); }, 1700); }
    }, 3400);
  })();

  /* scrolling: the camera zooms into the phone screen, then the brief
     (what's "inside" the phone) takes over the screen */
  if (hero && scene && zoomEl && brief && hasG && !reduce) {
    html.classList.add('sm-zoom');
    var ph = $('[data-ph]', hero), dim = $('[data-dim]', hero), hcopy = $('[data-hcopy]', hero);
    var hBubs = $$('.sm-bub', hero), cue = $('.sm-cue', hero), bItems = $$('[data-bi]', brief);
    var geo = { x: 0, y: 0, k: 1 };
    var measure = function () {
      var vw = html.clientWidth, vh = window.innerHeight;
      var o = off(zoomEl, scene), w = zoomEl.offsetWidth, h = zoomEl.offsetHeight;
      var sh = scene.offsetHeight, top0 = sh > vh + 2 ? vh - sh : 0;   // scene top while pinned
      geo.k = Math.max(vw / Math.max(40, w - 18), vh / Math.max(80, h - 18)) * 1.16;
      geo.x = vw / 2 - (o.x + w / 2);
      geo.y = vh / 2 - (top0 + o.y + h / 2);
      return geo;
    };
    var zoomTl = gsap.timeline({
      defaults: { ease: 'none' },
      scrollTrigger: {
        trigger: scene,
        start: function () { return scene.offsetHeight > window.innerHeight + 2 ? 'bottom bottom' : 'top top'; },
        end: function () { return '+=' + Math.round(window.innerHeight * (html.clientWidth < 861 ? 1.35 : 1.7)); },
        pin: true, scrub: .6, anticipatePin: 1, invalidateOnRefresh: true,
        onUpdate: function (self) {
          zoomP = self.progress;
          brief.classList.toggle('is-in', self.progress > .74);
        }
      }
    });
    zoomTl.fromTo(hcopy, { x: 0, opacity: 1 }, { x: -70, opacity: 0, duration: .26, immediateRender: false }, 0)
      .fromTo(hBubs, { opacity: 1 }, { opacity: 0, duration: .12, stagger: .03, immediateRender: false }, 0)
      .fromTo(cue, { opacity: 1 }, { opacity: 0, duration: .08, immediateRender: false }, 0)
      .to(ph, { rotation: 0, duration: .36, ease: 'power1.inOut' }, .04)
      .to(zoomEl, {
        x: function () { return measure().x; },
        y: function () { return measure().y; },
        scale: function () { return measure().k; },
        duration: .68, ease: 'power2.in'
      }, .06)
      .to(dim, { opacity: 1, duration: .2 }, .5)
      .set(brief, { visibility: 'visible' }, .7)
      .to(brief, { opacity: 1, duration: .06 }, .7)
      .set(zoomEl, { visibility: 'hidden' }, .8)
      .fromTo(bItems, { y: 46, opacity: 0 }, { y: 0, opacity: 1, duration: .12, stagger: .025, ease: 'power2.out' }, .74)
      .to({}, { duration: .1 });

    /* "Open the brief" link lands where the brief is fully open */
    var prevFix = HM.anchorFix;
    HM.anchorFix = function (t) {
      if (t === brief && zoomTl.scrollTrigger) return zoomTl.scrollTrigger.end;
      return prevFix ? prevFix(t) : t;
    };
  } else if (brief) {
    brief.classList.add('is-in');
  }

  /* =================================================================
     3. PROBLEM — the engagement line draws, then flatlines
     ================================================================= */
  var chart = $('[data-chart]');
  if (chart && hasG && !reduce) {
    var cLine = $('.sm-chart-line', chart), cFill = $('.sm-chart-fill', chart), cDot = $('.sm-chart-dot', chart), cFlat = $('.sm-chart-flat', chart);
    gsap.timeline({ scrollTrigger: { trigger: chart, start: 'top 82%', end: 'bottom 50%', scrub: .6 } })
      .fromTo(cLine, { strokeDashoffset: 1 }, { strokeDashoffset: 0, duration: 1, ease: 'none' }, 0)
      .fromTo(cFill, { opacity: 0 }, { opacity: 1, duration: .6 }, .3)
      .fromTo(cDot, { scale: 0, transformOrigin: '50% 50%' }, { scale: 1, duration: .1 }, .95)
      .fromTo(cFlat, { opacity: 0, y: 10 }, { opacity: 1, y: 0, duration: .15 }, .9);
  }
  if (hasG && !reduce) {
    $$('[data-pr]').forEach(function (li) {
      gsap.from(li, { y: 34, opacity: 0, duration: .75, ease: 'power3.out', scrollTrigger: { trigger: li, start: 'top 88%', once: true } });
    });
  }

  /* =================================================================
     4. SERVICES — five big cards. The sticking itself is CSS
        (position: sticky); this adds the deck look: while a card slides
        up, the cards under it shrink a little and darken, its photo
        settles from a slight zoom and its little card plays. A card that
        is taller than the space below its sticking line sticks a little
        higher instead, so its bottom edge is on screen before the next
        card covers it.
     ================================================================= */
  var svc = $('[data-svc]');
  var stack = svc && $('[data-stack]', svc);
  if (stack) {
    var scs = $$('[data-sc]', stack);
    var scIn = scs.map(function (c) { return $('.sm-sc-in', c); });
    var scImg = scs.map(function (c) { return $('.sm-sc-pic > img', c); });
    var fx = hasG && !reduce, nat = [], tops = [], stTop = 0;
    if (fx) {
      html.classList.add('sm-svjs');
      gsap.from($$('.sm-svc-head > *', svc), { y: 40, opacity: 0, duration: .8, ease: 'power3.out', stagger: .1, scrollTrigger: { trigger: svc, start: 'top 75%', once: true } });
    }
    /* where each card sits before it sticks, and where it sticks */
    var stkMeasure = function () {
      var vh = window.innerHeight, y = 0;
      stTop = stack.getBoundingClientRect().top + window.scrollY;
      scs.forEach(function (c, k) {
        c.style.top = '';
        var cs = getComputedStyle(c), h = c.offsetHeight;
        nat[k] = y;
        tops[k] = parseFloat(cs.top) || 0;
        /* too tall for the space below its line: stick higher */
        if (h > vh - tops[k] - 12) {
          tops[k] = Math.round(vh - h - 12);
          c.style.top = tops[k] + 'px';
        }
        y += h + (parseFloat(cs.marginBottom) || 0);
      });
    };
    var stkRender = function () {
      var sy = window.scrollY, vh = window.innerHeight, r = [];
      /* r = 0 while a card is below the screen, 1 once it has stuck */
      scs.forEach(function (c, k) {
        r[k] = clamp((sy + vh - stTop - nat[k]) / Math.max(1, vh - tops[k]), 0, 1);
        if (scImg[k]) scImg[k].style.setProperty('--zm', (1.16 - .16 * r[k]).toFixed(4));
        if (r[k] > .5) c.classList.add('is-on');
        else if (r[k] < .2) c.classList.remove('is-on');
      });
      scs.forEach(function (c, k) {
        var over = 0;
        for (var m = k + 1; m < scs.length; m++) over += r[m];
        scIn[k].style.transform = over ? 'scale(' + (1 - .04 * over).toFixed(4) + ')' : '';
        scIn[k].style.setProperty('--dim', Math.min(.2, .07 * over).toFixed(3));
      });
    };
    if (hasG) {
      ST.create({
        trigger: stack, start: 'top bottom', end: 'bottom top',
        onRefresh: function () { stkMeasure(); if (fx) stkRender(); },
        onUpdate: fx ? stkRender : null
      });
    } else {
      stkMeasure();
      window.addEventListener('resize', stkMeasure);
    }
  }

  /* =================================================================
     5. MADE TO BE SHARED — the plane follows a looping path; ribbons
        in our colours draw behind it
     ================================================================= */
  var sun = $('[data-sun]');
  if (sun) watch(sun, function (v) { sun.classList.toggle('is-in', v && !reduce); });
  if (sun && hasG && !reduce) {
    html.classList.add('sm-fly');
    var trail = $('[data-trail]', sun), trs = $$('.sm-tr', trail), plane = $('[data-plane]', sun);
    var card = $('[data-post-card]', sun), sendIc = $('[data-send]', sun);
    var copyEl = $('.sm-sun-copy', sun), tLen = 1, cardX = 0, lastP = -1, narrowSun = false;
    var N = function (W, H) { return function (x, y) { return (x * W).toFixed(1) + ' ' + (y * H).toFixed(1); }; };
    var buildTrail = function () {
      var W = sun.clientWidth, H = sun.clientHeight;
      if (!W || !H) return;
      trail.setAttribute('viewBox', '0 0 ' + W + ' ' + H);
      var n = N(W, H), d;
      narrowSun = W < 861;
      if (narrowSun) {
        /* phones: the plane crosses the gap between text and post, loops
           up on the right, then dives down past the post */
        var P = function (x, y) { return x.toFixed(1) + ' ' + y.toFixed(1); };
        var cTop = off(card, sun).y, cH = card.offsetHeight;
        var g = (off(copyEl, sun).y + copyEl.offsetHeight + cTop) / 2;
        d = 'M' + P(-60, g + 6) +
            ' C' + P(W * .3, g + 26) + ' ' + P(W * .6, g + 18) + ' ' + P(W * .84, g - 4) +
            ' C' + P(W * 1.02, g - 22) + ' ' + P(W, g - 118) + ' ' + P(W * .82, g - 112) +
            ' C' + P(W * .66, g - 106) + ' ' + P(W * .64, g - 30) + ' ' + P(W * .8, g - 14) +
            ' C' + P(W * .98, g + 4) + ' ' + P(W * 1.04, cTop + cH * .45) + ' ' + P(W + 90, cTop + cH * .8);
      } else {
        d = 'M' + n(-.06, .93) + ' C' + n(.12, .99) + ' ' + n(.36, .97) + ' ' + n(.5, .8) +
            ' C' + n(.6, .68) + ' ' + n(.6, .46) + ' ' + n(.53, .46) +
            ' C' + n(.46, .46) + ' ' + n(.45, .66) + ' ' + n(.56, .68) +
            ' C' + n(.7, .7) + ' ' + n(.8, .4) + ' ' + n(1.1, .06);
      }
      trs.forEach(function (p) { p.setAttribute('d', d); });
      tLen = trs[0].getTotalLength();
      trs.forEach(function (p) { p.style.strokeDasharray = tLen + ' ' + (tLen + 10); });
      var co = off(card, sun);
      cardX = co.x + card.offsetWidth * .5;
      lastP = -1;
    };
    var render = function (p) {
      if (p === lastP) return;
      lastP = p;
      var at = tLen * p;
      trs.forEach(function (t) { t.style.strokeDashoffset = (tLen - at).toFixed(1); });
      var a = trs[0].getPointAtLength(at), b = trs[0].getPointAtLength(Math.min(tLen, at + 3));
      if (at + 3 > tLen) { b = a; a = trs[0].getPointAtLength(Math.max(0, at - 3)); }
      var ang = Math.atan2(b.y - a.y, b.x - a.x) * 180 / Math.PI;
      var pt = trs[0].getPointAtLength(at);
      gsap.set(plane, { x: pt.x, y: pt.y, xPercent: -50, yPercent: -50, rotation: ang });
      if (narrowSun) {
        if (sendIc) sendIc.classList.toggle('is-hit', p > .5 && p < .78);
        card.classList.toggle('is-sent', p > .55);
      } else {
        if (sendIc) sendIc.classList.toggle('is-hit', pt.x > cardX - 60 && pt.x < cardX + 160 && p < .97);
        card.classList.toggle('is-sent', pt.x > cardX);
      }
    };
    buildTrail();
    render(0);
    ST.addEventListener('refreshInit', buildTrail);
    /* wide screens: the section holds still while the plane flies;
       phones: the flight simply follows the scroll */
    var flyOpts = function (pinIt) {
      return {
        trigger: pinIt ? sun : card,
        start: pinIt ? 'top top' : 'top 92%',
        end: pinIt ? function () { return '+=' + Math.round(window.innerHeight * 1.2); } : 'bottom 35%',
        pin: pinIt, anticipatePin: pinIt ? 1 : 0, invalidateOnRefresh: true,
        onUpdate: function (self) { render(self.progress); },
        onRefresh: function (self) { render(self.progress); }
      };
    };
    if (gsap.matchMedia) {
      var mmSun = gsap.matchMedia();
      mmSun.add('(min-width: 861px)', function () { ST.create(flyOpts(sun.offsetHeight <= window.innerHeight * 1.12)); });
      mmSun.add('(max-width: 860px)', function () { ST.create(flyOpts(false)); });
    } else {
      ST.create(flyOpts(false));
    }
    gsap.from($$('.sm-retro span', sun), { yPercent: 40, opacity: 0, rotation: -4, duration: .9, ease: 'back.out(1.6)', stagger: .14, scrollTrigger: { trigger: sun, start: 'top 70%', once: true } });
  }

  /* =================================================================
     6. WHAT WE DO — desktop: when the cards reach the middle of the
        screen the section holds still and the three cards open out of
        one stack, left and right; then each little screen plays.
        Scrolling back closes them again. Phones/tablets: each card
        rises in on its own.
     ================================================================= */
  var doSec = $('[data-do]');
  if (doSec) {
    var jobs = $$('[data-job]', doSec), crew = $('[data-crew]', doSec);
    if (hasG && !reduce && crew && jobs.length) {
      html.classList.add('sm-crewjs');
      gsap.from($$('.sm-do-head > *', doSec), { y: 40, opacity: 0, duration: .8, ease: 'power3.out', stagger: .1, scrollTrigger: { trigger: doSec, start: 'top 75%', once: true } });
      var hdrH = function () { var h = parseFloat(getComputedStyle(html).getPropertyValue('--header-h')); return h > 0 ? h : 88; };
      var dealDesk = function () {
        var step = function () { return jobs.length > 1 ? jobs[1].offsetLeft - jobs[0].offsetLeft : 0; };
        var mid = (jobs.length - 1) / 2, timers = [], open = false;
        var sync = function (p) {
          if (p > .8 && !open) {
            open = true;
            jobs.forEach(function (j, i) { timers.push(setTimeout(function () { j.classList.add('is-on'); }, i * 220)); });
          } else if (p < .35 && open) {
            open = false;
            timers.forEach(clearTimeout); timers = [];
            jobs.forEach(function (j) { j.classList.remove('is-on'); });
          }
        };
        var tl = gsap.timeline({
          defaults: { ease: 'none' },
          scrollTrigger: {
            trigger: crew, pin: doSec, anticipatePin: 1, scrub: .6, invalidateOnRefresh: true,
            /* hold when the cards sit in the middle of the screen (below the
               site header when there is room for it) */
            start: function () {
              var vh = window.innerHeight, h = hdrH(), ch = crew.offsetHeight;
              if (ch <= vh - h - 30) return 'center ' + Math.round((vh + h) / 2) + 'px';
              return ch <= vh - 30 ? 'center center' : 'top 16px';
            },
            end: function () { return '+=' + Math.round(window.innerHeight * .9); },
            onUpdate: function (self) { sync(self.progress); },
            onRefresh: function (self) { sync(self.progress); }
          }
        });
        jobs.forEach(function (j, i) {
          var c = i - mid;
          tl.fromTo(j, { x: function () { return -c * step(); }, y: Math.abs(c) * 26, rotation: c * 8, scale: .94 },
            { x: 0, y: 0, rotation: 0, scale: 1, duration: .8, ease: 'power2.inOut' }, .05);
        });
        tl.to({}, { duration: .15 });
        return function () {
          timers.forEach(clearTimeout);
          jobs.forEach(function (j) { j.classList.add('is-on'); });
        };
      };
      var riseMob = function () {
        jobs.forEach(function (j, i) {
          gsap.from(j, {
            y: 70, opacity: 0, rotation: i % 2 ? 3 : -3, duration: .9, ease: 'power3.out', clearProps: 'transform,opacity',
            scrollTrigger: { trigger: j, start: 'top 86%', once: true, onEnter: function () { setTimeout(function () { j.classList.add('is-on'); }, 450); } }
          });
        });
      };
      if (gsap.matchMedia) {
        var mmDo = gsap.matchMedia();
        mmDo.add('(min-width:1000px)', dealDesk);
        mmDo.add('(max-width:999px)', riseMob);
      } else riseMob();
    } else {
      jobs.forEach(function (j) { j.classList.add('is-on'); });
    }
  }

  /* =================================================================
     7. WHY — the cards drop onto the wall
     ================================================================= */
  var wcs = $$('[data-wc]');
  if (wcs.length && hasG && !reduce) {
    gsap.from(wcs, {
      y: 70, opacity: 0, rotation: function (i) { return i % 2 ? 9 : -9; },
      duration: .85, ease: 'back.out(1.4)', stagger: .12, clearProps: 'transform,opacity',
      scrollTrigger: { trigger: wcs[0].parentNode, start: 'top 80%', once: true }
    });
  }

  /* fonts and images change sizes — measure again once they're in */
  if (hasG) {
    window.addEventListener('load', function () { ST.refresh(); });
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(function () { ST.refresh(); });
  }
})();