<?php
/* =====================================================================
   SERVICES — every service, grouped by team, with search + filters.
   The list comes from includes/services-data.php (add a service there
   and it shows up here, in the menu and in the footer).
   Styles: assets/css/pages.css · Animation + filter: assets/js/pages.js
   ===================================================================== */
require __DIR__ . '/includes/bootstrap.php';
$data = site_data();
$all = $data['services'];
$crumbs = [['Home', page_url()], ['Services', page_url('services')]];
$page = [
    'title' => 'Our Services — Digital Marketing & Event Management | Hashtag Media',
    'description' => 'Browse all ' . count($all) . ' Hashtag Media services: social media, performance marketing, SEO, AEO, GEO, websites, video, UGC, design, product launches, weddings, activations, OOH, vehicle branding, stalls and merchandise.',
    'active' => 'services',
    'body_class' => 'ipg ip-services',
    'styles' => ['css/pages.css'],
    'scripts' => ['js/pages.js'],
    'schema' => [
        breadcrumb_schema($crumbs),
        ['@context' => 'https://schema.org', '@type' => 'ItemList', 'itemListElement' => array_values(array_map(
            fn($slug, $i) => ['@type' => 'ListItem', 'position' => $i + 1, 'url' => abs_url(service_url($slug)), 'name' => $all[$slug]['name']],
            array_keys($all), array_keys(array_keys($all))
        ))],
    ],
];
require __DIR__ . '/includes/header.php';
$digital = services('digital');
$events = services('events');
$num = 0;
$svCard = function (string $slug, array $s) use (&$num): string {
    $num++;
    $search = strtolower($s['name'] . ' ' . $s['short'] . ' ' . implode(' ', $s['points'] ?? []) . ' ' . ($s['tag'] ?? ''));
    ob_start(); ?>
    <a class="sv-card" href="<?= e(service_url($slug)) ?>" data-filter="<?= e($s['filter'] ?? '') ?>" data-team="<?= e($s['team']) ?>" data-search="<?= e($search) ?>">
      <div class="sv-card-top">
        <span class="sv-ico"><?= icon($s['icon'] ?? 'sparkles') ?></span>
        <?php if (!empty($s['tag'])): ?><span class="sv-tag"><?= e($s['tag']) ?></span><?php endif; ?>
      </div>
      <h3><?= e($s['name']) ?></h3>
      <p><?= e($s['short']) ?></p>
      <?php if (!empty($s['points'])): ?>
      <ul class="sv-pts"><?php foreach (array_slice($s['points'], 0, 3) as $pt): ?><li><?= icon('check', 'ic') ?><?= e($pt) ?></li><?php endforeach; ?></ul>
      <?php endif; ?>
      <span class="sv-go">Process &amp; custom quote <span><?= icon('arrow-right', 'ic ic-sm') ?></span></span>
    </a>
    <?php return ob_get_clean();
};
?>

