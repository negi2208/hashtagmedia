<?php
/* =====================================================================
   SOCIAL MEDIA MARKETING — custom service page (loaded from service.php)
   Same colours / fonts as the other service pages (Anton + Instrument
   Serif · cream · purple-black · violet · pink · lime · sun).
   Text comes from includes/services-data.php ('social-media-marketing').
   Styles: assets/css/social.css   ·   Animation: assets/js/social.js

   PICTURES — the photos below are SAMPLE slots (paths are inside assets/).
   Swap in your own client posts whenever you like.
   ===================================================================== */

/* Small icons used only on this page (Lucide-style, ISC licence) */
$smIcons = [
  'send' => '<path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/>',
  'pen' => '<path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/>',
  'clap' => '<path d="M20.2 6 3 11l-.9-2.4c-.3-1.1.3-2.2 1.3-2.5l13.5-4c1.1-.3 2.2.3 2.5 1.3Z"/><path d="m6.2 5.3 3.1 3.9M12.4 3.4l3.1 4"/><path d="M3 11h18v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2Z"/>',
  'chart' => '<path d="M3 3v16a2 2 0 0 0 2 2h16"/><path d="M18 17V9M13 17V5M8 17v-3"/>',
  'shield' => '<path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/>',
  'msg' => '<path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/>',
  'bookmark' => '<path d="m19 21-7-4-7 4V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16z"/>',
  'grid' => '<rect width="18" height="18" x="3" y="3" rx="2"/><path d="M3 9h18M3 15h18M9 3v18M15 3v18"/>',
  'reel' => '<rect width="18" height="18" x="3" y="3" rx="2"/><path d="m10 8 5 4-5 4z"/>',
  'bell' => '<path d="M10.27 21a2 2 0 0 0 3.46 0"/><path d="M3.26 15.33A1 1 0 0 0 4 17h16a1 1 0 0 0 .74-1.67C19.41 13.96 18 12.5 18 8A6 6 0 0 0 6 8c0 4.5-1.41 5.96-2.74 7.33"/>',
  'down' => '<path d="M22 17 13.5 8.5 8.5 13.5 2 7"/><path d="M16 17h6v-6"/>',
  'more' => '<circle cx="12" cy="12" r="1"/><circle cx="19" cy="12" r="1"/><circle cx="5" cy="12" r="1"/>',
  'verified' => '<path d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76Z"/><path d="m9 12 2 2 4-4"/>',
  'userplus' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M19 8v6M22 11h-6"/>',
];
$smIc = function (string $n, string $c = 'ic') use ($smIcons): string {
  if (!isset($smIcons[$n]))
    return icon($n, $c);   // fall back to the site-wide icon set
  return '<svg class="' . e($c) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $smIcons[$n] . '</svg>';
};
/* section kicker: #01  the problem */
$smKick = fn(string $n, string $label, string $cls = ''): string =>
  '<p class="sm-kick ' . e($cls) . '"><b>#' . e($n) . '</b><span>' . e($label) . '</span></p>';
/* heading with its last words in italic serif: "Why most pages <em>go quiet.</em>" */
$smHead = function (string $t, int $last = 2): string {
  $w = preg_split('/\s+/', trim($t));
  $tail = array_splice($w, -min($last, count($w) - 1));
  return e(implode(' ', $w)) . ' <em>' . e(implode(' ', $tail)) . '</em>';
};
/* the three paper-plane-ish brand icons */
$smPlats = [['instagram', 'Instagram'], ['facebook', 'Facebook'], ['linkedin', 'LinkedIn']];

/* ---------------------------------------------------------------------
   HERO — "your.brand" profile on the phone. Scrolling zooms into the
   screen and opens the brief.  Posts on the grid: pictures inside assets/
   --------------------------------------------------------------------- */
