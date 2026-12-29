<?php
/* =====================================================================
   WEDDING PLANNING — custom service page (service.php)
   Same colours / fonts as the other service pages (Anton + Instrument
   Serif · cream · purple-black · violet · pink · lime · sun), dark on top.
   Hero: an empty stage at night. Scrolling sets up the mandap: the
      pillars rise, the canopy comes down, marigold strings drop, the
      lights and diyas come on and petals start to fall.
   01 the problem: a phone filling up with wedding stress, one
      notification per problem.
   02 services: eight arch-shaped cards that open up one by one.
   03 why us: a marigold string — a flower blooms at each reason.
   Then FAQ, let's talk (falling petals), related.
   Text comes from includes/services-data.php ('wedding-planning').
   Styles: assets/css/wedding.css · Animation: assets/js/wedding.js
   The mandap and the phone are drawings, not client photos.
   ===================================================================== */

/* section kicker: #01  the problem */
$wedKick = fn(string $n, string $label, string $cls = ''): string =>
    '<p class="wed-kick ' . e($cls) . '"><b>#' . e($n) . '</b><span>' . e($label) . '</span></p>';
/* heading with its last words lit: "Why Planning a Wedding <em>Feels Overwhelming</em>" */
$wedHead = function (string $t, int $last = 2): string {
    $w = preg_split('/\s+/', trim($t));
    $tail = array_splice($w, -min($last, count($w) - 1));
    return e(implode(' ', $w)) . ' <em>' . e(implode(' ', $tail)) . '</em>';
};

/* H1: "Wedding Planning / Services" big, "That Let You Enjoy Your Own Wedding" lit */
$wedW = preg_split('/\s+/', trim($s['h1']));
$wedAt = array_search('That', $wedW, true);
if ($wedAt === false || $wedAt < 2) $wedAt = max(1, count($wedW) - 4);
$wedLit = implode(' ', array_slice($wedW, $wedAt));
$wedBig = array_slice($wedW, 0, $wedAt);
$wedLines = count($wedBig) > 2 ? [implode(' ', array_slice($wedBig, 0, 2)), implode(' ', array_slice($wedBig, 2))] : [implode(' ', $wedBig)];

/* contact page with this service already picked in its form */
$wedQuote = page_url('contact') . '?service=' . rawurlencode($s['name']) . '#proposal';
$wedWa = whatsapp_link('Hi Hashtag Media, we are planning a wedding and would like a consultation.');

/* 01 · one phone notification per problem (same order as $s['problems']): [from, icon, label] */
$wedNotes = [
    ['Vendors', 'phone', 'missed calls'],
    ['Family group', 'message', 'new messages'],
    ['Budget sheet', 'trending-up', 'edited'],
    ['Wedding day', 'clock', 'reminder'],
    ['Calendar', 'calendar', 'this week'],
];

/* 02 · one arch card per service (same order as $s['offers']): [icon, colour] */
$wedCardMeta = [
    ['calendar', 'cream'], ['palette', 'pink'], ['sparkles', 'sun'], ['star', 'lilac'],
    ['users', 'lime'], ['globe', 'violet'], ['clock', 'cream'], ['video', 'pink'],
];

