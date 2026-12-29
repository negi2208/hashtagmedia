<?php
/* =====================================================================
   GRAPHIC DESIGN & BRANDING — custom service page (loaded from service.php)
   Same colours / fonts as the other service pages (Anton + Instrument
   Serif · cream · purple-black · violet · pink · lime · sun).
   Hero + our work, one pinned stage: our 3D cartoon designer (three.js,
   assets/js/graphic-3d.js) with the tools he works in going round his head.
   Scrolling turns the camera round to his back, he raises his phone in both
   hands and we look at it over his shoulder; three steps play on the screen,
   then the camera flies into the screen and the work stands on a curved
   wall that turns as you scroll.
   Without WebGL (or with reduced motion) the same content shows as a
   drawn (SVG) designer and a CSS phone. Below: the problem (one brand, four looks),
   services as colour swatches, the tools on a designer's desk, why us as
   a layers panel, FAQ and a quote CTA.
   Text comes from includes/services-data.php ('graphic-design').
   Styles: assets/css/graphic.css   ·   Animation: assets/js/graphic.js

   The work images in assets/img/graphic/ are SAMPLE projects with made-up
   brand names. Replace them with your own designs (same file names, or
   edit $gdWork below).
   ===================================================================== */

/* Small icons used only on this page (Lucide-style, ISC licence) */
$gdIcons = [
  'eye-off' => '<path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.53 13.53 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><path d="m2 2 20 20"/><path d="M14.12 14.12a3 3 0 1 1-4.24-4.24"/>',
  'folder' => '<path d="M20 20a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-7.9a2 2 0 0 1-1.69-.9L9.6 3.9A2 2 0 0 0 7.93 3H4a2 2 0 0 0-2 2v13a2 2 0 0 0 2 2Z"/>',
  'pen' => '<path d="M12 19l7-7 3 3-7 7-3-3z"/><path d="M18 13l-1.5-7.5L2 2l3.5 14.5L13 18l5-5z"/><path d="M2 2l7.586 7.586"/><circle cx="11" cy="11" r="2"/>',
  'grid' => '<rect width="18" height="18" x="3" y="3" rx="2"/><path d="M3 9h18M3 15h18M9 3v18M15 3v18"/>',
  'mouse' => '<rect x="5" y="2" width="14" height="20" rx="7"/><path d="M12 6v4"/>',
  'repeat' => '<path d="m17 2 4 4-4 4"/><path d="M3 11v-1a4 4 0 0 1 4-4h14"/><path d="m7 22-4-4 4-4"/><path d="M21 13v1a4 4 0 0 1-4 4H3"/>',
];
$gdIc = function (string $n, string $c = 'ic') use ($gdIcons): string {
  if (!isset($gdIcons[$n]))
    return icon($n, $c);   // fall back to the site-wide icon set
  return '<svg class="' . e($c) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $gdIcons[$n] . '</svg>';
};
/* section kicker: #01  our work */
$gdKick = fn(string $n, string $label, string $cls = ''): string =>
  '<p class="gd-kick ' . e($cls) . '"><b>#' . e($n) . '</b><span>' . e($label) . '</span></p>';
/* heading with its last words lit: "Why inconsistent design <em>costs you customers</em>" */
$gdHead = function (string $t, int $last = 2): string {
  $w = preg_split('/\s+/', trim($t));
  $tail = array_splice($w, -min($last, count($w) - 1));
  return e(implode(' ', $w)) . ' <em>' . e(implode(' ', $tail)) . '</em>';
};
$gdImg = fn(string $f): string => asset('img/graphic/' . $f);

/* ---------------------------------------------------------------------
   TOOLS — [name, letters on the tile, tile colour, letter colour,
            what we make in it, sample work shown on the desk screen]
   --------------------------------------------------------------------- */
$gdTools = [
  'ps' => ['Photoshop', 'Ps', '#001e36', '#31a8ff', 'Photo retouching, compositing and social media creatives.', 'work-03.webp', 'bloom-salon-posts.psd'],
  'ai' => ['Illustrator', 'Ai', '#330000', '#ff9a00', 'Logos, icons and vector artwork that stay sharp at any size.', 'work-01.webp', 'chai-charcha-logo.ai'],
  'cdr' => ['CorelDRAW', 'Cdr', '#0d2b1f', '#4fd17a', 'Print and signage files for hoardings, standees and flex.', 'work-09.webp', 'food-fest-hoarding.cdr'],
  'id' => ['InDesign', 'Id', '#49021f', '#ff3366', 'Multi-page layouts like brochures, catalogues and menus.', 'work-07.webp', 'aarohan-brochure.indd'],
  'canva' => ['Canva', 'C', 'canva', '#ffffff', 'Editable templates your own team can update in-house.', 'work-04.webp', 'fit-fuel-carousel'],
  'figma' => ['Figma', '', '#1e1e1e', '#ffffff', 'UI/UX: website and app screens, wireframes and clickable prototypes.', 'work-11.webp', 'Fit Fuel — App'],
];
/* a tool's square app tile (Figma gets its five shapes, Canva a round badge) */
$gdTile = function (string $k, string $cls = 'gd-tile') use ($gdTools): string {
  [$name, $abbr, $bg, $fg] = $gdTools[$k];
  if ($k === 'figma') {
    return '<span class="' . e($cls) . ' t-figma" aria-hidden="true"><svg viewBox="0 0 38 57"><path fill="#f24e1e" d="M9.5 0h9.5v19H9.5a9.5 9.5 0 0 1 0-19z"/><path fill="#ff7262" d="M19 0h9.5a9.5 9.5 0 0 1 0 19H19z"/><path fill="#a259ff" d="M9.5 19H19v19H9.5a9.5 9.5 0 0 1 0-19z"/><circle fill="#1abcfe" cx="28.5" cy="28.5" r="9.5"/><path fill="#0acf83" d="M9.5 38H19v9.5a9.5 9.5 0 1 1-9.5-9.5z"/></svg></span>';
  }
  $style = $bg === 'canva' ? '' : ' style="--tb:' . e($bg) . ';--tf:' . e($fg) . '"';
  return '<span class="' . e($cls) . ' t-' . e($k) . '"' . $style . ' aria-hidden="true">' . e($abbr) . '</span>';
};

