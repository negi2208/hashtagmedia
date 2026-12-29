<?php
/* =====================================================================
   SEO SERVICES — custom service page (loaded from service.php)
   Same colours / fonts as the other service pages (Anton + Instrument
   Serif · cream · purple-black · violet · pink · lime · sun), dark on top.
   The hero is a headline with a Google search bar under it; scrolling
   zooms into the search button, which grows into the whole screen and
   opens on the services. A few "developer" touches, like the website
   page: the ~/panchkula $ prompt, window bars, an audit console, a
   status bar and a keycap tool pad.
   Text comes from includes/services-data.php ('seo-services').
   Styles: assets/css/seo.css   ·   Animation: assets/js/seo.js

   Search results, rankings and tool screens on this page are SAMPLES /
   illustrations that show how things look — not client results.
   ===================================================================== */

/* Small icons used only on this page (Lucide-style, ISC licence) */
$soIcons = [
    'alert' => '<path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3"/><path d="M12 9v4M12 17h.01"/>',
    'lock' => '<rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>',
    'scan' => '<path d="M3 7V5a2 2 0 0 1 2-2h2M17 3h2a2 2 0 0 1 2 2v2M21 17v2a2 2 0 0 1-2 2h-2M7 21H5a2 2 0 0 1-2-2v-2"/><path d="M7 12h10"/>',
    'navig' => '<path d="M3 11 22 2l-9 19-2-8-8-2z"/>',
    'mic' => '<path d="M12 2a3 3 0 0 0-3 3v7a3 3 0 0 0 6 0V5a3 3 0 0 0-3-3Z"/><path d="M19 10v2a7 7 0 0 1-14 0v-2M12 19v3"/>',
    'chart' => '<path d="M3 3v16a2 2 0 0 0 2 2h16"/><path d="M18 17V9M13 17V5M8 17v-3"/>',
    'link' => '<path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>',
];
$soIc = function (string $n, string $c = 'ic') use ($soIcons): string {
    if (!isset($soIcons[$n]))
        return icon($n, $c);   // fall back to the site-wide icon set
    return '<svg class="' . e($c) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $soIcons[$n] . '</svg>';
};
/* the Google "G" (drawn here, so no external files) */
$soG = '<svg class="so-gl" viewBox="0 0 48 48" aria-hidden="true"><path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/><path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/><path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/><path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/></svg>';
/* section kicker: #01  the problem */
$soKick = fn(string $n, string $label, string $cls = ''): string =>
    '<p class="so-kick ' . e($cls) . '"><b>#' . e($n) . '</b><span>' . e($label) . '</span></p>';
/* heading with its last words lit: "Why your website isn’t showing up <em>on Google</em>" */
$soHead = function (string $t, int $last = 2): string {
    $w = preg_split('/\s+/', trim($t));
    $tail = array_splice($w, -min($last, count($w) - 1));
    return e(implode(' ', $w)) . ' <em>' . e(implode(' ', $tail)) . '</em>';
};
/* window bar with three dots */
$soDots = '<span class="so-dots" aria-hidden="true"><i></i><i></i><i></i></span>';

/* the H1 is split in two: the SEO line on top (after the prompt), the promise big */
$soH1 = $s['h1'];
$soCut = stripos($soH1, ' Rank ');
$soH1a = $soCut === false ? '' : substr($soH1, 0, $soCut);
$soH1b = $soCut === false ? $soH1 : substr($soH1, $soCut + 1);

/* ---------------------------------------------------------------------
   HERO · the search bar types these (sample searches; seo.js loops them)
   --------------------------------------------------------------------- */
$soHq = ['interior designer in panchkula', 'physiotherapist in mohali', 'best cafe in chandigarh', 'seo services in panchkula'];

/* ---------------------------------------------------------------------
   02 · PROBLEM — each point as an audit command + what it returns
   [command, result, colour (red|amber)]
   --------------------------------------------------------------------- */
$soChecks = [
    ['search "your services" --site yourbrand.in', 'Not in top 100', 'red'],
    ['compare yourbrand.in competitor.in', 'Outranked', 'red'],
    ['keywords --that-bring-customers', 'No data', 'amber'],
    ['gbp status --google-maps', 'Outdated', 'amber'],
];

/* ---------------------------------------------------------------------
   01 · SERVICES — where each service shows up on Google [label, icon],
   and a small animated picture for each card (in the same order as
   'offers' in services-data.php). Sample searches and sites only.
   --------------------------------------------------------------------- */