/* ---------- the mandap (one SVG, 400 × 420) ---------- */
$wedFr1 = $wedFr2 = '';
for ($x = 30, $k = 0; $x < 370; $x += 12, $k++) {
    $tri = "M{$x} 112L" . ($x + 12) . ' 112L' . ($x + 6) . ' 123Z';
    if ($k % 2) $wedFr2 .= $tri; else $wedFr1 .= $tri;
}
$wedBulbs = '';
for ($b = 0; $b < 15; $b++) {
    $wedBulbs .= '<circle class="bulb" style="--i:' . $b . '" cx="' . round(44 + $b * 22.28, 1) . '" cy="98" r="4.2"/>';
}
$wedLadis = '';
foreach ([6, 7, 8, 9, 10, 9, 8, 7, 6] as $k => $n) {
    $lx = 100 + $k * 25;
    $end = 126 + ($n - 1) * 9.6;
    $g = '<g class="wed-ladi"><line class="lstr" x1="' . $lx . '" y1="118" x2="' . $lx . '" y2="' . ($end + 6) . '"/>';
    for ($j = 0; $j < $n; $j++) {
        $g .= '<circle class="' . (($j + $k) % 2 ? 'lf2' : 'lf1') . '" cx="' . $lx . '" cy="' . round(126 + $j * 9.6, 1) . '" r="4.8"/>';
    }
    $ty = $end + 5;
    $g .= '<path class="tas" d="M' . ($lx - 3) . ' ' . $ty . 'L' . ($lx + 3) . ' ' . $ty . 'L' . $lx . ' ' . ($ty + 9) . 'Z"/></g>';
    $wedLadis .= $g;
}
$wedWrap = '';
foreach ([64, 336] as $px) {
    for ($i = 0; $i < 14; $i++) {
        $wedWrap .= '<circle class="' . ($i % 2 ? 'lf2' : 'lf1') . '" cx="' . ($px + ($i % 2 ? 8 : -8)) . '" cy="' . round(128 + $i * 13.4, 1) . '" r="5.6"/>';
    }
}
$wedDiyas = '';
foreach ([30, 94, 147, 253, 306, 370] as $k => $dx) {
    $wedDiyas .= '<g class="wed-diya" style="--i:' . $k . '"><circle class="dg" cx="' . $dx . '" cy="338" r="14"/>'
        . '<path class="df" d="M' . $dx . ' 330C' . ($dx + 4) . ' 336 ' . ($dx + 5) . ' 340 ' . $dx . ' 344C' . ($dx - 5) . ' 340 ' . ($dx - 4) . ' 336 ' . $dx . ' 330Z"/>'
        . '<path class="dy" d="M' . ($dx - 10) . ' 345Q' . $dx . ' 358 ' . ($dx + 10) . ' 345Z"/></g>';
}
$wedDots = '';
for ($x = 44; $x <= 356; $x += 26) $wedDots .= '<circle class="dt" cx="' . $x . '" cy="381" r="2.6"/>';
for ($x = 80; $x <= 320; $x += 24) $wedDots .= '<circle class="dt" cx="' . $x . '" cy="343" r="2.2"/>';

