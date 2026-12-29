<?php
/* =====================================================================
   THERMOCOL ART — custom service page (service.php)
   Same colours / fonts as the other service pages (Anton + Instrument
   Serif · cream · purple-black · violet · pink · lime · sun), dark on top.
   Hero: a raw thermocol block with the design marked on it. Scrolling
      runs a hot-wire cutter across it, the offcuts drop away, the 3D
      letters are painted and the lights come on.
   01 the problem: a stock décor catalogue that gets stamped, one stamp
      per problem.
   02 services: foam slabs that are "cut out" as they come in.
   03 why us: a packing crate with a shipping label per reason.
   Then FAQ, let's talk (a 3D # piece), related.
   Text comes from includes/services-data.php ('thermocol-3d-structures').
   Styles: assets/css/thermocol.css · Animation: assets/js/thermocol.js
   The drawings are illustrations, not client pieces.
   ===================================================================== */

/* section kicker: #01  the problem */
$tcKick = fn(string $n, string $label, string $cls = ''): string =>
    '<p class="tc-kick ' . e($cls) . '"><b>#' . e($n) . '</b><span>' . e($label) . '</span></p>';
/* heading with its last words lit */
$tcHead = function (string $t, int $last = 2): string {
    $w = preg_split('/\s+/', trim($t));
    $tail = array_splice($w, -min($last, count($w) - 1));
    return e(implode(' ', $w)) . ' <em>' . e(implode(' ', $tail)) . '</em>';
};

/* H1: "Thermocol Art / and Decoration" big, "That Makes Your Event Stand Out" lit */
$tcW = preg_split('/\s+/', trim($s['h1']));
$tcAt = array_search('That', $tcW, true);
if ($tcAt === false || $tcAt < 2) $tcAt = max(1, count($tcW) - 5);
$tcLit = implode(' ', array_slice($tcW, $tcAt));
$tcBig = array_slice($tcW, 0, $tcAt);
$tcLines = count($tcBig) > 2 ? [implode(' ', array_slice($tcBig, 0, 2)), implode(' ', array_slice($tcBig, 2))] : [implode(' ', $tcBig)];

/* contact page with this service already picked in its form */
$tcQuote = page_url('contact') . '?service=' . rawurlencode($s['name']) . '#proposal';
$tcWa = whatsapp_link('Hi Hashtag Media, we need custom thermocol décor for an event.');

/* 02 · one foam slab per service (same order as $s['offers']): [icon, colour, made for] */
$tcSlabMeta = [
    ['hash', 'pink', 'Letters · Logos · Numbers'],
    ['star', 'lime', 'Events · Shoots · Photo corners'],
    ['layout', 'sun', 'Stages · Photo booths'],
    ['store', 'coral', 'Store launches · Seasons'],
    ['truck', 'lilac', 'Concept → making → setup'],
];