$soWhere = [
    ['the search bar', 'search'],
    ['your title & description', 'edit'],
    ['speed, mobile & indexing', 'zap'],
    ['the map pack', 'pin'],
    ['sitelinks & articles', 'file'],
    ['AI answers', 'sparkles'],
];
$soVis = function (int $i) use ($soIc): string {
    $ok = '<i class="ok">' . icon('check', 'ic') . '</i>';
    switch ($i) {
        case 0:   /* keyword research — the search box suggests, we pick */
            $rows = '';
            foreach ([['in panchkula', 'Local', 'pick'], ['near me', 'Local', ''], ['cost for 3bhk', 'Research', '']] as [$k, $t, $c]) {
                $rows .= '<li class="' . $c . '">' . icon('search', 'ic') . '<span>interior designer <b>' . e($k) . '</b></span><em>' . e($t) . '</em></li>';
            }
            return '<div class="so-v-sb">' . icon('search', 'ic') . '<span>interior designer<i class="so-caret"></i></span></div><ul class="so-v-sg">' . $rows . '</ul>';
        case 1:   /* on-page — the title gets rewritten */
            return '<div class="so-v-snip"><p class="u"><i>Y</i><span><b>Your Brand</b><small>yourbrand.in › interior-design</small></span></p>'
                . '<p class="o"><s>Home | Untitled page</s></p><p class="t">Interior Designer in Panchkula | YourBrand</p>'
                . '<p class="d">Homes, offices and modular kitchens, designed and built. Free site visit across the Tricity.</p></div>'
                . '<p class="so-v-tags"><span>' . icon('check', 'ic') . ' Title</span><span>' . icon('check', 'ic') . ' Headings</span><span>' . icon('check', 'ic') . ' Links</span></p>';
        case 2:   /* technical — site health ring + checks */
            return '<div class="so-v-ring"><svg viewBox="0 0 120 120"><circle class="bg" cx="60" cy="60" r="50"/><circle class="fg" cx="60" cy="60" r="50" pathLength="100"/></svg><span><b>Pass</b><small>Site health</small></span></div>'
                . '<ul class="so-v-ck"><li>' . icon('zap', 'ic') . ' Page speed' . $ok . '</li><li>' . icon('smartphone', 'ic') . ' Mobile-friendly' . $ok . '</li><li>' . $soIc('lock', 'ic') . ' HTTPS' . $ok . '</li><li>' . icon('check-circle', 'ic') . ' Indexed' . $ok . '</li></ul>';
        case 3:   /* local — your pin drops on the map, your profile slides up */
            return '<div class="so-v-mp"><i class="rd a"></i><i class="rd b"></i><i class="rd c"></i><i class="pk"></i>'
                . '<span class="pin o o1">' . icon('pin', 'ic') . '</span><span class="pin o o2">' . icon('pin', 'ic') . '</span><span class="pin y"><i class="ring"></i>' . icon('pin', 'ic') . '</span></div>'
                . '<div class="so-v-gbp"><p class="nm"><b>Your Brand</b><span class="st">' . str_repeat(icon('star', 'ic'), 5) . '</span></p><small>Interior designer · Open now</small>'
                . '<p class="bt"><span>' . $soIc('navig', 'ic') . ' Directions</span><span>' . icon('phone', 'ic') . ' Call</span></p></div>';
        case 4:   /* content — a pillar page with its articles linked around it */
            return '<svg class="ln" aria-hidden="true"><line x1="50%" y1="50%" x2="23%" y2="19%"/><line x1="50%" y1="50%" x2="77%" y2="19%"/><line x1="50%" y1="50%" x2="23%" y2="82%"/><line x1="50%" y1="50%" x2="77%" y2="82%"/></svg>'
                . '<span class="hub">' . icon('file', 'ic') . '<b>Interior design</b><small>Pillar page</small></span>'
                . '<span class="nd n1">Modular kitchen cost</span><span class="nd n2">3BHK layout ideas</span><span class="nd n3">Wardrobe designs</span><span class="nd n4">False ceiling guide</span>';
        case 5:   /* AEO / GEO — an AI answer that cites you */
            return '<p class="so-v-q">Who’s a good interior designer in Panchkula?</p>'
                . '<div class="so-v-a"><p class="h">' . icon('sparkles', 'ic') . ' AI answer</p><i class="l" style="--w:94%"></i><i class="l" style="--w:84%"></i><i class="l" style="--w:56%"></i>'
                . '<p class="src"><span class="you"><i>Y</i> yourbrand.in</span><span>+2 sources</span></p></div>';
    }
    return '';
};

