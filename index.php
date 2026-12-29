<?php
require __DIR__ . '/includes/bootstrap.php';
$data = site_data();
$reviews = active_reviews();
$page = [
  'title' => 'Digital Marketing & Event Management Company in Panchkula | Hashtag Media',
  'description' => 'Hashtag Media and Entertainment India — your 360° marketing partner in Sector 16, Panchkula: social media, performance marketing, SEO, websites, video, influencer marketing, product launches, activations and events. Rated 4.8★ by 123+ clients since 2018.',
  'active' => 'home',
  'home' => true,
  'body_class' => 'home',
  'schema' => [faq_schema($data['home_faqs'])],
  'styles' => ['css/home-flow.css'],
  'scripts' => ['js/home-flow.js'],
];
require __DIR__ . '/includes/header.php';

/* Hero reel cards — replace the images in assets/img/work/ with your own work (portrait 520×820) */
$work = [
  ['w01', 'Reels', '0:14', 'Ring-light ready', 'Beauty · Influencer'],
  ['w02', 'Reels', '0:21', 'Colour that sells', 'Fashion · Brand shoot'],
  ['w03', 'Shorts', '0:28', 'Behind the shoot', 'UGC · Content day'],
  ['w04', 'Reels', '0:12', 'Wait for the reveal', 'Lifestyle · Product'],
  ['w05', 'Event', '0:35', 'Day one at the ramp', 'BTL · Activation'],
  ['w06', 'Ad', '0:18', 'Summer drop is live', 'Meta Ads · Creative'],
  ['w07', 'Launch', '0:30', 'Night launch recap', 'Product launch'],
  ['w08', 'Reels', '0:16', 'Mood, but make it pink', 'Fashion · Reels'],
  ['w09', 'Shorts', '0:09', 'Try not to smile', 'UGC · Testimonial'],
  ['w10', 'Reels', '0:22', 'Match-day energy', 'Sports · Social'],
  ['w11', 'Ad', '0:15', 'Softest knit yet', 'E-commerce · Ads'],
  ['w12', 'Event', '0:40', 'The buffet tour', 'Corporate event'],
  ['w13', 'Reels', '0:19', 'Sunday hat edit', 'Fashion · Influencer'],
  ['w14', 'Store', '0:26', 'Opening morning', 'Store launch'],
];

$why = [
  ['target', 'Results-Driven Approach', 'Every post, ad and event is planned around a number you care about — leads, footfall or sales.'],
  ['sliders', 'Customised Solutions', 'No fixed packages. We build the mix of services your brand actually needs.'],
  ['users', 'Full-Service Team', 'Content, ads, SEO, websites and events — two in-house teams under one roof.'],
  ['message', 'Transparent Communication', 'One point of contact, regular reports and honest updates — always in the loop.'],
  ['trending-up', 'Affordable & Scalable', 'Start where your budget is today and scale up as the results come in.'],
  ['heart', 'Client-Centric Mindset', 'Rated 4.8★ by 123+ clients. We treat your brand like it’s our own.'],
];

/* How we work — the three points in the sideways "How we work" section.
   [image inside assets/img/ (without .webp), title, text] */
$steps = [
  ['process/first-turnaround', 'Fast Turnaround', 'Clear timelines from first brief to final delivery.'],
  ['process/dedicated team', 'A Dedicated Team', 'The same people manage your account from strategy through execution.'],
  ['process/support', 'Ongoing Support', 'Direct access to your team throughout the engagement.'],
];

$chapters = [
  ['Get found', 'It starts with a search.', 'Before anyone buys, they Google you — or ask ChatGPT. We make sure your brand is the answer they find, with SEO, AEO and GEO built for how people search today.', ['seo-services', 'aeo-answer-engine-optimization', 'geo-generative-engine-optimization', 'website-development']],
  ['Get followed', 'Then, they scroll.', 'Thumb-stopping reels, UGC and influencer content that turns a quick scroll into a follow — planned, shot, edited and posted by one team.', ['social-media-marketing', 'video-editing', 'ugc-video-creation', 'influencer-marketing']],
  ['Get leads', 'Attention becomes action.', 'Performance campaigns on Meta and Google, landing pages that convert and creatives that sell — every rupee tracked back to a result.', ['performance-marketing', 'website-development', 'graphic-design']],
  ['Get seen', 'Out in the real world.', 'Billboards, branded vehicles, BTL and campus activations that put your brand where your customers walk, drive and hang out.', ['ooh-advertising', 'vehicle-branding', 'btl-activation', 'campus-activation']],
  ['Get the crowd', 'And then, the big day.', 'Launches, store openings, exhibition stalls and celebrations — designed, built and run on-ground, then amplified online.', ['product-launch-events', 'store-launch-events', 'exhibition-stall-design', 'wedding-planning']],
];
$svcCount = count($data['services']);
?>

<!-- =====================================================================
     STAGE — scroll-driven book intro on top of the hero (pinned)
     ===================================================================== -->
<section class="stage" id="stage" data-tone="night">

  <!-- ---------- HERO (revealed when you "enter" the book) ---------- -->
  <?php
  /* The moving work strip at the bottom of the hero — hidden for now, set to true to bring it back */
  $showHeroReels = false;

  /* Social icons that rise from the bottom of the hero and fade out as they go up.
     [colour class, icon] — add / remove entries to change which icons appear */
  $hsRise = [
    ['r-like', '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 10v12"/><path d="M15 5.88 14 10h5.83a2 2 0 0 1 1.92 2.56l-2.33 8A2 2 0 0 1 17.5 22H4a2 2 0 0 1-2-2v-8a2 2 0 0 1 2-2h2.76a2 2 0 0 0 1.79-1.11L12 2a3.13 3.13 0 0 1 3 3.88Z"/></svg>'],
    ['r-heart', '<svg viewBox="0 0 24 24"><path fill="currentColor" d="M12 21s-7.5-4.6-9.6-9.2C.9 8.4 3 4.5 6.9 4.5c2.1 0 3.6 1.1 5.1 2.9 1.5-1.8 3-2.9 5.1-2.9 3.9 0 6 3.9 4.5 7.3C19.5 16.4 12 21 12 21z"/></svg>'],
    ['r-share', '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><path d="m8.59 13.51 6.83 3.98"/><path d="m15.41 6.51-6.82 3.98"/></svg>'],
    ['r-fb', '<svg viewBox="0 0 24 24"><path fill="currentColor" d="M13.5 21v-7.6h2.6l.4-3h-3V8.5c0-.9.3-1.5 1.5-1.5h1.6V4.3c-.3 0-1.2-.1-2.3-.1-2.3 0-3.9 1.4-3.9 4v2.2H7.8v3h2.6V21z"/></svg>'],
    ['r-ig', '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3.5" y="3.5" width="17" height="17" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.3" cy="6.7" r="1.1" fill="currentColor" stroke="none"/></svg>'],
    ['r-yt', '<svg viewBox="0 0 24 24"><path fill="currentColor" d="M9.5 7.8v8.4l7-4.2z"/></svg>'],
    ['r-sc', '<svg viewBox="0 0 24 24"><path fill="#fff" stroke="#1a1a1a" stroke-width="1.3" stroke-linejoin="round" d="M12 3.2c2.9 0 4.9 2.1 4.9 5v2.1l1.5-.5c.5-.2.9.4.5.8-.6.5-1.5.8-2.1 1 .5 1.4 1.6 2.8 3.2 3.3.4.1.4.6 0 .7-.6.3-1.5.4-2 .6-.2.5-.2 1-.6 1-.7 0-1.5-.3-2.5.2-.9.5-1.6 1.1-2.9 1.1s-2-.6-2.9-1.1c-1-.5-1.8-.2-2.5-.2-.4 0-.4-.5-.6-1-.5-.2-1.4-.3-2-.6-.4-.1-.4-.6 0-.7 1.6-.5 2.7-1.9 3.2-3.3-.6-.2-1.5-.5-2.1-1-.4-.4 0-1 .5-.8l1.5.5V8.2c0-2.9 2-5 4.9-5z"/></svg>'],
    ['r-x', '<svg viewBox="0 0 24 24"><path fill="currentColor" d="M17.8 3h3.1l-6.8 7.7 8 10.3h-6.2l-4.9-6.3L5.4 21H2.3l7.3-8.3L2 3h6.4l4.4 5.8zm-1.1 16.2h1.7L7.4 4.7H5.6z"/></svg>'],
  ];
  ?>
  <div class="hero<?= $showHeroReels ? '' : ' no-reels' ?>" id="hero">
    <div class="hero-bg" aria-hidden="true"><span class="hb g1"></span><span class="hb g2"></span><span
        class="hb g3"></span><span class="hb-grid"></span></div>

    <div class="hero-social" aria-hidden="true" data-social>
      <div class="hs-rise" data-rise></div>
      <template data-rise-glyphs><?php foreach ($hsRise as [$cls, $svg]): ?><span
            class="hs-r <?= $cls ?>"><?= $svg ?></span><?php endforeach; ?></template>
    </div>

    <div class="hero-copy">
      <a class="hero-pill" href="<?= e(page_url('contact')) ?>#proposal" data-hero-in><i></i>Now booking projects for
        <?= e(date('F Y')) ?></a>
      <?php
      /* two little animated windows inside the headline — drawn in code, no images.
         Digital = growth bars + trend line + a "like" pop. Events = stage spotlights, confetti and a cheering crowd. */
      $htDigital = <<<'SVG'
<span class="ht-pill dg" aria-hidden="true"><svg viewBox="0 0 180 80" preserveAspectRatio="xMidYMid slice">
  <rect width="180" height="80" fill="#5233ee"/>
  <path d="M0 22H180M0 42H180M0 62H180" stroke="#f4efe6" stroke-opacity=".14" stroke-width="1.5"/>
  <g fill="#d4f36b" stroke="#17122b" stroke-width="2.5">
    <rect class="dg-bar" x="12" y="56" width="14" height="22" rx="2.5"/>
    <rect class="dg-bar" x="31" y="45" width="14" height="33" rx="2.5"/>
    <rect class="dg-bar" x="50" y="35" width="14" height="43" rx="2.5"/>
    <rect class="dg-bar" x="69" y="23" width="14" height="55" rx="2.5"/>
  </g>
  <g fill="none" stroke-linecap="round" stroke-linejoin="round">
    <path class="dg-line" d="M8 50L36 37L55 42L84 13" stroke="#17122b" stroke-width="10" pathLength="1"/>
    <path class="dg-line" d="M8 50L36 37L55 42L84 13" stroke="#ff8ccf" stroke-width="5" pathLength="1"/>
    <path class="dg-tip" d="M71 12H85V26" stroke="#17122b" stroke-width="10"/>
    <path class="dg-tip" d="M71 12H85V26" stroke="#ff8ccf" stroke-width="5"/>
  </g>
  <g class="dg-like">
    <path d="M112 12h52a10 10 0 0 1 10 10v16a10 10 0 0 1-10 10h-40l-9 10v-10h-3a10 10 0 0 1-10-10V22a10 10 0 0 1 10-10z" fill="#f4efe6" stroke="#17122b" stroke-width="2.5" stroke-linejoin="round"/>
    <path class="dg-hrt" d="M124 38s-9.5-5.6-9.5-11.6c0-2.9 2.2-5 4.8-5 1.9 0 3.6 1 4.7 2.6 1.1-1.6 2.8-2.6 4.7-2.6 2.6 0 4.8 2.1 4.8 5 0 6-9.5 11.6-9.5 11.6z" fill="#ff3d6e"/>
    <rect class="dg-cnt" x="140" y="22" width="24" height="5.5" rx="2.75" fill="#17122b"/>
    <rect x="140" y="32" width="15" height="5.5" rx="2.75" fill="#b9b2d6"/>
  </g>
</svg></span>
SVG;
      $htEvent = <<<'SVG'