/* ---------------------------------------------------------------------
   01 · OUR WORK — folders in the phone and the projects on the wall.
   Folders: key => [name, colour]
   Work:    [image in assets/img/graphic/, project name, folder, what it is]
   These are SAMPLE projects (made-up brands). Swap in your own work.
   --------------------------------------------------------------------- */
$gdFolders = [
  'brand' => ['Branding', '#ff8ccf'],
  'social' => ['Social Media', '#8b7bff'],
  'ads' => ['Ad Creatives', '#ffd23f'],
  'print' => ['Print', '#ff8a5b'],
  'outdoor' => ['Outdoor & Events', '#d4f36b'],
  'uiux' => ['UI/UX', '#7fd6ff'],
];
$gdWork = [
  ['work-01.webp', 'Chai Charcha', 'brand', 'Logo, colours & stationery'],
  ['work-02.webp', 'Nirvana Yoga', 'brand', 'Logo & stationery'],
  ['work-03.webp', 'Bloom Salon', 'social', 'Instagram posts'],
  ['work-04.webp', 'Fit Fuel', 'social', 'Instagram carousel'],
  ['work-05.webp', 'Urban Threads', 'ads', 'Sale ads · 3 variations'],
  ['work-06.webp', 'Spice Route', 'ads', 'Festive campaign'],
  ['work-07.webp', 'Aarohan Public School', 'print', 'Tri-fold brochure'],
  ['work-08.webp', 'Chai Charcha', 'print', 'Menu & table tent'],
  ['work-09.webp', 'Panchkula Food Fest', 'outdoor', '40×20 ft hoarding'],
  ['work-10.webp', 'Tricity Tech Summit', 'outdoor', 'Stage backdrop & standees'],
  ['work-11.webp', 'Fit Fuel', 'uiux', 'App screens'],
  ['work-12.webp', 'Nest Homes', 'uiux', 'Website landing page'],
];
$gdCount = [];
foreach ($gdWork as $w)
  $gdCount[$w[2]] = ($gdCount[$w[2]] ?? 0) + 1;
$gdFirst = [];                                         // first wall card of each folder
foreach ($gdWork as $i => $w)
  if (!isset($gdFirst[$w[2]]))
    $gdFirst[$w[2]] = $i;

/* the three steps beside the phone [title, lit word, line] */
$gdSteps = [
  ['Every project,', 'in its folder.', 'Branding, social media, ads, print, outdoor and UI/UX — sorted the way you would look for them.'],
  ['Open a folder,', 'see the work.', 'Each folder holds the brands we designed for, from the logo to the last standee.'],
  ['Now step', 'inside.', 'Keep scrolling. The work is waiting on the other side of the screen.'],
];

/* ---------------------------------------------------------------------
   03 · SERVICES — the five services in services-data.php plus UI/UX,
   each shown as a colour swatch: [colour, swatch code, picture, tools]
   --------------------------------------------------------------------- */
$gdOffers = $s['offers'];
$gdOffers[] = ['UI/UX Design', 'Website and app screens, wireframes and clickable prototypes, designed in Figma.'];
$gdSwatch = [
  ['#ff8ccf', '01-PK', 'social', ['ps', 'canva']],
  ['#ffd23f', '02-SN', 'ads', ['ps', 'ai']],
  ['#8b7bff', '03-VL', 'logo', ['ai']],
  ['#ff8a5b', '04-CR', 'print', ['id', 'cdr']],
  ['#d4f36b', '05-LM', 'outdoor', ['cdr', 'ps']],
  ['#7fd6ff', '06-SK', 'uiux', ['figma']],
];

/* ---------------------------------------------------------------------
   02 · PROBLEM — one brand, four pieces that don't match. Each problem
   in services-data.php gets one piece: [piece, label when fixed]
   --------------------------------------------------------------------- */
$gdPieces = [
  ['post', 'Same look everywhere'],
  ['ad', 'Made to stop the scroll'],
  ['card', 'One logo, one palette'],
  ['print', 'Print-ready, with bleed'],
];

/* ---------------------------------------------------------------------
   05 · WHY — each reason is a layer on the artboard [layer name, part]
   --------------------------------------------------------------------- */
$gdLayers = [
  ['Artwork', 'art'],
  ['Brand rules', 'brand'],
  ['Print-ready', 'print'],
  ['Approved', 'ok'],
];

/* FAQ: the ones in services-data.php plus two about tools and files */
$gdFaqs = array_merge($s['faqs'], [
  ['Which design software do you use?', 'Photoshop, Illustrator, CorelDRAW, InDesign, Canva and Figma — each job is made in the tool that suits it, such as Illustrator for logos, InDesign for brochures and Figma for website and app screens.'],
  ['Will I get the source files?', 'Yes. Along with the final JPG, PNG or PDF files, the editable source files are shared as agreed in your quote.'],
]);
$page['schema'][1] = faq_schema($gdFaqs);

