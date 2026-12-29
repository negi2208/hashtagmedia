<?php
/* =====================================================================
   PRODUCT LAUNCH EVENTS — custom service page (service.php)
   Same colours / fonts as the other service pages (Anton + Instrument
   Serif · cream · purple-black · violet · pink · lime · sun), dark on top.
   Hero: a launch stage. Scrolling runs the countdown on the big screen,
      pulls the cloth off the product, turns the spotlights up and the
      press cameras flash.
   01 the problem: a buzz line that spikes on launch day and then drops,
      drawn as you read the six problems.
   02 services: eight covered cards — each cover lifts as it comes in.
   03 why us: four lines, the key words get marked as they enter.
   Then FAQ, let's talk (moving spotlights), related.
   Text comes from includes/services-data.php ('product-launch-events').
   Styles: assets/css/product-launch.css · Animation: assets/js/product-launch.js
   The stage, the product and the buzz line are drawings, not client results.
   ===================================================================== */

/* section kicker: #01  the problem */
$pdlKick = fn(string $n, string $label, string $cls = ''): string =>
    '<p class="pdl-kick ' . e($cls) . '"><b>#' . e($n) . '</b><span>' . e($label) . '</span></p>';
/* heading with its last words lit: "Why Most Product Launches Don’t Deliver <em>Beyond the Day</em>" */
$pdlHead = function (string $t, int $last = 2): string {
    $w = preg_split('/\s+/', trim($t));
    $tail = array_splice($w, -min($last, count($w) - 1));
    return e(implode(' ', $w)) . ' <em>' . e(implode(' ', $tail)) . '</em>';
};

/* H1: "Product Launch / Event Company" big, "for Brands Across India" lit */
$pdlW = preg_split('/\s+/', trim($s['h1']));
$pdlAt = array_search('for', $pdlW, true);
if ($pdlAt === false || $pdlAt < 2) $pdlAt = max(1, count($pdlW) - 3);
$pdlLit = implode(' ', array_slice($pdlW, $pdlAt));
$pdlBig = array_slice($pdlW, 0, $pdlAt);
$pdlHalf = (int) ceil(count($pdlBig) / 2);
$pdlLines = array_values(array_filter([implode(' ', array_slice($pdlBig, 0, $pdlHalf)), implode(' ', array_slice($pdlBig, $pdlHalf))]));

/* contact page with this service already picked in its form */
$pdlQuote = page_url('contact') . '?service=' . rawurlencode($s['name']) . '#proposal';
$pdlWa = whatsapp_link('Hi Hashtag Media, we are launching a new product and want to plan the launch event.');

/* 02 · one card per service (same order as $s['offers']): [when, icon, cover colour] */
$pdlCardMeta = [
    ['Before', 'sparkles', 'lime'],
    ['Before', 'layout', 'pink'],
    ['Before', 'palette', 'sun'],
    ['On the day', 'eye', 'lilac'],
    ['Before + on the day', 'users', 'violet'],
    ['On the day', 'zap', 'cream'],
    ['On the day + after', 'video', 'lime'],
    ['On the day', 'clock', 'pink'],
];

/* 03 · one icon per reason (same order as $s['why']) */
$pdlWhyIc = ['layers', 'video', 'pin', 'users'];

/* the product on the stage: a box with the # mark (drawn, not a real product) */
$pdlBox = '<svg class="pdl-box" viewBox="0 0 200 200" aria-hidden="true">'
    . '<polygon class="t" points="100,8 190,53 100,98 10,53"/>'
    . '<polygon class="lf" points="10,53 100,98 100,192 10,147"/>'
    . '<polygon class="rt" points="100,98 190,53 190,147 100,192"/>'
    . '<polygon class="band" points="128,84 152,72 152,166 128,178"/>'
    . '<polygon class="band" points="40,38 130,83 154,71 64,26"/>'
    . '<text class="hs" transform="matrix(1 .5 0 1 30 84)" x="0" y="64">#</text>'
    . '</svg>';

