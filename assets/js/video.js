/* =====================================================================
   Hashtag Media — video.js  (Video Shoots & Editing page only)
   0. full-screen player (showreel)
   1. page colour flows from section to section
   2. hero: the clapper claps and the headline wipes on (after the
      site's usual Hashtag logo loader)
   3. hero: camera + drone follow the mouse, timecode runs
   3b. CAMERA → SHOOTS — a real-looking 3D DSLR (three.js) turns as you
      scroll, the iris opens and you fly into the lens, landing on the
      shoots showcase inside it
   4. problem: pinned edit timeline (scroll moves the playhead)
   5. services film strip slides, frames develop from negative
   6. notebook opens, shoot types switch
   7. shoots showcase (inside the lens) with side drums (scroll / click)
   8. phone plays our edits, likes + hearts float up
   ===================================================================== */
(function () {
  'use strict';
  var body = document.body, html = document.documentElement;
  if (!body || !body.classList.contains('vdo')) return;
  var gsap = window.gsap, ST = window.ScrollTrigger, HM = window.HM || {};
  var hasG = !!(gsap && ST);
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var fine = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
  var clamp = function (v, a, b) { return v < a ? a : v > b ? b : v; };
  var seg = function (p, a, b) { return clamp((p - a) / (b - a), 0, 1); };
  var pad2 = function (n) { return (n < 10 ? '0' : '') + n; };
  var TAU = Math.PI * 2, NS = 'http://www.w3.org/2000/svg';
  var tcFmt = function (sec) {
    var f = Math.floor(sec * 25) % 25, s = Math.floor(sec) % 60, m = Math.floor(sec / 60) % 60, h = Math.floor(sec / 3600);
    return pad2(h) + ':' + pad2(m) + ':' + pad2(s) + ':' + pad2(f);
  };
  var ready = function (cb) { if (HM.ready) HM.ready(cb); else cb(); };
  var watch = function (el, cb, th) {               // in-view helper
    if (!el) return;
    if (!('IntersectionObserver' in window)) { cb(true); return; }
    new IntersectionObserver(function (en) { cb(en[0].isIntersecting); }, { threshold: th || 0 }).observe(el);
  };
  var svgEl = function (tag, attrs, parent) {
    var n = document.createElementNS(NS, tag);
    for (var k in attrs) n.setAttribute(k, attrs[k]);
    if (parent) parent.appendChild(n);
    return n;
  };

  /* Camera iris: N straight blades round a polygon hole of radius rho.
     Blade k is the wedge between the extensions of edges k-1 and k, so the
     blades tile everything outside the hole (the classic aperture shape). */
  function makeIris(W, H, N, attrs) {
    var g = svgEl('g', {}), paths = [], cx = W / 2, cy = H / 2, L = (W + H) * 2;
    for (var k = 0; k < N; k++) paths.push(svgEl('path', attrs(k), g));
    var r = function (v) { return Math.round(v * 10) / 10; };
    return {
      g: g, cx: cx, cy: cy,
      open: Math.hypot(cx, cy) / Math.cos(Math.PI / N) + 4,
      set: function (rho, twist) {
        var v = [], d = [], k;
        for (k = 0; k < N; k++) {
          var f = twist + k * TAU / N, b = f + Math.PI / N + Math.PI / 2;
          v.push([cx + rho * Math.cos(f), cy + rho * Math.sin(f)]);
          d.push([Math.cos(b), Math.sin(b)]);
        }
        for (k = 0; k < N; k++) {
          var a = v[k], c = v[(k + 1) % N], e = d[k], p = d[(k + N - 1) % N];
          paths[k].setAttribute('d', 'M' + r(a[0]) + ' ' + r(a[1]) + 'L' + r(c[0]) + ' ' + r(c[1]) +
            'L' + r(c[0] + e[0] * L) + ' ' + r(c[1] + e[1] * L) + 'L' + r(a[0] + p[0] * L) + ' ' + r(a[1] + p[1] * L) + 'Z');
        }
      }
    };
  }

  /* =================================================================
     0. FULL-SCREEN PLAYER — LB.open({ video, poster, img, alt, caption })
     ================================================================= */
  var LB = (function () {
    var lb = $('[data-lb]'), media = $('[data-lb-media]'), cap = $('[data-lb-cap]'), x = $('[data-lb-close]');
    var open = false, last = null, subs = [];
    var tell = function () { subs.forEach(function (f) { f(open); }); };
    var close = function () {
      if (!open) return;
      var m = $('video', media); if (m) m.pause();
      media.textContent = ''; lb.hidden = true; open = false;
      if (HM.lock) HM.lock(false);
      if (last && last.focus) last.focus({ preventScroll: true });
      tell();
    };
    if (lb) {
      lb.addEventListener('click', function (e) { if (e.target === lb || e.target.closest('[data-lb-close]')) close(); });
      document.addEventListener('keydown', function (e) {
        if (!open) return;
        if (e.key === 'Escape') { e.preventDefault(); close(); }
        else if (e.key === 'Tab') {
          var f = [x].concat($$('video', media)), i = f.indexOf(document.activeElement);
          e.preventDefault(); f[(i + (e.shiftKey ? -1 : 1) + f.length) % f.length].focus();
        }
      });
    }
    return {
      isOpen: function () { return open; },
      on: function (f) { subs.push(f); },
      open: function (o) {
        if (!lb) return;
        var m;
        media.textContent = '';
        if (o.video) {
          m = document.createElement('video');
          m.src = o.video; if (o.poster) m.poster = o.poster;
          m.controls = true; m.loop = true; m.playsInline = true; m.setAttribute('playsinline', '');
        } else {
          m = document.createElement('img'); m.src = o.img || ''; m.alt = o.alt || '';
        }
        media.appendChild(m);
        cap.textContent = o.caption || '';
        last = document.activeElement;
        lb.hidden = false; open = true;
        if (HM.lock) HM.lock(true);
        tell();
        if (x) x.focus();
        if (m.play) { var pr = m.play(); if (pr && pr.catch) pr.catch(function () {}); }
        if (gsap && !reduce) gsap.fromTo($('.vd-lb-box', lb), { opacity: 0, scale: .94 }, { opacity: 1, scale: 1, duration: .35, ease: 'power3.out' });
      }
    };
  })();

  /* =================================================================
     1. COLOUR FLOW — the section crossing 55% down the screen sets
        the page colour
     ================================================================= */
  var TONES = { paper: '#f2ece2', ink: '#0e0b14', night: '#17122b', violet: '#5233ee', lilac: '#e9e3fb' };
  (function () {
    var toned = $$('#main [data-tone]');
    if (!toned.length) return;
    html.classList.add('vd-flow');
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
     2 + 3. HERO — plays once the Hashtag logo loader has lifted
     ================================================================= */
  var hero = $('[data-hero]'), set = $('[data-set]');
  var heroTl = null;
  if (hero && hasG && !reduce) {
    var blks = $$('.vd-blk', hero), blkTxt = $$('.vd-blk > span', hero);
    var copy = $$('.crumbs, .vd-rec, .vd-h1-k, .vd-lede, .vd-ctas, .vd-rate', hero);
    var stickers = $$('.vd-sticker', hero), clap = $('.sc-clap', hero), stick = $('.sc-stick', hero);
    gsap.set(blks, { '--k': 0 });
    gsap.set(blkTxt, { opacity: 0, y: 26 });
    gsap.set(copy, { opacity: 0, y: 22 });
    gsap.set(stickers, { scale: 0 });
    if (stick) gsap.set(stick, { rotation: -24, svgOrigin: '524 299' });
    heroTl = gsap.timeline({ paused: true });
    heroTl.to(copy, { opacity: 1, y: 0, duration: .6, ease: 'power3.out', stagger: .06, clearProps: 'transform' }, 0)
      .to(blks, { '--k': 1, duration: .55, ease: 'power3.inOut', stagger: .13 }, .1)
      .to(blkTxt, { opacity: 1, y: 0, duration: .5, ease: 'power3.out', stagger: .13 }, .32);
    if (stick && clap) {
      heroTl.to(stick, { rotation: 0, svgOrigin: '524 299', duration: .16, ease: 'power4.in' }, .55)
        .fromTo(set, { x: 0 }, { x: 4, duration: .05, yoyo: true, repeat: 3, ease: 'none', clearProps: 'transform' }, .71)
        .to(clap, { y: 140, rotation: 12, svgOrigin: '605 353', opacity: 0, duration: .7, ease: 'power2.in' }, 1.25)
        .set(clap, { display: 'none' });
    }
    heroTl.to(stickers, { scale: 1, duration: .55, ease: 'back.out(2.4)', stagger: .14 }, .75);
  }

  if (heroTl) ready(function () { heroTl.play(); });

  /* camera + drone follow the mouse, timecode runs */
  if (hero && set) {
    var cam = $('.sc-cam', set), drone = $('.sc-drone-m', set);
    if (cam && fine && !reduce) {
      var mx = 0, my = 0, ex = 0, ey = 0, running = false;
      var loop = function () {
        ex += (mx - ex) * .08; ey += (my - ey) * .08;
        cam.setAttribute('transform', 'translate(' + (ex * 5).toFixed(2) + ' 0) rotate(' + clamp(ey * 9 - ex * 2, -10, 10).toFixed(2) + ' 238 306)');
        if (drone) drone.setAttribute('transform', 'translate(' + (ex * 24).toFixed(1) + ' ' + (ey * 14).toFixed(1) + ')');
        if (Math.abs(mx - ex) > .002 || Math.abs(my - ey) > .002) requestAnimationFrame(loop); else running = false;
      };
      var kick = function () { if (!running) { running = true; requestAnimationFrame(loop); } };
      hero.addEventListener('pointermove', function (e) {
        var r = set.getBoundingClientRect();
        mx = clamp((e.clientX - (r.left + r.width / 2)) / (r.width / 2), -1.4, 1.4);
        my = clamp((e.clientY - (r.top + r.height * .45)) / (r.height / 2), -1.4, 1.4);
        kick();
      });
      hero.addEventListener('pointerleave', function () { mx = 0; my = 0; kick(); });
    }
    var tcEls = $$('[data-tc]', hero), heroIn = true, tStart = performance.now();
    watch(hero, function (v) { heroIn = v; });
    if (tcEls.length && !reduce) setInterval(function () {
      if (!heroIn || document.hidden) return;
      var t = tcFmt((performance.now() - tStart) / 1000);
      tcEls.forEach(function (el) { el.textContent = t; });
    }, 80);
  }

  /* =================================================================
     3b. SHOWREEL → SHOOTS — a real-looking 3D DSLR (three.js, built
         below). Drag it to turn it. Scroll turns it round to face you,
         the iris opens and you fly into the lens — inside it are the
         shoots we've done, which move on as you keep scrolling.
     ================================================================= */
  /* A DSLR with a 24–70 zoom lens, built from simple shapes (units ≈ 10 cm),
     with real-looking materials: satin body, rubber grip, printed lens
     rings, coated glass, inner lens elements and an iris that opens.
     The lens points along +z. */
  function buildCam(T) {
    var root = new T.Group(), cam = new T.Group();
    root.add(cam);
    var tex = function (w, h, paint, color) {    // a texture painted on a canvas
      var c = document.createElement('canvas'); c.width = w; c.height = h;
      paint(c.getContext('2d'), w, h);
      var t = new T.CanvasTexture(c);
      if (color !== false) t.encoding = T.sRGBEncoding;
      t.anisotropy = 4;
      return t;
    };
    var SANS = '"Helvetica Neue", Helvetica, Arial, sans-serif';
    var arcText = function (g, cx, cy, R, txt, mid, px, sp) {   // text round a circle, centred on angle mid
      g.font = '600 ' + px + 'px ' + SANS; g.textAlign = 'center'; g.textBaseline = 'middle';
      var ws = txt.split('').map(function (ch) { return g.measureText(ch).width + sp; });
      var tot = ws.reduce(function (a, b) { return a + b; }, 0), a = mid - tot / R / 2;
      txt.split('').forEach(function (ch, k) {
        var an = a + ws[k] / 2 / R;
        g.save(); g.translate(cx + R * Math.cos(an), cy + R * Math.sin(an)); g.rotate(an + Math.PI / 2); g.fillText(ch, 0, 0); g.restore();
        a += ws[k] / R;
      });
    };

    /* textures */
    var grain = tex(256, 256, function (g, w, h) {   // pebbled leather / rubber
      g.fillStyle = '#808080'; g.fillRect(0, 0, w, h);
      for (var i = 0; i < 5200; i++) {
        var x = Math.random() * w, y = Math.random() * h, r = .8 + Math.random() * 1.8, v = 60 + Math.random() * 120 | 0;
        g.fillStyle = 'rgb(' + v + ',' + v + ',' + v + ')';
        g.beginPath(); g.arc(x, y, r, 0, Math.PI * 2); g.fill();
      }
    }, false);
    grain.wrapS = grain.wrapT = T.RepeatWrapping; grain.repeat.set(9, 9);
    var ringTex = tex(1024, 1024, function (g, w) {  // the printed ring round the front glass
      var c = w / 2, s = c / .382;
      g.fillStyle = '#121214'; g.fillRect(0, 0, w, w);
      g.strokeStyle = 'rgba(255,255,255,.045)'; g.lineWidth = 1;
      for (var r = .328; r < .382; r += .0035) { g.beginPath(); g.arc(c, c, r * s, 0, Math.PI * 2); g.stroke(); }
      g.fillStyle = '#ececef';
      arcText(g, c, c, .357 * s, 'HASHTAG MEDIA  ZOOM LENS  24–70 mm  1:2.8', -Math.PI / 2 - .35, 27, 3);
      arcText(g, c, c, .357 * s, '⌀ 82 mm', .62, 27, 3);
      g.fillStyle = '#d23a2a';
      arcText(g, c, c, .357 * s, '●', -Math.PI / 2 + .82, 18, 0);
    });
    var bandTex = tex(2048, 160, function (g, w, h) { // focal lengths on the zoom ring edge
      g.fillStyle = '#19191c'; g.fillRect(0, 0, w, h);
      g.fillStyle = '#efeff2'; g.font = '700 58px ' + SANS; g.textAlign = 'center'; g.textBaseline = 'middle';
      [['24', -330], ['28', -200], ['35', -70], ['50', 70], ['70', 210]].forEach(function (f) { g.fillText(f[0], w / 2 + f[1], h * .5); });
      g.font = '600 34px ' + SANS; g.fillText('mm', w / 2 + 330, h * .52);
    });
    var barrelTex = tex(2048, 256, function (g, w, h) { // lens name round the front barrel
      g.fillStyle = '#1b1b1e'; g.fillRect(0, 0, w, h);
      g.fillStyle = '#e8e8ec'; g.font = '600 44px ' + SANS; g.textAlign = 'center'; g.textBaseline = 'middle';
      g.fillText('HASHTAG  24–70 mm  F2.8  ULTRASONIC', w * .5, h * .5);
      g.fillStyle = '#d23a2a'; g.fillRect(w * .5 - 300, h * .5 + 34, 600, 4);
      g.fillStyle = '#9a9aa2'; g.font = '600 30px ' + SANS;
      g.fillText('MACRO 0.38 m / 1.25 ft', w * .25, h * .5);
      g.fillText('IMAGE STABILIZER', w * .75, h * .5);
    });
    var lcdTex = tex(512, 352, function (g, w, h) { // live view on the back screen
      var bg = g.createLinearGradient(0, 0, 0, h);
      bg.addColorStop(0, '#3b2f6e'); bg.addColorStop(.55, '#c06a8a'); bg.addColorStop(1, '#f0b27a');
      g.fillStyle = bg; g.fillRect(0, 0, w, h);
      g.fillStyle = 'rgba(20,14,40,.85)';
      g.beginPath(); g.moveTo(0, h * .78); g.lineTo(w * .22, h * .62); g.lineTo(w * .4, h * .72); g.lineTo(w * .62, h * .55); g.lineTo(w * .82, h * .7); g.lineTo(w, h * .6); g.lineTo(w, h); g.lineTo(0, h); g.fill();
      g.fillStyle = 'rgba(0,0,0,.55)'; g.fillRect(0, 0, w, 34); g.fillRect(0, h - 38, w, 38);
      g.fillStyle = '#fff'; g.font = '600 19px ' + SANS; g.textBaseline = 'middle';
      g.fillText('4K  25p', 14, 17); g.fillText('00:12:08', w / 2 - 40, 17);
      g.fillStyle = '#ff4127'; g.beginPath(); g.arc(w / 2 - 56, 17, 6, 0, 7); g.fill();
      g.fillStyle = '#fff'; g.fillText('M    1/50    F2.8    ISO 400    AWB', 14, h - 19);
      g.strokeStyle = '#fff'; g.lineWidth = 2; g.strokeRect(w - 54, 10, 34, 15); g.fillStyle = '#d4f36b'; g.fillRect(w - 51, 13, 22, 9);
      g.strokeStyle = 'rgba(255,255,255,.9)'; g.lineWidth = 2.5;
      var fx = w / 2, fy = h / 2, a = 30, b = 22, k = 10;
      [[-1, -1], [1, -1], [-1, 1], [1, 1]].forEach(function (q) {
        g.beginPath(); g.moveTo(fx + q[0] * a, fy + q[1] * (b - k)); g.lineTo(fx + q[0] * a, fy + q[1] * b); g.lineTo(fx + q[0] * (a - k), fy + q[1] * b); g.stroke();
      });
    });
    var topTex = tex(256, 160, function (g, w, h) {   // the small top screen
      g.fillStyle = '#16171b'; g.fillRect(0, 0, w, h);
      g.fillStyle = '#e9ecef'; g.font = '700 46px ' + SANS; g.textBaseline = 'middle';
      g.fillText('1/125', 14, 46); g.font = '700 40px ' + SANS; g.fillText('F2.8', 150, 46);
      g.font = '600 26px ' + SANS; g.fillText('ISO 400', 14, 112); g.fillText('[ 999 ]', 140, 112);
    });
    var dialTex = tex(256, 256, function (g, w) {    // mode dial top
      g.fillStyle = '#202024'; g.fillRect(0, 0, w, w);
      g.fillStyle = '#f0f0f3';
      ['M', 'Av', 'Tv', 'P', 'A+', 'C1', 'C2', 'B', 'Fv'].forEach(function (m, k) { arcText(g, w / 2, w / 2, w * .37, m, -Math.PI / 2 + k * .7, 26, 1); });
    });
    var logoTex = tex(512, 96, function (g, w, h) {   // brand letters on the prism
      g.clearRect(0, 0, w, h);
      g.fillStyle = '#fff'; g.font = '800 64px ' + SANS; g.textAlign = 'center'; g.textBaseline = 'middle';
      var txt = 'HASHTAG', sp = 10, tot = 0, x;
      txt.split('').forEach(function (ch) { tot += g.measureText(ch).width + sp; });
      x = w / 2 - tot / 2;
      txt.split('').forEach(function (ch) { var cw = g.measureText(ch).width + sp; g.fillText(ch, x + cw / 2, h / 2 + 2); x += cw; });
    });

    /* materials */
    var S = function (o) { return new T.MeshStandardMaterial(o); };
    var mat = {
      body: S({ color: 0x17171b, roughness: .3, metalness: 0, envMapIntensity: 1.35, side: T.DoubleSide }),
      skin: S({ color: 0x141416, roughness: .72, metalness: 0, envMapIntensity: 1.1, bumpMap: grain, bumpScale: .12 }),
      metal: S({ color: 0xc4c4cc, roughness: .28, metalness: 1, side: T.DoubleSide }),
      dark: S({ color: 0x0f0f12, roughness: .4, metalness: 0, envMapIntensity: 1.2, side: T.DoubleSide }),
      rib: S({ color: 0x131315, roughness: .62, metalness: 0, envMapIntensity: 1.2, flatShading: true, side: T.DoubleSide }),
      red: S({ color: 0xc61f16, roughness: .32, metalness: .1, side: T.DoubleSide }),
      btn: S({ color: 0x222227, roughness: .35, metalness: .2, envMapIntensity: 1.3 }),
      inner: S({ color: 0x040405, roughness: .95, metalness: 0, envMapIntensity: .3, side: T.DoubleSide }),
      edge: S({ color: 0x55555c, roughness: .3, metalness: .9 }),
      blade: S({ color: 0x141417, roughness: .55, metalness: .35, envMapIntensity: .6, side: T.DoubleSide }),
      ring: S({ map: ringTex, roughness: .55, metalness: 0, envMapIntensity: .7 }),
      band: S({ map: bandTex, roughness: .4, metalness: 0, envMapIntensity: 1.2, side: T.DoubleSide }),
      barrel: S({ map: barrelTex, roughness: .3, metalness: 0, envMapIntensity: 1.3, side: T.DoubleSide }),
      lcd: S({ color: 0x000000, emissive: 0xffffff, emissiveMap: lcdTex, emissiveIntensity: .85, roughness: .12, metalness: 0 }),
      top: S({ color: 0x000000, emissive: 0xffffff, emissiveMap: topTex, emissiveIntensity: .55, roughness: .15 }),
      dial: S({ map: dialTex, roughness: .5, metalness: .2 }),
      logo: S({ map: logoTex, color: 0xd9d9e0, transparent: true, roughness: .25, metalness: .9, depthWrite: false })
    };
    // coated glass: only its reflections are drawn, added on top of what is behind it
    var glassM = function (lo, hi, k) {
      var m = new T.MeshPhysicalMaterial({
        color: 0x000000, roughness: .05, metalness: 0, ior: 1.8, envMapIntensity: k,
        iridescence: 1, iridescenceIOR: 1.35, iridescenceThicknessRange: [lo, hi],
        transparent: true, depthWrite: false, side: T.FrontSide
      });
      m.blending = T.CustomBlending; m.blendEquation = T.AddEquation;
      m.blendSrc = T.SrcAlphaFactor; m.blendDst = T.OneFactor;
      m.blendSrcAlpha = T.ZeroFactor; m.blendDstAlpha = T.OneFactor;
      return m;
    };
    var g1 = glassM(260, 430, 1.9), g2 = glassM(420, 640, 1.3), g3 = glassM(150, 320, 1.1);
    var tint = new T.MeshBasicMaterial({ color: 0x05060c, transparent: true, opacity: .38, depthWrite: false });
    // makes the pixels behind the open iris see-through, so the page shows inside the lens
    var punch = new T.ShaderMaterial({
      vertexShader: 'void main(){gl_Position=projectionMatrix*modelViewMatrix*vec4(position,1.0);}',
      fragmentShader: 'void main(){gl_FragColor=vec4(0.0);}',
      blending: T.NoBlending
    });

    var add = function (g, m, x, y, z, rx, ry, rz) {
      var o = new T.Mesh(g, m);
      o.position.set(x || 0, y || 0, z || 0);
      o.rotation.set(rx || 0, ry || 0, rz || 0);
      cam.add(o);
      return o;
    };
    var rr = function (w, h, r) {              // rounded rectangle outline
      var s = new T.Shape(), x = -w / 2, y = -h / 2;
      r = Math.min(r, w / 2, h / 2);
      s.moveTo(x + r, y); s.lineTo(x + w - r, y); s.quadraticCurveTo(x + w, y, x + w, y + r);
      s.lineTo(x + w, y + h - r); s.quadraticCurveTo(x + w, y + h, x + w - r, y + h);
      s.lineTo(x + r, y + h); s.quadraticCurveTo(x, y + h, x, y + h - r);
      s.lineTo(x, y + r); s.quadraticCurveTo(x, y, x + r, y);
      return s;
    };
    var ext = function (shape, d, b) {          // extrude along z, centred, soft edges
      var g = new T.ExtrudeGeometry(shape, { depth: Math.max(.001, d - 2 * b), bevelEnabled: b > 0, bevelThickness: b, bevelSize: b, bevelSegments: 5, curveSegments: 12 });
      g.translate(0, 0, -Math.max(.001, d - 2 * b) / 2);
      g.computeVertexNormals();
      return g;
    };
    var rbox = function (w, h, d, r, b) { return ext(rr(w - 2 * b, h - 2 * b, Math.max(.002, r - b)), d, b); };
    var lathe = function (pts, seg) {           // profile [r, z] turned round the z axis
      var g = new T.LatheGeometry(pts.map(function (p) { return new T.Vector2(p[0], p[1]); }), seg || 96);
      g.rotateX(Math.PI / 2);
      return g;
    };
    var cyl = function (r, h, seg) { var g = new T.CylinderGeometry(r, r, h, seg || 40); g.rotateX(Math.PI / 2); return g; };   // along z
    var ribs = function (r, z0, z1, n, depth) { // a rubber grip ring with raised ribs
      var g = new T.CylinderGeometry(r, r, z1 - z0, n * 4, 1, true), pos = g.attributes.position;
      for (var i = 0; i < pos.count; i++) {
        var k = (i % (n * 4 + 1)) % 4 < 2 ? 1 - depth : 1, x = pos.getX(i), z = pos.getZ(i);
        pos.setX(i, x * k); pos.setZ(i, z * k);
      }
      g.rotateX(Math.PI / 2); g.translate(0, 0, (z0 + z1) / 2);
      g.computeVertexNormals();
      return g;
    };
    var cap = function (R, r, z) {               // a shallow glass dome of radius r, apex towards +z
      var g = new T.SphereGeometry(R, 72, 12, 0, Math.PI * 2, 0, Math.asin(r / R)), h = R - Math.sqrt(R * R - r * r);
      g.rotateX(Math.PI / 2); g.translate(0, 0, z + h - R);
      return g;
    };
    var ring = function (r0, r1, z) { var g = new T.RingGeometry(r0, r1, 96); g.translate(0, 0, z); return g; };

    var LX = .07, LY = -.07, FZ = .23;          // lens axis + body front

    /* body, grip, prism */
    add(rbox(1.42, .8, .46, .13, .06), mat.body, 0, -.08, 0);
    add(rbox(1.3, .6, .02, .08, .006), mat.skin, .04, -.1, FZ + .004);      // leatherette front
    add(rbox(.42, .86, .36, .17, .1), mat.skin, -.53, -.075, .17);          // grip
    var tr = new T.Shape();
    tr.moveTo(-.33, 0); tr.lineTo(.33, 0); tr.lineTo(.2, .27); tr.lineTo(-.2, .27); tr.lineTo(-.33, 0);
    add(ext(tr, .4, .04), mat.body, LX, .27, -.03);                         // prism hump
    add(rbox(.3, .07, .02, .02, .006), mat.dark, LX, .4, .185);               // name plate
    add(new T.PlaneGeometry(.27, .05), mat.logo, LX, .4, .1965);             // brand letters
    add(rbox(.24, .025, .25, .01, .004), mat.metal, LX, .595, -.03);          // hot shoe
    add(rbox(.2, .012, .2, .01, .003), mat.dark, LX, .61, -.03);

    /* top controls */
    add(ribs(.13, -.04, .04, 30, .06), mat.rib, .47, .37, -.04, -Math.PI / 2);   // mode dial
    add(new T.CircleGeometry(.122, 48), mat.dial, .47, .4105, -.04, -Math.PI / 2);
    add(new T.TorusGeometry(.075, .012, 12, 40), mat.metal, -.52, .395, .16, Math.PI / 2);
    add(cyl(.058, .04), mat.btn, -.52, .405, .16, Math.PI / 2);              // shutter
    add(ribs(.075, -.03, .03, 18, .08), mat.rib, -.33, .36, .2, 0, Math.PI / 2, 0);   // front dial
    add(rbox(.4, .02, .26, .04, .008), mat.dark, -.25, .323, -.07);
    add(new T.PlaneGeometry(.32, .2), mat.top, -.25, .3345, -.07, -Math.PI / 2);   // top screen

    /* front details */
    add(cyl(.038, .03), mat.red, -.47, .2, .37);                            // AF lamp
    add(cyl(.045, .035), mat.btn, LX + .44, LY + .13, FZ + .01);             // lens release
    add(cyl(.026, .03), mat.btn, LX + .43, LY - .14, FZ + .01);              // DOF button
    [-1, 1].forEach(function (s) {                                          // strap lugs
      add(new T.TorusGeometry(.04, .012, 10, 24), mat.metal, s * .72, .2, -.02, 0, Math.PI / 2);
    });

    /* back: screen, viewfinder, buttons */
    add(rbox(.8, .56, .03, .05, .01), mat.dark, .14, -.12, -.245);
    add(rbox(.88, .64, .02, .06, .006), mat.dark, .14, -.12, -.236);
    add(new T.PlaneGeometry(.74, .5), mat.lcd, .14, -.12, -.2615, 0, Math.PI);   // live view
    add(rbox(.34, .23, .1, .07, .03), mat.skin, LX, .44, -.27);              // eyepiece
    add(rbox(.17, .1, .02, .02, .005), mat.dark, LX, .44, -.322);
    [.16, .04, -.08, -.2].forEach(function (y) { add(cyl(.034, .03), mat.btn, .64, y - .04, -.245); });
    add(new T.TorusGeometry(.1, .02, 12, 44), mat.btn, -.5, -.12, -.245);    // rear dial
    add(cyl(.04, .03), mat.btn, -.5, -.12, -.245);
    add(cyl(.04, .03), mat.btn, -.56, .2, -.245);
    add(cyl(.04, .03), mat.btn, -.42, .2, -.245);

    /* the lens */
    var lens = new T.Group();
    lens.position.set(LX, LY, 0);
    cam.add(lens);
    var ladd = function (g, m) { var o = new T.Mesh(g, m); lens.add(o); return o; };
    ladd(lathe([[.395, FZ - .01], [.4, FZ + .01], [.398, FZ + .03], [.37, FZ + .04]]), mat.metal);     // mount
    ladd(lathe([[.355, FZ + .035], [.36, .36], [.36, .37]]), mat.body);
    ladd(ribs(.372, .37, .58, 64, .035), mat.rib);                          // zoom ring
    ladd(lathe([[.36, .36], [.352, .37]]), mat.body);
    var bg = new T.CylinderGeometry(.358, .358, .075, 128, 1, true);        // focal lengths
    bg.rotateX(Math.PI / 2); bg.translate(0, 0, .6225);
    ladd(bg, mat.band);
    ladd(lathe([[.352, .58], [.358, .585]]), mat.body);
    ladd(lathe([[.358, .66], [.362, .665]]), mat.body);
    ladd(lathe([[.362, .665], [.366, .668], [.366, .682], [.362, .685]]), mat.red);  // red ring
    ladd(lathe([[.362, .685], [.36, .7]]), mat.body);
    ladd(ribs(.374, .7, .83, 90, .025), mat.rib);                           // focus ring
    ladd(lathe([[.36, .69], [.36, .7]]), mat.body);
    ladd(lathe([[.362, .83], [.372, .835], [.39, .9], [.402, .955], [.404, .975]]), mat.barrel);   // front barrel
    ladd(lathe([[.404, .975], [.402, .988], [.396, .995], [.385, .995], [.382, .982]]), mat.dark);   // filter thread lip
    var rg = new T.RingGeometry(.324, .383, 128); rg.translate(0, 0, .981);
    ladd(rg, mat.ring);                                                     // printed front ring
    ladd(lathe([[.324, .981], [.323, .962], [.322, .925]]), mat.dark);
    [[.37, .352, .372], [.58, .352, .372], [.7, .36, .374], [.83, .362, .374]].forEach(function (c) {
      ladd(ring(c[1], c[2], c[0]), mat.dark);
    });

    /* inside the lens: dark barrel, baffles, two more elements and the iris */
    var IZ = .68, RH = .25, NB = 9, gz = .925;
    ladd(lathe([[.322, .925], [.312, .918], [.31, .9], [.31, IZ - .03]]), mat.inner);
    ladd(ring(.27, .31, .862), mat.inner);
    ladd(new T.TorusGeometry(.27, .003, 6, 96), mat.edge).position.z = .862;
    ladd(ring(.256, .31, .772), mat.inner);
    ladd(new T.TorusGeometry(.256, .003, 6, 96), mat.edge).position.z = .772;
    ladd(ring(RH, .31, IZ + .004), mat.inner);                              // iris housing
    ladd(new T.TorusGeometry(RH, .0035, 6, 96), mat.edge).position.z = IZ + .004;
    var pd = new T.CircleGeometry(RH + .002, 64); pd.translate(0, 0, IZ - .012);
    ladd(pd, punch);
    var tg = new T.CircleGeometry(.3, 64); tg.translate(0, 0, .8);
    var tintMesh = ladd(tg, tint);
    var e1 = ladd(cap(.8, .322, gz), g1);                                   // front element
    var e2 = ladd(cap(.6, .27, .845), g2);
    var e3 = ladd(cap(.5, .256, .752), g3);
    // iris blades: each one is the part of a disc beyond a straight edge, so
    // together they leave an N-sided opening and never poke out of the barrel
    var NV = 16, RC = .305, bpos = new Float32Array(NB * (NV + 2) * 3), bnor = new Float32Array(NB * (NV + 2) * 3), bidx = [];
    for (var b = 0; b < NB; b++) {
      var o = b * (NV + 2);
      for (var j = 0; j < NV; j++) bidx.push(o, o + 1 + j, o + 2 + j);
    }
    for (var q = 2; q < bnor.length; q += 3) bnor[q] = 1;
    var bgeo = new T.BufferGeometry();
    bgeo.setAttribute('position', new T.BufferAttribute(bpos, 3));
    bgeo.setAttribute('normal', new T.BufferAttribute(bnor, 3));
    bgeo.setIndex(bidx);
    var bladeMesh = new T.Mesh(bgeo, mat.blade);
    bladeMesh.frustumCulled = false;
    lens.add(bladeMesh);
    var irisAt = function (rho) {               // apothem of the opening (lens units)
      var tw = (rho - .09) * 1.3, ph = Math.acos(Math.min(1, rho / RC));
      for (var k = 0; k < NB; k++) {
        var a = k / NB * Math.PI * 2 + tw, o = k * (NV + 2) * 3, z = IZ - k * .0007;
        bpos[o] = rho * Math.cos(a); bpos[o + 1] = rho * Math.sin(a); bpos[o + 2] = z;
        for (var j = 0; j <= NV; j++) {
          var an = a - ph + 2 * ph * j / NV;
          bpos[o + 3 + j * 3] = RC * Math.cos(an); bpos[o + 4 + j * 3] = RC * Math.sin(an); bpos[o + 5 + j * 3] = z;
        }
      }
      bgeo.attributes.position.needsUpdate = true;
      bladeMesh.visible = rho < RC - .002;
      return tw;
    };

    var CX = -.03, CZ = -.34;                    // spin round the middle of camera + lens
    cam.position.set(CX, .04, CZ);
    var st = { rho: .09, tw: irisAt(.09) };
    return {
      root: root,
      glass: new T.Vector3(LX + CX, LY + .04, gz + CZ),    // centre of the front glass (root space)
      iris: new T.Vector3(LX + CX, LY + .04, IZ + CZ),     // centre of the iris
      RH: RH, NB: NB, rim: .322,
      /* open: 0 = stopped down, 1 = wide open; fade: 0..1 hides the glass */
      set: function (open, fade) {
        st.rho = .09 + (.3 - .09) * open;
        st.tw = irisAt(st.rho);
        var o = 1 - fade;
        g1.opacity = o; g2.opacity = o; g3.opacity = o; tint.opacity = .38 * o;
        e1.visible = e2.visible = e3.visible = tintMesh.visible = o > .01;
      },
      /* the opening as points round the axis: [r, angle] pairs */
      hole: function (n) {
        var out = [], step = Math.PI * 2 / NB;
        for (var k = 0; k < NB; k++) {
          var a0 = k * step + st.tw;
          for (var j = 0; j < n; j++) {
            var d = -step / 2 + j * step / n, r = Math.min(st.rho / Math.cos(d), RH);
            out.push(r, a0 + d);
          }
        }
        return out;
      }
    };
  }

  /* a soft studio — light boxes round a dark room — for the reflections */
  function buildStudio(T) {
    var s = new T.Scene();
    var room = new T.Mesh(new T.BoxGeometry(14, 10, 14), new T.MeshBasicMaterial({ color: 0x060608, side: T.BackSide }));
    s.add(room);
    var floor = new T.Mesh(new T.PlaneGeometry(14, 14), new T.MeshBasicMaterial({ color: new T.Color(0xf2ece2).multiplyScalar(.22) }));
    floor.rotation.x = -Math.PI / 2; floor.position.y = -4.9; s.add(floor);
    var box = function (w, h, k, x, y, z, tint) {
      var m = new T.Mesh(new T.PlaneGeometry(w, h), new T.MeshBasicMaterial({ color: new T.Color(tint || 0xffffff).multiplyScalar(k), side: T.DoubleSide }));
      m.position.set(x, y, z); m.lookAt(0, 0, 0); s.add(m);
    };
    box(3.2, 2.2, 4.2, -3.4, 3.2, 5.2);        // key softbox, front left
    box(7, 1.6, 3, 0, 4.8, 0);                 // overhead strip
    box(1.4, 6, 2.6, 6.5, .6, -1.5);           // rim strip, right
    box(1.2, 5, 1.6, -6.5, .4, -2.5);          // rim strip, left
    box(5, 1.6, .45, 1.5, -2.2, 6.5, 0xfff1dc); // warm bounce from the front
    return s;
  }

  /* soft contact shadow under the camera */
  function buildShadow(T) {
    var c = document.createElement('canvas'); c.width = c.height = 256;
    var g = c.getContext('2d'), gr = g.createRadialGradient(128, 128, 0, 128, 128, 128);
    gr.addColorStop(0, 'rgba(23,18,43,.5)'); gr.addColorStop(.45, 'rgba(23,18,43,.24)'); gr.addColorStop(1, 'rgba(23,18,43,0)');
    g.fillStyle = gr; g.fillRect(0, 0, 256, 256);
    var m = new T.Mesh(new T.PlaneGeometry(2.3, 1.6), new T.MeshBasicMaterial({ map: new T.CanvasTexture(c), transparent: true, depthWrite: false, toneMapped: false }));
    m.rotation.x = -Math.PI / 2;
    var grp = new T.Group(); grp.add(m);
    return grp;
  }

  var lensSec = $('[data-lens]'), lensApi = null, swApi = null;
  if (lensSec) {
    (function () {
      var pin = $('[data-lens-pin]', lensSec), cv = $('[data-lens-cv]', lensSec), copy = $('[data-lens-copy]', lensSec);
      var inEl = $('[data-lens-in]', lensSec), stage = $('.vd-lens-stage', lensSec);
      var hud = $('.vd-lens-hud', lensSec), hint = $('.vd-lens-hint', lensSec);
      var mmEl = $('[data-lens-mm]', lensSec), fEl = $('[data-lens-f]', lensSec), stEl = $('[data-lens-st]', lensSec);

      $$('[data-lens-play]', lensSec).forEach(function (b) {
        b.addEventListener('click', function (e) {
          e.preventDefault();
          LB.open({ video: b.getAttribute('href'), poster: b.getAttribute('data-poster') || '', caption: 'Showreel — video shoots by Hashtag Media' });
        });
      });

      var webgl = false;
      try {
        var tc = document.createElement('canvas'), tg = tc.getContext('webgl') || tc.getContext('experimental-webgl');
        webgl = !!tg;
        if (tg && tg.getExtension('WEBGL_lose_context')) tg.getExtension('WEBGL_lose_context').loseContext();
      } catch (er) { webgl = false; }
      if (!hasG || reduce || !webgl || !cv || !inEl) { lensSec.classList.add('is-flat'); return; }
      lensSec.classList.add('is-3d');

      /* the ride, in screen-heights of scrolling: turn · fly in · settle · shoots */
      var NS = $$('[data-sw-shot]', inEl).length || 1;
      var A = 1, B = 1.4, X = .3, CS = .6 * Math.max(1, NS - 1), C = CS + .3, E = .1, TOTAL = A + B + X + C + E;
      var FOV = 30, YAW0 = -.62, PITCH0 = .2;
      var ease = function (t) { return t < .5 ? 2 * t * t : 1 - Math.pow(-2 * t + 2, 2) / 2; };
      var T = null, R = null, scene = null, model = null, cam3 = null, shadow = null, tmpV = null, nrm = null, toCam = null;
      var W = 0, H = 0, OX = 0, OY = 0, D0 = 5, D1 = 4, DEND = .6;
      var P = 0, inView = false, live = false, raf = 0, lastDraw = 0, lastScroll = 0;
      var pmx = 0, pmy = 0, smx = 0, smy = 0, pointerIn = false;
      var drag = null, dYaw = 0, dVel = 0;
      var phase = function () {
        return { a: seg(P, 0, A), u: seg(P, A, A + B), x: seg(P, A + B, A + B + X), c: seg(P, A + B + X, A + B + X + CS) };
      };

      /* where the camera sits on screen */
      var layout = function () {
        W = pin.clientWidth; H = pin.clientHeight;
        if (!live || !W || !H) return;
        R.setPixelRatio(Math.min(window.devicePixelRatio || 1, W < 700 ? 1.5 : 1.75));
        R.setSize(W, H, false);
        cam3.aspect = W / H; cam3.updateProjectionMatrix();
        var tn = Math.tan(FOV / 2 * Math.PI / 180), aw, ah;
        if (W >= 900) {
          var x0 = copy.offsetLeft + copy.offsetWidth + W * .02, x1 = W - Math.max(24, (W - 1232) / 2);
          aw = x1 - x0; ah = H - 190; OX = (x0 + x1) / 2 - W / 2; OY = H * .02;
        } else {
          aw = W - 16; ah = Math.max(150, copy.offsetTop - 80); OX = 0; OY = 76 + ah / 2 - H / 2;
        }
        D0 = Math.max(1.95 * H / (2 * tn * aw), 1.4 * H / (2 * tn * ah));
        D1 = Math.max(1.6 * H / (2 * tn * W * (W < 900 ? .88 : .62)), 1.1 * H / (2 * tn * H * .6));
        DEND = model.RH * H / (tn * 1.08 * Math.hypot(W, H));
      };

      /* 3D pose for the current scroll, mouse and drag */
      var pose = function (now) {
        var f = phase(), e = ease(f.a), t = now / 1000, k = ease(seg(f.a, .25, 1)), ue = ease(f.u);
        var yaw = (YAW0 + Math.sin(t * .4) * .22 + smx * .4 + dYaw) * (1 - e) - TAU * e;
        var pitch = (PITCH0 + Math.sin(t * .3) * .045 + smy * .14) * (1 - e);
        model.root.rotation.set(pitch, yaw, 0);
        model.root.updateMatrixWorld(true);
        shadow.rotation.y = yaw;
        shadow.visible = f.u < .5;
        model.set(ease(seg(f.u, 0, .5)), seg(f.u, .4, .82));
        var Dz = D0 + (D1 - D0) * e, g = model.iris;
        var z0 = Dz - g.z, zd = z0 * Math.pow(DEND / z0, ue);
        cam3.position.set(g.x * ue, g.y * ue, f.u > 0 ? g.z + zd : Dz);
        var ox = OX * (1 - k), oy = OY * (1 - k);
        cam3.setViewOffset(W, H, -ox, -oy, W, H);
        cam3.updateMatrixWorld(true);
        return f;
      };

      /* the open iris, as seen now: the shoots show through it */
      var hole = function () {
        var hp = model.hole(5), pts = [], sx, sy, rad = 0, g = model.iris, m = model.root.matrixWorld;
        tmpV.copy(g).applyMatrix4(m).project(cam3);
        sx = (tmpV.x + 1) / 2 * W; sy = (1 - tmpV.y) / 2 * H;
        for (var k = 0; k < hp.length; k += 2) {
          tmpV.set(g.x + hp[k] * Math.cos(hp[k + 1]), g.y + hp[k] * Math.sin(hp[k + 1]), g.z).applyMatrix4(m).project(cam3);
          var x = (tmpV.x + 1) / 2 * W, y = (1 - tmpV.y) / 2 * H;
          pts.push(x, y); rad = Math.max(rad, Math.hypot(x - sx, y - sy));
        }
        tmpV.copy(g).applyMatrix4(m);
        nrm.set(0, 0, 1).applyQuaternion(model.root.quaternion);
        toCam.copy(cam3.position).sub(tmpV).normalize();
        return { pts: pts, cx: sx, cy: sy, r: rad, face: nrm.dot(toCam) };
      };

      var draw = function (now) {
        var f = pose(now);
        if (f.u >= 1) { cv.style.visibility = 'hidden'; inFull(); return; }
        cv.style.visibility = '';
        R.render(scene, cam3);
        var h = hole();
        if (h.face < .02 || h.r < 1) { inEl.style.visibility = 'hidden'; return; }
        var s = clamp(h.r * 2.5 / Math.min(W, H), .02, 1), poly = [];
        for (var k = 0; k < h.pts.length; k += 2) {
          poly.push(((h.pts[k] - h.cx) / s + W / 2).toFixed(1) + 'px ' + ((h.pts[k + 1] - h.cy) / s + H / 2).toFixed(1) + 'px');
        }
        inEl.style.visibility = 'visible';
        inEl.style.clipPath = 'polygon(' + poly.join(',') + ')';
        inEl.style.transform = 'translate(' + (h.cx - W / 2).toFixed(1) + 'px,' + (h.cy - H / 2).toFixed(1) + 'px) scale(' + s.toFixed(4) + ')';
      };
      var inFull = function () { inEl.style.visibility = 'visible'; inEl.style.clipPath = 'none'; inEl.style.transform = 'none'; };

      var loop = function (now) {
        raf = 0;
        if (!inView || !live || document.hidden) return;
        var f = phase(), busy = now - lastScroll < 400 || pointerIn || drag || Math.abs(dVel) > 1e-4;
        smx += (pmx - smx) * .06; smy += (pmy - smy) * .06;
        if (!drag) { dYaw += dVel; dVel *= .92; }
        if (f.u < 1 && (busy ? now - lastDraw > 14 : now - lastDraw > 40)) { lastDraw = now; draw(now); }
        else if (f.u >= 1 && cv.style.visibility !== 'hidden') draw(now);
        if (f.u < 1) raf = requestAnimationFrame(loop);
      };
      var kick = function () { if (!raf && inView && live) raf = requestAnimationFrame(loop); };

      /* text, HUD and the shoots follow the scroll */
      var curTone = '';
      var update = function () {
        var f = phase();
        lastScroll = performance.now();
        var o = 1 - seg(f.a, .02, .3);
        copy.style.setProperty('--o', o.toFixed(3));
        copy.style.visibility = o < .02 ? 'hidden' : '';
        if (hint) hint.style.opacity = o.toFixed(3);
        if (hud) { hud.style.opacity = (1 - seg(f.u, .6, .85)).toFixed(3); hud.style.visibility = f.u > .85 ? 'hidden' : ''; }
        var op = ease(seg(f.u, 0, .5));
        if (mmEl) mmEl.textContent = Math.round(24 + 46 * op);
        if (fEl) fEl.textContent = op > .97 ? '2.8' : (8 - 5.2 * op).toFixed(1).replace(/\.0$/, '');
        var rec = P > .1;
        lensSec.classList.toggle('is-rec', rec);
        lensSec.classList.toggle('can-drag', live && P < .02);
        if (stEl) stEl.textContent = rec ? 'REC' : 'STBY';
        lensSec.classList.toggle('is-in', f.u >= 1);
        var tone = f.u > .85 ? 'ink' : 'paper';
        if (tone !== curTone) { curTone = tone; lensSec.setAttribute('data-tone', tone); }
        if (!live) {                                 // three.js not ready (yet): a simple cross-fade
          inEl.style.clipPath = 'none'; inEl.style.transform = 'none';
          inEl.style.visibility = f.u > 0 ? 'visible' : 'hidden'; inEl.style.opacity = seg(f.u, .2, .9).toFixed(3);
        } else {
          inEl.style.opacity = '';
          if (f.u >= 1) { cv.style.visibility = 'hidden'; inFull(); }
        }
        if (swApi) {
          swApi.setActive(f.u >= 1 && inView);
          swApi.setProgress(f.c);
        }
        kick();
      };

      watch(pin, function (v) { inView = v; update(); });

      if (fine) {
        pin.addEventListener('pointermove', function (e) {
          if (e.pointerType !== 'mouse') return;
          var r = pin.getBoundingClientRect();
          pointerIn = true;
          pmx = clamp((e.clientX - r.left) / W * 2 - 1, -1, 1); pmy = clamp((e.clientY - r.top) / H * 2 - 1, -1, 1);
          kick();
        });
        pin.addEventListener('pointerleave', function () { pmx = pmy = 0; pointerIn = false; });
      }
      /* drag (or swipe sideways) to turn the camera */
      stage.addEventListener('pointerdown', function (e) {
        if (!live || P > .02 || (e.button && e.button > 0)) return;
        if (e.target.closest && e.target.closest('a,button,.vd-lens-copy')) return;
        drag = { x: e.clientX, id: e.pointerId, t: performance.now() }; dVel = 0;
        lensSec.classList.add('is-drag');
        kick();
      });
      window.addEventListener('pointermove', function (e) {
        if (!drag || e.pointerId !== drag.id) return;
        var dx = (e.clientX - drag.x) * (e.pointerType === 'mouse' ? .009 : .012);
        drag.x = e.clientX; dYaw += dx; dVel = dx;
        kick();
      });
      var endDrag = function () { if (drag) { drag = null; lensSec.classList.remove('is-drag'); kick(); } };
      window.addEventListener('pointerup', endDrag);
      window.addEventListener('pointercancel', endDrag);

      var st = ST.create({
        trigger: pin, start: 'top top', pin: true, anticipatePin: 1, invalidateOnRefresh: true,
        end: function () { return '+=' + Math.round(pin.offsetHeight * TOTAL); },
        onUpdate: function (s) { P = s.progress * TOTAL; update(); },
        onRefresh: function (s) { layout(); P = s.progress * TOTAL; update(); }
      });
      var yAt = function (pp) { return st.start + (st.end - st.start) * (pp / TOTAL); };
      var inAt = function (i) { return A + B + X + (NS > 1 ? CS * i / (NS - 1) : 0); };
      lensApi = {
        seek: function (i) { var y = yAt(inAt(i)) + 2; if (HM.scrollTo) HM.scrollTo(y, { duration: 1 }); else window.scrollTo(0, y); },
        inside: function () { return phase().u >= 1; },
        enter: function () { if (phase().u < 1 && HM.scrollTo) HM.scrollTo(yAt(inAt(0)) + 2, { duration: 1.2 }); }
      };
      inEl.addEventListener('focusin', function () { lensApi.enter(); });
      var prevFix = HM.anchorFix;                    // links to #shoots land inside the lens
      HM.anchorFix = function (t) {
        var el = typeof t === 'string' ? $(t) : t;
        if (el && el.id === 'shoots') return yAt(inAt(0)) + 2;
        return prevFix ? prevFix(t) : undefined;
      };

      /* load three.js, then build the camera */
      var start3d = function () {
        T = window.THREE;
        if (!T || live) return;
        if (T.ColorManagement) T.ColorManagement.legacyMode = false;
        try { R = new T.WebGLRenderer({ canvas: cv, antialias: true, alpha: true, powerPreference: 'high-performance' }); } catch (er) { R = null; }
        if (!R) return;
        R.setClearColor(0x000000, 0);
        R.outputEncoding = T.sRGBEncoding;
        R.toneMapping = T.ACESFilmicToneMapping; R.toneMappingExposure = 1.15;
        scene = new T.Scene();
        var pm = new T.PMREMGenerator(R);
        scene.environment = pm.fromScene(buildStudio(T), .02).texture;
        pm.dispose();
        model = buildCam(T); scene.add(model.root);
        shadow = buildShadow(T); shadow.position.y = -.62; scene.add(shadow);
        var key = new T.DirectionalLight(0xffffff, 1.6); key.position.set(-3, 4.5, 3); scene.add(key);
        scene.add(new T.HemisphereLight(0xffffff, 0x3a3346, .25));
        cam3 = new T.PerspectiveCamera(FOV, 1, .02, 60);
        tmpV = new T.Vector3(); nrm = new T.Vector3(); toCam = new T.Vector3();
        live = true;
        lensSec.classList.add('is-live');
        layout(); update();
        draw(performance.now());
      };
      if (window.THREE) start3d();
      else {
        var sc = document.createElement('script');
        sc.src = lensSec.getAttribute('data-three'); sc.async = true;
        sc.onload = start3d;
        document.head.appendChild(sc);
      }
      var rz = null;
      window.addEventListener('resize', function () { clearTimeout(rz); rz = setTimeout(function () { layout(); update(); }, 150); });
    })();
  }

  /* =================================================================
     4. PROBLEM — pinned edit timeline; scroll moves the playhead over
        four raw clips, then the picture gets graded
     ================================================================= */
  var prob = $('[data-prob]');
  if (prob && hasG && !reduce) {
    (function () {
      var pin = $('.vd-prob-pin', prob), tlEl = $('[data-tl]', prob), mon = $('.vd-nle-mon', prob);
      var caps = $$('[data-cap]', prob), clips = $$('[data-clip]', prob), lab = $('[data-grade-label]', prob), ptc = $('[data-ptc]', prob);
      var last = -1;
      var upd = function (p) {
        tlEl.style.setProperty('--p', p.toFixed(4));
        var g = seg(p, .8, .97);
        mon.style.setProperty('--g', (g * 100).toFixed(2) + '%');
        mon.style.setProperty('--gl', g > 0 && g < 1 ? 1 : 0);
        var i = Math.min(4, Math.floor(p * 5));
        if (i !== last) {
          last = i;
          caps.forEach(function (c) { c.classList.toggle('on', +c.getAttribute('data-cap') === i); });
          clips.forEach(function (c) { c.classList.toggle('on', +c.getAttribute('data-clip') === i); });
          if (lab) { lab.textContent = i === 4 ? 'GRADED · Rec.709' : 'RAW · LOG'; lab.parentNode.classList.toggle('ok', i === 4); }
        }
        if (ptc) ptc.textContent = tcFmt(p * 20);
      };
      prob.classList.add('is-live');
      upd(0);
      var mm = gsap.matchMedia();
      mm.add('(min-width: 861px) and (min-height: 600px)', function () {
        ST.create({ trigger: pin, start: 'top top', end: '+=230%', pin: true, anticipatePin: 1, onUpdate: function (s) { upd(s.progress); } });
      });
      mm.add('(max-width: 860px), (max-height: 599px)', function () {
        ST.create({ trigger: mon, start: 'top 75%', end: 'bottom 15%', onUpdate: function (s) { upd(s.progress); } });
      });
    })();
  }

  /* =================================================================
     5. SERVICES FILM STRIP — slides as you scroll; frames develop
     ================================================================= */
  var strip = $('[data-strip]');
  if (strip && hasG && !reduce) {
    (function () {
      var track = $('[data-strip-track]', strip), frames = $$('[data-frame]', strip);
      track.classList.add('is-live');
      var mm = gsap.matchMedia();
      mm.add('(min-width: 761px)', function () {
        gsap.fromTo(track, { x: function () { return window.innerWidth * .1; } }, {
          x: function () { return -(track.scrollWidth - window.innerWidth * .92); }, ease: 'none',
          scrollTrigger: {
            trigger: strip, start: 'top bottom', end: 'bottom top', scrub: .6, invalidateOnRefresh: true,
            onUpdate: function (s) { frames.forEach(function (f, i) { f.classList.toggle('dev', s.progress > .22 + i * .075); }); }
          }
        });
      });
      mm.add('(max-width: 760px)', function () {
        frames.forEach(function (f) {
          ST.create({ trigger: f, start: 'top 80%', onEnter: function () { f.classList.add('dev'); }, onLeaveBack: function () { f.classList.remove('dev'); } });
        });
      });
    })();
  }

  /* =================================================================
     6. NOTEBOOK — opens as it scrolls in; rows switch the left page
     ================================================================= */
  var book = $('[data-book]');
  if (book) {
    (function () {
      var rows = $$('[data-bk-row]', book), sets = $$('[data-bk-set]', book), cur = 0, user = false, inV = false;
      var show = function (i) {
        if (i === cur) return;
        cur = i;
        sets.forEach(function (s, k) { s.classList.toggle('on', k === i); s.setAttribute('aria-hidden', k === i ? 'false' : 'true'); });
        rows.forEach(function (r, k) { r.classList.toggle('on', k === i); r.setAttribute('aria-pressed', k === i ? 'true' : 'false'); });
      };
      rows.forEach(function (r, k) {
        r.addEventListener('click', function () { user = true; show(k); });
        if (fine) r.addEventListener('mouseenter', function () { user = true; show(k); });
      });
      watch(book, function (v) { inV = v; }, .25);
      if (!reduce) setInterval(function () { if (!user && inV && !document.hidden) show((cur + 1) % rows.length); }, 3400);
      if (hasG && !reduce) {
        var pg = $('[data-book-l]', book), el = $('[data-book-el]', book);
        gsap.matchMedia().add('(min-width: 861px)', function () {
          gsap.fromTo(pg, { rotationY: 180 }, {
            rotationY: 0, ease: 'power2.inOut',
            scrollTrigger: { trigger: el, start: 'top 90%', end: 'top 28%', scrub: .6 }
          });
        });
      }
    })();
  }

  /* =================================================================
     7. SHOOTS SHOWCASE — inside the camera lens; scroll moves to the next
        shoot, the side drums roll the other way, every card is clickable
     ================================================================= */
  var sw = $('[data-sw]');
  if (sw) {
    (function () {
      var pinEl = $('.vd-sw-pin', sw), shots = $$('[data-sw-shot]', sw), N = shots.length;
      if (!N) return;
      var cols = { l: $$('[data-sw-col="l"] .vd-sw-card', sw), r: $$('[data-sw-col="r"] .vd-sw-card', sw) };
      var chips = $$('.vd-sw-chip', sw), dashes = $$('[data-sw-dash]', sw), row = $('[data-sw-row]', sw);
      var nEl = $('[data-sw-n]', sw), cEl = $('[data-sw-count]', sw), pctEl = $('[data-sw-pct]', sw), fillEl = $('[data-sw-fill]', sw);
      var tEl = $('[data-sw-title]', sw), tyEl = $('[data-sw-type]', sw), lnEl = $('[data-sw-line]', sw), camEl = $('[data-sw-set]', sw);
      var idx = -1, st = null, inV = false, STEP = TAU / N, inLens = !!lensApi && !!lensSec && lensSec.contains(sw);

      /* little shutter in the frame: closes + opens on every change */
      var blink = function () {};
      var isvg = $('[data-sw-iris]', sw);
      if (isvg && hasG && !reduce) {
        isvg.setAttribute('viewBox', '0 0 160 90');
        isvg.setAttribute('preserveAspectRatio', 'none');
        var ir = makeIris(160, 90, 7, function () { return { fill: '#0e0b14', stroke: 'rgba(244,239,230,.28)', 'stroke-width': '.5', 'stroke-linejoin': 'round' }; });
        isvg.appendChild(ir.g);
        var irs = { rho: ir.open, tw: 0 }, btl = null;
        var drawI = function () { ir.set(irs.rho, irs.tw); };
        drawI();
        blink = function () {
          if (btl) btl.kill();
          btl = gsap.timeline()
            .to(irs, { rho: 0, tw: irs.tw + .5, duration: .18, ease: 'power2.in', onUpdate: drawI })
            .to(irs, { rho: ir.open, tw: irs.tw + 1.1, duration: .34, ease: 'power2.out', onUpdate: drawI });
        };
      }

      var vids = function () {
        shots.forEach(function (s, k) {
          var v = $('video', s); if (!v) return;
          if (k === idx && inV && !reduce && !document.hidden) { if (v.preload === 'none') v.preload = 'auto'; var pr = v.play(); if (pr && pr.catch) pr.catch(function () {}); }
          else if (!v.paused) v.pause();
        });
      };

      var setIndex = function (i) {
        i = clamp(i, 0, N - 1);
        if (i === idx) return;
        var first = idx < 0;
        idx = i;
        var d = shots[i].dataset;
        if (nEl) nEl.textContent = pad2(i + 1);
        if (cEl) cEl.textContent = pad2(i + 1) + '/' + pad2(N);
        shots.forEach(function (s, k) { s.classList.toggle('on', k === i); });
        dashes.forEach(function (x, k) { x.classList.toggle('on', k === i); x.classList.toggle('done', k < i); });
        chips.forEach(function (c) { c.classList.toggle('on', +c.getAttribute('data-sw-go') === i); });
        cols.l.concat(cols.r).forEach(function (c) { c.classList.toggle('on', +c.getAttribute('data-sw-go') === i); });
        if (tyEl) tyEl.textContent = d.type;
        if (lnEl) lnEl.textContent = d.line;
        if (camEl) camEl.textContent = d.cam;
        if (tEl) {
          tEl.textContent = '';
          var chs = [];
          d.name.split('').forEach(function (ch) {
            var sp = document.createElement('span'); sp.className = 'ch'; sp.textContent = ch === ' ' ? ' ' : ch;
            tEl.appendChild(sp); chs.push(sp);
          });
          tEl.setAttribute('aria-label', d.name);
          if (!first && hasG && !reduce) gsap.from(chs, { yPercent: 70, opacity: 0, duration: .45, stagger: .022, ease: 'power3.out' });
        }
        if (!first) blink();
        var chip = chips[i];
        if (row && chip && row.scrollWidth > row.clientWidth) row.scrollTo({ left: chip.offsetLeft - row.clientWidth / 2 + chip.offsetWidth / 2, behavior: reduce ? 'auto' : 'smooth' });
        vids();
      };

      /* side drums — left shows the previous shoot in the middle and
         rolls up; right shows the next one and rolls down */
      var drumPos = 0, drumQ = false;
      var drums = function () {
        drumQ = false;
        ['l', 'r'].forEach(function (side) {
          var list = cols[side];
          if (!list.length || !list[0].offsetParent) return;
          var ch = list[0].offsetHeight, R = (ch + 26) / STEP;
          list.forEach(function (c, k) {
            var o = side === 'l' ? k - (drumPos - 1) : -(k - (drumPos + 1));
            var phi = Math.atan2(Math.sin(o * STEP), Math.cos(o * STEP)), a = Math.abs(phi);
            c.style.transform = 'translate3d(0,' + (R * Math.sin(phi)).toFixed(1) + 'px,' + (R * Math.cos(phi) - R).toFixed(1) + 'px) rotateX(' + (-phi * 180 / Math.PI).toFixed(2) + 'deg)';
            c.style.opacity = a < 1.6 ? Math.pow(Math.max(0, Math.cos(a)), .55).toFixed(3) : 0;
            c.style.pointerEvents = a < 1.15 ? '' : 'none';
          });
        });
      };
      var queueDrums = function () { if (!drumQ) { drumQ = true; requestAnimationFrame(drums); } };

      var goTo = function (k) {
        if (inLens) { lensApi.seek(k); return; }
        if (st && st.end > st.start) {
          var y = st.start + (k / (N - 1)) * (st.end - st.start) + 1;
          if (HM.scrollTo) HM.scrollTo(y, { duration: 1.1 }); else window.scrollTo({ top: y, behavior: 'smooth' });
        } else { setIndex(k); drumPos = k; queueDrums(); }
      };
      $$('[data-sw-go]', sw).forEach(function (b) { b.addEventListener('click', function () { goTo(+b.getAttribute('data-sw-go')); }); });

      setIndex(0);
      drums();
      window.addEventListener('resize', queueDrums);

      var progress = function (p) {
        setIndex(Math.round(p * (N - 1)));
        if (fillEl) fillEl.style.setProperty('--p', p.toFixed(4));
        if (pctEl) pctEl.textContent = ('00' + Math.round(p * 100)).slice(-3) + '%';
        drumPos = p * (N - 1); queueDrums();
      };
      if (inLens) {
        var lastP = -1;
        swApi = {
          setProgress: function (p) { if (Math.abs(p - lastP) > 1e-4) { lastP = p; progress(p); } },
          setActive: function (v) { if (v !== inV) { inV = v; vids(); } }
        };
      } else {
        watch(sw, function (v) { inV = v; vids(); }, .2);
      }

      if (!inLens && hasG && !reduce) {
        st = ST.create({
          trigger: sw, start: 'top top', pin: pinEl, anticipatePin: 1, invalidateOnRefresh: true,
          end: function () { return '+=' + Math.round(window.innerHeight * .6 * (N - 1)); },
          onUpdate: function (s) { progress(s.progress); },
          onRefresh: queueDrums
        });
        var prevFix = HM.anchorFix;
        HM.anchorFix = function (t) {
          if (t === sw && st) return st.start + 1;
          return prevFix ? prevFix(t) : undefined;
        };
      }
    })();
  }

  /* =================================================================
     8. PHONE — our edits play one after another, likes float up
     ================================================================= */
  var phone = $('[data-phone]');
  if (phone) {
    (function () {
      var v = $('[data-phone-v]', phone), bar = $('[data-phone-bar]', phone), fx = $('[data-fx]', phone), clock = $('[data-clock]', phone);
      var list = (v.getAttribute('data-list') || '').split('|').filter(Boolean), posters = (v.getAttribute('data-posters') || '').split('|');
      var i = 0, inV = false, started = false;
      var tick = function () { var d = new Date(); if (clock) clock.textContent = d.getHours() + ':' + pad2(d.getMinutes()); };
      tick(); setInterval(tick, 20000);
      var load = function (k) {
        if (!list.length) return;
        i = (k + list.length) % list.length;
        v.src = list[i]; if (posters[i]) v.poster = posters[i];
        if (inV) { var pr = v.play(); if (pr && pr.catch) pr.catch(function () {}); }
      };
      v.loop = list.length < 2;
      v.addEventListener('ended', function () { load(i + 1); });
      v.addEventListener('timeupdate', function () { if (bar && v.duration) bar.style.width = (v.currentTime / v.duration * 100).toFixed(2) + '%'; });
      watch(phone, function (vis) {
        inV = vis;
        if (reduce) return;
        if (vis) { if (!started) { started = true; load(0); } else { var pr = v.play(); if (pr && pr.catch) pr.catch(function () {}); } }
        else if (!v.paused) v.pause();
      }, .25);

      var HEART = '<svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>';
      var THUMB = '<svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 10v12"/><path d="M15 5.88 14 10h5.83a2 2 0 0 1 1.92 2.56l-2.33 8A2 2 0 0 1 17.5 22H4a2 2 0 0 1-2-2v-8a2 2 0 0 1 2-2h2.76a2 2 0 0 0 1.79-1.11L12 2a3.13 3.13 0 0 1 3 3.88Z"/></svg>';
      var spawn = function () {
        if (!fx || fx.childElementCount > 14) return;
        var b = document.createElement('span'), heart = Math.random() < .45;
        b.className = 'vd-bub ' + (heart ? 'h' : 'l');
        b.innerHTML = heart ? HEART : THUMB;
        b.style.setProperty('--x', (Math.random() * 38).toFixed(1) + 'px');
        b.style.setProperty('--s', ((Math.random() * 2 - 1) * 18).toFixed(1) + 'px');
        b.style.setProperty('--rise', (-fx.clientHeight * (.72 + Math.random() * .28)).toFixed(0) + 'px');
        b.style.setProperty('--t', (2.4 + Math.random() * 1.2).toFixed(2) + 's');
        b.addEventListener('animationend', function () { b.remove(); });
        fx.appendChild(b);
      };
      if (!reduce) setInterval(function () { if (inV && !document.hidden && Math.random() < .8) spawn(); }, 380);
    })();
  }

})();
 