<?php
/* =====================================================================
   INFLUENCER MARKETING — custom service page (loaded from service.php)
   Same colours / fonts as the other service pages (Anton + Instrument
   Serif · cream · purple-black · violet · pink · lime · sun), dark on top.
   Hero: our cartoon creator steps out of a giant phone, takes a selfie
   and throws a peace sign; Stories / Reels / UGC go round him, hearts
   and a verified badge float. Under it: the kinds of influencers we run.
   Then: the problem as a deck of creator cards you swipe through, the
   services on a sideways track, why us as an audience-fit Venn, our
   work (numbers + a brand board with each brand's campaign and reels),
   FAQ, let's talk, related.
   Text comes from includes/services-data.php ('influencer-marketing').
   Styles: assets/css/influencer.css   ·   Animation: assets/js/influencer.js

   Creator names, follower counts, chats and reports on this page are
   SAMPLES / illustrations that show how things work — not client results.
   ===================================================================== */

/* Small icons used only on this page (Lucide-style, ISC licence) */
$ifIcons = [
  'languages' => '<path d="m5 8 6 6M4 14l6-6 2-3M2 5h12M7 2h1M22 22l-5-10-5 10M14 18h6"/>',
  'laugh' => '<circle cx="12" cy="12" r="10"/><path d="M18 13a6 6 0 0 1-6 5 6 6 0 0 1-6-5h12ZM9 9h.01M15 9h.01"/>',
  'clapper' => '<path d="M20.2 6 3 11l-.9-2.4c-.3-1.1.3-2.2 1.3-2.5l13.5-4c1.1-.3 2.2.3 2.5 1.3ZM6.2 5.3l3.1 3.9M12.4 3.4l3.1 4"/><path d="M3 11h18v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2Z"/>',
  'stories' => '<circle cx="12" cy="12" r="9.5" stroke-dasharray="3.2 2.4"/><circle cx="12" cy="12" r="4.5"/>',
  'reels' => '<rect x="3" y="3" width="18" height="18" rx="4"/><path d="M3 8h18M8 3l3 5M14 3l3 5"/><path d="m10 12 5 2.8-5 2.8Z"/>',
  'flag' => '<path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1zM4 22v-7"/>',
  'clip' => '<path d="m21.44 11.05-9.19 9.19a6 6 0 0 1-8.49-8.49l8.57-8.57A4 4 0 1 1 18 8.84l-8.59 8.57a2 2 0 0 1-2.83-2.83l8.49-8.48"/>',
  'chart' => '<path d="M3 3v16a2 2 0 0 0 2 2h16"/><path d="M18 17V9M13 17V5M8 17v-3"/>',
];
$ifIc = function (string $n, string $c = 'ic') use ($ifIcons): string {
  if (!isset($ifIcons[$n]))
    return icon($n, $c);   // fall back to the site-wide icon set
  return '<svg class="' . e($c) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $ifIcons[$n] . '</svg>';
};
/* section kicker: #01  the problem */
$ifKick = fn(string $n, string $label, string $cls = ''): string =>
  '<p class="if-kick ' . e($cls) . '"><b>#' . e($n) . '</b><span>' . e($label) . '</span></p>';
/* heading with its last words lit: "Why most influencer campaigns <em>don’t deliver</em>" */
$ifHead = function (string $t, int $last = 2): string {
  $w = preg_split('/\s+/', trim($t));
  $tail = array_splice($w, -min($last, count($w) - 1));
  return e(implode(' ', $w)) . ' <em>' . e(implode(' ', $tail)) . '</em>';
};
/* a little cartoon face for the sample creator cards: [skin, hair, background] */
$ifFace = function (array $c, string $cls = 'if-av'): string {
  [$sk, $hr, $bg] = $c;
  return '<span class="' . e($cls) . '" style="--av:' . e($bg) . '" aria-hidden="true"><svg viewBox="0 0 40 40">'
    . '<circle cx="20" cy="22" r="11" fill="' . e($sk) . '" stroke="#211b36" stroke-width="2"/>'
    . '<path d="M8.5 21c-1-8 4.5-13 11.5-13s12.5 5 11.5 13c-2-3-5-5-7-5.5-2 2-7 3-12 1.5-1.5 1-3 2.5-4 4z" fill="' . e($hr) . '" stroke="#211b36" stroke-width="2" stroke-linejoin="round"/>'
    . '<path d="M16 23.5h.01M24 23.5h.01" stroke="#211b36" stroke-width="2.6" stroke-linecap="round"/>'
    . '<path d="M16.5 27.5c2 1.8 5 1.8 7 0" fill="none" stroke="#211b36" stroke-width="1.8" stroke-linecap="round"/></svg></span>';
};
$ifFaces = [
  ['#f2ad80', '#2a2140', '#ff8ccf'],
  ['#c98a5e', '#1d1730', '#d4f36b'],
  ['#f6c4a0', '#7a4a2a', '#c9bcff'],
  ['#e0a073', '#2a2140', '#ffd23f'],
  ['#b97b52', '#3d2a1c', '#8be3c9'],
  ['#f2ad80', '#5b3cf2', '#ff8a5b'],
];

/* the H1 is split in two: the "agency in Panchkula" line small on top, the promise big */
$ifH1 = $s['h1'];
$ifCut = stripos($ifH1, ' That ');
$ifH1a = $ifCut === false ? '' : substr($ifH1, 0, $ifCut);
$ifH1b = $ifCut === false ? $ifH1 : substr($ifH1, $ifCut + 1);

/* contact page with this service already picked in its form */
$ifQuote = page_url('contact') . '?service=' . rawurlencode($s['name']) . '#proposal';
$ifWa = whatsapp_link('Hi Hashtag Media, I want to plan an influencer campaign.');

/* ---------------------------------------------------------------------
   HERO · "Which one do you need?" — the kinds of influencer campaigns
   [title, line under it, icon, tile colour, link (null = contact form)]
   --------------------------------------------------------------------- */
$ifTypes = [
  ['Barter Influencers', 'Product in exchange for content', 'gift', '#ffd23f', null],
  ['Micro Influencers', '10K – 100K followers', 'smartphone', '#8b7bff', null],
  ['Macro Influencers', '100K – 1M+ followers', 'rocket', '#c9bcff', null],
  ['Store Visit Influencers', 'Online buzz → in-store footfall', 'store', '#d4f36b', null],
  ['Regional Creators', 'Local language, local trust', 'languages', '#ff8a5b', null],
  ['City Pages', 'Local pages, city-wide reach', 'pin', '#e9e3fb', null],
  ['PR & Meme Pages', 'Trend-led buzz', 'laugh', '#ff8ccf', null],
  ['UGC / Testimonial Videos', 'No posting needed', 'clapper', '#f4efe6', service('ugc-video-creation') ? service_url('ugc-video-creation') : null],
];

/* ---------------------------------------------------------------------
   01 · PROBLEM — one sample creator card per point: [stamp, face]
   (the point itself comes from services-data.php, in the same order)
   --------------------------------------------------------------------- */
$ifFlags = [
  ['Wrong fit', 0],
  ['Just likes', 1],
  ['No data', 2],
  ['Time sink', 3],
  ['Guesswork', 4],
];

/* 02 · SERVICES — [tile colour class, what the little screen shows] */
$ifSvc = ['c-lilac', 'c-pink', 'c-lime', 'c-sun'];

/* 03 · WHY US — a short title for each point */
$ifWhy = [
  ['Audience fit first', 'Influencer selection based on audience fit, not just follower count'],
  ['Part of the bigger plan', 'Campaigns connected to your broader social media and brand strategy'],
  ['Clear reporting', 'Clear reporting on reach, engagement, and campaign performance'],
  ['Never a one-off post', 'A campaign that fits into your broader social and brand strategy, not a standalone activity'],
];

/* ---------------------------------------------------------------------
   04 · OUR WORK — numbers and brands from the Hashtag Media influencer
   deck. [number to count to (or text), after it, label, colour, badge]
   --------------------------------------------------------------------- */
