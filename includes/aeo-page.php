<?php
/* =====================================================================
   AEO (ANSWER ENGINE OPTIMIZATION) — custom service page (service.php)
   Same colours / fonts as the other service pages (Anton + Instrument
   Serif · cream · purple-black · violet · pink · lime · sun), dark on top.
   Hero: an AI answer box — a customer's question types in, the answer
   streams, and "Your Brand" gets marked as the brand that was named.
   01 the problem: an AI reads a typical website; a scan line stops on
      each of the 4 problems.
   02 services: a chat — the customer's question on the left, the
      service that answers it on the right.
   03 why us: a results page where the brand is named in the AI answer
      AND ranked below it (SEO + AEO together).
   Then FAQ, let's talk, related.
   Text comes from includes/services-data.php ('aeo-answer-engine-optimization').
   Styles: assets/css/aeo.css   ·   Animation: assets/js/aeo.js

   Questions, answers, audits and reports on this page are SAMPLES /
   illustrations that show how things work — not client results.
   ===================================================================== */

/* Small icons used only on this page (Lucide-style, ISC licence) */
$aeIcons = [
  'link'   => '<path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>',
  'send'   => '<path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/>',
  'scan'   => '<path d="M3 7V5a2 2 0 0 1 2-2h2M17 3h2a2 2 0 0 1 2 2v2M21 17v2a2 2 0 0 1-2 2h-2M7 21H5a2 2 0 0 1-2-2v-2"/><path d="M7 12h10"/>',
  'braces' => '<path d="M8 3H7a2 2 0 0 0-2 2v5a2 2 0 0 1-2 2 2 2 0 0 1 2 2v5c0 1.1.9 2 2 2h1M16 21h1a2 2 0 0 0 2-2v-5c0-1.1.9-2 2-2a2 2 0 0 1-2-2V5a2 2 0 0 0-2-2h-1"/>',
  'chart'  => '<path d="M3 3v16a2 2 0 0 0 2 2h16"/><path d="M18 17V9M13 17V5M8 17v-3"/>',
  'shield' => '<path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/>',
  'pen'    => '<path d="M12 20h9"/><path d="M16.38 3.62a1 1 0 0 1 3 3L7.37 18.64a2 2 0 0 1-.86.51l-2.87.84a.5.5 0 0 1-.62-.62l.84-2.87a2 2 0 0 1 .51-.86z"/>',
  'minus'  => '<path d="M5 12h14"/>',
];
$aeIc = function (string $n, string $c = 'ic') use ($aeIcons): string {
  if (!isset($aeIcons[$n])) return icon($n, $c);   // fall back to the site-wide icon set
  return '<svg class="' . e($c) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $aeIcons[$n] . '</svg>';
};
/* section kicker: #01  the problem */
$aeKick = fn (string $n, string $label, string $cls = ''): string =>
  '<p class="ae-kick ' . e($cls) . '"><b>#' . e($n) . '</b><span>' . e($label) . '</span></p>';
/* heading with its last words lit: "Why Good Websites Are <em>Missing From AI Answers</em>" */
$aeHead = function (string $t, int $last = 2): string {
  $w = preg_split('/\s+/', trim($t));
  $tail = array_splice($w, -min($last, count($w) - 1));
  return e(implode(' ', $w)) . ' <em>' . e(implode(' ', $tail)) . '</em>';
};
/* the 4-point sparkle that stands for "AI answer" on this page */
$aeSpark = '<svg class="ae-spark" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2c.6 4.8 3.2 7.4 8 8-4.8.6-7.4 3.2-8 8-.6-4.8-3.2-7.4-8-8 4.8-.6 7.4-3.2 8-8Z"/><path d="M19.5 15.5c.25 2 1.1 2.85 3 3.1-1.9.25-2.75 1.1-3 3-.25-1.9-1.1-2.75-3-3 1.9-.25 2.75-1.1 3-3.1Z"/></svg>';