/* ---------- the hero piece (one SVG, 600 wide, cropped to y 110–400) ---------- */
$tcWord = ['#', 'B', 'R', 'A', 'N', 'D'];
$tcPaint = [['#d4f36b', '#6f8a12'], ['#ff8ccf', '#5233ee'], ['#ff8ccf', '#5233ee'], ['#ff8ccf', '#5233ee'], ['#ff8ccf', '#5233ee'], ['#ff8ccf', '#5233ee']];
$tcBase = 342;           // letters stand on the platform
$tcDepth = 9;            // extrusion copies
/* one letter drawn as a 3D piece: extrusion copies, then the face */
$tcGlyph = function (string $ch, int $cx, string $side, string $face, string $cls = '') use ($tcBase, $tcDepth): string {
    $o = '';
    for ($k = $tcDepth; $k >= 1; $k--) {
        $o .= '<text x="' . ($cx + $k * 1.3) . '" y="' . ($tcBase + $k) . '" fill="' . $side . '">' . e($ch) . '</text>';
    }
    return $o . '<text class="' . $cls . '" x="' . $cx . '" y="' . $tcBase . '" fill="' . $face . '">' . e($ch) . '</text>';
};
$tcLetters = '';
$tcClips = '';
$tcMarks = '';
foreach ($tcWord as $i => $ch) {
    $cx = 80 + $i * 88;
    $tcClips .= '<clipPath id="tcPc' . $i . '"><rect class="tc-pc" x="' . ($cx - 58) . '" y="176" width="130" height="190"/></clipPath>';
    $tcLetters .= '<g class="tc-l">'
        . '<g class="foam">' . $tcGlyph($ch, $cx, '#d9cfbb', 'url(#tcFoam)') . '</g>'
        . '<g class="paint" clip-path="url(#tcPc' . $i . ')">' . $tcGlyph($ch, $cx, $tcPaint[$i][1], $tcPaint[$i][0]) . '</g>'
        . '</g>';
    $tcMarks .= '<text x="' . $cx . '" y="' . $tcBase . '">' . e($ch) . '</text>';
}
/* the raw block, split into the offcuts that drop away (one per letter) */
/* each seam: [x at the top, x at the bottom]; the middle point zig-zags so the cuts look hand-made */
$tcSeams = [[22, 22], [124, 118], [212, 216], [300, 296], [388, 392], [476, 470], [578, 578]];
$tcMid = [];
foreach ($tcSeams as $j => [$tx, $bx]) {
    $edge = $j === 0 || $j === count($tcSeams) - 1;
    $tcMid[$j] = $edge ? [$tx, 267] : [($tx + $bx) / 2 + ($j % 2 ? 6 : -6), 267 + ($j % 2 ? 11 : -11)];
}
$tcChunks = '';
foreach ($tcWord as $i => $ch) {
    [$t0, $b0] = $tcSeams[$i];
    [$t1, $b1] = $tcSeams[$i + 1];
    $pts = "$t0,184 $t1,184 {$tcMid[$i + 1][0]},{$tcMid[$i + 1][1]} $b1,350 $b0,350 {$tcMid[$i][0]},{$tcMid[$i][1]}";
    $tcChunks .= '<g class="tc-chunk"><polygon class="cs" points="' . $pts . '" transform="translate(9 8)"/><polygon class="cf" points="' . $pts . '"/></g>';
}

$tcPiece = '<svg class="tc-svg" viewBox="0 110 600 290" aria-hidden="true">'
    . '<defs>'
    . '<pattern id="tcFoam" width="7" height="7" patternUnits="userSpaceOnUse"><rect width="7" height="7" fill="#fbf8f1"/><circle cx="2" cy="2" r="1" fill="#e9e1cf"/><circle cx="5.5" cy="5" r=".8" fill="#efe8d8"/></pattern>'
    . '<linearGradient id="tcBeamG" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#fff4c2" stop-opacity=".26"/><stop offset="1" stop-color="#fff4c2" stop-opacity="0"/></linearGradient>'
    . '<radialGradient id="tcGlowG"><stop offset="0" stop-color="#ff8ccf" stop-opacity=".55"/><stop offset="1" stop-color="#ff8ccf" stop-opacity="0"/></radialGradient>'
    . '<filter id="tcWireF" x="-200%" y="-10%" width="500%" height="120%"><feGaussianBlur stdDeviation="3"/></filter>'
    . $tcClips
    . '</defs>'
    /* the lights (on at the end) */
    . '<g class="tc-lights"><path d="M72 128H92L290 352H180Z"/><path d="M508 128H528L420 352H310Z"/></g><g class="tc-lamps"><path d="M60 112H104L96 130H68Z"/><circle cx="82" cy="131" r="5"/><path d="M496 112H540L532 130H504Z"/><circle cx="518" cy="131" r="5"/></g>'
    . '<ellipse class="tc-glow" cx="300" cy="350" rx="280" ry="46"/>'
    /* the platform */
    . '<rect class="plt" x="12" y="334" width="576" height="20" rx="4"/>'
    . '<rect class="pfr" x="12" y="352" width="576" height="22" rx="4"/>'
    . '<path class="pln" d="M30 363H570"/>'
    /* the finished letters (under the block) */
    . '<g class="tc-word">' . $tcLetters . '</g>'
    /* the raw block, the marked design and the cutter */
    . '<g class="tc-block">' . $tcChunks
    . '<g class="tc-mark">' . $tcMarks . '</g>'
    . '<text class="tc-note" x="30" y="206">Cut line</text>'
    . '</g>'
    . '<g class="tc-cutter"><path class="fr" d="M0 168V144H-44V386H0V368"/><rect class="hd" x="-60" y="232" width="18" height="66" rx="8"/>'
    . '<path class="wg" d="M0 168V368"/><path class="wr" d="M0 168V368"/>'
    . '<circle class="sp s1" cx="4" cy="196" r="2.2"/><circle class="sp s2" cx="-3" cy="250" r="1.8"/><circle class="sp s3" cx="5" cy="312" r="2"/></g>'
    /* sparkles once it is lit */
    . '<g class="tc-spark"><path d="M70 186l4 10 10 4-10 4-4 10-4-10-10-4 10-4z"/><path d="M330 168l3 8 8 3-8 3-3 8-3-8-8-3 8-3z"/><path d="M548 196l4 9 9 4-9 4-4 9-4-9-9-4 9-4z"/></g>'
    . '</svg>';

