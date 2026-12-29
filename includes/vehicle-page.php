<?php
/* =====================================================================
   VEHICLE BRANDING — custom service page (service.php)
   Same colours / fonts as the other service pages, dark on top.
   Hero: a plain auto rickshaw on a city street. Scrolling plans the
      route, wraps the auto in your brand, takes it out on the road with
      a branded e-rickshaw, cab and canter, and the photo report comes in.
   01 the problem: a messy campaign group chat, one message per problem.
   02 services: the four vehicles drive into their bays, then the
      four steps that run the campaign.
   03 why us: number plates.
   Then FAQ, let's talk, related.
   Text comes from includes/services-data.php ('vehicle-branding').
   Shared parts: includes/ev-kit.php · Styles: assets/css/ev-kit.css +
   assets/css/vehicle.css · Animation: assets/js/ev-kit.js + assets/js/vehicle.js
   The drawings are illustrations, not client campaigns.
   ===================================================================== */

$h1 = ek_h1($s['h1'], ['That']);
$quote = ek_quote($s);
$wa = whatsapp_link('Hi Hashtag Media, we want to plan a vehicle branding campaign.');

/* ---------- the vehicles (side view, facing right, wheels on y = 0) ---------- */
$vbWheel = fn(int $x, int $r) => '<g transform="translate(' . $x . ' 0)"><g class="vb-wh"><circle r="' . $r . '"/><circle r="' . round($r * .42) . '" class="hub"/><path d="M0 -' . round($r * .62) . 'V' . round($r * .62) . 'M-' . round($r * .62) . ' 0H' . round($r * .62) . '"/></g></g>';

/* auto rickshaw (0 → 250 wide). $mode: 'wrap' = the brand goes on as you scroll (hero),
   'brand' = already branded, 'plain' = no brand */
$vbAuto = function (string $mode = 'brand') use ($vbWheel): string {
  $brand = '<g class="vb-brand">'
    . '<rect x="16" y="-146" width="96" height="68" rx="8" class="vb-panel"/>'
    . '<circle cx="36" cy="-124" r="12" class="vb-hash"/><text x="36" y="-118" class="vb-ht">#</text>'
    . '<text x="54" y="-116" class="vb-t1">YOUR</text>'
    . '<text x="22" y="-87" class="vb-t2">BRAND</text>'
    . '</g>';
  return '<g class="vb-auto">'
    . '<path class="vb-sun" d="M8 -70V-122Q8 -156 46 -156H198Q212 -156 216 -146L228 -112H120V-70Z"/>'
    . ($mode === 'wrap' ? '<g class="vb-wrap" clip-path="url(#vbClip)">' . $brand . '</g><rect class="vb-peel" x="112" y="-148" width="4" height="72" rx="2"/>' : ($mode === 'brand' ? $brand : ''))
    . '<rect class="vb-in" x="120" y="-112" width="88" height="40"/>'
    . '<rect class="vb-seat" x="124" y="-98" width="30" height="24" rx="4"/>'
    . '<circle cx="188" cy="-98" r="9" class="vb-skin"/><path d="M176 -72Q188 -94 200 -72Z" class="vb-shirt"/>'
    . '<path class="vb-gl" d="M206 -112H228L238 -74H214Z"/>'
    . '<path class="vb-lime" d="M6 -24H244Q252 -24 250 -34L242 -66Q238 -72 228 -72H6Z"/>'
    . '<path class="vb-trim" d="M14 -48H196"/>'
    . '<path class="vb-gd" d="M196 -24Q220 -52 248 -24"/>'
    . '<rect x="240" y="-62" width="9" height="10" rx="3" class="vb-hl"/>'
    . $vbWheel(54, 22) . $vbWheel(222, 19) . '</g>';
};
/* e-rickshaw (0 → 190 wide) */
$vbErick = function () use ($vbWheel): string {
  return '<g class="vb-erick">'
    . '<path class="vb-post" d="M14 -118V-62M92 -118V-62M166 -118V-58"/>'
    . '<rect x="4" y="-130" width="172" height="14" rx="7" class="vb-pink"/>'
    . '<g class="vb-brand"><rect x="10" y="-116" width="150" height="26" rx="4" class="vb-panel"/>'
    . '<circle cx="26" cy="-103" r="9" class="vb-hash"/><text x="26" y="-98" class="vb-ht s">#</text>'
    . '<text x="42" y="-96" class="vb-t3">YOUR BRAND</text></g>'
    . '<rect x="22" y="-86" width="26" height="22" rx="3" class="vb-seat"/><rect x="102" y="-86" width="26" height="22" rx="3" class="vb-seat"/>'
    . '<path class="vb-lilac" d="M4 -22V-64H150L176 -58Q186 -54 186 -40V-22Z"/>'
    . $vbWheel(40, 16) . $vbWheel(160, 14) . '</g>';
};
/* cab (0 → 200 wide) */
$vbCab = function () use ($vbWheel): string {
  return '<g class="vb-cab">'
    . '<rect x="96" y="-104" width="40" height="13" rx="3" class="vb-sun"/><text x="116" y="-94" class="vb-ht s">#</text>'
    . '<path class="vb-sunb" d="M6 -20V-44Q6 -54 20 -56L52 -60L76 -86Q84 -92 100 -92H130Q144 -92 152 -80L168 -60L184 -56Q194 -53 194 -42V-20Z"/>'
    . '<path class="vb-gl" d="M82 -63L95 -80H114V-63ZM122 -63V-80H138L150 -63Z"/>'
    . '<g class="vb-brand"><rect x="18" y="-50" width="164" height="16" rx="3" class="vb-panel"/><text x="100" y="-38" class="vb-t4">YOUR BRAND · YOURBRAND.IN</text></g>'
    . '<rect x="186" y="-50" width="8" height="7" rx="2" class="vb-hl"/>'
    . $vbWheel(48, 17) . $vbWheel(152, 17) . '</g>';
};
/* canter (0 → 270 wide) */
$vbCanter = function () use ($vbWheel): string {
  return '<g class="vb-canter">'
    . '<rect x="0" y="-34" width="270" height="12" rx="3" class="vb-dark"/>'
    . '<rect x="4" y="-150" width="186" height="118" rx="6" class="vb-violet"/>'
    . '<g class="vb-brand"><rect x="16" y="-138" width="162" height="94" rx="4" class="vb-panel l"/>'
    . '<circle cx="150" cy="-110" r="18" class="vb-hash"/><text x="150" y="-101" class="vb-ht">#</text>'
    . '<text x="30" y="-98" class="vb-t5">YOUR</text><text x="28" y="-56" class="vb-t6">BRAND</text></g>'
    . '<path class="vb-cream" d="M194 -30V-104Q194 -112 202 -112H236Q246 -112 252 -100L266 -64V-30Z"/>'
    . '<path class="vb-gl" d="M206 -100H236L250 -68H206Z"/>'
    . '<rect x="258" y="-58" width="8" height="9" rx="2" class="vb-hl"/>'
    . $vbWheel(50, 18) . $vbWheel(150, 18) . $vbWheel(236, 18) . '</g>';
};

