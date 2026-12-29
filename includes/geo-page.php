<?php
/* =====================================================================
   GEO (GENERATIVE ENGINE OPTIMIZATION) — custom service page (service.php)
   Same colours / fonts as the other service pages (Anton + Instrument
   Serif · cream · purple-black · violet · pink · lime · sun), dark on top.
   Hero: an AI shortlist — a customer asks "who should I hire?", AI names
      a few brands, and an empty slot ("Is yours one of them?") turns into
      "Your Brand", with the sources AI cited.
   01 the problem: a map of what AI finds when it looks your brand up;
      as you scroll, each of the 5 problems lights up on it.
   02 services: a trust ring beside the services — each service adds one
      signal AI can check.
   03 why us: SEO + AEO + GEO as three overlapping circles, one team.
   Then FAQ, let's talk, related.
   Text comes from includes/services-data.php ('geo-generative-engine-optimization').
   Styles: assets/css/geo.css   ·   Animation: assets/js/geo.js

   Prompts, brands, audits and reports on this page are SAMPLES /
   illustrations that show how things work — not client results.
   ===================================================================== */

/* Small icons used only on this page (Lucide-style, ISC licence) */
$geIcons = [
    'link' => '<path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>',
    'send' => '<path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/>',
    'minus' => '<path d="M5 12h14"/>',
    'list' => '<path d="M3 12h.01M3 18h.01M3 6h.01M8 12h13M8 18h13M8 6h13"/>',
    'news' => '<path d="M15 18h-5M18 14h-8"/><path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-4 0v-9a2 2 0 0 1 2-2h2"/><rect width="8" height="4" x="10" y="6" rx="1"/>',
    'radar' => '<path d="M19.07 4.93A10 10 0 0 0 6.99 3.34M4 6h.01M2.29 9.62a10 10 0 1 0 19.02-1.27M16.24 7.76a6 6 0 1 0-8.01 8.91M12 18h.01M17.99 11.66a6 6 0 0 1-2.22 5.1"/><circle cx="12" cy="12" r="2"/><path d="m13.41 10.59 5.66-5.66"/>',
];
$geIc = function (string $n, string $c = 'ic') use ($geIcons): string {
    if (!isset($geIcons[$n]))
        return icon($n, $c);   // fall back to the site-wide icon set
    return '<svg class="' . e($c) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $geIcons[$n] . '</svg>';
};
/* section kicker: #01  the problem */
$geKick = fn(string $n, string $label, string $cls = ''): string =>
    '<p class="ge-kick ' . e($cls) . '"><b>#' . e($n) . '</b><span>' . e($label) . '</span></p>';
/* heading with its last words lit: "Why AI Recommends Your <em>Competitors, Not You</em>" */
$geHead = function (string $t, int $last = 2): string {
    $w = preg_split('/\s+/', trim($t));
    $tail = array_splice($w, -min($last, count($w) - 1));
    return e(implode(' ', $w)) . ' <em>' . e(implode(' ', $tail)) . '</em>';
};
/* the 4-point sparkle that stands for "AI" on this page */
$geSpark = '<svg class="ge-spark" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2c.6 4.8 3.2 7.4 8 8-4.8.6-7.4 3.2-8 8-.6-4.8-3.2-7.4-8-8 4.8-.6 7.4-3.2 8-8Z"/><path d="M19.5 15.5c.25 2 1.1 2.85 3 3.1-1.9.25-2.75 1.1-3 3-.25-1.9-1.1-2.75-3-3 1.9-.25 2.75-1.1 3-3.1Z"/></svg>';

