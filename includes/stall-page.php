<?php
/* =====================================================================
   EXHIBITION STALL DESIGN — custom service page (service.php)
   Same colours / fonts as the other service pages, dark on top.
   Hero: an empty space on the show floor. Scrolling marks it out, builds
      the stall (floor, walls), brands it (graphics, header, a 3D "#"
      block, counter), lights it up and the visitors walk in.
   01 the problem: the hall floor plan, with a pin per problem.
   02 services: the stall as a blueprint, one numbered spot per service.
   03 why us: drag between the 3D visual and the real stall.
   Then FAQ, let's talk, related.
   Text comes from includes/services-data.php ('exhibition-stall-design').
   Shared parts: includes/ev-kit.php · Styles: assets/css/ev-kit.css +
   assets/css/stall.css · Animation: assets/js/ev-kit.js + assets/js/stall.js
   The drawings are illustrations, not client stalls.
   ===================================================================== */

$h1 = ek_h1($s['h1'], ['That']);
$quote = ek_quote($s);
$wa = whatsapp_link('Hi Hashtag Media, we need an exhibition stall.');

/* ---------- the stall, drawn in 3D (isometric) ----------
   x = width (0 → 300), y = depth (0 → 220), z = height. The back wall
   runs along x, the side wall along y, the open sides face you. */
$stIso = function (float $x, float $y, float $z): array {
  $K = .85;
  return [round(270 + ($x - $y) * .866 * $K, 1), round(192 + ($x + $y) * .5 * $K - $z * $K, 1)];
};
$stPts = function (array $list) use ($stIso): string {
  return implode(' ', array_map(fn($p) => implode(',', $stIso($p[0], $p[1], $p[2])), $list));
};
/* a box: top, front (facing +y) and right (facing +x) faces */
$stBox = function (float $x0, float $x1, float $y0, float $y1, float $z0, float $z1, string $m) use ($stPts): string {
  return '<polygon class="' . $m . ' t" points="' . $stPts([[$x0, $y0, $z1], [$x1, $y0, $z1], [$x1, $y1, $z1], [$x0, $y1, $z1]]) . '"/>'
    . '<polygon class="' . $m . ' f" points="' . $stPts([[$x0, $y1, $z0], [$x1, $y1, $z0], [$x1, $y1, $z1], [$x0, $y1, $z1]]) . '"/>'
    . '<polygon class="' . $m . ' r" points="' . $stPts([[$x1, $y0, $z0], [$x1, $y1, $z0], [$x1, $y1, $z1], [$x1, $y0, $z1]]) . '"/>';
};
/* flat artwork mapped onto a wall: 'y' = a face looking at +y (back wall, fronts),
   'x' = a face looking at +x (side wall, right sides); ($a, $b, $z) = top-left corner */
$stOn = function (string $plane, float $a, float $b, float $z, string $art) use ($stIso): string {
  $K = .85;
  [$X, $Y] = $plane === 'y' ? $stIso($a, $b, $z) : $stIso($b, $a, $z);
  $m = $plane === 'y' ? round(.866 * $K, 4) . ' ' . round(.5 * $K, 4) : round(.866 * $K, 4) . ' ' . round(-.5 * $K, 4);
  return '<g transform="matrix(' . $m . ' 0 ' . $K . ' ' . $X . ' ' . $Y . ')">' . $art . '</g>';
};

