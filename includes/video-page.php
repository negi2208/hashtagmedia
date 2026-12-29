<?php
/* =====================================================================
   VIDEO SHOOTS & EDITING — custom service page (loaded from service.php)
   Same colours / fonts as the rest of the site (Anton + Instrument Serif,
   cream · purple-black · violet · pink · lime) plus a camera "REC" red.
   Text comes from includes/services-data.php ('video-editing').
   Styles: assets/css/video.css   ·   Animation: assets/js/video.js

   YOUR WORK — every list below is a slot you can edit:
     img   = picture inside assets/ (e.g. 'img/work/w01.webp')
     video = optional .mp4 inside assets/ (e.g. 'video/croma.mp4').
             Leave '' to show only the picture. Short, muted, under ~4 MB each.
   ===================================================================== */

/* Small icons used only on this page (Lucide-style, ISC licence) */
$vdIcons = [
    'camera' => '<path d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3z"/><circle cx="12" cy="13" r="3"/>',
    'mic' => '<path d="M12 2a3 3 0 0 0-3 3v7a3 3 0 0 0 6 0V5a3 3 0 0 0-3-3Z"/><path d="M19 10v2a7 7 0 0 1-14 0v-2"/><path d="M12 19v3"/>',
    'film' => '<rect width="18" height="18" x="3" y="3" rx="2"/><path d="M7 3v18M17 3v18M3 7.5h4M3 12h18M3 16.5h4M17 7.5h4M17 16.5h4"/>',
    'scissors' => '<circle cx="6" cy="6" r="3"/><path d="M8.12 8.12 12 12"/><path d="M20 4 8.12 15.88"/><circle cx="6" cy="18" r="3"/><path d="M14.8 14.8 20 20"/>',
    'play' => '<path d="M7 4.5v15l12.5-7.5z" fill="currentColor"/>',
    'info' => '<circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/>',
    'timer' => '<path d="M10 2h4M12 14l3-3"/><circle cx="12" cy="14" r="8"/>',
    'radio' => '<path d="M4.9 19.1C1 15.2 1 8.8 4.9 4.9M7.8 16.2c-2.3-2.3-2.3-6.1 0-8.5"/><circle cx="12" cy="12" r="2"/><path d="M16.2 7.8c2.3 2.3 2.3 6.1 0 8.5M19.1 4.9C23 8.8 23 15.1 19.1 19"/>',
    'thumb' => '<path d="M7 10v12"/><path d="M15 5.88 14 10h5.83a2 2 0 0 1 1.92 2.56l-2.33 8A2 2 0 0 1 17.5 22H4a2 2 0 0 1-2-2v-8a2 2 0 0 1 2-2h2.76a2 2 0 0 0 1.79-1.11L12 2a3.13 3.13 0 0 1 3 3.88Z"/>',
    'heart' => '<path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/>',
    'share' => '<circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><path d="m8.59 13.51 6.83 3.98M15.41 6.51l-6.82 3.98"/>',
    'type' => '<path d="M4 7V4h16v3M9 20h6M12 4v16"/>',
    'aperture' => '<circle cx="12" cy="12" r="10"/><path d="m14.31 8 5.74 9.94M9.69 8h11.48M7.38 12l5.74-9.94M9.69 16 3.95 6.06M14.31 16H2.83M16.62 12l-5.74 9.94"/>',
    'box' => '<path d="m7.5 4.27 9 5.15"/><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5M12 22V12"/>',
    'spark' => '<path d="M12 3l1.9 5.8L20 10.7l-6.1 1.9L12 18.5l-1.9-5.9L4 10.7l6.1-1.9z"/>',
    'clap' => '<path d="M20.2 6 3 11l-.9-2.4c-.3-1.1.3-2.2 1.3-2.5l13.5-4c1.1-.3 2.2.3 2.5 1.3Z"/><path d="m6.2 5.3 3.1 3.9M12.4 3.4l3.1 4"/><path d="M3 11h18v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2Z"/>',
    'ff' => '<path d="M4 5v14l8-7zM12 5v14l8-7z" fill="currentColor"/>',
    'music' => '<path d="M9 18V5l12-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="18" cy="16" r="3"/>',
    'x' => '<path d="M18 6 6 18M6 6l12 12"/>',
];
$vdIc = function (string $n, string $c = 'ic') use ($vdIcons): string {
    if (!isset($vdIcons[$n]))
        return icon($n, $c);   // fall back to the site-wide icon set
    return '<svg class="' . e($c) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ($vdIcons[$n] ?? '') . '</svg>';
};
/* picture (+ optional muted video on top of it). Paths are inside assets/ */
$vdMedia = function (string $imgPath, string $video = '', string $alt = '', string $cls = 'vd-m'): string {
    $o = '<img class="' . e($cls) . '" src="' . e(asset($imgPath)) . '" alt="' . e($alt) . '" loading="lazy" draggable="false">';
    if ($video !== '' && is_file(APP_ROOT . '/assets/' . $video)) {
        $o .= '<video class="' . e($cls) . ' vd-v" src="' . e(asset($video)) . '" poster="' . e(asset($imgPath)) . '" muted loop playsinline preload="none" aria-hidden="true"></video>';
    }
    return $o;
};
/* scene kicker: ● SC 01  the problem */
$vdKick = fn(string $n, string $label, string $cls = ''): string =>
    '<p class="vd-kick ' . e($cls) . '"><i></i><b>SC ' . e($n) . '</b><span>' . e($label) . '</span></p>';

/* ---------------------------------------------------------------------
   01 · THE CAMERA — a real-looking 3D DSLR (made in video.js with
   three.js, no photo needed). Drag it to turn it. Scrolling turns it round,
   the iris opens and you fly into the lens — inside it are the
   02 · shoots we've done (set in $vdShoots below).
     cam    = still picture of the camera, shown only while the 3D camera
              loads and when motion / JavaScript is off
     video  = your shoot reel for the "Watch the showreel" button
              (.mp4 inside assets/, 16:9, ideally under ~8 MB)
     poster = a still from that reel (shown while it loads)
   --------------------------------------------------------------------- */
$vdLens = [
    'cam' => 'video/camera.webp',
    'video' => 'video/showreel.mp4',
    'poster' => 'video/showreel.jpg',
];