<!-- ============ 1 · HERO ============ -->
<section class="ip-hero" data-ip-hero>
  <div class="ip-hero-bg" aria-hidden="true"><i class="b1"></i><i class="b2"></i></div>
  <div class="container ip-c">
    <?= breadcrumbs($crumbs) ?>
    <div class="ip-hero-grid wide sv-hero-grid">
      <div>
        <p class="ip-pill" data-ip-in><b>#</b><?= count($all) ?> services · 2 teams</p>
        <h1 class="ip-h1">
          <span class="ln"><span>Every service your</span></span>
          <span class="ln"><span>brand needs,</span></span>
          <span class="ln"><span><em>online &amp; on-ground.</em></span></span>
        </h1>
        <p class="ip-lead" data-ip-in>Search or filter to find the right service. Every service has its own process, FAQs and a custom quote — no fixed packages.</p>
        <div class="ip-ctas" data-ip-in>
          <a class="ip-btn lime magnetic" href="#all-services">Browse services <?= icon('arrow-right', 'ic ic-sm') ?></a>
          <a class="ip-btn line" href="<?= e(page_url('contact')) ?>#proposal">Get a free proposal</a>
        </div>
      </div>
      <!-- the two teams as a fan of cards, tied by a "#" sticker; each card opens its team page -->
      <div class="sv-deck" data-ip-in>
        <?php foreach ([
          ['dg', '01', 'Online team', 'digital', $digital, ['share', 'trending-up', 'search', 'code']],
          ['ev', '02', 'On-ground team', 'events', $events, ['megaphone', 'tent', 'billboard', 'gift']],
        ] as [$cls, $no, $tag, $key, $list, $ics]):
          $t = $data['teams'][$key];
          $nm = explode(' ', $t['name'], 2); ?>
          <a class="sv-tcard <?= $cls ?>" href="<?= e(page_url($t['page'])) ?>">
            <span class="sv-tc-row"><span class="sv-tc-tag"><b><?= $no ?></b><?= e($tag) ?></span><i class="sv-tc-go"><?= icon('arrow-up-right', 'ic ic-sm') ?></i></span>
            <span class="sv-tc-name"><?= e($nm[0]) ?> <em><?= e($nm[1] ?? '') ?></em></span>
            <span class="sv-tc-row"><span class="sv-tc-ics" aria-hidden="true"><?php foreach ($ics as $ic): ?><i><?= icon($ic, 'ic') ?></i><?php endforeach; ?></span><span class="sv-tc-n"><b><?= count($list) ?></b> services</span></span>
          </a>
        <?php endforeach; ?>
        <span class="sv-knot" aria-hidden="true">
          <svg viewBox="0 0 120 120"><defs><path id="svRing" d="M60 60m-45 0a45 45 0 1 1 90 0a45 45 0 1 1-90 0" /></defs>
            <text textLength="280" lengthAdjust="spacing"><textPath href="#svRing">TWO TEAMS · ONE AGENCY · TWO TEAMS · ONE AGENCY ·</textPath></text></svg>
          <b>#</b>
        </span>
      </div>
    </div>
  </div>
</section>

<!-- ============ 2 · ALL SERVICES ============ -->
<section class="ip-sec ip-paper sv-list" id="all-services">
  <div class="container ip-c" data-sv-list>
    <div class="sv-bar">
      <label class="sv-search">
        <?= icon('search') ?>
        <span class="hp">Search services</span>
        <input id="sv-q" type="search" placeholder="Search services…" autocomplete="off" aria-label="Search services">
      </label>
      <div class="sv-filters" role="toolbar" aria-label="Filter services">
        <?php foreach ($data['filters'] as $key => $label): ?>
        <button class="sv-f<?= $key === 'all' ? ' on' : '' ?>" type="button" data-f="<?= e($key) ?>" aria-pressed="<?= $key === 'all' ? 'true' : 'false' ?>"><?= e($label) ?></button>
        <?php endforeach; ?>
      </div>
    </div>
    <div class="sv-meta">
      <span>Showing <b id="sv-n"><?= count($all) ?></b> services</span>
      <a href="<?= e(page_url('contact')) ?>#proposal">Not sure which fits? Ask us →</a>
    </div>

    <?php foreach ([
      ['dg', '01', 'digital', $digital],
      ['ev', '02', 'events', $events],
    ] as [$cls, $no, $team, $list]): $t = $data['teams'][$team]; ?>
    <div class="sv-group <?= $cls ?>">
      <div class="sv-ghead">
        <h2><b><?= $no ?></b> <?= e($t['name']) ?></h2>
        <small><?= count($list) ?> services</small>
        <a href="<?= e(page_url($t['page'])) ?>">About the <?= e(strtolower($t['name'])) ?> team <?= icon('arrow-right', 'ic ic-sm') ?></a>
      </div>
      <div class="sv-grid">
        <?php foreach ($list as $slug => $s) echo $svCard($slug, $s); ?>
      </div>
    </div>
    <?php endforeach; ?>

    <div class="sv-empty" id="sv-empty">
      <p>No services match your search.</p>
      <button class="ip-btn dark" id="sv-reset" type="button">Show all services</button>
    </div>
  </div>
</section>


<?php require __DIR__ . '/includes/footer.php'; ?>