$smGrid = ['img/work/w04.webp', 'img/work/w02.webp', 'img/work/w12.webp', 'img/work/w08.webp', 'img/work/w03.webp', 'img/work/w06.webp', 'img/work/w14.webp', 'img/work/w09.webp', 'img/work/w13.webp'];
$smHigh = [['img/work/w12.webp', 'Offers'], ['img/work/w01.webp', 'Reels'], ['img/work/w10.webp', 'Reviews'], ['img/work/w14.webp', 'Team']];
/* intro text with the key words lit */
$smIntro = e($s['intro']);
foreach (['planning, posting, and community management', 'Instagram, Facebook, and LinkedIn', 'Instagram,Facebook, and LinkedIn'] as $k => $ph) {
  $smIntro = str_replace(e($ph), '<mark class="m' . ($k ? 2 : 1) . '">' . e($ph) . '</mark>', $smIntro);
}

/* ---------------------------------------------------------------------
   01 · PROBLEM — a little status chip on each point [icon, chip]
   --------------------------------------------------------------------- */
$smProbMeta = [
  ['clock', 'Posts this month · 1'],
  ['calendar', 'Last post · 9 weeks ago'],
  ['down', 'Reach · going down'],
  ['edit', 'Drafts · never posted'],
  ['inbox', 'Unread · 23 messages'],
];

/* ---------------------------------------------------------------------
   02 · SERVICES — five big colour cards that stack on top of each other
   (title, text, hashtags, photo with a small animated card).
   [icon, colour, photo, tags]  — names + text come from services-data.php
   --------------------------------------------------------------------- */
$smSvc = [
  ['calendar', 'lime', 'img/about/a3.webp', ['Monthly calendar', 'Festive days', 'Content themes']],
  ['palette', 'pink', 'img/photos/design.webp', ['Posts', 'Carousels', 'Reels', 'Stories']],
  ['send', 'sun', 'img/photos/seo.webp', ['Best-time posting', 'Instagram', 'Facebook', 'LinkedIn']],
  ['msg', 'coral', 'img/photos/social.webp', ['Comments', 'DMs', 'Replies in your tone']],
  ['chart', 'lilac', 'img/photos/ads.webp', ['Reach', 'Engagement', 'Follower growth']],
];
/* the small card that sits on each photo */
$smSvcChip = function (int $i) use ($smIc): string {
  switch ($i) {
    case 0:
      $days = [['M', 'l'], ['T', ''], ['W', 'p'], ['T', ''], ['F', 'v'], ['S', 'l'], ['S', '']];
      $w = '';
      foreach ($days as $k => [$d, $c])
        $w .= '<i class="' . $c . '" style="--k:' . $k . '">' . $d . '</i>';
      return '<span class="sm-pc c-cal"><b>' . icon('calendar', 'ic ic-xs') . e(date('F')) . ' plan</b>'
        . '<span class="sm-pc-week">' . $w . '</span><small>24 posts planned</small></span>';
    case 1:
      return '<span class="sm-pc c-fmt"><b>' . icon('sparkles', 'ic ic-xs') . 'Made for your brand</b>'
        . '<span class="sm-pc-pills"><i style="--k:0">Reel</i><i style="--k:1">Carousel</i><i style="--k:2">Story</i></span></span>';
    case 2:
      return '<span class="sm-pc c-sch"><i class="sm-pc-ic">' . $smIc('send', 'ic ic-sm') . '</i>'
        . '<span><b>Scheduled</b><small>Tue · 7:30 PM</small></span><em>' . icon('check', 'ic ic-xs') . '</em></span>';
    case 3:
      return '<span class="sm-pc c-com"><span class="q">Do you deliver to Mohali?</span>'
        . '<span class="a">' . icon('check', 'ic ic-xs') . 'Replied in 10 min</span></span>';
    default:
      $bars = '';
      foreach ([.34, .48, .42, .62, .7, .92] as $k => $h)
        $bars .= '<i style="--h:' . $h . ';--k:' . $k . '"></i>';
      return '<span class="sm-pc c-rep"><b>' . icon('trending-up', 'ic ic-xs') . 'Reach · this month</b>'
        . '<span class="sm-pc-bars">' . $bars . '</span><small>Monthly report ready</small></span>';
  }
};

