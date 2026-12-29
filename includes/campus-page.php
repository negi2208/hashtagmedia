<?php
/* =====================================================================
   CAMPUS ACTIVATION — custom service page (service.php)
   Same colours / fonts as the other event pages, dark on top.
   Hero: a college campus. Scrolling plans the stall, gets the college's
      permission stamped, sets the stall up as students walk in, then
      films it on a phone and posts it.
   01 the problem: a campus notice board, one pinned note per problem.
   02 services: a campus map; each service lights its spot on the map.
   03 why us: access passes on lanyards.
   Then FAQ, let's talk, related.
   Text comes from includes/services-data.php ('campus-activation').
   Shared parts: includes/ev-kit.php · Styles: assets/css/ev-kit.css +
   assets/css/campus.css · Animation: assets/js/ev-kit.js + assets/js/campus.js
   The drawings are illustrations, not a real college or client.
   ===================================================================== */

$h1 = ek_h1($s['h1'], ['That']);
$quote = ek_quote($s);
$wa = whatsapp_link('Hi Hashtag Media, we want to plan a campus activation.');

/* ---------- a student, standing on (0, 0), about 50 tall ---------- */
$cpKid = function (string $shirt, string $skin, bool $phone = false): string {
  $h = '<path class="cp-o c-' . $shirt . '" d="M-11 0V-19Q-11 -31 0 -31Q11 -31 11 -19V0Z"/>'
    . '<circle class="cp-o ' . $skin . '" cx="0" cy="-39" r="8.5"/>'
    . '<path class="cp-hair" d="M-9 -40Q-10 -50 0 -50Q10 -50 9 -40Q3 -45 -9 -40Z"/>';
  if ($phone) $h .= '<rect class="cp-o c-night" x="6" y="-27" width="7" height="12" rx="1.5"/>';
  return $h;
};
/* students: [x, y, shirt, skin, phone, comes in from (-1 left / 1 right)] */
$cpKids = [
  [120, 322, 'sun', 'cp-sk2', false, -1],
  [152, 332, 'pink', 'cp-sk1', true, -1],
  [188, 318, 'lilac', 'cp-sk3', false, -1],
  [252, 338, 'coral', 'cp-sk1', false, -1],
  [344, 338, 'lime', 'cp-sk2', true, 1],
  [400, 326, 'cream', 'cp-sk3', false, 1],
  [500, 320, 'pink', 'cp-sk2', false, 1],
  [532, 333, 'sun', 'cp-sk1', true, 1],
];

/* the stall roof, cut into stripes */
$cpRoof = '';
for ($i = 0; $i < 6; $i++) {
  $tx = 238 + $i * 124 / 6; $tx2 = 238 + ($i + 1) * 124 / 6;
  $bx = 214 + $i * 172 / 6; $bx2 = 214 + ($i + 1) * 172 / 6;
  $cpRoof .= '<polygon class="cp-stripe ' . ($i % 2 ? 'b' : 'a') . '" points="' . round($tx, 1) . ',170 ' . round($tx2, 1) . ',170 ' . round($bx2, 1) . ',198 ' . round($bx, 1) . ',198"/>';
}
/* the scalloped edge under the roof */
$cpVal = 'M214 198H386V206';
for ($i = 8; $i > 0; $i--) $cpVal .= 'A10.75 8 0 0 1 ' . round(214 + ($i - 1) * 21.5, 1) . ' 206';
$cpVal .= 'Z';

