<?php
/* =====================================================================
   PERFORMANCE MARKETING — custom service page (loaded from service.php)
   Same colours / fonts as the other service pages (Anton + Instrument
   Serif · cream · purple-black · violet · pink · lime · sun), dark on top.
   Google and Meta show up through their logos and the ad previews.
   Text comes from includes/services-data.php ('performance-marketing').
   Styles: assets/css/perf.css   ·   Animation: assets/js/perf.js

   The numbers in the hero dashboard and the little ad previews are
   SAMPLES that show how things look — swap in your own whenever you like.
   ===================================================================== */

/* Small icons used only on this page (Lucide-style, ISC licence) */
$pmIcons = [
    'mouse' => '<path d="M14 4.1 12 6"/><path d="m5.1 8-2.9-.8"/><path d="m6 12-1.9 2"/><path d="M7.2 2.2 8 5.1"/><path d="M9.04 9.04a.5.5 0 0 1 .64-.64l11 4.07a.5.5 0 0 1-.04.95l-4.53 1.3a1 1 0 0 0-.68.69l-1.3 4.52a.5.5 0 0 1-.95.04z"/>',
    'wallet' => '<path d="M19 7V4a1 1 0 0 0-1-1H5a2 2 0 0 0 0 4h15a1 1 0 0 1 1 1v4h-3a2 2 0 0 0 0 4h3a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1"/><path d="M3 5v14a2 2 0 0 0 2 2h15a1 1 0 0 0 1-1v-4"/>',
    'eyeoff' => '<path d="M10.7 5.08A10.75 10.75 0 0 1 22 12a10.7 10.7 0 0 1-1.44 2.49"/><path d="M14.08 14.16a3 3 0 0 1-4.24-4.24"/><path d="M17.48 17.5A10.75 10.75 0 0 1 2 12a10.75 10.75 0 0 1 4.45-5.14"/><path d="m2 2 20 20"/>',
    'chart' => '<path d="M3 3v16a2 2 0 0 0 2 2h16"/><path d="M18 17V9M13 17V5M8 17v-3"/>',
    'cart' => '<circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/>',
    'form' => '<path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M8 13h8M8 17h5"/>',
    'alert' => '<path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3"/><path d="M12 9v4M12 17h.01"/>',
    'repeat' => '<path d="m17 2 4 4-4 4"/><path d="M3 11v-1a4 4 0 0 1 4-4h14"/><path d="m7 22-4-4 4-4"/><path d="M21 13v1a4 4 0 0 1-4 4H3"/>',
    'play' => '<path d="M6 3 20 12 6 21Z"/>',
    'signal' => '<path d="M2 20h.01M7 20v-4M12 20v-8M17 20V8M22 4v16"/>',
    'rupee' => '<path d="M6 3h12M6 8h12M6 13l8.5 8M6 13h3c6.67 0 6.67-10 0-10"/>',
    'filter' => '<path d="M10 20a1 1 0 0 0 .55.9l2 1A1 1 0 0 0 14 21v-7a2 2 0 0 1 .52-1.34L21.74 4.67A1 1 0 0 0 21 3H3a1 1 0 0 0-.74 1.67l7.22 7.99A2 2 0 0 1 10 14z"/>',
    'thumb' => '<path d="M7 10v12"/><path d="M15 5.88 14 10h5.83a2 2 0 0 1 1.92 2.56l-2.33 8A2 2 0 0 1 17.5 22H4a2 2 0 0 1-2-2v-8a2 2 0 0 1 2-2h2.76a2 2 0 0 0 1.79-1.11L12 2a3.13 3.13 0 0 1 3 3.88Z"/>',
    'bubble' => '<path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/>',
    'send' => '<path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/>',
    'bookmark' => '<path d="m19 21-7-4-7 4V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16z"/>',
    'more' => '<circle cx="12" cy="12" r="1"/><circle cx="19" cy="12" r="1"/><circle cx="5" cy="12" r="1"/>',
    'navig' => '<path d="M3 11 22 2l-9 19-2-8-8-2z"/>',
    'mic' => '<path d="M12 2a3 3 0 0 0-3 3v7a3 3 0 0 0 6 0V5a3 3 0 0 0-3-3Z"/><path d="M19 10v2a7 7 0 0 1-14 0v-2M12 19v3"/>',
];
$pmIc = function (string $n, string $c = 'ic') use ($pmIcons): string {
    if (!isset($pmIcons[$n]))
        return icon($n, $c);   // fall back to the site-wide icon set
    return '<svg class="' . e($c) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $pmIcons[$n] . '</svg>';
};
/* the two platform marks (drawn here, so no external files) */
$pmG = '<svg class="pm-gl" viewBox="0 0 48 48" aria-hidden="true"><path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/><path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/><path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/><path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/></svg>';
$pmM = '<svg class="pm-ml" viewBox="0 0 40 24" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-width="3.6" stroke-linecap="round" d="M5 13.5C5 8 7.6 4.5 11 4.5c4.2 0 6.6 5.6 9 9.4s4.6 6.6 8.2 6.6c3.6 0 6.3-3 6.3-7.6S32 5 28.6 5c-3.9 0-6.5 5.2-8.6 8.8S15.4 20.5 11.2 20.5C7.6 20.5 5 18 5 13.5Z"/></svg>';
/* section kicker: #01  the problem */
$pmKick = fn(string $n, string $label, string $cls = ''): string =>
    '<p class="pm-kick ' . e($cls) . '"><b>#' . e($n) . '</b><span>' . e($label) . '</span></p>';
