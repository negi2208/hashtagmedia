<?php
/* =====================================================================
   OOH ADVERTISING — custom service page (service.php)
   Same colours / fonts as the other service pages, dark on top.
   Hero: an empty hoarding by the road. Scrolling checks the site,
      pastes the poster up sheet by sheet, switches the lights on as
      the traffic goes by, and a photo proof comes in.
   01 the problem: a sad billboard collecting sticky notes, one per problem.
   02 services: a row of little billboards, one per service.
   03 why us: photo-proof polaroids.
   Then FAQ, let's talk, related.
   Text comes from includes/services-data.php ('ooh-advertising').
   Shared parts: includes/ev-kit.php · Styles: assets/css/ev-kit.css +
   assets/css/ooh.css · Animation: assets/js/ev-kit.js + assets/js/ooh.js
   The drawings are illustrations, not client campaigns.
   ===================================================================== */

$h1 = ek_h1($s['h1'], ['That']);
$quote = ek_quote($s);
$wa = whatsapp_link('Hi Hashtag Media, we want to plan an OOH campaign.');

/* 01 · one sticky note per problem (same order as $s['problems']) */
$oohNotes = [
  ['Free site ≠ right site', 'sun'],
  ['3 quotes, 3 prices', 'pink'],
  ['Too small to read from a car', 'lime'],
  ['Printer + fitter + permit = 3 calls', 'lilac'],
  ['Was it even up? No photo.', 'coral'],
];

/* 02 · one little billboard per service (same order as $s['offers']): [icon, format line] */
$oohBoards = [
  ['target', 'Audience · City · Budget'],
  ['billboard', 'Large-format sites'],
  ['pin', 'Unipoles · Gantries · Bus shelters'],
  ['palette', 'Readable from a distance'],
  ['layers', 'Print · Mount · Remove'],
  ['globe', 'One plan, many cities'],
  ['eye', 'Photo proof + report'],
];
$oohCols = ['violet', 'pink', 'lime', 'sun', 'coral', 'lilac', 'cream'];

/* 03 · one polaroid per reason (same order as $s['why']): [board colour, sky, time on the photo] */
$oohPolas = [
  ['#d4f36b', 'dusk', 'Day 1 · 6:58 PM'],
  ['#ff8ccf', 'day', 'Day 1 · 11:20 AM'],
  ['#ffd23f', 'night', 'Day 2 · 8:15 PM'],
  ['#8b7bff', 'day', 'Day 3 · 9:40 AM'],
];

/* ---------- a car, facing right, wheels on y = 0 ---------- */
$oohCar = function (string $cls): string {
  $wh = fn($x) => '<g transform="translate(' . $x . ' -10)"><g class="ooh-wh"><circle r="10"/><circle r="3.6" class="hub"/><path d="M0 -6.5V6.5M-6.5 0H6.5"/></g></g>';
  return '<g class="ooh-car ' . $cls . '">'
    . '<path class="beam" d="M112 -26L190 -40V-6L112 -18Z"/>'
    . '<path class="bd" d="M4 -12V-26Q4 -32 12 -33L30 -35L44 -50Q49 -54 58 -54H76Q85 -54 90 -47L99 -35L108 -33Q114 -31 114 -24V-12Z"/>'
    . '<path class="gl" d="M47 -37L55 -47H67V-37ZM72 -37V-47H82L89 -37Z"/>'
    . '<rect class="hl" x="106" y="-29" width="8" height="5" rx="2"/>'
    . $wh(28) . $wh(90) . '</g>';
};

/* ---------- the poster on the hoarding (drawn once, pasted in 4 sheets) ---------- */
$oohArt = '<g id="oohArt">'
  . '<rect x="100" y="48" width="400" height="160" fill="#5233ee"/>'
  . '<path d="M100 48H262L214 208H100Z" fill="#4429c9"/>'
  . '<text x="122" y="122" style="font:400 54px var(--disp);fill:#f4efe6">YOUR BRAND.</text>'
  . '<text x="124" y="164" style="font:italic 400 32px var(--serif);fill:#d4f36b">seen on the way home.</text>'
  . '<circle cx="446" cy="118" r="42" fill="#ffd23f" stroke="#17122b" stroke-width="4"/>'
  . '<text x="446" y="140" style="font:400 62px var(--disp);fill:#17122b" text-anchor="middle">#</text>'
  . '<rect x="100" y="186" width="400" height="22" fill="#ff8ccf"/>'
  . '<text x="300" y="202" style="font:400 14px var(--disp);letter-spacing:.18em;fill:#17122b" text-anchor="middle">YOURBRAND.IN · 2 KM AHEAD</text>'
  . '</g>';

