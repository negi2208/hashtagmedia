<?php
/* =====================================================================
   BRAND MERCHANDISE & CORPORATE GIFTS — custom service page (service.php)
   Same colours / fonts as the other service pages, dark on top.
   Hero: a gift box. Scrolling approves the sample, brands each item,
      packs them into the box, ties the bow and sends it out.
   01 the problem: a quality-check table, one rejected item per problem.
   02 services: an order slip that prints one line per service.
   03 why us: approved stamps.
   Then FAQ, let's talk, related.
   Text comes from includes/services-data.php ('brand-merchandise').
   Shared parts: includes/ev-kit.php · Styles: assets/css/ev-kit.css +
   assets/css/merch.css · Animation: assets/js/ev-kit.js + assets/js/merch.js
   The drawings are illustrations, not client products.
   ===================================================================== */

$h1 = ek_h1($s['h1'], ['People']);
$quote = ek_quote($s);
$wa = whatsapp_link('Hi Hashtag Media, we need branded merchandise / corporate gifts.');

/* ---------- the items, each drawn around (0, 0), about 90 wide ---------- */
$mcLogo = fn(float $x, float $y, float $r, string $c) => '<g transform="translate(' . $x . ' ' . $y . ')"><g class="mc-logo"><circle r="' . $r . '" class="lg c-' . $c . '"/><text y="' . round($r * .38, 1) . '" style="font-size:' . round($r * 1.15) . 'px">#</text></g></g>';
$mcItem = function (string $kind) use ($mcLogo): string {
  switch ($kind) {
    case 'tee':
      return '<path class="mc-o c-cream" d="M-24 -34L-9 -39Q0 -31 9 -39L24 -34L42 -17L31 -5L22 -11V38H-22V-11L-31 -5L-42 -17Z"/><path class="mc-l" d="M-9 -39Q0 -26 9 -39"/>' . $mcLogo(0, -4, 11, 'sun');
    case 'bottle':
      return '<rect class="mc-o c-night" x="-8" y="-50" width="16" height="12" rx="3"/><rect class="mc-o c-lime" x="-13" y="-40" width="26" height="80" rx="10"/><path class="mc-l" d="M-13 -20H13M-13 26H13"/>' . $mcLogo(0, 3, 9, 'violet');
    case 'mug':
      return '<path class="mc-o c-none" d="M14 -16H22Q32 -16 32 -4Q32 8 22 8H14"/><rect class="mc-o c-pink" x="-26" y="-28" width="42" height="54" rx="6"/><ellipse class="mc-o c-night" cx="-5" cy="-28" rx="21" ry="4"/>' . $mcLogo(-5, 0, 11, 'cream');
    case 'note':
      return '<rect class="mc-o c-violet" x="-27" y="-36" width="54" height="72" rx="5"/><rect class="mc-o c-night" x="-27" y="-36" width="10" height="72" rx="3"/><path class="mc-l w" d="M17 -36V36"/>' . $mcLogo(3, -6, 12, 'lime');
    case 'tote':
      return '<path class="mc-o c-none" d="M-13 -14V-26Q-13 -38 0 -38Q13 -38 13 -26V-14"/><path class="mc-o c-sun" d="M-28 -14H28L32 38H-32Z"/>' . $mcLogo(0, 12, 12, 'violet');
    case 'cap':
      return '<path class="mc-o c-coral" d="M6 10H44Q46 20 32 20H-30Z"/><path class="mc-o c-coral" d="M-30 12Q-32 -28 0 -28Q30 -28 30 12Z"/><circle class="mc-o c-night" cx="0" cy="-28" r="3.5"/><path class="mc-l" d="M0 -26Q-8 -6 -6 12M0 -26Q10 -6 12 12"/>' . $mcLogo(-12, -4, 8.5, 'cream');
  }
  return '';
};
/* hero spots, fanned over the open box: [kind, x, y] */
$mcFan = [['note', 104, 236], ['mug', 156, 140], ['tee', 248, 92], ['tote', 352, 92], ['bottle', 444, 140], ['cap', 496, 236]];