/* ---------- 01 · the stock catalogue (six dull props) ---------- */
$tcStock = [
    ['Star cutout', '<path d="M50 10l11 25 27 2-21 17 7 26-24-14-24 14 7-26-21-17 27-2z"/>'],
    ['Heart', '<path d="M50 84C20 64 10 48 10 34 10 20 21 12 32 12c8 0 14 4 18 11 4-7 10-11 18-11 11 0 22 8 22 22 0 14-10 30-40 50z"/>'],
    ['Happy banner', '<path d="M8 26H92V62H8z"/><text x="50" y="52">HAPPY</text>'],
    ['Balloon arch', '<circle cx="18" cy="70" r="11"/><circle cx="26" cy="44" r="11"/><circle cx="42" cy="26" r="11"/><circle cx="58" cy="26" r="11"/><circle cx="74" cy="44" r="11"/><circle cx="82" cy="70" r="11"/>'],
    ['Number one', '<path d="M40 14H62V86H40V36L28 42V24Z"/>'],
    ['Photo frame', '<path d="M10 14H90V86H10ZM24 28V72H76V28Z" fill-rule="evenodd"/>'],
];
$tcStamps = [
    ['Same at every event', -8, 'coral'],
    ['Can’t match your logo', 7, 'violet'],
    ['No one to design it', -5, 'coral'],
    ['Hard to move', 9, 'violet'],
    ['Two vendors', -10, 'coral'],
];

require APP_ROOT . '/includes/header.php';
?>

<!-- =====================================================================
     HERO — the block becomes the piece (thermocol.js: scroll cuts it)
     ===================================================================== -->
<section class="tc-hero" data-tone="ink" data-tc-hero>
    <div class="tc-hero-bg" aria-hidden="true"><i class="b1"></i><i class="b2"></i></div>
    <div class="container tc-c">
        <div class="tc-hero-grid">
            <div class="tc-hero-copy">
                <?= breadcrumbs($crumbs) ?>
                <p class="tc-pill" data-tc-in><?= icon($s['icon'] ?? 'box', 'ic ic-xs') ?><span><?= e($s['tag']) ?> · <?= e($team['name']) ?></span></p>
                <h1 class="tc-h1">
                    <?php foreach ($tcLines as $ln): ?>
                    <span class="ln"><span><?= e($ln) ?></span></span>
                    <?php endforeach; ?>
                    <span class="ln"><span><em><?= e($tcLit) ?></em></span></span>
                </h1>
                <p class="tc-lead" data-tc-in><?= e($s['intro']) ?></p>
                <div class="tc-ctas" data-tc-in>
                    <a class="tc-btn lime magnetic" href="<?= e($tcQuote) ?>"><?= e($s['cta']) ?> <?= icon('arrow-right', 'ic ic-sm') ?></a>
                    <a class="tc-btn line" href="#services">What’s included</a>
                </div>
                <?php if (config('rating')): ?>
                <a class="tc-rate" href="<?= e(config('google_reviews_url')) ?>" target="_blank" rel="noopener" data-tc-in>
                    <span class="tc-stars"><?= str_repeat(icon('star', 'ic ic-xs'), 5) ?></span><b><?= e(config('rating')) ?></b> from <?= (int) config('reviews_count') ?> Google reviews
                </a>
                <?php endif; ?>
            </div>

            <div class="tc-stage" aria-hidden="true">
                <div class="tc-scene" data-tc-scene><?= $tcPiece ?></div>
                <ol class="tc-steps" data-tc-steps>
                    <li class="on"><b>01</b>Mark</li>
                    <li class="on"><b>02</b>Cut</li>
                    <li class="on"><b>03</b>Paint</li>
                    <li class="on"><b>04</b>Install</li>
                </ol>
            </div>
        </div>
    </div>
    <p class="tc-hint" aria-hidden="true"><i></i>Scroll to cut the block</p>