/* ---------- the hero scene: one SVG, 600 × 340 ---------- */
ob_start(); ?>
<svg class="ooh-svg" viewBox="0 0 600 340" aria-hidden="true">
  <defs>
    <linearGradient id="oohBeam" x1="0" y1="0" x2="0" y2="1">
      <stop offset="0" stop-color="#fff2b8" stop-opacity=".75" />
      <stop offset="1" stop-color="#ffd23f" stop-opacity="0" />
    </linearGradient>
    <radialGradient id="oohGlow" cx=".5" cy=".5" r=".5">
      <stop offset="0" stop-color="#8b7bff" stop-opacity=".45" />
      <stop offset="1" stop-color="#8b7bff" stop-opacity="0" />
    </radialGradient>
    <?= $oohArt ?>
    <?php for ($i = 0; $i < 4; $i++): ?>
      <clipPath id="oohC<?= $i ?>"><rect class="ooh-cr" x="<?= 100 + $i * 100 ?>" y="48" width="100" height="160" /></clipPath>
    <?php endfor; ?>
  </defs>

  <!-- city behind -->
  <g class="ek-city">
    <rect x="0" y="188" width="60" height="110" /><rect x="64" y="160" width="44" height="138" />
    <rect x="496" y="150" width="50" height="148" /><rect x="550" y="196" width="60" height="102" />
    <g class="win">
      <rect x="12" y="204" width="8" height="8" /><rect x="34" y="226" width="8" height="8" /><rect x="76" y="178" width="8" height="8" />
      <rect x="90" y="212" width="8" height="8" /><rect x="508" y="170" width="8" height="8" /><rect x="526" y="206" width="8" height="8" />
      <rect x="562" y="214" width="8" height="8" /><rect x="584" y="240" width="8" height="8" />
    </g>
  </g>
  <ellipse class="ooh-glow" cx="300" cy="128" rx="300" ry="150" fill="url(#oohGlow)" />

  <!-- lamp beams (on once the poster is up) -->
  <g class="ooh-beams">
    <?php foreach ([170, 300, 430] as $x): ?>
      <path d="M<?= $x - 6 ?> 20H<?= $x + 6 ?>L<?= $x + 66 ?> 208H<?= $x - 66 ?>Z" fill="url(#oohBeam)" />
    <?php endforeach; ?>
  </g>

  <!-- the hoarding: legs, walkway, frame -->
  <g class="ooh-legs">
    <?php foreach ([164, 424] as $x): ?>
      <rect x="<?= $x ?>" y="216" width="12" height="76" rx="2" />
      <path d="M<?= $x ?> 222L<?= $x + 12 ?> 240L<?= $x ?> 258L<?= $x + 12 ?> 276L<?= $x ?> 292" />
    <?php endforeach; ?>
  </g>
  <rect class="ooh-frame" x="90" y="38" width="420" height="180" rx="6" />
  <!-- the empty site, with its checks -->
  <g class="ooh-blank">
    <rect x="100" y="48" width="400" height="160" />
    <path class="gr" d="M100 88H500M100 128H500M100 168H500M200 48V208M300 48V208M400 48V208" />
    <text x="116" y="70" class="sm">SITE 07 · AVAILABLE</text>
    <?php foreach (['Traffic', 'Audience', 'Visibility'] as $i => $c): ?>
      <g class="ooh-chk" data-ooh-chk>
        <circle cx="236" cy="<?= 100 + $i * 36 ?>" r="12" />
        <path d="M230 <?= 100 + $i * 36 ?>l4 4 8-8" />
        <text x="258" y="<?= 109 + $i * 36 ?>"><?= strtoupper($c) ?></text>
      </g>
    <?php endforeach; ?>
  </g>
  <!-- the poster, pasted up in 4 sheets -->
  <g class="ooh-art">
    <?php for ($i = 0; $i < 4; $i++): ?><use href="#oohArt" clip-path="url(#oohC<?= $i ?>)" /><?php endfor; ?>
    <path class="seam" d="M200 48V208M300 48V208M400 48V208" />
  </g>
  <g class="ooh-rolls">
    <?php for ($i = 0; $i < 4; $i++): ?><rect class="ooh-roll" x="<?= 98 + $i * 100 ?>" y="42" width="104" height="12" rx="6" /><?php endfor; ?>
  </g>
  <rect class="ooh-walk" x="84" y="214" width="432" height="8" rx="2" />
  <!-- lamps on their arms -->
  <g class="ooh-lamps">
    <?php foreach ([170, 300, 430] as $x): ?>
      <path class="arm" d="M<?= $x ?> 38V22" />
      <rect class="hd" x="<?= $x - 12 ?>" y="10" width="24" height="12" rx="4" />
      <rect class="bulb" x="<?= $x - 8 ?>" y="19" width="16" height="4" rx="2" />
    <?php endforeach; ?>
  </g>
  <!-- the site pin (only while the site is being checked) -->
  <g class="ooh-pin" data-ooh-pin>
    <circle class="ring" cx="366" cy="32" r="18" />
    <path class="pn" d="M366 48C361 38 348 30 348 18A18 18 0 1 1 384 18C384 30 371 38 366 48Z" />
    <text x="366" y="25">#</text>
  </g>

  <!-- road + traffic -->
  <rect class="ek-road" x="-20" y="290" width="640" height="50" />
  <path class="ek-lane" d="M-20 318H620" />
  <g transform="translate(0 308) scale(.78)"><g class="ooh-lane-far" data-ooh-car="far"><g transform="scale(-1 1)"><?= $oohCar('c2') ?></g></g></g>
  <g transform="translate(0 336)"><g class="ooh-lane-near" data-ooh-car="near"><?= $oohCar('c1') ?></g></g>
