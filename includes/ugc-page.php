<?php
/* =====================================================================
   UGC VIDEO CREATION — custom service page (loaded from service.php)
   Same colours / fonts as the Video page (Anton + Instrument Serif,
   cream · purple-black · violet · pink · lime).
   Text comes from includes/services-data.php ('ugc-video-creation').
   Styles: assets/css/ugc.css   ·   Animation: assets/js/ugc.js

   YOUR WORK — the pictures and clips below are SAMPLE slots. Swap in
   your own UGC whenever you like:
     img   = picture inside assets/ (e.g. 'img/work/w02.webp')
     video = optional .mp4 inside assets/ (vertical 9:16, muted, a few
             seconds, under ~4 MB). Leave '' to show only the picture.
   ===================================================================== */

/* Small icons used only on this page (Lucide-style, ISC licence) */
$ugIcons = [
    'play' => '<path d="M7 4.5v15l12.5-7.5z" fill="currentColor"/>',
    'heart' => '<path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/>',
    'msg' => '<path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/>',
    'send' => '<path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/>',
    'bookmark' => '<path d="m19 21-7-4-7 4V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16z"/>',
    'music' => '<path d="M9 18V5l12-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="18" cy="16" r="3"/>',
    'scissors' => '<circle cx="6" cy="6" r="3"/><path d="M8.12 8.12 12 12"/><path d="M20 4 8.12 15.88"/><circle cx="6" cy="18" r="3"/><path d="M14.8 14.8 20 20"/>',
    'box' => '<path d="m7.5 4.27 9 5.15"/><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5M12 22V12"/>',
    'pen' => '<path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/>',
    'copy' => '<rect width="14" height="14" x="8" y="8" rx="2"/><path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"/>',
    'mic' => '<path d="M12 2a3 3 0 0 0-3 3v7a3 3 0 0 0 6 0V5a3 3 0 0 0-3-3Z"/><path d="M19 10v2a7 7 0 0 1-14 0v-2"/><path d="M12 19v3"/>',
    'clap' => '<path d="M20.2 6 3 11l-.9-2.4c-.3-1.1.3-2.2 1.3-2.5l13.5-4c1.1-.3 2.2.3 2.5 1.3Z"/><path d="m6.2 5.3 3.1 3.9M12.4 3.4l3.1 4"/><path d="M3 11h18v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2Z"/>',
    'alert' => '<path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3"/><path d="M12 9v4M12 17h.01"/>',
    'hourglass' => '<path d="M5 22h14M5 2h14M17 22v-4.17a2 2 0 0 0-.59-1.42L12 12l-4.41 4.41A2 2 0 0 0 7 17.83V22M7 2v4.17a2 2 0 0 0 .59 1.42L12 12l4.41-4.41A2 2 0 0 0 17 6.17V2"/>',
    'down' => '<path d="M22 17 13.5 8.5 8.5 13.5 2 7"/><path d="M16 17h6v-6"/>',
    'captions' => '<rect width="18" height="14" x="3" y="5" rx="2"/><path d="M7 15h4M15 15h2M7 11h2M13 11h4"/>',
];
$ugIc = function (string $n, string $c = 'ic') use ($ugIcons): string {
    if (!isset($ugIcons[$n]))
        return icon($n, $c);   // fall back to the site-wide icon set
    return '<svg class="' . e($c) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $ugIcons[$n] . '</svg>';
};
/* picture (+ optional muted clip on top of it). Paths are inside assets/ */
$ugMedia = function (string $img, string $video = '', string $alt = '', bool $auto = false): string {
    $o = '<img class="ug-m" src="' . e(asset($img)) . '" alt="' . e($alt) . '" loading="lazy" draggable="false">';
    if ($video !== '' && is_file(APP_ROOT . '/assets/' . $video)) {
        $o .= '<video class="ug-m ug-v" src="' . e(asset($video)) . '" poster="' . e(asset($img)) . '" muted loop playsinline'
            . ($auto ? ' autoplay preload="auto"' : ' preload="none"') . ' aria-hidden="true"></video>';
    }
    return $o;
};
/* section kicker: #01  the problem */
$ugKick = fn(string $n, string $label, string $cls = ''): string =>
    '<p class="ug-kick ' . e($cls) . '"><b>#' . e($n) . '</b><span>' . e($label) . '</span></p>';