/* ---------------------------------------------------------------------
   04 · EDITING SERVICES (the film strip). Titles + text come from
   services-data.php; this adds [icon, still picture, format, tags].
   --------------------------------------------------------------------- */
$vdSvcExtra = [
    ['smartphone', 'img/work/w08.webp', '9:16', 'Reels · Shorts · Stories'],
    ['briefcase', 'img/photos/stage.webp', '16:9', 'Profiles · Testimonials · Events'],
    ['megaphone', 'img/photos/launch.webp', '4:5 · 1:1', 'Meta · Google · YouTube'],
    ['palette', 'img/photos/design.webp', 'Grade', 'Colour · Audio · Music'],
    ['type', 'img/photos/wave-pink.webp', 'Motion', 'Titles · Subtitles · Lower thirds'],
];

/* ---------------------------------------------------------------------
   05 · EDIT BAY — the editing tools
   [name, short badge, role, description, tags, mock]
   --------------------------------------------------------------------- */
$vdTools = [
    ['Adobe Premiere Pro', 'Pr', 'The main edit', 'Story cuts, multi-camera podcasts, corporate films and long YouTube videos — cut, mixed and exported in every size.', ['Story cuts', 'Multi-cam', 'Audio mix'], 'pr'],
    ['Adobe After Effects', 'Ae', 'Motion & titles', 'Animated titles, logo reveals, lower thirds and motion graphics that match your brand.', ['Titles', 'Logo reveals', 'Motion graphics'], 'ae'],
    ['CapCut', 'Cc', 'Fast social edits', 'Trend-ready reels with auto-captions, beat-synced cuts and quick versions for every platform.', ['Reels', 'Auto-captions', 'Trends'], 'cc'],
];

/* ---------------------------------------------------------------------
   06 · WHAT WE SHOOT (the notebook)
   [title, one line, left-page headline, big word, small line, picture]
   --------------------------------------------------------------------- */
$vdShootTypes = [
    ['Product shoots', 'Studio and lifestyle videos that show your product from every angle.', 'Who needs a showroom when the video sells it?', '360°', 'Every angle, lit right', 'img/photos/merch.webp'],
    ['Brand promotion', 'Brand films, reels and ad shoots that make people remember your name.', 'Your brand — the version people stop scrolling for.', 'On-brand', 'Films · Reels · Ad shoots', 'img/work/w02.webp'],
    ['Podcast shoots', 'Multi-camera podcast and interview setups with lights, mics and clean sound.', 'Hit record. We bring the cameras, lights and mics.', 'Multi-cam', 'Podcasts · Interviews', 'img/photos/contact.webp'],
    ['Event shoots', 'Product launches, store openings and on-ground events — covered live, edited fast.', 'Launch night happens once. We catch all of it.', 'Live', 'Launches · Openings · Events', 'img/photos/stage.webp'],
    ['In-house shoots', 'Office, team and behind-the-scenes content — our crew sets up where you work.', 'No studio? Your office, store or factory works.', 'On-site', 'Team · Office · BTS', 'img/photos/video.webp'],
];

/* ---------------------------------------------------------------------
   02 · SHOOTS WE'VE DONE (inside the camera lens). Put your real shoot photos /
   clips here — Croma, Samsung, KFC and the rest. The type lines below
   are placeholders: change them to what each shoot really was.
   [brand / title, type, one line, picture, video, camera settings]
   --------------------------------------------------------------------- */
$vdShoots = [
    ['Croma', 'Retail · Brand shoot', 'In-store promo films and product videos.', 'img/photos/retail.webp', '', 'f/2.8 · 1/50 · ISO 400'],
    ['Samsung', 'Product · Launch shoot', 'Product launch coverage and promo cut-downs.', 'img/photos/launch.webp', '', 'f/2.0 · 1/100 · ISO 800'],
    ['KFC', 'Food · Brand promotion', 'Food close-ups, reels and outlet promos.', 'img/work/w12.webp', '', 'f/4 · 1/50 · ISO 200'],
    ['Podcast series', 'Podcast · Multi-cam', 'Three cameras, two mics, one clean edit.', 'img/photos/contact.webp', '', 'f/2.8 · 1/50 · ISO 640'],
    ['Fashion label', 'Brand · Reels shoot', 'Look-book reels and campaign stills.', 'img/work/w13.webp', '', 'f/1.8 · 1/200 · ISO 100'],
    ['Store opening', 'Event · Launch day', 'Ribbon-cutting to the last customer.', 'img/photos/storelaunch.webp', '', 'f/2.8 · 1/50 · ISO 1600'],
    ['Product drop', 'Product · Studio shoot', 'Turntable, macro and lifestyle shots.', 'img/photos/merch.webp', '', 'f/5.6 · 1/125 · ISO 100'],
    ['Team & office', 'In-house · Culture film', 'A day in the office, filmed on site.', 'img/col/c03.webp', '', 'f/2.8 · 1/50 · ISO 320'],
    ['Wedding film', 'Event · Wedding', 'Cinematic highlights from the big day.', 'img/photos/wedding.webp', '', 'f/1.4 · 1/50 · ISO 1250'],
];

/* ---------------------------------------------------------------------
   08 · WHY — the phone plays these clips one after another
   --------------------------------------------------------------------- */
$vdPhone = ['video/v8', 'video/v1', 'video/v2', 'video/v6'];
$vdWhyIcon = ['smartphone', 'aperture', 'timer', 'users'];

$vdNS = count($vdShoots);

require APP_ROOT . '/includes/header.php';
?>

<!-- =====================================================================
     HERO — headline in colour blocks + a little film set: the camera,
     a spotlight on "your brand" and a drone. The camera follows your mouse.
     ===================================================================== -->