/* ---------------------------------------------------------------------
   03 · TOOLS — key => [name, type, role, description, best for, colour]
   Logos: Simple Icons (CC0). Ahrefs and Screaming Frog are not in that
   set, so they get a lettermark.
   --------------------------------------------------------------------- */
$soLogos = [
    'semrush' => 'M20.698 11.911c0 .444-.226.516-.79.516-.596 0-.706-.1-.77-.554-.118-1.152-.896-2.13-2.201-2.24-.418-.034-.518-.19-.518-.706 0-.48.074-.708.446-.708 2.265.01 3.833 1.832 3.833 3.69v.002zm3.3 0c0-3.456-2.338-7.11-7.74-7.11H5.52c-.218 0-.354.11-.354.31 0 .109.082.209.156.26.388.31.97.654 1.73 1.036.743.372 1.323.616 1.903.852.246.1.336.208.336.344 0 .19-.136.308-.4.308H.372c-.254 0-.372.164-.372.326 0 .136.044.254.162.372.69.726 1.796 1.596 3.4 2.604 1.466.91 2.98 1.74 4.533 2.492.236.11.308.236.308.372-.008.154-.126.28-.4.28H4.1c-.216 0-.344.12-.344.3 0 .1.08.226.19.326.888.808 2.311 1.688 4.207 2.494 2.53 1.08 5.094 1.721 7.98 1.721 5.465 0 7.867-4.087 7.867-7.289l-.002.002zm-7.133 5.104c-2.794 0-5.132-2.276-5.132-5.114 0-2.794 2.33-5.04 5.132-5.04 2.863 0 5.111 2.24 5.111 5.04a5.086 5.086 0 0 1-5.111 5.114z',
    'gsc' => 'M8.548 1.156L6.832 2.872v1.682h1.716zm0 3.398v.035H6.832v-.035H3.386L0 7.844v3.577h2.826V8.94c0-.525.429-.954.954-.954h16.476c.525 0 .954.43.954.954v2.48h2.754V7.844l-3.386-3.29H17.3v.035h-1.717v-.035zm7.035 0H17.3V2.872l-1.717-1.716zM8.679 1.188V2.84h6.773V1.188zm11.471 7.07a.834.834 0 00-.132.01l-.543.002c-5.216.014-10.432-.008-15.648.01-.435-.063-.794.436-.716.883v2.264h17.812c-.016-.888.045-1.782-.034-2.666-.104-.342-.427-.502-.739-.502zm-15.422.634a.689.698 0 01.689.698.689.698 0 01-.689.697.689.698 0 01-.688-.697.689.698 0 01.688-.698zm2.134 0a.689.698 0 01.689.698.689.698 0 01-.689.697.689.698 0 01-.688-.697.689.698 0 01.688-.698zM.036 11.645v9.156c0 1.05.858 1.908 1.907 1.908h.883V11.645zm21.174 0v11.064h.882c1.05 0 1.908-.858 1.908-1.908v-9.156zM4.057 13.133v6.85h6.137v-6.85zm13.243.021v3.777l-1.708.977-1.708-.977v-3.758a4.006 4.006 0 000 7.23v2.441h3.457v-2.442a4.006 4.006 0 00-.041-7.248zm-13.243 8.26v1.43h7.925v-1.43z',
    'ga' => 'M22.84 2.9982v17.9987c.0086 1.6473-1.3197 2.9897-2.967 2.9984a2.9808 2.9808 0 01-.3677-.0208c-1.528-.226-2.6477-1.5558-2.6105-3.1V3.1204c-.0369-1.5458 1.0856-2.8762 2.6157-3.1 1.6361-.1915 3.1178.9796 3.3093 2.6158.014.1201.0208.241.0202.3619zM4.1326 18.0548c-1.6417 0-2.9726 1.331-2.9726 2.9726C1.16 22.6691 2.4909 24 4.1326 24s2.9726-1.3309 2.9726-2.9726-1.331-2.9726-2.9726-2.9726zm7.8728-9.0098c-.0171 0-.0342 0-.0513.0003-1.6495.0904-2.9293 1.474-2.891 3.1256v7.9846c0 2.167.9535 3.4825 2.3505 3.763 1.6118.3266 3.1832-.7152 3.5098-2.327.04-.1974.06-.3983.0593-.5998v-8.9585c.003-1.6474-1.33-2.9852-2.9773-2.9882z',
];
$soLetters = ['ahrefs' => 'a', 'sf' => 'SF'];
$soLogo = function (string $k) use ($soLogos, $soLetters): string {
    if (isset($soLogos[$k]))
        return '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="' . $soLogos[$k] . '"/></svg>';
    $l = $soLetters[$k] ?? strtoupper(substr($k, 0, 1));
    return '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="1.5" y="1.5" width="21" height="21" rx="6.5"/><text x="12" y="' . (strlen($l) > 1 ? '15.9' : '16.6') . '" text-anchor="middle" class="so-lg-l' . (strlen($l) > 1 ? ' sm' : '') . '">' . e($l) . '</text></svg>';
};
$soTools = [
    'semrush' => [
        'Semrush',
        'Keyword & competitor research',
        'Finds what your customers search for.',
        'We use Semrush to dig up the searches people in the Tricity actually type, see how hard each one is to rank for, and check which keywords your competitors already rank for.',
        ['Keyword research', 'Competitor gaps', 'Rank tracking'],
        '#ff642d'
    ],
    'gsc' => [
        'Search Console',
        'Google’s own data',
        'Shows how Google sees your site.',
        'Straight from Google: which searches you show up for, where you rank, how many people click — and any page Google can’t index. It’s where we spot problems first.',
        ['Indexing', 'Search queries', 'Core Web Vitals'],
        '#458cf5'
    ],
    'ga' => [
        'Analytics',
        'Traffic & enquiries (GA4)',
        'Shows what visitors do next.',
        'Rankings only matter if they bring customers. Google Analytics shows how many people arrive from organic search, which pages they read, and whether they call or fill your form.',
        ['Organic traffic', 'Enquiry tracking', 'Landing pages'],
        '#e37400'
    ],
    'ahrefs' => [
        'Ahrefs',
        'Backlinks & content gaps',
        'Shows who links to you — and who should.',
        'Ahrefs maps every site linking to you and to your competitors. We use it to find link opportunities, broken links worth fixing, and topics competitors rank for that you don’t cover yet.',
        ['Backlink audits', 'Content gaps', 'Competitor links'],
        '#3d7bff'
    ],
    'sf' => [
        'Screaming Frog',
        'Technical site crawler',
        'Crawls your site the way Google does.',
        'Screaming Frog crawls every page and flags what’s broken: missing titles, duplicate pages, broken links, redirect chains, slow or blocked pages. It’s our checklist for every technical fix.',
        ['Technical audits', 'Broken links', 'Redirects & meta'],
        '#8cc63f'
    ],
];
/* full names for screen readers / the panel heading */
$soToolFull = ['gsc' => 'Google Search Console', 'ga' => 'Google Analytics'];