/* H1: "Generative Engine / Optimization Services / That Get Your Brand" big, "Recommended by AI" lit */
$geH1 = $s['h1'];
$geCut = stripos($geH1, ' Recommended ');
$geH1a = $geCut === false ? $geH1 : substr($geH1, 0, $geCut);
$geH1b = $geCut === false ? '' : substr($geH1, $geCut + 1);
if ($geH1b === '') {                                   // text changed: light the last 3 words instead
    $w = preg_split('/\s+/', trim($geH1));
    $geH1b = implode(' ', array_splice($w, -3));
    $geH1a = implode(' ', $w);
}
$geW = preg_split('/\s+/', trim($geH1a));
$geLines = array_values(array_filter([
    implode(' ', array_splice($geW, 0, min(2, count($geW)))),        // "Generative Engine"
    implode(' ', array_splice($geW, 0, min(2, count($geW)))),        // "Optimization Services"
    implode(' ', $geW),                                               // "That Get Your Brand"
], 'strlen'));

/* contact page with this service already picked in its form */
$geQuote = page_url('contact') . '?service=' . rawurlencode($s['name']) . '#proposal';
$geWa = whatsapp_link('Hi Hashtag Media, I want to know if AI tools recommend my brand.');

/* ---------------------------------------------------------------------
   HERO · the AI shortlist (SAMPLE prompts for different businesses)
   [engine, prompt, AI's opening line, brand above, why "Your Brand", brand below]
   --------------------------------------------------------------------- */
$geEngines = ['ChatGPT', 'Gemini', 'Perplexity'];
$geAsks = [
    [
        0,
        'Who should I hire to design my 3BHK in Chandigarh?',
        'Here are three studios worth a look:',
        ['Brand A', 'Modern apartments, Sector 17'],
        'Detailed project pages, strong reviews and local press mentions',
        ['Brand C', 'Budget-friendly packages']
    ],
    [
        1,
        'Which physiotherapy clinic in Mohali do people trust?',
        'A few clinics come up often:',
        ['Brand A', 'Sports injury focus'],
        'Clear treatment pages, the same details everywhere, steady patient reviews',
        ['Brand C', 'Home visits available']
    ],
    [
        2,
        'Best packaging supplier for a D2C brand in India?',
        'Suppliers that are often recommended:',
        ['Brand A', 'Low minimum orders'],
        'In-depth guides, trade-press mentions and listings on trusted directories',
        ['Brand C', 'Eco-friendly materials']
    ],
];
$geCites = ['yourbrand.com', 'Directory listing', 'Local news'];

/* ---------------------------------------------------------------------
   01 · THE PROBLEM — what AI finds when it looks your brand up.
   One note per problem (same order as $s['problems']), and which spot
   on the map it lights up.
   --------------------------------------------------------------------- */
$geNotes = [
    ['ai', 'AI names Brand A and Brand C. Not you.'],
    ['news', 'No mentions of you outside your own site.'],
    ['web', 'Your pages say what every competitor says.'],
    ['nap', 'Two addresses, two phone numbers. Which is right?'],
    ['core', 'What does AI say about you today? Nobody has checked.'],
];

/* ---------------------------------------------------------------------
   02 · SERVICES — one small visual per service (same order as
   $s['offers']; extra services get no visual)
   --------------------------------------------------------------------- */
$geVis = ['audit', 'prompts', 'entity', 'content', 'mentions', 'track'];
$geRingC = ['lime', 'pink', 'sun', 'violet', 'coral', 'lime'];

require APP_ROOT . '/includes/header.php';
?>

<!-- =====================================================================
     HERO — the AI shortlist (geo.js types the prompt, AI names a few
     brands, the empty slot turns into "Your Brand", then the next engine)
     ===================================================================== -->
