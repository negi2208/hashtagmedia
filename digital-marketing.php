<?php
require __DIR__ . '/includes/bootstrap.php';
$data = site_data();
$crumbs = [['Home', page_url()], ['Digital Marketing', page_url('digital-marketing')]];
$included = ['social-media-marketing', 'performance-marketing', 'influencer-marketing', 'seo-services', 'website-development'];
$page = [
    'title' => 'Digital Marketing Services in Panchkula | Social, Ads, SEO & Web | Hashtag Media',
    'description' => 'Digital marketing agency in Panchkula offering social media marketing, performance marketing, SEO, website development, influencer and email marketing. One dedicated team, rated 4.8★ by 123+ clients since 2018.',
    'active' => 'digital',
    'body_class' => 'hub',
    'styles' => ['css/hub.css'],
    'schema' => [breadcrumb_schema($crumbs), faq_schema($data['digital_faqs'])],
];
require __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
  <span class="bg-word" aria-hidden="true">DIGITAL</span>
  <div class="container">
    <?= breadcrumbs($crumbs) ?>
    <div class="page-hero-grid">
      <div>
        <div class="hero-pills"><span class="pill"><?= icon('trending-up', 'ic ic-xs') ?> Team 01</span><span class="pill pill-tag">#FoundFollowedChosen</span></div>
        <h1>Digital Marketing Services in Panchkula That Get You <span class="grad-text">Found, Followed and Chosen</span></h1>
        <p class="hook">Stop losing customers to competitors who simply show up first online and in person.</p>
        <p class="lead">One dedicated team running your social media, ads, SEO, and website, so you’re not juggling five different vendors who don’t talk to each other.</p>
        <div class="btn-row" style="margin-top:28px">
          <a class="btn btn-primary" href="#enquire">Get a Free Proposal <?= icon('arrow-right', 'ic ic-sm') ?></a>
          <a class="btn btn-ghost" href="#services">See all digital services</a>
        </div>
      </div>
      <div class="hero-img"><img class="floaty" src="<?= e(img3d('digital')) ?>" alt="3D monitor and phone with social media and analytics" width="800" height="640" fetchpriority="high"></div>
    </div>
  </div>
</section>

<section class="section tight">
  <div class="container narrow">
    <div class="card intro-card reveal">
      <span class="ico"><?= icon('hash') ?></span>
      <p class="lead" style="margin:0;color:#e5e1ff">Hashtag Media is a digital marketing agency in Panchkula offering social media marketing, performance marketing, SEO, website development, and email marketing for businesses across Chandigarh, Mohali, and the wider Tricity. One dedicated team manages your entire online presence, rated 4.8 stars by 123+ clients since 2018.</p>
    </div>
  </div>
</section>

<section class="section">
  <div class="container split">
    <div class="reveal">
      <span class="eyebrow"><i></i>The problem</span>
      <h2>Why Most Small Businesses in Panchkula Struggle to Grow Online</h2>
      <p class="lead">You post on Instagram when you remember to. Your website hasn’t been updated in over a year. You tried running ads once, spent money, and couldn’t tell if it actually worked. Meanwhile, a competitor with half your experience is showing up first on Google and getting the calls that should be yours.</p>
    </div>
    <div class="card reveal hub-violet" style="padding:34px">
      <span class="eyebrow"><i></i>The fix</span>
      <h3 style="font-size:1.6rem">One Team, Every Channel, Working Together</h3>
      <p class="muted" style="margin:0">Hashtag Media runs your social media, performance marketing (Google &amp; Meta Ads), SEO, website, influencer marketing and email marketing as one coordinated strategy — not six separate services that happen to share a client. That means your ad campaigns point to a website built to convert, your SEO work feeds your content calendar, and your reporting shows you exactly what’s working, in plain language, on a schedule you can rely on.</p>
    </div>
  </div>
</section>