<span class="ht-pill ev" aria-hidden="true"><svg viewBox="0 0 180 80" preserveAspectRatio="xMidYMid slice">
  <defs>
    <linearGradient id="htBeam" x1="0" y1="0" x2="0" y2="1">
      <stop offset="0" stop-color="#ffd23f" stop-opacity=".95"/>
      <stop offset="1" stop-color="#ffd23f" stop-opacity="0"/>
    </linearGradient>
  </defs>
  <rect width="180" height="80" fill="#241b45"/>
  <rect x="-4" y="49" width="188" height="10" fill="#ff8ccf" stroke="#17122b" stroke-width="2.5"/>
  <rect x="-4" y="59" width="188" height="26" fill="#5233ee" stroke="#17122b" stroke-width="2.5"/>
  <path class="ev-beam" d="M42 4L12 66H72Z" fill="url(#htBeam)"/>
  <path class="ev-beam r" d="M138 4L108 66H168Z" fill="url(#htBeam)"/>
  <rect x="32" y="-4" width="20" height="11" rx="3" fill="#17122b"/>
  <circle cx="42" cy="5" r="3.6" fill="#fff4c2"/>
  <rect x="128" y="-4" width="20" height="11" rx="3" fill="#17122b"/>
  <circle cx="138" cy="5" r="3.6" fill="#fff4c2"/>
  <g class="ev-cf">
    <rect x="20" y="14" width="5" height="8" rx="1" fill="#d4f36b"/>
    <rect x="46" y="8" width="5" height="8" rx="1" fill="#ff8ccf"/>
    <rect x="66" y="18" width="5" height="8" rx="1" fill="#ffd23f"/>
    <rect x="84" y="10" width="5" height="8" rx="1" fill="#f4efe6"/>
    <rect x="100" y="20" width="5" height="8" rx="1" fill="#d4f36b"/>
    <rect x="116" y="9" width="5" height="8" rx="1" fill="#ff8ccf"/>
    <rect x="152" y="16" width="5" height="8" rx="1" fill="#ffd23f"/>
    <rect x="166" y="7" width="5" height="8" rx="1" fill="#f4efe6"/>
  </g>
  <g fill="#0f0b19" stroke="#0f0b19" stroke-linecap="round">
    <g class="ev-p"><circle cx="16" cy="66" r="8"/><rect x="4" y="73" width="24" height="16" rx="9"/></g>
    <g class="ev-p"><path class="ev-arm" d="M52 74L58 52" fill="none" stroke-width="5"/><circle cx="44" cy="64" r="8"/><rect x="32" y="71" width="24" height="16" rx="9"/></g>
    <g class="ev-p"><circle cx="74" cy="67" r="8"/><rect x="62" y="74" width="24" height="16" rx="9"/></g>
    <g class="ev-p"><circle cx="104" cy="64" r="8"/><rect x="92" y="71" width="24" height="16" rx="9"/></g>
    <g class="ev-p"><path class="ev-arm" d="M126 75L120 53" fill="none" stroke-width="5"/><circle cx="134" cy="66" r="8"/><rect x="122" y="73" width="24" height="16" rx="9"/></g>
    <g class="ev-p"><circle cx="164" cy="65" r="8"/><rect x="152" y="72" width="24" height="16" rx="9"/></g>
  </g>
</svg></span>
SVG;
      ?>
      <p class="hero-tag" data-hero-in><b>#</b><span>Campaigns that stop the scroll &amp; fill the room</span></p>
      <h1 class="hero-title">
        <span class="ht"><span class="ht-in">Digital Marketing <?= $htDigital ?></span></span>
        <span class="ht"><span class="ht-in"><?= $htEvent ?> <em>&amp;</em> Event Management</span></span>
        <span class="ht ht-3"><span class="ht-in">Company in <span class="ht-pin"
              aria-hidden="true"><?= icon('pin', 'ic') ?></span><em>Panchkula</em></span></span>
      </h1>
      <div class="hero-intro" data-hero-in>
        <p class="hero-sub">Hashtag Media and Entertainment India is a digital marketing and event management company
          based in <b>Sector 16, Panchkula</b>, serving businesses across Chandigarh, Mohali and the wider Tricity
          <b>since <?= (int) config('since') ?></b>. The agency runs two dedicated teams, one handling <span
            class="hs-d">digital marketing</span> (social media, performance marketing, website development,
          influencer marketing, and Search Engine Optimization) and one handling <span class="hs-e">event
            management</span> (corporate events, brand activations, product launches, and video production etc.).</p>
        <button class="hero-more" type="button" aria-expanded="false" hidden>Read more</button>
      </div>
      <div class="hero-ctas" data-hero-in>
        <a class="btn-coral magnetic" href="<?= e(page_url('contact')) ?>#proposal">Get a free proposal
          <?= icon('arrow-up-right', 'ic ic-sm') ?></a>
        <a class="btn-play" href="#cases"><span class="pl"><svg viewBox="0 0 24 24" aria-hidden="true">
              <path d="M8 5.5v13l11-6.5z" fill="currentColor" />
            </svg></span>See the work</a>
      </div>
      <a class="hero-trust" href="<?= e(config('google_reviews_url')) ?>" target="_blank" rel="noopener" data-hero-in>
        <span class="avs"><?php for ($i = 1; $i <= 4; $i++): ?><img src="<?= e(img("avatars/v$i.webp")) ?>" alt=""
              width="60" height="60"><?php endfor; ?></span>
        <span class="stars"><?= str_repeat(icon('star', 'ic ic-xs'), 5) ?></span>
        <span>Rated <b><?= e(config('rating')) ?>/5</b> by <?= (int) config('reviews_count') ?>+ clients on
          Google</span>
      </a>
    </div>

    <!-- work carousel — moves by itself (you can still drag it).
         Hidden for now: $showHeroReels at the top of the hero turns it back on. -->
    <?php if ($showHeroReels): ?>
    <div class="reels" id="work" aria-label="Recent work">
      <div class="reels-track" data-reels>
        <?php foreach ($work as $i => [$img, $tag, $dur, $cap, $cat]): ?>
          <figure class="reel" style="--d:<?= $i ?>">
            <div class="reel-in">
              <img src="<?= e(img("work/$img.webp")) ?>" alt="<?= e($cap . ' — ' . $cat) ?>" width="520" height="820"
                <?= $i > 6 ? 'loading="lazy"' : '' ?> draggable="false">
              <span class="reel-tag"><?= e($tag) ?></span>
            </div>
          </figure>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>
  </div>

  <!-- ---------- BOOK INTRO (closed → open → zoom into the page) ---------- -->
  <div class="book-intro" id="book-intro" aria-label="Welcome to Hashtag Media and Entertainment India">
    <div class="bi-paper" aria-hidden="true"></div>
    <a class="bi-skip" href="#after-intro" data-skip-intro>Skip intro <?= icon('arrow-right', 'ic ic-xs') ?></a>

    <div class="bi-scene">
      <div class="book" id="book">
        <!-- page edges / stack under the right page -->
        <span class="bk-stack s3"></span><span class="bk-stack s2"></span><span class="bk-stack s1"></span>

        <!-- RIGHT PAGE (first page, seen when the cover opens) -->
        <div class="bk-page bk-right">
          <span class="bk-tape" aria-hidden="true"></span>
          <span class="bk-tab" aria-hidden="true"></span>
          <div class="pg">
            <p class="pg-hand pg-top" data-bk-in>chapter one…</p>
            <div class="pg-big">
              <span class="pg-360" data-bk-in>Your <b>360°</b>
                <svg class="pg-orbit" viewBox="0 0 220 90" aria-hidden="true">
                  <path d="M20 52c10-30 170-40 185-8 9 20-60 34-122 30C40 72 6 62 14 44 22 26 90 14 150 18" fill="none"
                    stroke="currentColor" stroke-width="2.6" stroke-linecap="round" data-draw />
                </svg>
              </span>
              <span class="pg-brush" data-bk-in>marketing partner</span>
            </div>
            <ul class="pg-tags" data-bk-in>
              <li>Social</li>
              <li>Ads</li>
              <li>SEO</li>
              <li>Websites</li>
              <li>Video</li>
              <li>Events</li>
              <li>Activations</li>
              <li>OOH</li>
            </ul>
            <p class="pg-hand pg-foot" data-bk-in>keep scrolling — step inside
              <svg viewBox="0 0 60 40" aria-hidden="true">
                <path d="M4 8c14 2 30 10 40 24m0 0l-1-11m1 11l-10-4" fill="none" stroke="currentColor"
                  stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" data-draw />
              </svg>
            </p>
          </div>
        </div>

        <!-- spiral rings at the spine -->
        <div class="bk-rings" aria-hidden="true"><?php for ($i = 0; $i < 15; $i++): ?><i></i><?php endfor; ?></div>

        <!-- COVER: front = blue linen with the logo, back = left page -->
        <div class="bk-cover" id="bk-cover">
          <div class="bk-face bk-front">
            <span class="bk-linen" aria-hidden="true"></span>
            <div class="bk-logo">
              <?= file_get_contents(APP_ROOT . '/includes/logo-cube.svg') ?>
              <img class="bk-word" src="<?= e(img('logo-word.png')) ?>" alt="Hashtag Media &amp; Entertainment India"
                width="820" height="171">
            </div>
            <span class="bk-est">Est. <?= (int) config('since') ?> · Panchkula</span>
          </div>

          <div class="bk-face bk-back">
            <span class="bk-grid" aria-hidden="true"></span>
            <div class="pg">
              <p class="pg-label" data-bk-in>Page 01 — Hello there</p>
              <h2 class="pg-title" data-bk-in><span class="pg-w">Welcome to</span> <span class="pg-name">Hashtag
                  Media</span> <span class="pg-sub">&amp; Entertainment India</span>
                <svg class="pg-under" viewBox="0 0 300 20" aria-hidden="true">
                  <path d="M4 14c60-8 150-12 290-6" fill="none" stroke="currentColor" stroke-width="4"
                    stroke-linecap="round" data-draw />
                </svg>
              </h2>
              <ul class="pg-notes">
                <li data-bk-in><span>✳</span><span class="nt">Digital marketing that gets you <em
                      class="circled">found</em>, followed &amp; chosen.</span></li>
                <li data-bk-in><span>✳</span><span class="nt">Events &amp; activations people <u>actually
                      remember.</u></span></li>
                <li data-bk-in><span>✳</span><span class="nt">Two in-house teams. One roof. Since
                    <?= (int) config('since') ?>.</span></li>
              </ul>
              <div class="pg-label-card" data-bk-in><small><?= (int) config('since') ?> →
                  <?= date('Y') ?></small><b>PANCHKULA</b><small>Sector 16 · Haryana · India</small></div>
              <span class="pg-seal" data-bk-in><svg viewBox="0 0 100 100" aria-hidden="true">
                  <defs>
                    <path id="sealc" d="M50 50m-34 0a34 34 0 1 1 68 0a34 34 0 1 1-68 0" />
                  </defs><text>
                    <textPath href="#sealc">RATED ON GOOGLE · <?= e(config('rating')) ?> STARS ·</textPath>
                  </text>
                </svg><b><?= e(config('rating')) ?>★</b></span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="bi-ui" aria-hidden="true">
      <div class="bi-steps"><span class="on">01</span>·<span>02</span>·<span>03</span>·<span>04</span>·<span>05</span>
      </div>
      <div class="bi-hint"><span class="bi-load">Loading <b data-book-count>0</b>%</span><span class="bi-scroll"><span
            class="mouse"><i></i></span>Scroll to open the book</span></div>
    </div>
  </div>
</section>
<div id="after-intro"></div>

<!-- =====================================================================
     HASHTAG — the letters drop in one by one as you scroll (pinned),
     with a little phone wedged between HASH and TAG
     ===================================================================== -->
<section class="hx" id="hashtag" data-tone="paper" data-hx>
  <div class="hx-pin">
    <p class="fl-chip hx-chip"><i>⁞</i> Our whole job, in one word</p>
    <h2 class="hx-word" aria-label="Hashtag">
      <?php foreach (str_split('HASH') as $ch): ?><span class="hx-l"
          aria-hidden="true"><?= $ch ?></span><?php endforeach; ?>
      <span class="hx-phone" aria-hidden="true">
        <span class="hx-ph">
          <i class="hx-c1"><b>New reel</b><small>▶ 0:15</small></i>
          <i class="hx-c2"><em></em><em></em></i>
          <i class="hx-c3"><b>Launch day</b></i>
        </span>
        <span class="hx-heart"><svg viewBox="0 0 32 29">
            <path
              d="M16 28.5S1 19.6 1 9.3C1 4.6 4.6 1 9 1c3 0 5.6 1.6 7 4 1.4-2.4 4-4 7-4 4.4 0 8 3.6 8 8.3C31 19.6 16 28.5 16 28.5z" />
          </svg></span>
      </span>
      <?php foreach (str_split('TAG') as $ch): ?><span class="hx-l"
          aria-hidden="true"><?= $ch ?></span><?php endforeach; ?>
    </h2>
    <div class="hx-foot">
      <p class="hx-says"><span>Get found.</span> <span>Get followed.</span> <span>Get chosen.</span></p>
      <p class="hx-note">Media &amp; Entertainment India — digital marketing <b>and</b> events, under one roof in
        Panchkula since <?= (int) config('since') ?>.</p>
    </div>
  </div>
</section>

<!-- =====================================================================
     TWO TEAMS, ONE AGENCY — the two team cards slide together as you
     scroll and a "#" badge ties them up. Text and links are set just below.
     ===================================================================== -->