<section class="ge-hero" data-tone="ink" data-hero>
    <div class="ge-hero-bg" aria-hidden="true"><i class="b1"></i><i class="b2"></i></div>
    <div class="container ge-hero-grid">
        <div class="ge-hero-copy">
            <div data-hin>
                <?= breadcrumbs($crumbs) ?>
            </div>
            <p class="ge-pill" data-hin>
                <?= $geSpark ?> Generative engine optimization · pan India &amp; international
            </p>
            <h1 class="ge-h1">
                <?php foreach ($geLines as $ln): ?><span class="ln"><span>
                            <?= e($ln) ?>
                        </span></span>
                <?php endforeach; ?>
                <span class="ln lit"><span><em>
                            <?= e($geH1b) ?>
                        </em></span></span>
            </h1>
            <p class="ge-lead" data-hin>
                <?= e($s['intro']) ?>
            </p>
            <div class="ge-ctas" data-hin>
                <a class="ge-btn lime magnetic" href="<?= e($geQuote) ?>">
                    <?= e($s['cta']) ?>
                    <?= icon('arrow-right', 'ic ic-sm') ?>
                </a>
                <a class="ge-btn line" href="#services">
                    <?= icon('sparkles', 'ic ic-sm') ?> See how it works
                </a>
            </div>
            <?php if (config('rating')): ?>
                <a class="ge-rate" data-hin href="<?= e(config('google_reviews_url')) ?>" target="_blank"
                    rel="noopener"><span class="ge-stars">
                        <?= str_repeat(icon('star', 'ic ic-xs'), 5) ?>
                    </span><b>
                        <?= e(config('rating')) ?>/5
                    </b> from
                    <?= (int) config('reviews_count') ?>+ Google reviews
                </a>
            <?php endif; ?>
        </div>

        <div class="ge-stage" data-stage>
            <div class="ge-glow" aria-hidden="true"></div>
            <div class="ge-box" data-box>
                <div class="ge-box-top">
                    <span class="ge-box-logo">
                        <?= $geSpark ?>
                    </span>
                    <b>Ask AI</b>
                    <span class="ge-tag">Illustration</span>
                </div>
                <div class="ge-eng" data-eng>
                    <?php foreach ($geEngines as $i => $en): ?><span class="<?= $i === 0 ? 'on' : '' ?>">
                            <?= e($en) ?>
                        </span>
                    <?php endforeach; ?>
                </div>
                <div class="ge-asks">
                    <?php foreach ($geAsks as $i => [$en, $q, $say, $top, $why, $low]): ?>
                        <div class="ge-ask<?= $i === 0 ? ' on' : '' ?>" data-ask data-e="<?= (int) $en ?>">
                            <p class="ge-q"><span data-q>
                                    <?= e($q) ?>
                                </span></p>
                            <div class="ge-a">
                                <p class="ge-say" data-say>
                                    <?= $geSpark ?>
                                    <?= e($say) ?>
                                </p>
                                <ol class="ge-list">
                                    <li class="ge-row" data-row><span class="ge-rk">1</span>
                                        <div><b>
                                                <?= e($top[0]) ?>
                                            </b><small>
                                                <?= e($top[1]) ?>
                                            </small></div>
                                    </li>
                                    <li class="ge-row ge-you" data-row data-you>
                                        <span class="ge-rk">2</span>
                                        <div class="ge-flip">
                                            <div class="ge-slot" data-slot><span>?</span>Is yours one of them?</div>
                                            <div class="ge-me" data-me>
                                                <b class="ge-brand">Your Brand</b>
                                                <small>
                                                    <?= e($why) ?>
                                                </small>
                                                <p class="ge-cites" data-cites>
                                                    <?php foreach ($geCites as $k => $c): ?><span><i>
                                                                <?= $k + 1 ?>
                                                            </i>
                                                            <?= e($c) ?>
                                                        </span>
                                                    <?php endforeach; ?>
                                                </p>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="ge-row" data-row><span class="ge-rk">3</span>
                                        <div><b>
                                                <?= e($low[0]) ?>
                                            </b><small>
                                                <?= e($low[1]) ?>
                                            </small></div>
                                    </li>
                                </ol>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="ge-input" aria-hidden="true"><span>Ask anything…</span><i>
                        <?= $geIc('send', 'ic') ?>
                    </i></div>
            </div>
            <span class="ge-rec" data-rec aria-hidden="true">
                <?= icon('check', 'ic') ?> Recommended by AI
            </span>
        </div>
    </div>
</section>

<!-- =====================================================================
     01 · THE PROBLEM — a map of what AI finds when it looks your brand
     up; each problem lights up its spot as you scroll (the map sits
     beside the list on desktop and below it on phones)
     ===================================================================== -->