</svg>
<?php $oohScene = ob_get_clean();

/* mini billboard for the polaroids (the board takes the polaroid's colour) */
$oohMini = '<svg viewBox="0 0 200 140" aria-hidden="true">'
  . '<rect class="mb-g" x="-4" y="112" width="208" height="32"/>'
  . '<rect class="mb-lg" x="62" y="80" width="8" height="36"/><rect class="mb-lg" x="130" y="80" width="8" height="36"/>'
  . '<rect class="mb-fr" x="22" y="18" width="156" height="66" rx="4"/>'
  . '<rect x="28" y="24" width="144" height="54" fill="currentColor"/>'
  . '<text x="38" y="58" class="t">YOUR BRAND.</text>'
  . '<circle cx="150" cy="51" r="14" fill="#17122b"/><text x="150" y="58" class="h">#</text>'
  . '</svg>';

require APP_ROOT . '/includes/header.php';
?>

<!-- =====================================================================
     HERO — the hoarding goes up (ooh.js: scroll runs it)
     ===================================================================== -->
<section class="ek-hero" data-tone="ink" data-ek-hero>
  <div class="ek-hero-bg" aria-hidden="true"><i class="b1"></i><i class="b2"></i></div>
  <div class="container ek-c">
    <div class="ek-hero-grid">
      <?= ek_hero_copy($s, $team, $crumbs, $h1, $quote) ?>
      <div class="ek-stage" aria-hidden="true">
        <div class="ek-scene is-lit" data-ooh-scene>
          <?= $oohScene ?>
          <div class="ooh-proof" data-ooh-proof>
            <span class="ph"><?= $oohMini ?><i>Live</i></span>
            <b>Site 07 is live</b>
            <small>Day 1 · 7:42 PM · Sample</small>
          </div>
          <span class="ek-flash" data-ek-flash></span>
        </div>
        <?= ek_steps(['Plan', 'Install', 'Light up', 'Proof']) ?>
      </div>
    </div>
  </div>
  <p class="ek-hint" aria-hidden="true"><i></i>Scroll to put the poster up</p>
</section>

<!-- =====================================================================
     01 · THE PROBLEM — a sad billboard collects sticky notes
     ===================================================================== -->
<section class="ek-prob" id="problem" data-tone="paper" data-ek-prob>
  <div class="container ek-c">
    <div class="ek-prob-head">
      <?= ek_kick('01', 'the problem') ?>
      <h2 class="ek-h2" data-ek-up><?= ek_head($s['problem_title'], 3) ?></h2>
    </div>
    <div class="ek-prob-grid">
      <div class="ek-prob-copy"><?= ek_problems($s) ?></div>
      <figure class="ek-prob-vis ooh-sad" data-ek-vis aria-hidden="true">
        <div class="ooh-sad-bb">
          <div class="ooh-sad-board">
            <span class="lg">LOGO</span>
            <p>Visit our new showroom for the full range of products, with offers on all items this season. Terms and conditions apply. Call now or visit the website for more details.</p>
            <span class="ph">+91 00000 00000 · www.yourbrand.in · Sector 00, Near the Main Market</span>
          </div>
          <span class="ooh-sad-legs"></span>
          <?php foreach ($s['problems'] as $i => $p):
            [$t, $c] = $oohNotes[$i] ?? ['Problem ' . ($i + 1), 'sun']; ?>
            <span class="ooh-note n<?= $i + 1 ?> c-<?= e($c) ?>" data-ek-pv><b><?= $i + 1 ?></b><?= e($t) ?></span>
          <?php endforeach; ?>
        </div>
        <figcaption class="ek-vis-foot">An illustration of the problem, not a real site.</figcaption>
      </figure>
    </div>
  </div>