/* ---------------------------------------------------------------------
   03 · MADE TO BE SHARED — the post the paper plane flies past
   --------------------------------------------------------------------- */
$smSharePic = 'img/work/w06.webp';

/* ---------------------------------------------------------------------
   04 · WHAT THE TEAM DOES — Content creation · Account management · ORM
   [title, icon, colour, one line, [what's included], photo]
   --------------------------------------------------------------------- */
$smDo = [
  [
    'Content creation',
    'clap',
    'lime',
    'We plan the ideas, write the scripts for every shoot and turn them into posts your audience actually stops for.',
    ['Scripts and hooks for reels and shoots', 'Shoot planning — shot list, props and locations', 'Graphics, carousels and short-form video', 'Captions and hashtags in your brand voice'],
    'img/photos/video.webp'
  ],
  [
    'Account management',
    'calendar',
    'pink',
    'We run your accounts day to day — the calendar, the posting, the profile and the inbox — so your page never goes quiet.',
    ['A monthly content calendar, approved by you', 'Posting and scheduling across every platform', 'Profile, bio and highlights kept up to date', 'Replies to comments and DMs', 'A monthly report in plain language'],
    'img/photos/digital.webp'
  ],
  [
    'ORM — online reputation',
    'shield',
    'sun',
    'We keep an eye on what people say about your business online and respond the right way — quickly, politely and on-brand.',
    ['Monitoring comments, reviews and mentions', 'Calm, on-brand replies to negative feedback', 'Encouraging happy customers to leave reviews', 'Flagging anything serious to you straight away'],
    'img/photos/contact.webp'
  ],
];
/* the little screen that sits on each photo */
$smJobScreen = function (int $i) use ($smIc, $smHigh): string {
  if ($i === 0) {
    $h = '';
    foreach ([['Hook', '“Three things nobody tells you…”'], ['Shot 1', 'Close-up on the counter'], ['Caption', 'Save this for later ↓']] as $k => [$a, $b])
      $h .= '<span class="ln" style="--k:' . $k . '"><i>' . e($a) . '</i><span>' . e($b) . '</span>' . icon('check', 'ic ic-xs') . '</span>';
    return '<span class="sm-jc j-script" aria-hidden="true"><b>' . $smIc('pen', 'ic ic-xs') . 'Reel 04 — script<em>Shoot · Thu</em></b>' . $h . '</span>';
  }
  if ($i === 1) {
    $hl = '';
    foreach (array_slice($smHigh, 0, 3) as $k => [$p, $l])
      $hl .= '<span style="--k:' . $k . '"><img src="' . e(asset($p)) . '" alt="" loading="lazy"><small>' . e($l) . '</small></span>';
    return '<span class="sm-jc j-prof" aria-hidden="true"><span class="top"><span class="av"><img src="' . e(img('logo-mark.png')) . '" alt=""></span>'
      . '<span><b>your.brand ' . $smIc('verified', 'ic ic-xs') . '</b><small>4 posts this week</small></span></span>'
      . '<span class="hl">' . $hl . '</span><span class="ok">' . icon('check', 'ic ic-xs') . 'Bio &amp; highlights updated</span></span>';
  }
  return '<span class="sm-jc j-rev" aria-hidden="true"><span class="rv"><span class="av">R</span><span><b>Riya K. <span class="st">'
    . str_repeat(icon('star', 'ic ic-xs on'), 2) . str_repeat(icon('star', 'ic ic-xs'), 3) . '</span></b><small>Waited two days for a reply.</small></span></span>'
    . '<span class="re"><b>Owner reply</b>Sorry about the wait, Riya — we’ve messaged you.</span>'
    . '<span class="md"><i><i></i></i><em>' . icon('check', 'ic ic-xs') . 'Resolved</em></span></span>';
};

