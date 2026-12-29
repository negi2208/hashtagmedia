<?php
/* =====================================================================
   VISUAL MERCHANDISING — custom service page (service.php)
   Same colours / fonts as the other service pages (Anton + Instrument
   Serif · cream · purple-black · violet · pink · lime · sun), dark on top.
   Hero: a shopfront at night. Scrolling dresses the window: the boxes
      go, the plinths come up, the products move into place, the lights
      and the sign come on and a shopper stops at the door.
   01 the problem: a store floor plan where the shopper's path wanders
      and misses the best sellers; one marker per problem.
   02 services: seven swing tags hanging from rails.
   03 why us: a receipt that prints as you scroll.
   Then FAQ, let's talk (an OPEN sign), related.
   Text comes from includes/services-data.php ('visual-merchandising').
   Styles: assets/css/visual-merch.css · Animation: assets/js/visual-merch.js
   The shopfront and the floor plan are drawings, not client stores.
   ===================================================================== */

/* section kicker: #01  the problem */
$vmKick = fn(string $n, string $label, string $cls = ''): string =>
    '<p class="vm-kick ' . e($cls) . '"><b>#' . e($n) . '</b><span>' . e($label) . '</span></p>';
/* heading with its last words lit: "Why Good Products Don’t Sell in <em>Poorly Presented Stores</em>" */
$vmHead = function (string $t, int $last = 2): string {
    $w = preg_split('/\s+/', trim($t));
    $tail = array_splice($w, -min($last, count($w) - 1));
    return e(implode(' ', $w)) . ' <em>' . e(implode(' ', $tail)) . '</em>';
};

/* H1: "Visual Merchandising / Services" big, "That Turn Store Visitors Into Buyers" lit */
$vmW = preg_split('/\s+/', trim($s['h1']));
$vmAt = array_search('That', $vmW, true);
if ($vmAt === false || $vmAt < 2)
    $vmAt = max(1, count($vmW) - 5);
$vmLit = implode(' ', array_slice($vmW, $vmAt));
$vmBig = array_slice($vmW, 0, $vmAt);
$vmLines = count($vmBig) > 2 ? [implode(' ', array_slice($vmBig, 0, 2)), implode(' ', array_slice($vmBig, 2))] : [implode(' ', $vmBig)];

/* contact page with this service already picked in its form */
$vmQuote = page_url('contact') . '?service=' . rawurlencode($s['name']) . '#proposal';
$vmWa = whatsapp_link('Hi Hashtag Media, we would like a free store review for our retail store.');

/* 02 · one swing tag per service (same order as $s['offers']): [area, icon, colour] */
$vmTagMeta = [
    ['Floor', 'layout', 'lime'],
    ['Window', 'store', 'pink'],
    ['Shelves', 'layers', 'sun'],
    ['Signage', 'billboard', 'lilac'],
    ['Seasons', 'gift', 'coral'],
    ['All outlets', 'truck', 'cream'],
    ['Ongoing', 'refresh', 'violet'],
];

/* ---------- the shopfront (one SVG, 400 × 420) ---------- */
$vmAwn = '';
for ($i = 0; $i < 8; $i++) {
    $x = 24 + $i * 44;
    $vmAwn .= '<path class="' . ($i % 2 ? 'aw2' : 'aw1') . '" d="M' . $x . ' 106H' . ($x + 44) . 'V138A22 12 0 0 1 ' . $x . ' 138Z"/>';
}
$vmTiles = '';
for ($x = 0; $x <= 400; $x += 40)
    $vmTiles .= 'M' . $x . ' 374V420';

