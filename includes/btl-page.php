<?php
/* =====================================================================
   BTL ACTIVATION — custom service page (service.php)
   Same colours / fonts as the other service pages (Anton + Instrument
   Serif · cream · purple-black · violet · pink · lime · sun), dark on top.
   Hero: an empty street with a marked spot. Scrolling drives a promo
      van in, its side opens into a sampling counter, the crew pops up,
      people walk over, a photo is taken and the report comes in.
   01 the problem: an activation report with the gaps filled in, one
      gap per problem.
   02 services: a route map with one stop per service.
   03 why us: crew passes hanging from a lanyard rope.
   Then FAQ, let's talk (a megaphone), related.
   Text comes from includes/services-data.php ('btl-activation').
   Styles: assets/css/btl.css · Animation: assets/js/btl.js
   The drawings are illustrations, not client campaigns.
   ===================================================================== */

/* section kicker: #01  the problem */
$btlKick = fn(string $n, string $label, string $cls = ''): string =>
    '<p class="btl-kick ' . e($cls) . '"><b>#' . e($n) . '</b><span>' . e($label) . '</span></p>';
/* heading with its last words lit */
$btlHead = function (string $t, int $last = 2): string {
    $w = preg_split('/\s+/', trim($t));
    $tail = array_splice($w, -min($last, count($w) - 1));
    return e(implode(' ', $w)) . ' <em>' . e(implode(' ', $tail)) . '</em>';
};

/* H1: "BTL Activation / Agency" big, "That Takes Your Brand Straight to Customers" lit */
$btlW = preg_split('/\s+/', trim($s['h1']));
$btlAt = array_search('That', $btlW, true);
if ($btlAt === false || $btlAt < 2)
    $btlAt = max(1, count($btlW) - 6);
$btlLit = implode(' ', array_slice($btlW, $btlAt));
$btlBig = array_slice($btlW, 0, $btlAt);
$btlLines = count($btlBig) > 2 ? [implode(' ', array_slice($btlBig, 0, 2)), implode(' ', array_slice($btlBig, 2))] : [implode(' ', $btlBig)];

/* contact page with this service already picked in its form */
$btlQuote = page_url('contact') . '?service=' . rawurlencode($s['name']) . '#proposal';
$btlWa = whatsapp_link('Hi Hashtag Media, we want to plan a BTL activation.');

/* 01 · the report: one gap per problem (same order as $s['problems']) */
$btlGaps = [
    ['Goal & KPI', 'Not set'],
    ['Vendors', 'A different one for each job'],
    ['Ground team', 'No brief'],
    ['Cities', 'Each city ran differently'],
    ['Photos & data', 'Nothing captured'],
];

/* 02 · one stop per service (same order as $s['offers']): [icon, map label, where] */
$btlStopMeta = [
    ['tent', 'Activation', 'Malls · Markets · High streets'],
    ['megaphone', 'Market storm', 'Retailers · Shops · Streets'],
    ['briefcase', 'Corporate', 'Offices · Business parks · Corporate events'],
    ['gift', 'Sampling', 'Hand-outs · Trials · Sign-ups'],
    ['video', 'Content & report', 'Photos · Video · Results summary'],
];
/* the stops on the map (viewBox 420 × 460) and where each label sits */
$btlPts = [[78, 74, 'r'], [318, 128, 'l'], [116, 236, 'r'], [326, 330, 'l'], [140, 404, 'r']];

/* 03 · one crew pass per reason (same order as $s['why']): [icon, role, colour] */
$btlPassMeta = [
    ['layers', 'One team', 'lime'],
    ['smile', 'Brand host', 'pink'],
    ['file', 'Ops', 'sun'],
    ['users', 'Crew lead', 'coral'],
];