</section>

<!-- =====================================================================
     01 · THE PROBLEM — a stock catalogue, stamped
     ===================================================================== -->
<section class="tc-prob" id="problem" data-tone="paper" data-tc-prob>
    <div class="container tc-c">
        <div class="tc-prob-head">
            <?= $tcKick('01', 'the problem') ?>
            <h2 class="tc-h2" data-tc-up><?= $tcHead($s['problem_title'], 3) ?></h2>
        </div>
        <div class="tc-prob-grid">
            <ol class="tc-prob-list">
                <?php foreach ($s['problems'] as $i => $p): ?>
                <li data-tc-pr><span class="n"><?= $i + 1 ?></span><p><?= e($p) ?></p></li>
                <?php endforeach; ?>
            </ol>
            <figure class="tc-cat" data-tc-cat>
                <figcaption class="tc-cat-top"><b>Stock décor catalogue</b><span class="tc-chip">Sample</span></figcaption>
                <ul class="tc-cat-grid">
                    <?php foreach ($tcStock as $k => [$nm, $svg]): ?>
                    <li><svg viewBox="0 0 100 96" aria-hidden="true"><g class="ex"><?= $svg ?></g><g class="fc"><?= $svg ?></g></svg><span>Item <?= sprintf('%02d', $k + 1) ?> · <?= e($nm) ?></span></li>
                    <?php endforeach; ?>
                </ul>
                <?php foreach ($tcStamps as $k => [$txt, $rot, $col]): ?>
                <span class="tc-stamp s<?= $k + 1 ?> <?= e($col) ?>" style="--r:<?= (int) $rot ?>deg" data-tc-st><b><?= $k + 1 ?></b><?= e($txt) ?></span>
                <?php endforeach; ?>
                <p class="tc-cat-foot">An illustration of the problem, not a real catalogue.</p>
            </figure>
        </div>
    </div>
</section>

<!-- =====================================================================
     02 · SERVICES — foam slabs, cut out as they come in
     ===================================================================== -->
<section class="tc-svc" id="services" data-tone="ink">
    <div class="container tc-c">
        <div class="tc-head">
            <div>
                <?= $tcKick('02', 'services', 'lime') ?>
                <h2 class="tc-h2 light" data-tc-up><?= $tcHead($s['offer_title']) ?></h2>
            </div>
            <p class="tc-lede light" data-tc-up>From one 3D logo to a full stage, each piece is designed, cut and finished for your event.</p>
        </div>
        <ul class="tc-slabs" id="included">
            <?php foreach ($s['offers'] as $i => [$t, $d]):
                [$ic, $col, $for] = $tcSlabMeta[$i] ?? ['box', 'lilac', 'Made to order']; ?>
            <li class="tc-slabc<?= $i === 0 ? ' big' : '' ?>" data-tc-slab>
                <article class="tc-slab c-<?= e($col) ?>">
                    <div class="tc-slab-top">
                        <span class="tc-slab-ic"><?= icon($ic, 'ic') ?></span>
                        <span class="tc-slab-no" aria-hidden="true"><?= sprintf('%02d', $i + 1) ?></span>
                    </div>
                    <h3><?= e($t) ?></h3>
                    <p><?= e($d) ?></p>
                    <p class="tc-slab-ft"><span>Made for</span><b><?= e($for) ?></b></p>
                    <?php if ($i === 0): ?><span class="tc-slab-art" aria-hidden="true">Logo</span><?php endif; ?>
                </article>
                <i class="tc-slab-wire" aria-hidden="true"></i>
            </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<!-- =====================================================================
     03 · WHY US — the packing crate
     ===================================================================== -->