/* the H1 is split in two: the SEO line small on top, the promise big */
$gdH1 = $s['h1'];
$gdCut = stripos($gdH1, ' That ');
$gdH1a = $gdCut === false ? '' : substr($gdH1, 0, $gdCut);
$gdH1b = $gdCut === false ? $gdH1 : substr($gdH1, $gdCut + 1);
$gdHook = $s['hook'] ?? 'Your customers judge your brand by how it looks, long before they read a word.';

/* contact page with this service already picked in its form */
$gdQuote = page_url('contact') . '?service=' . rawurlencode($s['name']) . '#proposal';
$gdWa = whatsapp_link('Hi Hashtag Media, I want to know about ' . $s['name'] . '.');

/* what the 3D scene shows (graphic-3d.js draws it, our designer included):
   the tool icons round his head, and what the phone screen shows */
$gd3d = [
  'tools' => [],
  'images' => [],
  'folders' => [],
  'brand' => ['name' => $gdFolders['brand'][0], 'items' => []],
];
foreach ($gdTools as $k => [$tn, $ta, $tb, $tf])
  $gd3d['tools'][] = ['k' => $k, 'name' => $tn, 'abbr' => $ta, 'bg' => $tb, 'fg' => $tf];
foreach ($gdWork as $i => $w) {
  $gd3d['images'][] = $gdImg($w[0]);
  if ($w[2] === 'brand')
    $gd3d['brand']['items'][] = ['img' => $i, 'title' => $w[1], 'what' => $w[3]];
}
foreach ($gdFolders as $k => [$fname, $fcol]) {
  $th = [];
  foreach ($gdWork as $i => $w)
    if ($w[2] === $k && count($th) < 2)
      $th[] = $i;
  $gd3d['folders'][] = ['name' => $fname, 'color' => $fcol, 'count' => (int) ($gdCount[$k] ?? 0), 'thumbs' => $th];
}

require APP_ROOT . '/includes/header.php';
?>

<!-- =====================================================================
     THE STAGE — hero + our work. With WebGL, graphic.js pins it and our 3D
     designer (canvas) plays the whole story; otherwise the hero and the
     phone below simply work as they are.
     ===================================================================== -->