ob_start(); ?>
<svg class="cp-svg" viewBox="0 0 600 340" aria-hidden="true">
  <!-- the college -->
  <g class="cp-bld">
    <rect class="cp-tower" x="276" y="24" width="48" height="56" />
    <polygon class="cp-tower" points="268,27 300,4 332,27" />
    <circle class="cp-clock" cx="300" cy="46" r="11" />
    <path class="cp-hand" d="M300 46V39M300 46L305 49" />
    <rect class="cp-wall" x="140" y="112" width="320" height="150" />
    <polygon class="cp-roof" points="126,115 300,60 474,115" />
    <rect class="cp-band" x="196" y="96" width="208" height="14" rx="2" />
    <text class="cp-band-t" x="300" y="106.5">CAMPUS</text>
    <?php foreach ([158, 198, 238, 348, 388, 428] as $cx): ?>
      <rect class="cp-col" x="<?= $cx ?>" y="122" width="14" height="140" />
    <?php endforeach; ?>
    <?php foreach ([[176, 140], [216, 140], [366, 140], [406, 140], [176, 200], [216, 200], [366, 200], [406, 200]] as [$wx, $wy]): ?>
      <rect class="cp-win" x="<?= $wx ?>" y="<?= $wy ?>" width="18" height="34" rx="9" />
    <?php endforeach; ?>
    <path class="cp-door" d="M276 262V214Q276 194 300 194Q324 194 324 214V262Z" />
    <rect class="cp-step" x="120" y="262" width="360" height="9" />
  </g>
  <g class="cp-tree"><rect class="cp-trunk" x="66" y="210" width="10" height="64" /><circle cx="71" cy="196" r="34" /><circle cx="48" cy="222" r="22" /><circle cx="96" cy="220" r="22" /></g>
  <g class="cp-tree"><rect class="cp-trunk" x="524" y="210" width="10" height="64" /><circle cx="529" cy="196" r="34" /><circle cx="506" cy="222" r="22" /><circle cx="554" cy="220" r="22" /></g>
  <rect class="cp-lawn" x="-40" y="271" width="680" height="80" />
  <polygon class="cp-path" points="276,271 324,271 392,350 208,350" />

  <!-- 01 · the plan: a dashed outline of the stall -->
  <g class="cp-plan" data-cp-plan>
    <g data-cp-pp><polygon class="cp-dash" points="214,198 238,170 362,170 386,198" /><text class="cp-plan-t" x="300" y="160">STALL PLAN</text></g>
    <g data-cp-pp><path class="cp-dash" d="M226 206V290M374 206V290" /></g>
    <g data-cp-pp><rect class="cp-dash" x="216" y="238" width="168" height="54" rx="4" /></g>
    <g data-cp-pp><path class="cp-dash" d="M214 304H386M214 298V310M386 298V310" /><circle class="cp-dash" cx="452" cy="232" r="30" /></g>
  </g>

  <!-- 03 · the stall -->
  <g class="cp-stall" data-cp-stall>
    <rect class="cp-post" x="223" y="204" width="6" height="86" />
    <rect class="cp-post" x="371" y="204" width="6" height="86" />
    <g data-cp-canopy>
      <?= $cpRoof ?>
      <polygon class="cp-roof-o" points="214,198 238,170 362,170 386,198" />
      <path class="cp-val" d="<?= $cpVal ?>" />
      <text class="cp-val-t" x="300" y="205">TRY · PLAY · WIN</text>
    </g>
    <?php foreach ([[244, 'sun'], [262, 'coral'], [280, 'lime'], [320, 'pink'], [338, 'sun'], [356, 'lilac']] as [$cx, $cc]): ?>
      <g transform="translate(<?= $cx ?> 236)"><g data-cp-can><rect class="cp-o c-<?= $cc ?>" x="-5" y="-15" width="10" height="15" rx="2" /></g></g>
    <?php endforeach; ?>
    <rect class="cp-ctr" x="220" y="242" width="160" height="50" rx="4" />
    <rect class="cp-top" x="214" y="234" width="172" height="10" rx="2" />
    <circle class="cp-logo" cx="300" cy="268" r="14" />
    <text class="cp-logo-t" x="300" y="274.5">#</text>
  </g>
  <!-- the prize wheel -->
  <g class="cp-wbox" data-cp-wbox>
    <path class="cp-stand" d="M452 262L438 300M452 262L466 300" />
    <g transform="translate(452 232)"><g data-cp-wheel>
      <?php $segC = ['lime', 'pink', 'sun', 'violet', 'lime', 'pink', 'sun', 'violet'];
      for ($i = 0; $i < 8; $i++):
        $a1 = deg2rad($i * 45 - 90); $a2 = deg2rad(($i + 1) * 45 - 90); ?>
        <path class="cp-seg c-<?= $segC[$i] ?>" d="M0 0L<?= round(30 * cos($a1), 2) ?> <?= round(30 * sin($a1), 2) ?>A30 30 0 0 1 <?= round(30 * cos($a2), 2) ?> <?= round(30 * sin($a2), 2) ?>Z" />
      <?php endfor; ?>
      <circle class="cp-rim" r="30" />
      <circle class="cp-hub" r="6" />
    </g></g>
    <polygon class="cp-ptr" points="446,196 458,196 452,207" />
  </g>

  <!-- the students -->
  <?php foreach ($cpKids as [$x, $y, $shirt, $skin, $phone, $side]): ?>
    <g transform="translate(<?= $x ?> <?= $y ?>)"><g class="cp-kid" data-cp-kid="<?= $side ?>"><?= $cpKid($shirt, $skin, $phone) ?></g></g>
  <?php endforeach; ?>

  <!-- 02 · the college's permission (ends up pinned in the corner) -->
  <g transform="translate(18 14) scale(.62)"><g class="cp-perm" data-cp-perm>
    <rect class="cp-paper" x="0" y="0" width="150" height="100" rx="6" />
    <rect class="cp-paper-hd" x="1.5" y="1.5" width="147" height="21" rx="5" />
    <text class="cp-paper-t" x="75" y="16">PERMISSION</text>
    <path class="cp-ln" d="M14 36H136M14 48H118M14 60H128" />
    <path class="cp-sign" d="M16 84q6 -14 12 0t12 0t10 -6" />
    <g transform="translate(100 74) rotate(-12)"><g class="cp-ok" data-cp-ok><rect x="-38" y="-12" width="76" height="24" rx="4" /><text y="5">APPROVED</text></g></g>
  </g></g>

  <!-- 04 · coverage: the phone films it and posts it -->
  <g transform="translate(24 128) rotate(-8 38 69)"><g class="cp-phone" data-cp-phone>
    <rect class="cp-ph" x="0" y="0" width="76" height="138" rx="13" />
    <rect class="cp-scr" x="6" y="14" width="64" height="110" rx="7" />
    <circle class="cp-rec" cx="16" cy="25" r="3.5" /><text class="cp-rec-t" x="23" y="28">REC</text>
    <polygon class="cp-mini a" points="20,64 28,52 48,52 56,64" />
    <rect class="cp-mini b" x="22" y="64" width="32" height="20" rx="2" />
    <circle class="cp-mini c" cx="15" cy="92" r="4" /><circle class="cp-mini c" cx="38" cy="95" r="4" /><circle class="cp-mini c" cx="61" cy="92" r="4" />
    <g transform="translate(55 44)"><g data-cp-heart><path class="cp-heart" d="M0 6C-10 -1 -8 -9 -3 -9C-1 -9 0 -7 0 -6C0 -7 1 -9 3 -9C8 -9 10 -1 0 6Z" /></g></g>
    <g transform="translate(38 111)"><g data-cp-posted><rect class="cp-post-p" x="-24" y="-8" width="48" height="16" rx="8" /><text class="cp-post-t" y="3.5">POSTED</text></g></g>
  </g></g>
