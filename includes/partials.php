<?php
/* Reusable page blocks */

function section_head(string $eyebrow, string $title, string $sub = '', bool $center = true): string
{
  ob_start(); ?>
  <div class="section-head <?= $center ? 'center' : '' ?> reveal">
    <span class="eyebrow"><i></i><?= e($eyebrow) ?></span>
    <h2><?= $title /* may contain <span class="grad-text"> */ ?></h2>
    <?php if ($sub): ?>
      <p class="lead"><?= e($sub) ?></p><?php endif; ?>
  </div>
  <?php return ob_get_clean();
}

function team_label(string $team): string
{
  return site_data()['teams'][$team]['name'] ?? '';
}

/** Service card — used on the services hub, hubs, home and related lists */
function svc_card(string $slug, array $s, bool $featured = false): string
{
  $search = strtolower($s['name'] . ' ' . $s['short'] . ' ' . implode(' ', $s['points']) . ' ' . $s['tag'] . ' ' . team_label($s['team']));
  ob_start(); ?>
  <a class="svc-card tilt reveal<?= $featured ? ' is-featured' : '' ?>" href="<?= e(service_url($slug)) ?>"
    data-filter="<?= e($s['filter']) ?>" data-team="<?= e($s['team']) ?>" data-search="<?= e($search) ?>">
    <div class="svc-top">
      <span class="svc-icon"><?= icon($s['icon']) ?></span>
      <span class="svc-pills">
        <span class="pill"><?= e(site_data()['teams'][$s['team']]['short']) ?></span>
        <span class="pill pill-tag"><?= e($s['tag']) ?></span>
      </span>
    </div>
    <h3><?= e($s['name']) ?></h3>
    <p class="svc-short"><?= e($s['short']) ?></p>
    <ul class="checks">
      <?php foreach ($s['points'] as $pt): ?>
        <li><?= icon('check-circle', 'ic ic-sm') ?><?= e($pt) ?></li><?php endforeach; ?>
    </ul>
    <span class="svc-more">Process &amp; custom quote <?= icon('arrow-right', 'ic ic-sm') ?></span>
  </a>
  <?php return ob_get_clean();
}

/** Compact card with 3D image */
function svc_tile(string $slug, array $s): string
{
  ob_start(); ?>
  <a class="svc-tile tilt reveal" href="<?= e(service_url($slug)) ?>">
    <span class="tile-img"><img src="<?= e(img3d($s['img'])) ?>" alt="" loading="lazy" width="800" height="640"></span>
    <span class="tile-body">
      <span class="pill pill-tag"><?= e($s['tag']) ?></span>
      <strong><?= e($s['name']) ?></strong>
      <small><?= e($s['short']) ?></small>
    </span>
    <span class="tile-arrow"><?= icon('arrow-up-right', 'ic ic-sm') ?></span>
  </a>
  <?php return ob_get_clean();
}

/** CTA tile that fills the last row of a 3-column .tiles grid (returns '' if the row is already full) */
function tile_cta(int $count, string $title = 'Not sure which service fits?', string $text = 'Tell us your goal and we’ll recommend the right mix — with a custom proposal.', string $btn = 'Get a Free Proposal'): string
{
  $rem = $count % 3;
  if ($rem === 0)
    return '';
  ob_start(); ?>
  <div class="svc-tile tile-cta reveal<?= $rem === 1 ? ' span-2' : '' ?>">
    <span class="eyebrow light" style="align-self:flex-start;margin:0"><i></i>Free proposal</span>
    <strong><?= e($title) ?></strong>
    <small><?= e($text) ?></small>
    <a class="btn btn-light btn-sm" href="<?= e(page_url('contact')) ?>#proposal"><?= e($btn) ?>
      <?= icon('arrow-right', 'ic ic-sm') ?></a>
  </div>
  <?php return ob_get_clean();
}