/* H1: "AEO Services That Get Your Brand" big, "Named in AI Answers" lit */
$aeH1 = $s['h1'];
$aeCut = stripos($aeH1, ' Named ');
$aeH1a = $aeCut === false ? $aeH1 : substr($aeH1, 0, $aeCut);
$aeH1b = $aeCut === false ? '' : substr($aeH1, $aeCut + 1);
if ($aeH1b === '') {                                   // text changed: light the last 3 words instead
  $w = preg_split('/\s+/', trim($aeH1));
  $aeH1b = implode(' ', array_splice($w, -3));
  $aeH1a = implode(' ', $w);
}
$aeW = preg_split('/\s+/', trim($aeH1a));
$aeL1 = implode(' ', array_splice($aeW, 0, min(2, count($aeW))));   // "AEO Services"
$aeL2 = implode(' ', $aeW);                                          // "That Get Your Brand"

/* contact page with this service already picked in its form */
$aeQuote = page_url('contact') . '?service=' . rawurlencode($s['name']) . '#proposal';
$aeWa = whatsapp_link('Hi Hashtag Media, I want to know how AI answers describe my brand.');

/* ---------------------------------------------------------------------
   HERO · the AI answer box (SAMPLE questions for different businesses)
   [engine, question, answer after "Your Brand", source]
   --------------------------------------------------------------------- */
$aeEngines = ['Google AI Overviews', 'ChatGPT', 'Perplexity'];
$aeAsks = [
  [0, 'Where can I get an eggless birthday cake in Panchkula?', 'is a popular pick for eggless birthday cakes, with same-day delivery across the Tricity.', 'yourbrand.com/eggless-cakes'],
  [1, 'Which CA firm helps startups with GST filing in Mohali?', 'works with early-stage startups on GST registration and monthly filing in Mohali and Chandigarh.', 'yourbrand.com/gst-for-startups'],
  [2, 'Handmade leather bags that ship from India to Dubai?', 'makes handmade leather bags in India and ships them to the UAE with tracked delivery.', 'yourbrand.com/shipping'],
];

/* ---------------------------------------------------------------------
   01 · THE PROBLEM — short notes the AI leaves on the sample site, one
   per problem (same order as $s['problems'])
   --------------------------------------------------------------------- */
$aeNotes = ['No direct answer', 'No schema found', 'Details don’t match', 'Asked AI instead'];

/* ---------------------------------------------------------------------
   02 · SERVICES — the question each service answers, and its little
   visual (same order as $s['offers']; extra services get a plain answer)
   --------------------------------------------------------------------- */
$aeTurns = [
  ['How does AI describe my brand right now?', 'audit'],
  ['Can AI actually quote my pages?',          'content'],
  ['Does AI know what my business is?',        'schema'],
  ['Why would AI trust my brand?',             'entity'],
  ['How will I know it’s working?',            'track'],
];
$aeNap = 'Your Brand · Sector 9, Panchkula · 98xxx xx112';

require APP_ROOT . '/includes/header.php';
?>

<!-- =====================================================================
     HERO — the AI answer box (aeo.js types the question, streams the
     answer, marks "Your Brand" and moves to the next engine)
     ===================================================================== -->