<?php
// a service name that links to its page (plain text if that page doesn't exist)
$ttLink = function (string $slug, string $label): string {
  return service($slug) ? '<a href="' . e(service_url($slug)) . '">' . e($label) . '</a>' : e($label);
};
$ttTeams = [
  [
    'key' => 'digital',
    'img' => 'digital',
    'alt' => 'A team working together on laptops',
    'n' => '01',
    'tag' => 'Online team',
    'title' => 'Digital Marketing Services',
    'text' => $ttLink('social-media-marketing', 'Social media marketing') . ', '
      . $ttLink('performance-marketing', 'performance marketing') . ', '
      . $ttLink('website-development', 'website development') . ', '
      . $ttLink('influencer-marketing', 'influencer marketing') . ', and email marketing.',
    'cta' => 'Explore Digital Marketing Services',
  ],
  [
    'key' => 'events',
    'img' => 'stage',
    'alt' => 'An audience watching a presentation at a corporate event',
    'n' => '02',
    'tag' => 'On-ground team',
    'title' => 'Event Management Services',
    'text' => 'Corporate events, '
      . $ttLink('btl-activation', 'brand activations') . ', '
      . $ttLink('product-launch-events', 'product launches') . ', and '
      . $ttLink('video-editing', 'video/brand shoots') . '.',
    'cta' => 'Explore Event Management Services',
  ],
];
?>
<section class="tt" id="two-teams" data-tone="paper" data-tt>
  <div class="container">
    <header class="tt-head">
      <p class="fl-chip tt-chip"><i>⁞</i> Our services</p>
      <h2 class="tt-title"><span class="tt-w">Two teams,</span> <em class="tt-w">one agency.</em></h2>
    </header>

    <div class="tt-grid">
      <?php foreach ($ttTeams as $i => $t): ?>
        <?php if ($i === 1): ?>
          <span class="tt-knot" aria-hidden="true" data-tt-knot>
            <svg viewBox="0 0 120 120">
              <defs>
                <path id="ttRing" d="M60 60m-45 0a45 45 0 1 1 90 0a45 45 0 1 1-90 0" />
              </defs>
              <text textLength="280" lengthAdjust="spacing">
                <textPath href="#ttRing">TWO TEAMS · ONE AGENCY · TWO TEAMS · ONE AGENCY ·</textPath>
              </text>
            </svg>
            <b>#</b>
          </span>
        <?php endif; ?>
        <article class="tt-card <?= e($t['key']) ?>" data-tt-card>
          <figure class="tt-img">
            <img src="<?= e(photo($t['img'])) ?>" alt="<?= e($t['alt']) ?>" width="1000" height="720" loading="lazy">
            <figcaption class="tt-tag"><b><?= e($t['n']) ?></b> <?= e($t['tag']) ?></figcaption>
          </figure>
          <div class="tt-body">
            <h3><?= e($t['title']) ?></h3>
            <p class="tt-txt"><?= $t['text'] ?></p>
            <a class="tt-cta" href="<?= e(page_url($data['teams'][$t['key']]['page'])) ?>"><?= e($t['cta']) ?>
              <i><?= icon('arrow-right', 'ic ic-sm') ?></i></a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- =====================================================================
     ONE TEAM — text on the left, hologram service stage on the right
     (each service card pops its own animated panel up from the projector)
     ===================================================================== -->
<?php
$holoTabs = [
  ['seo', 'SEO', '<circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/><path d="M8 11h6M11 8v6"/>'],
  ['ads', 'Ads', '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1.5" fill="currentColor"/>'],
  ['analytics', 'Analytics', '<path d="M3 3v18h18"/><path d="M8 17V11M13 17V7M18 17v-4"/>'],
  ['social', 'Social', '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>'],
  ['web', 'Web', '<path d="m16 18 6-6-6-6"/><path d="m8 6-6 6 6 6"/>'],
  ['events', 'Events', '<path d="m12 3 1.9 5.8H20l-4.9 3.6 1.9 5.8L12 14.6l-5 3.6 1.9-5.8L4 8.8h6.1z"/>'],
];
$holoFeatures = [
  ['target', 'Goal-first plans', 'Every campaign starts from your numbers.'],
  ['home', 'Two teams, one roof', 'Digital and events, planned together.'],
  ['video', 'In-house shoots', 'Reels, ads and event films by our own crew.'],
  ['trending-up', 'Clear reporting', 'Leads, reach and ROAS in plain words.'],
  ['users', 'One dedicated team', 'The same people, start to finish.'],
];
$svgo = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">';
?>
<section class="one" id="one-team" data-tone="night">
  <div class="container">
    <div class="one-grid">
      <div class="one-copy">
        <p class="one-kick">Why Hashtag Media</p>
        <h2 class="one-title" data-one-title>
          <span>One team.</span>
          <span class="b">Every piece</span>
          <span class="b">in place.</span>
        </h2>

        <p class="one-text" data-up>Strategy, content, ads, websites and events usually come from five different
          vendors. At Hashtag they come from one team in Panchkula — so every part of your marketing <b>works
            together.</b></p>
        <a class="btn-coral magnetic" href="<?= e(page_url('contact')) ?>#proposal" data-up>Plan my growth
          <?= icon('arrow-up-right', 'ic ic-sm') ?></a>
      </div>

      <!-- hologram stage -->
      <div class="holo" data-holo>
        <div class="holo-scene" aria-hidden="true">
          <span class="holo-floor"></span>
          <span class="holo-beam"></span>
          <span class="holo-proj"><i></i><i></i><i></i><b></b></span>
          <span class="holo-sparks"><?php for ($i = 0; $i < 10; $i++): ?><i
                style="--i:<?= $i ?>"></i><?php endfor; ?></span>

          <!-- SEO -->
          <article class="hpanel" data-hp="seo">
            <header class="hp-h"><span class="hp-ic"><?= $svgo . $holoTabs[0][2] ?></svg></span><b>Search
                ranking</b><span class="hp-live">Live</span></header>
            <div class="hp-search"><span class="g4"><i></i><i></i><i></i><i></i></span><span class="hp-type"
                data-type-text="digital marketing agency panchkula"></span><span class="hp-caret"></span></div>
            <ol class="hp-rank" data-rank-list>
              <li><span>1</span><i></i></li>
              <li><span>2</span><i></i></li>
              <li><span>3</span><i></i></li>
              <li class="me"><span data-rank-num>6</span><em>yourbrand.in</em><small>▲</small></li>
            </ol>
            <div class="hp-kpi">
              <div><small>Organic visits</small><b data-to="12480">0</b></div>
              <div><small>Keywords top 3</small><b data-to="46">0</b></div>
            </div>
          </article>

          <!-- ADS -->
          <article class="hpanel" data-hp="ads">
            <header class="hp-h"><span class="hp-ic"><?= $svgo . $holoTabs[1][2] ?></svg></span><b>Meta + Google
                Ads</b><span class="hp-live">Live</span></header>
            <div class="hp-kpi three">
              <div><small>ROAS</small><b data-to="4.2" data-dec="1" data-suf="x">0</b></div>
              <div><small>Leads</small><b data-to="1280">0</b></div>
              <div><small>Cost / lead</small><b data-to="84" data-pre="₹">0</b></div>
            </div>
            <div class="hp-bars"><?php foreach ([38, 52, 44, 66, 58, 74, 70, 88, 82, 96] as $h): ?><i
                  style="--h:<?= $h ?>%"></i><?php endforeach; ?></div>
            <ul class="hp-camps">
              <li><span>Summer sale</span><i style="--w:86%"></i><b>4.8x</b></li>
              <li><span>Lead form</span><i style="--w:64%"></i><b>3.9x</b></li>
              <li><span>Retargeting</span><i style="--w:74%"></i><b>5.1x</b></li>
            </ul>
          </article>

          <!-- ANALYTICS -->
          <article class="hpanel" data-hp="analytics">
            <header class="hp-h"><span class="hp-ic"><?= $svgo . $holoTabs[2][2] ?></svg></span><b>Marketing
                performance</b><span class="hp-live">Live</span></header>
            <div class="hp-an">
              <div class="hp-rev"><small>Revenue from marketing</small><b data-to="248420" data-pre="₹"
                  data-in="1">0</b><span class="up">▲ 24.8% vs last month</span></div>
              <div class="hp-donut"><svg viewBox="0 0 42 42">
                  <circle cx="21" cy="21" r="15.9" class="dt" />
                  <circle cx="21" cy="21" r="15.9" class="dv" data-donut="68" />
                </svg><b data-to="68" data-suf="%">0</b><small>Goal rate</small></div>
            </div>
            <svg class="hp-line" viewBox="0 0 300 80" preserveAspectRatio="none">
              <defs>
                <linearGradient id="hpg" x1="0" y1="0" x2="0" y2="1">
                  <stop offset="0" stop-color="#8b80ff" stop-opacity=".45" />
                  <stop offset="1" stop-color="#8b80ff" stop-opacity="0" />
                </linearGradient>
              </defs>
              <path class="hp-area"
                d="M0 70 L30 62 L60 66 L90 50 L120 54 L150 38 L180 42 L210 28 L240 30 L270 16 L300 8 L300 80 L0 80Z"
                fill="url(#hpg)" />
              <path class="hp-stroke"
                d="M0 70 L30 62 L60 66 L90 50 L120 54 L150 38 L180 42 L210 28 L240 30 L270 16 L300 8" fill="none" />
            </svg>
            <div class="hp-kpi four">
              <div><small>Clicks</small><b data-to="32.4" data-dec="1" data-suf="K">0</b></div>
              <div><small>Impressions</small><b data-to="156.7" data-dec="1" data-suf="K">0</b></div>
              <div><small>Conversions</small><b data-to="2.47" data-dec="2" data-suf="K">0</b></div>
              <div><small>CTR</small><b data-to="4.32" data-dec="2" data-suf="%">0</b></div>
            </div>
          </article>

          <!-- SOCIAL -->
          <article class="hpanel" data-hp="social">
            <header class="hp-h"><span class="hp-ic"><?= $svgo . $holoTabs[3][2] ?></svg></span><b>Social
                growth</b><span class="hp-live">Live</span></header>
            <div class="hp-prof"><img src="<?= e(img('logo-mark.png')) ?>" alt="" width="44" height="44">
              <div><b>@yourbrand</b><small>Followers</small></div><strong data-to="24.8" data-dec="1"
                data-suf="K">0</strong>
            </div>
            <div class="hp-grid"><?php for ($i = 1; $i <= 6; $i++): ?><span><img
                    src="<?= e(img(sprintf('work/w%02d.webp', $i))) ?>" alt="" loading="lazy"></span><?php endfor; ?>
            </div>
            <div class="hp-kpi three">
              <div><small>Reach</small><b data-to="38" data-pre="+" data-suf="%">0</b></div>
              <div><small>Likes</small><b data-to="12.4" data-dec="1" data-suf="K">0</b></div>
              <div><small>Shares</small><b data-to="860">0</b></div>
            </div>
            <span class="hp-hearts"><i>♥</i><i>♥</i><i>♥</i></span>
          </article>

          <!-- WEB -->
          <article class="hpanel" data-hp="web">
            <header class="hp-h"><span class="hp-ic"><?= $svgo . $holoTabs[4][2] ?></svg></span><b>yourbrand.in —
                index.html</b><span class="hp-dots"><i></i><i></i><i></i></span></header>
            <pre class="hp-code"><code data-code></code></pre>
            <div class="hp-lh"><?php foreach (['Speed' => 98, 'SEO' => 100, 'Mobile' => 96] as $l => $v): ?>
                <div><svg viewBox="0 0 36 36">
                    <circle cx="18" cy="18" r="15.5" class="lt" />
                    <circle cx="18" cy="18" r="15.5" class="lv" data-score="<?= $v ?>" />
                  </svg><b data-to="<?= $v ?>">0</b><small><?= e($l) ?></small></div><?php endforeach; ?>
            </div>
          </article>

          <!-- EVENTS -->
          <article class="hpanel" data-hp="events">
            <header class="hp-h"><span class="hp-ic"><?= $svgo . $holoTabs[5][2] ?></svg></span><b>Launch day —
                live</b><span class="hp-live">Live</span></header>
            <div class="hp-ev">
              <div><small>Guests checked in</small><b data-to="2450">0</b></div>
              <div class="hp-cap"><small>Venue capacity</small><span><i data-fill="92"></i></span><em data-to="92"
                  data-suf="%">0</em></div>
            </div>
            <ul class="hp-steps">
              <li><i></i>Stage &amp; branding set up</li>
              <li><i></i>Doors open · influencers arrive</li>
              <li><i></i>Product reveal on stage</li>
              <li><i></i>Live on Instagram &amp; YouTube</li>
            </ul>
          </article>

        </div>

        <div class="holo-tabs" role="tablist" aria-label="Our services">
          <?php foreach ($holoTabs as $i => [$key, $label, $path]): ?>
            <button type="button" class="htab<?= $i === 0 ? ' on' : '' ?>" role="tab"
              aria-selected="<?= $i === 0 ? 'true' : 'false' ?>"
              data-ht="<?= $i ?>"><?= $svgo . $path ?></svg><span><?= e($label) ?></span><i class="htab-bar"></i></button>
          <?php endforeach; ?>
        </div>

      </div>
    </div>

    <ul class="one-feats">
      <?php foreach ($holoFeatures as [$ic, $t, $d]): ?>
        <li data-up><span class="of-ic"><?= icon($ic) ?></span><b><?= e($t) ?></b><small><?= e($d) ?></small></li>
      <?php endforeach; ?>
    </ul>

    <blockquote class="one-quote" data-up>
      <svg class="oq-mark" viewBox="0 0 24 24" aria-hidden="true">
        <path fill="currentColor" d="M3 21c3 0 7-1 7-8V5H3v7h4c0 4-2 5-4 5zm11 0c3 0 7-1 7-8V5h-7v7h4c0 4-2 5-4 5z" />
      </svg>
      <p>If you want <em>real reach</em>, a <u>full house</u> and <u>results you can measure</u>, Hashtag Media is for
        you.</p>
    </blockquote>
  </div>
</section>





