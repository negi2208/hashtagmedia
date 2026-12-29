<?php
/* =====================================================================
   EVENTS KIT — shared parts for four service pages:
   OOH Advertising, Vehicle Branding, Exhibition Stall Design and
   Brand Merchandise (see service.php).
   Each page draws its own pictures; this file holds the parts they share:
   the section kicker, headings, the hero text, the FAQ, "let's talk" and
   the related services.
   Styles: assets/css/ev-kit.css · Animation: assets/js/ev-kit.js
   ===================================================================== */
if (!function_exists('ek_kick')) {

  /* section kicker: #01  the problem */
  function ek_kick(string $n, string $label, string $cls = ''): string
  {
    return '<p class="ek-kick ' . e($cls) . '"><b>#' . e($n) . '</b><span>' . e($label) . '</span></p>';
  }

  /* heading with its last words lit */
  function ek_head(string $t, int $last = 2): string
  {
    $w = preg_split('/\s+/', trim($t));
    $tail = array_splice($w, -min($last, count($w) - 1));
    return e(implode(' ', $w)) . ' <em>' . e(implode(' ', $tail)) . '</em>';
  }

  /* H1 split into big lines + a lit tail, starting at the first word in $at
     e.g. "OOH Advertising Agency | That Puts Your Brand Where …" */
  function ek_h1(string $h1, array $at = ['That'], int $perLine = 2): array
  {
    $w = preg_split('/\s+/', trim($h1));
    $cut = false;
    foreach ($at as $word) {
      $k = array_search($word, $w, true);
      if ($k !== false && $k > 0) { $cut = $k; break; }
    }
    if ($cut === false) $cut = max(1, count($w) - 5);
    $big = array_slice($w, 0, $cut);
    $lines = count($big) > $perLine
      ? [implode(' ', array_slice($big, 0, $perLine)), implode(' ', array_slice($big, $perLine))]
      : [implode(' ', $big)];
    return ['lines' => $lines, 'lit' => implode(' ', array_slice($w, $cut))];
  }

  /* contact page with this service already picked in its form */
  function ek_quote(array $s): string
  {
    return page_url('contact') . '?service=' . rawurlencode($s['name']) . '#proposal';
  }

  /* the text side of the hero */
  function ek_hero_copy(array $s, array $team, array $crumbs, array $h1, string $quote): string
  {
    ob_start(); ?>
    <div class="ek-hero-copy">
      <?= breadcrumbs($crumbs) ?>
      <p class="ek-pill" data-ek-in><?= icon($s['icon'] ?? 'star', 'ic ic-xs') ?><span><?= e($s['tag']) ?> · <?= e($team['name']) ?></span></p>
      <h1 class="ek-h1">
        <?php foreach ($h1['lines'] as $ln): ?>
          <span class="ln"><span><?= e($ln) ?></span></span>
        <?php endforeach; ?>
        <span class="ln"><span><em><?= e($h1['lit']) ?></em></span></span>
      </h1>
      <p class="ek-lead" data-ek-in><?= e($s['intro']) ?></p>
      <div class="ek-ctas" data-ek-in>
        <a class="ek-btn lime magnetic" href="<?= e($quote) ?>"><?= e($s['cta']) ?> <?= icon('arrow-right', 'ic ic-sm') ?></a>
        <a class="ek-btn line" href="#services">What’s included</a>
      </div>
      <?php if (config('rating')): ?>
        <a class="ek-rate" href="<?= e(config('google_reviews_url')) ?>" target="_blank" rel="noopener" data-ek-in>
          <span class="ek-stars"><?= str_repeat(icon('star', 'ic ic-xs'), 5) ?></span><b><?= e(config('rating')) ?></b> from <?= (int) config('reviews_count') ?> Google reviews
        </a>
      <?php endif; ?>
    </div>
    <?php return ob_get_clean();
  }

  /* the four step chips under the hero picture */
  function ek_steps(array $steps): string
  {
    $h = '<ol class="ek-steps" data-ek-steps>';
    foreach ($steps as $i => $t) $h .= '<li class="on"><b>' . sprintf('%02d', $i + 1) . '</b>' . e($t) . '</li>';
    return $h . '</ol>';
  }

  /* the problem list (left side of section 01) */
  function ek_problems(array $s): string
  {
    ob_start(); ?>
    <ol class="ek-prob-list">
      <?php foreach ($s['problems'] as $i => $p): ?>
        <li data-ek-pr><span class="n"><?= $i + 1 ?></span><p><?= e($p) ?></p></li>
      <?php endforeach; ?>
    </ol>
    <?php if (!empty($s['problem_note'])): ?>
      <p class="ek-note" data-ek-up><?= icon('quote', 'ic') ?><span><?= e($s['problem_note']) ?></span></p>
    <?php endif; ?>
    <?php return ob_get_clean();
  }

  function ek_faq(array $faqs): string
  {
    return '<div class="ek-faq" data-tone="paper">' . faq_block($faqs) . '</div>';
  }

  /* let's talk: $art = a small drawing above the heading, $title = heading html */
  function ek_cta(array $s, string $n, string $art, string $title, string $lead, string $wa, array $pts = [0, 1, 2, 3]): string
  {
    $quote = ek_quote($s);
    ob_start(); ?>
    <section class="ek-cta" id="enquire" data-tone="ink">
      <div class="container ek-c ek-cta-box">
        <div class="ek-cta-art" aria-hidden="true"><?= $art ?></div>
        <?= ek_kick($n, 'let’s talk', 'lime') ?>
        <h2 class="ek-h2 light"><?= $title ?></h2>
        <p class="ek-cta-lead"><?= e($lead) ?></p>
        <ul class="ek-cta-pts">
          <?php foreach ($pts as $k): if (empty($s['offers'][$k])) continue; ?>
            <li><?= icon('check-circle', 'ic ic-sm') ?> <?= e($s['offers'][$k][0]) ?></li>
          <?php endforeach; ?>
        </ul>
        <div class="ek-cta-btns">
          <a class="ek-btn lime magnetic" href="<?= e($quote) ?>"><?= e($s['cta']) ?> <?= icon('arrow-right', 'ic ic-sm') ?></a>
          <?php if ($wa): ?>
            <a class="ek-btn line" href="<?= e($wa) ?>" target="_blank" rel="noopener"><?= icon('whatsapp', 'ic ic-sm') ?> Chat on WhatsApp</a>
          <?php else: ?>
            <a class="ek-btn line" href="#services"><?= icon('layers', 'ic ic-sm') ?> See the services</a>
          <?php endif; ?>
        </div>
        <p class="ek-cta-note">Based in Panchkula · working pan India<?php if (config('phone')): ?> · Call <a href="<?= e(tel_link()) ?>"><?= e(config('phone')) ?></a><?php endif; ?></p>
      </div>
    </section>
    <?php return ob_get_clean();
  }

  function ek_related(array $related, array $team, string $n): string
  {
    if (!$related) return '';
    ob_start(); ?>
    <section class="ek-rel" data-tone="ink">
      <div class="container ek-c">
        <?= ek_kick($n, 'related', 'lime') ?>
        <h2 class="ek-h2 light">More from our <em><?= e(strtolower($team['name'])) ?> team.</em></h2>
        <div class="svc-grid">
          <?php foreach ($related as $k => $r) echo svc_card($k, $r); ?>
        </div>
      </div>
    </section>
    <?php return ob_get_clean();
  }
}