/* heading with its last words lit: "Why most ad campaigns <em>don’t work</em>" */
$pmHead = function (string $t, int $last = 2): string {
    $w = preg_split('/\s+/', trim($t));
    $tail = array_splice($w, -min($last, count($w) - 1));
    return e(implode(' ', $w)) . ' <em>' . e(implode(' ', $tail)) . '</em>';
};

/* the H1 is split in two: the SEO line on top, the promise big */
$pmH1 = $s['h1'];
$pmCut = stripos($pmH1, ' That ');
$pmH1a = $pmCut === false ? '' : substr($pmH1, 0, $pmCut);
$pmH1b = $pmCut === false ? $pmH1 : substr($pmH1, $pmCut + 1);

/* ---------------------------------------------------------------------
   01 · PROBLEM — each point gets the flag an audit would give it
   [flag, colour (red|amber), icon]
   --------------------------------------------------------------------- */
$pmFlags = [
    ['No conversion tracking', 'red', 'eyeoff'],
    ['Clicks, no enquiries', 'red', 'mouse'],
    ['Budget leaking', 'amber', 'wallet'],
    ['Last edited at launch', 'amber', 'clock'],
    ['Numbers, no answers', 'amber', 'file'],
];

/* ---------------------------------------------------------------------
   02 · SERVICES — the path from ad spend to a real lead
   [icon, stage, mini screen]
   --------------------------------------------------------------------- */
$pmSvc = [
    ['search', 'Search', 'gads'],
    ['thumb', 'Scroll', 'mads'],
    ['target', 'Target', 'aud'],
    ['layout', 'Land', 'land'],
    ['chart', 'Measure', 'rep'],
];

/* ---------------------------------------------------------------------
   03 · CAMPAIGN SETUP BY OBJECTIVE — what we pick for each goal.
   rows: [campaign, bidding, targeting, ads, tracking, KPI]
   pv:   which little ad preview shows on the right
   --------------------------------------------------------------------- */
$pmPlat = [
    'google' => [
        'name' => 'Google Ads',
        'note' => 'People already searching for what you sell',
        'steps' => ['Campaign', 'Ad group', 'Ads', 'Measure'],
        'labels' => ['Campaign type', 'Bid strategy', 'Targeting', 'Ad formats', 'Tracking', 'We judge it on'],
        'obj' => [
            [
                'form',
                'Leads',
                'Calls, form fills and enquiries',
                'Clinics, coaching, real estate, local services',
                'g-lead',
                [
                    'Search, plus Performance Max once leads are tracked',
                    'Maximize conversions, then Target CPA',
                    'High-intent keywords, negative keywords, Tricity locations',
                    'Responsive search ads with call, lead form and sitelink assets',
                    'Google tag on forms and calls, enhanced conversions for leads',
                    'Cost per qualified lead'
                ]
            ],
            [
                'cart',
                'Sales',
                'Online orders and bookings',
                'Online stores, D2C brands, booking sites',
                'g-shop',
                [
                    'Performance Max and Shopping, fed by your Merchant Center catalogue',
                    'Maximize conversion value, then Target ROAS',
                    'Product feed plus audience signals from buyers and site visitors',
                    'Shopping ads, plus images, videos and headlines in asset groups',
                    'Purchase conversions with order value (Google tag / GA4)',
                    'ROAS and cost per purchase'
                ]
            ],
            [
                'mouse',
                'Website traffic',
                'The right visitors to your site',
                'New websites, offer pages, launches',
                'g-traffic',
                [
                    'Search and Demand Gen',
                    'Maximize clicks with a max CPC limit',
                    'Relevant keywords and topics, location, ad schedule',
                    'Responsive search ads, image and video ads',
                    'GA4 engaged sessions and time on page',
                    'Cost per engaged visit'
                ]
            ],
            [
                'eye',
                'Awareness',
                'Get known by the right local people',
                'Launches, new branches, events',
                'g-yt',
                [
                    'YouTube video, Demand Gen and Display',
                    'Target CPM, or Target CPV for views',
                    'Custom segments, in-market and affinity audiences in the Tricity',
                    'Skippable in-stream, Shorts, bumper and display ads',
                    'Reach, frequency, views and brand searches',
                    'Cost per 1,000 people reached'
                ]
            ],
            [
                'pin',
                'Local store visits',
                'Calls, directions and walk-ins',
                'Showrooms, restaurants, salons, clinics',
                'g-map',
                [
                    'Performance Max for store goals, plus Search with location assets',
                    'Maximize conversions (calls, directions, store visits)',
                    'A radius around your store, linked Google Business Profile',
                    'Ads on Google Maps and Search with location and call assets',
                    'Calls from ads, direction clicks, store visits where available',
                    'Cost per call or direction request'
                ]
            ],
            [
                'smartphone',
                'App promotion',
                'Installs and in-app actions',
                'Booking, delivery and learning apps',
                'g-app',
                [
                    'App campaign for installs or engagement',
                    'Target cost per install, then Target CPA for in-app actions',
                    'Google finds users on Search, Play, YouTube and Display; we set location and language',
                    'Text, images and videos that Google combines for each placement',
                    'Firebase / GA4 or your app attribution partner',
                    'Cost per install and per in-app action'
                ]
            ],
        ],
    ],
    'meta' => [
        'name' => 'Meta Ads',
        'note' => 'People scrolling Facebook and Instagram',
        'steps' => ['Campaign', 'Ad set', 'Ad', 'Measure'],
        'labels' => ['Campaign', 'Performance goal', 'Audience', 'Placements & creative', 'Tracking', 'We judge it on'],
        'obj' => [
            [
                'form',
                'Leads',
                'Form fills from people ready to talk',
                'Clinics, coaching, real estate, services',
                'm-form',
                [
                    'Leads objective with an Instant form, your website or calls',
                    'Maximize leads, or conversion leads once your CRM feeds back',
                    'Broad or interest targeting; Housing special ad category for real estate',
                    'Offer-led image or video, and a form with qualifying questions',
                    'Leads synced to your sheet or CRM; Pixel + Conversions API for site leads',
                    'Cost per qualified lead'
                ]
            ],
            [
                'cart',
                'Sales',
                'Purchases on your online store',
                'Online stores, D2C brands',
                'm-cart',
                [
                    'Advantage+ sales campaign, or a manual Sales campaign with your catalogue',
                    'Maximize conversions or conversion value (purchases)',
                    'Advantage+ audience; catalogue ads for people who viewed or added to cart',
                    'Catalogue carousel, UGC video and offer creatives',
                    'Pixel + Conversions API with purchase value, deduplicated',
                    'ROAS and cost per purchase'
                ]
            ],
            [
                'bubble',
                'Engagement',
                'WhatsApp and DM conversations',
                'Salons, real estate, coaching, anyone who sells on chat',
                'm-chat',
                [
                    'Engagement objective, message destination WhatsApp, Instagram or Messenger',
                    'Maximize number of conversations',
                    'Tricity radius, interests, people who engaged with your page',
                    'Click-to-WhatsApp ad with a pre-filled message and quick replies',
                    'Conversations started, and how fast they get a reply',
                    'Cost per conversation started'
                ]
            ],
            [
                'mouse',
                'Traffic',
                'Visitors to your website or offer page',
                'Offer pages, menus, catalogues, new websites',
                'm-feed',
                [
                    'Traffic objective with your website as the destination',
                    'Maximize landing page views, not just link clicks',
                    'Interests, plus lookalikes of your best visitors',
                    'Single image or carousel with a clear Learn more button',
                    'Meta Pixel + Conversions API',
                    'Cost per landing page view'
                ]
            ],
            [
                'eye',
                'Awareness',
                'Get known by the right local people',
                'Launches, new outlets, events',
                'm-reel',
                [
                    'Awareness objective',
                    'Maximize reach, with a frequency cap',
                    'Tricity locations, age range, Advantage+ audience',
                    'Reels and Stories: short vertical video, brand in the first 3 seconds',
                    'Reach, frequency and ThruPlays',
                    'Cost per 1,000 impressions, and reach'
                ]
            ],
            [
                'smartphone',
                'App promotion',
                'Installs and in-app actions',
                'Booking, delivery and learning apps',
                'm-app',
                [
                    'App promotion objective (Advantage+ app campaign)',
                    'Maximize app installs, then app events',
                    'Broad, with location and language; Meta finds the installers',
                    'Vertical video of the app in use, with an Install now button',
                    'Meta SDK or your app attribution partner',
                    'Cost per install and per in-app action'
                ]
            ],
        ],
    ],
];