$wedScene = '<svg class="wed-svg" viewBox="0 0 400 420" aria-hidden="true">'
    . '<defs>'
    . '<radialGradient id="wedAuraG"><stop offset="0" stop-color="#ffd23f" stop-opacity=".34"/><stop offset=".55" stop-color="#ff8ccf" stop-opacity=".12"/><stop offset="1" stop-color="#ff8ccf" stop-opacity="0"/></radialGradient>'
    . '<radialGradient id="wedFireG"><stop offset="0" stop-color="#ffd23f" stop-opacity=".9"/><stop offset="1" stop-color="#ff8a5b" stop-opacity="0"/></radialGradient>'
    . '<filter id="wedGlowF" x="-150%" y="-150%" width="400%" height="400%"><feGaussianBlur stdDeviation="3.2" result="b"/><feMerge><feMergeNode in="b"/><feMergeNode in="SourceGraphic"/></feMerge></filter>'
    . '<clipPath id="wedWrapClip"><rect class="wed-wclip" x="0" y="110" width="400" height="212"/></clipPath>'
    . '</defs>'
    . '<ellipse class="wed-aura" cx="200" cy="230" rx="200" ry="180" fill="url(#wedAuraG)"/>'
    . '<ellipse class="shd" cx="200" cy="404" rx="196" ry="10"/>'
    /* the plan: a dashed outline the real mandap is built over (only while the build runs) */
    . '<g class="wed-plan"><path d="M52 321V118H76V321M324 321V118H348V321M28 84H372V112H28Z"/>'
    . '<path d="M118 84C118 44 160 26 200 22C240 26 282 44 282 84M40 84C40 66 52 56 64 56C76 56 88 66 88 84M312 84C312 66 324 56 336 56C348 56 360 66 360 84"/>'
    . '<path class="ms" d="M28 60V46M372 60V46M28 53H372"/></g>'
    /* back pillars */
    . '<g class="wed-bp"><rect class="bp" x="96" y="118" width="16" height="204"/><rect class="bp" x="288" y="118" width="16" height="204"/>'
    . '<rect class="bpc" x="91" y="112" width="26" height="9" rx="2"/><rect class="bpc" x="283" y="112" width="26" height="9" rx="2"/></g>'
    /* hanging marigold strings */
    . '<g class="wed-ladis">' . $wedLadis . '</g>'
    /* platform */
    . '<g class="wed-base"><rect class="st" x="24" y="362" width="352" height="36" rx="4"/><rect class="lip" x="18" y="354" width="364" height="12" rx="4"/>'
    . '<rect class="st" x="46" y="328" width="308" height="28" rx="3"/><rect class="lip" x="40" y="320" width="320" height="12" rx="4"/>' . $wedDots . '</g>'
    /* havan kund and its fire */
    . '<g class="wed-fire"><circle class="fg" cx="200" cy="288" r="34"/><g class="wed-flame">'
    . '<path class="fl1" d="M200 258C211 273 215 284 211 293C208 301 192 301 189 293C185 284 189 273 200 258Z"/>'
    . '<path class="fl2" d="M200 275C206 283 207 289 205 294C203 298 197 298 195 294C193 289 194 283 200 275Z"/></g>'
    . '<path class="kd" d="M182 321L218 321L223 303L177 303Z"/><rect class="kdl" x="173" y="298" width="54" height="7" rx="2"/></g>'
    /* front pillars */
    . '<g class="wed-fp">'
    . '<rect class="fp" x="52" y="118" width="24" height="200"/><rect class="pb" x="52" y="152" width="24" height="6"/><rect class="pb" x="52" y="272" width="24" height="6"/>'
    . '<rect class="cap" x="45" y="108" width="38" height="13" rx="3"/><rect class="cap" x="45" y="306" width="38" height="15" rx="3"/>'
    . '<rect class="fp" x="324" y="118" width="24" height="200"/><rect class="pb" x="324" y="152" width="24" height="6"/><rect class="pb" x="324" y="272" width="24" height="6"/>'
    . '<rect class="cap" x="317" y="108" width="38" height="13" rx="3"/><rect class="cap" x="317" y="306" width="38" height="15" rx="3"/></g>'
    /* marigold wrapped round the front pillars */
    . '<g class="wed-wrap" clip-path="url(#wedWrapClip)">' . $wedWrap . '</g>'
    /* the canopy */
    . '<g class="wed-roof">'
    . '<path class="dm2" d="M40 86C40 66 52 56 64 56C76 56 88 66 88 86Z"/><path class="dm2" d="M312 86C312 66 324 56 336 56C348 56 360 66 360 86Z"/>'
    . '<path class="finl" d="M64 56V44M336 56V44"/><circle class="fin" cx="64" cy="42" r="3.6"/><circle class="fin" cx="336" cy="42" r="3.6"/>'
    . '<path class="dm" d="M118 86C118 44 160 26 200 22C240 26 282 44 282 86Z"/>'
    . '<path class="rib" d="M160 86C160 56 176 36 200 24M240 86C240 56 224 36 200 24M200 24V86"/>'
    . '<path class="finl" d="M200 22V8"/><circle class="fin" cx="200" cy="15" r="3"/><circle class="fin" cx="200" cy="6" r="5"/>'
    . '<path class="fr1" d="' . $wedFr1 . '"/><path class="fr2" d="' . $wedFr2 . '"/>'
    . '<rect class="band" x="28" y="84" width="344" height="28" rx="5"/>'
    . '<path class="trim" d="M36 89.5H364M36 106.5H364"/>'
    . $wedBulbs
    . '</g>'
    /* diyas along the front step */
    . '<g class="wed-diyas" transform="translate(0 3)">' . $wedDiyas . '</g>'
    . '</svg>';

require APP_ROOT . '/includes/header.php';
?>

<!-- =====================================================================
     HERO — the mandap (wedding.js: scroll sets it up piece by piece)
     ===================================================================== -->
