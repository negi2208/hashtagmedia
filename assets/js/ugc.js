/* =====================================================================
   Hashtag Media — ugc.js  (UGC Video Creation page only)
   0. clips play only while they are on screen
   1. page colour flows from section to section
   2. hero: headline wipes on, the ring light flickers on, the phone
      in it swipes through creator videos; script→captions steps
      light up; ring + phone follow the mouse
   3. problem: pinned phone feed — scrolling swipes through the posts
   4. services: cards stack, the one underneath dims; small demos play
   5. how it's made: pinned board — one video card travels across it
   6. why: the reasons slide in like notifications
   ===================================================================== */
(function () {
  'use strict';
  var body = document.body, html = document.documentElement;
  if (!body || !body.classList.contains('ugc')) return;
  html.classList.add('ug-js');
  var gsap = window.gsap, ST = window.ScrollTrigger, HM = window.HM || {};
  var hasG = !!(gsap && ST);
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var fine = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
  var clamp = function (v, a, b) { return v < a ? a : v > b ? b : v; };
  var smooth = function (t) { return t * t * (3 - 2 * t); };
  var pad2 = function (n) { return (n < 10 ? '0' : '') + n; };
  var ready = function (cb) { if (HM.ready) HM.ready(cb); else cb(); };
  var watch = function (el, cb, th) {               // in-view helper
    if (!el) return;
    if (!('IntersectionObserver' in window)) { cb(true); return; }
    new IntersectionObserver(function (en) { cb(en[0].isIntersecting); }, { threshold: th || 0 }).observe(el);
  };
  var HEART = '<svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>';

  /* =================================================================
     0. CLIPS — fade in once playing, pause when off screen
     ================================================================= */
  $$('video.ug-v').forEach(function (v) {
    v.addEventListener('playing', function () { v.classList.add('is-on'); });
    if (reduce) { v.removeAttribute('autoplay'); v.pause(); return; }
    watch(v, function (inV) {
      if (inV && !document.hidden) { var p = v.play(); if (p && p.catch) p.catch(function () {}); }
      else v.pause();
    }, .15);
  });

  /* =================================================================
     1. COLOUR FLOW — the section crossing 55% down the screen sets
        the page colour
     ================================================================= */
  var TONES = { paper: '#f2ece2', ink: '#0e0b14', night: '#17122b', violet: '#5233ee', lilac: '#e9e3fb' };
  (function () {
    var toned = $$('#main [data-tone]');
    if (!toned.length) return;
    html.classList.add('ug-flow');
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
  var hero = $('[data-hero]'), stage = hero ? $('[data-stage]', hero) : null, heroIn = true;
  if (hero) watch(hero, function (v) { heroIn = v; hero.classList.toggle('is-off', !v); });

  /* intro — plays once the Hashtag logo loader has lifted */
  if (hero && hasG && !reduce) {
    var copy = $$('.crumbs, .ug-chips, .ug-h1-k, .ug-lede, .ug-flowline, .ug-ctas, .ug-rate', hero);
    var lines = $$('.ug-h1-ugc > span, .ug-h1-a > span, .ug-h1-b > span', hero), scrib = $('.ug-scrib path', hero);
    var dash = $('.ug-h1-dash', hero), wall = stage ? $('.ug-hero-ph', stage) : null;
    gsap.set(copy, { opacity: 0, y: 22 });
    gsap.set(lines, { yPercent: 105, opacity: 0 });
    if (dash) gsap.set(dash, { scaleX: 0 });
    if (scrib) gsap.set(scrib, { strokeDashoffset: 1 });
    if (wall) gsap.set(wall, { y: 50, opacity: 0 });
    var heroTl = gsap.timeline({ paused: true });
    heroTl.to(copy, { opacity: 1, y: 0, duration: .6, ease: 'power3.out', stagger: .06, clearProps: 'transform' }, 0)
      .to(lines, { yPercent: 0, opacity: 1, duration: .75, ease: 'power4.out', stagger: .12 }, .1)
      .call(function () { hero.classList.add('is-lit'); }, null, .3)
      .call(function () { hero.classList.add('is-marked'); }, null, .85);
    if (dash) heroTl.to(dash, { scaleX: 1, duration: .55, ease: 'power3.inOut' }, .35);
    if (wall) heroTl.to(wall, { y: 0, opacity: 1, duration: 1, ease: 'power3.out', clearProps: 'transform' }, .45);
    if (scrib) heroTl.to(scrib, { strokeDashoffset: 0, duration: .6, ease: 'power2.inOut' }, .95);
    ready(function () { heroTl.play(); });
  } else if (hero) {
    hero.classList.add('is-lit', 'is-marked');
  }

  /* script → shoot → edit → captions: each step lights up in turn */
  var flow = hero ? $('[data-flowline]', hero) : null;
  if (flow && !reduce) {
    var fSteps = $$('li', flow), fi = 0;
    setInterval(function () {
      if (!heroIn || document.hidden) return;
      fi = (fi + 1) % (fSteps.length + 1);          // one beat with all done, then start over
      fSteps.forEach(function (li, i) {
        li.classList.toggle('on', i === fi);
        li.classList.toggle('done', i < fi);
      });
    }, 1100);
  }

  /* the phone swipes to the next creator video every few seconds */
  var reelBox = hero ? $('[data-reels]', hero) : null;
  if (reelBox) {
    var reels = $$('[data-reel]', reelBox), rBar = $('[data-reel-bar]', reelBox), ri = 0, HOLD = 4200;
    var runBar = function () {
      if (!rBar) return;
      rBar.style.transition = 'none'; rBar.style.width = '0';
      void rBar.offsetWidth;
      rBar.style.transition = 'width ' + HOLD + 'ms linear'; rBar.style.width = '100%';
    };
    if (!reduce && reels.length > 1) {
      setInterval(function () {
        if (!heroIn || document.hidden) return;
        var cur = reels[ri], k = (ri + 1) % reels.length, nx = reels[k];
        nx.style.transition = 'none'; nx.classList.remove('is-out');   // park it below, then slide it in
        void nx.offsetWidth; nx.style.transition = '';
        cur.classList.remove('is-on'); cur.classList.add('is-out');
        nx.classList.add('is-on');
        ri = k; runBar();
      }, HOLD);
      runBar();
    } else if (rBar) rBar.style.width = '100%';
  }

  /* ring light and phone follow the mouse */
  if (stage && fine && !reduce) {
    var pars = $$('[data-par]', stage).map(function (el) { return { el: el, k: +el.getAttribute('data-par') || 0 }; });
    var mx = 0, my = 0, ex = 0, ey = 0, running = false;
    var loop = function () {
      ex += (mx - ex) * .08; ey += (my - ey) * .08;
      pars.forEach(function (p) { p.el.style.translate = (ex * p.k).toFixed(1) + 'px ' + (ey * p.k * .6).toFixed(1) + 'px'; });
      if (Math.abs(mx - ex) > .002 || Math.abs(my - ey) > .002) requestAnimationFrame(loop); else running = false;
    };
    var kick = function () { if (!running) { running = true; requestAnimationFrame(loop); } };
    hero.addEventListener('pointermove', function (e) {
      var r = stage.getBoundingClientRect();
      mx = clamp((e.clientX - (r.left + r.width / 2)) / (r.width / 2), -1.3, 1.3);
      my = clamp((e.clientY - (r.top + r.height / 2)) / (r.height / 2), -1.3, 1.3);
      kick();
    });
    hero.addEventListener('pointerleave', function () { mx = 0; my = 0; kick(); });
  }

  /* =================================================================
     3. PROBLEM — pinned; scroll swipes the feed one post per problem,
        the last post is real UGC and the note lands
     ================================================================= */
  var prob = $('[data-prob]');
  if (prob && hasG && !reduce) {
    (function () {
      var pin = $('[data-prob-pin]', prob), items = $$('[data-pi]', prob), posts = $$('[data-post]', prob);
      var track = $('[data-feed-track]', prob), num = $('[data-feed-n]', prob), feed = $('[data-feed]', prob);
      var N = items.length, steps = N + 1, cur = -1, active = false;
      prob.classList.add('is-live');
      var setStep = function (k, local, force) {
        items.forEach(function (it, i) {
          it.classList.toggle('on', i === k);
          it.classList.toggle('done', i < k);
          var b = $('.bar b', it);
          if (b) b.style.setProperty('--p', i < k ? 1 : i === k ? local.toFixed(3) : 0);
        });
        if (k === cur && !force) return;
        cur = k;
        var post = Math.min(k, N);
        prob.classList.toggle('is-end', k >= N);
        track.style.transform = 'translateY(' + (-100 * post) + '%)';
        posts.forEach(function (p, i) { p.classList.toggle('on', active && i === post); });
        if (feed) feed.classList.toggle('is-light', !!posts[post] && posts[post].hasAttribute('data-light'));
        if (num) num.textContent = k >= N ? 'UGC' : pad2(k + 1);
      };
      ST.create({
        trigger: prob, pin: pin, start: 'top top',
        end: function () { return '+=' + Math.round(window.innerHeight * .8 * steps); },
        invalidateOnRefresh: true,
        onToggle: function (s) { active = s.isActive; setStep(Math.max(cur, 0), 0, true); },
        onUpdate: function (s) {
          var v = s.progress * steps, k = Math.min(Math.floor(v), N);
          setStep(k, clamp(v - k, 0, 1));
        }
      });
      setStep(0, 0, true);
      /* tap a problem to jump to it */
      items.forEach(function (it, i) {
        it.addEventListener('click', function () {
          var st = ST.getAll().filter(function (t) { return t.pin === pin; })[0];
          if (!st) return;
          var y = st.start + (st.end - st.start) * ((i + .3) / steps);
          if (HM.scrollTo) HM.scrollTo(y, { duration: .9 }); else window.scrollTo({ top: y, behavior: 'smooth' });
        });
      });
    })();
  }

  /* =================================================================
     4. SERVICES — the card underneath shrinks and dims as the next
        one slides over it; small demos run while a card is in view
     ================================================================= */
  var stack = $('[data-stack]');
  if (stack) {
    var cards = $$('[data-card]', stack);
    cards.forEach(function (c) { watch(c, function (v) { if (v) c.classList.add('is-in'); }, .3); });
    if (!reduce && cards.length > 1) {
      var stackIn = false, sq = false;
      var shade = function () {
        sq = false;
        var vh = window.innerHeight;
        for (var i = 0; i < cards.length - 1; i++) {
          var nx = cards[i + 1], top = parseFloat(getComputedStyle(nx).top) || 0;
          var t = clamp((vh - nx.getBoundingClientRect().top) / Math.max(vh - top, 1), 0, 1);
          cards[i].style.transform = t > 0 ? 'scale(' + (1 - .07 * t).toFixed(4) + ')' : '';
          cards[i].style.setProperty('--dim', (t * .42).toFixed(3));
        }
      };
      var queueShade = function () { if (stackIn && !sq) { sq = true; requestAnimationFrame(shade); } };
      watch(stack, function (v) { stackIn = v; queueShade(); });
      window.addEventListener('scroll', queueShade, { passive: true });
      window.addEventListener('resize', queueShade);
    }
    /* creative variations: the winning hook moves along */
    var ab = $('[data-ab]', stack);
    if (ab) {
      var abs = $$('.ug-mini', ab), w = 1, abIn = false;
      if (abs[w]) abs[w].classList.add('win');
      if (!reduce && abs.length > 1) {
        watch(ab, function (v) { abIn = v; }, .3);
        setInterval(function () {
          if (!abIn || document.hidden) return;
          abs[w].classList.remove('win'); w = (w + 1) % abs.length; abs[w].classList.add('win');
        }, 2100);
      }
    }
  }

  /* =================================================================
     5. HOW IT'S MADE — pinned; one video card travels from column to
        column and picks something up at each step
     ================================================================= */
  var how = $('[data-how]');
  if (how) {
    (function () {
      var pin = $('[data-how-pin]', how), board = $('[data-board]', how), cols = $$('[data-col]', how);
      var slots = cols.map(function (c) { return $('.slot', c); }), card = $('[data-vcard]', how), states = $$('[data-vs]', how);
      var stepEl = $('[data-vc-step]', how), desc = $('[data-how-desc]', how), fill = $('[data-board-fill]', how);
      var names = cols.map(function (c) { return $('b', c).textContent; }), descs = cols.map(function (c) { return $('small', c).textContent; });
      var N = cols.length, cur = -1, xs = [], y0 = 0, mobile = false, last = 0;
      var setState = function (k) {
        if (k === cur) return;
        cur = k;
        cols.forEach(function (c, i) { c.classList.toggle('on', i === k); c.classList.toggle('done', i < k); });
        states.forEach(function (s, i) { s.classList.toggle('on', i === k); });
        card.classList.toggle('s4', k === N - 1);
        if (stepEl) stepEl.textContent = names[k];
        if (desc) desc.textContent = descs[k];
      };
      if (!hasG || reduce) { setState(reduce ? N - 1 : 0); return; }
      how.classList.add('is-live');
      var measure = function () {
        mobile = window.matchMedia('(max-width: 860px)').matches;
        if (mobile) return;
        var br = board.getBoundingClientRect();
        xs = slots.map(function (s) { return s.getBoundingClientRect().left - br.left; });
        y0 = slots[0].getBoundingClientRect().top - br.top;
        card.style.setProperty('--vw', slots[0].offsetWidth + 'px');
      };
      var place = function (pos) {
        last = pos;
        var k = Math.min(Math.floor(pos), N - 2), t = pos - k;
        if (pos >= N - 1) { k = N - 2; t = 1; }
        var tr = smooth(clamp((t - .4) / .6, 0, 1));
        setState(tr < .5 ? k : k + 1);
        if (fill) fill.style.setProperty('--p', ((k + tr) / (N - 1)).toFixed(4));
        if (!mobile && xs.length) {
          var lift = Math.sin(tr * Math.PI);
          card.style.setProperty('--x', (xs[k] + (xs[k + 1] - xs[k]) * tr).toFixed(1) + 'px');
          card.style.setProperty('--y', (y0 - lift * 20).toFixed(1) + 'px');
          card.style.setProperty('--r', (lift * 3).toFixed(2) + 'deg');
        }
      };
      measure(); place(0);
      ST.create({
        trigger: how, pin: pin, start: 'top top',
        end: function () { return '+=' + Math.round(window.innerHeight * .75 * N); },
        invalidateOnRefresh: true,
        onRefresh: function () { measure(); place(last); },
        onUpdate: function (s) { place(Math.min(s.progress * (N - 1) * 1.1, N - 1)); }
      });
      window.addEventListener('resize', function () { measure(); place(last); });
    })();
  }

  /* =================================================================
     6. WHY — notifications slide in one after another
     ================================================================= */
  var notifs = $('[data-notifs]');
  if (notifs) watch(notifs, function (v) { if (v) notifs.classList.add('in'); }, .25);

  /* layout settles once pictures and fonts are in */
  if (ST) {
    window.addEventListener('load', function () { ST.refresh(); });
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(function () { ST.refresh(); });
  }
})();