/* a small sample screen for each tool */
$soReadout = function (string $k) use ($soIc): string {
    switch ($k) {
        case 'semrush':
            $rows = '';
            foreach ([['interior designer panchkula', 'Local', 2], ['modular kitchen cost', 'Research', 1], ['best interior designer chandigarh', 'Compare', 3]] as [$kw, $in, $d]) {
                $rows .= '<li><span class="kw">' . e($kw) . '</span><em>' . e($in) . '</em><i class="kd d' . $d . '" title="Difficulty"><b></b><b></b><b></b></i></li>';
            }
            return '<div class="so-rd so-rd-kw"><p class="so-rd-h"><span>Keyword</span><span>Intent</span><span>Difficulty</span></p><ul>' . $rows . '</ul></div>';
        case 'gsc':
            return '<div class="so-rd so-rd-gsc"><p class="so-rd-l"><span class="c"><i></i>Clicks</span><span class="m"><i></i>Impressions</span></p>'
                . '<svg viewBox="0 0 300 110" preserveAspectRatio="none" aria-hidden="true"><path class="g" d="M0 30H300M0 65H300M0 100H300"/>'
                . '<path class="m" d="M0 92 C30 90 50 84 80 82 S130 70 160 60 S220 38 250 30 S290 18 300 14"/>'
                . '<path class="c" d="M0 104 C40 103 60 100 90 98 S140 92 170 86 S230 70 260 62 S290 52 300 48"/></svg></div>';
        case 'ga':
            $bars = '';
            foreach ([['Organic Search', 92, 'on'], ['Direct', 48, ''], ['Social', 34, ''], ['Referral', 18, '']] as [$n, $w, $c]) {
                $bars .= '<li class="' . $c . '"><span>' . e($n) . '</span><i style="--w:' . $w . '%"><b></b></i></li>';
            }
            return '<div class="so-rd so-rd-ga"><p class="so-rd-h"><span>Sessions by channel</span></p><ul>' . $bars . '</ul></div>';
        case 'ahrefs':
            $b = '';
            foreach ([16, 20, 22, 30, 34, 42, 50, 58, 70, 78, 90, 100] as $h)
                $b .= '<i style="--h:' . $h . '%"></i>';
            return '<div class="so-rd so-rd-ah"><p class="so-rd-h"><span>' . $soIc('link', 'ic') . ' Referring domains</span><span>12 months</span></p><div class="so-rd-bars">' . $b . '</div></div>';
        case 'sf':
            $rows = '';
            foreach ([['/', '200', 'ok', 'OK'], ['/services', '200', 'ok', 'OK'], ['/old-offer', '301', 'mv', 'Redirect'], ['/contact-us', '404', 'er', 'Broken link'], ['/blog/tips', '200', 'wn', 'Missing meta']] as [$u, $c, $t, $m]) {
                $rows .= '<li class="' . $t . '"><span class="u">' . e($u) . '</span><b>' . e($c) . '</b><em>' . e($m) . '</em></li>';
            }
            return '<div class="so-rd so-rd-sf"><p class="so-rd-h"><span>URL</span><span>Status</span><span>Issue</span></p><ul>' . $rows . '</ul></div>';
    }
    return '';
};