/* the little ad previews — sample brands, swap freely */
$pmPv = function (string $t) use ($pmG, $pmIc): string {
    $img = fn(string $p, string $cls = '') => '<img class="' . $cls . '" src="' . e(img($p)) . '" alt="" loading="lazy" decoding="async">';
    $gbar = fn(string $q) => '<div class="pv-gbar">' . $pmG . '<span>' . e($q) . '</span>' . icon('search', 'ic') . '</div>';
    $gad = fn(string $site, string $url, string $h, string $d, array $x) =>
        '<div class="pv-gad"><small>Sponsored</small><div class="pv-gsite"><i>' . e(mb_substr($site, 0, 1)) . '</i><span><b>' . e($site) . '</b><em>' . e($url) . '</em></span></div>'
        . '<b class="pv-gh">' . e($h) . '</b><p>' . e($d) . '</p><div class="pv-gx">' . implode('', array_map(fn($c) => '<span>' . $c . '</span>', $x)) . '</div></div>'
        . '<div class="pv-gorg" aria-hidden="true"><i></i><i></i><i></i></div>';
    $mhead = fn(string $who, string $sub = 'Sponsored') => '<div class="pv-mh"><i>' . e(mb_substr($who, 0, 1)) . '</i><span><b>' . e($who) . '</b><small>' . e($sub) . '</small></span>' . $pmIc('more', 'ic') . '</div>';
    switch ($t) {
        case 'g-lead':
            return '<div class="pv pv-g">' . $gbar('physiotherapist near me') . $gad('Your Clinic', 'yourclinic.in', 'Physiotherapy in Panchkula — Book a Visit', 'Same-week appointments. Call or book online in under a minute.', [icon('phone', 'ic') . ' Call', 'Book a slot', 'Timings']) . '</div>';
        case 'g-traffic':
            return '<div class="pv pv-g">' . $gbar('weekend brunch chandigarh') . $gad('Your Café', 'yourcafe.in/menu', 'See Our New Brunch Menu — Sector 17', 'Fresh menu, outdoor seating, open from 9 am. Take a look before you visit.', ['Menu', 'Offers', 'Location']) . '</div>';
        case 'g-shop':
            $p = '';
            foreach ([['Trail Runner', '₹2,499', 'b'], ['City Sneaker', '₹1,899', 'y'], ['Court Classic', '₹2,199', 'g']] as [$n, $pr, $c]) {
                $p .= '<div class="pv-prod"><span class="pv-pimg ' . $c . '">' . icon('bag', 'ic') . '</span><b>' . e($n) . '</b><em>' . e($pr) . '</em><small>yourstore.in</small></div>';
            }
            return '<div class="pv pv-g">' . $gbar('running shoes for men') . '<small class="pv-cap">Sponsored · Products</small><div class="pv-prods">' . $p . '</div><div class="pv-gorg" aria-hidden="true"><i></i><i></i><i></i></div></div>';
        case 'g-yt':
            return '<div class="pv pv-g pv-yt"><div class="pv-vid">' . $img('photos/launch.webp') . '<span class="pv-adtag">Ad · 0:05</span><span class="pv-skip">Skip ad ' . icon('arrow-right', 'ic') . '</span><i class="pv-ybar"></i></div>'
                . '<div class="pv-ymeta"><i>Y</i><span><b>Grand opening this Saturday</b><small>Sponsored · Your Brand</small></span><em>Visit site</em></div><div class="pv-gorg" aria-hidden="true"><i></i><i></i></div></div>';
        case 'g-map':
            return '<div class="pv pv-g pv-map"><div class="pv-mapbg" aria-hidden="true"><i class="r1"></i><i class="r2"></i><i class="r3"></i><span class="pv-pin">' . icon('pin', 'ic') . '</span></div>'
                . '<div class="pv-mapcard"><small>Sponsored</small><b>Your Store</b><span>Open now · 1.2 km away</span><div class="pv-gx"><span>' . $pmIc('navig', 'ic') . ' Directions</span><span>' . icon('phone', 'ic') . ' Call</span></div></div></div>';
        case 'g-app':
            return '<div class="pv pv-g pv-app">' . $gbar('book a cab app') . '<div class="pv-appc"><i>Y</i><span><b>Your App — Rides</b><small>Ad · Travel</small></span><em>Install</em></div>'
                . '<div class="pv-shots" aria-hidden="true"><i></i><i></i><i></i></div><div class="pv-gorg" aria-hidden="true"><i></i><i></i></div></div>';
        case 'm-form':
            return '<div class="pv pv-m">' . $mhead('Your Clinic') . '<div class="pv-form"><b>Get a free consultation</b><small>Your details are pre-filled from your profile</small>'
                . '<label>Full name<span>Riya Sharma</span></label><label>Phone number<span>+91 98••• •••12</span></label>'
                . '<label>When would you like to visit?<span class="pv-opts"><i class="on">This week</i><i>Next week</i></span></label><em class="pv-sub">Submit</em></div></div>';
        case 'm-cart':
            $c = '';
            foreach ([['photos/retail.webp', '₹1,299'], ['work/w06.webp', '₹899'], ['work/w02.webp', '₹1,499']] as [$ip, $pr]) {
                $c .= '<div class="pv-card">' . $img($ip) . '<span><b>' . e($pr) . '</b><em>Shop now</em></span></div>';
            }
            return '<div class="pv pv-m">' . $mhead('yourstore') . '<p class="pv-cap2">New arrivals — free delivery in the Tricity.</p><div class="pv-cards">' . $c . '</div><div class="pv-acts" aria-hidden="true">' . icon('heart', 'ic') . $pmIc('bubble', 'ic') . $pmIc('send', 'ic') . $pmIc('bookmark', 'ic') . '</div></div>';
        case 'm-chat':
            return '<div class="pv pv-m pv-chat"><div class="pv-ch"><i>Y</i><span><b>Your Salon</b><small>Business account</small></span></div>'
                . '<div class="pv-msgs"><p class="sys">You started this chat from an ad</p><p class="in">Hi! I saw your ad. Is Saturday free for a haircut?</p>'
                . '<p class="out">Hi! Yes — we have 11 am or 4 pm. Which works?</p><div class="pv-qr"><i>11 am</i><i>4 pm</i></div></div>'
                . '<div class="pv-type"><span>Message</span>' . $pmIc('mic', 'ic') . '</div></div>';
        case 'm-feed':
            return '<div class="pv pv-m">' . $mhead('yourcafe') . '<div class="pv-pic">' . $img('work/w12.webp') . '</div><div class="pv-cta"><span>yourcafe.in</span><em>Learn more ' . icon('arrow-right', 'ic') . '</em></div>'
                . '<div class="pv-acts" aria-hidden="true">' . icon('heart', 'ic') . $pmIc('bubble', 'ic') . $pmIc('send', 'ic') . $pmIc('bookmark', 'ic') . '</div><p class="pv-cap2"><b>yourcafe</b> The new brunch menu is here. Take a look before your weekend.</p></div>';
        case 'm-reel':
            return '<div class="pv pv-m pv-reel">' . $img('work/w13.webp') . '<span class="pv-rtag">Sponsored</span><div class="pv-rside" aria-hidden="true">' . icon('heart', 'ic') . $pmIc('bubble', 'ic') . $pmIc('send', 'ic') . '</div>'
                . '<div class="pv-rfoot"><span><i>Y</i><b>yourbrand</b></span><p>Now open in Sector 9. Come say hi this weekend.</p><em>Learn more ' . icon('arrow-right', 'ic') . '</em></div><i class="pv-rbar"></i></div>';
        case 'm-app':
            return '<div class="pv pv-m">' . $mhead('Your App') . '<div class="pv-pic pv-appvis"><span class="pv-ph" aria-hidden="true"><i></i><i></i><i></i><i></i></span></div>'
                . '<div class="pv-cta"><span>Free · Travel</span><em>Install now ' . icon('arrow-right', 'ic') . '</em></div><p class="pv-cap2"><b>yourapp</b> Book a ride in two taps. First ride on us.</p></div>';
    }
    return '';
};