</svg>
<?php $cpScene = ob_get_clean();

/* 01 · one pinned note per problem (same order as $s['problems']): [icon, short note, colour, tilt] */
$cpNotes = [
  ['smartphone', 'Scrolled past in a second', 'sun', -3],
  ['file', 'Approval still pending', 'cream', 2],
  ['tent', 'Packed up and forgotten', 'pink', -2],
  ['search', 'So, what did it deliver?', 'lime', 3],
  ['truck', 'Five colleges, five vendors', 'lilac', -2],
];

/* 02 · the campus map: one spot per service (same order as $s['offers'])
   [icon, label, x %, y %, label side: c / l (sits left) / r (sits right)] */
$cpSpots = [
  ['tent', 'Stall on the quad', 50, 49, 'c'],
  ['gift', 'Sampling at the canteen', 32, 62, 'r'],
  ['award', 'Contest at the auditorium', 69, 14, 'l'],
  ['edit', 'Sign-up desk at the library', 30, 16, 'r'],
  ['pin', 'On to the next campus', 92, 6, 'l'],
  ['video', 'Filmed and posted', 64, 67, 'l'],
];
$cpIcons = ['tent', 'gift', 'award', 'edit', 'pin', 'video'];

/* 03 · access passes: [icon, colour, tilt] per reason */
$cpPasses = [['video', 'lime', -5], ['file', 'pink', 4], ['users', 'sun', -3], ['globe', 'lilac', 5]];

require APP_ROOT . '/includes/header.php';
?>

<!-- =====================================================================
     HERO — plan, permission, activate, coverage (campus.js: scroll runs it)
     ===================================================================== -->
