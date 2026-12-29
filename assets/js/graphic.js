/* =====================================================================
   Hashtag Media — graphic.js  (Graphic Design & Branding page only)
   1. page colour flows from section to section
   2. hero: headline rolls in (+ the drawn designer when there is no 3D)
   3. hero + our work, pinned: our 3D designer (graphic-3d.js, three.js)
      turns, the phone comes up into his hand, three steps, the camera
      flies into the screen, the curved wall of work turns. Without
      WebGL: the 2D phone zooms into the wall (screens 480px+ tall)
   4. our work without the zoom: folder buttons jump to the work
   5. larger view of a project (lightbox)
   6. problem: the four pieces snap into one brand, one at a time
   7. services: the swatches fan out of one swatch book
   8. tools: the desk computer opens each tool (plays until someone clicks)
   9. why us: layers switch on and build the poster
  10. section headings rise in
   Every module sits in its own function, so names never clash.
   Without GSAP, or with reduced motion, everything simply shows.
   ===================================================================== */
(function () {
  'use strict';
  var body = document.body, html = document.documentElement;
  if (!body || !body.classList.contains('gdp')) return;
  html.classList.add('gd-js');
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
  var clamp01 = function (v) { return v < 0 ? 0 : v > 1 ? 1 : v; };
  var smooth = function (a, b, v) { v = clamp01((v - a) / (b - a)); return v * v * (3 - 2 * v); };
  var goTo = function (y) {                          // smooth scroll (Lenis when the site has it)
    if (HM.lenis && HM.lenis.scrollTo) HM.lenis.scrollTo(y, { duration: 1.2 });
    else window.scrollTo({ top: y, behavior: reduce ? 'auto' : 'smooth' });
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
    html.classList.add('gd-tones');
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
     2. HERO — the headline rolls in (both versions of the page)
     ================================================================= */
  (function () {
    var hero = $('[data-hero]');
    if (!hero || !hasG || reduce) return;
    var lns = $$('.gd-h1-b .ln > span', hero), bits = $$('[data-hin]', hero);
    gsap.set(lns, { yPercent: 110 });
    gsap.set(bits, { opacity: 0, y: 22 });
    var intro = gsap.timeline({ paused: true });
    intro.to(bits, { opacity: 1, y: 0, duration: .6, ease: 'power3.out', stagger: .07, clearProps: 'transform,opacity' }, 0)
      .to(lns, { yPercent: 0, duration: .85, ease: 'power4.out', stagger: .12 }, .1);
    ready(function () { intro.play(); });
  })();

  /* the 2D designer: the tool icons go round his head on one tilted
     ring (front ones in front of him, back ones behind); the mouse
     nudges the ring. Used when there is no WebGL for the 3D one. */
  var heroOrbit = function () {
    var hero = $('[data-hero]');
    if (!hero) return;
    var orbit = $('[data-orbit]', hero), obs = orbit ? $$('.gd-ob', orbit) : [], oring = orbit ? $('.gd-oring', orbit) : null;
    if (!orbit || !obs.length) return;
    var g = {}, mx = 0, my = 0, tx = 0, ty = 0, t = 0, last = 0, on = true, raf = 0;
    var size = function () {
      var r = orbit.getBoundingClientRect();
      g.W = r.width; g.H = r.height;
      g.R = g.W < 720 ? Math.min(g.W * .36, 150) : g.H > g.W * 1.1 ? Math.min(g.W * .27, 260) : Math.min(g.W * .19, g.H * .3, 290);
      orbit.style.setProperty('--bw', (g.R * 1.95).toFixed(1) + 'px');   // his head sits inside the ring
      orbit.style.setProperty('--cw', (g.R * .32).toFixed(1) + 'px');   // icon size
      orbit.style.setProperty('--rr', (g.R * 1.08).toFixed(1) + 'px');  // ring radius
    };
    var place = function () {
      var N = obs.length, sp = 1;
      if (!reduce) {                               // the ring opens up as the hero scrolls away
        var hr = hero.getBoundingClientRect();
        var out = clamp01(-hr.top / Math.max(1, hr.height));
        sp = 1 + out * .5;
        orbit.style.opacity = out > 0 ? (1 - smooth(.1, .8, out)).toFixed(3) : '';
      }
      var rx = g.R * 1.08 * sp, cy = -g.R * .05 + ty * 14, cx = tx * 22;
      obs.forEach(function (el, n) {
        var th = n / N * Math.PI * 2 + t * .13;
        var zf = Math.sin(th);                     // 1 = in front of his chin, -1 = behind his head
        var x = cx + rx * Math.cos(th), y = cy + zf * rx * .46;
        var d = (zf + 1) / 2;
        var ry = -Math.cos(th) * 24 + tx * 8;
        el.style.transform = 'translate(' + x.toFixed(1) + 'px,' + y.toFixed(1) + 'px) scale(' + (.8 + d * .4).toFixed(3) + ') perspective(500px) rotateY(' + ry.toFixed(1) + 'deg)';
        el.style.opacity = (.62 + d * .38).toFixed(3);
        el.style.zIndex = String(zf > 0 ? 60 + Math.round(d * 20) : Math.round(d * 40));
      });
      if (oring) oring.style.transform = 'translate(-50%,-50%) translate(' + cx.toFixed(1) + 'px,' + cy.toFixed(1) + 'px) scale(' + sp.toFixed(3) + ') rotate(-4deg)';
    };
    var tick = function (now) {
      raf = 0;
      if (!on) return;
      var dt = last ? Math.min(64, now - last) : 16;
      last = now;
      t += dt / 1000;
      tx += (mx - tx) * .06; ty += (my - ty) * .06;
      place();
      raf = requestAnimationFrame(tick);
    };
    size();
    place();
    window.addEventListener('resize', function () { size(); place(); });
    if (!reduce) {
      hero.addEventListener('pointermove', function (e) {
        if (e.pointerType !== 'mouse') return;
        mx = e.clientX / window.innerWidth * 2 - 1;
        my = e.clientY / window.innerHeight * 2 - 1;
      });
      watch(hero, function (v) { on = v; if (v && !raf) { last = 0; raf = requestAnimationFrame(tick); } });
      document.addEventListener('visibilitychange', function () {
        on = !document.hidden;
        if (on && !raf) { last = 0; raf = requestAnimationFrame(tick); }
      });
      raf = requestAnimationFrame(tick);
    }
  };

  /* =================================================================
     3. OUR WORK — the story is pinned to one screen and played by
        scroll. With WebGL: the stage (hero + phone + wall) and our 3D
        designer. Without: the 2D phone zooms into the wall.
     ================================================================= */
  var GAL = { active: false, jump: null };

  /* the curved wall of work, shared by both versions */
  var makeWall = function (gal) {
    var drum = $('[data-drum]', gal), dwrap = $('[data-dwrap]', gal);
    if (!drum || !dwrap) return null;
    var cards = $$('[data-card]', drum), N = cards.length, floor = $('[data-floor]', gal);
    var cNum = $('[data-cnum]', gal), cName = $('[data-cname]', gal), fbtns = $$('[data-jump]', gal);
    var names = cards.map(function (c) { var b = $('.gd-card-cap b', c); return b ? b.textContent : ''; });
    var w = { N: N }, lastFront = -1, live = null, shown = null;
    w.measure = function (W, H) {                  // card size from the screen, cards edge to edge round a drum
      var cw = W < 720 ? Math.min(W * .8, 420) : H > W ? Math.min(W * .62, 600) : Math.min(W * .46, 680, H * .95);
      var ch = cw / 1.6;
      if (ch > H * .6) { ch = H * .6; cw = ch * 1.6; }
      w.step = 360 / N;
      w.Rd = (cw * 1.07) / (2 * Math.tan(Math.PI / N));
      gal.style.setProperty('--cw', cw.toFixed(1) + 'px');
      gal.style.setProperty('--ch', ch.toFixed(1) + 'px');
      dwrap.style.setProperty('--gp', Math.round(Math.max(w.Rd * 1.15, W < 720 ? 700 : 1200)) + 'px');
      cards.forEach(function (c, i) { c.style.transform = 'rotateY(' + (i * w.step).toFixed(3) + 'deg) translateZ(' + w.Rd.toFixed(1) + 'px)'; });
    };
    w.set = function (gi, pc) {                    // gi: how far the wall has faded in · pc: how far it has turned
      var isShown = gi > 0;
      if (isShown !== shown) { shown = isShown; gal.style.visibility = isShown ? 'visible' : ''; }
      gal.style.opacity = gi ? gi.toFixed(3) : '';
      var isLive = gi >= .999;
      if (isLive !== live) { live = isLive; gal.classList.toggle('is-live', isLive); GAL.active = isLive; }
      var idx = pc * (N - 1);
      var rot = -idx * w.step + (1 - gi) * 26;
      drum.style.transform = 'translateZ(' + (-w.Rd - (1 - gi) * w.Rd * .7).toFixed(1) + 'px) rotateY(' + rot.toFixed(3) + 'deg)';
      if (floor) floor.style.backgroundPosition = (-idx * 110).toFixed(1) + 'px 0';
      cards.forEach(function (c, i) {
        var off = Math.abs(i - idx);
        if (off > N / 2) off = N - off;
        c.style.opacity = off > 3.2 ? '0' : (1 - Math.min(.55, off * .2)).toFixed(3);
      });
      var front = Math.round(idx);
      if (front !== lastFront) {
        lastFront = front;
        if (cNum) cNum.textContent = (front + 1 < 10 ? '0' : '') + (front + 1);
        if (cName) cName.textContent = names[front] || '';
        var fold = cards[front] ? cards[front].getAttribute('data-fold') : '';
        fbtns.forEach(function (b) { b.classList.toggle('on', cards[+b.getAttribute('data-jump')].getAttribute('data-fold') === fold); });
      }
    };
    w.reset = function () {
      gal.classList.remove('is-live'); GAL.active = false; live = shown = null; lastFront = -1;
      [gal, drum, floor].concat(cards).forEach(function (el) {
        if (!el) return;
        el.style.transform = ''; el.style.opacity = ''; el.style.visibility = ''; el.style.backgroundPosition = '';
      });
      gal.style.removeProperty('--cw'); gal.style.removeProperty('--ch');
    };
    return w;
  };

  /* --- 2D: one pinned screen (.gd-pwrap) holds the phone and the wall.
     Three steps on the phone → the phone straightens and the screen grows
     to fill the view → the wall turns, one project per step of scroll. */
  var zoom2D = function () {
    var wrap = $('[data-pwrap]'), ph = $('[data-ph]'), gal = $('[data-gal]');
    if (!wrap || !ph || !gal || !hasG || reduce || !gsap.matchMedia) return;
    var phone = $('[data-phone]', ph), scr = $('[data-pscr]', ph), wall = makeWall(gal);
    if (!phone || !scr || !wall) return;
    var steps = $$('.gd-step', ph), navs = $$('.gd-step-nav i', ph);
    var copy = $('[data-pfade]', ph), pv3t = $('.gd-pv3 p', ph), hand = $('[data-hand]', ph);
    var N = wall.N;
    var TILT = { x: 7, y: -17, z: 7 };

    gsap.matchMedia().add('(min-height:480px)', function () {
      html.classList.add('gd-zon');
      var g = {}, need = true, proxy = { p: 0 }, lastStep = -1;

      var measure = function () {
        var keep = phone.style.transform;
        phone.style.transform = 'none';
        var wr = wrap.getBoundingClientRect(), pr = phone.getBoundingClientRect(), sr = scr.getBoundingClientRect();
        phone.style.transform = keep;
        g.W = wrap.clientWidth; g.H = wrap.clientHeight;
        g.px = pr.left + pr.width / 2 - wr.left; g.py = pr.top + pr.height / 2 - wr.top;
        g.K = Math.max(g.W / sr.width, g.H / sr.height) * 1.06;   // how much the screen has to grow
        wall.measure(g.W, g.H);
        g.A = g.H * 1.5;                             // scroll used by the three steps
        g.B = g.H * .95;                             // ...by the zoom into the screen
        g.C = Math.max(1, N - 1) * g.H * (g.W < 720 ? .36 : .3);  // ...by turning the wall
        need = false;
      };

      var setStep = function (s) {
        if (s === lastStep) return;
        lastStep = s;
        ph.setAttribute('data-step', String(s));
        steps.forEach(function (el, i) { el.classList.toggle('on', i === s); });
        navs.forEach(function (el, i) { el.classList.toggle('on', i === s); });
      };

      var render = function () {
        if (need) measure();
        var dist = proxy.p * (g.A + g.B + g.C);
        var pa = clamp01(dist / g.A), pb = clamp01((dist - g.A) / g.B), pc = clamp01((dist - g.A - g.B) / g.C);

        /* 1 · steps */
        setStep(pa < .34 ? 0 : pa < .68 ? 1 : 2);

        /* 2 · the phone straightens on step 3, then grows into the view */
        var st = smooth(.68, 1, pa);                 // straighten + drift to the middle
        var z = pb * pb * (3 - 2 * pb);
        var s = Math.pow(g.K, z);
        var mv = st * .45 + smooth(0, .55, pb) * .55;
        var dx = (g.W / 2 - g.px) * mv, dy = (g.H / 2 - g.py) * mv;
        var k = 1 - st;
        if (pb >= 1) {
          phone.style.visibility = 'hidden';
        } else {
          phone.style.visibility = '';
          phone.style.transform = 'translate(' + dx.toFixed(1) + 'px,' + dy.toFixed(1) + 'px) scale(' + s.toFixed(4) + ') rotateY(' + (TILT.y * k).toFixed(2) + 'deg) rotateX(' + (TILT.x * k).toFixed(2) + 'deg) rotate(' + (TILT.z * k).toFixed(2) + 'deg)';
        }
        var hf = smooth(.7, .93, pa);                // step 3: the hand lets go and drops away
        if (hand) {
          hand.style.opacity = hf ? (1 - hf).toFixed(3) : '';
          hand.style.transform = hf ? 'translate(' + (hf * 10).toFixed(2) + '%,' + (hf * 26).toFixed(2) + '%)' : '';
        }
        var cf = smooth(0, .3, pb);
        if (pv3t) pv3t.style.opacity = pb ? (1 - smooth(.04, .3, pb)).toFixed(3) : '';
        if (copy) {
          copy.style.opacity = cf ? (1 - cf).toFixed(3) : '';
          copy.style.transform = cf ? 'translate(' + (-50 * cf).toFixed(1) + 'px,0)' : '';
        }
        /* 3 · the wall fades in where the screen was, then turns */
        wall.set(smooth(.55, .95, pb), pc);
      };

      var tw = gsap.to(proxy, {
        p: 1, ease: 'none', onUpdate: render,
        scrollTrigger: {
          trigger: wrap, start: 'top top', pin: true, scrub: .5, anticipatePin: 1, invalidateOnRefresh: true,
          end: function () { measure(); return '+=' + Math.round(g.A + g.B + g.C); },
          onRefresh: function () { need = true; render(); }
        }
      });
      if (document.fonts && document.fonts.ready) document.fonts.ready.then(function () { ST.refresh(); });
      render();

      /* folder buttons: turn the wall to the first project of that folder */
      GAL.jump = function (i) {
        var sTr = tw.scrollTrigger;
        if (!sTr) return;
        goTo(sTr.start + g.A + g.B + (N > 1 ? i / (N - 1) : 0) * g.C + 2);
      };
      /* a link to #work lands at the start of the steps */
      var prevFix = HM.anchorFix;
      HM.anchorFix = function (t) {
        if ((t === ph || t === gal) && tw.scrollTrigger) return tw.scrollTrigger.start + (t === gal ? g.A + g.B : 0);
        return prevFix ? prevFix(t) : t;
      };

      return function () {                           // screen got too short: back to plain sections
        html.classList.remove('gd-zon');
        HM.anchorFix = prevFix; GAL.jump = null;
        ph.setAttribute('data-step', '0');
        steps.forEach(function (el, i) { el.classList.toggle('on', i === 0); });
        wall.reset();
        [phone, copy].forEach(function (el) {
          if (!el) return;
          el.style.transform = ''; el.style.opacity = ''; el.style.visibility = ''; el.style.translate = '';
        });
      };
    });
  };

  /* --- 3D: the whole stage is pinned. Scroll: the camera goes round to
     our designer's back and he raises his phone in both hands (we look
     over his shoulder) → three steps on the phone → the camera flies
     into the screen → the wall turns. */
  var stage3D = function (THREE, stage) {
    var canvas = $('[data-3d]', stage), hero = $('[data-hero]', stage), ph = $('[data-ph]', stage), gal = $('[data-gal]', stage);
    var data = JSON.parse($('[data-gd3d-data]', stage).textContent);
    var wall = makeWall(gal);
    if (!canvas || !hero || !ph || !wall) throw new Error('gd3d: markup missing');
    var scene = window.GD3D(THREE, {
      canvas: canvas, images: data.images, folders: data.folders, brand: data.brand, tools: data.tools,
      fonts: { disp: 'Anton, Impact, sans-serif', head: 'Geist, system-ui, sans-serif', mono: '"Geist Mono", ui-monospace, monospace', serif: '"Instrument Serif", Georgia, serif' }
    });
    html.classList.add('gd-zon');                    // same stacked layout as the 2D zoom (steps, wall)
    var steps = $$('.gd-step', ph), navs = $$('.gd-step-nav i', ph), copy = $('[data-pfade]', ph);
    var heroBits = [$('.gd-hero-in', hero), $('.gd-note', hero)].filter(Boolean);
    var prog = $$('.gd-prog li', stage);
    var N = wall.N;
    var g = {}, need = true, proxy = { p: 0 }, lastStep = -1, lastProg = -1;
    var st = { turn: 0, step: 0, zoom: 0, rise: 1, mx: 0, my: 0, t: 0 }, mx = 0, my = 0, gi = 0, pt = 0, pz = 0;

    var measure = function () {
      g.W = stage.clientWidth; g.H = stage.clientHeight;
      scene.resize(g.W, g.H, window.devicePixelRatio || 1);
      wall.measure(g.W, g.H);
      g.R = g.W < 720 ? g.H * .55 : 0;               // phones: the words scroll away first, he rises
      g.T = g.H * 1.6;                               // scroll used by the turn
      g.S = g.H * 1.5;                               // ...by the three steps
      g.Z = g.H * 1.0;                               // ...by the flight into the screen
      g.C = Math.max(1, N - 1) * g.H * (g.W < 720 ? .36 : .3);  // ...by turning the wall
      need = false;
    };
    var setStep = function (s) {
      if (s === lastStep) return;
      lastStep = s;
      ph.setAttribute('data-step', String(s));
      steps.forEach(function (el, i) { el.classList.toggle('on', i === s); });
      navs.forEach(function (el, i) { el.classList.toggle('on', i === s); });
    };
    var fadeEl = function (el, o, y) {
      el.style.opacity = o.toFixed(3);
      el.style.transform = o < 1 && y ? 'translateY(' + (y * (1 - o)).toFixed(1) + 'px)' : '';
      el.style.visibility = o <= 0 ? 'hidden' : 'visible';
    };

    var apply = function () {                         // scroll → where we are in the story
      if (need) measure();
      var dist = proxy.p * (g.R + g.T + g.S + g.Z + g.C), pr = g.R ? clamp01(dist / g.R) : 1;
      dist -= g.R;
      pt = clamp01(dist / g.T);
      var ps = clamp01((dist - g.T) / g.S);
      pz = clamp01((dist - g.T - g.S) / g.Z);
      var pc = clamp01((dist - g.T - g.S - g.Z) / g.C);
      var si = pt < 1 ? 0 : ps < .34 ? 0 : ps < .68 ? 1 : 2;
      st.turn = pt; st.step = si; st.zoom = pz; st.rise = pr;

      if (g.R) {                                     // phones: the words scroll up and away
        var hy = -pr * g.R, hf = 1 - smooth(.6, 1, pr);
        heroBits.forEach(function (el) {
          el.style.opacity = hf.toFixed(3);
          el.style.transform = 'translateY(' + hy.toFixed(1) + 'px)';
          el.style.visibility = hf <= 0 ? 'hidden' : 'visible';
        });
      } else {
        var ho = 1 - smooth(0, .2, pt);              // the hero words step aside
        heroBits.forEach(function (el) { fadeEl(el, ho, -40); });
      }

      setStep(si);
      var po = smooth(.8, 1, pt) * (1 - smooth(0, .3, pz));   // the step copy comes in, leaves at the zoom
      fadeEl(ph, po, 0);
      if (copy) copy.style.transform = po < 1 ? 'translateY(' + (30 * (1 - smooth(.8, 1, pt)) - 30 * smooth(0, .3, pz)).toFixed(1) + 'px)' : '';

      gi = smooth(.55, .95, pz);                     // the wall fades in where the screen was, then turns
      wall.set(gi, pc);

      var pg = pz >= .5 ? 4 : pt < .5 ? 0 : 1 + si;
      if (pg !== lastProg) { lastProg = pg; prog.forEach(function (el, i) { el.classList.toggle('on', i === pg); }); }
    };

    var tw = gsap.to(proxy, {
      p: 1, ease: 'none', onUpdate: apply,
      scrollTrigger: {
        trigger: stage, start: 'top top', pin: true, scrub: .5, anticipatePin: 1, invalidateOnRefresh: true,
        end: function () { measure(); return '+=' + Math.round(g.R + g.T + g.S + g.Z + g.C); },
        onRefresh: function () { need = true; apply(); }
      }
    });
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(function () { ST.refresh(); });
    window.addEventListener('resize', function () { need = true; });
    apply();

    /* draw every frame while the stage is on screen (he blinks, the work floats) */
    var on = true, raf = 0, shown = false;
    stage.addEventListener('pointermove', function (e) {
      if (e.pointerType !== 'mouse') return;
      mx = e.clientX / window.innerWidth * 2 - 1;
      my = e.clientY / window.innerHeight * 2 - 1;
    });
    var loop = function (now) {
      raf = 0;
      if (!on) return;
      st.t = now / 1000;
      st.mx += (mx - st.mx) * .05; st.my += (my - st.my) * .05;
      if (need) measure();
      if (gi < 1) scene.frame(st);                   // once the wall covers it, no need to draw
      raf = requestAnimationFrame(loop);
    };
    var start = function () { if (on && !raf) raf = requestAnimationFrame(loop); };
    watch(stage, function (v) { on = v && !document.hidden; start(); });
    document.addEventListener('visibilitychange', function () { on = !document.hidden; start(); });
    var reveal = function () { if (shown) return; shown = true; canvas.classList.add('on'); };
    Promise.race([scene.ready, new Promise(function (r) { setTimeout(r, 2500); })]).then(function () { requestAnimationFrame(function () { requestAnimationFrame(reveal); }); });
    start();

    /* folder buttons turn the wall; a link to #work lands at the first step */
    GAL.jump = function (i) {
      var sTr = tw.scrollTrigger;
      if (!sTr) return;
      goTo(sTr.start + g.R + g.T + g.S + g.Z + (N > 1 ? i / (N - 1) : 0) * g.C + 2);
    };
    var prevFix = HM.anchorFix;
    HM.anchorFix = function (t) {
      if ((t === ph || t === gal) && tw.scrollTrigger) return tw.scrollTrigger.start + g.R + g.T + (t === gal ? g.S + g.Z : 0);
      return prevFix ? prevFix(t) : t;
    };
  };

  /* --- which version: 3D when the browser has WebGL (checked before the
     page painted, see graphic-page.php), the screen is tall enough and
     motion is welcome; three.js loads only then. Anything goes wrong →
     the 2D version. */
  (function () {
    var stage = $('[data-stage]');
    var go2D = function () {
      html.classList.remove('gd-3d', 'gd-3dwait', 'gd-zon');
      heroOrbit();
      zoom2D();
      if (ST) ST.refresh();
    };
    if (!stage || !html.classList.contains('gd-3dwait') || !hasG || reduce || !window.Promise) { go2D(); return; }
    html.classList.add('gd-3d');
    var done = false;
    var fail = function (e) {
      if (done) return;
      done = true;
      if (e && window.console) console.warn('Graphic design page: 3D view off —', e.message || e);
      go2D();
    };
    var timer = setTimeout(function () { fail(new Error('three.js took too long')); }, 15000);
    var load = function (src) {
      return new Promise(function (res, rej) {
        var sc = document.createElement('script');
        sc.src = src; sc.async = true; sc.onload = res; sc.onerror = function () { rej(new Error('could not load ' + src)); };
        document.head.appendChild(sc);
      });
    };
    (window.THREE ? Promise.resolve() : load(stage.getAttribute('data-three')))
      .then(function () { return window.GD3D ? null : load(stage.getAttribute('data-gd3d')); })
      .then(function () {
        if (done) return;
        clearTimeout(timer);
        stage3D(window.THREE, stage);
        done = true;
      })
      .catch(fail);
  })();

  /* =================================================================
     4. FOLDER BUTTONS — with the zoom they turn the wall; without it
        they scroll to the first project of the folder and flash it
     ================================================================= */
  (function () {
    var gal = $('[data-gal]');
    if (!gal) return;
    $$('[data-jump]', gal).forEach(function (b) {
      b.addEventListener('click', function () {
        var i = +b.getAttribute('data-jump');
        if (GAL.jump) { GAL.jump(i); return; }
        var card = $('[data-card="' + i + '"]', gal);
        if (!card) return;
        var fold = card.getAttribute('data-fold');
        var y = card.getBoundingClientRect().top + window.pageYOffset - window.innerHeight * .25;
        goTo(y);
        $$('[data-card]', gal).forEach(function (c) {
          c.classList.toggle('flash', c.getAttribute('data-fold') === fold);
        });
        setTimeout(function () { $$('.gd-card.flash', gal).forEach(function (c) { c.classList.remove('flash'); }); }, 2200);
      });
    });
  })();

  /* =================================================================
     5. LIGHTBOX — a larger view of a project, with previous / next
     ================================================================= */
  (function () {
    var lb = $('[data-lb]'), gal = $('[data-gal]');
    if (!lb || !gal || typeof lb.showModal !== 'function') return;
    var img = $('[data-lbimg]', lb), tl = $('[data-lbtitle]', lb), fd = $('[data-lbfold]', lb), wt = $('[data-lbwhat]', lb);
    var cards = $$('[data-card]', gal), cur = 0;
    var show = function (i) {
      cur = (i + cards.length) % cards.length;
      var c = cards[cur], im = $('img', c);
      img.src = im.currentSrc || im.src;
      img.alt = im.alt;
      tl.textContent = $('.gd-card-cap b', c).textContent;
      fd.textContent = $('.gd-card-cap small', c).textContent;
      var lab = $('.gd-card-in', c).getAttribute('aria-label') || '';
      wt.textContent = lab.split(' — ')[1] ? lab.split(' — ')[1].replace(', open larger', '') + ' · sample design' : '';
    };
    $$('[data-open]', gal).forEach(function (b) {
      b.addEventListener('click', function () {
        if (html.classList.contains('gd-zon') && !GAL.active) return;
        show(+b.getAttribute('data-open'));
        lb.showModal();
      });
    });
    $('[data-lbx]', lb).addEventListener('click', function () { lb.close(); });
    $('[data-lbp]', lb).addEventListener('click', function () { show(cur - 1); });
    $('[data-lbn]', lb).addEventListener('click', function () { show(cur + 1); });
    lb.addEventListener('click', function (e) { if (e.target === lb) lb.close(); });
    lb.addEventListener('keydown', function (e) {
      if (e.key === 'ArrowRight') show(cur + 1);
      else if (e.key === 'ArrowLeft') show(cur - 1);
    });
    /* stop the page (Lenis) scrolling behind the dialog */
    lb.addEventListener('close', function () { if (HM.lenis && HM.lenis.start) HM.lenis.start(); });
    var origShow = lb.showModal.bind(lb);
    lb.showModal = function () { if (HM.lenis && HM.lenis.stop) HM.lenis.stop(); origShow(); };
  })();

  /* =================================================================
     6. PROBLEM — the four pieces start mixed and snap into one brand,
        one problem at a time; the switch flips the whole board
     ================================================================= */
  (function () {
    var board = $('[data-board]');
    if (!board) return;
    var pcs = $$('[data-pc]', board), rows = $$('[data-pl]'), sw = $('[data-switch]', board);
    var timer = null, played = false;
    var setAll = function (fixed) {
      clearTimeout(timer);
      pcs.forEach(function (p) { p.classList.toggle('ok', fixed); });
      rows.forEach(function (r) { r.classList.toggle('is-fixed', fixed); });
      board.classList.toggle('is-fixed', fixed);
      if (sw) sw.setAttribute('aria-pressed', fixed ? 'true' : 'false');
    };
    if (sw) sw.addEventListener('click', function () { played = true; setAll(sw.getAttribute('aria-pressed') !== 'true'); });
    if (reduce) { setAll(true); return; }
    setAll(false);
    var run = function (i) {
      if (i >= pcs.length) { setAll(true); return; }
      pcs[i].classList.add('ok');
      if (rows[i]) rows[i].classList.add('is-fixed');
      timer = setTimeout(function () { run(i + 1); }, 1000);
    };
    watch(board, function (v) {
      if (v && !played) { played = true; timer = setTimeout(function () { run(0); }, 700); }
    }, .45);
  })();

  /* =================================================================
     7. SERVICES — on wide screens the swatches fan out of one swatch
        book into the grid as you scroll; on phones they rise in
     ================================================================= */
  (function () {
    var grid = $('[data-sws]');
    if (!grid || reduce) return;
    var sws = $$('[data-sw]', grid);
    if (!sws.length) return;
    html.classList.add('gd-swjs');
    var rise = function () {
      grid.classList.add('rise');
      if (!('IntersectionObserver' in window)) { sws.forEach(function (c) { c.classList.add('is-in'); }); return; }
      var io = new IntersectionObserver(function (en) {
        var arrive = en.filter(function (e) { return e.isIntersecting; }).map(function (e) { return e.target; });
        arrive.forEach(function (c, i) {
          c.style.setProperty('--d', (i * .1).toFixed(2));
          c.classList.add('is-in');
          io.unobserve(c);
        });
      }, { rootMargin: '0px 0px -10% 0px' });
      sws.forEach(function (c) { io.observe(c); });
    };
    if (!hasG || !gsap.matchMedia) { rise(); return; }
    var mm = gsap.matchMedia();
    mm.add('(min-width:900px)', function () {
      var mid = (sws.length - 1) / 2;
      var dx = function (i) { var c = sws[i]; return grid.clientWidth / 2 - (c.offsetLeft + c.offsetWidth / 2); };
      var dy = function (i) { var c = sws[i]; return grid.clientHeight / 2 - (c.offsetTop + c.offsetHeight / 2) + 30; };
      gsap.from(sws, {
        x: function (i) { return dx(i); },
        y: function (i) { return dy(i); },
        rotation: function (i) { return (i - mid) * 8; },
        ease: 'none',
        scrollTrigger: { trigger: grid, start: 'top 92%', end: 'top 22%', scrub: .6, invalidateOnRefresh: true }
      });
    });
    mm.add('(max-width:899.98px)', function () {
      rise();
      return function () { grid.classList.remove('rise'); sws.forEach(function (c) { c.classList.remove('is-in'); }); };
    });
  })();

  /* =================================================================
     8. TOOLS — the desk computer opens one tool at a time; it plays on
        its own until someone picks a tool
     ================================================================= */
  (function () {
    var sec = $('[data-tools]');
    if (!sec) return;
    var btns = $$('[data-tool]', sec);
    if (!btns.length) return;
    var keys = btns.map(function (b) { return b.getAttribute('data-tool'); });
    var wins = {}, icons = {};
    keys.forEach(function (k) { wins[k] = $('[data-win="' + k + '"]', sec); icons[k] = $('[data-osi="' + k + '"]', sec); });
    var cursor = $('[data-cur]', sec), scrEl = $('.gd-mac-scr', sec), clock = $('[data-clock]', sec);
    var bars = btns.map(function (b) { return $('.gd-tbar i', b); });
    var DUR = 5, cur = 0, auto = !reduce, inView = false, paused = false, tween = null, timer = null;

    var aim = function (k) {                         // the cursor goes to the tool's icon; the window opens from it
      var ic = icons[k], w = wins[k];
      if (!ic || !scrEl) return;
      var sr = scrEl.getBoundingClientRect(), r = ic.getBoundingClientRect();
      if (!sr.width) return;
      var x = (r.left + r.width / 2 - sr.left) / sr.width * 100, y = (r.top + r.height * .4 - sr.top) / sr.height * 100;
      if (cursor) { cursor.style.setProperty('--cx', x.toFixed(1) + '%'); cursor.style.setProperty('--cy', y.toFixed(1) + '%'); }
      if (w) {
        var wr = w.offsetParent ? w.getBoundingClientRect() : null;
        if (wr && wr.width) w.style.setProperty('--wx', ((r.left + r.width / 2 - wr.left) / wr.width * 100).toFixed(1) + '%'), w.style.setProperty('--wy', ((r.top - wr.top) / wr.height * 100).toFixed(1) + '%');
      }
    };
    var arm = function () {
      if (tween) { tween.kill(); tween = null; }
      clearTimeout(timer);
      bars.forEach(function (b) { if (b) b.style.transform = 'scaleX(0)'; });
      sec.classList.toggle('is-auto', auto);
      if (!auto || !inView || paused) return;
      var go = function () { show((cur + 1) % btns.length, false); };
      if (hasG && bars[cur]) tween = gsap.fromTo(bars[cur], { scaleX: 0 }, { scaleX: 1, duration: DUR, ease: 'none', onComplete: go });
      else timer = setTimeout(go, DUR * 1000);
    };
    var show = function (i, focus) {
      cur = i;
      var k = keys[i];
      btns.forEach(function (b, j) {
        var sel = j === i;
        b.classList.toggle('on', sel);
        b.setAttribute('aria-selected', sel ? 'true' : 'false');
        b.tabIndex = sel ? 0 : -1;
      });
      keys.forEach(function (kk) {
        if (icons[kk]) icons[kk].classList.toggle('on', kk === k);
        if (wins[kk]) wins[kk].classList.remove('on');
      });
      aim(k);
      setTimeout(function () { if (cur === i && wins[k]) wins[k].classList.add('on'); }, reduce ? 0 : 380);
      if (focus) btns[i].focus();
      arm();
    };
    var stop = function () { auto = false; };
    btns.forEach(function (b, i) { b.addEventListener('click', function () { stop(); show(i, false); }); });
    var list = $('.gd-tlist', sec);
    if (list) list.addEventListener('keydown', function (e) {
      var i = btns.indexOf(e.target.closest ? e.target.closest('[data-tool]') : e.target);
      if (i < 0) return;
      var n = btns.length, to = -1;
      if (e.key === 'ArrowDown' || e.key === 'ArrowRight') to = (i + 1) % n;
      else if (e.key === 'ArrowUp' || e.key === 'ArrowLeft') to = (i - 1 + n) % n;
      else if (e.key === 'Home') to = 0;
      else if (e.key === 'End') to = n - 1;
      if (to < 0) return;
      e.preventDefault(); stop(); show(to, true);
    });
    var desk = $('.gd-desk', sec) || sec;
    desk.addEventListener('mouseenter', function () { paused = true; arm(); });
    desk.addEventListener('mouseleave', function () { paused = false; arm(); });
    desk.addEventListener('focusin', function () { paused = true; arm(); });
    desk.addEventListener('focusout', function () { paused = false; arm(); });
    window.addEventListener('resize', function () { aim(keys[cur]); });
    watch(sec, function (v) { inView = v; if (v) aim(keys[cur]); arm(); }, .25);
    if (clock) {                                     // the clock in the menu bar shows the real time
      var tickClock = function () { var d = new Date(); clock.textContent = d.getHours() + ':' + ('0' + d.getMinutes()).slice(-2); };
      tickClock(); setInterval(tickClock, 30000);
    }
    show(0, false);
  })();

  /* =================================================================
     9. WHY US — each reason is a layer: it switches on as its row
        scrolls into view; the eye buttons switch layers on and off
     ================================================================= */
  (function () {
    var art = $('[data-art]'), rows = $$('[data-ly]');
    if (!art || !rows.length) return;
    var setLayer = function (row, on) {
      var part = row.getAttribute('data-ly'), ly = $('.ly-' + part, art), eye = $('.gd-eye', row);
      row.classList.toggle('on', on);
      if (ly) ly.classList.toggle('off', !on);
      if (eye) eye.setAttribute('aria-pressed', on ? 'true' : 'false');
    };
    rows.forEach(function (r) {
      var eye = $('.gd-eye', r);
      if (eye) eye.addEventListener('click', function () { r._touched = true; setLayer(r, !r.classList.contains('on')); });
    });
    if (reduce || !('IntersectionObserver' in window)) return;
    rows.forEach(function (r) { setLayer(r, false); });
    var io = new IntersectionObserver(function (en) {
      en.forEach(function (e) {
        if (!e.isIntersecting) return;
        var r = e.target;
        io.unobserve(r);
        if (!r._touched) setTimeout(function () { if (!r._touched) setLayer(r, true); }, 150);
      });
    }, { rootMargin: '0px 0px -28% 0px' });
    rows.forEach(function (r) { io.observe(r); });
  })();

  /* =================================================================
    10. HEADINGS — rise in once
        Headings wait until they are 66% down the screen: by then the
        page colour has flipped (at 60%), so light text never shows up
        on a light page or dark text on a dark one.
     ================================================================= */
  if (hasG && !reduce) {
    $$('.gd-prob-side, .gd-svc-head, .gd-tools-head, .gd-why-side, .gd-cta-box, .gd-faq .fqa-head, .gd-rel > .container').forEach(function (h) {
      var kids = $$(':scope > :not(.gd-cta-bg):not(.svc-grid):not(.gd-layers):not(.gd-plist)', h);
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
    rise('[data-board]', 'top 80%');
    rise('.gd-plist li', 'top 78%', '.gd-plist');
    rise('.gd-desk', 'top 82%');
    rise('.gd-art-wrap, .gd-layers', 'top 80%', '.gd-why-grid');
    rise('.gd-faq .fqa-help, .gd-faq .fqa-item', 'top 66%', '.gd-faq .fqa-grid');
    window.addEventListener('load', function () { ST.refresh(); });
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(function () { ST.refresh(); });
  }
})();