<!-- =====================================================================
     WHAT WE DO — main service categories slide in sideways while the
     section is pinned; the letters of each name drop into place.
     Text per category: [big word, tagline, description, sub-services, photo, link]
     ===================================================================== -->
<?php
$wdCats = [
  ['Social Media', 'that gets you followed', 'Content planning, posting and community management across Instagram, Facebook and LinkedIn — with monthly reports so you can see what’s actually working.', ['social-media-marketing', 'ugc-video-creation', 'graphic-design'], 'social', service_url('social-media-marketing')],
  ['Paid Ads', 'that bring real leads', 'Google Ads and Meta Ads campaigns built around audience targeting and landing pages designed to convert — not just generate clicks.', ['performance-marketing'], 'ads', service_url('performance-marketing')],
  ['Influencers', 'who fit your audience', 'Influencer identification, outreach and campaign coordination matched to your audience and your budget.', ['influencer-marketing', 'ugc-video-creation'], 'influencer', service_url('influencer-marketing')],
  ['SEO', 'so Google finds you first', 'Keyword research, on-page, technical and local SEO to help your business rank higher on Google — and show up in AI answers too.', ['seo-services', 'aeo-answer-engine-optimization', 'geo-generative-engine-optimization'], 'seo', service_url('seo-services')],
  ['Websites', 'built to convert', 'Custom, mobile-optimised websites and e-commerce stores designed to turn visitors into enquiries.', ['website-development'], 'web', service_url('website-development')],
  ['Video', 'people watch till the end', 'Shoots and edits that turn raw footage into platform-ready reels, ads and corporate films.', ['video-editing', 'ugc-video-creation'], 'video', service_url('video-editing')],
  ['Events', 'people remember', 'Product launches, store openings, weddings and exhibition stalls — planned, built and run on-ground by our own team.', ['product-launch-events', 'store-launch-events', 'wedding-planning', 'exhibition-stall-design'], 'launch', page_url($data['teams']['events']['page'])],
  ['Activations', 'out in the real world', 'BTL and campus activations, billboards and branded vehicles that put your brand where people walk, drive and hang out.', ['btl-activation', 'campus-activation', 'ooh-advertising', 'vehicle-branding'], 'activation', service_url('btl-activation')],
];
$wdName = function ($slug) use ($data) {
  $n = $data['services'][$slug]['name'] ?? $slug;
  return trim(preg_replace('/\s*\(.*\)\s*$/', '', $n));   // "AEO (Answer Engine …)" → "AEO"
};
?>
<section class="wd" id="services" data-tone="night" data-wd>
  <div class="wd-pin">
    <div class="wd-hud" aria-hidden="true">
      <span class="fl-chip wd-chip"><i>⁞</i> 01 · What we do</span>
      <span class="wd-count"><b data-wd-num>00</b> / <?= sprintf('%02d', count($wdCats)) ?></span>
    </div>

    <div class="wd-track" data-wd-track>
      <div class="wd-intro">
        <h2 class="wd-h">Everything your brand needs. <em>One scroll at a time.</em></h2>
        <p>Eight things we do every single day — <?= $svcCount ?> services, two in-house teams. Keep scrolling to see
          them all.</p>
        <span class="wd-arrow" aria-hidden="true">Scroll <svg viewBox="0 0 60 16">
            <path d="M1 8h56M50 1l7 7-7 7" />
          </svg></span>
      </div>

      <?php foreach ($wdCats as $i => [$word, $tag, $desc, $subs, $pic, $url]): ?>
        <article class="wd-item" data-wd-item>
          <span class="wd-n"><?= sprintf('%02d', $i + 1) ?></span>
          <?php $wdParts = explode(' ', strtoupper($word)); /* --wl = longest word, used to fit it on phones */ ?>
          <h3 class="wd-word" aria-label="<?= e($word) ?>" style="--wl:<?= max(array_map('strlen', $wdParts)) ?>">
            <?php foreach ($wdParts as $wi => $wPart): ?><?= $wi ? '<span class="wd-sp"></span>' : '' ?><span class="wd-w"><?php foreach (preg_split('//u', $wPart, -1, PREG_SPLIT_NO_EMPTY) as $ch): ?><span class="wd-l" aria-hidden="true"><?= e($ch) ?></span><?php endforeach; ?></span><?php endforeach; ?>
          </h3>
          <figure class="wd-pic" aria-hidden="true"><img src="<?= e(photo($pic)) ?>" alt="" width="600" height="440"
              loading="lazy" draggable="false"></figure>
          <div class="wd-body">
            <p class="wd-tag"><?= e($tag) ?></p>
            <p class="wd-desc"><?= e($desc) ?></p>
            <ul class="wd-subs">
              <?php foreach ($subs as $s): ?>
                <li><a href="<?= e(service_url($s)) ?>"><?= e($wdName($s)) ?></a></li><?php endforeach; ?>
            </ul>
            <a class="wd-go" href="<?= e($url) ?>">Explore <?= e(strtolower($word)) ?>
              <?= icon('arrow-up-right', 'ic ic-sm') ?></a>
          </div>
        </article>
      <?php endforeach; ?>

      <div class="wd-end">
        <p class="wd-h">That’s the menu. <em>Now let’s build yours.</em></p>
        <div class="wd-end-btns">
          <a class="fl-btn" href="<?= e(page_url('contact')) ?>#proposal">Get a free proposal
            <?= icon('arrow-up-right', 'ic ic-sm') ?></a>
          <a class="fl-btn ghost" href="<?= e(page_url('services')) ?>">See all <?= $svcCount ?> services</a>
        </div>
      </div>
    </div>

  </div>
</section>

<!-- =====================================================================
     GOOGLE ADS — a search page types itself, then "your brand" climbs to #1
     ===================================================================== -->
<?php
$ggList = [
  ['Search ads', 'Show up for the exact words your buyers type.'],
  ['Performance Max', 'One campaign across Search, YouTube, Maps and Gmail.'],
  ['YouTube ads', 'Five seconds to earn the watch — we make them count.'],
  ['Local & Maps', 'Calls and directions from people near your store.'],
  ['Conversion tracking', 'Every call, form and sale tied back to a keyword.'],
];
$mtList = [
  ['Reels & Stories', 'A hook in second one, the payoff by second three.'],
  ['Lead forms', 'Enquiries straight from the feed, no website needed.'],
  ['Catalogue ads', 'Your products, shown to people who already looked.'],
  ['Retargeting', 'Bring back the ones who almost bought.'],
  ['Creative testing', 'Ten hooks in, one winner out — every month.'],
];
$heartSvg = '<svg viewBox="0 0 32 29"><path d="M16 28.5S1 19.6 1 9.3C1 4.6 4.6 1 9 1c3 0 5.6 1.6 7 4 1.4-2.4 4-4 7-4 4.4 0 8 3.6 8 8.3C31 19.6 16 28.5 16 28.5z"/></svg>';
?>
<section class="ad ad-g" id="google-ads" data-tone="paper" data-gg>
  <div class="container">
    <div class="ad-head">
      <div>
        <p class="fl-chip"><i>⁞</i> 02 · Google Ads — high intent</p>
        <h2 class="ad-title"><span class="ad-big" data-ad-line>Found first,</span><em class="ad-serif"
            data-ad-line>right when they search.</em></h2>
      </div>
      <p class="ad-lede" data-up>People on Google already want something. We make sure your brand is the first one they
        see — and that every click is one your accounts team is happy to pay for.</p>
    </div>

    <div class="ad-body">
      <div class="gg-stage" data-gg-stage>
        <span class="gg-label">You, ranking #1</span>
        <div class="gg-win" aria-hidden="true">
          <div class="gg-bar"><i></i><i></i><i></i><span>google.com/search</span></div>
          <div class="gg-q">
            <span class="gg-g"><b>G</b></span>
            <span class="gg-type" data-gg-type="best digital marketing agency near me"></span><span
              class="gg-caret"></span>
            <span class="gg-mag"><?= icon('search', 'ic ic-sm') ?></span>
          </div>
          <ul class="gg-tabs">
            <li class="on">All</li>
            <li>Maps</li>
            <li>Images</li>
            <li>News</li>
            <li>Shopping</li>
          </ul>
          <ol class="gg-res" data-gg-res>
            <li class="gg-r"><span class="gg-fav"></span>
              <div><i style="width:46%"></i><i style="width:72%"></i><i style="width:88%"></i></div>
            </li>
            <li class="gg-r"><span class="gg-fav"></span>
              <div><i style="width:38%"></i><i style="width:64%"></i><i style="width:80%"></i></div>
            </li>
            <li class="gg-r"><span class="gg-fav"></span>
              <div><i style="width:52%"></i><i style="width:58%"></i><i style="width:76%"></i></div>
            </li>
            <li class="gg-r me">
              <small class="gg-sp">Sponsored</small>
              <div class="gg-site"><span class="gg-fav">#</span><span><b>Your Brand</b><small>yourbrand.in ›
                    get-a-quote</small></span></div>
              <h4>Your Brand — Free Quote in 24 Hours</h4>
              <p>Rated <b>4.8★</b> by local customers. Call now, book online or get directions.</p>
              <ul class="gg-links">
                <li>Get a quote</li>
                <li>Call now</li>
                <li>Directions</li>
              </ul>
            </li>
          </ol>
        </div>
        <div class="gg-pop gg-pop-a" aria-hidden="true"><span><?= icon('phone', 'ic ic-sm') ?></span>
          <div><b>New call</b><small>from Search ads · just now</small></div>
        </div>
        <div class="gg-pop gg-pop-b" aria-hidden="true"><span><?= icon('pin', 'ic ic-sm') ?></span>
          <div><b>+1 direction request</b><small>Google Maps</small></div>
        </div>
        <span class="ad-note">Illustrative</span>
      </div>

      <div class="ad-list">
        <p class="ad-lbl">What we run on Google</p>
        <ol>
          <?php foreach ($ggList as $i => [$t, $d]): ?>
            <li data-ad-row><span class="ad-n">G/<?= sprintf('%02d', $i + 1) ?></span>
              <div><b><?= e($t) ?></b><small><?= e($d) ?></small></div>
            </li>
          <?php endforeach; ?>
        </ol>
        <a class="fl-btn" href="<?= e(service_url('performance-marketing')) ?>">Google Ads management
          <?= icon('arrow-up-right', 'ic ic-sm') ?></a>
      </div>
    </div>
  </div>
</section>

<!-- =====================================================================
     META ADS — a phone feed keeps scrolling, hearts pop, sticker spins
     ===================================================================== -->
<section class="ad ad-m" id="meta-ads" data-tone="violet" data-mt>
  <div class="container">
    <div class="ad-head">
      <div>
        <p class="fl-chip"><i>⁞</i> 03 · Meta Ads — attention</p>
        <h2 class="ad-title"><span class="ad-big" data-ad-line>Stop the thumb.</span><em class="ad-serif"
            data-ad-line>Then win the tap.</em></h2>
      </div>
      <p class="ad-lede" data-up>No one opens Instagram looking for ads. So every creative we make has one job: stop the
        scroll in the first second, then earn the second look and the tap.</p>
    </div>

    <div class="ad-body">
      <div class="ad-list">
        <p class="ad-lbl">What we run on Meta</p>
        <ol>
          <?php foreach ($mtList as $i => [$t, $d]): ?>
            <li data-ad-row><span class="ad-n">M/<?= sprintf('%02d', $i + 1) ?></span>
              <div><b><?= e($t) ?></b><small><?= e($d) ?></small></div>
            </li>
          <?php endforeach; ?>
        </ol>
        <a class="fl-btn lime" href="<?= e(service_url('performance-marketing')) ?>">Meta Ads management
          <?= icon('arrow-up-right', 'ic ic-sm') ?></a>
      </div>

      <div class="mt-stage" data-mt-stage aria-hidden="true">
        <div class="mt-phone" data-mt-phone>
          <span class="mt-notch"></span>
          <div class="mt-top"><b>For you</b><span><?= $heartSvg ?></span></div>
          <div class="mt-feed">
            <div class="mt-roll">
              <?php for ($rep = 0; $rep < 2; $rep++):
                foreach (['w06', 'w01', 'w11', 'w08'] as $k => $w): ?>
                  <div class="mt-post">
                    <div class="mt-u"><img src="<?= e(img('logo-mark.png')) ?>" alt="" width="40" height="40"
                        loading="lazy"><b>yourbrand</b><small>Sponsored</small></div>
                    <div class="mt-img"><img src="<?= e(img("work/$w.webp")) ?>" alt="" width="520" height="820"
                        loading="lazy"></div>
                    <div class="mt-act"><?= $heartSvg ?><i></i><i></i><em><?= ['2,418', '986', '1,204', '3,077'][$k] ?>
                        likes</em></div>
                  </div>
                <?php endforeach; endfor; ?>
            </div>
          </div>
          <span class="mt-hearts" data-mt-hearts></span>
        </div>
        <div class="mt-bubble">wait, where’s this <b>from?</b></div>
        <span class="mt-sticker">
          <svg viewBox="0 0 120 120">
            <defs>
              <path id="mtc" d="M60 60m-44 0a44 44 0 1 1 88 0a44 44 0 1 1-88 0" />
            </defs><text>
              <textPath href="#mtc">STOP · LOOK · TAP · STOP · LOOK · TAP ·</textPath>
            </text>
          </svg>
          <b>✦</b>
        </span>
      </div>
    </div>
  </div>