<section class="vd-hero" data-tone="paper" data-hero>
  <span class="vd-hero-word" aria-hidden="true">ACTION</span>
  <div class="container vd-hero-grid">
    <div class="vd-hero-copy">
      <?= breadcrumbs($crumbs) ?>
      <p class="vd-rec"><i></i>REC <span>Video shoots &amp; editing</span></p>
      <h1 class="vd-h1">
        <span class="vd-h1-k">Video editing services that turn</span>
        <span class="vd-blk b1"><span>Raw footage</span></span>
        <span class="vd-blk b2"><span>into content</span></span>
        <span class="vd-blk b3"><span>people watch.</span></span>
      </h1>
      <p class="vd-lede"><?= e($s['intro']) ?></p>
      <div class="vd-ctas">
        <a class="vd-btn dark magnetic" href="#enquire"><?= e($s['cta']) ?> <?= icon('arrow-right', 'ic ic-sm') ?></a>
        <a class="vd-btn line" href="#shoots"><?= $vdIc('play', 'ic ic-sm') ?> See our shoots</a>
      </div>
      <a class="vd-rate" href="<?= e(config('google_reviews_url')) ?>" target="_blank" rel="noopener">
        <span class="stars"><?= str_repeat(icon('star', 'ic ic-xs'), 5) ?></span>
        <span><b><?= e(config('rating')) ?>/5</b> · <?= (int) config('reviews_count') ?>+ Google reviews</span>
      </a>
    </div>

    <div class="vd-set" data-set aria-hidden="true">
      <span class="vd-vf tl"></span><span class="vd-vf tr"></span><span class="vd-vf bl"></span><span class="vd-vf br"></span>
      <span class="vd-set-tc"><i></i>REC <b data-tc>00:00:00:00</b></span>
      <svg class="vd-scene" viewBox="0 0 760 560">
        <defs>
          <linearGradient id="vdBeam" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0" stop-color="#ffd23f" stop-opacity=".62" />
            <stop offset="1" stop-color="#ffd23f" stop-opacity=".06" />
          </linearGradient>
          <radialGradient id="vdGlass" cx="35%" cy="35%" r="75%">
            <stop offset="0" stop-color="#b9adff" />
            <stop offset=".45" stop-color="#5233ee" />
            <stop offset="1" stop-color="#17122b" />
          </radialGradient>
          <clipPath id="vdRing"><rect x="380" y="216" width="34" height="76" rx="6" /></clipPath>
          <pattern id="vdStripe" width="28" height="22" patternUnits="userSpaceOnUse">
            <rect width="28" height="22" fill="#f4efe6" />
            <path d="M0 22 14 0h12L12 22Z" fill="#17122b" />
          </pattern>
        </defs>

        <!-- floor -->
        <ellipse cx="236" cy="474" rx="118" ry="9" fill="#17122b" opacity=".12" />
        <ellipse cx="616" cy="474" rx="104" ry="9" fill="#17122b" opacity=".12" />
        <path d="M14 470H746" stroke="#17122b" stroke-width="4" stroke-linecap="round" />

        <!-- spotlight beam (behind the set) -->
        <path class="sc-beam" d="M672 150 694 128 744 470H500Z" fill="url(#vdBeam)" />

        <!-- light stand + head -->
        <g class="sc-light">
          <path d="M736 104V468M736 468 714 470M736 468 754 470" stroke="#17122b" stroke-width="5" stroke-linecap="round" fill="none" />
          <path d="M736 120H708" stroke="#17122b" stroke-width="5" stroke-linecap="round" />
          <g transform="rotate(-38 704 124)">
            <rect x="660" y="102" width="70" height="46" rx="10" fill="#2a2340" stroke="#17122b" stroke-width="4" />
            <path d="M676 102v46M690 102v46" stroke="#3d3560" stroke-width="3" />
            <path d="M662 104 642 90l4 16ZM662 146l-20 14 4-16Z" fill="#17122b" stroke="#17122b" stroke-width="3" stroke-linejoin="round" />
            <ellipse class="sc-lamp" cx="660" cy="125" rx="9" ry="24" fill="#fff4c4" stroke="#17122b" stroke-width="4" />
          </g>
        </g>

        <!-- the drone (outer group follows the mouse, inner one hovers) -->
        <g class="sc-drone-m"><g class="sc-drone">
          <path d="M416 104 380 96M484 104 520 96" stroke="#17122b" stroke-width="6" stroke-linecap="round" />
          <rect x="372" y="88" width="14" height="11" rx="3" fill="#17122b" />
          <rect x="514" y="88" width="14" height="11" rx="3" fill="#17122b" />
          <ellipse class="sc-prop" cx="379" cy="86" rx="28" ry="4.5" fill="#17122b" opacity=".55" />
          <ellipse class="sc-prop p2" cx="521" cy="86" rx="28" ry="4.5" fill="#17122b" opacity=".55" />
          <path d="M412 104q38-18 76 0l-8 16q-30 12-60 0Z" fill="#f4efe6" stroke="#17122b" stroke-width="4" stroke-linejoin="round" />
          <rect x="440" y="122" width="20" height="14" rx="4" fill="#2a2340" stroke="#17122b" stroke-width="3" />
          <circle cx="450" cy="139" r="6" fill="#5233ee" stroke="#17122b" stroke-width="3" />
          <circle class="sc-led" cx="420" cy="114" r="3.5" fill="#ff4127" />
          <circle class="sc-led g" cx="480" cy="114" r="3.5" fill="#d4f36b" />
        </g></g>

        <!-- the set: your product on a box -->
        <g class="sc-subject">
          <rect x="530" y="358" width="172" height="112" rx="6" fill="#17122b" stroke="#17122b" stroke-width="4" />
          <rect class="sc-pack" x="560" y="318" width="42" height="40" rx="4" fill="#ff8a5b" stroke="#17122b" stroke-width="4" />
          <path d="M581 318v40M560 334h42" stroke="#17122b" stroke-width="3" />
          <g class="sc-bottle">
            <rect x="633" y="262" width="16" height="14" rx="3" fill="#ff8ccf" stroke="#17122b" stroke-width="4" />
            <rect x="629" y="274" width="24" height="12" rx="2" fill="#f4efe6" stroke="#17122b" stroke-width="4" />
            <rect x="616" y="284" width="50" height="74" rx="14" fill="#5233ee" stroke="#17122b" stroke-width="4" />
            <path d="M628 298q-3 22 1 44" stroke="#fff" stroke-opacity=".7" stroke-width="5" stroke-linecap="round" fill="none" />
            <rect x="629" y="314" width="24" height="18" rx="3" fill="#d4f36b" stroke="#17122b" stroke-width="3" />
          </g>
          <g transform="rotate(-5 614 410)">
            <rect x="514" y="384" width="200" height="54" rx="4" fill="#d4f36b" stroke="#17122b" stroke-width="4" />
            <text class="sc-label" x="614" y="424" text-anchor="middle">YOUR BRAND</text>
          </g>
        </g>

        <!-- tripod -->
        <g class="sc-tripod">
          <path d="M240 316 252 466" stroke="#3d3560" stroke-width="9" stroke-linecap="round" />
          <path d="M232 314 150 464" stroke="#17122b" stroke-width="11" stroke-linecap="round" />
          <path d="M244 314 324 464" stroke="#17122b" stroke-width="11" stroke-linecap="round" />
          <path d="M190 392 150 464M284 392l40 72M246 392l6 74" stroke="#8a82b5" stroke-width="5" stroke-linecap="round" />
          <path d="M184 420 238 402l58 18" stroke="#17122b" stroke-width="3" fill="none" />
          <path d="M218 312 118 352" stroke="#17122b" stroke-width="8" stroke-linecap="round" />
          <path d="M134 346 118 352" stroke="#ff8a5b" stroke-width="11" stroke-linecap="round" />
          <rect x="214" y="298" width="48" height="22" rx="6" fill="#2a2340" stroke="#17122b" stroke-width="4" />
        </g>

        <!-- the camera (turns towards your mouse) -->
        <g class="sc-cam">
          <g class="sc-reel" style="--rx:190px;--ry:150px">
            <circle cx="190" cy="150" r="48" fill="#17122b" />
            <circle cx="190" cy="150" r="40" fill="#2a2340" />
            <circle cx="190" cy="128" r="9" fill="#0e0b14" /><circle cx="211" cy="143" r="9" fill="#0e0b14" /><circle cx="203" cy="168" r="9" fill="#0e0b14" /><circle cx="177" cy="168" r="9" fill="#0e0b14" /><circle cx="169" cy="143" r="9" fill="#0e0b14" />
            <circle cx="190" cy="150" r="8" fill="#d4f36b" stroke="#17122b" stroke-width="3" />
          </g>
          <g class="sc-reel r2" style="--rx:294px;--ry:150px">
            <circle cx="294" cy="150" r="48" fill="#17122b" />
            <circle cx="294" cy="150" r="40" fill="#2a2340" />
            <circle cx="294" cy="128" r="9" fill="#0e0b14" /><circle cx="315" cy="143" r="9" fill="#0e0b14" /><circle cx="307" cy="168" r="9" fill="#0e0b14" /><circle cx="281" cy="168" r="9" fill="#0e0b14" /><circle cx="273" cy="143" r="9" fill="#0e0b14" />
            <circle cx="294" cy="150" r="8" fill="#ff8ccf" stroke="#17122b" stroke-width="3" />
          </g>
          <path d="M176 194h28l8 14h-44ZM280 194h28l8 14h-44Z" fill="#3d3560" stroke="#17122b" stroke-width="3" stroke-linejoin="round" />
          <rect x="114" y="226" width="30" height="36" rx="7" fill="#17122b" />
          <rect x="140" y="206" width="208" height="100" rx="14" fill="#2a2340" stroke="#17122b" stroke-width="4" />
          <rect x="156" y="222" width="66" height="42" rx="6" fill="#5233ee" stroke="#17122b" stroke-width="3" />
          <circle class="sc-tally" cx="169" cy="234" r="4.5" fill="#ff4127" />
          <path d="M178 234h30M164 250h44" stroke="#d6ceff" stroke-width="3" stroke-linecap="round" opacity=".75" />
          <circle cx="246" cy="238" r="7" fill="#ff8ccf" stroke="#17122b" stroke-width="3" />
          <circle cx="268" cy="238" r="7" fill="#d4f36b" stroke="#17122b" stroke-width="3" />
          <path d="M240 270h70M240 284h70" stroke="#3d3560" stroke-width="5" stroke-linecap="round" />
          <circle class="sc-tally" cx="332" cy="220" r="6" fill="#ff4127" stroke="#17122b" stroke-width="3" />
          <!-- lens -->
          <rect x="348" y="228" width="16" height="56" fill="#17122b" />
          <rect x="362" y="222" width="80" height="66" rx="6" fill="#2a2340" stroke="#17122b" stroke-width="4" />
          <rect x="380" y="216" width="34" height="76" rx="6" fill="#17122b" />
          <g clip-path="url(#vdRing)"><g class="sc-grip"><?php for ($y = 208; $y < 312; $y += 8): ?><path d="M380 <?= $y ?>h34" stroke="#4a4170" stroke-width="3" /><?php endfor; ?></g></g>
          <path d="M422 226v58" stroke="#d4f36b" stroke-width="3" />
          <path d="M442 224 478 206v96l-36-18Z" fill="#17122b" stroke="#17122b" stroke-width="4" stroke-linejoin="round" />
          <ellipse cx="478" cy="254" rx="11" ry="48" fill="url(#vdGlass)" stroke="#17122b" stroke-width="4" />
          <path class="sc-glint" d="M478 222q4 10 4 22" stroke="#fff" stroke-width="3.5" stroke-linecap="round" fill="none" />
        </g>

        <!-- clapperboard: claps once, then drops away -->
        <g class="sc-clap">
          <rect x="520" y="300" width="170" height="106" rx="6" fill="#17122b" stroke="#17122b" stroke-width="4" />
          <rect x="520" y="300" width="170" height="18" fill="url(#vdStripe)" stroke="#17122b" stroke-width="4" />
          <text class="sc-clap-t" x="605" y="346" text-anchor="middle">HASHTAG MEDIA</text>
          <path d="M530 358h150M605 358v40" stroke="#f4efe6" stroke-opacity=".35" stroke-width="2" />
          <text class="sc-clap-s" x="567" y="384" text-anchor="middle">SCENE 01</text>
          <text class="sc-clap-s" x="643" y="384" text-anchor="middle">TAKE 01</text>
          <g class="sc-stick">
            <rect x="520" y="278" width="170" height="20" fill="url(#vdStripe)" stroke="#17122b" stroke-width="4" />
          </g>
          <circle cx="524" cy="299" r="5" fill="#f4efe6" stroke="#17122b" stroke-width="3" />
        </g>
      </svg>
      <span class="vd-sticker s1">IN PANCHKULA</span>
      <span class="vd-sticker s2">Action!</span>
    </div>
  </div>