/* the whole stall. $p = a prefix that keeps the gradient ids unique */
$stStall = function (string $p, bool $extras = false) use ($stIso, $stPts, $stBox, $stOn): string {
  $h = '';
  /* hall floor */
  $g = '';
  for ($v = -80; $v <= 380; $v += 40) {
    [$x1, $y1] = $stIso($v, -80, 0); [$x2, $y2] = $stIso($v, 300, 0);
    [$x3, $y3] = $stIso(-80, $v, 0); [$x4, $y4] = $stIso(380, $v, 0);
    if ($v <= 300) $g .= "M$x3 {$y3}L$x4 $y4";
    $g .= "M$x1 {$y1}L$x2 $y2";
  }
  $h .= '<path class="st-grid" d="' . $g . '"/>';
  /* the space you were given */
  $h .= '<polygon class="st-space" points="' . $stPts([[-14, -14, 0], [314, -14, 0], [314, 234, 0], [-14, 234, 0]]) . '"/>';
  /* the plan, as lines (shown while it is being planned) */
  $h .= '<g class="st-wire">' . $stBox(0, 300, 0, 220, 0, 10, 'w') . $stBox(0, 300, 0, 12, 10, 180, 'w') . $stBox(0, 12, 12, 220, 10, 180, 'w') . '</g>';
  /* the build */
  $h .= '<g class="st-plat">' . $stBox(0, 300, 0, 220, 0, 10, 'm-pl') . '</g>';
  $h .= '<g class="st-back">' . $stBox(0, 300, 0, 12, 10, 180, 'm-wl')
    . '<g class="st-gfx">' . $stOn('y', 16, 12, 168, '<rect width="268" height="134" rx="3" class="g-v"/><path d="M0 0H120L70 134H0Z" class="g-vd"/>'
      . '<text x="20" y="66" class="g-t1">YOUR BRAND</text><text x="22" y="100" class="g-t2">come in, say hi.</text>'
      . '<rect y="116" width="268" height="18" class="g-pk"/><text x="134" y="129" class="g-t3">PRODUCTS · DEMOS · OFFERS</text>') . '</g>'
    . '</g>';
  $h .= '<g class="st-fascia">' . $stBox(50, 250, 0, 12, 180, 214, 'm-fa') . $stOn('y', 50, 12, 214, '<text x="100" y="24" class="g-t4">YOUR BRAND · B-12</text>') . '</g>';
  $h .= '<g class="st-side">' . $stBox(0, 12, 12, 220, 10, 180, 'm-wl')
    . '<g class="st-gfx">' . $stOn('x', 202, 12, 168, '<rect width="182" height="134" rx="3" class="g-p"/>'
      . '<rect x="10" y="14" width="72" height="50" rx="3" class="g-scr"/><path d="M40 30L56 39L40 48Z" class="g-play"/>'
      . '<path d="M96 46H172M96 86H172M96 124H172" class="g-sh"/>'
      . '<rect x="100" y="22" width="16" height="24" rx="2" class="g-b1"/><rect x="122" y="28" width="14" height="18" rx="2" class="g-b2"/><rect x="142" y="18" width="20" height="28" rx="2" class="g-b3"/>'
      . '<rect x="102" y="64" width="22" height="22" rx="2" class="g-b2"/><rect x="132" y="58" width="14" height="28" rx="2" class="g-b3"/><rect x="152" y="66" width="16" height="20" rx="2" class="g-b1"/>'
      . '<text x="12" y="98" class="g-t5">NEW</text><text x="12" y="124" class="g-t6">launch</text>') . '</g>'
    . '</g>';
  /* counter + the 3D "#" block */
  $h .= '<g class="st-counter">' . $stBox(110, 210, 150, 190, 10, 62, 'm-ct') . $stOn('y', 110, 190, 62, '<text x="50" y="40" class="g-t7">#</text>') . '</g>';
  $h .= '<g class="st-cube">' . $stBox(236, 290, 160, 214, 10, 64, 'm-cb')
    . $stOn('y', 236, 214, 64, '<text x="27" y="44" class="g-t8">#</text>')
    . $stOn('x', 214, 290, 64, '<text x="27" y="44" class="g-t8 d">#</text>') . '</g>';
  /* lights + their beams */
  $beams = '';
  $lamps = '';
  foreach ([[70, [30, 110], [140, 170]], [230, [170, 110], [280, 150]]] as [$lx, $a, $b]) {
    [$X, $Y] = $stIso($lx, 6, 190);
    $lamps .= '<path d="M' . $X . ' ' . ($Y + 8) . 'V' . ($Y - 4) . '" class="arm"/><rect x="' . ($X - 9) . '" y="' . ($Y - 12) . '" width="18" height="11" rx="4" class="hd"/>';
    [$ax, $ay] = $stIso($a[0], $a[1], 10); [$bx, $by] = $stIso($b[0], $b[1], 10);
    $beams .= '<polygon points="' . ($X - 5) . ',' . $Y . ' ' . ($X + 5) . ',' . $Y . ' ' . $bx . ',' . $by . ' ' . $ax . ',' . $ay . '"/>';
  }
  $h .= '<g class="st-beams" fill="url(#' . $p . 'Beam)">' . $beams . '</g><g class="st-lights">' . $lamps . '</g>';
  /* a pop-up stand beside the stall (blueprint only) */
  if ($extras) {
    $h .= '<g class="st-pop">' . $stBox(-120, -80, 250, 262, 0, 120, 'm-pop') . $stBox(-124, -70, 262, 280, 0, 30, 'm-pop') . '</g>';
  }
  /* visitors walking in */
  $ppl = '';
  foreach ([[70, 254, 'pink', -1], [160, 268, 'lime', 1], [262, 248, 'sun', 1]] as $i => [$x, $y, $c, $dir]) {
    [$X, $Y] = $stIso($x, $y, 0);
    $ppl .= '<g class="st-p" transform="translate(' . $X . ' ' . $Y . ')"><g data-st-p="' . $i . '"><g class="st-pw"><ellipse cx="0" cy="0" rx="11" ry="4" class="sh"/><rect x="-9" y="-44" width="18" height="40" rx="9" class="bd c-' . $c . '"/><circle cx="0" cy="-52" r="8.5" class="hd"/></g></g></g>';
  }
  $h .= '<g class="st-ppl">' . $ppl . '</g>';
  return $h;
};
$stDefs = fn(string $p) => '<defs><linearGradient id="' . $p . 'Beam" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#fff2b8" stop-opacity=".7"/><stop offset="1" stop-color="#ffd23f" stop-opacity="0"/></linearGradient></defs>';