/* ---------------------------------------------------------------------
   HERO — a phone mounted in a ring light; creator videos swipe past
   on its screen like a reels feed.
   [picture, video, tag, caption (the last word is lit lime)]
   --------------------------------------------------------------------- */
$ugReels = [
    ['video/v2.jpg', 'video/v2.mp4', 'Review', 'okay I did not expect this'],
    ['video/v6.jpg', 'video/v6.mp4', 'Reaction', 'wait… this actually works'],
    ['video/v1.jpg', 'video/v1.mp4', 'GRWM', 'get ready with me'],
    ['video/v8.jpg', 'video/v8.mp4', 'Unboxing', 'unboxing my new order'],
    ['video/v4.jpg', 'video/v4.mp4', 'Testimonial', 'the only one that worked'],
    ['video/v3.jpg', 'video/v3.mp4', 'BTS', 'filming today’s ad'],
];
$ugAv = ['img/avatars/v1.webp', 'img/avatars/v2.webp', 'img/avatars/v3.webp', 'img/avatars/v4.webp'];
/* the little script → captions line under the intro [icon, step] */
$ugFlow = [['pen', 'Script'], ['clap', 'Shoot'], ['scissors', 'Edit'], ['captions', 'Captions']];

/* ---------------------------------------------------------------------
   02 · SERVICES (cards that stack as you scroll). Titles + text come
   from services-data.php; this adds [look, tags, picture, video].
   look = the little demo on the card: ad · unbox · quote · reel · brief · ab
   --------------------------------------------------------------------- */
$ugSvcExtra = [
    ['ad', ['Meta & paid ads', 'Hook in 3 seconds', 'Clear CTA'], 'video/v8.jpg', 'video/v8.mp4'],
    ['unbox', ['Real use', 'Unboxing', 'Honest review'], 'img/work/w03.webp', ''],
    ['quote', ['Customer voice', 'Builds trust', 'Product pages'], 'img/work/w11.webp', ''],
    ['reel', ['Reels', 'Shorts', 'Feels native'], 'video/v1.jpg', 'video/v1.mp4'],
    ['brief', ['Hooks & scripts', 'Creator briefs', 'Final edit'], 'img/work/w10.webp', ''],
    ['ab', ['Multiple hooks', 'Different cuts', 'Find the winner'], 'img/work/w04.webp', ''],
];
/* the three versions on the "Creative variations" card */
$ugHooks = [
    ['A', 'Stop scrolling if you…', 'img/work/w04.webp'],
    ['B', 'I tried it so you don’t have to', 'img/work/w06.webp'],
    ['C', 'POV: you finally found it', 'img/work/w13.webp'],
];

/* ---------------------------------------------------------------------
   03 · HOW IT'S MADE — one video travels across the board
   [step, one line]
   --------------------------------------------------------------------- */
$ugSteps = [
    ['Plan', 'Goal, audience, platforms and the angle that sells.'],
    ['Brief', 'Hooks, a script and a clear brief for the creator.'],
    ['Produce', 'Creators film it — real people, real use.'],
    ['Edit', 'Captions, colour, sound and your brand, cut in-house.'],
    ['Ready to run', 'Versions and sizes for ads, reels and product pages.'],
];
$ugStepPic = 'img/work/w04.webp';   // the creator shot on the travelling card

/* ---------------------------------------------------------------------
   04 · WHY US — each reason arrives as a notification
   [short title, icon] — the long text comes from services-data.php
   --------------------------------------------------------------------- */
$ugWhy = [
    ['Edited in-house', 'scissors'],
    ['Built for your campaigns', 'target'],
    ['Doesn’t feel like an ad', 'heart'],
    ['Ready to run', 'play'],
    ['One process, every time', 'layers'],
];
$ugWhyTime = ['now', '1m', '3m', '5m', '8m'];