/* ---------- the hero street (one SVG, 600 wide, y 40–340) ---------- */
/* a person, feet at 0,0: shirt colour, skin, pose (down | phone | cup | wave), facing left or right */
$btlPerson = function (string $shirt, string $skin, string $pose, bool $flip = false): string {
    $arm = fn(string $d): string => '<path d="' . $d . '" fill="none" stroke="' . $shirt . '" stroke-width="7" stroke-linecap="round" stroke-linejoin="round"/>';
    $hand = fn(float $x, float $y, float $r = 4): string => '<circle cx="' . $x . '" cy="' . $y . '" r="' . $r . '" fill="' . $skin . '"/>';
    $o = '<rect x="-10" y="-46" width="8.5" height="44" rx="3" fill="#8b7bff"/><rect x="1.5" y="-46" width="8.5" height="44" rx="3" fill="#8b7bff"/>'
        . '<rect x="-12" y="-5" width="11" height="5" rx="2" fill="#f4efe6"/><rect x="1" y="-5" width="11" height="5" rx="2" fill="#f4efe6"/>'
        . $arm('M-13 -82L-19 -58') . $hand(-19, -56);
    $o .= '<rect x="-15" y="-90" width="30" height="48" rx="11" fill="' . $shirt . '" stroke="#17122b" stroke-width="2"/>';
    if ($pose === 'phone') {
        $o .= $arm('M13 -82L22 -100L18 -118') . $hand(18, -120)
            . '<rect x="10" y="-140" width="14" height="22" rx="3" fill="#17122b" stroke="#f4efe6" stroke-width="1.5"/>';
    } elseif ($pose === 'cup') {
        $o .= $arm('M13 -82L27 -72') . $hand(29, -72)
            . '<path d="M23 -88H36L34 -72H25Z" fill="#f4efe6" stroke="#17122b" stroke-width="1.5"/><rect x="23" y="-91" width="13" height="4" rx="1.5" fill="#ff8ccf"/>';
    } elseif ($pose === 'wave') {
        $o .= $arm('M13 -84L24 -104L26 -122') . $hand(26, -124, 5);
    } else {
        $o .= $arm('M13 -82L19 -58') . $hand(19, -56);
    }
    $o .= '<circle cy="-103" r="12" fill="' . $skin . '" stroke="#17122b" stroke-width="2"/>'
        . '<path d="M-12.5 -104a12.5 12.5 0 0 1 25 0c-4-4-9-5.5-12.5-5s-8.5 1-12.5 5z" fill="#17122b"/>';
    return $flip ? '<g transform="scale(-1 1)">' . $o . '</g>' : $o;
};
/* the crew in the van window: cap, lime tee, one waves */
$btlCrew = function (int $cx, bool $wave): string {
    $o = '<g transform="translate(' . $cx . ' 252)">'
        . '<rect x="-17" y="-18" width="34" height="44" rx="12" fill="#d4f36b" stroke="#17122b" stroke-width="2"/>'
        . '<text class="tee" x="0" y="0">#</text>'
        . '<circle cy="-30" r="11" fill="' . ($wave ? '#c98b5e' : '#f2c29b') . '" stroke="#17122b" stroke-width="2"/>'
        . '<path d="M-12 -32a12 12 0 0 1 24 0z" fill="#5233ee" stroke="#17122b" stroke-width="2"/><path d="M10 -33H20" stroke="#5233ee" stroke-width="4" stroke-linecap="round"/>';
    if ($wave)
        $o .= '<path d="M14 -12L24 -36L26 -50" fill="none" stroke="#d4f36b" stroke-width="7" stroke-linecap="round" stroke-linejoin="round"/><circle cx="26" cy="-52" r="5" fill="#c98b5e"/>';
    return $o . '</g>';
};
/* the awning: stripes with a scalloped edge */
$btlAwn = 'M152 184H388V202';
for ($k = 0; $k < 12; $k++)
    $btlAwn .= 'q-9.83 10 -19.67 0';