/* ---------------------------------------------------------------------
   05 · WHY US — [short title, icon]  (the long text comes from services-data.php)
   --------------------------------------------------------------------- */
$smWhy = [
  ['Since ' . (int) config('since'), 'award'],
  ['A real content team', 'users'],
  ['Always on schedule', 'calendar'],
  ['On-brand, every post', 'sparkles'],
];

/* contact page with this service already picked in its form */
$smQuote = page_url('contact') . '?service=' . rawurlencode($s['name']) . '#proposal';
$smWa = whatsapp_link('Hi Hashtag Media, I want to know about ' . $s['name'] . '.');

require APP_ROOT . '/includes/header.php';
?>

<!-- =====================================================================
     HERO — headline + a phone showing "your.brand" profile. Scrolling
     zooms the camera into the phone screen and opens the brief inside it.
     ===================================================================== -->
<section class="sm-hero" data-tone="paper" data-hero>
  <div class="sm-scene" data-scene>
    <div class="sm-stage">
      <div class="container sm-hero-grid">
        <div class="sm-hero-copy" data-hcopy>
          <?= breadcrumbs($crumbs) ?>
          <div class="sm-chips">
            <span class="sm-chip violet"><?= $smIc('send', 'ic ic-xs') ?> Social media marketing</span>
            <span class="sm-chip ghost"><?= e($s['tag']) ?></span>
          </div>
          <h1 class="sm-h1">
            <span class="sm-h1-k">Social Media Marketing Agency in Panchkula</span>
            <span class="sm-h1-l"><span>That builds a</span></span>
            <span class="sm-h1-l"><span>presence worth</span></span>
            <span class="sm-h1-l sm-h1-f"><span><em>following.</em><svg class="sm-scrib" viewBox="0 0 320 22"
                  preserveAspectRatio="none" aria-hidden="true">
                  <path d="M4 15C70 6 170 4 316 11" pathLength="1" />
                </svg></span></span>
          </h1>
          <ul class="sm-plats" aria-label="Platforms we manage">
            <?php foreach ($smPlats as [$pi, $pn]): ?>
              <li><?= icon($pi, 'ic ic-sm') ?><?= e($pn) ?></li><?php endforeach; ?>
          </ul>
          <div class="sm-ctas">
            <a class="sm-btn violet magnetic" href="<?= e($smQuote) ?>"><?= e($s['cta']) ?>
              <?= icon('arrow-right', 'ic ic-sm') ?></a>
            <a class="sm-btn line" href="#brief">Open the brief <?= icon('chevron-down', 'ic ic-sm') ?></a>
          </div>
        </div>

        <div class="sm-hero-ph" data-zoom>
          <div class="sm-ph" data-ph>
            <div class="sm-ph-scr">
              <div class="sm-ph-bar"><span>9:41</span><i class="island"></i><span
                  class="sys"><i></i><i></i><i></i><em></em></span></div>
              <div class="sm-pf-top"><b>your.brand
                  <?= $smIc('verified', 'ic') ?></b><span><?= $smIc('bell', 'ic') ?><?= $smIc('more', 'ic') ?></span>
              </div>
              <div class="sm-pf-head">
                <span class="sm-pf-av"><img src="<?= e(img('logo-mark.png')) ?>" alt="" width="64" height="64"></span>
                <ul class="sm-pf-stats">
                  <li><b data-posts>9</b>posts</li>
                  <li><b data-fol>2,480</b>followers</li>
                  <li><b>180</b>following</li>
                </ul>
              </div>
              <p class="sm-pf-bio"><b>Your Business</b>Panchkula · Chandigarh · Mohali<br>New post every week ✦</p>
              <div class="sm-pf-btns"><span class="on">Following</span><span>Message</span></div>
              <ul class="sm-pf-high">
                <?php foreach ($smHigh as [$hp, $hl]): ?>
                  <li><i><img src="<?= e(asset($hp)) ?>" alt="" loading="lazy"></i><?= e($hl) ?></li><?php endforeach; ?>
              </ul>
              <div class="sm-pf-tabs"><span
                  class="on"><?= $smIc('grid', 'ic') ?></span><span><?= $smIc('reel', 'ic') ?></span><span><?= $smIc('bookmark', 'ic') ?></span>
              </div>
              <ul class="sm-pf-grid" data-grid>
                <?php foreach ($smGrid as $gi => $gp): ?>
                  <li data-post><img src="<?= e(asset($gp)) ?>" alt="" loading="<?= $gi < 3 ? 'eager' : 'lazy' ?>"></li>
                <?php endforeach; ?>
              </ul>
              <p class="sm-pf-toast" data-toast><?= icon('check', 'ic ic-xs') ?> <span>New post published</span></p>
              <span class="sm-scr-dim" data-dim aria-hidden="true"></span>
            </div>
          </div>
          <span class="sm-bub b1" aria-hidden="true"><?= icon('heart', 'ic ic-xs') ?> Liked by 128 others</span>
          <span class="sm-bub b2" aria-hidden="true"><?= $smIc('userplus', 'ic ic-xs') ?> New follower</span>
          <span class="sm-bub b3" aria-hidden="true"><?= $smIc('msg', 'ic ic-xs') ?> Replied in 10 min</span>
        </div>
      </div>
      <p class="sm-cue" aria-hidden="true"><i></i>Scroll to step inside</p>
    </div>

    <!-- inside the phone: the brief, like a story -->
    <div class="sm-brief" id="brief" data-brief>
      <div class="sm-story-bars" aria-hidden="true"><i class="on"></i><i></i><i></i></div>
      <div class="container sm-brief-in">
        <div class="sm-brief-head" data-bi>
          <span class="sm-brief-av"><img src="<?= e(img('logo-mark.png')) ?>" alt="" width="44" height="44"></span>
          <p><b>hashtag.media</b><small>The brief · now</small></p>
        </div>
        <p class="sm-brief-kick" data-bi>What we do, in one line</p>
        <p class="sm-brief-txt" data-bi><?= $smIntro ?></p>
        <ul class="sm-brief-tags" data-bi>
          <?php foreach (['Panchkula', 'Chandigarh', 'Mohali', 'The Tricity'] as $ct): ?>
            <li><?= icon('pin', 'ic ic-xs') ?><?= e($ct) ?></li><?php endforeach; ?>
        </ul>
        <div class="sm-brief-ctas" data-bi>
          <a class="sm-btn lime magnetic" href="<?= e($smQuote) ?>"><?= e($s['cta']) ?>
            <?= icon('arrow-right', 'ic ic-sm') ?></a>
          <a class="sm-btn ghost" href="#services">See our services</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- =====================================================================
     01 · THE PROBLEM — the engagement line goes flat; each reason has a
     small status chip
     ===================================================================== -->