<section class="ek-hero" data-tone="ink" data-ek-hero>
  <div class="ek-hero-bg" aria-hidden="true"><i class="b1"></i><i class="b2"></i></div>
  <div class="container ek-c">
    <div class="ek-hero-grid">
      <?= ek_hero_copy($s, $team, $crumbs, $h1, $quote) ?>
      <div class="ek-stage" aria-hidden="true">
        <div class="ek-scene" data-cp-scene>
          <?= $cpScene ?>
          <div class="ek-rep" data-cp-rep>
            <p class="ek-rep-hd"><b>Campus day</b><span>Sample</span></p>
            <ul>
              <li><?= icon('check', 'ic') ?>Permission in place</li>
              <li><?= icon('check', 'ic') ?>Sign-ups captured</li>
              <li><?= icon('check', 'ic') ?>Content posted</li>
            </ul>
          </div>
        </div>
        <?= ek_steps(['Plan', 'Permission', 'Activate', 'Coverage']) ?>
      </div>
    </div>
  </div>
  <p class="ek-hint" aria-hidden="true"><i></i>Scroll to run the campus day</p>
</section>

<!-- =====================================================================
     01 · THE PROBLEM — the notice board
     ===================================================================== -->
<section class="ek-prob" id="problem" data-tone="paper" data-ek-prob>
  <div class="container ek-c">
    <div class="ek-prob-head">
      <?= ek_kick('01', 'the problem') ?>
      <h2 class="ek-h2" data-ek-up><?= ek_head($s['problem_title'], 3) ?></h2>
    </div>
    <div class="ek-prob-grid">
      <div class="ek-prob-copy"><?= ek_problems($s) ?></div>
      <figure class="ek-prob-vis cp-board" data-ek-vis aria-hidden="true">
        <p class="cp-board-hd"><b>Campus notice board</b><span class="ek-chip">Sample</span></p>
        <ul class="cp-notes">
          <?php foreach ($s['problems'] as $i => $p):
            [$ic, $note, $col, $tilt] = $cpNotes[$i] ?? ['x-circle', 'Problem ' . ($i + 1), 'cream', 0]; ?>
            <li class="cp-note t<?= $i + 1 ?> c-<?= e($col) ?>" style="--r:<?= (int) $tilt ?>deg" data-ek-pv>
              <span class="cp-tack"></span>
              <?= icon($ic, 'ic') ?>
              <p><?= e($note) ?></p>
              <span class="cp-q">?</span>
            </li>
          <?php endforeach; ?>
        </ul>
        <figcaption class="ek-vis-foot cp-foot">An illustration of the problem, not a real campus.</figcaption>
      </figure>
    </div>
  </div>
</section>

<!-- =====================================================================
     02 · SERVICES — the campus map lights a spot per service
     ===================================================================== -->
<section class="ek-svc cp-svc" id="services" data-tone="ink" data-cp-svc>
  <div class="container ek-c">
    <div class="ek-head">
      <div>
        <?= ek_kick('02', 'services', 'lime') ?>
        <h2 class="ek-h2 light" data-ek-up><?= ek_head($s['offer_title']) ?></h2>
      </div>
      <p class="ek-lede light" data-ek-up>Stalls, sampling, contests and sign-ups inside the college, and the content online after it. Take one part, or let us run the whole campus plan.</p>
    </div>
    <div class="cp-svc-grid">
      <figure class="cp-map-wrap" data-cp-map aria-hidden="true">
        <div class="cp-map">
          <svg viewBox="0 0 420 440">
            <rect class="cp-m-bg" x="0" y="0" width="420" height="440" rx="20" />
            <path class="cp-m-path" d="M210 440V270M210 215L95 300M210 215L340 110M210 215L90 115M210 215L330 330M210 160V85M262 80L420 22" />
            <circle class="cp-m-grass" cx="210" cy="215" r="58" />
            <circle class="cp-m-fount" cx="210" cy="215" r="14" />
            <rect class="cp-m-b" x="150" y="28" width="120" height="58" rx="6" /><text class="cp-m-t" x="210" y="62">MAIN BLOCK</text>
            <rect class="cp-m-b" x="22" y="70" width="104" height="66" rx="6" /><text class="cp-m-t" x="74" y="107">LIBRARY</text>
            <rect class="cp-m-b" x="290" y="62" width="112" height="82" rx="6" /><text class="cp-m-t" x="346" y="107">AUDITORIUM</text>
            <rect class="cp-m-b" x="22" y="272" width="112" height="70" rx="6" /><text class="cp-m-t" x="78" y="311">CANTEEN</text>
            <rect class="cp-m-grass" x="270" y="296" width="132" height="82" rx="10" /><text class="cp-m-t" x="336" y="364">FEST GROUND</text>
            <rect class="cp-m-b" x="176" y="400" width="68" height="24" rx="4" /><text class="cp-m-t" x="210" y="416">GATE</text>
            <?php foreach ([[40, 190], [64, 214], [380, 200], [356, 226], [150, 380], [270, 400], [40, 400]] as [$tx, $ty]): ?>
              <circle class="cp-m-tree" cx="<?= $tx ?>" cy="<?= $ty ?>" r="11" />
            <?php endforeach; ?>
            <!-- the walk from the gate to each spot -->
            <path class="cp-walk" data-cp-walk d="M210 398V272" />
            <path class="cp-walk" data-cp-walk d="M176 238Q150 256 136 272" />
            <path class="cp-walk" data-cp-walk d="M246 190Q268 106 290 64" />
            <path class="cp-walk" data-cp-walk d="M174 190Q150 112 128 72" />
            <path class="cp-walk" data-cp-walk d="M266 82Q340 50 386 28" />
            <path class="cp-walk" data-cp-walk d="M246 242Q258 274 268 296" />
          </svg>
          <?php foreach ($cpSpots as $i => [$ic, $label, $x, $y, $side]): ?>
            <span class="cp-spot s-<?= e($side) ?>" style="--x:<?= $x ?>;--y:<?= $y ?>" data-cp-spot><i><?= icon($ic, 'ic') ?></i><b><?= e($label) ?></b></span>
          <?php endforeach; ?>
        </div>
        <figcaption class="ek-vis-foot light">An illustration, not a real campus.</figcaption>
      </figure>
      <ol class="cp-list">
        <?php foreach ($s['offers'] as $i => [$t, $d]): ?>
          <li class="cp-card" data-cp-card>
            <span class="ic"><?= icon($cpIcons[$i] ?? 'check', 'ic') ?></span>
            <div>
              <span class="no"><?= sprintf('%02d', $i + 1) ?></span>
              <h3><?= e($t) ?></h3>
              <p><?= e($d) ?></p>
            </div>
          </li>
        <?php endforeach; ?>
      </ol>
    </div>
  </div>