/* contact page with this service already picked in its form */
$ugQuote = page_url('contact') . '?service=' . rawurlencode($s['name']) . '#proposal';
$ugWa = whatsapp_link('Hi Hashtag Media, I want to know about ' . $s['name'] . '.');

require APP_ROOT . '/includes/header.php';
?>

<!-- =====================================================================
     HERO — dark studio: headline on the left; on the right a phone
     mounted in a ring light, playing creator videos like a reels feed.
     ===================================================================== -->
<section class="ug-hero" data-tone="night" data-hero>
    <div class="container ug-hero-grid">
        <div class="ug-hero-copy">
            <?= breadcrumbs($crumbs) ?>
            <div class="ug-chips">
                <span class="ug-chip lime"><?= $ugIc('play', 'ic ic-xs') ?> UGC video creation</span>
                <span class="ug-chip ghost"><?= e($s['tag']) ?></span>
            </div>
            <h1 class="ug-h1">
                <span class="ug-h1-t"><span class="ug-h1-ugc"><span>UGC</span></span><i class="ug-h1-dash"
                        aria-hidden="true"></i><span class="ug-h1-k">Video creation that</span></span>
                <span class="ug-h1-a"><span>Looks <mark>real</mark></span></span>
                <span class="ug-h1-b"><span>and sells like it.</span><svg class="ug-scrib" viewBox="0 0 320 22"
                        preserveAspectRatio="none" aria-hidden="true">
                        <path d="M4 15C70 6 170 4 316 11" pathLength="1" />
                    </svg></span>
            </h1>
            <p class="ug-lede"><?= e($s['intro']) ?></p>
            <ol class="ug-flowline" data-flowline aria-label="How a UGC video comes together">
                <?php foreach ($ugFlow as $i => [$ic, $label]): ?>
                    <li<?= $i === 0 ? ' class="on"' : '' ?>><?= $ugIc($ic, 'ic ic-xs') ?><?= e($label) ?></li>
                    <?php endforeach; ?>
            </ol>
            <div class="ug-ctas">
                <a class="ug-btn lime magnetic" href="#enquire"><?= e($s['cta']) ?>
                    <?= icon('arrow-right', 'ic ic-sm') ?></a>
                <a class="ug-btn ghost" href="#services"><?= $ugIc('play', 'ic ic-sm') ?> What we make</a>
            </div>
            <a class="ug-rate" href="<?= e(config('google_reviews_url')) ?>" target="_blank" rel="noopener">
                <span class="stars"><?= str_repeat(icon('star', 'ic ic-xs'), 5) ?></span>
                <span><b><?= e(config('rating')) ?>/5</b> · <?= (int) config('reviews_count') ?>+ Google reviews</span>
            </a>
        </div>

        <div class="ug-studio" data-stage aria-hidden="true">
            <div class="ug-ring" data-par="-5"><span class="ug-ring-stand"></span><span
                    class="ug-ring-house"></span><span class="ug-ring-glow"></span><span class="ug-ring-led"></span>
            </div>
            <div class="ug-ph ug-hero-ph" data-par="5">
                <div class="ug-ph-scr" data-reels>
                    <?php foreach ($ugReels as $i => [$pic, $vid, $tag, $capt]):
                        $w = explode(' ', $capt);
                        $last = array_pop($w); ?>
                        <div class="ug-reel<?= $i === 0 ? ' is-on' : '' ?>" data-reel>
                            <?= $ugMedia($pic, $vid, '', $i === 0) ?>
                            <span class="ug-reel-tag"><i></i><?= e($tag) ?></span>
                            <p class="ug-reel-cap"><?= e(implode(' ', $w)) ?> <em><?= e($last) ?></em></p>
                        </div>
                    <?php endforeach; ?>
                    <div class="ug-ph-top"><b>9:41</b><span class="island"></span><span
                            class="sys"><i></i><i></i><i></i><em></em></span></div>
                    <ul class="ug-rail">
                        <li><?= $ugIc('heart') ?></li>
                        <li><?= $ugIc('msg') ?></li>
                        <li><?= $ugIc('send') ?></li>
                        <li><?= $ugIc('bookmark') ?></li>
                    </ul>
                    <span class="ug-hearts"><?= str_repeat('<i>' . $ugIc('heart', 'ic') . '</i>', 3) ?></span>
                    <p class="ug-reel-user"><img src="<?= e(asset($ugAv[0])) ?>" alt="" width="26"
                            height="26"><b>@yourcustomer</b><span>Follow</span></p>
                    <span class="ug-reel-bar"><i data-reel-bar></i></span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- =====================================================================
     01 · THE PROBLEM — a phone feed. Scroll swipes through five posts,
     one for each problem, and ends on real UGC.
     ===================================================================== -->