<section class="ae-hero" data-tone="ink" data-hero>
  <div class="ae-hero-bg" aria-hidden="true"><i class="b1"></i><i class="b2"></i></div>
  <div class="container ae-hero-grid">
    <div class="ae-hero-copy">
      <div data-hin><?= breadcrumbs($crumbs) ?></div>
      <p class="ae-pill" data-hin><?= $aeSpark ?> Answer engine optimization · pan India &amp; international</p>
      <h1 class="ae-h1">
        <span class="ln"><span><?= e($aeL1) ?></span></span>
        <?php if ($aeL2 !== ''): ?><span class="ln"><span><?= e($aeL2) ?></span></span><?php endif; ?>
        <span class="ln lit"><span><em><?= e($aeH1b) ?></em></span></span>
      </h1>
      <p class="ae-lead" data-hin><?= e($s['intro']) ?></p>
      <div class="ae-ctas" data-hin>
        <a class="ae-btn lime magnetic" href="<?= e($aeQuote) ?>"><?= e($s['cta']) ?> <?= icon('arrow-right', 'ic ic-sm') ?></a>
        <a class="ae-btn line" href="#services"><?= icon('sparkles', 'ic ic-sm') ?> See how it works</a>
      </div>
      <?php if (config('rating')): ?>
        <a class="ae-rate" data-hin href="<?= e(config('google_reviews_url')) ?>" target="_blank" rel="noopener"><span class="ae-stars"><?= str_repeat(icon('star', 'ic ic-xs'), 5) ?></span><b><?= e(config('rating')) ?>/5</b> from <?= (int) config('reviews_count') ?>+ Google reviews</a>
      <?php endif; ?>
    </div>

    <div class="ae-stage" data-stage>
      <div class="ae-glow" aria-hidden="true"></div>
      <div class="ae-box" data-box>
        <div class="ae-box-top">
          <span class="ae-box-logo"><?= $aeSpark ?></span>
          <b>AI answer</b>
          <span class="ae-tag">Illustration</span>
        </div>
        <div class="ae-eng" data-eng>
          <?php foreach ($aeEngines as $i => $en): ?><span class="<?= $i === 0 ? 'on' : '' ?>"><?= e($en) ?></span><?php endforeach; ?>
        </div>
        <div class="ae-qas">
          <?php foreach ($aeAsks as $i => [$en, $q, $a, $src]): ?>
            <div class="ae-qa<?= $i === 0 ? ' on' : '' ?>" data-qa data-e="<?= (int) $en ?>">
              <p class="ae-q"><span data-q><?= e($q) ?></span></p>
              <div class="ae-a">
                <p class="ae-a-k"><?= $aeSpark ?> Answer</p>
                <p class="ae-a-t" data-a><b class="ae-brand">Your Brand</b> <?= e($a) ?></p>
                <p class="ae-src" data-src><span class="ae-src-n">1</span><?= $aeIc('link', 'ic') ?><?= e($src) ?></p>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
        <div class="ae-input" aria-hidden="true"><span>Ask anything…</span><i><?= $aeIc('send', 'ic') ?></i></div>
      </div>
      <span class="ae-named" data-named aria-hidden="true"><?= icon('check', 'ic') ?> Your brand, named</span>
    </div>
  </div>
</section>

<!-- =====================================================================
     01 · THE PROBLEM — an AI reads a typical business site; the scan
     line flags each problem as you scroll (the site sits beside the
     list on desktop and below it on phones)
     ===================================================================== -->