</section>

<!-- =====================================================================
     01 + 02 · THE CAMERA → SHOOTS — a real-looking 3D DSLR (video.js).
     Drag to turn it. Scroll: it turns round to face you, the iris opens
     and you fly into the lens — inside it are the shoots we've done,
     which move on as you keep scrolling.
     (still picture + reel button: $vdLens · shoots: $vdShoots)
     ===================================================================== -->
<section class="vd-lens" id="showreel" data-tone="paper" data-lens data-three="<?= e(asset('vendor/three/three.min.js')) ?>">
  <div class="vd-lens-pin" data-lens-pin>
    <div class="vd-lens-stage">
      <img class="vd-lens-img" src="<?= e(asset($vdLens['cam'])) ?>" alt="" width="900" height="758" loading="lazy" draggable="false">
      <canvas class="vd-lens-cv" data-lens-cv aria-hidden="true"></canvas>
      <div class="vd-lens-copy" data-lens-copy>
        <?= $vdKick('01', 'showreel') ?>
        <h2 class="vd-h2">Every shoot starts <em>behind the lens.</em></h2>
        <p>Scroll in — the camera turns round, the iris opens, and inside the lens are the shoots our crew has filmed.</p>
        <a class="vd-btn dark" href="<?= e(asset($vdLens['video'])) ?>" data-poster="<?= e(asset($vdLens['poster'])) ?>" data-lens-play><?= $vdIc('play', 'ic ic-sm') ?> Watch the showreel</a>
      </div>
      <p class="vd-lens-hud" aria-hidden="true"><span class="st"><i></i><b data-lens-st>STBY</b></span><span><b data-lens-mm>24</b>&nbsp;mm</span><span>f/<b data-lens-f>8</b></span><span>1/50</span><span>ISO&nbsp;400</span></p>
      <p class="vd-lens-hint" aria-hidden="true"><span></span>Drag to turn · scroll to step inside the lens</p>
    </div>

    <div class="vd-lens-in" data-lens-in>
      <div class="vd-sw" id="shoots" data-sw style="--n:<?= $vdNS ?>">
        <div class="vd-sw-pin">
          <div class="vd-sw-hud">
            <p class="vd-sw-l"><span class="vd-sw-rec"><i></i>REC</span><span>SC 02<br><small>Shoots we’ve done</small></span></p>
            <div class="vd-sw-c"><b data-sw-n>01</b><span>/ <?= sprintf('%02d', $vdNS) ?></span><h2 class="vd-sw-h">Selected shoots</h2></div>
            <p class="vd-sw-r"><a href="#enquire">Book a shoot</a><b data-sw-pct>000%</b></p>
          </div>
          <div class="vd-sw-ruler" aria-hidden="true"><i data-sw-fill></i></div>

          <div class="vd-sw-stage">
            <?php foreach (['l', 'r'] as $side): ?>
                  <div class="vd-sw-side <?= $side ?>" aria-hidden="true">
                    <div class="vd-sw-col" data-sw-col="<?= $side ?>">
                      <?php foreach ($vdShoots as $k => $sh): ?>
                            <button type="button" class="vd-sw-card" data-sw-go="<?= $k ?>" tabindex="-1"><img src="<?= e(asset($sh[3])) ?>" alt="" loading="lazy" draggable="false"><span><?= e($sh[0]) ?></span></button>
                      <?php endforeach; ?>
                    </div>
                  </div>
            <?php endforeach; ?>

            <div class="vd-sw-main">
              <p class="vd-sw-tag"><span><?= $vdIc('aperture', 'ic ic-xs') ?> (02) Selected shoots</span><b data-sw-count>01/<?= sprintf('%02d', $vdNS) ?></b></p>
              <div class="vd-sw-dash" aria-hidden="true"><?php for ($i = 0; $i < $vdNS; $i++): ?><i data-sw-dash></i><?php endfor; ?></div>
              <div class="vd-sw-frame" data-sw-frame>
                <?php foreach ($vdShoots as $i => [$sn, $sty, $sline, $simg, $svid, $scam]): ?>
                      <figure class="vd-sw-shot<?= $i === 0 ? ' on' : '' ?>" data-sw-shot="<?= $i ?>" data-name="<?= e($sn) ?>" data-type="<?= e($sty) ?>" data-line="<?= e($sline) ?>" data-cam="<?= e($scam) ?>"><?= $vdMedia($simg, $svid, $sn . ' — ' . $sty) ?></figure>
                <?php endforeach; ?>
                <span class="vd-vf tl"></span><span class="vd-vf tr"></span><span class="vd-vf bl"></span><span class="vd-vf br"></span>
                <span class="vd-sw-osd tl"><i></i>REC</span>
                <span class="vd-sw-osd tr">CAM A</span>
                <span class="vd-sw-osd bl" data-sw-line><?= e($vdShoots[0][2]) ?></span>
                <span class="vd-sw-osd br" data-sw-set><?= e($vdShoots[0][5]) ?></span>
                <svg class="vd-sw-iris" data-sw-iris aria-hidden="true"></svg>
              </div>
              <h3 class="vd-sw-title" data-sw-title><?= e($vdShoots[0][0]) ?></h3>
              <p class="vd-sw-type" data-sw-type><?= e($vdShoots[0][1]) ?></p>
              <div class="vd-sw-row" data-sw-row>
                <?php foreach ($vdShoots as $k => $sh): ?>
                      <button type="button" class="vd-sw-chip<?= $k === 0 ? ' on' : '' ?>" data-sw-go="<?= $k ?>"><img src="<?= e(asset($sh[3])) ?>" alt="" loading="lazy" draggable="false"><span><?= e($sh[0]) ?></span></button>
                <?php endforeach; ?>
              </div>
            </div>
          </div>
          <ul class="vd-sw-list">
            <?php foreach ($vdShoots as [$sn, $sty, $sline]): ?><li><b><?= e($sn) ?></b> — <?= e($sty) ?>. <?= e($sline) ?></li><?php endforeach; ?>
          </ul>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- =====================================================================
     03 · THE PROBLEM — an editing timeline. Scroll scrubs the playhead
     across four raw clips; at the end the picture gets its colour grade.
     ===================================================================== -->