</section>

<!-- =====================================================================
     DIVE IN — big letters rise, then dive down into the work below
     ===================================================================== -->
<section class="dv" id="dive" data-tone="ink" data-dv aria-label="Dive in — the work is right below">
  <div class="dv-pin">
    <p class="dv-word" aria-hidden="true">
      <?php foreach (str_split('DIVE IN.') as $ch): ?>  <?= $ch === ' ' ? '<span class="dv-sp"></span>' : '<span class="dv-l"><span>' . e($ch) . '</span></span>' ?><?php endforeach; ?>
    </p>
    <p class="dv-sub" aria-hidden="true">the work is right below</p>
  </div>
</section>

<!-- =====================================================================
     SELECTED WORK — poster cards on a 3D ring that spins as you scroll.
     Replace the text / images with your real case studies any time:
     [image, big line, card title, type, channels, card colour, text colour, sticker]
     ===================================================================== -->
<?php
$cases = [
  ['work/w01.webp', "Ring-light\nready.", 'Beauty reel series', 'Influencer · Reels', 'Instagram', '#5233ee', '#f4efe6', 'Reels'],
  ['work/w02.webp', "Colour\nthat sells.", 'Fashion brand shoot', 'Brand shoot', 'Photo · Video', '#d4f36b', '#17122b', 'Shoot'],
  ['photos/storelaunch.webp', "Grand\nopening.", 'Store launch day', 'Store launch event', 'Event · Meta · OOH', '#ff8ccf', '#17122b', 'Live'],
  ['work/w07.webp', "Night\nlaunch.", 'Product launch night', 'Product launch', 'Event · Reels', '#f4efe6', '#17122b', 'Launch'],
  ['photos/seo.webp', "Page\none.", 'Local SEO push', 'SEO · AEO · GEO', 'Google · AI search', '#ffd23f', '#17122b', 'SEO'],
  ['work/w06.webp', "Swipe\nup.", 'Meta ads creative', 'Performance marketing', 'Meta · Google Ads', '#5233ee', '#f4efe6', 'Ads'],
  ['work/w05.webp', "Day one at\nthe ramp.", 'Campus BTL activation', 'BTL activation', 'On-ground · Reels', '#d4f36b', '#17122b', 'BTL'],
  ['photos/vehicle.webp', "On the\nmove.", 'Fleet vehicle branding', 'Vehicle branding', 'OOH · Print', '#ff8ccf', '#17122b', 'OOH'],
  ['work/w03.webp', "Behind\nthe shoot.", 'UGC content day', 'UGC video creation', 'Reels · Ads', '#f4efe6', '#17122b', 'UGC'],
  ['photos/wedding.webp', "Say\nyes.", 'Destination wedding', 'Wedding planning', 'Event · Décor', '#ffd23f', '#17122b', 'I do'],
];
?>
<section class="wk" id="cases" data-tone="ink">
  <div class="wk-pin">
    <span class="wk-bg" aria-hidden="true"></span>
    <div class="wk-head">
      <p class="fl-chip lime"><i>⁞</i> 04 · Selected work</p>
      <h2 class="wk-title"><span>Work that</span><em>got people talking.</em></h2>
    </div>

    <div class="wk-ring-wrap">
      <div class="wk-ring" data-ring style="--n:<?= count($cases) ?>">
        <?php foreach ($cases as $i => [$im, $big, $name, $kind, $ch, $bg, $fg, $st]): ?>
          <article class="wk-card" style="--i:<?= $i ?>;--bg:<?= e($bg) ?>;--fg:<?= e($fg) ?>" data-case="<?= $i ?>"
            data-title="<?= e($name) ?>" data-sub="<?= e($kind . ' · ' . $ch) ?>" data-img="<?= e(img($im)) ?>">
            <div class="wk-copy">
              <b class="wk-big"><?= nl2br(e($big)) ?></b>
              <span class="wk-kind"><?= e($name) ?></span>
              <span class="wk-ch"><?= e($kind . ' · ' . $ch) ?></span>
            </div>
            <figure class="wk-img"><img src="<?= e(img($im)) ?>" alt="<?= e($name) ?>" loading="lazy" draggable="false"
                width="520" height="820"></figure>
            <span class="wk-st"><?= e($st) ?></span>
          </article>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="wk-count" aria-hidden="true"></div>
    <div class="wk-info" aria-live="polite">
      <img src="<?= e(img($cases[0][0])) ?>" alt="" data-ci-img width="64" height="48">
      <span><b data-ci-title><?= e($cases[0][2]) ?></b><small
          data-ci-sub><?= e($cases[0][3] . ' · ' . $cases[0][4]) ?></small></span>
      <a class="wk-plus" href="<?= e(page_url('contact')) ?>#proposal" aria-label="Start a project like this">+</a>
    </div>
    <a class="wk-sticker" href="<?= e(page_url('contact')) ?>#proposal" aria-label="Start your project">
      <svg viewBox="0 0 120 120" aria-hidden="true">
        <defs>
          <path id="wkc" d="M60 60m-45 0a45 45 0 1 1 90 0a45 45 0 1 1-90 0" />
        </defs><text>
          <textPath href="#wkc">YOUR BRAND COULD BE NEXT · START A PROJECT ·</textPath>
        </text>
      </svg>
      <b>✦</b>
    </a>
  </div>
</section>






<!-- =====================================================================
     WHY CHOOSE US — cards + two vertical image columns.
     Hidden for now: set $showWhy = true to bring it back.
     ===================================================================== -->
<?php $showWhy = false;
if ($showWhy): ?>
<section class="why" id="why" data-tone="paper">
  <div class="container">
    <div class="why-head">
      <span class="kick"><i>✳</i> 05. Why choose us?</span>
      <h2 class="h-xl" data-split-lines>We combine creative storytelling with strategy</h2>
    </div>
    <div class="why-grid">
      <?php foreach ([0, 1] as $side): ?>
        <div class="why-col <?= $side ? 'right' : 'left' ?>">
          <?php for ($k = $side * 3; $k < $side * 3 + 3; $k++):
            [$ic, $t, $d] = $why[$k]; ?>
            <article class="why-card" data-up>
              <span class="wc-num"><?= sprintf('%02d', $k + 1) ?></span>
              <div class="wc-head"><span class="wc-ic"><?= icon($ic) ?></span>
                <h3><?= e($t) ?></h3>
              </div>
              <p><?= e($d) ?></p>
            </article>
          <?php endfor; ?>
        </div>
        <?php if ($side === 0): ?>
          <div class="why-media" aria-hidden="true">
            <?php foreach (['down' => [1, 2, 3, 4, 5], 'up' => [6, 7, 8, 9, 10]] as $dir => $imgs): ?>
              <div class="wm-col" data-vloop="<?= $dir ?>">
                <div class="wm-set"><?php foreach ($imgs as $c): ?><img src="<?= e(img(sprintf('col/c%02d.webp', $c))) ?>"
                      alt="" width="640" height="800" loading="lazy"><?php endforeach; ?></div>
                <div class="wm-set"><?php foreach ($imgs as $c): ?><img src="<?= e(img(sprintf('col/c%02d.webp', $c))) ?>"
                      alt="" width="640" height="800" loading="lazy"><?php endforeach; ?></div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- =====================================================================
     HOW WE WORK — pinned; the three points slide in one by one as you scroll
     (same feel as "What we do"). The points come from $steps at the top.
     ===================================================================== -->
<?php
// a short handwritten-style line for each step (same order as $steps)
$hwTags = ['brief to delivery, on a clear clock', 'same faces, start to finish', 'your team, one call away'];
$hwN = count($steps);
?>
<section class="hw" id="process" data-tone="night" data-hw>
  <div class="hw-pin">
    <div class="hw-hud" aria-hidden="true">
      <span class="fl-chip wd-chip"><i>⁞</i> 05 · How we work</span>
      <span class="wd-count"><b data-hw-num>00</b> / <?= sprintf('%02d', $hwN) ?></span>
    </div>

    <div class="hw-track" data-hw-track>
      <div class="hw-intro">
        <h2 class="wd-h">From first call <em>to full house.</em></h2>
        <p>A simple, transparent process — the same dedicated people from the first meeting to the final report.</p>
        <span class="wd-arrow" aria-hidden="true">Here’s how <svg viewBox="0 0 60 16">
            <path d="M2 8h54M48 2l8 6-8 6" />
          </svg></span>
      </div>

      <?php foreach ($steps as $i => [$img, $t, $d]): ?>
        <article class="hw-step" data-hw-step>
          <div class="hw-ring">
            <span class="hw-dash" aria-hidden="true"></span>
            <img src="<?= e(img("$img.webp")) ?>" alt="" width="700" height="700" loading="lazy">
            <b><?= sprintf('%02d', $i + 1) ?></b>
          </div>
          <p class="hw-tag"><?= e($hwTags[$i] ?? '') ?></p>
          <h3 class="hw-t" aria-label="<?= e($t) ?>"><?php foreach (explode(' ', $t) as $w): ?><span class="hw-w"
                aria-hidden="true"><?php foreach (mb_str_split($w) as $ch): ?><span
                    class="hw-l"><?= e($ch) ?></span><?php endforeach; ?></span><?php endforeach; ?></h3>
          <p class="hw-d"><?= e($d) ?></p>
        </article>
        <?php if ($i < $hwN - 1): ?>
          <svg class="hw-link <?= $i % 2 ? 'dn' : 'up' ?>" viewBox="0 0 160 90" aria-hidden="true">
            <defs>
              <mask id="hwm<?= $i ?>">
                <path d="<?= $i % 2 ? 'M6 16C50 4 100 30 146 74' : 'M6 74C50 86 100 60 146 16' ?>" fill="none" stroke="#fff"
                  stroke-width="8" data-hw-mask />
              </mask>
            </defs>
            <path d="<?= $i % 2 ? 'M6 16C50 4 100 30 146 74' : 'M6 74C50 86 100 60 146 16' ?>" fill="none"
              stroke="currentColor" stroke-width="2.2" stroke-dasharray="5 8" stroke-linecap="round"
              mask="url(#hwm<?= $i ?>)" />
            <path class="hw-head" d="<?= $i % 2 ? 'M134 74h13v-13' : 'M134 16h13v13' ?>" fill="none" stroke="currentColor"
              stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" />
          </svg>
        <?php endif; ?>
      <?php endforeach; ?>

      <div class="hw-end">
        <p class="wd-h">That’s how we work. <em>Your turn.</em></p>
        <a class="fl-btn lime" href="<?= e(page_url('contact')) ?>#proposal">Book a free discovery call
          <?= icon('arrow-up-right', 'ic ic-sm') ?></a>
      </div>
    </div>

  </div>
</section>

<!-- =====================================================================
     CHAPTERS — pick your goal (dial + chapters, pinned on scroll)
     ===================================================================== -->
<section class="chap" id="goals" data-tone="lilac">
  <div class="chap-pin">
    <div class="chap-dial" aria-hidden="true">
      <svg class="dial" viewBox="0 0 600 600">
        <circle cx="0" cy="300" r="280" class="d-arc" />
        <circle cx="0" cy="300" r="200" class="d-arc thin" />
        <g class="d-ticks"><?php for ($t = -60; $t <= 60; $t += 4):
          $a = deg2rad($t);
          $r1 = 280;
          $r2 = $t % 20 === 0 ? 256 : 268; ?>
            <line x1="<?= round(cos($a) * $r1, 1) ?>" y1="<?= round(300 + sin($a) * $r1, 1) ?>"
              x2="<?= round(cos($a) * $r2, 1) ?>" y2="<?= round(300 + sin($a) * $r2, 1) ?>"
              class="<?= $t % 20 === 0 ? 'big' : '' ?>" /><?php endfor; ?>
        </g>
        <g class="d-needle" data-needle>
          <line x1="0" y1="300" x2="232" y2="300" />
          <circle cx="232" cy="300" r="8" />
        </g>
        <circle cx="0" cy="300" r="26" class="d-hub" />
      </svg>
      <?php foreach ($chapters as $i => $c): ?><span class="d-chip" style="--a:<?= -40 + $i * 20 ?>deg"
          data-chip="<?= $i ?>"><?= sprintf('%02d', $i + 1) ?></span><?php endforeach; ?>
    </div>

    <div class="chap-copy">
      <?php foreach ($chapters as $i => [$name, $title, $text, $links]): ?>
        <article class="cs<?= $i === 0 ? ' is-on' : '' ?>" data-chapter="<?= $i ?>">
          <div class="cs-tag"><span>Chapter <?= sprintf('%02d', $i + 1) ?></span><em><?= e($name) ?></em></div>
          <?php $tw = explode(' ', $title); $tLast = array_pop($tw); /* last word = the pink-serif accent */ ?>
          <h3><i class="dot"></i><?= e(implode(' ', $tw)) ?> <em><?= e($tLast) ?></em></h3>
          <p><?= e($text) ?></p>
          <div class="cs-links">
            <?php foreach ($links as $slug):
              if (!($sv = service($slug)))
                continue; ?><a href="<?= e(service_url($slug)) ?>"><?= e($sv['name']) ?>
                <?= icon('arrow-up-right', 'ic ic-xs') ?></a><?php endforeach; ?>
          </div>
        </article>
      <?php endforeach; ?>
    
    </div>
  </div>