$vmShop = '<svg class="vm-svg" viewBox="0 0 400 420" aria-hidden="true">'
    . '<defs>'
    . '<linearGradient id="vmBeamG" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#fff4c2" stop-opacity=".75"/><stop offset="1" stop-color="#fff4c2" stop-opacity="0"/></linearGradient>'
    . '<linearGradient id="vmSpillG" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#ffd23f" stop-opacity=".42"/><stop offset="1" stop-color="#ffd23f" stop-opacity="0"/></linearGradient>'
    . '<linearGradient id="vmWallG" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#4a35a8"/><stop offset="1" stop-color="#2a1f62"/></linearGradient>'
    . '<filter id="vmNeonF" x="-20%" y="-60%" width="140%" height="220%"><feGaussianBlur stdDeviation="2.6" result="b"/><feMerge><feMergeNode in="b"/><feMergeNode in="b"/><feMergeNode in="SourceGraphic"/></feMerge></filter>'
    . '<clipPath id="vmWinClip"><rect x="40" y="160" width="214" height="188" rx="4"/></clipPath>'
    . '</defs>'
    /* pavement and the light that spills onto it */
    . '<rect class="pave" x="0" y="372" width="400" height="48"/>'
    . '<path class="tile" d="' . $vmTiles . '"/>'
    . '<path class="vm-spill" d="M40 372H254L292 420H4Z"/>'
    /* the building */
    . '<rect class="fac" x="16" y="30" width="368" height="342"/>'
    . '<rect class="pil" x="16" y="30" width="18" height="342"/><rect class="pil" x="366" y="30" width="18" height="342"/>'
    . '<rect class="cor" x="8" y="20" width="384" height="16" rx="3"/>'
    /* the sign */
    . '<rect class="board" x="56" y="46" width="288" height="46" rx="8"/>'
    . '<text class="vm-sign" x="200" y="80">YOUR STORE</text>'
    /* the awning */
    . '<rect class="awbar" x="20" y="98" width="360" height="10" rx="3"/>'
    . '<g class="awn">' . $vmAwn . '</g>'
    /* the window */
    . '<g clip-path="url(#vmWinClip)">'
    . '<rect class="wall" x="40" y="160" width="214" height="188"/>'
    . '<rect class="vm-wall-lit" x="40" y="160" width="214" height="188"/>'
    . '<rect class="wfloor" x="40" y="318" width="214" height="30"/>'
    . '<g class="vm-beams"><path d="M70 160H96L112 318H50Z"/><path d="M134 160H160L178 318H116Z"/><path d="M198 160H224L240 318H180Z"/></g>'
    /* plinths */
    . '<g class="vm-plinth"><rect class="pl" x="58" y="290" width="52" height="28"/><rect class="plt" x="54" y="286" width="60" height="7" rx="2"/></g>'
    . '<g class="vm-plinth"><rect class="pl" x="121" y="270" width="52" height="48"/><rect class="plt" x="117" y="266" width="60" height="7" rx="2"/></g>'
    . '<g class="vm-plinth"><rect class="pl" x="184" y="280" width="52" height="38"/><rect class="plt" x="180" y="276" width="60" height="7" rx="2"/></g>'
    /* products */
    . '<g class="vm-prod p1"><path class="bag" d="M66 286L102 286L98 246L70 246Z"/><path class="hdl" d="M76 246C76 230 92 230 92 246"/><text class="bh" x="84" y="275">#</text></g>'
    . '<g class="vm-prod p2"><rect class="cap" x="139" y="204" width="16" height="12" rx="2"/><rect class="btl" x="141" y="214" width="12" height="10"/><rect class="btl" x="134" y="222" width="26" height="44" rx="7"/><rect class="lbl" x="134" y="236" width="26" height="15"/></g>'
    . '<g class="vm-prod p3"><rect class="gift" x="190" y="240" width="40" height="36" rx="2"/><rect class="rib" x="207" y="240" width="6" height="36"/><rect class="rib" x="190" y="254" width="40" height="6"/><path class="bow" d="M210 240C200 226 192 236 210 240C228 236 220 226 210 240Z"/></g>'
    /* the clutter that has to go */
    . '<g class="vm-clutter">'
    . '<g class="vm-box b1"><rect class="kr" x="150" y="296" width="52" height="42" transform="rotate(-8 176 317)"/><path class="tp" d="M152 312L200 305" /></g>'
    . '<g class="vm-box b2"><rect class="kr" x="202" y="286" width="46" height="54" transform="rotate(6 225 313)"/><path class="tp" d="M224 288L220 340"/></g>'
    . '<g class="vm-box b3"><rect class="kr" x="168" y="258" width="40" height="36" transform="rotate(14 188 276)"/></g>'
    . '</g>'
    /* window decal */
    . '<text class="vm-decal" x="147" y="183">New season</text>'
    /* glass shine */
    . '<path class="shine" d="M60 160L92 160L40 230L40 190ZM112 160L124 160L40 270L40 254Z"/>'
    . '</g>'
    . '<rect class="frame" x="40" y="160" width="214" height="188" rx="4"/>'
    . '<rect class="sill" x="34" y="346" width="226" height="10" rx="3"/>'
    /* the door */
    . '<rect class="door" x="272" y="168" width="82" height="180" rx="3"/>'
    . '<rect class="dglass" x="284" y="182" width="58" height="96" rx="3"/>'
    . '<rect class="vm-dglow" x="284" y="182" width="58" height="96" rx="3"/>'
    . '<rect class="dpanel" x="284" y="290" width="58" height="44" rx="3"/>'
    . '<circle class="knob" cx="290" cy="284" r="4"/>'
    . '<rect class="step" x="264" y="346" width="98" height="10" rx="3"/>'
    /* the shopper who stops */
    . '<g class="vm-shopper"><circle class="sh" cx="316" cy="324" r="11"/>'
    . '<path class="sh" d="M301 342Q316 333 331 342L334 384L326 384L324 414L317 414L316 392L315 414L308 414L306 384L298 384Z"/>'
    . '<rect class="sbag" x="280" y="372" width="16" height="18" rx="2"/><path class="shdl" d="M284 372C284 364 292 364 292 372M296 380L301 366"/></g>'
    . '</svg>';