<section class="sm-prob" data-tone="lilac">
  <div class="container sm-prob-grid">
    <div class="sm-prob-side">
      <?= $smKick('01', 'the problem') ?>
      <h2 class="sm-h2"><?= $smHead($s['problem_title']) ?></h2>
      <div class="sm-chart" data-chart>
        <div class="sm-chart-top">
          <span class="sm-chart-av"><img src="<?= e(img('logo-mark.png')) ?>" alt="" width="30" height="30"></span>
          <p><b>your.brand</b><small>Engagement · last 12 weeks</small></p>
          <span class="sm-chart-live"><i></i>Quiet</span>
        </div>
        <svg class="sm-chart-svg" viewBox="0 0 400 170" aria-hidden="true">
          <g class="sm-chart-grid">
            <path d="M0 40H400M0 85H400M0 130H400" />
          </g>
          <path class="sm-chart-fill"
            d="M0 120 C30 104 46 60 80 54 S130 86 160 70 S210 40 240 96 S300 150 330 150 L400 150 L400 170 L0 170Z" />
          <path class="sm-chart-line"
            d="M0 120 C30 104 46 60 80 54 S130 86 160 70 S210 40 240 96 S300 150 330 150 L400 150" pathLength="1" />
          <circle class="sm-chart-dot" cx="400" cy="150" r="6" />
        </svg>
        <p class="sm-chart-flat"><?= $smIc('bell', 'ic ic-xs') ?> Last post · 9 weeks ago</p>
      </div>
    </div>
    <ol class="sm-prob-list">
      <?php foreach ($s['problems'] as $i => $p):
        [$pi, $pm] = $smProbMeta[$i] ?? ['clock', 'Needs attention']; ?>
        <li class="sm-pr" data-pr>
          <span class="sm-pr-n"><?= sprintf('%02d', $i + 1) ?></span>
          <div>
            <p class="sm-pr-t"><?= e($p) ?></p>
            <span class="sm-pr-chip"><?= $smIc($pi, 'ic ic-xs') ?><?= e($pm) ?></span>
          </div>
        </li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>