$btlAwn .= 'Z';
/* the four people who walk over: [x, shirt, skin, pose, faces left, comes from] */
$btlPeople = [
    [86, '#ff8a5b', '#8d5a3b', 'phone', false, 'l'],
    [136, '#ffd23f', '#f2c29b', 'cup', false, 'l'],
    [414, '#ff8ccf', '#e0a878', 'cup', true, 'r'],
    [522, '#c9bcff', '#c98b5e', 'wave', true, 'r'],
];
$btlPpl = '';
foreach ($btlPeople as [$px, $sh, $sk, $po, $fl, $from]) {
    $btlPpl .= '<g transform="translate(' . $px . ' 304)"><g class="btl-pw" data-from="' . $from . '"><g class="btl-pb">' . $btlPerson($sh, $sk, $po, $fl) . '</g></g></g>';
}
$btlBulbs = '';
for ($k = 0; $k < 8; $k++)
    $btlBulbs .= '<circle cx="' . (190 + $k * 24) . '" cy="118" r="3.4"/>';
$btlWheel = fn(int $cx): string => '<g class="btl-wh" data-cx="' . $cx . '"><circle cx="' . $cx . '" cy="282" r="22" fill="#17122b" stroke="#3b3260" stroke-width="5"/>'
    . '<circle cx="' . $cx . '" cy="282" r="9" fill="#c9bcff"/>'
    . '<path d="M' . $cx . ' 266V273M' . $cx . ' 291V298M' . ($cx - 16) . ' 282H' . ($cx - 9) . 'M' . ($cx + 9) . ' 282H' . ($cx + 16) . '" stroke="#c9bcff" stroke-width="3" stroke-linecap="round"/></g>';