<?php
$vdClipName = ['Unused footage', 'Edits that drag', 'One size for all', 'No consistent look'];
?>
<section class="vd-prob" data-tone="ink" data-prob>
  <div class="vd-prob-pin">
    <div class="container vd-prob-grid">
      <div class="vd-prob-head">
        <?= $vdKick('03', 'the problem') ?>
        <h2 class="vd-h2">Why raw footage rarely becomes <em>good content.</em></h2>
        <p class="vd-prob-note"><?= $vdIc('scissors', 'ic ic-sm') ?><span><?= e($s['problem_note']) ?></span></p>
      </div>

      <div class="vd-nle" aria-label="<?= e($s['problem_title']) ?>">
        <div class="vd-nle-bar"><i></i><i></i><i></i><span class="vd-nle-file">raw_footage_FINAL_v7.prproj</span><span class="vd-nle-fmt">1080 × 1920 · 25 fps</span></div>
        <div class="vd-nle-mon">
          <img class="vd-nle-raw" src="<?= e(img('photos/influencer.webp')) ?>" alt="" loading="lazy">
          <img class="vd-nle-graded" data-graded src="<?= e(img('photos/influencer.webp')) ?>" alt="" loading="lazy">
          <span class="vd-nle-badge"><b data-grade-label>RAW · LOG</b></span>
          <span class="vd-nle-tc" data-ptc>00:00:00:00</span>
          <ol class="vd-nle-caps">
            <?php foreach ($s['problems'] as $i => $p): ?>
                  <li data-cap="<?= $i ?>"><span class="n">0<?= $i + 1 ?></span><span><?= e($p) ?></span></li>
            <?php endforeach; ?>
            <li data-cap="<?= count($s['problems']) ?>" class="end"><span class="n"><?= $vdIc('check', 'ic ic-xs') ?></span><span>Cut, coloured and captioned — now it’s content people watch.</span></li>
          </ol>
        </div>
        <div class="vd-nle-tl" data-tl>
          <div class="vd-nle-ruler"><?php for ($t = 0; $t <= 20; $t++): ?><i class="<?= $t % 5 === 0 ? 'big' : '' ?>"><?= $t % 5 === 0 ? '00:' . sprintf('%02d', $t) : '' ?></i><?php endfor; ?></div>
          <div class="vd-trk"><b>V2</b><div class="vd-lane"><span class="vd-clip t" data-clip="4" style="--x:80%;--w:20%"><i>TITLES</i><em>Captions + grade</em></span></div></div>
          <div class="vd-trk"><b>V1</b><div class="vd-lane">
            <?php foreach ($vdClipName as $i => $cn): ?>
                  <span class="vd-clip" data-clip="<?= $i ?>" style="--x:<?= $i * 20 ?>%;--w:20%"><i>RAW_00<?= $i + 1 ?>.MP4</i><em><?= e($cn) ?></em></span>
            <?php endforeach; ?>
            <span class="vd-clip g" data-clip="4" style="--x:80%;--w:20%"><i>FINAL_CUT.MP4</i><em>Edited</em></span>
          </div></div>
          <div class="vd-trk a"><b>A1</b><div class="vd-lane"><svg class="vd-wave" viewBox="0 0 400 24" preserveAspectRatio="none"><path d="<?php
          $d = 'M0 12';
          for ($x = 0; $x <= 400; $x += 4) {
              $h = 2 + abs(sin($x * .09) * cos($x * .023)) * 9 + ($x % 12 === 0 ? 1.5 : 0);
              $d .= ' M' . $x . ' ' . round(12 - $h, 1) . 'V' . round(12 + $h, 1);
          }
          echo $d; ?>" /></svg></div></div>
          <span class="vd-ph" data-ph><i></i></span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- =====================================================================
     04 · EDITING SERVICES — a strip of film. It slides past as you scroll
     and each frame "develops" from negative into colour.
     ===================================================================== -->