/* ---------------------------------------------------------------------
   04 · WHY US — [short title, icon]  (long text from services-data.php)
   --------------------------------------------------------------------- */
$soWhy = [
    ['Traffic that lasts', 'trending-up'],
    ['Reports in plain language', 'file'],
    ['Rankings that bring customers', 'target'],
    ['A dedicated SEO team', 'users'],
];

/* contact page with this service already picked in its form */
$soQuote = page_url('contact') . '?service=' . rawurlencode($s['name']) . '#proposal';
$soWa = whatsapp_link('Hi Hashtag Media, I want to know about ' . $s['name'] . '.');

require APP_ROOT . '/includes/header.php';
?>

<!-- =====================================================================
     HERO + 01 SERVICES — one scene. The headline on top, a Google search
     bar under it. Scrolling zooms into the search button: it grows into
     the whole screen and opens on the services (seo.js). Without JS, with
     reduced motion or on very short screens, the two sections simply
     sit one under the other.
     ===================================================================== -->
<div class="so-zwrap" data-zwrap>
<section class="so-hero" data-tone="ink" data-hero>
  <div class="so-hero-bg" aria-hidden="true"><i class="b1"></i><i class="b2"></i></div>
  <div class="container so-hero-in" data-zc>
    <div class="so-hero-top" data-zf>
      <div data-hin><?= breadcrumbs($crumbs) ?></div>
      <h1 class="so-h1">
        <?php if ($soH1a !== ''): ?><span class="so-h1-k" data-hin><span class="so-prompt">~/panchkula $</span> <?= e($soH1a) ?><i class="so-caret" aria-hidden="true"></i></span><?php endif; ?>
        <span class="so-h1-b"><?php
        $w = preg_split('/\s+/', trim($soH1b));
        $tail = array_splice($w, -1);
        echo '<span class="ln"><span>' . e(implode(' ', $w)) . '</span></span> <span class="ln lit"><span><em>' . e(implode(' ', $tail)) . '</em><i class="so-h1-u" aria-hidden="true"></i></span></span>';
        ?></span>
      </h1>
      <p class="so-hook" data-hin><?= e($s['hook']) ?></p>
    </div>

    <!-- the search bar the camera zooms into (decorative) -->
    <div class="so-hs-wrap" data-hin>
      <div class="so-hs" data-zbar data-qs="<?= e(json_encode($soHq, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)) ?>" aria-hidden="true">
        <?= $soG ?>
        <span class="so-q"><span data-hq><?= e($soHq[0]) ?></span><i class="so-caret"></i></span>
        <?= $soIc('mic', 'ic so-mic') ?>
        <span class="so-hs-btn" data-zbtn><?= icon('search', 'ic') ?></span>
      </div>
    </div>

    <div class="so-hero-bot" data-zf>
      <div class="so-ctas" data-hin>
        <a class="so-btn lime magnetic" href="<?= e($soQuote) ?>"><?= e($s['cta']) ?> <?= icon('arrow-right', 'ic ic-sm') ?></a>
        <a class="so-btn line" href="#tools"><?= $soIc('scan', 'ic ic-sm') ?> See our SEO toolkit</a>
      </div>
      <?php if (config('rating')): ?>
            <a class="so-rate" data-hin href="<?= e(config('google_reviews_url')) ?>" target="_blank" rel="noopener"><span class="so-stars"><?= str_repeat(icon('star', 'ic ic-xs'), 5) ?></span><b><?= e(config('rating')) ?>/5</b> from <?= (int) config('reviews_count') ?>+ Google reviews</a>
      <?php endif; ?>
    </div>
  </div>

  <p class="so-cue" data-zf aria-hidden="true"><span class="so-mouse"><i></i></span> Scroll to zoom into the search</p>

  <!-- status bar, like a code editor — rolling -->
  <div class="so-status" data-zf aria-hidden="true">
    <div class="so-st-track"><div class="so-st-in">
      <?php for ($r = 0; $r < 2; $r++): ?><div class="so-st-set">
            <span><b>⎇</b> main</span><span><b>✓</b> indexed</span><span>sitemap.xml</span><span>robots.txt</span><span>schema.org</span><span>HTTPS</span><span>Core Web Vitals</span><span>Mobile-first</span>
            <?php foreach ($soTools as $k => $t): ?><span><?= e($soToolFull[$k] ?? $t[0]) ?></span><?php endforeach; ?>
            <span>30.69°N 76.86°E</span><span>UTF-8</span>
          </div><?php endfor; ?>
    </div></div>
  </div>
