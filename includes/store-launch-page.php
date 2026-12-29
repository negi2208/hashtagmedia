<?php
/* =====================================================================
   STORE LAUNCH EVENTS — custom service page (service.php)
   Same colours / fonts as the other service pages (Anton + Instrument
   Serif · cream · purple-black · violet · pink · lime · sun), dark on top.
   Hero: a shop front on opening day. Scrolling cuts the ribbon, rolls
      the shutter up, flips the sign to "We're open" and people walk in.
   01 the problem: a launch-day receipt prints out, one problem per line.
   02 services: six shop tags hanging on hooks, one per service.
   03 why us: a loyalty card — each reason lands as a stamp.
   Then FAQ, let's talk (bunting), related.
   Text comes from includes/services-data.php ('store-launch-events').
   Styles: assets/css/store-launch.css · Animation: assets/js/store-launch.js
   The shop, the receipt and the card are drawings, not client results.
   ===================================================================== */

/* section kicker: #01  the problem */
$slKick = fn(string $n, string $label, string $cls = ''): string =>
    '<p class="sl-kick ' . e($cls) . '"><b>#' . e($n) . '</b><span>' . e($label) . '</span></p>';
/* heading with its last words lit: "Why Many Store Launches <em>Fall Flat</em>" */
$slHead = function (string $t, int $last = 2): string {
    $w = preg_split('/\s+/', trim($t));
    $tail = array_splice($w, -min($last, count($w) - 1));
    return e(implode(' ', $w)) . ' <em>' . e(implode(' ', $tail)) . '</em>';
};

/* H1: "Store Launch Events / That Fill Your Store" big, "on Day One" lit */
$slW = preg_split('/\s+/', trim($s['h1']));
$slLit = implode(' ', array_splice($slW, -min(3, count($slW) - 1)));
$slCut = array_search('That', $slW, true);
$slLines = $slCut ? [implode(' ', array_slice($slW, 0, $slCut)), implode(' ', array_slice($slW, $slCut))] : [implode(' ', $slW)];

/* contact page with this service already picked in its form */
$slQuote = page_url('contact') . '?service=' . rawurlencode($s['name']) . '#proposal';
$slWa = whatsapp_link('Hi Hashtag Media, I am opening a new store and want to plan the launch.');

/* 02 · one tag per service (same order as $s['offers']): [when, icon, colour] */
$slTagMeta = [
    ['Launch day', 'award', 'lime'],
    ['Launch day', 'gift', 'pink'],
    ['Before launch', 'megaphone', 'sun'],
    ['Before launch', 'users', 'lilac'],
    ['Launch day + after', 'video', 'violet'],
    ['Before launch', 'store', 'cream'],
];

/* 03 · one stamp per reason (same order as $s['why']): [stamp word, icon] */
$slStampMeta = [['Same team', 'refresh'], ['Pre-launch buzz', 'megaphone'], ['Launch content', 'instagram'], ['Footfall', 'users']];

/* the CTA bunting: little flags hanging along a curved string */
$slFlags = ['lime', 'pink', 'sun', 'violet', 'cream'];

/* the hero scissors (tips point left at the ribbon) */
$slScissors = '<svg class="sl-scis" viewBox="0 0 200 100" aria-hidden="true">'
    . '<g class="sl-blade a"><path class="bl" d="M100 41C62 41 26 44 3 49L100 53Z"/><path class="sh" d="M131 39 96 48"/><ellipse class="hd" cx="150" cy="31" rx="23" ry="16"/></g>'
    . '<g class="sl-blade b"><path class="bl" d="M100 59C62 59 26 56 3 51L100 47Z"/><path class="sh" d="M131 61 96 52"/><ellipse class="hd" cx="150" cy="69" rx="23" ry="16"/></g>'
    . '<circle class="pv" cx="94" cy="50" r="5"/></svg>';

require APP_ROOT . '/includes/header.php';
?>