</section>

<!-- =====================================================================
     03 · WHY US — access passes
     ===================================================================== -->
<section class="ek-why cp-why" data-tone="paper">
  <div class="container ek-c">
    <div class="ek-head">
      <div>
        <?= ek_kick('03', 'why us') ?>
        <h2 class="ek-h2" data-ek-up><?= ek_head($s['why_title'], 2) ?></h2>
      </div>
      <p class="ek-lede" data-ek-up>One team plans the day, sorts the permissions, runs it on the ground and posts it online.</p>
    </div>
    <ul class="cp-passes">
      <?php foreach ($s['why'] as $i => $w):
        [$ic, $col, $tilt] = $cpPasses[$i] ?? ['check', 'lime', 0]; ?>
        <li class="cp-pass c-<?= e($col) ?>" data-ek-pop data-r="<?= (int) $tilt ?>">
          <span class="cp-strap" aria-hidden="true"></span>
          <div class="cp-card-p">
            <p class="cp-pass-hd"><b>Access pass</b><span><?= sprintf('%02d', $i + 1) ?></span></p>
            <span class="cp-pass-ic" aria-hidden="true"><?= icon($ic, 'ic') ?></span>
            <p class="cp-pass-t"><?= e($w) ?></p>
            <span class="cp-pass-bar" aria-hidden="true"></span>
          </div>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<?= ek_faq($s['faqs']) ?>

<?php
$cpCtaArt = '<svg viewBox="0 0 200 140">'
  . '<ellipse class="cp-cta-sh" cx="100" cy="130" rx="62" ry="7"/>'
  . '<path class="cp-cta-base" d="M52 66V100Q100 122 148 100V66L100 84Z"/>'
  . '<path class="cp-cta-top" d="M100 18L188 52L100 86L12 52Z"/>'
  . '<text class="cp-cta-t" x="100" y="60">#</text>'
  . '<g class="cp-cta-tas"><path class="cp-cta-cord" d="M100 52L160 60V104"/><rect class="cp-cta-end" x="153" y="102" width="14" height="20" rx="4"/></g>'
  . '</svg>';
echo ek_cta($s, '04', $cpCtaArt, 'Pick the colleges. <em>We’ll plan the campus day.</em>',
  'Share your product, the cities or colleges you want, your dates and what you want students to do: try it, sign up or download. We will send you a campus activation plan with timelines.', $wa, [0, 1, 3, 4]);
echo ek_related($related, $team, '05');
?>

<?php require APP_ROOT . '/includes/footer.php'; ?>