/* ---------- the floor plan (600 × 440) ---------- */
$vmRack = '';
for ($i = 0; $i < 12; $i++)
    $vmRack .= '<rect class="it" x="' . (404 + $i * 11) . '" y="' . (143 + ($i % 3) * 2) . '" width="8" height="' . (18 - ($i % 3) * 2) . '" rx="1"/>';
$vmMarks = [[196, 404], [472, 124], [292, 214], [92, 284], [300, 150]];

require APP_ROOT . '/includes/header.php';
?>

<!-- =====================================================================
     HERO — the shopfront (visual-merch.js: scroll dresses the window)
     ===================================================================== -->
<section class="vm-hero" data-tone="ink" data-vm-hero>
    <div class="vm-hero-bg" aria-hidden="true"><i class="b1"></i><i class="b2"></i></div>
    <div class="container vm-c">
        <div class="vm-hero-grid">
            <div class="vm-hero-copy">
                <?= breadcrumbs($crumbs) ?>
                <p class="vm-pill" data-vm-in><?= icon('bag', 'ic ic-xs') ?><span><?= e($s['tag']) ?> ·
                        <?= e($team['name']) ?></span></p>
                <h1 class="vm-h1">
                    <?php foreach ($vmLines as $ln): ?>
                        <span class="ln"><span><?= e($ln) ?></span></span>
                    <?php endforeach; ?>
                    <span class="ln"><span><em><?= e($vmLit) ?></em></span></span>
                </h1>
                <p class="vm-lead" data-vm-in><?= e($s['intro']) ?></p>
                <div class="vm-ctas" data-vm-in>
                    <a class="vm-btn lime magnetic" href="<?= e($vmQuote) ?>"><?= e($s['cta']) ?>
                        <?= icon('arrow-right', 'ic ic-sm') ?></a>
                    <a class="vm-btn line" href="#services">What’s included</a>
                </div>
                <?php if (config('rating')): ?>
                    <a class="vm-rate" href="<?= e(config('google_reviews_url')) ?>" target="_blank" rel="noopener"
                        data-vm-in>
                        <span
                            class="vm-stars"><?= str_repeat(icon('star', 'ic ic-xs'), 5) ?></span><b><?= e(config('rating')) ?></b>
                        from <?= (int) config('reviews_count') ?> Google reviews
                    </a>
                <?php endif; ?>
            </div>

            <div class="vm-stage" aria-hidden="true">
                <div class="vm-scene" data-vm-scene><?= $vmShop ?></div>
            </div>
        </div>
    </div>
    <p class="vm-hint" aria-hidden="true"><i></i>Scroll to dress the window</p>
</section>

<!-- =====================================================================
     01 · THE PROBLEM — the shopper's path through a weak store
     ===================================================================== -->