/* ---------------------------------------------------------------------
   04 · WHY US — [short title, icon]  (long text from services-data.php)
   --------------------------------------------------------------------- */
$pmWhy = [
    ['Outcomes, not clicks', 'target'],
    ['Reports you can read', 'file'],
    ['Always being improved', 'refresh'],
    ['Ads and pages that match', 'layout'],
];

/* contact page with this service already picked in its form */
$pmQuote = page_url('contact') . '?service=' . rawurlencode($s['name']) . '#proposal';
$pmWa = whatsapp_link('Hi Hashtag Media, I want to know about ' . $s['name'] . '.');

require APP_ROOT . '/includes/header.php';
?>

<!-- =====================================================================
     HERO — dark. Headline on the left; on the right a campaign dashboard
     that two ads (a Google search ad and an Instagram ad) feed leads into.
     ===================================================================== -->
<section class="pm-hero" data-tone="ink" data-hero>
    <div class="pm-hero-bg" aria-hidden="true"><i class="b1"></i><i class="b2"></i></div>
    <div class="container pm-hero-grid">
        <div class="pm-hero-copy">
            <?= breadcrumbs($crumbs) ?>
            <p class="pm-plats" data-hin><span>
                    <?= $pmG ?> Google Ads
                </span><span class="m">
                    <?= $pmM ?> Meta Ads
                </span><span class="loc">
                    <?= icon('pin', 'ic ic-sm') ?> Panchkula · Tricity
                </span></p>
            <h1 class="pm-h1">
                <?php if ($pmH1a !== ''): ?><span class="pm-h1-k" data-hin>
                        <?= e($pmH1a) ?>
                    </span>
                <?php endif; ?>
                <span class="pm-h1-b">
                    <?php
                    $w = preg_split('/\s+/', trim($pmH1b));
                    $tail = array_splice($w, -2);
                    echo '<span class="ln"><span>' . e(implode(' ', $w)) . '</span></span> <span class="ln lit"><span><em>' . e(implode(' ', $tail)) . '</em><i class="pm-h1-u" aria-hidden="true"></i></span></span>';
                    ?>
                </span>
            </h1>
            <p class="pm-hook" data-hin>
                <?= e($s['hook']) ?>
            </p>
            <div class="pm-ctas" data-hin>
                <a class="pm-btn lime magnetic" href="<?= e($pmQuote) ?>">
                    <?= e($s['cta']) ?>
                    <?= icon('arrow-right', 'ic ic-sm') ?>
                </a>
                <a class="pm-btn line" href="#setup">
                    <?= icon('sliders', 'ic ic-sm') ?> See campaign setups
                </a>
            </div>
        </div>

        <div class="pm-hero-vis" data-hvis>
            <div class="pm-con" data-con>
                <div class="pm-con-top">
                    <span class="pm-con-dots" aria-hidden="true"><i></i><i></i><i></i></span>
                    <b>Campaign overview</b>
                    <span class="pm-live"><i></i> Live</span>
                </div>
                <div class="pm-con-tabs" aria-hidden="true">
                    <span class="is-on" data-ctab>
                        <?= $pmG ?> Google Ads
                    </span>
                    <span data-ctab>
                        <?= $pmM ?> Meta Ads
                    </span>
                    <small>Last 30 days</small>
                </div>
                <ul class="pm-kpis">
                    <li><small>Spend</small><b>₹<span data-count="48200">48,200</span></b></li>
                    <li><small>Clicks</small><b><span data-count="3940">3,940</span></b></li>
                    <li class="g"><small>Leads</small><b><span data-count="186">186</span></b></li>
                    <li><small>Cost / lead</small><b>₹<span data-count="259">259</span></b></li>
                </ul>
                <div class="pm-chart">
                    <svg viewBox="0 0 400 150" preserveAspectRatio="none" aria-hidden="true">
                        <g class="pm-grid">
                            <path d="M0 30H400M0 70H400M0 110H400" />
                        </g>
                        <path class="pm-c-fill"
                            d="M0 132 L40 124 L80 126 L120 108 L160 112 L200 92 L240 84 L280 70 L320 58 L360 42 L400 26 L400 150 L0 150Z" />
                        <path class="pm-c-spend" pathLength="1"
                            d="M0 96 L40 92 L80 98 L120 90 L160 94 L200 88 L240 92 L280 86 L320 90 L360 84 L400 86" />
                        <path class="pm-c-lead" pathLength="1"
                            d="M0 132 L40 124 L80 126 L120 108 L160 112 L200 92 L240 84 L280 70 L320 58 L360 42 L400 26" />
                    </svg>
                    <span class="pm-chart-l"><i class="s"></i>Spend <i class="l"></i>Leads</span>
                </div>
                <p class="pm-con-note">Sample dashboard · your real numbers go here, every month</p>
            </div>

            <div class="pm-src g" data-src>
                <small>Sponsored</small>
                <b>Your Brand — Panchkula</b>
                <span>
                    <?= $pmG ?> google.com
                </span>
            </div>
            <div class="pm-src m" data-src>
                <img src="<?= e(img('work/w14.webp')) ?>" alt="" decoding="async">
                <span><b>yourbrand</b><small>
                        <?= $pmM ?> Sponsored
                    </small></span>
            </div>
            <div class="pm-toast" data-toast role="status" aria-live="polite">
                <span class="pm-toast-ic">
                    <?= icon('check', 'ic') ?>
                </span>
                <span><b data-toast-t>New lead</b><small data-toast-s>Google Search · “physiotherapist near
                        me”</small></span>
            </div>
        </div>
    </div>