<section class="ug-prob" id="problem" data-tone="ink" data-prob>
    <div class="ug-prob-pin" data-prob-pin>
        <div class="container ug-prob-grid">
            <div class="ug-prob-copy">
                <?= $ugKick('01', 'the problem', 'lime') ?>
                <h2 class="ug-h2">Why polished brand videos often <em>don’t convert.</em></h2>
                <ol class="ug-prob-list" data-prob-list>
                    <?php foreach ($s['problems'] as $i => $p): ?>
                        <li class="<?= $i === 0 ? 'on' : '' ?>" data-pi><span class="n">0<?= $i + 1 ?></span>
                            <p><?= e($p) ?></p><i class="bar"><b></b></i>
                        </li>
                    <?php endforeach; ?>
                </ol>
                <p class="ug-prob-note" data-prob-note>
                    <?= $ugIc('heart', 'ic') ?><span><?= e($s['problem_note']) ?></span></p>
            </div>

            <div class="ug-feed-wrap" aria-hidden="true">
                <div class="ug-ph ug-feed is-light" data-feed>
                    <div class="ug-ph-scr">
                        <div class="ug-feed-tabs"><span>Following</span><b>For you</b></div>
                        <div class="ug-feed-track" data-feed-track>

                            <!-- 1 · the studio ad gets skipped -->
                            <div class="ug-post p-ad" data-post data-light>
                                <div class="ad-studio"><span class="ad-bottle"><i></i><b>N°1</b></span><span
                                        class="ad-shadow"></span></div>
                                <p class="ad-head">The new<br><em>formula.</em></p>
                                <div class="ad-foot"><span
                                        class="ad-brand"><b>B</b><span>Brand<small>Sponsored</small></span></span><span
                                        class="ad-shop">Shop now</span></div>
                                <span class="ad-skip">Skip ad ›</span>
                                <span class="ug-stamp">Skipped · 0.8s</span>
                            </div>

                            <!-- 2 · people trust people -->
                            <div class="ug-post p-trust" data-post data-light>
                                <div class="tr brand"><span class="tr-sp">Sponsored · Ad</span><small>The brand
                                        says</small>
                                    <p>“The best serum you’ll ever try. Trust us.”</p><span
                                        class="tr-m"><em>Trust</em><i style="--v:.18"></i></span>
                                </div>
                                <div class="tr people"><img src="<?= e(asset('img/work/w13.webp')) ?>" alt=""
                                        loading="lazy"><small>A customer says</small>
                                    <p>“honestly? the only one that worked for me”</p><span
                                        class="tr-m"><em>Trust</em><i style="--v:.92"></i></span>
                                </div>
                            </div>

                            <!-- 3 · weeks of chasing creators -->
                            <div class="ug-post p-dm" data-post data-light>
                                <p class="dm-head"><b>Creator outreach</b><span><?= $ugIc('hourglass', 'ic ic-xs') ?>
                                        Week 3</span></p>
                                <ul class="dm-list">
                                    <li><img src="<?= e(asset($ugAv[1])) ?>" alt=""><span><b>creator_01</b><small>Hi!
                                                Open to a paid collab?</small></span><em>Seen · 6d</em></li>
                                    <li><img src="<?= e(asset($ugAv[2])) ?>"
                                            alt=""><span><b>creator_02</b><small>Sharing the brief again
                                                🙏</small></span><em>No reply</em></li>
                                    <li><img src="<?= e(asset($ugAv[3])) ?>" alt=""><span><b>creator_03</b><small>What
                                                are your rates?</small></span><em>Sent · 9d</em></li>
                                    <li><img src="<?= e(asset($ugAv[0])) ?>" alt=""><span><b>creator_04</b><small>Can
                                                you reshoot this part?</small></span><em>Seen</em></li>
                                </ul>
                                <p class="dm-cal"><span>W1</span><span>W2</span><span>W3</span><span
                                        class="now">W4</span></p>
                                <dl class="dm-stats">
                                    <div>
                                        <dt>Messaged</dt>
                                        <dd>14</dd>
                                    </div>
                                    <div>
                                        <dt>Replied</dt>
                                        <dd>3</dd>
                                    </div>
                                    <div class="z">
                                        <dt>Videos in</dt>
                                        <dd>0</dd>
                                    </div>
                                </dl>
                            </div>

                            <!-- 4 · raw footage, off-brand -->
                            <div class="ug-post p-raw" data-post>
                                <img class="raw-img" src="<?= e(asset('img/work/w14.webp')) ?>" alt="" loading="lazy">
                                <span class="raw-file"><i></i>RAW_0142.MOV</span>
                                <ul class="raw-tags">
                                    <li><?= $ugIc('alert', 'ic ic-xs') ?> No captions</li>
                                    <li><?= $ugIc('alert', 'ic ic-xs') ?> Off-brand colours</li>
                                    <li><?= $ugIc('alert', 'ic ic-xs') ?> 3 min 12 s long</li>
                                </ul>
                            </div>

                            <!-- 5 · no new creatives to test -->
                            <div class="ug-post p-test" data-post data-light>
                                <p class="ts-head">Ad creatives</p>
                                <div class="ts-card"><img src="<?= e(asset('img/work/w09.webp')) ?>" alt=""
                                        loading="lazy"><span><b>Creative #1</b><small>Running 6
                                            weeks</small></span><em>Tired</em></div>
                                <div class="ts-chart"><svg viewBox="0 0 200 70" preserveAspectRatio="none">
                                        <path class="a" d="M0 14C40 12 62 20 92 30S150 54 200 62" />
                                        <path class="f" d="M0 14C40 12 62 20 92 30S150 54 200 62V70H0Z" />
                                    </svg><span><?= $ugIc('down', 'ic ic-xs') ?> Results dropping</span></div>
                                <div class="ts-slots"><span>New hook?</span><span>New cut?</span><span>New
                                        creator?</span></div>
                                <p class="ts-wait"><?= $ugIc('hourglass', 'ic ic-xs') ?> Waiting for new creatives…</p>
                            </div>

                            <!-- 6 · what works: real UGC -->
                            <div class="ug-post p-real" data-post>
                                <?= $ugMedia('img/work/w06.webp', '') ?>
                                <ul class="ug-rail">
                                    <li><?= $ugIc('heart') ?></li>
                                    <li><?= $ugIc('msg') ?></li>
                                    <li><?= $ugIc('send') ?></li>
                                </ul>
                                <p class="real-cap"><span>okay this one</span> <span class="hl">actually works</span>
                                </p>
                                <span class="real-badge"><?= icon('check', 'ic ic-xs') ?> Watched to the end</span>
                            </div>

                        </div>
                    </div>
                </div>
                <span class="ug-feed-n"><b data-feed-n>01</b> / 0<?= count($s['problems']) ?></span>
            </div>
        </div>
    </div>