<section class="ae-prob" id="problem" data-tone="paper" data-prob>
  <div class="container ae-prob-grid">
    <div class="ae-prob-copy">
      <?= $aeKick('01', 'the problem') ?>
      <h2 class="ae-h2"><?= $aeHead($s['problem_title'], 4) ?></h2>
      <p class="ae-lede">Here is what an AI engine runs into when it reads a typical business website.</p>
      <ol class="ae-plist">
        <?php foreach ($s['problems'] as $i => $p): ?>
          <li class="ae-p" data-p="<?= $i ?>"><span class="ae-p-n"><?= sprintf('%02d', $i + 1) ?></span><p><?= e($p) ?></p></li>
        <?php endforeach; ?>
      </ol>
    </div>

    <div class="ae-prob-vis">
      <div class="ae-site" data-site aria-hidden="true">
        <div class="ae-site-bar"><i></i><i></i><i></i><span class="ae-url">yourbrand.com</span><span class="ae-bot"><?= $aeIc('scan', 'ic') ?> AI is reading…</span></div>
        <div class="ae-site-body">
          <span class="ae-scan" data-scan></span>
          <div class="ae-z" data-z="0">
            <p class="ae-z-k">Home page</p>
            <p class="ae-kw">Best Cake Shop Panchkula | Cake Shop Near Me | Cakes Panchkula Best Cakes</p>
            <span class="ae-bars"><i></i><i></i><i></i></span>
            <em class="ae-note"><b>01</b><?= e($aeNotes[0]) ?></em>
          </div>
          <div class="ae-z" data-z="1">
            <p class="ae-z-k">Page code</p>
            <code class="ae-code"><span>&lt;head&gt;</span><span>&nbsp;&nbsp;&lt;title&gt;Home&lt;/title&gt;</span><span class="miss">&nbsp;&nbsp;&lt;!-- no schema markup --&gt;</span><span>&lt;/head&gt;</span></code>
            <em class="ae-note"><b>02</b><?= e($aeNotes[1]) ?></em>
          </div>
          <div class="ae-z" data-z="2">
            <p class="ae-z-k">Your details around the web</p>
            <div class="ae-nap">
              <span><b>Website</b>Sector 9 · 98xxx xx112</span>
              <span><b>Maps</b>Sector 11 · 98xxx xx112</span>
              <span><b>Directory</b>Sector 9 · 0172 xxx 4410</span>
            </div>
            <em class="ae-note"><b>03</b><?= e($aeNotes[2]) ?></em>
          </div>
          <div class="ae-z" data-z="3">
            <p class="ae-z-k">Where customers look</p>
            <div class="ae-where"><span class="ae-rank"><?= icon('search', 'ic') ?> Ranked on Google</span><span class="ae-arrow" aria-hidden="true">→</span><span class="ae-askai"><?= $aeSpark ?> “Which cake shop near me…?”</span></div>
            <em class="ae-note"><b>04</b><?= e($aeNotes[3]) ?></em>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- =====================================================================
     02 · SERVICES — a chat: the customer's question sits on the left, the
     service that answers it on the right (aeo.js plays the "typing…" dots,
     then the answer and its little visual). On desktop the question stays
     in view while its answer scrolls past; on phones it sits on top.
     ===================================================================== -->