$btlStreet = '<svg class="btl-svg" viewBox="0 40 600 300" aria-hidden="true">'
    . '<defs>'
    . '<linearGradient id="btlWinG" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#ffd23f"/><stop offset="1" stop-color="#ff8a5b"/></linearGradient>'
    . '<pattern id="btlStripe" width="20" height="10" patternUnits="userSpaceOnUse"><rect width="10" height="10" fill="#ff8ccf"/><rect x="10" width="10" height="10" fill="#f4efe6"/></pattern>'
    . '<radialGradient id="btlGlowG"><stop offset="0" stop-color="#ff8ccf" stop-opacity=".5"/><stop offset="1" stop-color="#ff8ccf" stop-opacity="0"/></radialGradient>'
    . '<radialGradient id="btlFlashG"><stop offset="0" stop-color="#fff"/><stop offset=".35" stop-color="#fff" stop-opacity=".85"/><stop offset="1" stop-color="#fff" stop-opacity="0"/></radialGradient>'
    . '<clipPath id="btlWinC"><rect x="166" y="188" width="208" height="64" rx="6"/></clipPath>'
    . '</defs>'
    /* the street: a few buildings behind, the road */
    . '<g class="btl-city"><rect x="-20" y="150" width="88" height="160"/><rect x="72" y="112" width="62" height="198"/><rect x="138" y="168" width="70" height="140"/>'
    . '<rect x="236" y="132" width="76" height="176"/><rect x="330" y="158" width="64" height="150"/><rect x="420" y="120" width="70" height="188"/><rect x="494" y="146" width="126" height="164"/>'
    . '<g class="win"><rect x="84" y="128" width="12" height="14"/><rect x="108" y="128" width="12" height="14"/><rect x="84" y="156" width="12" height="14"/><rect x="250" y="148" width="12" height="14"/><rect x="276" y="148" width="12" height="14"/><rect x="434" y="136" width="12" height="14"/><rect x="460" y="164" width="12" height="14"/><rect x="510" y="162" width="12" height="14"/><rect x="560" y="162" width="12" height="14"/><rect x="0" y="166" width="12" height="14"/></g></g>'
    . '<rect class="btl-road" x="-40" y="304" width="680" height="36"/><path class="btl-lane" d="M-20 321H620"/>'
    . '<ellipse class="btl-glow" cx="300" cy="306" rx="250" ry="28"/>'
    /* before: the marked spot */
    . '<g class="btl-pin"><ellipse class="spot" cx="300" cy="304" rx="150" ry="9"/>'
    . '<path class="pn" d="M300 288C288 272 279 263 279 250a21 21 0 0 1 42 0c0 13-9 22-21 38z"/><circle class="pc" cx="300" cy="250" r="7"/>'
    . '<text class="pl" x="300" y="214">High-footfall spot</text></g>'
    /* feather flags */
    . '<g class="btl-flag" data-x="26"><path class="pole" d="M26 304V126"/><path class="fl pink" d="M26 130C56 132 68 168 64 228L56 290H26Z"/></g>'
    . '<g class="btl-flag" data-x="574"><path class="pole" d="M574 304V126"/><path class="fl sun" d="M574 130C544 132 532 168 536 228L544 290H574Z"/></g>'
    /* the promo van */
    . '<g class="btl-van">'
    . '<ellipse cx="312" cy="305" rx="186" ry="7" fill="rgba(0,0,0,.45)"/>'
    . '<g class="btl-roof"><rect x="198" y="150" width="6" height="20" fill="#3b3260"/><rect x="344" y="150" width="6" height="20" fill="#3b3260"/>'
    . '<rect class="brd" x="176" y="118" width="196" height="36" rx="6"/><text class="bt" x="274" y="147" textLength="138" lengthAdjust="spacingAndGlyphs">#BRAND</text>'
    . '<g class="btl-bulbs">' . $btlBulbs . '</g></g>'
    . '<path class="hn" d="M424 170L452 160V188L424 180Z"/><rect x="416" y="172" width="10" height="11" fill="#3b3260"/>'
    . '<g class="btl-waves"><path d="M462 164Q470 174 462 184"/><path d="M471 157Q484 174 471 191"/><path d="M480 150Q498 174 480 198"/></g>'
    . '<rect class="bd" x="140" y="168" width="264" height="112" rx="14"/>'
    . '<path class="bd" d="M396 182H448Q462 182 467 196L480 236Q482 242 482 250V272Q482 280 474 280H396Z"/>'
    . '<path class="gl" d="M410 192H444Q452 192 455 200L466 232H410Z"/><path class="sm" d="M403 192V272"/><rect x="414" y="246" width="14" height="4" rx="2" fill="#17122b"/>'
    . '<rect x="474" y="246" width="8" height="12" rx="3" fill="#ffd23f"/>'
    . '<rect class="btl-win" x="166" y="188" width="208" height="64" rx="6"/>'
    . '<g clip-path="url(#btlWinC)"><g class="btl-crew">' . $btlCrew(222, false) . $btlCrew(318, true) . '</g></g>'
    . '<g class="btl-hatch"><rect x="166" y="188" width="208" height="64" rx="6"/><circle cx="270" cy="220" r="19"/><text x="270" y="231">#</text></g>'
    . '<g class="btl-awn"><path d="' . $btlAwn . '"/></g>'
    . '<g class="btl-ctr"><rect class="sh" x="158" y="248" width="224" height="10" rx="3"/><rect class="sg" x="186" y="259" width="168" height="18" rx="4"/><text x="270" y="273">Try it free</text></g>'
    . '<g class="btl-cup" data-x="196"><path d="M190 235H202L200 248H192Z"/><rect x="190" y="232" width="12" height="4" rx="1.5"/></g>'
    . '<g class="btl-cup" data-x="270"><path d="M264 235H276L274 248H266Z"/><rect x="264" y="232" width="12" height="4" rx="1.5"/></g>'
    . '<g class="btl-cup" data-x="352"><path d="M346 235H358L356 248H348Z"/><rect x="346" y="232" width="12" height="4" rx="1.5"/></g>'
    . '<rect x="134" y="274" width="352" height="11" rx="5.5" fill="#3b3260"/>'
    . '<circle cx="198" cy="282" r="27" fill="#17122b"/><circle cx="430" cy="282" r="27" fill="#17122b"/>'
    . $btlWheel(198) . $btlWheel(430)
    . '</g>'
    /* the people */
    . '<g class="btl-ppl">' . $btlPpl . '</g>'
    /* what happens at the counter */
    . '<g class="btl-bub"><path d="M126 120L154 120L208 198Z"/><rect x="46" y="88" width="132" height="38" rx="19"/><text x="112" y="114">Try it free!</text></g>'
    . '<path class="btl-heart" d="M442 186c-7-5-11-9-11-13.5 0-3.5 2.6-6 5.6-6 2.3 0 4.3 1.3 5.4 3.3 1.1-2 3.1-3.3 5.4-3.3 3 0 5.6 2.5 5.6 6 0 4.5-4 8.5-11 13.5z"/>'
    . '<g class="btl-flash"><circle cx="103" cy="176" r="34" fill="url(#btlFlashG)"/><path d="M103 132V146M103 206V220M59 176H73M133 176H147M72 145L81 154M125 198L134 207M134 145L125 154M81 198L72 207"/></g>'
    . '</svg>';