<section class="section" style="padding-top:20px">
  <div class="container">
    <?= section_head('What’s included', 'Core digital marketing <span class="grad-text">services</span>') ?>
    <div class="offer-grid">
      <?php foreach ($included as $i => $k): $sv = service($k); ?>
      <a class="offer tilt reveal" href="<?= e(service_url($k)) ?>">
        <span class="n"><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
        <h3><?= e($sv['name']) ?></h3>
        <p><?= e($sv['short']) ?></p>
        <span class="svc-more" style="border:0;padding-top:14px">Learn more <?= icon('arrow-right', 'ic ic-sm') ?></span>
      </a>
      <?php endforeach; ?>
      <div class="offer reveal hub-pink">
        <span class="n">+</span>
        <h3>Email Marketing</h3>
        <p>Newsletters and campaigns planned alongside your social and ads, so every channel tells the same story.</p>
        <a class="svc-more" style="border:0;padding-top:14px" href="#enquire">Ask about it <?= icon('arrow-right', 'ic ic-sm') ?></a>
      </div>
    </div>
  </div>
</section>

<section class="section" id="services" style="padding-top:20px">
  <div class="container">
    <?= section_head('All digital services', 'Explore every service from our <span class="grad-text">digital team</span>') ?>
    <div class="tiles"><?php foreach (services('digital') as $slug => $s) echo svc_tile($slug, $s); echo tile_cta(count(services('digital')), 'Want one plan for every channel?', 'We’ll map out social, ads, SEO and your website as one strategy — free proposal, no fixed packages.'); ?></div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="why-box">
      <div class="why-side reveal">
        <div>
          <span class="eyebrow light"><i></i>Why Hashtag Media</span>
          <div class="big"><?= e(config('rating')) ?>★</div>
          <p style="margin:6px 0 0;color:#e8e4ff">from <?= (int) config('reviews_count') ?>+ clients on Google</p>
        </div>
        <img src="<?= e(img3d('ads')) ?>" alt="" loading="lazy" width="800" height="640">
      </div>
      <div>
        <h2 class="reveal" style="font-size:clamp(1.6rem,2.6vw,2.2rem)">Why Businesses in Panchkula &amp; the Tricity Choose Hashtag Media</h2>
        <ul class="why-list">
          <li class="reveal"><?= icon('check-circle', 'ic ic-sm') ?><span>4.8★ rating from 123+ clients on Google</span></li>
          <li class="reveal"><?= icon('check-circle', 'ic ic-sm') ?><span>Operating in Panchkula since 2018</span></li>
          <li class="reveal"><?= icon('check-circle', 'ic ic-sm') ?><span>One dedicated account team — no handoffs between departments</span></li>
          <li class="reveal"><?= icon('check-circle', 'ic ic-sm') ?><span>Full-service: social, paid ads, SEO, web development, email and influencer marketing under one roof</span></li>
          <li class="reveal"><?= icon('check-circle', 'ic ic-sm') ?><span>Clients across Panchkula, Chandigarh, Mohali and internationally</span></li>
        </ul>
      </div>
    </div>
  </div>
</section>

<?= faq_block($data['digital_faqs']) ?>

<section class="section" id="enquire">
  <div class="container enquiry-wrap">
    <div class="enquiry-copy reveal">
      <span class="eyebrow"><i></i>Free proposal</span>
      <h2>Get a Free Proposal</h2>
      <p class="lead">Tell us about your business and goals. We’ll recommend the right channels and send a detailed proposal — rather than a fixed package price.</p>
      <ul>
        <li><?= icon('check-circle', 'ic ic-sm') ?> Social media, ads, SEO &amp; website as one plan</li>
        <li><?= icon('check-circle', 'ic ic-sm') ?> Plain-language monthly reporting</li>
        <li><?= icon('check-circle', 'ic ic-sm') ?> A dedicated team, not rotating freelancers</li>
      </ul>
    </div>
    <?= enquiry_form(['id' => 'dm-form', 'page' => 'Digital Marketing']) ?>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