function faq_block(array $faqs, string $title = 'Frequently Asked Questions', string $eyebrow = 'FAQ'): string
{
  $words = explode(' ', trim($title));
  $last = array_pop($words);
  $wa = whatsapp_link('Hi Hashtag Media, I have a question');
  ob_start(); ?>
  <section class="section fqa">
    <div class="container fqa-grid">
      <div class="fqa-side">
        <div class="fqa-head">
          <p class="fqa-kick"><?= e($eyebrow) ?></p>
          <h2 class="fqa-title"><?= e(implode(' ', $words)) ?> <span><?= e($last) ?></span></h2>
          <p class="fqa-sub">Straight answers to what clients ask us most.</p>
        </div>
        <div class="fqa-help">
          <span class="fqa-help-ic"><?= icon('message', 'ic') ?></span>
          <div><b>Still have a question?</b><small>Talk to our team — we’ll point you the right way.</small></div>
          <div class="fqa-help-btns">
            <a class="btn-coral" href="<?= e(page_url('contact')) ?>#proposal">Ask us
              <?= icon('arrow-up-right', 'ic ic-sm') ?></a>
            <?php if ($wa): ?><a class="btn-line" href="<?= e($wa) ?>" target="_blank"
                rel="noopener"><?= icon('whatsapp', 'ic ic-sm') ?> WhatsApp</a><?php endif; ?>
          </div>
        </div>
      </div>

      <div class="fqa-list">
        <?php foreach ($faqs as $i => [$q, $a]): ?>
          <details class="fqa-item" name="faq" <?= $i === 0 ? ' open' : '' ?>>
            <summary>
              <span class="fqa-n"><?= sprintf('%02d', $i + 1) ?></span>
              <span class="fqa-q"><?= e($q) ?></span>
              <span class="fqa-ic" aria-hidden="true"></span>
            </summary>
            <div class="fqa-a">
              <p><?= e($a) ?></p>
            </div>
          </details>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php return ob_get_clean();
}

function faq_schema(array $faqs): array
{
  return [
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => array_map(fn($f) => ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]]], $faqs),
  ];
}

function breadcrumb_schema(array $items): array
{
  $list = [];
  foreach ($items as $i => [$name, $href])
    $list[] = ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $name, 'item' => abs_url($href)];
  return ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $list];
}

function breadcrumbs(array $items): string
{
  $out = '<nav class="crumbs" aria-label="Breadcrumb"><ol>';
  $last = count($items) - 1;
  foreach ($items as $i => [$name, $href]) {
    $out .= $i === $last ? '<li aria-current="page">' . e($name) . '</li>' : '<li><a href="' . e($href) . '">' . e($name) . '</a></li>';
  }
  return $out . '</ol></nav>';
}

function cta_band(string $title = 'Ready to grow online and on-ground?', string $text = 'Tell us what you need. We’ll come back with a clear plan and a custom proposal — no fixed packages, no pressure.', string $btn = 'Get a Free Proposal', string $img = 'cta'): string
{
  ob_start(); ?>
  <section class="cta2">
    <div class="container">
      <div class="cta2-box" data-up>
        <img class="cta2-bg" src="<?= e(photo('cta')) ?>" alt="" loading="lazy" width="1800" height="1000">
        <div class="cta2-copy">
          <span class="tag-pill light">Let’s talk</span>
          <h2><?= e($title) ?></h2>
          <p><?= e($text) ?></p>
          <div class="cta2-btns">
            <a class="btn-coral magnetic" href="<?= e(page_url('contact')) ?>#proposal"><?= e($btn) ?>
              <?= icon('arrow-up-right', 'ic ic-sm') ?></a>
            <?php if ($wa = whatsapp_link()): ?><a class="btn-line light" href="<?= e($wa) ?>" target="_blank"
                rel="noopener"><?= icon('whatsapp', 'ic ic-sm') ?> WhatsApp us</a>
            <?php elseif (config('phone')): ?><a class="btn-line light"
                href="<?= e(tel_link()) ?>"><?= icon('phone', 'ic ic-sm') ?>     <?= e(config('phone')) ?></a><?php endif; ?>
          </div>
        </div>
        <a class="cta2-stamp" href="<?= e(page_url('contact')) ?>#proposal" aria-label="<?= e($btn) ?>">
          <svg viewBox="0 0 120 120" aria-hidden="true">
            <defs>
              <path id="ctac" d="M60 60m-46 0a46 46 0 1 1 92 0a46 46 0 1 1-92 0" />
            </defs><text>
              <textPath href="#ctac">FREE PROPOSAL · FREE PROPOSAL · FREE PROPOSAL ·</textPath>
            </text>
          </svg>
          <?= icon('arrow-up-right') ?>
        </a>
      </div>
    </div>
  </section>
  <?php return ob_get_clean();
}