$ifStats = [
  [60, '', 'Influencers in a single day', 'lime', 'Our record'],
  [500, '+', 'Creators on KFC campaigns across North India', '', ''],
  [100, '+', 'Croma collaborations across India', '', ''],
  ['Pan India', '', 'Campaigns from the Tricity to Bangalore', 'pan', ''],
];
/* one entry per brand, in the deck's order.
   logo: [width, height] of assets/img/influencer/logos/<slug>.webp (null = name only)
   fill: the logo is a full square picture · shots: reels in assets/img/influencer/work/<slug>-1..n.webp
   no 'text' = logo only, no campaign panel */
$ifBrands = [
  'kfc' => [
    'name' => 'KFC',
    'logo' => [157, 148],
    'shots' => 4,
    'tags' => ['Offer campaigns', 'North India', '500+ creators'],
    'text' => [
      'Managing influencer-led campaigns for KFC, including BOGO Offer, Epic Savers, Epic Weekender, and Epic Feast across multiple cities in North India.',
      'Strategised and managed creator-driven campaigns with 500+ influencers to boost engagement, increase store footfall and enhance brand visibility through impactful social media content.'
    ]
  ],
  'titan' => [
    'name' => 'Titan',
    'logo' => [94, 86],
    'shots' => 4,
    'tags' => ['In-store treasure hunt', '30+ creators'],
    'text' => [
      'Executed an engaging influencer-led campaign for Titan Watches featuring a treasure hunt experience across selected stores. Collaborated with 30+ creators, including Digvijay Rathee, Pallak, and Nikhil, to create excitement and drive audience participation.',
      'Influencers promoted the campaign through social media content, encouraging followers to visit stores and participate in the hunt to win Titan watches. The campaign generated strong social media buzz, increased store footfall, and high audience engagement.'
    ],
    'quote' => 'Really happy with the final videos, thanks for all the hard work & quick turnaround'
  ],
  'oppo' => [
    'name' => 'Oppo',
    'logo' => [150, 34],
    'shots' => 4,
    'tags' => ['Store launches', 'Tech creators'],
    'text' => [
      'Executed influencer-led campaigns for Oppo’s new store launches by collaborating with tech creators to host interactive in-store tech sessions and product experiences.',
      'Influencers created engaging social media content around Oppo’s latest devices, showcased key features, and interacted with customers during launch events. The campaign helped generate strong brand awareness, increased store footfall, and achieved high audience engagement across digital platforms.'
    ]
  ],
  'makemytrip' => [
    'name' => 'MakeMyTrip',
    'logo' => [112, 44],
    'shots' => 2,
    'tags' => ['Lounge store launch', 'Mohali'],
    'text' => [
      'Handled influencer collaborations for the launch of MakeMyTrip’s first lounge store in Mohali, creating strong digital buzz around the grand opening event.',
      'Lifestyle and local influencers shared their experience through engaging social media content, helping boost audience engagement, brand visibility and online reach across platforms.'
    ]
  ],
  'van-heusen' => [
    'name' => 'Van Heusen',
    'logo' => [299, 266],
    'fill' => true,
    'shots' => 4,
    'tags' => ['Store visits', 'Fashion creators'],
    'text' => [
      'Managed store-level influencer promotions for Van Heusen by collaborating with fashion and lifestyle creators to enhance brand visibility and drive customer engagement.',
      'Influencers visited the stores, showcased the latest collections through engaging social media content, and helped create a strong fashion-focused presence across digital platforms.'
    ],
    'quote' => 'The content has come out nicely and matches our expectations, Great work team!'
  ],
  'croma' => [
    'name' => 'Croma',
    'logo' => [196, 54],
    'shots' => 8,
    'tags' => ['100+ collaborations', 'Pan India', 'Mom & lifestyle creators'],
    'text' => [
      'Curated and managed 100+ influencer collaborations across Pan India for Croma by onboarding mom & lifestyle creators to showcase a wide range of home appliances, including refrigerators, TVs, washing machines & other electronic products.',
      'Influencers created relatable and engaging content around everyday home needs, helping increase product awareness, customer interest, and digital engagement across social media platforms while strengthening Croma’s presence across multiple cities in India.'
    ],
    'quote' => 'Nicely executed the job within stipulated time really appreciate your efforts 🥳'
  ],
  'california-almonds' => [
    'name' => 'California Almonds',
    'logo' => [128, 67],
    'shots' => 1,
    'tags' => ['Press conference', 'On-ground content'],
    'text' => [
      'Coordinated influencer participation for California Almonds at a press conference event, where creators captured and shared engaging on-ground content across social media platforms.',
      'Influencers created videos, event highlights, and interactive content that helped increase brand visibility, audience engagement, and digital reach around the campaign.'
    ],
    'quote' => 'The videos have turned out to be really good. Thanks for the support'
  ],
  'scoop-wonder' => [
    'name' => 'Scoop Wonder',
    'logo' => [300, 128],
    'shots' => 4,
    'tags' => ['Monthly creator visits', 'Food & lifestyle'],
    'text' => [
      'Managing social media and influencer marketing for Scoop Wonder by regularly collaborating with lifestyle and food creators to enhance brand visibility and audience engagement.',
      'Through monthly influencer visits and engaging digital content, we help create consistent online buzz, increase reach and strengthen the brand’s social media presence.'
    ]
  ],
  'havells' => [
    'name' => 'Havells',
    'logo' => [197, 135],
    'shots' => 1,
    'tags' => ['Store visits', 'Local creators'],
    'text' => [
      'Organised influencer store visits for Havells by collaborating with lifestyle and local creators to enhance brand visibility and customer engagement.',
      'Influencers explored the store experience and showcased Havells products through engaging social media content, helping create strong digital reach and audience interaction.'
    ]
  ],
  'kiev' => ['name' => 'Kiev', 'logo' => [270, 270], 'fill' => true],
  'five-rivers' => [
    'name' => 'Punjab Kinnows',
    'logo' => [143, 96],
    'alt' => 'Punjab Agro’s Five Rivers',
    'shots' => 4,
    'tags' => ['Health & food creators'],
    'text' => [
      'Curated influencer campaigns for Punjab Kinnows by collaborating with health and food creators to highlight the freshness, taste, and nutritional benefits of the fruit.',
      'Influencers created engaging content around juices, smoothies and healthy lifestyle consumption, helping increase product awareness, audience engagement, and overall brand visibility across social media platforms.'
    ]
  ],
  'unilet' => [
    'name' => 'Unilet',
    'logo' => null,
    'shots' => 4,
    'tags' => ['Store launches', 'Local creators'],
    'text' => [
      'Managed influencer promotions for Unilet’s new store launches by collaborating with creators to generate excitement and increase local visibility around the openings.',
      'Influencers shared engaging content showcasing the store experience, product range and launch atmosphere, helping boost audience engagement and drive footfall to the new locations.'
    ]
  ],
  'play-salon' => [
    'name' => 'Play Salon',
    'logo' => [158, 113],
    'shots' => 4,
    'tags' => ['Store launches', 'Bangalore'],
    'text' => [
      'Handled influencer marketing for Play Salon’s new Bangalore store launches by collaborating with beauty and lifestyle creators to create awareness around the openings.',
      'Influencers shared their salon experiences, showcased services and ambience, and promoted the new locations through engaging social media content, helping drive strong digital engagement and increased footfall.'
    ]
  ],
  'ashok-jewels' => [
    'name' => 'Ashok Jewels',
    'logo' => [171, 148],
    'fill' => true,
    'shots' => 4,
    'tags' => ['Store launch', 'With Mugdha Godse'],
    'text' => [
      'Planned influencer activities for the launch of Ashok Jewels’ new store by collaborating with fashion and lifestyle creators to showcase the latest jewellery collection and exclusive offers.',
      'The event was further highlighted by the presence of Mugdha Godse, creating strong social media buzz and audience excitement. Influencers shared engaging content around the store experience, helping drive brand visibility, engagement, and store footfall.'
    ]
  ],
];
/* a brand's logo (or its name, when there is no logo, or its file is not on the server) */
$ifLogo = function (string $slug, array $b): string {
  if (empty($b['logo']) || !is_file(APP_ROOT . '/assets/img/influencer/logos/' . $slug . '.webp'))
    return '<span class="if-wm">' . e($b['name']) . '</span>';
  [$w, $h] = $b['logo'];
  return '<img src="' . e(asset('img/influencer/logos/' . $slug . '.webp')) . '" alt="' . e(($b['alt'] ?? $b['name']) . ' logo') . '" width="' . (int) $w . '" height="' . (int) $h . '" loading="lazy" decoding="async">';
};
$ifCases = array_filter($ifBrands, fn($b) => !empty($b['text']));