<!-- =====================================================================
     HERO — opening day (store-launch.js: scroll cuts the ribbon, the
     shutter rolls up, the sign flips and people walk in)
     ===================================================================== -->
<section class="sl-hero" data-tone="ink" data-sl-hero>
    <div class="sl-hero-bg" aria-hidden="true"><i class="b1"></i><i class="b2"></i></div>
    <div class="container sl-c">
        <div class="sl-hero-grid">
            <div class="sl-hero-copy">
                <?= breadcrumbs($crumbs) ?>
                <p class="sl-pill" data-sl-in><?= icon('store', 'ic ic-xs') ?><span><?= e($s['tag']) ?> · <?= e($team['name']) ?></span></p>
                <h1 class="sl-h1">
                    <?php foreach ($slLines as $ln): ?>
                    <span class="ln"><span><?= e($ln) ?></span></span>
                    <?php endforeach; ?>
                    <span class="ln"><span><em><?= e($slLit) ?></em></span></span>
                </h1>
                <p class="sl-lead" data-sl-in><?= e($s['intro']) ?></p>
                <div class="sl-ctas" data-sl-in>
                    <a class="sl-btn lime magnetic" href="<?= e($slQuote) ?>"><?= e($s['cta']) ?> <?= icon('arrow-right', 'ic ic-sm') ?></a>
                    <a class="sl-btn line" href="#services">What’s included</a>
                </div>
                <?php if (config('rating')): ?>
                <a class="sl-rate" href="<?= e(config('google_reviews_url')) ?>" target="_blank" rel="noopener" data-sl-in>
                    <span class="sl-stars"><?= str_repeat(icon('star', 'ic ic-xs'), 5) ?></span><b><?= e(config('rating')) ?></b> from <?= (int) config('reviews_count') ?> Google reviews
                </a>
                <?php endif; ?>
            </div>

            <div class="sl-stage" aria-hidden="true">
                <div class="sl-glow"></div>
                <div class="sl-store" data-sl-store>
                    <div class="sl-sign"><b>Your Store</b><small>Grand opening</small></div>
                    <div class="sl-awning"></div>
                    <div class="sl-front">
                        <i class="sl-lamp l"></i><i class="sl-lamp r"></i>
                        <div class="sl-door">
                            <div class="sl-inside">
                                <div class="sl-shelf s1"><i></i><i></i><i></i></div>
                                <div class="sl-shelf s2"><i></i><i></i><i></i></div>
                                <div class="sl-crowd"><i></i><i></i><i></i></div>
                                <div class="sl-hang">
                                    <div class="sl-board"><span class="f">Opening soon</span><span class="k">We’re open</span></div>
                                </div>
                            </div>
                            <div class="sl-shutter"><span>Opening soon</span><i></i></div>
                            <div class="sl-box"></div>
                        </div>
                    </div>
                    <div class="sl-post l"></div><div class="sl-post r"></div>
                    <div class="sl-bal l"><i></i><i></i><i></i></div>
                    <div class="sl-bal r"><i></i><i></i><i></i></div>
                    <div class="sl-ribbon">
                        <i class="sl-rib l"></i><i class="sl-rib r"></i>
                        <span class="sl-bow"><i></i><i></i><b></b></span>
                    </div>
                    <div class="sl-scis-w"><?= $slScissors ?></div>
                    <div class="sl-walk">
                        <?php foreach (['lime', 'sun', 'lilac', 'violet', 'cream'] as $k => $c): ?>
                        <i class="sl-p p<?= $k + 1 ?>" style="--c:var(--l-<?= $c ?>)"><b></b></i>
                        <?php endforeach; ?>
                    </div>
                    <div class="sl-ground"></div>
                    <div class="sl-confetti"></div>
                </div>
            </div>
        </div>
    </div>
    <p class="sl-hint" aria-hidden="true"><?= str_replace('class="sl-scis"', 'class="sl-scis mini"', $slScissors) ?>Scroll to cut the ribbon</p>