</section>

<!-- =====================================================================
     TESTIMONIALS — click a photo to read that client's review.
     The ring moves to the next review by itself every few seconds.
     ===================================================================== -->
<?php
/* Sample reviews: replace each one with a real client review.
   photo  = image inside assets/img/ (leave '' to show the client's initials)
   name   = client's name, role = company / service, rating = 1 to 5
   (Reviews added from the admin panel are shown here instead, if there are any.) */
$testimonials = [
  [
    'photo' => 'avatars/v1.webp',
    'name' => 'Client Name',
    'role' => 'Company · Social media',
    'rating' => 5,
    'text' => 'Add your client’s review here. Two or three lines about the work you did together reads best.'
  ],
  [
    'photo' => 'avatars/v2.webp',
    'name' => 'Client Name',
    'role' => 'Company · Google Ads',
    'rating' => 5,
    'text' => 'Replace this text with a real review — for example, what changed for their business after working with you.'
  ],
  [
    'photo' => 'avatars/v3.webp',
    'name' => 'Client Name',
    'role' => 'Company · Website',
    'rating' => 5,
    'text' => 'Paste a Google review here, word for word, with the client’s permission.'
  ],
  [
    'photo' => 'avatars/v4.webp',
    'name' => 'Client Name',
    'role' => 'Company · Event',
    'rating' => 5,
    'text' => 'Another client review goes here. Mention the service — social media, ads, a website or an event.'
  ],
  [
    'photo' => '',
    'name' => 'Client Name',
    'role' => 'Company · Branding',
    'rating' => 5,
    'text' => 'Keep each review short and real. Swap this sample text for your client’s own words.'
  ],
  [
    'photo' => '',
    'name' => 'Client Name',
    'role' => 'Company · Video',
    'rating' => 5,
    'text' => 'Add one more review here, and put the client’s photo in assets/img/avatars/.'
  ],
];
if ($reviews) {
  $testimonials = array_map(fn($r) => ['photo' => '', 'name' => $r['name'], 'role' => $r['source'] ?: 'Google review', 'rating' => (int) $r['rating'], 'text' => $r['text']], array_slice($reviews, 0, 16));
}
$tN = count($testimonials);
$tSlots = $tN * (int) ceil(16 / $tN);   // photos repeat so the ring is always full
$tStep = 360 / $tSlots;
$tIni = function (string $n): string {
  $p = preg_split('/\s+/', trim($n));
  return mb_strtoupper(mb_substr($p[0], 0, 1) . (count($p) > 1 ? mb_substr(end($p), 0, 1) : ''));
};
?>
<section class="tst" id="reviews" data-tone="night" data-tst>
  <div class="container">
    <div class="tst-head">
      <div>
        <span class="fl-chip lime tst-chip"><i>⁞</i> 06 · Client reviews</span>
        <h2 class="h-xl tst-title" data-split-lines>What clients <em>say.</em></h2>
      </div>
      <div class="tst-side">
        <div class="tst-score">
          <span class="tst-g"><?= $gLogo ?? '' ?></span>
          <span class="tst-sc">
            <span class="tst-row"><b><?= e(config('rating')) ?></b><span class="tst-st" role="img"
                aria-label="<?= e(config('rating')) ?> out of 5 stars"><?= str_repeat(icon('star', 'ic ic-xs'), 5) ?></span></span>
            <small>Based on <?= (int) config('reviews_count') ?> Google Reviews</small>
          </span>
        </div>
        <a class="tst-more" href="<?= e(config('google_reviews_url')) ?>" target="_blank" rel="noopener">
          See all <?= (int) config('reviews_count') ?> reviews <i><?= icon('arrow-right', 'ic ic-sm') ?></i>
        </a>
      </div>
    </div>

    <div class="tst-stage">
      <div class="tst-arc">
        <div class="tst-ring" data-tst-ring>
          <?php for ($k = 0; $k < $tSlots; $k++):
            $t = $testimonials[$k % $tN]; ?>
            <button type="button" class="tst-av<?= $k === 0 ? ' is-on' : '' ?>"
              style="--a:<?= round($k * $tStep, 3) ?>deg" data-tst-slot="<?= $k ?>" <?= $k < $tN ? ' aria-label="Show review ' . ($k + 1) . ' — ' . e($t['name']) . '"' : ' tabindex="-1" aria-hidden="true"' ?>>
              <?php if ($t['photo']): ?><img src="<?= e(img($t['photo'])) ?>" alt="" width="120" height="120"
                  loading="lazy"><?php else: ?><span><?= e($tIni($t['name'])) ?></span><?php endif; ?>
            </button>
          <?php endfor; ?>
        </div>
      </div>

      <div class="tst-center">
        <svg class="tst-mark" viewBox="0 0 64 48" aria-hidden="true">
          <path
            d="M0 48V28C0 12 8 3 24 0l3 7c-8 3-12 8-12 15h11v26H0zm37 0V28c0-16 8-25 24-28l3 7c-8 3-12 8-12 15h11v26H37z" />
        </svg>
        <div class="tst-quotes" aria-live="polite">
          <?php foreach ($testimonials as $i => $t): ?>
            <figure class="tst-q<?= $i === 0 ? ' is-on' : '' ?>" data-tst-q
              aria-hidden="<?= $i === 0 ? 'false' : 'true' ?>">
              <blockquote>
                <p><?= e($t['text']) ?></p>
              </blockquote>
              <figcaption>
                <span class="tst-stars"
                  aria-label="<?= max(1, min(5, (int) $t['rating'])) ?> out of 5 stars"><?= str_repeat(icon('star', 'ic ic-xs'), max(1, min(5, (int) $t['rating']))) ?></span>
                <b><?= e($t['name']) ?></b><small><?= e($t['role']) ?></small>
              </figcaption>
            </figure>
          <?php endforeach; ?>
        </div>
        <span class="tst-line" aria-hidden="true"><i data-tst-bar></i></span>
      </div>
    </div>
  </div>
</section>

<!-- =====================================================================
     INSTA FAM — follow us on Instagram. Title letters drop in, the phone
     and cards fly in, stickers pop, hearts float; posts get "double-tap"
     hearts. Numbers and links are set just below.
     ===================================================================== -->
<?php
$fam = [
  'handle' => 'hashtag_media_n_entertainment',
  'url' => (config('social')['instagram'] ?? '') ?: 'https://www.instagram.com/hashtag_media_n_entertainment/',
  'followers' => 5253,   // update from your Instagram profile now and then
  'posts' => 471,
];
$famK = floor($fam['followers'] / 100) / 10;            // 5253 → 5.2
$famHeart = '<svg viewBox="0 0 32 29"><path d="M16 28.5S1 19.6 1 9.3C1 4.6 4.6 1 9 1c3 0 5.6 1.6 7 4 1.4-2.4 4-4 7-4 4.4 0 8 3.6 8 8.3C31 19.6 16 28.5 16 28.5z"/></svg>';
// floating hearts: left %, top %, size px, colour, scroll speed
$famHearts = [
  [3, 8, 40, 'a', .6],
  [24, 4, 26, 'b', .3],
  [47, 3, 34, 'c', .8],
  [57, 10, 22, 'a', .4],
  [66, 24, 30, 'b', .7],
  [93, 5, 34, 'a', .5],
  [88, 44, 46, 'b', .9],
  [1, 46, 52, 'a', .5],
  [36, 62, 30, 'c', .6],
  [60, 76, 58, 'a', .4],
  [84, 90, 30, 'b', .7],
  [13, 92, 26, 'c', .3],
  [52, 96, 22, 'b', .8]
];
// the six posts on the phone: photo posts use images from assets/img, text posts are drawn with CSS
$famPosts = [
  ['type' => 'abduction', 'pin' => true],
  ['type' => 'photo', 'img' => 'photos/launch.webp', 'pin' => true],
  ['type' => 'photo', 'img' => 'photos/video.webp', 'reel' => true],
  ['type' => 'pov', 'img' => 'photos/digital.webp', 'text' => 'POV: Going to ask a doubt to my colleague', 'reel' => true],
  ['type' => 'men', 'reel' => true],
  ['type' => 'brand', 'reel' => true],
];
?>
<section class="fam" id="insta" data-tone="lilac" data-fam>
  <div class="fam-hearts" aria-hidden="true">
    <?php foreach ($famHearts as [$x, $y, $s, $c, $sp]): ?>
      <span class="fam-heart fam-heart-<?= $c ?>" style="left:<?= $x ?>%;top:<?= $y ?>%;--hs:<?= $s ?>px"
        data-fam-speed="<?= $sp ?>"><?= $famHeart ?></span>
    <?php endforeach; ?>
  </div>

  <div class="container fam-grid">
    <div class="fam-top">
      <p class="fam-no">08 <span>· Insta fam</span></p>
      <h2 class="fam-title" aria-label="Insta fam"><?php foreach (['INSTA', 'FAM'] as $w): ?><span class="w"
            aria-hidden="true"><?php foreach (str_split($w) as $ch): ?><span
                class="l"><?= $ch ?></span><?php endforeach; ?></span><?php endforeach; ?></h2>
      <a class="fam-handle" href="<?= e($fam['url']) ?>" target="_blank" rel="noopener">@<?= e($fam['handle']) ?> ↗</a>
    </div>

    <!-- winged Instagram sticker + posts count -->
    <div class="fam-wing">
      <span class="fam-st fam-st-wing" data-fam-speed=".5" aria-hidden="true">
        <svg viewBox="0 0 220 130">
          <g class="wl">
            <path d="M70 66C52 40 22 28 4 34c10 6 14 12 12 18 10 0 14 6 12 12 10 0 14 6 10 14 14 2 26-2 36-12z" />
          </g>
          <g class="wr">
            <path d="M150 66c18-26 48-38 66-32-10 6-14 12-12 18-10 0-14 6-12 12-10 0-14 6-10 14-14 2-26-2-36-12z" />
          </g>
          <defs>
            <radialGradient id="famIg" cx="30%" cy="107%" r="150%">
              <stop offset="0" stop-color="#fdf497" />
              <stop offset=".05" stop-color="#fdf497" />
              <stop offset=".45" stop-color="#fd5949" />
              <stop offset=".6" stop-color="#d6249f" />
              <stop offset=".9" stop-color="#285aeb" />
            </radialGradient>
          </defs>
          <rect x="66" y="22" width="88" height="88" rx="26" class="box" fill="url(#famIg)" />
          <rect x="88" y="44" width="44" height="44" rx="13" class="cam" />
          <circle cx="110" cy="66" r="10.5" class="cam" />
          <circle cx="135" cy="40" r="3.6" class="dot" />
        </svg>
      </span>
      <p class="fam-stat"><b><?= number_format($fam['posts']) ?></b><small>Posts &amp; reels</small></p>
    </div>

    <div class="fam-copy">
      <p class="fam-desc">Reels, behind-the-scenes, office fun and the work we make for brands. Join the family that
        makes it all happen.</p>
      <div class="fam-big"><b data-fam-count="<?= $famK ?>"><?= $famK ?>K</b><i>+</i><small>Followers &amp;
          counting</small></div>
    </div>

    <!-- phone: our Instagram profile -->
    <div class="fam-phone-wrap" data-fam-speed=".2">
      <div class="fam-tilt">
        <div class="fam-float">
          <span class="fam-st fam-st-tape" aria-hidden="true"><i></i><b>#HashtagArmy</b><i></i></span>
          <div class="fam-phone">
            <!-- live notification that drops in every few seconds (messages: data-fam-toast, split by |) -->
            <span class="fp-toast" aria-hidden="true"
              data-fam-toast="New follower from Chandigarh|Someone loved your latest reel ❤|New comment: “Need this for my brand!”|Your reel is being shared ↗"><img
                src="<?= e(img('logo-mark.png')) ?>" alt="" width="28" height="28"><span><b>Instagram</b><i
                  data-fam-msg></i></span><small>now</small></span>
            <div class="fp-bar">
              <span><?= icon('arrow-left', 'ic ic-xs') ?></span><b><?= e($fam['handle']) ?></b><span>⋮</span>
            </div>
            <div class="fp-head">
              <span class="fp-av"><img src="<?= e(img('logo-mark.png')) ?>" alt="" width="60" height="60"
                  loading="lazy"></span>
              <div class="fp-name"><b>Hashtag Media</b><small>Marketing agency</small>
                <ul class="fp-nums">
                  <li><b><?= number_format($fam['posts']) ?></b>posts</li>
                  <li><b><?= number_format($fam['followers']) ?></b>followers</li>
                </ul>
              </div>
            </div>
            <p class="fp-bio">Your 360° Marketing Partner<br>Digital Marketing | Influencers | SEO | UGC | Video</p>
            <div class="fp-btns"><a href="<?= e($fam['url']) ?>" target="_blank"
                rel="noopener">Follow</a><span>Message</span></div>
            <ul class="fp-hl">
              <li><i><?= icon('users', 'ic') ?></i>Team</li>
              <li><i><?= icon('award', 'ic') ?></i>Milestone</li>
              <li><i><?= icon('gift', 'ic') ?></i>Celebrations</li>
              <li><i><?= icon('video', 'ic') ?></i>BTS</li>
            </ul>
            <a class="fp-posts" href="<?= e($fam['url']) ?>" target="_blank" rel="noopener"
              aria-label="See our posts on Instagram">
              <?php foreach ($famPosts as $p): ?>
                <span class="fp-post fp-<?= $p['type'] ?>" data-fam-post>
                  <?php if (!empty($p['img'])): ?><img src="<?= e(img($p['img'])) ?>" alt="" loading="lazy" width="300"
                      height="360"><?php endif; ?>
                  <?php if ($p['type'] === 'abduction'): ?><b>ABDUCTION</b><small>THE SEARCH BEGINS</small><?php endif; ?>
                  <?php if ($p['type'] === 'pov'): ?><em><?= e($p['text']) ?></em><?php endif; ?>
                  <?php if ($p['type'] === 'men'): ?><b>TYPES OF MEN</b><em>IN OFFICE</em><?php endif; ?>
                  <?php if ($p['type'] === 'brand'): ?><small>Everything your</small><b>BRAND NEEDS</b><?php endif; ?>
                  <?php if (!empty($p['pin'])): ?><i class="fp-tag">📌</i><?php elseif (!empty($p['reel'])): ?><i
                      class="fp-tag"><?= icon('video', 'ic ic-xs') ?></i><?php endif; ?>
                  <span class="fp-like"><?= $famHeart ?></span>
                </span>
              <?php endforeach; ?>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <a class="fam-follow" href="<?= e($fam['url']) ?>" target="_blank" rel="noopener">Follow on Instagram
    <?= icon('arrow-up-right', 'ic ic-sm') ?></a>