<!-- =====================================================================
     02 · SERVICES — five big colour cards. Each one slides up and sticks
     on top of the one before, so they pile up like a deck; the cards
     underneath shrink a little and darken.
     ===================================================================== -->
<section class="sm-svc" id="services" data-tone="paper" data-svc>
  <div class="container">
    <div class="sm-svc-head">
      <div>
        <?= $smKick('02', 'our services') ?>
        <h2 class="sm-h2"><?= $smHead($s['offer_title'], 2) ?></h2>
      </div>
      <p>Five things our team takes care of every month — so your page stays active, on-brand and growing.</p>
    </div>
    <div class="sm-stack" data-stack>
      <?php foreach ($s['offers'] as $i => [$on, $od]):
        [$oi, $oc, $op, $ot] = $smSvc[$i] ?? ['sparkles', 'lime', 'img/photos/social.webp', []];
        $num = sprintf('%02d', $i + 1); ?>
        <article class="sm-sc <?= e($oc) ?>" style="--i:<?= $i ?>" data-sc>
          <div class="sm-sc-in">
            <div class="sm-sc-txt">
              <div>
                <span class="sm-sc-n"><i><?= $smIc($oi, 'ic ic-xs') ?></i><?= $num ?> /
                  <?= sprintf('%02d', count($s['offers'])) ?></span>
                <h3><?= e($on) ?></h3>
                <p><?= e($od) ?></p>
                <?php if ($ot): ?>
                  <ul class="sm-sc-tags"><?php foreach ($ot as $t): ?>
                      <li>#<?= e(strtolower(preg_replace('/[^a-z0-9]+/i', '', $t))) ?></li><?php endforeach; ?>
                  </ul>
                <?php endif; ?>
              </div>
              <span class="sm-sc-big" aria-hidden="true"><?= $num ?></span>
            </div>
            <figure class="sm-sc-pic">
              <img src="<?= e(asset($op)) ?>" alt="" decoding="async" <?= $i ? ' loading="lazy"' : '' ?>>
              <?= $smSvcChip($i) ?>
            </figure>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- =====================================================================
     03 · MADE TO BE SHARED — sunburst, a paper plane loops across the
     page trailing ribbons in our colours
     ===================================================================== -->