<section class="vd-svc" id="included" data-tone="paper" data-strip>
  <div class="container vd-svc-head">
    <div>
      <?= $vdKick('04', 'what we edit') ?>
      <h2 class="vd-h2">Our video editing <em>services.</em></h2>
    </div>
    <p>Send the raw footage — we cut, colour, caption and size it for the place it’s going. Five things we edit every week:</p>
  </div>
  <div class="vd-strip-wrap">
    <ol class="vd-strip" data-strip-track>
      <?php foreach ($s['offers'] as $i => [$t, $d]):
          [$ic, $pic, $fmt, $tags] = $vdSvcExtra[$i] ?? ['film', 'img/photos/video.webp', '', '']; ?>
            <li class="vd-frame" data-frame>
              <div class="vd-frame-pic">
                <img src="<?= e(asset($pic)) ?>" alt="" loading="lazy" draggable="false">
                <span class="vd-frame-lab">SC 0<?= $i + 1 ?> · TK 1</span>
                <span class="vd-frame-fmt"><?= e($fmt) ?></span>
              </div>
              <div class="vd-frame-txt">
                <span class="vd-frame-ic"><?= icon($ic) ?></span>
                <h3><?= e($t) ?></h3>
                <p><?= e($d) ?></p>
                <small><?= e($tags) ?></small>
              </div>
            </li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>

<!-- =====================================================================
     05 · THE EDIT BAY — the tools we cut in
     ===================================================================== -->