/* the cloth over it */
$pdlCloth = '<svg class="pdl-cl" viewBox="0 0 200 220" aria-hidden="true">'
    . '<path class="bd" d="M100 8C140 8 160 40 164 80C168 130 180 170 194 206Q180 214 166 206Q150 216 134 206Q117 216 100 206Q83 216 66 206Q50 216 34 206Q20 214 6 206C20 170 32 130 36 80C40 40 60 8 100 8Z"/>'
    . '<path class="fd" d="M100 22C98 90 96 150 100 204M72 40C62 100 54 160 50 206M128 40C138 100 146 160 150 206"/>'
    . '<path class="hl" d="M84 20C70 40 64 70 62 100"/>'
    . '<path class="hem" d="M6 206Q20 214 34 206Q50 216 66 206Q83 216 100 206Q117 216 134 206Q150 216 166 206Q180 214 194 206"/>'
    . '<circle class="kn" cx="100" cy="10" r="7"/>'
    . '</svg>';

require APP_ROOT . '/includes/header.php';
?>

<!-- =====================================================================
     HERO — the launch stage (product-launch.js: scroll runs the
     countdown, pulls the cloth off and the cameras flash)
     ===================================================================== -->
<section class="pdl-hero" data-tone="ink" data-pdl-hero>
    <div class="pdl-hero-bg" aria-hidden="true"><i class="b1"></i><i class="b2"></i></div>
    <div class="container pdl-c">
        <div class="pdl-hero-grid">
            <div class="pdl-hero-copy">
                <?= breadcrumbs($crumbs) ?>
                <p class="pdl-pill" data-pdl-in><?= icon('rocket', 'ic ic-xs') ?><span><?= e($s['tag']) ?> · <?= e($team['name']) ?></span></p>
                <h1 class="pdl-h1">
                    <?php foreach ($pdlLines as $ln): ?>
                    <span class="ln"><span><?= e($ln) ?></span></span>
                    <?php endforeach; ?>
                    <span class="ln"><span><em><?= e($pdlLit) ?></em></span></span>
                </h1>
                <p class="pdl-lead" data-pdl-in><?= e($s['intro']) ?></p>
                <div class="pdl-ctas" data-pdl-in>
                    <a class="pdl-btn lime magnetic" href="<?= e($pdlQuote) ?>"><?= e($s['cta']) ?> <?= icon('arrow-right', 'ic ic-sm') ?></a>
                    <a class="pdl-btn line" href="#services">What’s included</a>
                </div>
                <?php if (config('rating')): ?>
                <a class="pdl-rate" href="<?= e(config('google_reviews_url')) ?>" target="_blank" rel="noopener" data-pdl-in>
                    <span class="pdl-stars"><?= str_repeat(icon('star', 'ic ic-xs'), 5) ?></span><b><?= e(config('rating')) ?></b> from <?= (int) config('reviews_count') ?> Google reviews
                </a>
                <?php endif; ?>
            </div>

            <div class="pdl-stage-w" aria-hidden="true">
                <div class="pdl-stage" data-pdl-stage>
                    <div class="pdl-screen">
                        <span class="pdl-scr s0">Coming soon</span>
                        <span class="pdl-scr n">3</span><span class="pdl-scr n">2</span><span class="pdl-scr n">1</span>
                        <span class="pdl-scr s1"><b>It’s here</b><small><?= e($s['tag']) ?></small></span>
                    </div>
                    <i class="pdl-lamp l"></i><i class="pdl-lamp r"></i>
                    <i class="pdl-beam l"></i><i class="pdl-beam r"></i>
                    <div class="pdl-floor"></div>
                    <div class="pdl-rays"></div>
                    <div class="pdl-ped"></div>
                    <div class="pdl-prod"><?= $pdlBox ?><b class="pdl-new">New</b></div>
                    <div class="pdl-cloth"><?= $pdlCloth ?></div>
                    <div class="pdl-press">
                        <?php for ($p = 1; $p <= 5; $p++): ?>
                        <i class="pdl-ph p<?= $p ?>"><b><s></s></b></i>
                        <?php endfor; ?>
                    </div>
                    <div class="pdl-flash"></div>
                </div>
            </div>
        </div>
    </div>
    <p class="pdl-hint" aria-hidden="true"><i></i>Scroll for the big reveal</p>