</section>

<!-- =====================================================================
     VISIT US — a cartoon of our real building builds itself as you scroll
     ===================================================================== -->
<?php
$visitAddr = '2nd Floor, SCF 261, Sector 16, Panchkula, Haryana 134113';
$visitMaps = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode('Hashtag Media and Entertainment India, SCF 261, Sector 16, Panchkula, Haryana 134113');
$visitStops = [
  ['City', 'Panchkula, Haryana 134113', ''],
  ['Sector', 'Sector 16', ''],
  ['Building', 'SCF 261', ''],
  ['Floor', '2nd Floor', ''],
];
// telecom tower lattice (behind the buildings)
$twX = function ($y) {
  $k = (330 - $y) * 12 / 270;
  return [round(350 + $k, 1), round(392 - $k, 1)];
};
$tower = '';
for ($y = 66; $y < 306; $y += 24) {
  [$l, $r] = $twX($y);
  [$l2, $r2] = $twX($y + 24);
  $y2 = $y + 24;
  $tower .= "M$l {$y}H$r M$l2 {$y2}L$r {$y} M$r2 {$y2}L$l {$y} ";
}
[$tl0, $tr0] = $twX(330);
[$tl1, $tr1] = $twX(60);
// a cartoon car (drawn facing right, wheels on y=0)
$suv = '<path class="lc-body" d="M2 -14V-40Q2 -46 8 -46H112Q118 -46 118 -40V-14Z"/>'
  . '<path class="lc-body" d="M12 -46L20 -68H94L106 -46Z"/>'
  . '<path class="lc-glass" d="M24 -48L29 -63H55V-48ZM61 -48V-63H90L98 -48Z"/>'
  . '<rect x="22" y="-74" width="70" height="5" rx="2" fill="#1d1b4b"/>'
  . '<rect x="104" y="-38" width="12" height="7" rx="2" fill="#ffd166" stroke="#1d1b4b" stroke-width="2"/>'
  . '<path d="M58 -44V-16" stroke="#1d1b4b" stroke-width="2"/>'
  . '<g transform="translate(30 -12)"><g class="lc-wh"><circle r="13"/><circle r="5" class="hub"/><path d="M0 -9V9"/></g></g>'
  . '<g transform="translate(92 -12)"><g class="lc-wh"><circle r="13"/><circle r="5" class="hub"/><path d="M0 -9V9"/></g></g>';
$sedan = '<path class="lc-body" d="M0 -14V-30Q2 -38 14 -40L34 -42L50 -58Q56 -62 66 -62H86Q96 -62 102 -54L112 -42L124 -40Q130 -38 130 -30V-14Z"/>'
  . '<path class="lc-glass" d="M54 -44L63 -55H78V-44ZM84 -44V-55H96L104 -44Z"/>'
  . '<rect x="120" y="-34" width="9" height="6" rx="2" fill="#ffd166" stroke="#1d1b4b" stroke-width="2"/>'
  . '<g transform="translate(30 -12)"><g class="lc-wh"><circle r="12"/><circle r="4.5" class="hub"/><path d="M0 -8V8"/></g></g>'
  . '<g transform="translate(102 -12)"><g class="lc-wh"><circle r="12"/><circle r="4.5" class="hub"/><path d="M0 -8V8"/></g></g>';