</section>

<!-- =====================================================================
     01 · THE PROBLEM — a launch-day receipt prints out
     ===================================================================== -->
<section class="sl-prob" id="problem" data-tone="paper">
    <div class="container sl-c sl-prob-grid">
        <div class="sl-prob-copy">
            <?= $slKick('01', 'the problem') ?>
            <h2 class="sl-h2" data-sl-up><?= $slHead($s['problem_title']) ?></h2>
            <?php if (!empty($s['problem_note'])): ?>
            <p class="sl-note" data-sl-up><?= e($s['problem_note']) ?></p>
            <?php endif; ?>
            <a class="sl-more" href="#services" data-sl-up>How we run it <?= icon('arrow-right', 'ic ic-sm') ?></a>
        </div>
        <div class="sl-rc" data-sl-rc>
            <div class="sl-rc-clip">
                <div class="sl-paper" data-sl-paper><div class="sl-pin">
                    <div class="sl-rc-head">
                        <b>Your Store</b>
                        <small>Launch day report</small>
                    </div>
                    <ol class="sl-rc-list">
                        <?php foreach ($s['problems'] as $i => $p): ?>
                        <li><span class="n"><?= sprintf('%02d', $i + 1) ?></span><span class="t"><?= e($p) ?></span><span class="x"><?= icon('x', 'ic') ?></span></li>
                        <?php endforeach; ?>
                    </ol>
                    <dl class="sl-rc-tot">
                        <div><dt>Footfall</dt><dd>Low</dd></div>
                        <div><dt>Repeat customers</dt><dd>No plan</dd></div>
                    </dl>
                    <div class="sl-rc-end"><i class="sl-barcode"></i><small>Sample · how a launch goes without a plan</small></div>
                </div></div>
            </div>
            <div class="sl-printer"><i></i><span>Launch report</span></div>
        </div>
    </div>
</section>

<!-- =====================================================================
     02 · SERVICES — six shop tags on hooks
     ===================================================================== -->
<section class="sl-svc" id="services" data-tone="ink">
    <div class="container sl-c">
        <div class="sl-head">
            <div>
                <?= $slKick('02', 'services', 'lime') ?>
                <h2 class="sl-h2 light" data-sl-up><?= $slHead($s['offer_title']) ?></h2>
            </div>
            <p class="sl-lede light" data-sl-up>Everything a launch needs, from the first teaser post to the photos after the ribbon is cut.</p>
        </div>
        <ul class="sl-tags" id="included">
            <?php foreach ($s['offers'] as $i => [$t, $d]):
                [$when, $ic, $col] = $slTagMeta[$i] ?? ['Launch', 'sparkles', 'cream']; ?>
            <li class="sl-tagc">
                <span class="sl-hook" aria-hidden="true"></span>
                <div class="sl-swing" data-sl-tag>
                    <div class="sl-sway" style="--d:<?= -$i * .7 ?>s">
                        <i class="sl-string" aria-hidden="true"></i>
                        <article class="sl-tag c-<?= e($col) ?>">
                            <i class="sl-hole" aria-hidden="true"></i>
                            <div class="sl-tag-top">
                                <span class="sl-when"><?= e($when) ?></span>
                                <span class="sl-tag-no"><?= sprintf('%02d', $i + 1) ?></span>
                            </div>
                            <span class="sl-tag-ic"><?= icon($ic, 'ic') ?></span>
                            <h3><?= e($t) ?></h3>
                            <p><?= e($d) ?></p>
                        </article>
                    </div>
                </div>
            </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<!-- =====================================================================
     03 · WHY US — a loyalty card, one stamp per reason
     ===================================================================== -->