</section>

<!-- =====================================================================
     01 · SERVICES — what's "inside" the search: six cards, each with a
     small animated picture of where it shows up on Google
     ===================================================================== -->
<section class="so-svc" id="services" data-tone="paper" data-svc>
  <div class="so-svc-tint" aria-hidden="true"></div>
  <div class="so-svc-in" data-svin>
    <div class="container">
      <div class="so-svc-head" data-svhead>
        <?= $soKick('01', 'our services') ?>
        <h2 class="so-h2"><?= $soHead($s['offer_title'], 1) ?></h2>
        <p class="so-lede"><?= e($s['intro']) ?></p>
      </div>
      <div class="so-svs">
        <?php foreach ($s['offers'] as $i => [$name, $desc]):
            [$where, $ic] = $soWhere[$i] ?? ['your results', 'sparkles']; ?>
              <article class="so-sv c<?= $i % 6 ?>" data-sv style="--i:<?= $i ?>">
                <div class="so-v so-v<?= $i % 6 ?>" aria-hidden="true"><?= $soVis($i % 6) ?></div>
                <div class="so-sv-txt">
                  <span class="so-sv-n"><?= sprintf('%02d', $i + 1) ?></span>
                  <h3><?= e($name) ?></h3>
                  <p><?= e($desc) ?></p>
                  <span class="so-sv-w"><?= icon($ic, 'ic ic-sm') ?> Shows up in <?= e($where) ?></span>
                </div>
              </article>
        <?php endforeach; ?>
      </div>
      <p class="so-svs-note">Pictures are illustrations · sample searches and sites, not client results</p>
    </div>
  </div>
</section>
</div><!-- /.so-zwrap -->

<!-- =====================================================================
     02 · PROBLEM — an SEO audit runs in a terminal; each point fails
     ===================================================================== -->
<section class="so-prob" data-tone="ink" data-prob>
  <div class="container so-prob-grid">
    <div class="so-prob-side">
      <?= $soKick('02', 'the problem', 'lime') ?>
      <h2 class="so-h2 light"><?= $soHead($s['problem_title'], 2) ?></h2>
      <p class="so-lede light">Most websites don’t rank because nobody set them up to be found. This is what an audit usually turns up — and every line of it can be fixed.</p>
    </div>
    <div class="so-term" data-term>
      <div class="so-win-bar">
        <?= $soDots ?>
        <b>seo-audit — yourbrand.in</b>
        <span class="so-term-n"><span data-done><?= count($s['problems']) ?></span>/<?= count($s['problems']) ?> checks</span>
      </div>
      <div class="so-term-body">
        <p class="so-cmd first"><span class="so-ps">~/panchkula $</span> <span class="so-tx" data-tx>seo-audit yourbrand.in --local</span></p>
        <ol class="so-checks">
          <?php foreach ($s['problems'] as $i => $p):
              [$cmd, $res, $col] = $soChecks[$i] ?? ['check', 'Needs a look', 'amber']; ?>
                <li class="so-ck <?= e($col) ?>" data-ck>
                  <p class="so-cmd"><span class="so-ps">&gt;</span> <span class="so-tx" data-tx><?= e($cmd) ?></span></p>
                  <p class="so-out"><em class="so-flag"><?= $col === 'red' ? '✕' : '⚠' ?>     <?= e($res) ?></em><span><?= e($p) ?></span></p>
                </li>
          <?php endforeach; ?>
        </ol>
        <p class="so-sum" data-sum><b><?= count($s['problems']) ?> issues found.</b> All fixable — this is where we start.<i class="so-caret" aria-hidden="true"></i></p>
      </div>
    </div>
  </div>