</section>

<!-- =====================================================================
     01 · PROBLEM — an ad account audit; each point gets flagged
     ===================================================================== -->
<section class="pm-prob" data-tone="ink" data-prob>
    <div class="container pm-prob-grid">
        <div class="pm-prob-side">
            <?= $pmKick('01', 'the problem', 'lime') ?>
            <h2 class="pm-h2 light">
                <?= $pmHead($s['problem_title'], 2) ?>
            </h2>
            <p class="pm-lede light">Most ad budgets don’t fail because ads don’t work. They fail because nobody set
                them up to be measured, or looked at them again after launch.</p>
        </div>
        <div class="pm-audit" data-audit>
            <div class="pm-audit-top">
                <span>
                    <?= $pmIc('alert', 'ic ic-sm') ?> Ad account audit
                </span>
                <b><span data-found>
                        <?= count($s['problems']) ?>
                    </span> /
                    <?= count($s['problems']) ?> issues found
                </b>
                <i class="pm-audit-bar" aria-hidden="true"><i data-scanbar></i></i>
            </div>
            <ol class="pm-audit-list">
                <?php foreach ($s['problems'] as $i => $p):
                    [$flag, $col, $ic] = $pmFlags[$i] ?? ['Needs a look', 'amber', 'alert']; ?>
                    <li class="pm-ai <?= e($col) ?>" data-ai>
                        <span class="pm-ai-ic">
                            <?= $pmIc($ic, 'ic') ?>
                        </span>
                        <p>
                            <?= e($p) ?>
                        </p>
                        <em class="pm-flag">
                            <?= e($flag) ?>
                        </em>
                    </li>
                <?php endforeach; ?>
            </ol>
            <p class="pm-audit-foot" data-afoot>
                <?= icon('check-circle', 'ic ic-sm') ?> Every one of these is fixable. It’s where we start.
            </p>
        </div>
    </div>