/* 02 · the four vehicle services (same order as the first four of $s['offers']) */
$vbBays = [
  ['auto', 250, 'Back · Hood · Sides', 'lime'],
  ['erick', 190, 'Markets · Residential areas', 'pink'],
  ['cab', 200, 'City-wide routes', 'sun'],
  ['canter', 270, 'Big panels · Mobile vans', 'lilac'],
];
$vbIcons = ['palette', 'refresh', 'pin', 'eye'];      // icons for the four steps after the vehicles

/* 03 · one number plate per reason */
$vbPlates = ['HM 01', 'HM 02', 'HM 03', 'HM 04'];

/* skyline (drawn twice so it can slide while the auto drives) */
$vbCity = '';
foreach ([0, 600] as $o) {
  foreach ([[0, 150, 54, 120], [58, 120, 40, 150], [102, 168, 62, 102], [168, 136, 44, 134], [216, 104, 52, 166], [272, 158, 60, 112], [336, 128, 46, 142], [386, 172, 70, 98], [460, 112, 50, 158], [514, 150, 86, 120]] as [$x, $y, $w, $hh]) {
    $vbCity .= '<rect x="' . ($x + $o) . '" y="' . $y . '" width="' . $w . '" height="' . $hh . '"/>';
  }
}
$vbWin = '';
foreach ([0, 600] as $o) {
  foreach ([[14, 166], [72, 140], [116, 186], [180, 152], [230, 124], [290, 176], [350, 146], [404, 190], [474, 130], [530, 170], [560, 196]] as [$x, $y]) {
    $vbWin .= '<rect x="' . ($x + $o) . '" y="' . $y . '" width="8" height="8"/>';
  }
}

ob_start(); ?>
<svg class="vb-svg" viewBox="0 0 600 340" aria-hidden="true">
  <defs>
    <clipPath id="vbClip"><rect class="vb-cr" x="16" y="-150" width="98" height="76" /></clipPath>
  </defs>
  <g class="vb-bg" data-vb-bg>
    <g class="ek-city"><?= $vbCity ?><g class="win"><?= $vbWin ?></g></g>
  </g>
  <rect class="ek-road" x="-20" y="250" width="640" height="100" />
  <path class="ek-lane vb-lane" d="M-20 290H620" data-vb-lane />
  <!-- the far lane: a branded canter, cab and e-rickshaw go past -->
  <g transform="translate(0 276) scale(.56)">
    <g class="vb-convoy" data-vb-convoy>
      <g transform="translate(0 0)"><?= $vbCanter() ?></g>
      <g transform="translate(330 0)"><?= $vbCab() ?></g>
      <g transform="translate(600 0)"><?= $vbErick() ?></g>
    </g>
  </g>
  <!-- the auto -->
  <g transform="translate(146 322) scale(1.2)">
    <g class="vb-hero" data-vb-auto><?= $vbAuto('wrap') ?></g>
  </g>
  <path class="vb-curb" d="M-20 336H620" />