require APP_ROOT . '/includes/header.php';
?>

<!-- =====================================================================
     HERO — the street becomes the activation (btl.js: scroll runs it)
     ===================================================================== -->
<section class="btl-hero" data-tone="ink" data-btl-hero>
    <div class="btl-hero-bg" aria-hidden="true"><i class="b1"></i><i class="b2"></i></div>
    <div class="container btl-c">
        <div class="btl-hero-grid">
            <div class="btl-hero-copy">
                <?= breadcrumbs($crumbs) ?>
                <p class="btl-pill" data-btl-in>
                    <?= icon($s['icon'] ?? 'tent', 'ic ic-xs') ?><span>
                        <?= e($s['tag']) ?> ·
                        <?= e($team['name']) ?>
                    </span>
                </p>
                <h1 class="btl-h1">
                    <?php foreach ($btlLines as $ln): ?>
                        <span class="ln"><span>
                                <?= e($ln) ?>
                            </span></span>
                    <?php endforeach; ?>
                    <span class="ln"><span><em>
                                <?= e($btlLit) ?>
                            </em></span></span>
                </h1>
                <p class="btl-lead" data-btl-in>
                    <?= e($s['intro']) ?>
                </p>
                <div class="btl-ctas" data-btl-in>
                    <a class="btl-btn lime magnetic" href="<?= e($btlQuote) ?>">
                        <?= e($s['cta']) ?>
                        <?= icon('arrow-right', 'ic ic-sm') ?>
                    </a>
                    <a class="btl-btn line" href="#services">What’s included</a>
                </div>
                <?php if (config('rating')): ?>
                    <a class="btl-rate" href="<?= e(config('google_reviews_url')) ?>" target="_blank" rel="noopener"
                        data-btl-in>
                        <span class="btl-stars">
                            <?= str_repeat(icon('star', 'ic ic-xs'), 5) ?>
                        </span><b>
                            <?= e(config('rating')) ?>
                        </b> from
                        <?= (int) config('reviews_count') ?> Google reviews
                    </a>
                <?php endif; ?>
            </div>

            <div class="btl-stage" aria-hidden="true">
                <div class="btl-scene is-lit" data-btl-scene>
                    <?= $btlStreet ?>
                    <div class="btl-rep" data-btl-rep>
                        <p class="btl-rep-hd"><b>Activation report</b><span>Sample</span></p>
                        <ul>
                            <li>
                                <?= icon('check', 'ic') ?>Footfall logged
                            </li>
                            <li>
                                <?= icon('check', 'ic') ?>Sign-ups captured
                            </li>
                            <li>
                                <?= icon('check', 'ic') ?>Photos &amp; video
                            </li>
                        </ul>
                    </div>
                </div>
                <ol class="btl-steps" data-btl-steps>
                    <li class="on"><b>01</b>Plan</li>
                    <li class="on"><b>02</b>Set up</li>
                    <li class="on"><b>03</b>Engage</li>
                    <li class="on"><b>04</b>Report</li>
                </ol>
            </div>
        </div>
    </div>
    <p class="btl-hint" aria-hidden="true"><i></i>Scroll to start the activation</p>