</section>

<!-- =====================================================================
     02 · SERVICES — ad spend runs down the line and comes out a lead
     ===================================================================== -->
<section class="pm-svc" id="services" data-tone="paper" data-svc>
    <div class="container">
        <div class="pm-svc-head">
            <?= $pmKick('02', 'our services') ?>
            <h2 class="pm-h2">
                <?= $pmHead($s['offer_title'], 2) ?>
            </h2>
            <p class="pm-lede">Five pieces, one job: every rupee you spend on ads should end up as a real enquiry — and
                you should be able to see it.</p>
        </div>

        <div class="pm-flow" data-flow>
            <span class="pm-cap top">
                <?= $pmIc('rupee', 'ic ic-sm') ?> Ad spend
            </span>
            <div class="pm-spine" aria-hidden="true"><i class="pm-spine-fill" data-spine></i><span class="pm-coin"
                    data-coin>
                    <?= $pmIc('rupee', 'ic') ?>
                </span></div>
            <?php foreach ($s['offers'] as $i => [$name, $desc]):
                [$ic, $stage, $mk] = $pmSvc[$i] ?? ['sparkles', 'Step', '']; ?>
                <article class="pm-step <?= $i % 2 ? 'r' : 'l' ?>" data-step>
                    <span class="pm-node" aria-hidden="true">
                        <?= $pmIc($ic, 'ic') ?>
                    </span>
                    <div class="pm-step-card">
                        <div class="pm-step-txt">
                            <span class="pm-step-n">
                                <?= sprintf('%02d', $i + 1) ?> ·
                                <?= e($stage) ?>
                            </span>
                            <h3>
                                <?= e($name) ?>
                            </h3>
                            <p>
                                <?= e($desc) ?>
                            </p>
                        </div>
                        <div class="pm-mk pm-mk-<?= e($mk) ?>" aria-hidden="true">
                            <?php if ($mk === 'gads'): ?>
                                <div class="mk-gbar">
                                    <?= $pmG ?><span class="mk-type" data-type="dentist in panchkula">dentist in
                                        panchkula</span>
                                    <?= icon('search', 'ic') ?>
                                </div>
                                <div class="mk-gad"><small>Sponsored</small><b>Your Dental Clinic — Sector
                                        11</b><em>yourclinic.in</em>
                                    <p>Book a check-up today. Open 7 days.</p><span
                                        class="mk-sl"><i>Call</i><i>Book</i><i>Timings</i></span>
                                </div>
                            <?php elseif ($mk === 'mads'): ?>
                                <div class="mk-post">
                                    <div class="mk-ph"><i>Y</i><b>yourbrand</b><small>Sponsored</small></div>
                                    <img src="<?= e(img('photos/retail.webp')) ?>" alt="" loading="lazy" decoding="async">
                                    <div class="mk-cta">Book now
                                        <?= icon('arrow-right', 'ic') ?>
                                    </div>
                                    <span class="mk-heart">
                                        <?= icon('heart', 'ic') ?>
                                    </span>
                                </div>
                            <?php elseif ($mk === 'aud'): ?>
                                <div class="mk-rings">
                                    <i class="r r1"></i><i class="r r2"></i><i class="r r3"></i>
                                    <?php for ($d = 0; $d < 14; $d++): ?><i class="d d<?= $d ?>"></i>
                                    <?php endfor; ?>
                                    <span class="mk-ret">
                                        <?= $pmIc('repeat', 'ic') ?> Visited, didn’t enquire — shown again
                                    </span>
                                </div>
                                <div class="mk-tags"><i>Tricity</i><i>25–44</i><i>Interested in fitness</i></div>
                            <?php elseif ($mk === 'land'): ?>
                                <div class="mk-page">
                                    <div class="mk-pbar"><i></i><i></i><i></i><span>yourbrand.in/offer</span></div>
                                    <b class="mk-ph1"></b><b class="mk-ph2"></b>
                                    <div class="mk-form"><span class="f"><i>Name</i></span><span
                                            class="f"><i>Phone</i></span><span class="btn">Get a call back</span></div>
                                    <span class="mk-ok">
                                        <?= icon('check', 'ic') ?> Enquiry received
                                    </span>
                                </div>
                            <?php elseif ($mk === 'rep'): ?>
                                <div class="mk-rep">
                                    <div class="mk-rh"><b>Monthly report</b><small>Sample</small></div>
                                    <div class="mk-row"><span>
                                            <?= $pmG ?> Search
                                        </span><i style="--w:.78"></i></div>
                                    <div class="mk-row"><span>
                                            <?= $pmM ?> Lead forms
                                        </span><i style="--w:.9"></i></div>
                                    <div class="mk-row"><span>
                                            <?= $pmIc('repeat', 'ic') ?> Retargeting
                                        </span><i style="--w:.42"></i></div>
                                    <p class="mk-say">
                                        <?= icon('check-circle', 'ic') ?> Lead forms brought the cheapest leads — budget moved
                                        there.
                                    </p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
            <span class="pm-cap end">
                <?= icon('check', 'ic ic-sm') ?> Real lead
            </span>
        </div>
    </div>