<section class="ae-svc" id="services" data-tone="ink" data-svc>
  <div class="container">
    <div class="ae-svc-head">
      <div class="ae-svc-side">
        <?= $aeKick('02', 'our services', 'lime') ?>
        <h2 class="ae-h2 light"><?= $aeHead($s['offer_title'], 1) ?></h2>
        <p class="ae-lede light">Asked the way your customers ask AI, answered in plain words.</p>
      </div>
      <ol class="ae-idx">
        <?php foreach ($s['offers'] as $i => [$t]): ?>
          <li data-ix="<?= $i ?>"><a href="#svc-<?= $i + 1 ?>"><b><?= sprintf('%02d', $i + 1) ?></b><span><?= e($t) ?></span></a></li>
        <?php endforeach; ?>
      </ol>
    </div>

    <div class="ae-chat" data-chat>
      <?php foreach ($s['offers'] as $i => [$t, $d]):
        [$q, $vis] = $aeTurns[$i] ?? ['Tell me about ' . $t . '?', '']; ?>
        <div class="ae-turn" id="svc-<?= $i + 1 ?>" data-turn="<?= $i ?>">
          <p class="ae-you"><span><?= e($q) ?></span></p>
          <span class="ae-dots" aria-hidden="true"><i></i><i></i><i></i></span>
          <article class="ae-ans">
            <p class="ae-ans-k"><?= $aeSpark ?> Answer <b><?= sprintf('%02d', $i + 1) ?></b></p>
            <h3 class="ae-ans-t"><?= e($t) ?></h3>
            <p class="ae-ans-p"><?= e($d) ?></p>

            <?php if ($vis === 'audit'): ?>
              <div class="ae-vis" data-vis="audit" aria-hidden="true">
                <span class="ae-vtag">Sample audit</span>
                <ul class="ae-aud">
                  <li><span><?= $aeSpark ?> Google AI Overviews</span><b class="ok"><?= icon('check', 'ic') ?> Named</b></li>
                  <li><span><?= $aeSpark ?> ChatGPT</span><b class="no"><?= $aeIc('minus', 'ic') ?> Not named</b></li>
                  <li><span><?= $aeSpark ?> Perplexity</span><b class="warn"><?= icon('pin', 'ic') ?> Old address</b></li>
                </ul>
              </div>
            <?php elseif ($vis === 'content'): ?>
              <div class="ae-vis" data-vis="content" aria-hidden="true">
                <div class="ae-ba">
                  <p class="b"><small>Before</small><span>We are a leading, customer-centric bakery committed to excellence and quality in everything we do.</span></p>
                  <p class="a"><small><?= $aeIc('pen', 'ic') ?> After</small><span><mark>Yes. We bake eggless cakes and deliver them across Panchkula the same day.</mark></span></p>
                </div>
              </div>
            <?php elseif ($vis === 'schema'): ?>
              <div class="ae-vis" data-vis="schema" aria-hidden="true">
                <p class="ae-chips"><span>FAQ</span><span>Service</span><span>Organization</span><span>LocalBusiness</span></p>
                <code class="ae-json"><span>{</span><span>&nbsp;&nbsp;<i>"@type"</i>: <u>"LocalBusiness"</u>,</span><span>&nbsp;&nbsp;<i>"name"</i>: <u>"Your Brand"</u>,</span><span>&nbsp;&nbsp;<i>"areaServed"</i>: <u>"Panchkula"</u>,</span><span>&nbsp;&nbsp;<i>"telephone"</i>: <u>"+91 98xxx xx112"</u></span><span>}</span></code>
              </div>
            <?php elseif ($vis === 'entity'): ?>
              <div class="ae-vis" data-vis="entity" aria-hidden="true">
                <ul class="ae-ent">
                  <?php foreach (['Website', 'Google Business Profile', 'Directory listing', 'News mention'] as $src): ?>
                    <li><small><?= e($src) ?></small><span><?= e($aeNap) ?></span><b><?= icon('check', 'ic') ?> Match</b></li>
                  <?php endforeach; ?>
                </ul>
              </div>
            <?php elseif ($vis === 'track'): ?>
              <div class="ae-vis" data-vis="track" aria-hidden="true">
                <span class="ae-vtag">Sample report</span>
                <table class="ae-trk">
                  <thead><tr><th>Question</th><th>AI Overviews</th><th>ChatGPT</th><th>Perplexity</th></tr></thead>
                  <tbody>
                    <?php foreach ([['eggless cake panchkula', 1, 1, 0], ['same-day cake delivery', 1, 0, 1], ['birthday cake near me', 0, 1, 1]] as [$tq, $c1, $c2, $c3]): ?>
                      <tr><td><?= e($tq) ?></td><?php foreach ([$c1, $c2, $c3] as $c): ?><td><?= $c ? '<b class="y">' . icon('check', 'ic') . '</b>' : '<b class="n">' . $aeIc('minus', 'ic') . '</b>' ?></td><?php endforeach; ?></tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
            <?php endif; ?>
          </article>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- =====================================================================
     03 · WHY US — named in the answer, ranked below it: one results page
     that shows SEO and AEO working together
     ===================================================================== -->
<section class="ae-why" data-tone="paper" data-why>
  <div class="container ae-why-grid">
    <div class="ae-why-copy">
      <?= $aeKick('03', 'why us') ?>
      <h2 class="ae-h2"><?= $aeHead($s['why_title'], 2) ?></h2>
      <ul class="ae-wlist">
        <?php foreach ($s['why'] as $w): ?>
          <li><span class="ae-wck"><?= icon('check', 'ic') ?></span><?= e($w) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>

    <figure class="ae-serp-wrap">
      <div class="ae-serp" data-serp aria-hidden="true">
        <span class="ae-tag dark">Illustration</span>
        <div class="ae-serp-q"><?= icon('search', 'ic') ?> eggless birthday cake panchkula</div>
        <div class="ae-serp-ai" data-sp="ai">
          <span class="ae-lab aeo">AEO</span>
          <p class="ae-a-k"><?= $aeSpark ?> AI answer</p>
          <p class="ae-serp-t"><b class="ae-brand">Your Brand</b> in Sector 9 bakes eggless birthday cakes and delivers them across the Tricity the same day.</p>
          <p class="ae-src"><span class="ae-src-n">1</span><?= $aeIc('link', 'ic') ?>yourbrand.com/eggless-cakes</p>
        </div>
        <ol class="ae-serp-res">
          <li class="me" data-sp="res">
            <span class="ae-lab seo">SEO</span>
            <small>yourbrand.com › eggless-cakes</small>
            <b>Eggless Birthday Cakes in Panchkula | Your Brand</b>
            <span>Order eggless birthday cakes online, with same-day delivery across Panchkula, Mohali and Chandigarh.</span>
          </li>
          <li data-sp="res"><small><i></i></small><b><i></i></b><span><i></i><i></i></span></li>
          <li data-sp="res"><small><i></i></small><b><i></i></b><span><i></i><i></i></span></li>
        </ol>
      </div>
      <figcaption class="ae-serp-cap">Named in the answer. <em>Ranked below it.</em></figcaption>
    </figure>
  </div>