</section>

<!-- =====================================================================
     01 · THE PROBLEM — buzz spikes on the day, then drops
     ===================================================================== -->
<section class="pdl-prob" id="problem" data-tone="paper" data-pdl-prob>
    <div class="container pdl-c">
        <div class="pdl-prob-head">
            <?= $pdlKick('01', 'the problem') ?>
            <h2 class="pdl-h2" data-pdl-up><?= $pdlHead($s['problem_title'], 3) ?></h2>
        </div>
        <div class="pdl-prob-grid">
            <ol class="pdl-prob-list">
                <?php foreach ($s['problems'] as $i => $p): ?>
                <li data-pdl-pr><span class="n"><?= sprintf('%02d', $i + 1) ?></span><p><?= e($p) ?></p></li>
                <?php endforeach; ?>
            </ol>
            <figure class="pdl-chart" data-pdl-chart>
                <figcaption class="pdl-chart-top"><b>Buzz, when the launch is a one-day show</b><span class="pdl-chip">Sample</span></figcaption>
                <svg class="pdl-plot" viewBox="0 0 600 340" role="img" aria-label="Illustration: buzz rises before launch day, peaks on the day, then drops and stays low.">
                    <defs>
                        <linearGradient id="pdlFill" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#5233ee" stop-opacity=".32"/><stop offset="1" stop-color="#5233ee" stop-opacity="0"/></linearGradient>
                        <clipPath id="pdlClip"><rect class="pdl-clip" x="0" y="0" width="600" height="340"/></clipPath>
                    </defs>
                    <g class="grid"><line x1="40" y1="290" x2="580" y2="290"/><line x1="40" y1="225" x2="580" y2="225"/><line x1="40" y1="160" x2="580" y2="160"/><line x1="40" y1="95" x2="580" y2="95"/><line x1="40" y1="30" x2="580" y2="30"/></g>
                    <line class="day" x1="200" y1="30" x2="200" y2="290"/>
                    <path class="area" clip-path="url(#pdlClip)" d="M40 272C90 270 130 262 165 230C185 205 190 60 200 44C210 60 222 170 250 205C290 245 360 262 440 268C500 272 550 274 580 275L580 290L40 290Z"/>
                    <path class="line" d="M40 272C90 270 130 262 165 230C185 205 190 60 200 44C210 60 222 170 250 205C290 245 360 262 440 268C500 272 550 274 580 275"/>
                    <circle class="dot" cx="580" cy="275" r="8"/>
                    <g class="lab"><text x="60" y="320">Before</text><text class="hot" x="200" y="320">Launch day</text><text x="300" y="320">Day 2</text><text x="430" y="320">Week 1</text><text x="560" y="320">Month 1</text></g>
                    <text class="ax" transform="rotate(-90)" x="-160" y="22">Buzz</text>
                </svg>
                <p class="pdl-chart-foot">An illustration of the pattern, not real data.</p>
            </figure>
        </div>
    </div>
</section>

<!-- =====================================================================
     02 · SERVICES — eight covered cards, revealed one by one
     ===================================================================== -->
<section class="pdl-svc" id="services" data-tone="ink">
    <div class="container pdl-c">
        <div class="pdl-head">
            <div>
                <?= $pdlKick('02', 'services', 'lime') ?>
                <h2 class="pdl-h2 light" data-pdl-up><?= $pdlHead($s['offer_title']) ?></h2>
            </div>
            <p class="pdl-lede light" data-pdl-up>Eight parts of a launch, planned by one team, from the first theme idea to the last photo.</p>
        </div>
        <ul class="pdl-cards" id="included">
            <?php foreach ($s['offers'] as $i => [$t, $d]):
                [$when, $ic, $col] = $pdlCardMeta[$i] ?? ['Launch', 'sparkles', 'cream']; ?>
            <li class="pdl-cardw" data-pdl-card>
                <article class="pdl-card">
                    <div class="pdl-card-top">
                        <span class="pdl-card-ic"><?= icon($ic, 'ic') ?></span>
                        <span class="pdl-card-no"><?= sprintf('%02d', $i + 1) ?></span>
                    </div>
                    <h3><?= e($t) ?></h3>
                    <p><?= e($d) ?></p>
                    <span class="pdl-when"><?= e($when) ?></span>
                </article>
                <div class="pdl-cover c-<?= e($col) ?>" aria-hidden="true"><span>Reveal</span><b><?= sprintf('%02d', $i + 1) ?></b></div>
            </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<!-- =====================================================================
     03 · WHY US — four lines, key words marked
     ===================================================================== -->