/* hero props: a glossy heart, the verified badge, a star, a comment bubble */
$ifHeart = '<svg viewBox="0 0 64 58"><path d="M32 54C14 42 4 30 4 18 4 9 11 3 19 3c6 0 10 3 13 8 3-5 7-8 13-8 8 0 15 6 15 15 0 12-10 24-28 36Z" fill="#ff5fa8" stroke="#211b36" stroke-width="3.5" stroke-linejoin="round"/><path d="M13 17c1-5 5-8 10-7" fill="none" stroke="#fff" stroke-width="4.5" stroke-linecap="round" opacity=".85"/><path d="M45 44c4-4 8-9 10-14" fill="none" stroke="#c43c83" stroke-width="4" stroke-linecap="round" opacity=".55"/></svg>';
$ifBadgePts = [];
for ($i = 0; $i < 32; $i++) {
  $a = $i / 32 * M_PI * 2;
  $r = $i % 2 ? 26.5 : 31;
  $ifBadgePts[] = round(32 + cos($a) * $r, 2) . ',' . round(32 + sin($a) * $r, 2);
}
$ifBadge = '<svg viewBox="0 0 64 64"><polygon points="' . implode(' ', $ifBadgePts) . '" fill="#5b3cf2" stroke="#211b36" stroke-width="3.5" stroke-linejoin="round"/><circle cx="32" cy="32" r="18" fill="#7d66ff"/><path d="m22 32.5 7 7 13-14" fill="none" stroke="#fff" stroke-width="6" stroke-linecap="round" stroke-linejoin="round"/><path d="M14 24c2-5 6-9 11-11" fill="none" stroke="#fff" stroke-width="3.5" stroke-linecap="round" opacity=".55"/></svg>';
$ifStar = '<svg viewBox="0 0 64 62"><path d="M32 4l8.2 17.6 19.3 2.3-14.2 13.2 3.8 19.1L32 46.6l-17.1 9.6 3.8-19.1L4.5 23.9l19.3-2.3Z" fill="#ffd23f" stroke="#211b36" stroke-width="3.5" stroke-linejoin="round"/><path d="M22 27l6-1" fill="none" stroke="#fff" stroke-width="4" stroke-linecap="round" opacity=".8"/></svg>';
$ifBubble = '<svg viewBox="0 0 78 70"><path d="M14 4h50c6 0 10 4 10 10v28c0 6-4 10-10 10H34L18 66l2-14h-6C8 52 4 48 4 42V14C4 8 8 4 14 4Z" fill="#fffdf8" stroke="#211b36" stroke-width="3.5" stroke-linejoin="round"/><path d="M39 43c-9-6-14-11-14-17 0-4 3-7 7-7 3 0 5 2 7 4 2-2 4-4 7-4 4 0 7 3 7 7 0 6-5 11-14 17Z" fill="#ff5fa8" stroke="#211b36" stroke-width="3" stroke-linejoin="round"/></svg>';

require APP_ROOT . '/includes/header.php';
?>

<!-- =====================================================================
     HERO — our creator steps out of the phone (influencer.js brings him
     in, plays the selfie, floats the props and runs the orbit)
     ===================================================================== -->