<section class="vd-tools" id="tools" data-tone="lilac">
  <div class="container">
    <div class="vd-tools-head">
      <div>
        <?= $vdKick('05', 'the edit bay') ?>
        <h2 class="vd-h2">The tools behind <em>every cut.</em></h2>
      </div>
      <p>The same apps the big studios use — picked for the job, not out of habit.</p>
    </div>
    <div class="vd-apps">
      <?php foreach ($vdTools as [$tn, $tb, $tr, $td, $tt, $tm]): ?>
            <article class="vd-app <?= e($tm) ?>" data-up>
              <div class="vd-app-win" aria-hidden="true">
                <div class="vd-app-bar"><i></i><i></i><i></i><span><?= e($tn) ?></span></div>
                <?php if ($tm === 'pr'): ?>
                      <div class="vd-mk-pr">
                        <div class="mon"><img src="<?= e(img('work/w06.webp')) ?>" alt="" loading="lazy"><span>00:00:12:04</span></div>
                        <div class="tracks">
                          <p><b>V2</b><i style="--x:18%;--w:30%" class="c3"></i><i style="--x:62%;--w:22%" class="c3"></i></p>
                          <p><b>V1</b><i style="--x:0%;--w:26%" class="c1"></i><i style="--x:27%;--w:34%" class="c2"></i><i style="--x:62%;--w:38%" class="c1"></i></p>
                          <p><b>A1</b><i style="--x:0%;--w:100%" class="c4"></i></p>
                          <span class="ph"></span>
                        </div>
                      </div>
                <?php elseif ($tm === 'ae'): ?>
                      <div class="vd-mk-ae">
                        <div class="comp"><span class="word"><?php foreach (str_split('HASHTAG') as $k => $ch): ?><b style="--i:<?= $k ?>"><?= $ch ?></b><?php endforeach; ?></span><span class="lt"><i></i>Lower third · Name here</span></div>
                        <svg class="graph" viewBox="0 0 300 70" preserveAspectRatio="none"><path class="g" d="M0 60C60 60 70 12 150 12S240 60 300 60" /><path class="kf" d="M0 60l5-5 5 5-5 5zM145 12l5-5 5 5-5 5zM290 60l5-5 5 5-5 5z" /></svg>
                      </div>
                <?php else: ?>
                      <div class="vd-mk-cc">
                        <div class="ph"><img src="<?= e(img('work/w13.webp')) ?>" alt="" loading="lazy"><p class="cap"><b>wait</b> <b>for</b> <b>the</b> <b>last</b> <b>bit</b></p></div>
                        <div class="tools"><span><?= $vdIc('scissors') ?></span><span><?= $vdIc('type') ?></span><span><?= $vdIc('music') ?></span><span><?= $vdIc('spark') ?></span></div>
                      </div>
                <?php endif; ?>
              </div>
              <div class="vd-app-body">
                <span class="vd-app-badge <?= e($tm) ?>"><?= e($tb) ?></span>
                <div>
                  <h3><?= e($tn) ?></h3>
                  <p class="role"><?= e($tr) ?></p>
                </div>
                <p class="desc"><?= e($td) ?></p>
                <ul><?php foreach ($tt as $x): ?><li><?= e($x) ?></li><?php endforeach; ?></ul>
              </div>
            </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- =====================================================================
     06 · WHAT WE SHOOT — a ring-bound shot-list notebook. It opens as you
     scroll in; pick a shoot on the right page, the left page changes.
     ===================================================================== -->
<section class="vd-shoot" id="what-we-shoot" data-tone="paper" data-book>
  <div class="container">
    <div class="vd-shoot-head">
      <div>
        <?= $vdKick('06', 'video shoots') ?>
        <h2 class="vd-h2">We bring <em>the camera.</em></h2>
      </div>
      <p>Not just editing — our crew shoots it too. Cameras, lights and sound, at our set or yours.</p>
    </div>

    <div class="vd-book" data-book-el>
      <div class="vd-pg l" data-book-l>
        <div class="vd-pg-face">
          <?php foreach ($vdShootTypes as $i => [$st, $sl, $sq, $sb, $ss, $sp]): ?>
                <div class="vd-pg-set<?= $i === 0 ? ' on' : '' ?>" data-bk-set="<?= $i ?>" aria-hidden="<?= $i === 0 ? 'false' : 'true' ?>">
                  <p class="vd-pg-q"><?= e($sq) ?></p>
                  <div class="vd-pg-shot">
                    <figure class="vd-pg-pic">
                      <span class="vd-pg-ph"><img src="<?= e(asset($sp)) ?>" alt="<?= e($st) ?>" loading="lazy"><span class="vd-pg-vf" aria-hidden="true"><i class="rec">Rec</i><i class="fmt">4K · 25p</i></span></span>
                      <figcaption><b><?= e($st) ?></b><span><?= sprintf('%02d / %02d', $i + 1, count($vdShootTypes)) ?></span></figcaption>
                      <span class="tape" aria-hidden="true"></span>
                    </figure>
                  </div>
                  <div class="vd-pg-big"><b><?= e($sb) ?></b><small><?= e($ss) ?></small></div>
                </div>
          <?php endforeach; ?>
          <div class="vd-pg-foot"><span>Hashtag Media</span><span>Shot list</span></div>
        </div>
        <div class="vd-pg-back" aria-hidden="true"><span><?= $vdIc('clap') ?></span><b>SHOT LIST</b><small>Video shoots · <?= (int) config('since') ?>–<?= date('Y') ?></small></div>
      </div>
      <div class="vd-rings" aria-hidden="true"><?php for ($i = 0; $i < 6; $i++): ?><i></i><?php endfor; ?></div>
      <div class="vd-pg r">
        <h3 class="vd-pg-t">What we shoot.</h3>
        <ol class="vd-pg-list">
          <?php foreach ($vdShootTypes as $i => [$st, $sl]): ?>
                <li><button type="button" class="vd-pg-row<?= $i === 0 ? ' on' : '' ?>" data-bk-row="<?= $i ?>" aria-pressed="<?= $i === 0 ? 'true' : 'false' ?>">
                  <span class="n">0<?= $i + 1 ?></span>
                  <span class="t"><b><?= e($st) ?></b><small><?= e($sl) ?></small></span>
                  <?= icon('arrow-right', 'ic ic-sm') ?>
                </button></li>
          <?php endforeach; ?>
        </ol>
        <a class="vd-pg-cta" href="#shoots"><?= icon('arrow-right', 'ic ic-sm') ?> See the shoots</a>
        <span class="vd-pg-tab" aria-hidden="true"></span>
      </div>
    </div>
  </div>
</section>