</section>

<!-- =====================================================================
     02 · SERVICES — cards stack one on top of another as you scroll
     ===================================================================== -->
<section class="ug-svc" id="services" data-tone="paper">
    <div class="container">
        <div class="ug-svc-head">
            <div>
                <?= $ugKick('02', 'what we make') ?>
                <h2 class="ug-h2">Our UGC video creation <em>services.</em></h2>
            </div>
            <p>From the first hook to the final cut — creator-style videos for your ads, social media and product pages.
            </p>
        </div>

        <div class="ug-stack" data-stack>
            <?php foreach ($s['offers'] as $i => [$t, $d]):
                [$look, $tags, $pic, $vid] = $ugSvcExtra[$i] ?? ['reel', [], 'img/work/w01.webp', ''];
                ?>
                <article class="ug-card k<?= $i ?>" data-card style="--i:<?= $i ?>">
                    <div class="ug-card-txt">
                        <span class="ug-card-n"><?= sprintf('%02d', $i + 1) ?> <small>/
                                <?= sprintf('%02d', count($s['offers'])) ?></small></span>
                        <h3><?= e($t) ?></h3>
                        <p><?= e($d) ?></p>
                        <ul class="ug-tags"><?php foreach ($tags as $tg): ?>
                                <li><?= e($tg) ?></li><?php endforeach; ?>
                        </ul>
                    </div>

                    <div class="ug-card-vis v-<?= e($look) ?>" aria-hidden="true">
                        <?php if ($look === 'brief'): ?>
                            <div class="ug-doc">
                                <p class="doc-top"><?= $ugIc('pen', 'ic ic-xs') ?> creator_brief_v2.doc</p>
                                <ol>
                                    <li><b>Hook · 0–3s</b><span>“I didn’t think this would work…”</span></li>
                                    <li><b>Show · 3–12s</b><span>The product in real, everyday use</span></li>
                                    <li><b>Why · 12–18s</b><span>The one thing that makes it different</span></li>
                                    <li><b>CTA · 18–20s</b><span>“Tap the link to get yours”</span></li>
                                </ol>
                                <div class="doc-tl"><i></i><i></i><i></i><i></i><i></i><b></b></div>
                            </div>
                            <div class="ug-mini">
                                <div class="ug-mini-scr"><?= $ugMedia($pic, $vid) ?>
                                    <p class="ug-mini-cap">I didn’t think this <b>would work…</b></p>
                                </div>
                            </div>
                        <?php elseif ($look === 'ab'): ?>
                            <div class="ug-ab" data-ab>
                                <?php foreach ($ugHooks as $h => [$hk, $ht, $hp]): ?>
                                    <div class="ug-mini ab<?= $h ?>">
                                        <div class="ug-mini-scr"><?= $ugMedia($hp) ?><span class="ab-l">Hook <?= e($hk) ?></span>
                                            <p class="ug-mini-cap"><?= e($ht) ?></p><span
                                                class="ab-win"><?= icon('check', 'ic ic-xs') ?> Winner</span>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="ug-mini">
                                <div class="ug-mini-scr">
                                    <?= $ugMedia($pic, $vid) ?>
                                    <?php if ($look === 'ad'): ?>
                                        <p class="ug-mini-cap">Stop scrolling if you <b>hate frizzy hair</b></p>
                                        <span class="mini-sp"><b>B</b> Brand · Sponsored</span>
                                        <span class="mini-shop">Shop now <?= icon('arrow-right', 'ic ic-xs') ?></span>
                                    <?php elseif ($look === 'unbox'): ?>
                                        <span class="mini-tag"><?= $ugIc('box', 'ic ic-xs') ?> Unboxing</span>
                                        <p class="ug-mini-cap">first look <b>👀</b></p>
                                    <?php elseif ($look === 'quote'): ?>
                                        <span class="mini-tag"><?= $ugIc('mic', 'ic ic-xs') ?> Customer story</span>
                                    <?php else: ?>
                                        <ul class="ug-rail">
                                            <li><?= $ugIc('heart') ?></li>
                                            <li><?= $ugIc('msg') ?></li>
                                            <li><?= $ugIc('send') ?></li>
                                        </ul>
                                        <p class="ug-mini-cap">my morning routine, <b>but real</b></p>
                                        <p class="mini-aud"><?= $ugIc('music', 'ic ic-xs') ?> Original audio</p>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php if ($look === 'unbox'): ?>
                                <span class="ug-float f1"><?= str_repeat(icon('star', 'ic ic-xs'), 5) ?> Honest review</span>
                                <span class="ug-float f2"><?= $ugIc('box', 'ic ic-sm') ?></span>
                            <?php elseif ($look === 'quote'): ?>
                                <blockquote class="ug-quote"><?= icon('quote', 'ic') ?>
                                    <p>I was so sure it wouldn’t work. Now it’s the first thing I reach for.</p><small>— in a
                                        customer’s voice</small>
                                </blockquote>
                            <?php elseif ($look === 'ad'): ?>
                                <span class="ug-float f1"><?= icon('target', 'ic ic-xs') ?> Built for Meta ads</span>
                            <?php elseif ($look === 'reel'): ?>
                                <span class="ug-float f1">9:16 · Reels &amp; Shorts</span>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- =====================================================================
     03 · HOW IT'S MADE — one video card travels across the board and
     picks something up at every step
     ===================================================================== -->