function rating_badge(): string
{
  ob_start(); ?>
  <a class="rating-badge" href="<?= e(config('google_reviews_url')) ?>" target="_blank" rel="noopener">
    <span class="g-logo" aria-hidden="true">G</span>
    <span class="rb-text"><span
        class="stars"><?= str_repeat(icon('star', 'ic ic-xs'), 5) ?></span><strong><?= e(config('rating')) ?></strong> ·
      <?= (int) config('reviews_count') ?> Google reviews</span>
  </a>
  <?php return ob_get_clean();
}

/** Enquiry / proposal form (posts to handlers/enquiry.php) */
function enquiry_form(array $o = []): string
{
  $id = $o['id'] ?? 'proposal';
  $pre = $o['service'] ?? old('service');
  $ok = flash('enquiry_ok_' . $id);
  $err = flash('enquiry_err_' . $id);
  ob_start(); ?>
  <form class="form card-form" id="<?= e($id) ?>" method="post" action="<?= e(url('handlers/enquiry.php')) ?>" novalidate>
    <?= csrf_field() ?>
    <input type="hidden" name="_form" value="<?= e($id) ?>">
    <input type="hidden" name="_return" value="<?= e(strtok($_SERVER['REQUEST_URI'] ?? '/', '?')) ?>">
    <input type="hidden" name="page" value="<?= e($o['page'] ?? '') ?>">
    <div class="hp" aria-hidden="true"><label>Leave empty <input type="text" name="website" tabindex="-1"
          autocomplete="off"></label></div>
    <?php if (!empty($o['title'])): ?>
      <h3 class="form-title"><?= e($o['title']) ?></h3><?php endif; ?>
    <?php if ($ok): ?>
      <div class="alert ok" role="status"><?= icon('check-circle', 'ic ic-sm') ?>     <?= e($ok) ?></div><?php endif; ?>
    <?php if ($err): ?>
      <div class="alert err" role="alert"><?= icon('x-circle', 'ic ic-sm') ?>     <?= e($err) ?></div><?php endif; ?>
    <div class="grid-2">
      <label class="field"><span>Your name *</span><input type="text" name="name" required maxlength="120"
          value="<?= e(old('name')) ?>" autocomplete="name"></label>
      <label class="field"><span>Phone / WhatsApp *</span><input type="tel" name="phone" required maxlength="20"
          value="<?= e(old('phone')) ?>" autocomplete="tel" inputmode="tel"></label>
      <label class="field"><span>Email</span><input type="email" name="email" maxlength="150"
          value="<?= e(old('email')) ?>" autocomplete="email"></label>
      <label class="field"><span>Business / Brand</span><input type="text" name="company" maxlength="150"
          value="<?= e(old('company')) ?>" autocomplete="organization"></label>
    </div>
    <label class="field"><span>What do you need help with?</span>
      <select name="service">
        <option value="">Choose a service (optional)</option>
        <?php foreach (site_data()['teams'] as $tk => $t): ?>
          <optgroup label="<?= e($t['name']) ?>">
            <?php foreach (services($tk) as $slug => $s): ?>
              <option value="<?= e($s['name']) ?>" <?= $pre === $s['name'] ? 'selected' : '' ?>><?= e($s['name']) ?></option>
            <?php endforeach; ?>
          </optgroup>
        <?php endforeach; ?>
        <option value="Not sure yet" <?= $pre === 'Not sure yet' ? 'selected' : '' ?>>Not sure yet</option>
      </select>
    </label>
    <label class="field"><span>Tell us a little about your goals</span><textarea name="message" rows="4"
        maxlength="3000"><?= e(old('message')) ?></textarea></label>
    <button class="btn btn-primary btn-block" type="submit"><?= e($o['button'] ?? 'Get My Free Proposal') ?>
      <?= icon('arrow-right', 'ic ic-sm') ?></button>
    <p class="form-note">We usually reply within one working day. Your details are never shared.</p>
  </form>
  <?php unset($_SESSION['old']);
  return ob_get_clean();
}