<div class="gd-stage" data-stage data-three="<?= e(asset('vendor/three/three.min.js')) ?>"
  data-gd3d="<?= e(asset('js/graphic-3d.js')) ?>">
  <script>(function (d) { try { var c = document.createElement('canvas'); if (!matchMedia('(prefers-reduced-motion: reduce)').matches && innerHeight >= 480 && (c.getContext('webgl2') || c.getContext('webgl'))) d.classList.add('gd-3dwait'); } catch (e) { } })(document.documentElement);</script>
  <script type="application/json"
    data-gd3d-data><?= json_encode($gd3d, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>
  <div class="gd-stage-bg" aria-hidden="true"><i class="b1"></i><i class="b2"></i></div>
  <canvas class="gd-cv" data-3d aria-hidden="true"></canvas>

  <!-- =====================================================================
     HERO — the headline and the quote button on the left, our designer
     on the right with the tools he works in going round his head
     (graphic.js).
     ===================================================================== -->
  <section class="gd-hero" data-tone="ink" data-hero>
    <div class="gd-hero-bg" aria-hidden="true"><i class="b1"></i><i class="b2"></i></div>

    <!-- our designer; the tools he works in go round his head (decorative) -->
    <div class="gd-orbit" data-orbit aria-hidden="true">
      <svg class="gd-man" viewBox="0 0 1312 1199" width="1312" height="1199" focusable="false">
        <g stroke="#211b36" stroke-width="10" stroke-linejoin="round" stroke-linecap="round">
          <path
            d="M395 1199V870C395 745 440 690 540 668C600 656 650 652 720 652S840 656 900 668C1000 690 1045 745 1045 870V1199Z"
            fill="#5b3cf2" />
          <path d="M900 668C1000 690 1045 745 1045 870V1199H930C950 1060 960 900 940 760Z" fill="#4a2fd6"
            stroke="none" />
          <path d="M478 760C462 880 456 1040 462 1199M962 760C978 880 984 1040 978 1199" fill="none" stroke-width="8" />
          <path d="M640 548H800V672H640Z" fill="#f2ad80" />
          <path d="M640 548H800V600C760 616 690 616 640 600Z" fill="#d98e62" stroke="none" />
          <ellipse cx="720" cy="668" rx="156" ry="44" fill="#5b3cf2" />
          <ellipse cx="720" cy="676" rx="86" ry="20" fill="#3d24c4" stroke="none" />
          <path d="M670 700V846M770 700V846" fill="none" stroke="#f4efe6" stroke-width="10" />
          <path d="M670 846V872M770 846V872" fill="none" stroke="#d4f36b" stroke-width="16" />
          <ellipse cx="482" cy="322" rx="42" ry="66" fill="#f2ad80" />
          <ellipse cx="958" cy="322" rx="42" ry="66" fill="#f2ad80" />
          <path d="M480 300C480 150 590 72 720 72S960 150 960 300C960 452 858 592 720 592S480 452 480 300Z"
            fill="#f8bb8f" />
          <path
            d="M905 200C950 250 962 300 960 330C952 470 860 590 720 592C820 560 900 470 912 340C918 280 914 240 905 200Z"
            fill="#e8a074" stroke="none" />
          <path
            d="M470 338C452 168 568 42 722 42C880 42 990 160 972 338C956 312 940 280 934 246C900 248 878 214 872 196C840 222 790 216 770 186C738 214 690 214 664 186C640 216 592 222 566 196C556 226 530 246 506 244C498 280 484 312 470 338Z"
            fill="#2a2140" />
          <path d="M478 248C474 282 476 316 484 346L512 330C506 300 506 270 512 242Z" fill="#2a2140" />
          <path d="M962 248C966 282 964 316 956 346L928 330C934 300 934 270 928 242Z" fill="#2a2140" />
          <path d="M640 70C690 30 790 30 830 74C800 64 740 70 700 96C686 84 664 76 640 70Z" fill="#2a2140" />
          <path d="M598 262L668 254M772 254L842 262" fill="none" stroke-width="14" />
          <ellipse cx="637" cy="334" rx="24" ry="36" fill="#211b36" stroke="none" />
          <ellipse cx="803" cy="334" rx="24" ry="36" fill="#211b36" stroke="none" />
          <circle cx="646" cy="320" r="8" fill="#fff" stroke="none" />
          <circle cx="812" cy="320" r="8" fill="#fff" stroke="none" />
          <ellipse cx="580" cy="402" rx="38" ry="24" fill="#ff8ccf" opacity=".45" stroke="none" />
          <ellipse cx="860" cy="402" rx="38" ry="24" fill="#ff8ccf" opacity=".45" stroke="none" />
          <ellipse cx="720" cy="372" rx="22" ry="19" fill="#f8bb8f" stroke-width="7" />
          <path d="M684 424Q720 462 756 424" fill="none" stroke-width="12" />
        </g>
      </svg>
      <?php foreach ($gdTools as $k => $t): ?>
        <span class="gd-ob"><?= $gdTile($k, 'gd-tile') ?></span>
      <?php endforeach; ?>
      <i class="gd-oring"></i>
    </div>

    <div class="container gd-hero-in">
      <div class="gd-hero-copy">
        <div data-hin><?= breadcrumbs($crumbs) ?></div>
        <h1 class="gd-h1">
          <?php if ($gdH1a !== ''): ?><span class="gd-h1-k" data-hin><?= e($gdH1a) ?></span><?php endif; ?>
          <span class="gd-h1-b"><?php
          $w = preg_split('/\s+/', trim($gdH1b));
          $tail = array_splice($w, -2);
          echo '<span class="ln"><span>' . e(implode(' ', $w)) . '</span></span> <span class="ln lit"><span><em>' . e(implode(' ', $tail)) . '.</em></span></span>';
          ?></span>
        </h1>
        <p class="gd-hook" data-hin><?= e($gdHook) ?></p>
        <div class="gd-hero-row" data-hin>
          <a class="gd-launch magnetic" href="<?= e($gdQuote) ?>"><?= e($s['cta']) ?>
            <span><?= icon('arrow-right', 'ic ic-sm') ?></span></a>
          <a class="gd-btn line" href="#work"><?= $gdIc('folder', 'ic ic-sm') ?> See our work</a>
          <?php if (config('rating')): ?>
            <a class="gd-rate" href="<?= e(config('google_reviews_url')) ?>" target="_blank" rel="noopener"><span
                class="gd-stars"><?= str_repeat(icon('star', 'ic ic-xs'), 5) ?></span><b><?= e(config('rating')) ?>/5</b>
              · <?= (int) config('reviews_count') ?>+ Google reviews</a>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <p class="gd-note" data-hin><i>✶</i> Sample designs · made-up brands</p>
  </section>

  <!-- =====================================================================
     01 · OUR WORK — a phone with the work in folders. Scrolling walks
     through three steps, then steps into the screen: the work stands on
     a curved wall that turns as you scroll (graphic.js). Without JS, with
     reduced motion or on very short screens, the phone and a plain grid
     of the work simply sit one under the other.
     ===================================================================== -->
  <div class="gd-pwrap" data-pwrap>
    <section class="gd-ph" id="work" data-tone="ink" data-ph data-step="0">
      <div class="gd-ph-bg" aria-hidden="true"></div>
      <div class="container gd-ph-in">
        <div class="gd-ph-copy" data-pfade>
          <?= $gdKick('01', 'our work', 'lime') ?>
          <ol class="gd-steps">
            <?php foreach ($gdSteps as $i => [$a, $b, $p]): ?>
              <li class="gd-step<?= $i === 0 ? ' on' : '' ?>" data-st="<?= $i ?>">
                <span class="gd-step-n">Step <?= sprintf('%02d', $i + 1) ?></span>
                <h2 class="gd-h2 light"><?= e($a) ?> <em><?= e($b) ?></em></h2>
                <p><?= e($p) ?></p>
              </li>
            <?php endforeach; ?>
          </ol>
          <div class="gd-step-nav" aria-hidden="true"><?php foreach ($gdSteps as $i => $st): ?><i
                class="<?= $i === 0 ? 'on' : '' ?>"><?= sprintf('%02d', $i + 1) ?></i><?php endforeach; ?></div>
        </div>

        <div class="gd-ph-stage">
          <!-- the phone (decorative: the same work is listed on the wall below) -->
          <div class="gd-phone" data-phone aria-hidden="true">
            <div class="gd-phone-scr" data-pscr>
              <div class="gd-ps-bar"><b>9:41</b><span><i></i><i></i><i></i></span></div>

              <!-- view 1 · the folders -->
              <div class="gd-pv gd-pv1">
                <p class="gd-pv-k">Hashtag Studio</p>
                <p class="gd-pv-t">Our work</p>
                <p class="gd-pv-s"><?= icon('search', 'ic') ?> Search a project</p>
                <div class="gd-fold-grid">
                  <?php foreach ($gdFolders as $k => [$fname, $fcol]):
                    $thumbs = array_values(array_filter($gdWork, fn($w) => $w[2] === $k)); ?>
                    <div class="gd-fold<?= $k === 'brand' ? ' pick' : '' ?>" style="--fc:<?= e($fcol) ?>">
                      <span class="gd-fold-ic">
                        <?php foreach (array_slice($thumbs, 0, 2) as $j => $t): ?><img src="<?= e($gdImg($t[0])) ?>"
                            alt="" class="p<?= $j ?>" decoding="async"><?php endforeach; ?>
                        <i class="gd-fold-front"></i>
                      </span>
                      <b><?= e($fname) ?></b><small><?= (int) ($gdCount[$k] ?? 0) ?> projects</small>
                    </div>
                  <?php endforeach; ?>
                </div>
              </div>

              <!-- view 2 · the Branding folder, open -->
              <div class="gd-pv gd-pv2">
                <p class="gd-pv-back">‹ Our work</p>
                <p class="gd-pv-t"><?= e($gdFolders['brand'][0]) ?></p>
                <?php foreach (array_filter($gdWork, fn($w) => $w[2] === 'brand') as $t): ?>
                  <div class="gd-pv-item"><img src="<?= e($gdImg($t[0])) ?>" alt=""
                      decoding="async"><b><?= e($t[1]) ?></b><small><?= e($t[3]) ?></small></div>
                <?php endforeach; ?>
              </div>

              <!-- view 3 · the doorway: the same dark floor as the wall inside -->
              <div class="gd-pv gd-pv3"><i class="gd-pv3-floor"></i>
                <p>Our work<small>Scroll to step inside</small></p>
              </div>
            </div>
            <i class="gd-phone-btn"></i>
            <!-- his hand holding the phone (lets go on step 3) -->
            <svg class="gd-hand" viewBox="0 0 220 260" data-hand aria-hidden="true">
              <defs>
                <mask id="gdHandCut" maskUnits="userSpaceOnUse" x="-20" y="-120" width="260" height="400">
                  <rect x="-20" y="-120" width="260" height="400" fill="#fff" />
                  <rect x="50" y="-110" width="100" height="212" rx="17" fill="#000" />
                </mask>
                <g id="gdh-back">
                  <path
                    d="M58 30C54 74 58 112 82 134C100 150 128 156 158 148C178 140 190 118 190 94C190 72 176 50 156 36Z" />
                  <path d="M96 140C124 160 158 160 180 136L240 212V262H178Z" />
                  <path d="M62 8H50C41 8 36 15 36 22C36 30 42 35 50 35H62Z" />
                  <path d="M62 35H48C39 35 34 42 34 50C34 58 40 63 48 63H62Z" />
                  <path d="M62 63H51C42 63 37 70 37 78C37 86 43 91 51 91H62Z" />
                </g>
                <path id="gdh-thumb"
                  d="M188 112C182 92 166 70 148 54C140 47 130 48 128 57C126 65 132 71 138 77C148 89 154 104 156 122Z" />
              </defs>
              <!-- outline pass, then fill pass: the shapes melt into one hand -->
              <use href="#gdh-back" class="hd-o" mask="url(#gdHandCut)" />
              <use href="#gdh-thumb" class="hd-o" />
              <use href="#gdh-back" class="hd-f" mask="url(#gdHandCut)" />
              <use href="#gdh-thumb" class="hd-f" />
              <g mask="url(#gdHandCut)">
                <path class="hd-crease" d="M45 16q-3 6 0 12M43 43q-3 6 0 12M46 71q-3 6 0 12M62 35H50M62 63H50" />
              </g>
              <path class="hd-nail" d="M133 52C130 55 130 61 134 64L141 57C139 53 136 51 133 52Z" />
              <path class="hd-crease" d="M150 84q7-2 11-8" />
              <!-- hoodie sleeve -->
              <path class="hd-sleeve"
                d="M165 262C190 246 220 226 244 208C262 234 280 260 294 278C270 298 242 318 214 334C196 310 180 286 165 262Z" />
              <path class="hd-cuff" d="M154 250C180 236 210 216 234 194L246 210C222 230 192 252 166 268Z" />
            </svg>
          </div>
        </div>
      </div>
    </section>

    <section class="gd-gal" data-tone="ink" data-gal aria-labelledby="gd-gal-t">
      <div class="gd-floor" aria-hidden="true" data-floor></div>
      <div class="gd-gal-top">
        <h2 class="gd-gal-t" id="gd-gal-t">Work we’ve <em>designed.</em></h2>
        <p class="gd-gal-note">Sample projects · made-up brands</p>
      </div>
      <div class="gd-drum-wrap" data-dwrap>
        <ul class="gd-drum" data-drum>
          <?php foreach ($gdWork as $i => [$img, $title, $fold, $what]): ?>
            <li class="gd-card" data-card="<?= $i ?>" data-fold="<?= e($fold) ?>"
              style="--fc:<?= e($gdFolders[$fold][1]) ?>">
              <button type="button" class="gd-card-in" data-open="<?= $i ?>"
                aria-label="<?= e($title . ' — ' . $what . ', open larger') ?>">
                <img src="<?= e($gdImg($img)) ?>" alt="<?= e($title . ' — ' . $what . ' (sample design)') ?>" width="1000"
                  height="625" loading="lazy" decoding="async">
                <span class="gd-card-cap"><small><?= e($gdFolders[$fold][0]) ?></small><b><?= e($title) ?></b></span>
                <span class="gd-card-go"><?= icon('arrow-up-right', 'ic ic-sm') ?></span>
              </button>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
      <div class="gd-gal-foot">
        <div class="gd-filters" role="group" aria-label="Jump to a folder">
          <?php foreach ($gdFolders as $k => [$fname, $fcol]): ?>
            <button type="button" class="gd-fbtn" data-jump="<?= (int) $gdFirst[$k] ?>"
              style="--fc:<?= e($fcol) ?>"><i></i><?= e($fname) ?></button>
          <?php endforeach; ?>
        </div>
        <p class="gd-count" aria-hidden="true"><b data-cnum>01</b> / <?= sprintf('%02d', count($gdWork)) ?><span
            data-cname><?= e($gdWork[0][1]) ?></span></p>
      </div>
    </section>
  </div>
  <!-- where you are in the story (3D only) -->
  <ol class="gd-prog" aria-hidden="true">
    <li class="on"></li>
    <li></li>
    <li></li>
    <li></li>
    <li></li>
  </ol>
</div>

<!-- larger view of a project -->
<dialog class="gd-lb" data-lb aria-label="Project preview">
  <button type="button" class="gd-lb-x" data-lbx aria-label="Close"><?= icon('x', 'ic') ?></button>
  <img src="" alt="" data-lbimg>
  <p class="gd-lb-cap"><small data-lbfold></small><b data-lbtitle></b><span data-lbwhat></span></p>
  <div class="gd-lb-nav"><button type="button" data-lbp
      aria-label="Previous project"><?= icon('arrow-left', 'ic') ?></button><button type="button" data-lbn
      aria-label="Next project"><?= icon('arrow-right', 'ic') ?></button></div>
</dialog>

<!-- =====================================================================
     02 · THE PROBLEM — one brand, four pieces that look like four
     companies. When the board comes into view they snap into one brand,
     one problem at a time (graphic.js). The switch flips them back.
     ===================================================================== -->
<section class="gd-prob" data-tone="paper" data-prob>
  <div class="container gd-prob-grid">
    <div class="gd-prob-side">
      <?= $gdKick('02', 'the problem') ?>
      <h2 class="gd-h2"><?= $gdHead($s['problem_title'], 2) ?></h2>
      <ol class="gd-plist">
        <?php foreach ($s['problems'] as $i => $p): ?>
          <li data-pl="<?= $i ?>"><span class="gd-pl-n"><?= sprintf('%02d', $i + 1) ?></span><span
              class="gd-pl-t"><?= e($p) ?><small><?= icon('check', 'ic') ?>
                <?= e($gdPieces[$i][1] ?? 'Fixed') ?></small></span></li>
        <?php endforeach; ?>
      </ol>
    </div>

    <div class="gd-board is-fixed" data-board>
      <div class="gd-board-bar">
        <span class="gd-dots" aria-hidden="true"><i></i><i></i><i></i></span>
        <b>chai-charcha · all designs</b>
        <button type="button" class="gd-switch" data-switch aria-pressed="true"><span class="a">Mixed</span><i
            aria-hidden="true"></i><span class="b">On brand</span></button>
      </div>
      <div class="gd-board-in" aria-hidden="true">
        <!-- 1 · social post -->
        <div class="gd-pc pc-post ok" data-pc="0">
          <span class="lg"><i></i><b>Chai Charcha</b></span>
          <p class="hd"><span>Monsoon</span> <em>specials</em></p>
          <p class="pf">Kulhad chai + pakode</p>
        </div>
        <!-- 2 · ad -->
        <div class="gd-pc pc-ad ok" data-pc="1">
          <p class="hd">2 chai<br><em>free</em></p>
          <p class="sb">with any snack · this week</p>
          <span class="bt">Order now</span>
          <span class="lg"><i></i></span>
        </div>
        <!-- 3 · visiting card -->
        <div class="gd-pc pc-card ok" data-pc="2">
          <span class="lg"><i></i><b>Chai Charcha</b></span>
          <p class="nm">Aman Verma<small>Founder</small></p>
          <p class="sw"><i></i><i></i><i></i><i></i></p>
        </div>
        <!-- 4 · print: menu with bleed -->
        <div class="gd-pc pc-print ok" data-pc="3">
          <span class="lg"><i></i><b>Menu</b></span>
          <p class="ln"><span>Masala chai</span><span>₹40</span></p>
          <p class="ln"><span>Bun maska</span><span>₹50</span></p>
          <p class="ln"><span>Samosa</span><span>₹40</span></p>
          <i class="crop c1"></i><i class="crop c2"></i><i class="crop c3"></i><i class="crop c4"></i>
          <span class="mode"><b class="rgb">RGB · 72 dpi</b><b class="cmyk">CMYK · 3 mm bleed</b></span>
        </div>
      </div>
      <p class="gd-board-note">Made-up brand · sample designs</p>
    </div>
  </div>
</section>

<!-- =====================================================================
     03 · SERVICES — six colour swatches, fanned out of one swatch book as
     you scroll (graphic.js); a plain grid without JS
     ===================================================================== -->
<section class="gd-svc" id="services" data-tone="ink" data-svc>
  <div class="container">
    <div class="gd-svc-head">
      <?= $gdKick('03', 'our services', 'lime') ?>
      <h2 class="gd-h2 light"><?= $gdHead($s['offer_title'], 1) ?></h2>
      <p class="gd-lede light"><?= e($s['short']) ?> Six services, one design team.</p>
    </div>
    <div class="gd-sws" data-sws>
      <?php foreach ($gdOffers as $i => [$name, $desc]):
        [$col, $code, $mi, $tools] = $gdSwatch[$i] ?? $gdSwatch[0]; ?>
        <article class="gd-sw" data-sw style="--c:<?= e($col) ?>;--i:<?= $i ?>">
          <div class="gd-sw-top" aria-hidden="true">
            <div class="gd-mi mi-<?= e($mi) ?>">
              <?php if ($mi === 'social'): ?><span class="p"><i class="im"></i><i class="l1"></i><i class="l2"></i><i
                    class="hr">♥</i></span><span class="p b"><i class="im"></i><i class="l1"></i></span>
              <?php elseif ($mi === 'ads'): ?><span class="ad a"><b>40%</b><i>OFF</i></span><span
                  class="ad b"><b>40%</b><i>OFF</i></span><span class="ab">A</span><span class="ab two">B</span>
              <?php elseif ($mi === 'logo'): ?><span class="lg"><i class="g1"></i><i class="g2"></i><i
                    class="mk">#</i></span><span class="pal"><i></i><i></i><i></i></span>
              <?php elseif ($mi === 'print'): ?><span class="tf"><i></i><i></i><i></i></span>
              <?php elseif ($mi === 'outdoor'): ?><span class="bb"><i class="sc"></i><i class="po"></i><i
                    class="po r"></i></span><span class="sd"></span>
              <?php else: ?><span class="ph"><i class="h"></i><i class="r1"></i><i class="r2"></i><i
                    class="r3"></i></span><span class="cur"></span>
              <?php endif; ?>
            </div>
          </div>
          <div class="gd-sw-bot">
            <p class="gd-sw-code">HASHTAG<sup>®</sup> <?= e($code) ?></p>
            <h3><?= e($name) ?></h3>
            <p><?= e($desc) ?></p>
            <p class="gd-sw-tools">
              <?php foreach ($tools as $tk): ?><span><?= $gdTile($tk, 'gd-tile xs') ?><?= e($gdTools[$tk][0]) ?></span><?php endforeach; ?>
            </p>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- =====================================================================
     04 · TOOLS — a designer's desk: a cutting mat, a retro computer that
     opens each tool's window, and the list beside it (plays on its own
     until someone picks a tool)
     ===================================================================== -->