<section class="ug-how" id="how" data-tone="lilac" data-how>
    <div class="ug-how-pin" data-how-pin>
        <div class="container">
            <div class="ug-how-head">
                <div>
                    <?= $ugKick('03', 'how it’s made') ?>
                    <h2 class="ug-h2">From brief to <em>ready-to-run.</em></h2>
                </div>
                <p>We plan, brief, produce and edit — one team, one process, so every video comes out consistent.</p>
            </div>

            <div class="ug-board" data-board>
                <span class="ug-board-line"><i data-board-fill></i></span>
                <ol class="ug-cols">
                    <?php foreach ($ugSteps as $i => [$sn, $sd]): ?>
                        <li class="ug-col<?= $i === 0 ? ' on' : '' ?>" data-col>
                            <span class="n">0<?= $i + 1 ?></span>
                            <b><?= e($sn) ?></b>
                            <small><?= e($sd) ?></small>
                            <span class="slot"></span>
                        </li>
                    <?php endforeach; ?>
                </ol>

                <div class="ug-vcard" data-vcard aria-hidden="true">
                    <span class="vc-ghost g1">Hook B · 4:5</span>
                    <span class="vc-ghost g2">Hook C · 1:1</span>
                    <div class="vc-in">
                        <p class="vc-head"><b>Video #01</b><span data-vc-step><?= e($ugSteps[0][0]) ?></span></p>
                        <div class="vc-body">
                            <div class="vc-s on" data-vs>
                                <ul class="vc-plan">
                                    <li><b>Goal</b>More sales from ads</li>
                                    <li><b>Who</b>First-time buyers, 25–34</li>
                                    <li><b>Where</b>Reels + Meta ads</li>
                                    <li><b>Angle</b>An honest review</li>
                                </ul>
                            </div>
                            <div class="vc-s" data-vs>
                                <ol class="vc-script">
                                    <li><b>0–3s</b>“I didn’t think this would work…”</li>
                                    <li><b>3–12s</b>Show it in real use</li>
                                    <li><b>12–18s</b>Why it’s different</li>
                                    <li><b>CTA</b>“Link below”</li>
                                </ol>
                            </div>
                            <div class="vc-s vc-shot" data-vs>
                                <img src="<?= e(asset($ugStepPic)) ?>" alt="" loading="lazy">
                                <span class="vc-rec"><i></i>REC</span><span class="vc-take">Take 3
                                    <?= icon('check', 'ic ic-xs') ?></span>
                            </div>
                            <div class="vc-s vc-shot cut" data-vs>
                                <img src="<?= e(asset($ugStepPic)) ?>" alt="" loading="lazy">
                                <p class="vc-cap">I didn’t think this <b>would work…</b></p>
                                <span
                                    class="vc-wave"><?php for ($k = 0; $k < 18; $k++): ?><i></i><?php endfor; ?></span>
                            </div>
                            <div class="vc-s vc-shot cut" data-vs>
                                <img src="<?= e(asset($ugStepPic)) ?>" alt="" loading="lazy">
                                <p class="vc-cap">I didn’t think this <b>would work…</b></p>
                                <span class="vc-ready"><?= icon('check', 'ic ic-xs') ?> Ready to run</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <p class="ug-how-desc" data-how-desc><?= e($ugSteps[0][1]) ?></p>
        </div>
    </div>