ob_start(); ?>
<svg class="mc-svg" viewBox="40 30 520 296" aria-hidden="true">
  <ellipse class="mc-floor" cx="300" cy="304" rx="220" ry="16" />
  <!-- the box -->
  <g class="mc-box" data-mc-pack>
    <polygon class="mc-in" points="236,216 254,202 346,202 364,216" />
    <rect class="mc-bx" x="236" y="214" width="128" height="86" rx="4" />
    <rect class="mc-rb" x="291" y="214" width="18" height="86" />
    <g class="mc-label" data-mc-label>
      <rect x="244" y="252" width="44" height="38" rx="3" />
      <text x="266" y="265">PAN INDIA</text>
      <path d="M250 272V284M253 272V284M257 272V284M259 272V284M263 272V284M267 272V284M269 272V284M273 272V284M277 272V284M280 272V284" />
    </g>
  </g>
  <!-- the items -->
  <?php foreach ($mcFan as $i => [$kind, $x, $y]): ?>
    <g transform="translate(<?= $x ?> <?= $y ?>)">
      <g class="mc-item mc-<?= $kind ?>" data-mc-item="<?= $kind ?>"><?= $mcItem($kind) ?>
        <?php if ($kind === 'tee'): ?>
          <g class="mc-tag" data-mc-tag><rect x="12" y="-56" width="46" height="16" rx="8" /><text x="35" y="-45">SAMPLE</text></g>
          <g transform="translate(4 24) rotate(-14)"><g class="mc-ok" data-mc-ok><rect x="-38" y="-11" width="76" height="22" rx="4" /><text y="5">APPROVED</text></g></g>
        <?php endif; ?>
      </g>
    </g>
  <?php endforeach; ?>
  <!-- the lid (open by default, closes as you scroll) -->
  <g class="mc-lid" data-mc-pack><g data-mc-lid>
    <rect class="mc-bx l" x="228" y="194" width="144" height="26" rx="4" />
    <rect class="mc-rb" x="291" y="194" width="18" height="26" />
    <g class="mc-bow" data-mc-bow>
      <path class="mc-rb" d="M300 194C284 172 262 178 270 190C276 198 290 196 300 194Z" />
      <path class="mc-rb" d="M300 194C316 172 338 178 330 190C324 198 310 196 300 194Z" />
      <circle class="mc-rb" cx="300" cy="192" r="6" />
    </g>
  </g></g>
</svg>
<?php $mcScene = ob_get_clean();

/* 01 · one rejected item per problem (same order as $s['problems']): [item, short reason] */
$mcQc = [
  ['mug', 'Logo stuck on, never used'],
  ['tee', 'Not the colour you approved'],
  ['note', 'Three vendors, three delays'],
  ['tote', 'Arrived after the event'],
  ['cap', 'Nothing to do with the campaign'],
];

/* 02 · icon per service line on the order slip (same order as $s['offers']) */
$mcIcons = ['gift', 'calendar', 'bag', 'heart', 'palette', 'box', 'check-circle', 'truck'];

/* 03 · stamp colour per reason */
$mcStamps = ['lime', 'pink', 'sun', 'lilac'];

require APP_ROOT . '/includes/header.php';
?>

<!-- =====================================================================
     HERO — sample, brand, pack, deliver (merch.js: scroll runs it)
     ===================================================================== -->
<section class="ek-hero" data-tone="ink" data-ek-hero>
  <div class="ek-hero-bg" aria-hidden="true"><i class="b1"></i><i class="b2"></i></div>
  <div class="container ek-c">
    <div class="ek-hero-grid">
      <?= ek_hero_copy($s, $team, $crumbs, $h1, $quote) ?>
      <div class="ek-stage" aria-hidden="true">
        <div class="ek-scene" data-mc-scene>
          <?= $mcScene ?>
          <div class="ek-rep" data-mc-rep>
            <p class="ek-rep-hd"><b>Gift order</b><span>Sample</span></p>
            <ul>
              <li><?= icon('check', 'ic') ?>Sample approved</li>
              <li><?= icon('check', 'ic') ?>Branded &amp; packed</li>
              <li><?= icon('check', 'ic') ?>Dispatched pan India</li>
            </ul>
          </div>
        </div>
        <?= ek_steps(['Sample', 'Brand', 'Pack', 'Deliver']) ?>
      </div>
    </div>
  </div>
  <p class="ek-hint" aria-hidden="true"><i></i>Scroll to pack the gift</p>
</section>

<!-- =====================================================================
     01 · THE PROBLEM — the quality-check table
     ===================================================================== -->
<section class="ek-prob" id="problem" data-tone="paper" data-ek-prob>
  <div class="container ek-c">
    <div class="ek-prob-head">
      <?= ek_kick('01', 'the problem') ?>
      <h2 class="ek-h2" data-ek-up><?= ek_head($s['problem_title'], 3) ?></h2>
    </div>
    <div class="ek-prob-grid">
      <div class="ek-prob-copy"><?= ek_problems($s) ?></div>
      <figure class="ek-prob-vis mc-qc" data-ek-vis aria-hidden="true">
        <p class="mc-qc-hd"><b>Quality check · Batch 01</b><span class="ek-chip">Sample</span></p>
        <ul class="mc-qc-grid">
          <?php foreach ($s['problems'] as $i => $p):
            [$kind, $why] = $mcQc[$i] ?? ['box', 'Problem ' . ($i + 1)]; ?>
            <li class="mc-qc-tile t<?= $i + 1 ?>" data-ek-pv>
              <svg viewBox="-55 -55 110 110"><g class="mc-bad mc-<?= e($kind) ?>"><?= $mcItem($kind) ?></g></svg>
              <p><?= e($why) ?></p>
              <span class="mc-rej">Rejected</span>
            </li>
          <?php endforeach; ?>
        </ul>
        <figcaption class="ek-vis-foot">An illustration of the problem, not real products.</figcaption>
      </figure>
    </div>
  </div>