<section class="if-hero" data-tone="ink" data-hero>
  <div class="if-hero-bg" aria-hidden="true"><i class="b1"></i><i class="b2"></i></div>
  <div class="container if-hero-grid">
    <div class="if-hero-copy">
      <div data-hin><?= breadcrumbs($crumbs) ?></div>
      <h1 class="if-h1">
        <?php if ($ifH1a !== ''): ?><span class="if-h1-k" data-hin><i class="if-dot"
              aria-hidden="true"></i><?= e($ifH1a) ?></span><?php endif; ?>
        <span class="if-h1-b"><?php
        $w = preg_split('/\s+/', trim($ifH1b));
        $tail = array_splice($w, -3);
        $mid = array_splice($w, (int) floor(count($w) / 2));
        echo '<span class="ln"><span>' . e(implode(' ', $w)) . '</span></span> <span class="ln"><span>' . e(implode(' ', $mid)) . '</span></span> <span class="ln lit"><span><em>' . e(implode(' ', $tail)) . '</em></span></span>';
        ?></span>
      </h1>
      <p class="if-lead" data-hin><?= e($s['intro']) ?></p>
      <div class="if-ctas" data-hin>
        <a class="if-btn lime magnetic" href="<?= e($ifQuote) ?>"><?= e($s['cta']) ?>
          <?= icon('arrow-right', 'ic ic-sm') ?></a>
        <a class="if-btn line" href="#services"><?= icon('sparkles', 'ic ic-sm') ?> See how it works</a>
      </div>
      <?php if (config('rating')): ?>
        <a class="if-rate" data-hin href="<?= e(config('google_reviews_url')) ?>" target="_blank" rel="noopener"><span
            class="if-stars"><?= str_repeat(icon('star', 'ic ic-xs'), 5) ?></span><b><?= e(config('rating')) ?>/5</b> from
          <?= (int) config('reviews_count') ?>+ Google reviews</a>
      <?php endif; ?>
    </div>

    <div class="if-stage" data-stage aria-hidden="true">
      <div class="if-orbit" data-orbit>
        <span class="if-ring"></span>
        <span class="if-oc" data-oc="-62"><?= $ifIc('stories', 'ic') ?> Stories</span>
        <span class="if-oc" data-oc="8"><?= $ifIc('reels', 'ic') ?> Reels</span>
        <span class="if-oc" data-oc="196"><?= $ifIc('clapper', 'ic') ?> UGC</span>
      </div>
      <div class="if-glow"></div>
      <div class="if-fig" data-fig>
        <svg class="if-man" viewBox="0 0 560 720" width="560" height="720" aria-hidden="true" focusable="false">
          <defs>
            <linearGradient id="ifPhF" x1="0" y1="0" x2="1" y2="1">
              <stop offset="0" stop-color="#9d8cff" />
              <stop offset=".55" stop-color="#6a4cf5" />
              <stop offset="1" stop-color="#4a2fd6" />
            </linearGradient>
            <linearGradient id="ifScr" x1="0" y1="0" x2="0" y2="1">
              <stop offset="0" stop-color="#b7a9ff" />
              <stop offset=".5" stop-color="#7d66ff" />
              <stop offset="1" stop-color="#5233ee" />
            </linearGradient>
            <radialGradient id="ifScrG" cx=".5" cy=".42" r=".6">
              <stop offset="0" stop-color="#fff" stop-opacity=".55" />
              <stop offset="1" stop-color="#fff" stop-opacity="0" />
            </radialGradient>
            <radialGradient id="ifFlashG">
              <stop offset="0" stop-color="#fff" />
              <stop offset=".25" stop-color="#fffbe6" stop-opacity=".95" />
              <stop offset=".55" stop-color="#fff2b0" stop-opacity=".45" />
              <stop offset="1" stop-color="#fff2b0" stop-opacity="0" />
            </radialGradient>
            <radialGradient id="ifFlashW">
              <stop offset="0" stop-color="#fffbe6" stop-opacity=".5" />
              <stop offset="1" stop-color="#fffbe6" stop-opacity="0" />
            </radialGradient>
            <clipPath id="ifScrClip">
              <rect x="166" y="164" width="226" height="504" rx="32" />
            </clipPath>
          </defs>
          <g class="if-ph">
            <rect x="164" y="160" width="262" height="540" rx="46" fill="#2a1a86" stroke="#211b36" stroke-width="5" />
            <rect x="150" y="148" width="262" height="540" rx="46" fill="url(#ifPhF)" stroke="#211b36"
              stroke-width="5" />
            <rect x="412" y="250" width="9" height="60" rx="4" fill="#3d24c4" stroke="#211b36" stroke-width="3" />
            <rect x="166" y="164" width="226" height="504" rx="32" fill="url(#ifScr)" stroke="#211b36"
              stroke-width="4" />
            <rect class="if-ph-glow" x="166" y="164" width="226" height="504" rx="32" fill="url(#ifScrG)" />
            <path d="M200 168 L262 168 L196 640 L170 640 Z" fill="#fff" opacity=".1" />
            <rect x="246" y="176" width="70" height="17" rx="8.5" fill="#211b36" />
          </g>
          <g class="if-guy">
            <g class="if-legb" clip-path="url(#ifScrClip)">
              <g>
                <path d="M338 452 L362 560 L356 628" fill="none" stroke="#211b36" stroke-width="74"
                  stroke-linecap="round" stroke-linejoin="round" />
                <path d="M338 452 L362 560 L356 628" fill="none" stroke="#2f2750" stroke-width="64"
                  stroke-linecap="round" stroke-linejoin="round" />
              </g>
              <path
                d="M330 612 C334 596 372 594 396 606 C420 618 428 640 414 650 C396 662 346 660 334 650 C326 642 326 626 330 612 Z"
                fill="#fffdf8" stroke="#211b36" stroke-width="5" stroke-linejoin="round" stroke-linecap="round" />
              <path d="M330 640 C350 652 396 654 418 644" fill="none" stroke="#d4f36b" stroke-width="9"
                stroke-linecap="round" />
              <rect x="166" y="164" width="226" height="504" fill="#5233ee" opacity=".22" />
            </g>
            <g class="if-legf">
              <path d="M210 448 L376 448 C380 468 374 484 362 490 L222 490 C208 484 204 466 210 448 Z" fill="#2f2750"
                stroke="#211b36" stroke-width="5" stroke-linejoin="round" stroke-linecap="round" />
              <g>
                <path d="M262 478 L224 566 L238 632" fill="none" stroke="#211b36" stroke-width="82"
                  stroke-linecap="round" stroke-linejoin="round" />
                <path d="M262 478 L224 566 L238 632" fill="none" stroke="#2f2750" stroke-width="72"
                  stroke-linecap="round" stroke-linejoin="round" />
              </g>
              <path d="M226 560 C234 568 244 570 252 566" fill="none" stroke="#211b36" stroke-width="3.5"
                stroke-linecap="round" opacity=".55" />
              <g transform="rotate(22 236 516)">
                <path d="M222 500 H252 V534 C252 538 250 540 246 540 H228 C224 540 222 538 222 534 Z" fill="#231c40"
                  stroke="#211b36" stroke-width="3.5" stroke-linejoin="round" stroke-linecap="round" />
                <path d="M222 510 H252" stroke="#211b36" stroke-width="3" opacity=".6" />
              </g>
              <path d="M300 452 V488" stroke="#211b36" stroke-width="3" opacity=".35" />
              <path
                d="M164 668 C164 632 196 616 236 616 C278 616 310 630 318 656 C324 678 312 702 280 710 C240 718 194 716 174 706 C164 698 162 684 164 668 Z"
                fill="#fffdf8" stroke="#211b36" stroke-width="5" stroke-linejoin="round" stroke-linecap="round" />
              <path d="M168 692 C200 708 270 712 314 686" fill="none" stroke="#d4f36b" stroke-width="12"
                stroke-linecap="round" />
              <path d="M184 676 C196 664 216 660 236 662" fill="none" stroke="#211b36" stroke-width="3" opacity=".4" />
              <path d="M210 640 L236 650 M222 632 L250 642" stroke="#211b36" stroke-width="4" stroke-linecap="round" />
              <path
                d="M204 622 C204 610 220 604 240 604 C260 604 274 610 274 622 C274 632 258 638 240 638 C220 638 204 632 204 622 Z"
                fill="#231c40" stroke="#211b36" stroke-width="4" stroke-linejoin="round" stroke-linecap="round" />
            </g>
            <path
              d="M226 292 C222 254 250 236 290 236 C330 236 360 254 356 292 C340 278 316 270 290 270 C264 270 242 278 226 292 Z"
              fill="#e46fb0" stroke="#211b36" stroke-width="5" stroke-linejoin="round" stroke-linecap="round" />
            <g class="if-body">
              <path
                d="M214 300 C222 282 250 272 290 272 C330 272 360 282 370 300 C384 340 386 396 378 440 L206 440 C198 396 200 340 214 300 Z"
                fill="#ff8ccf" stroke="#211b36" stroke-width="5" stroke-linejoin="round" stroke-linecap="round" />
              <path d="M360 306 C374 346 376 396 370 438 L346 438 C354 396 354 346 346 312 Z" fill="#e46fb0" />
              <path d="M268 274 L312 274 L320 440 L262 440 Z" fill="#f4efe6" stroke="#211b36" stroke-width="5"
                stroke-linejoin="round" stroke-linecap="round" />
              <path d="M270 276 C278 292 302 292 310 276" fill="none" stroke="#211b36" stroke-width="4"
                stroke-linecap="round" />
              <circle cx="291" cy="352" r="17" fill="#d4f36b" stroke="#211b36" stroke-width="4" /><text x="291" y="361"
                text-anchor="middle" font-family="Anton,Impact,sans-serif" font-size="24" fill="#211b36">#</text>
              <path d="M262 274 C258 330 256 390 258 440 L268 440 C266 390 268 330 272 276 Z" fill="#c9559a"
                stroke="#211b36" stroke-width="3.5" stroke-linejoin="round" stroke-linecap="round" />
              <path d="M318 274 C322 330 324 390 322 440 L312 440 C314 390 312 330 308 276 Z" fill="#c9559a"
                stroke="#211b36" stroke-width="3.5" stroke-linejoin="round" stroke-linecap="round" />
              <path d="M262 284 V344 M318 284 V344" stroke="#f4efe6" stroke-width="5" stroke-linecap="round" />
              <path d="M262 344 V356 M318 344 V356" stroke="#d4f36b" stroke-width="9" stroke-linecap="round" />
              <path d="M204 428 L380 428 C382 440 382 452 378 462 L206 462 C202 452 202 440 204 428 Z" fill="#c9559a"
                stroke="#211b36" stroke-width="5" stroke-linejoin="round" stroke-linecap="round" />
              <path d="M228 434 V456 M252 434 V456 M276 434 V456 M300 434 V456 M324 434 V456 M348 434 V456"
                stroke="#211b36" stroke-width="2" opacity=".35" />
            </g>
            <g class="if-armp">
              <g>
                <path d="M364 306 L428 392 L462 330" fill="none" stroke="#211b36" stroke-width="60"
                  stroke-linecap="round" stroke-linejoin="round" />
                <path d="M364 306 L428 392 L462 330" fill="none" stroke="#ff8ccf" stroke-width="50"
                  stroke-linecap="round" stroke-linejoin="round" />
              </g>
              <path d="M444 372 L462 332" stroke="#e46fb0" stroke-width="14" stroke-linecap="round" />
              <g>
                <path d="M458 338 L466 322" fill="none" stroke="#211b36" stroke-width="50" stroke-linecap="round"
                  stroke-linejoin="round" />
                <path d="M458 338 L466 322" fill="none" stroke="#c9559a" stroke-width="40" stroke-linecap="round"
                  stroke-linejoin="round" />
              </g>
              <g class="if-peace">
                <g>
                  <path d="M466 300 L456 236" fill="none" stroke="#211b36" stroke-width="27" stroke-linecap="round"
                    stroke-linejoin="round" />
                  <path d="M466 300 L456 236" fill="none" stroke="#f2ad80" stroke-width="17" stroke-linecap="round"
                    stroke-linejoin="round" />
                </g>
                <g>
                  <path d="M480 300 L500 240" fill="none" stroke="#211b36" stroke-width="27" stroke-linecap="round"
                    stroke-linejoin="round" />
                  <path d="M480 300 L500 240" fill="none" stroke="#f2ad80" stroke-width="17" stroke-linecap="round"
                    stroke-linejoin="round" />
                </g>
                <path
                  d="M446 300 C446 284 458 276 474 276 C492 276 500 290 498 306 C496 322 484 330 470 330 C454 330 446 316 446 300 Z"
                  fill="#f2ad80" stroke="#211b36" stroke-width="5" stroke-linejoin="round" stroke-linecap="round" />
                <path d="M452 300 C460 294 472 296 478 304" fill="none" stroke="#211b36" stroke-width="4"
                  stroke-linecap="round" />
                <path d="M486 312 C490 310 494 312 496 316" fill="none" stroke="#211b36" stroke-width="3.5"
                  stroke-linecap="round" />
              </g>
            </g>
            <g class="if-head">
              <g transform="rotate(-5 290 200)">
                <g>
                  <path d="M290 226 L290 262" fill="none" stroke="#211b36" stroke-width="44" stroke-linecap="round"
                    stroke-linejoin="round" />
                  <path d="M290 226 L290 262" fill="none" stroke="#f2ad80" stroke-width="34" stroke-linecap="round"
                    stroke-linejoin="round" />
                </g>
                <path d="M276 246 C284 254 298 254 306 246" fill="none" stroke="#d98e62" stroke-width="8"
                  stroke-linecap="round" />
                <path d="M218 158 C214 146 226 140 234 150 L236 182 C226 186 220 172 218 158 Z" fill="#f2ad80"
                  stroke="#211b36" stroke-width="5" stroke-linejoin="round" stroke-linecap="round" />
                <path d="M362 158 C366 146 354 140 346 150 L344 182 C354 186 360 172 362 158 Z" fill="#f2ad80"
                  stroke="#211b36" stroke-width="5" stroke-linejoin="round" stroke-linecap="round" />
                <path
                  d="M228 150 C228 104 254 82 290 82 C326 82 352 104 352 150 C352 196 326 236 290 236 C254 236 228 196 228 150 Z"
                  fill="#f2ad80" stroke="#211b36" stroke-width="5" stroke-linejoin="round" stroke-linecap="round" />
                <path
                  d="M336 112 C350 136 352 170 340 198 C328 222 308 234 290 236 C316 226 334 200 338 170 C340 150 340 130 336 112 Z"
                  fill="#d98e62" />
                <circle cx="232" cy="128" r="25" fill="#211b36" />
                <circle cx="240" cy="104" r="27" fill="#211b36" />
                <circle cx="258" cy="86" r="29" fill="#211b36" />
                <circle cx="282" cy="76" r="30" fill="#211b36" />
                <circle cx="306" cy="78" r="29" fill="#211b36" />
                <circle cx="328" cy="90" r="28" fill="#211b36" />
                <circle cx="344" cy="110" r="26" fill="#211b36" />
                <circle cx="350" cy="132" r="22" fill="#211b36" />
                <circle cx="230" cy="150" r="18" fill="#211b36" />
                <circle cx="352" cy="152" r="17" fill="#211b36" />
                <circle cx="270" cy="98" r="25" fill="#211b36" />
                <circle cx="300" cy="96" r="25" fill="#211b36" />
                <circle cx="322" cy="104" r="23" fill="#211b36" />
                <circle cx="232" cy="128" r="20" fill="#2a2140" />
                <circle cx="240" cy="104" r="22" fill="#2a2140" />
                <circle cx="258" cy="86" r="24" fill="#2a2140" />
                <circle cx="282" cy="76" r="25" fill="#2a2140" />
                <circle cx="306" cy="78" r="24" fill="#2a2140" />
                <circle cx="328" cy="90" r="23" fill="#2a2140" />
                <circle cx="344" cy="110" r="21" fill="#2a2140" />
                <circle cx="350" cy="132" r="17" fill="#2a2140" />
                <circle cx="230" cy="150" r="13" fill="#2a2140" />
                <circle cx="352" cy="152" r="12" fill="#2a2140" />
                <circle cx="270" cy="98" r="20" fill="#2a2140" />
                <circle cx="300" cy="96" r="20" fill="#2a2140" />
                <circle cx="322" cy="104" r="18" fill="#2a2140" />
                <path d="M236 102 a8 8 0 0 1 14 -6" fill="none" stroke="#463a6b" stroke-width="3.5"
                  stroke-linecap="round" />
                <path d="M260 86 a8 8 0 0 1 14 -6" fill="none" stroke="#463a6b" stroke-width="3.5"
                  stroke-linecap="round" />
                <path d="M288 76 a8 8 0 0 1 14 -6" fill="none" stroke="#463a6b" stroke-width="3.5"
                  stroke-linecap="round" />
                <path d="M314 88 a8 8 0 0 1 14 -6" fill="none" stroke="#463a6b" stroke-width="3.5"
                  stroke-linecap="round" />
                <path d="M332 108 a8 8 0 0 1 14 -6" fill="none" stroke="#463a6b" stroke-width="3.5"
                  stroke-linecap="round" />
                <path d="M274 102 a8 8 0 0 1 14 -6" fill="none" stroke="#463a6b" stroke-width="3.5"
                  stroke-linecap="round" />
                <path d="M304 104 a8 8 0 0 1 14 -6" fill="none" stroke="#463a6b" stroke-width="3.5"
                  stroke-linecap="round" />
                <path d="M228 128 a8 8 0 0 1 14 -6" fill="none" stroke="#463a6b" stroke-width="3.5"
                  stroke-linecap="round" />
                <path d="M246 136 C254 128 266 128 274 134 M306 134 C314 128 326 128 334 136" fill="none"
                  stroke="#211b36" stroke-width="7" stroke-linecap="round" />
                <path d="M252 160 C256 150 266 150 270 160 M310 160 C314 150 324 150 328 160" fill="none"
                  stroke="#211b36" stroke-width="5" stroke-linecap="round" />
                <g fill="#fff" fill-opacity=".16" stroke="#211b36" stroke-width="5">
                  <circle cx="261" cy="158" r="22" />
                  <circle cx="319" cy="158" r="22" />
                </g>
                <path d="M283 156 C287 150 293 150 297 156 M239 154 L230 150 M341 154 L350 150" fill="none"
                  stroke="#211b36" stroke-width="5" stroke-linecap="round" />
                <path d="M248 146 l8 -6 M306 146 l8 -6" stroke="#fff" stroke-width="4" stroke-linecap="round"
                  opacity=".8" />
                <path d="M286 172 C282 184 286 190 294 188" fill="none" stroke="#d98e62" stroke-width="5"
                  stroke-linecap="round" />
                <ellipse cx="246" cy="190" rx="13" ry="8" fill="#ff8ccf" opacity=".5" />
                <ellipse cx="336" cy="190" rx="13" ry="8" fill="#ff8ccf" opacity=".5" />
                <path d="M262 196 C274 200 306 200 320 196 C320 216 306 228 291 228 C276 228 262 216 262 196 Z"
                  fill="#211b36" stroke="#211b36" stroke-width="4" stroke-linejoin="round" stroke-linecap="round" />
                <path d="M268 200 C280 203 302 203 314 200 L312 208 C300 210 282 210 270 208 Z" fill="#fff" />
                <path d="M278 222 C284 214 298 214 304 222 C300 226 296 228 291 228 C286 228 282 226 278 222 Z"
                  fill="#ff7aa8" />
              </g>
            </g>
            <g class="if-arms">
              <g>
                <path d="M222 306 L160 246 L170 158" fill="none" stroke="#211b36" stroke-width="60"
                  stroke-linecap="round" stroke-linejoin="round" />
                <path d="M222 306 L160 246 L170 158" fill="none" stroke="#ff8ccf" stroke-width="50"
                  stroke-linecap="round" stroke-linejoin="round" />
              </g>
              <path d="M168 236 L174 170" stroke="#e46fb0" stroke-width="14" stroke-linecap="round" />
              <g>
                <path d="M170 168 L172 150" fill="none" stroke="#211b36" stroke-width="50" stroke-linecap="round"
                  stroke-linejoin="round" />
                <path d="M170 168 L172 150" fill="none" stroke="#c9559a" stroke-width="40" stroke-linecap="round"
                  stroke-linejoin="round" />
              </g>
              <g class="if-selfie">
                <g transform="rotate(-16 160 86)">
                  <rect x="132" y="36" width="58" height="104" rx="13" fill="#2a2538" stroke="#211b36"
                    stroke-width="5" />
                  <rect x="140" y="44" width="24" height="34" rx="7" fill="#3b3552" stroke="#211b36" stroke-width="3" />
                  <circle cx="152" cy="53" r="5.5" fill="#211b36" stroke="#5b5478" stroke-width="2" />
                  <circle cx="152" cy="69" r="5.5" fill="#211b36" stroke="#5b5478" stroke-width="2" />
                  <circle class="if-flash" cx="174" cy="52" r="4.5" fill="#fff6c8" />
                  <g class="if-flashfx" opacity="0">
                    <circle cx="174" cy="52" r="150" fill="url(#ifFlashW)" />
                    <circle cx="174" cy="52" r="54" fill="url(#ifFlashG)" />
                    <path d="M174 -6 L178 48 L232 52 L178 56 L174 110 L170 56 L116 52 L170 48 Z" fill="#fff"
                      opacity=".95" />
                    <path d="M144 22 L176 50 L204 22 L178 54 L204 82 L174 56 L144 82 L172 52 Z" fill="#fff"
                      opacity=".7" />
                    <circle cx="174" cy="52" r="9" fill="#fff" />
                  </g>
                </g>
                <path
                  d="M150 140 C146 124 156 112 172 112 C188 112 198 124 196 140 C194 156 184 164 170 164 C158 164 152 154 150 140 Z"
                  fill="#f2ad80" stroke="#211b36" stroke-width="5" stroke-linejoin="round" stroke-linecap="round" />
                <g>
                  <path d="M150 124 L184 116" fill="none" stroke="#211b36" stroke-width="21" stroke-linecap="round"
                    stroke-linejoin="round" />
                  <path d="M150 124 L184 116" fill="none" stroke="#f2ad80" stroke-width="13" stroke-linecap="round"
                    stroke-linejoin="round" />
                </g>
                <g>
                  <path d="M152 138 L188 130" fill="none" stroke="#211b36" stroke-width="21" stroke-linecap="round"
                    stroke-linejoin="round" />
                  <path d="M152 138 L188 130" fill="none" stroke="#f2ad80" stroke-width="13" stroke-linecap="round"
                    stroke-linejoin="round" />
                </g>
                <path d="M182 146 C188 142 194 142 196 148" fill="none" stroke="#211b36" stroke-width="3.5"
                  stroke-linecap="round" />
              </g>
            </g>
          </g>
        </svg>
      </div>
      <span class="if-prop pr-h1" data-prop data-d="1.2"><?= $ifHeart ?></span>
      <span class="if-prop pr-badge" data-prop data-d=".8"><?= $ifBadge ?></span>
      <span class="if-prop pr-h2" data-prop data-d="1"><?= $ifHeart ?></span>
      <span class="if-prop pr-bub" data-prop data-d="1.4"><?= $ifBubble ?></span>
      <span class="if-prop pr-star" data-prop data-d=".9"><?= $ifStar ?></span>
      <span class="if-likes" data-likes></span>
    </div>
  </div>

  <!-- the kinds of influencer campaigns -->
  <div class="container if-types">
    <p class="if-types-q" data-hin>Which one do you need? <span aria-hidden="true">👇</span></p>
    <ul class="if-chips" data-chips>
      <?php foreach ($ifTypes as $i => [$t, $sub, $ic, $col, $href]): ?>
        <li><a class="if-chip" href="<?= e($href ?: $ifQuote) ?>"
            style="--tile:<?= e($col) ?>;--tilt:<?= [-1.2, .8, -.6, 1, -.9, .7, -.5, .9][$i % 8] ?>deg" data-chip>
            <span class="if-chip-ic"><?= $ifIc($ic, 'ic') ?></span>
            <span class="if-chip-t"><b><?= e($t) ?></b><small><?= e($sub) ?></small></span>
          </a></li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<!-- =====================================================================
     01 · PROBLEM — a deck of (sample) creator cards. Scrolling swipes
     them away one by one; each one is a reason campaigns don't deliver.
     The last card is the fix. (Without JS: the cards sit in a grid.)
     ===================================================================== -->