</section>

<!-- =====================================================================
     03 · CAMPAIGN SETUP — pick a platform and a goal, see how we build
     the campaign for it (and what the ad looks like)
     ===================================================================== -->
<section class="pm-set" id="setup" data-tone="ink" data-set>
    <div class="container">
        <div class="pm-set-head">
            <div>
                <?= $pmKick('03', 'campaign setup', 'lime') ?>
                <h2 class="pm-h2 light">One goal. <em>One setup built for it.</em></h2>
            </div>
            <p class="pm-lede light">Google and Meta both ask “what’s your objective?” first — and everything after
                depends on the answer. Here’s how we set each one up.</p>
        </div>

        <div class="pm-plat" role="tablist" aria-label="Ad platform">
            <?php $k = 0;
            foreach ($pmPlat as $pid => $pl): ?>
                <button type="button" class="pm-plat-b <?= $pid ?><?= $k ? '' : ' is-on' ?>" role="tab" id="pmt-<?= $pid ?>"
                    aria-controls="pmp-<?= $pid ?>" aria-selected="<?= $k ? 'false' : 'true' ?>" data-plat="<?= $pid ?>">
                    <?= $pid === 'google' ? $pmG : $pmM ?><span><b>
                            <?= e($pl['name']) ?>
                        </b><small>
                            <?= e($pl['note']) ?>
                        </small></span>
                </button>
                <?php $k++; endforeach; ?>
            <i class="pm-plat-pill" aria-hidden="true"></i>
        </div>

        <?php $k = 0;
        foreach ($pmPlat as $pid => $pl): ?>
            <div class="pm-build <?= $pid ?><?= $k ? '' : ' is-on' ?>" id="pmp-<?= $pid ?>" role="tabpanel"
                aria-labelledby="pmt-<?= $pid ?>" data-build="<?= $pid ?>">
                <div class="pm-objs" role="tablist" aria-label="<?= e($pl['name']) ?> objective">
                    <p class="pm-objs-t">Choose an objective</p>
                    <?php foreach ($pl['obj'] as $j => $o): ?>
                        <button type="button" class="pm-obj<?= $j ? '' : ' is-on' ?>" role="tab" id="pmo-<?= $pid . $j ?>"
                            aria-controls="pmc-<?= $pid . $j ?>" aria-selected="<?= $j ? 'false' : 'true' ?>"
                            data-obj="<?= $j ?>">
                            <span class="pm-obj-ic">
                                <?= $pmIc($o[0], 'ic') ?>
                            </span>
                            <span class="pm-obj-t"><b>
                                    <?= e($o[1]) ?>
                                </b><small>
                                    <?= e($o[2]) ?>
                                </small></span>
                            <i class="pm-obj-r" aria-hidden="true"></i>
                            <i class="pm-obj-p" aria-hidden="true"></i>
                        </button>
                    <?php endforeach; ?>
                </div>

                <div class="pm-cfgs">
                    <?php foreach ($pl['obj'] as $j => $o): ?>
                        <div class="pm-cfg<?= $j ? '' : ' is-on' ?>" id="pmc-<?= $pid . $j ?>" role="tabpanel"
                            aria-labelledby="pmo-<?= $pid . $j ?>" data-cfg="<?= $j ?>">
                            <div class="pm-tree">
                                <div class="pm-tree-h">
                                    <span>
                                        <?= $pid === 'google' ? $pmG : $pmM ?> New campaign
                                    </span>
                                    <b>Objective:
                                        <?= e($o[1]) ?>
                                    </b>
                                </div>
                                <p class="pm-best">
                                    <?= icon('users', 'ic ic-sm') ?> Best for:
                                    <?= e($o[3]) ?>
                                </p>
                                <?php
                                /* rows grouped under the four steps: campaign (2), group/set (1), ads (1), measure (2) */
                                $groups = [[0, 1], [2], [3], [4, 5]];
                                foreach ($groups as $g => $rows): ?>
                                    <div class="pm-tg" data-tg>
                                        <span class="pm-tg-n"><i>
                                                <?= $g + 1 ?>
                                            </i>
                                            <?= e($pl['steps'][$g]) ?>
                                        </span>
                                        <dl>
                                            <?php foreach ($rows as $r): ?>
                                                <div class="pm-tr<?= $r === 5 ? ' kpi' : '' ?>">
                                                    <dt>
                                                        <?= e($pl['labels'][$r]) ?>
                                                    </dt>
                                                    <dd>
                                                        <?= e($o[5][$r]) ?>
                                                    </dd>
                                                </div>
                                            <?php endforeach; ?>
                                        </dl>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <div class="pm-pv">
                                <p class="pm-pv-t">
                                    <?= icon('eye', 'ic ic-sm') ?> What people see
                                </p>
                                <?= $pmPv($o[4]) ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php $k++; endforeach; ?>
        <p class="pm-set-note">
            <?= icon('sparkles', 'ic ic-sm') ?> The right objective is picked on the strategy call — from what a lead is
            worth to you, not from a template.
        </p>
    </div>
