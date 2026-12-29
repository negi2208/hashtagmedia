<?php
/* =====================================================================
   ABOUT — Hashtag Media and Entertainment India  (redesign)
   1 Hero        — the # builds itself; scrolling zooms into its centre,
                   which opens onto the cream page
   2 Who we are  — the statement lights up word by word + 4 facts
   3 Two teams   — each team panel opens out of one bar of the #
   4 How we work — three cards that stack up as you scroll
   5 Brands we've worked with
   Text comes from the content sheet (Homepage tab). Numbers come from
   config.php and the services list, so they stay correct.
   Styles: assets/css/pages.css + assets/css/about.css
   Animation: assets/js/pages.js + assets/js/about.js
   ===================================================================== */
require __DIR__ . '/includes/bootstrap.php';
$crumbs = [['Home', page_url()], ['About', page_url('about')]];
$digital = services('digital');
$events = services('events');
$total = count($digital) + count($events);
$since = (int) config('since');
$page = [
  'title' => 'About Hashtag Media | Digital Marketing & Event Management Company in Panchkula',
  'description' => 'Hashtag Media and Entertainment India is a digital marketing and event management company in Sector 16, Panchkula, serving Chandigarh, Mohali and the Tricity since ' . $since . '. Two dedicated teams, rated ' . config('rating') . '★ on Google.',
  'active' => 'about',
  'body_class' => 'ipg ip-about',
  'styles' => ['css/pages.css', 'css/about.css'],
  'scripts' => ['js/pages.js', 'js/about.js'],
  'schema' => [
    breadcrumb_schema($crumbs),
    [
      '@context' => 'https://schema.org',
      '@type' => 'AboutPage',
      'name' => 'About Hashtag Media',
      'url' => abs_url(page_url('about')),
      'about' => ['@id' => rtrim(site_origin(), '/') . '/#organization']
    ],
  ],
];
require __DIR__ . '/includes/header.php';

/* brands from the Hashtag Media deck (logos in assets/img/influencer/logos) — [file, name, width, height, fill] */
$abBrands = [
  ['kfc', 'KFC', 157, 148, false],
  ['titan', 'Titan', 94, 86, false],
  ['oppo', 'Oppo', 150, 34, false],
  ['makemytrip', 'MakeMyTrip', 112, 44, false],
  ['van-heusen', 'Van Heusen', 299, 266, true],
  ['croma', 'Croma', 196, 54, false],
  ['havells', 'Havells', 197, 135, false],
  ['california-almonds', 'California Almonds', 128, 67, false],
  ['five-rivers', 'Punjab Kinnows', 143, 96, false],
  ['ashok-jewels', 'Ashok Jewels', 171, 148, true],
  ['play-salon', 'Play Salon', 158, 113, false],
  ['scoop-wonder', 'Scoop Wonder', 300, 128, false],
  ['kiev', 'Kiev', 270, 270, true],
];
$abBrands = array_values(array_filter($abBrands, fn($b) => is_file(APP_ROOT . '/assets/img/influencer/logos/' . $b[0] . '.webp')));
$half = (int) ceil(count($abBrands) / 2);
$abRows = [array_slice($abBrands, 0, $half), array_slice($abBrands, $half)];
$abLogo = function (array $b, bool $hidden = false): string {
  [$f, $n, $w, $h, $fill] = $b;
  return '<div class="ab-logo' . ($fill ? ' fill' : '') . '"' . ($hidden ? ' aria-hidden="true"' : '') . '><img src="' . e(asset('img/influencer/logos/' . $f . '.webp')) . '" alt="' . ($hidden ? '' : e($n) . ' logo') . '" width="' . $w . '" height="' . $h . '" loading="lazy" decoding="async"></div>';
};

/* small drawings for the three "how we work" cards */
$auHead = '<svg viewBox="0 0 100 90"><circle cx="50" cy="34" r="20" fill="#17122b"/><path d="M12 90c2-22 18-34 38-34s36 12 38 34z" fill="#17122b"/></svg>';
$auTicks = '';
for ($t = 0; $t < 12; $t++)
  $auTicks .= '<line class="tk" x1="60" y1="27" x2="60" y2="' . ($t % 3 ? 32 : 36) . '" transform="rotate(' . ($t * 30) . ' 60 66)"/>';
$auArt = [
  '<svg class="au-watch" viewBox="0 0 120 120"><rect class="knob" x="51" y="4" width="18" height="11" rx="3"/><rect class="knob" x="88" y="20" width="12" height="9" rx="3" transform="rotate(45 94 24)"/><circle class="face" cx="60" cy="66" r="44"/>' . $auTicks . '<line class="hand" x1="60" y1="66" x2="60" y2="34"/><circle class="pin" cx="60" cy="66" r="5"/></svg>',
  '<div class="au-people"><i class="p1">' . $auHead . '</i><i class="p3">' . $auHead . '</i><i class="p2">' . $auHead . '</i></div>',
  '<div class="au-chat"><span class="b b1"><i></i><i></i><i></i></span><span class="b b2">On it ' . icon('check', 'ic') . '</span></div>',
];
?>