<section class="if-prob" id="problem" data-tone="paper" data-prob>
  <div class="container if-prob-grid">
    <div class="if-prob-head">
      <?= $ifKick('01', 'the problem') ?>
      <h2 class="if-h2 lc"><?= $ifHead($s['problem_title'], 2) ?></h2>
      <p class="if-lede">The usual reasons a paid collab ends up as just another post. Swipe through them.</p>
      <div class="if-count" aria-hidden="true"><b data-pn>01</b><span>/
          <?= sprintf('%02d', count($s['problems'])) ?></span><span class="if-pbar"><i data-pbar></i></span></div>
      <p class="if-note"><?= $ifIc('flag', 'ic ic-xs') ?> Sample creator cards, for illustration</p>
    </div>
    <div class="if-deck" data-deck>
      <?php foreach ($s['problems'] as $i => $p):
        [$stamp, $fi] = $ifFlags[$i] ?? ['Red flag', $i % 6]; ?>
        <article class="if-card k<?= $i + 1 ?>" data-card style="--r:<?= [-3, 2.5, -1.5, 3, -2][$i % 5] ?>deg">
          <header class="if-card-top">
            <?= $ifFace($ifFaces[$fi % count($ifFaces)]) ?>
            <span class="if-card-who"><b>Creator <?= chr(65 + $i) ?></b><small>Sponsored</small></span>
            <span class="if-flag"><?= $ifIc('flag', 'ic') ?>   <?= sprintf('%02d', $i + 1) ?></span>
          </header>
          <div class="if-vis v<?= $i + 1 ?>" aria-hidden="true">
            <?php if ($i === 0): ?>
              <div class="if-v-big"><b>1.2M</b><small>followers</small></div>
              <p class="if-v-row"><span>Followers</span><i class="bar full"><i></i></i></p>
              <p class="if-v-row"><span>Audience fit</span><i class="bar low"><i></i></i></p>
            <?php elseif ($i === 1): ?>
              <div class="if-v-post"><span class="if-v-img"><?= icon('heart', 'ic') ?></span>
                <div>
                  <p class="if-v-likes"><?= icon('heart', 'ic ic-xs') ?> <b data-likes-n>2,431</b> likes</p>
                  <p class="if-v-dim">Enquiries <b>—</b></p>
                  <p class="if-v-dim">Sales <b>—</b></p>
                </div>
              </div>
            <?php elseif ($i === 2): ?>
              <div class="if-v-rep">
                <p>Did it bring business?</p>
                <div class="if-v-q">?</div>
                <div class="if-v-bars"><i></i><i></i><i></i><i></i></div>
              </div>
            <?php elseif ($i === 3): ?>
              <div class="if-v-dm">
                <p class="me">Hi! Rates for 1 reel + stories?</p>
                <p class="seen"><?= icon('clock', 'ic ic-xs') ?> Seen · 3 days ago</p>
                <p class="me">Just following up 🙂</p>
              </div>
            <?php else: ?>
              <div class="if-v-who">
                <?php foreach ($ifFaces as $fc): ?><span><?= $ifFace($fc, 'if-av sm') ?><i>?</i></span><?php endforeach; ?>
              </div>
            <?php endif; ?>
          </div>
          <p class="if-card-txt"><?= e($p) ?></p>
          <footer class="if-card-act" aria-hidden="true"><span class="no"><?= icon('x', 'ic') ?></span><span
              class="yes"><?= icon('heart', 'ic') ?></span></footer>
          <span class="if-stamp" aria-hidden="true"><?= e($stamp) ?></span>
        </article>
      <?php endforeach; ?>
      <article class="if-card fix" data-card>
        <p class="if-fix-k"><?= icon('sparkles', 'ic ic-sm') ?> The fix</p>
        <p class="if-fix-t">Audience fit <em>first.</em></p>
        <p class="if-fix-p">Creators picked for who follows them, then a campaign that is briefed, run, tracked and
          reported — by one team.</p>
        <a class="if-fix-a" href="#services">See our services <?= icon('arrow-right', 'ic ic-sm') ?></a>
      </article>
    </div>
  </div>