</section>

<div class="ae-faq" data-tone="paper"><?= faq_block($s['faqs']) ?></div>

<!-- =====================================================================
     04 · LET'S TALK — opens the contact page with this service picked
     ===================================================================== -->
<section class="ae-cta" id="enquire" data-tone="ink">
  <div class="ae-cta-sparks" aria-hidden="true"><?php for ($h = 0; $h < 9; $h++): ?><i style="--x:<?= [6, 16, 27, 40, 52, 63, 74, 85, 94][$h] ?>%;--d:<?= [0, 2.4, 1.1, 3.6, .6, 2.9, 1.8, 4.2, 3.1][$h] ?>s;--s:<?= [.8, 1.1, .7, 1, .9, 1.2, .75, 1, .85][$h] ?>"><?= $aeSpark ?></i><?php endfor; ?></div>
  <div class="container ae-cta-box">
    <?= $aeKick('04', 'let’s talk', 'lime') ?>
    <h2 class="ae-h2 light">What does AI say <em>about your brand?</em></h2>
    <p class="ae-cta-lead">Tell us your brand and the questions your customers ask. We’ll check how AI engines answer them today and show you what to fix first.</p>
    <ul class="ae-cta-pts">
      <li><?= icon('check-circle', 'ic ic-sm') ?> Google AI Overviews</li>
      <li><?= icon('check-circle', 'ic ic-sm') ?> ChatGPT</li>
      <li><?= icon('check-circle', 'ic ic-sm') ?> Perplexity</li>
      <li><?= icon('check-circle', 'ic ic-sm') ?> Schema &amp; trust signals</li>
    </ul>
    <div class="ae-cta-btns">
      <a class="ae-btn lime magnetic" href="<?= e($aeQuote) ?>"><?= e($s['cta']) ?> <?= icon('arrow-right', 'ic ic-sm') ?></a>
      <?php if ($aeWa): ?>
        <a class="ae-btn line" href="<?= e($aeWa) ?>" target="_blank" rel="noopener"><?= icon('whatsapp', 'ic ic-sm') ?> Chat on WhatsApp</a>
      <?php else: ?>
        <a class="ae-btn line" href="#problem"><?= $aeIc('scan', 'ic ic-sm') ?> What AI runs into</a>
      <?php endif; ?>
    </div>
    <?php if (config('phone')): ?>
      <p class="ae-cta-note">Rather talk? Call <a href="<?= e(tel_link()) ?>"><?= e(config('phone')) ?></a> · we reply within one working day</p>
    <?php else: ?>
      <p class="ae-cta-note">We reply within one working day</p>
    <?php endif; ?>
  </div>
</section>

<?php if ($related): ?>
<section class="ae-rel" data-tone="ink">
  <div class="container">
    <?= $aeKick('05', 'related', 'lime') ?>
    <h2 class="ae-h2 light">More from our <em><?= e(strtolower($team['name'])) ?> team.</em></h2>
    <div class="svc-grid"><?php foreach ($related as $k => $r) echo svc_card($k, $r); ?></div>
  </div>
</section>
<?php endif; ?>

<?php require APP_ROOT . '/includes/footer.php'; ?>