</section>

<!-- =====================================================================
     04 · WHY CHOOSE US — each reason arrives like a notification
     ===================================================================== -->
<section class="ug-why" data-tone="violet">
    <div class="container ug-why-grid">
        <div class="ug-why-copy">
            <?= $ugKick('04', 'why hashtag media', 'cream') ?>
            <h2 class="ug-h2">Why brands choose Hashtag Media as their <em>UGC agency.</em></h2>
            <div class="ug-score">
                <b><?= e(config('rating')) ?></b><span><?= str_repeat(icon('star', 'ic ic-xs'), 5) ?><small>Rated by
                        <?= (int) config('reviews_count') ?>+ clients on Google · Panchkula since
                        <?= (int) config('since') ?></small></span></div>
            <p class="ug-why-line">One team for UGC, editing, ads and social media — so every video fits the campaign it
                runs in.</p>
        </div>
        <div class="ug-notifs" data-notifs>
            <?php foreach ($s['why'] as $i => $w):
                [$wt, $wi] = $ugWhy[$i] ?? ['Hashtag Media', 'sparkles']; ?>
                <div class="ug-nt" data-nt style="--i:<?= $i ?>">
                    <span class="ug-nt-app"><img src="<?= e(img('logo-mark.png')) ?>" alt="" width="40" height="40"></span>
                    <div class="ug-nt-body">
                        <p class="ug-nt-top"><span>Hashtag Media</span><small><?= e($ugWhyTime[$i] ?? 'now') ?></small></p>
                        <b><?= e($wt) ?></b>
                        <p><?= e($w) ?></p>
                    </div>
                    <span class="ug-nt-ic"><?= $ugIc($wi, 'ic ic-sm') ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<div class="ug-faq" data-tone="paper"><?= faq_block($s['faqs']) ?></div>