</section>

<!-- =====================================================================
     02 · SERVICES — a sideways track (pinned on wide screens): each
     service with a small screen that plays when it comes in
     ===================================================================== -->
<section class="if-svc" id="services" data-tone="ink" data-svc>
  <div class="if-svc-pin" data-svcpin>
    <div class="if-track" data-track>
      <div class="if-svc-intro">
        <?= $ifKick('02', 'our services', 'lime') ?>
        <h2 class="if-h2 light lc"><?= $ifHead($s['offer_title'], 1) ?></h2>
        <p class="if-lede light">From the first shortlist to the final report, one team runs your influencer campaign.
        </p>
        <p class="if-hint" aria-hidden="true"><span><?= icon('arrow-right', 'ic ic-sm') ?></span> Keep scrolling</p>
      </div>
      <?php foreach ($s['offers'] as $i => [$t, $d]): ?>
        <article class="if-sc <?= e($ifSvc[$i % 4]) ?>" data-sc>
          <div class="if-sc-ui" aria-hidden="true">
            <span class="if-tag">Sample</span>
            <?php if ($i === 0): ?>
              <div class="if-u-find">
                <p class="if-u-search"><?= icon('search', 'ic ic-xs') ?><span>food creators · tricity</span></p>
                <?php foreach ([['Creator A', 'Food', '48K', 86, 0, true], ['Creator B', 'Lifestyle', '1.1M', 24, 2, false], ['Creator C', 'Food', '12K', 91, 3, true]] as [$n, $niche, $f, $fit, $fc, $good]): ?>
                  <div class="if-u-row<?= $good ? ' good' : '' ?>"><?= $ifFace($ifFaces[$fc], 'if-av sm') ?><span
                      class="if-u-n"><b><?= e($n) ?></b><small><?= e($niche) ?> · <?= e($f) ?></small></span><span
                      class="if-u-fit"><i style="--w:<?= (int) $fit ?>%"></i></span><b class="if-u-pc"><?= (int) $fit ?>%</b>
                  </div>
                <?php endforeach; ?>
                <p class="if-u-foot">Ranked by audience fit</p>
              </div>
            <?php elseif ($i === 1): ?>
              <div class="if-u-chat">
                <p class="me"><?= $ifIc('clip', 'ic ic-xs') ?> Hi! Here’s the brief for the café launch</p>
                <p class="them">Love it! What do you need?</p>
                <p class="me">1 reel + 3 stories, launch week</p>
                <p class="them">Done, let’s do it 🤝</p>
                <span class="if-u-ok"><?= icon('check', 'ic ic-xs') ?> Agreed</span>
              </div>
            <?php elseif ($i === 2): ?>
              <div class="if-u-cal">
                <p class="if-u-wk">
                  <span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span><span>Sun</span>
                </p>
                <div class="if-u-days"><?php for ($d2 = 0; $d2 < 7; $d2++): ?><i></i><?php endfor; ?>
                  <span class="if-u-post p1" style="--c:2"><?= $ifFace($ifFaces[0], 'if-av xs') ?> Reel</span>
                  <span class="if-u-post p2" style="--c:4"><?= $ifFace($ifFaces[3], 'if-av xs') ?> Reel</span>
                  <span class="if-u-post p3" style="--c:6"><?= $ifFace($ifFaces[5], 'if-av xs') ?> Story</span>
                </div>
                <p class="if-u-line"><span>#LaunchWeek</span> one message, one week</p>
              </div>
            <?php else: ?>
              <div class="if-u-rep">
                <p class="if-u-h"><?= $ifIc('chart', 'ic ic-xs') ?> Campaign report</p>
                <div class="if-u-kpi"><span><small>Reach</small><i
                      style="--w:88%"></i></span><span><small>Engagement</small><i
                      style="--w:64%"></i></span><span><small>Link clicks</small><i style="--w:46%"></i></span></div>
                <svg class="if-u-line2" viewBox="0 0 200 60" preserveAspectRatio="none">
                  <path d="M0 54 C30 50 44 40 66 36 S110 30 128 20 S170 10 200 4" />
                </svg>
              </div>
            <?php endif; ?>
          </div>
          <div class="if-sc-txt">
            <span class="if-sc-n"><?= sprintf('%02d', $i + 1) ?></span>
            <h3><?= e($t) ?></h3>
            <p><?= e($d) ?></p>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- =====================================================================
     03 · WHY US — the audience-fit Venn: their followers and your
     customers slide together as you scroll; the overlap is the voice
     ===================================================================== -->
