<?php
/* =====================================================================
   CONTACT — the proposal form up top, then the map.
   Phone, WhatsApp, email and hours come from config.php (empty = hidden).
   The form still posts to handlers/enquiry.php as before.
   Styles: assets/css/pages.css · Animation: assets/js/pages.js
   ===================================================================== */
require __DIR__ . '/includes/bootstrap.php';
$crumbs = [['Home', page_url()], ['Contact', page_url('contact')]];
$pre = isset($_GET['service']) ? (string) $_GET['service'] : '';
$page = [
    'title' => 'Contact Hashtag Media | Get a Free Proposal | Panchkula',
    'description' => 'Contact Hashtag Media and Entertainment India in Sector 16, Panchkula for digital marketing and event management. Get a free proposal for social media, ads, SEO, websites, launches and activations.',
    'active' => 'contact',
    'body_class' => 'ipg ip-contact',
    'styles' => ['css/pages.css'],
    'scripts' => ['js/pages.js'],
    'schema' => [breadcrumb_schema($crumbs)],
];
require __DIR__ . '/includes/header.php';
$mapUrl = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode((string) config('map_query'));
?>

<!-- ============ 1 · HERO + FORM ============ -->
<section class="ip-hero" data-ip-hero>
  <div class="ip-hero-bg" aria-hidden="true"><i class="b1"></i><i class="b2"></i></div>
  <div class="container ip-c">
    <?= breadcrumbs($crumbs) ?>
    <div class="ct-grid">
      <div>
        <p class="ip-pill" data-ip-in><b><?= icon('clock', 'ic ic-xs') ?></b>Reply within 1 working day</p>
        <h1 class="ip-h1">
          <span class="ln"><span>Let’s talk about</span></span>
          <span class="ln"><span><em>your brand.</em></span></span>
        </h1>
        <p class="ip-lead" data-ip-in>Tell us about your business, launch or event. We’ll understand your goals first and come back with a clear plan and a custom proposal — no fixed packages.</p>

        <ul class="ct-list">
          <li><a class="ct-row" href="<?= e($mapUrl) ?>" target="_blank" rel="noopener"><span class="ct-ico"><?= icon('pin') ?></span><span><small>Visit us</small><strong><?= e(config('address')) ?></strong></span></a></li>
          <?php if (config('phone')): ?>
          <li><a class="ct-row" href="<?= e(tel_link()) ?>"><span class="ct-ico"><?= icon('phone') ?></span><span><small>Call us</small><strong><?= e(config('phone')) ?></strong></span></a></li>
          <?php endif; ?>
          <?php if ($wa = whatsapp_link('Hi Hashtag Media, I would like a proposal.')): ?>
          <li><a class="ct-row" href="<?= e($wa) ?>" target="_blank" rel="noopener"><span class="ct-ico wa"><?= icon('whatsapp') ?></span><span><small>WhatsApp</small><strong>Chat with our team</strong></span></a></li>
          <?php endif; ?>
          <?php if (config('email')): ?>
          <li><a class="ct-row" href="mailto:<?= e(config('email')) ?>"><span class="ct-ico"><?= icon('mail') ?></span><span><small>Email us</small><strong><?= e(config('email')) ?></strong></span></a></li>
          <?php endif; ?>
          <?php if (config('hours')): ?>
          <li><div class="ct-row"><span class="ct-ico"><?= icon('clock') ?></span><span><small>Working hours</small><strong><?= e(config('hours')) ?></strong></span></div></li>
          <?php endif; ?>
          <li><div class="ct-row"><span class="ct-ico"><?= icon('globe') ?></span><span><small>We work with</small><strong>Panchkula, Chandigarh, Mohali, pan India &amp; international clients</strong></span></div></li>
        </ul>

        <div class="ct-note" data-ip-in>
          <?= icon('users', 'ic') ?>
          <div><b>Two teams, one point of contact</b><p>Whether it’s social media, ads, SEO and your website — or a product launch, activation or wedding — your enquiry goes straight to the right team.</p></div>
        </div>
      </div>

      <div class="ip-form-card" data-ct-card>
        <h2 class="ip-form-h">Get a free <em>proposal</em></h2>
        <p class="ip-form-sub">A few details and we’ll come back with a plan.</p>
        <?= enquiry_form(['id' => 'proposal', 'title' => 'Get a Free Proposal', 'page' => 'Contact page', 'service' => $pre]) ?>
      </div>
    </div>
  </div>
</section>

<!-- ============ 2 · MAP ============ -->
<section class="ip-sec ip-paper ip-last">
  <div class="container ip-c ct-map">
    <div>
      <p class="ip-kick" data-ip-up><b><?= icon('pin', 'ic ic-xs') ?></b>Find us</p>
      <h2 class="ip-h2" data-ip-up>Come say <em>hi.</em></h2>
      <p class="ct-addr" data-ip-up>Hashtag Media and Entertainment India<br><?= e(config('address')) ?></p>
      <div class="ip-ctas" data-ip-up style="margin-top:0">
        <a class="ip-btn dark" href="<?= e($mapUrl) ?>" target="_blank" rel="noopener">Get directions <?= icon('arrow-up-right', 'ic ic-sm') ?></a>
      </div>
    </div>
    <div class="ct-frame" data-ct-map>
      <iframe title="Hashtag Media location — Sector 16, Panchkula" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
        src="https://www.google.com/maps?q=<?= e(rawurlencode((string) config('map_query'))) ?>&amp;output=embed"></iframe>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