<section class="wed-hero" data-tone="ink" data-wed-hero>
    <div class="wed-hero-bg" aria-hidden="true"><i class="b1"></i><i class="b2"></i></div>
    <div class="container wed-c">
        <div class="wed-hero-grid">
            <div class="wed-hero-copy">
                <?= breadcrumbs($crumbs) ?>
                <p class="wed-pill" data-wed-in><?= icon('rings', 'ic ic-xs') ?><span><?= e($s['tag']) ?> · <?= e($team['name']) ?></span></p>
                <h1 class="wed-h1">
                    <?php foreach ($wedLines as $ln): ?>
                    <span class="ln"><span><?= e($ln) ?></span></span>
                    <?php endforeach; ?>
                    <span class="ln"><span><em><?= e($wedLit) ?></em></span></span>
                </h1>
                <p class="wed-lead" data-wed-in><?= e($s['intro']) ?></p>
                <div class="wed-ctas" data-wed-in>
                    <a class="wed-btn lime magnetic" href="<?= e($wedQuote) ?>"><?= e($s['cta']) ?> <?= icon('arrow-right', 'ic ic-sm') ?></a>
                    <a class="wed-btn line" href="#services">What’s included</a>
                </div>
                <?php if (config('rating')): ?>
                <a class="wed-rate" href="<?= e(config('google_reviews_url')) ?>" target="_blank" rel="noopener" data-wed-in>
                    <span class="wed-stars"><?= str_repeat(icon('star', 'ic ic-xs'), 5) ?></span><b><?= e(config('rating')) ?></b> from <?= (int) config('reviews_count') ?> Google reviews
                </a>
                <?php endif; ?>
            </div>

            <div class="wed-stage" aria-hidden="true">
                <div class="wed-scene" data-wed-scene>
                    <?= $wedScene ?>
                    <div class="wed-petals">
                        <?php for ($p = 0; $p < 16; $p++): ?>
                        <i style="--x:<?= ($p * 37) % 100 ?>%;--dl:<?= -round($p * .61, 2) ?>s;--du:<?= 5 + ($p % 4) ?>s;--c:var(--l-<?= ['pink', 'sun', 'coral', 'cream'][$p % 4] ?>)"></i>
                        <?php endfor; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <p class="wed-hint" aria-hidden="true"><i></i>Scroll to set up the mandap</p>
</section>

<!-- =====================================================================
     01 · THE PROBLEM — a phone filling up with wedding stress
     ===================================================================== -->
<section class="wed-prob" id="problem" data-tone="paper">
    <div class="container wed-c wed-prob-grid">
        <div class="wed-prob-copy">
            <?= $wedKick('01', 'the problem') ?>
            <h2 class="wed-h2" data-wed-up><?= $wedHead($s['problem_title']) ?></h2>
            <?php if (!empty($s['problem_note'])): ?>
            <p class="wed-note" data-wed-up><?= e($s['problem_note']) ?></p>
            <?php endif; ?>
            <a class="wed-more" href="#services" data-wed-up>How we plan it <?= icon('arrow-right', 'ic ic-sm') ?></a>
        </div>
        <div class="wed-phone-w">
            <div class="wed-phone" data-wed-phone>
                <div class="wed-ph-scr">
                    <div class="wed-ph-bar"><span>07:30</span><i class="cam"></i><span class="sig"><i></i><i></i><i></i></span></div>
                    <p class="wed-ph-clock">07:30</p>
                    <p class="wed-ph-date">21 days to the wedding</p>
                    <ul class="wed-notes">
                        <?php foreach ($s['problems'] as $i => $p):
                            [$from, $ic, $lab] = $wedNotes[$i] ?? ['Wedding', 'bell', 'now']; ?>
                        <li class="wed-nt" data-wed-note>
                            <span class="wed-nt-ic"><?= icon($ic, 'ic') ?></span>
                            <div class="wed-nt-tx">
                                <p class="wed-nt-hd"><b><?= e($from) ?></b><small><?= e($lab) ?></small></p>
                                <p><?= e($p) ?></p>
                            </div>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- =====================================================================
     02 · SERVICES — eight arch cards
     ===================================================================== -->