<!-- =====================================================================
     07 · WHY CHOOSE US — our edits playing on a phone, likes floating up
     ===================================================================== -->
<section class="vd-why" data-tone="violet">
  <div class="container vd-why-grid">
    <div class="vd-why-copy">
      <?= $vdKick('07', 'why hashtag media', 'cream') ?>
      <h2 class="vd-h2">Why brands choose us for <em>video editing.</em></h2>
      <div class="vd-score"><b><?= e(config('rating')) ?></b><span><?= str_repeat(icon('star', 'ic ic-xs'), 5) ?><small>Rated by <?= (int) config('reviews_count') ?>+ clients on Google · Panchkula since <?= (int) config('since') ?></small></span></div>
      <ul class="vd-why-list">
        <?php foreach ($s['why'] as $i => $w): ?>
              <li data-up><span class="ic-b"><?= $vdIc($vdWhyIcon[$i] ?? 'spark') ?></span><span class="n">0<?= $i + 1 ?></span><p><?= e($w) ?></p></li>
        <?php endforeach; ?>
      </ul>
    </div>

    <div class="vd-phone-wrap" aria-hidden="true">
      <div class="vd-phone" data-phone>
        <div class="vd-phone-scr">
          <video class="vd-phone-v" data-phone-v muted playsinline preload="none" poster="<?= e(asset($vdPhone[0] . '.jpg')) ?>"
            data-list="<?= e(implode('|', array_map(fn($v) => asset($v . '.mp4'), $vdPhone))) ?>"
            data-posters="<?= e(implode('|', array_map(fn($v) => asset($v . '.jpg'), $vdPhone))) ?>"></video>
          <div class="vd-phone-top"><b data-clock>13:18</b><span class="island"></span><span class="sys"><i></i><i></i><i></i><em></em></span></div>
          <p class="vd-phone-cap">POV: your raw clip, <b>after the edit</b> ✂️</p>
          <div class="vd-phone-ui">
            <p><img src="<?= e(img('logo-mark.png')) ?>" alt="" width="28" height="28"><b>hashtag_media_n_entertainment</b><span>Follow</span></p>
            <p class="aud"><?= $vdIc('music', 'ic ic-xs') ?><span><em>Original audio · edited by Hashtag Media · Original audio · edited by Hashtag Media ·</em></span></p>
          </div>
          <span class="vd-phone-bar"><i data-phone-bar></i></span>
          <div class="vd-fx" data-fx></div>
        </div>
      </div>
      <span class="vd-phone-tag t1"><?= $vdIc('scissors', 'ic ic-xs') ?> Cut for Reels</span>
      <span class="vd-phone-tag t2"><?= $vdIc('type', 'ic ic-xs') ?> Captions on</span>
    </div>
  </div>
</section>

<div class="vd-faq" data-tone="paper"><?= faq_block($s['faqs']) ?></div>

<!-- =====================================================================
     08 · LET'S SHOOT — a short call to action. The button opens the
     contact page with this service already picked in its form.
     WhatsApp / phone buttons show up once they are filled in config.php.
     ===================================================================== -->
<?php
$vdQuote = page_url('contact') . '?service=' . rawurlencode($s['name']) . '#proposal';
$vdWa = whatsapp_link('Hi Hashtag Media, I want to know about ' . $s['name'] . '.');
?>
<section class="vd-enq" id="enquire" data-tone="night">
  <div class="container vd-enq-box">
    <span class="vd-enq-bg" aria-hidden="true">Action</span>
    <?= $vdKick('08', "let's shoot", 'lime') ?>
    <h2 class="vd-h2">Lights. Camera. <em>Your brand.</em></h2>
    <p class="vd-enq-lead">Got a product to launch, a podcast to start or reels that need a lift? Tell us the idea — we plan the shoot, cut the edit and send you a custom quote. You just show up on camera.</p>
    <ul class="vd-enq-pts">
      <li><?= icon('check-circle', 'ic ic-sm') ?> Shoots, edits — or both</li>
      <li><?= icon('check-circle', 'ic ic-sm') ?> A set timeline before work starts</li>
      <li><?= icon('check-circle', 'ic ic-sm') ?> Panchkula, Tricity, pan India &amp; abroad</li>
    </ul>
    <div class="vd-enq-ctas">
      <a class="vd-btn lime magnetic" href="<?= e($vdQuote) ?>"><?= e($s['cta']) ?> <?= icon('arrow-right', 'ic ic-sm') ?></a>
      <?php if ($vdWa): ?>
            <a class="vd-btn ghost" href="<?= e($vdWa) ?>" target="_blank" rel="noopener"><?= icon('whatsapp', 'ic ic-sm') ?> Chat on WhatsApp</a>
      <?php else: ?>
            <a class="vd-btn ghost" href="#shoots"><?= $vdIc('camera', 'ic ic-sm') ?> See our shoots</a>
      <?php endif; ?>
    </div>
    <?php if (config('phone')): ?>
          <p class="vd-enq-note">Rather talk? Call <a href="<?= e(tel_link()) ?>"><?= e(config('phone')) ?></a> · we reply within one working day</p>
    <?php else: ?>
          <p class="vd-enq-note">We reply within one working day</p>
    <?php endif; ?>
  </div>
</section>

<?php if ($related): ?>
    <section class="vd-rel" data-tone="night">
      <div class="container">
        <?= $vdKick('09', 'related', 'lime') ?>
        <h2 class="vd-h2">More from our <em><?= e(strtolower($team['name'])) ?> team.</em></h2>
        <div class="svc-grid"><?php foreach ($related as $k => $r)
            echo svc_card($k, $r); ?></div>
      </div>
    </section>
<?php endif; ?>

<!-- full-screen player for the showreel -->
<div class="vd-lb" data-lb hidden role="dialog" aria-modal="true" aria-label="Video player">
  <div class="vd-lb-box">
    <button type="button" class="vd-lb-x" data-lb-close aria-label="Close"><?= $vdIc('x') ?></button>
    <div class="vd-lb-media" data-lb-media></div>
    <p class="vd-lb-cap" data-lb-cap></p>
  </div>
</div>

<?php require APP_ROOT . '/includes/footer.php'; ?>