<section class="pdl-why" data-tone="paper">
    <div class="container pdl-c">
        <div class="pdl-why-head">
            <div>
                <?= $pdlKick('03', 'why us') ?>
                <h2 class="pdl-h2" data-pdl-up><?= $pdlHead($s['why_title']) ?></h2>
            </div>
            <p class="pdl-lede" data-pdl-up>One team plans the event, runs the day and shoots the content.</p>
        </div>
        <ol class="pdl-why-list">
            <?php foreach ($s['why'] as $i => $w):
                $parts = preg_split('/\s+—\s+/u', $w, 2);
                $key = $parts[0];
                $more = $parts[1] ?? ''; ?>
            <li class="pdl-wy" data-pdl-wy>
                <span class="pdl-wy-n"><?= sprintf('%02d', $i + 1) ?></span>
                <h3><mark><?= e($key) ?></mark></h3>
                <?php if ($more !== ''): ?><p><?= e(mb_strtoupper(mb_substr($more, 0, 1)) . mb_substr($more, 1)) ?></p><?php endif; ?>
                <span class="pdl-wy-ic"><?= icon($pdlWhyIc[$i] ?? 'check', 'ic') ?></span>
            </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>

<div class="pdl-faq" data-tone="paper">
    <?= faq_block($s['faqs']) ?>
</div>

<!-- =====================================================================
     04 · LET'S TALK — opens the contact page with this service picked
     ===================================================================== -->
<section class="pdl-cta" id="enquire" data-tone="ink">
    <div class="pdl-cta-lights" aria-hidden="true"><i class="l"></i><i class="r"></i></div>
    <div class="container pdl-c pdl-cta-box">
        <?= $pdlKick('04', 'let’s talk', 'lime') ?>
        <h2 class="pdl-h2 light">Ready for the <em>big reveal?</em></h2>
        <p class="pdl-cta-lead">Share the product, city, launch date and guest count. We will send a free event proposal with the concept, venue options and a plan for the day.</p>
        <ul class="pdl-cta-pts">
            <?php foreach ([0, 1, 3, 4, 6] as $k): if (empty($s['offers'][$k])) continue; ?>
            <li><?= icon('check-circle', 'ic ic-sm') ?> <?= e($s['offers'][$k][0]) ?></li>
            <?php endforeach; ?>
        </ul>
        <div class="pdl-cta-btns">
            <a class="pdl-btn lime magnetic" href="<?= e($pdlQuote) ?>"><?= e($s['cta']) ?> <?= icon('arrow-right', 'ic ic-sm') ?></a>
            <?php if ($pdlWa): ?>
            <a class="pdl-btn line" href="<?= e($pdlWa) ?>" target="_blank" rel="noopener"><?= icon('whatsapp', 'ic ic-sm') ?> Chat on WhatsApp</a>
            <?php else: ?>
            <a class="pdl-btn line" href="#services"><?= icon('rocket', 'ic ic-sm') ?> See the services</a>
            <?php endif; ?>
        </div>
        <p class="pdl-cta-note">Based in Panchkula · launch events pan India<?php if (config('phone')): ?> · Call <a href="<?= e(tel_link()) ?>"><?= e(config('phone')) ?></a><?php endif; ?></p>
    </div>
</section>

<?php if ($related): ?>
<section class="pdl-rel" data-tone="ink">
    <div class="container pdl-c">
        <?= $pdlKick('05', 'related', 'lime') ?>
        <h2 class="pdl-h2 light">More from our <em><?= e(strtolower($team['name'])) ?> team.</em></h2>
        <div class="svc-grid">
            <?php foreach ($related as $k => $r) echo svc_card($k, $r); ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php require APP_ROOT . '/includes/footer.php'; ?>