<section class="gd-tools" id="tools" data-tone="paper" data-tools>
  <div class="container">
    <div class="gd-tools-head">
      <?= $gdKick('04', 'our tools') ?>
      <h2 class="gd-h2">Tools we <em>design in.</em></h2>
      <p class="gd-lede">Every job goes into the tool made for it, so files come out right the first time — sharp logos,
        print-ready brochures and screens your developer can build from.</p>
    </div>
    <div class="gd-desk">
      <div class="gd-mat" aria-hidden="true"><i class="gd-mat-rule t"></i><i class="gd-mat-rule l"></i></div>

      <div class="gd-pc-wrap" aria-hidden="true">
        <div class="gd-mac">
          <div class="gd-mac-scr">
            <div class="gd-os-bar"><b>#</b><span>File</span><span>Edit</span><span>View</span><span class="r"
                data-clock>9:41</span></div>
            <div class="gd-os-icons">
              <?php foreach ($gdTools as $k => $t): ?><span class="gd-os-ic"
                  data-osi="<?= e($k) ?>"><?= $gdTile($k, 'gd-tile') ?><small><?= e($t[0]) ?></small></span><?php endforeach; ?>
            </div>
            <?php foreach ($gdTools as $k => $t): ?>
              <div class="gd-os-win<?= $k === 'ps' ? ' on' : '' ?>" data-win="<?= e($k) ?>">
                <p class="gd-os-wbar"><i></i><b><?= e($t[0]) ?> — <?= e($t[6]) ?></b></p>
                <div class="gd-os-wbody t-<?= e($k) ?>"><img src="<?= e($gdImg($t[5])) ?>" alt="" loading="lazy"
                    decoding="async"><span class="ov"></span></div>
              </div>
            <?php endforeach; ?>
            <span class="gd-os-cur" data-cur></span>
          </div>
          <div class="gd-mac-chin"><i class="gd-mac-logo">#</i><i class="gd-mac-slot"></i></div>
        </div>
        <div class="gd-kb"><?php for ($r = 0; $r < 4; $r++): ?><i></i><?php endfor; ?><b></b></div>
        <span class="gd-mouse"></span>
        <span class="gd-pencil"></span>
        <span class="gd-swatchbook"><i></i><i></i><i></i><i></i></span>
      </div>

      <div class="gd-tlist" role="tablist" aria-label="Design tools">
        <?php $ti = 0;
        foreach ($gdTools as $k => $t): ?>
          <button type="button" class="gd-tbtn<?= $ti === 0 ? ' on' : '' ?>" role="tab" id="gd-tab-<?= e($k) ?>"
            aria-selected="<?= $ti === 0 ? 'true' : 'false' ?>" tabindex="<?= $ti === 0 ? '0' : '-1' ?>"
            data-tool="<?= e($k) ?>">
            <?= $gdTile($k, 'gd-tile') ?>
            <span><b><?= e($t[0]) ?><?= $k === 'figma' ? ' · UI/UX' : '' ?></b><small><?= e($t[4]) ?></small></span>
            <i class="gd-tbar"><i></i></i>
          </button>
          <?php $ti++; endforeach; ?>
      </div>
    </div>
  </div>