<!-- ============ 1 · HERO — the # builds itself, then you zoom into it ============ -->
<section class="ip-hero au-hero" data-ip-hero data-au-hero>
  <div class="ip-hero-bg" aria-hidden="true"><i class="b1"></i><i class="b2"></i></div>
  <div class="container ip-c">
    <div class="au-hero-grid">
      <div class="au-copy" data-au-copy>
        <?= breadcrumbs($crumbs) ?>
        <p class="ip-pill" data-ip-in><b>#</b>About Hashtag Media · Est. <?= $since ?></p>
        <h1 class="ip-h1">
          <span class="ln"><span>Digital + Events,</span></span>
          <span class="ln"><span><em>under one roof.</em></span></span>
        </h1>
        <p class="ip-lead" data-ip-in>Hashtag Media and Entertainment India is a digital marketing and event management
          company based in Sector 16, Panchkula, serving businesses across Chandigarh, Mohali and the wider Tricity
          since <?= $since ?>.</p>
        <div class="ip-ctas" data-ip-in>
          <a class="ip-btn lime magnetic" href="<?= e(page_url('contact')) ?>#proposal">Get a free proposal
            <?= icon('arrow-up-right', 'ic ic-sm') ?></a>
          <a class="ip-btn line" href="<?= e(page_url('services')) ?>">See all <?= $total ?> services</a>
        </div>
        <?php if (config('rating')): ?>
          <a class="ip-rate" href="<?= e(config('google_reviews_url')) ?>" target="_blank" rel="noopener" data-ip-in>
            <span class="ip-stars"><?= str_repeat(icon('star', 'ic ic-xs'), 5) ?></span><b><?= e(config('rating')) ?></b>
            from <?= (int) config('reviews_count') ?> Google reviews
          </a>
        <?php endif; ?>
      </div>
      <div class="au-tag-wrap" aria-hidden="true">
        <div class="au-tag" data-au-tag>
          <div class="au-float">
            <div class="au-tag-in">
              <div class="au-bar v v1" data-from="top"><span>Digital</span></div>
              <div class="au-bar v v2" data-from="bottom"><span>Events</span></div>
              <div class="au-bar h h1" data-from="left"><span>Online</span></div>
              <div class="au-bar h h2" data-from="right"><span>On-ground</span></div>
            </div>
            <div class="au-core">
              <div class="au-core-txt"><b><?= $since ?></b><small>Panchkula</small></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <p class="au-hint" aria-hidden="true"><span></span>Scroll to step inside</p>

</section>

<!-- ============ 2 · WHO WE ARE — seen through the centre of the # as it opens ============ -->
<section class="ip-sec ip-paper au-who" data-au-who>
  <div class="container ip-c">
    <p class="ip-kick" data-ip-up><b>01</b>Who we are</p>
    <p class="ab-say au-say" data-au-say>The agency runs two dedicated teams: one handling <em class="dg">digital marketing</em> — social
      media, performance marketing, website development, influencer marketing and Search Engine Optimization — and one
      handling <em class="ev">event management</em> — corporate events, brand activations, product launches and video production.
    </p>
    <ul class="au-facts">
      <li class="au-fact c1" data-au-fact>
        <span class="au-fact-ic" aria-hidden="true"><?= icon('pin', 'ic') ?></span>
        <b><?= $since ?></b>
        <span class="au-fact-t">Operating in Panchkula since <?= $since ?></span>
      </li>
      <?php if (config('rating')): ?>
        <li class="au-fact c2" data-au-fact>
          <span class="au-fact-ic" aria-hidden="true"><?= icon('star', 'ic') ?></span>
          <b><span data-ip-num="<?= e(config('rating')) ?>" data-dec="1"><?= e(config('rating')) ?></span><sup>★</sup></b>
          <span class="au-fact-t">Rating from <?= (int) config('reviews_count') ?>+ clients on Google</span>
        </li>
      <?php endif; ?>
      <li class="au-fact c3" data-au-fact>
        <span class="au-fact-ic" aria-hidden="true"><?= icon('layers', 'ic') ?></span>
        <b><span data-ip-num="<?= $total ?>"><?= $total ?></span></b>
        <span class="au-fact-t">Services under one roof — <?= count($digital) ?> digital, <?= count($events) ?> events</span>
      </li>
      <li class="au-fact c4" data-au-fact>
        <span class="au-fact-ic" aria-hidden="true"><?= icon('globe', 'ic') ?></span>
        <b class="sm">Pan India</b>
        <span class="au-fact-t">Clients across Panchkula, Chandigarh, Mohali and internationally</span>
      </li>
    </ul>
  </div>