</section>

<!-- =====================================================================
     02 · SERVICES — the order slip prints a line per service
     ===================================================================== -->
<section class="ek-svc mc-svc" id="services" data-tone="ink" data-mc-svc>
  <div class="container ek-c">
    <div class="ek-head">
      <div>
        <?= ek_kick('02', 'services', 'lime') ?>
        <h2 class="ek-h2 light" data-ek-up><?= ek_head($s['offer_title']) ?></h2>
      </div>
      <p class="ek-lede light" data-ek-up>From picking the product to the box landing on the desk. Take one part, or let us run the whole order.</p>
    </div>
    <div class="mc-svc-grid">
      <figure class="mc-slip-wrap" data-mc-slip aria-hidden="true">
        <span class="mc-printer"><i></i></span>
        <div class="mc-slip">
          <p class="mc-slip-hd"><b>Hashtag Media</b><span>Gift order · Sample</span></p>
          <ol>
            <?php foreach ($s['offers'] as $i => [$t]): ?>
              <li data-mc-line><span class="n"><?= sprintf('%02d', $i + 1) ?></span><span class="t"><?= e($t) ?></span><span class="ck"><?= icon('check', 'ic') ?></span></li>
            <?php endforeach; ?>
          </ol>
          <p class="mc-slip-ft"><b>One team</b><span>from pick to delivery</span></p>
          <span class="mc-slip-bar"></span>
          <p class="mc-slip-ty">thank you!</p>
        </div>
      </figure>
      <ol class="mc-list">
        <?php foreach ($s['offers'] as $i => [$t, $d]): ?>
          <li class="mc-card" data-mc-card>
            <span class="ic"><?= icon($mcIcons[$i] ?? 'check', 'ic') ?></span>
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
     03 · WHY US — approved stamps
     ===================================================================== -->
<section class="ek-why mc-why" data-tone="paper">
  <div class="container ek-c">
    <div class="ek-head">
      <div>
        <?= ek_kick('03', 'why us') ?>
        <h2 class="ek-h2" data-ek-up><?= ek_head($s['why_title'], 2) ?></h2>
      </div>
      <p class="ek-lede" data-ek-up>Nothing goes into bulk until you have held the sample and said yes.</p>
    </div>
    <ul class="mc-stamps">
      <?php foreach ($s['why'] as $i => $w): ?>
        <li class="mc-st c-<?= e($mcStamps[$i] ?? 'lime') ?>" data-mc-st>
          <span class="mc-seal" aria-hidden="true"><i><?= icon('check', 'ic') ?></i><b>Approved</b><small>Hashtag Media · <?= sprintf('%02d', $i + 1) ?></small></span>
          <p><?= e($w) ?></p>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<?= ek_faq($s['faqs']) ?>

<?php
$mcCtaArt = '<svg viewBox="200 150 200 170">'
  . '<ellipse class="mc-floor" cx="300" cy="304" rx="90" ry="9"/>'
  . '<rect class="mc-bx" x="236" y="214" width="128" height="86" rx="4"/><rect class="mc-rb" x="291" y="214" width="18" height="86"/>'
  . '<g class="mc-cta-lid"><rect class="mc-bx l" x="228" y="194" width="144" height="26" rx="4"/><rect class="mc-rb" x="291" y="194" width="18" height="26"/>'
  . '<path class="mc-rb" d="M300 194C284 172 262 178 270 190C276 198 290 196 300 194Z"/><path class="mc-rb" d="M300 194C316 172 338 178 330 190C324 198 310 196 300 194Z"/><circle class="mc-rb" cx="300" cy="192" r="6"/></g>'
  . '</svg>';
echo ek_cta($s, '04', $mcCtaArt, 'Tell us who it’s for. <em>We’ll make a gift they keep.</em>',
  'Share the occasion, number of people, budget and delivery date. We will suggest products and send you a merchandise quote with samples.', $wa, [0, 1, 6, 7]);
echo ek_related($related, $team, '05');
?>

<?php require APP_ROOT . '/includes/footer.php'; ?>