</svg>
<?php $vbScene = ob_get_clean();

require APP_ROOT . '/includes/header.php';
?>

<!-- =====================================================================
     HERO — the auto gets wrapped and hits the road (vehicle.js: scroll runs it)
     ===================================================================== -->
<section class="ek-hero" data-tone="ink" data-ek-hero>
  <div class="ek-hero-bg" aria-hidden="true"><i class="b1"></i><i class="b2"></i></div>
  <div class="container ek-c">
    <div class="ek-hero-grid">
      <?= ek_hero_copy($s, $team, $crumbs, $h1, $quote) ?>
      <div class="ek-stage" aria-hidden="true">
        <div class="ek-scene" data-vb-scene>
          <?= $vbScene ?>
          <div class="vb-route" data-vb-route>
            <p class="vb-route-hd"><b>Route plan</b><span>Sample</span></p>
            <svg viewBox="0 0 160 84">
              <path class="st" d="M0 28H160M0 62H160M44 0V84M112 0V84" />
              <path class="rt-b" d="M14 70C40 70 40 28 72 28S104 62 146 14" />
              <path class="rt" d="M14 70C40 70 40 28 72 28S104 62 146 14" data-vb-path />
              <circle cx="14" cy="70" r="6" class="p1" /><circle cx="72" cy="28" r="6" class="p2" /><circle cx="146" cy="14" r="6" class="p3" />
            </svg>
            <p class="vb-route-ft">Markets · Homes · Offices</p>
          </div>
          <div class="ek-rep" data-vb-rep>
            <p class="ek-rep-hd"><b>Campaign report</b><span>Sample</span></p>
            <ul>
              <li><?= icon('check', 'ic') ?>Vehicles branded</li>
              <li><?= icon('check', 'ic') ?>Areas covered</li>
              <li><?= icon('check', 'ic') ?>Photos shared</li>
            </ul>
          </div>
          <span class="ek-flash" data-ek-flash></span>
        </div>
        <?= ek_steps(['Route', 'Wrap', 'On the road', 'Proof']) ?>
      </div>
    </div>
  </div>
  <p class="ek-hint" aria-hidden="true"><i></i>Scroll to brand the auto</p>
</section>

<!-- =====================================================================
     01 · THE PROBLEM — the campaign group chat
     ===================================================================== -->
<?php
/* one message (or two) per problem, same order as $s['problems']: [who, text, side] */
$vbChat = [
  [['Owner 14', 'Who is this? Not interested.', 'l'], ['', '3 of 20 owners replied', 'sys']],
  [['Fitter', 'Auto 6’s sticker is peeling already, and auto 9’s is a different blue.', 'l']],
  [['You', 'Which areas did the autos cover today?', 'r'], ['Driver 3', 'Not sure, ask the others.', 'l']],
  [['Printer', 'Fitting isn’t our job. Call the fitter.', 'l']],
  [['Client', 'Can I see photos of the autos on the road?', 'r'], ['', 'No reply', 'sys']],
];
?>
<section class="ek-prob" id="problem" data-tone="paper" data-ek-prob>
  <div class="container ek-c">
    <div class="ek-prob-head">
      <?= ek_kick('01', 'the problem') ?>
      <h2 class="ek-h2" data-ek-up><?= ek_head($s['problem_title'], 3) ?></h2>
    </div>
    <div class="ek-prob-grid">
      <div class="ek-prob-copy"><?= ek_problems($s) ?></div>
      <figure class="ek-prob-vis vb-chat" data-ek-vis aria-hidden="true">
        <div class="vb-chat-hd">
          <span class="av"><i></i><i></i><i></i></span>
          <p><b>Auto campaign</b><small>Owners, printer, fitter, you · 23 members</small></p>
        </div>
        <div class="vb-chat-body">
          <?php foreach ($s['problems'] as $i => $p): ?>
            <div class="vb-msgs" data-ek-pv>
              <?php foreach ($vbChat[$i] ?? [['', $p, 'l']] as [$who, $txt, $side]): ?>
                <?php if ($side === 'sys'): ?>
                  <p class="vb-sys"><?= e($txt) ?></p>
                <?php else: ?>
                  <p class="vb-msg <?= $side ?>"><?php if ($who): ?><b><?= e($who) ?></b><?php endif; ?><?= e($txt) ?></p>
                <?php endif; ?>
              <?php endforeach; ?>
            </div>
          <?php endforeach; ?>
        </div>
        <figcaption class="ek-vis-foot">A made-up chat to show the problem, not real messages.</figcaption>
      </figure>
    </div>
  </div>