$cloud = '<path d="M10 50H96A16 16 0 0 0 98 18A22 22 0 0 0 58 6A26 26 0 0 0 14 20A15 15 0 0 0 10 50Z"/>';
?>
<section class="loc" id="visit" data-tone="night" data-visit>
  <div class="container">
    <div class="loc-grid">
      <div class="loc-copy">

        <header class="loc-head">
          <p class="fl-chip loc-chip"><i>⁞</i> Visit the studio</p>
          <h2 class="loc-title" data-loc-title>
            <span>Come say hi.</span> <em>Chai’s on us.</em>
          </h2>
          <p class="loc-lede" data-up>Bring your idea — we’ll sit down together and turn it into a plan.</p>
        </header>

        <div class="loc-addr" data-up>
          <span class="la-pin"><?= icon('pin', 'ic') ?></span>
          <p><small>Our studio</small><b>2nd Floor, SCF 261</b><span>Sector 16, Panchkula, Haryana 134113</span></p>
        </div>

        <div class="loc-foot">
          <?php if (config('hours')): ?>
            <p class="loc-hours"><?= icon('clock', 'ic ic-xs') ?>   <?= e(config('hours')) ?></p>
          <?php endif; ?>
          <div class="loc-actions">
            <a class="btn-coral magnetic" href="<?= e($visitMaps) ?>" target="_blank" rel="noopener">Get directions
              <?= icon('arrow-up-right', 'ic ic-sm') ?></a>
            <button class="btn-line loc-copybtn" type="button"
              data-loc-copy="Hashtag Media and Entertainment India, <?= e($visitAddr) ?>"><?= icon('file', 'ic ic-sm') ?><span>Copy
                address</span></button>
          </div>
        </div>

      </div><!-- /.loc-copy -->

      <!-- the cartoon street -->
      <div class="loc-stage">
        <div class="loc-card">
          <svg class="loc-scene" viewBox="0 0 640 600" preserveAspectRatio="xMidYMid slice" role="img"
            aria-label="Cartoon of the Hashtag Media building — 2nd Floor, SCF 261, Sector 16, Panchkula">
            <defs>
              <linearGradient id="lcSky" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0" stop-color="#7a72f2" />
                <stop offset=".55" stop-color="#b2a9ff" />
                <stop offset="1" stop-color="#ffd2d8" />
              </linearGradient>
              <pattern id="lcBrick" width="24" height="12" patternUnits="userSpaceOnUse">
                <rect width="24" height="12" fill="#e0775a" />
                <path d="M0 .6H24M0 6.6H24M12 0V6M1 6V12M23 6V12" stroke="#b9583f" stroke-width="1.4" />
              </pattern>
              <pattern id="lcStripe" width="20" height="40" patternUnits="userSpaceOnUse">
                <rect width="20" height="40" fill="#fff" />
                <rect width="10" height="40" fill="#ff6b5b" />
              </pattern>
              <pattern id="lcStripe2" width="20" height="40" patternUnits="userSpaceOnUse">
                <rect width="20" height="40" fill="#fff" />
                <rect width="10" height="40" fill="#8c84ff" />
              </pattern>
              <clipPath id="lcWin1">
                <rect x="164" y="294" width="42" height="36" />
              </clipPath>
            </defs>

            <rect class="lc-sky" width="640" height="600" fill="url(#lcSky)" />

            <!-- sun -->
            <g id="lc-sun" transform="translate(522 138)">
              <circle r="78" fill="#fff4c9" opacity=".35" />
              <g class="lc-rays">
                <path
                  d="M0 -70V-56M0 56V70M-70 0H-56M56 0H70M-49 -49L-40 -40M40 40L49 49M-49 49L-40 40M40 -40L49 -49" />
              </g>
              <circle r="44" fill="#ffd166" stroke="#1d1b4b" stroke-width="3" />
              <path d="M-26 -14A30 30 0 0 1 -6 -32" fill="none" stroke="#fff6d6" stroke-width="5"
                stroke-linecap="round" />
            </g>

            <!-- clouds + birds -->
            <g class="lc-cloud" transform="translate(30 58)">
              <g class="lc-drift"><?= $cloud ?></g>
            </g>
            <g class="lc-cloud" transform="translate(372 34) scale(.72)">
              <g class="lc-drift" style="animation-duration:9s;animation-delay:-3s"><?= $cloud ?></g>
            </g>
            <g class="lc-cloud" transform="translate(560 214) scale(.6)">
              <g class="lc-drift" style="animation-duration:6s;animation-delay:-1s"><?= $cloud ?></g>
            </g>
            <g class="lc-birds" transform="translate(230 74)">
              <path d="M0 0Q6 -7 12 0Q18 -7 24 0" />
              <path d="M30 -14Q35 -20 40 -14Q45 -20 50 -14" />
              <path d="M56 4Q60 -1 64 4Q68 -1 72 4" />
            </g>

            <!-- telecom tower peeking from behind -->
            <g id="lc-tower">
              <path class="lc-lattice"
                d="M<?= $tl0 ?> 330L<?= $tl1 ?> 60M<?= $tr0 ?> 330L<?= $tr1 ?> 60 <?= $tower ?>" />
              <rect x="350" y="64" width="9" height="26" rx="2" class="lc-ant" />
              <rect x="383" y="64" width="9" height="26" rx="2" class="lc-ant" />
              <rect x="366" y="70" width="9" height="22" rx="2" class="lc-ant" />
              <path d="M371 60V30" stroke="#1d1b4b" stroke-width="3" />
              <circle class="lc-beacon" cx="371" cy="27" r="5.5" />
            </g>

            <!-- neighbour (left) -->
            <g id="lc-left">
              <rect x="-10" y="206" width="164" height="296" fill="#c9c5ea" stroke="#1d1b4b" stroke-width="3" />
              <rect x="-10" y="420" width="164" height="82" fill="url(#lcBrick)" stroke="#1d1b4b" stroke-width="3" />
              <path d="M-10 236H154M-10 330H154" stroke="#aaa5d6" stroke-width="3" />
              <rect x="14" y="214" width="34" height="14" rx="3" fill="#aaa5d6" />
              <rect x="96" y="352" width="34" height="22" rx="3" fill="#fff" stroke="#1d1b4b" stroke-width="2.5" />
              <circle cx="104" cy="363" r="5" fill="none" stroke="#1d1b4b" stroke-width="2" />
            </g>

            <!-- neighbour (right, red brick) -->
            <g id="lc-right">
              <rect x="362" y="186" width="300" height="46" fill="#d6d2ef" stroke="#1d1b4b" stroke-width="3" />
              <rect x="560" y="194" width="40" height="30" rx="3" fill="#fff" stroke="#1d1b4b" stroke-width="2.5" />
              <rect x="330" y="230" width="332" height="142" fill="url(#lcBrick)" stroke="#1d1b4b" stroke-width="3" />
              <g class="lc-dark">
                <rect x="356" y="246" width="44" height="36" rx="3" />
                <rect x="430" y="246" width="44" height="36" rx="3" />
                <rect x="504" y="246" width="44" height="36" rx="3" />
                <rect x="578" y="246" width="44" height="36" rx="3" />
              </g>
              <rect x="330" y="294" width="332" height="14" fill="#f2a184" stroke="#1d1b4b" stroke-width="3" />
              <g class="lc-dark">
                <rect x="356" y="320" width="44" height="34" rx="3" />
                <rect x="504" y="320" width="44" height="34" rx="3" />
              </g>
              <rect x="434" y="326" width="34" height="20" rx="3" fill="#fff" stroke="#1d1b4b" stroke-width="2.5" />
              <circle cx="442" cy="336" r="4.5" fill="none" stroke="#1d1b4b" stroke-width="2" />
              <rect x="578" y="326" width="34" height="20" rx="3" fill="#fff" stroke="#1d1b4b" stroke-width="2.5" />
              <circle cx="586" cy="336" r="4.5" fill="none" stroke="#1d1b4b" stroke-width="2" />
              <rect x="330" y="372" width="332" height="130" fill="#ece9fc" stroke="#1d1b4b" stroke-width="3" />
              <rect x="346" y="384" width="120" height="26" rx="3" fill="#ffb547" stroke="#1d1b4b" stroke-width="2.5" />
              <path class="lc-scrib" d="M360 397H420M428 397H450" />
              <rect x="486" y="384" width="160" height="26" rx="3" fill="#ff6b5b" stroke="#1d1b4b" stroke-width="2.5" />
              <path class="lc-scrib w" d="M502 397H590M598 397H628" />
              <path d="M342 414H470L478 434H334Z" fill="url(#lcStripe2)" stroke="#1d1b4b" stroke-width="2.5" />
              <rect x="350" y="438" width="112" height="64" fill="#3b3866" stroke="#1d1b4b" stroke-width="2.5" />
              <rect x="490" y="420" width="150" height="82" fill="#3b3866" stroke="#1d1b4b" stroke-width="2.5" />
              <g class="lc-goods">
                <rect x="358" y="478" width="22" height="24" rx="5" fill="#ffd166" />
                <rect x="384" y="470" width="18" height="32" rx="5" fill="#a79fff" />
                <rect x="430" y="482" width="24" height="20" rx="5" fill="#7bd389" />
                <rect x="500" y="474" width="30" height="28" rx="5" fill="#ff8fa3" />
                <rect x="560" y="480" width="26" height="22" rx="5" fill="#ffd166" />
                <rect x="604" y="470" width="26" height="32" rx="5" fill="#7bd389" />
              </g>
              <rect x="474" y="372" width="12" height="130" fill="#d6d2ef" stroke="#1d1b4b" stroke-width="2.5" />
            </g>

            <!-- OUR BUILDING — floor by floor -->
            <g id="lc-main">
              <!-- ground floor: shop + awning -->
              <g class="lc-fl" data-fl="0">
                <rect x="150" y="420" width="182" height="82" fill="#efedff" stroke="#1d1b4b" stroke-width="3" />
                <rect x="156" y="424" width="170" height="20" rx="3" fill="#ff6b5b" stroke="#1d1b4b"
                  stroke-width="2.5" />
                <path class="lc-scrib w" d="M170 434H250M258 434H310" />
                <rect x="160" y="462" width="162" height="40" fill="#3b3866" stroke="#1d1b4b" stroke-width="2.5" />
                <g class="lc-goods">
                  <rect x="168" y="480" width="22" height="22" rx="5" fill="#ffd166" />
                  <rect x="194" y="474" width="16" height="28" rx="5" fill="#ff8fa3" />
                  <rect x="246" y="484" width="26" height="18" rx="5" fill="#7bd389" />
                  <rect x="284" y="476" width="28" height="26" rx="5" fill="#a79fff" />
                </g>
                <path d="M152 446H330L340 468H142Z" fill="url(#lcStripe)" stroke="#1d1b4b" stroke-width="2.5" />
                <path
                  d="M142 468q8 8 16 0q8 8 16 0q8 8 16 0q8 8 16 0q8 8 16 0q8 8 16 0q8 8 16 0q8 8 16 0q8 8 16 0q8 8 16 0q8 8 16 0q8 8 16 0"
                  fill="#fff" stroke="#1d1b4b" stroke-width="2.5" />
              </g>
              <!-- 1st floor -->
              <g class="lc-fl" data-fl="1">
                <rect x="150" y="340" width="182" height="80" fill="#e6e3fb" stroke="#1d1b4b" stroke-width="3" />
                <rect x="156" y="345" width="170" height="20" rx="3" fill="#fff" stroke="#1d1b4b" stroke-width="2.5" />
                <path class="lc-scrib b" d="M168 355H236M244 355H312" />
                <g class="lc-glass1">
                  <rect x="162" y="372" width="46" height="32" rx="2" />
                  <rect x="218" y="372" width="46" height="32" rx="2" />
                  <rect x="274" y="372" width="46" height="32" rx="2" />
                </g>
                <path class="lc-grille"
                  d="M170 372V404M178 372V404M186 372V404M194 372V404M202 372V404M226 372V404M234 372V404M242 372V404M250 372V404M258 372V404M282 372V404M290 372V404M298 372V404M306 372V404M314 372V404" />
                <rect x="166" y="406" width="26" height="13" rx="2" fill="#fff" stroke="#1d1b4b" stroke-width="2.2" />
                <circle cx="174" cy="412.5" r="3.6" fill="none" stroke="#1d1b4b" stroke-width="1.8" />
                <rect x="290" y="406" width="26" height="13" rx="2" fill="#fff" stroke="#1d1b4b" stroke-width="2.2" />
                <circle cx="298" cy="412.5" r="3.6" fill="none" stroke="#1d1b4b" stroke-width="1.8" />
              </g>
              <!-- 2nd floor — that's us -->
              <g class="lc-fl" data-fl="2">
                <rect x="150" y="250" width="182" height="90" fill="#f5f4ff" stroke="#1d1b4b" stroke-width="3" />
                <rect x="154" y="252" width="174" height="34" fill="#fff" stroke="#1d1b4b" stroke-width="2.5" />
                <text x="241" y="271" text-anchor="middle" class="lc-band">360° MARKETING PARTNER</text>
                <rect x="154" y="278" width="174" height="8" fill="#3157e8" />
                <text x="241" y="284.6" text-anchor="middle" class="lc-strip">SCF 261 · SECTOR 16 · PANCHKULA</text>
                <g class="lc-win">
                  <rect x="162" y="292" width="46" height="40" rx="2" />
                  <rect x="218" y="292" width="46" height="40" rx="2" />
                  <rect x="274" y="292" width="46" height="40" rx="2" />
                </g>
                <g clip-path="url(#lcWin1)">
                  <g id="lc-person">
                    <path d="M171 334Q185 312 199 334Z" fill="#5951f6" stroke="#1d1b4b" stroke-width="2.2" />
                    <circle cx="185" cy="311" r="7" fill="#ffcf9f" stroke="#1d1b4b" stroke-width="2.2" />
                    <path d="M178 308Q185 299 192 308" fill="#1d1b4b" />
                    <g class="lc-wave">
                      <path d="M195 322L203 306" stroke="#1d1b4b" stroke-width="6" stroke-linecap="round" />
                      <path d="M195 322L203 306" stroke="#ffcf9f" stroke-width="3" stroke-linecap="round" />
                    </g>
                  </g>
                </g>
                <g class="lc-desk">
                  <rect x="232" y="312" width="20" height="13" rx="2" fill="#3b3866" stroke="#1d1b4b"
                    stroke-width="2" />
                  <rect x="235" y="315" width="14" height="7" fill="#8c84ff" class="lc-screen" />
                  <path d="M242 325V330M236 330H248" stroke="#1d1b4b" stroke-width="2" />
                </g>
                <g class="lc-desk">
                  <rect x="288" y="312" width="20" height="13" rx="2" fill="#3b3866" stroke="#1d1b4b"
                    stroke-width="2" />
                  <rect x="291" y="315" width="14" height="7" fill="#ff8fa3" class="lc-screen" />
                  <path d="M298 325V330M292 330H304" stroke="#1d1b4b" stroke-width="2" />
                </g>
                <path class="lc-sill" d="M160 334H210M216 334H266M272 334H322" />
              </g>
              <!-- roof: parapet, water tank, dish -->
              <g id="lc-roof">
                <rect x="146" y="160" width="190" height="12" fill="#dcd9f5" stroke="#1d1b4b" stroke-width="3" />
                <rect x="286" y="126" width="32" height="34" rx="5" fill="#2b2a40" stroke="#1d1b4b" stroke-width="3" />
                <path d="M286 138H318M286 149H318" stroke="#4a486a" stroke-width="2.5" />
                <ellipse cx="302" cy="126" rx="16" ry="4" fill="#4a486a" stroke="#1d1b4b" stroke-width="2.5" />
                <path d="M170 160V146" stroke="#1d1b4b" stroke-width="3" />
                <path d="M158 148A14 14 0 0 1 184 140Z" fill="#fff" stroke="#1d1b4b" stroke-width="2.5" />
              </g>
              <!-- the big blue HASHTAG board -->
              <g id="lc-board">
                <rect x="146" y="172" width="190" height="78" rx="4" fill="#3157e8" stroke="#1d1b4b" stroke-width="3" />
                <rect x="151" y="176" width="180" height="6" rx="3" fill="#5f7ff3" />
                <image href="<?= e(img('Hashtag-white-logo.png')) ?>" x="164" y="193" width="154" height="34" />
                <circle cx="153" cy="243" r="2.4" fill="#1d1b4b" />
                <circle cx="329" cy="243" r="2.4" fill="#1d1b4b" />
              </g>
              <g class="lc-spark" transform="translate(140 176)">
                <path d="M0 -10Q1 -1 10 0Q1 1 0 10Q-1 1 -10 0Q-1 -1 0 -10Z" />
              </g>
              <g class="lc-spark" transform="translate(342 236) scale(.7)">
                <path style="animation-delay:-.6s" d="M0 -10Q1 -1 10 0Q1 1 0 10Q-1 1 -10 0Q-1 -1 0 -10Z" />
              </g>
              <g class="lc-spark" transform="translate(330 166) scale(.55)">
                <path style="animation-delay:-1.2s" d="M0 -10Q1 -1 10 0Q1 1 0 10Q-1 1 -10 0Q-1 -1 0 -10Z" />
              </g>
            </g>

            <!-- pavement + road -->
            <g id="lc-ground">
              <rect x="-10" y="500" width="660" height="24" fill="#d9d5f1" stroke="#1d1b4b" stroke-width="3" />
              <path
                d="M30 500V524M90 500V524M150 500V524M210 500V524M270 500V524M330 500V524M390 500V524M450 500V524M510 500V524M570 500V524M630 500V524"
                stroke="#b9b4e0" stroke-width="2" />
              <rect x="-10" y="524" width="660" height="7" fill="#a49ecb" stroke="#1d1b4b" stroke-width="2.5" />
              <rect x="-10" y="531" width="660" height="80" fill="#48466f" />
              <path d="M-10 568H650" stroke="#fff" stroke-width="4" stroke-dasharray="26 20" opacity=".85" />
              <g transform="translate(0 562)">
                <g class="lc-car" data-car="sedan">
                  <g transform="scale(-.82 .82)"><?= $sedan ?></g>
                </g>
              </g>
              <g transform="translate(0 597)">
                <g class="lc-car" data-car="suv"><?= $suv ?></g>
              </g>
            </g>

              <!-- trees -->
            <g class="lc-tree" transform="translate(52 500)">
              <path d="M-4 0V-44H4V0Z" fill="#8a5a44" stroke="#1d1b4b" stroke-width="2.5" />
              <path d="M-34 -46A22 22 0 0 1 -14 -82A26 26 0 0 1 26 -80A20 20 0 0 1 34 -46Z" fill="#5fcf8f"
                stroke="#1d1b4b" stroke-width="3" />
              <path d="M-16 -66A14 14 0 0 1 0 -76" fill="none" stroke="#9ff0c2" stroke-width="4"
                stroke-linecap="round" />
            </g>
            <g class="lc-tree" transform="translate(612 500) scale(.75)">
              <path d="M-4 0V-40H4V0Z" fill="#8a5a44" stroke="#1d1b4b" stroke-width="3" />
              <circle cy="-62" r="30" fill="#5fcf8f" stroke="#1d1b4b" stroke-width="3.5" />
            </g>

            <!-- "that's us" callout -->
            <g id="lc-callout">
              <g transform="rotate(-5 76 262)">
                <rect x="14" y="232" width="128" height="62" rx="14" fill="#fff" stroke="#1d1b4b" stroke-width="3" />
                <text x="78" y="258" text-anchor="middle" class="lc-hand">That’s us —</text>
                <text x="78" y="284" text-anchor="middle" class="lc-hand b">2nd floor!</text>
              </g>
              <g id="lc-arrow">
                <path pathLength="1" d="M118 300C126 326 142 330 158 318" />
                <path pathLength="1" d="M146 314L159 317L154 329" />
              </g>
            </g>

            <!-- the pin -->
            <ellipse class="lc-pulse" cx="240" cy="161" rx="22" ry="7" />
            <ellipse id="lc-pin-shadow" cx="240" cy="161" rx="15" ry="4.5" fill="#1d1b4b" opacity=".35" />
            <g id="lc-pin" transform="translate(240 160)">
              <g class="lc-pin-bob">
                <path d="M0 0C-6 -14 -24 -28 -24 -46A24 24 0 1 1 24 -46C24 -28 6 -14 0 0Z" fill="#5951f6"
                  stroke="#1d1b4b" stroke-width="3" />
                <circle cy="-46" r="12" fill="#fff" stroke="#1d1b4b" stroke-width="2.5" />
                <text y="-40" text-anchor="middle" class="lc-hash">#</text>
              </g>
            </g>
          </svg>
        </div>
        <p class="loc-doodle" aria-hidden="true"><svg viewBox="0 0 60 40">
            <path d="M4 34C14 30 30 22 44 8M44 8L32 10M44 8L42 20" />
          </svg>yes — this is our actual building</p>
      </div>

    </div>
  </div>
</section>

<div class="fl-end" data-tone="paper">
  <?= faq_block($data['home_faqs']) ?>
</div>



<?php require __DIR__ . '/includes/footer.php'; ?>