</section>

<!-- =====================================================================
     04 · WHY US — four cards, one Google colour each
     ===================================================================== -->
<section class="pm-why" data-tone="paper">
    <div class="container">
        <div class="pm-why-head">
            <?= $pmKick('04', 'why us') ?>
            <h2 class="pm-h2">
                <?= $pmHead($s['why_title'], 3) ?>
            </h2>
        </div>
        <div class="pm-why-grid">
            <?php foreach ($s['why'] as $i => $w):
                [$t, $ic] = $pmWhy[$i] ?? ['Why us', 'sparkles']; ?>
                <article class="pm-wc c<?= $i % 4 ?>" data-wc>
                    <span class="pm-wc-n">
                        <?= sprintf('%02d', $i + 1) ?>
                    </span>
                    <span class="pm-wc-ic">
                        <?= icon($ic, 'ic') ?>
                    </span>
                    <h3>
                        <?= e($t) ?>
                    </h3>
                    <p>
                        <?= e($w) ?>
                    </p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<div class="pm-faq" data-tone="paper">
    <?= faq_block($s['faqs']) ?>
</div>

<!-- =====================================================================
     05 · LET'S TALK — opens the contact page with this service picked
     ===================================================================== -->
<section class="pm-cta" id="enquire" data-tone="ink">
    <div class="container pm-cta-box">
        <span class="pm-cta-bg" aria-hidden="true">LEADS</span>
        <?= $pmKick('05', 'let’s talk', 'lime') ?>
        <h2 class="pm-h2 light">Make every rupee <em>report back.</em></h2>
        <p class="pm-cta-lead">Tell us what you sell, who buys it and what a lead is worth to you. We’ll suggest the
            platform, the objective and the budget to start with — in a custom proposal.</p>
        <ul class="pm-cta-pts">
            <li>
                <?= icon('check-circle', 'ic ic-sm') ?> Google Ads &amp; Meta Ads
            </li>
            <li>
                <?= icon('check-circle', 'ic ic-sm') ?> Landing pages that convert
            </li>
            <li>
                <?= icon('check-circle', 'ic ic-sm') ?> Monthly plain-language reports
            </li>
        </ul>
        <div class="pm-cta-btns">
            <a class="pm-btn lime magnetic" href="<?= e($pmQuote) ?>">
                <?= e($s['cta']) ?>
                <?= icon('arrow-right', 'ic ic-sm') ?>
            </a>
            <?php if ($pmWa): ?>
                <a class="pm-btn line" href="<?= e($pmWa) ?>" target="_blank" rel="noopener">
                    <?= icon('whatsapp', 'ic ic-sm') ?> Chat on WhatsApp
                </a>
            <?php else: ?>
                <a class="pm-btn line" href="#setup">
                    <?= icon('sliders', 'ic ic-sm') ?> See campaign setups
                </a>
            <?php endif; ?>
        </div>
        <?php if (config('phone')): ?>
            <p class="pm-cta-note">Rather talk? Call <a href="<?= e(tel_link()) ?>">
                    <?= e(config('phone')) ?>
                </a> · we reply within one working day</p>
        <?php else: ?>
            <p class="pm-cta-note">We reply within one working day</p>
        <?php endif; ?>
    </div>
</section>

<?php if ($related): ?>
    <section class="pm-rel" data-tone="ink">
        <div class="container">
            <?= $pmKick('06', 'related', 'lime') ?>
            <h2 class="pm-h2 light">More from our <em>
                    <?= e(strtolower($team['name'])) ?> team.
                </em></h2>
            <div class="svc-grid">
                <?php foreach ($related as $k => $r)
                    echo svc_card($k, $r); ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php require APP_ROOT . '/includes/footer.php'; ?>