<section class="if-why" data-tone="paper" data-why>
  <div class="container if-why-grid">
    <div class="if-why-copy">
      <?= $ifKick('03', 'why us') ?>
      <h2 class="if-h2"><?= $ifHead($s['why_title'], 3) ?></h2>
      <ol class="if-why-list">
        <?php foreach ($ifWhy as $i => [$t, $w]): ?>
          <li data-wi><span class="if-wi-n"><?= icon('check', 'ic ic-sm') ?></span>
            <div>
              <h3><?= e($t) ?></h3>
              <p><?= e($w) ?></p>
            </div>
          </li>
        <?php endforeach; ?>
      </ol>
    </div>
    <figure class="if-venn" data-venn aria-hidden="true">
      <svg viewBox="0 0 600 440">
        <g class="if-vA" data-va>
          <circle cx="210" cy="220" r="160" />
          <?php foreach ([[150, 150], [120, 230], [170, 300], [215, 175], [240, 260], [100, 175], [200, 340], [265, 140]] as [$x, $y]): ?>
            <circle class="pp" cx="<?= $x ?>" cy="<?= $y ?>" r="9" /><?php endforeach; ?>
          <text x="140" y="410">Their followers</text>
        </g>
        <g class="if-vB" data-vb>
          <circle cx="390" cy="220" r="160" />
          <?php foreach ([[450, 150], [480, 230], [430, 300], [385, 175], [360, 260], [500, 175], [400, 340], [335, 140]] as [$x, $y]): ?>
            <circle class="pp" cx="<?= $x ?>" cy="<?= $y ?>" r="9" /><?php endforeach; ?>
          <text x="330" y="410">Your customers</text>
        </g>
        <g class="if-vX" data-vx>
          <rect x="236" y="198" width="128" height="44" rx="22" />
          <text x="300" y="227">Right voice</text>
        </g>
      </svg>
      <figcaption>The creators worth paying are the ones whose followers already look like your customers. That overlap
        is what we look for first.</figcaption>
    </figure>
  </div>
</section>

<!-- =====================================================================
     04 · OUR WORK — the numbers, then the brand board: pick a brand to
     see what we ran for them and the reels creators posted.
     (Without JS every campaign is listed one under the other.)
     ===================================================================== -->