</section>

<!-- =====================================================================
     01 · THE PROBLEM — the report with gaps
     ===================================================================== -->
<section class="btl-prob" id="problem" data-tone="paper" data-btl-prob>
    <div class="container btl-c">
        <div class="btl-prob-head">
            <?= $btlKick('01', 'the problem') ?>
            <h2 class="btl-h2" data-btl-up>
                <?= $btlHead($s['problem_title'], 3) ?>
            </h2>
        </div>
        <div class="btl-prob-grid">
            <div class="btl-prob-copy">
                <ol class="btl-prob-list">
                    <?php foreach ($s['problems'] as $i => $p): ?>
                        <li data-btl-pr><span class="n">
                                <?= $i + 1 ?>
                            </span>
                            <p>
                                <?= e($p) ?>
                            </p>
                        </li>
                    <?php endforeach; ?>
                </ol>
                <?php if (!empty($s['problem_note'])): ?>
                    <p class="btl-note" data-btl-up>
                        <?= icon('quote', 'ic') ?><span>
                            <?= e($s['problem_note']) ?>
                        </span>
                    </p>
                <?php endif; ?>
            </div>
            <figure class="btl-clip" data-btl-clip>
                <span class="btl-clip-top" aria-hidden="true"></span>
                <div class="btl-sheet">
                    <figcaption class="btl-sheet-hd"><b>Activation report</b><span class="btl-chip">Sample</span>
                    </figcaption>
                    <p class="btl-sheet-sub">After the event</p>
                    <ul class="btl-rows">
                        <?php foreach ($s['problems'] as $i => $p):
                            [$k, $v] = $btlGaps[$i] ?? ['Item ' . ($i + 1), 'Missing']; ?>
                            <li data-btl-rw>
                                <span class="k">
                                    <?= e($k) ?>
                                </span>
                                <span class="v"><em>
                                        <?= e($v) ?>
                                    </em></span>
                                <i class="x" aria-hidden="true">
                                    <?= icon('x', 'ic') ?>
                                </i>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <p class="btl-sheet-foot">An illustration of the problem, not a real report.</p>
                </div>
            </figure>
        </div>
    </div>
</section>

<!-- =====================================================================
     02 · SERVICES — the route map, one stop per service
     ===================================================================== -->