<section class="ge-prob" id="problem" data-tone="paper" data-prob>
    <div class="container">
        <div class="ge-prob-grid">
            <div class="ge-prob-copy">
                <?= $geKick('01', 'the problem') ?>
                <h2 class="ge-h2">
                    <?= $geHead($s['problem_title'], 3) ?>
                </h2>
                <ol class="ge-plist">
                    <?php foreach ($s['problems'] as $i => $p): ?>
                        <li class="ge-p" data-p="<?= $i ?>"><span class="ge-p-n">
                                <?= sprintf('%02d', $i + 1) ?>
                            </span>
                            <p>
                                <?= e($p) ?>
                            </p>
                        </li>
                    <?php endforeach; ?>
                </ol>
            </div>

            <div class="ge-prob-vis">
                <div class="ge-map" data-map aria-hidden="true">
                    <div class="ge-map-top"><span class="ge-map-k">
                            <?= $geSpark ?> What AI finds when it looks you up
                        </span><span class="ge-tag">Illustration</span></div>
                    <div class="ge-map-field">
                        <svg class="ge-lines" viewBox="0 0 100 100" preserveAspectRatio="none">
                            <line data-l="ai" x1="50" y1="52" x2="50" y2="13" />
                            <line data-l="web" x1="50" y1="52" x2="15" y2="44" />
                            <line data-l="gbp" x1="50" y1="52" x2="85" y2="44" />
                            <line data-l="news" x1="50" y1="52" x2="22" y2="86" />
                            <line data-l="dir" x1="50" y1="52" x2="78" y2="86" />
                        </svg>
                        <div class="ge-node core" data-n="core" style="--x:50%;--y:52%"><b>Your Brand</b><small>Interior
                                studio · Panchkula</small><em class="ge-dot">05</em></div>
                        <div class="ge-node" data-n="ai" style="--x:50%;--y:13%"><span class="ge-n-ic">
                                <?= $geSpark ?>
                            </span><b>AI answers</b><small>Brand A · Brand C</small><em class="ge-dot">01</em></div>
                        <div class="ge-node" data-n="web" style="--x:15%;--y:44%"><span class="ge-n-ic">
                                <?= icon('globe', 'ic') ?>
                            </span><b>Your website</b><small>“Quality work since 2018”</small><em class="ge-dot">03</em>
                        </div>
                        <div class="ge-node" data-n="gbp" style="--x:85%;--y:44%"><span class="ge-n-ic">
                                <?= icon('pin', 'ic') ?>
                            </span><b>Google Business</b><small>Sector 11 · 98xxx xx112</small><em
                                class="ge-dot">04</em></div>
                        <div class="ge-node" data-n="news" style="--x:22%;--y:86%"><span class="ge-n-ic">
                                <?= $geIc('news', 'ic') ?>
                            </span><b>News &amp; reviews</b><small>No mentions found</small><em class="ge-dot">02</em>
                        </div>
                        <div class="ge-node" data-n="dir" style="--x:78%;--y:86%"><span class="ge-n-ic">
                                <?= $geIc('list', 'ic') ?>
                            </span><b>Directory</b><small>Sector 9 · 0172 xxx 4410</small><em class="ge-dot">04</em>
                        </div>
                    </div>
                    <div class="ge-map-bar">
                        <?php foreach ($geNotes as $i => [$spot, $note]): ?>
                            <p class="ge-mnote" data-note="<?= $i ?>" data-spot="<?= e($spot) ?>"><b>
                                    <?= sprintf('%02d', $i + 1) ?>
                                </b>
                                <?= e($note) ?>
                            </p>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <?php if (!empty($s['problem_note'])):
            /* "Generative AI recommends brands it can verify and trust." + "Most businesses haven't…" lit */
            $geTruth = preg_split('/(?<=\.)\s+/', trim($s['problem_note']), 2); ?>
            <p class="ge-truth" data-truth>
                <?php
                foreach (preg_split('/\s+/', $geTruth[0]) as $tw)
                    echo '<span class="ge-tw">' . e($tw) . '</span> ';
                if (!empty($geTruth[1])) {
                    echo '<em>';
                    foreach (preg_split('/\s+/', $geTruth[1]) as $tw)
                        echo '<span class="ge-tw">' . e($tw) . '</span> ';
                    echo '</em>';
                } ?>
            </p>
        <?php endif; ?>
    </div>
