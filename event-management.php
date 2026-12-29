<?php
require __DIR__ . '/includes/bootstrap.php';
$data = site_data();
$crumbs = [['Home', page_url()], ['Event Management', page_url('event-management')]];
$groups = [
    'events'      => ['Events & Launches', 'calendar'],
    'activations' => ['Activations & Outdoor', 'megaphone'],
    'retail'      => ['Retail, Stalls & Décor', 'store'],
];
$page = [
    'title' => 'Event Management Company in Panchkula | Launches, Activations & Weddings | Hashtag Media',
    'description' => 'Event management company in Panchkula for product launches, store launches, weddings, BTL and campus activations, OOH, vehicle branding, exhibition stalls, thermocol décor and brand merchandise — pan India.',
    'active' => 'events',
    'body_class' => 'hub',
    'styles' => ['css/hub.css'],
    'schema' => [breadcrumb_schema($crumbs), faq_schema($data['events_faqs'])],
];
require __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
  <span class="bg-word" aria-hidden="true">EVENTS</span>
  <div class="container">
    <?= breadcrumbs($crumbs) ?>
    <div class="page-hero-grid">
      <div>
        <div class="hero-pills"><span class="pill"><?= icon('sparkles', 'ic ic-xs') ?> Team 02</span><span class="pill pill-tag">#OnGroundOnline</span></div>
        <h1>Event Management Company in Panchkula for <span class="grad-text">Brands Across India</span></h1>
        <p class="lead">Hashtag Media runs a dedicated event management team alongside its digital marketing team — covering corporate events, brand activations, product launches, store launches, weddings and video/brand shoots, with promotion and content built in.</p>
        <div class="btn-row" style="margin-top:28px">
          <a class="btn btn-primary" href="#enquire">Get a Free Event Proposal <?= icon('arrow-right', 'ic ic-sm') ?></a>
          <a class="btn btn-ghost" href="#services">See all event services</a>
        </div>
      </div>
      <div class="hero-img"><img class="floaty" src="<?= e(img3d('stage')) ?>" alt="3D event stage with spotlights, LED wall and balloons" width="800" height="640" fetchpriority="high"></div>
    </div>
  </div>
</section>

<section class="section tight">
  <div class="container narrow">
    <div class="card intro-card reveal">
      <span class="ico"><?= icon('sparkles') ?></span>
      <p class="lead" style="margin:0;color:#e5e1ff">An event happens once. Guests, media and your team all arrive at the same time, and there is no second chance to get the first impression right. Our event team plans every event around what you want people to see, remember and share — and our digital team makes sure it reaches people beyond the venue.</p>
    </div>
  </div>
</section>

<?php foreach ($groups as $fk => [$label, $ic]): $list = array_filter(services('events'), fn($s) => $s['filter'] === $fk); ?>
<section class="section" <?= $fk === 'events' ? 'id="services"' : '' ?> style="padding-top:<?= $fk === 'events' ? '40px' : '10px' ?>">
  <div class="container">
    <div class="section-head reveal" style="margin-bottom:28px">
      <span class="eyebrow"><i></i><?= e($label) ?></span>
    </div>
    <div class="tiles"><?php foreach ($list as $slug => $s) echo svc_tile($slug, $s); echo tile_cta(count($list), $fk === 'retail' ? 'Need a stall, décor or merchandise?' : 'Planning an on-ground campaign?', 'Share your brief, city and dates — we’ll come back with a plan and a detailed quote.', 'Get a Free Quote'); ?></div>
  </div>
</section>
<?php endforeach; ?>

<section class="section">
  <div class="container">
    <div class="why-box">
      <div class="why-side reveal">
        <div>
          <span class="eyebrow light"><i></i>Why Hashtag Media</span>
          <div class="big">1 team</div>
          <p style="margin:6px 0 0;color:#e8e4ff">for planning, production and content</p>
        </div>
        <img src="<?= e(img3d('launch')) ?>" alt="" loading="lazy" width="800" height="640">
      </div>
      <div>
        <h2 class="reveal" style="font-size:clamp(1.6rem,2.6vw,2.2rem)">Why Businesses in Panchkula &amp; the Tricity Choose Hashtag Media for Events</h2>
        <ul class="why-list">
          <li class="reveal"><?= icon('check-circle', 'ic ic-sm') ?><span><strong>End-to-end planning</strong> — venue, vendors, logistics, and run-of-show managed by one team</span></li>
          <li class="reveal"><?= icon('check-circle', 'ic ic-sm') ?><span><strong>Built-in content</strong> — professional video and photo coverage</span></li>
          <li class="reveal"><?= icon('check-circle', 'ic ic-sm') ?><span><strong>Local vendor network</strong> — relationships built across Panchkula, Chandigarh, and pan India from years of on-ground work</span></li>
          <li class="reveal"><?= icon('check-circle', 'ic ic-sm') ?><span><strong>One dedicated event team</strong> — no juggling separate vendors for planning, production, and content</span></li>
        </ul>
      </div>
    </div>
  </div>
</section>

<?= faq_block($data['events_faqs']) ?>

<section class="section" id="enquire">
  <div class="container enquiry-wrap">
    <div class="enquiry-copy reveal">
      <span class="eyebrow"><i></i>Free event proposal</span>
      <h2>Planning an event?</h2>
      <p class="lead">Share your city, date, guest count and idea. We’ll come back with a concept and a detailed quote after reviewing your brief.</p>
      <ul>
        <li><?= icon('check-circle', 'ic ic-sm') ?> Pan India execution</li>
        <li><?= icon('check-circle', 'ic ic-sm') ?> Event + digital promotion together</li>
        <li><?= icon('check-circle', 'ic ic-sm') ?> Photo &amp; video coverage built in</li>
      </ul>
    </div>
    <?= enquiry_form(['id' => 'ev-form', 'page' => 'Event Management', 'button' => 'Get a Free Event Proposal']) ?>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