<section class="wed-svc" id="services" data-tone="ink">
    <div class="container wed-c">
        <div class="wed-head">
            <div>
                <?= $wedKick('02', 'services', 'lime') ?>
                <h2 class="wed-h2 light" data-wed-up><?= $wedHead($s['offer_title']) ?></h2>
            </div>
            <p class="wed-lede light" data-wed-up>Book the full plan, or only the parts you need: décor, entertainment, or the wedding day itself.</p>
        </div>
        <ul class="wed-cards" id="included">
            <?php foreach ($s['offers'] as $i => [$t, $d]):
                [$ic, $col] = $wedCardMeta[$i] ?? ['heart', 'cream']; ?>
            <li class="wed-cw" data-wed-card>
                <article class="wed-card c-<?= e($col) ?>">
                    <span class="wed-card-no"><?= sprintf('%02d', $i + 1) ?></span>
                    <span class="wed-card-ic"><?= icon($ic, 'ic') ?></span>
                    <h3><?= e($t) ?></h3>
                    <p><?= e($d) ?></p>
                </article>
            </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<!-- =====================================================================
     03 · WHY US — a marigold string, one flower per reason
     ===================================================================== -->
<section class="wed-why" data-tone="paper">
    <div class="container wed-c wed-why-grid">
        <div class="wed-why-copy">
            <?= $wedKick('03', 'why us') ?>
            <h2 class="wed-h2" data-wed-up><?= $wedHead($s['why_title']) ?></h2>
            <p class="wed-lede" data-wed-up>What every family gets when we plan their wedding, whatever its size.</p>
        </div>
        <ol class="wed-vows">
            <?php foreach ($s['why'] as $i => $w): ?>
            <li class="wed-vow" data-wed-vow>
                <span class="wed-fl" aria-hidden="true"></span>
                <span class="wed-vow-n"><?= sprintf('%02d', $i + 1) ?></span>
                <p><?= e($w) ?></p>
            </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>

<div class="wed-faq" data-tone="paper">
    <?= faq_block($s['faqs']) ?>
</div>

<!-- =====================================================================
     04 · LET'S TALK — opens the contact page with this service picked
     ===================================================================== -->
<section class="wed-cta" id="enquire" data-tone="ink">
    <div class="wed-cta-petals" aria-hidden="true">
        <?php for ($p = 0; $p < 18; $p++): ?>
        <i style="--x:<?= ($p * 29 + 7) % 100 ?>%;--dl:<?= -round($p * .83, 2) ?>s;--du:<?= 8 + ($p % 5) ?>s;--c:var(--l-<?= ['pink', 'sun', 'coral', 'lilac'][$p % 4] ?>)"></i>
        <?php endfor; ?>
    </div>
    <div class="container wed-c wed-cta-box">
        <?= $wedKick('04', 'let’s talk', 'lime') ?>
        <h2 class="wed-h2 light">Enjoy your wedding. <em>We’ll handle the rest.</em></h2>
        <p class="wed-cta-lead">Tell us the dates, city, guest count and functions. We will set up a consultation and send you a detailed proposal.</p>
        <ul class="wed-cta-pts">
            <?php foreach ([0, 1, 2, 4, 5] as $k): if (empty($s['offers'][$k])) continue; ?>
            <li><?= icon('check-circle', 'ic ic-sm') ?> <?= e($s['offers'][$k][0]) ?></li>
            <?php endforeach; ?>
        </ul>
        <div class="wed-cta-btns">
            <a class="wed-btn lime magnetic" href="<?= e($wedQuote) ?>"><?= e($s['cta']) ?> <?= icon('arrow-right', 'ic ic-sm') ?></a>
            <?php if ($wedWa): ?>
            <a class="wed-btn line" href="<?= e($wedWa) ?>" target="_blank" rel="noopener"><?= icon('whatsapp', 'ic ic-sm') ?> Chat on WhatsApp</a>
            <?php else: ?>
            <a class="wed-btn line" href="#services"><?= icon('rings', 'ic ic-sm') ?> See the services</a>
            <?php endif; ?>
        </div>
        <p class="wed-cta-note">Based in Panchkula · weddings pan India &amp; destination weddings<?php if (config('phone')): ?> · Call <a href="<?= e(tel_link()) ?>"><?= e(config('phone')) ?></a><?php endif; ?></p>
    </div>
</section>

<?php if ($related): ?>
<section class="wed-rel" data-tone="ink">
    <div class="container wed-c">
        <?= $wedKick('05', 'related', 'lime') ?>
        <h2 class="wed-h2 light">More from our <em><?= e(strtolower($team['name'])) ?> team.</em></h2>
        <div class="svc-grid">
            <?php foreach ($related as $k => $r) echo svc_card($k, $r); ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php require APP_ROOT . '/includes/footer.php'; ?>