<section class="if-work" id="work" data-tone="ink" data-work>
  <div class="container if-work-in">
    <div class="if-work-head">
      <?= $ifKick('04', 'our work', 'lime') ?>
      <h2 class="if-h2 light">Successful campaigns with <em>leading brands.</em></h2>
      <p class="if-lede light">Pan India influencer campaigns, planned and run from Panchkula: store launches in Mohali,
        salon openings in Bangalore and offer campaigns across North India.</p>
    </div>

    <ul class="if-stats" data-stats>
      <?php foreach ($ifStats as [$num, $suf, $label, $cls, $badge]): ?>
        <li class="if-stat <?= e($cls) ?>">
          <?php if ($badge !== ''): ?><span class="if-stat-badge"><?= icon('award', 'ic ic-xs') ?>
              <?= e($badge) ?></span><?php endif; ?>
          <?php if (is_int($num)): ?>
            <b class="if-stat-n"><span
                data-count="<?= (int) $num ?>"><?= (int) $num ?></span><?php if ($suf !== ''): ?><small><?= e($suf) ?></small><?php endif; ?></b>
          <?php else: ?>
            <b class="if-stat-n word"><?= icon('pin', 'ic') ?><?= e($num) ?></b>
          <?php endif; ?>
          <span class="if-stat-l"><?= e($label) ?></span>
        </li>
      <?php endforeach; ?>
    </ul>

    <div class="if-board" data-board>
      <p class="if-board-k"><?= icon('pin', 'ic ic-xs') ?> Pick a brand to see the campaign</p>
      <div class="if-pols" role="tablist" aria-label="Brands we have run campaigns for" data-pols>
        <?php $ci = 0;
        $bi = 0;
        foreach ($ifBrands as $slug => $b):
          $tilt = [-3, 2, -1.5, 2.5, -2, 1.5, -2.5, 2, -1, 3, -2, 1, -3, 2][$bi++ % 14]; ?>
          <?php if (isset($ifCases[$slug])): ?>
            <button class="if-pol<?= !empty($b['fill']) ? ' fill' : '' ?>" type="button" role="tab" id="bt-<?= e($slug) ?>"
              aria-controls="case-<?= e($slug) ?>" aria-selected="<?= $ci === 0 ? 'true' : 'false' ?>" data-bt="<?= $ci ?>"
              style="--t:<?= $tilt ?>deg;--i:<?= $bi ?>">
              <span class="if-pol-img"><?= $ifLogo($slug, $b) ?></span>
              <span class="if-pol-n"><?= e($b['name']) ?></span>
            </button>
            <?php $ci++; else: ?>
            <span class="if-pol static<?= !empty($b['fill']) ? ' fill' : '' ?>" style="--t:<?= $tilt ?>deg;--i:<?= $bi ?>">
              <span class="if-pol-img"><?= $ifLogo($slug, $b) ?></span>
              <span class="if-pol-n"><?= e($b['name']) ?></span>
            </span>
          <?php endif; ?>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="if-cases" data-cases>
      <?php $ci = 0;
      foreach ($ifCases as $slug => $b):
        /* only the reel screenshots that are on the server (no broken phones) */
        $shots = array_values(array_filter(range(1, max(1, (int) ($b['shots'] ?? 0))), fn($k) => is_file(APP_ROOT . '/assets/img/influencer/work/' . $slug . '-' . $k . '.webp')));
        $n = count($shots); ?>
        <article class="if-case" id="case-<?= e($slug) ?>" role="tabpanel" aria-labelledby="bt-<?= e($slug) ?>" data-case>
          <div class="if-case-txt">
            <p class="if-case-n">Case <?= sprintf('%02d', $ci + 1) ?> / <?= sprintf('%02d', count($ifCases)) ?></p>
            <h3 class="if-case-t"><?= e($b['name']) ?></h3>
            <p class="if-case-tags"><?php foreach ($b['tags'] as $t): ?><span><?= e($t) ?></span><?php endforeach; ?></p>
            <?php foreach ($b['text'] as $para): ?>
              <p class="if-case-p"><?= e($para) ?></p><?php endforeach; ?>
            <?php if (!empty($b['quote'])): ?>
              <blockquote class="if-case-q"><?= icon('quote', 'ic') ?>
                <p><?= e($b['quote']) ?></p><cite>Client feedback</cite>
              </blockquote>
            <?php endif; ?>
            <div class="if-case-nav">
              <button class="if-cnav" type="button" data-prev
                aria-label="Previous brand"><?= icon('arrow-left', 'ic ic-sm') ?></button>
              <button class="if-cnav" type="button" data-next
                aria-label="Next brand"><?= icon('arrow-right', 'ic ic-sm') ?></button>
            </div>
          </div>
          <div class="if-case-reels">
            <?php if ($n): ?>
              <div class="if-phones<?= $n > 4 ? ' many' : '' ?>" data-n="<?= $n ?>" data-phones>
                <?php foreach ($shots as $p => $k): ?>
                  <figure class="if-phone <?= $p % 2 ? 'sn' : 'pk' ?>"><img
                      src="<?= e(asset('img/influencer/work/' . $slug . '-' . $k . '.webp')) ?>"
                      alt="Creator reel for <?= e($b['name']) ?> (<?= $p + 1 ?> of <?= $n ?>)" width="360" height="760"
                      loading="lazy" decoding="async"></figure>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
            <?php if ($n > 4): ?>
              <p class="if-phones-hint"><?= icon('arrow-right', 'ic ic-xs') ?>     <?= $n ?> reels · scroll sideways for more
              </p><?php endif; ?>
          </div>
        </article>
        <?php $ci++; endforeach; ?>
    </div>
  </div>
</section>

<div class="if-faq" data-tone="paper"><?= faq_block($s['faqs']) ?></div>

<!-- =====================================================================
     05 · LET'S TALK — opens the contact page with this service picked
     ===================================================================== -->
<section class="if-cta" id="enquire" data-tone="ink">
  <div class="if-cta-hearts" aria-hidden="true"><?php for ($h = 0; $h < 9; $h++): ?><i
        style="--x:<?= [6, 16, 27, 40, 52, 63, 74, 85, 94][$h] ?>%;--d:<?= [0, 2.4, 1.1, 3.6, .6, 2.9, 1.8, 4.2, 3.1][$h] ?>s;--s:<?= [.8, 1.1, .7, 1, .9, 1.2, .75, 1, .85][$h] ?>"><?= $ifHeart ?></i><?php endfor; ?>
  </div>
  <div class="container if-cta-box">
    <?= $ifKick('05', 'let’s talk', 'lime') ?>
    <h2 class="if-h2 light">Let’s find your <em>right voices.</em></h2>
    <p class="if-cta-lead">Tell us what you sell and who buys it. We’ll plan which creators fit, what they post and how
      we’ll measure it.</p>
    <ul class="if-cta-pts">
      <li><?= icon('check-circle', 'ic ic-sm') ?> Creator shortlist</li>
      <li><?= icon('check-circle', 'ic ic-sm') ?> Outreach &amp; negotiation</li>
      <li><?= icon('check-circle', 'ic ic-sm') ?> Campaign calendar</li>
      <li><?= icon('check-circle', 'ic ic-sm') ?> Reach &amp; engagement report</li>
    </ul>
    <div class="if-cta-btns">
      <a class="if-btn lime magnetic" href="<?= e($ifQuote) ?>"><?= e($s['cta']) ?>
        <?= icon('arrow-right', 'ic ic-sm') ?></a>
      <?php if ($ifWa): ?>
        <a class="if-btn line" href="<?= e($ifWa) ?>" target="_blank" rel="noopener"><?= icon('whatsapp', 'ic ic-sm') ?>
          Chat on WhatsApp</a>
      <?php else: ?>
        <a class="if-btn line" href="#problem"><?= $ifIc('flag', 'ic ic-sm') ?> The usual red flags</a>
      <?php endif; ?>
    </div>
    <?php if (config('phone')): ?>
      <p class="if-cta-note">Rather talk? Call <a href="<?= e(tel_link()) ?>"><?= e(config('phone')) ?></a> · we reply
        within one working day</p>
    <?php else: ?>
      <p class="if-cta-note">We reply within one working day</p>
    <?php endif; ?>
  </div>
</section>

<?php if ($related): ?>
  <section class="if-rel" data-tone="ink">
    <div class="container">
      <?= $ifKick('06', 'related', 'lime') ?>
      <h2 class="if-h2 light">More from our <em><?= e(strtolower($team['name'])) ?> team.</em></h2>
      <div class="svc-grid"><?php foreach ($related as $k => $r)
        echo svc_card($k, $r); ?></div>
    </div>
  </section>
<?php endif; ?>

<?php require APP_ROOT . '/includes/footer.php'; ?>