</section>

<!-- =====================================================================
     02 · SERVICES — a row of little billboards
     ===================================================================== -->
<section class="ek-svc ooh-svc" id="services" data-tone="ink">
  <div class="container ek-c">
    <div class="ek-head">
      <div>
        <?= ek_kick('02', 'services', 'lime') ?>
        <h2 class="ek-h2 light" data-ek-up><?= ek_head($s['offer_title']) ?></h2>
      </div>
      <p class="ek-lede light" data-ek-up>From picking the site to the photo of it live. Pick one format, or let us plan the whole mix.</p>
    </div>
    <ul class="ooh-boards">
      <?php foreach ($s['offers'] as $i => [$t, $d]):
        [$ic, $fmt] = $oohBoards[$i] ?? ['billboard', 'Outdoor'];
        $col = $oohCols[$i % count($oohCols)]; ?>
        <li class="ooh-bb c-<?= e($col) ?>" data-ek-pop data-r="<?= $i % 2 ? 4 : -4 ?>">
          <div class="ooh-bb-top" aria-hidden="true"><i></i><i></i></div>
          <div class="ooh-bb-board">
            <span class="no"><?= sprintf('%02d', $i + 1) ?></span>
            <span class="bi"><?= icon($ic, 'ic') ?></span>
            <h3><?= e($t) ?></h3>
          </div>
          <span class="ooh-bb-legs" aria-hidden="true"></span>
          <p class="ooh-bb-txt"><?= e($d) ?></p>
          <p class="ooh-bb-ft"><?= e($fmt) ?></p>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<!-- =====================================================================
     03 · WHY US — photo-proof polaroids
     ===================================================================== -->
<section class="ek-why ooh-why" data-tone="paper">
  <div class="container ek-c">
    <div class="ek-head">
      <div>
        <?= ek_kick('03', 'why us') ?>
        <h2 class="ek-h2" data-ek-up><?= ek_head($s['why_title']) ?></h2>
      </div>
      <p class="ek-lede" data-ek-up>Every site we put up comes back to you as a photo. Here is what each one stands for.</p>
    </div>
    <ul class="ooh-polas">
      <?php foreach ($s['why'] as $i => $w):
        [$bc, $sky, $time] = $oohPolas[$i] ?? ['#d4f36b', 'day', 'Day 1']; ?>
        <li class="ooh-pola" style="--rot:<?= [-3, 2.5, -1.5, 3][$i % 4] ?>deg" data-ek-pop data-r="<?= $i % 2 ? 12 : -12 ?>">
          <span class="tape" aria-hidden="true"></span>
          <span class="ph sky-<?= e($sky) ?>" style="color:<?= e($bc) ?>" aria-hidden="true"><?= $oohMini ?><i><?= icon('check', 'ic') ?>Live</i><small><?= e($time) ?></small></span>
          <p><?= e($w) ?></p>
          <small class="no">Proof <?= sprintf('%02d', $i + 1) ?> · Sample</small>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<?= ek_faq($s['faqs']) ?>

<?php
$oohCtaArt = '<svg viewBox="0 0 240 170">'
  . '<g class="ooh-cta-bulbs">' . implode('', array_map(fn($x) => '<circle cx="' . $x . '" cy="14" r="5"/>', range(36, 204, 21))) . '</g>'
  . '<rect x="24" y="24" width="192" height="96" rx="6" fill="#17122b" stroke="#f4efe6" stroke-width="3"/>'
  . '<rect x="32" y="32" width="176" height="80" fill="#d4f36b"/>'
  . '<text x="46" y="82" class="t">YOUR CITY.</text>'
  . '<circle cx="182" cy="72" r="20" fill="#5233ee" stroke="#17122b" stroke-width="3"/><text x="182" y="83" class="h">#</text>'
  . '<rect x="70" y="120" width="10" height="44" fill="#f4efe6"/><rect x="160" y="120" width="10" height="44" fill="#f4efe6"/>'
  . '</svg>';
echo ek_cta($s, '04', $oohCtaArt, 'Pick the road. <em>We’ll put your brand on it.</em>',
  'Share your city, audience, budget and dates. We will suggest the sites and formats and send you an OOH media plan.', $wa, [0, 1, 4, 6]);
echo ek_related($related, $team, '05');
?>

<?php require APP_ROOT . '/includes/footer.php'; ?>