</section>

<!-- =====================================================================
     02 · SERVICES — a trust ring stays beside the services on desktop;
     each service adds one signal AI can check (geo.js lights the ring
     as each card comes up). On phones each card shows its own signal bar.
     ===================================================================== -->
<section class="ge-svc" id="services" data-tone="ink" data-svc>
    <div class="container">
        <div class="ge-svc-head">
            <?= $geKick('02', 'our services', 'lime') ?>
            <h2 class="ge-h2 light">
                <?= $geHead($s['offer_title'], 1) ?>
            </h2>
            <p class="ge-lede light">Each one adds a signal AI can check, so it has a reason to trust, and name, your
                brand.</p>
        </div>

        <div class="ge-svc-grid">
            <div class="ge-ring-wrap" aria-hidden="true">
                <div class="ge-ring" data-ring>
                    <svg viewBox="0 0 200 200">
                        <?php $n = count($s['offers']);
                        $seg = 360 / max(1, $n);
                        foreach ($s['offers'] as $i => $o):
                            $rot = -90 + $i * $seg + 3;
                            $c = $geRingC[$i % count($geRingC)]; ?>
                            <circle class="ge-arc-bg" cx="100" cy="100" r="84" pathLength="360"
                                stroke-dasharray="<?= $seg - 6 ?> <?= 366 - $seg ?>"
                                transform="rotate(<?= $rot ?> 100 100)" />
                            <circle class="ge-arc c-<?= $c ?>" data-arc="<?= $i ?>" cx="100" cy="100" r="84"
                                pathLength="360" stroke-dasharray="<?= $seg - 6 ?> <?= 366 - $seg ?>"
                                transform="rotate(<?= $rot ?> 100 100)" />
                        <?php endforeach; ?>
                    </svg>
                    <div class="ge-ring-in">
                        <span class="ge-ring-brand">Your Brand</span>
                        <b class="ge-ring-count"><span data-ring-count>
                                <?= $n ?>
                            </span>/
                            <?= $n ?>
                        </b>
                        <small>trust signals</small>
                    </div>
                </div>
                <div class="ge-ring-now">
                    <?php foreach ($s['offers'] as $i => [$t]): ?>
                        <p data-now="<?= $i ?>" class="<?= $i === 0 ? 'on' : '' ?>"><b>
                                <?= sprintf('%02d', $i + 1) ?>
                            </b>
                            <?= e($t) ?>
                        </p>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="ge-cards">
                <?php foreach ($s['offers'] as $i => [$t, $d]):
                    $vis = $geVis[$i] ?? ''; ?>
                    <article class="ge-card" id="svc-<?= $i + 1 ?>" data-card="<?= $i ?>">
                        <p class="ge-card-k"><b>
                                <?= sprintf('%02d', $i + 1) ?>
                            </b><span class="ge-sig" aria-hidden="true">
                                <?php for ($k = 0; $k < count($s['offers']); $k++): ?><i
                                        class="<?= $k <= $i ? 'on' : '' ?>"></i>
                                <?php endfor; ?>
                            </span><small>Signal
                                <?= $i + 1 ?> of
                                <?= count($s['offers']) ?>
                            </small></p>
                        <h3 class="ge-card-t">
                            <?= e($t) ?>
                        </h3>
                        <p class="ge-card-p">
                            <?= e($d) ?>
                        </p>

                        <?php if ($vis === 'audit'): ?>
                            <div class="ge-vis" data-vis="audit" aria-hidden="true">
                                <span class="ge-vtag">Sample audit · “best interior studio in Chandigarh”</span>
                                <ul class="ge-aud">
                                    <?php foreach ([['ChatGPT', ['Brand A', 'Brand C']], ['Gemini', ['Brand A', 'Your Brand']], ['Perplexity', ['Brand B', 'Brand C']]] as [$en, $names]): ?>
                                        <li><span>
                                                <?= $geSpark ?>
                                                <?= e($en) ?>
                                            </span>
                                            <p>
                                                <?php foreach ($names as $nm): ?><b class="<?= $nm === 'Your Brand' ? 'me' : '' ?>">
                                                        <?= e($nm) ?>
                                                    </b>
                                                <?php endforeach; ?>
                                            </p>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php elseif ($vis === 'prompts'): ?>
                            <div class="ge-vis" data-vis="prompts" aria-hidden="true">
                                <span class="ge-vtag">Sample prompt map</span>
                                <ul class="ge-prm">
                                    <li><span>who designs modular kitchens in mohali?</span><b class="buy">Buying</b></li>
                                    <li><span>best interior studio for a 3bhk in chandigarh</span><b class="cmp">Comparing</b>
                                    </li>
                                    <li><span>interior designer or contractor, which costs less?</span><b
                                            class="res">Researching</b></li>
                                    <li><span>is Your Brand good for small flats?</span><b class="brd">About you</b></li>
                                </ul>
                            </div>
                        <?php elseif ($vis === 'entity'): ?>
                            <div class="ge-vis" data-vis="entity" aria-hidden="true">
                                <div class="ge-kp">
                                    <span class="ge-kp-logo">YB</span>
                                    <div><b>Your Brand</b><small>Interior design studio · Sector 9, Panchkula</small></div>
                                </div>
                                <ul class="ge-src">
                                    <?php foreach (['Website', 'Google Business Profile', 'Directories', 'Social profiles'] as $src): ?>
                                        <li>
                                            <?= icon('check', 'ic') ?>
                                            <?= e($src) ?>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                                <p class="ge-same">Same name, address and phone everywhere</p>
                            </div>
                        <?php elseif ($vis === 'content'): ?>
                            <div class="ge-vis" data-vis="content" aria-hidden="true">
                                <span class="ge-vtag">Sample page</span>
                                <div class="ge-doc">
                                    <b>How long does a 3BHK interior take?</b>
                                    <p><mark>Most 3BHK projects take 10 to 14 weeks</mark> from design sign-off to handover.
                                        <mark>Modular kitchens are made in our own Panchkula workshop</mark>, so site work and
                                        factory work run side by side.</p>
                                    <span class="ge-quote">
                                        <?= $geSpark ?> Clear facts AI can quote
                                    </span>
                                </div>
                            </div>
                        <?php elseif ($vis === 'mentions'): ?>
                            <div class="ge-vis" data-vis="mentions" aria-hidden="true">
                                <span class="ge-vtag">Where your brand is mentioned</span>
                                <ul class="ge-men">
                                    <?php foreach (['Industry directory', 'Local news site', 'Trade blog', 'Review site', 'Podcast', 'Partner page'] as $m): ?>
                                        <li>
                                            <?= $geIc('link', 'ic') ?>
                                            <?= e($m) ?>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php elseif ($vis === 'track'): ?>
                            <div class="ge-vis" data-vis="track" aria-hidden="true">
                                <span class="ge-vtag">Sample tracking · 5 buying prompts</span>
                                <table class="ge-trk">
                                    <thead>
                                        <tr>
                                            <th></th>
                                            <?php for ($k = 1; $k <= 5; $k++): ?>
                                                <th>P
                                                    <?= $k ?>
                                                </th>
                                            <?php endfor; ?>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ([['ChatGPT', [1, 0, 1, 1, 0]], ['Gemini', [0, 1, 1, 0, 1]], ['Perplexity', [1, 1, 0, 1, 0]]] as [$en, $vals]): ?>
                                            <tr>
                                                <td>
                                                    <?= e($en) ?>
                                                </td>
                                                <?php foreach ($vals as $v): ?>
                                                    <td><b class="<?= $v ? 'y' : 'n' ?>">
                                                            <?= $v ? icon('check', 'ic') : $geIc('minus', 'ic') ?>
                                                        </b></td>
                                                <?php endforeach; ?>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                                <p class="ge-key"><span><b class="y">
                                            <?= icon('check', 'ic') ?>
                                        </b> Named</span><span><b class="n">
                                            <?= $geIc('minus', 'ic') ?>
                                        </b> Not named</span></p>
                            </div>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- =====================================================================
     03 · WHY US — SEO, AEO and GEO as three overlapping circles, with
     your brand where they meet: one team handling all three
     ===================================================================== -->