/* 01 · the hall plan: one pin per problem (same order as $s['problems']): [label, left %, top %] */
$stPins = [
  ['Looks like the stall next door', 38, 21],
  ['Three vendors, three deliveries', 83, 8],
  ['Doesn’t fit B-12', 72, 61],
  ['What do they sell?', 17, 76],
  ['Still building at 10 AM', 79, 82],
];

/* 02 · one spot on the blueprint per service (same order as $s['offers']): [x, y on the drawing, icon] */
$stSpots = [[250, 34, 'compass'], [348, 410, 'layers'], [346, 300, 'box'], [372, 170, 'palette'], [452, 112, 'zap'], [180, 80, 'briefcase'], [8, 128, 'store']];

require APP_ROOT . '/includes/header.php';
?>

<!-- =====================================================================
     HERO — the stall builds itself (stall.js: scroll runs it)
     ===================================================================== -->
<section class="ek-hero" data-tone="ink" data-ek-hero>
  <div class="ek-hero-bg" aria-hidden="true"><i class="b1"></i><i class="b2"></i></div>
  <div class="container ek-c">
    <div class="ek-hero-grid">
      <?= ek_hero_copy($s, $team, $crumbs, $h1, $quote) ?>
      <div class="ek-stage" aria-hidden="true">
        <div class="ek-scene st-scene is-lit" data-st-scene>
          <svg class="st-svg" viewBox="0 0 600 440"><?= $stDefs('stH') ?><?= $stStall('stH') ?>
            <g class="st-tag" data-st-tag><rect x="18" y="380" width="148" height="34" rx="17" /><text x="92" y="402">B-12 · YOUR SPACE</text></g>
          </svg>
          <div class="ek-rep" data-st-rep>
            <p class="ek-rep-hd"><b>Show day</b><span>Sample</span></p>
            <ul>
              <li><?= icon('check', 'ic') ?>Ready before doors open</li>
              <li><?= icon('check', 'ic') ?>Fits the space</li>
              <li><?= icon('check', 'ic') ?>Brand clear from the aisle</li>
            </ul>
          </div>
        </div>
        <?= ek_steps(['Plan', 'Build', 'Brand', 'Show day']) ?>
      </div>
    </div>
  </div>
  <p class="ek-hint" aria-hidden="true"><i></i>Scroll to build the stall</p>