<section class="sm-sun" data-tone="sun" data-sun>
  <div class="sm-sun-bg" aria-hidden="true"><i class="sm-rays"></i><i class="sm-grain"></i></div>
  <svg class="sm-trail" data-trail viewBox="0 0 1000 600" preserveAspectRatio="none" aria-hidden="true">
    <?php foreach (['t0', 't1', 't2', 't3', 't4', 't5'] as $tc): ?>
      <path class="sm-tr <?= $tc ?>" vector-effect="non-scaling-stroke"
        d="M-60 560C160 600 330 470 380 330S300 120 240 190 270 400 420 380 640 160 1080 40" />
    <?php endforeach; ?>
  </svg>
  <div class="sm-plane" data-plane aria-hidden="true">
    <svg viewBox="0 0 120 80">
      <path class="pl-a" d="M116 10 4 34l40 12Z" />
      <path class="pl-b" d="m116 10-72 36 12 26Z" />
      <path class="pl-c" d="m44 46 12 26-14-14Z" />
    </svg>
  </div>
  <div class="container sm-sun-grid">
    <div class="sm-sun-copy">
      <?= $smKick('03', 'made to be shared', 'dark') ?>
      <h2 class="sm-retro"><span>Made to be</span> <span>shared.</span></h2>
      <p class="sm-sun-lead">Reels, carousels and posts planned around your audience — so people don’t just scroll past.
        They save it, comment and send it on.</p>
      <ul class="sm-sun-pts">
        <li><?= icon('check', 'ic ic-xs') ?> Hooks in the first second</li>
        <li><?= icon('check', 'ic ic-xs') ?> Sized for every platform</li>
        <li><?= icon('check', 'ic ic-xs') ?> Your look, your voice</li>
      </ul>
    </div>
    <figure class="sm-post" data-post-card>
      <figcaption class="sm-post-top"><span class="sm-post-av"><img src="<?= e(img('logo-mark.png')) ?>" alt=""
            width="34" height="34"></span><b>your.brand</b><?= $smIc('more', 'ic') ?></figcaption>
      <div class="sm-post-img"><img src="<?= e(asset($smSharePic)) ?>" alt="" loading="lazy"></div>
      <div class="sm-post-act"><?= icon('heart', 'ic') ?><?= $smIc('msg', 'ic') ?><span class="sm-post-send"
          data-send><?= $smIc('send', 'ic') ?></span><?= $smIc('bookmark', 'ic sv') ?></div>
      <p class="sm-post-cap"><b>your.brand</b> The new menu is here — which one are you trying first?</p>
      <span class="sm-post-badge" data-sent><?= icon('check', 'ic ic-xs') ?> Shared</span>
    </figure>
  </div>
</section>

<!-- =====================================================================
     04 · WHAT OUR SOCIAL MEDIA TEAM DOES — Content creation, Account
     management, ORM. Three photo cards: on desktop the section holds
     still when the cards reach the middle of the screen and they open
     out of one stack, left and right; then each little screen plays.
     ===================================================================== -->
<section class="sm-do" data-tone="night" data-do>
  <div class="container">
    <div class="sm-do-head">
      <div>
        <?= $smKick('04', 'what we do', 'lime') ?>
        <h2 class="sm-h2">What our social media team <em>actually does.</em></h2>
      </div>
      <p>Three jobs, one team — so your page is planned, posted and looked after every single week.</p>
    </div>
    <div class="sm-crew" data-crew>
      <?php foreach ($smDo as $i => [$dt, $di, $dc, $dl, $dli, $dp]): ?>
        <article class="sm-job <?= e($dc) ?>" data-job>
          <div class="sm-job-in">
            <figure class="sm-job-pic">
              <img src="<?= e(asset($dp)) ?>" alt="" loading="lazy" draggable="false">
              <span class="sm-job-tag"><i><?= $smIc($di, 'ic ic-xs') ?></i><?= sprintf('%02d', $i + 1) ?> /
                <?= sprintf('%02d', count($smDo)) ?></span>
              <?= $smJobScreen($i) ?>
            </figure>
            <div class="sm-job-body">
              <h3><?= e($dt) ?></h3>
              <p><?= e($dl) ?></p>
              <ul><?php foreach ($dli as $li): ?>
                  <li><?= icon('check', 'ic ic-xs') ?><?= e($li) ?></li><?php endforeach; ?>
              </ul>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- =====================================================================
     05 · WHY CHOOSE US — four posts land on the wall
     ===================================================================== -->