<section class="ge-why" data-tone="paper" data-why>
    <div class="container ge-why-grid">
        <div class="ge-why-copy">
            <?= $geKick('03', 'why us') ?>
            <h2 class="ge-h2">
                <?= $geHead($s['why_title'], 2) ?>
            </h2>
            <ul class="ge-wlist">
                <?php foreach ($s['why'] as $w): ?>
                    <li><span class="ge-wck">
                            <?= icon('check', 'ic') ?>
                        </span>
                        <?= e($w) ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <figure class="ge-venn-wrap">
            <div class="ge-venn" data-venn aria-hidden="true">
                <span class="ge-ci seo" data-ci><b>SEO</b><small>Ranked in search</small></span>
                <span class="ge-ci aeo" data-ci><b>AEO</b><small>Used in the answer</small></span>
                <span class="ge-ci geo" data-ci><b>GEO</b><small>Named by AI tools</small></span>
                <span class="ge-mid" data-mid><b>Your Brand</b><small>One team</small></span>
            </div>
            <figcaption class="ge-venn-cap">Ranked. Answered. <em>Named.</em></figcaption>
        </figure>
    </div>
</section>

<div class="ge-faq" data-tone="paper">
    <?= faq_block($s['faqs']) ?>
</div>

<!-- =====================================================================
     04 · LET'S TALK — opens the contact page with this service picked
     ===================================================================== -->