</section>

<!-- =====================================================================
     05 · WHY US — a layers panel: each reason is a layer that switches on
     as it scrolls into view and builds the poster (graphic.js). The eye
     buttons switch layers on and off.
     ===================================================================== -->
<section class="gd-why" data-tone="ink" data-why>
  <div class="container gd-why-grid">
    <div class="gd-art-wrap">
      <div class="gd-art" data-art aria-hidden="true">
        <div class="ly ly-art">
          <img src="<?= e(asset('img/work/w12.webp')) ?>" alt="" loading="lazy" decoding="async">
          <p class="pk">Spice Route · Zirakpur</p>
          <p class="pt">Diwali<br>Feast</p>
          <p class="pb">Reserve a table</p>
        </div>
        <div class="ly ly-brand"><i class="g gv"></i><i class="g gh"></i><i class="g gv2"></i><span
            class="lg">SR</span><span class="bar"><i></i><i></i><i></i></span></div>
        <div class="ly ly-print"><i class="bl"></i><i class="cm a"></i><i class="cm b"></i><i class="cm c"></i><i
            class="cm d"></i><span class="tg">CMYK · 300 dpi · 3 mm bleed</span></div>
        <div class="ly ly-ok"><span class="stamp"><?= icon('check', 'ic') ?> Round 2 · Approved</span></div>
      </div>
      <p class="gd-art-cap">spice-route-poster.psd · sample</p>
    </div>
    <div class="gd-why-side">
      <?= $gdKick('05', 'why hashtag', 'lime') ?>
      <h2 class="gd-h2 light"><?= $gdHead($s['why_title'], 2) ?></h2>
      <div class="gd-layers">
        <p class="gd-layers-bar"><?= icon('layers', 'ic ic-sm') ?> Layers <span>4</span></p>
        <ul>
          <?php foreach ($s['why'] as $i => $w):
            [$lname, $lpart] = $gdLayers[$i] ?? ['Layer', 'art']; ?>
            <li class="gd-ly on" data-ly="<?= e($lpart) ?>">
              <button type="button" class="gd-eye" aria-pressed="true"
                aria-label="Show or hide the <?= e($lname) ?> layer"><?= icon('eye', 'ic ic-sm eo') ?><?= $gdIc('eye-off', 'ic ic-sm ec') ?></button>
              <span class="gd-ly-th th-<?= e($lpart) ?>" aria-hidden="true"></span>
              <span class="gd-ly-t"><b><?= e($lname) ?></b><?= e($w) ?></span>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  </div>