<section class="btl-svc" id="services" data-tone="ink" data-btl-svc>
    <div class="container btl-c">
        <div class="btl-head">
            <div>
                <?= $btlKick('02', 'services', 'lime') ?>
                <h2 class="btl-h2 light" data-btl-up>
                    <?= $btlHead($s['offer_title']) ?>
                </h2>
            </div>
            <p class="btl-lede light" data-btl-up>One route, planned before the first day. Pick the stops your campaign
                needs.</p>
        </div>
        <div class="btl-svc-grid" id="included">
            <figure class="btl-map" data-btl-map aria-hidden="true">
                <p class="btl-map-hd"><b>Route plan</b><span>Sample</span></p>
                <svg viewBox="0 0 420 460">
                    <rect class="mb" x="0" y="0" width="420" height="460" rx="26" />
                    <path class="rv" d="M-20 300C70 262 150 336 236 300S380 246 440 278" />
                    <rect class="pk" x="196" y="196" width="70" height="66" rx="14" />
                    <path class="st" d="M96 0V460M186 0V460M266 0V460M348 0V460M0 106H420M0 188H420M0 372H420" />
                    <path class="av" d="M0 452L420 150" />
                    <path class="rt-base"
                        d="M78 74C168 40 278 62 318 128S166 196 116 236S286 268 326 330S214 420 140 404" />
                    <path class="rt" data-btl-route
                        d="M78 74C168 40 278 62 318 128S166 196 116 236S286 268 326 330S214 420 140 404" />
                    <?php foreach ($s['offers'] as $i => $o):
                        [$x, $y, $side] = $btlPts[$i] ?? [210, 230, 'r'];
                        $lbl = $btlStopMeta[$i][1] ?? $o[0];
                        $w = 18 + mb_strlen($lbl) * 8.6;
                        $lx = $side === 'r' ? $x + 26 : $x - 26 - $w; ?>
                        <g class="btl-pt" data-btl-pt>
                            <circle class="ring" cx="<?= $x ?>" cy="<?= $y ?>" r="26" />
                            <circle class="dot" cx="<?= $x ?>" cy="<?= $y ?>" r="17" />
                            <text class="no" x="<?= $x ?>" y="<?= $y + 7 ?>">
                                <?= $i + 1 ?>
                            </text>
                            <rect class="lb" x="<?= $lx ?>" y="<?= $y - 14 ?>" width="<?= $w ?>" height="28" rx="14" />
                            <text class="lt" x="<?= $lx + $w / 2 ?>" y="<?= $y + 5 ?>">
                                <?= e($lbl) ?>
                            </text>
                        </g>
                    <?php endforeach; ?>
                </svg>
            </figure>
            <ol class="btl-stops">
                <?php foreach ($s['offers'] as $i => [$t, $d]):
                    [$ic, $lbl, $where] = $btlStopMeta[$i] ?? ['tent', $t, 'On ground']; ?>
                    <li class="btl-stopc" data-btl-sc>
                        <article class="btl-stop">
                            <div class="btl-stop-top">
                                <span class="btl-stop-no">Stop
                                    <?= sprintf('%02d', $i + 1) ?>
                                </span>
                                <span class="btl-stop-ic">
                                    <?= icon($ic, 'ic') ?>
                                </span>
                            </div>
                            <h3>
                                <?= e($t) ?>
                            </h3>
                            <p>
                                <?= e($d) ?>
                            </p>
                            <p class="btl-stop-ft"><span>Where</span><b>
                                    <?= e($where) ?>
                                </b></p>
                        </article>
                    </li>
                <?php endforeach; ?>
            </ol>
        </div>
    </div>
</section>

<!-- =====================================================================
     03 · WHY US — crew passes on a lanyard rope
     ===================================================================== -->
<section class="btl-why" data-tone="paper">
    <div class="container btl-c">
        <div class="btl-head">
            <div>
                <?= $btlKick('03', 'why us') ?>
                <h2 class="btl-h2" data-btl-up>
                    <?= $btlHead($s['why_title']) ?>
                </h2>
            </div>
            <p class="btl-lede" data-btl-up>The team that plans your activation is the team on the ground, and the team
                that films it.</p>
        </div>
        <ul class="btl-passes">
            <?php foreach ($s['why'] as $i => $w):
                [$ic, $role, $col] = $btlPassMeta[$i] ?? ['users', 'Crew', 'lime']; ?>
                <li class="btl-passc">
                    <div class="btl-swing" data-btl-pass>
                        <div class="btl-hang">
                            <i class="btl-strap" aria-hidden="true"></i>
                            <article class="btl-pass c-<?= e($col) ?>">
                                <span class="btl-slot" aria-hidden="true"></span>
                                <p class="btl-pass-hd"><b>Hashtag Media</b><span>Crew pass
                                        <?= sprintf('%02d', $i + 1) ?>
                                    </span></p>
                                <div class="btl-pass-id">
                                    <span class="btl-pass-ic">
                                        <?= icon($ic, 'ic') ?>
                                    </span>
                                    <b>
                                        <?= e($role) ?>
                                    </b>
                                </div>
                                <p class="btl-pass-tx">
                                    <?= e($w) ?>
                                </p>
                                <p class="btl-pass-ft"><span>On ground</span><span>Pan India</span></p>
                            </article>
                        </div>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<div class="btl-faq" data-tone="paper">
    <?= faq_block($s['faqs']) ?>