</section>

<!-- ============ 3 · TWO TEAMS — each panel opens out of a bar of the # ============ -->
<section class="ip-sec ip-night">
  <div class="container ip-c">
    <div class="ip-head">
      <div>
        <p class="ip-kick" data-ip-up><b>02</b>Our teams</p>
        <h2 class="ip-h2" data-ip-up>Two teams, <em>one agency.</em></h2>
      </div>
      <p class="ip-lede" data-ip-up>Your enquiry goes straight to the right team — and if you need both, they plan it
        together.</p>
    </div>
    <div class="au-teams">
      <?php foreach ([
        ['dg', 'Team 01', 'Digital Marketing', 'Social media marketing, performance marketing, website development, influencer marketing, and email marketing.', $digital, 'digital-marketing', 'Explore Digital Marketing Services'],
        ['ev', 'Team 02', 'Event Management', 'Corporate events, brand activations, product launches, and video/brand shoots.', $events, 'event-management', 'Explore Event Management Services'],
      ] as [$cls, $no, $name, $txt, $list, $hub, $link]):
        $k = 0; ?>
        <article class="au-team <?= $cls ?>" data-au-team>
          <div class="au-team-in">
            <span class="au-team-no"><?= e($no) ?> · <?= count($list) ?> services</span>
            <h3><?= implode(' ', array_map(fn($w) => '<span>' . e($w) . '</span>', explode(' ', $name))) ?></h3>
            <p><?= e($txt) ?></p>
            <ol class="au-list">
              <?php foreach ($list as $slug => $s):
                $k++; ?>
                <li><a
                    href="<?= e(service_url($slug)) ?>"><span><?= sprintf('%02d', $k) ?></span><?= e($s['name']) ?><?= icon('arrow-up-right', 'ic') ?></a>
                </li>
              <?php endforeach; ?>
            </ol>
            <a class="au-team-link" href="<?= e(page_url($hub)) ?>"><?= e($link) ?>
              <span><?= icon('arrow-right', 'ic ic-sm') ?></span></a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============ 4 · HOW WE WORK — cards that stack ============ -->
<section class="ip-sec ip-paper au-how">
  <div class="container ip-c">
    <div class="ip-head">
      <div>
        <p class="ip-kick" data-ip-up><b>03</b>How we work</p>
        <h2 class="ip-h2" data-ip-up>How we <em>work.</em></h2>
      </div>
    </div>
    <div class="au-stack">
      <?php foreach ([
        ['Fast Turnaround', 'Clear timelines from first brief to final delivery.'],
        ['A Dedicated Team', 'The same people manage your account from strategy through execution.'],
        ['Ongoing Support', 'Direct access to your team throughout the engagement.'],
      ] as $i => [$t, $d]): ?>
        <i class="au-mark" aria-hidden="true"></i>
        <article class="au-card c<?= $i + 1 ?>" style="--i:<?= $i ?>" data-au-card>
          <span class="au-card-no" aria-hidden="true"><?= sprintf('%02d', $i + 1) ?></span>
          <div class="au-card-txt">
            <h3><?= e($t) ?></h3>
            <p><?= e($d) ?></p>
          </div>
          <div class="au-card-art" aria-hidden="true"><?= $auArt[$i] ?></div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============ 5 · BRANDS ============ -->
<?php if ($abBrands): ?>
  <section class="ip-sec ip-paper ip-last" style="padding-top:0">
    <div class="container ip-c">
      <div class="ip-head">
        <div>
          <p class="ip-kick" data-ip-up><b>04</b>Brands</p>
          <h2 class="ip-h2" data-ip-up>Brands we’ve <em>worked with.</em></h2>
        </div>
        <p class="ip-lede" data-ip-up>From store launches to creator campaigns across North India.</p>
      </div>
    </div>
    <div class="ab-brands" data-ip-up>
      <?php foreach ($abRows as $r => $row):
        if (!$row)
          continue; ?>
        <div class="ab-row<?= $r ? ' rev' : '' ?>">
          <?php foreach ($row as $b)
            echo $abLogo($b); ?>
          <?php foreach ($row as $b)
            echo $abLogo($b, true); ?>
        </div>
      <?php endforeach; ?>
    </div>
    <div class="container ip-c">
      <p class="ab-brand-note" data-ip-up>See the campaigns on our <a
          href="<?= e(service_url('influencer-marketing')) ?>">influencer marketing</a> page.</p>
    </div>
  </section>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>