<section class="ge-cta" id="enquire" data-tone="ink">
    <div class="ge-cta-radar" aria-hidden="true"><i></i><i></i><i></i></div>
    <div class="container ge-cta-box">
        <?= $geKick('04', 'let’s talk', 'lime') ?>
        <h2 class="ge-h2 light">Is AI naming <em>your brand yet?</em></h2>
        <p class="ge-cta-lead">Tell us your brand and the questions your customers ask AI. We’ll test what ChatGPT,
            Gemini and Perplexity say today, and show you what to fix first.</p>
        <ul class="ge-cta-pts">
            <li>
                <?= icon('check-circle', 'ic ic-sm') ?> ChatGPT
            </li>
            <li>
                <?= icon('check-circle', 'ic ic-sm') ?> Gemini
            </li>
            <li>
                <?= icon('check-circle', 'ic ic-sm') ?> Perplexity
            </li>
            <li>
                <?= icon('check-circle', 'ic ic-sm') ?> Mentions &amp; citations
            </li>
        </ul>
        <div class="ge-cta-btns">
            <a class="ge-btn lime magnetic" href="<?= e($geQuote) ?>">
                <?= e($s['cta']) ?>
                <?= icon('arrow-right', 'ic ic-sm') ?>
            </a>
            <?php if ($geWa): ?>
                <a class="ge-btn line" href="<?= e($geWa) ?>" target="_blank" rel="noopener">
                    <?= icon('whatsapp', 'ic ic-sm') ?> Chat on WhatsApp
                </a>
            <?php else: ?>
                <a class="ge-btn line" href="#problem">
                    <?= $geIc('radar', 'ic ic-sm') ?> What AI finds today
                </a>
            <?php endif; ?>
        </div>
        <?php if (config('phone')): ?>
            <p class="ge-cta-note">Rather talk? Call <a href="<?= e(tel_link()) ?>">
                    <?= e(config('phone')) ?>
                </a> · we reply within one working day</p>
        <?php else: ?>
            <p class="ge-cta-note">We reply within one working day</p>
        <?php endif; ?>
    </div>
</section>

<?php if ($related): ?>
    <section class="ge-rel" data-tone="ink">
        <div class="container">
            <?= $geKick('05', 'related', 'lime') ?>
            <h2 class="ge-h2 light">More from our <em>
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