<section class="sl-why" data-tone="paper">
    <div class="container sl-c sl-why-grid">
        <div>
            <?= $slKick('03', 'why us') ?>
            <h2 class="sl-h2" data-sl-up><?= $slHead($s['why_title']) ?></h2>
            <p class="sl-lede" data-sl-up>Four things every launch gets when one team runs both the event and the marketing.</p>
        </div>
        <div class="sl-card" data-sl-card>
            <div class="sl-card-top"><b>Your Store</b><span>Launch loyalty card</span></div>
            <ol class="sl-stamps">
                <?php foreach ($s['why'] as $i => $w):
                    [$word, $ic] = $slStampMeta[$i] ?? ['Done', 'check']; ?>
                <li class="sl-st">
                    <span class="sl-slot"><span class="sl-stamp" style="--r:<?= [-12, 9, -6, 14][$i % 4] ?>deg" data-sl-stamp><?= icon($ic, 'ic') ?><b><?= e($word) ?></b></span></span>
                    <p><?= e($w) ?></p>
                </li>
                <?php endforeach; ?>
            </ol>
            <p class="sl-card-foot"><span><?= count($s['why']) ?> of <?= count($s['why']) ?> collected</span><b>Launch ready</b></p>
        </div>
    </div>
</section>

<div class="sl-faq" data-tone="paper">
    <?= faq_block($s['faqs']) ?>
</div>

<!-- =====================================================================
     04 · LET'S TALK — opens the contact page with this service picked
     ===================================================================== -->
<section class="sl-cta" id="enquire" data-tone="ink">
    <div class="sl-bunting" aria-hidden="true">
        <?php for ($f = 0; $f < 17; $f++):
            $x = $f / 16; $y = round(sin($x * M_PI) * 34, 1); $r = round(cos($x * M_PI) * -11, 1); ?>
        <i class="c-<?= $slFlags[$f % count($slFlags)] ?>" style="--x:<?= round($x * 100, 2) ?>%;--y:<?= $y ?>px;--r:<?= $r ?>deg;--d:<?= -$f * .23 ?>s"></i>
        <?php endfor; ?>
    </div>
    <div class="container sl-c sl-cta-box">
        <?= $slKick('04', 'let’s talk', 'lime') ?>
        <h2 class="sl-h2 light">Your doors open once. <em>Make it count.</em></h2>
        <p class="sl-cta-lead">Tell us your store, city and opening date. Our event and digital teams plan the launch together: the buzz before, the day itself, and the content after.</p>
        <ul class="sl-cta-pts">
            <?php foreach (array_slice($s['offers'], 0, 5) as [$t]): ?>
            <li><?= icon('check-circle', 'ic ic-sm') ?> <?= e($t) ?></li>
            <?php endforeach; ?>
        </ul>
        <div class="sl-cta-btns">
            <a class="sl-btn lime magnetic" href="<?= e($slQuote) ?>"><?= e($s['cta']) ?> <?= icon('arrow-right', 'ic ic-sm') ?></a>
            <?php if ($slWa): ?>
            <a class="sl-btn line" href="<?= e($slWa) ?>" target="_blank" rel="noopener"><?= icon('whatsapp', 'ic ic-sm') ?> Chat on WhatsApp</a>
            <?php else: ?>
            <a class="sl-btn line" href="#services"><?= icon('store', 'ic ic-sm') ?> See the services</a>
            <?php endif; ?>
        </div>
        <p class="sl-cta-note">Based in Panchkula · launching stores pan India<?php if (config('phone')): ?> · Call <a href="<?= e(tel_link()) ?>"><?= e(config('phone')) ?></a><?php endif; ?></p>
    </div>
</section>

<?php if ($related): ?>
<section class="sl-rel" data-tone="ink">
    <div class="container sl-c">
        <?= $slKick('05', 'related', 'lime') ?>
        <h2 class="sl-h2 light">More from our <em><?= e(strtolower($team['name'])) ?> team.</em></h2>
        <div class="svc-grid">
            <?php foreach ($related as $k => $r) echo svc_card($k, $r); ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php require APP_ROOT . '/includes/footer.php'; ?>