<section class="vm-prob" id="problem" data-tone="paper" data-vm-prob>
    <div class="container vm-c">
        <div class="vm-prob-head">
            <?= $vmKick('01', 'the problem') ?>
            <h2 class="vm-h2" data-vm-up><?= $vmHead($s['problem_title'], 3) ?></h2>
        </div>
        <div class="vm-prob-grid">
            <div class="vm-prob-side">
                <ol class="vm-prob-list">
                    <?php foreach ($s['problems'] as $i => $p): ?>
                        <li data-vm-pr><span class="n"><?= $i + 1 ?></span>
                            <p><?= e($p) ?></p>
                        </li>
                    <?php endforeach; ?>
                </ol>
                <?php if (!empty($s['problem_note'])): ?>
                    <p class="vm-note" data-vm-up><?= e($s['problem_note']) ?></p>
                <?php endif; ?>
            </div>
            <figure class="vm-plan" data-vm-plan>
                <figcaption class="vm-plan-top"><b>One shopper, one weak store</b><span class="vm-chip">Sample</span>
                </figcaption>
                <svg class="vm-map" viewBox="0 0 600 440" role="img"
                    aria-label="Illustration: a store floor plan. The shopper walks past the window, wanders round the store, misses the best sellers and leaves.">
                    <rect class="flr" x="40" y="30" width="520" height="340" />
                    <path class="wl" d="M270 370H40V30H560V370H330" />
                    <path class="win" d="M60 370H220" />
                    <rect class="best" x="70" y="46" width="130" height="26" rx="4" />
                    <text class="lb dk" x="135" y="64">Best sellers</text>
                    <text class="lb miss" x="135" y="94">Never reached</text>
                    <rect class="rk" x="80" y="120" width="30" height="130" rx="4" />
                    <rect class="rk" x="400" y="140" width="140" height="26" rx="4" />
                    <?= $vmRack ?>
                    <circle class="tb" cx="300" cy="150" r="28" />
                    <rect class="ct" x="440" y="46" width="100" height="40" rx="4" />
                    <text class="lb" x="490" y="71">Counter</text>
                    <rect class="sg s1" x="48" y="296" width="12" height="34" rx="2" />
                    <rect class="sg s2" x="540" y="296" width="12" height="34" rx="2" />
                    <text class="lb" x="132" y="390">Window</text>
                    <text class="lb" x="338" y="390" text-anchor="start">Door</text>
                    <text class="lb st" x="300" y="428">Street</text>
                    <path class="route"
                        d="M10 404C80 404 160 404 230 402C270 400 296 392 300 370C304 340 300 320 360 306C430 290 440 256 380 246C320 236 250 270 240 230C230 190 300 196 330 214C370 238 470 230 480 196C488 168 500 120 490 92C480 70 430 80 420 110C410 150 380 190 330 270C310 310 302 340 300 372C298 396 330 404 420 404C480 404 540 404 590 404" />
                    <circle class="walker" cx="590" cy="404" r="8" />
                    <?php foreach ($vmMarks as $k => [$mx, $my]): ?>
                        <g class="mk" data-vm-mk transform="translate(<?= $mx ?> <?= $my ?>)">
                            <g class="mki">
                                <circle r="14" /><text y="6"><?= $k + 1 ?></text>
                            </g>
                        </g>
                    <?php endforeach; ?>
                </svg>
                <p class="vm-plan-foot">An illustration of the problem, not a real store.</p>
            </figure>
        </div>
    </div>
</section>

<!-- =====================================================================
     02 · SERVICES — swing tags on rails
     ===================================================================== -->
<section class="vm-svc" id="services" data-tone="ink">
    <div class="container vm-c">
        <div class="vm-head">
            <div>
                <?= $vmKick('02', 'services', 'lime') ?>
                <h2 class="vm-h2 light" data-vm-up><?= $vmHead($s['offer_title']) ?></h2>
            </div>
            <p class="vm-lede light" data-vm-up>Seven services, from the floor plan and the window to keeping every
                display fresh.</p>
        </div>
        <ul class="vm-tags" id="included">
            <?php foreach ($s['offers'] as $i => [$t, $d]):
                [$area, $ic, $col] = $vmTagMeta[$i] ?? ['Store', 'sparkles', 'cream']; ?>
                <li class="vm-tagc" data-vm-tag>
                    <div class="vm-tagw">
                        <div class="vm-tagsh">
                            <article class="vm-tag c-<?= e($col) ?>">
                                <div class="vm-tag-top">
                                    <span class="vm-tag-ic"><?= icon($ic, 'ic') ?></span>
                                    <span class="vm-tag-no">No. <?= sprintf('%02d', $i + 1) ?></span>
                                </div>
                                <h3><?= e($t) ?></h3>
                                <p><?= e($d) ?></p>
                                <p class="vm-tag-ft"><span>Area</span><b><?= e($area) ?></b></p>
                            </article>
                        </div>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<!-- =====================================================================
     03 · WHY US — a receipt that prints as you scroll
     ===================================================================== -->