</section>

<!-- =====================================================================
     01 · THE PROBLEM — the hall plan, with a pin per problem
     ===================================================================== -->
<section class="ek-prob" id="problem" data-tone="paper" data-ek-prob>
  <div class="container ek-c">
    <div class="ek-prob-head">
      <?= ek_kick('01', 'the problem') ?>
      <h2 class="ek-h2" data-ek-up><?= ek_head($s['problem_title'], 3) ?></h2>
    </div>
    <div class="ek-prob-grid">
      <div class="ek-prob-copy"><?= ek_problems($s) ?></div>
      <figure class="ek-prob-vis st-plan" data-ek-vis aria-hidden="true">
        <p class="st-plan-hd"><b>Hall 2 · floor plan</b><span class="ek-chip">Sample</span></p>
        <div class="st-plan-map">
          <svg viewBox="0 0 520 400">
            <rect class="hall" x="8" y="8" width="504" height="384" rx="16" />
            <rect class="door" x="200" y="384" width="120" height="16" /><text class="lb" x="260" y="378">ENTRY</text>
            <rect class="door" x="400" y="0" width="90" height="16" /><text class="lb" x="445" y="56">LOADING</text>
            <?php foreach ([50, 160, 270] as $r => $y):
              foreach ([40, 150, 260, 370] as $c => $x):
                $nm = chr(65 + $r) . ($c + 1);
                $me = $r === 1 && $c === 2; ?>
                <g class="stl<?= $me ? ' me' : '' ?>">
                  <rect x="<?= $x ?>" y="<?= $y ?>" width="100" height="70" rx="6" />
                  <rect class="fa" x="<?= $x + 8 ?>" y="<?= $y + 8 ?>" width="84" height="12" rx="3" />
                  <text x="<?= $x + 50 ?>" y="<?= $y + 50 ?>"><?= $me ? 'B-12 · YOU' : $nm ?></text>
                </g>
            <?php endforeach; endforeach; ?>
            <g class="xtra" data-ek-pv="1"><?php foreach ([404, 432, 460] as $tx): ?><rect x="<?= $tx ?>" y="22" width="22" height="14" rx="3" /><?php endforeach; ?></g>
            <rect class="xtra over" data-ek-pv="2" x="250" y="150" width="124" height="94" rx="8" />
            <g class="xtra clock" data-ek-pv="4"><circle cx="440" cy="330" r="26" /><path d="M440 314V330L452 338" /></g>
          </svg>
          <?php foreach ($s['problems'] as $i => $p):
            [$t, $lx, $ly] = $stPins[$i] ?? ['Problem ' . ($i + 1), 50, 50]; ?>
            <span class="st-pin<?= $lx > 55 ? ' l' : '' ?>" style="left:<?= $lx ?>%;top:<?= $ly ?>%" data-ek-pv="<?= $i ?>"><i><?= $i + 1 ?></i><b><?= e($t) ?></b></span>
          <?php endforeach; ?>
        </div>
        <figcaption class="ek-vis-foot">An illustration of the problem, not a real floor plan.</figcaption>
      </figure>
    </div>
  </div>
</section>

<!-- =====================================================================
     02 · SERVICES — the blueprint, one spot per service
     ===================================================================== -->