</section>

<div class="gd-faq" data-tone="paper"><?= faq_block($gdFaqs) ?></div>

<!-- =====================================================================
     06 · LET'S TALK — opens the contact page with this service picked
     ===================================================================== -->
<section class="gd-cta" id="enquire" data-tone="ink">
  <div class="container gd-cta-box">
    <span class="gd-cta-bg" aria-hidden="true">#ONBRAND</span>
    <?= $gdKick('06', 'let’s talk', 'lime') ?>
    <h2 class="gd-h2 light">Let’s make your brand <em>look like one.</em></h2>
    <p class="gd-cta-lead">Tell us what you need — posts, a logo, a brochure or a hoarding. We’ll send a quote and a
      timeline before any work starts.</p>
    <ul class="gd-cta-pts">
      <li><?= icon('check-circle', 'ic ic-sm') ?> Social &amp; ad creatives</li>
      <li><?= icon('check-circle', 'ic ic-sm') ?> Logo &amp; brand identity</li>
      <li><?= icon('check-circle', 'ic ic-sm') ?> Print-ready files</li>
      <li><?= icon('check-circle', 'ic ic-sm') ?> Clear revision rounds</li>
    </ul>
    <div class="gd-cta-btns">
      <a class="gd-btn lime magnetic" href="<?= e($gdQuote) ?>"><?= e($s['cta']) ?>
        <?= icon('arrow-right', 'ic ic-sm') ?></a>
      <?php if ($gdWa): ?>
        <a class="gd-btn line" href="<?= e($gdWa) ?>" target="_blank" rel="noopener"><?= icon('whatsapp', 'ic ic-sm') ?>
          Chat on WhatsApp</a>
      <?php else: ?>
        <a class="gd-btn line" href="#work"><?= $gdIc('folder', 'ic ic-sm') ?> See our work</a>
      <?php endif; ?>
    </div>
    <?php if (config('phone')): ?>
      <p class="gd-cta-note">Rather talk? Call <a href="<?= e(tel_link()) ?>"><?= e(config('phone')) ?></a> · we reply
        within one working day</p>
    <?php else: ?>
      <p class="gd-cta-note">We reply within one working day</p>
    <?php endif; ?>
  </div>
</section>

<?php if ($related): ?>
  <section class="gd-rel" data-tone="ink">
    <div class="container">
      <?= $gdKick('07', 'related', 'lime') ?>
      <h2 class="gd-h2 light">More from our <em><?= e(strtolower($team['name'])) ?> team.</em></h2>
      <div class="svc-grid"><?php foreach ($related as $k => $r)
        echo svc_card($k, $r); ?></div>
    </div>
  </section>
<?php endif; ?>

<?php require APP_ROOT . '/includes/footer.php'; ?>