<section class="tc-why" data-tone="paper">
    <div class="container tc-c tc-why-grid">
        <div class="tc-why-copy">
            <?= $tcKick('03', 'why us') ?>
            <h2 class="tc-h2" data-tc-up><?= $tcHead($s['why_title']) ?></h2>
            <p class="tc-lede" data-tc-up>The same team designs the event and makes the décor, then packs it, delivers it and sets it up.</p>
        </div>
        <div class="tc-crate" data-tc-crate>
            <p class="tc-crate-st top" aria-hidden="true">Hashtag Media · Handle with care</p>
            <ul class="tc-labels">
                <?php foreach ($s['why'] as $i => $w): ?>
                <li class="tc-label" style="--r:<?= [-3, 2.5, 2, -2.5][$i % 4] ?>deg" data-tc-lb>
                    <span class="tc-label-hd"><b>Label <?= sprintf('%02d', $i + 1) ?></b><?= icon('check', 'ic') ?></span>
                    <p><?= e($w) ?></p>
                    <i class="tc-label-bar" aria-hidden="true"></i>
                </li>
                <?php endforeach; ?>
            </ul>
            <p class="tc-crate-st bot" aria-hidden="true"><span>↑↑ This side up</span><span>Pan India</span></p>
        </div>
    </div>
</section>

<div class="tc-faq" data-tone="paper">
    <?= faq_block($s['faqs']) ?>
</div>

<!-- =====================================================================
     04 · LET'S TALK — opens the contact page with this service picked
     ===================================================================== -->
<section class="tc-cta" id="enquire" data-tone="ink">
    <div class="container tc-c tc-cta-box">
        <div class="tc-hash" aria-hidden="true">
            <svg viewBox="0 0 200 210"><text class="mk" x="88" y="176">#</text><g class="pc"><?php for ($k = 10; $k >= 1; $k--): ?><text x="<?= 100 + $k * 1.4 ?>" y="<?= 186 + $k ?>" fill="#5233ee">#</text><?php endfor; ?><text x="100" y="186" fill="#d4f36b">#</text></g></svg>
        </div>
        <?= $tcKick('04', 'let’s talk', 'lime') ?>
        <h2 class="tc-h2 light">Tell us your theme. <em>We’ll cut it to size.</em></h2>
        <p class="tc-cta-lead">Share your theme, logo, sizes and event date. We will plan the pieces and send you a custom quote.</p>
        <ul class="tc-cta-pts">
            <?php foreach ([0, 1, 2, 4] as $k): if (empty($s['offers'][$k])) continue; ?>
            <li><?= icon('check-circle', 'ic ic-sm') ?> <?= e($s['offers'][$k][0]) ?></li>
            <?php endforeach; ?>
        </ul>
        <div class="tc-cta-btns">
            <a class="tc-btn lime magnetic" href="<?= e($tcQuote) ?>"><?= e($s['cta']) ?> <?= icon('arrow-right', 'ic ic-sm') ?></a>
            <?php if ($tcWa): ?>
            <a class="tc-btn line" href="<?= e($tcWa) ?>" target="_blank" rel="noopener"><?= icon('whatsapp', 'ic ic-sm') ?> Chat on WhatsApp</a>
            <?php else: ?>
            <a class="tc-btn line" href="#services"><?= icon('box', 'ic ic-sm') ?> See the services</a>
            <?php endif; ?>
        </div>
        <p class="tc-cta-note">Based in Panchkula · delivery pan India<?php if (config('phone')): ?> · Call <a href="<?= e(tel_link()) ?>"><?= e(config('phone')) ?></a><?php endif; ?></p>
    </div>
</section>

<?php if ($related): ?>
<section class="tc-rel" data-tone="ink">
    <div class="container tc-c">
        <?= $tcKick('05', 'related', 'lime') ?>
        <h2 class="tc-h2 light">More from our <em><?= e(strtolower($team['name'])) ?> team.</em></h2>
        <div class="svc-grid">
            <?php foreach ($related as $k => $r) echo svc_card($k, $r); ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php require APP_ROOT . '/includes/footer.php'; ?>