<section class="ek-svc st-svc" id="services" data-tone="ink" data-st-svc>
  <div class="container ek-c">
    <div class="ek-head">
      <div>
        <?= ek_kick('02', 'services', 'lime') ?>
        <h2 class="ek-h2 light" data-ek-up><?= ek_head($s['offer_title']) ?></h2>
      </div>
      <p class="ek-lede light" data-ek-up>Every part of the stall, from the first sketch to the last screw out after the show.</p>
    </div>
    <div class="st-svc-grid">
      <figure class="st-bp" data-st-bp aria-hidden="true">
        <p class="st-bp-hd"><b>Stall B-12 · blueprint</b><span>Sample</span></p>
        <svg viewBox="-60 0 640 440"><?= $stDefs('stB') ?><?= $stStall('stB', true) ?>
          <?php foreach ($s['offers'] as $i => $o):
            [$x, $y] = $stSpots[$i] ?? [300, 220]; ?>
            <g class="st-spot" data-st-spot><circle class="ring" cx="<?= $x ?>" cy="<?= $y ?>" r="22" /><circle class="dot" cx="<?= $x ?>" cy="<?= $y ?>" r="14" /><text x="<?= $x ?>" y="<?= $y + 6 ?>"><?= $i + 1 ?></text></g>
          <?php endforeach; ?>
        </svg>
      </figure>
      <ol class="st-list">
        <?php foreach ($s['offers'] as $i => [$t, $d]): ?>
          <li class="st-item" data-st-card>
            <span class="no"><?= sprintf('%02d', $i + 1) ?></span>
            <div>
              <h3><span class="ic"><?= icon($stSpots[$i][2] ?? 'check', 'ic ic-sm') ?></span><?= e($t) ?></h3>
              <p><?= e($d) ?></p>
            </div>
          </li>
        <?php endforeach; ?>
      </ol>
    </div>
  </div>
</section>

<!-- =====================================================================
     03 · WHY US — drag between the 3D visual and the real stall
     ===================================================================== -->
<section class="ek-why st-why" data-tone="paper">
  <div class="container ek-c">
    <div class="ek-head">
      <div>
        <?= ek_kick('03', 'why us') ?>
        <h2 class="ek-h2" data-ek-up><?= ek_head($s['why_title'], 3) ?></h2>
      </div>
      <p class="ek-lede" data-ek-up>You see the stall in 3D before anything is built. Drag to compare the visual with the stall on show day.</p>
    </div>
    <div class="st-why-grid">
      <figure class="st-cmp" data-st-cmp style="--at:50%">
        <div class="st-cmp-real" aria-hidden="true"><svg viewBox="-20 0 600 440"><?= $stDefs('stR') ?><?= $stStall('stR') ?></svg></div>
        <div class="st-cmp-plan" aria-hidden="true"><svg viewBox="-20 0 600 440"><?= $stDefs('stP') ?><?= $stStall('stP') ?></svg></div>
        <span class="st-cmp-line" aria-hidden="true"><i><?= icon('arrow-left', 'ic ic-xs') ?><?= icon('arrow-right', 'ic ic-xs') ?></i></span>
        <span class="st-cmp-lb l">3D visual</span><span class="st-cmp-lb r">Show day</span>
        <input class="st-cmp-range" type="range" min="0" max="100" value="50" aria-label="Compare the 3D visual with the finished stall" data-st-range>
        <figcaption class="ek-vis-foot">An illustration, not a client stall.</figcaption>
      </figure>
      <ul class="st-why-list">
        <?php foreach ($s['why'] as $i => $w): ?>
          <li data-ek-up><span class="ck"><?= icon('check', 'ic') ?></span><p><?= e($w) ?></p></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
</section>

<?= ek_faq($s['faqs']) ?>

<?php
$stCtaArt = '<div class="st-cube3d"><div class="cb">'
  . implode('', array_map(fn($f) => '<span class="' . $f . '">#</span>', ['fr', 'bk', 'rt', 'lf', 'tp', 'bt']))
  . '</div><span class="st-cube3d-sh"></span></div>';
echo ek_cta($s, '04', $stCtaArt, 'Book the space. <em>We’ll build the stall people stop at.</em>',
  'Share the show, dates, stall size and what you want to show. We will send a 3D concept and a quote for design, fabrication and setup.', $wa, [0, 1, 2, 5]);
echo ek_related($related, $team, '05');
?>

<?php require APP_ROOT . '/includes/footer.php'; ?>