<section class="sm-why" data-tone="violet">
  <span class="sm-why-bg" aria-hidden="true"><?= (int) config('since') ?></span>
  <div class="container sm-why-grid">
    <div class="sm-why-side">
      <?= $smKick('05', 'why hashtag media', 'cream') ?>
      <h2 class="sm-h2"><?= $smHead($s['why_title'], 1) ?></h2>
      <div class="sm-score">
        <b><?= e(config('rating')) ?></b><span><?= str_repeat(icon('star', 'ic ic-xs'), 5) ?><small>Rated by
            <?= (int) config('reviews_count') ?>+ clients on Google</small></span></div>
    </div>
    <div class="sm-why-cards">
      <?php foreach ($s['why'] as $i => $w):
        [$wt, $wi] = $smWhy[$i] ?? ['Hashtag Media', 'sparkles']; ?>
        <div class="sm-wc" data-wc style="--i:<?= $i ?>">
          <span class="sm-wc-ic"><?= $smIc($wi, 'ic') ?></span>
          <b><?= e($wt) ?></b>
          <p><?= e($w) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<div class="sm-faq" data-tone="paper"><?= faq_block($s['faqs']) ?></div>

<!-- =====================================================================
     06 · LET'S TALK — the button opens the contact page with this
     service already picked. WhatsApp / phone show once set in config.php.
     ===================================================================== -->
<section class="sm-cta" id="enquire" data-tone="night">
  <div class="container sm-cta-box">
    <span class="sm-cta-bg" aria-hidden="true">FOLLOW</span>
    <span class="sm-cta-plane" aria-hidden="true"><svg viewBox="0 0 120 80">
        <path class="pl-a" d="M116 10 4 34l40 12Z" />
        <path class="pl-b" d="m116 10-72 36 12 26Z" />
        <path class="pl-c" d="m44 46 12 26-14-14Z" />
      </svg></span>
    <?= $smKick('06', 'let’s talk', 'lime') ?>
    <h2 class="sm-h2">Make your page <em>worth following.</em></h2>
    <p class="sm-cta-lead">Tell us about your business and where your audience is. We’ll plan the content, run the
      accounts and send you a custom proposal.</p>
    <ul class="sm-cta-pts">
      <li><?= icon('check-circle', 'ic ic-sm') ?> Instagram, Facebook &amp; LinkedIn</li>
      <li><?= icon('check-circle', 'ic ic-sm') ?> A content team, not a freelancer</li>
      <li><?= icon('check-circle', 'ic ic-sm') ?> Monthly plain-language reports</li>
    </ul>
    <div class="sm-cta-btns">
      <a class="sm-btn lime magnetic" href="<?= e($smQuote) ?>"><?= e($s['cta']) ?>
        <?= icon('arrow-right', 'ic ic-sm') ?></a>
      <?php if ($smWa): ?>
        <a class="sm-btn ghost" href="<?= e($smWa) ?>" target="_blank" rel="noopener"><?= icon('whatsapp', 'ic ic-sm') ?>
          Chat on WhatsApp</a>
      <?php else: ?>
        <a class="sm-btn ghost" href="#services"><?= $smIc('send', 'ic ic-sm') ?> See our services</a>
      <?php endif; ?>
    </div>
    <?php if (config('phone')): ?>
      <p class="sm-cta-note">Rather talk? Call <a href="<?= e(tel_link()) ?>"><?= e(config('phone')) ?></a> · we reply
        within one working day</p>
    <?php else: ?>
      <p class="sm-cta-note">We reply within one working day</p>
    <?php endif; ?>
  </div>
</section>

<?php if ($related): ?>
  <section class="sm-rel" data-tone="night">
    <div class="container">
      <?= $smKick('07', 'related', 'lime') ?>
      <h2 class="sm-h2">More from our <em><?= e(strtolower($team['name'])) ?> team.</em></h2>
      <div class="svc-grid"><?php foreach ($related as $k => $r)
        echo svc_card($k, $r); ?></div>
    </div>
  </section>
<?php endif; ?>

<?php require APP_ROOT . '/includes/footer.php'; ?>