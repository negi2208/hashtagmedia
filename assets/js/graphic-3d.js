/* =====================================================================
   Hashtag Media — graphic-3d.js  (Graphic Design page only)
   Our designer: a cartoon boy built in three.js (r149, loaded by
   graphic.js only when the browser has WebGL) with flat toon colours and
   ink outlines, so he looks drawn. The tools he works in turn round his
   head on a tilted ring. graphic.js calls
     var s = GD3D(THREE, { canvas, images:[...], folders:[...], brand:{...}, tools:[...] })
   and on every frame
     s.frame({ turn, step, zoom, rise, mx, my, t })
   turn  0 → 1  the tool icons fade away, the camera goes round him to
                his back, and he raises his phone in both hands: we look
                at it over his shoulder (the phone says OUR WORK)
   step  0 → 2  the phone shows the folders, the Branding folder, the door
   zoom  0 → 1  the camera flies into the phone screen
   Everything is worked out from these numbers, so scrolling back works.
   ===================================================================== */
(function () {
  'use strict';

  window.GD3D = function (THREE, opt) {
    var V3 = THREE.Vector3;
    var clamp01 = function (v) { return v < 0 ? 0 : v > 1 ? 1 : v; };
    var lerp = function (a, b, t) { return a + (b - a) * t; };
    var smooth = function (a, b, v) { var t = clamp01((v - a) / (b - a)); return t * t * (3 - 2 * t); };
    var ease = function (t) { t = clamp01(t); return t < .5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2; };
    var nn = function (v, d) { return v != null ? v : d; };

    var T = opt.tune || {};
    // his colours (site theme: violet hoodie, cream strings with lime tips, pink cheeks)
    var COL = {
      ink: 0x211b36, skin: 0xf7b98a, hair: 0x2a2140, hood: nn(T.hood, 0x5b3cf2), hoodIn: 0x3d24c4,
      string: 0xf4efe6, tip: 0xd4f36b, blush: 0xff8ccf, phone: 0x2a2538
    };
    var FONT = opt.fonts || {};
    FONT.disp = FONT.disp || 'Anton, Impact, sans-serif';
    FONT.head = FONT.head || 'Geist, system-ui, sans-serif';
    FONT.mono = FONT.mono || '"Geist Mono", ui-monospace, monospace';
    FONT.serif = FONT.serif || '"Instrument Serif", Georgia, serif';

    /* ---------- renderer, camera, lights ---------- */
    var canvas = opt.canvas;
    var renderer = new THREE.WebGLRenderer({ canvas: canvas, alpha: true, antialias: true, powerPreference: 'high-performance' });
    renderer.setClearColor(0x000000, 0);
    var scene = new THREE.Scene();
    var FOV = 30;
    var cam = new THREE.PerspectiveCamera(FOV, 1, .03, 140);
    scene.add(cam);

    // the lights ride with the camera, so he is lit the same from every side
    scene.add(new THREE.HemisphereLight(0xfff6ee, 0x6a5aa8, .44));
    var lt = new THREE.Object3D(); lt.position.set(0, 0, -10); cam.add(lt);
    var key = new THREE.DirectionalLight(0xffffff, .62); key.position.set(-5, 6, 4); key.target = lt; cam.add(key);
    var rimV = new THREE.DirectionalLight(0x8b7bff, .7); rimV.position.set(10, 3, -22); rimV.target = lt; cam.add(rimV);
    var rimP = new THREE.DirectionalLight(0xff8ccf, .3); rimP.position.set(-10, -2, -22); rimP.target = lt; cam.add(rimP);

    /* ---------- toon materials: two flat tones (lit / shade), like a vector drawing ---------- */
    var mkGrad = function (v) {
      var d = new Uint8Array(v.length * 4);
      v.forEach(function (n, i) { d[i * 4] = d[i * 4 + 1] = d[i * 4 + 2] = n; d[i * 4 + 3] = 255; });
      var t = new THREE.DataTexture(d, v.length, 1, THREE.RGBAFormat);
      t.minFilter = t.magFilter = THREE.NearestFilter; t.generateMipmaps = false; t.needsUpdate = true;
      return t;
    };
    var grad = mkGrad([40, 40, 165, 255]), flat2 = mkGrad([nn(T.shade, 150), 255]);
    var toon = function (c, gm) { return new THREE.MeshToonMaterial({ color: c, gradientMap: gm || flat2 }); };
    var flat = function (c) { return new THREE.MeshBasicMaterial({ color: c }); };
    var M = {
      skin: toon(COL.skin), hair: toon(COL.hair), hood: toon(COL.hood), hoodIn: toon(COL.hoodIn), sleeve: toon(COL.hood),
      hand: toon(COL.skin), cuff: toon(COL.hoodIn), string: toon(COL.string), tip: toon(COL.tip),
      ink: flat(COL.ink), white: flat(0xffffff), phone: toon(COL.phone, grad)
    };
    M.blush = new THREE.MeshBasicMaterial({ color: COL.blush, transparent: true, opacity: .32, depthWrite: false });
    // the ink outline: each part drawn again a little bigger, inside out (same width in px at any distance)
    var olMat = new THREE.ShaderMaterial({
      uniforms: { w: { value: .003 }, c: { value: new THREE.Color(COL.ink) } },
      vertexShader: 'uniform float w;\nvoid main() {\n  vec4 mv = modelViewMatrix * vec4(position, 1.0);\n  vec3 n = normalize(normalMatrix * normal);\n  mv.xyz += n * w * max(-mv.z, .1);\n  gl_Position = projectionMatrix * mv;\n}',
      fragmentShader: 'uniform vec3 c;\nvoid main() { gl_FragColor = vec4(c, 1.0); }',
      side: THREE.BackSide
    });

    /* ---------- canvas helpers ---------- */
    var mkCanvas = function (w, h) { var c = document.createElement('canvas'); c.width = w; c.height = h; return c; };
    var rr = function (x, X, y, w, h, r) {           // rounded rectangle path
      x.beginPath(); x.moveTo(X + r, y); x.arcTo(X + w, y, X + w, y + h, r); x.arcTo(X + w, y + h, X, y + h, r);
      x.arcTo(X, y + h, X, y, r); x.arcTo(X, y, X + w, y, r); x.closePath();
    };
    var cover = function (x, img, X, Y, w, h) {       // draw an image like object-fit:cover
      if (!img || !img.width) { x.fillStyle = '#2b2346'; x.fillRect(X, Y, w, h); return; }
      var s = Math.max(w / img.width, h / img.height), iw = w / s, ih = h / s;
      x.drawImage(img, (img.width - iw) / 2, (img.height - ih) / 2, iw, ih, X, Y, w, h);
    };

    var root = new THREE.Group();
    scene.add(root);

    /* =================================================================
       THE DESIGNER — a cartoon boy, his head (about HEAD units tall)
       centred on the origin, facing +z (his right hand is on -x)
       ================================================================= */
    var HEAD = 2.3;
    var man = new THREE.Group(); root.add(man);
    var Yax = new V3(0, 1, 0), tv = new V3();
    var part = function (geo, mat, parent, ol) {      // a mesh with its outline (a child, so it moves with it)
      var m = new THREE.Mesh(geo, mat); parent.add(m);
      if (ol !== false) m.add(new THREE.Mesh(geo, olMat));
      return m;
    };
    var place = function (m, a, b) {                  // a capsule from a to b
      m.position.copy(a).add(b).multiplyScalar(.5);
      tv.copy(b).sub(a).normalize();
      m.quaternion.setFromUnitVectors(Yax, tv);
    };
    var span = function (m, a, b, r) {                // a capsule (radius r, length 1) stretched from a to b
      place(m, a, b); m.scale.set(1, Math.max(.01, a.distanceTo(b)) / (1 + 2 * r), 1);
    };
    var ball = new THREE.SphereGeometry(1, 32, 22);
    var egg = function (mat, parent, s, p, r, ol) {   // a squashed ball
      var m = part(ball, mat, parent, ol);
      m.scale.set(s[0], s[1], s[2]); m.position.set(p[0], p[1], p[2]);
      if (r) m.rotation.set(r[0], r[1], r[2]);
      return m;
    };

    // body: hoodie (a turned profile), neck, hood round the neck and down his back
    var body = new THREE.Group(); man.add(body);
    var prof = [[0, -6.6], [1.2, -6.6], [1.23, -4.8], [1.29, -3.7], [1.33, -2.8], [1.3, -2.15], [1.17, -1.78], [.9, -1.5], [.46, -1.33], [0, -1.3]]
      .map(function (p) { return new THREE.Vector2(p[0], p[1]); });
    var torso = part(new THREE.LatheGeometry(prof, 44), M.hood, body);
    torso.scale.z = .74; torso.position.z = -.12;
    part(new THREE.CylinderGeometry(.33, .37, 1, 28), M.skin, body).position.set(0, -1.17, -.08);
    var collar = part(new THREE.TorusGeometry(.52, .15, 14, 40), M.hood, body);
    collar.position.set(0, -1.33, -.1); collar.rotation.set(Math.PI / 2 - .08, 0, 0); collar.scale.set(1.1, 1, 1);
    egg(M.hoodIn, body, [.36, .1, .2], [0, -1.36, .4], [.25, 0, 0], false);       // the hood's dark inside at the front
    var hoodBack = egg(M.hood, body, [.72, .58, .2], [0, -1.92, -.84], [.42, 0, 0]);
    [-1, 1].forEach(function (sd) {                   // drawstrings with lime tips
      var s = part(new THREE.CylinderGeometry(.032, .032, .66, 8), M.string, body, false);
      s.position.set(sd * .2, -1.86, .82); s.rotation.set(-.2, 0, sd * .05);
      part(new THREE.CapsuleGeometry(.045, .1, 4, 8), M.tip, body, false).position.set(sd * .2 + sd * .01, -2.24, .9);
    });

    // head: on a pivot at the top of his neck, so he can nod and turn
    var neckP = new THREE.Group(); neckP.position.set(0, -.8, -.05); man.add(neckP);
    var head = new THREE.Group(); head.position.set(0, .8, .05); neckP.add(head);
    var headG = new THREE.SphereGeometry(1, 52, 38);
    (function () {                                    // a rounder cheek, a softer narrower chin
      var p = headG.attributes.position, n = headG.attributes.normal;
      for (var i = 0; i < p.count; i++) {
        var x = p.getX(i), y = p.getY(i), z = p.getZ(i), k = y < 0 ? 1 - .15 * Math.pow(-y, 1.7) : 1;
        p.setXYZ(i, x * .96 * k, y * 1.04, z * .98 * k);
        tv.set(x / (.96 * k), y / 1.04, z / (.98 * k)).normalize(); n.setXYZ(i, tv.x, tv.y, tv.z);
      }
    })();
    part(headG, M.skin, head);
    [-1, 1].forEach(function (sd) {
      egg(M.skin, head, [.16, .26, .12], [sd * .93, -.04, -.04], [0, 0, -sd * .12]);             // ears
      egg(M.ink, head, [.1, .15, .06], [sd * .33, .02, .9], null, false);                         // eyes
      egg(M.white, head, [.032, .032, .02], [sd * .33 + .035, .08, .96], null, false);           // the shine in them
      var br = part(new THREE.CapsuleGeometry(.038, .2, 4, 8), M.ink, head, false);              // brows
      br.position.set(sd * .34, .31, .9); br.rotation.set(-.2, sd * .2, Math.PI / 2 + sd * .1);
      var bl = new THREE.Mesh(new THREE.CircleGeometry(.14, 24), M.blush);                       // cheeks
      bl.position.set(sd * .56, -.27, .79); bl.lookAt(sd * 1.3, -.5, 2.2); head.add(bl);
    });
    var eyes = head.children.filter(function (c) { return c.material === M.ink && c.geometry === ball; });
    egg(M.skin, head, [.1, .09, .1], [0, -.16, .97]);                                             // nose
    var mouth = part(new THREE.TorusGeometry(.15, .032, 8, 24, Math.PI), M.ink, head, false);
    mouth.position.set(0, -.39, .91); mouth.rotation.set(-.25, 0, Math.PI);
    // hair: a cap over the back and the top, a swoop at the front, a little tuft
    var hairG = new THREE.SphereGeometry(1, 52, 38);
    var hair = part(hairG, M.hair, head);
    hair.scale.set(1.02, 1.06, 1.06); hair.position.set(0, .1, -.15); hair.rotation.x = -.2;
    // the fringe: a row of tufts swept to one side, so the hairline is not a straight cap edge
    [[-.66, .5, .56, .27, .17, .6], [-.36, .64, .72, .32, .19, .42], [-.02, .7, .78, .34, .2, .2], [.33, .66, .74, .32, .19, .02], [.64, .5, .58, .26, .17, -.22]]
      .forEach(function (f) { egg(M.hair, head, [f[3], f[4], .26], [f[0], f[1], f[2]], [-.5, 0, f[5]]); });
    egg(M.hair, head, [.44, .18, .38], [.05, .95, .44], [-.6, 0, -.25]);                          // the quiff on top
    // and a few tufts at the back of his neck (seen when we look over his shoulder)
    [[-.4, -.36, -.76, .5], [0, -.44, -.84, 0], [.4, -.36, -.76, -.5]].forEach(function (f) { egg(M.hair, head, [.3, .22, .16], [f[0], f[1], f[2]], [.5, 0, f[3]]); });
    [-1, 1].forEach(function (sd) { egg(M.hair, head, [.13, .3, .2], [sd * .86, .24, .12], [0, 0, sd * .1]); });   // sideburns

    // a soft violet glow behind his head (always turned to the camera)
    var glowC = mkCanvas(256, 256), gx = glowC.getContext('2d'), gg = gx.createRadialGradient(128, 128, 0, 128, 128, 128);
    gg.addColorStop(0, 'rgba(124,92,255,.5)'); gg.addColorStop(.45, 'rgba(98,64,240,.2)'); gg.addColorStop(1, 'rgba(82,51,238,0)');
    gx.fillStyle = gg; gx.fillRect(0, 0, 256, 256);
    var glowMat = new THREE.MeshBasicMaterial({ map: new THREE.CanvasTexture(glowC), transparent: true, depthWrite: false });
    var glow = new THREE.Mesh(new THREE.PlaneGeometry(8.5, 8.5), glowMat);
    glow.renderOrder = -1; root.add(glow);

    /* =================================================================
       THE TOOLS — just their app icons (small thick tiles) going round
       his head on a tilted ring: the back of the ring passes behind him
       (above his hair), the front passes under his chin.
       ================================================================= */
    var TOOLS = opt.tools || [];                      // [{k, name, abbr, bg, fg}]
    var ring = new THREE.Group(); root.add(ring);
    var IC = nn(T.ic, .82), ICD = .1;                 // icon size and thickness (world units)
    var drawFace = function (x, t, s) {               // the icon's face, edge to edge
      x.save();
      if (t.bg === 'canva') {
        var cg = x.createLinearGradient(0, 0, s, s); cg.addColorStop(0, '#00c4cc'); cg.addColorStop(1, '#7d2ae8');
        x.fillStyle = cg; x.fillRect(0, 0, s, s);
        x.fillStyle = '#fff'; x.font = 'italic 400 ' + (s * .7) + 'px ' + FONT.serif; x.textAlign = 'center'; x.textBaseline = 'middle';
        x.fillText(t.abbr || 'C', s / 2, s * .55);
      } else {
        x.fillStyle = t.k === 'figma' ? '#1e1e1e' : t.bg; x.fillRect(0, 0, s, s);
        if (t.k === 'figma') {                         // the five shapes
          var u = s * .42 / 38, ox = s / 2 - 19 * u, oy = s / 2 - 28.5 * u, r = 9.5 * u;
          var half = function (c, cx, cy, a0, rx) {   // a half circle + the square next to it
            x.fillStyle = c; x.beginPath(); x.arc(ox + cx * u, oy + cy * u, r, a0, a0 + Math.PI); x.fill();
            x.fillRect(ox + rx * u, oy + (cy - 9.5) * u, 9.5 * u, 19 * u);
          };
          half('#f24e1e', 9.5, 9.5, Math.PI / 2, 9.5);
          half('#ff7262', 28.5, 9.5, -Math.PI / 2, 19);
          half('#a259ff', 9.5, 28.5, Math.PI / 2, 9.5);
          x.fillStyle = '#1abcfe'; x.beginPath(); x.arc(ox + 28.5 * u, oy + 28.5 * u, r, 0, 7); x.fill();
          x.fillStyle = '#0acf83'; x.beginPath(); x.arc(ox + 9.5 * u, oy + 47.5 * u, r, 0, 7); x.fill();
          x.fillRect(ox + 9.5 * u, oy + 38 * u, 9.5 * u, 9.5 * u);
        } else {
          x.fillStyle = t.fg; x.textAlign = 'center'; x.textBaseline = 'middle';
          x.font = '700 ' + (s * ((t.abbr || '').length > 2 ? .36 : .44)) + 'px ' + FONT.head;
          x.fillText(t.abbr || '', s / 2, s * .53);
          x.strokeStyle = t.fg; x.globalAlpha = .9; x.lineWidth = s * .035;   // the thin frame Adobe icons have
          rr(x, s * .085, s * .085, s * .83, s * .83, s * .14); x.stroke(); x.globalAlpha = 1;
        }
      }
      var sh = x.createLinearGradient(0, 0, s * .6, s);        // a little gloss
      sh.addColorStop(0, 'rgba(255,255,255,.22)'); sh.addColorStop(.5, 'rgba(255,255,255,0)');
      x.fillStyle = sh; x.fillRect(0, 0, s, s);
      x.restore();
    };
    var edgeCol = function (t) {                      // the icon's side: a lighter shade of its colour
      if (t.bg === 'canva') return new THREE.Color('#4f7fe0');
      if (t.k === 'figma') return new THREE.Color('#3d3a4c');
      return new THREE.Color(t.fg).lerp(new THREE.Color(t.bg), .55);
    };
    var iconGeo = function (round) {                  // a thick rounded tile (Canva: a thick disc)
      var s = new THREE.Shape(), h = IC / 2 - .015;
      if (round) s.absarc(0, 0, h, 0, Math.PI * 2, false);
      else {
        var r = IC * .23;
        s.moveTo(-h + r, -h); s.lineTo(h - r, -h); s.quadraticCurveTo(h, -h, h, -h + r); s.lineTo(h, h - r);
        s.quadraticCurveTo(h, h, h - r, h); s.lineTo(-h + r, h); s.quadraticCurveTo(-h, h, -h, h - r);
        s.lineTo(-h, -h + r); s.quadraticCurveTo(-h, -h, -h + r, -h);
      }
      var geo = new THREE.ExtrudeGeometry(s, { depth: ICD - .03, bevelEnabled: true, bevelThickness: .015, bevelSize: .015, bevelSegments: 2, curveSegments: 14 });
      geo.translate(0, 0, -(ICD - .03) / 2);
      var p = geo.attributes.position, uv = geo.attributes.uv, cap = geo.groups[0];
      for (var i = cap.start; i < cap.start + cap.count; i++) uv.setXY(i, p.getX(i) / IC + .5, p.getY(i) / IC + .5);
      return geo;
    };
    var sqGeo = iconGeo(false), rdGeo = iconGeo(true);
    var cards = TOOLS.map(function (t, i) {
      var cc = mkCanvas(256, 256), tx = new THREE.CanvasTexture(cc);
      tx.anisotropy = 4;
      var face = new THREE.MeshBasicMaterial({ map: tx, transparent: true });
      var edge = edgeCol(t), side = new THREE.MeshBasicMaterial({ color: edge.clone(), transparent: true });
      var cm = new THREE.Mesh(t.bg === 'canva' ? rdGeo : sqGeo, [face, side]);
      cm.renderOrder = 2;
      root.add(cm);
      drawFace(cc.getContext('2d'), t, 256);
      return { m: cm, c: cc, tx: tx, t: t, face: face, side: side, edge: edge, ph: i * 1.7 };
    });
    // the orbit itself, as a dotted line (the dots behind him are hidden by him)
    var NDOT = 150, dp = new Float32Array(NDOT * 3);
    var dotGeo = new THREE.BufferGeometry(); dotGeo.setAttribute('position', new THREE.BufferAttribute(dp, 3));
    var dotMat = new THREE.PointsMaterial({ color: 0xd4f36b, size: 2.6, sizeAttenuation: false, transparent: true, opacity: .55, depthWrite: false });
    var dots = new THREE.Points(dotGeo, dotMat); dots.renderOrder = 2; ring.add(dots);
    var RING = { R: nn(T.rr, 2.55), tilt: nn(T.rt, .56), roll: nn(T.rz, -.1), y: nn(T.ry, -.04) };
    var setDots = function (R) {
      for (var i = 0; i < NDOT; i++) { var a = i / NDOT * Math.PI * 2; dp[i * 3] = Math.cos(a) * R; dp[i * 3 + 1] = 0; dp[i * 3 + 2] = Math.sin(a) * R; }
      dotGeo.attributes.position.needsUpdate = true;
    };
    setDots(RING.R);

    /* =================================================================
       THE PHONE (phone space: x across the screen, y up the screen,
       z out of the screen — towards his face)
       ================================================================= */
    var PW = .82, PH = 1.68, PD = .09, SW = .76, SH = 1.6;
    var phone = new THREE.Group(); root.add(phone);
    var rshape = function (w, h, r) {
      var s = new THREE.Shape(), x = -w / 2, y = -h / 2;
      s.moveTo(x + r, y); s.lineTo(x + w - r, y); s.quadraticCurveTo(x + w, y, x + w, y + r); s.lineTo(x + w, y + h - r);
      s.quadraticCurveTo(x + w, y + h, x + w - r, y + h); s.lineTo(x + r, y + h); s.quadraticCurveTo(x, y + h, x, y + h - r);
      s.lineTo(x, y + r); s.quadraticCurveTo(x, y, x + r, y); return s;
    };
    var bodyGeo = new THREE.ExtrudeGeometry(rshape(PW - .04, PH - .04, .12), { depth: PD - .04, bevelEnabled: true, bevelThickness: .02, bevelSize: .02, bevelSegments: 3, curveSegments: 10 });
    bodyGeo.translate(0, 0, -PD / 2 + .02);
    var pBody = new THREE.Mesh(bodyGeo, M.phone); phone.add(pBody);
    var pOl = new THREE.Mesh(bodyGeo, new THREE.MeshBasicMaterial({ color: COL.ink, side: THREE.BackSide }));
    pOl.scale.set(1 + .05 / PW, 1 + .05 / PH, 1.5); phone.add(pOl);
    var scrGeo = new THREE.ShapeGeometry(rshape(SW, SH, .09), 10);
    (function () {                                   // uv 0..1 over the screen
      var p = scrGeo.attributes.position, uv = scrGeo.attributes.uv;
      for (var i = 0; i < p.count; i++) uv.setXY(i, p.getX(i) / SW + .5, p.getY(i) / SH + .5);
    })();
    var scrCanvas = mkCanvas(624, 1312), scrTex = new THREE.CanvasTexture(scrCanvas);
    scrTex.anisotropy = 8;
    var scr = new THREE.Mesh(scrGeo, new THREE.MeshBasicMaterial({ map: scrTex }));
    scr.position.z = PD / 2 + .002; phone.add(scr);
    var btn = new THREE.Mesh(new THREE.BoxGeometry(.03, .22, .04), M.phone); btn.position.set(PW / 2 + .005, .36, 0); phone.add(btn);

    /* ---------- his hands: each one a group with its origin at the wrist.
       Held, a hand's axes are the phone's axes (the palm behind the phone,
       the fingers round its back, the thumb on the front edge); at rest it
       hangs along his forearm. ---------- */
    var HANDS = [-1, 1].map(function (sd) {          // sd: -1 his right hand (the phone's +x edge), +1 his left
      var e = -sd, dy = sd > 0 ? -.2 : 0;             // e: which phone edge (+1 = +x)
      var W = new V3(e * .5, -.62 + dy, .02);         // the wrist, in phone space
      var h = new THREE.Group(); root.add(h);
      var at = function (x, y, z) { return new V3(e * x, y + dy, z).sub(W); };
      var palm = part(ball, M.hand, h); palm.scale.set(.19, .3, .13); palm.position.copy(at(.38, -.3, -.13)); palm.rotation.z = e * .12;
      [-.06, -.24, -.42].forEach(function (y, i) {    // fingers round the back
        var f = part(new THREE.CapsuleGeometry(.085 - i * .006, 1, 5, 10), M.hand, h);
        span(f, at(.4, y, -.15), at(.06, y - .03, -.11), .085 - i * .006);
      });
      var th = part(new THREE.CapsuleGeometry(.082, 1, 5, 10), M.hand, h);   // thumb over the front edge
      span(th, at(.5, -.46, -.02), at(.33, -.22, .085), .082);
      return { sd: sd, W: W, g: h, q: new THREE.Quaternion(), p: new V3() };
    });

    // his arms (in his own space): upper arm, elbow, forearm and cuff, as hoodie sleeves
    var cuffG = new THREE.TorusGeometry(.2, .075, 8, 22);
    var ARMS = HANDS.map(function (hd) {
      var up = part(new THREE.CapsuleGeometry(.3, 1, 8, 18), M.sleeve, man);
      var fo = part(new THREE.CapsuleGeometry(.26, 1, 8, 18), M.sleeve, man);
      var el = part(new THREE.SphereGeometry(.29, 18, 12), M.sleeve, man, false);
      var cf = part(cuffG, M.cuff, man);
      return { hd: hd, up: up, fo: fo, el: el, cf: cf, S: new V3(hd.sd * 1.1, -1.92, -.1) };
    });
    var L1 = nn(T.l1, 2), L2 = nn(T.l2, 1.85);
    /* =================================================================
       THE PHONE SCREEN — three views, slid like an app
       ================================================================= */
    var folders = opt.folders || [];                 // [{name, color, count, thumbs:[i,i]}]
    var brand = opt.brand || { name: 'Branding', items: [] };   // items: [{img, title, what}]
    var view = { cur: 0, from: 0, t0: 0, a: 1, fade: 1, dirty: true };
    var drawScreen = function () {
      var c = scrCanvas, x = c.getContext('2d'), w = c.width, h = c.height, U = w / 45.8;
      x.save();
      var bg = x.createLinearGradient(0, 0, 0, h); bg.addColorStop(0, '#1f1938'); bg.addColorStop(1, '#100d1c');
      x.fillStyle = bg; x.fillRect(0, 0, w, h);
      var drawView = function (n, dx, al) {
        if (al <= 0) return;
        x.save(); x.globalAlpha = al; x.translate(dx * w, 0);
        if (n === 0) viewFolders(x, w, h, U);
        else if (n === 1) viewBrand(x, w, h, U);
        else viewDoor(x, w, h, U);
        x.restore();
      };
      var a = view.a;                                 // 0 → 1 slide from view.from to view.cur
      if (a >= 1 || view.from === view.cur) drawView(view.cur, 0, 1);
      else {
        var fw = view.cur > view.from ? 1 : -1, e = 1 - Math.pow(1 - a, 3);
        drawView(view.from, -fw * .3 * e, 1 - e);
        drawView(view.cur, fw * .4 * (1 - e), e);
      }
      // status bar + notch
      x.globalAlpha = 1;
      x.fillStyle = '#fff'; x.font = '600 ' + (1.7 * U) + 'px ' + FONT.head; x.textBaseline = 'middle';
      x.fillText('9:41', 6 * U, 3.1 * U);
      [[0, .7], [1.4, 1], [2.8, 1.4]].forEach(function (b) { x.fillRect(w - 9.4 * U + b[0] * U, 3.8 * U - b[1] * U, .9 * U, b[1] * U); });
      x.fillStyle = '#05040a'; rr(x, w * .36, 1.6 * U, w * .28, 3.4 * U, 1.7 * U); x.fill();
      x.restore();
      scrTex.needsUpdate = true;
    };
    var viewFolders = function (x, w, h, U) {
      var L = 3.8 * U, y = 8 * U;
      x.textBaseline = 'alphabetic';
      x.fillStyle = '#d4f36b'; x.font = '600 ' + (1.6 * U) + 'px ' + FONT.mono;
      spaced(x, 'HASHTAG STUDIO', L, y + 1.3 * U, .12 * 1.6 * U);
      x.fillStyle = '#fff'; x.font = (5.6 * U) + 'px ' + FONT.disp; x.fillText('OUR WORK', L, y + 7.6 * U);
      y += 9.6 * U;
      x.fillStyle = 'rgba(255,255,255,.08)'; rr(x, L, y, w - 2 * L, 4.5 * U, 2.25 * U); x.fill();
      x.strokeStyle = '#b9b2d6'; x.lineWidth = .28 * U; x.beginPath(); x.arc(L + 2.7 * U, y + 2.1 * U, .7 * U, 0, 7); x.stroke();
      x.beginPath(); x.moveTo(L + 3.2 * U, y + 2.6 * U); x.lineTo(L + 3.7 * U, y + 3.1 * U); x.stroke();
      x.fillStyle = '#b9b2d6'; x.font = '400 ' + (1.7 * U) + 'px ' + FONT.head; x.fillText('Search a project', L + 4.6 * U, y + 2.85 * U);
      y += 4.5 * U + 3.9 * U;
      var cw = (w - 2 * L - 2 * U) / 2;
      folders.forEach(function (f, i) {
        var X = L + (i % 2) * (cw + 2 * U), Y = y + Math.floor(i / 2) * (9.6 * U + 6.2 * U);
        var fh = 9.6 * U, dark = mix(f.color, '#17122b', .45);
        x.fillStyle = dark; rr(x, X, Y, cw, fh, 1.2 * U); x.fill();
        rr(x, X, Y - 1.1 * U, cw * .42, 2.4 * U, 1 * U); x.fill();
        (f.thumbs || []).slice(0, 2).forEach(function (ti, j) {
          var im = imgs[ti]; x.save();
          var tw = cw * .7, tH = tw * .625;
          x.translate(X + cw * (.12 + j * .1) + tw / 2, Y + (.6 + j * .8) * U + tH / 2); x.rotate((j ? 6 : -5) * Math.PI / 180);
          x.shadowColor = 'rgba(0,0,0,.4)'; x.shadowBlur = .6 * U; x.shadowOffsetY = .2 * U;
          rr(x, -tw / 2, -tH / 2, tw, tH, .6 * U); x.fillStyle = '#2b2346'; x.fill(); x.shadowColor = 'transparent';
          x.clip(); cover(x, im, -tw / 2, -tH / 2, tw, tH); x.restore();
        });
        var g = x.createLinearGradient(0, Y + fh * .36, 0, Y + fh);
        g.addColorStop(0, f.color); g.addColorStop(1, mix(f.color, '#17122b', .22));
        x.fillStyle = g; rr(x, X, Y + fh * .36, cw, fh * .64, 1.2 * U); x.fill();
        if (i === 0) { x.strokeStyle = '#f4efe6'; x.lineWidth = .45 * U; rr(x, X - .25 * U, Y - .25 * U, cw + .5 * U, fh + .5 * U, 1.4 * U); x.stroke(); }
        x.fillStyle = '#fff'; x.font = '600 ' + (1.75 * U) + 'px ' + FONT.head; x.fillText(f.name, X, Y + fh + 2.6 * U);
        x.fillStyle = '#a59fc4'; x.font = '400 ' + (1.45 * U) + 'px ' + FONT.head; x.fillText(f.count + ' projects', X, Y + fh + 4.6 * U);
      });
    };
    var viewBrand = function (x, w, h, U) {
      var L = 3.8 * U, y = 8 * U;
      x.textBaseline = 'alphabetic';
      x.fillStyle = '#d4f36b'; x.font = '500 ' + (1.7 * U) + 'px ' + FONT.head; x.fillText('‹ Our work', L, y + 1.4 * U);
      x.fillStyle = '#fff'; x.font = (5.6 * U) + 'px ' + FONT.disp; x.fillText(brand.name.toUpperCase(), L, y + 7.8 * U);
      y += 11.2 * U;
      var iw = w - 2 * L, ih = iw * .625;
      brand.items.forEach(function (it) {
        x.save(); rr(x, L, y, iw, ih, 1.4 * U); x.clip(); cover(x, imgs[it.img], L, y, iw, ih); x.restore();
        x.fillStyle = '#fff'; x.font = '600 ' + (1.9 * U) + 'px ' + FONT.head; x.fillText(it.title, L, y + ih + 2.7 * U);
        x.fillStyle = '#a59fc4'; x.font = '400 ' + (1.5 * U) + 'px ' + FONT.head; x.fillText(it.what, L, y + ih + 4.8 * U);
        y += ih + 7.6 * U;
      });
    };
    var viewDoor = function (x, w, h, U) {
      x.fillStyle = '#17122b'; x.fillRect(0, 0, w, h);
      // the same floor grid as the wall inside
      x.save(); x.strokeStyle = 'rgba(244,239,230,.17)'; x.lineWidth = .14 * U;
      var hz = h * .58, vx = w / 2;
      for (var k = -14; k <= 14; k++) { x.beginPath(); x.moveTo(vx + k * 1.2 * U, hz); x.lineTo(vx + k * 9 * U, h); x.stroke(); }
      for (var j = 0; j < 12; j++) { var yy = hz + (h - hz) * Math.pow(j / 11, 1.9); x.globalAlpha = .25 + .75 * j / 11; x.beginPath(); x.moveTo(0, yy); x.lineTo(w, yy); x.stroke(); }
      x.restore();
      var gl = x.createRadialGradient(vx, h * .46, 0, vx, h * .46, w * .7);
      gl.addColorStop(0, 'rgba(82,51,238,.22)'); gl.addColorStop(1, 'rgba(82,51,238,0)'); x.fillStyle = gl; x.fillRect(0, 0, w, h);
      x.globalAlpha *= view.fade;
      x.textAlign = 'center'; x.textBaseline = 'alphabetic';
      x.fillStyle = '#fff'; x.font = (6.4 * U) + 'px ' + FONT.disp; x.fillText('OUR WORK', vx, h * .44);
      x.fillStyle = '#d4f36b'; x.font = '500 ' + (1.5 * U) + 'px ' + FONT.mono; spacedC(x, 'SCROLL TO STEP INSIDE', vx, h * .44 + 3.6 * U, .12 * 1.5 * U);
      x.textAlign = 'left';
    };
    var spaced = function (x, s, X, Y, ls) { for (var i = 0; i < s.length; i++) { x.fillText(s[i], X, Y); X += x.measureText(s[i]).width + ls; } };
    var spacedC = function (x, s, cx, Y, ls) {
      var tw = 0, i; for (i = 0; i < s.length; i++) tw += x.measureText(s[i]).width + ls; tw -= ls;
      x.textAlign = 'left'; spaced(x, s, cx - tw / 2, Y, ls); x.textAlign = 'center';
    };
    var mix = function (a, b, t) {
      var pa = parseInt(a.slice(1), 16), pb = parseInt(b.slice(1), 16);
      var r = Math.round(lerp(pa >> 16, pb >> 16, t)), g = Math.round(lerp(pa >> 8 & 255, pb >> 8 & 255, t)), bl = Math.round(lerp(pa & 255, pb & 255, t));
      return 'rgb(' + r + ',' + g + ',' + bl + ')';
    };

    /* ---------- load the pictures ---------- */
    var imgs = [];
    var loadImg = function (src) {
      return new Promise(function (res) {
        if (!src) { res(null); return; }
        var im = new Image(); im.decoding = 'async';
        im.onload = function () { res(im); };
        im.onerror = function () { res(null); };
        im.src = src;
      });
    };
    var loaded = Promise.all((opt.images || []).map(function (src, i) {
      return loadImg(src).then(function (im) { if (im) imgs[i] = im; });
    })).then(function () { view.dirty = true; });
    var fontsReady = (document.fonts && document.fonts.load) ? Promise.all([
      document.fonts.load('400 40px Anton'), document.fonts.load('600 20px Geist'), document.fonts.load('400 20px Geist'),
      document.fonts.load('500 20px "Geist Mono"'), document.fonts.load('italic 400 40px "Instrument Serif"')
    ]).catch(function () {}).then(function () {
      view.dirty = true;
      cards.forEach(function (c) { drawFace(c.c.getContext('2d'), c.t, 256); c.tx.needsUpdate = true; });
    }) : Promise.resolve();

    /* =================================================================
       POSES AND CAMERA
       ================================================================= */
    var g = { W: 1, H: 1, mob: false, por: false };
    var st = { turn: 0, step: 0, zoom: 0, rise: 1, mx: 0, my: 0, t: 0 };
    var basis = function (X, Y, Z) { return new THREE.Quaternion().setFromRotationMatrix(new THREE.Matrix4().makeBasis(X, Y, Z)); };
    var frameHero = function () {
      var asp = g.W / g.H, fit = function (w) { return Math.min(30, Math.max(14, w / (2 * Math.tan(FOV * Math.PI / 360) * asp))); };
      // phones: he starts low (under the words) and rises as they scroll away
      var rise = st.rise == null ? 1 : ease(clamp01(st.rise));
      if (g.mob) return { L: new V3(0, -.5, 0), D: fit(nn(T.mw, 7.9)), sx: 0, sy: lerp(nn(T.msy0, .42), nn(T.msy, .1), rise) };
      if (g.por) return { L: new V3(0, -.5, 0), D: fit(nn(T.pw, 8.8)), sx: 0, sy: nn(T.psy, .2) };
      var tall = g.H / g.W > .62;
      return { L: new V3(0, -.5, 0), D: nn(T.hD, tall ? 14.5 : 13.2), sx: nn(T.hsx, g.W < 1200 ? .23 : .21), sy: nn(T.hsy, tall ? .05 : .02) };
    };
    // the end of the turn: we look over his right shoulder at the phone in his hands
    var frameStep = function () {
      var dir = new V3().fromArray(T.sdir || [-.55, .26, -.8]).normalize();   // from the phone back to the camera
      if (g.mob) return { dir: dir, D: T.sDm || 14, fov: T.sfovm || 16, sx: nn(T.smx, 0), sy: nn(T.smsy, .2) };
      if (g.por) return { dir: dir, D: T.sDp || 13, fov: T.sfovp || 20, sx: nn(T.psx, .1), sy: nn(T.pssy, -.16) };
      return { dir: dir, D: T.sD || 10.5, fov: T.sfov || 20, sx: nn(T.ssx, .14), sy: nn(T.ssy, .02) };
    };
    var PU = {}, PL = {};
    var poses = function () {
      // up: in front of his chest, the screen to the camera (and to his eyes)
      var n = frameStep().dir;
      PU.p = new V3().fromArray(T.P || [-.62, -1.05, 1.9]);
      var X = new V3().crossVectors(Yax, n).normalize(), Y = new V3().crossVectors(n, X);
      PU.q = basis(X, Y, n).multiply(new THREE.Quaternion().setFromAxisAngle(new V3(0, 0, 1), nn(T.ptilt, -.05)));
      // low: in both hands in front of his tummy, the screen tipped up to his face
      PL.p = new V3().fromArray(T.PL || [-.22, -4.15, 1.62]);
      var Z = new V3(.05, 1, -.3).normalize(), Y2 = new V3(0, 0, 1).sub(Z.clone().multiplyScalar(Z.z)).normalize();
      PL.q = basis(new V3().crossVectors(Y2, Z), Y2, Z);
    };
    poses();

    var cpos = new V3(), clook = new V3(), cup = new V3(0, 1, 0), qb = new THREE.Quaternion();
    var aE = new V3(), aW = new V3(), aD = new V3(), aP = new V3(), aS = new V3(), hv = new V3();
    // dimming: his colours go darker once the phone is up (the phone is what we look at)
    var DIM = [
      [M.skin, COL.skin, .42], [M.hair, COL.hair, .5], [M.hood, COL.hood, .34], [M.hoodIn, COL.hoodIn, .34],
      [M.string, COL.string, .42], [M.tip, COL.tip, .42], [M.sleeve, COL.hood, .46], [M.cuff, COL.hoodIn, .6], [M.hand, COL.skin, .82]
    ];
    var lastDim = -1, lastDark = 1, LIT = nn(T.lit, .8);                // his colours sit a little under full light, so they keep their tone

    var frame = function (s) {
      st = s;
      var u = clamp01(s.turn), z = clamp01(s.zoom), t = s.t || 0;
      var H0 = frameHero(), S0 = frameStep();

      /* --- he raises the phone: from low in his hands (screen up to his face)
             to up in front of his chest, the screen to the camera --- */
      var lift = ease(smooth(nn(T.lf0, .22), nn(T.lf1, .8), u));
      phone.position.copy(PL.p).lerp(PU.p, lift);
      phone.position.z += Math.sin(lift * Math.PI) * .3;
      phone.quaternion.copy(PL.q).slerp(PU.q, lift);
      phone.updateMatrixWorld(true);

      /* --- camera: in front of him → round his right side → over his right
             shoulder at the phone → into the screen --- */
      var PC = phone.localToWorld(new V3(0, 0, 0));
      var nW = new V3(0, 0, 1).applyQuaternion(phone.getWorldQuaternion(qb));
      var oa = ease(smooth(nn(T.oa0, .04), .86, u)), ia = ease(smooth(.18, 1, u));
      var az1 = Math.atan2(S0.dir.x, S0.dir.z), el1 = Math.asin(S0.dir.y);
      var az = lerp(0, az1, oa), el = lerp(0, el1, oa) + Math.sin(oa * Math.PI) * nn(T.arc, .1);
      var piv = H0.L.clone().lerp(PU.p, ia), D = lerp(H0.D, S0.D, ia);
      fovNow = lerp(FOV, S0.fov, ia);
      cpos.set(Math.sin(az) * Math.cos(el), Math.sin(el), Math.cos(az) * Math.cos(el)).multiplyScalar(D).add(piv);
      clook.copy(piv);
      var sx = lerp(H0.sx, S0.sx, ia), sy = lerp(H0.sy, S0.sy, ia);
      cup.set(0, 1, 0);
      if (u >= 1) cpos.add(S0.dir.clone().multiplyScalar(-.35 * clamp01(s.step / 2)));   // a slow drift while the steps change
      if (z > 0) {                                    // fly into the screen
        var zz = ease(z);
        var sUp = new V3(0, 1, 0).applyQuaternion(phone.getWorldQuaternion(qb));
        var fov = fovNow * Math.PI / 180, asp = cam.aspect;
        var dEnd = Math.min(SH, SW / asp) / (2 * Math.tan(fov / 2)) * .86;
        cpos.lerp(PC.clone().add(nW.clone().multiplyScalar(dEnd)), zz);
        clook.lerp(PC, smooth(0, .5, z));
        cup.lerp(sUp, smooth(0, .7, z)).normalize();
        sx = lerp(sx, 0, smooth(0, .6, z)); sy = lerp(sy, 0, smooth(0, .6, z));
      }
      cam.position.copy(cpos); cam.up.copy(cup); cam.lookAt(clook);
      setProj(sx, sy);
      cam.updateMatrixWorld();
      olMat.uniforms.w.value = nn(T.olpx, g.W < 720 ? 1.8 : 2.3) * 2 * Math.tan(fovNow * Math.PI / 360) / g.H;

      /* --- him: breathes, blinks, follows the mouse with his head; once the
             phone comes up he looks down at it --- */
      var br = Math.sin(t * 1.6), look = smooth(.2, .7, u);
      body.scale.set(1 + br * .004, 1 + br * .005, 1 + br * .004);
      neckP.position.y = -.8 + br * .012;
      neckP.rotation.set(lerp(s.my * .12 + Math.sin(t * .5) * .02, nn(T.nod, .22), look), lerp(s.mx * .32, nn(T.nodY, -.2), look), lerp(-s.mx * .05 + Math.sin(t * .7) * .025, .03, look));
      var bt = (t + .6) % 4.1, blink = bt < .14 ? Math.abs(bt - .07) / .07 : 1;
      eyes.forEach(function (e) { e.scale.y = .15 * Math.max(.1, blink); });
      var dim = smooth(.42, .9, u), dark = 1 - .88 * smooth(0, .42, z);   // flying past him into the screen: he goes dark
      if (Math.abs(dim - lastDim) > .002 || dark !== lastDark) {
        lastDim = dim; lastDark = dark;
        DIM.forEach(function (d) { d[0].color.setHex(d[1]).multiplyScalar(LIT * lerp(1, d[2], dim) * (d[0] === M.hand ? 1 : dark)); });
        M.blush.opacity = .32 * (1 - dim);
      }
      man.visible = z < .6;
      // the glow: behind his head, turned to the camera
      hv.set(0, 0, 0).sub(cam.position).normalize();
      glow.position.set(.1, -.4, 0).add(hv.multiplyScalar(2.2));
      glow.quaternion.copy(cam.quaternion);
      glowMat.opacity = lerp(1, .3, dim) * (1 - smooth(0, .4, z));
      glow.visible = glowMat.opacity > .01;

      /* --- the tool icons go round his head, and fade away as the camera turns --- */
      ring.position.set(s.mx * .12, RING.y - s.my * .05, 0);
      ring.rotation.set(RING.tilt + s.my * .06, 0, RING.roll + s.mx * .04);
      ring.updateMatrixWorld(true);
      var out = smooth(nn(T.ic0, .03), nn(T.ic1, .26), u);
      var spin = t * .13 + out * 1.2;
      dotMat.opacity = .5 * (1 - smooth(0, .6, out));
      dots.visible = dotMat.opacity > .01;
      var N = cards.length, toCam = new V3(), rad = new V3(), lp = new V3();
      cards.forEach(function (c, i) {
        var th = i / N * Math.PI * 2 + spin, R = RING.R * (1 + out * .35);
        lp.set(Math.cos(th) * R, Math.sin(t * .8 + c.ph) * .06 + out * .5, Math.sin(th) * R);
        var p = ring.localToWorld(lp);
        rad.set(Math.cos(th), 0, Math.sin(th)).transformDirection(ring.matrixWorld);
        var front = Math.sin(th);                      // 1 = right in front of him, -1 = behind his head
        c.m.position.copy(p);
        toCam.copy(cam.position).sub(p).normalize();
        var nrm = rad.multiplyScalar(.32).add(toCam.multiplyScalar(.68)).normalize();   // faces you, turned a little outwards
        c.m.up.set(0, 1, 0);
        c.m.lookAt(p.clone().add(nrm));
        c.m.rotateZ(Math.sin(t * .6 + c.ph) * .07);
        c.m.scale.setScalar(1 - out * .6);
        var op = lerp(.7, 1, smooth(-.85, .2, front)) * (1 - out);   // behind his head: a little dimmer
        var lit = lerp(.55, 1, smooth(-.9, .3, front));
        c.face.opacity = c.side.opacity = op;
        c.face.color.setScalar(lit); c.side.color.copy(c.edge).multiplyScalar(lit);
        c.m.visible = op > .01;
      });

      /* --- his hands hold the phone; his arms reach them from his shoulders:
             shoulder → elbow (down and out) → wrist, two fixed lengths --- */
      ARMS.forEach(function (a) {
        var hd = a.hd;
        hd.g.position.copy(phone.localToWorld(aW.copy(hd.W)));
        hd.g.quaternion.copy(phone.quaternion);
        aS.copy(a.S); aS.y += br * .012;
        aD.copy(aW).sub(aS);
        var dd = aD.length();
        aD.normalize();
        aP.set(hd.sd * lerp(.35, .6, lift), -1, lerp(-.6, -.2, lift));
        aP.sub(aD.clone().multiplyScalar(aP.dot(aD))).normalize();
        var ax = (L1 * L1 - L2 * L2 + dd * dd) / (2 * dd), ah = Math.sqrt(Math.max(0, L1 * L1 - ax * ax));
        if (dd > L1 + L2) { ax = dd * L1 / (L1 + L2); ah = 0; }
        aE.copy(aS).add(aD.clone().multiplyScalar(ax)).add(aP.multiplyScalar(ah));
        span(a.up, aS, aE, .3); span(a.fo, aE, aW, .26);
        a.el.position.copy(aE);
        aD.copy(aE).sub(aW).normalize();
        a.cf.position.copy(aW).add(aD.clone().multiplyScalar(.12));
        a.cf.quaternion.setFromUnitVectors(new V3(0, 0, 1), aD);
      });

      /* --- what the phone shows --- */
      var want = s.step < .5 ? 0 : s.step < 1.5 ? 1 : 2;
      var now = performance.now();
      if (want !== view.cur) { view.from = view.cur; view.cur = want; view.t0 = now; view.a = 0; view.dirty = true; }
      if (view.a < 1) { view.a = Math.min(1, (now - view.t0) / 520); view.dirty = true; }
      var fade = Math.round((1 - smooth(.05, .35, z)) * 20) / 20;
      if (fade !== view.fade) { view.fade = fade; if (view.cur === 2) view.dirty = true; }
      if (view.dirty) { view.dirty = false; drawScreen(); }

      renderer.render(scene, cam);
    };

    var fovNow = FOV;
    var setProj = function (sx, sy) {                 // sx, sy: where the look-at point sits, as a share of the view (+ = right / down)
      var n = cam.near, top = n * Math.tan(fovNow * Math.PI / 360), hgt = 2 * top, wid = hgt * cam.aspect;
      var l = -wid / 2 - sx * wid, t = top + sy * hgt;
      cam.projectionMatrix.makePerspective(l, l + wid, t, t - hgt, n, cam.far);
      cam.projectionMatrixInverse.copy(cam.projectionMatrix).invert();
    };

    /* where things are on screen (px) */
    var CHIP = [[-.95, .62], [.9, .7], [-1.05, .05], [1.0, .12], [-.9, -.55], [.95, -.45], [0, 0]];
    var anchors = function () {
      phone.updateMatrixWorld(true);
      return CHIP.map(function (c) {
        var v = phone.localToWorld(new V3(c[0] * PW, c[1] * PH / 2, .1)).project(cam);
        return { x: (v.x + 1) / 2 * g.W, y: (1 - v.y) / 2 * g.H };
      });
    };
    var phoneRect = function () {                      // the phone on screen (for the copy to keep clear)
      var pts = [[-1, -1], [1, -1], [1, 1], [-1, 1]].map(function (c) { return phone.localToWorld(new V3(c[0] * PW / 2, c[1] * PH / 2, 0)).project(cam); });
      var xs = pts.map(function (p) { return (p.x + 1) / 2 * g.W; }), ys = pts.map(function (p) { return (1 - p.y) / 2 * g.H; });
      return { l: Math.min.apply(0, xs), r: Math.max.apply(0, xs), t: Math.min.apply(0, ys), b: Math.max.apply(0, ys) };
    };

    var resize = function (w, h, dpr) {
      g.W = w; g.H = h; g.mob = w < 720; g.por = !g.mob && h > w * 1.05;
      renderer.setPixelRatio(Math.min(dpr || 1, 1.75));
      renderer.setSize(w, h, false);
      cam.aspect = w / h;
      poses();
      dotMat.size = Math.max(2, Math.min(3, w / 520));
    };

    return {
      ready: Promise.all([loaded, fontsReady]),
      resize: resize,
      frame: frame,
      anchors: anchors,
      phoneRect: phoneRect,
      dispose: function () { renderer.dispose(); }
    };
  };
})();