</section>

<!-- =====================================================================
     03 · TOOLS — press a key (plays on its own until someone does)
     ===================================================================== -->
<section class="so-tools" id="tools" data-tone="paper" data-tools>
  <div class="container">
    <div class="so-tools-head">
      <?= $soKick('03', 'tools we use') ?>
      <h2 class="so-h2">The tools behind <em>your rankings.</em></h2>
      <p class="so-lede">Good SEO runs on data, not guesswork. These are the tools our team works in every day — press a key to see what each one does.</p>
    </div>
    <div class="so-tools-grid">
      <div class="so-kpad">
        <div class="so-kpad-top" aria-hidden="true"><span>HM · seo kit</span><i class="so-kpad-led"></i></div>
        <div class="so-kgrid" role="tablist" aria-label="SEO tools we use">
          <?php $ti = 0;
          foreach ($soTools as $k => [$name, $type, $role, $desc, $best, $col]): ?>
                <button type="button" class="so-key<?= $ti === 0 ? ' on' : '' ?>" role="tab" id="sk-<?= e($k) ?>" aria-controls="sp-<?= e($k) ?>" aria-selected="<?= $ti === 0 ? 'true' : 'false' ?>" tabindex="<?= $ti === 0 ? '0' : '-1' ?>" style="--brand:<?= e($col) ?>" data-key="<?= $ti ?>">
                  <span class="so-key-cap"><span class="so-key-logo"><?= $soLogo($k) ?></span><span class="so-key-name"><?= e($name) ?></span></span>
                </button>
              <?php $ti++; endforeach; ?>
        </div>
        <span class="so-screw s1" aria-hidden="true"></span><span class="so-screw s2" aria-hidden="true"></span><span class="so-screw s3" aria-hidden="true"></span><span class="so-screw s4" aria-hidden="true"></span>
      </div>
      <div class="so-tpanels">
        <?php $ti = 0;
        foreach ($soTools as $k => [$name, $type, $role, $desc, $best, $col]): ?>
              <article class="so-tp<?= $ti === 0 ? ' on' : '' ?>" role="tabpanel" id="sp-<?= e($k) ?>" aria-labelledby="sk-<?= e($k) ?>" style="--brand:<?= e($col) ?>" data-tp<?= $ti === 0 ? '' : ' hidden' ?>>
                <p class="so-tp-cmd" aria-hidden="true"><span>~/seo-kit $</span> open <?= e($k) ?><i class="so-caret"></i></p>
                <div class="so-tp-main">
                  <span class="so-tp-logo"><?= $soLogo($k) ?></span>
                  <div><small class="so-tp-type"><?= e($type) ?></small><h3><?= e($soToolFull[$k] ?? $name) ?></h3><p class="so-tp-role"><?= e($role) ?></p></div>
                </div>
                <p class="so-tp-desc"><?= e($desc) ?></p>
                <p class="so-best"><small>Best for</small><?php foreach ($best as $b): ?><span><?= e($b) ?></span><?php endforeach; ?></p>
                <div class="so-tp-rd" aria-hidden="true"><span class="so-rd-tag">Sample view</span><?= $soReadout($k) ?></div>
                <span class="so-tp-bar" aria-hidden="true"><i></i></span>
              </article>
            <?php $ti++; endforeach; ?>
      </div>
    </div>
  </div>
</section>

<!-- =====================================================================
     04 · WHY US — ads stop when the budget stops; SEO keeps compounding
     ===================================================================== -->