<section class="vm-why" data-tone="paper">
    <div class="container vm-c vm-why-grid">
        <div class="vm-why-copy">
            <?= $vmKick('03', 'why us') ?>
            <h2 class="vm-h2" data-vm-up><?= $vmHead($s['why_title']) ?></h2>
            <p class="vm-lede" data-vm-up>Everything your store needs to look right, inside and online, handled by one
                team.</p>
        </div>
        <div class="vm-rcpt" data-vm-rcpt>
            <div class="vm-printer" aria-hidden="true"><i></i><span>Store receipt</span></div>
            <div class="vm-roll">
                <div class="vm-paper" data-vm-paper>
                    <p class="vm-r-hd">Hashtag Media</p>
                    <p class="vm-r-sub">Retail &amp; visual merchandising · Panchkula</p>
                    <p class="vm-r-meta"><span>Order: your store</span><span>Pan India</span></p>
                    <ol class="vm-r-items">
                        <?php foreach ($s['why'] as $i => $w): ?>
                            <li><span class="q"><?= sprintf('%02d', $i + 1) ?></span><span
                                    class="t"><?= e($w) ?></span><span class="ok"><?= icon('check', 'ic') ?>Included</span>
                            </li>
                        <?php endforeach; ?>
                    </ol>
                    <p class="vm-r-tot"><span>Total</span><b>One team</b></p>
                    <i class="vm-r-bar" aria-hidden="true"></i>
                    <p class="vm-r-ty">Thank you · see you in store</p>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="vm-faq" data-tone="paper">
    <?= faq_block($s['faqs']) ?>
</div>

<!-- =====================================================================
     04 · LET'S TALK — opens the contact page with this service picked
     ===================================================================== -->
<section class="vm-cta" id="enquire" data-tone="ink">
    <div class="container vm-c vm-cta-box">
        <div class="vm-open" data-vm-open aria-hidden="true"><i class="s1"></i><i class="s2"></i><span>Open</span></div>
        <?= $vmKick('04', 'let’s talk', 'lime') ?>
        <h2 class="vm-h2 light">Let’s make your store <em>worth stopping for.</em></h2>
        <p class="vm-cta-lead">Tell us about your store: the city, the size, how many outlets and what you sell. We will
            do a free store review and suggest changes to the layout and displays.</p>
        <ul class="vm-cta-pts">
            <?php foreach ([0, 1, 2, 5] as $k):
                if (empty($s['offers'][$k]))
                    continue; ?>
                <li><?= icon('check-circle', 'ic ic-sm') ?>     <?= e($s['offers'][$k][0]) ?></li>
            <?php endforeach; ?>
        </ul>
        <div class="vm-cta-btns">
            <a class="vm-btn lime magnetic" href="<?= e($vmQuote) ?>"><?= e($s['cta']) ?>
                <?= icon('arrow-right', 'ic ic-sm') ?></a>
            <?php if ($vmWa): ?>
                <a class="vm-btn line" href="<?= e($vmWa) ?>" target="_blank"
                    rel="noopener"><?= icon('whatsapp', 'ic ic-sm') ?> Chat on WhatsApp</a>
            <?php else: ?>
                <a class="vm-btn line" href="#services"><?= icon('store', 'ic ic-sm') ?> See the services</a>
            <?php endif; ?>
        </div>
        <p class="vm-cta-note">Based in Panchkula · retail brands pan India<?php if (config('phone')): ?> · Call <a
                    href="<?= e(tel_link()) ?>"><?= e(config('phone')) ?></a><?php endif; ?></p>
    </div>
</section>

<?php if ($related): ?>
    <section class="vm-rel" data-tone="ink">
        <div class="container vm-c">
            <?= $vmKick('05', 'related', 'lime') ?>
            <h2 class="vm-h2 light">More from our <em><?= e(strtolower($team['name'])) ?> team.</em></h2>
            <div class="svc-grid">
                <?php foreach ($related as $k => $r)
                    echo svc_card($k, $r); ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php require APP_ROOT . '/includes/footer.php'; ?>