</section>

<!-- =====================================================================
     02 · SERVICES — four vehicles drive into their bays, then four steps
     ===================================================================== -->
<?php
$vbDraw = ['auto' => fn() => $vbAuto('brand'), 'erick' => $vbErick, 'cab' => $vbCab, 'canter' => $vbCanter];
$vbOffers = $s['offers'];
$vbVeh = array_slice($vbOffers, 0, 4);
$vbSteps = array_slice($vbOffers, 4);
?>
<section class="ek-svc vb-svc" id="services" data-tone="ink">
  <div class="container ek-c">
    <div class="ek-head">
      <div>
        <?= ek_kick('02', 'services', 'lime') ?>
        <h2 class="ek-h2 light" data-ek-up><?= ek_head($s['offer_title']) ?></h2>
      </div>
      <p class="ek-lede light" data-ek-up>Pick the vehicles that suit your audience. We take care of everything from the design to the last photo.</p>
    </div>
    <ul class="vb-bays">
      <?php foreach ($vbVeh as $i => [$t, $d]):
        [$kind, $w, $where, $col] = $vbBays[$i] ?? ['auto', 250, 'On the road', 'lime']; ?>
        <li class="vb-bay c-<?= e($col) ?>" data-vb-bay>
          <div class="vb-bay-pic" aria-hidden="true">
            <span class="no"><?= sprintf('%02d', $i + 1) ?></span>
            <svg viewBox="-20 -170 310 196"><g class="vb-drive"><g transform="translate(<?= round((270 - $w) / 2) ?> 0)"><?= $vbDraw[$kind]() ?></g></g><path class="vb-bay-ln" d="M-20 24H290" /></svg>
          </div>
          <h3><?= e($t) ?></h3>
          <p><?= e($d) ?></p>
          <p class="vb-bay-ft"><?= e($where) ?></p>
        </li>
      <?php endforeach; ?>
    </ul>

    <?php if ($vbSteps): ?>
      <p class="vb-steps-hd" data-ek-up>And everything around it</p>
      <ol class="vb-steps">
        <?php foreach ($vbSteps as $i => [$t, $d]): ?>
          <li data-ek-up>
            <span class="dot"><?= icon($vbIcons[$i] ?? 'check', 'ic') ?></span>
            <span class="no"><?= sprintf('%02d', $i + 5) ?></span>
            <h3><?= e($t) ?></h3>
            <p><?= e($d) ?></p>
          </li>
        <?php endforeach; ?>
      </ol>
    <?php endif; ?>
  </div>
</section>

<!-- =====================================================================
     03 · WHY US — number plates
     ===================================================================== -->
<section class="ek-why vb-why" data-tone="paper">
  <div class="container ek-c">
    <div class="ek-head">
      <div>
        <?= ek_kick('03', 'why us') ?>
        <h2 class="ek-h2" data-ek-up><?= ek_head($s['why_title'], 2) ?></h2>
      </div>
      <p class="ek-lede" data-ek-up>One team from the first route to the last photo, so every vehicle in your campaign looks and runs the same.</p>
    </div>
    <ul class="vb-plates">
      <?php foreach ($s['why'] as $i => $w): ?>
        <li class="vb-pl" data-ek-pop data-r="<?= $i % 2 ? 8 : -8 ?>">
          <div class="vb-plate" aria-hidden="true">
            <span class="ind"><b>#</b><small>IND</small></span>
            <b class="num"><?= e($vbPlates[$i] ?? 'HM 0' . ($i + 1)) ?></b>
            <i class="sc l"></i><i class="sc r"></i>
          </div>
          <p><?= e($w) ?></p>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<?= ek_faq($s['faqs']) ?>

<?php
$vbCtaArt = '<svg viewBox="-10 -176 280 210">'
  . '<path class="vb-cta-road" d="M-10 26H270"/>'
  . '<g class="vb-cta-auto">' . $vbAuto('brand') . '</g>'
  . '</svg>';
echo ek_cta($s, '04', $vbCtaArt, 'Pick the streets. <em>We’ll take your brand there.</em>',
  'Share your city, areas, vehicle type, number of vehicles and dates. We will plan the routes and send you a vehicle branding quote.', $wa, [0, 1, 6, 7]);
echo ek_related($related, $team, '05');
?>

<?php require APP_ROOT . '/includes/footer.php'; ?>