<section class="so-why" data-tone="ink" data-why>
  <div class="container">
    <div class="so-why-head">
      <?= $soKick('04', 'why us', 'lime') ?>
      <h2 class="so-h2 light"><?= $soHead($s['why_title'], 2) ?></h2>
    </div>
    <div class="so-why-grid">
      <figure class="so-gr" data-graph>
        <div class="so-win-bar"><?= $soDots ?><b>organic-traffic.svg</b><span class="so-gr-l"><span class="a"><i></i>Ads only</span><span class="s"><i></i>SEO</span></span></div>
        <div class="so-gr-box">
          <svg viewBox="0 0 600 300" preserveAspectRatio="none" aria-hidden="true">
            <defs>
              <clipPath id="soGrClip"><rect data-gclip x="-10" y="-10" width="620" height="320"/></clipPath>
              <linearGradient id="soGrFill" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#d4f36b" stop-opacity=".26"/><stop offset="1" stop-color="#d4f36b" stop-opacity="0"/></linearGradient>
            </defs>
            <g class="g"><path d="M0 60H600M0 130H600M0 200H600M0 270H600"/></g>
            <path class="cut" d="M360 20V280"/>
            <g clip-path="url(#soGrClip)">
              <path class="fill" d="M0 272 C60 270 110 266 160 256 S250 226 300 200 S400 132 450 104 S550 52 600 34 L600 280 L0 280Z"/>
              <path class="ads" d="M0 150 L40 118 L80 124 L120 112 L160 120 L200 108 L240 118 L280 110 L320 116 L358 112 L364 270 L600 272"/>
              <path class="seo" d="M0 272 C60 270 110 266 160 256 S250 226 300 200 S400 132 450 104 S550 52 600 34"/>
            </g>
          </svg>
          <span class="so-gr-cut">Ad budget stops</span>
          <span class="so-gr-dot" data-gdot></span>
          <p class="so-gr-x" aria-hidden="true"><span>Month 1</span><span>3</span><span>6</span><span>9</span><span>12</span></p>
        </div>
        <figcaption>Ads bring traffic the day they start and stop the day you stop paying. SEO builds slowly — usually 3 to 6 months — then keeps growing. <small>Illustration, not real data.</small></figcaption>
      </figure>
      <div class="so-why-cards">
        <?php foreach ($s['why'] as $i => $w):
            [$t, $ic] = $soWhy[$i] ?? ['Why us', 'sparkles']; ?>
              <article class="so-wc c<?= $i % 4 ?>" data-wc>
                <span class="so-wc-ic"><?= icon($ic, 'ic') ?></span>
                <span class="so-wc-n"><?= sprintf('%02d', $i + 1) ?></span>
                <h3><?= e($t) ?></h3>
                <p><?= e($w) ?></p>
              </article>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<div class="so-faq" data-tone="paper"><?= faq_block($s['faqs']) ?></div>

<!-- =====================================================================
     05 · LET'S TALK — opens the contact page with this service picked
     ===================================================================== -->
<section class="so-cta" id="enquire" data-tone="ink">
  <div class="container so-cta-box">
    <span class="so-cta-bg" aria-hidden="true">PAGE ONE</span>
    <?= $soKick('05', 'let’s talk', 'lime') ?>
    <h2 class="so-h2 light">Let’s get you on <em>page one.</em></h2>
    <div class="so-sbox big" data-ctaq aria-hidden="true"><?= $soG ?><span class="so-q"><span data-q>your service in panchkula</span><i class="so-caret"></i></span><?= icon('search', 'ic') ?></div>
    <p class="so-cta-lead">Tell us what you sell and where your customers are. We’ll check where you stand on Google today and send a custom SEO proposal — free.</p>
    <ul class="so-cta-pts">
      <li><?= icon('check-circle', 'ic ic-sm') ?> Technical audit</li>
      <li><?= icon('check-circle', 'ic ic-sm') ?> Keyword plan</li>
      <li><?= icon('check-circle', 'ic ic-sm') ?> Local SEO &amp; Google Maps</li>
      <li><?= icon('check-circle', 'ic ic-sm') ?> Plain-language monthly reports</li>
    </ul>
    <div class="so-cta-btns">
      <a class="so-btn lime magnetic" href="<?= e($soQuote) ?>"><?= e($s['cta']) ?> <?= icon('arrow-right', 'ic ic-sm') ?></a>
      <?php if ($soWa): ?>
            <a class="so-btn line" href="<?= e($soWa) ?>" target="_blank" rel="noopener"><?= icon('whatsapp', 'ic ic-sm') ?> Chat on WhatsApp</a>
      <?php else: ?>
            <a class="so-btn line" href="#tools"><?= $soIc('scan', 'ic ic-sm') ?> See our SEO toolkit</a>
      <?php endif; ?>
    </div>
    <?php if (config('phone')): ?>
          <p class="so-cta-note">Rather talk? Call <a href="<?= e(tel_link()) ?>"><?= e(config('phone')) ?></a> · we reply within one working day</p>
    <?php else: ?>
          <p class="so-cta-note">We reply within one working day</p>
    <?php endif; ?>
  </div>
</section>

<?php if ($related): ?>
    <section class="so-rel" data-tone="ink">
      <div class="container">
        <?= $soKick('06', 'related', 'lime') ?>
        <h2 class="so-h2 light">More from our <em><?= e(strtolower($team['name'])) ?> team.</em></h2>
        <div class="svc-grid"><?php foreach ($related as $k => $r)
            echo svc_card($k, $r); ?></div>
      </div>
    </section>
<?php endif; ?>

<?php require APP_ROOT . '/includes/footer.php'; ?>