</div>

<!-- =====================================================================
     04 · LET'S TALK — opens the contact page with this service picked
     ===================================================================== -->
<section class="btl-cta" id="enquire" data-tone="ink">
    <div class="container btl-c btl-cta-box">
        <div class="btl-mega" aria-hidden="true">
            <svg viewBox="0 0 240 170">
                <g class="wv">
                    <path d="M182 52Q198 80 182 108" />
                    <path d="M198 38Q222 80 198 122" />
                    <path d="M214 24Q246 80 214 136" />
                </g>
                <g class="mg">
                    <path d="M40 108L58 138H76L62 104Z" fill="#5233ee" stroke="#17122b" stroke-width="3"
                        stroke-linejoin="round" />
                    <path d="M36 66H64L150 28V132L64 94H36Z" fill="#5233ee" transform="translate(7 6)" />
                    <path d="M36 66H64L150 28V132L64 94H36Z" fill="#d4f36b" stroke="#17122b" stroke-width="3"
                        stroke-linejoin="round" />
                    <rect x="20" y="62" width="20" height="36" rx="6" fill="#ff8ccf" stroke="#17122b"
                        stroke-width="3" />
                    <ellipse cx="150" cy="80" rx="12" ry="52" fill="#ff8ccf" stroke="#17122b" stroke-width="3" />
                    <text x="96" y="94">#</text>
                </g>
            </svg>
        </div>
        <?= $btlKick('04', 'let’s talk', 'lime') ?>
        <h2 class="btl-h2 light">Pick the city. <em>We’ll take your brand there.</em></h2>
        <p class="btl-cta-lead">Share your goal, cities, dates and audience. We will plan the activation and send you a
            custom quote.</p>
        <ul class="btl-cta-pts">
            <?php foreach ([0, 1, 3, 4] as $k):
                if (empty($s['offers'][$k]))
                    continue; ?>
                <li>
                    <?= icon('check-circle', 'ic ic-sm') ?>
                    <?= e($s['offers'][$k][0]) ?>
                </li>
            <?php endforeach; ?>
        </ul>
        <div class="btl-cta-btns">
            <a class="btl-btn lime magnetic" href="<?= e($btlQuote) ?>">
                <?= e($s['cta']) ?>
                <?= icon('arrow-right', 'ic ic-sm') ?>
            </a>
            <?php if ($btlWa): ?>
                <a class="btl-btn line" href="<?= e($btlWa) ?>" target="_blank" rel="noopener">
                    <?= icon('whatsapp', 'ic ic-sm') ?> Chat on WhatsApp
                </a>
            <?php else: ?>
                <a class="btl-btn line" href="#services">
                    <?= icon('tent', 'ic ic-sm') ?> See the services
                </a>
            <?php endif; ?>
        </div>
        <p class="btl-cta-note">Based in Panchkula · campaigns pan India
            <?php if (config('phone')): ?> · Call <a href="<?= e(tel_link()) ?>">
                    <?= e(config('phone')) ?>
                </a>
            <?php endif; ?>
        </p>
    </div>
</section>

<?php if ($related): ?>
    <section class="btl-rel" data-tone="ink">
        <div class="container btl-c">
            <?= $btlKick('05', 'related', 'lime') ?>
            <h2 class="btl-h2 light">More from our <em>
                    <?= e(strtolower($team['name'])) ?> team.
                </em></h2>
            <div class="svc-grid">
                <?php foreach ($related as $k => $r)
                    echo svc_card($k, $r); ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php require APP_ROOT . '/includes/footer.php'; ?>