<!-- =====================================================================
     05 · LET'S CREATE — a short call to action. The button opens the
     contact page with this service already picked in its form.
     WhatsApp / phone show up once they are filled in config.php.
     ===================================================================== -->
<section class="ug-cta" id="enquire" data-tone="night">
    <div class="container ug-cta-box">
        <span class="ug-cta-bg" aria-hidden="true">UGC</span>
        <?= $ugKick('05', 'let’s create', 'lime') ?>
        <h2 class="ug-h2">Make it look real. <em>Make it sell.</em></h2>
        <p class="ug-cta-lead">Tell us your product and where the videos will run. We’ll plan the hooks, brief the
            creators, edit every cut and send you a custom quote.</p>
        <ul class="ug-cta-pts">
            <li><?= icon('check-circle', 'ic ic-sm') ?> Ads, reels &amp; product pages</li>
            <li><?= icon('check-circle', 'ic ic-sm') ?> Usage rights agreed upfront</li>
            <li><?= icon('check-circle', 'ic ic-sm') ?> Pan India &amp; international</li>
        </ul>
        <div class="ug-cta-btns">
            <a class="ug-btn lime magnetic" href="<?= e($ugQuote) ?>"><?= e($s['cta']) ?>
                <?= icon('arrow-right', 'ic ic-sm') ?></a>
            <?php if ($ugWa): ?>
                <a class="ug-btn ghost" href="<?= e($ugWa) ?>" target="_blank"
                    rel="noopener"><?= icon('whatsapp', 'ic ic-sm') ?> Chat on WhatsApp</a>
            <?php else: ?>
                <a class="ug-btn ghost" href="#services"><?= $ugIc('play', 'ic ic-sm') ?> See what we make</a>
            <?php endif; ?>
        </div>
        <?php if (config('phone')): ?>
            <p class="ug-cta-note">Rather talk? Call <a href="<?= e(tel_link()) ?>"><?= e(config('phone')) ?></a> · we reply
                within one working day</p>
        <?php else: ?>
            <p class="ug-cta-note">We reply within one working day</p>
        <?php endif; ?>
    </div>
</section>

<?php if ($related): ?>
    <section class="ug-rel" data-tone="night">
        <div class="container">
            <?= $ugKick('06', 'related', 'lime') ?>
            <h2 class="ug-h2">More from our <em><?= e(strtolower($team['name'])) ?> team.</em></h2>
            <div class="svc-grid"><?php foreach ($related as $k => $r)
                echo svc_card($k, $r); ?></div>
        </div>
    </section>
<?php endif; ?>

<?php require APP_ROOT . '/includes/footer.php'; ?>